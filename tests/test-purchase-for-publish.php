<?php
/**
 * Tests for finding images that need to be purchased.
 *
 * @package Boldgrid_Inspirations
 */

/**
 * Purchase for publish test class.
 */
class Test_Boldgrid_Inspirations_Purchase_For_Publish extends WP_UnitTestCase {

	/**
	 * Load the class, which the plugin only loads in the admin.
	 */
	public static function set_up_before_class() {
		parent::set_up_before_class();
		require_once BOLDGRID_BASE_DIR . '/includes/class-boldgrid-inspirations-purchase-for-publish.php';
	}

	/**
	 * Post content, and whether it uses image 123 in a shortcode.
	 *
	 * @return array
	 */
	public function data_shortcodes() {
		return array(
			'first id'            => array( '[gallery ids="123,456"]', true ),
			'last id'             => array( "[gallery ids='456,123']", true ),
			'only id'             => array( '[gallery ids="123"]', true ),
			'id after a space'    => array( '[gallery columns="2" ids="1, 123"]', true ),
			'multiple lines'      => array( "[gallery\n ids=\"9,123,\n456\"]", true ),
			'multibyte text'      => array( 'é日本 [gallery ids="123"] é', true ),
			'second shortcode'    => array( '[caption id="x"]a[/caption] [gallery ids="7,123"]', true ),
			'longer id'           => array( '[gallery ids="1234"]', false ),
			'id with a prefix'    => array( '[gallery ids="9123"]', false ),
			'id outside brackets' => array( '[gallery ids="4"] It costs "123" dollars.', false ),
			'unclosed shortcode'  => array( '[gallery ids="123"', false ),
		);
	}

	/**
	 * Images in shortcodes are found, without a database error.
	 *
	 * @dataProvider data_shortcodes
	 *
	 * @param string $content  Post content.
	 * @param bool   $expected Whether the image is used.
	 */
	public function test_image_in_shortcode( $content, $expected ) {
		global $wpdb;

		$post_id  = self::factory()->post->create( array( 'post_content' => $content ) );
		$purchase = new Boldgrid_Inspirations_Purchase_For_Publish();
		$asset    = array(
			'asset_key'     => 0,
			'attachment_id' => 123,
			'coin_cost'     => 1,
		);
		$errors   = array();

		// Later queries clear $wpdb->last_error, so record it before each one.
		$record = function( $query ) use ( &$errors, $wpdb ) {
			$errors[] = $wpdb->last_error;
			return $query;
		};

		$suppress = $wpdb->suppress_errors();
		add_filter( 'query', $record );
		$result = $purchase->asset_needs_purchase( $asset, 'image' );
		remove_filter( 'query', $record );
		$errors[] = $wpdb->last_error;
		$wpdb->suppress_errors( $suppress );

		$this->assertSame( array(), array_values( array_filter( $errors ) ) );
		$this->assertSame( $expected, (bool) $result );
		$this->assertSame( $expected ? array( $post_id ) : array(), array_keys( isset( $purchase->assets_needing_purchase['by_page_id'] ) ? $purchase->assets_needing_purchase['by_page_id'] : array() ) );
	}
}
