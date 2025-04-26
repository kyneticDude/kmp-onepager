<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package livi
 */

get_header();
// Function to check if current URL matches any patterns
function is_support_page() {
	global $wp; // To ensure the URL is detected correctly
	$current_url = home_url(add_query_arg(array(), $wp->request));
	// Define the URL patterns to check
	$show_support_header = array(
		'/ticket/',
		'/my-tickets/',
	);

	// Check if the current URL matches any of the patterns
	foreach ($show_support_header as $pattern) {
		if (strpos($current_url, $pattern) !== false) {
			return true;
		}
	}

	return false;
}
// Check if the current URL matches any of the special patterns
$is_support_page = is_support_page();
?>

	<main id="primary" class="nk-app-root site-main">

		<section class="nk-main">
				<div class="nk-wrap">

					<?php if ($is_support_page): ?>
					<section class="page-banner" style="background-image: url('<?php echo get_theme_file_uri( 'assets/images/livi-inner-page-banner-default.jpg' ); ?>')">
						<div class="banner-content">
							<div class="container">
								<?php the_title( '<h1 class="nk-block-title entry-title text-white">', '</h1>' ); ?>
							</div>
						</div>
					</section>
					<?php else: ?>
					<section class="page-banner" style="background-image: url('<?php echo get_theme_file_uri( 'assets/images/livi-inner-page-banner-01.jpg' ); ?>')">
						<div class="banner-content">
							<div class="container">
								<?php the_title( '<h1 class="nk-block-title entry-title text-white">', '</h1>' ); ?>
							</div>
						</div>
					</section>

					<?php endif; ?>

				<?php
					while ( have_posts() ) :
						the_post();

						get_template_part( 'template-parts/content', 'page' );

						// If comments are open or we have at least one comment, load up the comment template.
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;

					endwhile; // End of the loop.
					?>
				</div>
			</div>
		</section>

	

<?php
// get_sidebar();
get_footer();
