<?php
/**
 * Payment response
 *
 * @author    Pronamic <info@pronamic.eu>
 * @copyright 2005-2026 Pronamic
 * @license   GPL-3.0-or-later
 * @package   Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout
 */

namespace Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout;

/**
 * Payment response class
 *
 * @link https://docs.direct.worldline-solutions.com/en/api-reference#tag/HostedCheckout/operation/GetHostedCheckoutApi
 * @link https://github.com/wl-online-payments-direct/sdk-php/blob/c69a6bbb531e3abd9c4d4494660926b1319d93ac/src/OnlinePayments/Sdk/Domain/CreatedPaymentOutput.php#L12
 */
final class PaymentResponse {
	/**
	 * Unique payment transaction identifier.
	 *
	 * @var null|string
	 */
	public ?string $id = null;

	/**
	 * Payment status.
	 *
	 * @var null|PaymentStatus
	 */
	public ?PaymentStatus $status = null;

	/**
	 * From array.
	 *
	 * @param array<string, mixed> $data Data.
	 * @return self
	 * @throws \UnexpectedValueException Throws exception when payment status is not a string.
	 */
	public static function from_array( array $data ): self {
		$response = new self();

		if ( \array_key_exists( 'id', $data ) ) {
			$response->id = $data['id'];
		}

		if ( \array_key_exists( 'status', $data ) ) {
			if ( ! \is_string( $data['status'] ) ) {
				throw new \UnexpectedValueException(
					\sprintf(
						'Expected payment status to be a string, got %s.',
						\get_debug_type( $data['status'] )
					)
				);
			}

			$response->status = PaymentStatus::tryFrom( $data['status'] );
		}

		return $response;
	}
}
