<?php
/**
 * Tests for the Connect Search page and media tabs.
 *
 * @package Boldgrid_Inspirations
 */

/**
 * Stock photography test class.
 */
class Test_Boldgrid_Inspirations_Stock_Photography extends WP_UnitTestCase {

	/**
	 * Load the class, which the plugin only loads in the admin.
	 */
	public static function set_up_before_class() {
		parent::set_up_before_class();
		require_once BOLDGRID_BASE_DIR . '/includes/class-boldgrid-inspirations-stock-photography.php';
	}

	/**
	 * The menu item is added under Media by admin_menu, and only the page markup is printed by
	 * admin_notices. Printing it on admin_menu would send output before the page headers.
	 */
	public function test_menu_and_tabs_use_the_correct_hooks() {
		global $submenu, $pagenow;

		$previous = $pagenow;
		$photos   = new Boldgrid_Inspirations_Stock_Photography();

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		set_current_screen( 'upload' );
		$pagenow = 'upload.php';
		$submenu = array();
		remove_all_actions( 'admin_menu' );
		remove_all_actions( 'admin_notices' );
		$photos->add_hooks();

		ob_start();
		do_action( 'admin_menu', '' );
		$menu_output = ob_get_clean();

		ob_start();
		do_action( 'admin_notices' );
		$notices_output = ob_get_clean();

		$pagenow = $previous;
		set_current_screen( 'front' );

		$this->assertSame( '', $menu_output );
		$this->assertContains( 'boldgrid-connect-search', wp_list_pluck( $submenu['upload.php'], 2 ) );
		$this->assertStringContainsString( 'nav-tab-wrapper', $notices_output );
	}
}
