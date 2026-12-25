<?php
/**
 * Title: Post header
 * Slug: daybunting/post-header
 * Inserter: no
 *
 * @package Daybunting
 * @since 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"is-style-daybunting-quilt","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"grid","columnCount":6,"minimumColumnWidth":null}} -->
<div class="wp-block-group alignfull is-style-daybunting-quilt"><!-- wp:group {"className":"is-style-daybunting-tone daybunting-wide","style":{"layout":{"columnSpan":4},"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|50","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-daybunting-tone daybunting-wide" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)"><!-- wp:post-title {"level":1} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.35em"}},"fontSize":"medium","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-medium-font-size"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Shared by', 'daybunting' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-author-name /-->

<!-- wp:post-terms {"term":"category","prefix":"<?php esc_attr_e( 'for', 'daybunting' ); ?> "} /--></div>
<!-- /wp:group -->

<!-- wp:post-date /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"className":"is-style-daybunting-cover daybunting-wide","style":{"layout":{"columnSpan":2}}} /--></div>
<!-- /wp:group -->
