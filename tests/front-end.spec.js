const { test, expect } = require( '@playwright/test' );
const { AxeBuilder } = require( '@axe-core/playwright' );

// Name, path and a body class that proves the right page was served.
const pages = [
	[ 'home', '/', 'home' ],
	[ 'holiday', '/category/eid-al-fitr/', 'category-eid-al-fitr' ],
	[ 'tag', '/tag/kitchen/', 'tag-kitchen' ],
	[ 'post', '/shemai/', 'single-post' ],
	[ 'post with long code', '/twelve-grapes/', 'single-post' ],
	[ 'year page', '/year/', 'page' ],
	[ 'share page', '/share/', 'page' ],
	[ 'about page', '/about/', 'page' ],
	[ 'search', '/?s=paper', 'search' ],
	[ 'empty search', '/?s=zzzz', 'search-no-results' ],
	[ 'not found', '/missing/', 'error404' ],
];

for ( const [ name, path, bodyClass ] of pages ) {
	test( `${ name } renders cleanly on phone and desktop`, async ( { page } ) => {
		const errors = [];
		page.on( 'pageerror', ( error ) => errors.push( error.message ) );

		for ( const width of [ 390, 1440 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			const response = await page.goto( path );

			expect( response.status() ).toBe( name === 'not found' ? 404 : 200 );
			await expect( page.locator( 'body' ) ).toContainClass( bodyClass );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			expect( await page.content() ).not.toMatch( /<b>(Warning|Notice|Deprecated|Fatal error)<\/b>/ );
			expect(
				await page.evaluate( () => document.documentElement.scrollWidth ),
				`no sideways scrolling at ${ width }px`
			).toBeLessThanOrEqual( width );
		}

		// Core's page list puts a list directly inside a list, in every block theme.
		const { violations } = await new AxeBuilder( { page } )
			.exclude( '.wp-block-navigation' )
			.analyze();
		expect( violations.map( ( { id, nodes } ) => `${ id }: ${ nodes[ 0 ].html }` ) ).toEqual( [] );
		expect( errors ).toEqual( [] );
	} );
}

test( 'the sticky post leads the homepage once', async ( { page } ) => {
	await page.goto( '/' );
	await expect( page.locator( 'h1' ) ).toHaveText( 'New Year\u2019s Day' );
	await expect( page.locator( 'main' ) ).toContainText( 'Coming next' );
	const list = page.locator( '.is-style-daybunting-patches .wp-block-post-title' );
	await expect( list ).toHaveCount( 5 );
	await expect( list.filter( { hasText: 'New Year\u2019s Day' } ) ).toHaveCount( 0 );
} );

test( 'posts without an image get a patch', async ( { page } ) => {
	await page.goto( '/shemai/' );
	await expect( page.locator( '.daybunting-patch' ) ).toHaveCount( 1 );
	const mask = await page
		.locator( '.daybunting-patch' )
		.evaluate( ( node ) => getComputedStyle( node, '::before' ).maskImage );
	const file = mask.match( /url\("(.+?)"\)/ )[ 1 ];
	expect( ( await page.request.get( file ) ).status() ).toBe( 200 );
} );

test( 'mobile menu works with the keyboard', async ( { page } ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( '/' );
	const open = page.getByRole( 'button', { name: 'Open menu' } );
	const menu = page.locator( '.wp-block-navigation__responsive-container.is-menu-open' );

	await open.focus();
	await page.keyboard.press( 'Enter' );
	await expect( menu ).toBeVisible();
	await page.keyboard.press( 'Escape' );
	await expect( menu ).toHaveCount( 0 );
	await expect( open ).toBeFocused();
} );
