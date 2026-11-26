<?php

/**
 * @package BLPaczka
 * @version 1.2.2
 */

use BLPaczka\BLPaczkaWoocommerce\Exceptions\BLPaczkaApiException;
use BLPaczka\BLPaczkaWoocommerce\Facades\CouriersFacade;
use BLPaczka\BLPaczkaWoocommerce\Helpers\BLPaczkaShippingHelper;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

function BLPACZKA_filter_woocommerce_settings_tabs_array( $settings_tabs ) {
    $settings_tabs['blpaczka_settings'] = 'BLPaczka';

    return $settings_tabs;
}

function BLPACZKA_action_woocommerce_sections_blpaczka_settings() {
    global $current_section;

    $tab_id = 'blpaczka_settings';

    // Must contain more than one section to display the links
    // Make first element's key empty ('')
    $sections = [
            ''     => 'Ustawienia wysyłki',
            'auth' => 'Autoryzacja',
    ];

    echo '<ul class="nav nav-tabs">';

    $array_keys = array_keys( $sections );

    foreach ( $sections as $id => $label ) {
        echo '<li class="nav-item"><a class="nav-link' . esc_html( $current_section == $id ? ' active text-primary border-2' : ' text-black' ) . '" href="' . esc_html( admin_url( 'admin.php?page=wc-settings&tab=' . esc_html( $tab_id ) . '&section=' . esc_html( $id ) ) ) . '">' . esc_html( $label ) . '</a></li>';
    }

    echo '</ul>';
}

