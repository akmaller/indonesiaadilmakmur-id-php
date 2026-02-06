<?php
$site_name = "Indonesia Adil Makmur";
$site_url = "indonesiaadilmakmur.id";
$page_title = $page_title ?? $site_name;
$page_desc = $page_desc ?? "Indonesia Adil Makmur adalah inisiatif untuk mendorong pertumbuhan yang adil, inklusif, dan berkelanjutan di seluruh Nusantara.";
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>" />
  <title><?php echo htmlspecialchars($page_title); ?> | <?php echo htmlspecialchars($site_name); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="assets/style.css" />
  <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png" />
  <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png" />
  <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png" />
  <link rel="icon" href="/favicon.ico" />
  <link rel="shortcut icon" href="/favicon.ico" />
  <link rel="manifest" href="assets/favicon/site.webmanifest" />
</head>
<body>
  <div class="page">
    <header class="site-header" data-aos="fade-down">
      <div class="container header-inner">
        <a class="brand" href="/">
          <img class="brand-logo" src="assets/logo/logo-blue.svg" alt="<?php echo htmlspecialchars($site_name); ?> logo" />
          <span class="brand-text">
            <strong><?php echo htmlspecialchars($site_name); ?></strong>
            <small><?php echo htmlspecialchars($site_url); ?></small>
          </span>
        </a>
        <nav class="nav">
          <a href="/#tentang"><i class="fa-regular fa-compass"></i>Tentang</a>
          <a href="/#program"><i class="fa-solid fa-briefcase"></i>Program</a>
          <a href="/#dampak"><i class="fa-solid fa-chart-line"></i>Dampak</a>
          <a href="/#kontak"><i class="fa-regular fa-envelope"></i>Kontak</a>
        </nav>
        <a class="cta" href="/#kontak">Hubungi</a>
        <button class="menu-toggle" type="button" aria-controls="mobile-menu" aria-expanded="false" aria-label="Buka menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
      <div class="drawer-backdrop" data-drawer-close></div>
      <div class="mobile-drawer" id="mobile-menu" aria-hidden="true">
        <button class="drawer-close" type="button" aria-label="Tutup menu" data-drawer-close>
          <span></span>
          <span></span>
        </button>
        <nav class="mobile-nav">
          <a href="/#tentang" data-drawer-link><i class="fa-regular fa-compass"></i>Tentang</a>
          <a href="/#program" data-drawer-link><i class="fa-solid fa-briefcase"></i>Program</a>
          <a href="/#dampak" data-drawer-link><i class="fa-solid fa-chart-line"></i>Dampak</a>
          <a href="/#kontak" data-drawer-link><i class="fa-regular fa-envelope"></i>Kontak</a>
        </nav>
        <a class="cta" href="/#kontak" data-drawer-link>Hubungi</a>
      </div>
    </header>
    <main>
