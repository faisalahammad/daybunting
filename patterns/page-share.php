<?php
/**
 * Title: Page: Share yours
 * Slug: daybunting/page-share
 * Categories: daybunting, contact
 * Description: How to send in a tradition, with an email button.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1000
 *
 * @package Daybunting
 * @since 1.0.0
 */

?>
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Tell us what your family does, however small. One person writes it down, and the rest of us get to try it.', 'daybunting' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size"><?php esc_html_e( 'What to send', 'daybunting' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'The holiday it belongs to', 'daybunting' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'What you do, make or say, in your own words', 'daybunting' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Who taught you', 'daybunting' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size"><?php esc_html_e( 'What happens next', 'daybunting' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A volunteer reads it, asks a question or two, and shows you the post before it goes online.', 'daybunting' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com"><?php esc_html_e( 'Email your tradition', 'daybunting' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