function BLPACZKA_get_custom_settings() {
    global $current_section;

    $settings = [];
    if ( $current_section == 'auth' ) {

        $settings = [
                [
                        'title' => 'Autoryzacja',
                        'type'  => 'title',
                        'id'    => 'custom_settings_1',
                ],
                [
                        'title' => 'Email',
                        'type'  => 'text',
                        'desc'  => sprintf( 'Wpisz tutaj swój login, na który założyłeś konto w <a target="_blank" href="%s">BLPaczka</a>', esc_url( BLPACZKA_API_URL ) ),
                        'id'    => 'blpaczka_auth_login',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Klucz API',
                        'type'  => 'text',
                        'desc'  => 'Wpisz klucz API z zakładki edycja konta',
                        'id'    => 'blpaczka_auth_key',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Tryb Sandbox',
                        'type'  => 'checkbox',
                        'desc'  => 'Tryb testowy kierujący na stronę: sandbox.blpaczka.com',
                        'id'    => 'blpaczka_sandbox_mode',
                        'css'   => 'min-width:300px;',
                ],
            // Section end
                [
                        'type' => 'sectionend',
                        'id'   => 'custom_settings_1',
                ],
        ];

    } else {
        $settings = [
            //kurier
            //typ
            //
                [
                        'title' => 'Domyślny nadawca 1',
                        'type'  => 'title',
                        'id'    => 'custom_settings_overview',
                ],
                [
                        'title' => 'Imię i nazwisko',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_name',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Nazwa firmy',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_company',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Adres email',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_email',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Ulica',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_street',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Nr domu',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_house_no',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Nr lokalu',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_locum_no',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Kod pocztowy',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_postal',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Miasto',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_city',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Nr telefonu',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_phone',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Nr konta do zwrotów pobrań',
                        'type'  => 'text',
                        'id'    => 'blpaczka_sender_account',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'type' => 'sectionend',
                        'id'   => 'custom_settings_overview',
                ],
                [
                        'title' => 'Domyślna paczka',
                        'type'  => 'title',
                        'id'    => 'custom_settings_overview',
                ],
                [
                        'title' => 'Waga paczki',
                        'type'  => 'text',
                        'id'    => 'blpaczka_package_weight',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Długość paczki',
                        'type'  => 'text',
                        'id'    => 'blpaczka_package_length',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Szerokość paczki',
                        'type'  => 'text',
                        'id'    => 'blpaczka_package_width',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Wysokość paczki',
                        'type'  => 'text',
                        'id'    => 'blpaczka_package_height',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Zawartość',
                        'type'  => 'text',
                        'id'    => 'blpaczka_package_content',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Paczka sortowalna',
                        'type'  => 'checkbox',
                        'id'    => 'blpaczka_package_sortable',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Nie zamawiaj podjazdu',
                        'type'  => 'checkbox',
                        'id'    => 'blpaczka_package_no_pickup',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Godzina od której kurier może przyjechać',
                        'type'  => 'time',
                        'id'    => 'blpaczka_package_pickup_ready_time',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title' => 'Godzina do której kurier może przyjechać',
                        'type'  => 'time',
                        'id'    => 'blpaczka_package_pickup_close_time',
                        'css'   => 'min-width:300px;',
                ],
                [
                        'title'   => 'Typ paczki',
                        'id'      => 'blpaczka_package_type',
                        'class'   => 'wc-enhanced-select',
                        'css'     => 'min-width:300px;',
                        'default' => 'package',
                        'type'    => 'select',
                        'options' => [
                                'package'  => 'Paczka',
                                'pallet'   => 'Paleta',
                                'envelope' => 'Koperta',
                        ],
                ],
                [
                        'title'   => 'Domyślny przewoźnik',
                        'id'      => 'blpaczka_package_courier',
                        'class'   => 'wc-enhanced-select',
                        'css'     => 'min-width:300px;',
                        'default' => 'poczta',
                        'type'    => 'select',
                        'options' => CouriersFacade::getAllAvailableCouriersFromBLPaczka(),
                ],
                [
                        'title'   => 'Forma płatności',
                        'id'      => 'blpaczka_package_payment',
                        'class'   => 'wc-enhanced-select',
                        'css'     => 'min-width:300px;',
                        'default' => 'bank',
                        'type'    => 'select',
                        'options' => [
                                'bank'      => 'Skarbonka',
                                'pay_later' => 'Płatność odroczona',
                        ],
                ],
                [
                        'title'   => 'Format etykiety',
                        'id'      => 'blpaczka_print_format',
                        'class'   => 'wc-enhanced-select',
                        'css'     => 'min-width:300px;',
                        'default' => 'A4',
                        'type'    => 'select',
                        'options' => [
                                'LBL' => 'A6(LBL)',
                                'A4'  => 'A4',
                        ],
                ],
                [
                        'title'   => 'Narzut do ceny API',
                        'id'      => 'blpaczka_markup_api_price_type',
                        'class'   => 'wc-enhanced-select',
                        'css'     => 'min-width:300px;',
                        'default' => BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_DISABLED,
                        'type'    => 'select',
                        'options' => BLPaczkaShippingHelper::$settingsMarkupApiPrice,
                ],
                [
                        'title'   => '',
                        'class'   => sprintf(
                                'blpaczka_markup_api_price_type_value
                                        show-if-blpaczka_markup_api_price_type_%s 
                                        show-if-blpaczka_markup_api_price_type_%s',
                                BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT,
                                BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT_PERCENT
                        ),
                        'id'      => sprintf(
                                'blpaczka_markup_api_price_type_%s',
                                BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT
                        ),
                        'default' => '',
                        'type'    => 'text',
                        'desc'    => 'Narzut do ceny API (kwotowy)'
                ],
                [
                        'title'   => '',
                        'class'   => sprintf(
                                'blpaczka_markup_api_price_type_value
                                        show-if-blpaczka_markup_api_price_type_%s 
                                        show-if-blpaczka_markup_api_price_type_%s',
                                BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_PERCENT,
                                BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_AMOUNT_PERCENT
                        ),
                        'id'      => sprintf(
                                'blpaczka_markup_api_price_type_%s',
                                BLPaczkaShippingHelper::SETTINGS_MARKUP_API_PRICE_PERCENT
                        ),
                        'default' => '',
                        'type'    => 'text',
                        'desc'    => 'Narzut do ceny API (procentowy)'
                ],
                [
                        'title'   => 'Zaokrąglenie ceny',
                        'id'      => 'blpaczka_markup_api_price_round_type',
                        'class'   => 'wc-enhanced-select',
                        'css'     => 'min-width:300px;',
                        'default' => BLPaczkaShippingHelper::SETTINGS_ROUND_API_PRICE_TYPE_DISABLED,
                        'type'    => 'select',
                        'options' => BLPaczkaShippingHelper::$settingsRoundApiPriceTypes,
                ],
                [
                        'type' => 'sectionend',
                        'id'   => 'custom_settings_overview',
                ],

                [
                        'title' => 'Ustawienia ubezpieczeń',
                        'type'  => 'title',
                        'id'    => 'blpaczka_insurance_settings',
                ],
                [
                        'title'   => 'Ubezpieczenie przesyłki przedpłaconej',
                        'type'    => 'checkbox',
                        'id'      => 'blpaczka_auto_prepaid_insurance',
                        'default' => 'no',
                        'desc'    => 'Zaznacz, aby automatycznie ustawić ubezpieczenie przesyłki przedpłaconej na sumę produktów zamówienia',
                ],
                [
                        'title'             => 'Stała wartość ubezpieczenia przesyłki przedpłaconej (zł)',
                        'type'              => 'number',
                        'id'                => 'blpaczka_fixed_prepaid_insurance',
                        'default'           => '0',
                        'custom_attributes' => [ 'step' => '0.01', 'min' => '0' ],
                        'desc'              => 'Wprowadź stałą wartość ubezpieczenia dla przesyłki przedpłaconej, jeśli opcja automatyczna jest wyłączona',
                ],
                [
                        'title'   => 'Ubezpieczenie przesyłki pobraniowej',
                        'type'    => 'checkbox',
                        'id'      => 'blpaczka_auto_cod_insurance',
                        'default' => 'no',
                        'desc'    => 'Zaznacz, aby automatycznie ustawić ubezpieczenie przesyłki pobraniowej na sumę produktów zamówienia',
                ],
                [
                        'title'             => 'Stała wartość ubezpieczenia przesyłki pobraniowej (zł)',
                        'type'              => 'number',
                        'id'                => 'blpaczka_fixed_cod_insurance',
                        'css'               => 'min-width:300px;',
                        'default'           => '0',
                        'custom_attributes' => [ 'step' => '0.01', 'min' => '0' ],
                        'desc'              => 'Wprowadź stałą wartość ubezpieczenia dla przesyłki pobraniowej, jeśli opcja automatyczna jest wyłączona',
                ],
                [
                        'type' => 'sectionend',
                        'id'   => 'blpaczka_insurance_settings',
                ],

                [
                        'title' => 'Ustawienia wtyczki',
                        'type'  => 'title',
                        'id'    => 'blpaczka_plugin_settings',
                ],
                [
                        'title'   => 'Logi API',
                        'type'    => 'checkbox',
                        'id'      => 'blpaczka_plugin_logger',
                        'default' => 'no',
                        'desc'    => 'Zaznacz, aby logować zapytania do API.',
                ],
                [
                        'type' => 'sectionend',
                        'id'   => 'blpaczka_plugin_settings',
                ],

        ];
    }

    return $settings;
}

