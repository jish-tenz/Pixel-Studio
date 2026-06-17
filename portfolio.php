<?php
/* ============================================================
   portfolio.php  —  PAGE 2: PORTFOLIO
   Requirements: table (4+ rows), ordered list, external link,
                 images with alt text, filter JS
   ============================================================ */
$pageTitle = 'Portfolio';
include 'includes/header.php';
?>

<main id="mainContent">

  <!-- ── PAGE HERO ── -->
  <section class="page-hero" aria-labelledby="portfolioHeroTitle">
    <div class="container">
      <p class="hero-tagline">Our Work</p>
      <h1 class="hero-title" id="portfolioHeroTitle">PORT<span>FOLIO</span></h1>
      <p class="hero-intro-tag">
        A curated selection of projects spanning branding, UI/UX, and web development.
      </p>
    </div>
  </section>

  <!-- ── FILTER BUTTONS (JS click event + show/hide logic) ── -->
  <section class="py-4" aria-label="Filter portfolio by category">
    <div class="container text-center">
      <div class="d-flex gap-2 justify-content-center flex-wrap" role="group" aria-label="Project category filters">
        <button class="btn-ps-primary filter-btn active" data-filter="all" aria-pressed="true">All Projects</button>
        <button class="btn-ps-outline filter-btn" data-filter="branding" aria-pressed="false">Branding</button>
        <button class="btn-ps-outline filter-btn" data-filter="uiux" aria-pressed="false">UI/UX</button>
        <button class="btn-ps-outline filter-btn" data-filter="webdev" aria-pressed="false">Web Dev</button>
      </div>
    </div>
  </section>

  <!-- ── PROJECT GRID ── -->
  <section class="py-3 pb-5" aria-label="Portfolio project grid">
    <div class="container">
      <div class="row g-4">
        <?php
        $portfolioItems = [
          ['title'=>'NovaBrand Identity','cat'=>'branding','catLabel'=>'Branding','year'=>'2024','client'=>'NovaTech Pty Ltd','img'=>'https://images.unsplash.com/photo-1559028012-481c04fa702d?w=600&q=80','alt'=>'NovaBrand logo design featuring geometric shapes in red and blue','desc'=>'A complete brand system including logo design, brand guidelines, colour palette, typography, and stationery suite for a Melbourne-based tech startup.'],
          ['title'=>'FlowApp UX Design','cat'=>'uiux','catLabel'=>'UI/UX','year'=>'2024','client'=>'Flow Productivity','img'=>'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&q=80','alt'=>'FlowApp mobile UI screens showing task management interface on iPhone','desc'=>'Full UX research, wireframing, and high-fidelity prototype for a productivity app targeting remote workers.'],
          ['title'=>'Horizon Architecture Site','cat'=>'webdev','catLabel'=>'Web Dev','year'=>'2023','client'=>'Horizon Architects','img'=>'https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?w=600&q=80','alt'=>'Horizon Architecture website displayed on a desktop computer screen','desc'=>'Responsive PHP website with CMS, photo gallery, and contact management system. Built with Bootstrap 5.'],
          ['title'=>'PulseGym Rebrand','cat'=>'branding','catLabel'=>'Branding','year'=>'2023','client'=>'PulseGym','img'=>'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=600&q=80','alt'=>'PulseGym new brand identity showing bold red and black logo on gym wall','desc'=>'Complete rebranding for a gym chain — logo, signage system, social media templates, and brand playbook.'],
          ['title'=>'EduLearn Dashboard','cat'=>'uiux','catLabel'=>'UI/UX','year'=>'2023','client'=>'EduLearn Platform','img'=>'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&q=80','alt'=>'EduLearn student dashboard showing course progress charts and navigation','desc'=>'Dashboard UX for an online learning platform — designed for accessibility and ease of use for diverse learners.'],
          ['title'=>'GreenBite E-Commerce','cat'=>'webdev','catLabel'=>'Web Dev','year'=>'2022','client'=>'GreenBite Foods','img'=>'https://images.unsplash.com/photo-1542838132-92c53300491e?w=600&q=80','alt'=>'GreenBite online store homepage showing healthy food products for sale','desc'=>'Full-stack e-commerce website with PHP backend, MySQL product database, shopping cart, and payment integration.'],
        ];
        foreach ($portfolioItems as $item): ?>
        <div class="col-md-6 col-lg-4 fade-in portfolio-item" data-cat="<?php echo $item['cat']; ?>">
          <div class="ps-card h-100">
            <div class="portfolio-img-wrap">
              <img src="<?php echo $item['img']; ?>"
                   alt="<?php echo htmlspecialchars($item['alt']); ?>">
              <div class="portfolio-badge-overlay">
                <span class="ps-badge"><?php echo $item['catLabel']; ?></span>
              </div>
            </div>
            <p class="portfolio-item-meta">
              <?php echo $item['year']; ?> — <?php echo htmlspecialchars($item['client']); ?>
            </p>
            <h3 class="portfolio-item-title">
              <?php echo htmlspecialchars($item['title']); ?>
            </h3>
            <p class="portfolio-item-desc"><?php echo htmlspecialchars($item['desc']); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── PROJECT DATA TABLE ── -->
  <section class="py-5 section-bg-card" aria-labelledby="projectTableHeading">
    <div class="container">
      <div class="mb-4 fade-in">
        <h2 class="section-title" id="projectTableHeading">Project <span>Overview</span></h2>
        <div class="section-divider"></div>
        <p class="table-intro">All completed projects with category, client, year, and status.</p>
      </div>
      <div class="fade-in table-scroll">
        <table class="ps-table" aria-label="Portfolio project overview table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Project Name</th>
              <th scope="col">Category</th>
              <th scope="col">Client</th>
              <th scope="col">Year</th>
              <th scope="col">Status</th>
              <th scope="col">Budget Range</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $tableData = [
              [1,'NovaBrand Identity','Branding','NovaTech Pty Ltd','2024','Completed','$2,000–$4,000'],
              [2,'FlowApp UX Design','UI/UX','Flow Productivity','2024','Completed','$3,500–$5,000'],
              [3,'Horizon Architecture Site','Web Dev','Horizon Architects','2023','Completed','$4,000–$7,000'],
              [4,'PulseGym Rebrand','Branding','PulseGym','2023','Completed','$1,500–$3,000'],
              [5,'EduLearn Dashboard','UI/UX','EduLearn Platform','2023','Completed','$5,000–$8,000'],
              [6,'GreenBite E-Commerce','Web Dev','GreenBite Foods','2022','Completed','$6,000–$10,000'],
            ];
            foreach ($tableData as $row): ?>
            <tr>
              <td class="td-id"><?php echo $row[0]; ?></td>
              <td><strong><?php echo htmlspecialchars($row[1]); ?></strong></td>
              <td><span class="ps-badge"><?php echo htmlspecialchars($row[2]); ?></span></td>
              <td><?php echo htmlspecialchars($row[3]); ?></td>
              <td class="td-year"><?php echo $row[4]; ?></td>
              <td><span class="ps-badge cyan"><?php echo $row[5]; ?></span></td>
              <td class="td-price-gold"><?php echo $row[6]; ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ── HOW TO COMMISSION A PROJECT — Ordered List ── -->
  <section class="py-5" aria-labelledby="processListHeading">
    <div class="container">
      <div class="row g-4 align-items-start">
        <div class="col-md-6 fade-in">
          <h2 class="section-title" id="processListHeading">How to <span>Commission</span></h2>
          <div class="section-divider"></div>
          <p class="section-intro--xs mb-3">
            Getting started with Pixel Studio is simple. Follow these steps to kick off your project:
          </p>
          <ol class="commission-list" aria-label="Steps to commission a project with Pixel Studio">
            <li><strong>Submit an enquiry</strong> — Use the contact form on our About page to describe your project goals and timeline.</li>
            <li><strong>Discovery call</strong> — We schedule a 30-minute call to understand your brand, audience, and requirements.</li>
            <li><strong>Proposal &amp; quote</strong> — We provide a detailed scope of work and fixed-price quote within 48 hours.</li>
            <li><strong>Contract &amp; deposit</strong> — Sign the project agreement and pay the 50% commencement deposit.</li>
            <li><strong>Design &amp; review</strong> — We present concepts for your feedback, refining until you're satisfied.</li>
            <li><strong>Final delivery</strong> — Receive all final files, source assets, and handover documentation.</li>
          </ol>
        </div>
        <div class="col-md-6 fade-in">
          <h2 class="section-title">Project <span>Highlights</span></h2>
          <div class="section-divider"></div>
          <p class="section-intro--xs mb-3">
            Key achievements from our recent client work at a glance.
          </p>
          <ul class="highlight-list" aria-label="Project highlight statistics">
            <?php
            $highlights = [
              ['6','Projects completed in the past 3 years','red'],
              ['3','Design categories — Branding, UI/UX, Web Dev','cyan'],
              ['100%','Client satisfaction rate across all engagements','green'],
              ['$26K+','Total project value delivered for clients','gold'],
            ];
            foreach ($highlights as $h): ?>
            <li class="highlight-item">
              <span class="highlight-number highlight-number--<?php echo $h[2]; ?>"><?php echo $h[0]; ?></span>
              <span class="highlight-text"><?php echo htmlspecialchars($h[1]); ?></span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ── INSPIRATION + EXTERNAL LINKS ── -->
  <section class="py-5" aria-labelledby="resourcesHeading">
    <div class="container">
      <div class="mb-4 fade-in">
        <h2 class="section-title" id="resourcesHeading">Design <span>Resources</span></h2>
        <div class="section-divider"></div>
        <p class="resources-intro">
          Platforms and tools we love and recommend for designers and developers.
        </p>
      </div>
      <div class="row g-3 fade-in">
        <?php
        $resources = [
          ['Behance','World\'s leading platform for creative portfolios and design inspiration.','https://www.behance.net','bi-behance'],
          ['Dribbble','Community for UI/UX designers sharing work and getting feedback.','https://dribbble.com','bi-dribbble'],
          ['Awwwards','Recognising the best web design talent worldwide.','https://www.awwwards.com','bi-award'],
          ['MDN Web Docs','Mozilla\'s authoritative reference for web development standards.','https://developer.mozilla.org','bi-book'],
        ];
        foreach ($resources as $r): ?>
        <div class="col-md-6 col-lg-3">
          <a href="<?php echo $r[2]; ?>" target="_blank" rel="noopener noreferrer"
             class="ps-card d-block text-decoration-none"
             aria-label="Visit <?php echo $r[0]; ?> — external website opens in new tab">
            <i class="bi <?php echo $r[3]; ?> resource-icon" aria-hidden="true"></i>
            <strong class="resource-title"><?php echo $r[0]; ?></strong>
            <p class="resource-desc"><?php echo $r[1]; ?></p>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
