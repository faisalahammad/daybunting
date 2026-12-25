<?php
/**
 * Block styles. Their CSS lives in style.css.
 *
 * @package Daybunting
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'daybunting_register_block_styles' ) ) {
	/**
	 * Registers the theme's block styles.
	 *
	 * @since 1.0.0
	 */
	function daybunting_register_block_styles() {
		$styles = array(
			'core/group'               => array(
				'daybunting-stitched' => __( 'Stitched edge', 'daybunting' ),
				'daybunting-tone'     => __( 'Patch in the holiday color', 'daybunting' ),
				'daybunting-quilt'    => __( 'Quilt', 'daybunting' ),
				'daybunting-pair'     => __( 'Picture and text patch', 'daybunting' ),
			),
			'core/spacer'              => array(
				'daybunting-star'     => __( 'Star patch', 'daybunting' ),
				'daybunting-geese'    => __( 'Triangles patch', 'daybunting' ),
				'daybunting-nine'     => __( 'Nine squares patch', 'daybunting' ),
				'daybunting-pinwheel' => __( 'Pinwheel patch', 'daybunting' ),
				'daybunting-diamond'  => __( 'Diamond patch', 'daybunting' ),
			),
			'core/post-featured-image' => array(
				'daybunting-cover' => __( 'Quilt patch', 'daybunting' ),
			),
			'core/post-title'          => array(
				'daybunting-giant' => __( 'Giant', 'daybunting' ),
			),
			'core/post-template'       => array(
				'daybunting-patches' => __( 'Patches', 'daybunting' ),
			),
			'core/read-more'           => array(
				'daybunting-button' => __( 'Button', 'daybunting' ),
			),
		);

		foreach ( $styles as $block => $block_styles ) {
			foreach ( $block_styles as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
}
add_action( 'init', 'daybunting_register_block_styles' );
