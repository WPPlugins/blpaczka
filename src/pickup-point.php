<?php
/**
 * Pickup point (PUDO) rules shared by the classic and block checkout.
 *
 * Kept free of top-level side effects (no hooks, no ABSPATH exit) so it can be loaded by unit tests.
 * Hooks are registered in blpaczka.php.
 */

const BLPACZKA_PUDO_COURIERS = [
	'paczkomaty',
	'paczkomaty_eco',
	'paczkomaty_allegro_smart',
	'dhl',
	'dpd',
	'poczta',
	'poczta_ecommerce_envelope',
	'orlen',
	'inpost_international',
];

const BLPACZKA_PUDO_REQUIRED = [
	'paczkomaty',
	'paczkomaty_eco',
	'paczkomaty_allegro_smart',
	'orlen',
	'inpost_international',
];

/**
 * Whether a shipping method instance requires a pickup point.
 * Couriers from BLPACZKA_PUDO_REQUIRED always do, regardless of the saved option
 * (instances saved before the courier was added to the list have the option set to 'no').
 *
 * @param array|false|null $settings Instance settings (woocommerce_<method>_<id>_settings).
 */
function BLPACZKA_instance_requires_point( $settings ): bool {
	if ( ! is_array( $settings ) ) {
		return false;
	}

	$courier = $settings['blpaczka_settings_courier'] ?? '';
	if ( in_array( $courier, BLPACZKA_PUDO_REQUIRED, true ) ) {
		return true;
	}

	return ( $settings['blpaczka_require_pickup_point'] ?? '' ) === 'yes';
}

/**
 * Context a pickup point was chosen for: rate (method:instance), country and postcode, normalized the same way
 * on both sides so the client-sent and the order-derived values compare equal.
 */
function BLPACZKA_pickup_context( $rate_id, $country, $postcode ): string {
	$rate_parts = array_slice( explode( ':', trim( (string) $rate_id ) ), 0, 2 );
	$country    = strtoupper( trim( (string) $country ) );
	$postcode   = preg_replace( '/[^A-Z0-9]/', '', strtoupper( (string) $postcode ) );

	return implode( ':', $rate_parts ) . '|' . ( '' !== $country ? $country : 'PL' ) . '|' . $postcode;
}

/**
 * Whether the context sent by the checkout script (raw "rate|country|postcode") matches the order.
 * A missing context is accepted on purpose: a browser can still run a cached older script that does not send it,
 * and rejecting it would block those orders. The check protects the regular checkout flow, not direct requests.
 */
function BLPACZKA_pickup_context_matches( $client_context, $rate_id, $country, $postcode ): bool {
	if ( ! is_string( $client_context ) || '' === $client_context ) {
		return true;
	}

	$parts = explode( '|', $client_context );
	if ( 3 !== count( $parts ) ) {
		return false;
	}

	return BLPACZKA_pickup_context( $parts[0], $parts[1], $parts[2] ) === BLPACZKA_pickup_context( $rate_id, $country, $postcode );
}

/** Classic checkout: rate chosen in the submitted form (the session is updated only after woocommerce_checkout_process). */
function BLPACZKA_classic_posted_rate_id(): string {
	if ( isset( $_POST['shipping_method'][0] ) && is_string( $_POST['shipping_method'][0] ) ) {
		return sanitize_text_field( wp_unslash( $_POST['shipping_method'][0] ) );
	}

	$chosen_methods = WC()->session->get( 'chosen_shipping_methods' );

	return empty( $chosen_methods[0] ) ? '' : (string) $chosen_methods[0];
}

/** Classic checkout: the point in the submitted form was chosen for the submitted rate and shipping address. */
function BLPACZKA_classic_point_context_matches(): bool {
	$prefix = empty( $_POST['ship_to_different_address'] ) ? 'billing_' : 'shipping_';

	return BLPACZKA_pickup_context_matches(
		isset( $_POST['blpaczka-point-context'] ) ? sanitize_text_field( wp_unslash( $_POST['blpaczka-point-context'] ) ) : '',
		BLPACZKA_classic_posted_rate_id(),
		isset( $_POST[ $prefix . 'country' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $prefix . 'country' ] ) ) : '',
		isset( $_POST[ $prefix . 'postcode' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $prefix . 'postcode' ] ) ) : ''
	);
}

