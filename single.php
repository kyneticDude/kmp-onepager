<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package livi
 */

get_header();
?>

	<main id="primary" class="nk-app-root site-main">

		<section class="nk-main">
			<div class="nk-wrap">

				<section class="page-banner" style="background-image: url('<?php echo get_theme_file_uri( 'assets/images/inner-page-banner.jpg' ); ?>')">
					<div class="banner-content">
						<div class="container">
							<?php the_title( '<h1 class="nk-block-title entry-title text-white">', '</h1>' ); ?>
						</div>
					</div>
				</section>

				<div class="nk-content">
					<div class="container">
						<div class="nk-content-inner">
							<div class="nk-content-body">
								<div class="nk-block">
								<?php
									while ( have_posts() ) :
										the_post();

										get_template_part( 'template-parts/content', get_post_type() );

										the_post_navigation(
											array(
												'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'livi' ) . '</span> <span class="nav-title">%title</span>',
												'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'livi' ) . '</span> <span class="nav-title">%title</span>',
											)
										);

										// If comments are open or we have at least one comment, load up the comment template.
										if ( comments_open() || get_comments_number() ) :
											comments_template();
										endif;

									endwhile; // End of the loop.
									?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

	

<?php

get_footer();
