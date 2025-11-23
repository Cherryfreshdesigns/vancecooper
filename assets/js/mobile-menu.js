/**
 * Mobile Menu Toggle
 * Handles responsive mobile navigation
 */

(function() {
    'use strict';
    
    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        const mainNav = document.querySelector('.main-navigation');
        const headerCTA = document.querySelector('.header-cta');
        const body = document.body;
        
        if (!menuToggle || !mainNav) {
            return; // Exit if elements don't exist
        }
        
        // Toggle mobile menu
        menuToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            
            // Toggle aria-expanded
            this.setAttribute('aria-expanded', !isExpanded);
            
            // Toggle mobile-active class
            mainNav.classList.toggle('mobile-active');
            
            if (headerCTA) {
                headerCTA.classList.toggle('mobile-active');
            }
            
            // Prevent body scroll when menu is open
            body.style.overflow = isExpanded ? '' : 'hidden';
        });
        
        // Close menu when clicking navigation links
        const navLinks = mainNav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                menuToggle.setAttribute('aria-expanded', 'false');
                mainNav.classList.remove('mobile-active');
                
                if (headerCTA) {
                    headerCTA.classList.remove('mobile-active');
                }
                
                body.style.overflow = '';
            });
        });
        
        // Close menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mainNav.classList.contains('mobile-active')) {
                menuToggle.setAttribute('aria-expanded', 'false');
                mainNav.classList.remove('mobile-active');
                
                if (headerCTA) {
                    headerCTA.classList.remove('mobile-active');
                }
                
                body.style.overflow = '';
            }
        });
        
        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                // If window is resized above mobile breakpoint, close menu
                if (window.innerWidth > 768 && mainNav.classList.contains('mobile-active')) {
                    menuToggle.setAttribute('aria-expanded', 'false');
                    mainNav.classList.remove('mobile-active');
                    
                    if (headerCTA) {
                        headerCTA.classList.remove('mobile-active');
                    }
                    
                    body.style.overflow = '';
                }
            }, 250);
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Skip if href is just "#"
                if (href === '#') {
                    e.preventDefault();
                    return;
                }
                
                const targetId = href.substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    e.preventDefault();
                    
                    // Close mobile menu if open
                    if (mainNav.classList.contains('mobile-active')) {
                        menuToggle.setAttribute('aria-expanded', 'false');
                        mainNav.classList.remove('mobile-active');
                        
                        if (headerCTA) {
                            headerCTA.classList.remove('mobile-active');
                        }
                        
                        body.style.overflow = '';
                    }
                    
                    // Smooth scroll to target
                    const headerHeight = document.querySelector('.site-header').offsetHeight;
                    const targetPosition = targetElement.offsetTop - headerHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
})();
