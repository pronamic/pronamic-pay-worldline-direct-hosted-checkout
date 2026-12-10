<?php
/**
 * Client
 *
 * @author    Pronamic <info@pronamic.eu>
 * @copyright 2005-2026 Pronamic
 * @license   GPL-3.0-or-later
 * @package   Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout
 */

namespace Pronamic\WordPress\Pay\Gateways\WorldlineDirectHostedCheckout;

use Pronamic\WordPress\Pay\Payments\Payment;

/**
 * Client class
 */
final class Client {
	/**
	 * Construct client.
	 *
	 * @param Config $config Config.
	 */
	public function __construct(
		/**
		 * Config.
		 */
		private readonly Config $config
	) {
	}

	/**
	 * Create string to hash.
	 *
	 * @link https://docs.direct.worldline-solutions.com/en/integration/api-developer-guide/authentication#createstringtohash
	 * @link https://github.com/wl-online-payments-direct/sdk-php/blob/7.0.0/lib/OnlinePayments/Sdk/Authentication/V1HmacAuthenticator.php#L60-L102
	 * @param string                $http_method  HTTP method.
	 * @param string                $endpoint     Endpoint.
	 * @param array<string, string> $headers      Headers.
	 * @return string
	 */
	private function create_string_to_hash( string $http_method, string $endpoint, array $headers ): string {
		$lines = [];

		$lines[] = $http_method;
		$lines[] = $headers['Content-Type'] ?? '';
		$lines[] = $headers['Date'] ?? '';

		$lines[] = $endpoint;

		$value = '';

		foreach ( $lines as $line ) {
			$value .= $line . "\n";
		}

		return $value;
	}

	/**
	 * Send request.
	 *
	 * @param string $method   Request method.
	 * @param string $endpoint Endpoint.
	 * @param mixed  $data     Request data.
	 * @return mixed
	 * @throws \Exception If the request fails.
	 */
	private function request( string $method, string $endpoint, $data = null ) {
		$url = 'https://' . $this->config->api_host . $endpoint;

		$headers = [
			'Content-Type' => ( 'POST' === $method ) ? 'application/json; charset=utf-8' : '',
			'Date'         => \gmdate( \DATE_RFC1123 ),
		];

		$string_to_hash = $this->create_string_to_hash( $method, $endpoint, $headers );

		$hash = \base64_encode( \hash_hmac( 'sha256', $string_to_hash, $this->config->api_secret, true ) );

		$headers['Authorization'] = 'GCS v1HMAC:' . $this->config->api_key . ':' . $hash;

		$options = [
			'method'  => $method,
			'headers' => $headers,
		];

		if ( null !== $data ) {
			$body = \wp_json_encode( $data );

			if ( false === $body ) {
				throw new \Exception( 'Could not encode JSON data.' );
			}

			$options['body'] = $body;
		}

		$response = \wp_remote_request( $url, $options );

		if ( \is_wp_error( $response ) ) {
			throw new \Exception( \sprintf( 'Error: %s', \esc_html( $response->get_error_message() ) ) );
		}

		$response_code = (int) \wp_remote_retrieve_response_code( $response );
		$response_body = \wp_remote_retrieve_body( $response );

		$response_data = \json_decode( $response_body, true );

		if ( $response_code < 200 || $response_code >= 300 ) {
			throw new \Exception(
				\esc_html(
					\sprintf(
						'Worldline error (HTTP %d): %s',
						$response_code,
						$this->get_error_message( $response_data ) ?? $response_body
					)
				)
			);
		}

		return $response_data;
	}

	/**
	 * Get error message from a Worldline error response.
	 *
	 * @link https://docs.direct.worldline-solutions.com/en/api-reference#section/Responses
	 * @param mixed $data Response data.
	 * @return string|null
	 */
	private function get_error_message( $data ): ?string {
		if ( ! \is_array( $data ) || ! \array_key_exists( 'errors', $data ) || ! \is_array( $data['errors'] ) ) {
			return null;
		}

		$messages = [];

		foreach ( $data['errors'] as $error ) {
			if ( ! \is_array( $error ) ) {
				continue;
			}

			$parts = \array_filter(
				[
					$error['id'] ?? null,
					$error['propertyName'] ?? null,
					$error['message'] ?? null,
				],
				static fn( $value ) => \is_string( $value ) && '' !== $value
			);

			if ( ! empty( $parts ) ) {
				$messages[] = \implode( ' – ', $parts );
			}
		}

		if ( empty( $messages ) ) {
			return null;
		}

		$message = \implode( '; ', $messages );

		if ( isset( $data['errorId'] ) && \is_string( $data['errorId'] ) ) {
			$message .= \sprintf( ' (error ID: %s)', $data['errorId'] );
		}

		return $message;
	}

