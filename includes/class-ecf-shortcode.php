<?php
/**
 * Shortcode handler for [ecf_flag].
 *
 * @package Easy_Country_Flags
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ECF_Shortcode
 */
class ECF_Shortcode {

	/**
	 * Cached list of valid ISO country codes (uppercase).
	 *
	 * @var string[]|null
	 */
	private static $valid_codes = null;

	/**
	 * Render [ecf_flag] shortcode.
	 *
	 * @param array<string, string> $atts Shortcode attributes.
	 * @return string HTML output or empty string if invalid.
	 */
	public static function render( $atts ) {
		$atts = shortcode_atts(
			array(
				'flag'     => '',
				'size'     => '1em',
				'class'    => '',
				'title'    => '',
				'square'   => 'false',
				'display'  => 'img',
			),
			is_array( $atts ) ? $atts : array(),
			'ecf_flag'
		);

		$display = strtolower( trim( (string) $atts['display'] ) );
		if ( $display === 'background' ) {
			return self::render_background( $atts );
		}

		$code  = strtolower( trim( (string) $atts['flag'] ) );
		$square = filter_var( $atts['square'], FILTER_VALIDATE_BOOLEAN );
		$url   = self::get_flag_url( $code, $square );
		if ( $url === '' ) {
			return '';
		}

		$size   = self::sanitize_size( $atts['size'] );
		$class  = implode( ' ', array_filter( array_map( 'sanitize_html_class', explode( ' ', (string) $atts['class'] ) ) ) );
		$title  = sanitize_text_field( (string) $atts['title'] );
		$code_upper = strtoupper( $code );

		$img_class = 'ecf-flag';
		if ( $class !== '' ) {
			$img_class .= ' ' . $class;
		}
		if ( $square ) {
			$img_class .= ' ecf-flag-square';
		}

		$style = 'width:' . $size . ';height:' . ( $square ? $size : 'auto' ) . ';';

		/* translators: %s: ISO country code (e.g. US, DE) used as fallback when no title is provided */
		$alt = ( $title !== '' ) ? $title : sprintf( __( 'Flag: %s', 'easy-country-flags' ), $code_upper );

		// Omit title attribute when it would duplicate alt to avoid redundant screen reader announcement (WCAG).
		$html = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"';
		$html .= ' class="' . esc_attr( $img_class ) . '"';
		$html .= ' style="' . esc_attr( $style ) . '"';
		$html .= ' loading="lazy" decoding="async" />';

		return $html;
	}

	/**
	 * Render flag as background-image span for theme compatibility.
	 * Outputs markup matching flag-icon-background / flag-icon-{code} selectors.
	 *
	 * @param array<string, string> $atts Shortcode attributes.
	 * @return string HTML output.
	 */
	private static function render_background( $atts ) {
		$code   = strtolower( trim( (string) $atts['flag'] ) );
		$square = filter_var( $atts['square'], FILTER_VALIDATE_BOOLEAN );
		$url    = self::get_flag_url( $code, $square );
		if ( $url === '' ) {
			return '';
		}

		$style = 'background-image:url(' . esc_url( $url ) . ');background-size:contain;background-repeat:no-repeat;background-position:center;';

		return '<span class="flag-icon-background flag-icon-' . esc_attr( $code ) . '" style="' . esc_attr( $style ) . '"></span>';
	}

	/**
	 * Get flag image URL, applying ecf_flag_url filter.
	 *
	 * Use the filter to supply custom URLs for codes not in the plugin (e.g. international).
	 *
	 * @param string $code   Flag code (lowercase, e.g. 'us', 'international').
	 * @param bool   $square Whether square aspect was requested.
	 * @return string URL or empty string if invalid/unavailable.
	 */
	private static function get_flag_url( $code, $square ) {
		$code_upper = strtoupper( $code );
		$code_lower = strtolower( $code );
		$default    = '';

		if ( $code_lower === 'international' ) {
			// No plugin asset; theme must filter in URL.
		} elseif ( self::is_valid_code( $code_upper ) ) {
			$subdir   = $square ? '1x1' : '4x3';
			$filename = $code_lower . '.svg';
			$default  = ECF_PLUGIN_URL . 'assets/flags/' . $subdir . '/' . $filename;
		}

		/**
		 * Filter the flag image URL.
		 *
		 * Use to supply custom URLs for codes not in the plugin (e.g. international).
		 *
		 * @param string $url    Default URL (plugin asset or empty for custom codes).
		 * @param string $code   Flag code (lowercase, e.g. 'us', 'international').
		 * @param bool   $square Whether square aspect was requested.
		 */
		return apply_filters( 'ecf_flag_url', $default, $code_lower, $square );
	}

	/**
	 * Check if a country code is valid (exists in shipped flags).
	 *
	 * @param string $code Uppercase ISO code.
	 * @return bool
	 */
	private static function is_valid_code( $code ) {
		if ( self::$valid_codes === null ) {
			$path = ECF_PLUGIN_DIR . 'assets/valid-codes.json';
			if ( ! is_readable( $path ) ) {
				self::$valid_codes = array();
				return false;
			}
			$json = file_get_contents( $path );
			if ( $json === false ) {
				self::$valid_codes = array();
				return false;
			}
			$decoded = json_decode( $json, true );
			self::$valid_codes = is_array( $decoded ) ? array_map( 'strtoupper', $decoded ) : array();
		}
		return in_array( $code, self::$valid_codes, true );
	}

	/**
	 * Sanitize size value for CSS (e.g. 24, 1em, 2rem).
	 *
	 * @param string $size Raw size attribute.
	 * @return string Safe CSS dimension.
	 */
	private static function sanitize_size( $size ) {
		$size = trim( (string) $size );
		if ( $size === '' ) {
			return '1em';
		}
		if ( preg_match( '/^\d+(\.\d+)?(px|em|rem|%)?$/i', $size ) ) {
			return $size . ( preg_match( '/\d$/', $size ) ? 'px' : '' );
		}
		return '1em';
	}
}