function BLPACZKA_action_woocommerce_settings_blpaczka_settings() {
    $settings = BLPACZKA_get_custom_settings();

    WC_Admin_Settings::output_fields( $settings );
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const prepaidCheckbox = document.querySelector('#blpaczka_auto_prepaid_insurance');
            const prepaidInput = document.querySelector('#blpaczka_fixed_prepaid_insurance');
            const codCheckbox = document.querySelector('#blpaczka_auto_cod_insurance');
            const codInput = document.querySelector('#blpaczka_fixed_cod_insurance');

            function toggleInputState(checkbox, input) {
                if (checkbox.checked) {
                    input.disabled = true;
                    input.value = '';
                } else {
                    input.disabled = false;
                }
            }

            prepaidCheckbox.addEventListener('change', function () {
                toggleInputState(prepaidCheckbox, prepaidInput);
            });

            codCheckbox.addEventListener('change', function () {
                toggleInputState(codCheckbox, codInput);
            });

            toggleInputState(prepaidCheckbox, prepaidInput);
            toggleInputState(codCheckbox, codInput);
        });


    </script>
    <?php
}

function BLPACZKA_action_woocommerce_settings_save_blpaczka_settings() {
    global $current_section;

    $tab_id = 'blpaczka_settings';

    // Call settings function
    $settings = BLPACZKA_get_custom_settings();

    WC_Admin_Settings::save_fields( $settings );

    if ( $current_section ) {
        do_action( 'woocommerce_update_options_' . $tab_id . '_' . $current_section );
    }
}

