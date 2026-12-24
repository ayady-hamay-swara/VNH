<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>VNH:the truth to be told </title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/VNH/public/css/general.css" />
  <link rel="stylesheet" href="/VNH/public/css/site-header.css" />
  <link rel="stylesheet" href="/VNH/public/css/nav.css?v=20261224-hero-link" />
  <link rel="stylesheet" href="/VNH/public/css/s26.css" />
  <link rel="stylesheet" href="/VNH/public/css/site-theme.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>
<body>

  <header class="site-header">
    <a class="site-logo" href="/VNH/newshub" aria-label="News Hub home">
      <img src="/VNH/public/uploads/pictures/logo.png" alt="News Hub logo">
    </a>

    <nav class="primary-nav" aria-label="Main navigation">
      <a class="primary-nav-item font-light px-4 whitespace-nowrap justify-center items-center min-h-[56px] h-full flex relative" href="/VNH/newshub" data-i18n="nav_news_hub">News Hub</a>
      <a class="primary-nav-item font-light px-4 whitespace-nowrap justify-center items-center min-h-[56px] h-full flex relative" href="/VNH/news">Latest News</a>
      <a class="primary-nav-item font-light px-4 whitespace-nowrap justify-center items-center min-h-[56px] h-full flex relative" href="#fixtures" data-i18n="nav_fixtures">Fixtures</a>
      <a class="primary-nav-item font-light px-4 whitespace-nowrap justify-center items-center min-h-[56px] h-full flex relative" href="#results" data-i18n="nav_results">Results</a>
      <a class="primary-nav-item font-light px-4 whitespace-nowrap justify-center items-center min-h-[56px] h-full flex relative" href="#fans" data-i18n="nav_fans">Fans</a>
    </nav>

    <a class="contact-link" href="tel:07702579966">
      <span data-i18n="call_us">Call us:</span>
      <span class="contact-link__phone" data-i18n="phone_number">07702579966</span>
    </a>

    <select class="lang-select" id="langSelect" aria-label="Choose language">
      <option value="en">English</option>
      <option value="ku">Kurdish</option>
    </select>

    <a class="login-link" href="/VNH/login">
      <i class="fa-regular fa-circle-user" aria-hidden="true"></i>
      <span class="sr-only" data-i18n="nav_login">Login</span>
    </a>
  </header>

  <?php include BASE_PATH . '/app/Views/partials/flash.php'; ?>

  <div id="root"></div>
  <script>
    window.VNH_HERO_ITEMS = <?= json_encode($heroItems ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?>;
  </script>
  <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
  <script type="text/babel" data-type="module" src="/VNH/public/js/nav.js?v=20261224-dynamic-news-v3"></script>

  <section class="hub-anchor-section" id="fixtures">
    <h2 data-i18n="fixtures_title">Fixtures</h2>
    <p class="match-list-status" id="fixtures-status" aria-live="polite">Loading upcoming Aston Villa fixtures…</p>
    <div class="match-list" id="fixtures-list" aria-label="Aston Villa's next three fixtures"></div>
    <p class="match-data-source">Match schedule data: <a href="https://www.espn.com/soccer/team/fixtures/_/id/362/aston-villa" target="_blank" rel="noopener noreferrer">ESPN</a></p>
  </section>

  <section class="hub-anchor-section" id="results">
    <h2 data-i18n="results_title">Results</h2>
    <p class="match-list-status" id="results-status" aria-live="polite">Loading recent Aston Villa results…</p>
    <div class="match-list" id="results-list" aria-label="Aston Villa's previous three results"></div>
    <p class="match-data-source">Match results data: <a href="https://www.espn.com/soccer/team/results/_/id/362/aston-villa" target="_blank" rel="noopener noreferrer">ESPN</a></p>
  </section>

  <section class="hub-anchor-section" id="fans">
    <h2 data-i18n="fans_title">For the fans</h2>
    <p data-i18n="fans_placeholder">Join the fan community to follow club news and share your support.</p>

    <div class="fan-card-grid">
      <article class="fan-card">
        <div class="fan-card__portrait" aria-label="Portrait placeholder">
       <img src="/VNH/public/uploads/pictures/ayad.png" alt="Fan leader portrait" style="width:100%;height:auto;border-radius:50%;">
        </div>
        <p class="fan-card__role">the fuhrer of the fanbase in KRG</p>
        <h3 class="fan-card__name">ayad mohammed swara</h3>
        <p class="fan-card__phone">07702579966</p>
        <p class="fan-card__description">the head of the fanbase in KRG since 2019</p>
      </article>

      <article class="fan-card">
        <div class="fan-card__portrait" aria-label="Portrait placeholder">
                <img src="/VNH/public/uploads/pictures/mohammed.png" alt="Fan leader portrait" style="width:100%;height:auto;border-radius:50%;">

        </div>
        <p class="fan-card__role">the reichsmarschal of the fanbase</p>
        <h3 class="fan-card__name">mohammed farwq ali</h3>
        <p class="fan-card__phone">07753475505</p>
        <p class="fan-card__description">a dedicated supporter of the team</p>
      </article>

      <article class="fan-card">
        <div class="fan-card__portrait" aria-label="Portrait placeholder">
                 <img src="/VNH/public/uploads/pictures/kaiwan.png" alt="Fan leader portrait" style="width:100%;height:auto;border-radius:50%;">

        </div>
        <p class="fan-card__role">the reichsfuhrer of the fanbase</p>
        <h3 class="fan-card__name">kaiwan mariwan hussain</h3>
        <p class="fan-card__phone">07701201684</p>
        <p class="fan-card__description">a dedicated supporter of Aston Villa</p>
      </article>
    </div>

    <a href="/VNH/register" data-i18n="fans_register">Create a fan account</a>
  </section>


<section class="partners">
        <div class="container">
            <h2>Our Partner</h2>
            <div class="partners-grid">
                <div class="partner-logo">Visit Rwanda</div>
                <div class="partner-logo">Carzoo</div>
                <div class="partner-logo">Nissan</div>
                <div class="partner-logo">PES</div>
                <div class="partner-logo">EA FC</div>
                <div class="partner-logo">Sony</div>
                <div class="partner-logo">University of Sulaymaniyah</div>
                <div class="partner-logo">Samsung</div>
            </div>
        </div>
</section>
 
  <!-- FOOTER -->
  <footer>
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="site-logo"><img src="/VNH/public/uploads/pictures/logo.png" alt="WSH" style="width:60px;border-radius:50%;"></div>
        <p data-i18n="footer_tagline">the team that loves u.</p>
      </div>
      <div class="footer-policy-section">
        <h4>Club Policies</h4>
        <nav class="footer-legal" aria-label="Legal information">
          <span>Terms of Use</span>
          <span>Privacy Policy</span>
          <span>Accessibility</span>
          <span>Cookie Policy</span>
          <span>Diversity and Inclusion</span>
        </nav>
      </div>




    <div class="footer-socials footer-socials--centered" role="group" aria-label="Social media">
      <a class="social-btn" href="https://www.facebook.com/avfcofficial" target="_blank" rel="noopener noreferrer" aria-label="Aston Villa on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
      <a class="social-btn" href="https://www.instagram.com/avfcofficial/" target="_blank" rel="noopener noreferrer" aria-label="Aston Villa on Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
      <a class="social-btn" href="https://x.com/AVFCOfficial" target="_blank" rel="noopener noreferrer" aria-label="Aston Villa on X"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
      <a class="social-btn" href="https://www.youtube.com/@avfcofficial" target="_blank" rel="noopener noreferrer" aria-label="Aston Villa on YouTube"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
      <a class="social-btn" href="https://www.tiktok.com/@avfcofficial" target="_blank" rel="noopener noreferrer" aria-label="Aston Villa on TikTok"><i class="fa-brands fa-tiktok" aria-hidden="true"></i></a>
    </div>

    <div class="footer-bottom">
      © 2026 Aston Villa FC
    </div>
  </footer>

  <script src="/VNH/public/js/i18n.js"></script>
  <script src="/VNH/public/js/fixtures-results.js" defer></script>
  <script src="/VNH/suplies/s26.js" defer></script>
  <script>
    document.querySelectorAll('.deals-tab').forEach(tab => {
      tab.addEventListener('click', () => {
        document.querySelectorAll('.deals-tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
      });
    });
  </script>

</body>
</html>