	/**
	 * Replace merge tags.
	 *
	 * @param string  $text    Text with merge tags.
	 * @param Payment $payment Payment.
	 * @return string
	 */
	private function replace_merge_tags( string $text, Payment $payment ): string {
		$replacements = [
			'{payment_id}' => (string) $payment->get_id(),
			'{order_id}'   => (string) $payment->get_order_id(),
		];

		return \strtr( $text, $replacements );
	}

	/**
	 * Get webhook URL.
	 *
	 * @param Payment $payment Payment.
	 * @return string
	 */
	private function get_webhook_url( Payment $payment ): string {
		$path = \strtr(
			'<namespace>/webhook/<payment_id>',
			[
				'<namespace>'  => Integration::REST_ROUTE_NAMESPACE,
				'<payment_id>' => $payment->get_id(),
			]
		);

		return \rest_url( $path );
	}

	/**
	 * Create hosted checkout.
	 *
	 * @param Payment $payment Payment.
	 * @return CreateHostedCheckoutResponse
	 * @throws \Exception If the request fails.
	 */
	public function create_hosted_checkout( Payment $payment ): CreateHostedCheckoutResponse {
		$endpoint = \strtr(
			'/v2/{merchantId}/hostedcheckouts',
			[
				'{merchantId}' => $this->config->merchant_id,
			]
		);

		$hosted_checkout_specific_input = [
			'returnUrl' => $payment->get_return_url(),
		];

		$payment_product = PaymentProduct::from_payment_method( (string) $payment->get_payment_method() );

		if ( null !== $payment_product ) {
			$hosted_checkout_specific_input['paymentProductFilters'] = [
				'restrictTo' => [
					'products' => [ $payment_product->value ],
				],
			];
		}

		if ( null !== $this->config->variant ) {
			$hosted_checkout_specific_input['variant'] = $this->config->variant;
		}

		/**
		 * Filters the locale of the Worldline hosted checkout page.
		 *
		 * Defaults to the site locale, which multilingual plugins such as Polylang and WPML
		 * set to the active language, so the payment page matches the language of the site.
		 *
		 * @link https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/issues/11
		 * @param string  $locale  Locale, empty string to let Worldline decide.
		 * @param Payment $payment Payment.
		 * @return string Filtered locale.
		 */
		$locale = (string) \apply_filters( 'pronamic_pay_worldline_direct_hosted_checkout_locale', \get_locale(), $payment );

		if ( '' !== $locale ) {
			$hosted_checkout_specific_input['locale'] = $locale;
		}

		$merchant_reference = $this->config->merchant_reference ?? '{payment_id}';
		$descriptor         = $this->config->descriptor ?? 'Order {payment_id}';

		$merchant_reference = $this->replace_merge_tags( $merchant_reference, $payment );
		$descriptor         = $this->replace_merge_tags( $descriptor, $payment );

		/**
		 * Filters the merchant reference.
		 *
		 * @param string  $merchant_reference Merchant reference.
		 * @param Payment $payment            Payment.
		 * @return string Filtered merchant reference.
		 */
		$merchant_reference = (string) \apply_filters( 'pronamic_pay_worldline_direct_hosted_checkout_merchant_reference', $merchant_reference, $payment );

		/**
		 * Filters the descriptor.
		 *
		 * @param string  $descriptor Descriptor.
		 * @param Payment $payment    Payment.
		 * @return string Filtered descriptor.
		 */
		$descriptor = (string) \apply_filters( 'pronamic_pay_worldline_direct_hosted_checkout_descriptor', $descriptor, $payment );

		$order = [
			'amountOfMoney' => [
				'amount'       => $payment->get_total_amount()->get_minor_units(),
				'currencyCode' => $payment->get_total_amount()->get_currency()->get_alphabetic_code(),
			],
			'references'    => [
				'merchantReference' => $merchant_reference,
				'descriptor'        => $descriptor,
			],
		];

		$customer_data = $this->get_customer_data( $payment );

		if ( ! empty( $customer_data ) ) {
			$order['customer'] = $customer_data;
		}

		$data = [
			'cardPaymentMethodSpecificInput' => [
				'authorizationMode' => 'SALE',
			],
			'hostedCheckoutSpecificInput'    => $hosted_checkout_specific_input,
			'order'                          => $order,
			'feedbacks'                      => [
				'webhooksUrls' => [
					$this->get_webhook_url( $payment ),
				],
			],
		];

		if ( \in_array( $payment_product, [ PaymentProduct::Blik, PaymentProduct::Twint ], true ) ) {
			$data['redirectPaymentMethodSpecificInput'] = [
				'requiresApproval' => false,
			];
		}

		$response_data = $this->request( 'POST', $endpoint, $data );

		if ( ! \is_array( $response_data ) ) {
			throw new \Exception( 'Could not create hosted checkout.' );
		}

		return CreateHostedCheckoutResponse::from_array( $response_data );
	}

