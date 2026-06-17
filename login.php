<?php
/* ============================================================
   login.php  —  PAGE 5: SIGN IN / REGISTER
   Requirements: forms with JS validation, tabs toggle,
                 password strength meter (keydown event)
   ============================================================ */
$pageTitle = 'Login / Register';
include 'includes/header.php';
?>

<main id="mainContent">

  <section class="page-hero" aria-labelledby="loginHeroTitle">
    <div class="container">
      <p class="hero-tagline">Member Area</p>
      <h1 class="hero-title" id="loginHeroTitle">SIGN <span>IN</span></h1>
    </div>
  </section>

  <section class="py-5" aria-label="Authentication forms">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

          <!-- ── TAB SWITCHER ── -->
          <div class="auth-tab-wrap" role="tablist" aria-label="Switch between login and register">
            <button class="auth-tab-btn active" data-tab="loginPanel"
                    role="tab" aria-selected="true" aria-controls="loginPanel">
              Sign In
            </button>
            <button class="auth-tab-btn" data-tab="registerPanel"
                    role="tab" aria-selected="false" aria-controls="registerPanel">
              Register
            </button>
          </div>

          <div class="auth-box">

            <!-- ── LOGIN FORM ── -->
            <div id="loginPanel" class="auth-panel" role="tabpanel" aria-labelledby="loginTab">
              <h2 class="auth-heading">
                Welcome <span class="accent-red">Back</span>
              </h2>

              <div id="loginSuccess" class="auth-success" role="alert">
                ✅ Signed in successfully! Redirecting…
              </div>
              <div id="loginError" class="auth-error" role="alert" style="display:none;"></div>

              <form id="loginForm" novalidate aria-label="Sign in form">
                <div class="ps-form-group">
                  <label for="loginEmail">Email Address</label>
                  <input type="email" id="loginEmail" name="email"
                         placeholder="your@email.com"
                         autocomplete="email"
                         aria-required="true" required>
                  <span class="error-msg" role="alert"></span>
                </div>
                <div class="ps-form-group">
                  <label for="loginPass">Password</label>
                  <input type="password" id="loginPass" name="password"
                         placeholder="••••••••"
                         autocomplete="current-password"
                         aria-required="true" required>
                  <span class="error-msg" role="alert"></span>
                </div>
                <div class="auth-remember-row">
                  <label class="auth-remember-label">
                    <input type="checkbox" aria-label="Remember me on this device">
                    Remember me
                  </label>
                  <a href="#" class="auth-forgot-link"
                     aria-label="Reset your forgotten password">Forgot password?</a>
                </div>
                <button type="submit" class="btn-ps-primary w-100" aria-label="Sign in to your account">
                  Sign In →
                </button>
              </form>

              <p class="auth-switch-text">
                Don't have an account?
                <button onclick="document.querySelector('[data-tab=registerPanel]').click()"
                        class="auth-switch-btn"
                        aria-label="Switch to register form">Create one →</button>
              </p>
            </div>

            <!-- ── REGISTER FORM ── -->
            <div id="registerPanel" class="auth-panel auth-panel--hidden" role="tabpanel" aria-labelledby="registerTab">
              <h2 class="auth-heading">
                Create <span class="accent-cyan">Account</span>
              </h2>

              <div id="registerSuccess" class="auth-success" role="alert">
                ✅ Account created! You can now sign in.
              </div>
              <div id="registerError" class="auth-error" role="alert" style="display:none;"></div>

              <form id="registerForm" novalidate aria-label="Create new account form">
                <div class="ps-form-group">
                  <label for="regName">Full Name</label>
                  <input type="text" id="regName" name="name"
                         placeholder="Your full name"
                         autocomplete="name"
                         aria-required="true" required>
                  <span class="error-msg" role="alert"></span>
                </div>
                <div class="ps-form-group">
                  <label for="regEmail">Email Address</label>
                  <input type="email" id="regEmail" name="email"
                         placeholder="your@email.com"
                         autocomplete="email"
                         aria-required="true" required>
                  <span class="error-msg" role="alert"></span>
                </div>
                <div class="ps-form-group">
                  <label for="regPass">
                    Password <span class="strength-text-note">(min. 8 characters)</span>
                  </label>
                  <input type="password" id="regPass" name="password"
                         placeholder="Create a strong password"
                         autocomplete="new-password"
                         aria-required="true" required>
                  <span class="error-msg" role="alert"></span>
                  <!-- Password strength indicator -->
                  <div class="strength-wrap" aria-live="polite" aria-label="Password strength indicator">
                    <div class="strength-track">
                      <div id="strengthBar" class="strength-bar"></div>
                    </div>
                    <span id="strengthText" class="strength-text"></span>
                  </div>
                </div>
                <div class="ps-form-group">
                  <label for="regConfirm">Confirm Password</label>
                  <input type="password" id="regConfirm" name="confirm"
                         placeholder="Re-enter your password"
                         autocomplete="new-password"
                         aria-required="true" required>
                  <span class="error-msg" role="alert"></span>
                </div>
                <button type="submit" class="btn-ps-primary w-100" aria-label="Create your new account">
                  Create Account →
                </button>
              </form>

              <p class="auth-switch-text">
                Already have an account?
                <button onclick="document.querySelector('[data-tab=loginPanel]').click()"
                        class="auth-switch-btn"
                        aria-label="Switch to sign in form">Sign in →</button>
              </p>
            </div>

          </div><!-- /auth-box -->
        </div><!-- /col -->
      </div><!-- /row -->
    </div><!-- /container -->
  </section>

