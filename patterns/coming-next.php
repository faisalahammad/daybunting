<?php
/**
 * Title: Coming next, as a quilt
 * Slug: daybunting/coming-next
 * Categories: daybunting
 * Description: The newest sticky post as a large patch, with three holidays below it.
 * Viewport Width: 1440
 *
 * @package Daybunting
 * @since 1.0.0
 */

$daybunting_label = get_option( 'sticky_posts' ) ? __( 'Coming next', 'daybunting' ) : __( 'Newest tradition', 'daybunting' );

?>
<!-- wp:group {"align":"full","className":"is-style-daybunting-quilt","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"grid","columnCount":6,"minimumColumnWidth":null}} -->
<div class="wp-block-group alignfull is-style-daybunting-quilt"><!-- wp:group {"className":"is-style-daybunting-stitched daybunting-wide","backgroundColor":"contrast","textColor":"base","style":{"layout":{"columnSpan":4,"rowSpan":2},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-daybunting-stitched daybunting-wide has-base-color has-contrast-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:query {"queryId":1,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"only","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:post-title {"level":1,"className":"is-style-daybunting-giant"} /-->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}},"fontSize":"large"} -->
<p class="has-large-font-size" style="font-style:normal;font-weight:700"><?php echo esc_html( $daybunting_label ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-excerpt {"moreText":"","excerptLength":40,"fontSize":"large","style":{"spacing":{"margin":{"top":"var:preset|spacing|10"}}}} /-->

<!-- wp:read-more {"content":"<?php esc_attr_e( 'Read the traditions', 'daybunting' ); ?>","className":"is-style-daybunting-button"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Your next holiday goes here', 'daybunting' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Write your first post to fill this patch.', 'daybunting' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"240px","className":"is-style-daybunting-star daybunting-wide","style":{"layout":{"columnSpan":2,"rowSpan":2}}} -->
<div style="height:240px" aria-hidden="true" class="wp-block-spacer is-style-daybunting-star daybunting-wide"></div>
<!-- /wp:spacer -->

<!-- wp:spacer {"height":"240px","className":"is-style-daybunting-geese"} -->
<div style="height:240px" aria-hidden="true" class="wp-block-spacer is-style-daybunting-geese"></div>
<!-- /wp:spacer -->

<!-- wp:group {"className":"is-style-daybunting-stitched","backgroundColor":"accent-2","textColor":"ink","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group is-style-daybunting-stitched has-ink-color has-accent-2-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size"><?php esc_html_e( 'Valentine’s Day', 'daybunting' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}}} -->
<p style="font-style:normal;font-weight:700"><?php esc_html_e( '14 February', 'daybunting' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"240px","className":"is-style-daybunting-pinwheel"} -->
<div style="height:240px" aria-hidden="true" class="wp-block-spacer is-style-daybunting-pinwheel"></div>
<!-- /wp:spacer -->

<!-- wp:group {"className":"is-style-daybunting-stitched","backgroundColor":"accent-4","textColor":"ink","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group is-style-daybunting-stitched has-ink-color has-accent-4-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size"><?php esc_html_e( 'Nowruz', 'daybunting' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}}} -->
<p style="font-style:normal;font-weight:700"><?php esc_html_e( 'Around 20 March', 'daybunting' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"240px","className":"is-style-daybunting-diamond"} -->
<div style="height:240px" aria-hidden="true" class="wp-block-spacer is-style-daybunting-diamond"></div>
<!-- /wp:spacer -->

<!-- wp:group {"className":"is-style-daybunting-stitched","backgroundColor":"accent-3","textColor":"ink","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch","verticalAlignment":"space-between"}} -->
<div class="wp-block-group is-style-daybunting-stitched has-ink-color has-accent-3-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size"><?php esc_html_e( 'Pohela Boishakh', 'daybunting' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}}} -->
<p style="font-style:normal;font-weight:700"><?php esc_html_e( '14 April', 'daybunting' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
