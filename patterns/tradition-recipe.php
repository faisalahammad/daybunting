<?php
/**
 * Title: Tradition: recipe
 * Slug: daybunting/tradition-recipe
 * Categories: daybunting
 * Description: A post layout with ingredients, steps and a family note.
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 760
 *
 * @package Daybunting
 * @since 1.0.0
 */

?>
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Start with when your family makes this, and who is in the kitchen.', 'daybunting' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"2px"}},"spacing":{"padding":{"top":"var:preset|spacing|20"},"blockGap":"0"}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:2px;padding-top:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Shared by', 'daybunting' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}}} -->
<p style="font-style:normal;font-weight:700"><?php esc_html_e( 'Faisal Ahammad', 'daybunting' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"2px"}},"spacing":{"padding":{"top":"var:preset|spacing|20"},"blockGap":"0"}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:2px;padding-top:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Learned from', 'daybunting' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}}} -->
<p style="font-style:normal;font-weight:700"><?php esc_html_e( 'My grandmother', 'daybunting' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"border":{"top":{"color":"var:preset|color|contrast","style":"solid","width":"2px"}},"spacing":{"padding":{"top":"var:preset|spacing|20"},"blockGap":"0"}}} -->
<div class="wp-block-column" style="border-top-color:var(--wp--preset--color--contrast);border-top-style:solid;border-top-width:2px;padding-top:var(--wp--preset--spacing--20)"><!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Takes', 'daybunting' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}}} -->
<p style="font-style:normal;font-weight:700"><?php esc_html_e( 'One morning', 'daybunting' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading {"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size"><?php esc_html_e( 'What you need', 'daybunting' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( '200 g fine vermicelli', 'daybunting' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( '1 litre whole milk', 'daybunting' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A handful of raisins and nuts', 'daybunting' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"fontSize":"title"} -->
<h2 class="wp-block-heading has-title-font-size"><?php esc_html_e( 'How we do it', 'daybunting' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Toast the vermicelli dry until the kitchen smells like biscuits.', 'daybunting' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Pour in the milk and let it simmer.', 'daybunting' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Add the raisins and nuts, then taste for sugar.', 'daybunting' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:group {"className":"is-style-daybunting-stitched","backgroundColor":"accent-2","textColor":"ink","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-daybunting-stitched has-ink-color has-accent-2-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'The part nobody writes down', 'daybunting' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Every family has one odd rule about this. Put yours here.', 'daybunting' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
