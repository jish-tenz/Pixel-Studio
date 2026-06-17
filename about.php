<?php
/* ============================================================
   about.php  —  PAGE 6: ABOUT / CONTACT
   Requirements: team bio, 3 accessibility features, inclusive
                 language, Acknowledgement of Country,
                 contact form with JS validation, social links
   ============================================================ */
$pageTitle = 'About & Contact';
include 'includes/header.php';
?>

<main id="mainContent">

  <section class="page-hero" aria-labelledby="aboutHeroTitle">
    <div class="container">
      <p class="hero-tagline">Our Story</p>
      <h1 class="hero-title" id="aboutHeroTitle">ABOUT <span>US</span></h1>
    </div>
  </section>

  <!-- ── ABOUT / TEAM ── -->
  <section class="py-5" aria-labelledby="teamHeading">
    <div class="container">
      <div class="mb-4 fade-in">
        <h2 class="section-title" id="teamHeading">Meet the <span>Team</span></h2>
        <div class="section-divider"></div>
        <p class="about-intro">
          Pixel Studio is a two-person creative design team based in Melbourne, Australia.
          We welcome clients from all backgrounds, cultures, and communities —
          our studio is an inclusive and respectful space for everyone.
        </p>
      </div>

      <div class="row g-4">
        <?php
        $team = [
          [
            'name'  => 'Jenish Gurung',
            'role'  => 'UI/UX Designer & Full‑Stack Web Developer',
            'bio'   => 'Jenish specialises in creating clean, accessible, and user‑friendly digital experiences using modern web technologies. He focuses on usability, performance, and inclusive design.',
            'skills'=> ['UI/UX Design','PHP/MySQL','Bootstrap','JavaScript'],
            'img'   => 'images/jenish.jpg',
            'alt'   => 'Photo of Jenish Gurung, UI/UX Designer and Full‑Stack Developer'
          ],
          [
            'name'  => 'Kevin Nguyen',
            'role'  => 'Creative Director & Brand Designer',
            'bio'   => 'Kevin focuses on branding, visual identity, and creative direction, crafting designs that communicate clearly and authentically. He brings strong visual strategy and storytelling to every project.',
            'skills'=> ['Brand Strategy','Logo Design','Typography','Adobe Suite'],
            'img'   => 'images/kevin.jpg',
            'alt'   => 'Photo of Kevin Nguyen, Creative Director and Brand Designer'
          ],
        ];

        foreach ($team as $member): ?>
        <div class="col-md-6 fade-in">
          <div class="ps-card d-flex flex-column flex-sm-row gap-3 h-100">
            <img src="<?php echo $member['img']; ?>"
                 alt="<?php echo htmlspecialchars($member['alt']); ?>"
                 class="team-card-img">
            <div>
              <h3 class="team-member-name">
                <?php echo htmlspecialchars($member['name']); ?>
              </h3>
              <p class="team-member-role">
                <?php echo htmlspecialchars($member['role']); ?>
              </p>
              <p class="team-member-bio">
                <?php echo htmlspecialchars($member['bio']); ?>
              </p>
              <div class="d-flex flex-wrap gap-2">
                <?php foreach ($member['skills'] as $sk): ?>
                <span class="ps-badge cyan ps-badge--sm"><?php echo htmlspecialchars($sk); ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── ACCESSIBILITY FEATURES SECTION ── -->
  <section class="py-5 section-bg-card" aria-labelledby="accessibilityHeading">
    <div class="container">
      <div class="mb-4 fade-in">
        <h2 class="section-title" id="accessibilityHeading">Accessibility <span>Commitment</span></h2>
        <div class="section-divider"></div>
        <p class="a11y-intro">
          We design and build with everyone in mind. Our website implements the following
          accessibility and inclusion features as a baseline standard.
        </p>
      </div>

      <div class="row g-4">
        <?php
        $a11y = [
          ['icon'=>'bi-eye','cls'=>'cyan','title'=>'High Contrast Colour Scheme','type'=>'Technical','desc'=>'Dark background (#0a0a0f) with light text (#f0f0f0) exceeds WCAG AA contrast ratio requirements (7:1+). All interactive elements use accent colours with sufficient contrast.'],
          ['icon'=>'bi-alt','cls'=>'green','title'=>'Alt Text on All Images','type'=>'Technical','desc'=>'Every image on this website includes a meaningful alt attribute describing the image content for screen reader users. Decorative images use empty alt="" to be ignored by assistive technology.'],
          ['icon'=>'bi-keyboard','cls'=>'gold','title'=>'Keyboard Accessibility','type'=>'Technical','desc'=>'All interactive elements (links, buttons, form fields, carousel) are fully operable via keyboard. Tab order is logical and a skip-to-main-content link is provided at the top of every page. ARIA labels are applied throughout.'],
          ['icon'=>'bi-volume-up','cls'=>'red','title'=>'Read Aloud / Text-to-Speech','type'=>'Technical','desc'=>'A "Read Aloud" button powered by the Web Speech API (speechSynthesis) is available in the navigation bar on every page, allowing users to have page content read to them.'],
          ['icon'=>'bi-people','cls'=>'cyan','title'=>'Inclusive & Respectful Language','type'=>'Inclusion','desc'=>'We use gender-neutral language throughout (e.g. "they/them" for individuals whose pronouns are unknown). All content uses plain English, avoids jargon, and maintains a respectful, welcoming tone for all users.'],
          ['icon'=>'bi-globe-asia-australia','cls'=>'gold','title'=>'First Nations Acknowledgement','type'=>'Inclusion','desc'=>'We acknowledge the Traditional Custodians of Country throughout Australia and their connections to land, sea, and community. An Acknowledgement of Country appears in the footer of every page.'],
        ];

        foreach ($a11y as $f): ?>
        <div class="col-md-6 col-lg-4 fade-in">
          <div class="ps-card h-100">
            <div class="a11y-icon-row">
              <i class="bi <?php echo $f['icon']; ?> a11y-icon a11y-icon--<?php echo $f['cls']; ?>"
                 aria-hidden="true"></i>
              <span class="ps-badge ps-badge--<?php echo $f['cls']; ?>">
                <?php echo $f['type']; ?>
              </span>
            </div>
            <h3 class="a11y-title">
              <?php echo htmlspecialchars($f['title']); ?>
            </h3>
            <p class="a11y-desc"><?php echo htmlspecialchars($f['desc']); ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ── ACKNOWLEDGEMENT OF COUNTRY ── -->
  <section class="py-5" aria-labelledby="aocHeading">
    <div class="container">
      <div class="aoc-box fade-in">
        <div class="aoc-emoji" aria-hidden="true">🌏</div>
        <h2 class="section-title aoc-heading" id="aocHeading">Acknowledgement of <span>Country</span></h2>
        <div class="section-divider aoc-divider"></div>
        <p class="aoc-text">
          Pixel Studio acknowledges the <strong>Traditional Custodians of the lands</strong>
          on which we live, work, and create. We pay our deepest respects to
          <strong>Elders past, present, and emerging</strong>, and recognise their enduring
          spiritual and cultural connection to Country. We acknowledge that sovereignty was
          never ceded — this always was, and always will be, Aboriginal and Torres Strait
          Islander land.
        </p>
      </div>
    </div>
  </section>

  <!-- ── CONTACT FORM ── -->
  <section id="contactSection" class="py-5 section-bg-card" aria-labelledby="contactHeading">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="mb-4 fade-in text-center">
            <h2 class="section-title" id="contactHeading">Get in <span>Touch</span></h2>
            <div class="section-divider section-divider--center"></div>
            <p class="contact-intro">
              We'd love to hear from you. Send us a message and we'll respond within 1–2 business days.
            </p>
          </div>

          <div id="contactSuccess" class="contact-success" role="alert">
            ✅ Message sent! We'll be in touch within 1–2 business days.
          </div>

          <form id="contactForm" novalidate class="fade-in" aria-label="Contact us form">
            <div class="row g-3">
              <div class="col-sm-6">
                <div class="ps-form-group">
                  <label for="contactName">Your Name <span class="required-asterisk" aria-hidden="true">*</span></label>
                  <input type="text" id="contactName" name="name" placeholder="Alex Smith"
                         autocomplete="name" aria-required="true" required>
                  <span class="error-msg" role="alert"></span>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="ps-form-group">
                  <label for="contactEmail">Email Address <span class="required-asterisk" aria-hidden="true">*</span></label>
                  <input type="email" id="contactEmail" name="email" placeholder="your@email.com"
                         autocomplete="email" aria-required="true" required>
                  <span class="error-msg" role="alert"></span>
                </div>
              </div>
            </div>

            <div class="ps-form-group">
              <label for="contactSubject">Subject <span class="required-asterisk" aria-hidden="true">*</span></label>
              <input type="text" id="contactSubject" name="subject" placeholder="Project enquiry / Quote request"
                     aria-required="true" required>
              <span class="error-msg" role="alert"></span>
            </div>

            <div class="ps-form-group">
              <label for="contactMessage">Message <span class="required-asterisk" aria-hidden="true">*</span></label>
              <textarea id="contactMessage" name="message" rows="5"
                        placeholder="Tell us about your project, goals, and timeline…"
                        aria-required="true" required></textarea>
              <span class="error-msg" role="alert"></span>
            </div>

            <button type="submit" class="btn-ps-primary" aria-label="Send your message to Pixel Studio">
              Send Message →
            </button>

            <p class="required-note">
              <span class="required-asterisk" aria-hidden="true">*</span>
              Required fields. We respect your privacy and will never share your details.
            </p>
          </form>

          <!-- Social Links -->
          <div class="social-divider fade-in">
            <p class="mono-label">Find Us Online</p>

            <div class="d-flex justify-content-center gap-3 flex-wrap">
              <?php
              $socials = [
                ['LinkedIn','bi-linkedin','https://www.linkedin.com/in/jenish-gurung-7ba907326'],
                ['GitHub','bi-github','https://github.com'],
                ['Instagram','bi-instagram','https://instagram.com'],
                ['Behance','bi-behance','https://behance.net'],
                ['Dribbble','bi-dribbble','https://dribbble.com'],
              ];

              foreach ($socials as $s): ?>
              <a href="<?php echo $s[2]; ?>" target="_blank" rel="noopener noreferrer"
                 class="footer-social footer-social-inline"
                 aria-label="Visit our <?php echo $s[0]; ?> profile (opens in new tab)">
                <i class="bi <?php echo $s[1]; ?> social-icon" aria-hidden="true"></i>
              </a>
              <?php endforeach; ?>
            </div>

          </div>

        </div>
      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
