jQuery(document).ready(function($) {
    // Configuration
    var navbarSelector = '.nk-header';
    var logoSelector = '.logo-link';
    var scrollThreshold = 10;
    var mobileBreakpoint = 992; // Adjust based on your theme's mobile breakpoint

    // Store original logo size to revert back when needed
    var originalLogoWidth = $(logoSelector).width();
    var originalLogoHeight = $(logoSelector).height();

    // Create and append CSS for scroll effects
    if (!$('#scroll-effects-styles').length) {
        $('head').append(`
            <style id="scroll-effects-styles">
                .navbar-scroll-active {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    width: 100%;
                    z-index: 1030;
                    background-color: rgba(255, 255, 255, 0.95);
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                    transition: all 0.3s ease-in-out;
                }
                
                .logo-scroll-active {
                    max-width: 150px;
                    height: auto;
                    transition: all 0.3s ease-in-out;
                }
                
                /* Base styles for transition */
                .nk-header {
                    transition: all 0.3s ease-in-out;
                }
                
                .logo-link {
                    transition: all 0.3s ease-in-out;
                }
            </style>
        `);
    }

    // Function to handle scroll effects
    function handleScrollEffects() {
        var scrollTop = $(window).scrollTop();

        // Apply effects when scrolled beyond threshold
        if (scrollTop > scrollThreshold) {
            $(navbarSelector).addClass('navbar-scroll-active');
            $(logoSelector).addClass('logo-scroll-active');

            // Directly set dimensions for better control
            $(logoSelector).css({
                'max-width': '150px'
            });

            // Optional: adjust height proportionally if needed
            $(logoSelector + ' img').css({
                'max-width': '100%',
                'height': 'auto'
            });
        } else {
            // Revert to original state
            $(navbarSelector).removeClass('navbar-scroll-active');
            $(logoSelector).removeClass('logo-scroll-active');

            // Reset to original dimensions
            $(logoSelector).css({
                'max-width': originalLogoWidth + 'px'
            });

            $(logoSelector + ' img').css({
                'max-width': '100%',
                'height': 'auto'
            });
        }
    }

    // Apply effects on scroll
    $(window).on('scroll', function() {
        // Only apply effects for mobile if that's the intended behavior
        // Remove the width check if you want the effect on all screen sizes
        if ($(window).width() <= mobileBreakpoint) {
            handleScrollEffects();
        }
    });

    // Handle resize events
    $(window).on('resize', function() {
        // Re-measure logo size if window is resized back to desktop
        if ($(window).width() > mobileBreakpoint) {
            // Reset to original state on desktop
            $(navbarSelector).removeClass('navbar-scroll-active');
            $(logoSelector).removeClass('logo-scroll-active');
            $(logoSelector).css({
                'max-width': 'none'
            });

            // Store new dimensions for when going back to mobile
            originalLogoWidth = $(logoSelector).width();
            originalLogoHeight = $(logoSelector).height();
        } else {
            // Re-apply effects if already scrolled on mobile
            handleScrollEffects();
        }
    });

    // Initialize on page load
    handleScrollEffects();
});