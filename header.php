<?php
/* ============================================================
   includes/header.php  —  Shared header + nav (every page)
   ============================================================ */
// Determine current page for active nav state
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Pixel Studio — A creative design portfolio showcasing UI/UX, branding, and web development work.">
  <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | Pixel Studio' : 'Pixel Studio — Design Portfolio'; ?></title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Base Stylesheet -->
  <link rel="stylesheet" href="css/style.css">
  <!-- Page-specific Styles (no inline styles) -->
  <link rel="stylesheet" href="css/pages.css">
</head>
<body>

<!-- SKIP TO MAIN CONTENT (Accessibility) -->
<a href="#mainContent" class="skip-link">Skip to main content</a>

<!-- ══════════════════════════════════════════════
     NAVBAR — appears on every page
     ══════════════════════════════════════════════ -->
<nav class="navbar navbar-expand-lg" role="navigation" aria-label="Main navigation">
  <div class="container">
    <a class="navbar-brand" href="index.php" aria-label="Pixel Studio Home">PIXEL<span class="brand-dot">.</span>STUDIO</a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMenu"
            aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-center gap-1">
        <li class="nav-item">
          <a class="nav-link <?php echo $currentPage==='index.php'?'active':''; ?>"
             href="index.php" aria-label="Home page">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $currentPage==='portfolio.php'?'active':''; ?>"
             href="portfolio.php" aria-label="Portfolio page">Portfolio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $currentPage==='services.php'?'active':''; ?>"
             href="services.php" aria-label="Services page">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $currentPage==='store.php'?'active':''; ?>"
             href="store.php" aria-label="Store / Blog page">Store</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $currentPage==='login.php'?'active':''; ?>"
             href="login.php" aria-label="Login or Register">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo $currentPage==='about.php'?'active':''; ?>"
             href="about.php" aria-label="About and Contact page">About</a>
        </li>
      </ul>
      <div class="ms-3 d-flex gap-2 align-items-center">
        <button id="ttsBtn" aria-label="Read page aloud using text to speech">🔊 Read Aloud</button>
        <button id="modeToggle" aria-label="Toggle dark and light mode">☽ Dark</button>
      </div>
    </div>
  </div>
</nav>
