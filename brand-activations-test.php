<?php 
$pageTitle = "Brand Activation Services in Saudi Arabia - Fath Creative";
$pageDescription = "Creative on-ground brand activations that connect your brand with the audience through impactful experiences and engagement across Saudi Arabia.";
$pageKeywords = "Brand Activations Saudi Arabia, Marketing Engagement Riyadh, On-ground Activation Jeddah";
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
    "name": "Services",
    "item": "https://www.fathcreative.com/services"  
  },{
    "@type": "ListItem", 
    "position": 3, 
    "name": "Brand Activations",
    "item": "https://www.fathcreative.com/brand-activations"  
  }]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [{
    "@type": "Question",
    "name": "What are brand activation services?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Brand activation involves creating interactive campaigns that engage customers and promote your brand effectively."
    }
  },{
    "@type": "Question",
    "name": "Where can brand activations be conducted?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "They can be conducted in malls, retail stores, outdoor locations, exhibitions, and events."
    }
  },{
    "@type": "Question",
    "name": "Do you provide promoters and staff?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, we provide trained promoters and event staff for all activation activities."
    }
  },{
    "@type": "Question",
    "name": "Can you handle complete activation campaigns?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, we manage everything from planning and design to execution and reporting."
    }
  },{
    "@type": "Question",
    "name": "Do you offer customized brand activation concepts?",
    "acceptedAnswer": {
      "@type": "Answer",
      "text": "Yes, we create customized brand activation ideas tailored to your target audience, campaign goals, and brand identity to maximize engagement and customer interaction."
    }
  }]
}
</script>

