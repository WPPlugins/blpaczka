<?php

/**
 * @package BLPaczka
 * @version 1.0.2
 */
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

function BLPaczka_template_settings_tab($settings_tabs)
{
    $settings_tabs['blpaczka_template'] = 'BLPaczka szablony';
    return $settings_tabs;
}
//add_filter('woocommerce_settings_tabs_array', 'BLPaczka_template_settings_tab', 100);

function BLPaczka_template_settings_content()
{
    $settings = [
        [
            'title'   => 'Nazwa szablonu',
            'id'      => 'blpaczka_template_name',
            'css'     => 'min-width:300px;',
            'type'    => 'text',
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
            'title' => 'Waga paczki (kg)',
            'type'  => 'number',
            'id'    => 'blpaczka_package_weight',
            'css'   => 'min-width:300px;',
            'custom_attributes' => [
                'min' => '1',
                'step' => '0.01'
            ]
        ],
        [
            'title' => 'Długość paczki (cm)',
            'type'  => 'number',
            'id'    => 'blpaczka_package_length',
            'css'   => 'min-width:300px;',
            'custom_attributes' => [
                'min' => '1',
                'step' => '0.01'
            ]
        ],
        [
            'title' => 'Szerokość paczki (cm)',
            'type'  => 'number',
            'id'    => 'blpaczka_package_width',
            'css'   => 'min-width:300px;',
            'custom_attributes' => [
                'min' => '1',
                'step' => '0.01'
            ]
        ],
        [
            'title' => 'Wysokość paczki (cm)',
            'type'  => 'number',
            'id'    => 'blpaczka_package_height',
            'css'   => 'min-width:300px;',
            'custom_attributes' => [
                'min' => '1',
                'step' => '0.01'
            ]
        ],
        [
            'title' => 'Paczka sortowalna (paczka o&nbsp;kształcie prostopadłościanu)',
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
    ];

    $template_name = isset($_GET['edit']) ? sanitize_text_field($_GET['edit']) : '';
    $template_slug = sanitize_title($template_name);

    if (!empty($template_slug)) {
        $templates = get_option('blpaczka_templates', []);
        $template_data = $templates[$template_slug] ?? [];

        echo '<h2>Edytuj szablon: ' . esc_html($template_name) . '</h2><table class="form-table">';
        foreach ($settings as &$field) {
            $field['id'] = "template_{$template_slug}_" . sanitize_title($field['id']);
            if (in_array($field['id'], [
                "template_{$template_slug}_blpaczka_package_sortable",
                "template_{$template_slug}_blpaczka_package_no_pickup"
            ])) {
                $field['default'] = !empty($template_data[$field['title']]) ? 'yes' : 'no';
            } else {
                $field['default'] = $template_data[$field['title']] ?? '';
            }
        }
        WC_Admin_Settings::output_fields($settings);
        echo '</table>';
    } else {
        echo '<h2>Utwórz szablon</h2><table class="form-table">';
        WC_Admin_Settings::output_fields($settings);
        echo '</table>';
        echo BLPaczka_list_templates(true);
    }
}
add_action('woocommerce_settings_tabs_blpaczka_template', 'BLPaczka_template_settings_content');

function BLPaczka_save_template_settings()
{
    $existing_templates = get_option('blpaczka_templates', []);

    $is_editing = isset($_GET['edit']) && !empty($_GET['edit']);
    $template_slug = $is_editing ? sanitize_title($_GET['edit']) : '';

    $field_keys = [
        'Nazwa szablonu' => 'blpaczka_template_name',
        'Typ paczki' => 'blpaczka_package_type',
        'Waga paczki (kg)' => 'blpaczka_package_weight',
        'Długość paczki (cm)' => 'blpaczka_package_length',
        'Szerokość paczki (cm)' => 'blpaczka_package_width',
        'Wysokość paczki (cm)' => 'blpaczka_package_height',
        'Paczka sortowalna (paczka o&nbsp;kształcie prostopadłościanu)' => 'blpaczka_package_sortable',
        'Nie zamawiaj podjazdu' => 'blpaczka_package_no_pickup',
    ];

    if (!$is_editing) {
        $template_name = isset($_POST['blpaczka_template_name']) ? sanitize_text_field($_POST['blpaczka_template_name']) : '';
        $template_slug = sanitize_title($template_name);

        if (!empty($template_slug)) {
            $new_template = [];
            foreach ($field_keys as $key => $field_id) {
                $value = sanitize_text_field($_POST[$field_id] ?? '');
                if ($field_id === 'blpaczka_package_sortable' || $field_id === 'blpaczka_package_no_pickup') {
                    $new_template[$key] = !empty($value);
                } else {
                    $new_template[$key] = $value;
                }
            }

            $new_template['Nazwa szablonu'] = $template_name;
            $existing_templates[$template_slug] = $new_template;
            update_option('blpaczka_templates', $existing_templates);

            wp_safe_redirect(admin_url('admin.php?page=wc-settings&tab=blpaczka_template'));
            exit;
        }
    } else {
        //Edit
        $updated_template = [];
        foreach ($field_keys as $key => $field_id) {
            $dynamic_field_id = "template_{$template_slug}_{$field_id}";
            $value = sanitize_text_field($_POST[$dynamic_field_id] ?? '');
            if ($field_id === 'blpaczka_package_sortable' || $field_id === 'blpaczka_package_no_pickup') {
                $updated_template[$key] = !empty($value);
            } else {
                $updated_template[$key] = $value;
            }
        }

        $updated_template['Nazwa szablonu'] = sanitize_text_field($_POST["template_{$template_slug}_blpaczka_template_name"] ?? '');

        if (!empty($updated_template)) {
            $existing_templates[$template_slug] = $updated_template;
            update_option('blpaczka_templates', $existing_templates);

            wp_safe_redirect(admin_url('admin.php?page=wc-settings&tab=blpaczka_template'));
            exit;
        }
    }
}
add_action('woocommerce_update_options_blpaczka_template', 'BLPaczka_save_template_settings');



function BLPaczka_list_templates($extended)
{
    $templates = get_option('blpaczka_templates', []);
    $txt = '';

    if (!empty($templates)) {
        $txt .= '<h2>Istniejące szablony</h2>';
        $txt .= '<table class="wc_status_table widefat" style="margin-bottom: 20px;">';
        $txt .= '<thead><tr><th>Nazwa szablonu</th>';

        if ($extended && !empty($templates)) {
            $first_template = reset($templates);
            foreach (array_keys($first_template) as $key) {
                if ($key !== 'Nazwa szablonu') {
                    $txt .= '<th>' . esc_html($key) . '</th>';
                }
            }
        }

        $txt .= '<th>Akcje</th></tr></thead><tbody>';
        foreach ($templates as $slug => $template) {
            $txt .= '<tr>';
            $txt .= '<td class="row-title">' . esc_html($template['Nazwa szablonu'] ?? $slug) . '</td>';

            foreach ($template as $key => $value) {
                if ($key !== 'Nazwa szablonu') {
                    $txt .= '<td>' . esc_html(is_bool($value) ? ($value ? 'Tak' : 'Nie') : $value) . '</td>';
                }
            }

            $delete_url = admin_url('admin.php?page=wc-settings&tab=blpaczka_template&delete=' . urlencode($slug));
            $edit_url = admin_url('admin.php?page=wc-settings&tab=blpaczka_template&edit=' . urlencode($slug));
            $txt .= '<td style="width: calc(60px * 2 + 5px)"><a href="' . esc_url($edit_url) . '" class="button button-primary" style="margin-right: 5px; display: inline-block">Edytuj</a>';
            $txt .= '<a href="' . esc_url($delete_url) . '" class="button button-secondary" style="display: inline-block">Usuń</a></td>';
            $txt .= '</tr>';
        }
        $txt .= '</tbody></table>';
    } else {
        $txt .= '<p>Brak dostępnych szablonów.</p>';
    }

    return $txt;
}

add_action('admin_init', 'BLPaczka_delete_template');
function BLPaczka_delete_template()
{
    $template_slug  = isset($_GET['delete']) ? sanitize_title($_GET['delete']) : null;
	$page           = !empty($_GET['page']) ? sanitize_title($_GET['page']) : null;
	$tab            = !empty($_GET['tab']) ? $_GET['tab'] : null;

    if (
		!empty($template_slug) &&
		!empty($page) && 'wc-settings' === $page &&
		!empty($tab) && 'blpaczka_template' === $tab
    ) {
        $templates = get_option('blpaczka_templates', []);
        unset($templates[$template_slug]);
        update_option('blpaczka_templates', $templates);
        wp_safe_redirect(admin_url('admin.php?page=wc-settings&tab=blpaczka_template'));
        exit;
    }
}

add_action('admin_footer', 'BLPaczka_enqueue_templates_on_order_list');

function BLPaczka_enqueue_templates_on_order_list()
{
    $screen = get_current_screen();

    if ($screen && ($screen->id === 'edit-shop_order' || $screen->id == 'woocommerce_page_wc-orders')) {
        $templates = get_option('blpaczka_templates', []);

        echo '<script>';
        echo 'const blpaczkaTemplates = ' . json_encode($templates) . ';';
        echo '</script>';
    }
}
