<?php 
$pageTitle = "Fath Creative Projects - Branding and Exhibition Works";
$pageDescription = "View our portfolio of successful projects including exhibitions for Basamh, NUEVO at LEAP 2025, Nespresso activations, and more across KSA.";
$pageKeywords = "Exhibition Portfolio Saudi Arabia, Event Gallery Riyadh, Branding Project Case Studies";
$canonicalUrl = "https://www.fathcreative.com/projects";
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
		padding: 28px 20px;
		margin-top: -55px;
		margin-bottom: 0;
	}
}

.fath-tagline-heading {
	display: flex;
	flex-wrap: wrap;
	justify-content: center;
	align-items: center;
	gap: 12px 36px;
	margin: 0 auto 16px;
	font-size: clamp(26px, 4vw, 48px);
	font-weight: 800;
	letter-spacing: 0.06em;
	line-height: 1.15;
	color: #ffffff;
	text-transform: uppercase;
}

.fath-tagline-heading .fath-tagline-accent {
	color: #a855f7;
}

.fath-tagline-divider {
	width: min(760px, 92%);
	height: 1.5px;
	margin: 0 auto 16px;
	background: rgba(255, 255, 255, 0.45);
}

.fath-tagline-sub {
	display: flex;
	flex-wrap: wrap;
	justify-content: center;
	align-items: center;
	gap: 8px 18px;
	margin: 0;
	font-size: clamp(12px, 1.3vw, 15px);
	font-weight: 400;
	letter-spacing: 0.22em;
	color: rgba(255, 255, 255, 0.9);
	text-transform: uppercase;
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

/* Projects Page 4-Column Grid & Filter Pills */
.fath-pro-filters {
	display: flex;
	flex-wrap: wrap;
	justify-content: center;
	gap: 10px;
}

.fath-pro-filter-btn {
	padding: 8px 20px;
	border-radius: 999px;
	border: 1px solid rgba(15, 23, 42, 0.12);
	background: #ffffff;
	color: var(--td-common-black, #1c1d20);
	font-size: 13.5px;
	font-weight: 500;
	cursor: pointer;
	transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.fath-pro-filter-btn:hover {
	border-color: var(--td-theme-secondary, #8555df);
	color: var(--td-theme-secondary, #8555df);
}

.fath-pro-filter-btn.is-active {
	background: var(--td-theme-secondary, #8555df);
	border-color: var(--td-theme-secondary, #8555df);
	color: #ffffff;
	box-shadow: 0 8px 20px rgba(133, 85, 223, 0.28);
}

.fath-pro-card {
	position: relative;
	display: block;
	aspect-ratio: 4 / 3;
	border-radius: 16px;
	overflow: hidden;
	background: #140f24;
	box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
	transition: transform 0.28s ease, box-shadow 0.28s ease;
}

.fath-pro-card:hover {
	transform: translateY(-5px);
	box-shadow: 0 18px 40px rgba(133, 85, 223, 0.22);
}

.fath-pro-card-img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	display: block;
	transition: transform 0.45s ease;
}

.fath-pro-card:hover .fath-pro-card-img {
	transform: scale(1.06);
}

.fath-pro-card-overlay {
	position: absolute;
	inset: 0;
	padding: 20px;
	display: flex;
	flex-direction: column;
	justify-content: flex-end;
	background: linear-gradient(180deg, rgba(16, 12, 28, 0.08) 0%, rgba(16, 12, 28, 0.45) 55%, rgba(16, 12, 28, 0.88) 100%);
}

.fath-pro-card-title {
	margin: 0 0 6px;
	font-size: 17px;
	font-weight: 700;
	line-height: 1.3;
	color: #ffffff;
}

.fath-pro-card-loc {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	font-size: 13px;
	font-weight: 500;
	color: rgba(255, 255, 255, 0.88);
}

.fath-pro-card-loc i {
	color: #cbb3f9;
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
                    <a class="td-btn td-left-right w-100 text-center" href="contact">
                        <span class="mr10 td-text d-inline-block mr-5">Company Profile</span>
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
<script type="application/ld+json">
{
  "@context": "https://schema.org/", 
  "@type": "BreadcrumbList", 
  "itemListElement": [{
    "@type": "ListItem", 
    "position": 1, 
    "name": "Home",
    "item": "https://www.fathcreative.com/"  
  },{
    "@type": "ListItem", 
    "position": 2, 
    "name": "Projects",
    "item": "https://www.fathcreative.com/projects"  
  }]
}
</script>
<?php
include('adminpanel/database.php');
include('helpers.php');

$softColCheck = mysqli_query($conn, "SHOW COLUMNS FROM `blogs` LIKE 'soft_delete'");
$softDeleteFilter = ($softColCheck && mysqli_num_rows($softColCheck) > 0) ? " AND blogs.soft_delete = 0" : "";

$sql = "SELECT 
        blogs.*
        FROM blogs
        WHERE (blogs.blog_video IS NULL OR blogs.blog_video = ''){$softDeleteFilter}
        ORDER BY blogs.id DESC";

$result = mysqli_query($conn, $sql);

$videoSql = "SELECT blog_title, blog_video
             FROM blogs
             WHERE blog_video IS NOT NULL AND blog_video != ''{$softDeleteFilter}
             ORDER BY id DESC";
$videoResult = mysqli_query($conn, $videoSql);
?>

<!-- main-area -->
<main>

    <!-- td-breadcrumb-area-start -->
    <div class="td-breadcrumb-area td-breadcrumb-spacing bg-position"
        style="background-image: linear-gradient(rgb(0 0 0 / 54%), rgba(0, 0, 0, 0.7)), url(assets/img/banner/banner4.webp)">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="td-breadcrumb-title-wrap">
                        <h1 class="td-breadcrumb-title mb-10 wow td-animetion-left" data-wow-duration="1.5s"
                            data-wow-delay="0.3s">Our Projects</h1>
                        <div class="td-breadcrumb-list wow td-animetion-right" data-wow-duration="1.5s"
                            data-wow-delay="0.3s">
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><i class="fa-sharp fa-solid fa-angle-right fa-fw"></i></li>
                                <li class="pages">Projects</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- td-breadcrumb-area-end -->

    <div class="td-blog-area grey-bg-4 pt-80 p-relative z-index-1 fix pb-110">
        <div class="td-hero-4-blur td-team-5-blur"></div>
        <div class="td-hero-4-blur td-hero-4-blur-2 td-team-5-blur-2"></div>
        <div class="container">
            <div class="row justify-content-center mb-50">
                <div class="col-lg-10 text-center wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.3s">
                    <h5 class="para" style="font-size: 30px;">Fath Creative Project Gallery</h5>
                    <p class="para mt-20" style="text-align:justify; font-size: 16px; color: #666; line-height: 1.8;">
                        Our finest work in exhibition stand design, event management, and brand activations across Saudi Arabia, including Riyadh, Jeddah, and Dammam. We take immense pride in delivering high-quality, innovative, and impactful solutions for our clients. Over the years, our dedicated team of designers, fabricators, and event planners has successfully executed numerous large-scale projects, helping renowned brands elevate their market presence and connect meaningfully with their target audiences. From custom-built trade show booths that capture attention on the exhibition floor, to engaging point-of-sale materials (POSM) and dynamic promotional activities, our portfolio reflects our commitment to excellence and creativity. Each project is a testament to our meticulous attention to detail, strategic planning, and flawless execution. We collaborate closely with our partners to ensure every event, exhibition, and brand activation is not only visually stunning but also aligns perfectly with their marketing objectives. Browse through our successful case studies below to see how Fath Creative transforms concepts into remarkable brand experiences. Whether you are planning your next corporate event or looking to dominate the next big trade show in KSA, we are here to turn your vision into reality.
                    </p>
                </div>
            </div>

            <!-- 3-Column Video Showcase (Click-to-Play Popup Modal) -->
            <style>
                .pro-video-card {
                    border-radius: 20px;
                    overflow: hidden;
                    background: #0d0d14;
                    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.10);
                    aspect-ratio: 16 / 9;
                    position: relative;
                    cursor: pointer;
                    transition: transform 0.35s ease, box-shadow 0.35s ease;
                }
                .pro-video-card:hover {
                    transform: translateY(-6px);
                    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.18);
                }
                .pro-video-thumb {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    display: block;
                    transition: transform 0.45s ease;
                }
                .pro-video-card:hover .pro-video-thumb {
                    transform: scale(1.05);
                }
                .pro-video-overlay {
                    position: absolute;
                    inset: 0;
                    background: linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.45) 100%);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: background 0.3s ease;
                    z-index: 2;
                }
                .pro-video-card:hover .pro-video-overlay {
                    background: linear-gradient(180deg, rgba(0,0,0,0.25) 0%, rgba(0,0,0,0.6) 100%);
                }
                .pro-video-play-btn {
                    width: 62px;
                    height: 62px;
                    line-height: 62px;
                    background: #ffffff;
                    color: #111111;
                    border: none;
                    border-radius: 50%;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
                    transition: transform 0.3s ease, background 0.3s ease, color 0.3s ease;
                }
                .pro-video-play-btn svg {
                    margin-left: 3px; /* visual center for play triangle */
                    transition: transform 0.3s ease;
                }
                .pro-video-card:hover .pro-video-play-btn {
                    transform: scale(1.12);
                    background: var(--td-theme-primary, #F248B4);
                    color: #ffffff;
                }
                .pro-video-card:hover .pro-video-play-btn svg path {
                    fill: #ffffff;
                }
                .pro-video-title-badge {
                    position: absolute;
                    bottom: 14px;
                    left: 16px;
                    right: 16px;
                    color: #ffffff;
                    font-size: 14px;
                    font-weight: 600;
                    font-family: var(--td-ff-poppins, sans-serif);
                    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.7);
                    pointer-events: none;
                    z-index: 3;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                /* Video Popup Modal (Floating Dialog, Not Full Screen) */
                .pro-video-modal-overlay {
                    position: fixed;
                    inset: 0;
                    background: rgba(0, 0, 0, 0.85);
                    backdrop-filter: blur(8px);
                    -webkit-backdrop-filter: blur(8px);
                    z-index: 999999;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 20px;
                    opacity: 0;
                    visibility: hidden;
                    transition: opacity 0.3s ease, visibility 0.3s ease;
                }
                .pro-video-modal-overlay.is-active {
                    opacity: 1;
                    visibility: visible;
                }
                .pro-video-modal-card {
                    width: 100%;
                    max-width: 960px;
                    background: #111118;
                    border: 1px solid rgba(255, 255, 255, 0.14);
                    border-radius: 20px;
                    overflow: hidden;
                    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.75);
                    transform: scale(0.92);
                    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
                    position: relative;
                }
                .pro-video-modal-overlay.is-active .pro-video-modal-card {
                    transform: scale(1);
                }
                .pro-video-modal-header {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    padding: 14px 22px;
                    background: #171722;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                }
                .pro-video-modal-title {
                    font-family: var(--td-ff-poppins, sans-serif);
                    font-size: 16px;
                    font-weight: 600;
                    color: #ffffff;
                    margin: 0;
                }
                .pro-video-modal-close {
                    width: 36px;
                    height: 36px;
                    border-radius: 50%;
                    border: 1px solid rgba(255, 255, 255, 0.15);
                    background: rgba(255, 255, 255, 0.06);
                    color: #ffffff;
                    font-size: 24px;
                    line-height: 1;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    transition: all 0.25s ease;
                }
                .pro-video-modal-close:hover {
                    background: var(--td-theme-primary, #F248B4);
                    border-color: var(--td-theme-primary, #F248B4);
                    transform: rotate(90deg);
                }
                .pro-video-modal-body {
                    aspect-ratio: 16 / 9;
                    width: 100%;
                    background: #000000;
                    position: relative;
                }
                .pro-video-modal-body video {
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                    display: block;
                    outline: none;
                }
                @media (max-width: 575px) {
                    .pro-video-modal-overlay {
                        padding: 12px;
                    }
                    .pro-video-modal-header {
                        padding: 10px 16px;
                    }
                    .pro-video-modal-title {
                        font-size: 14px;
                    }
                    .pro-video-play-btn {
                        width: 50px;
                        height: 50px;
                        line-height: 50px;
                    }
                }
            </style>
            <?php
            $projectVideos = [];
            if ($videoResult && mysqli_num_rows($videoResult) > 0) {
                while ($videoRow = mysqli_fetch_assoc($videoResult)) {
                    $projectVideos[] = [
                        'title'  => $videoRow['blog_title'],
                        'mp4'    => 'adminpanel/uploads/projects/' . rawurlencode($videoRow['blog_video']),
                        'poster' => '',
                    ];
                }
            }

            $staticProjectVideos = [
                [
                    'title'  => 'Our Work Showcase',
                    'mp4'    => 'assets/pro-video/our-work.mp4',
                    'poster' => 'assets/pro-video/our-work-poster.webp',
                ],
                [
                    'title'  => 'Project Showcase Highlight',
                    'mp4'    => 'assets/pro-video/showcase-project.mp4',
                    'poster' => 'assets/pro-video/showcase-project-poster.webp',
                ],
                [
                    'title'  => 'Event & Exhibition Production',
                    'mp4'    => 'assets/pro-video/showcase-project%202.mp4',
                    'poster' => 'assets/pro-video/showcase-project-2-poster.webp',
                ],
            ];
            $projectVideos = array_merge($projectVideos, $staticProjectVideos);
            ?>
            <div class="row g-4 justify-content-center mb-50">
                <?php foreach ($projectVideos as $video) { ?>
                    <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".2s">
                        <div class="pro-video-card"
                             role="button"
                             tabindex="0"
                             aria-label="Play <?php echo htmlspecialchars($video['title']); ?>"
                             data-video-src="<?php echo $video['mp4']; ?>"
                             data-video-poster="<?php echo $video['poster']; ?>"
                             data-video-title="<?php echo htmlspecialchars($video['title']); ?>">
                            <?php if (!empty($video['poster'])) { ?>
                                <img
                                    src="<?php echo $video['poster']; ?>"
                                    alt="<?php echo htmlspecialchars($video['title']); ?>"
                                    class="pro-video-thumb"
                                    loading="lazy"
                                    width="640"
                                    height="360">
                            <?php } else { ?>
                                <video
                                    src="<?php echo $video['mp4']; ?>"
                                    class="pro-video-thumb"
                                    muted
                                    playsinline
                                    preload="metadata"></video>
                            <?php } ?>
                            <div class="pro-video-overlay">
                                <button type="button" class="pro-video-play-btn td-pulse-border" aria-label="Play video">
                                    <svg width="20" height="24" viewBox="0 0 20 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M19.8571 12L0.571429 23.1346L0.57143 0.865352L19.8571 12Z" fill="currentColor" />
                                    </svg>
                                </button>
                            </div>
                            <div class="pro-video-title-badge">
                                <i class="fa-solid fa-circle-play me-1"></i> <?php echo htmlspecialchars($video['title']); ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <!-- Video Popup Modal (Not Full Screen) -->
            <div id="proVideoModal" class="pro-video-modal-overlay" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="proVideoModalTitle">
                <div class="pro-video-modal-card" id="proVideoModalCard">
                    <div class="pro-video-modal-header">
                        <h4 id="proVideoModalTitle" class="pro-video-modal-title">Project Video</h4>
                        <button type="button" class="pro-video-modal-close" id="proVideoModalClose" aria-label="Close video popup">&times;</button>
                    </div>
                    <div class="pro-video-modal-body">
                        <video id="proModalPlayer" controls playsinline preload="auto"></video>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var modal = document.getElementById('proVideoModal');
                    var modalCard = document.getElementById('proVideoModalCard');
                    var modalTitle = document.getElementById('proVideoModalTitle');
                    var modalPlayer = document.getElementById('proModalPlayer');
                    var modalClose = document.getElementById('proVideoModalClose');
                    var cards = document.querySelectorAll('.pro-video-card');

                    // Open Video Popup Modal — MP4 only
                    function openVideoModal(src, title, poster) {
                        if (!modal || !modalPlayer) return;

                        modalTitle.textContent = title || 'Project Video';
                        modalPlayer.poster = poster || '';
                        modalPlayer.src = src;
                        modalPlayer.currentTime = 0;
                        modalPlayer.load();

                        modal.classList.add('is-active');
                        modal.setAttribute('aria-hidden', 'false');
                        document.body.style.overflow = 'hidden';

                        var playPromise = modalPlayer.play();
                        if (playPromise && typeof playPromise.catch === 'function') {
                            playPromise.catch(function () {});
                        }
                    }

                    // Close Video Popup Modal
                    function closeVideoModal() {
                        if (!modal || !modalPlayer) return;

                        modalPlayer.pause();
                        modalPlayer.removeAttribute('src');
                        modalPlayer.load();

                        modal.classList.remove('is-active');
                        modal.setAttribute('aria-hidden', 'true');
                        document.body.style.overflow = '';
                    }

                    // Bind Card click and keyboard activation
                    cards.forEach(function (card) {
                        function handleTrigger(e) {
                            e.preventDefault();
                            var src = card.getAttribute('data-video-src');
                            var title = card.getAttribute('data-video-title');
                            var poster = card.getAttribute('data-video-poster');
                            openVideoModal(src, title, poster);
                        }

                        card.addEventListener('click', handleTrigger);
                        card.addEventListener('keydown', function (e) {
                            if (e.key === 'Enter' || e.key === ' ') {
                                handleTrigger(e);
                            }
                        });
                    });

                    // Modal close events
                    if (modalClose) {
                        modalClose.addEventListener('click', function (e) {
                            e.stopPropagation();
                            closeVideoModal();
                        });
                    }

                    // Click outside card (on dark backdrop) closes modal
                    if (modal) {
                        modal.addEventListener('click', function (e) {
                            if (!modalCard.contains(e.target)) {
                                closeVideoModal();
                            }
                        });
                    }

                    // Escape key closes modal
                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape' && modal && modal.classList.contains('is-active')) {
                            closeVideoModal();
                        }
                    });
                });
            </script>

            <?php
            $projectsList = [];
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $projectsList[] = $row;
                }
            }

            $categoryMap = [
                'exhibition-stands' => ['label' => 'Exhibition Stands', 'pattern' => '/\b(exhibition|stand|booth|pavilion|stall|leap|cityscape)\b/i'],
                'events'            => ['label' => 'Events', 'pattern' => '/\b(event|events|gala|launch|conference|stage|festival)\b/i'],
                'signage'           => ['label' => 'Signage', 'pattern' => '/\b(signage|sign|signs|illuminated|led|fascia)\b/i'],
                'branding'          => ['label' => 'Branding', 'pattern' => '/\b(branding|brand|sticker|vinyl|corporate)\b/i'],
                'podiums-displays'  => ['label' => 'Podiums & Displays', 'pattern' => '/\b(podium|podiums|display|displays|kiosk|kiosks|posm|counter|shelving)\b/i'],
                'vehicle-branding'  => ['label' => 'Vehicle Branding', 'pattern' => '/\b(vehicle|fleet|car|truck|van|isuzu|wrap)\b/i'],
                'mall-activations'  => ['label' => 'Mall Activations', 'pattern' => '/\b(mall|activation|activations|pop-up|nespresso|sampling)\b/i'],
                '3d-models'         => ['label' => '3D Models', 'pattern' => '/\b(3d|model|models|render|visualization|styrofoam)\b/i'],
            ];
            ?>

            <!-- Category Filter Pills -->
            <div class="fath-pro-filters mb-35" id="fathProFilters">
                <button type="button" class="fath-pro-filter-btn is-active" data-filter="all">All Projects</button>
                <?php foreach ($categoryMap as $slug => $catInfo) { ?>
                    <button type="button" class="fath-pro-filter-btn" data-filter="<?php echo $slug; ?>">
                        <?php echo htmlspecialchars($catInfo['label']); ?>
                    </button>
                <?php } ?>
            </div>

            <!-- 4-Column Project Grid -->
            <div class="row g-4 fath-pro-grid" id="fathProGrid">
                <?php foreach ($projectsList as $row) {
                    $loc = trim((string)($row['blog_location'] ?? ''));
                    $haystack = ($row['blog_title'] ?? '') . ' ' . ($row['blog_description'] ?? '') . ' ' . ($row['slug'] ?? '');
                    $matchedCats = [];
                    foreach ($categoryMap as $slug => $catInfo) {
                        if (preg_match($catInfo['pattern'], $haystack)) {
                            $matchedCats[] = $slug;
                        }
                    }
                    ?>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-12 fath-pro-item" data-categories="<?php echo htmlspecialchars(implode(' ', $matchedCats)); ?>">
                        <a href="projects/<?php echo htmlspecialchars($row['slug']); ?>" class="fath-pro-card">
                            <img src="adminpanel/uploads/projects/<?php echo htmlspecialchars($row['blog_image']); ?>"
                                alt="<?php echo htmlspecialchars($row['blog_title']); ?>"
                                class="fath-pro-card-img"
                                loading="lazy">
                            <div class="fath-pro-card-overlay">
                                <h3 class="fath-pro-card-title"><?php echo htmlspecialchars($row['blog_title']); ?></h3>
                                <?php if ($loc !== '') { ?>
                                    <span class="fath-pro-card-loc">
                                        <i class="fa-regular fa-location-dot"></i>
                                        <?php echo htmlspecialchars($loc); ?>
                                    </span>
                                <?php } ?>
                            </div>
                        </a>
                    </div>
                <?php } ?>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var filterWrap = document.getElementById('fathProFilters');
                    var items = document.querySelectorAll('.fath-pro-item');
                    if (!filterWrap || !items.length) return;

                    filterWrap.addEventListener('click', function (e) {
                        var btn = e.target.closest('.fath-pro-filter-btn');
                        if (!btn) return;

                        filterWrap.querySelectorAll('.fath-pro-filter-btn').forEach(function (b) {
                            b.classList.remove('is-active');
                        });
                        btn.classList.add('is-active');

                        var filter = btn.getAttribute('data-filter');
                        items.forEach(function (item) {
                            var cats = (item.getAttribute('data-categories') || '').split(/\s+/);
                            if (filter === 'all' || cats.indexOf(filter) !== -1) {
                                item.style.display = '';
                            } else {
                                item.style.display = 'none';
                            }
                        });
                    });
                });
            </script>
        </div>
    </div>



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