<!-- main-area -->
<main>

    <!-- td-breadcrumb-area-start -->
       <div class="td-breadcrumb-area td-breadcrumb-spacing bg-position" style="background-image: linear-gradient(rgb(0 0 0 / 54%), rgba(0, 0, 0, 0.7)), url(assets/img/banner/banner4.webp)">

        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="td-breadcrumb-title-wrap">
                        <h1 class="td-breadcrumb-title mb-10 wow td-animetion-left" data-wow-duration="1.5s"
                            data-wow-delay="0.3s">Brand Activations</h1>
                        <div class="td-breadcrumb-list wow td-animetion-right" data-wow-duration="1.5s"
                            data-wow-delay="0.3s">
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><i class="fa-sharp fa-solid fa-angle-right fa-fw"></i></li>
                                <li class="pages"><a href="services.php">Services</a></li>
                                <li><i class="fa-sharp fa-solid fa-angle-right fa-fw"></i></li>
                                <li class="pages">Brand Activations</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- td-breadcrumb-area-end -->

    <!-- td-blog-area-start -->
    <div class="td-about-area pt-95">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="td-about-2-thumb p-relative mb-30">
                        <img class="thumb wow td-animetion-left" data-wow-duration="1.5s" data-wow-delay="0.2s"
                            src="assets/img/projects/brand-activations.webp" alt="Brand Activations by Fath Creative"
                            width="837" height="628"
                            style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.2s; animation-name: td-animetion-left; max-width: 520px; max-height: 420px; width: 100%; object-fit: cover; margin: 0 auto; display: block;">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="td-about-2-content-wrap ml-55 mb-30 wow fadeInRight" data-wow-duration="1.5s"
                        data-wow-delay="0.3s"
                        style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.3s; animation-name: fadeInRight;">
                        <div class="td-about-2-content">
                            <h2 class="td-section-title mb-10">Creating Memorable Brand Activations That Drive Engagement</h2>

                            <p class="para">
                                Our brand activation services are designed to create meaningful interactions between your brand and your audience. We develop engaging campaigns that capture attention, build awareness, and leave a lasting impression.
                            </p>

                            <p class="para">
                                From concept to execution, we manage every aspect of brand activations including planning, setup, and on-ground coordination. Whether it is in-store, outdoor, or promotional events, we ensure impactful experiences that connect with your target audience.
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="td-feature-area bg-position pt-120 pb-80" style="background: linear-gradient(135deg, #7935f9 0%, #9b5ffb 50%, #c488f9 100%);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="td-feature-4-wrap text-center mb-50 wow fadeInUp" data-wow-duration="1.5s"
                        data-wow-delay="0.3s"
                        style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.3s; animation-name: fadeInUp;">
                        <h2 class="td-section-title text-white mb-15">Our Brand Activation Process</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.3s"
                    style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.3s; animation-name: fadeInUp;">
                    <div class="td-feature-3-wrap mr-60 mb-30">
                        <span class="td-feature-3-icon d-flex justify-content-center mb-20"><i class="fa fa-line-chart"></i></span>
                        <h3 class="td-feature-3-title mb-15">Strategy & Planning</h3>
                        <p class="td-feature-3-text">
                            We understand your brand goals, target audience, and campaign objectives to develop an effective activation strategy.
                        </p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.5s"
                    style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.5s; animation-name: fadeInUp;">
                    <div class="td-feature-3-wrap mr-60 mb-30">
                        <span class="td-feature-3-icon d-flex justify-content-center mb-20"><i
                                class="fa fa-paint-brush"></i></span>
                        <h3 class="td-feature-3-title mb-15">Concept Design</h3>
                        <p class="td-feature-3-text">
                            Our team creates innovative activation concepts with engaging ideas, visuals, and interactive elements that attract attention.
                        </p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.7s"
                    style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.7s; animation-name: fadeInUp;">
                    <div class="td-feature-3-wrap mr-60 mb-30">
                        <span class="td-feature-3-icon d-flex justify-content-center mb-20"><i class="fa fa-cogs"></i></span>
                        <h3 class="td-feature-3-title mb-15">Execution & Setup</h3>
                        <p class="td-feature-3-text">
                            We handle fabrication, setup, staffing, and logistics to ensure smooth execution of activation activities at the venue.
                        </p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.9s"
                    style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.9s; animation-name: fadeInUp;">
                    <div class="td-feature-3-wrap mr-60 mb-30">
                        <span class="td-feature-3-icon d-flex justify-content-center mb-20"><i
                                class="fa fa-bar-chart"></i></span>
                        <h3 class="td-feature-3-title mb-15">Reporting</h3>
                        <p class="td-feature-3-text">
                            Our team supervises on-site activities and provides performance insights to evaluate engagement and campaign success.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="td-about-area pt-95">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="td-about-2-content-wrap ml-55 mb-30 wow fadeInRight" data-wow-duration="1.5s"
                        data-wow-delay="0.3s"
                        style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.3s; animation-name: fadeInRight;">
                        <div class="td-about-2-content">
                            <h2 class="td-section-title mb-30 text-center">What We Offer</h2>
                        </div>
                        <div class="td-about-2-list mb-30">
                            <ul>
                                <li>
                                    <span class="mr-15">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M24 11.9943V13.0063C23.9986 15.3784 23.2305 17.6864 21.8103 19.5863C20.39 21.4862 18.3936 22.876 16.1189 23.5486C13.8442 24.2211 11.413 24.1404 9.18791 23.3183C6.96285 22.4963 5.06312 20.977 3.77206 18.9871C2.48099 16.9971 1.86777 14.6432 2.02384 12.2762C2.17992 9.90931 3.09693 7.65625 4.63811 5.85307C6.17929 4.0499 8.26206 2.79322 10.5758 2.27046C12.8895 1.7477 15.3103 1.98687 17.477 2.9523M24 4.2063L13 15.2173L9.7 11.9173" stroke="#5033FF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <span>In-store Brand Activations</span>
                                </li>
                                <li>
                                    <span class="mr-15">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M24 11.9943V13.0063C23.9986 15.3784 23.2305 17.6864 21.8103 19.5863C20.39 21.4862 18.3936 22.876 16.1189 23.5486C13.8442 24.2211 11.413 24.1404 9.18791 23.3183C6.96285 22.4963 5.06312 20.977 3.77206 18.9871C2.48099 16.9971 1.86777 14.6432 2.02384 12.2762C2.17992 9.90931 3.09693 7.65625 4.63811 5.85307C6.17929 4.0499 8.26206 2.79322 10.5758 2.27046C12.8895 1.7477 15.3103 1.98687 17.477 2.9523M24 4.2063L13 15.2173L9.7 11.9173" stroke="#5033FF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <span>Mall and Outdoor Promotions</span>
                                </li>
                                <li>
                                    <span class="mr-15">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M24 11.9943V13.0063C23.9986 15.3784 23.2305 17.6864 21.8103 19.5863C20.39 21.4862 18.3936 22.876 16.1189 23.5486C13.8442 24.2211 11.413 24.1404 9.18791 23.3183C6.96285 22.4963 5.06312 20.977 3.77206 18.9871C2.48099 16.9971 1.86777 14.6432 2.02384 12.2762C2.17992 9.90931 3.09693 7.65625 4.63811 5.85307C6.17929 4.0499 8.26206 2.79322 10.5758 2.27046C12.8895 1.7477 15.3103 1.98687 17.477 2.9523M24 4.2063L13 15.2173L9.7 11.9173" stroke="#5033FF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <span>Product Sampling Campaigns</span>
                                </li>
                                <li>
                                    <span class="mr-15">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M24 11.9943V13.0063C23.9986 15.3784 23.2305 17.6864 21.8103 19.5863C20.39 21.4862 18.3936 22.876 16.1189 23.5486C13.8442 24.2211 11.413 24.1404 9.18791 23.3183C6.96285 22.4963 5.06312 20.977 3.77206 18.9871C2.48099 16.9971 1.86777 14.6432 2.02384 12.2762C2.17992 9.90931 3.09693 7.65625 4.63811 5.85307C6.17929 4.0499 8.26206 2.79322 10.5758 2.27046C12.8895 1.7477 15.3103 1.98687 17.477 2.9523M24 4.2063L13 15.2173L9.7 11.9173" stroke="#5033FF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <span>Roadshows and Promotional Events</span>
                                </li>
                                <li>
                                    <span class="mr-15">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M24 11.9943V13.0063C23.9986 15.3784 23.2305 17.6864 21.8103 19.5863C20.39 21.4862 18.3936 22.876 16.1189 23.5486C13.8442 24.2211 11.413 24.1404 9.18791 23.3183C6.96285 22.4963 5.06312 20.977 3.77206 18.9871C2.48099 16.9971 1.86777 14.6432 2.02384 12.2762C2.17992 9.90931 3.09693 7.65625 4.63811 5.85307C6.17929 4.0499 8.26206 2.79322 10.5758 2.27046C12.8895 1.7477 15.3103 1.98687 17.477 2.9523M24 4.2063L13 15.2173L9.7 11.9173" stroke="#5033FF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <span>Interactive Brand Experiences</span>
                                </li>
                                <li>
                                    <span class="mr-15">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M24 11.9943V13.0063C23.9986 15.3784 23.2305 17.6864 21.8103 19.5863C20.39 21.4862 18.3936 22.876 16.1189 23.5486C13.8442 24.2211 11.413 24.1404 9.18791 23.3183C6.96285 22.4963 5.06312 20.977 3.77206 18.9871C2.48099 16.9971 1.86777 14.6432 2.02384 12.2762C2.17992 9.90931 3.09693 7.65625 4.63811 5.85307C6.17929 4.0499 8.26206 2.79322 10.5758 2.27046C12.8895 1.7477 15.3103 1.98687 17.477 2.9523M24 4.2063L13 15.2173L9.7 11.9173" stroke="#5033FF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <span>Staffing and Brand Promoters</span>
                                </li>
                                <li>
                                    <span class="mr-15">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M24 11.9943V13.0063C23.9986 15.3784 23.2305 17.6864 21.8103 19.5863C20.39 21.4862 18.3936 22.876 16.1189 23.5486C13.8442 24.2211 11.413 24.1404 9.18791 23.3183C6.96285 22.4963 5.06312 20.977 3.77206 18.9871C2.48099 16.9971 1.86777 14.6432 2.02384 12.2762C2.17992 9.90931 3.09693 7.65625 4.63811 5.85307C6.17929 4.0499 8.26206 2.79322 10.5758 2.27046C12.8895 1.7477 15.3103 1.98687 17.477 2.9523M24 4.2063L13 15.2173L9.7 11.9173" stroke="#5033FF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <span>Activation Setup and Branding</span>
                                </li>
                                <li>
                                    <span class="mr-15">
                                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M24 11.9943V13.0063C23.9986 15.3784 23.2305 17.6864 21.8103 19.5863C20.39 21.4862 18.3936 22.876 16.1189 23.5486C13.8442 24.2211 11.413 24.1404 9.18791 23.3183C6.96285 22.4963 5.06312 20.977 3.77206 18.9871C2.48099 16.9971 1.86777 14.6432 2.02384 12.2762C2.17992 9.90931 3.09693 7.65625 4.63811 5.85307C6.17929 4.0499 8.26206 2.79322 10.5758 2.27046C12.8895 1.7477 15.3103 1.98687 17.477 2.9523M24 4.2063L13 15.2173L9.7 11.9173" stroke="#5033FF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </span>
                                    <span>Campaign Monitoring and Reporting</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="td-faq-area pt-50 pb-140">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="td-faq-wrapper mr-40 ml-40">
                        <div class="text-center wow fadeInUp" data-wow-duration="1.5s" data-wow-delay="0.3s"
                            style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.3s; animation-name: fadeInUp;">
                            <h2 class="td-faq-title mb-20">Have any questions?<br> Find answers here!</h2>
                        </div>
                        <div class="td-faq-wrapper">
                            <div class="accordion" id="general_faqaccordion">
                                <div class="accordion-item wow fadeInUp" data-wow-duration="1.5s"
                                    data-wow-delay="0.2s"
                                    style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.2s; animation-name: fadeInUp;">
                                    <h2 class="accordion-header" id="order_one">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#order__collapse_one"
                                            aria-expanded="false" aria-controls="order__collapse_one">
                                            What are brand activation services?
                                            <span class="accordion-btn"></span>
                                        </button>
                                    </h2>
                                    <div id="order__collapse_one" class="accordion-collapse collapse"
                                        aria-labelledby="order_one" data-bs-parent="#general_faqaccordion" style="">
                                        <div class="accordion-body td-faq-details-para">
                                            <p>Brand activation involves creating interactive campaigns that engage customers and promote your brand effectively.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item wow fadeInUp" data-wow-duration="1.5s"
                                    data-wow-delay="0.3s"
                                    style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.3s; animation-name: fadeInUp;">
                                    <h2 class="accordion-header" id="order_two">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#order__collapse_two"
                                            aria-expanded="false" aria-controls="order__collapse_two">
                                            Where can brand activations be conducted?
                                            <span class="accordion-btn"></span>
                                        </button>
                                    </h2>
                                    <div id="order__collapse_two" class="accordion-collapse collapse"
                                        aria-labelledby="order_two" data-bs-parent="#general_faqaccordion">
                                        <div class="accordion-body td-faq-details-para">
                                            <p>They can be conducted in malls, retail stores, outdoor locations, exhibitions, and events.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item wow fadeInUp" data-wow-duration="1.5s"
                                    data-wow-delay="0.4s"
                                    style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.4s; animation-name: fadeInUp;">
                                    <h2 class="accordion-header" id="order_three">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#order__collapse_three"
                                            aria-expanded="false" aria-controls="order__collapse_three">
                                            Do you provide promoters and staff?
                                            <span class="accordion-btn"></span>
                                        </button>
                                    </h2>
                                    <div id="order__collapse_three" class="accordion-collapse collapse"
                                        aria-labelledby="order_three" data-bs-parent="#general_faqaccordion">
                                        <div class="accordion-body td-faq-details-para">
                                            <p>Yes, we provide trained promoters and event staff for all activation activities.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item wow fadeInUp" data-wow-duration="1.5s"
                                    data-wow-delay="0.5s"
                                    style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.5s; animation-name: fadeInUp;">
                                    <h2 class="accordion-header" id="order_four">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#order__collapse_four"
                                            aria-expanded="false" aria-controls="order__collapse_four">
                                            Can you handle complete activation campaigns?
                                            <span class="accordion-btn"></span>
                                        </button>
                                    </h2>
                                    <div id="order__collapse_four" class="accordion-collapse collapse"
                                        aria-labelledby="order_four" data-bs-parent="#general_faqaccordion">
                                        <div class="accordion-body td-faq-details-para">
                                            <p>Yes, we manage everything from planning and design to execution and reporting.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item wow fadeInUp" data-wow-duration="1.5s"
                                    data-wow-delay="0.5s"
                                    style="visibility: visible; animation-duration: 1.5s; animation-delay: 0.5s; animation-name: fadeInUp;">
                                    <h2 class="accordion-header" id="order_five">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#order__collapse_five"
                                            aria-expanded="false" aria-controls="order__collapse_five">
                                            Do you offer customized brand activation concepts?
                                            <span class="accordion-btn"></span>
                                        </button>
                                    </h2>
                                    <div id="order__collapse_five" class="accordion-collapse collapse"
                                        aria-labelledby="order_five" data-bs-parent="#general_faqaccordion">
                                        <div class="accordion-body td-faq-details-para">
                                            <p>Yes, we create customized brand activation ideas tailored to your target audience, campaign goals, and brand identity to maximize engagement and customer interaction.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- td-blog-area-end -->

    <?php
