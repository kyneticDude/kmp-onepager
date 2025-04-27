jQuery(document).ready(function($) {
    // Configuration
    var navbarHeight = $('.nk-header').outerHeight();
    var mobileMenuToggle = $('.nk-nav-toggle');

    // Fix for initial page load - remove active class from home if not on home page
    // or if we have a hash in the URL (meaning we're targeting a specific section)
    if (window.location.pathname !== '/' || window.location.hash) {
        // Find the home link - typically first item or item with href="/"
        var homeMenuItem = $('.nk-menu-main .nk-menu-item:first-child, .nk-menu-main .nk-menu-item .nk-menu-link[href="/"]').closest('.nk-menu-item');
        homeMenuItem.removeClass('active current-page');
    }

    // Handle special case for ticket pages - ensure support/ticket link is active
    if (window.location.pathname.indexOf('/ticket') !== -1 ||
        window.location.pathname.match(/-ticket/)) {
        // Remove active class from all menu items including home
        $('.nk-menu-main .nk-menu-item').removeClass('active current-page');

        // Find the submit-ticket/support link and make it active
        $('.nk-menu-main .nk-menu-link[href*="submit-ticket"]').closest('.nk-menu-item').addClass('active current-page');
    }

    // Function to handle in-page navigation menu highlighting
    function updateActiveMenuItems() {
        // Only run this on pages with hash navigation
        if ($('a[href^="#"]:not([href="#"])').length === 0) return;

        var scrollPosition = $(window).scrollTop();
        var activeFound = false;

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
                    $('.nk-menu-main .nk-menu-item').removeClass('active current-page');
                    targetLink.closest('.nk-menu-item').addClass('active');
                    activeFound = true;
                }
            }
        });

        // Handle top of page scenario only if no specific section is active
        if (!activeFound && scrollPosition < 50) {
            // Only set home as active if we're actually on the home page path
            // and there's no hash in the URL (which would indicate a specific section)
            if (window.location.pathname === '/' && !window.location.hash) {
                // Find the home link and activate it
                var homeLink = $('.nk-menu-main .nk-menu-item:first-child .nk-menu-link, .nk-menu-main .nk-menu-link[href="/"]').first();
                $('.nk-menu-main .nk-menu-item').removeClass('active current-page');
                homeLink.closest('.nk-menu-item').addClass('active');
            }
        }
    }

    // Function to close mobile menu
    function closeMobileMenu() {
        // Check if we're in mobile view
        if ($(window).width() < 992) { // Adjust this breakpoint to match your theme
            // Trigger the mobile menu toggle to close it
            if ($('body').hasClass('mobile-menu-open') || $('.nk-header-menu').hasClass('mobile-menu')) {
                mobileMenuToggle.trigger('click');

                // Additional class cleanup if needed
                $('body').removeClass('mobile-menu-open');
                $('.nk-header-menu').removeClass('mobile-menu');

                // If using NioApp framework's toggle
                if (typeof NioApp !== 'undefined' && NioApp.Toggle && NioApp.Toggle.removed) {
                    NioApp.Toggle.removed(mobileMenuToggle.data('target'));
                }
            }
        }
    }

    // Handle scroll events (for in-page navigation)
    $(window).on('scroll', function() {
        // Don't run on ticket pages
        if (window.location.pathname.indexOf('/ticket') !== -1 ||
            window.location.pathname.match(/-ticket/)) {
            return;
        }

        // Update active menu items for in-page navigation
        updateActiveMenuItems();
    });

    // Handle in-page navigation clicks
    $('a[href^="#"]:not([href="#"])').on('click', function(e) {
        var target = $(this).attr('href');

        if ($(target).length) {
            e.preventDefault();

            // Remove active class from all menu items including home
            $('.nk-menu-main .nk-menu-item').removeClass('active current-page');

            // Add active class to clicked menu item
            $(this).closest('.nk-menu-item').addClass('active');

            // Close mobile menu before scrolling
            closeMobileMenu();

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

    // Override click handler for regular page navigation links
    $('.nk-menu-main .nk-menu-link:not([href^="#"])').on('click', function() {
        // This will run before the page actually changes
        // Store the clicked element's href in localStorage to use on the next page
        localStorage.setItem('lastClickedLink', $(this).attr('href'));

        // For regular links in mobile view, we don't need to close the menu manually
        // as the page will navigate away and reload
    });

    // Check if we need to set an active item based on the last clicked link
    var lastClickedLink = localStorage.getItem('lastClickedLink');
    if (lastClickedLink && window.location.href.includes(lastClickedLink)) {
        // Special case for ticket pages - don't rely solely on last clicked link
        if (window.location.pathname.indexOf('/ticket') !== -1 ||
            window.location.pathname.match(/-ticket/)) {
            // Find the submit-ticket/support link and make it active
            $('.nk-menu-main .nk-menu-link[href*="submit-ticket"]').closest('.nk-menu-item').addClass('active current-page');
        } else {
            // Remove active class from all menu items including home
            $('.nk-menu-main .nk-menu-item').removeClass('active current-page');

            // Add active class to the menu item matching the last clicked link
            $('.nk-menu-main .nk-menu-link[href="' + lastClickedLink + '"]').closest('.nk-menu-item').addClass('active');
        }

        // Clear the stored link
        localStorage.removeItem('lastClickedLink');
    }

    // Run once on page load to set initial state
    // Don't run on ticket pages as they have their own handling
    if (!(window.location.pathname.indexOf('/ticket') !== -1 ||
        window.location.pathname.match(/-ticket/))) {
        updateActiveMenuItems();
    }

    // Handle page load with hash in URL
    if (window.location.hash && $(window.location.hash).length) {
        var hash = window.location.hash;

        // Delay to ensure page is fully loaded
        setTimeout(function() {
            // Remove active class from all menu items first, including home
            $('.nk-menu-main .nk-menu-item').removeClass('active current-page');

            // Add active class to the link matching the hash
            $('.nk-menu-link[href="' + hash + '"]').closest('.nk-menu-item').addClass('active');

            // Scroll to the section
            $('html, body').animate({
                scrollTop: $(hash).offset().top - navbarHeight
            }, 500);
        }, 300);
    }
});