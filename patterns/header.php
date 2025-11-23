<?php
/**
 * Title: Site Header
 * Slug: vancecooper/header
 * Categories: vancecooper, featured
 * Description: Responsive sticky header with logo, navigation, and mobile menu
 */
?>

<!-- wp:group {"className":"site-header","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"}},"position":{"type":"fixed"}},"backgroundColor":"black","layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group site-header has-black-background-color has-background" style="position:fixed;top:0;left:0;right:0;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;z-index:9999;width:100%">
    
    <!-- wp:group {"className":"header-container","style":{"spacing":{"padding":{"top":"15px","bottom":"15px","left":"55px","right":"55px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
    <div class="wp-block-group header-container" style="padding-top:15px;padding-right:55px;padding-bottom:15px;padding-left:55px">
        
        <!-- wp:image {"width":"120px","sizeSlug":"full","linkDestination":"custom","className":"header-logo"} -->
        <figure class="wp-block-image size-full is-resized header-logo">
            <a href="/">
                <img src="http://vancecooper.local/wp-content/uploads/2025/11/Vance-Cooper-tight-logo.svg" alt="Dr. Vance Cooper" style="width:120px"/>
            </a>
        </figure>
        <!-- /wp:image -->
        
        <!-- wp:navigation {"textColor":"white","overlayMenu":"mobile","overlayBackgroundColor":"black","overlayTextColor":"white","className":"main-navigation","layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"},"style":{"spacing":{"blockGap":"35px"}}} -->
            <!-- wp:navigation-link {"label":"Home","url":"#home","kind":"custom","isTopLevelLink":true} /-->
            <!-- wp:navigation-link {"label":"About","url":"#about","kind":"custom","isTopLevelLink":true} /-->
            <!-- wp:navigation-link {"label":"Services","url":"#services","kind":"custom","isTopLevelLink":true} /-->
            <!-- wp:navigation-link {"label":"Testimonials","url":"#testimonials","kind":"custom","isTopLevelLink":true} /-->
            
            <!-- wp:buttons {"className":"mobile-cta-in-nav"} -->
            <div class="wp-block-buttons mobile-cta-in-nav">
                <!-- wp:button {"backgroundColor":"bred-red","className":"btn-primary","style":{"border":{"radius":"30px"},"spacing":{"padding":{"left":"40px","right":"40px","top":"12px","bottom":"12px"}},"typography":{"fontSize":"16px","fontWeight":"900","textTransform":"uppercase"}}} -->
                <div class="wp-block-button btn-primary"><a class="wp-block-button__link has-bred-red-background-color has-background wp-element-button" href="#contact" style="border-radius:30px;padding-top:12px;padding-right:40px;padding-bottom:12px;padding-left:40px;font-size:16px;font-weight:900;text-transform:uppercase">BOOK VANCE</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        <!-- /wp:navigation -->
        
        <!-- wp:group {"className":"header-cta","layout":{"type":"constrained"}} -->
        <div class="wp-block-group header-cta">
            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"backgroundColor":"bred-red","className":"btn-primary","style":{"border":{"radius":"30px"},"spacing":{"padding":{"left":"35px","right":"35px","top":"10px","bottom":"10px"}},"typography":{"fontSize":"14px","fontWeight":"900","textTransform":"uppercase"}}} -->
                <div class="wp-block-button btn-primary"><a class="wp-block-button__link has-bred-red-background-color has-background wp-element-button" href="#contact" style="border-radius:30px;padding-top:10px;padding-right:35px;padding-bottom:10px;padding-left:35px;font-size:14px;font-weight:900;text-transform:uppercase">BOOK VANCE</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->
        
    </div>
    <!-- /wp:group -->
    
</div>
<!-- /wp:group -->