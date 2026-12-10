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
	 * Alipay payment product ID.
	 */
	public const ALIPAY = 5405;

	/**
	 * American Express payment product ID.
	 */
	public const AMERICAN_EXPRESS = 2;

	/**
	 * Bancontact payment product ID.
	 */
	public const BANCONTACT = 3012;

	/**
	 * BLIK payment product ID.
	 */
	public const BLIK = 3204;

	/**
	 * EPS payment product ID.
	 */
	public const EPS = 5406;

	/**
	 * Payment product ID for iDEAL.
	 */
	public const IDEAL = 809;

	/**
	 * Maestro payment product ID.
	 */
	public const MAESTRO = 117;

	/**
	 * Mastercard payment product ID.
	 */
	public const MASTERCARD = 3;

	/**
	 * Bank Transfer by Worldline payment product ID.
	 */
	public const PAY_BY_BANK = 5408;

	/**
	 * Swish payment product ID.
	 */
	public const SWISH = 350;

	/**
	 * TWINT payment product ID.
	 */
	public const TWINT = 5407;

	/**
	 * Visa payment product ID.
	 */
	public const VISA = 1;

	/**
	 * Transform a Pronamic Pay payment method to Worldline payment products.
	 *
	 * @param string $payment_method Pronamic Pay payment method.
	 * @return list<int>
	 * @throws \InvalidArgumentException If the payment method is not supported.
	 */
	public static function transform( string $payment_method ): array {
		return match ( $payment_method ) {
			CorePaymentMethods::ALIPAY           => [ self::ALIPAY ],
			CorePaymentMethods::AMERICAN_EXPRESS => [ self::AMERICAN_EXPRESS ],
			CorePaymentMethods::BANCONTACT      => [ self::BANCONTACT ],
			CorePaymentMethods::BLIK            => [ self::BLIK ],
			CorePaymentMethods::EPS             => [ self::EPS ],
			CorePaymentMethods::IDEAL           => [ self::IDEAL ],
			CorePaymentMethods::MAESTRO         => [ self::MAESTRO ],
			CorePaymentMethods::MASTERCARD      => [ self::MASTERCARD ],
			CorePaymentMethods::PAY_BY_BANK     => [ self::PAY_BY_BANK ],
			CorePaymentMethods::SWISH           => [ self::SWISH ],
			CorePaymentMethods::TWINT           => [ self::TWINT ],
			CorePaymentMethods::VISA            => [ self::VISA ],
			default                             => throw new \InvalidArgumentException(
				\sprintf( 'Unsupported payment method: %s', \esc_html( $payment_method ) )
			),
		};
	}
}
