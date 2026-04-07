<?php
/**
 * Global Interdependence Theme - functions.php
 *
 * @package GlobalInterdependence
 * @version 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* =========================================
   THEME SETUP
   ========================================= */
function gi_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery' ) );
    add_theme_support( 'customize-selective-refresh-widgets' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'global-interdependence' ),
    ) );
}
add_action( 'after_setup_theme', 'gi_theme_setup' );

/* =========================================
   ENQUEUE SCRIPTS & STYLES
   ========================================= */
function gi_enqueue_assets() {
    $ver = wp_get_theme()->get( 'Version' );

    // Main stylesheet
    wp_enqueue_style( 'gi-style', get_stylesheet_uri(), array(), $ver );

    // Chart.js
    wp_enqueue_script( 'chartjs',
        'https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js',
        array(), '4.3.0', true );

    // Main JS
    wp_enqueue_script( 'gi-main',
        get_template_directory_uri() . '/js/main.js',
        array( 'jquery', 'chartjs' ), $ver, true );

    // Pass AJAX URL + nonce to JS
    wp_localize_script( 'gi-main', 'giAjax', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'gi_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'gi_enqueue_assets' );

/* =========================================
   DATABASE: CREATE TABLES ON THEME INIT
   ========================================= */
function gi_create_tables() {
    global $wpdb;
    $col = $wpdb->get_charset_collate();

    $facts = $wpdb->prefix . 'gi_facts';
    $ai    = $wpdb->prefix . 'gi_ai_stats';
    $news  = $wpdb->prefix . 'gi_newsletter';
    $msgs  = $wpdb->prefix . 'gi_messages';

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    dbDelta( "CREATE TABLE IF NOT EXISTS $facts (
        id         INT NOT NULL AUTO_INCREMENT,
        category   VARCHAR(80)  NOT NULL DEFAULT 'general',
        fact_text  TEXT         NOT NULL,
        source     VARCHAR(200),
        year       INT,
        severity   ENUM('low','medium','high','critical') DEFAULT 'medium',
        PRIMARY KEY (id)
    ) $col;" );

    dbDelta( "CREATE TABLE IF NOT EXISTS $ai (
        id              INT NOT NULL AUTO_INCREMENT,
        stat_name       VARCHAR(200) NOT NULL,
        stat_value      VARCHAR(80)  NOT NULL,
        unit            VARCHAR(50),
        description     TEXT,
        positive_impact TINYINT(1) DEFAULT 0,
        PRIMARY KEY (id)
    ) $col;" );

    dbDelta( "CREATE TABLE IF NOT EXISTS $news (
        id           INT NOT NULL AUTO_INCREMENT,
        email        VARCHAR(200) NOT NULL UNIQUE,
        name         VARCHAR(150),
        subscribed   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $col;" );

    dbDelta( "CREATE TABLE IF NOT EXISTS $msgs (
        id       INT NOT NULL AUTO_INCREMENT,
        name     VARCHAR(150) NOT NULL,
        email    VARCHAR(200) NOT NULL,
        subject  VARCHAR(300),
        message  TEXT NOT NULL,
        sent_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        is_read  TINYINT(1) DEFAULT 0,
        PRIMARY KEY (id)
    ) $col;" );

    gi_seed_data();
}
add_action( 'after_setup_theme', 'gi_create_tables' );

/* =========================================
   SEED DEFAULT DATA
   ========================================= */
function gi_seed_data() {
    global $wpdb;
    $facts = $wpdb->prefix . 'gi_facts';
    if ( (int) $wpdb->get_var( "SELECT COUNT(*) FROM $facts" ) > 0 ) return;

    $rows = array(
        array( 'climate',      "The Earth's average temperature has risen ~1.1°C since pre-industrial times, driven by human greenhouse gas emissions.",          'IPCC',  2023, 'critical' ),
        array( 'deforestation',"The world loses ~10 million hectares of forest per year — roughly the size of Iceland — mostly to agriculture.",                  'FAO',   2022, 'high'     ),
        array( 'ocean',        "An estimated 8 million metric tons of plastic enter the oceans every year, threatening marine life and ecosystems.",              'UNEP',  2023, 'high'     ),
        array( 'biodiversity', "Scientists estimate up to 1 million plant and animal species are currently threatened with extinction.",                           'IPBES', 2019, 'critical' ),
        array( 'energy',       "Renewable sources now account for ~30% of global electricity generation, with solar and wind leading growth.",                    'IEA',   2023, 'low'      ),
        array( 'air',          "Air pollution causes ~7 million premature deaths annually — the world's largest environmental health risk.",                      'WHO',   2023, 'critical' ),
        array( 'water',        "By 2025, half the world's population could live in areas facing water scarcity, threatening food and economic security.",          'UN',    2022, 'high'     ),
        array( 'ai',           "Training a single large AI model can emit as much CO2 as five cars over their lifetimes.",                                        'MIT Technology Review', 2022, 'high' ),
    );

    foreach ( $rows as $r ) {
        $wpdb->insert( $facts, array(
            'category'  => $r[0],
            'fact_text' => $r[1],
            'source'    => $r[2],
            'year'      => $r[3],
            'severity'  => $r[4],
        ) );
    }

    $ai = $wpdb->prefix . 'gi_ai_stats';
    $ai_rows = array(
        array( 'AI Energy Consumption Growth (2018-2023)',    '300', '%',           'Percentage increase in AI energy use over five years.',                             0 ),
        array( 'CO2 per Large AI Model Training',             '284', 'tons CO2eq',  'Average emissions to train a large language model.',                                0 ),
        array( 'AI Clean Energy Grid Efficiency Gain',        '25',  '% avg',       'Efficiency improvement when AI is applied to clean energy grid management.',        1 ),
        array( 'Species Identified Using AI Vision',          '4.5', 'million',     'Species catalogued with AI-powered image recognition tools.',                       1 ),
        array( 'Deforestation Detection Accuracy via AI',     '95',  '%',           'Accuracy of AI satellite monitoring for detecting illegal deforestation.',           1 ),
    );

    foreach ( $ai_rows as $r ) {
        $wpdb->insert( $ai, array(
            'stat_name'      => $r[0],
            'stat_value'     => $r[1],
            'unit'           => $r[2],
            'description'    => $r[3],
            'positive_impact'=> $r[4],
        ) );
    }
}

/* =========================================
   HELPER: GET FACTS
   ========================================= */
function gi_get_facts( $category = '', $limit = 10 ) {
    global $wpdb;
    $t = $wpdb->prefix . 'gi_facts';
    if ( $category ) {
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM $t WHERE category = %s ORDER BY severity DESC LIMIT %d",
            $category, $limit
        ) );
    }
    return $wpdb->get_results( $wpdb->prepare(
        "SELECT * FROM $t ORDER BY id DESC LIMIT %d", $limit
    ) );
}

/* =========================================
   HELPER: GET AI STATS
   ========================================= */
function gi_get_ai_stats( $limit = 10 ) {
    global $wpdb;
    $t = $wpdb->prefix . 'gi_ai_stats';
    return $wpdb->get_results( $wpdb->prepare(
        "SELECT * FROM $t ORDER BY id ASC LIMIT %d", $limit
    ) );
}

/* =========================================
   HELPER: SEVERITY BADGE
   ========================================= */
function gi_badge( $severity ) {
    $map = array(
        'low'      => array( 'class' => 'badge-green',  'text' => 'Low Risk'  ),
        'medium'   => array( 'class' => 'badge-orange', 'text' => 'Medium'    ),
        'high'     => array( 'class' => 'badge-red',    'text' => 'High Risk' ),
        'critical' => array( 'class' => 'badge-red',    'text' => '⚠ Critical' ),
    );
    $d = $map[ $severity ] ?? $map['medium'];
    return '<span class="badge ' . $d['class'] . '">' . esc_html( $d['text'] ) . '</span>';
}

/* =========================================
   HELPER: PAGE BANNER
   ========================================= */
function gi_banner( $title, $sub = '', $style = '' ) {
    $class = 'page-banner' . ( $style ? ' ' . $style : '' );
    echo '<div class="' . esc_attr( $class ) . '">';
    echo '<div class="container">';
    echo '<h1>' . esc_html( $title ) . '</h1>';
    if ( $sub ) echo '<p>' . esc_html( $sub ) . '</p>';
    echo '</div></div>';
}

/* =========================================
   AJAX: NEWSLETTER SUBSCRIBE
   ========================================= */
function gi_ajax_subscribe() {
    check_ajax_referer( 'gi_nonce', 'nonce' );
    global $wpdb;
    $t     = $wpdb->prefix . 'gi_newsletter';
    $email = sanitize_email( $_POST['email'] ?? '' );
    $name  = sanitize_text_field( $_POST['name'] ?? '' );

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
    }

    if ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE email = %s", $email ) ) ) {
        wp_send_json_error( array( 'message' => 'This email is already subscribed!' ) );
    }

    $wpdb->insert( $t, array( 'email' => $email, 'name' => $name ) );
    wp_send_json_success( array( 'message' => 'Thank you for subscribing! 🌍' ) );
}
add_action( 'wp_ajax_gi_subscribe',        'gi_ajax_subscribe' );
add_action( 'wp_ajax_nopriv_gi_subscribe', 'gi_ajax_subscribe' );

