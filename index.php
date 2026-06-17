<?php
/* ============================================================
   index.php  —  PAGE 1: HOME
   Requirements: logo+tagline, carousel, intro para, video,
                 unordered list, ordered list, JS events
   ============================================================ */
$pageTitle = 'Home';
include 'includes/header.php';
?>

<main id="mainContent">

  <!-- ── HERO CAROUSEL (Bootstrap + keyboard JS) ── -->
  <section aria-label="Featured work slideshow">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">

      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1 — Branding Projects"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2 — UI/UX Design"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3 — Web Development"></button>
      </div>

      <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
          <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?w=1400&q=80"
               alt="Colourful branding design with bold typography on desk"
               class="carousel-slide-img">
          <div class="carousel-caption-custom">
            <h2>Branding That<br>Speaks Volumes</h2>
            <p>Identity design for bold, memorable brands.</p>
          </div>
        </div>
        <!-- Slide 2 -->
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1545235617-9465d2a55698?w=1400&q=80"
               alt="Modern UI/UX wireframe screens displayed on laptop and tablet"
               class="carousel-slide-img">
          <div class="carousel-caption-custom">
            <h2>UI/UX That<br>Feels Right</h2>
            <p>Intuitive interfaces crafted from real user research.</p>
          </div>
        </div>
        <!-- Slide 3 -->
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=1400&q=80"
               alt="Web developer writing code on a MacBook in a modern workspace"
               class="carousel-slide-img">
          <div class="carousel-caption-custom">
            <h2>Web Dev That<br>Performs</h2>
            <p>Fast, accessible, beautiful websites built to last.</p>
          </div>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"
              aria-label="Previous slide">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"
              aria-label="Next slide">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </button>

    </div>
    <p class="carousel-hint">← Use arrow keys to navigate slides →</p>
  </section>

  <!-- ── INTRO SECTION ── -->
  <section class="py-5" aria-labelledby="introHeading">
    <div class="container">
      <div class="row align-items-center gy-4">
        <div class="col-lg-6 fade-in">
          <p class="hero-tagline">Welcome to</p>
          <h1 class="hero-title" id="introHeading">PIXEL<span>.</span><br>STUDIO</h1>
          <p class="intro-desc">
            We are a creative design duo crafting bold digital experiences —
            from brand identity and UI/UX design to fully interactive web development.
            Our work blends artistic vision with technical precision to deliver
            products that are as beautiful as they are functional.
          </p>
          <div class="intro-cta">
            <a href="portfolio.php" class="btn-ps-primary" aria-label="View our portfolio of work">View Our Work</a>
            <a href="services.php" class="btn-ps-outline" aria-label="See our services and pricing">Our Services</a>
          </div>
        </div>
        <div class="col-lg-6 fade-in">
          <!-- VIDEO EMBED -->
          <div class="video-wrapper">
            <video controls
                   aria-label="Pixel Studio showreel video demonstrating our design and development work">
              <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
              Your browser does not support the video tag. Please
              <a href="https://www.w3schools.com/html/mov_bbb.mp4" class="link-cyan">download the video</a>.
            </video>
            <p class="video-caption">▶ Pixel Studio — Design Showreel 2026</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── FEATURED PROJECT CARDS ── -->
  <section class="py-5 section-bg-card" aria-labelledby="featuredHeading">
    <div class="container">
      <div class="mb-4 fade-in">
        <h2 class="section-title" id="featuredHeading">Featured <span>Work</span></h2>
        <div class="section-divider"></div>
      </div>
      <div class="row g-4">
        <?php
        $projects = [
          ['title'=>'NovaBrand Identity','cat'=>'Branding','desc'=>'A complete brand identity system including logo, colour palette, and brand guidelines for a tech startup.','img'=>'https://images.unsplash.com/photo-1559028012-481c04fa702d?w=600&q=80','alt'=>'NovaBrand identity design showing logo and brand colours'],
          ['title'=>'FlowApp UI/UX','cat'=>'UI/UX Design','desc'=>'End-to-end user experience design for a productivity mobile application, from wireframes to high-fidelity prototypes.','img'=>'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&q=80','alt'=>'FlowApp mobile UI screens showing clean interface design'],
          ['title'=>'Horizon Web Platform','cat'=>'Web Dev','desc'=>'A fully responsive web platform built with Bootstrap and PHP for an architecture firm, with CMS integration.','img'=>'https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?w=600&q=80','alt'=>'Horizon web platform homepage displayed on desktop monitor'],
        ];
        foreach ($projects as $p): ?>
        <div class="col-md-4 fade-in">
          <div class="ps-card h-100">
            <img src="<?php echo $p['img']; ?>"
                 alt="<?php echo htmlspecialchars($p['alt']); ?>"
                 class="project-card-img">
            <span class="ps-badge"><?php echo htmlspecialchars($p['cat']); ?></span>
            <h3 class="project-card-title">
              <?php echo htmlspecialchars($p['title']); ?>
            </h3>
            <p class="project-card-desc">
              <?php echo htmlspecialchars($p['desc']); ?>
            </p>
            <a href="portfolio.php" class="btn-ps-outline project-card-link mt-2"
               aria-label="See full details for <?php echo htmlspecialchars($p['title']); ?>">
              View Project →
            </a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── SKILLS SECTION — Unordered List ── -->
  <section class="py-5" aria-labelledby="skillsHeading">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-6 fade-in">
          <h2 class="section-title" id="skillsHeading">Our <span>Skills</span></h2>
          <div class="section-divider"></div>
          <ul class="skill-list" aria-label="List of our design and development skills">
            <?php
            $skills = ['UI/UX Design','Brand Identity & Strategy','Web Development (HTML/CSS/JS/PHP)','Motion Graphics & Animation','Responsive Mobile Design','Database-Driven Applications'];
            foreach ($skills as $sk): ?>
            <li>
              <span class="skill-bullet" aria-hidden="true">▸</span>
              <?php echo htmlspecialchars($sk); ?>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="col-lg-6 fade-in">
          <h2 class="section-title">Our <span>Process</span></h2>
          <div class="section-divider"></div>
          <ol class="process-list" aria-label="Our step by step design process">
            <?php
            $steps = ['Discovery — understand your goals, audience, and competitors','Strategy — define brand direction, site structure, and tech stack','Design — wireframes, mood boards, and high-fidelity mockups','Build — clean code, tested across devices and browsers','Launch — deploy, optimise, and hand over with documentation'];
            foreach ($steps as $s): ?>
            <li><?php echo htmlspecialchars($s); ?></li>
            <?php endforeach; ?>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- ── STATS BAND ── -->
  <section class="stats-band" aria-label="Studio statistics">
    <div class="container">
      <div class="row text-center g-4">
        <?php
        $stats = [['50+','Projects Completed'],['3','Design Categories'],['100%','Client Satisfaction'],['2','Team Members']];
        foreach ($stats as $s): ?>
        <div class="col-6 col-md-3">
          <div class="stat-number"><?php echo $s[0]; ?></div>
          <div class="stat-label"><?php echo $s[1]; ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
