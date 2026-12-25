<?php
/**
 * Small adjustments to what the front page shows.
 *
 * @package Daybunting
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'daybunting_front_page_template' ) ) {
	/**
	 * Respects the Reading settings.
	 *
	 * The front-page template is only used when the homepage shows the latest posts.
	 * When a static page is chosen, that page and its own template are shown instead.
	 *
	 * @since 1.0.0
	 *
	 * @param string[] $templates Template file names.
	 * @return string[]
	 */
	function daybunting_front_page_template( $templates ) {
		return 'page' === get_option( 'show_on_front' ) ? array() : $templates;
	}
}
add_filter( 'frontpage_template_hierarchy', 'daybunting_front_page_template' );

if ( ! function_exists( 'daybunting_get_lead_post_id' ) ) {
	/**
	 * Finds the post that leads the front page: the newest sticky post, or else the newest post.
	 *
	 * @since 1.0.0
	 *
	 * @return int Post ID, or 0 when there are no posts.
	 */
	function daybunting_get_lead_post_id() {
		$args   = array(
			'numberposts' => 1,
			'fields'      => 'ids',
			'post_status' => 'publish',
		);
		$sticky = array_filter( array_map( 'absint', (array) get_option( 'sticky_posts' ) ) );
		$found  = $sticky ? get_posts( array_merge( $args, array( 'include' => $sticky ) ) ) : array();
		$found  = $found ? $found : get_posts( $args );

		return $found ? (int) $found[0] : 0;
	}
}

if ( ! function_exists( 'daybunting_front_page_queries' ) ) {
	/**
	 * Shows the lead post once on the front page.
	 *
	 * A Query Loop set to "Only" sticky posts shows the lead post, even on a site without sticky posts.
	 * A Query Loop set to "Exclude" sticky posts shows everything else.
	 *
	 * @since 1.0.0
	 *
	 * @param array    $query Query arguments.
	 * @param WP_Block $block Block instance.
	 * @return array
	 */
	function daybunting_front_page_queries( $query, $block ) {
		$sticky = isset( $block->context['query']['sticky'] ) ? $block->context['query']['sticky'] : '';
		if ( ! is_front_page() || ! in_array( $sticky, array( 'only', 'exclude' ), true ) ) {
			return $query;
		}

		$lead = daybunting_get_lead_post_id();
		if ( ! $lead ) {
			return $query;
		}

		$query['ignore_sticky_posts'] = 1;
		if ( 'only' === $sticky ) {
			$query['post__in']     = array( $lead );
			$query['post__not_in'] = array();
		} else {
			$query['post__not_in'] = array( $lead );
		}

		return $query;
	}
}
add_filter( 'query_loop_block_query_vars', 'daybunting_front_page_queries', 10, 2 );
