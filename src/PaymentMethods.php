<?php
/**
 * Payment methods
 *
 * @author    Pronamic <info@pronamic.eu>
 * @copyright 2005-2026 Pronamic
 * @license   GPL-3.0-or-later
 * @package   Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout
 */

namespace Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout;

use Pronamic\WordPress\Pay\Core\PaymentMethods as CorePaymentMethods;

/**
 * Worldline payment products.
 */
final class PaymentMethods {
	/**
	 * Bancontact payment product ID.
	 */
	public const BANCONTACT = 3012;

	/**
	 * Payment product ID for iDEAL.
	 */
	public const IDEAL = 809;

	/**
	 * Transform a Pronamic Pay payment method to Worldline payment products.
	 *
	 * @param string $payment_method Pronamic Pay payment method.
	 * @return list<int>
	 * @throws \InvalidArgumentException If the payment method is not supported.
	 */
	public static function transform( string $payment_method ): array {
		return match ( $payment_method ) {
			CorePaymentMethods::IDEAL      => [ self::IDEAL ],
			CorePaymentMethods::BANCONTACT => [ self::BANCONTACT ],
			default                        => throw new \InvalidArgumentException(
				\sprintf( 'Unsupported payment method: %s', \esc_html( $payment_method ) )
			),
		};
	}
}