$all_services = [
    ['url' => 'event-management.php', 'img' => 'assets/img/projects/event-production.webp', 'title' => 'Event Production', 'desc' => 'Turnkey event production including custom staging, trussing, LED walls, lighting, and AV execution.'],
    ['url' => 'exhibition-tradeshows.php', 'img' => 'assets/img/projects/img11.webp', 'title' => 'Exhibition & Tradeshows', 'desc' => 'Design and execution of visually compelling exhibition spaces that maximize brand presence.'],
    ['url' => 'posm-activities.php', 'img' => 'assets/img/projects/kiosks.webp', 'title' => 'Kiosks', 'desc' => 'Custom retail, mall, and promotional kiosks designed for maximum brand visibility and engagement.'],
    ['url' => 'brand-activations.php', 'img' => 'assets/img/projects/brand-activations.webp', 'title' => 'Brand Activations', 'desc' => 'Interactive brand activation campaigns connecting brands and customers.'],
    ['url' => '3D-designs.php', 'img' => 'assets/img/projects/img7.webp', 'title' => '3D Designs', 'desc' => 'Innovative 3D exhibition stand conceptual architecture rendering and designs.'],
    ['url' => 'fabrication-and-production.php', 'img' => 'assets/img/projects/img12.webp', 'title' => 'Fabrication & Production', 'desc' => 'High-quality carpentry fabrication and exhibition stand production workshop.'],
    ['url' => 'technology-solutions.php', 'img' => 'assets/img/projects/img13.webp', 'title' => 'Technology Solutions', 'desc' => 'Smart technology solutions that enhance customer interaction and improve overall brand experiences.'],
    ['url' => 'digital-marketing-solutions.php', 'img' => 'assets/img/projects/img14.webp', 'title' => 'Digital Marketing', 'desc' => 'Result-driven digital marketing strategies that increase online visibility and strengthen brand presence.']
];