function BLPACZKA_your_custom_html_output() {
    $blpaczkaApiURLEscaped = esc_url( BLPACZKA_API_URL );
    echo '<div style="padding: 12px;background-color: #f7f7f7;border: 1px solid #ccc;margin-top: 12px;">
            <p><strong>Jak uzyskać Login i Klucz API? 🔒🔑</strong></p>
            <p>→ <a target="_blank" href="' . esc_html( $blpaczkaApiURLEscaped ) . '/rejestracja">Załóż konto</a> albo <a href="' . esc_html( $blpaczkaApiURLEscaped ) . '/login">Zaloguj się</a> na stronie BLPaczki</p>
            <p>→ <a target="_blank" href="' . esc_html( $blpaczkaApiURLEscaped ) . '/edytuj-dane">Wygeneruj</a> i skopiuj klucz API</p>
            <p>→ Przejdź do zakładki <a href="' . esc_html( get_admin_url( null, 'admin.php?page=wc-settings&amp;tab=blpaczka_settings&amp;section=auth' ) ) . '">Autoryzacja</a> na górze strony i wpisz swoje dane</p>
          </div>';
}

/**
 * @throws BLPaczkaApiException
 * @throws JsonException
 */
function BLPACZKA_add_custom_shipping_option( $fields ) {

    $fields['blpaczka_settings_courier'] = [
            'title'   => 'Wybierz przewoźnika dla dostaw z Base Courier',
            'class'   => '',
            'css'     => 'min-width:300px;',
            'default' => 'dowolny',
            'type'    => 'select',
            'options' => [ 'dowolny' => 'Dowolny' ] + CouriersFacade::getAllAvailableCouriersFromBLPaczka(),
    ];

    $fields['blpaczka_require_pickup_point'] = [
            'label'   => 'Wymagaj punktu odbiorczego',
            'type'    => 'checkbox',
            'default' => 'no',

    ];

    return $fields;
}

function BLPACZKA_enqueue_admin_scripts( $hook_suffix ) {
    if ( $hook_suffix === 'woocommerce_page_wc-settings' ) {
        wp_enqueue_script( 'blpaczka-admin-script', plugin_dir_url( __FILE__ ) . '../assets/blpaczka-admin.js', [ 'jquery' ], BLPACZKA_PLUGIN_VERSION, true );
        wp_localize_script( 'blpaczka-admin-script', 'blpaczkaData', [
                'couriersPudo'        => BLPACZKA_PUDO_COURIERS,
                'couriersRequirePudo' => BLPACZKA_PUDO_REQUIRED,
                'nonce'               => wp_create_nonce( 'wp_rest' ),
        ] );

        echo '<style>.checkbox-readonly{pointer-events: none;} </style>';
    }

    wp_enqueue_script( 'selectize-js', 'https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js', array( 'jquery' ), null, true );
    wp_enqueue_style( 'selectize-css', 'https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.min.css', array(), null );

}

add_action( 'woocommerce_init', function () {
    $shipping_methods = WC()->shipping->get_shipping_methods();

    foreach ( $shipping_methods as $shipping_method ) {
        add_filter( 'woocommerce_shipping_instance_form_fields_' . $shipping_method->id,
                'BLPACZKA_add_custom_shipping_option' );
    }


} );


add_action( 'woocommerce_sections_blpaczka_settings', 'BLPACZKA_action_woocommerce_sections_blpaczka_settings', 10 );
add_action( 'woocommerce_settings_blpaczka_settings', 'BLPACZKA_action_woocommerce_settings_blpaczka_settings', 10 );
//add_action( 'woocommerce_settings_save_blpaczka_settings', 'BLPACZKA_action_woocommerce_settings_save_blpaczka_settings', 10 );
//add_action( 'woocommerce_settings_tabs_blpaczka_settings', 'BLPACZKA_your_custom_html_output' );
//add_filter( 'woocommerce_settings_tabs_array', 'BLPACZKA_filter_woocommerce_settings_tabs_array', 99 );
add_action( 'admin_enqueue_scripts', 'blpaczka_enqueue_admin_scripts' );





