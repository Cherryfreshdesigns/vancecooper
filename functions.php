<?php
/**
 * Theme functions and definitions
 *
 * @package Vance_Cooper
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue parent and child theme styles
 */
function vancecooper_enqueue_styles() {
    // Enqueue parent theme style
    wp_enqueue_style( 
        'twentytwentyfive-style', 
        get_template_directory_uri() . '/style.css' 
    );
    
    // Enqueue child theme style
    wp_enqueue_style( 
        'vancecooper-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'twentytwentyfive-style' ),
        wp_get_theme()->get( 'Version' )
    );
    
    // Enqueue mobile menu JavaScript
    wp_enqueue_script(
        'vancecooper-mobile-menu',
        get_stylesheet_directory_uri() . '/assets/js/mobile-menu.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true
    );
    
    // Enqueue navigation active state handler
    wp_enqueue_script(
        'vancecooper-nav-active',
        get_stylesheet_directory_uri() . '/assets/js/navigation-active-state.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true
    );
    
    // Enqueue home page specific styles
    if ( is_front_page() ) {
        wp_enqueue_style(
            'vancecooper-home',
            get_stylesheet_directory_uri() . '/home-page.css',
            array( 'vancecooper-style' ),
            wp_get_theme()->get( 'Version' )
        );
        
        wp_enqueue_script(
            'vancecooper-home-js',
            get_stylesheet_directory_uri() . '/assets/js/home-page.js',
            array(),
            wp_get_theme()->get( 'Version' ),
            true
        );
    }
    
    // Enqueue Google Fonts
    wp_enqueue_style(
        'vancecooper-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=Open+Sans:wght@400;600;700&family=DM+Sans:wght@700&family=Inter:wght@400;500;600;900&family=Poppins:wght@300;400;600&display=swap',
        array(),
        null
    );
}
add_action( 'wp_enqueue_scripts', 'vancecooper_enqueue_styles' );

/**
 * Register custom template parts
 */
function vancecooper_setup() {
    // Add support for block templates
    add_theme_support( 'block-templates' );
    add_theme_support( 'block-template-parts' );
    
    // Register block pattern category
    if ( function_exists( 'register_block_pattern_category' ) ) {
        register_block_pattern_category(
            'vancecooper',
            array( 'label' => __( 'Vance Cooper', 'vancecooper' ) )
        );
    }
}
add_action( 'after_setup_theme', 'vancecooper_setup' );

/**
 * Hide admin bar on front-end for cleaner view (optional)
 * Uncomment to enable
 */
// add_filter( 'show_admin_bar', '__return_false' );

/**
 * Register Services Section Shortcode
 * Usage: [services_section]
 */
function vancecooper_services_section_shortcode() {
    ob_start();
    get_template_part( 'parts/services-section' );
    return ob_get_clean();
}
add_shortcode( 'services_section', 'vancecooper_services_section_shortcode' );

/**
 * Handle Contact Form Submission
 */
function vancecooper_handle_contact_form() {
    // Verify nonce
    if ( ! isset( $_POST['contact_nonce'] ) || ! wp_verify_nonce( $_POST['contact_nonce'], 'contact_form_nonce' ) ) {
        wp_die( 'Security check failed' );
    }
    
    // Sanitize form data
    $name = sanitize_text_field( $_POST['name'] );
    $email = sanitize_email( $_POST['email'] );
    $phone = sanitize_text_field( $_POST['phone'] );
    $interest = sanitize_text_field( $_POST['interest'] );
    $message = sanitize_textarea_field( $_POST['message'] );
    
    // Prepare email
    $to = get_option( 'admin_email' ); // Or use a specific email
    $subject = 'New Contact Form Submission from ' . $name;
    $body = "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Phone: $phone\n";
    $body .= "Interest: $interest\n\n";
    $body .= "Message:\n$message";
    
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . get_bloginfo( 'name' ) . ' <' . get_option( 'admin_email' ) . '>',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );
    
    // Send email
    $sent = wp_mail( $to, $subject, $body, $headers );
    
    if ( $sent ) {
        wp_redirect( home_url( '/?contact=success#contact' ) );
    } else {
        wp_redirect( home_url( '/?contact=error#contact' ) );
    }
    exit;
}
add_action( 'admin_post_submit_contact_form', 'vancecooper_handle_contact_form' );
add_action( 'admin_post_nopriv_submit_contact_form', 'vancecooper_handle_contact_form' );
