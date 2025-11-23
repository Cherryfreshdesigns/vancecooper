/**
 * Navigation Active State Handler
 * Adds active class to navigation items based on scroll position
 */
(function() {
    'use strict';
    
    // Get all navigation links and sections
    const navLinks = document.querySelectorAll('.main-navigation a[href^="#"]');
    const sections = [];
    
    // Build array of sections
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && href !== '#') {
            const sectionId = href.substring(1);
            const section = document.getElementById(sectionId);
            if (section) {
                sections.push({
                    id: sectionId,
                    element: section,
                    link: link
                });
            }
        }
    });
    
    // Function to update active state
    function updateActiveState() {
        const scrollPosition = window.scrollY + 100; // Offset for fixed header
        
        sections.forEach(section => {
            const sectionTop = section.element.offsetTop;
            const sectionBottom = sectionTop + section.element.offsetHeight;
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
                // Remove active from all links
                navLinks.forEach(link => {
                    link.removeAttribute('aria-current');
                    link.parentElement.classList.remove('is-active');
                });
                
                // Add active to current link
                section.link.setAttribute('aria-current', 'page');
                section.link.parentElement.classList.add('is-active');
            }
        });
    }
    
    // Throttle function for performance
    function throttle(func, wait) {
        let timeout;
        return function() {
            if (!timeout) {
                timeout = setTimeout(() => {
                    timeout = null;
                    func();
                }, wait);
            }
        };
    }
    
    // Listen to scroll events
    if (sections.length > 0) {
        window.addEventListener('scroll', throttle(updateActiveState, 100));
        // Initial check on page load
        updateActiveState();
    }
    
    // Smooth scroll for anchor links
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href.startsWith('#')) {
                e.preventDefault();
                const targetId = href.substring(1);
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    const headerOffset = 70; // Fixed header height
                    const elementPosition = targetSection.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                    
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Immediately update active state
                    setTimeout(() => {
                        updateActiveState();
                    }, 100);
                }
            }
        });
    });
    
})();
