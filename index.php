<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package livi
 */

get_header();
?>

	<main id="primary" class="site-main">

		<section class="nk-wrap">

			<?php
				if (is_home()) {
				?>
				<section class="page-banner" style="background-image: url('<?php echo get_theme_file_uri( 'assets/images/livi-inner-page-banner-default.jpg' ); ?>')">
					<div class="banner-content">
						<div class="container">
							<?php the_title( '<h1 class="nk-block-title entry-title text-white">', '</h1>' ); ?>
						</div>
					</div>
				</section>
				<?php } ?>

			<div class="nk-content">
				<div class="container">
					<div class="nk-content-inner">
						<div class="nk-content-body">
							<div class="nk-block">
							<?php
								if ( have_posts() ) :

									if ( is_home() && ! is_front_page() ) :
										?>
										<header>
											<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
										</header>
										<?php
									endif;

									/* Start the Loop */
									while ( have_posts() ) :
										the_post();

										/*
										* Include the Post-Type-specific template for the content.
										* If you want to override this in a child theme, then include a file
										* called content-___.php (where ___ is the Post Type name) and that will be used instead.
										*/
										get_template_part( 'template-parts/content', get_post_type() );

									endwhile;

									the_posts_navigation();

								else :

									get_template_part( 'template-parts/content', 'none' );

								endif;
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

<?php

get_footer();
