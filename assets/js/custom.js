jQuery(document).ready(function($) { 

    var swiper = new Swiper('.swiper-container', {
        loop: true,
        // autoplay: {
        //     delay: 3000,
        // },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: false,
    });

    $('.play-button').on('click', function() {
        var videoUrl = "<?php echo esc_url($video_url); ?>".replace("watch?v=", "embed/");
        $('.video-container').show();
        $('#video-frame').attr('src', videoUrl + "?autoplay=1");
        $('.video-content').hide();
    });

});