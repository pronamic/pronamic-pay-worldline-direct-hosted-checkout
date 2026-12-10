<?php
/**
 * Payment product
 *
 * @author    Pronamic <info@pronamic.eu>
 * @copyright 2005-2026 Pronamic
 * @license   GPL-3.0-or-later
 * @package   Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout
 */

namespace Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout;

use Pronamic\WordPress\Pay\Core\PaymentMethods;

/**
 * Worldline payment product enum.
 *
 * @link https://docs.direct.worldline-solutions.com/en/payment-methods-and-features/payment-methods/
 */
enum PaymentProduct: int {
	case Ideal = 809;

	case Bancontact = 3012;

	/**
	 * Get the Worldline payment product for a Pronamic Pay payment method.
	 *
	 * @param string $payment_method Pronamic Pay payment method.
	 * @return self|null Payment product, or `null` if there is no specific product to restrict the checkout to.
	 */
	public static function from_payment_method( string $payment_method ): ?self {
		return match ( $payment_method ) {
			PaymentMethods::BANCONTACT => self::Bancontact,
			PaymentMethods::IDEAL      => self::Ideal,
			default                    => null,
		};
	}
}
