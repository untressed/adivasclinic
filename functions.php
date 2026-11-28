<?php
/**
 * Adiva's Clinic Theme Functions & Setup
 *
 * @package AdivasClinic
 * @version 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'ADIVAS_THEME_VERSION', '1.2.0' );
define( 'ADIVAS_THEME_DIR', get_template_directory() );
define( 'ADIVAS_THEME_URI', get_template_directory_uri() );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function adivasclinic_setup() {
    load_theme_textdomain( 'adivasclinic', ADIVAS_THEME_DIR . '/languages' );

    global $content_width;
    if ( ! isset( $content_width ) ) {
        $content_width = 1200;
    }

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 1200, 800, true );
    add_image_size( 'adivas-treatment-card', 600, 450, true );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/main.css' );

    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    add_theme_support( 'custom-logo', array(
        'height'      => 120,
        'width'       => 120,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    add_theme_support( 'responsive-embeds' );

    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Navigation Menu', 'adivasclinic' ),
        'footer'  => esc_html__( 'Footer Menu', 'adivasclinic' ),
    ) );
}
add_action( 'after_setup_theme', 'adivasclinic_setup' );

/**
 * Enqueue scripts and styles.
 */
function adivasclinic_scripts() {
    // Google Fonts: Montserrat, Dancing Script, Plus Jakarta Sans
    wp_enqueue_style(
        'adivas-google-fonts',
        'https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:ital,wght@0,500;0,600;0,700;0,800;0,900;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Theme Main CSS (cache-busted via filemtime)
    $main_css_ver = file_exists( ADIVAS_THEME_DIR . '/assets/css/main.css' ) ? filemtime( ADIVAS_THEME_DIR . '/assets/css/main.css' ) : ADIVAS_THEME_VERSION;
    wp_enqueue_style(
        'adivas-main-style',
        ADIVAS_THEME_URI . '/assets/css/main.css',
        array( 'adivas-google-fonts' ),
        $main_css_ver
    );

    // Theme Root style.css
    wp_enqueue_style(
        'adivas-style',
        get_stylesheet_uri(),
        array( 'adivas-main-style' ),
        ADIVAS_THEME_VERSION
    );

    // Theme Main JavaScript (cache-busted via filemtime)
    $main_js_ver = file_exists( ADIVAS_THEME_DIR . '/assets/js/main.js' ) ? filemtime( ADIVAS_THEME_DIR . '/assets/js/main.js' ) : ADIVAS_THEME_VERSION;
    wp_enqueue_script(
        'adivas-main-script',
        ADIVAS_THEME_URI . '/assets/js/main.js',
        array(),
        $main_js_ver,
        true
    );

    wp_localize_script( 'adivas-main-script', 'adivasData', array(
        'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
        'clinicPhone'=> '+44 7706 125990',
        'whatsappUrl'=> 'https://wa.me/447741877254?text=' . rawurlencode("Hello Adiva's Clinic, I would like to book a consultation."),
    ) );
}
add_action( 'wp_enqueue_scripts', 'adivasclinic_scripts' );

/**
 * Helper function: Clinic details fetched directly from adivasclinic.com
 */
function adivas_get_clinic_info( $key = '' ) {
    $info = array(
        'name'          => "Adiva's Clinic Studio",
        'tagline'       => "Enhancing your natural beauty the doll way",
        'phone'         => "+44 7706 125990",
        'phone_raw'     => "447706125990",
        'email'         => "info@adivasclinic.com",
        'hours'         => "Mon – Sun: 9:00 AM – 6:00 PM",
        'address'       => "Windsor, Berkshire, United Kingdom",
        'location_note' => "Modern clinical suite with dedicated client parking",
        'consultation'  => "£40 In-Clinic Facial Aesthetic Consultation",
        'out_of_hours'  => "£10 Out-of-hours appointment surcharge",
        'qualifications'=> "Level 4 Qualified & Fully Insured Practitioners",
        'products'      => "FDA-Approved Medical-Grade Products",
        'instagram'     => "https://www.instagram.com/adivasclinic?utm_source=ig_web_button_share_sheet&igsh=ZDNIZDc0MzlxNw",
        'tiktok'        => "https://www.tiktok.com/@adivasglam?is_from_webapp=1&sender_device=pc",
    );

    if ( ! empty( $key ) && isset( $info[ $key ] ) ) {
        return $info[ $key ];
    }
    return $info;
}

/**
 * AUTOMATICALLY POPULATE ALL ADIVAS CLINIC PAGES & MENU IN WORDPRESS
 * Automatically creates all pages with proper templates and menus upon next page load.
 */
function adivas_auto_create_pages() {
    // Only run if not already completed
    if ( get_option( 'adivas_pages_created_v4' ) ) {
        return;
    }

    $pages = array(
        'home' => array(
            'title'    => 'Home',
            'slug'     => 'home',
            'template' => 'front-page.php',
            'content'  => 'Welcome to Adiva’s Clinic Studio in Windsor, Berkshire.',
        ),
        'treatments' => array(
            'title'    => 'Services & Treatments',
            'slug'     => 'treatments',
            'template' => 'page-treatments.php',
            'content'  => 'Medical-grade aesthetic treatments: Russian lips, classic lip fillers, Botox anti-wrinkle, Profhilo bioremodeling, and clinical facials.',
        ),
        'gallery' => array(
            'title'    => 'Gallery',
            'slug'     => 'gallery',
            'template' => 'page-gallery.php',
            'content'  => 'Real before and after client transformations from Adiva’s Clinic in Windsor, Berkshire.',
        ),
        'packages' => array(
            'title'    => 'Series & Packages',
            'slug'     => 'packages',
            'template' => 'page-packages.php',
            'content'  => '3-session treatment courses with exclusive savings: Lumi Eyes, Profhilo protocol, and Glass Skin transformation.',
        ),
        'about' => array(
            'title'    => 'About Us',
            'slug'     => 'about',
            'template' => 'page-about.php',
            'content'  => 'Meet practitioner Adiva. Certified Level 4 aesthetic specialist in Windsor, Berkshire offering bespoke natural beauty enhancements.',
        ),
        'faq' => array(
            'title'    => 'Frequently Asked Questions',
            'slug'     => 'faq',
            'template' => 'page-faq.php',
            'content'  => 'Everything you need to know about our treatments, booking deposits, £30 consultation fee, and recovery.',
        ),
        'contact' => array(
            'title'    => 'Book Consultation',
            'slug'     => 'book-consultation',
            'template' => 'page-book-consultation.php',
            'content'  => 'Book your bespoke facial consultation with Adiva in Windsor, Berkshire. Open 7 days a week.',
        ),
        'policies' => array(
            'title'    => 'Clinic Policies',
            'slug'     => 'policies',
            'template' => 'page-policies.php',
            'content'  => 'Clinic terms, non-refundable deposit policy, 48-hour cancellation terms, allergy patch testing, and out-of-hours appointments.',
        ),
    );

    $created_page_ids = array();

    foreach ( $pages as $key => $page_data ) {
        // Check if page already exists by path/slug
        $existing = get_page_by_path( $page_data['slug'] );

        if ( ! $existing ) {
            $page_id = wp_insert_post( array(
                'post_title'     => $page_data['title'],
                'post_name'      => $page_data['slug'],
                'post_status'    => 'publish',
                'post_type'      => 'page',
                'post_content'   => $page_data['content'],
                'comment_status' => 'closed',
            ) );

            if ( $page_id && ! is_wp_error( $page_id ) ) {
                if ( ! empty( $page_data['template'] ) ) {
                    update_post_meta( $page_id, '_wp_page_template', $page_data['template'] );
                }
                $created_page_ids[ $key ] = $page_id;
            }
        } else {
            $created_page_ids[ $key ] = $existing->ID;
            // Update template if needed
            if ( ! empty( $page_data['template'] ) ) {
                update_post_meta( $existing->ID, '_wp_page_template', $page_data['template'] );
            }
        }
    }

    // Set static front page if Home was created
    if ( ! empty( $created_page_ids['home'] ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $created_page_ids['home'] );
    }

    // Remove default WordPress "Sample Page" (post ID 2) if it still has the default title
    $sample_page = get_post( 2 );
    if ( $sample_page && 'page' === $sample_page->post_type && 'Sample Page' === $sample_page->post_title && ( empty( $created_page_ids['home'] ) || 2 !== (int) $created_page_ids['home'] ) ) {
        wp_trash_post( 2 );
    }

    // Build the Primary Navigation Menu automatically
    $menu_name = 'Barbie Primary Menu';
    $menu_exists = wp_get_nav_menu_object( $menu_name );

    if ( ! $menu_exists ) {
        $menu_id = wp_create_nav_menu( $menu_name );

        if ( ! is_wp_error( $menu_id ) ) {
            // Add items in order
            $menu_order = array(
                array( 'title' => 'HOME', 'url' => home_url( '/' ) ),
                array( 'title' => 'SERVICES', 'url' => home_url( '/treatments/' ) ),
                array( 'title' => 'GALLERY', 'url' => home_url( '/gallery/' ) ),
                array( 'title' => 'PACKAGES', 'url' => home_url( '/packages/' ) ),
                array( 'title' => 'ABOUT', 'url' => home_url( '/about/' ) ),
                array( 'title' => 'FAQ', 'url' => home_url( '/faq/' ) ),
                array( 'title' => 'CONTACT', 'url' => home_url( '/book-consultation/' ) ),
            );

            foreach ( $menu_order as $order => $item ) {
                wp_update_nav_menu_item( $menu_id, 0, array(
                    'menu-item-title'   => $item['title'],
                    'menu-item-url'     => $item['url'],
                    'menu-item-status'  => 'publish',
                    'menu-item-type'    => 'custom',
                ) );
            }

            // Assign to primary theme menu location
            $locations = get_theme_mod( 'nav_menu_locations' );
            if ( ! is_array( $locations ) ) {
                $locations = array();
            }
            $locations['primary'] = $menu_id;
            set_theme_mod( 'nav_menu_locations', $locations );
        }
    }

    // Flush rewrite rules so custom page slugs resolve cleanly
    flush_rewrite_rules( false );

    // Mark as created so it only runs once
    update_option( 'adivas_pages_created_v4', 1 );
}
add_action( 'init', 'adivas_auto_create_pages' );
