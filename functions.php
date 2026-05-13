<?php
// Theme functions and definitions - connected to Local workspace!
/**
 * Real Estate Theme — Growmodo Trial Task
 *
 * @package RealEstateTrial
 * @author  Sydney Chikanya
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------------------------------------------------------------------
 *  1. THEME SETUP
 * ------------------------------------------------------------------- */
function ret_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'responsive-embeds' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'ret' ),
        'footer'  => __( 'Footer Menu', 'ret' ),
    ) );
}
add_action( 'after_setup_theme', 'ret_theme_setup' );

/* ---------------------------------------------------------------------
 *  2. ENQUEUE STYLES & SCRIPTS
 *     Tailwind Play CDN for speed (note: would use compiled build in production)
 * ------------------------------------------------------------------- */
function ret_enqueue_assets() {
    // Theme stylesheet (required by WP)
    wp_enqueue_style( 'ret-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

    // Tailwind Play CDN
    wp_enqueue_script( 'tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false );

    // Inline Tailwind config (dark theme + brand color)
    $tailwind_config = "
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        bg:              '#141414',
                        surface:         '#1A1A1A',
                        card:            '#262626',
                        border:          '#333333',
                        text:            '#FFFFFF',
                        muted:           '#999999',
                        subtle:          '#666666',
                        primary:         '#703BF7',
                        'primary-light': '#A685FA',
                        'primary-soft':  '#1F1235',
                    },
                    fontFamily: {
                        sans:    ['Urbanist', 'system-ui', 'sans-serif'],
                        display: ['Urbanist', 'sans-serif'],
                    }
                }
            }
        }
    ";
    wp_add_inline_script( 'tailwind-cdn', $tailwind_config );

    // Google Fonts
    wp_enqueue_style( 'ret-fonts', 'https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700;800&display=swap', array(), null );

    // Custom JS
    wp_enqueue_script( 'ret-main', get_template_directory_uri() . '/assets/js/main.js', array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'ret_enqueue_assets' );

/* ---------------------------------------------------------------------
 *  3. CUSTOM POST TYPE: PROPERTY
 * ------------------------------------------------------------------- */
function ret_register_property_cpt() {
    $labels = array(
        'name'          => 'Properties',
        'singular_name' => 'Property',
        'add_new_item'  => 'Add New Property',
        'edit_item'     => 'Edit Property',
        'all_items'     => 'All Properties',
        'menu_name'     => 'Properties',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-admin-home',
        'menu_position'      => 5,
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite'            => array( 'slug' => 'properties' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'property', $args );
}
add_action( 'init', 'ret_register_property_cpt' );



/* ---------------------------------------------------------------------
 *  5. HELPER: format price
 * ------------------------------------------------------------------- */
function ret_format_price( $value ) {
    if ( ! $value ) return '';
    return '$' . number_format( (float) $value );
}

/* ---------------------------------------------------------------------
 *  6. CUSTOM EXCERPT LENGTH
 * ------------------------------------------------------------------- */
function ret_excerpt_length( $length ) { return 20; }
add_filter( 'excerpt_length', 'ret_excerpt_length' );

/* ---------------------------------------------------------------------
 *  7. CUSTOM POST TYPE: INQUIRY (Form Submissions)
 * ------------------------------------------------------------------- */
function ret_register_inquiry_cpt() {
    $labels = array(
        'name'          => 'Inquiries',
        'singular_name' => 'Inquiry',
        'all_items'     => 'All Inquiries',
        'menu_name'     => 'Inquiries',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-email-alt',
        'menu_position'      => 6,
        'supports'           => array( 'title' ),
        'capabilities'       => array(
            'create_posts' => 'do_not_allow', // Typically only created via form
        ),
        'map_meta_cap'       => true,
    );

    register_post_type( 'inquiry', $args );
}
add_action( 'init', 'ret_register_inquiry_cpt' );

/* ---------------------------------------------------------------------
 *  8. FORM HANDLER: SAVE INQUIRY
 * ------------------------------------------------------------------- */
function ret_handle_property_inquiry() {
    if ( ! isset( $_POST['inquiry_nonce'] ) || ! wp_verify_nonce( $_POST['inquiry_nonce'], 'property_inquiry_nonce' ) ) {
        wp_die( 'Security check failed' );
    }

    $first_name = sanitize_text_field( $_POST['first_name'] ?? '' );
    $last_name  = sanitize_text_field( $_POST['last_name'] ?? '' );
    $email      = sanitize_email( $_POST['email'] ?? '' );
    
    $post_title = $first_name . ' ' . $last_name . ' - ' . date('Y-m-d H:i:s');

    $post_id = wp_insert_post( array(
        'post_title'  => $post_title,
        'post_type'   => 'inquiry',
        'post_status' => 'publish',
    ) );

    if ( $post_id ) {
        // Save metadata (which will automatically populate the ACF fields)
        update_post_meta( $post_id, 'first_name', $first_name );
        update_post_meta( $post_id, 'last_name', $last_name );
        update_post_meta( $post_id, 'email', $email );
        update_post_meta( $post_id, 'phone', sanitize_text_field( $_POST['phone'] ?? '' ) );
        update_post_meta( $post_id, 'preferred_location', sanitize_text_field( $_POST['location'] ?? '' ) );
        update_post_meta( $post_id, 'property_type', sanitize_text_field( $_POST['property_type'] ?? '' ) );
        update_post_meta( $post_id, 'no_of_bathrooms', sanitize_text_field( $_POST['bathrooms'] ?? '' ) );
        update_post_meta( $post_id, 'no_of_bedrooms', sanitize_text_field( $_POST['bedrooms'] ?? '' ) );
        update_post_meta( $post_id, 'budget', sanitize_text_field( $_POST['budget'] ?? '' ) );
        update_post_meta( $post_id, 'preferred_contact_method', sanitize_text_field( $_POST['contact_method'] ?? '' ) );
        update_post_meta( $post_id, 'message', sanitize_textarea_field( $_POST['message'] ?? '' ) );
    }

    // Redirect back to properties page with a success parameter
    wp_redirect( add_query_arg( 'submitted', 'true', wp_get_referer() ) );
    exit;
}
add_action( 'admin_post_nopriv_submit_property_inquiry', 'ret_handle_property_inquiry' );
add_action( 'admin_post_submit_property_inquiry', 'ret_handle_property_inquiry' );

/* ---------------------------------------------------------------------
 *  9. CUSTOM POST TYPE: TEAM MEMBERS & TESTIMONIALS
 * ------------------------------------------------------------------- */
function ret_register_additional_cpts() {
    // Team Members
    register_post_type( 'team_member', array(
        'labels'      => array(
            'name'          => 'Team Members',
            'singular_name' => 'Team Member',
        ),
        'public'      => true,
        'has_archive' => false,
        'menu_icon'   => 'dashicons-groups',
        'supports'    => array( 'title', 'thumbnail' ),
        'show_in_rest'=> true,
    ));

    // Testimonials
    register_post_type( 'testimonial', array(
        'labels'      => array(
            'name'          => 'Testimonials',
            'singular_name' => 'Testimonial',
        ),
        'public'      => true,
        'has_archive' => false,
        'menu_icon'   => 'dashicons-testimonial',
        'supports'    => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'=> true,
    ));
}
add_action( 'init', 'ret_register_additional_cpts' );
