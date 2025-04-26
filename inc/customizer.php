<?php
/**
 * livi Theme Customizer
 *
 * @package livi
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function livi_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'livi_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'livi_customize_partial_blogdescription',
			)
		);
	}

	// Home Banner Settings
	// Add Section
    $wp_customize->add_section('home_banner_section', array(
        'title' => __('Home Banner', 'mytheme'),
        'priority' => 30,
    ));

    // Add Settings
    $wp_customize->add_setting('home_banner_image', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_setting('home_banner_heading', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_setting('home_banner_copy', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_setting('home_banner_button_text', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_setting('home_banner_button_url', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    // Add Controls
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'home_banner_image', array(
        'label' => __('Banner Background Image', 'mytheme'),
        'section' => 'home_banner_section',
        'settings' => 'home_banner_image',
    )));
    $wp_customize->add_control('home_banner_heading', array(
        'label' => __('Banner Heading', 'mytheme'),
        'section' => 'home_banner_section',
        'type' => 'text',
    ));
    $wp_customize->add_control('home_banner_copy', array(
        'label' => __('Banner Copy', 'mytheme'),
        'section' => 'home_banner_section',
        'type' => 'textarea',
    ));
    $wp_customize->add_control('home_banner_button_text', array(
        'label' => __('Banner Button Text', 'mytheme'),
        'section' => 'home_banner_section',
        'type' => 'text',
    ));
    $wp_customize->add_control('home_banner_button_url', array(
        'label' => __('Banner Button URL', 'mytheme'),
        'section' => 'home_banner_section',
        'type' => 'url',
    ));
	
	// Add Footer Section
	$wp_customize->add_section('footer_section', array(
		'title'    => __('Footer Settings', 'custom_theme'),
		'priority' => 30,
	));

	// Add Footer Copy Setting
	$wp_customize->add_setting('footer_copy', array(
		'default'   => '',
		'transport' => 'refresh',
	));

	// Add Footer Copy Control
	$wp_customize->add_control(new WP_Customize_Control($wp_customize, 'footer_copy', array(
		'label'    => __('Footer Copy', 'custom_theme'),
		'section'  => 'footer_section',
		'settings' => 'footer_copy',
		'type'     => 'textarea',
	)));

	// Add Footer Logo Setting
	$wp_customize->add_setting('footer_logo', array(
		'default'   => '',
		'transport' => 'refresh',
	));

	// Add Footer Logo Control
	$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'footer_logo', array(
		'label'    => __('Footer Logo', 'custom_theme'),
		'section'  => 'footer_section',
		'settings' => 'footer_logo',
	)));
	
}
add_action( 'customize_register', 'livi_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function livi_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function livi_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function livi_customize_preview_js() {
	wp_enqueue_script( 'livi-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), _S_VERSION, true );
}
add_action( 'customize_preview_init', 'livi_customize_preview_js' );
