/**
 * Home Page JavaScript
 * Handles mobile menu toggle and smooth scrolling
 */

(function() {
    'use strict';

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        
        // ========================================
        // MOBILE MENU TOGGLE
        // ========================================
        
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
        const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
        const body = document.body;
        
        if (mobileMenuToggle && mobileMenuOverlay) {
            
            // Toggle menu on button click
            mobileMenuToggle.addEventListener('click', function() {
                const isActive = this.classList.contains('active');
                
                if (isActive) {
                    // Close menu
                    this.classList.remove('active');
                    mobileMenuOverlay.classList.remove('active');
                    body.style.overflow = '';
                    this.setAttribute('aria-expanded', 'false');
                } else {
                    // Open menu
                    this.classList.add('active');
                    mobileMenuOverlay.classList.add('active');
                    body.style.overflow = 'hidden'; // Prevent body scroll
                    this.setAttribute('aria-expanded', 'true');
                }
            });
            
            // Close menu when clicking on a link
            mobileNavLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    mobileMenuToggle.classList.remove('active');
                    mobileMenuOverlay.classList.remove('active');
                    body.style.overflow = '';
                    mobileMenuToggle.setAttribute('aria-expanded', 'false');
                });
            });
            
            // Close menu when clicking outside (on overlay background)
            mobileMenuOverlay.addEventListener('click', function(e) {
                if (e.target === mobileMenuOverlay) {
                    mobileMenuToggle.classList.remove('active');
                    mobileMenuOverlay.classList.remove('active');
                    body.style.overflow = '';
                    mobileMenuToggle.setAttribute('aria-expanded', 'false');
                }
            });
            
            // Close menu on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mobileMenuToggle.classList.contains('active')) {
                    mobileMenuToggle.classList.remove('active');
                    mobileMenuOverlay.classList.remove('active');
                    body.style.overflow = '';
                    mobileMenuToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
        
        // ========================================
        // SMOOTH SCROLLING FOR ANCHOR LINKS
        // ========================================
        
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        
        anchorLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Skip if it's just "#" or empty
                if (href === '#' || href === '') {
                    return;
                }
                
                const targetElement = document.querySelector(href);
                
                if (targetElement) {
                    e.preventDefault();
                    
                    // Calculate offset for sticky header
                    const headerHeight = document.querySelector('.site-header').offsetHeight;
                    const targetPosition = targetElement.offsetTop - headerHeight;
                    
                    // Smooth scroll to target
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Update active nav link
                    document.querySelectorAll('.nav-link, .mobile-nav-link').forEach(function(navLink) {
                        navLink.classList.remove('active');
                    });
                    this.classList.add('active');
                }
            });
        });
        
        // ========================================
        // UPDATE ACTIVE NAV ON SCROLL
        // ========================================
        
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');
        
        function updateActiveNav() {
            const scrollPosition = window.scrollY + 200; // Offset for better UX
            
            sections.forEach(function(section) {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.offsetHeight;
                const sectionId = section.getAttribute('id');
                
                if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                    navLinks.forEach(function(link) {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === '#' + sectionId) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }
        
        // Throttle scroll event for performance
        let scrollTimeout;
        window.addEventListener('scroll', function() {
            if (scrollTimeout) {
                window.cancelAnimationFrame(scrollTimeout);
            }
            scrollTimeout = window.requestAnimationFrame(function() {
                updateActiveNav();
            });
        });
        
        // ========================================
        // FORM VALIDATION (if needed)
        // ========================================
        
        const contactForm = document.querySelector('#contact-form');
        
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                // Add custom validation here if needed
                console.log('Form submitted');
            });
        }
        
    });
    
})();
