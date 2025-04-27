jQuery(document).ready(function($) {
    // Navbar scroll behavior configuration
    var navbarSelector = '.nk-header';
    var navbarHeight = $(navbarSelector).outerHeight();
    var scrollThreshold = 10;
    var lastScrollTop = 0;
    var delta = 5;
    var navbarTimeout;

    // Add necessary CSS classes to the navbar
    $(navbarSelector).addClass('navbar-scroll-transition');

    // Create and append the required CSS
    if (!$('#navbar-scroll-styles').length) {
        $('head').append(`
            <style id="navbar-scroll-styles">
                .navbar-scroll-transition {
                    transition: transform 0.3s ease-in-out;
                    z-index: 1030;
                    width: 100%;
                }
                .navbar-scrolled-up {
                    transform: translateY(0);
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                }
                .navbar-scrolled-down {
                    transform: translateY(-100%);
                }
                
                /* Ensure dropdown menus remain visible */
                .nk-menu-sub {
                    z-index: 1031;
                }
                
                @media (max-width: 991px) {
                    /* Mobile menu adjustments */
                    .nk-header-menu.mobile-menu {
                        top: ${navbarHeight}px;
                    }
                }
            </style>
        `);
    }

    // Function to handle in-page navigation menu highlighting
    function updateActiveMenuItems() {
        // Only run this on pages with hash navigation
        if ($('a[href^="#"]:not([href="#"])').length === 0) return;

        var scrollPosition = $(window).scrollTop();

        // At the top of the page, highlight home/first link if appropriate
        if (scrollPosition < 50) {
            // If there's a home link, activate it
            var homeLink = $('.nk-menu-main .nk-menu-item:first-child .nk-menu-link');
            if (homeLink.attr('href') === window.location.origin + '/' ||
                homeLink.attr('href') === '/' ||
                homeLink.attr('href') === '#') {
                $('.nk-menu-main .nk-menu-item').removeClass('active');
                homeLink.closest('.nk-menu-item').addClass('active');
                return;
            }
        }

        // Check each section with an ID
        $('section[id], div[id]').each(function() {
            var currentSection = $(this);
            var sectionTop = currentSection.offset().top - navbarHeight - 50;
            var sectionBottom = sectionTop + currentSection.outerHeight();

            // If current scroll position is within this section
            if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
                var sectionId = '#' + currentSection.attr('id');

                // Find matching menu item
                var targetLink = $('.nk-menu-main .nk-menu-link[href="' + sectionId + '"]');

                if (targetLink.length) {
                    // Remove active class from all menu items and add to current one
                    $('.nk-menu-main .nk-menu-item').removeClass('active');
                    targetLink.closest('.nk-menu-item').addClass('active');
                }
            }
        });
    }

    // Handle scroll events
    $(window).on('scroll', function() {
        clearTimeout(navbarTimeout);

        // Get current scroll position
        var scrollTop = $(this).scrollTop();

        // Check if we're at the top of the page
        if (scrollTop <= scrollThreshold) {
            $(navbarSelector).removeClass('navbar-scrolled-up navbar-scrolled-down');

            // Update active menu item
            updateActiveMenuItems();
            return;
        }

        // Make sure there's enough scroll to process
        if (Math.abs(lastScrollTop - scrollTop) <= delta) {
            return;
        }

        // Scrolling down - hide navbar
        if (scrollTop > lastScrollTop && scrollTop > navbarHeight) {
            $(navbarSelector).removeClass('navbar-scrolled-up').addClass('navbar-scrolled-down');
        }
        // Scrolling up - show navbar
        else if (scrollTop < lastScrollTop) {
            $(navbarSelector).removeClass('navbar-scrolled-down').addClass('navbar-scrolled-up');
        }

        // Update last scroll position
        lastScrollTop = scrollTop;

        // Update active menu items for in-page navigation
        updateActiveMenuItems();

        // Optional: Hide navbar after period of no scrolling
        navbarTimeout = setTimeout(function() {
            if (scrollTop > navbarHeight * 2 && !$('body').hasClass('mobile-menu-open')) {
                $(navbarSelector).removeClass('navbar-scrolled-up').addClass('navbar-scrolled-down');
            }
        }, 3000);
    });

    // Show navbar when hovering near the top of the screen
    $(document).on('mousemove', function(e) {
        if (e.clientY < 20 && $(window).scrollTop() > navbarHeight) {
            $(navbarSelector).removeClass('navbar-scrolled-down').addClass('navbar-scrolled-up');
            clearTimeout(navbarTimeout);
        }
    });

    // Handle in-page navigation clicks
    $('a[href^="#"]:not([href="#"])').on('click', function(e) {
        var target = $(this).attr('href');

        if ($(target).length) {
            e.preventDefault();

            // Remove active class from all menu items
            $('.nk-menu-main .nk-menu-item').removeClass('active');

            // Add active class to clicked menu item
            $(this).closest('.nk-menu-item').addClass('active');

            // Always show navbar when clicking navigation
            $(navbarSelector).removeClass('navbar-scrolled-down').addClass('navbar-scrolled-up');

            // Smooth scroll to target
            $('html, body').animate({
                scrollTop: $(target).offset().top - navbarHeight
            }, 800, function() {
                // Update URL hash after scrolling
                if (history.pushState) {
                    history.pushState(null, null, target);
                } else {
                    location.hash = target;
                }
            });
        }
    });

    // Handle mobile menu toggle
    $('.nk-nav-toggle').on('click', function() {
        $('body').toggleClass('mobile-menu-open');

        // Always show navbar when mobile menu is open
        if ($('body').hasClass('mobile-menu-open')) {
            $(navbarSelector).removeClass('navbar-scrolled-down').addClass('navbar-scrolled-up');
        }
    });

    // Handle window resize
    $(window).on('resize', function() {
        navbarHeight = $(navbarSelector).outerHeight();

        // Update CSS styles for mobile menu
        if ($('#navbar-scroll-styles').length) {
            $('#navbar-scroll-styles').html(`
                .navbar-scroll-transition {
                    transition: transform 0.3s ease-in-out;
                    
                    z-index: 1030;
                    width: 100%;
                }
                .navbar-scrolled-up {
                    transform: translateY(0);
                    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                }
                .navbar-scrolled-down {
                    transform: translateY(-100%);
                }
                
                /* Ensure dropdown menus remain visible */
                .nk-menu-sub {
                    z-index: 1031;
                }
                
                @media (max-width: 991px) {
                    /* Mobile menu adjustments */
                    .nk-header-menu.mobile-menu {
                        top: ${navbarHeight}px;
                    }
                }
            `);
        }
    });

    // Run once on page load to set initial state
    updateActiveMenuItems();

    // Handle page load with hash in URL
    if (window.location.hash && $(window.location.hash).length) {
        var hash = window.location.hash;

        // Delay to ensure page is fully loaded
        setTimeout(function() {
            // Scroll to the section
            $('html, body').animate({
                scrollTop: $(hash).offset().top - navbarHeight
            }, 500, function() {
                // Update active menu item
                $('.nk-menu-main .nk-menu-item').removeClass('active');
                $('.nk-menu-link[href="' + hash + '"]').closest('.nk-menu-item').addClass('active');
            });
        }, 300);
    }
});