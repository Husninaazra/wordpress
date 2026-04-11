<?php
/**
 * Tests for the wp_ascii_without_controls() function.
 *
 * @group formatting
 *
 * @covers ::wp_ascii_without_controls
 */
class Tests_Formatting_WpAsciiWithoutControls extends WP_UnitTestCase {

	/**
	 * @dataProvider data_provider
	 */
	public function test_output( $input, $expected ) {
		$this->assertSame( $expected, wp_ascii_without_controls( $input ) );
	}

	public static function data_provider() {
		return array(
			'empty string'             => array( '', '' ),
			'plain ASCII'              => array( 'hello world', 'hello world' ),
			'printable ASCII symbols'  => array( '!@#$%^&*()', '!@#$%^&*()' ),

			// Control characters 0x00-0x19 are removed.
			'NUL (0x00)'               => array( "\x00", '' ),
			'SOH (0x01)'               => array( "\x01", '' ),
			'BEL (0x07)'               => array( "\x07", '' ),
			'TAB (0x09)'               => array( "\x09", '' ),
			'LF (0x0A)'                => array( "\x0A", '' ),
			'CR (0x0D)'                => array( "\x0D", '' ),
			'EM (0x19)'                => array( "\x19", '' ),

			// 0x1A-0x1F are control characters not covered by the regex.
			'SUB (0x1A) not removed'   => array( "\x1A", "\x1A" ),
			'ESC (0x1B) not removed'   => array( "\x1B", "\x1B" ),
			'US (0x1F) not removed'    => array( "\x1F", "\x1F" ),

			// DEL (0x7F) is removed.
			'DEL (0x7F)'               => array( "\x7F", '' ),

			// High bytes (0x80-0xFF) are removed. This strips UTF-8 multi-byte sequences.
			'lone continuation (0x80)' => array( "\x80", '' ),
			'high byte (0xFF)'         => array( "\xFF", '' ),
			'utf8 for å (0xC3 0xA5)'   => array( "\xC3\xA5", '' ),

			// Mixed input: controls and high bytes are stripped, ASCII printable is kept.
			'controls embedded'        => array( "a\x01b\x02c", 'abc' ),
			'unicode email stripped'   => array( 'grå@example.com', 'gr@example.com' ),
			'unicode both sides'       => array( 'grå@grå.org', 'gr@gr.org' ),
		);
	}
}
