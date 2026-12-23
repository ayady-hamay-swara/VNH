(() => {
  const API_URL = "https://site.api.espn.com/apis/site/v2/sports/soccer/eng.1/teams/362/schedule";
  const SCOREBOARD_API_URL = "https://site.api.espn.com/apis/site/v2/sports/soccer/eng.1/scoreboard";
  const TEAM_ID = "362";

  const fixturesList = document.getElementById("fixtures-list");
  const resultsList = document.getElementById("results-list");
  const fixturesStatus = document.getElementById("fixtures-status");
  const resultsStatus = document.getElementById("results-status");

  if (!fixturesList || !resultsList || !fixturesStatus || !resultsStatus) return;

  const formatDate = (dateValue) => new Intl.DateTimeFormat(undefined, {
    weekday: "short",
    day: "numeric",
    month: "short",
    year: "numeric",
    hour: "numeric",
    minute: "2-digit"
  }).format(new Date(dateValue));

  const addText = (parent, tagName, className, text) => {
    const element = document.createElement(tagName);
    element.className = className;
    element.textContent = text;
    parent.append(element);
    return element;
  };

  const displayScore = (competitor) => {
    const score = competitor.score;
    if (score && typeof score === "object") return score.displayValue ?? String(score.value ?? "");
    return score == null ? "" : String(score);
  };

  const createTeam = (competitor) => {
    const team = document.createElement("div");
    team.className = "match-card__team";

    const logoUrl = competitor.team?.logos?.[0]?.href ?? competitor.team?.logo;
    if (logoUrl) {
      const logo = document.createElement("img");
      logo.className = "match-card__logo";
      logo.src = logoUrl;
      logo.alt = "";
      logo.loading = "lazy";
      team.append(logo);
    }

    addText(team, "span", "match-card__team-name", competitor.team?.displayName ?? "Team TBC");
    return team;
  };

  const createMatchCard = (event, isResult) => {
    const competition = event.competitions?.[0];
    const competitors = competition?.competitors ?? [];
    const home = competitors.find((team) => team.homeAway === "home");
    const away = competitors.find((team) => team.homeAway === "away");
    if (!home || !away) return null;

    const card = document.createElement("article");
    card.className = "match-card";

    addText(card, "time", "match-card__date", formatDate(event.date ?? competition.date));

    const teams = document.createElement("div");
    teams.className = "match-card__teams";
    teams.append(createTeam(home));

    const score = document.createElement("div");
    score.className = isResult ? "match-card__score" : "match-card__versus";
    score.textContent = isResult
      ? `${displayScore(home)}–${displayScore(away)}`
      : "VS";
    teams.append(score, createTeam(away));
    card.append(teams);

    const competitionName = competition.league?.name ?? event.seasonType?.name ?? "Premier League";
    addText(card, "p", "match-card__competition", competitionName);

    return card;
  };

  const showMatches = (events, list, statusElement, emptyMessage, isResult) => {
    list.replaceChildren();
    const cards = events.map((event) => createMatchCard(event, isResult)).filter(Boolean);

    if (cards.length === 0) {
      statusElement.textContent = emptyMessage;
      return;
    }

    statusElement.textContent = "";
    statusElement.hidden = true;
    list.append(...cards);
  };

  const isVillaFixture = (event, now) => {
    const competition = event.competitions?.[0];
    const status = competition?.status?.type ?? event.status?.type;
    const competitors = competition?.competitors ?? [];
    const includesVilla = competitors.some((competitor) =>
      String(competitor.id ?? competitor.team?.id) === TEAM_ID
    );

    return includesVilla
      && status?.state === "pre"
      && Number.isFinite(Date.parse(event.date))
      && Date.parse(event.date) >= now;
  };

  const getUpcomingFixtures = async (firstScoreboard, now) => {
    const fixtures = new Map();
    const addFixtures = (scoreboard) => {
      for (const event of scoreboard.events ?? []) {
        if (isVillaFixture(event, now)) fixtures.set(event.id, event);
      }
    };

    addFixtures(firstScoreboard);
    const calendar = firstScoreboard.leagues?.[0]?.calendar ?? [];

    for (const calendarDate of calendar) {
      if (fixtures.size >= 3) break;
      if (Date.parse(calendarDate) < now) continue;

      const dateKey = calendarDate.slice(0, 10).replaceAll("-", "");
      const response = await fetch(`${SCOREBOARD_API_URL}?dates=${dateKey}`, {
        headers: { Accept: "application/json" }
      });
      if (!response.ok) continue;
      addFixtures(await response.json());
    }

    return [...fixtures.values()]
      .sort((a, b) => Date.parse(a.date) - Date.parse(b.date))
      .slice(0, 3);
  };

  const loadMatches = async () => {
    try {
      const [scheduleResponse, scoreboardResponse] = await Promise.all([
        fetch(API_URL, { headers: { Accept: "application/json" } }),
        fetch(SCOREBOARD_API_URL, { headers: { Accept: "application/json" } })
      ]);
      if (!scheduleResponse.ok) throw new Error(`Schedule API responded with ${scheduleResponse.status}`);
      if (!scoreboardResponse.ok) throw new Error(`Scoreboard API responded with ${scoreboardResponse.status}`);

      const [schedule, scoreboard] = await Promise.all([
        scheduleResponse.json(),
        scoreboardResponse.json()
      ]);
      if (schedule.team?.id !== TEAM_ID || !Array.isArray(schedule.events)) {
        throw new Error("The API returned an unexpected schedule format.");
      }

      const now = Date.now();
      const finishedMatches = schedule.events
        .filter((event) => {
          const status = event.competitions?.[0]?.status?.type ?? event.status?.type;
          const teams = event.competitions?.[0]?.competitors ?? [];
          return status?.completed === true
            && teams.length >= 2
            && teams.every((team) => displayScore(team) !== "");
        })
        .sort((a, b) => Date.parse(b.date) - Date.parse(a.date))
        .slice(0, 3);

      const upcomingMatches = await getUpcomingFixtures(scoreboard, now);

      showMatches(upcomingMatches, fixturesList, fixturesStatus, "No upcoming Aston Villa fixtures are listed right now.", false);
      showMatches(finishedMatches, resultsList, resultsStatus, "No completed Aston Villa results are available right now.", true);
    } catch (error) {
      console.error("Unable to load Aston Villa fixtures and results:", error);
      fixturesStatus.hidden = false;
      resultsStatus.hidden = false;
      fixturesStatus.textContent = "Fixtures are temporarily unavailable. Please try again later.";
      resultsStatus.textContent = "Results are temporarily unavailable. Please try again later.";
    }
  };

  loadMatches();
})();
