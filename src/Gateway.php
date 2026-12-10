<?php
/**
 * Gateway
 *
 * @author    Pronamic <info@pronamic.eu>
 * @copyright 2005-2026 Pronamic
 * @license   GPL-3.0-or-later
 * @package   Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout
 */

namespace Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout;

use Pronamic\WordPress\Pay\Core\Gateway as PronamicGateway;
use Pronamic\WordPress\Pay\Core\ModeTrait;
use Pronamic\WordPress\Pay\Core\PaymentMethod;
use Pronamic\WordPress\Pay\Core\PaymentMethods;
use Pronamic\WordPress\Pay\Payments\Payment;
use Pronamic\WordPress\Pay\Payments\PaymentStatus as PronamicStatus;

/**
 * Gateway class
 */
final class Gateway extends PronamicGateway {
	use ModeTrait;

	/**
	 * Construct Worldline Direct Hosted Checkout gateway.
	 *
	 * @param Config $config Config.
	 */
	public function __construct(
		/**
		 * Config.
		 */
		protected Config $config
	) {
		parent::__construct();

		$this->set_method( self::METHOD_HTTP_REDIRECT );

		$this->supports = [
			'payment_status_request',
			'webhook',
			'webhook_log',
			'webhook_no_config',
		];

		$payment_methods = [
			PaymentMethods::ALIPAY,
			PaymentMethods::AMERICAN_EXPRESS,
			PaymentMethods::BANCONTACT,
			PaymentMethods::BLIK,
			PaymentMethods::EPS,
			PaymentMethods::IDEAL,
			PaymentMethods::MAESTRO,
			PaymentMethods::MASTERCARD,
			PaymentMethods::PAY_BY_BANK,
			PaymentMethods::SWISH,
			PaymentMethods::TWINT,
			PaymentMethods::VISA,
		];

		foreach ( $payment_methods as $payment_method_id ) {
			$payment_method = new PaymentMethod( $payment_method_id );
			$payment_method->set_status( 'active' );

			$this->register_payment_method( $payment_method );
		}
	}

	/**
	 * Start
	 *
	 * @see PronamicGateway::start()
	 *
	 * @param Payment $payment Payment.
	 * @throws \Exception If the request fails.
	 */
	public function start( Payment $payment ) {
		$client = new Client( $this->config );

		$response = $client->create_hosted_checkout( $payment );

		if ( null !== $response->return_mac ) {
			$payment->set_meta( 'worldline_return_mac', $response->return_mac );
		}

		if ( null !== $response->hosted_checkout_id ) {
			$payment->set_meta( 'worldline_hosted_checkout_id', $response->hosted_checkout_id );
		}

		if ( null === $response->redirect_url ) {
			throw new \Exception( 'Error: No redirectUrl in response.' );
		}

		$payment->set_action_url( $response->redirect_url );

		$payment->save();
	}

	/**
	 * Update status of the specified payment
	 *
	 * @param Payment $payment Payment.
	 * @return void
	 * @throws \Exception Throws an exception if the request fails.
	 */
	public function update_status( Payment $payment ) {
		$hosted_checkout_id = (string) $payment->get_meta( 'worldline_hosted_checkout_id' );

		if ( '' === $hosted_checkout_id ) {
			return;
		}

		$client = new Client( $this->config );

		$response = $client->get_hosted_checkout_status( $hosted_checkout_id );

		switch ( $response->status ) {
			case HostedCheckoutStatus::CancelledByConsumer:
				$payment->set_status( PronamicStatus::CANCELLED );

				break;
			case HostedCheckoutStatus::InProgress:
				$payment->set_status( PronamicStatus::OPEN );

				break;
			case HostedCheckoutStatus::PaymentCreated:
				// A reversed payment (chargeback) and unknown statuses leave the payment status untouched.
				switch ( $response->created_payment_output?->payment?->status ) {
					case PaymentStatus::Cancelled:
						$payment->set_status( PronamicStatus::CANCELLED );

						break;
					case PaymentStatus::Rejected:
					case PaymentStatus::RejectedCapture:
						$payment->set_status( PronamicStatus::FAILURE );

						break;
					case PaymentStatus::Captured:
						$payment->set_status( PronamicStatus::SUCCESS );

						break;
					case PaymentStatus::Refunded:
						$payment->set_status( PronamicStatus::REFUNDED );

						break;
					case PaymentStatus::AuthorizationRequested:
					case PaymentStatus::CaptureRequested:
					case PaymentStatus::Created:
					case PaymentStatus::PendingCapture:
					case PaymentStatus::PendingCompletion:
					case PaymentStatus::PendingPayment:
					case PaymentStatus::Redirected:
					case PaymentStatus::RefundRequested:
						$payment->set_status( PronamicStatus::OPEN );

						break;
				}

				break;
		}

		$transaction_id = $response->created_payment_output?->payment?->id;

		if ( null !== $transaction_id ) {
			$payment->set_transaction_id( $transaction_id );
		}

		$payment->save();
	}
}
