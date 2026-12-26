<?php
// [SEO Optimization] Title optimized to convey brand authority and KSA location within search snippet limits
$pageTitle = "Fath Creative - Exhibition and Branding Company Saudi Arabia";

// [SEO Optimization] Meta description under 160 characters containing key search terms and USP for rich snippet search results
$pageDescription = "Scale your brand with Fath Creative, Premier branding & marketing agency Saudi Arabia’s. 300+ projects and 120+ events managed across Riyadh, Jeddah & KSA.";

// [SEO Optimization] Relevant high-intent keywords to improve indexability
$pageKeywords = "Exhibition Stands Saudi Arabia, Brand Activations, Kiosks, 3D Exhibition Design, Event Production Saudi Arabia, Fath Creative";

// [Core Web Vitals - Performance & LCP] Inline critical CSS for above-the-fold assets to allow instant rendering of the hero section
$criticalCSS = '
/* Outfit Google Font preload fallback for fast typography load */
@font-face {
  font-family: "Outfit";
  font-style: normal;
  font-weight: 400 900;
  font-display: swap;
  src: local("Outfit"), local("Outfit-Regular");
}

/* Base resets & structural styles */
body {
    margin: 0;
    font-family: "Outfit", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, sans-serif;
    background-color: #0c0914;
    color: #ffffff;
    overflow-x: hidden;
}

header {
    position: absolute;
    width: 100%;
    top: 0;
    left: 0;
    z-index: 999;
}

.td-header-height {
    min-height: 90px;
}

.tdmobile__menu {
    position: fixed;
    right: 0;
    top: 0;
    width: 350px;
    max-width: 100%;
    height: 100%;
    z-index: 9991;
    transform: translateX(101%);
    display: block;
}

.d-none { display: none !important; }
.d-flex { display: flex !important; }
.align-items-center { align-items: center !important; }
.justify-content-between { justify-content: space-between !important; }
.justify-content-end { justify-content: flex-end !important; }
.tdmenu__wrap { display: flex; align-items: center; justify-content: space-between; }
.logo img, .nav-logo img { max-width: 150px; height: auto; }

.container, .container-fluid, .container-1680 {
    width: 100%;
    padding-right: 15px;
    padding-left: 15px;
    margin-right: auto;
    margin-left: auto;
}
.container-1680 { max-width: 1680px; }

@media (min-width: 576px) { .container { max-width: 540px; } }
@media (min-width: 768px) { .container { max-width: 720px; } }
@media (min-width: 992px) { .container { max-width: 960px; } }
@media (min-width: 1200px) { .container { max-width: 1140px; } }

.row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -15px;
    margin-left: -15px;
}

.col-6 { position: relative; width: 50%; flex: 0 0 50%; max-width: 50%; padding-right: 15px; padding-left: 15px; }
.col-lg-6, .col-lg-10 { position: relative; width: 100%; padding-right: 15px; padding-left: 15px; }
.col-xl-9, .col-xl-10, .col-xl-3, .col-xxl-9, .col-xxl-3 { position: relative; width: 100%; padding-right: 15px; padding-left: 15px; }

@media (min-width: 992px) {
    .col-lg-6 { flex: 0 0 50%; max-width: 50%; }
    .col-lg-10 { flex: 0 0 83.333333%; max-width: 83.333333%; }
    .d-lg-block { display: block !important; }
    .d-lg-none { display: none !important; }
}
@media (max-width: 991.98px) {
    .d-lg-block { display: none !important; }
}
@media (min-width: 1200px) {
    .col-xl-9, .col-xxl-9 { flex: 0 0 75%; max-width: 75%; }
    .col-xl-3, .col-xxl-3 { flex: 0 0 25%; max-width: 25%; }
    .col-xl-10 { flex: 0 0 83.333333%; max-width: 83.333333%; }
    .d-xl-flex { display: flex !important; }
    .d-xl-block { display: block !important; }
    .d-xl-none { display: none !important; }
}
@media (max-width: 1199.98px) {
    .d-xl-flex { display: none !important; }
    .d-xl-block { display: none !important; }
}

.align-items-end {
    align-items: flex-end;
}

.d-inline-block {
    display: inline-block;
}

.mb-10 { margin-bottom: 10px; }
.mb-35 { margin-bottom: 35px; }
.mb-40 { margin-bottom: 40px; }

/* Hero Zoom & Slider Layout (Critical Above-the-Fold Styles) */
.td-hero-area {
    position: relative;
    overflow: hidden;
    height: 95vh;
    min-height: 600px;
    background: #000;
}

.swiper-container {
    margin-left: auto;
    margin-right: auto;
    position: relative;
    overflow: hidden;
    list-style: none;
    padding: 0;
    z-index: 1;
}

.td-hero-3-zoom {
    width: 100%;
    height: 100%;
}

.swiper-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
    z-index: 1;
    display: flex;
    transition-property: transform;
    box-sizing: content-box;
}

.swiper-slide {
    flex-shrink: 0;
    width: 100%;
    height: 100%;
    position: relative;
    transition-property: transform;
}

.td-hero-3-item {
    height: 100vh;
    min-height: 600px;
    display: flex;
    align-items: center;
    position: relative;
}

.td-hero-3-bg {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    z-index: -1;
}

.td-hero-3-spacing {
    padding-top: 150px;
}

.td-hero-3-content {
    position: relative;
    z-index: 2;
}

.td-hero-3-title {
    font-size: 60px;
    font-weight: 800;
    line-height: 1.1;
    color: #fff;
    margin-bottom: 35px;
    text-transform: capitalize;
}

@media (max-width: 768px) {
    .td-hero-3-title { font-size: 32px; }
    #hero-bg-1 { background-image: linear-gradient(rgb(0 0 0 / 54%), rgba(0, 0, 0, 0.7)), url("assets/img/banner1-mobile.webp") !important; }
    #hero-bg-2 { background-image: linear-gradient(rgb(0 0 0 / 54%), rgba(0, 0, 0, 0.7)), url("assets/img/banner2-mobile.webp") !important; }
    #hero-bg-3 { background-image: linear-gradient(rgb(0 0 0 / 54%), rgba(0, 0, 0, 0.7)), url("assets/img/banner3-mobile.webp") !important; }
}

.td-hero-3-subtitle {
    font-size: 18px;
    line-height: 1.6;
    color: #e2d9f3;
    max-width: 700px;
}

.td-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 15px 35px;
    border-radius: 5px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #7935f9 0%, #9b5ffb 100%);
    color: #fff;
}

.td-btn-3-border {
    background: transparent;
    border: 2px solid #fff;
}

/* [Lighthouse Performance Optimization] Instruct modern browsers to skip rendering offscreen images */
img {
    height: auto;
    max-width: 100%;
    content-visibility: auto;
}
';

?>
<?php
// Enforce 301 canonical redirects for direct .php requests (solves Google Analytics & SEO URL duplication)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !empty($_SERVER['REQUEST_URI'])) {
    $reqPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $reqQuery = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
    $qs = $reqQuery ? '?' . $reqQuery : '';

    if ($reqPath && strpos($reqPath, '/adminpanel/') === false) {
        if (preg_match('#/index\.php$#i', $reqPath)) {
            $target = preg_replace('#/index\.php$#i', '/', $reqPath) . $qs;
            header("Location: " . $target, true, 301);
            exit();
        } elseif (preg_match('#\.php$#i', $reqPath)) {
            $target = preg_replace('#\.php$#i', '', $reqPath) . $qs;
            header("Location: " . $target, true, 301);
            exit();
        }
    }
}
?>
<!doctype html>
<html class="no-js" lang="en">

<!-- Mirrored from html.themegenix.com/evente/# by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 13 Mar 2026 07:25:14 GMT -->

<head>
    <meta charset="utf-8">
    <?php
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $domainName = $_SERVER['HTTP_HOST'];
    // Use SCRIPT_NAME to prevent PATH_INFO from polluting the base path
    $scriptPath = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
    $basePath = dirname($scriptPath);
    // Normalize Windows backslashes and root path
    $basePath = str_replace('\\', '/', $basePath);
    // Ensure base resolves to website root even when served from /blogs/ or subfolders
    $basePath = preg_replace('#/(blogs|projects|adminpanel)(/.*)?$#i', '', $basePath);
    if ($basePath === '/' || $basePath === '\\' || $basePath === '.') { $basePath = ''; }
    $baseUrl = $protocol . $domainName . $basePath . '/';
    ?>
    <base href="<?php echo $baseUrl; ?>">
     <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-5K5MVRW9');</script>
    <!-- End Google Tag Manager -->
    <?php if ((isset($slug) && $slug === 'saudi-food-show-2026') || (isset($_GET['slug']) && $_GET['slug'] === 'saudi-food-show-2026') || (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'saudi-food-show-2026') !== false)): ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18376215213"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'AW-18376215213');
    </script>
    <?php endif; ?>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>
        <?php echo isset($pageTitle) ? $pageTitle : "Best Sticker Branding & Exhibition Stand Company in Saudi Arabia | FATH"; ?>
    </title>
    <meta name="description"
        content="<?php echo isset($pageDescription) ? $pageDescription : "Fath Creative is a forward-thinking agency redefining how brands connect with audiences across the Middle East. We specialize in creative exhibition stands, sticker branding, and event management."; ?>">
    <meta name="keywords"
        content="<?php echo isset($pageKeywords) ? $pageKeywords : "Sticker Branding Saudi Arabia, Exhibition Stand Company Riyadh, Event Management Jeddah, 3D Design Services, Kiosks, Brand Activations"; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Critical CSS (above-the-fold styles) -->
    <?php if (isset($criticalCSS)): ?>
        <style>
            <?php echo $criticalCSS; ?>
        </style>
    <?php else: ?>
        <style>
            body {
                margin: 0;
                font-family: system-ui, sans-serif;
            }

            header {
                position: absolute;
                width: 100%;
                top: 0;
                left: 0;
                z-index: 999;
            }

            .td-header-height {
                min-height: 90px;
            }

            .tdmobile__menu {
                position: fixed;
                right: 0;
                top: 0;
                width: 350px;
                max-width: 100%;
                height: 100%;
                z-index: 9991;
                transform: translateX(101%);
                display: block;
            }

            .d-none { display: none !important; }
            .d-flex { display: flex !important; }
            .align-items-center { align-items: center !important; }
            .justify-content-between { justify-content: space-between !important; }
            .justify-content-end { justify-content: flex-end !important; }
            .tdmenu__wrap { display: flex; align-items: center; justify-content: space-between; }
            .logo img, .nav-logo img, .offCanvas__logo img { max-width: 150px; height: auto; }

            .container, .container-fluid, .container-1680 {
                width: 100%;
                padding-right: 15px;
                padding-left: 15px;
                margin-right: auto;
                margin-left: auto;
            }
            .container-1680 { max-width: 1680px; }

            .row {
                display: flex;
                flex-wrap: wrap;
                margin-right: -15px;
                margin-left: -15px;
            }

            .col-6 { position: relative; width: 50%; flex: 0 0 50%; max-width: 50%; padding-right: 15px; padding-left: 15px; }
            .col-lg-6 { position: relative; width: 100%; padding-right: 15px; padding-left: 15px; }
            .col-xxl-9, .col-xl-9 { position: relative; width: 100%; padding-right: 15px; padding-left: 15px; }
            .col-xxl-3, .col-xl-3 { position: relative; width: 100%; padding-right: 15px; padding-left: 15px; }

            @media (min-width: 992px) {
                .col-lg-6 { flex: 0 0 50%; max-width: 50%; }
                .d-lg-block { display: block !important; }
                .d-lg-none { display: none !important; }
            }
            @media (max-width: 991.98px) {
                .d-lg-block { display: none !important; }
            }
            @media (min-width: 1200px) {
                .col-xl-9, .col-xxl-9 { flex: 0 0 75%; max-width: 75%; }
                .col-xl-3, .col-xxl-3 { flex: 0 0 25%; max-width: 25%; }
                .d-xl-flex { display: flex !important; }
                .d-xl-block { display: block !important; }
                .d-xl-none { display: none !important; }
            }
            @media (max-width: 1199.98px) {
                .d-xl-flex { display: none !important; }
                .d-xl-block { display: none !important; }
            }
        </style>
    <?php endif; ?>
    <!-- Mobile Fixes CSS -->
    <?php if (basename($_SERVER['PHP_SELF']) == 'index.php' || $_SERVER['REQUEST_URI'] == '/' || $_SERVER['REQUEST_URI'] == '/index.php'): ?>
        <!-- Preload LCP Hero background image for 100% Core Web Vitals LCP optimization -->
        <link rel="preload" href="assets/img/banner1-mobile.webp" as="image" type="image/webp" fetchpriority="high" media="(max-width: 767px)">
        <link rel="preload" href="assets/img/banner1.webp" as="image" type="image/webp" fetchpriority="high" media="(min-width: 768px)">
    <?php endif; ?>
    <?php if (isset($heroImagePreload) && !empty($heroImagePreload)): ?>
        <!-- Preload LCP project hero image -->
        <link rel="preload" href="<?php echo $heroImagePreload; ?>" as="image" fetchpriority="high">
    <?php endif; ?>

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title"
        content="<?php echo isset($pageTitle) ? $pageTitle : "Fath Creative | Leading Exhibition Stand & Branding Agency"; ?>">
    <meta property="og:description"
        content="<?php echo isset($pageDescription) ? $pageDescription : "Fath Creative provides innovative exhibition stands, creative branding, and event management solutions."; ?>">
    <meta property="og:image" content="assets/img/logo/favicon.webp">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title"
        content="<?php echo isset($pageTitle) ? $pageTitle : "Fath Creative | Leading Exhibition Stand & Branding Agency"; ?>">
    <meta property="twitter:description"
        content="<?php echo isset($pageDescription) ? $pageDescription : "Fath Creative provides innovative exhibition stands, creative branding, and event management solutions."; ?>">
    <meta property="twitter:image" content="assets/img/logo/fath-logo.webp">

    <link rel="icon" type="image/png" href="assets/img/logo/favicon.webp" media="(prefers-color-scheme: light)">
    <link rel="icon" type="image/png" href="assets/img/logo/favicon.webp" media="(prefers-color-scheme: dark)">
    <link rel="shortcut icon" type="image/png" href="assets/img/logo/favicon.webp">
    <!-- Place favicon.ico in the root directory -->

    <!-- Preconnect -->
    <link rel="preconnect" href="https://code.jquery.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Google Fonts (Non-blocking) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"></noscript>

    <!-- Critical Stylesheets -->
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/default.css">

    <!-- Non-critical Stylesheets (Deferred for Page Speed & SEO) -->
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="assets/css/flaticon_mycollection.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="assets/css/animate.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="assets/css/magnific-popup.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="assets/css/odometer.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
        <link rel="stylesheet" href="assets/css/flaticon_mycollection.css">
        <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
        <link rel="stylesheet" href="assets/css/animate.min.css">
        <link rel="stylesheet" href="assets/css/magnific-popup.css">
        <link rel="stylesheet" href="assets/css/odometer.css">
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    </noscript>

    <!-- Google Site Verification -->
    <meta name="google-site-verification" content="BVb2Ee9GLAHpQeCW0n8G1fDAMKKLEvZIckjVZ_Nf_CQ">

    <!-- Canonical Tag -->
    <?php
    if (isset($canonicalUrl) && !empty($canonicalUrl)) {
        $canonical_url = $canonicalUrl;
    } else {
        // Generate strictly self-referencing canonical URL
        $current_uri = $_SERVER['REQUEST_URI'];
        // Remove local XAMPP subdirectory if present for local testing, but keep the exact path and extension
        $current_uri = str_replace('/Fath/', '/', $current_uri);
        $current_uri = str_replace('/FathCreative/', '/', $current_uri);

        // Format the final canonical URL
        if ($current_uri === '/index.php' || $current_uri === '/index' || $current_uri === '/' || $current_uri === '') {
            $canonical_url = "https://www.fathcreative.com/";
        } else {
            // Strip .php extension from canonical URL to prevent duplicate indexation
            $clean_uri = preg_replace('/\.php$/i', '', $current_uri);
            $canonical_url = "https://www.fathcreative.com" . $clean_uri;
        }
    }
    ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">

    <?php if (basename($_SERVER['PHP_SELF']) == 'contact.php' || basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
        <!-- Local Business Schema for Home + Contact Page -->
        <script type="application/ld+json">
            {
              "@context": "https://schema.org",
              "@type": "LocalBusiness",
              "name": "Fath Creative",
              "image": "https://fathcreative.com/assets/img/logo/logo-black.png",
              "@id": "",
              "url": "https://www.fathcreative.com/",
              "telephone": "+966 5000 82828",
              "address": {
                "@type": "PostalAddress",
                "streetAddress": "Al Khabara, Al-Baghdadiyah Al-Gharbiyah",
                "addressLocality": "Jeddah",
                "postalCode": "",
                "addressCountry": "SA"
              }
            }
            </script>
    <?php endif; ?>
<style>

/* Services Mega Menu */
#header-sticky {
	position: relative;
}

