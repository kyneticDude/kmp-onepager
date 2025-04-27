<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package livi
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="nk-app-root site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'livi' ); ?></a>

	<header id="masthead" class="nk-header nk-header-fluid is-light site-header">
		<div class="container">
			<div class="nk-header-wrap justify-content-lg-between">
				<div class="nk-menu-trigger me-sm-2 d-lg-none">
					<button class="nk-nav-toggle nk-quick-nav-icon menu-toggle" aria-controls="primary-menu" aria-expanded="false" data-target="headerNav"><em class="icon ni ni-menu"></em></button>
				</div>
				<div class="nk-header-brand">
					<?php the_custom_logo(); ?>
				</div><!-- .nk-header-brand -->
				<nav id="site-navigation" class="main-navigation nk-header-menu" data-content="headerNav">
					<!-- <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Primary Menu', 'livi' ); ?></button> -->
					<?php
					wp_nav_menu(
						array(
							'theme_location' 	=> 'menu-1',
							'menu_class'		=> "nk-menu nk-menu-main ui-s2",
							'link_before'		=> '<span class="nk-menu-text">',
							'link_after'		=> '</span>',
							'menu_id'        	=> 'primary-menu',
							'walker'			=> new Custom_Walker_Nav_Menu(),
						)
					);
					?>
				</nav><!-- #site-navigation -->
			</div>
		</div>

		
	</header><!-- #masthead -->
