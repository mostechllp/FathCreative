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

    <link rel="icon" type="image/svg+xml" href="assets/img/logo/favicon.svg">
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

        document.addEventListener('click', function (e) {
            if (e.target.closest('.js-open-quote-modal')) {
                openQuoteModal(e);
            }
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