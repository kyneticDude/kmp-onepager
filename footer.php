<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package livi
 */

?>

	<section class="cta-footer" style="background-color:#316a1d;padding:88px;" id="ctaDownloadApp">
		<div class="container">
			<div class="nk-block-head">
				<div class="nk-block-head-content text-center">
					<h2 class="nk-block-title text-white">Download <strong>app now</strong></h2>
				</div>
			</div>
			<div class="nk-block mt-2 mt-md-5">
				<div class="row g-gs">
					<div class="col-md-8 offset-md-2 col-lg-4 offset-lg-4">
						<div class="row">
							<div class="col-md-6 mb-3 mb-md-0 d-flex justify-content-center">
								<div class="cta-wrapper">
                                    <a href="<?php echo esc_url( __( 'https://apps.apple.com/za/app/livi-lemphakatsi/id6737979080', 'livi-app-apple-store-link' ) ); ?>" target="_blank">
									    <img src="<?php echo get_theme_file_uri( 'assets/images/cta-apple-store-icon@2x.png' ); ?>" alt="Google play store icon" class="img-fluid">
									</a>
								</div>
							</div>
							<div class="col-md-6 d-flex justify-content-center">
								<div class="cta-wrapper">
                                    <a href="<?php echo esc_url( __( 'https://play.google.com/store/apps/details?id=com.snl.cogta', 'livi-google-play-store-link' ) ); ?>" target="_blank">
									    <img src="<?php echo get_theme_file_uri( 'assets/images/cta-google-play-store-icon@2x.png' ); ?>" alt="Apple Store icon" class="img-fluid">
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<footer id="colophon" class="site-footer nk-footer nk-footer-fluid bg-lighter">
		<div class="container-fluid">
			<div class="row nk-footer-wrap site-info">
				<div class="col-md-6 nk-footer-copyright text-center text-md-start mb-2 mb-md-0">
					<span class="text-secondary d-block pb-2"><?php echo wp_kses_post(get_theme_mod('footer_copy', '')); ?></span>
				<?php 
				$footer_logo = get_theme_mod('footer_logo');
				if ($footer_logo) : ?>
					<a href="<?php echo esc_url( __( 'https://cogta.mpg.gov.za/', 'livi' ) ); ?>" target="_blank">
						<img src="<?php echo esc_url('https://livimphakthi:8890/wp-content/uploads/2025/04/coghsta-logo-new.jpg'); ?>" alt="Cogta mpumalnga logo">
					</a>
				<?php else : ?>
					<a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
				<?php endif; ?>
				</div>
				<div class="col-md-6 nk-footer-links text-center text-md-end">
					<p>&copy; <?php echo date('Y'); ?> Livi Lemphakatsi. All rights reserved.</p>
				</div>
			</div><!-- .site-info -->
		</div><!-- .container-xl -->
	</footer><!-- #colophon -->

</main><!-- #main -->

<?php wp_footer(); ?>

</body>
</html>
