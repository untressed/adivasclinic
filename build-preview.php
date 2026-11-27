<?php
/**
 * Static Preview Builder for GitHub Pages.
 * Renders the WordPress theme templates into static HTML pages for client review.
 * Usage: php build-preview.php [output_dir] [base_path]
 */

$theme_dir = __DIR__;
$out_dir   = $argv[1] ?? ( $theme_dir . '/_site' );
$base_path = rtrim( $argv[2] ?? '', '/' ); // e.g. '/adivasclinic' for GitHub Pages

$GLOBALS['preview_base_path'] = $base_path;
$GLOBALS['preview_current_slug'] = '';
$GLOBALS['preview_current_title'] = "Adiva's Clinic | Luxury Aesthetics, Natural Results.";

function adivas_get_clinic_info( $key = '' ) {
    $info = array(
        'name'          => "Adiva's Clinic",
        'tagline'       => "Luxury Aesthetics, Natural Results.",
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

function language_attributes() { echo 'lang="en-GB"'; }
function bloginfo( $show = '' ) {
    if ( 'charset' === $show ) { echo 'UTF-8'; }
    elseif ( 'name' === $show ) { echo "Adiva's Clinic"; }
    else { echo "Adiva's Clinic"; }
}
function body_class( $class = '' ) {
    $classes = trim( 'adivas-preview ' . ( is_front_page() ? 'home page-template-front-page' : 'page' ) . ' ' . $class );
    echo 'class="' . htmlspecialchars( $classes, ENT_QUOTES, 'UTF-8' ) . '"';
}
function wp_body_open() {}
function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_html_e( $text, $domain = '' ) { echo htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_attr_e( $text, $domain = '' ) { echo htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $url ) { return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' ); }

function get_template_directory_uri() {
    return $GLOBALS['preview_base_path'];
}

function home_url( $path = '/' ) {
    $base = $GLOBALS['preview_base_path'];
    if ( '/' === $path || '' === $path ) {
        return '' === $base ? './' : $base . '/';
    }
    // Preserve query string if present (e.g. /book-consultation?treatment=...)
    $parts = explode( '?', $path, 2 );
    $clean = '/' . trim( $parts[0], '/' ) . '/';
    $query = isset( $parts[1] ) ? '?' . $parts[1] : '';
    return $base . $clean . $query;
}

function is_front_page() {
    return '' === $GLOBALS['preview_current_slug'];
}

function is_page( $slug = '' ) {
    return $GLOBALS['preview_current_slug'] === trim( (string) $slug, '/' );
}

function wp_head() {
    $base    = $GLOBALS['preview_base_path'];
    $title   = esc_html( $GLOBALS['preview_current_title'] );
    $css_ver = file_exists( __DIR__ . '/assets/css/main.css' ) ? filemtime( __DIR__ . '/assets/css/main.css' ) : time();
    $sty_ver = file_exists( __DIR__ . '/style.css' ) ? filemtime( __DIR__ . '/style.css' ) : time();
    echo "<title>{$title}</title>\n";
    echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Montserrat:ital,wght@0,500;0,600;0,700;0,800;0,900;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">' . "\n";
    echo '<link rel="stylesheet" href="' . esc_url( $base . '/assets/css/main.css?v=' . $css_ver ) . '">' . "\n";
    echo '<link rel="stylesheet" href="' . esc_url( $base . '/style.css?v=' . $sty_ver ) . '">' . "\n";
}

function wp_footer() {
    $base   = $GLOBALS['preview_base_path'];
    $js_ver = file_exists( __DIR__ . '/assets/js/main.js' ) ? filemtime( __DIR__ . '/assets/js/main.js' ) : time();
    echo '<script src="' . esc_url( $base . '/assets/js/main.js?v=' . $js_ver ) . '"></script>' . "\n";
}

function get_header() {
    include __DIR__ . '/header.php';
}

function get_footer() {
    include __DIR__ . '/footer.php';
}

function copy_dir( $src, $dst ) {
    if ( ! is_dir( $dst ) ) {
        mkdir( $dst, 0777, true );
    }
    $items = scandir( $src );
    foreach ( $items as $item ) {
        if ( '.' === $item || '..' === $item ) {
            continue;
        }
        $s = $src . '/' . $item;
        $d = $dst . '/' . $item;
        if ( is_dir( $s ) ) {
            copy_dir( $s, $d );
        } else {
            copy( $s, $d );
        }
    }
}

if ( ! is_dir( $out_dir ) ) {
    mkdir( $out_dir, 0777, true );
}

copy_dir( $theme_dir . '/assets', $out_dir . '/assets' );
copy( $theme_dir . '/style.css', $out_dir . '/style.css' );

$pages = array(
    array( 'slug' => '',                  'template' => 'front-page.php',             'title' => "Adiva's Clinic | Luxury Aesthetics, Natural Results." ),
    array( 'slug' => 'treatments',        'template' => 'page-treatments.php',        'title' => "Services & Treatments | Adiva's Clinic" ),
    array( 'slug' => 'gallery',           'template' => 'page-gallery.php',           'title' => "Before & After Gallery | Adiva's Clinic" ),
    array( 'slug' => 'packages',          'template' => 'page-packages.php',          'title' => "Series & Packages | Adiva's Clinic" ),
    array( 'slug' => 'about',             'template' => 'page-about.php',             'title' => "About Us | Adiva's Clinic" ),
    array( 'slug' => 'faq',               'template' => 'page-faq.php',               'title' => "FAQ | Adiva's Clinic" ),
    array( 'slug' => 'book-consultation', 'template' => 'page-book-consultation.php', 'title' => "Book Consultation | Adiva's Clinic" ),
    array( 'slug' => 'policies',          'template' => 'page-policies.php',          'title' => "Clinic Policies | Adiva's Clinic" ),
);

foreach ( $pages as $page ) {
    $GLOBALS['preview_current_slug']  = $page['slug'];
    $GLOBALS['preview_current_title'] = $page['title'];

    ob_start();
    include $theme_dir . '/' . $page['template'];
    $html = ob_get_clean();

    $target_dir = '' === $page['slug'] ? $out_dir : $out_dir . '/' . $page['slug'];
    if ( ! is_dir( $target_dir ) ) {
        mkdir( $target_dir, 0777, true );
    }
    file_put_contents( $target_dir . '/index.html', $html );
    echo "Built: " . ( '' === $page['slug'] ? '/index.html' : '/' . $page['slug'] . '/index.html' ) . "\n";
}
echo "Static preview ready in: {$out_dir}\n";