/** Classic checkout: woocommerce_checkout_process. */
function BLPACZKA_validate_pickup_point() {
	$rate_id = BLPACZKA_classic_posted_rate_id();
	if ( '' === $rate_id || false === strpos( $rate_id, ':' ) ) {
		return;
	}

	list( $instance_name, $instance_id ) = explode( ':', $rate_id, 2 );

	$shipping_settings = get_option( BLPACZKA_get_options_by_instance( $instance_name, $instance_id ) );

	if ( BLPACZKA_instance_requires_point( $shipping_settings ) ) {
		if ( ! isset( $_POST['blpaczka_pickup_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['blpaczka_pickup_nonce'] ), 'blpaczka_pickup_action' ) ) {
			wc_add_notice( __( 'Error', 'blpaczka' ), 'error' );

			return;
		}

		if ( empty( $_POST['blpaczka-point'] ) ) {
			wc_add_notice( __( 'Proszę wybrać punkt odbioru.', 'blpaczka' ), 'error' );

			return;
		}
	}

	// Also for optional pickup points: a point chosen for another rate/address must not end up in the order.
	if ( ! empty( $_POST['blpaczka-point'] ) && ! BLPACZKA_classic_point_context_matches() ) {
		wc_add_notice( __( 'Wybrany punkt odbioru nie pasuje do aktualnej dostawy. Proszę wybrać punkt ponownie.', 'blpaczka' ), 'error' );
	}
}

/** Block checkout: woocommerce_store_api_checkout_update_order_from_request. */
function BLPACZKA_save_selected_point( \WC_Order $order, \WP_REST_Request $request ) {
	$orderId               = BLPACZKA_get_order_id( $order );
	$requires_pickup_point = false;

	foreach ( $order->get_shipping_methods() as $shipping_method ) {
		$settings = get_option(
			BLPACZKA_get_options_by_instance( $shipping_method->get_method_id(), $shipping_method->get_instance_id() )
		);

		if ( BLPACZKA_instance_requires_point( $settings ) ) {
			$requires_pickup_point = true;
			break;
		}
	}

	$body          = json_decode( $request->get_body(), true );
	$extension     = is_array( $body ) ? ( $body['extensions']['blpaczka'] ?? [] ) : [];
	$selectedPoint = is_array( $extension ) ? ( $extension['blpaczka-point'] ?? '' ) : '';
	$stale         = false;

	if ( ! empty( $selectedPoint ) && ! BLPACZKA_order_point_context_matches( $order, $extension['blpaczka-point-context'] ?? '' ) ) {
		$selectedPoint = '';
		$stale         = true;
	}

	if ( ! empty( $selectedPoint ) ) {
		$selectedPoint = sanitize_text_field( $selectedPoint );

		if ( BLPACZKA_is_HPOS() ) {
			$order->add_meta_data( 'blpaczka_selected_point', $selectedPoint );
			$order->save();
		} else {
			update_post_meta( $orderId, 'blpaczka_selected_point', $selectedPoint );
		}
	} elseif ( $stale || $requires_pickup_point ) {
		$message = $stale
			? 'Wybrany punkt odbioru nie pasuje do aktualnej dostawy. Proszę wybrać punkt ponownie.'
			: 'Proszę wybrać punkt odbioru.';

		throw new \WC_REST_Exception( 'woocommerce_rest_invalid_request', esc_html( $message ), 400 );
	}
}

/** Block checkout: the point was chosen for the rate and shipping address the order ended up with. */
function BLPACZKA_order_point_context_matches( \WC_Order $order, $client_context ): bool {
	$shipping_methods = array_values( $order->get_shipping_methods() );
	if ( '' === $client_context || ! is_string( $client_context ) || empty( $shipping_methods ) ) {
		return true;
	}

	// The script reads only the shipping address of the cart, so the order's shipping address is compared as is.
	$country  = $order->get_shipping_country();
	$postcode = $order->get_shipping_postcode();

	// The rate the store chose, as the script read it; rebuilt from the order line only when the session has none.
	$chosen_methods = function_exists( 'WC' ) && WC()->session ? WC()->session->get( 'chosen_shipping_methods' ) : null;
	$rate_id        = ! empty( $chosen_methods[0] )
		? (string) $chosen_methods[0]
		: $shipping_methods[0]->get_method_id() . ':' . $shipping_methods[0]->get_instance_id();

	return BLPACZKA_pickup_context_matches( $client_context, $rate_id, $country, $postcode );
}
