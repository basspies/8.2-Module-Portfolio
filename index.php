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
  <meta name="description" content="Portfolio van een Software Development student — gespecialiseerd in moderne, schaalbare webervaringen.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- ============ HEADER ============ -->
  <header class="site-header">
    <nav class="nav">
      <a href="#" class="logo">DEV<span>/</span>PORTFOLIO</a>

      <ul class="nav-links">
        <li><a href="#about">About</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>

      <div class="nav-cta">
        <a href="#" class="btn btn-primary resume">Resume</a>
        <button class="nav-toggle" aria-label="Menu openen" aria-expanded="false">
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
            AVAILABLE FOR NEW OPPORTUNITIES
          </span>

          <h1 class="hero-title">
            Software Developer:
            <span class="accent-line">Webdevelopment</span>
          </h1>

          <p class="hero-text">
            Ik focus op het bouwen van moderne webervaringen die schaalbaar, toegankelijk en technisch geavanceerd zijn. Van architectuur tot interface.
          </p>

          <div class="hero-actions">
            <a href="#projects" class="btn btn-primary">
              Bekijk mijn werk
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M14 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a href="#contact" class="btn btn-outline">Contact opnemen</a>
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
          <h2 class="section-heading" style="margin-bottom:0;">Wie ben ik</h2>
        </div>

        <div class="about-copy">
          <p>Als gedreven Software Development student ben ik voortdurend bezig met het verkennen van de nieuwste technologieën in de webwereld. Mijn passie ligt in het vertalen van complexe problemen naar elegante, functionele code.</p>
          <p>Ik geloof in "Cyber-Minimalism": krachtige applicaties met een rustige, gefocuste interface. Of het nu gaat om een React-dashboard of een snelle API, ik streef altijd naar precisie en kwaliteit.</p>

          <div class="stats">
            <div>
              <div class="stat-number">2+</div>
              <div class="stat-label">JAAR ERVARING</div>
            </div>
            <div>
              <div class="stat-number">15+</div>
              <div class="stat-label">PROJECTEN VOLTOOID</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ SKILLS ============ -->
    <section id="skills" class="section-alt">
      <div class="container">
        <span class="eyebrow">02/</span>
        <h2 class="section-heading">Mijn Skills</h2>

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
          <div class="skill-card">
            <div class="skill-glyph"><img src="img/tailwind.jpg" alt=""></div>
            <div class="skill-name">Tailwind CSS</div>
          </div>
          <div class="skill-card">
            <div class="skill-glyph"><img src="img/nextjs.jpg" alt=""></div>
            <div class="skill-name">Next.js</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ PROJECTS ============ -->
    <section id="projects">
      <div class="container">
        <span class="eyebrow">03/</span>
        <h2 class="section-heading">Mijn Projecten</h2>

        <div class="projects-grid">
          <!-- Project 1 -->
          <article class="project-card">
            <div class="project-media">
              <img src="img/kp merch.jpg" alt="Dashboard mockup van het e-commerce platform">
            </div>
            <div class="project-body">
              <div class="project-tags">
                <span class="tag">Next.js</span>
                <span class="tag">Stripe</span>
                <span class="tag">Live</span>
              </div>
              <h3 class="project-title">E-commerce Platform</h3>
              <p class="project-desc">Een volledige webshop met winkelmandje, betaalsysteem en admin dashboard.</p>
              <a href="#" class="case-link">
                Case study
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M14 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
            </div>
          </article>

          <!-- Project 2 -->
          <article class="project-card">
            <div class="project-media">
              <img src="img/project-weather.jpg" alt="Mockup van de geavanceerde weer-app">
            </div>
            <div class="project-body">
              <div class="project-tags">
                <span class="tag">React</span>
                <span class="tag">API</span>
              </div>
              <h3 class="project-title">Advanced Weather App</h3>
              <p class="project-desc">Real-time weersvoorspelling met dynamische achtergronden gebaseerd op locatiedata.</p>
              <a href="#" class="case-link">
                Case study
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M14 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
            </div>
          </article>

          <!-- Project 3 (wide) -->
          <article class="project-card project-card-wide">
            <div class="project-media">
              <img src="img/project-taskmanager.jpg" alt="Mockup van de collaborative task manager">
            </div>
            <div class="project-body">
              <div class="project-tags">
                <span class="tag">TypeScript</span>
                <span class="tag">Tailwind</span>
                <span class="tag">Firebase</span>
              </div>
              <h3 class="project-title">Collaborative Task Manager</h3>
              <p class="project-desc">Een real-time task manager waarbij teams kunnen samenwerken aan projecten met Kanban-style borden.</p>
              <a href="#" class="case-link">
                Case study
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M14 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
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
          <h2 class="contact-heading">Laten we samen iets bouwen.</h2>
          <p class="contact-intro">Heb je een vraag of wil je samenwerken aan een project? Stuur me een bericht en ik neem zo snel mogelijk contact met je op.</p>

          <ul class="contact-list">
            <li>
              <span class="contact-icon"><img src="img/mail.jpg" alt=""></span>
              <a href="mailto:hello@portfolio.dev">hello@portfolio.dev</a>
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
            <label for="name">NAAM</label>
            <input type="text" id="name" name="name" placeholder="Jouw naam">
          </div>
          <div class="field">
            <label for="email">E-MAIL</label>
            <input type="email" id="email" name="email" placeholder="email@voorbeeld.nl">
          </div>
          <div class="field">
            <label for="message">BERICHT</label>
            <textarea id="message" name="message" placeholder="Wat kan ik voor je doen?"></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block">
            Verzend Bericht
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
      <span class="footer-copy">© <?php echo $currentYear; ?> Built with Precision. All rights reserved.</span>
      <div class="footer-links">
        <a href="#" target="_blank" rel="noopener">GitHub</a>
        <a href="#" target="_blank" rel="noopener">LinkedIn</a>
        <a href="#" target="_blank" rel="noopener">Twitter</a>
      </div>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
