<?php

use App\Models\News;

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/vendor/autoload.php';
date_default_timezone_set('UTC');

$slug = 'unai-emery-31-villa-milestones';
$existing = News::where('slug', $slug)->first();
if ($existing !== null) {
    echo "The Unai Emery milestones story already exists (news id {$existing['id']}).\n";
    exit(0);
}

$milestones = [
    'Aston Villa’s first home Premier League win over Manchester United since 1995 (November 6, 2022)',
    '500 career wins (Aston Villa 1-0 Crystal Palace, March 4, 2023)',
    'The only team in Premier League history to score in their first 20 games under a new manager (Aston Villa 1-0 Fulham, April 25, 2023)',
    'Premier League Manager of the Month (April 2023)',
    'Aston Villa European qualification for the first time since 2010/11 (Aston Villa 2-1 Brighton & Hove Albion, May 28, 2023)',
    'Club-record 15 home league wins in a row (Aston Villa 1-0 Arsenal, December 9, 2023)',
    'Premier League Manager of the Month (December 2023)',
    '1,000 career matches (Aston Villa 2-1 LOSC Lille, April 11, 2024)',
    'Most goals in a Premier League season for Aston Villa - 76 (2023/24)',
    'Most wins in a 38-game Premier League season for Aston Villa - 20 (2023/24)',
    'UEFA European Cup/Champions League qualification for the first time since 1983 (May 14, 2024)',
    'Fastest Aston Villa manager to 50 wins in all competitions - 90 matches (Wycombe Wanderers 1-2 Aston Villa, September 24, 2024)',
    'Most Premier League wins as Aston Villa manager - 62 (Brighton & Hove Albion 3-4 Aston Villa, December 3, 2025)',
    'Joint club-record 11 consecutive wins in all competitions (Chelsea 1-2 Aston Villa, December 27, 2025)',
    'Premier League Manager of the Month (December 2025)',
    'Most wins in all competitions in a calendar year for Aston Villa - 36 (2025)',
    'Fastest Aston Villa manager to reach 100 wins (LOSC Lille 0-1 Aston Villa, March 12, 2026)',
    'First English team to win nine consecutive Europa League matches (Aston Villa 4-0 Bologna, April 16, 2026)',
    '600 career wins (Aston Villa 4-2 Liverpool, May 15, 2026)',
    'Most wins in all competitions in a single top-flight campaign for Aston Villa - 33 (2025/26)',
    'Delivered Aston Villa’s first major trophy since 1996 (SC Freiburg 0-3 Aston Villa, May 20, 2026)',
    'Delivered Aston Villa’s first major European trophy since 1982 (SC Freiburg 0-3 Aston Villa, May 20, 2026)',
    'The first manager to win the Europa League five times (SC Freiburg 0-3 Aston Villa, May 20, 2026)',
    'Joins Giovanni Trapattoni, Carlo Ancelotti and José Mourinho as managers with five wins in major European finals (SC Freiburg 0-3 Aston Villa, May 20, 2026)',
    'Nominated for Johan Cruyff Trophy at the Ballon d’Or Awards (September 8, 2026)',
    'Aston Villa’s biggest-ever European win (6-0 v Fenerbahçe, October 14, 2026)',
    '100 career Premier League wins (Newcastle 0-1 Aston Villa, October 17, 2026)',
    'Second fastest team to reach 20 European Cup/Champions League wins, behind only Real Madrid (Aston Villa 3-1 Viking, October 21, 2026)',
    'Joins Sir Alex Ferguson and Pep Guardiola as managers to win 12 European home games in a row with English teams this century (Aston Villa 3-1 Viking, October 21, 2026)',
    'Most Premier League matches in charge of Aston Villa - 153 (Aston Villa 3-3 Crystal Palace, December 5, 2026)',
    'Unai is now just two short of Joe Mercer’s total of 119 Villa wins, and who is to say he won’t emulate Ron Saunders’ incredible record of 180?',
];

$article = implode("\n\n", [
    'But silverware is not the only measure of the impact of the Spaniard at the helm, with Villa supporters enjoying memorable moments both domestically and across Europe over the past four years.',
    'Seeing Aston Villa compete at the top end of England’s elite, mix it with the likes of Paris Saint-Germain, Barcelona, Bayern Munich, Ajax, Juventus, Celtic and Borussia Dortmund, as well as reach a Wembley semi-final would have made most fans pinch themselves not so long ago.',
    'Along the way over the past four years, a host of club records have tumbled as history books have been rewritten and achievements unlocked.',
    'And as Unai signs a new contract until 2031, we’re taking a look at 31 key stats and milestones from his time in the hot seat, all in chronological order from November 2022 to December 2026.',
    implode("\n", array_map(
        static fn(int $index, string $milestone): string => ($index + 1) . ') ' . $milestone,
        array_keys($milestones),
        $milestones
    )),
]);

News::create([
    'title' => 'Unai Emery: 31 key stats and milestones at Aston Villa',
    'slug' => $slug,
    'excerpt' => 'Unai Emery has helped guide Aston Villa to the club’s first trophy for 30 years and only the second major European honour in our history.',
    'article' => $article,
    'author' => 'Aston Villa News',
    'featured_image' => '/VNH/public/uploads/pictures/2.png',
    'status' => 'published',
    'published_at' => date('Y-m-d H:i:s'),
]);

echo "Seeded the Unai Emery milestones story into the news table.\n";
