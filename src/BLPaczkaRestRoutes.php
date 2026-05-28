<?php
/**
 * @package BLPaczka
 * @version 1.2.2
 */


if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

add_action('rest_api_init', function () {
    register_rest_route('blpaczka', '/check-instance-pudo-map', [
        'methods' => 'GET',
        'callback' => 'BLPACZKA_check_instance_pudo_map_rest_route',
        'permission_callback' => function () {
            return true;
        },
    ]);

	register_rest_route('blpaczka', '/download-waybill/(?P<id>\d+)', [
		'methods' => 'GET',
		'callback' => 'BLPACZKA_api_download_waybill',
		'permission_callback' => function () {
			return current_user_can('manage_woocommerce');
		},
	]);
});

function BLPACZKA_check_instance_pudo_map_rest_route(WP_REST_Request $request)
{
    $instanceId = $request->get_param('instanceId');
    $instanceName = $request->get_param('instanceName');
    return new WP_REST_Response(BLPACZKA_check_instance_pudo_map($instanceId, $instanceName), '200');
}


function BLPACZKA_check_instance_pudo_map($instanceId, $instanceName=NULL)
{
    $option_key = BLPACZKA_get_options_by_instance($instanceName, $instanceId);
    $shipping_settings = get_option($option_key) ?: [];
    
    $courierName = $shipping_settings['blpaczka_settings_courier'] ?? '';
    $isPudo = in_array($courierName, BLPACZKA_PUDO_COURIERS);


    $show_pudo = in_array($courierName, BLPACZKA_PUDO_REQUIRED) ?
    true : 
    (isset($shipping_settings['blpaczka_require_pickup_point']) && $shipping_settings['blpaczka_require_pickup_point']  === 'yes');

    if ($isPudo) {
        return [
            'courier' => str_replace(
                ['paczkomaty', 'paczkomaty_eco'],
                ['inpost', 'inpost'],
                $courierName),
            'show_pudo'=> $show_pudo
        ];
    } else {
        return false;
    }
}
