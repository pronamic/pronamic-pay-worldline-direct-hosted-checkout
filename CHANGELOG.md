# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.8.0] - 2026-12-23

### Changed

- Raised the minimum required PHP version to 8.3, which is required by `wp-pay/core` since version 4.36.
- Updated the PayPal and Triodos Bank logos to their new branding.
- The plugin package is considerably smaller, because the Triodos Bank card background no longer contains a 2.2 MB image.

### Composer

- Changed `php` from `>=8.2` to `>=8.3`.
- Changed `wp-pay/core` from `^4.34` to `^4.37`.
- Changed `pronamic/wp-pay-logos` from `v2.3.2` to `v2.3.4`.
	Release notes: https://github.com/pronamic/wp-pay-logos/releases/tag/v2.3.4

Full set of changes: [`1.7.0...1.8.0`][1.8.0]

[1.8.0]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.7.0...v1.8.0

## [1.7.0] - 2026-12-10

### Added

- Add Alipay, American Express, BLIK, EPS, Maestro, Mastercard, Pay by Bank, Swish, TWINT, and Visa payment methods.
- Add the `pronamic_pay_worldline_direct_hosted_checkout_locale` filter to control the language of the Worldline hosted checkout page.

### Changed

- The language of the Worldline hosted checkout page now follows the site locale (for example the active Polylang or WPML language) instead of the browser language of the visitor ([#11](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/issues/11)).
- Worldline API errors are now shown as readable messages (error ID, property and message) instead of the raw JSON response.
- The API Secret setting is now a password field.
- The plugin package no longer contains the Worldline OpenAPI specification (`docs/`) and other development files.

### Fixed

- Activate the Bancontact payment method in the gateway so it can be selected for checkout.
- Restrict hosted checkout to the selected payment method.
- Fixed status updates failing on the Worldline payment statuses `PENDING_PAYMENT`, `PENDING_COMPLETION` and `REVERSED`; unknown statuses no longer cause an error.
- A reversed payment (chargeback) no longer resets the payment status to open.
- The webhook log and webhook status are now shown in the gateway configuration.
- The transaction ID is no longer cleared when the hosted checkout has no payment yet.
- Fixed the plugin description, which referred to the Worldline Open Banking Platform and iDEAL 2.0.

### Composer

- Removed `pronamic/pronamic-cli`: the build now runs as plain Composer scripts (`composer build`, `composer make-pot`), with `.distignore` replacing `.pronamic-build-ignore`.

Full set of changes: [`1.6.2...1.7.0`][1.7.0]

[1.7.0]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.6.2...v1.7.0

## [1.6.2] - 2026-12-01

### Fixed

- Fixed the "Translation loading for the domain was triggered too early" notice: the Worldline website URL of the integration is no longer translated in the constructor, which could run before the `init` action.

Full set of changes: [`1.6.1...1.6.2`][1.6.2]

[1.6.2]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.6.1...v1.6.2

## [1.6.1] - 2026-11-02

### Composer

- Changed `automattic/jetpack-autoloader` from `^2.0 || ^3.0 || ^4.0 || ^5.0` to `^2.0 || ^3.0 || ^4.0 || ^5.0 || ^6.0` to allow Jetpack Autoloader 6.x. Jetpack Autoloader 6.0.0 only raises its minimum PHP version to 7.4. The lock file keeps `v5.0.22`. Release notes: https://github.com/Automattic/jetpack-autoloader/blob/v6.0.0/CHANGELOG.md

Full set of changes: [`1.6.0...1.6.1`][1.6.1]

[1.6.1]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.6.0...v1.6.1

## [1.6.0] - 2026-08-11

### Changed

- Set hosted checkout authorization mode to `SALE` to ensure immediate payment capture. ([#22](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/pull/22))

### Composer

- Changed `wp-pay/core` from `v4.32.0` to `v4.34.0`.
	- `v4.33.0`: Added `pronamic_pay_register_payment_methods` action; moved default payment method registration to plugin space; removed temporary iDEAL rebranding override. Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.33.0
	- `v4.34.0`: Allow `woocommerce/action-scheduler ^4.0`; sync refunded amount currency with total amount when refunded amount is zero. Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.34.0

Full set of changes: [`1.5.0...1.6.0`][1.6.0]

[1.6.0]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.5.0...v1.6.0

## [1.5.0] - 2026-07-02

### Fixed

- Fix webhook initialisation. ([#17](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/commit/511d892a874a4283da79646a46d36524c8d9523d))
- Fix status updates using payment status instead of status category. ([#16](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/commit/1415900cb80e67ae07620525fc01b65cbb34c0da))

### Changes

- Updated API documentation. ([5f2c60e](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/commit/5f2c60e70983918a63b188e313b3d7c1551f506d))

Full set of changes: [`1.4.0...1.5.0`][1.5.0]

[1.5.0]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.4.0...v1.5.0

## [1.4.0] - 2026-05-13

### Added

- Added WordPress filters `pronamic_pay_worldline_direct_hosted_checkout_merchant_reference` and `pronamic_pay_worldline_direct_hosted_checkout_descriptor` to allow customization of the merchant reference and descriptor via code.

Full set of changes: [`1.3.0...1.4.0`][1.4.0]

[1.4.0]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.3.0...v1.4.0

## [1.3.0] - 2026-03-23

### Added

- Added locale to `hostedCheckoutSpecificInput` to control the language of the Worldline-hosted payment page.
- Added configurable reference fields (`merchantReference`, `descriptor`, `invoiceNumber`) with merge tag support, allowing dynamic values from payment data.

Full set of changes: [`1.2.0...1.3.0`][1.3.0]

[1.3.0]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.2.0...v1.3.0

## [1.2.0] - 2026-01-30

### Commits

- Added customer data to Worldline hosted checkout requests (#8) ([7a2ed01](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/commit/7a2ed018ad1d7e9e533fb1b918f05ce284911d53))
- Fixed incorrect order field names in hosted checkout request ([e4e041c](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/commit/e4e041ce4fe1f94c6581ece085c031a5bdc91ad0))
- Added Worldline Direct API OpenAPI spec and docs ([d2c4642](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/commit/d2c464242069ce5706fc9d8b74c93a474012288d))

### Composer

- Changed `wp-pay/core` from `v4.30.0` to `v4.31.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.31.0

Full set of changes: [`1.1.0...1.2.0`][1.2.0]

[1.2.0]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.1.0...v1.2.0

## [1.1.0] - 2026-01-27

### Commits

- Updated required PHP to version `8.2`. ([45df8bb](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/commit/45df8bbf43d0173b208ac121351bdda7139e7b61))
- Added support for variant field ([538a319](https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/commit/538a319863f3fe692c52996428108cb43a23320f))

### Composer

- Changed `php` from `>=8.1` to `>=8.2`.
- Changed `automattic/jetpack-autoloader` from `v5.0.12` to `v5.0.15`.
	Release notes: https://github.com/Automattic/jetpack-autoloader/releases/tag/v5.0.15
- Changed `wp-pay/core` from `v4.26.0` to `v4.30.0`.
	Release notes: https://github.com/pronamic/wp-pay-core/releases/tag/v4.30.0

Full set of changes: [`1.0.0...1.1.0`][1.1.0]

[1.1.0]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/compare/v1.0.0...v1.1.0

## [1.0.0] - 2024-03-26

- First relase.

[1.0.0]: https://github.com/pronamic/pronamic-pay-worldline-direct-hosted-checkout/releases/tag/v1.0.0
