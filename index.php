<?php
/**
 * DEV/PORTFOLIO — Hoofdpagina
 * Bevat alle secties van de portfolio: hero, over mij, skills, projecten en contact.
 */
$pageTitle = "DEV/PORTFOLIO — Software Developer";
$currentYear = date("Y");
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle; ?></title>
  <meta name="description" content="Portfolio van een Software Development student — gespecialiseerd in moderne, schaalbare webervaringen." data-en-content="Portfolio of a Software Development student — specialized in modern, scalable web experiences.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
  <script>
    (function () {
      var stored = localStorage.getItem('portfolio-theme');
      var theme = stored || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      document.documentElement.setAttribute('data-theme', theme);
    })();
  </script>
</head>
<body>

  <!-- ============ HEADER ============ -->
  <header class="site-header">
    <nav class="nav">
      <a href="#" class="logo">DEV<span>/</span>PORTFOLIO</a>

      <ul class="nav-links">
        <li><a href="#about" data-en="About">Over mij</a></li>
        <li><a href="#skills" data-en="Skills">Vaardigheden</a></li>
        <li><a href="#projects" data-en="Projects">Projecten</a></li>
        <li><a href="#contact" data-en="Contact">Contact</a></li>
      </ul>

      <div class="nav-cta">
        <div class="lang-switch" role="group" aria-label="Language switch">
          <button type="button" class="lang-btn active" data-lang="nl">NL</button>
          <button type="button" class="lang-btn" data-lang="en">EN</button>
        </div>
        <button type="button" class="theme-toggle" data-en-aria="Toggle dark mode" aria-label="Schakel donkere modus">
          <svg class="icon-sun" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/>
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
          <svg class="icon-moon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
        <a href="#" class="btn btn-primary resume">Resume</a>
        <button class="nav-toggle" data-en-aria="Open menu" aria-label="Menu openen" aria-expanded="false">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
        </button>
      </div>
    </nav>
  </header>

  <main>
    <!-- ============ HERO ============ -->
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-copy">
          <span class="badge">
            <span class="dot"></span>
            <span data-en="AVAILABLE FOR NEW OPPORTUNITIES">BESCHIKBAAR VOOR NIEUWE KANSEN</span>
          </span>

          <h1 class="hero-title">
            Software Developer:
            <span class="accent-line" data-en="Web Development">Webdevelopment</span>
          </h1>

          <p class="hero-text" data-en="I focus on building modern web experiences that are scalable, accessible and technically advanced. From architecture to interface.">
            Ik focus op het bouwen van moderne webervaringen die schaalbaar, toegankelijk en technisch geavanceerd zijn. Van architectuur tot interface.
          </p>

          <div class="hero-actions">
            <a href="#projects" class="btn btn-primary">
              <span data-en="View my work">Bekijk mijn werk</span>
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M14 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a href="#contact" class="btn btn-outline" data-en="Get in touch">Contact opnemen</a>
          </div>
        </div>

        <div class="hero-visual">
          <div class="code-window">
            <div class="code-window-bar">
              <span class="code-dot red"></span>
              <span class="code-dot yellow"></span>
              <span class="code-dot green"></span>
              <span class="code-filename">portfolio.js</span>
            </div>
            <div class="code-body">
              <div class="code-line"><span class="code-line-num">1</span><span><span class="code-kw">const</span> <span class="code-fn">developer</span> <span class="code-punc">=</span> <span class="code-punc">{</span></span></div>
              <div class="code-line"><span class="code-line-num">2</span><span>&nbsp;&nbsp;<span class="code-key">name:</span> <span class="code-str">'Software Student'</span><span class="code-punc">,</span></span></div>
              <div class="code-line"><span class="code-line-num">3</span><span>&nbsp;&nbsp;<span class="code-key">focus:</span> <span class="code-punc">[</span><span class="code-str">'Web'</span><span class="code-punc">,</span> <span class="code-str">'Systems'</span><span class="code-punc">],</span></span></div>
              <div class="code-line"><span class="code-line-num">4</span><span>&nbsp;&nbsp;<span class="code-key">passion:</span> <span class="code-bool">true</span></span></div>
              <div class="code-line"><span class="code-line-num">5</span><span><span class="code-punc">};</span></span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ ABOUT ============ -->
    <section id="about">
      <div class="container about-grid">
        <div>
          <span class="eyebrow">01/</span>
          <h2 class="section-heading" style="margin-bottom:0;" data-en="About Me">Wie ben ik</h2>
        </div>

        <div class="about-copy">
          <p data-en="As a driven Software Development student, I'm constantly exploring the latest technologies in the web world. My passion lies in translating complex problems into elegant, functional code.">Als gedreven Software Development student ben ik voortdurend bezig met het verkennen van de nieuwste technologieën in de webwereld. Mijn passie ligt in het vertalen van complexe problemen naar elegante, functionele code.</p>
          <p data-en="I believe in &quot;Cyber-Minimalism&quot;: powerful applications with a calm, focused interface. Whether it's a React dashboard or a fast API, I always strive for precision and quality.">Ik geloof in "Cyber-Minimalism": krachtige applicaties met een rustige, gefocuste interface. Of het nu gaat om een React-dashboard of een snelle API, ik streef altijd naar precisie en kwaliteit.</p>

          <div class="stats">
            <div>
              <div class="stat-number">2+</div>
              <div class="stat-label" data-en="YEARS EXPERIENCE">JAAR ERVARING</div>
            </div>
            <div>
              <div class="stat-number">15+</div>
              <div class="stat-label" data-en="PROJECTS COMPLETED">PROJECTEN VOLTOOID</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ SKILLS ============ -->
    <section id="skills" class="section-alt">
      <div class="container">
        <span class="eyebrow">02/</span>
        <h2 class="section-heading" data-en="My Skills">Mijn Skills</h2>

        <div class="skills-grid">
          <div class="skill-card">
            <div class="skill-glyph text">HTML</div>
            <div class="skill-name">HTML5</div>
          </div>
          <div class="skill-card">
            <div class="skill-glyph text">CSS</div>
            <div class="skill-name">CSS3</div>
          </div>
          <div class="skill-card">
            <div class="skill-glyph text">JS</div>
            <div class="skill-name">JavaScript</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ PROJECTS ============ -->
    <section id="projects">
      <div class="container">
        <span class="eyebrow">03/</span>
        <h2 class="section-heading" data-en="My Projects">Mijn Projecten</h2>

        <div class="projects-grid">
          <!-- Project 1 -->
          <article class="project-card">
            <div class="project-media">
              <img src="img/project-utrecht-1.jpg" alt="Panorama van Utrecht — historisch albumomslag" data-en-alt="Panorama of Utrecht — historical album cover">
            </div>
            <div class="project-body">
              <div class="project-tags">
                <span class="tag">PHP</span>
                <span class="tag">MySQL</span>
                <span class="tag">PDO</span>
                <span class="tag">Live demo</span>
              </div>
              <h3 class="project-title">Utrechts Archief — Interactieve Panorama</h3>
              <p class="project-desc" data-en="A digital archive that brings historical panoramic photos of Utrecht to life: clickable hotspots show historical context per location, with data from a MySQL database and a custom CMS that lets administrators add new hotspot coordinates.">Een digitaal archief dat historische panoramafoto's van Utrecht tot leven brengt: klikbare hotspots tonen historische context per locatie, met data uit een MySQL-database en een eigen CMS waarmee beheerders nieuwe hotspot-coördinaten kunnen toevoegen.</p>
              <div class="project-actions">
                <a href="https://github.com/Levi-Elias/Utrechts-Archief" class="case-link" target="_blank" rel="noopener">
                  <svg class="icon-github" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0016 8c0-4.42-3.58-8-8-8z"/></svg>
                  <span>GitHub</span>
                </a>
                <a href="/Utrechts-Archief/index.php" class="case-link" target="_blank" rel="noopener">
                  <span data-en="View live demo">Bekijk live demo</span>
                  <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M14 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </div>
            </div>
          </article>

          <!-- Project 2 -->
          <article class="project-card">
            <div class="project-media">
              <img src="img/project-misskarin.jpg" alt="Cursusgroep tijdens een les bij missKARIN" data-en-alt="Course group during a class at missKARIN">
            </div>
            <div class="project-body">
              <div class="project-tags">
                <span class="tag">PHP</span>
                <span class="tag">MySQL</span>
                <span class="tag">PHPMailer</span>
              </div>
              <h3 class="project-title">missKARIN — Promotiewebsite</h3>
              <p class="project-desc" data-en="Promotional website for missKARIN with a course list pulled straight from a MySQL database, a signup form that emails submissions automatically, and a custom CMS to manage courses.">Promotionele website voor missKARIN met een cursusaanbod dat rechtstreeks uit een MySQL-database komt, een aanmeldformulier dat automatisch een e-mail verstuurt, en een eigen CMS om cursussen te beheren.</p>
              <div class="project-actions">
                <a href="https://github.com/basspies/missKARIN-Promo-video-website-" class="case-link" target="_blank" rel="noopener">
                  <svg class="icon-github" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0016 8c0-4.42-3.58-8-8-8z"/></svg>
                  <span>GitHub</span>
                </a>
                <a href="https://u240669.gluwebsite.nl/misskarin/" class="case-link" target="_blank" rel="noopener">
                  <span>Live demo</span>
                  <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M14 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </div>
            </div>
          </article>

          <!-- Project 3 -->
          <article class="project-card">
            <div class="project-media">
              <img src="img/project-ufestival.svg" alt="Posterillustratie van de ❤️U Festival app" data-en-alt="Poster illustration of the ❤️U Festival app">
            </div>
            <div class="project-body">
              <div class="project-tags">
                <span class="tag">PWA</span>
                <span class="tag">JavaScript</span>
                <span class="tag">Service Worker</span>
              </div>
              <h3 class="project-title">❤️U Festival — Progressive Web App</h3>
              <p class="project-desc" data-en="An installable festival app (PWA) with offline support via a service worker, built for the ❤️U Festival on August 15–16, 2026 in Utrecht.">Een installeerbare festival-app (PWA) met offline-ondersteuning via een service worker, gebouwd voor het ❤️U Festival op 15 en 16 augustus 2026 in Utrecht.</p>
              <div class="project-actions">
                <a href="https://github.com/basspies/8.1---U-Festival-App" class="case-link" target="_blank" rel="noopener">
                  <svg class="icon-github" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0016 8c0-4.42-3.58-8-8-8z"/></svg>
                  <span>GitHub</span>
                </a>
                <a href="https://eight-1-u-festival-app.onrender.com/" class="case-link" target="_blank" rel="noopener">
                  <span>Live demo</span>
                  <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M14 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
              </div>
            </div>
          </article>

          <!-- Project 4 -->
          <article class="project-card">
            <div class="project-media">
              <img src="img/project-pong.svg" alt="Illustratie van het Pong-spel" data-en-alt="Illustration of the Pong game">
            </div>
            <div class="project-body">
              <div class="project-tags">
                <span class="tag">JavaScript</span>
                <span class="tag">Vite</span>
                <span class="tag">Canvas</span>
              </div>
              <h3 class="project-title">Pong — Retro Arcade Game</h3>
              <p class="project-desc" data-en="A classic Pong clone built with vanilla JavaScript and Vite, featuring canvas rendering and sprite-based paddles and ball.">Een klassieke Pong-kloon gebouwd met vanilla JavaScript en Vite, met canvas-rendering en sprite-gebaseerde paddles en bal.</p>
              <div class="project-actions">
                <a href="https://github.com/basspies/retro_game_week1" class="case-link" target="_blank" rel="noopener">
                  <svg class="icon-github" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0016 8c0-4.42-3.58-8-8-8z"/></svg>
                  <span>GitHub</span>
                </a>
                <a href="https://www.youtube.com/watch?v=oYJWkDFzEXA&amp;list=RDoYJWkDFzEXA&amp;start_radio=1" class="case-link" target="_blank" rel="noopener">
                  <span data-en="Watch gameplay">Bekijk gameplay</span>
                  <svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M8 5v14l11-7z"/></svg>
                </a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ============ CONTACT ============ -->
    <section id="contact" class="section-alt">
      <div class="container contact-grid">
        <div>
          <span class="eyebrow">04/</span>
          <h2 class="contact-heading" data-en="Let's build something together.">Laten we samen iets bouwen.</h2>
          <p class="contact-intro" data-en="Have a question or want to collaborate on a project? Send me a message and I'll get back to you as soon as possible.">Heb je een vraag of wil je samenwerken aan een project? Stuur me een bericht en ik neem zo snel mogelijk contact met je op.</p>

          <ul class="contact-list">
            <li>
              <span class="contact-icon"><img src="img/mail.jpg" alt=""></span>
              <a href="mailto:hello@portfolio.dev">basspies@portfolio.dev</a>
            </li>
            <li>
              <span class="contact-icon"><img src="img/linkedin.jpg" alt=""></span>
              <a href="#" target="_blank" rel="noopener">LinkedIn Profile</a>
            </li>
            <li>
              <span class="contact-icon"><img src="img/code.jpg" alt=""></span>
              <a href="#" target="_blank" rel="noopener">GitHub Repositories</a>
            </li>
          </ul>
        </div>

        <form class="contact-form" novalidate>
          <div class="field">
            <label for="name" data-en="NAME">NAAM</label>
            <input type="text" id="name" name="name" placeholder="Jouw naam" data-en-placeholder="Your name">
          </div>
          <div class="field">
            <label for="email" data-en="EMAIL">E-MAIL</label>
            <input type="email" id="email" name="email" placeholder="email@voorbeeld.nl" data-en-placeholder="email@example.com">
          </div>
          <div class="field">
            <label for="message" data-en="MESSAGE">BERICHT</label>
            <textarea id="message" name="message" placeholder="Wat kan ik voor je doen?" data-en-placeholder="What can I do for you?"></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block">
            <span data-en="Send Message">Verzend Bericht</span>
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <p class="form-note" role="status" aria-live="polite"></p>
        </form>
      </div>
    </section>
  </main>

  <!-- ============ FOOTER ============ -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <span class="footer-logo">DEV/PORTFOLIO</span>
      <span class="footer-copy">© <?php echo $currentYear; ?> <span data-en="Built with Precision. All rights reserved.">Gebouwd met precisie. Alle rechten voorbehouden.</span></span>
      <div class="footer-links">
        <a href="#" target="_blank" rel="noopener">GitHub</a>
        <a href="#" target="_blank" rel="noopener">LinkedIn</a>
        <a href="#" target="_blank" rel="noopener">Twitter</a>
      </div>
    </div>
  </footer>

  <!-- ============ LIGHTBOX ============ -->
  <div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="lightbox-close" data-en-aria="Close" aria-label="Sluiten">
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
    </button>
    <img src="" alt="" id="lightbox-img">
  </div>

  <!-- ============ BACK TO TOP ============ -->
  <button class="back-to-top" id="backToTop" data-en-aria="Scroll to top" aria-label="Naar boven scrollen">
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </button>

  <script src="main.js"></script>
</body>
</html>
