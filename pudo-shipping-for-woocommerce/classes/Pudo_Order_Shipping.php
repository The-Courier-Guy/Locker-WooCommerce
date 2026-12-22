<?php
/**
 * Works out which shipping method an order was placed with.
 *
 * Copyright: © 2026 The Courier Guy
 *
 * @package pudo-shipping-for-woocommerce
 */

/**
 * Pudo_Order_Shipping
 */
final class Pudo_Order_Shipping {
	/**
	 * Whether an order's shipping lines show that another method ships it, not TCG Locker.
	 *
	 * TCG Locker's session values are refreshed every time rates are calculated, including while
	 * the shopper has another plugin's rate selected (on the classic checkout The Courier Guy's
	 * D2LS-ECO left "pickup_dropoff::1:the_courier_guy:2:D2LS-ECO" in the session). The order's
	 * shipping lines say who really ships it: TCG Locker's lines have the method id "pickup_dropoff".
	 *
	 * @param string[] $method_ids Method ids of the order's shipping lines.
	 *
	 * @return bool True when the order has shipping lines and none of them is TCG Locker's.
	 */
	public static function is_shipped_by_another_method( array $method_ids ): bool {
		$method_ids = array_filter(
			array_map(
				static function ( $method_id ) {
					return strtolower( trim( (string) $method_id ) );
				},
				$method_ids
			),
			static function ( $method_id ) {
				return '' !== $method_id;
			}
		);

		if ( empty( $method_ids ) ) {
			return false;
		}

		foreach ( $method_ids as $method_id ) {
			if ( str_starts_with( $method_id, 'pickup_dropoff' ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Method ids of an order's shipping lines.
	 *
	 * @param WC_Order $order The order.
	 *
	 * @return string[]
	 */
	public static function method_ids( $order ): array {
		$method_ids = array();
		foreach ( $order->get_items( 'shipping' ) as $shipping_item ) {
			$method_ids[] = (string) $shipping_item->get_method_id();
		}

		return $method_ids;
	}
}