	/**
	 * Get customer data for order.
	 *
	 * Builds customer data object from payment information according to Worldline API spec.
	 *
	 * @link https://docs.direct.worldline-solutions.com/en/api-reference#tag/HostedCheckout/operation/CreateHostedCheckout
	 * @param Payment $payment Payment.
	 * @return array<string, mixed>
	 */
	private function get_customer_data( Payment $payment ): array {
		$customer_data = [];

		$customer        = $payment->customer;
		$billing_address = $payment->billing_address;

		if ( null !== $customer ) {
			$name = $customer->get_name();

			if ( null !== $name ) {
				$personal_name_data = [
					'firstName' => $name->get_first_name(),
					'surname'   => $name->get_last_name(),
				];

				$personal_name = \array_filter(
					$personal_name_data,
					static fn( $value ) => null !== $value && '' !== $value
				);

				if ( ! empty( $personal_name ) ) {
					$customer_data['personalInformation'] = [
						'name' => $personal_name,
					];
				}
			}

			$email = $customer->get_email();

			if ( null !== $email && '' !== $email ) {
				$customer_data['contactDetails'] = [
					'emailAddress' => $email,
				];
			}

			$locale = $customer->get_locale();

			if ( null !== $locale && '' !== $locale ) {
				$customer_data['locale'] = $locale;
			}

			$ip_address = $customer->get_ip_address();

			if ( null !== $ip_address && '' !== $ip_address ) {
				$customer_data['device'] = [
					'ipAddress' => $ip_address,
				];
			}
		}

		if ( null !== $billing_address ) {
			$address_data = [
				'street'      => $billing_address->get_street_name(),
				'houseNumber' => $billing_address->get_house_number(),
				'city'        => $billing_address->get_city(),
				'zip'         => $billing_address->get_postal_code(),
				'countryCode' => $billing_address->get_country_code(),
			];

			$address = \array_filter(
				$address_data,
				static fn( $value ) => null !== $value && '' !== $value
			);

			if ( \array_key_exists( 'houseNumber', $address ) ) {
				$address['houseNumber'] = (string) $address['houseNumber'];
			}

			if ( ! empty( $address ) ) {
				$customer_data['billingAddress'] = $address;
			}
		}

		return $customer_data;
	}

	/**
	 * Get hosted checkout status.
	 *
	 * @param string $hosted_checkout_id Hosted checkout ID.
	 * @return GetHostedCheckoutResponse
	 * @throws \Exception If the request fails.
	 */
	public function get_hosted_checkout_status( string $hosted_checkout_id ): GetHostedCheckoutResponse {
		$endpoint = \strtr(
			'/v2/{merchantId}/hostedcheckouts/{hostedCheckoutId}',
			[
				'{merchantId}'       => $this->config->merchant_id,
				'{hostedCheckoutId}' => $hosted_checkout_id,
			]
		);

		$response_data = $this->request( 'GET', $endpoint );

		if ( ! \is_array( $response_data ) ) {
			throw new \Exception( 'Could not get hosted checkout.' );
		}

		return GetHostedCheckoutResponse::from_array( $response_data );
	}
}
