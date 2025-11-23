<?php
/**
 * Template part: Services Section
 * 
 * @package Vance_Cooper
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get theme directory URI for images
$theme_uri = get_stylesheet_directory_uri();
?>

<section class="services-section">
    <div class="services-inner">
        <div class="services-content-wrapper">
            <!-- Text Container -->
            <div class="services-text-container">
                <div class="services-title-container">
                    <h2 class="services-title">Services</h2>
                </div>
                
                <div class="services-content">
                    <p class="services-subtitle">Workshops, Keynotes & Trainings</p>
                    
                    <p class="services-description">
                        Dr. Cooper delivers high-impact, interactive sessions that inspire, equip, 
                        and transform. Whether you're planning a retreat, youth summit, or executive 
                        training, every session is rooted in action and authenticity.
                    </p>
                    
                    <p class="services-topics-title">Featured Topics:</p>
                    
                    <div class="services-topics-list">
                        <p>- The Truth About Change – Leading through uncertainty with resilience</p>
                        <p>- Purpose Driven Leadership – Aligning trust, culture, and high performance</p>
                        <p>- What is Your Leadership Self-Image? – How self-perception shapes<br>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;leadership influence</p>
                        <p>- Elevate Your Potential – Growing through self-assessment and feedback</p>
                        <p>- Next Generation Leaders – Developing youth with purpose and vision</p>
                    </div>
                    
                    <div class="services-buttons">
                        <a href="#download" class="services-primary-button">
                            <span>Download Full Descriptions</span>
                        </a>
                        <a href="#consultation" class="services-secondary-button">
                            <span>Schedule a Consultation</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Photo Grid -->
            <div class="services-photo-grid">
                <img src="<?php echo esc_url( $theme_uri . '/assets/images/image1.jpg' ); ?>" 
                     alt="Dr. Cooper presenting workshop" 
                     loading="lazy">
                <img src="<?php echo esc_url( $theme_uri . '/assets/images/image2.jpg' ); ?>" 
                     alt="Leadership training session" 
                     loading="lazy">
                <img src="<?php echo esc_url( $theme_uri . '/assets/images/image3.jpg' ); ?>" 
                     alt="Executive coaching session" 
                     loading="lazy">
                <img src="<?php echo esc_url( $theme_uri . '/assets/images/image4.jpg' ); ?>" 
                     alt="Dr. Cooper speaking" 
                     loading="lazy">
            </div>
        </div>
    </div>
</section>
