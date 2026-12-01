<?php
/**
 * Aanur Theme Customizer Settings
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aanur_customize_register( $wp_customize ) {
	// Aanur Theme Options Section
	$wp_customize->add_section(
		'aanur_theme_options',
		array(
			'title'       => __( 'Aanur Studio Settings', 'aanur' ),
			'priority'    => 30,
			'description' => __( 'Configure header, footer, brand information, and social links.', 'aanur' ),
		)
	);

	// Header CTA Text
	$wp_customize->add_setting(
		'aanur_header_cta_text',
		array(
			'default'           => __( 'Start a project', 'aanur' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'aanur_header_cta_text',
		array(
			'label'    => __( 'Header CTA Text', 'aanur' ),
			'section'  => 'aanur_theme_options',
			'type'     => 'text',
			'priority' => 10,
		)
	);

	// Header CTA Link
	$wp_customize->add_setting(
		'aanur_header_cta_link',
		array(
			'default'           => '#contact',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'aanur_header_cta_link',
		array(
			'label'    => __( 'Header CTA Link', 'aanur' ),
			'section'  => 'aanur_theme_options',
			'type'     => 'text',
			'priority' => 15,
		)
	);

	// Contact Email
	$wp_customize->add_setting(
		'aanur_contact_email',
		array(
			'default'           => 'hello@aanur.com',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'aanur_contact_email',
		array(
			'label'    => __( 'Contact Email', 'aanur' ),
			'section'  => 'aanur_theme_options',
			'type'     => 'email',
			'priority' => 20,
		)
	);

	// Footer Tagline
	$wp_customize->add_setting(
		'aanur_footer_tagline',
		array(
			'default'           => __( "Technology. Built for What's Next.", 'aanur' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'aanur_footer_tagline',
		array(
			'label'    => __( 'Footer Tagline', 'aanur' ),
			'section'  => 'aanur_theme_options',
			'type'     => 'text',
			'priority' => 25,
		)
	);

	// Client Portal URL (portal.aanur.com)
	$wp_customize->add_setting(
		'aanur_portal_url',
		array(
			'default'           => 'https://portal.aanur.com',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'aanur_portal_url',
		array(
			'label'       => __( 'Client Portal & Order Management URL', 'aanur' ),
			'description' => __( 'Sub-site handling orders, escrow checkout, and client reviews (e.g. https://portal.aanur.com).', 'aanur' ),
			'section'     => 'aanur_theme_options',
			'type'        => 'url',
			'priority'    => 27,
		)
	);

	// Remote WordPress Reviews API URL
	$wp_customize->add_setting(
		'aanur_reviews_api_url',
		array(
			'default'           => 'https://portal.aanur.com/wp-json/nymia/v1/reviews',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'aanur_reviews_api_url',
		array(
			'label'       => __( 'Remote WordPress Reviews API URL', 'aanur' ),
			'description' => __( 'WordPress REST endpoint providing verified client reviews (default: https://portal.aanur.com/wp-json/nymia/v1/reviews).', 'aanur' ),
			'section'     => 'aanur_theme_options',
			'type'        => 'url',
			'priority'    => 28,
		)
	);

	// WhatsApp Live Chat Settings
	$wp_customize->add_setting(
		'aanur_whatsapp_enable',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'aanur_whatsapp_enable',
		array(
			'label'    => __( 'Enable WhatsApp Live Chat Widget', 'aanur' ),
			'section'  => 'aanur_theme_options',
			'type'     => 'checkbox',
			'priority' => 26,
		)
	);

	$wp_customize->add_setting(
		'aanur_whatsapp_number',
		array(
			'default'           => '+1 (555) 019-2834',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'aanur_whatsapp_number',
		array(
			'label'       => __( 'WhatsApp Number (with country code)', 'aanur' ),
			'description' => __( 'e.g. +8801700000000 or +15550192834', 'aanur' ),
			'section'     => 'aanur_theme_options',
			'type'        => 'text',
			'priority'    => 27,
		)
	);

	$wp_customize->add_setting(
		'aanur_whatsapp_agent_name',
		array(
			'default'           => __( 'Aanur Engineering Desk', 'aanur' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'aanur_whatsapp_agent_name',
		array(
			'label'    => __( 'WhatsApp Agent / Desk Name', 'aanur' ),
			'section'  => 'aanur_theme_options',
			'type'     => 'text',
			'priority' => 28,
		)
	);

	// Social Links
	$socials = array(
		'linkedin' => 'LinkedIn URL',
		'clutch'   => 'Clutch URL',
		'dribbble' => 'Dribbble URL',
		'github'   => 'GitHub URL',
	);

	$priority = 30;
	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting(
			'aanur_social_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'aanur_social_' . $key,
			array(
				'label'    => $label,
				'section'  => 'aanur_theme_options',
				'type'     => 'url',
				'priority' => $priority++,
			)
		);
	}
}
add_action( 'customize_register', 'aanur_customize_register' );
