<?php
/**
 * Slatey theme setup.
 *
 * Keep site features (forms, schema, redirects, business details) in a plugin,
 * not here, so that they survive a theme change.
 *
 * @package Slatey
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		add_editor_style( 'style.css' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'slatey-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);
	}
);

add_action(
	'init',
	function () {
		// The Service page template shows the excerpt as the introduction.
		add_post_type_support( 'page', 'excerpt' );

		register_block_pattern_category( 'slatey', array( 'label' => __( 'Slatey', 'slatey' ) ) );
	}
);
