<?php
/**
 * Template Name: Landing Page
 */

 get_header();

 ?>

<main id="primary" class="nk-app-root site-main">

    <section class="nk-wrap">

        <!-- Page Banner @s -->
         <?php
         $banner_image = get_theme_mod('home_banner_image');
         $banner_heading = get_theme_mod('home_banner_heading');
         $banner_copy = get_theme_mod('home_banner_copy');
         $banner_button_text = get_theme_mod('home_banner_button_text');
         $banner_button_url = get_theme_mod('home_banner_button_url');
         
         if ($banner_image || $banner_heading || $banner_copy || $banner_button_text || $banner_button_url) : ?>
         <div class="home-banner home-banner-with-bg" style="background-image: url(<?php echo esc_url($banner_image); ?>);">
            <div class="banner-content">
                <?php if ($banner_heading) : ?>
                <h1><?php echo esc_html($banner_heading); ?></h1>
                <?php endif; ?>
                <?php if ($banner_copy): ?>
                <p><?php echo esc_html($banner_copy); ?></p>
                <?php endif; ?>
                <?php if ($banner_button_text && $banner_button_url) : ?>
                <a href="<?php echo esc_url($banner_button_url); ?>" class="banner-button"><?php echo esc_html($banner_button_text); ?></a>
                <?php endif; ?>
            </div>
         </div>
         <?php else : ?>
        <div class="home-banner default-banner">
            <div class="banner-content">
                <h1>Welcome to Livi Lemphakatsi</h1>
                <p>Explore our servives and offerings./ We are here to help you.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="banner-button">Learn More</a>
            </div>
        </div>
        <?php endif; ?>
         <!-- Page Banner @e -->

         <!-- Features @s -->
        <div class="nk-content features-section" id="featuresSec">
             <div class="nk-block-head">
				<div class="nk-block-head-content text-center">
					<h2 class="nk-block-title text-white">Features</h2>
				</div>
			</div>
            <div class="container">
                <div class="nk-content-inner">
                    <div class="nk-content-body">
                        <div class="nk-block">
                            <div class="swiper-container">
                                <div class="swiper-wrapper">
                                    <?php
                                    $features_query = new WP_Query(array('post_type' => 'feature'));
                                    if ($features_query->have_posts()) :
                                        while ($features_query->have_posts()) : $features_query->the_post();
                                    ?>
                                    <div class="swiper-slide">
                                        <div class="row d-flex flex-sm-column flex-lg-row align-items-center">
                                            <div class="col-lg-6 mb-4 mb-md-0 slide-image-wrapper">
                                                <div class="slide-image">
                                                    <?php the_post_thumbnail(); ?>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="slide-content text-center text-lg-start">
                                                    <div class="nk-block-head pb-0">
                                                        <div class="nk-block-head-sub text-white">
                                                            <h3 class="slide-content-overline"><?php the_title(); ?></h3>
                                                        </div>
                                                    </div>
                                                    <?php the_content(); ?>
                                                    <div class="mt-5">
                                                        <a href="#ctaDownloadApp" class="btn btn-round btn-primary justify-content-center w-50">Download</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                        endwhile;
                                        wp_reset_postdata();
                                    endif;
                                    ?>
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Features @e -->

        <!-- Showcase @s -->
        <?php
            $video_query = new WP_Query(array(
                'post_type' => 'video',
                'posts_per_page' => 1
            ));

            if ($video_query->have_posts()) :
                while ($video_query->have_posts()) : $video_query->the_post();
                    $video_url = get_post_meta(get_the_ID(), '_video_url', true);
                    $poster_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
        ?>
        <div class="nk-content showcase-section video-section" id="showCase" style="background-image: url('<?php echo esc_url($poster_image); ?>');">
            <div class="container video-content">
                <div class="nk-content-inner">
                    <div class="nk-content-body">
                        <div class="nk-block">
                            <div class="row align-items-center">
                                <div class="col-lg-6">
                                    <!--div class="video-content"-->
                                        <button class="play-button-deactivated">
                                            <img src="<?php echo get_theme_file_uri( 'assets/images/livi-play-icon-blue.png' ); ?>">
                                        </button>
                                        <h2 class="nk-block-title"><?php echo esc_html('Play Video'); ?></h2>
                                        <div class="content"><?php the_content(); ?></div>
                                        <!--button class="play-button"><?php echo esc_html('Play Video'); ?></button-->
                                    <!--/div-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="video-container" style="display: none;">
                <iframe id="video-frame" width="560" height="315" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
        <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
        <!-- Showcase @e -->

    </section>

<?php
get_footer();