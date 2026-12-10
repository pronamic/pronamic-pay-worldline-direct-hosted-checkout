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
	case Visa = 1;

	case AmericanExpress = 2;

	case Mastercard = 3;

	case Maestro = 117;

	case Swish = 350;

	case Ideal = 809;

	case Bancontact = 3012;

	case Blik = 3204;

	case Alipay = 5405;

	case Eps = 5406;

	case Twint = 5407;

	case PayByBank = 5408;

	/**
	 * Get the Worldline payment product for a Pronamic Pay payment method.
	 *
	 * @param string $payment_method Pronamic Pay payment method.
	 * @return self|null Payment product, or `null` if there is no specific product to restrict the checkout to.
	 */
	public static function from_payment_method( string $payment_method ): ?self {
		return match ( $payment_method ) {
			PaymentMethods::ALIPAY           => self::Alipay,
			PaymentMethods::AMERICAN_EXPRESS => self::AmericanExpress,
			PaymentMethods::BANCONTACT       => self::Bancontact,
			PaymentMethods::BLIK             => self::Blik,
			PaymentMethods::EPS              => self::Eps,
			PaymentMethods::IDEAL            => self::Ideal,
			PaymentMethods::MAESTRO          => self::Maestro,
			PaymentMethods::MASTERCARD       => self::Mastercard,
			PaymentMethods::PAY_BY_BANK      => self::PayByBank,
			PaymentMethods::SWISH            => self::Swish,
			PaymentMethods::TWINT            => self::Twint,
			PaymentMethods::VISA             => self::Visa,
			default                          => null,
		};
	}
}