/* =========================================
   AJAX: CONTACT FORM
   ========================================= */
function gi_ajax_contact() {
    check_ajax_referer( 'gi_nonce', 'nonce' );
    global $wpdb;
    $t       = $wpdb->prefix . 'gi_messages';
    $name    = sanitize_text_field( $_POST['name']    ?? '' );
    $email   = sanitize_email(      $_POST['email']   ?? '' );
    $subject = sanitize_text_field( $_POST['subject'] ?? '' );
    $message = sanitize_textarea_field( $_POST['message'] ?? '' );

    if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
        wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ) );
    }

    $wpdb->insert( $t, compact( 'name', 'email', 'subject', 'message' ) );
    wp_send_json_success( array( 'message' => 'Message received! We\'ll reply within 48 hours.' ) );
}
add_action( 'wp_ajax_gi_contact',        'gi_ajax_contact' );
add_action( 'wp_ajax_nopriv_gi_contact', 'gi_ajax_contact' );

/* =========================================
   WIDGETS
   ========================================= */
function gi_register_widgets() {
    register_sidebar( array(
        'name'          => 'Blog Sidebar',
        'id'            => 'blog-sidebar',
        'before_widget' => '<div class="sidebar-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'gi_register_widgets' );

/* =========================================
   CUSTOM POST TYPES
   ========================================= */
function gi_register_cpt() {
    register_post_type( 'gi_report', array(
        'labels'      => array( 'name' => 'Reports', 'singular_name' => 'Report' ),
        'public'      => true,
        'has_archive' => true,
        'rewrite'     => array( 'slug' => 'reports' ),
        'supports'    => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'menu_icon'   => 'dashicons-analytics',
        'show_in_rest'=> true,
    ) );
}
add_action( 'init', 'gi_register_cpt' );

/* =========================================
   MISC CLEANUP
   ========================================= */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'document_title_separator', fn() => '|' );
add_filter( 'excerpt_length', fn() => 28 );
