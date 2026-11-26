<?php

if (!defined('ABSPATH')) {
    exit;
}

function BLPACZKA_get_shipping_methods()
{
    return WC()->shipping->get_shipping_methods();
}

function BLPACZKA_integration_options($options)
{
    $shipping_methods = BLPACZKA_get_shipping_methods();


        $options['blpaczka'] = __('Base Courier', 'blpaczka');

    return $options;
}
add_filter('flexible_shipping_integration_options', 'BLPACZKA_integration_options');

function BLPACZKA_method_integration_col($col, $shipping_method)
{
    if (isset($shipping_method['method_integration']) && 'blpaczka' === $shipping_method['method_integration']) {
        $col = __('Base Courier Shipping Services', 'blpaczka');
    }

    return $col;
}
add_filter('flexible_shipping_method_integration_col', 'BLPACZKA_method_integration_col', 10, 2);