<?php
/**
 * The checkout options the classic checkout's shipping rows are drawn from.
 *
 * Copyright: © 2026 The Courier Guy
 *
 * @package pudo-shipping-for-woocommerce
 */

/**
 * Pudo_Checkout_Options
 */
final class Pudo_Checkout_Options {
	/**
	 * Sets one value in the JSON-encoded checkout options and returns the new JSON.
	 *
	 * The options are decoded as an array. Decoding them as an object and then writing to
	 * them as an array was a fatal error ("Cannot use object of type stdClass as array"),
	 * raised on the classic checkout as soon as a locker was chosen for Locker to Locker.
	 *
	 * @param string|null $options_json The options as JSON; empty or invalid JSON starts from no options.
	 * @param string      $key          The option to set, e.g. "L2LPrice".
	 * @param mixed       $value        Its value.
	 *
	 * @return string
	 */
	public static function with_value( $options_json, string $key, $value ): string {
		$options = json_decode( (string) $options_json, true );
		if ( ! is_array( $options ) ) {
			$options = array();
		}

		$options[ $key ] = $value;

		// phpcs:ignore WordPress.WP.AlternativeFunctions.json_encode_json_encode -- also used without WordPress, by the unit tests.
		return (string) json_encode( $options );
	}
}
