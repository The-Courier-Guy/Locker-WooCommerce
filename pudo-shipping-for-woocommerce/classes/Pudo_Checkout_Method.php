<?php
/**
 * Reads the shipping method the classic checkout posts.
 *
 * Copyright: © 2026 The Courier Guy
 *
 * @package pudo-shipping-for-woocommerce
 */

/**
 * Pudo_Checkout_Method
 */
final class Pudo_Checkout_Method {
	/**
	 * Reduces a posted TCG Locker rate id to the delivery type the rates are priced from.
	 *
	 * The classic checkout posts the rate id WooCommerce rendered, such as
	 * "pickup_dropoff:L2LS - ECO:1:L2L" or "pickup_dropoff::1:l2l-pudo". The rate is priced only
	 * when the posted method is the bare type ("l2l-pudo"); any other value built a new rate id
	 * around the old one ("pickup_dropoff::1:pickup_dropoff::1:l2l-pudo") at R0.
	 *
	 * Door to Door ids ("pickup_dropoff:ECO:2:D2D:<box>") and anything that is not a TCG Locker
	 * rate id are returned unchanged.
	 *
	 * @param string $method The posted shipping method.
	 *
	 * @return string
	 */
	public static function normalise_posted( string $method ): string {
		$trimmed = trim( $method );
		if ( ! str_starts_with( strtolower( $trimmed ), 'pickup_dropoff:' ) ) {
			return $method;
		}

		$parts = explode( ':', $trimmed );
		$last  = strtolower( (string) end( $parts ) );

		if ( in_array( $last, array( 'l2l-pudo', 'l2d-pudo', 'd2l-pudo' ), true ) ) {
			return $last;
		}

		if ( in_array( $last, array( 'l2l', 'l2d', 'd2l' ), true ) ) {
			return $last . '-pudo';
		}

		return $method;
	}
}