$current_page = basename($_SERVER['PHP_SELF']);
$related = [];
foreach ($all_services as $service) {
    if ($service['url'] !== $current_page) {
        $related[] = $service;
    }
}
// Shuffle and pick 3
shuffle($related);
$related = array_slice($related, 0, 3);
?>
<style>
    .td-related-services-area .td-blog-item {
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .td-related-services-area .td-blog-thumb {
        aspect-ratio: 4 / 3;
        overflow: hidden;
        border-radius: 8px 8px 0 0;
    }
    .td-related-services-area .td-blog-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .td-related-services-area .td-blog-content {
        flex: 1;
    }
</style>
<div class="td-related-services-area pt-100 pb-80" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-8">
                <div class="td-schedule-2-title-wrap text-center mb-40 wow fadeInUp" data-wow-duration="1.5s"
                    data-wow-delay="0.3s">
                    <h2 class="td-section-title">Related Services</h2>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($related as $item): ?>
                <div class="col-xl-4 col-lg-4 col-md-6 d-flex">
                    <div class="td-blog-item w-100 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s"
                        style="background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-radius: 8px;">
                        <div class="td-blog-thumb p-relative fix">
                            <a href="<?php echo $item['url']; ?>">
                                <img class="w-100" src="<?php echo $item['img']; ?>" alt="<?php echo $item['title']; ?>"
                                    width="800" height="600" loading="lazy" style="border-radius: 8px 8px 0 0;">
                            </a>
                        </div>
                        <div class="td-blog-content p-3">
                            <h3 class="td-section-subtitle td-section-subtitle-2 td-section-subtitle-3 mb-20"
                                style="font-size: 1.25rem; text-transform: capitalize;">
                                <a href="<?php echo $item['url']; ?>"><?php echo $item['title']; ?></a>
                            </h3>
                            <div class="td-blog-date">
                                <p style="font-size:14px; text-align:justify; margin-bottom: 0;">
                                    <?php echo $item['desc']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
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
                                    <p>© All Rights Reserved | Developed by <a href="https://mostech.ae/" target="_blank" rel="noopener noreferrer" style="color: inherit;"><b>Mostech Business Solutions</b></a></p>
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

<style>
.floating-buttons {
    position: fixed;
    bottom: 90px;
    right: 50px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 12px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);
    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.floating-buttons.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.floating-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    position: relative;
}

