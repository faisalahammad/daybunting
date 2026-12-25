<?php
/**
 * Daybunting functions and definitions.
 *
 * @package Daybunting
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/block-styles.php';
require get_template_directory() . '/inc/patches.php';
require get_template_directory() . '/inc/queries.php';

if ( ! function_exists( 'daybunting_setup' ) ) {
	/**
	 * Loads the stylesheet in the editor, so it matches the front end.
	 *
	 * @since 1.0.0
	 */
	function daybunting_setup() {
		add_editor_style( array( 'style.css', 'assets/css/editor.css' ) );
	}
}
add_action( 'after_setup_theme', 'daybunting_setup' );

if ( ! function_exists( 'daybunting_enqueue_styles' ) ) {
	/**
	 * Enqueues the theme stylesheet on the front end.
	 *
	 * @since 1.0.0
	 */
	function daybunting_enqueue_styles() {
		wp_enqueue_style(
			'daybunting-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme( 'daybunting' )->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'daybunting_enqueue_styles' );

if ( ! function_exists( 'daybunting_register_pattern_category' ) ) {
	/**
	 * Registers a category for the theme's patterns.
	 *
	 * @since 1.0.0
	 */
	function daybunting_register_pattern_category() {
		register_block_pattern_category(
			'daybunting',
			array( 'label' => __( 'Daybunting', 'daybunting' ) )
		);
	}
}
add_action( 'init', 'daybunting_register_pattern_category' );

if ( ! function_exists( 'daybunting_comment_form_heading' ) ) {
	/**
	 * Uses a second level heading for the comment form, so no heading level is skipped.
	 *
	 * @since 1.0.0
	 *
	 * @param array $defaults Default comment form arguments.
	 * @return array
	 */
	function daybunting_comment_form_heading( $defaults ) {
		$defaults['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title">';
		$defaults['title_reply_after']  = '</h2>';

		return $defaults;
	}
}
add_filter( 'comment_form_defaults', 'daybunting_comment_form_heading' );

if ( ! function_exists( 'daybunting_focusable_code' ) ) {
	/**
	 * Lets keyboard users scroll long lines in the Code and Preformatted blocks.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content Rendered block.
	 * @return string
	 */
	function daybunting_focusable_code( $block_content ) {
		$processor = new WP_HTML_Tag_Processor( $block_content );
		if ( $processor->next_tag( 'pre' ) ) {
			$processor->set_attribute( 'tabindex', '0' );
		}

		return $processor->get_updated_html();
	}
}
add_filter( 'render_block_core/code', 'daybunting_focusable_code' );
add_filter( 'render_block_core/preformatted', 'daybunting_focusable_code' );
