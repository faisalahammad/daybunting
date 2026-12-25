<?php
/**
 * Quilt patches: the color and shape that stand in for a missing featured image.
 *
 * @package Daybunting
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'daybunting_get_patch_classes' ) ) {
	/**
	 * Picks a color and a shape for a post.
	 *
	 * The color comes from the first category, so posts about one holiday match.
	 * The shape comes from the post ID, so it never changes.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id Post ID.
	 * @return string[] Class names.
	 */
	function daybunting_get_patch_classes( $post_id ) {
		$categories = get_the_category( $post_id );
		$seed       = $categories ? $categories[0]->term_id : $post_id;
		$classes    = array(
			'daybunting-tone-' . ( absint( $seed ) % 5 + 1 ),
			'daybunting-shape-' . ( absint( $post_id ) % 5 + 1 ),
		);

		if ( mb_strlen( wp_strip_all_tags( get_the_title( $post_id ) ) ) > 24 ) {
			$classes[] = 'daybunting-long-title';
		}

		return $classes;
	}
}

if ( ! function_exists( 'daybunting_post_class' ) ) {
	/**
	 * Adds the patch classes to each post in a list.
	 *
	 * @since 1.0.0
	 *
	 * @param string[] $classes   Post classes.
	 * @param string[] $css_class Additional classes.
	 * @param int      $post_id   Post ID.
	 * @return string[]
	 */
	function daybunting_post_class( $classes, $css_class, $post_id ) {
		return is_admin() ? $classes : array_merge( $classes, daybunting_get_patch_classes( $post_id ) );
	}
}
add_filter( 'post_class', 'daybunting_post_class', 10, 3 );

if ( ! function_exists( 'daybunting_body_class' ) ) {
	/**
	 * Adds the patch classes to single posts, pages and category archives.
	 *
	 * @since 1.0.0
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	function daybunting_body_class( $classes ) {
		if ( is_singular() ) {
			return array_merge( $classes, daybunting_get_patch_classes( get_queried_object_id() ) );
		}

		if ( is_category() ) {
			$term_id   = absint( get_queried_object_id() );
			$classes[] = 'daybunting-tone-' . ( $term_id % 5 + 1 );
			$classes[] = 'daybunting-shape-' . ( $term_id % 5 + 1 );
		}

		return $classes;
	}
}
add_filter( 'body_class', 'daybunting_body_class' );

if ( ! function_exists( 'daybunting_render_patch' ) ) {
	/**
	 * Shows a quilt patch where a post has no featured image.
	 *
	 * Only runs for Featured Image blocks that use the "Quilt patch" style.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content Rendered block.
	 * @param array  $block         Parsed block.
	 * @return string
	 */
	function daybunting_render_patch( $block_content, $block ) {
		$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( '' !== trim( $block_content ) || false === strpos( $class_name, 'is-style-daybunting-cover' ) ) {
			return $block_content;
		}

		return sprintf(
			'<div class="%s" aria-hidden="true"></div>',
			esc_attr( 'wp-block-post-featured-image daybunting-patch ' . $class_name )
		);
	}
}
add_filter( 'render_block_core/post-featured-image', 'daybunting_render_patch', 10, 2 );
