<?php
/**
 * Sample content for local development and tests.
 *
 * @package Daybunting
 */

$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
$GLOBALS['wp_rewrite']->flush_rules();
wp_delete_post( 1, true );
update_option( 'blogname', 'Alder Street Traditions' );
update_option( 'blogdescription', 'Holidays and family traditions, written down by neighbours.' );

$daybunting_authors = array();
foreach ( array( 'Faisal Ahammad', 'Wen Zhao', 'The Okafor family' ) as $daybunting_name ) {
	$daybunting_authors[] = wp_insert_user(
		array(
			'user_login'   => sanitize_title( $daybunting_name ),
			'user_pass'    => wp_generate_password(),
			'display_name' => $daybunting_name,
			'role'         => 'author',
		)
	);
}

$daybunting_body = '<!-- wp:pattern {"slug":"daybunting/tradition-recipe"} /-->';
$daybunting_long = '<!-- wp:paragraph --><p>Some text before the notes.</p><!-- /wp:paragraph --><!-- wp:code --><pre class="wp-block-code"><code>' . str_repeat( 'fold, press, turn, ', 20 ) . '</code></pre><!-- /wp:code -->';

$daybunting_posts = array(
	array( 'Twelve grapes', 'twelve-grapes', 'New Year', 'My grandmother peels hers the night before. She says it is planning.', $daybunting_long ),
	array( 'The paper star that has survived nineteen Christmases', 'paper-star', 'Christmas', 'It has been taped four times. Here is how to fold a new one.', $daybunting_body ),
	array( 'Folding dumplings with Auntie Mei', 'dumplings', 'Lunar New Year', 'Eight pleats if you are showing off, four if you are hungry.', $daybunting_body ),
	array( 'Shemai at seven in the morning, before anyone is allowed to ask for Eidi', 'shemai', 'Eid al-Fitr', 'Toast the vermicelli dry until the kitchen smells like biscuits.', $daybunting_body ),
	array( 'Coloured water, old clothes', 'coloured-water', 'Holi', 'What to wear, what to hide, and how to get pink out of a dog.', $daybunting_body ),
	array( 'New Year’s Day', 'new-years-day', 'New Year', 'Friday 1 January. What eleven families on our street eat, say and throw out of the window before midnight.', $daybunting_body ),
);

foreach ( $daybunting_posts as $daybunting_index => $daybunting_item ) {
	$daybunting_term = term_exists( $daybunting_item[2], 'category' );
	$daybunting_term = $daybunting_term ? $daybunting_term : wp_insert_term( $daybunting_item[2], 'category', array( 'description' => 'Everything our neighbours do for this holiday.' ) );
	$daybunting_id   = wp_insert_post(
		array(
			'post_title'    => $daybunting_item[0],
			'post_name'     => $daybunting_item[1],
			'post_excerpt'  => $daybunting_item[3],
			'post_content'  => $daybunting_item[4],
			'post_status'   => 'publish',
			'post_author'   => $daybunting_authors[ $daybunting_index % 3 ],
			'post_date'     => sprintf( '2026-0%d-10 09:00:00', $daybunting_index + 1 ),
			'post_category' => array( (int) $daybunting_term['term_id'] ),
			'tags_input'    => array( 'kitchen', 'crafts' ),
		)
	);
	if ( 'new-years-day' === $daybunting_item[1] ) {
		stick_post( $daybunting_id );
	}
	if ( 'shemai' === $daybunting_item[1] ) {
		wp_insert_comment(
			array(
				'comment_post_ID'  => $daybunting_id,
				'comment_author'   => 'Lucía Marín',
				'comment_content'  => 'We add orange peel. Do not tell anyone.',
				'comment_approved' => 1,
			)
		);
	}
}

foreach ( array( 'The year', 'Share yours', 'About' ) as $daybunting_index => $daybunting_name ) {
	$daybunting_slug = array( 'year', 'share', 'about' )[ $daybunting_index ];
	wp_insert_post(
		array(
			'post_type'      => 'page',
			'post_title'     => $daybunting_name,
			'post_name'      => $daybunting_slug,
			'post_content'   => '<!-- wp:pattern {"slug":"daybunting/page-' . $daybunting_slug . '"} /-->',
			'post_status'    => 'publish',
			'comment_status' => 'closed',
			'menu_order'     => $daybunting_index + 1,
		)
	);
}
wp_delete_post( 2, true );
