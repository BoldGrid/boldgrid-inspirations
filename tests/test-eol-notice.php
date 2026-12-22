<?php
/**
 * Tests for the end-of-life notice.
 *
 * @package Boldgrid_Inspirations
 */

/**
 * End-of-life notice test class.
 */
class Test_Boldgrid_Inspirations_Eol_Notice extends WP_UnitTestCase {

	/**
	 * Get a section of readme.txt.
	 *
	 * @param  string $heading Section heading.
	 * @return string
	 */
	private function get_readme_section( $heading ) {
		$sections = preg_split( '/^== (.+) ==\s*$/m', file_get_contents( BOLDGRID_BASE_DIR . '/readme.txt' ), -1, PREG_SPLIT_DELIM_CAPTURE );
		$index    = array_search( $heading, $sections, true );

		$this->assertNotFalse( $index );

		return $sections[ $index + 1 ];
	}

	/**
	 * Get the rendered notice.
	 *
	 * @return string
	 */
	private function render() {
		ob_start();
		Boldgrid_Inspirations_Eol_Notice::render();
		return ob_get_clean();
	}

	/**
	 * Loading the plugin must hook the notice and its dismiss handler.
	 */
	public function test_hooks_are_registered() {
		$class = 'Boldgrid_Inspirations_Eol_Notice';

		$this->assertSame( 10, has_action( 'admin_notices', array( $class, 'render' ) ) );
		$this->assertSame( 10, has_action( 'network_admin_notices', array( $class, 'render' ) ) );
		$this->assertSame( 10, has_action( 'wp_ajax_' . Boldgrid_Inspirations_Eol_Notice::AJAX_ACTION, array( $class, 'dismiss' ) ) );
	}

	/**
	 * The short text must be the same in each readme location, and agree with the notice.
	 */
	public function test_readme_text_agrees_with_notice() {
		$readme = file_get_contents( BOLDGRID_BASE_DIR . '/readme.txt' );
		$short  = strtok( trim( $this->get_readme_section( 'Description' ) ), "\n" );

		$this->assertStringContainsString( "= 2.9.5 =\n" . $short . "\n", $this->get_readme_section( 'Upgrade Notice' ) );
		$this->assertStringContainsString( '> **End of life:** ' . $short . "\n", file_get_contents( BOLDGRID_BASE_DIR . '/README.md' ) );

		// The short description is the line before the first section.
		$summary = trim( strrchr( trim( strstr( $readme, '== Description ==', true ) ), "\n" ) );
		$facts   = array( 'updates, security patches, or new development', 'Support for active customers remains' );

		foreach ( array( Boldgrid_Inspirations_Eol_Notice::get_message(), $short, $summary ) as $text ) {
			preg_match_all( '/\w+day, \w+ \d{1,2}, \d{4}/', $text, $dates );
			$this->assertSame( array( 'Friday, February 12, 2027' ), $dates[0], $text );

			foreach ( $facts as $fact ) {
				$this->assertStringContainsString( $fact, $text );
			}
		}
	}

	/**
	 * Administrators see the notice until they dismiss it.
	 */
	public function test_administrator_sees_notice_until_dismissed() {
		$user_id = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $user_id );

		$this->assertStringContainsString( esc_html( Boldgrid_Inspirations_Eol_Notice::get_message() ), $this->render() );

		update_user_meta( $user_id, Boldgrid_Inspirations_Eol_Notice::META_KEY, '1' );
		$this->assertSame( '', $this->render() );
	}

	/**
	 * Other users do not see the notice.
	 */
	public function test_other_users_do_not_see_notice() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertSame( '', $this->render() );

		wp_set_current_user( 0 );
		$this->assertSame( '', $this->render() );
	}
}