#header-sticky .col-xxl-9,
#header-sticky .tdmenu__wrap,
#header-sticky .tdmenu__nav,
#header-sticky .tdmenu__navbar-wrap,
#header-sticky .tdmenu__navbar-wrap > ul,
#header-sticky li.td-has-mega-menu {
	position: static !important;
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu > .td-mega-menu {
	left: 0;
	right: 0;
	margin-left: auto;
	margin-right: auto;
	width: min(1240px, calc(100vw - 40px));
	min-width: 0;
	padding: 20px 26px 0;
	border-radius: 16px;
	background: var(--td-common-white, #ffffff);
	border: 1px solid rgba(15, 23, 42, 0.07);
	box-shadow: 0 24px 60px rgba(15, 23, 42, 0.14);
	transform: scale(1, 0);
	transform-origin: top center;
	max-height: calc(100vh - 100px);
	overflow-y: auto;
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu:hover > .td-mega-menu {
	transform: scale(1);
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu .td-mega-grid {
	display: grid;
	grid-template-columns: repeat(4, minmax(0, 1fr));
	gap: 28px 36px;
	padding-bottom: 24px;
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu .td-mega-col {
	min-width: 0;
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu a.td-mega-cat {
	display: flex;
	align-items: center;
	justify-content: flex-start;
	padding: 0 0 10px 0;
	margin: 0 0 12px 0;
	border-bottom: 1px solid rgba(15, 23, 42, 0.08);
	font-weight: 600;
	font-size: 14.5px;
	line-height: 1.3;
	color: var(--td-common-black, #1c1d20);
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu a.td-mega-cat:hover {
	color: var(--td-theme-secondary, #8555df);
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu .td-mega-list {
	list-style: none;
	padding: 0;
	margin: 0;
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu .td-mega-list li + li {
	margin-top: 2px;
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu .td-mega-list li a {
	display: block;
	padding: 6px 0;
	margin: 0;
	font-size: 13px;
	font-weight: 400;
	line-height: 1.45;
	color: var(--td-common-black, #1c1d20);
	opacity: 0.82;
	transition: color 0.2s ease, opacity 0.2s ease, transform 0.2s ease;
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu .td-mega-list li a:hover {
	opacity: 1;
	color: var(--td-theme-secondary, #8555df);
	transform: translateX(3px);
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu li.td-mega-footer {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 16px;
	margin: 0 -26px;
	padding: 12px 26px;
	background: #f8f9fc;
	border-top: 1px solid rgba(15, 23, 42, 0.07);
	border-radius: 0 0 16px 16px;
	font-size: 13px;
	color: #64748b;
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu li.td-mega-footer a.td-mega-all-link {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 0;
	margin: 0;
	font-weight: 600;
	font-size: 13.5px;
	color: var(--td-theme-secondary, #8555df);
	white-space: nowrap;
}

.tdmenu__navbar-wrap > ul > li.td-has-mega-menu li.td-mega-footer a.td-mega-all-link:hover {
	color: var(--td-theme-primary, #7935f9);
	text-decoration: underline;
}

/* Mobile Menu Fallback for Mega Menu */
.tdmobile__menu .td-mega-grid {
	display: block;
	padding: 0;
}

.tdmobile__menu .td-mega-col {
	padding: 6px 15px 8px 25px;
	border-bottom: 1px solid rgba(0, 0, 0, 0.06);
}

.tdmobile__menu a.td-mega-cat {
	display: block;
	font-weight: 600;
	padding: 6px 0;
}

.tdmobile__menu .td-mega-list {
	list-style: none;
	padding: 0 0 6px 12px;
	margin: 0;
}

.tdmobile__menu .td-mega-list li a {
	display: block;
	padding: 4px 0;
	font-size: 13px;
}

.tdmobile__menu li.td-mega-footer {
	display: none;
}

/* Get a Free Quote Popup Modal */
.fath-quote-overlay {
	position: fixed;
	inset: 0;
	background: rgba(10, 8, 22, 0.72);
	backdrop-filter: blur(6px);
	-webkit-backdrop-filter: blur(6px);
	z-index: 999999;
	display: flex;
	align-items: center;
	justify-content: center;
	padding: 20px;
	opacity: 0;
	visibility: hidden;
	transition: opacity 0.28s ease, visibility 0.28s ease;
}

.fath-quote-overlay.active {
	opacity: 1;
	visibility: visible;
}

.fath-quote-card {
	width: 100%;
	max-width: 680px;
	max-height: 92vh;
	overflow-y: auto;
	background: #ffffff;
	border-radius: 20px;
	box-shadow: 0 28px 70px rgba(10, 8, 22, 0.45);
	transform: translateY(16px) scale(0.97);
	transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
	font-family: inherit;
}

.fath-quote-overlay.active .fath-quote-card {
	transform: translateY(0) scale(1);
}

.fath-quote-header {
	position: relative;
	padding: 28px 32px 24px;
	background: radial-gradient(circle at 85% 20%, rgba(133, 85, 223, 0.45) 0%, rgba(20, 15, 36, 0) 55%),
	            linear-gradient(135deg, #1a1030 0%, #2d1b54 100%);
	color: #ffffff;
}

.fath-quote-close {
	position: absolute;
	top: 18px;
	right: 18px;
	width: 36px;
	height: 36px;
	border-radius: 50%;
	border: 1px solid rgba(255, 255, 255, 0.16);
	background: rgba(255, 255, 255, 0.1);
	color: #ffffff;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	font-size: 16px;
	cursor: pointer;
	transition: background 0.2s ease, transform 0.2s ease;
}

.fath-quote-close:hover {
	background: var(--td-theme-secondary, #8555df);
	border-color: var(--td-theme-secondary, #8555df);
	transform: rotate(90deg);
}

.fath-quote-eyebrow {
	display: inline-flex;
	align-items: center;
	gap: 7px;
	font-size: 11.5px;
	font-weight: 600;
	letter-spacing: 0.08em;
	color: #cbb3f9;
	margin-bottom: 6px;
}

.fath-quote-title {
	margin: 0 0 6px;
	font-size: 26px;
	font-weight: 700;
	line-height: 1.2;
	color: #ffffff;
}

.fath-quote-subtitle {
	margin: 0;
	font-size: 14px;
	color: rgba(255, 255, 255, 0.8);
}

.fath-quote-body {
	padding: 24px 32px 28px;
}

.fath-quote-grid {
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 16px 18px;
}

.fath-quote-field {
	display: flex;
	flex-direction: column;
}

.fath-quote-field label {
	font-size: 13px;
	font-weight: 600;
	color: var(--td-common-black, #1c1d20);
	margin-bottom: 6px;
}

.fath-quote-field label .req {
	color: #ef4444;
}

.fath-quote-field input,
.fath-quote-field select,
.fath-quote-field textarea {
	width: 100%;
	padding: 10px 14px;
	font-size: 14px;
	color: var(--td-common-black, #1c1d20);
	background: #ffffff;
	border: 1.5px solid #e2e8f0;
	border-radius: 10px;
	outline: none;
	transition: border-color 0.2s ease, box-shadow 0.2s ease;
	font-family: inherit;
}

.fath-quote-field input:focus,
.fath-quote-field select:focus,
.fath-quote-field textarea:focus {
	border-color: var(--td-theme-secondary, #8555df);
	box-shadow: 0 0 0 3px rgba(133, 85, 223, 0.18);
}

.fath-quote-field textarea {
	resize: vertical;
	min-height: 88px;
}

.fath-quote-consent {
	display: flex;
	align-items: flex-start;
	gap: 10px;
	margin: 16px 0 18px;
	font-size: 13px;
	color: #475569;
	cursor: pointer;
}

.fath-quote-consent input[type="checkbox"] {
	width: 16px;
	height: 16px;
	margin-top: 2px;
	accent-color: var(--td-theme-secondary, #8555df);
	flex-shrink: 0;
}

.fath-quote-consent a {
	color: var(--td-theme-secondary, #8555df);
	font-weight: 500;
	text-decoration: underline;
}

.fath-quote-status {
	font-size: 13.5px;
	border-radius: 8px;
	margin-bottom: 12px;
	display: none;
}

.fath-quote-status.is-success {
	display: block;
	padding: 10px 14px;
	background: #ecfdf5;
	color: #065f46;
	border: 1px solid #a7f3d0;
}

.fath-quote-status.is-error {
	display: block;
	padding: 10px 14px;
	background: #fef2f2;
	color: #991b1b;
	border: 1px solid #fecaca;
}

.fath-quote-submit {
	width: 100%;
	padding: 14px 24px;
	border: none;
	border-radius: 999px;
	background: var(--td-theme-secondary, #8555df);
	color: #ffffff;
	font-size: 15px;
	font-weight: 600;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	gap: 10px;
	cursor: pointer;
	box-shadow: 0 10px 24px rgba(133, 85, 223, 0.32);
	transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
}

.fath-quote-submit:hover {
	background: var(--td-theme-primary, #7935f9);
	transform: translateY(-1px);
	box-shadow: 0 14px 28px rgba(121, 53, 249, 0.38);
}

.fath-quote-submit:disabled {
	opacity: 0.7;
	cursor: not-allowed;
	transform: none;
}

@media (max-width: 575px) {
	.fath-quote-header {
		padding: 22px 20px 18px;
	}
	.fath-quote-body {
		padding: 20px;
	}
	.fath-quote-grid {
		grid-template-columns: 1fr;
		gap: 12px;
	}
}

/* Homepage Tagline Banner (Create Produce Impress) */
.fath-tagline-banner {
	background: linear-gradient(135deg, #7935f9 0%, #9b5ffb 50%, #c488f9 100%);
	padding: 0;
	position: relative;
	z-index: 3;
	display: flow-root;
}

.fath-tagline-banner .td-countdown-3-wrap {
	background: var(--td-theme-secondary, #8555df);
	border-radius: 20px;
	padding: 36px 40px;
	margin-top: -75px;
	margin-bottom: 0;
	box-shadow: 0 12px 50px 0 rgba(0, 0, 0, 0.15);
}

@media (max-width: 575px) {
	.fath-tagline-banner .td-countdown-3-wrap {
		padding: 24px 14px;
		margin-top: -55px;
		margin-bottom: 0;
	}
}

@media (max-width: 767px) {
	.td-feature-area {
		padding-bottom: 30px !important;
	}
	.td-about-area {
		padding-top: 40px !important;
	}
}

.fath-tagline-heading {
	display: flex;
	flex-wrap: nowrap;
	justify-content: center;
	align-items: center;
	gap: clamp(8px, 2.5vw, 36px);
	margin: 0 auto 16px;
	font-size: clamp(16px, 4.4vw, 48px);
	font-weight: 800;
	letter-spacing: 0.04em;
	line-height: 1.15;
	color: #ffffff;
	text-transform: uppercase;
	white-space: nowrap;
}

.fath-tagline-heading .fath-tagline-accent {
	color: #240b52;
}

.fath-tagline-divider {
	width: min(760px, 92%);
	height: 1.5px;
	margin: 0 auto 16px;
	background: rgba(255, 255, 255, 0.45);
}

.fath-tagline-sub {
	display: flex;
	flex-wrap: nowrap;
	justify-content: center;
	align-items: center;
	gap: clamp(5px, 1.5vw, 18px);
	margin: 0;
	font-size: clamp(9.5px, 2.5vw, 15px);
	font-weight: 400;
	letter-spacing: clamp(0.06em, 0.3vw, 0.22em);
	color: rgba(255, 255, 255, 0.9);
	text-transform: uppercase;
	white-space: nowrap;
}

.fath-tagline-sub .sep {
	color: rgba(255, 255, 255, 0.65);
	letter-spacing: 0;
}

/* Our Projects Slider */
.fath-projects-swiper {
	overflow: hidden;
	padding: 6px 4px 10px;
}

.fath-projects-swiper .td-schedule-3-wrap {
	margin-bottom: 0 !important;
}

.fath-projects-nav {
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 18px;
	margin-top: 28px;
}

.fath-proj-prev,
.fath-proj-next {
	width: 44px;
	height: 44px;
	border-radius: 50%;
	border: 1.5px solid rgba(133, 85, 223, 0.35);
	background: #ffffff;
	color: var(--td-theme-secondary, #8555df);
	display: inline-flex;
	align-items: center;
	justify-content: center;
	font-size: 16px;
	cursor: pointer;
	box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
	transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
}

.fath-proj-prev:hover,
.fath-proj-next:hover {
	background: var(--td-theme-secondary, #8555df);
	border-color: var(--td-theme-secondary, #8555df);
	color: #ffffff;
	transform: translateY(-1px);
}

.fath-proj-pagination {
	width: auto !important;
	display: flex;
	align-items: center;
	gap: 8px;
}

.fath-proj-pagination .swiper-pagination-bullet {
	width: 10px;
	height: 10px;
	background: rgba(133, 85, 223, 0.28);
	opacity: 1;
	border-radius: 999px;
	transition: width 0.25s ease, background 0.25s ease;
	margin: 0 !important;
}

.fath-proj-pagination .swiper-pagination-bullet-active {
	width: 26px;
	background: var(--td-theme-secondary, #8555df);
}

/* Homepage Latest Blog Grid */
.fath-home-blog-area {
	background: #f8f9fc;
}

.fath-home-blog-card {
	background: #ffffff;
	border-radius: 18px;
	overflow: hidden;
	border: 1px solid rgba(15, 23, 42, 0.06);
	box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
	height: 100%;
	display: flex;
	flex-direction: column;
	transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.fath-home-blog-card:hover {
	transform: translateY(-5px);
	box-shadow: 0 20px 44px rgba(133, 85, 223, 0.14);
}

.fath-home-blog-thumb {
	display: block;
	overflow: hidden;
	aspect-ratio: 16 / 10;
}

.fath-home-blog-thumb img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	transition: transform 0.4s ease;
}

.fath-home-blog-card:hover .fath-home-blog-thumb img {
	transform: scale(1.05);
}

.fath-home-blog-body {
	padding: 22px 24px 24px;
	display: flex;
	flex-direction: column;
	flex: 1;
}

.fath-home-blog-date {
	display: inline-flex;
	align-items: center;
	gap: 7px;
	font-size: 13px;
	font-weight: 500;
	color: var(--td-theme-secondary, #8555df);
	margin-bottom: 10px;
}

.fath-home-blog-title {
	font-size: 19px;
	font-weight: 700;
	line-height: 1.38;
	margin: 0 0 16px;
	color: var(--td-common-black, #1c1d20);
	flex: 1;
}

.fath-home-blog-title a {
	color: inherit;
	transition: color 0.2s ease;
}

.fath-home-blog-title a:hover {
	color: var(--td-theme-secondary, #8555df);
}

.fath-home-blog-link {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	font-size: 14px;
	font-weight: 600;
	color: var(--td-theme-secondary, #8555df);
}

.fath-home-blog-link:hover {
	color: var(--td-theme-primary, #7935f9);
}

.fath-home-blog-link i {
	transition: transform 0.2s ease;
}

.fath-home-blog-link:hover i {
	transform: translateX(4px);
}

/* Where We Work / Saudi Arabia Locations Section */
.fath-locations-area {
	position: relative;
	background: var(--td-theme-secondary, #8555df);
	color: #ffffff;
	overflow: hidden;
}

.fath-locations-badge {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	padding: 6px 16px;
	border-radius: 999px;
	background: rgba(255, 255, 255, 0.16);
	border: 1px solid rgba(255, 255, 255, 0.35);
	color: #ffffff;
	font-size: 12px;
	font-weight: 600;
	letter-spacing: 0.08em;
	margin-bottom: 18px;
}

.fath-locations-title {
	color: #ffffff;
	font-size: clamp(28px, 3.2vw, 42px);
	font-weight: 700;
	line-height: 1.2;
	margin: 0 0 14px;
}

.fath-locations-subtitle {
	color: rgba(255, 255, 255, 0.9);
	font-size: 15.5px;
	line-height: 1.6;
	max-width: 680px;
	margin: 0 auto;
}

.fath-loc-card {
	background: rgba(20, 12, 42, 0.24);
	border: 1px solid rgba(255, 255, 255, 0.22);
	border-radius: 18px;
	padding: 28px;
	height: 100%;
	display: flex;
	flex-direction: column;
	transition: transform 0.25s ease, border-color 0.25s ease, background 0.25s ease;
}

.fath-loc-card:hover {
	transform: translateY(-4px);
	background: rgba(20, 12, 42, 0.36);
	border-color: rgba(255, 255, 255, 0.45);
}

.fath-loc-icon {
	width: 44px;
	height: 44px;
	border-radius: 12px;
	background: #ffffff;
	color: var(--td-theme-secondary, #8555df);
	display: inline-flex;
	align-items: center;
	justify-content: center;
	font-size: 18px;
	margin-bottom: 22px;
	box-shadow: 0 8px 20px rgba(20, 12, 42, 0.2);
}

.fath-loc-name {
	color: #ffffff;
	font-size: 20px;
	font-weight: 700;
	margin: 0 0 10px;
}

.fath-loc-desc {
	color: rgba(255, 255, 255, 0.88);
	font-size: 14px;
	line-height: 1.65;
	margin: 0 0 18px;
	flex: 1;
}

.fath-loc-primary-link {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	color: #ffffff;
	font-size: 13.5px;
	font-weight: 600;
	transition: color 0.2s ease, gap 0.2s ease, opacity 0.2s ease;
}

.fath-loc-primary-link:hover {
	color: #ffffff;
	opacity: 0.88;
	gap: 11px;
}

.fath-loc-divider {
	height: 1px;
	background: rgba(255, 255, 255, 0.2);
	margin: 14px 0;
}

.fath-loc-secondary-link {
	display: inline-flex;
	align-items: flex-start;
	gap: 9px;
	color: rgba(255, 255, 255, 0.92);
	font-size: 13px;
	line-height: 1.45;
	transition: color 0.2s ease, opacity 0.2s ease;
}

.fath-loc-secondary-link i {
	color: #ffffff;
	margin-top: 3px;
	flex-shrink: 0;
}

.fath-loc-secondary-link:hover {
	color: #ffffff;
	opacity: 0.82;
}

.fath-loc-pills {
	display: flex;
	flex-wrap: wrap;
	justify-content: center;
	gap: 10px 12px;
	max-width: 960px;
	margin: 0 auto;
}

.fath-loc-pills span {
	padding: 6px 16px;
	border-radius: 999px;
	background: rgba(255, 255, 255, 0.14);
	border: 1px solid rgba(255, 255, 255, 0.28);
	color: #ffffff;
	font-size: 13px;
	transition: border-color 0.2s ease, background 0.2s ease;
}

.fath-loc-pills span:hover {
	background: rgba(255, 255, 255, 0.24);
	border-color: #ffffff;
}

/* Uniform Service Card Thumbnails on Homepage */
.td-blog-area .td-blog-thumb {
	aspect-ratio: 4 / 3;
	overflow: hidden;
}

.td-blog-area .td-blog-thumb img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	display: block;
}

/* Footer Service Areas Line */
.fath-footer-service-areas {
	padding: 18px 0 22px;
	border-top: 1px solid rgba(255, 255, 255, 0.12);
	text-align: center;
}

.fath-footer-service-areas p {
	margin: 0;
	font-size: 13.5px;
	line-height: 1.7;
	color: rgba(255, 255, 255, 0.78);
}

.fath-footer-service-areas strong {
	color: #ffffff;
	font-weight: 600;
}
</style>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5K5MVRW9" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->



    <!-- Scroll-top -->
    <button class="scroll__top scroll-to-target" data-target="html" aria-label="Scroll to top">
        <i class="fa-sharp fa-regular fa-arrow-up"></i>
    </button>
    <!-- Scroll-top-end-->



    <!-- cart mini area start -->

    <!-- cart mini area end -->


    <!-- header-area -->
    <header class="td-header-height">

        <div class="td-header__area z-index-999 td-transparent ">
            <div class="td-header-3-top d-none d-lg-block">
                <div class="container-fluid container-1680">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="td-header-3-top-info">
                                <span><a><i class="flaticon-gps"></i>Jeddah | Riyadh | Dammam</a></span>
                                <span class="dvdr">/</span>
                                <span><a href="tel:+966500082828"><i class="flaticon-phone"></i>+966 5000
                                        82828</a></span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-none d-lg-block">
                                <div class="td-header-3-top-social d-flex align-items-center justify-content-end">
                                    <span class="td-email">
                                        <a href="#" id="header-email-link" aria-label="Email Us">
                                            <i class="flaticon-mail"></i>
                                            <span id="header-email-text"><span class="visually-hidden">Email
                                                    Us</span></span>
                                        </a>
                                    </span>
                                    <span class="dvdr">/</span>
                                    <span><a href="https://www.linkedin.com/company/fath-creative/"
                                            aria-label="Visit our LinkedIn page"><i
                                                class="fa-brands fa-linkedin"></i><span
                                                class="visually-hidden">LinkedIn</span></a></span>
                                    <span><a href="https://www.instagram.com/fathadvertising?igsh=MTJjNDR4NjMydHo4eg=="
                                            aria-label="Visit our Instagram page"><i
                                                class="fa-brands fa-instagram"></i><span
                                                class="visually-hidden">Instagram</span></a></span>
                                    <span><a href="https://www.facebook.com/share/1NaqhxGxwg/?mibextid=wwXIfr"
                                            aria-label="Visit our Facebook page"><i
                                                class="fa-brands fa-facebook"></i><span
                                                class="visually-hidden">Facebook</span></a></span>
                                    <span><a href="https://wa.me/966500082828"  rel="nofollow noopener noreferrer" aria-label="Contact us on WhatsApp"><i
                                                class="fa-brands fa-whatsapp"></i><span
                                                class="visually-hidden">WhatsApp</span></a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="header-sticky" class="header-mobile-spacing">
                <div class="container-fluid container-1680">
                    <div class="row align-items-center">
                        <div class="col-xxl-9 col-xl-9 col-6">
                            <div class="tdmenu__wrap d-flex align-items-center justify-content-between">
                                <div class="logo">
                                    <a class="logo-1 logo-sticky-none" href="./"
                                        aria-label="Fath Creative Home"><img data-width="150"
                                            src="assets/img/logo/fath-logo.webp" alt="Logo" width="256"
                                            height="114"></a>
                                    <a class="logo-2 d-none" href="./" aria-label="Fath Creative Home"><img
                                            data-width="150" src="assets/img/logo/logo-black.webp" alt="Logo"
                                            width="150" height="63" loading="lazy" decoding="async"></a>
                                </div>
                                <nav class="tdmenu__nav tdmenu-3 ml-50 mr-40 d-none d-xl-flex">
                                    <div class="tdmenu__navbar-wrap tdmenu__main-menu">
                                        <ul class="navigation">
                                            <li class=""><a href="./">Home</a>
                                            </li>
                                            <li><a href="about">About Us</a>

                                            </li>
                                            <li class="menu-item-has-children td-has-mega-menu"><a href="services">Services</a>
                                                <ul class="sub-menu td-mega-menu">
                                                    <li class="td-mega-grid">
                                                        <div class="td-mega-col">
                                                            <a href="event-management" class="td-mega-cat">
                                                                <span class="td-mega-cat-title">Event Production</span>
                                                            </a>
                                                            <ul class="td-mega-list">
                                                                <li><a href="event-management">Custom Stage &amp; Truss Fabrication</a></li>
                                                                <li><a href="event-management">LED Video Walls &amp; Audio-Visual Systems</a></li>
                                                                <li><a href="event-management">Outdoor Arena &amp; Festival Production</a></li>
                                                                <li><a href="event-management">Intelligent Lighting &amp; Sound Engineering</a></li>
                                                                <li><a href="event-management">Event Branding, Arches &amp; Perimeter Structures</a></li>
                                                                <li><a href="event-management">VIP Seating, Turf &amp; Crowd Flow Setup</a></li>
                                                                <li><a href="event-management">Power Distribution, Rigging &amp; Safety Compliance</a></li>
                                                                <li><a href="event-management">On-site Technical Crew &amp; Show Supervision</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="td-mega-col">
                                                            <a href="exhibition-tradeshows" class="td-mega-cat">
                                                                <span class="td-mega-cat-title">Exhibition &amp; Tradeshows</span>
                                                            </a>
                                                            <ul class="td-mega-list">
                                                                <li><a href="exhibition-tradeshows">Custom Exhibition Booth Design</a></li>
                                                                <li><a href="exhibition-tradeshows">Tradeshow Stall Fabrication</a></li>
                                                                <li><a href="exhibition-tradeshows">3D Booth Design &amp; Visualization</a></li>
                                                                <li><a href="exhibition-tradeshows">Lighting, AV and Display Setup</a></li>
                                                                <li><a href="exhibition-tradeshows">Exhibition Branding Solutions</a></li>
                                                                <li><a href="exhibition-tradeshows">Venue Coordination and Logistics</a></li>
                                                                <li><a href="exhibition-tradeshows">Visitor Engagement Activities</a></li>
                                                                <li><a href="exhibition-tradeshows">On-site Management and Support</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="td-mega-col">
                                                            <a href="posm-activities" class="td-mega-cat">
                                                                <span class="td-mega-cat-title">Kiosks</span>
                                                            </a>
                                                            <ul class="td-mega-list">
                                                                <li><a href="posm-activities">Custom Mall &amp; Retail Kiosks</a></li>
                                                                <li><a href="posm-activities">Promotional &amp; Pop-Up Kiosks</a></li>
                                                                <li><a href="posm-activities">Interactive Digital &amp; LED Kiosks</a></li>
                                                                <li><a href="posm-activities">Illuminated Product Display Units</a></li>
                                                                <li><a href="posm-activities">Turnkey Carpentry &amp; Metal Fabrication</a></li>
                                                                <li><a href="posm-activities">Logistics and Delivery Across KSA</a></li>
                                                                <li><a href="posm-activities">Installation and Setup Services</a></li>
                                                                <li><a href="posm-activities">Maintenance and Support</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="td-mega-col">
                                                            <a href="brand-activations" class="td-mega-cat">
                                                                <span class="td-mega-cat-title">Brand Activations</span>
                                                            </a>
                                                            <ul class="td-mega-list">
                                                                <li><a href="brand-activations">In-store Brand Activations</a></li>
                                                                <li><a href="brand-activations">Mall and Outdoor Promotions</a></li>
                                                                <li><a href="brand-activations">Product Sampling Campaigns</a></li>
                                                                <li><a href="brand-activations">Roadshows and Promotional Events</a></li>
                                                                <li><a href="brand-activations">Interactive Brand Experiences</a></li>
                                                                <li><a href="brand-activations">Staffing and Brand Promoters</a></li>
                                                                <li><a href="brand-activations">Activation Setup and Branding</a></li>
                                                                <li><a href="brand-activations">Campaign Monitoring and Reporting</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="td-mega-col">
                                                            <a href="3D-designs" class="td-mega-cat">
                                                                <span class="td-mega-cat-title">3D Designs</span>
                                                            </a>
                                                            <ul class="td-mega-list">
                                                                <li><a href="3D-designs">Exhibition Stall 3D Designs</a></li>
                                                                <li><a href="3D-designs">Event Stage and Setup Designs</a></li>
                                                                <li><a href="3D-designs">Retail and POSM Design Concepts</a></li>
                                                                <li><a href="3D-designs">3D Visualization and Rendering</a></li>
                                                                <li><a href="3D-designs">Custom Design Solutions</a></li>
                                                                <li><a href="3D-designs">Concept Layout Planning</a></li>
                                                                <li><a href="3D-designs">Product Display Designs</a></li>
                                                                <li><a href="3D-designs">High-Quality Render Outputs</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="td-mega-col">
                                                            <a href="fabrication-and-production" class="td-mega-cat">
                                                                <span class="td-mega-cat-title">Fabrication &amp; Production</span>
                                                            </a>
                                                            <ul class="td-mega-list">
                                                                <li><a href="fabrication-and-production">Fabrication and Production</a></li>
                                                                <li><a href="fabrication-and-production">Booth Design and Signage</a></li>
                                                                <li><a href="fabrication-and-production">Vehicle Branding</a></li>
                                                                <li><a href="fabrication-and-production">Custom Display Fabrication</a></li>
                                                                <li><a href="fabrication-and-production">High-Quality Production Services</a></li>
                                                                <li><a href="fabrication-and-production">Creative Signage Solutions</a></li>
                                                                <li><a href="fabrication-and-production">Indoor and Outdoor Branding</a></li>
                                                                <li><a href="fabrication-and-production">End-to-End Project Execution</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="td-mega-col">
                                                            <a href="technology-solutions" class="td-mega-cat">
                                                                <span class="td-mega-cat-title">Technology Solutions</span>
                                                            </a>
                                                            <ul class="td-mega-list">
                                                                <li><a href="technology-solutions">Website &amp; Ecommerce</a></li>
                                                                <li><a href="technology-solutions">Mobile Apps</a></li>
                                                                <li><a href="technology-solutions">AI Chatbots &amp; ERP</a></li>
                                                                <li><a href="technology-solutions">Software Development</a></li>
                                                                <li><a href="technology-solutions">Web Solutions</a></li>
                                                                <li><a href="technology-solutions">Mobile App Development</a></li>
                                                                <li><a href="technology-solutions">Automation Tools</a></li>
                                                                <li><a href="technology-solutions">IT Support Services</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="td-mega-col">
                                                            <a href="digital-marketing-solutions" class="td-mega-cat">
                                                                <span class="td-mega-cat-title">Digital Marketing Solutions</span>
                                                            </a>
                                                            <ul class="td-mega-list">
                                                                <li><a href="digital-marketing-solutions">Social Media Campaigns</a></li>
                                                                <li><a href="digital-marketing-solutions">Influencer Partnership</a></li>
                                                                <li><a href="digital-marketing-solutions">SEO and Content Marketing</a></li>
                                                                <li><a href="digital-marketing-solutions">Social Media Management</a></li>
                                                                <li><a href="digital-marketing-solutions">Paid Advertising (Google &amp; Meta Ads)</a></li>
                                                                <li><a href="digital-marketing-solutions">Email Marketing Campaigns</a></li>
                                                                <li><a href="digital-marketing-solutions">Brand Strategy and Planning</a></li>
                                                                <li><a href="digital-marketing-solutions">Performance Tracking and Analytics</a></li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="td-mega-footer">
                                                        <span>64 services &middot; Not sure what you need? Our team will recommend the right solution.</span>
                                                        <a href="services" class="td-mega-all-link">All services <i class="fa-regular fa-arrow-right"></i></a>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li><a href="projects">Projects</a>
                                            </li>
                                            <li><a href="contact">Contact</a></li>
                                        </ul>
                                    </div>
                                </nav>
                            </div>
                        </div>
                        <div class="col-xxl-3 col-xl-3 col-6">
                            <div
                                class="td-menu-right-action td-menu-right-action-3 d-flex align-items-center justify-content-end">
                                <!-- <button class="search-button search-open-btn">
                                    <i class="flaticon-search"></i>
                                </button> -->
                                <!-- <div class="td-header-cart p-relative">
                                    <button class="cart-button cartmini-open-btn">
                                        <i class="flaticon-shopping-cart"></i>
                                        <span class="td-header-cart-count">0</span>
                                    </button>
                                </div> -->
                                <div class="td-header-menu-bar lh-1 p-relative ml-20">
                                    <a class="td-btn td-left-right d-none d-xl-block js-open-quote-modal" href="#quote-enquiry" role="button">
                                        <span class="mr10 td-text d-inline-block mr-5">Get a Free Quote</span>
                                        <span class="td-arrow-angle">
                                            <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                    fill="white" />
                                                <path
                                                    d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                    fill="white" />
                                            </svg>
                                        </span>
                                    </a>
                                    <button class="tdmenu-offcanvas-open-btn mobile-nav-toggler d-block d-xl-none"
                                        aria-label="Open navigation menu">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu  -->
        <div class="tdmobile__menu">
            <nav class="tdmobile__menu-box">
                <div class="close-btn"><i class="fa-solid fa-xmark"></i></div>
                <div class="nav-logo">
                    <a href="./" aria-label="Fath Creative Home"><img src="assets/img/logo/logo-black.webp"
                            alt="logo" width="150" height="63" loading="lazy" decoding="async"></a>
                </div>

                <div class="tdmobile__menu-outer">
                    <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                </div>
                <div class="mt-30 ml-25 mr-25">
                    <a class="td-btn td-left-right w-100 text-center js-open-quote-modal" href="#quote-enquiry" role="button">
                        <span class="mr10 td-text d-inline-block mr-5">Get a Free Quote</span>
                        <span class="td-arrow-angle">
                            <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                    fill="white" />
                                <path
                                    d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                    fill="white" />
                            </svg>
                        </span>
                    </a>
                </div>
                <div class="social-links">
                    <ul class="list-wrap">
                        <li><a href="https://www.linkedin.com/company/fath-creative/"
                                aria-label="Visit our LinkedIn page"><i class="fab fa-linkedin-in"></i><span
                                    class="visually-hidden">LinkedIn</span></a></li>
                        <li><a href="https://www.instagram.com/fathadvertising?igsh=MTJjNDR4NjMydHo4eg=="
                                aria-label="Visit our Instagram page"><i class="fab fa-instagram"></i><span
                                    class="visually-hidden">Instagram</span></a></li>
                        <li><a href="https://www.facebook.com/share/1NaqhxGxwg/?mibextid=wwXIfr"
                                aria-label="Visit our Facebook page"><i class="fa-brands fa-facebook"></i><span
                                    class="visually-hidden">Facebook</span></a></li>
                        <li><a href="https://wa.me/966500082828" rel="nofollow noopener noreferrer" aria-label="Contact us on WhatsApp"><i
                                    class="fab fa-whatsapp"></i><span class="visually-hidden">WhatsApp</span></a></li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="tdmobile__menu-backdrop"></div>
        <!-- End Mobile Menu -->

        <!-- offCanvas-menu -->
        <div class="offCanvas__info">
            <div class="offCanvas__close-icon menu-close">
                <button aria-label="Close menu"><i class="fa-sharp fa-regular fa-xmark"></i></button>
            </div>
            <div class="offCanvas__logo mb-30">
                <a href="./" aria-label="Fath Creative Home"><img src="assets/img/logo/fath-logo.webp" alt="Logo"
                        width="76" height="34"></a>
            </div>
            <div class="offCanvas__side-info mb-30">
                <div class="contact-list mb-30">
                    <!-- <h5>Office Address</h5> -->
                    <span class="h5 d-block mb-1">Office Address</span>
                    <a href="https://maps.app.goo.gl/3yHGakiU3wztz2ig7" target="_blank">Jeddah | Riyadh | Dammam</a>
                </div>
                <div class="contact-list mb-30">
                    <!-- <h5>Phone Number</h5> -->
                    <span class="h5 d-block mb-1">Phone Number</span>
                    <a href="tel:+966500082828">+966 5000 82828</a>
                    <!-- <a href="tel:(090)87658654385">+(090) 8765 86543 85</a> -->
                </div>
                <div class="contact-list mb-30">
                    <!-- <h5>Email Address</h5> -->
                    <span class="h5 d-block mb-1">Email Address</span>
                    <a href="#" id="contact-email-link">Email Us</a>
                </div>
            </div>
            <div class="offCanvas__social-icon mt-30">
                <a href="https://www.linkedin.com/company/fath-creative/" aria-label="Visit our LinkedIn page"><i
                        class="fab fa-linkedin-in"></i><span class="visually-hidden">LinkedIn</span></a>
                <a href="https://www.instagram.com/fathadvertising?igsh=MTJjNDR4NjMydHo4eg=="
                    aria-label="Visit our Instagram page"><i class="fab fa-instagram"></i><span
                        class="visually-hidden">Instagram</span></a>
                <a href="https://www.facebook.com/share/1NaqhxGxwg/?mibextid=wwXIfr"
                    aria-label="Visit our Facebook page"><i class="fa-brands fa-facebook"></i><span
                        class="visually-hidden">Facebook</span></a>
                <a href="https://wa.me/966500082828" rel="nofollow noopener noreferrer" aria-label="Contact us on WhatsApp"><i
                        class="fab fa-whatsapp"></i><span class="visually-hidden">WhatsApp</span></a>
            </div>
        </div>
        <div class="offCanvas__overly"></div>
        <!-- offCanvas-menu-end -->

    </header>
    <!-- header-area-end -->

    <!-- Get a Free Quote Modal -->
    <div id="fathQuoteModal" class="fath-quote-overlay" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="fathQuoteTitle">
        <div class="fath-quote-card">
            <div class="fath-quote-header">
                <button type="button" class="fath-quote-close" id="fathQuoteCloseBtn" aria-label="Close modal">
                    <i class="fa-regular fa-xmark"></i>
                </button>
                <div class="fath-quote-eyebrow">
                    <i class="fa-regular fa-sparkles"></i>
                    <span>FREE CONSULTATION &amp; QUOTATION</span>
                </div>
                <h3 class="fath-quote-title" id="fathQuoteTitle">Business Enquiry</h3>
                <p class="fath-quote-subtitle">Tell us about your project &mdash; our team will get back to you shortly.</p>
            </div>
            <form id="fathQuoteForm" class="fath-quote-body">
                <div class="fath-quote-grid">
                    <div class="fath-quote-field">
                        <label for="fq-name">Full name <span class="req">*</span></label>
                        <input type="text" id="fq-name" name="name" placeholder="Your name" required>
                    </div>
                    <div class="fath-quote-field">
                        <label for="fq-phone">Mobile number <span class="req">*</span></label>
                        <input type="tel" id="fq-phone" name="phone" placeholder="+966 5X XXX XXXX" required>
                    </div>
                    <div class="fath-quote-field">
                        <label for="fq-email">Email <span class="req">*</span></label>
                        <input type="email" id="fq-email" name="email" placeholder="you@company.com" required>
                    </div>
                    <div class="fath-quote-field">
                        <label for="fq-company">Company</label>
                        <input type="text" id="fq-company" name="company" placeholder="Company name">
                    </div>
                    <div class="fath-quote-field">
                        <label for="fq-service">Service required</label>
                        <select id="fq-service" name="service">
                            <option value="">Select a service</option>
                            <option value="Event Production">Event Production</option>
                            <option value="Exhibition &amp; Tradeshows">Exhibition &amp; Tradeshows</option>
                            <option value="Kiosks">Kiosks</option>
                            <option value="Brand Activations">Brand Activations</option>
                            <option value="3D Designs">3D Designs</option>
                            <option value="Fabrication &amp; Production">Fabrication &amp; Production</option>
                            <option value="Technology Solutions">Technology Solutions</option>
                            <option value="Digital Marketing Solutions">Digital Marketing Solutions</option>
                        </select>
                    </div>
                    <div class="fath-quote-field">
                        <label for="fq-city">City</label>
                        <select id="fq-city" name="city">
                            <option value="">Select city</option>
                            <option value="Jeddah">Jeddah</option>
                            <option value="Riyadh">Riyadh</option>
                            <option value="Dammam">Dammam</option>
                            <option value="Khobar">Khobar</option>
                            <option value="Makkah">Makkah</option>
                            <option value="Madinah">Madinah</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="fath-quote-field mt-15">
                    <label for="fq-details">Project details</label>
                    <textarea id="fq-details" name="details" rows="3" placeholder="Event / project name, size, date, location and anything else we should know"></textarea>
                </div>
                <label class="fath-quote-consent">
                    <input type="checkbox" id="fq-consent" required>
                    <span>I agree to be contacted about my enquiry and accept the <a href="contact">privacy policy</a>.</span>
                </label>
                <div id="fathQuoteStatus" class="fath-quote-status" aria-live="polite"></div>
                <button type="submit" class="fath-quote-submit" id="fathQuoteSubmitBtn">
                    <span>Send Enquiry</span>
                    <i class="fa-regular fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
    (function () {
        var overlay = document.getElementById('fathQuoteModal');
        var closeBtn = document.getElementById('fathQuoteCloseBtn');
        var form = document.getElementById('fathQuoteForm');
        var statusEl = document.getElementById('fathQuoteStatus');
        var submitBtn = document.getElementById('fathQuoteSubmitBtn');
        if (!overlay || !form) return;

        function openQuoteModal(e) {
            if (e) e.preventDefault();
            document.body.classList.remove('mobile-menu-visible');
            overlay.classList.add('active');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            var firstInput = document.getElementById('fq-name');
            if (firstInput) setTimeout(function () { firstInput.focus(); }, 150);
        }

        function closeQuoteModal() {
            overlay.classList.remove('active');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.js-open-quote-modal').forEach(function (btn) {
            btn.addEventListener('click', openQuoteModal);
        });

        if (closeBtn) closeBtn.addEventListener('click', closeQuoteModal);
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) closeQuoteModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay.classList.contains('active')) closeQuoteModal();
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            statusEl.className = 'fath-quote-status';
            statusEl.textContent = '';

            var name = document.getElementById('fq-name').value.trim();
            var phone = document.getElementById('fq-phone').value.trim();
            var email = document.getElementById('fq-email').value.trim();
            var company = document.getElementById('fq-company').value.trim();
            var service = document.getElementById('fq-service').value;
            var city = document.getElementById('fq-city').value;
            var details = document.getElementById('fq-details').value.trim();

            var messageParts = [];
            if (company) messageParts.push('Company: ' + company);
            if (service) messageParts.push('Service Required: ' + service);
            if (city) messageParts.push('City: ' + city);
            if (details) messageParts.push('Project Details: ' + details);

            var fd = new FormData();
            fd.append('name', name);
            fd.append('phone', phone);
            fd.append('email', email);
            fd.append('message', messageParts.join('\n') || 'Quote enquiry');
            fd.append('source', 'Get a Free Quote Popup');

            submitBtn.disabled = true;
            submitBtn.querySelector('span').textContent = 'Sending...';

            fetch('send-mail.php', { method: 'POST', body: fd })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data.status === 'success') {
                        statusEl.className = 'fath-quote-status is-success';
                        statusEl.textContent = 'Thank you! Your enquiry has been sent. Our team will contact you shortly.';
                        form.reset();
                    } else {
                        statusEl.className = 'fath-quote-status is-error';
                        statusEl.textContent = data.message || 'Unable to send enquiry. Please try again.';
                    }
                })
                .catch(function () {
                    statusEl.className = 'fath-quote-status is-error';
                    statusEl.textContent = 'Network error. Please try again or contact us directly.';
                })
                .finally(function () {
                    submitBtn.disabled = false;
                    submitBtn.querySelector('span').textContent = 'Send Enquiry';
                });
        });
    })();
    </script>
<!-- main-area -->

<script type="application/ld+json">
    {
  "@context": "https://schema.org",
  "@type": "VideoObject",
  "name": "Fath Creative | Exhibition Stand Design & Branding Company in Saudi Arabia",
  "description": "Discover Fath Creative, a leading exhibition stand design, booth fabrication, event management, brand activation, and trade show solutions company serving Riyadh, Jeddah, Dammam, and across Saudi Arabia.",
  "thumbnailUrl": "https://www.fathcreative.com/path-to-video-thumbnail.jpg",
  "uploadDate": "2026-06-15T08:00:00+03:00",
  "duration": "PT1M30S",
  "contentUrl": "https://www.fathcreative.com/assets/img/banner-video.MP4",
  "embedUrl": "https://www.fathcreative.com/",
  "publisher": {
    "@type": "Organization",
    "name": "Fath Creative",
    "logo": {
      "@type": "ImageObject",
      "url": "https://www.fathcreative.com/assets/images/logo.png"
    }
  },
  "keywords": [
    "Exhibition Stand Builder",
    "Trade Show Booth Design",
    "Exhibition Company Saudi Arabia",
    "Booth Fabrication",
    "Brand Activation",
    "Event Management",
    "Riyadh",
    "Jeddah",
    "Dammam"
  ],
  "inLanguage": "en",
  "isFamilyFriendly": true
}
</script>
<main>

    <!-- hero-area-start -->
    <h1 class="visually-hidden">Creative Exhibition Stands That Attract Attention</h1>
    <div class="td-hero-area fix p-relative">
        <div class="swiper-container td-hero-3-zoom">
            <div class="swiper-wrapper p-relative">
                <div class="swiper-slide">
                    <div class="td-hero-3-item">

                        <!-- [Core Web Vitals - LCP Optimization] High-quality Hero image preloaded above-the-fold with linear overlay for readability -->
                        <div class="td-hero-3-bg bg-position" id="hero-bg-1"
                            style="background-image: linear-gradient(rgb(0 0 0 / 54%), rgba(0, 0, 0, 0.7)), url(assets/img/banner1.webp); background-size: cover; background-position: center; background-repeat: no-repeat;"
                            data-swiper-parallax="1000"></div>

                        <!-- Content -->
                        <div class="container">
                            <div class="td-hero-3-spacing">
                                <div class="row align-items-end">
                                    <div class="col-xl-10 col-lg-10">
                                        <div class="td-hero-3-content mb-40">
                                            <!-- [SEO Audit] Exactly ONE h1 tag on the homepage slide for optimized semantic crawler structure -->
                                            <div class="td-hero-3-title mb-35 text2">Creative Exhibition Stands That
                                                Attract Attention</div>

                                            <span class="td-hero-3-subtitle text mb-30 d-block">
                                                From custom booth design to complete exhibition management,
                                                we deliver innovative solutions that help your brand stand out.
                                            </span>

                                            <a class="td-btn td-btn-3-border td-left-right text3" href="contact.php">
                                                <span class="mr10 td-text d-inline-block mr-5">Get in Touch</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="td-hero-3-item">
                        <div class="td-hero-3-bg bg-position" id="hero-bg-2"
                            style="background-image: linear-gradient(rgb(0 0 0 / 54%), rgba(0, 0, 0, 0.7)), url(assets/img/banner2.webp); background-size: cover; background-position: center; background-repeat: no-repeat;"
                            data-swiper-parallax="1000"></div>
                        <div class="container">
                            <div class="td-hero-3-spacing">
                                <div class="row align-items-end">
                                    <div class="col-xl-10 col-lg-10">
                                        <div class="td-hero-3-content mb-40">
                                            <!-- [SEO Optimization] Subsequent titles utilize h2 tags to preserve header nesting order -->
                                            <div class="td-hero-3-title text2 mb-35">Turning Your Exhibition Vision Into
                                                Reality</div>
                                            <span class="td-hero-3-subtitle text mb-30 d-block">Our expert
                                                team plans, designs, and executes exceptional exhibitions and events
                                                that create memorable experiences for your audience.</span>
                                            <a class="td-btn text3 td-btn-3-border td-left-right" href="contact.php">
                                                <span class="mr10 td-text d-inline-block mr-5">Contact Us</span>
                                                <span class="td-arrow-angle">
                                                    <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                        viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="td-hero-3-item">
                        <div class="td-hero-3-bg bg-position" id="hero-bg-3"
                            style="background-image: linear-gradient(rgb(0 0 0 / 54%), rgba(0, 0, 0, 0.7)), url(assets/img/banner3.webp); background-size: cover; background-position: center; background-repeat: no-repeat;"
                            data-swiper-parallax="1000"></div>
                        <div class="container">
                            <div class="td-hero-3-spacing">
                                <div class="row align-items-end">
                                    <div class="col-xl-10 col-lg-10">
                                        <div class="td-hero-3-content mb-40">
                                            <div class="td-hero-3-title text2 mb-35">Innovative Exhibition & Event
                                                Solutions</div>
                                            <span class="td-hero-3-subtitle text mb-30 d-block">We specialize
                                                in creating impactful exhibitions, trade shows, and brand
                                                experiences that connect businesses with their audience and leave a
                                                lasting impression.</span>
                                            <a class="td-btn text3 td-btn-3-border td-left-right" href="services.php">
                                                <span class="mr10 td-text d-inline-block mr-5">View Our Services</span>
                                                <span class="td-arrow-angle">
                                                    <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                        viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="td-hero-3-navigation">
            <span class="td-hero-3-next d-inline-block">
                <i class="fa-sharp fa-regular fa-arrow-right"></i>
            </span>
            <span class="td-hero-3-prev d-inline-block">
                <i class="fa-sharp fa-regular fa-arrow-left"></i>
            </span>
        </div>
    </div>
    <!-- hero-area-end -->

    <!-- td-countdown-area-start -->
    <div class="td-countdown-area bg-position fath-tagline-banner">
        <div class="container">
            <div class="td-countdown-3-wrap p-relative z-index-1 text-center">
                <h2 class="fath-tagline-heading">
                    <span>CREATE</span>
                    <span>PRODUCE</span>
                    <span class="fath-tagline-accent">IMPRESS</span>
                </h2>
                <div class="fath-tagline-divider"></div>
                <p class="fath-tagline-sub">
                    <span>BRANDING</span>
                    <span class="sep">|</span>
                    <span>EXHIBITIONS</span>
                    <span class="sep">|</span>
                    <span>EVENTS</span>
                    <span class="sep">|</span>
                    <span>POSM</span>
                </p>
            </div>
        </div>
    </div>
    <!-- td-countdown-area-end -->

    <!-- td-feature-area-start -->
    <div class="td-feature-area bg-position pt-50 pb-80"
        style="background: linear-gradient(135deg, #7935f9 0%, #9b5ffb 50%, #c488f9 100%);">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.3s">
                    <div class="td-feature-3-wrap mr-60 mb-30">
                        <span class="td-feature-3-icon d-flex justify-content-center mb-20"><i
                                class="flaticon-speaker"></i></span>
                        <h2 class="td-feature-3-title mb-15">Expert Event Planning</h2>
                        <p class="td-feature-3-text">Professional planning and management to ensure successful
                            exhibitions.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.5s">
                    <div class="td-feature-3-wrap mr-60 mb-30">
                        <span class="td-feature-3-icon d-flex justify-content-center mb-20"><i
                                class="flaticon-teamwork-2"></i></span>
                        <h2 class="td-feature-3-title mb-15">Creative Stand Design</h2>
                        <p class="td-feature-3-text">Innovative booth designs that capture attention and highlight your
                            brand.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.7s">
                    <div class="td-feature-3-wrap mr-60 mb-30">
                        <span class="td-feature-3-icon d-flex justify-content-center mb-20"><i
                                class="flaticon-request"></i></span>
                        <h2 class="td-feature-3-title mb-15">Engaging Experiences</h2>
                        <p class="td-feature-3-text">Interactive displays and presentations that attract and engage
                            visitors.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.9s">
                    <div class="td-feature-3-wrap mr-60 mb-30">
                        <span class="td-feature-3-icon d-flex justify-content-center mb-20"><i
                                class="flaticon-surprise"></i></span>
                        <h2 class="td-feature-3-title mb-15">Flawless Event Setup</h2>
                        <p class="td-feature-3-text">Complete support from setup to closing, ensuring smooth event
                            operations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- td-feature-area-end -->

    <!-- td-about-area-start -->
    <div class="td-about-area pt-140 pb-50">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6 col-lg-9 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                    <div class="td-about-3-thumb mr-60 mb-30">
                        <!-- [Core Web Vitals - CLS & LCP] Explicit width & height defined. native loading="lazy" is used since this section is below the fold. descriptive alt tag added. -->
                        <img class="w-100" src="assets/img/about/about-us.webp"
                            alt="Fath Creative team of experts collaborating on premium custom exhibition stand design"
                            width="486" height="377" loading="lazy">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-9 wow fadeInRight" data-wow-duration="1.5s" data-wow-delay="0.3s">
                    <div class="td-about-3-content-wrap mb-15">
                        <div class="td-about-2-content">
                            <span class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-15">ABOUT
                                US</span>
                            <h2 class="td-section-title mb-15">Our Company</h2>

                            <p class="para mb-40" style="text-transform:none; text-align:justify;">Fath Creative is a
                                forward-thinking agency redefining how brands connect with audiences across the Middle
                                East. Founded with a passion for creativity and innovation, we empower organizations to
                                tell their stories, elevate their identity, and engage their customers through impactful
                                design, marketing, and digital experiences. We have partnered with visionary businesses
                                to transform ideas into powerful, measurable results.</p>
                            <span class="visually-hidden">Leading Exhibition & Branding Company in Riyadh, KSA.
                            Fath Creative is a full-service creative agency specializing in 
                            exhibition stands, brand activations, event management, and 3D design 
                            across Saudi Arabia and the wider Middle East.</span>
                        </div>
                        <div class="td-about-3-btn d-flex align-items-center">
                            <a class="td-btn td-btn-3-squre mb-15 td-left-right text3 mr-25" href="contact.php">
                                <span class="mr10 td-text d-inline-block mr-5">Contact Us</span>
                                <span class="td-arrow-angle">
                                    <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                            fill="white" />
                                        <path
                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                            fill="white" />
                                    </svg>
                                </span>
                            </a>
                            <div class="td-about-3-number mb-15 d-flex align-items-center">
                                <span class="call-icon mr-10">
                                    <i class="flaticon-phone"></i>
                                </span>
                                <div>
                                    <span class="subtitle">Call Us:</span>
                                    <h3 class="td-number"><a href="tel:+966500082828">+966 5000 82828</a></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- td-about-area-end -->

    <!-- td-counter-area-start -->
    <div class="td-counter-area pb-50">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="td-counter-2-wrap ml-30 mb-30">
                        <span class="td-counter-2-icon mr-20">
                            <i class="fa fa-handshake"></i>
                        </span>
                        <div class="td-counter-2-content">
                            <h2 class="td-counter-2-title count"><span class="odometer" data-count="70"></span>+</h2>
                            <span class="td-counter-2-subtitle">Happy Clients</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="td-counter-2-wrap ml-30 mb-30">
                        <span class="td-counter-2-icon mr-20">
                            <i class="fa fa-calendar-check"></i>
                        </span>
                        <div class="td-counter-2-content">
                            <h2 class="td-counter-2-title count">
                                <span class="odometer" data-count="120"></span>
                                +
                            </h2>
                            <span class="td-counter-2-subtitle">Events Managed</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="td-counter-2-wrap ml-30 mb-30">
                        <span class="td-counter-2-icon mr-20">
                            <i class="fa fa-users"></i>
                        </span>
                        <div class="td-counter-2-content">
                            <h2 class="td-counter-2-title count"><span class="odometer" data-count="40"></span>+</h2>
                            <span class="td-counter-2-subtitle">Team Members</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="td-counter-2-wrap ml-30 mb-30">
                        <span class="td-counter-2-icon mr-20">
                            <i class="fa fa-trophy"></i>
                        </span>
                        <div class="td-counter-2-content">
                            <h2 class="td-counter-2-title count"><span class="odometer" data-count="300"></span>+</h2>
                            <span class="td-counter-2-subtitle">Project Experiences</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- td-counter-area-end -->

    <!-- td-blog-area-start -->
    <style>
        .td-blog-area .td-blog-item {
            display: flex;
            flex-direction: column;
            height: calc(100% - 30px);
        }
        .td-blog-area .td-blog-thumb img {
            aspect-ratio: 4 / 3;
            object-fit: cover;
        }
        .td-blog-area .td-blog-content {
            flex: 1;
        }
    </style>
    <div class="td-blog-area pt-140 pb-110 bg-position" data-background="assets/img/about/bg.webp">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <div class="td-schedule-2-title-wrap text-center mb-40 wow fadeInUp" data-wow-duration="1.5s"
                        data-wow-delay="0.3s">
                        <span class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-30">Our
                            Services</span>
                        <h2 class="td-section-title">Comprehensive Services for Every Brand Need</h2>
                        <p class="td-section-text">From concept to execution, we provide creative and strategic
                            solutions that enhance brand visibility, engagement, and growth.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="td-blog-item mb-30 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                        <div class="td-blog-thumb p-relative fix">
                            <a href="event-management.php">
                                <!-- [Core Web Vitals - CLS & Performance] Added exact width & height values based on assets dimensions, descriptive alt attribute and lazy loading -->
                                <img class="w-100" src="assets/img/projects/event-production.webp"
                                    alt="Turnkey event production, staging, and AV setup in Saudi Arabia by Fath Creative"
                                    width="1024" height="720" loading="lazy">
                            </a>
                        </div>
                        <div class="td-blog-content p-3">
                            <!-- [SEO Optimization] Using semantic H3 tags for card titles under the section's H2 -->
                            <h3 class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-30"
                                style="font-size: 1.25rem; text-transform: capitalize;"><a
                                    href="event-management.php">Event Production</a></h3>
                            <div class="td-blog-date">
                                <p style="font-size:14px; text-align:justify;">Turnkey staging, trussing, LED walls,
                                    lighting, and on-site technical execution for high-impact events.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="td-blog-item mb-30 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                        <div class="td-blog-thumb p-relative fix">
                            <a href="exhibition-tradeshows.php">
                                <!-- [Core Web Vitals - CLS & Performance] Optimized with explicit width and height sizes, descriptive alt text and native lazy loading -->
                                <img class="w-100" src="assets/img/projects/img11.webp"
                                    alt="Premium custom exhibition booth design and fabrication by Fath Creative at trade show"
                                    width="800" height="600" loading="lazy">
                            </a>
                        </div>
                        <div class="td-blog-content p-3">
                            <!-- [SEO Optimization] Using semantic H3 tags for card titles under the section's H2 -->
                            <h3 class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-30"
                                style="font-size: 1.25rem; text-transform: capitalize;"><a
                                    href="exhibition-tradeshows.php">Exhibition & Tradeshows</a></h3>
                            <div class="td-blog-date">
                                <p style="font-size:14px; text-align:justify;">Design and execution of visually
                                    compelling exhibition spaces that maximize brand presence.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="td-blog-item mb-30 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                        <div class="td-blog-thumb p-relative fix">
                            <a href="posm-activities.php">
                                <!-- [Core Web Vitals - CLS & Performance] Added explicit width/height dimensions, descriptive alt text and lazy loading -->
                                <img class="w-100" src="assets/img/projects/kiosks.webp"
                                    alt="Custom retail and mall kiosks designed for maximum in-store brand visibility"
                                    width="905" height="668" loading="lazy">
                            </a>
                        </div>
                        <div class="td-blog-content p-3">
                            <!-- [SEO Optimization] Using semantic H3 tags for card titles under the section's H2 -->
                            <h3 class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-30"
                                style="font-size: 1.25rem; text-transform: capitalize;"><a
                                    href="posm-activities.php">Kiosks</a></h3>
                            <div class="td-blog-date">
                                <p style="font-size:14px; text-align:justify;">Custom retail and mall kiosks that
                                    enhance in-store visibility and engage customers effectively.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="td-blog-item mb-30 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                        <div class="td-blog-thumb p-relative fix">
                            <a href="brand-activations.php">
                                <!-- [Core Web Vitals - CLS & Performance] Provided aspect ratio width/height attributes, custom alt tag and native lazy loading -->
                                <img class="w-100" src="assets/img/projects/brand-activations.webp"
                                    alt="Interactive brand activation campaign by Fath Creative connecting brands and customers"
                                    width="837" height="628" loading="lazy">
                            </a>
                        </div>
                        <div class="td-blog-content p-3">
                            <!-- [SEO Optimization] Using semantic H3 tags for card titles under the section's H2 -->
                            <h3 class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-30"
                                style="font-size: 1.25rem; text-transform: capitalize;"><a
                                    href="brand-activations.php">Brand Activations</a></h3>
                            <div class="td-blog-date">
                                <p style="font-size:14px; text-align:justify;">Creative on-ground activations that
                                    connect brands with audiences through impactful experiences.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="td-blog-item mb-30 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                        <div class="td-blog-thumb p-relative fix">
                            <a href="3D-designs.php">
                                <!-- [Core Web Vitals - CLS & Performance] Provided aspect ratio width/height attributes, detailed alt description and native lazy loading -->
                                <img class="w-100" src="assets/img/projects/img7.webp"
                                    alt="3D exhibition stand conceptual architecture rendering by Fath Creative"
                                    width="800" height="600" loading="lazy">
                            </a>
                        </div>
                        <div class="td-blog-content p-3">
                            <!-- [SEO Optimization] Using semantic H3 tags for card titles under the section's H2 -->
                            <h3 class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-30"
                                style="font-size: 1.25rem; text-transform: capitalize;"><a href="3D-designs.php">3D
                                    Designs</a></h3>
                            <div class="td-blog-date">
                                <p style="font-size:14px; text-align:justify;">Realistic and creative 3D designs that
                                    bring concepts to life before execution with clarity and precision.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="td-blog-item mb-30 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                        <div class="td-blog-thumb p-relative fix">
                            <a href="fabrication-and-production.php">
                                <!-- [Core Web Vitals - CLS & Performance] Provided exact width/height attributes, informative alt description and native lazy loading -->
                                <img class="w-100" src="assets/img/projects/img12.webp"
                                    alt="High-quality carpentry fabrication and exhibition stand production workshop of Fath Creative"
                                    width="800" height="600" loading="lazy">
                            </a>
                        </div>
                        <div class="td-blog-content p-3">
                            <!-- [SEO Optimization] Using semantic H3 tags for card titles under the section's H2 -->
                            <h3 class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-30"
                                style="font-size: 1.25rem; text-transform: capitalize;"><a
                                    href="fabrication-and-production.php">Fabrication & Production</a></h3>
                            <div class="td-blog-date">
                                <p style="font-size:14px; text-align:justify;">High-quality fabrication and production facility in Jeddah, Riyadh and Dammam.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div style="text-align:center;">
                <a class="td-btn td-left-right text-center" href="services.php">
                    <span class="mr10 td-text d-inline-block mr-5">View All Services</span>
                    <span class="td-arrow-angle">
                        <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                fill="white"></path>
                            <path
                                d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                fill="white"></path>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
    <!-- td-blog-area-end -->

    <!-- td-where-we-work-start -->
    <div class="fath-locations-area pt-100 pb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10 text-center mb-50 wow fadeInUp" data-wow-duration="1.2s" data-wow-delay="0.2s">
                    <span class="fath-locations-badge">
                        <i class="fa-regular fa-location-dot"></i>
                        <span>WHERE WE WORK</span>
                    </span>
                    <h2 class="fath-locations-title">Serving businesses across Saudi Arabia</h2>
                    <p class="fath-locations-subtitle">From our head office in Jeddah, we deliver projects anywhere in the Kingdom &mdash; Riyadh, the Eastern Province and beyond.</p>
                </div>
            </div>

            <div class="row g-4 mb-45">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1.2s" data-wow-delay="0.2s">
                    <div class="fath-loc-card">
                        <div class="fath-loc-icon">
                            <i class="fa-regular fa-location-dot"></i>
                        </div>
                        <h3 class="fath-loc-name">Riyadh</h3>
                        <p class="fath-loc-desc">Exhibition stands, event production, kiosks, 3D designs and brand activations for businesses in the capital &mdash; designed, fabricated and installed by our team.</p>
                        <a href="exhibition-stand-company-riyadh" class="fath-loc-primary-link">
                            <span>Exhibition Stand Company in Riyadh</span>
                            <i class="fa-regular fa-arrow-right"></i>
                        </a>
                        <div class="fath-loc-divider"></div>
                        <a href="exhibition-stand-builder-in-riyadh" class="fath-loc-secondary-link">
                            <i class="fa-regular fa-building"></i>
                            <span>Exhibition Stand Builders in Riyadh</span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1.2s" data-wow-delay="0.35s">
                    <div class="fath-loc-card">
                        <div class="fath-loc-icon">
                            <i class="fa-regular fa-location-dot"></i>
                        </div>
                        <h3 class="fath-loc-name">Jeddah</h3>
                        <p class="fath-loc-desc">From our Jeddah head office, we deliver exhibitions, custom booths, event production, signage and mall activations across the Western Region.</p>
                        <a href="exhibition-booth-design-in-jeddah" class="fath-loc-primary-link">
                            <span>Exhibition Booth Design in Jeddah</span>
                            <i class="fa-regular fa-arrow-right"></i>
                        </a>
                        <div class="fath-loc-divider"></div>
                        <a href="exhibition-stand-builder-jeddah" class="fath-loc-secondary-link">
                            <i class="fa-regular fa-building"></i>
                            <span>Exhibition Stand Builders in Jeddah</span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12 wow fadeInUp" data-wow-duration="1.2s" data-wow-delay="0.5s">
                    <div class="fath-loc-card">
                        <div class="fath-loc-icon">
                            <i class="fa-regular fa-location-dot"></i>
                        </div>
                        <h3 class="fath-loc-name">Dammam &amp; Al Khobar</h3>
                        <p class="fath-loc-desc">Custom exhibition booths, fabrication, signage, events and branding solutions for companies across the Eastern Province &mdash; Dammam, Al Khobar, Dhahran and Jubail.</p>
                        <a href="exhibition-booth-fabrication-dammam" class="fath-loc-primary-link">
                            <span>Exhibition Booth Fabrication in Dammam</span>
                            <i class="fa-regular fa-arrow-right"></i>
                        </a>
                        <div class="fath-loc-divider"></div>
                        <a href="exhibition-stand-builder-in-dammam" class="fath-loc-secondary-link">
                            <i class="fa-regular fa-building"></i>
                            <span>Exhibition Stand Builders in Dammam &amp; Al Khobar</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="fath-loc-pills wow fadeInUp" data-wow-duration="1.2s" data-wow-delay="0.6s">
                <span>Riyadh</span>
                <span>Jeddah</span>
                <span>Dammam</span>
                <span>Al Khobar</span>
                <span>Dhahran</span>
                <span>Makkah</span>
                <span>Madinah</span>
                <span>Jubail</span>
                <span>Abha</span>
                <span>Tabuk</span>
                <span>Qassim</span>
                <span>Hail</span>
                <span>Al Ahsa</span>
                <span>Taif</span>
                <span>Yanbu</span>
                <span>Khamis Mushait</span>
                <span>Jazan</span>
                <span>Najran</span>
            </div>
        </div>
    </div>
    <!-- td-where-we-work-end -->

    <!-- td-schedule-area-start -->
    <div class="td-schedule-area pt-140 pb-110 bg-position" data-background="assets/img/schedule/schedule-4/bg.webp">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-7 col-xl-9 col-lg-10">
                    <div class="td-schedule-2-title-wrap text-center mb-20 wow fadeInUp" data-wow-duration="1.5s"
                        data-wow-delay="0.3s">
                        <span class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-30">Our
                            Projects</span>
                        <h2 class="td-section-title mb-10">Showcasing our commitment to quality and creativity</h2>
                        <p class="td-section-text">We take pride in delivering creative and impactful projects that
                            bring our client's visions to life.</p>
                    </div>
                    <div class="nav td-schedule-tab-btn td-schedule-3-tab-btn justify-content-center mb-50 wow fadeInUp"
                        data-wow-duration="1.5s" data-wow-delay="0.5s" id="v-pills-tab" role="tablist"
                        aria-orientation="vertical">
                        <button class="nav-link active p-relative" id="v-pills-home1-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-home1" type="button" role="tab" aria-controls="v-pills-home1"
                            aria-selected="false">
                            Exhibitions & Tradeshows
                        </button>
                        <button class="nav-link p-relative" id="v-pills-health-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-health" type="button" role="tab" aria-controls="v-pills-health "
                            aria-selected="false">
                            Kiosks
                        </button>
                        <button class="nav-link p-relative" id="v-pills-life-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-life" type="button" role="tab" aria-controls="v-pills-life"
                            aria-selected="false">
                            Brand Activations
                        </button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="tp-contact-form-wrapper tp-black-bg9 tab-content" id="v-pills-tabContent">

                    <!-- Exhibitions & Tradeshows Tab -->
                    <div class="tab-pane fade active show" id="v-pills-home1" role="tabpanel"
                        aria-labelledby="v-pills-home1-tab">
                        <div class="swiper fath-projects-swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">

                        <!-- Project 1: Cityscape -->
                        <div class="td-schedule-3-wrap mb-30">
                            <div class="row align-items-center">
                                <div class="col-xl-4 col-lg-5">
                                    <div class="td-schedule-3-thumb p-relative">
                                        <a href="projects">
                                            <!-- [Core Web Vitals - CLS & Performance] Added explicit width/height sizes, descriptive alt text and native lazy loading -->
                                            <img class="w-100" src="assets/img/projects/img11.webp"
                                                alt="Luxurious custom exhibition space constructed for Cityscape Global 2025 in Riyadh"
                                                width="800" height="600" loading="lazy">
                                        </a>
                                        <span class="td-schedule-2-date"><i class="flaticon-calendar"></i> Jan 10,
                                            2025</span>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-lg-7">
                                    <div class="td-schedule-3-content">
                                        <!-- [SEO Hierarchy] Adjusted card heading to semantic h3 for compliant nesting -->
                                        <h3 class="td-schedule-3-title" style="font-size: 24px; font-weight: 700;">
                                            <a href="projects">Cityscape Global 2025</a></h3>
                                        <div class="td-schedule-3-destination mb-10">
                                            <span class="mr-25">
                                                <i class="flaticon-gps"></i>
                                                Malham, Riyadh
                                            </span>
                                        </div>
                                        <p class="mb-25 para">Designed and executed a premium exhibition space for
                                            Cityscape Global 2025 in Malham, Riyadh, enhancing brand presence and
                                            visitor engagement.</p>
                                        <div class="td-schedule-3-btn d-flex align-items-center flex-wrap">
                                            <a class="td-btn td-btn-3-squre td-left-right text3 mr-25"
                                                href="projects" aria-label="Learn More about Cityscape Global 2025">
                                                <span class="mr10 td-text d-inline-block mr-5">Learn More <span
                                                        class="visually-hidden">about Cityscape Global
                                                        2025</span></span>
                                                <span class="td-arrow-angle">
                                                    <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                        viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                                </div>
                                <div class="swiper-slide">
                        <!-- Project 2: Basamh -->
                        <div class="td-schedule-3-wrap mb-30">
                            <div class="row align-items-center">
                                <div class="col-xl-4 col-lg-5">
                                    <div class="td-schedule-3-thumb p-relative">
                                        <a href="projects">
                                            <!-- [Core Web Vitals - CLS & Performance] Added explicit width/height sizes, descriptive alt text and native lazy loading -->
                                            <img class="w-100" src="assets/img/projects/img1.webp"
                                                alt="Basamh custom exhibition display stand built at Riyadh Front Exhibition and Conference Center"
                                                width="800" height="600" loading="lazy">
                                        </a>
                                        <span class="td-schedule-2-date"><i class="flaticon-calendar"></i> Feb 14,
                                            2024</span>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-lg-7">
                                    <div class="td-schedule-3-content">
                                        <h3 class="td-schedule-3-title" style="font-size: 24px; font-weight: 700;">
                                            <a href="projects">Basamh</a></h3>
                                        <div class="td-schedule-3-destination mb-10">
                                            <span class="mr-25">
                                                <i class="flaticon-gps"></i>
                                                Riyadh Front Exhibition & Conference Center
                                            </span>
                                        </div>
                                        <p class="mb-25 para">Delivered a visually engaging exhibition setup for Basamh,
                                            enhancing brand presence and audience interaction.</p>
                                        <div class="td-schedule-3-btn d-flex align-items-center flex-wrap">
                                            <a class="td-btn td-btn-3-squre td-left-right text3 mr-25"
                                                href="projects" aria-label="Learn More about Basamh">
                                                <span class="mr10 td-text d-inline-block mr-5">Learn More <span
                                                        class="visually-hidden">about Basamh</span></span>
                                                <span class="td-arrow-angle">
                                                    <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                        viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                                </div>
                                <div class="swiper-slide">
                        <!-- Project 3: NUEVO -->
                        <div class="td-schedule-3-wrap mb-30">
                            <div class="row align-items-center">
                                <div class="col-xl-4 col-lg-5">
                                    <div class="td-schedule-3-thumb p-relative">
                                        <a href="projects">
                                            <!-- [Core Web Vitals - CLS & Performance] Added explicit width/height sizes, descriptive alt text and native lazy loading -->
                                            <img class="w-100" src="assets/img/projects/img2.webp"
                                                alt="NUEVO brand exhibition booth constructed by Fath Creative for LEAP 2025"
                                                width="768" height="524" loading="lazy">
                                        </a>
                                        <span class="td-schedule-2-date"><i class="flaticon-calendar"></i> Jun 10,
                                            2025</span>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-lg-7">
                                    <div class="td-schedule-3-content">
                                        <h3 class="td-schedule-3-title" style="font-size: 24px; font-weight: 700;">
                                            <a href="projects">NUEVO - Leap 2025</a></h3>
                                        <div class="td-schedule-3-destination mb-10">
                                            <span class="mr-25">
                                                <i class="flaticon-gps"></i>
                                                Riyadh Exhibition & Convention Center – Malham
                                            </span>
                                        </div>
                                        <p class="mb-25 para">Designed and executed a dynamic exhibition space for NUEVO
                                            at LEAP 2025, enhancing brand visibility and visitor engagement.</p>
                                        <div class="td-schedule-3-btn d-flex align-items-center flex-wrap">
                                            <a class="td-btn td-btn-3-squre td-left-right text3 mr-25"
                                                href="projects" aria-label="Learn More about NUEVO - Leap 2025">
                                                <span class="mr10 td-text d-inline-block mr-5">Learn More <span
                                                        class="visually-hidden">about NUEVO - Leap 2025</span></span>
                                                <span class="td-arrow-angle">
                                                    <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                        viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                </div>
                            </div>
                            <div class="fath-projects-nav">
                                <button type="button" class="fath-proj-prev" aria-label="Previous project"><i class="fa-regular fa-arrow-left"></i></button>
                                <div class="fath-proj-pagination"></div>
                                <button type="button" class="fath-proj-next" aria-label="Next project"><i class="fa-regular fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- Kiosks Tab -->
                    <div class="tab-pane fade" id="v-pills-health" role="tabpanel" aria-labelledby="v-pills-health-tab">
                        <div class="swiper fath-projects-swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">

                        <!-- Project 4: Nespresso -->
                        <div class="td-schedule-3-wrap mb-30">
                            <div class="row align-items-center">
                                <div class="col-xl-4 col-lg-5">
                                    <div class="td-schedule-3-thumb p-relative">
                                        <a href="projects">
                                            <!-- [Core Web Vitals - CLS & Performance] Added explicit width/height sizes, descriptive alt text and native lazy loading -->
                                            <img class="w-100" src="assets/img/projects/img3.webp"
                                                alt="Nespresso premium retail brand activation booth built by Fath Creative in KSA"
                                                width="960" height="732" loading="lazy">
                                        </a>
                                        <span class="td-schedule-2-date"><i class="flaticon-calendar"></i> Jul 21,
                                            2025</span>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-lg-7">
                                    <div class="td-schedule-3-content">
                                        <h3 class="td-schedule-3-title" style="font-size: 24px; font-weight: 700;">
                                            <a href="projects">Nespresso - Brand activations</a></h3>
                                        <div class="td-schedule-3-destination mb-10">
                                            <span class="mr-25">
                                                <i class="flaticon-gps"></i>
                                                In-store activation across KSA
                                            </span>
                                        </div>
                                        <p class="mb-25 para">Executed engaging brand activation campaigns for
                                            Nespresso, creating memorable customer experiences and boosting brand
                                            interaction.</p>
                                        <div class="td-schedule-3-btn d-flex align-items-center flex-wrap">
                                            <a class="td-btn td-btn-3-squre td-left-right text3 mr-25"
                                                href="projects"
                                                aria-label="Learn More about Nespresso - Brand activations">
                                                <span class="mr10 td-text d-inline-block mr-5">Learn More <span
                                                        class="visually-hidden">about Nespresso - Brand
                                                        activations</span></span>
                                                <span class="td-arrow-angle">
                                                    <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                        viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                                </div>
                                <div class="swiper-slide">
                        <!-- Project 5: Artlife Display stands -->
                        <div class="td-schedule-3-wrap mb-30">
                            <div class="row align-items-center">
                                <div class="col-xl-4 col-lg-5">
                                    <div class="td-schedule-3-thumb p-relative">
                                        <a href="projects">
                                            <!-- [Core Web Vitals - CLS & Performance] Added explicit width/height sizes, descriptive alt text and native lazy loading -->
                                            <img class="w-100" src="assets/img/projects/img4.webp"
                                                alt="Artlife custom promotional display stands and POSM fixtures designed by Fath Creative"
                                                width="1280" height="960" loading="lazy">
                                        </a>
                                        <span class="td-schedule-2-date"><i class="flaticon-calendar"></i> Feb 22,
                                            2025</span>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-lg-7">
                                    <div class="td-schedule-3-content">
                                        <h3 class="td-schedule-3-title" style="font-size: 24px; font-weight: 700;">
                                            <a href="projects">Artlife display stands</a></h3>
                                        <div class="td-schedule-3-destination mb-10">
                                            <span class="mr-25">
                                                <i class="flaticon-gps"></i>
                                                In-store activation across KSA
                                            </span>
                                        </div>
                                        <p class="mb-25 para">Designed and produced high-quality display stands for
                                            Artlife, enhancing product visibility and in-store appeal.</p>
                                        <div class="td-schedule-3-btn d-flex align-items-center flex-wrap">
                                            <a class="td-btn td-btn-3-squre td-left-right text3 mr-25"
                                                href="projects"
                                                aria-label="Learn More about Artlife display stands">
                                                <span class="mr10 td-text d-inline-block mr-5">Learn More <span
                                                        class="visually-hidden">about Artlife display
                                                        stands</span></span>
                                                <span class="td-arrow-angle">
                                                    <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                        viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                </div>
                            </div>
                            <div class="fath-projects-nav">
                                <button type="button" class="fath-proj-prev" aria-label="Previous project"><i class="fa-regular fa-arrow-left"></i></button>
                                <div class="fath-proj-pagination"></div>
                                <button type="button" class="fath-proj-next" aria-label="Next project"><i class="fa-regular fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- Brand Activations Tab -->
                    <div class="tab-pane fade" id="v-pills-life" role="tabpanel" aria-labelledby="v-pills-life-tab">
                        <div class="swiper fath-projects-swiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">

                        <!-- Project 6: Vehicle Branding -->
                        <div class="td-schedule-3-wrap mb-30">
                            <div class="row align-items-center">
                                <div class="col-xl-4 col-lg-5">
                                    <div class="td-schedule-3-thumb p-relative">
                                        <a>
                                            <!-- [Core Web Vitals - CLS & Performance] Added explicit width/height sizes, descriptive alt text and native lazy loading -->
                                            <img class="w-100" src="assets/img/projects/img5.webp"
                                                alt="Creative vehicle sticker branding and fleet advertising designed by Fath Creative in Saudi Arabia"
                                                width="1600" height="1200" loading="lazy">
                                        </a>
                                        <span class="td-schedule-2-date"><i class="flaticon-calendar"></i> Nov 24,
                                            2025</span>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-lg-7">
                                    <div class="td-schedule-3-content">
                                        <h3 class="td-schedule-3-title" style="font-size: 24px; font-weight: 700;">
                                            <a>Vehicle Branding</a></h3>
                                        <div class="td-schedule-3-destination mb-10">
                                            <span class="mr-25">
                                                <i class="flaticon-gps"></i>
                                                Brand activation across KSA
                                            </span>
                                        </div>
                                        <p class="mb-25 para">Creative vehicle branding solutions that turn everyday
                                            transport into powerful moving advertisements.</p>
                                        <div class="td-schedule-3-btn d-flex align-items-center flex-wrap">
                                            <a class="td-btn td-btn-3-squre td-left-right text3 mr-25"
                                                href="projects" aria-label="Learn More about Vehicle Branding">
                                                <span class="mr10 td-text d-inline-block mr-5">Learn More <span
                                                        class="visually-hidden">about Vehicle Branding</span></span>
                                                <span class="td-arrow-angle">
                                                    <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                        viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                                </div>
                                <div class="swiper-slide">
                        <!-- Project 7: Isuzu -->
                        <div class="td-schedule-3-wrap mb-30">
                            <div class="row align-items-center">
                                <div class="col-xl-4 col-lg-5">
                                    <div class="td-schedule-3-thumb p-relative">
                                        <a>
                                            <!-- [Core Web Vitals - CLS & Performance] Added explicit width/height sizes, descriptive alt text and native lazy loading -->
                                            <img class="w-100" src="assets/img/projects/img6.webp"
                                                alt="ISUZU AUM custom premium brand launch setup executed at the Japanese Embassy in Riyadh"
                                                width="1280" height="720" loading="lazy">
                                        </a>
                                        <span class="td-schedule-2-date"><i class="flaticon-calendar"></i> Dec 18,
                                            2025</span>
                                    </div>
                                </div>
                                <div class="col-xl-8 col-lg-7">
                                    <div class="td-schedule-3-content">
                                        <h3 class="td-schedule-3-title" style="font-size: 24px; font-weight: 700;">
                                            <a>ISUZU AUM - Japanese embassy</a></h3>
                                        <div class="td-schedule-3-destination mb-10">
                                            <span class="mr-25">
                                                <i class="flaticon-gps"></i>
                                                Japanese embassy Riyadh
                                            </span>
                                        </div>
                                        <p class="mb-25 para">Executed impactful branding for Isuzu AUM, enhancing brand
                                            visibility through dynamic and professional design.</p>
                                        <div class="td-schedule-3-btn d-flex align-items-center flex-wrap">
                                            <a class="td-btn td-btn-3-squre td-left-right text3 mr-25"
                                                href="projects"
                                                aria-label="Learn More about ISUZU AUM - Japanese embassy">
                                                <span class="mr10 td-text d-inline-block mr-5">Learn More <span
                                                        class="visually-hidden">about ISUZU AUM - Japanese
                                                        embassy</span></span>
                                                <span class="td-arrow-angle">
                                                    <svg class="td-arrow-svg-top-right" width="13" height="14"
                                                        viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                        <path
                                                            d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z"
                                                            fill="white" />
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                                </div>
                            </div>
                            <div class="fath-projects-nav">
                                <button type="button" class="fath-proj-prev" aria-label="Previous project"><i class="fa-regular fa-arrow-left"></i></button>
                                <div class="fath-proj-pagination"></div>
                                <button type="button" class="fath-proj-next" aria-label="Next project"><i class="fa-regular fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- td-schedule-area-end -->

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swiper === 'undefined') return;
        var projectSwipers = [];
        document.querySelectorAll('.fath-projects-swiper').forEach(function (el) {
            var instance = new Swiper(el, {
                slidesPerView: 1,
                spaceBetween: 24,
                loop: true,
                speed: 650,
                observer: true,
                observeParents: true,
                autoplay: {
                    delay: 4500,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                },
                navigation: {
                    prevEl: el.querySelector('.fath-proj-prev'),
                    nextEl: el.querySelector('.fath-proj-next')
                },
                pagination: {
                    el: el.querySelector('.fath-proj-pagination'),
                    clickable: true
                }
            });
            projectSwipers.push(instance);
        });

        document.querySelectorAll('#v-pills-tab button[data-bs-toggle="pill"]').forEach(function (tabBtn) {
            tabBtn.addEventListener('shown.bs.tab', function () {
                projectSwipers.forEach(function (sw) {
                    sw.update();
                });
            });
        });
    });
    </script>

    <!-- td-blog-area-start -->
    <div class="td-blog-area fath-home-blog-area pt-110 pb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-9">
                    <div class="td-schedule-2-title-wrap text-center mb-50 wow fadeInUp" data-wow-duration="1.5s"
                        data-wow-delay="0.2s">
                        <span class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-20">Insights</span>
                        <h2 class="td-section-title mb-10">Latest from our blog</h2>
                        <p class="td-section-text">Practical advice on exhibitions, signage, events and brand activations in Saudi Arabia.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.2s">
                    <article class="fath-home-blog-card">
                        <a href="blogs/reasons-to-design-your-trade-show-booth" class="fath-home-blog-thumb">
                            <img src="assets/img/blog/fath_trade_show_booth.webp"
                                alt="5 Reasons to Design Your Trade Show Booth" width="800" height="500" loading="lazy">
                        </a>
                        <div class="fath-home-blog-body">
                            <div class="fath-home-blog-date">
                                <i class="fa-regular fa-calendar-days"></i>
                                <span>08-12-2026</span>
                            </div>
                            <h3 class="fath-home-blog-title">
                                <a href="blogs/reasons-to-design-your-trade-show-booth">5 Reasons to Design Your Trade Show Booth</a>
                            </h3>
                            <a href="blogs/reasons-to-design-your-trade-show-booth" class="fath-home-blog-link">
                                <span>Read More</span>
                                <i class="fa-regular fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>

                <div class="col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.4s">
                    <article class="fath-home-blog-card">
                        <a href="blogs/immersive-brand-experiences-riyadh" class="fath-home-blog-thumb">
                            <img src="assets/img/blog/immersive_brand_experiences_in_riyadh.webp"
                                alt="The Power of Immersive Brand Experiences in Modern Marketing" width="800" height="500" loading="lazy">
                        </a>
                        <div class="fath-home-blog-body">
                            <div class="fath-home-blog-date">
                                <i class="fa-regular fa-calendar-days"></i>
                                <span>29-10-2026</span>
                            </div>
                            <h3 class="fath-home-blog-title">
                                <a href="blogs/immersive-brand-experiences-riyadh">The Power of Immersive Brand Experiences in Modern Marketing</a>
                            </h3>
                            <a href="blogs/immersive-brand-experiences-riyadh" class="fath-home-blog-link">
                                <span>Read More</span>
                                <i class="fa-regular fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>

                <div class="col-lg-4 col-md-6 mb-30 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.6s">
                    <article class="fath-home-blog-card">
                        <a href="blogs/how-to-create-effective-brand-activation-campaign-riyadh" class="fath-home-blog-thumb">
                            <img src="assets/img/blog/Brand_Activation_Campaign.webp"
                                alt="How to Create an Effective Brand Activation Campaign in Riyadh" width="800" height="500" loading="lazy">
                        </a>
                        <div class="fath-home-blog-body">
                            <div class="fath-home-blog-date">
                                <i class="fa-regular fa-calendar-days"></i>
                                <span>10-10-2026</span>
                            </div>
                            <h3 class="fath-home-blog-title">
                                <a href="blogs/how-to-create-effective-brand-activation-campaign-riyadh">How to Create an Effective Brand Activation Campaign in Riyadh</a>
                            </h3>
                            <a href="blogs/how-to-create-effective-brand-activation-campaign-riyadh" class="fath-home-blog-link">
                                <span>Read More</span>
                                <i class="fa-regular fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                </div>
            </div>
            <div class="text-center mt-20">
                <a class="td-btn td-left-right" href="blogs">
                    <span class="mr10 td-text d-inline-block mr-5">View All Blogs</span>
                    <span class="td-arrow-angle">
                        <svg class="td-arrow-svg-top-right" width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                            <path d="M0.943836 13.5C0.685616 13.5 0.45411 13.4021 0.276027 13.224C0.0979452 13.0459 0 12.8055 0 12.5562C0 12.3068 0.0979452 12.0664 0.276027 11.8884L9.76781 2.38767H2.02123C1.49589 2.38767 1.0774 1.96027 1.0774 1.44384C1.0774 0.927397 1.50479 0.5 2.03014 0.5H12.0562C12.1274 0.5 12.1986 0.508904 12.2788 0.526712L12.4034 0.562329L12.537 0.633562C12.5637 0.65137 12.5993 0.678082 12.626 0.69589C12.6973 0.749315 12.7507 0.80274 12.7952 0.856164C12.8219 0.891781 12.8575 0.927397 12.8842 0.989726L12.9555 1.1411L12.9822 1.22123C13 1.29247 13.0089 1.3726 13.0089 1.44384V11.4699C13.0089 11.9952 12.5815 12.4137 12.0651 12.4137C11.5486 12.4137 11.1212 11.9863 11.1212 11.4699V3.72329L1.62055 13.224C1.44247 13.4021 1.20205 13.5 0.943836 13.5Z" fill="white" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
    <!-- td-blog-area-end -->

    <!-- td-brands-area-start -->
    <div class="td-brands-area td-brands-2-wrap pt-140 pb-115">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <div class="td-schedule-2-title-wrap text-center mb-30 wow fadeInUp" data-wow-duration="1.5s"
                        data-wow-delay="0.3s">
                        <span class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-20">Our
                            Clients</span>
                        <h2 class="td-section-title mb-10">Brands We Empower</h2>
                        <p class="td-section-text">We proudly collaborate with leading organizations and trusted
                            partners who support our exhibitions and help create impactful events that connect
                            businesses and industries.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <?php
                $brand_alts = [
                    1 => "FAWASEL brand logo",
                    2 => "ALISSA UNIVERSAL MOTORS corporate logo",
                    3 => "CITROEN brand logo",
                    4 => "ALAWALY brand logo",
                    5 => "ALAMURIA brand logo",
                    7 => "EZDIHAR brand logo"
                ];
                for ($i = 1; $i < 11; $i++) {
                    $alt = isset($brand_alts[$i]) ? $brand_alts[$i] : "Fath Creative partner brand logo";
                    ?>
                    <div class="col-xl-2 col-lg-2 col-md-6 col-6 wow fadeInUp" data-wow-duration="1.5s"
                        data-wow-delay="0.2s">
                        <div class="td-brands-item mb-25">
                            <!-- [Core Web Vitals - CLS & Performance] Added explicit width/height sizes, highly descriptive alt tags and native lazy loading for below-the-fold icons -->
                            <a><img src="assets/img/brands/<?php echo $i; ?>.webp" alt="<?php echo $alt; ?>" width="160"
                                    height="114" loading="lazy"></a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- td-brands-area-end -->

</main>
<!-- main-area-end -->

<!-- footer-area-start -->
<footer>

    <div class="td-footer-area bg-position pt-130" style="background-image: url('assets/img/footer/bg.webp');">
        <div class="container">
            <div class="row mb-30">
                <div class="col-lg-3 col-md-6">
                    <div class="td-footer-widget mb-40">
                        <div class="td-footer-logo mb-20">
                            <a href="./" aria-label="Fath Creative Home"><img
                                    src="assets/img/logo/fath-logo.webp" alt="logo" style="width:200px;" width="200" height="90"></a>
                        </div>
                        <p class="text mb-10">Jeddah | Riyadh | Dammam</p>
                        <a class="number mb-10 d-inline-block" href="tel:+966500082828">+966 5000 82828</a>
                        <a class="email" id="footer-email-link" href="#">Email Us</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="td-footer-widget space mb-40">
                        <h3 class="td-footer-title mb-20">Quick links</h3>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="td-footer-links">
                                    <ul>
                                        <li><a href="./">Home</a></li>
                                        <li><a href="about">About Us</a></li>
                                        <li><a href="contact">Contact</a></li>
                                        <li><a href="services">Services</a></li>
                                        <li><a href="projects">Projects</a></li>
                                        <li><a href="blogs">Blogs</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="td-footer-widget space mb-40">
                        <h3 class="td-footer-title mb-20">Our Services</h3>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="td-footer-links">
                                    <ul>
                                        <li><a href="event-management">Event Production</a></li>
                                        <li><a href="exhibition-tradeshows">Exhibition & Tradeshows</a></li>
                                        <li><a href="posm-activities">Kiosks</a></li>
                                        <li><a href="brand-activations">Brand Activation</a></li>
                                        <li><a href="3D-designs">3D Designs</a></li>
                                        <li><a href="fabrication-and-production">Fabrication</a></li>
                                        <li><a href="technology-solutions">Technology Solutions</a></li>
                                        <li><a href="digital-marketing-solutions">Digital Marketing</a></li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="td-footer-widget td-footer-subscribe mb-40">
                        <h3 class="td-footer-title mb-20">About Us</h3>
                        <p class="text mb-0">Fath Creative is a forward-thinking agency
                            redefining how brands connect with audiences across the Middle East. </p>
                        <!-- <div class="td-footer-form p-relative">
                                <input type="text" placeholder="E-mail Address">
                                <button type="submit" class="td-footer-form-btn">
                                    <svg width="21" height="17" viewBox="0 0 21 17" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M1.03931 8.9707H19.0393M19.0393 8.9707L12.0393 1.9707M19.0393 8.9707L12.0393 15.9707"
                                            stroke="#F248B4" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div> -->
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="fath-footer-service-areas">
                        <p><strong>Serving all of Saudi Arabia:</strong> Riyadh &middot; Jeddah &middot; Dammam &middot; Al Khobar &middot; Dhahran &middot; Makkah &middot; Madinah &middot; Jubail &middot; Abha &middot; Tabuk &middot; Qassim &middot; Hail &middot; Al Ahsa &middot; Taif &middot; Yanbu &middot; Khamis Mushait &middot; Jazan &middot; Najran</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="td-footer-bottom pt-40 pb-15">
                        <div class="row align-items-center">
                            <div class="col-md-9">
                                <div class="td-footer-bottom-copyright mb-30">
                                    <p>© All Rights Reserved | Developed by <a href="https://mostech.ae/" target="_blank" rel="noopener noreferrer" style="color: inherit;"><b>Mostech</b></a></p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="td-footer-bottom-social text-right mb-30">
                                    <span><a href="https://www.linkedin.com/company/fath-creative/"
                                            aria-label="Visit our LinkedIn page"><i
                                                class="fa-brands fa-linkedin"></i><span
                                                class="visually-hidden">LinkedIn</span></a></span>
                                    <span><a href="https://www.instagram.com/fathadvertising?igsh=MTJjNDR4NjMydHo4eg=="
                                            aria-label="Visit our Instagram page"><i
                                                class="fa-brands fa-instagram"></i><span
                                                class="visually-hidden">Instagram</span></a></span>
                                    <span><a href="https://www.facebook.com/share/1NaqhxGxwg/?mibextid=wwXIfr"
                                            aria-label="Visit our Facebook page"><i
                                                class="fa-brands fa-facebook"></i><span
                                                class="visually-hidden">Facebook</span></a></span>
                                    <span><a href="https://wa.me/966500082828" rel="nofollow noopener noreferrer" aria-label="Contact us on WhatsApp"><i
                                                class="fa-brands fa-whatsapp"></i><span
                                                class="visually-hidden">WhatsApp</span></a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer-area-end -->

<div class="floating-buttons" id="floatingButtons">
    <a href="https://wa.me/966500082828" class="floating-btn whatsapp-btn" target="_blank" rel="noopener noreferrer">
        <i class="fab fa-whatsapp"></i>
        <span class="tooltip">Chat with us</span>
    </a>
    <a href="tel:+966500082828" class="floating-btn call-btn">
        <i class="fas fa-phone"></i>
        <span class="tooltip">Call us</span>
    </a>
</div>

<!-- JS here -->
<script src="assets/js/vendor.bundle.js" defer></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js" defer></script>
<script src="assets/js/main.js" defer></script>
<script src="assets/js/floating-buttons.js" defer></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let currentPage = window.location.pathname.split("/").pop();

        // If URL ends with "/" → treat as index
        if (currentPage === "" || currentPage === "index.php") {
            currentPage = "index";
        }

        let menuLinks = document.querySelectorAll(".navigation a");

        menuLinks.forEach(link => {
            let linkPage = link.getAttribute("href");
            if (!linkPage) return;
            linkPage = linkPage.replace(/\.php$/, "");
            if (linkPage === "./" || linkPage === "/" || linkPage === "") {
                linkPage = "index";
            }

            if (linkPage === currentPage) {
                link.parentElement.classList.add("active");

                // If inside submenu → activate parent also
                let parentMenu = link.closest(".menu-item-has-children");
                if (parentMenu) {
                    parentMenu.classList.add("active");
                }
            }
        });
    });
</script>
<script>
    const e = atob('aW5mb0BmYXRoY3JlYXRpdmUuY29t');

    // Location 1 - Header
    const headerLink = document.getElementById('header-email-link');
    const headerText = document.getElementById('header-email-text');
    if (headerLink) headerLink.href = 'mailto:' + e;
    if (headerText) headerText.textContent = e;

    // Location 2 - Contact section
    const contactLink = document.getElementById('contact-email-link');
    if (contactLink) {
        contactLink.href = 'mailto:' + e;
        contactLink.textContent = e;
    }

    // Location 3 - Address block
    const addressLink = document.getElementById('address-email-link');
    if (addressLink) {
        addressLink.href = 'mailto:' + e;
        addressLink.textContent = e;
    }

    // Location 4 - Footer block
    const footerLink = document.getElementById('footer-email-link');
    if (footerLink) {
        footerLink.href = 'mailto:' + e;
        footerLink.textContent = e;
    }
</script>
</body>


<!-- Mirrored from html.themegenix.com/evente/# by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 13 Mar 2026 07:25:19 GMT -->

</html>

<!-- Floating WhatsApp & Call Buttons -->