</main>

<!-- ── AUTH FETCH SCRIPTS ── -->
<script>
/* ════════════════════════════════
   REGISTER — sends data to includes/auth.php
   ════════════════════════════════ */
document.getElementById('registerForm').addEventListener('submit', function (e) {
  e.preventDefault();

  const name     = document.getElementById('regName').value.trim();
  const email    = document.getElementById('regEmail').value.trim();
  const password = document.getElementById('regPass').value;
  const confirm  = document.getElementById('regConfirm').value;
  const errorBox = document.getElementById('registerError');
  const successBox = document.getElementById('registerSuccess');

  // Hide previous messages
  errorBox.style.display   = 'none';
  successBox.style.display = 'none';

  // Basic frontend validation
  if (!name || !email || !password || !confirm) {
    errorBox.textContent = '⚠ Please fill in all fields.';
    errorBox.style.display = 'block';
    return;
  }
  if (password.length < 8) {
    errorBox.textContent = '⚠ Password must be at least 8 characters.';
    errorBox.style.display = 'block';
    return;
  }
  if (password !== confirm) {
    errorBox.textContent = '⚠ Passwords do not match.';
    errorBox.style.display = 'block';
    return;
  }

  // Send to backend
  const formData = new FormData();
  formData.append('action',   'register');
  formData.append('name',     name);
  formData.append('email',    email);
  formData.append('password', password);

  fetch('includes/auth.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        successBox.textContent  = '✅ ' + data.message;
        successBox.style.display = 'block';
        document.getElementById('registerForm').reset();
        // Switch to login tab after 2 seconds
        setTimeout(() => {
          document.querySelector('[data-tab=loginPanel]').click();
        }, 2000);
      } else {
        errorBox.textContent   = '❌ ' + data.message;
        errorBox.style.display = 'block';
      }
    })
    .catch(() => {
      errorBox.textContent   = '❌ Something went wrong. Please try again.';
      errorBox.style.display = 'block';
    });
});

/* ════════════════════════════════
   LOGIN — sends data to includes/auth.php
   ════════════════════════════════ */
document.getElementById('loginForm').addEventListener('submit', function (e) {
  e.preventDefault();

  const email    = document.getElementById('loginEmail').value.trim();
  const password = document.getElementById('loginPass').value;
  const errorBox = document.getElementById('loginError');
  const successBox = document.getElementById('loginSuccess');

  // Hide previous messages
  errorBox.style.display   = 'none';
  successBox.style.display = 'none';

  if (!email || !password) {
    errorBox.textContent   = '⚠ Please enter your email and password.';
    errorBox.style.display = 'block';
    return;
  }

  // Send to backend
  const formData = new FormData();
  formData.append('action',   'login');
  formData.append('email',    email);
  formData.append('password', password);

  fetch('includes/auth.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        successBox.style.display = 'block';
        setTimeout(() => { window.location.href = 'index.php'; }, 1500);
      } else {
        errorBox.textContent   = '❌ ' + data.message;
        errorBox.style.display = 'block';
      }
    })
    .catch(() => {
      errorBox.textContent   = '❌ Something went wrong. Please try again.';
      errorBox.style.display = 'block';
    });
});
</script>

<?php include 'includes/footer.php'; ?>
