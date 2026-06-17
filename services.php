<?php
/* ============================================================
   services.php  —  PAGE 3: SERVICES
   ============================================================ */
$pageTitle = 'Services';
include 'includes/header.php';
?>

<main id="mainContent">

  <section class="page-hero" aria-labelledby="servicesHeroTitle">
    <div class="container">
      <p class="hero-tagline">What We Offer</p>
      <h1 class="hero-title" id="servicesHeroTitle">OUR <span>SERVICES</span></h1>
      <p class="hero-intro-tag">
        From concept to launch — creative and technical services tailored to your goals.
      </p>
    </div>
  </section>

  <!-- ── SERVICE CARDS ── -->
  <section class="py-5" aria-labelledby="servicesCardsHeading">
    <div class="container">
      <div class="mb-4 fade-in">
        <h2 class="section-title" id="servicesCardsHeading">What We <span>Do</span></h2>
        <div class="section-divider"></div>
      </div>
      <div class="row g-4">
        <?php
        $services = [
          ['icon'=>'bi-palette','title'=>'Brand Identity','colour'=>'red','items'=>['Logo & visual identity design','Brand guidelines document','Colour palette & typography','Business card & stationery','Social media kit'],'from'=>'$1,500'],
          ['icon'=>'bi-phone','title'=>'UI/UX Design','colour'=>'cyan','items'=>['User research & personas','Wireframes & prototyping','High-fidelity Figma mockups','Usability testing','Design handover to dev'],'from'=>'$2,000'],
          ['icon'=>'bi-code-slash','title'=>'Web Development','colour'=>'gold','items'=>['Responsive HTML/CSS/JS','PHP & MySQL backends','Bootstrap 5 layouts','Contact & database forms','Performance optimisation'],'from'=>'$3,000'],
        ];
        foreach ($services as $s): ?>
        <div class="col-md-4 fade-in">
          <div class="ps-card h-100 text-center">
            <i class="bi <?php echo $s['icon']; ?> service-icon service-icon--<?php echo $s['colour']; ?>"
               aria-hidden="true"></i>
            <h3 class="service-title"><?php echo $s['title']; ?></h3>
            <ul class="service-feature-list" aria-label="<?php echo $s['title']; ?> service inclusions">
              <?php foreach ($s['items'] as $it): ?>
              <li>
                <i class="bi bi-check-circle-fill service-check" aria-hidden="true"></i>
                <?php echo htmlspecialchars($it); ?>
              </li>
              <?php endforeach; ?>
            </ul>
            <div class="service-pricing">
              <p class="service-pricing-label">Starting from</p>
              <p class="service-price service-price--<?php echo $s['colour']; ?>"><?php echo $s['from']; ?></p>
              <a href="about.php#contactSection" class="btn-ps-outline service-quote-btn"
                 aria-label="Get a quote for <?php echo $s['title']; ?> services">Get a Quote</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── PROCESS ── -->
  <section class="py-5 section-bg-card" aria-labelledby="processHeading">
    <div class="container">
      <div class="mb-4 fade-in">
        <h2 class="section-title" id="processHeading">Our <span>Process</span></h2>
        <div class="section-divider"></div>
      </div>
      <div class="row g-4">
        <?php
        $steps = [
          ['01','Discovery','We listen. We ask questions. We learn everything about your business, audience, and goals before touching a design tool.'],
          ['02','Strategy','We define the plan — brand direction, site architecture, feature list, and timeline — so nothing is left to chance.'],
          ['03','Design','Sketches, wireframes, mood boards, and finally polished high-fidelity mockups reviewed with you at every stage.'],
          ['04','Build','Clean, semantic code. Mobile-first. Accessible. Fast. We build what we designed, pixel perfect.'],
          ['05','Test & Launch','Cross-browser testing, performance checks, accessibility audit, and a smooth handover with full documentation.'],
          ['06','Support','We don\'t disappear after launch. Ongoing maintenance, updates, and creative support available.'],
        ];
        foreach ($steps as $step): ?>
        <div class="col-md-6 col-lg-4 fade-in">
          <div class="ps-card">
            <div class="process-step-number" aria-hidden="true"><?php echo $step[0]; ?></div>
            <h3 class="process-step-title"><?php echo htmlspecialchars($step[1]); ?></h3>
            <p class="process-step-desc"><?php echo htmlspecialchars($step[2]); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── TECHNOLOGIES ── -->
  <section class="py-5" aria-labelledby="techHeading">
    <div class="container">
      <div class="mb-4 fade-in">
        <h2 class="section-title" id="techHeading">Tech <span>Stack</span></h2>
        <div class="section-divider"></div>
        <p class="section-intro--xs">The tools and technologies we use to build great products.</p>
      </div>
      <div class="fade-in tech-stack" role="list" aria-label="Technologies we use">
        <?php
        $techs = ['HTML5','CSS3','JavaScript','Bootstrap 5','PHP 8','MySQL','Figma','Adobe XD','Git / GitHub','VS Code'];
        foreach ($techs as $t): ?>
        <span role="listitem" class="tech-pill"><?php echo $t; ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
