<?php
/**
 * The price calculator block: registration and the server-rendered wrapper.
 *
 * @package PCLB
 */

/**
 * The calculator is drawn by view.js; the server prints the wrapper and the attributes the script
 * reads. That output is what gets escaped, so it is pinned here.
 */
class BlockTest extends WP_UnitTestCase {

	/**
	 * Renders one price calculator block.
	 *
	 * @param array $attrs Block attributes.
	 * @return string
	 */
	private function render( $attrs = [] ) {
		// An empty array would serialise as "[]", which is not valid block markup.
		$json = $attrs ? serialize_block_attributes( $attrs ) . ' ' : '';

		return do_blocks( '<!-- wp:pclb/price-calculator ' . $json . '/-->' );
	}

	/**
	 * Parses the output and returns its elements, failing on scripts and event handlers.
	 *
	 * @param string $html HTML.
	 * @return DOMNodeList The elements inside <body>.
	 */
	private function inertElements( $html ) {
		$doc = new DOMDocument();
		libxml_use_internal_errors( true );
		$doc->loadHTML( '<!DOCTYPE html><html><body>' . $html . '</body></html>' );
		libxml_clear_errors();
		$xpath = new DOMXPath( $doc );

		$this->assertSame( 0, $xpath->query( '//script' )->length, 'no script element' );
		$this->assertSame( 0, $xpath->query( '//@*[starts-with(name(), "on")]' )->length, 'no event handler attribute' );
		$this->assertSame( 0, $xpath->query( '//@href | //@src' )->length, 'no link or source attribute' );

		return $xpath->query( '//body//*' );
	}

	/**
	 * Reads the data-attributes JSON the view script reads.
	 *
	 * @param string $html HTML.
	 * @return array
	 */
	private function dataAttributes( $html ) {
		$this->assertSame( 1, preg_match( "/data-attributes='([^']*)'/", $html, $m ), 'data-attributes is printed' );
		$data = json_decode( html_entity_decode( $m[1], ENT_QUOTES ), true );
		$this->assertIsArray( $data );

		return $data;
	}

	/**
	 * One dynamic block, with its attributes from block.json and lodash for both scripts.
	 */
	public function test_block_is_registered() {
		$block = WP_Block_Type_Registry::get_instance()->get_registered( 'pclb/price-calculator' );

		$this->assertInstanceOf( WP_Block_Type::class, $block );
		$this->assertTrue( $block->is_dynamic(), 'pclb/price-calculator renders through render.php' );
		$this->assertSame( 3, $block->api_version );
		foreach ( [ 'currency', 'unitPrice', 'unitPriceQuery', 'maxQuantity', 'heading' ] as $attr ) {
			$this->assertArrayHasKey( $attr, $block->attributes );
		}
		$this->assertContains( 'pclb-price-calculator-view-script', $block->view_script_handles );
		$this->assertContains( 'lodash', $block->view_script_handles );
	}

	/**
	 * Default attributes: one wrapper with a unique id and every default for the view script.
	 */
	public function test_renders_defaults() {
		$html     = $this->render();
		$elements = $this->inertElements( $html );

		$this->assertSame( 1, $elements->length, 'only the wrapper; view.js draws the calculator' );
		$this->assertStringContainsString( 'wp-block-pclb-price-calculator', $html );
		$this->assertMatchesRegularExpression( "/id='pclbPriceCalculator-\d+'/", $html );

		$data = $this->dataAttributes( $html );
		$this->assertSame( '$', $data['currency'] );
		$this->assertEquals( 15, $data['unitPrice'] );
		$this->assertEquals( 500, $data['maxQuantity'] );
		$this->assertEquals( [ [ 'afterQuantity' => 20, 'unitPrice' => 10 ] ], $data['unitPriceQuery'] );
		$this->assertSame( 'Price Calculator', $data['heading'] );
		$this->assertTrue( wp_script_is( 'pclb-price-calculator-view-script', 'enqueued' ), 'view.js is enqueued with the block' );
	}

	/**
	 * Each block on a page gets its own id.
	 */
	public function test_ids_are_unique() {
		preg_match_all( "/id='(pclbPriceCalculator-\d+)'/", $this->render() . $this->render(), $m );

		$this->assertCount( 2, $m[1] );
		$this->assertNotSame( $m[1][0], $m[1][1] );
	}

	/**
	 * Wide/full alignment and an extra class reach the wrapper.
	 */
	public function test_alignment_and_class_name() {
		$html = $this->render( [ 'align' => 'wide', 'className' => 'my-calculator' ] );

		$this->assertMatchesRegularExpression( '/class="[^"]*\balignwide\b[^"]*"/', $html );
		$this->assertStringContainsString( 'my-calculator', $html );
	}

	/**
	 * Script in the heading or labels stays text inside the data attribute, and round-trips intact.
	 */
	public function test_script_in_text_attributes_is_inert() {
		$payload = '"><script>alert(1)</script><img src=x onerror=alert(2)>';
		$html    = $this->render(
			[
				'heading'         => $payload,
				'quantityLabel'   => "' onmouseover='alert(3)' x='",
				'totalPriceLabel' => '</div><script>alert(4)</script>',
			]
		);

		$this->assertSame( 1, $this->inertElements( $html )->length, 'nothing broke out of the wrapper' );
		$this->assertStringNotContainsString( '<script', $html );
		$this->assertStringNotContainsString( "' onmouseover='", $html );

		$data = $this->dataAttributes( $html );
		$this->assertSame( $payload, $data['heading'], 'the view script gets the exact text (it is drawn as text by React)' );
		$this->assertSame( "' onmouseover='alert(3)' x='", $data['quantityLabel'] );
	}

	/**
	 * A javascript: URL in a value never becomes a link in the server output.
	 */
	public function test_javascript_url_is_not_a_link() {
		$html = $this->render( [ 'currency' => 'javascript:alert(1)' ] );

		$this->assertSame( 1, $this->inertElements( $html )->length );
		$this->assertSame( 'javascript:alert(1)', $this->dataAttributes( $html )['currency'] );
	}
}