.floating-btn:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 16px rgba(0,0,0,0.2);
}

.whatsapp-btn {
    background-color: #25D366;
}

.call-btn {
    background-color: #7a34fa;
}

.floating-btn i {
    font-size: 24px;
    color: white;
}

/* Tooltip on hover */
.floating-btn .tooltip {
    position: absolute;
    right: 60px;
    background: #1a1a2e;
    color: white;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    white-space: nowrap;
    font-family: "Outfit", sans-serif;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    letter-spacing: 0.3px;
}

.floating-btn .tooltip::after {
    content: '';
    position: absolute;
    right: -6px;
    top: 50%;
    transform: translateY(-50%);
    width: 0;
    height: 0;
    border-left: 6px solid #1a1a2e;
    border-top: 6px solid transparent;
    border-bottom: 6px solid transparent;
}

.floating-btn:hover .tooltip {
    opacity: 1;
    visibility: visible;
    right: 70px;
}

/* Responsive */
@media (max-width: 768px) {
    .floating-buttons { 
        bottom: 60px;
        right: 15px; 
        gap: 10px; 
    }
    .floating-btn { 
        width: 36px; 
        height: 36px; 
    }
    .floating-btn i { 
        font-size: 20px; 
    }
    .floating-btn .tooltip {
        font-size: 11px;
        padding: 4px 10px;
        right: 52px;
    }
    .floating-btn:hover .tooltip {
        right: 60px;
    }
}
</style>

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

<script>
// Same animation as back-to-top button - appears when scrolling down
(function() {
    const floatingButtons = document.getElementById('floatingButtons');
    let scrollTimeout;
    
    function checkScroll() {
        if (!floatingButtons) return;
        
        // Show buttons when scrolled down more than 300px (adjustable)
        if (window.scrollY > 300) {
            floatingButtons.classList.add('show');
        } else {
            floatingButtons.classList.remove('show');
        }
    }
    
    // Check on scroll with throttle for performance
    window.addEventListener('scroll', function() {
        if (scrollTimeout) {
            window.cancelAnimationFrame(scrollTimeout);
        }
        scrollTimeout = window.requestAnimationFrame(function() {
            checkScroll();
        });
    });
    
    // Check on page load
    document.addEventListener('DOMContentLoaded', checkScroll);
    
    // Also check on page load in case of delayed content
    window.addEventListener('load', checkScroll);
})();
</script>
