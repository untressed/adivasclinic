<?php
/**
 * The header for Adiva's Clinic theme (Barbie World Style with Gallery)
 *
 * @package AdivasClinic
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Pink Syringe Loading Screen -->
<div id="adivas-preloader" class="adivas-preloader" aria-hidden="true">
    <div class="preloader-content">
        <div class="pink-syringe-loader">
            <svg width="110" height="190" viewBox="0 0 110 190" fill="none" xmlns="http://www.w3.org/2000/svg" class="syringe-svg">
                <defs>
                    <linearGradient id="syringePinkFluid" x1="0%" y1="100%" x2="0%" y2="0%">
                        <stop offset="0%" stop-color="#D81B60"/>
                        <stop offset="55%" stop-color="#FF2B85"/>
                        <stop offset="100%" stop-color="#FF85B8"/>
                    </linearGradient>
                    <linearGradient id="syringeGlass" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.9"/>
                        <stop offset="35%" stop-color="#FFF5FA" stop-opacity="0.65"/>
                        <stop offset="100%" stop-color="#FFE0EF" stop-opacity="0.85"/>
                    </linearGradient>
                    <clipPath id="syringeBarrelClip">
                        <rect x="40" y="54" width="30" height="78" rx="4"/>
                    </clipPath>
                </defs>

                <!-- Animated Plunger (pulls upward as pink fluid fills) -->
                <g class="syringe-plunger-group">
                    <rect x="41" y="18" width="28" height="6" rx="3" fill="#5B123B"/>
                    <rect x="52" y="24" width="6" height="44" rx="2" fill="#8E687D"/>
                    <rect x="42" y="64" width="26" height="8" rx="3" fill="#300D20"/>
                </g>

                <!-- Glass Barrel -->
                <rect x="38" y="52" width="34" height="82" rx="6" fill="url(#syringeGlass)" stroke="#5B123B" stroke-width="2.2"/>

                <!-- Rising Pink Fluid inside Barrel -->
                <g clip-path="url(#syringeBarrelClip)">
                    <rect x="38" y="54" width="34" height="78" fill="url(#syringePinkFluid)" class="syringe-fluid-fill"/>
                    <!-- Glossy highlight on fluid -->
                    <rect x="44" y="54" width="5" height="78" fill="#FFFFFF" opacity="0.28"/>
                </g>

                <!-- Finger Flange -->
                <rect x="28" y="48" width="54" height="7" rx="3.5" fill="#5B123B"/>

                <!-- Measurement Tick Marks -->
                <line x1="40" y1="68" x2="49" y2="68" stroke="#5B123B" stroke-width="1.6" stroke-linecap="round"/>
                <line x1="40" y1="82" x2="47" y2="82" stroke="#5B123B" stroke-width="1.4" stroke-linecap="round"/>
                <line x1="40" y1="96" x2="49" y2="96" stroke="#5B123B" stroke-width="1.6" stroke-linecap="round"/>
                <line x1="40" y1="110" x2="47" y2="110" stroke="#5B123B" stroke-width="1.4" stroke-linecap="round"/>
                <line x1="40" y1="124" x2="49" y2="124" stroke="#5B123B" stroke-width="1.6" stroke-linecap="round"/>

                <!-- Needle Hub & Fine Needle -->
                <path d="M47 134 H63 L60 146 H50 Z" fill="#FF2B85" stroke="#5B123B" stroke-width="1.8"/>
                <rect x="53" y="146" width="4" height="8" rx="1" fill="#C4931E"/>
                <line x1="55" y1="154" x2="55" y2="178" stroke="#5B123B" stroke-width="1.8" stroke-linecap="round"/>
                <circle cx="55" cy="181" r="2.8" fill="#FF2B85" class="syringe-drop"/>
            </svg>
        </div>
        <span class="preloader-brand">ADIVA'S CLINIC</span>
        <span class="preloader-tagline"><?php esc_html_e( 'Luxury Aesthetics, Natural Results.', 'adivasclinic' ); ?></span>
    </div>
</div>
<script>
(function () {
    var navEntries = window.performance && performance.getEntriesByType ? performance.getEntriesByType('navigation') : [];
    var isReload = (navEntries.length > 0 && navEntries[0].type === 'reload') || (window.performance && performance.navigation && performance.navigation.type === 1);
    if (sessionStorage.getItem('adivasLoaderShown') && !isReload) {
        var p = document.getElementById('adivas-preloader');
        if (p) p.style.display = 'none';
    }
})();
</script>

<div id="page" class="site-wrapper">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'adivasclinic' ); ?></a>

    <!-- Top Announcement Bar -->
    <aside class="top-announcement-bar" aria-label="<?php esc_attr_e( 'Clinic Announcement', 'adivasclinic' ); ?>">
        <div class="adivas-container top-announcement-content">
            <div class="top-announcement-left">
                <span class="badge-accredited"><span class="badge-pulse"></span><?php esc_html_e( 'Level 4 Certified Aesthetic Studio · Windsor, Berkshire', 'adivasclinic' ); ?></span>
                <span class="announcement-divider">|</span>
                <span class="announcement-hours"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> <?php esc_html_e( 'Mon – Sun: 9:00 AM – 6:00 PM', 'adivasclinic' ); ?></span>
            </div>
            <div class="top-announcement-right">
                <a href="tel:+447706125990" class="top-phone-link">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>+44 7706 125990</span>
                </a>
                <span class="announcement-divider">|</span>
                <a href="https://wa.me/447741877254" target="_blank" rel="noopener noreferrer" class="top-whatsapp-link">
                    <span><?php esc_html_e( 'WhatsApp Enquiries', 'adivasclinic' ); ?></span>
                </a>
                <span class="announcement-divider">|</span>
                <div class="top-social-links">
                    <a href="<?php echo esc_url( adivas_get_clinic_info( 'instagram' ) ); ?>" target="_blank" rel="noopener noreferrer" class="top-social-link" aria-label="<?php esc_attr_e( 'Instagram', 'adivasclinic' ); ?>" title="Instagram @adivasclinic">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="<?php echo esc_url( adivas_get_clinic_info( 'tiktok' ) ); ?>" target="_blank" rel="noopener noreferrer" class="top-social-link" aria-label="<?php esc_attr_e( 'TikTok', 'adivasclinic' ); ?>" title="TikTok @adivasglam">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15.2a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.19 8.19 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.16z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Navigation Header (Barbie World Style) -->
    <header id="masthead" class="site-header barbie-header">
        <div class="adivas-container header-inner">

            <!-- Brand Logo with Pill Box + Text Stack (Matches Barbie World Studio) -->
            <div class="site-branding">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="barbie-brand-logo" rel="home">
                    <div class="brand-logo-pill">
                        <img
                            src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.png' ); ?>"
                            alt="<?php bloginfo( 'name' ); ?> Logo"
                            class="header-logo-image"
                            width="58"
                            height="58"
                            loading="eager"
                        />
                    </div>
                    <div class="brand-text-stack">
                        <span class="brand-word-top">ADIVA'S</span>
                        <span class="brand-word-bottom">CLINIC</span>
                        <span class="brand-word-sub"><?php esc_html_e( 'Luxury Aesthetics, Natural Results.', 'adivasclinic' ); ?></span>
                    </div>
                </a>
            </div>

            <!-- Centered Navigation with Dots (Matches Barbie World Studio) -->
            <nav id="site-navigation" class="main-navigation barbie-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'adivasclinic' ); ?>">
                <ul class="nav-menu barbie-menu">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" <?php echo is_front_page() ? 'class="current-menu-item"' : ''; ?>><?php esc_html_e( 'HOME', 'adivasclinic' ); ?></a></li>
                    <li class="menu-dot">&bull;</li>
                    <li><a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>" <?php echo is_page( 'treatments' ) ? 'class="current-menu-item"' : ''; ?>><?php esc_html_e( 'SERVICES', 'adivasclinic' ); ?></a></li>
                    <li class="menu-dot">&bull;</li>
                    <li><a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>" <?php echo is_page( 'gallery' ) ? 'class="current-menu-item"' : ''; ?>><?php esc_html_e( 'GALLERY', 'adivasclinic' ); ?></a></li>
                    <li class="menu-dot">&bull;</li>
                    <li><a href="<?php echo esc_url( home_url( '/packages' ) ); ?>" <?php echo is_page( 'packages' ) ? 'class="current-menu-item"' : ''; ?>><?php esc_html_e( 'PACKAGES', 'adivasclinic' ); ?></a></li>
                    <li class="menu-dot">&bull;</li>
                    <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>" <?php echo is_page( 'about' ) ? 'class="current-menu-item"' : ''; ?>><?php esc_html_e( 'ABOUT', 'adivasclinic' ); ?></a></li>
                    <li class="menu-dot">&bull;</li>
                    <li><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>" <?php echo is_page( 'faq' ) ? 'class="current-menu-item"' : ''; ?>><?php esc_html_e( 'FAQ', 'adivasclinic' ); ?></a></li>
                    <li class="menu-dot">&bull;</li>
                    <li><a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" <?php echo is_page( 'book-consultation' ) ? 'class="current-menu-item"' : ''; ?>><?php esc_html_e( 'CONTACT', 'adivasclinic' ); ?></a></li>
                </ul>
            </nav>

            <!-- Right: Hot Pink Book Now Button -->
            <div class="header-action-group">
                <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book">
                    <span><?php esc_html_e( 'BOOK NOW', 'adivasclinic' ); ?></span>
                    <span class="sparkle-icon">✦</span>
                </a>

                <!-- Mobile Hamburger Button -->
                <button id="mobile-menu-toggle" class="mobile-toggle" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'adivasclinic' ); ?>">
                    <span class="toggle-bar"></span>
                    <span class="toggle-bar"></span>
                    <span class="toggle-bar"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobile-nav-drawer" class="mobile-nav-drawer" aria-hidden="true">
            <div class="mobile-nav-content">
                <ul class="mobile-menu-list">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'adivasclinic' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/treatments' ) ); ?>"><?php esc_html_e( 'Services & Treatments', 'adivasclinic' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>"><?php esc_html_e( 'Before & After Gallery', 'adivasclinic' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/packages' ) ); ?>"><?php esc_html_e( 'Series & Packages', 'adivasclinic' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( "About Practitioner Adiva", 'adivasclinic' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>"><?php esc_html_e( 'Frequently Asked Questions', 'adivasclinic' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/policies' ) ); ?>"><?php esc_html_e( 'Clinic Policies & Terms', 'adivasclinic' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>"><?php esc_html_e( 'Book a Consultation', 'adivasclinic' ); ?></a></li>
                </ul>

                <div class="mobile-drawer-footer">
                    <a href="<?php echo esc_url( home_url( '/book-consultation' ) ); ?>" class="btn-barbie-book btn-block"><?php esc_html_e( 'BOOK NOW ✦', 'adivasclinic' ); ?></a>
                    <a href="https://wa.me/447741877254" class="btn-luxe btn-luxe-outline btn-block" target="_blank" rel="noopener noreferrer">
                        <span><?php esc_html_e( 'Chat on WhatsApp', 'adivasclinic' ); ?></span>
                    </a>
                    <div class="mobile-social-row">
                        <a href="<?php echo esc_url( adivas_get_clinic_info( 'instagram' ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer-social-pill">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                            <span><?php esc_html_e( 'Instagram', 'adivasclinic' ); ?></span>
                        </a>
                        <a href="<?php echo esc_url( adivas_get_clinic_info( 'tiktok' ) ); ?>" target="_blank" rel="noopener noreferrer" class="footer-social-pill">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15.2a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.19 8.19 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.16z"/></svg>
                            <span><?php esc_html_e( 'TikTok', 'adivasclinic' ); ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>
