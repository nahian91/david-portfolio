jQuery(document).ready(function($) {
    const $nav = $('.dpt-nav-wrapper');
    
    $(window).scroll(function() {
        if ($(window).scrollTop() > 50) {
            $nav.addClass('dpt-is-sticky');
        } else {
            $nav.removeClass('dpt-is-sticky');
        }
    });
});

jQuery(document).ready(function($) {
    const $toggle  = $('.dpt-mobile-toggle');
    const $menu    = $('.dpt-nav-links');
    const $overlay = $('.dpt-mobile-overlay');
    const $links   = $('.dpt-nav-links a');

    function toggleMenu() {
        $toggle.toggleClass('active');
        $menu.toggleClass('active');
        $overlay.toggleClass('active');
        $('body').toggleClass('dpt-no-scroll'); // Prevents background scrolling
    }

    $toggle.on('click', toggleMenu);
    $overlay.on('click', toggleMenu);

    // Close menu when a link is clicked (helpful for anchor links)
    $links.on('click', function() {
        if ($menu.hasClass('active')) {
            toggleMenu();
        }
    });
});