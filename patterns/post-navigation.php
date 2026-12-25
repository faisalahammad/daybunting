<?php
/**
 * Title: Post navigation
 * Slug: daybunting/post-navigation
 * Inserter: no
 *
 * @package Daybunting
 * @since 1.0.0
 */

?>
<!-- wp:group {"align":"full","backgroundColor":"accent-4","textColor":"ink","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-ink-color has-accent-4-background-color has-text-color has-background" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","fontSize":"large","style":{"typography":{"fontStyle":"normal","fontWeight":"700"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide has-large-font-size" style="font-style:normal;font-weight:700"><!-- wp:post-navigation-link {"type":"previous","showTitle":true,"label":"<?php esc_attr_e( 'Before:', 'daybunting' ); ?>"} /-->

<!-- wp:post-navigation-link {"showTitle":true,"label":"<?php esc_attr_e( 'Next:', 'daybunting' ); ?>"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
