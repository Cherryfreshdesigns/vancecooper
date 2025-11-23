<?php
/**
 * Title: Complete Home Page
 * Slug: vancecooper/home-page-full
 * Categories: featured, page
 * Description: Full landing page with hero, about, services, testimonials, and contact sections (use with Site Header and Site Footer patterns)
 * Block Types: core/post-content
 * Post Types: page
 */
?>

<!-- wp:cover {"url":"<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-background.jpg' ); ?>","id":"home","dimRatio":30,"overlayColor":"black","minHeight":832,"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
<div id="home" class="wp-block-cover alignfull" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;min-height:832px"><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-30 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/hero-background.jpg' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
    
    <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"padding":{"left":"212px","right":"212px"},"blockGap":{"left":"40px"}}}} -->
    <div class="wp-block-columns are-vertically-aligned-center" style="padding-right:212px;padding-left:212px">
        
        <!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">
            
            <!-- wp:group {"style":{"spacing":{"blockGap":"25px"}},"layout":{"type":"constrained","contentSize":"875px","justifyContent":"left"}} -->
            <div class="wp-block-group">
                
                <!-- wp:heading {"style":{"typography":{"fontSize":"48px","fontWeight":"700","lineHeight":"1.1"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","fontFamily":"open-sans"} -->
                <h2 class="wp-block-heading has-white-color has-text-color has-link-color has-open-sans-font-family" style="font-size:48px;font-weight:700;line-height:1.1">Lead With Purpose. Impact With Authenticity.</h2>
                <!-- /wp:heading -->
                
                <!-- wp:paragraph {"style":{"typography":{"fontSize":"24px"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
                <p class="has-white-color has-text-color has-link-color" style="font-size:24px">Dr. Vance Cooper helps emerging leaders unlock their full potential through transformative workshops, compelling keynotes, and purpose-driven leadership training.</p>
                <!-- /wp:paragraph -->
                
                <!-- wp:buttons {"style":{"spacing":{"blockGap":"32px"}}} -->
                <div class="wp-block-buttons">
                    <!-- wp:button {"backgroundColor":"vivid-red","style":{"border":{"radius":"30px"},"spacing":{"padding":{"left":"48px","right":"48px","top":"24px","bottom":"24px"}},"typography":{"fontWeight":"900","fontSize":"16px","textTransform":"uppercase"}}} -->
                    <div class="wp-block-button has-custom-font-size" style="font-size:16px;font-weight:900;text-transform:uppercase"><a class="wp-block-button__link has-vivid-red-background-color has-background wp-element-button" href="#contact" style="border-radius:30px;padding-top:24px;padding-right:48px;padding-bottom:24px;padding-left:48px">Book Dr. Cooper</a></div>
                    <!-- /wp:button -->
                    
                    <!-- wp:button {"style":{"border":{"radius":"30px","width":"2px"},"spacing":{"padding":{"left":"48px","right":"48px","top":"24px","bottom":"24px"}},"typography":{"fontWeight":"900","fontSize":"16px","textTransform":"uppercase"}},"borderColor":"white","className":"is-style-outline"} -->
                    <div class="wp-block-button has-custom-font-size is-style-outline" style="font-size:16px;font-weight:900;text-transform:uppercase"><a class="wp-block-button__link has-border-color has-white-border-color wp-element-button" href="#contact" style="border-width:2px;border-radius:30px;padding-top:24px;padding-right:48px;padding-bottom:24px;padding-left:48px">Schedule a Consultation</a></div>
                    <!-- /wp:button -->
                </div>
                <!-- /wp:buttons -->
                
            </div>
            <!-- /wp:group -->
            
        </div>
        <!-- /wp:column -->
        
        <!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
            <!-- wp:image {"sizeSlug":"large","style":{"border":{"radius":"0px"}}} -->
            <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/dr-cooper-hero.png' ); ?>" alt="Dr. Vance Cooper" style="border-radius:0px"/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:column -->
        
    </div>
    <!-- /wp:columns -->
    
</div></div>
<!-- /wp:cover -->

<!-- wp:group {"backgroundColor":"black","textColor":"white","align":"full","style":{"spacing":{"padding":{"top":"200px","bottom":"200px","left":"332px","right":"332px"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div id="about" class="wp-block-group alignfull has-white-color has-black-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:200px;padding-right:332px;padding-bottom:200px;padding-left:332px">
    
    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"89px"}}}} -->
    <div class="wp-block-columns">
        
        <!-- wp:column {"width":"518px"} -->
        <div class="wp-block-column" style="flex-basis:518px">
            <!-- wp:image {"width":"518px","height":"641px","sizeSlug":"large","style":{"border":{"radius":"20px"}}} -->
            <figure class="wp-block-image size-large is-resized has-custom-border"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/dr-cooper-about.png' ); ?>" alt="Dr. Vance Cooper" style="border-radius:20px;width:518px;height:641px" width="518" height="641"/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:column -->
        
        <!-- wp:column {"width":"584px"} -->
        <div class="wp-block-column" style="flex-basis:584px">
            
            <!-- wp:heading {"style":{"typography":{"fontSize":"40px","fontWeight":"700","lineHeight":"1.2","letterSpacing":"-0.4px","textTransform":"uppercase"}},"textColor":"white"} -->
            <h2 class="wp-block-heading has-white-color has-text-color" style="font-size:40px;font-weight:700;letter-spacing:-0.4px;line-height:1.2;text-transform:uppercase">Meet Dr. Vance Cooper</h2>
            <!-- /wp:heading -->
            
            <!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","fontWeight":"600","lineHeight":"1.6","letterSpacing":"-0.1px"},"spacing":{"margin":{"top":"24px"}}}} -->
            <p style="margin-top:24px;font-size:20px;font-weight:600;letter-spacing:-0.1px;line-height:1.6">Leadership Strategist | Mental Health Advocate | Purpose Coach</p>
            <!-- /wp:paragraph -->
            
            <!-- wp:group {"style":{"spacing":{"blockGap":"20px","margin":{"top":"24px"}}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group" style="margin-top:24px">
                
                <!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","lineHeight":"1.6","letterSpacing":"-0.1px"}}} -->
                <p style="font-size:20px;letter-spacing:-0.1px;line-height:1.6">Dr. Vance Cooper is a nationally recognized expert in authentic, purpose-driven leadership. With over a decade of experience in healthcare, behavioral health, and professional development, he empowers individuals and organizations to lead with clarity, character, and compassion.</p>
                <!-- /wp:paragraph -->
                
                <!-- wp:paragraph {"style":{"typography":{"fontSize":"20px","lineHeight":"1.6","letterSpacing":"-0.1px"}}} -->
                <p style="font-size:20px;letter-spacing:-0.1px;line-height:1.6">His background includes working across acute care, skilled nursing, and mental health systems—giving him a deep, human-centered understanding of leadership and transformation. He holds a Ph.D. in Corporate Leadership and serves on boards focused on intergenerational wellness, education, and youth empowerment.</p>
                <!-- /wp:paragraph -->
                
            </div>
            <!-- /wp:group -->
            
        </div>
        <!-- /wp:column -->
        
    </div>
    <!-- /wp:columns -->
    
</div>
<!-- /wp:group -->

<!-- SERVICES SECTION -->
<!-- wp:group {"align":"full","style":{"spacing":{"blockGap":"var:preset|spacing|50","padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div id="services" class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
    
    <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|70"}}}} -->
    <div class="wp-block-columns alignwide">
        
        <!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|medium","right":"var:preset|spacing|medium"}}}} -->
        <div class="wp-block-column is-vertically-aligned-center" style="padding-top:0;padding-right:var(--wp--preset--spacing--medium);padding-bottom:0;padding-left:var(--wp--preset--spacing--medium)">
            
            <!-- wp:heading {"textColor":"bred-red","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading has-bred-red-color has-text-color has-xx-large-font-size">Services</h2>
            <!-- /wp:heading -->
            
            <!-- wp:heading {"level":3} -->
            <h3 class="wp-block-heading">Workshops, Keynotes &amp; Trainings</h3>
            <!-- /wp:heading -->
            
            <!-- wp:paragraph -->
            <p>Dr. Cooper delivers high-impact, interactive sessions that inspire, equip, and transform. Whether you're planning a retreat, youth summit, or executive training, every session is rooted in action and authenticity.</p>
            <!-- /wp:paragraph -->
            
            <!-- wp:heading {"level":4} -->
            <h4 class="wp-block-heading"><strong>Featured Topics:</strong></h4>
            <!-- /wp:heading -->
            
            <!-- wp:list -->
            <ul class="wp-block-list">
                <li>The Truth About Change – Leading through uncertainty with resilience</li>
                <li>Purpose Driven Leadership – Aligning trust, culture, and high performance</li>
                <li>What is Your Leadership Self-Image? – How self-perception shapes leadership influence</li>
                <li>Elevate Your Potential – Growing through self-assessment and feedback</li>
                <li>Next Generation Leaders – Developing youth with purpose and vision</li>
            </ul>
            <!-- /wp:list -->
            
            <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left","flexWrap":"nowrap"}} -->
            <div class="wp-block-buttons">
                <!-- wp:button {"backgroundColor":"bred-red","className":"is-style-fill"} -->
                <div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-bred-red-background-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/wp-content/uploads/2025/11/Dr. Vance Cooper Media Kit.pdf' ) ); ?>" target="_blank">DOWNLOAD FULL DESCRIPTIONS</a></div>
                <!-- /wp:button -->
                
                <!-- wp:button {"className":"is-style-outline"} -->
                <div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#contact">SCHEDULE A CONSULTATION</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
            
        </div>
        <!-- /wp:column -->
        
        <!-- wp:column {"verticalAlignment":"center"} -->
        <div class="wp-block-column is-vertically-aligned-center">
            
            <!-- wp:gallery {"columns":2,"linkTo":"none","style":{"spacing":{"blockGap":{"top":"20px","left":"20px"}}}} -->
            <figure class="wp-block-gallery has-nested-images columns-2 is-cropped">
                <!-- wp:image {"aspectRatio":"1","sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"20px"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/service-workshop.jpg'); ?>" alt="Dr. Cooper presenting workshop" style="border-radius:20px;aspect-ratio:1;object-fit:cover"/></figure>
                <!-- /wp:image -->
                
                <!-- wp:image {"aspectRatio":"1","sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"20px"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/service-training.jpg'); ?>" alt="Leadership training session" style="border-radius:20px;aspect-ratio:1;object-fit:cover"/></figure>
                <!-- /wp:image -->
                
                <!-- wp:image {"aspectRatio":"1","sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"20px"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/service-coaching.jpg'); ?>" alt="Executive coaching session" style="border-radius:20px;aspect-ratio:1;object-fit:cover"/></figure>
                <!-- /wp:image -->
                
                <!-- wp:image {"aspectRatio":"1","sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"20px"}}} -->
                <figure class="wp-block-image size-large has-custom-border"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/service-speaking.jpg'); ?>" alt="Dr. Cooper speaking" style="border-radius:20px;aspect-ratio:1;object-fit:cover"/></figure>
                <!-- /wp:image -->
            </figure>
            <!-- /wp:gallery -->
            
        </div>
        <!-- /wp:column -->
        
    </div>
    <!-- /wp:columns -->
    
</div>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"accent-5","align":"full","style":{"spacing":{"padding":{"top":"80px","bottom":"80px","left":"55px","right":"55px"},"margin":{"top":"0","bottom":"0"}}}} -->
<div id="testimonials" class="wp-block-group alignfull has-accent-5-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:80px;padding-right:55px;padding-bottom:80px;padding-left:55px">
    
    <!-- wp:group {"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">
        
        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"14px","textTransform":"uppercase","letterSpacing":"2px","fontWeight":"700"}},"textColor":"vivid-red"} -->
        <p class="has-text-align-center has-vivid-red-color has-text-color" style="font-size:14px;font-weight:700;letter-spacing:2px;text-transform:uppercase">Testimonial</p>
        <!-- /wp:paragraph -->
        
        <!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"40px","fontWeight":"800"},"spacing":{"margin":{"top":"10px","bottom":"60px"}}}} -->
        <h2 class="wp-block-heading has-text-align-center" style="margin-top:10px;margin-bottom:60px;font-size:40px;font-weight:800">Client Success Stories</h2>
        <!-- /wp:heading -->
        
        <!-- wp:columns {"verticalAlignment":"stretch","style":{"spacing":{"blockGap":{"left":"40px"}}}} -->
        <div class="wp-block-columns are-vertically-aligned-stretch">
            
            <!-- wp:column {"verticalAlignment":"stretch"} -->
            <div class="wp-block-column is-vertically-aligned-stretch">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"30px","bottom":"30px","left":"30px","right":"30px"},"blockGap":"16px"},"border":{"radius":"12px"},"dimensions":{"minHeight":"100%"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-white-background-color has-background" style="border-radius:12px;min-height:100%;padding-top:30px;padding-right:30px;padding-bottom:30px;padding-left:30px">
                    
                    <!-- wp:group {"className":"testimonial-rating","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group testimonial-rating">
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                    </div>
                    <!-- /wp:group -->
                    
                    <!-- wp:paragraph -->
                    <p>Dr. Cooper connected with our youth authentically. They left inspired and equipped with tools for resilience.</p>
                    <!-- /wp:paragraph -->
                    
                    <!-- wp:group {"className":"testimonial-author","style":{"spacing":{"blockGap":"16px","margin":{"top":"20px"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group testimonial-author" style="margin-top:20px">
                        <!-- wp:image {"width":"48px","height":"48px","sizeSlug":"full","className":"author-avatar","style":{"border":{"radius":"50%"}}} -->
                        <figure class="wp-block-image size-full is-resized author-avatar has-custom-border"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/client-madeline.png' ); ?>" alt="Madeline Henderson" style="border-radius:50%;width:48px;height:48px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:group {"className":"author-info","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group author-info">
                            <!-- wp:paragraph {"className":"author-name","style":{"typography":{"fontWeight":"600"}}} -->
                            <p class="author-name" style="font-weight:600">Madeline Henderson</p>
                            <!-- /wp:paragraph -->
                            
                            <!-- wp:paragraph {"className":"author-role","style":{"typography":{"fontSize":"14px"}}} -->
                            <p class="author-role" style="font-size:14px">Youth Programs Director</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                    
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
            
            <!-- wp:column {"verticalAlignment":"stretch"} -->
            <div class="wp-block-column is-vertically-aligned-stretch">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"30px","bottom":"30px","left":"30px","right":"30px"},"blockGap":"16px"},"border":{"radius":"12px"},"dimensions":{"minHeight":"100%"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-white-background-color has-background" style="border-radius:12px;min-height:100%;padding-top:30px;padding-right:30px;padding-bottom:30px;padding-left:30px">
                    
                    <!-- wp:group {"className":"testimonial-rating","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group testimonial-rating">
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                    </div>
                    <!-- /wp:group -->
                    
                    <!-- wp:paragraph -->
                    <p>I landed a 22% raise and new career clarity. Dr. Cooper doesn't just coach—he empowers.</p>
                    <!-- /wp:paragraph -->
                    
                    <!-- wp:group {"className":"testimonial-author","style":{"spacing":{"blockGap":"16px","margin":{"top":"20px"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group testimonial-author" style="margin-top:20px">
                        <!-- wp:image {"width":"48px","height":"48px","sizeSlug":"full","className":"author-avatar","style":{"border":{"radius":"50%"}}} -->
                        <figure class="wp-block-image size-full is-resized author-avatar has-custom-border"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/client-adam.jpeg' ); ?>" alt="Adam DiMenna" style="border-radius:50%;width:48px;height:48px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:group {"className":"author-info","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group author-info">
                            <!-- wp:paragraph {"className":"author-name","style":{"typography":{"fontWeight":"600"}}} -->
                            <p class="author-name" style="font-weight:600">Adam DiMenna</p>
                            <!-- /wp:paragraph -->
                            
                            <!-- wp:paragraph {"className":"author-role","style":{"typography":{"fontSize":"14px"}}} -->
                            <p class="author-role" style="font-size:14px">Corporate Attorney</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                    
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
            
            <!-- wp:column {"verticalAlignment":"stretch"} -->
            <div class="wp-block-column is-vertically-aligned-stretch">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"30px","bottom":"30px","left":"30px","right":"30px"},"blockGap":"16px"},"border":{"radius":"12px"},"dimensions":{"minHeight":"100%"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-white-background-color has-background" style="border-radius:12px;min-height:100%;padding-top:30px;padding-right:30px;padding-bottom:30px;padding-left:30px">
                    
                    <!-- wp:group {"className":"testimonial-rating","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group testimonial-rating">
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:image {"width":"24px","height":"24px","sizeSlug":"full","className":"star-icon"} -->
                        <figure class="wp-block-image size-full is-resized star-icon"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/star.svg' ); ?>" alt="star" style="width:24px;height:24px"/></figure>
                        <!-- /wp:image -->
                    </div>
                    <!-- /wp:group -->
                    
                    <!-- wp:paragraph -->
                    <p>He captivated my student-athletes. His message on character left a real impact.</p>
                    <!-- /wp:paragraph -->
                    
                    <!-- wp:group {"className":"testimonial-author","style":{"spacing":{"blockGap":"16px","margin":{"top":"20px"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-group testimonial-author" style="margin-top:20px">
                        <!-- wp:image {"width":"48px","height":"48px","sizeSlug":"full","className":"author-avatar","style":{"border":{"radius":"50%"}}} -->
                        <figure class="wp-block-image size-full is-resized author-avatar has-custom-border"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/client-tom.webp' ); ?>" alt="Tom Chen" style="border-radius:50%;width:48px;height:48px"/></figure>
                        <!-- /wp:image -->
                        
                        <!-- wp:group {"className":"author-info","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group author-info">
                            <!-- wp:paragraph {"className":"author-name","style":{"typography":{"fontWeight":"600"}}} -->
                            <p class="author-name" style="font-weight:600">Tom Chen</p>
                            <!-- /wp:paragraph -->
                            
                            <!-- wp:paragraph {"className":"author-role","style":{"typography":{"fontSize":"14px"}}} -->
                            <p class="author-role" style="font-size:14px">Head Coach</p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                    
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
            
        </div>
        <!-- /wp:columns -->
        
    </div>
    <!-- /wp:group -->
    
</div>
<!-- /wp:group -->

<!-- wp:group {"backgroundColor":"black","textColor":"white","align":"full","style":{"spacing":{"padding":{"top":"80px","bottom":"80px","left":"55px","right":"55px"},"margin":{"top":"0","bottom":"0"}}}} -->
<div id="contact" class="wp-block-group alignfull has-white-color has-black-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:80px;padding-right:55px;padding-bottom:80px;padding-left:55px">
    
    <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"89px"}}}} -->
    <div class="wp-block-columns">
        
        <!-- wp:column {"width":"45%"} -->
        <div class="wp-block-column" style="flex-basis:45%">
            
            <!-- wp:heading {"style":{"typography":{"fontSize":"40px","fontWeight":"800","lineHeight":"1.2"}}} -->
            <h2 class="wp-block-heading" style="font-size:40px;font-weight:800;line-height:1.2">Let's Build Something Impactful Together</h2>
            <!-- /wp:heading -->
            
            <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"20px"}},"typography":{"fontSize":"18px"}}} -->
            <p style="margin-top:20px;font-size:18px">Dr. Cooper is now booking for 2025 events and engagements. Fill out the form to inquire about availability or request a discovery call.</p>
            <!-- /wp:paragraph -->
            
            <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"40px"}}}} -->
            <p style="margin-top:40px">📧 info@drvaneccooper.com<br>📘 Facebook | 🐦 Twitter<br>📷 Instagram | 📺 YouTube</p>
            <!-- /wp:paragraph -->
            
        </div>
        <!-- /wp:column -->
        
        <!-- wp:column {"width":"55%"} -->
        <div class="wp-block-column" style="flex-basis:55%">
            
            <!-- wp:shortcode -->
            [contact-form-7 id="YOUR_FORM_ID" title="Contact form"]
            <!-- /wp:shortcode -->
            
        </div>
        <!-- /wp:column -->
        
    </div>
    <!-- /wp:columns -->
    
</div>
<!-- /wp:group -->
