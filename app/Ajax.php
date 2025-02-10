<?php

namespace AFEB;

use AFEB\PostTypes\Builder;
use AFEB\PostTypes\Popup;
use Elementor\Icons_Manager;
use Elementor\Plugin;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * "Vertex Addons for Elementor" General Ajax Class
 * 
 * @class Ajax
 * @version 1.0.4
 */
class Ajax extends Base
{
    /**
     * Initialize "Vertex Addons for Elementor" Ajax
     * 
     * @since 1.0.4
     */
    public function init()
    {
        $this->actions();
    }

    /**
     * Ajax Class Actions
     * 
     * @since 1.0.4
     */
    public function actions()
    {
        add_action('wp_ajax_afeb_gup_ext_render_icon', [$this, 'gup_render_icon']);
        add_action('wp_ajax_nopriv_afeb_gup_ext_render_icon', [$this, 'gup_render_icon']);

        add_action('wp_ajax_afeb_create_template', [$this, 'create_template']);
        add_action('wp_ajax_afeb_create_popup', [$this, 'create_popup']);
        add_action('wp_ajax_afeb_update_template_type', [$this, 'update_template_type']);
    }

    /**
     * Render icon of GoingUp extension on the frontend
     *
     * @since 1.0.4
     */
    public function gup_render_icon()
    {
        check_ajax_referer('afeb_ajax_nonce', 'nonce');
        $data = isset($_POST['data']) && is_array($_POST['data']) ? map_deep($_POST['data'], 'sanitize_text_field') : [
            'library' => 'fa-regular',
            'value' => "far fa-arrow-alt-circle-up"
        ];

        if (empty($data)) wp_send_json_error();
        ob_start();
        echo wp_kses(Icons_Manager::render_icon($data), Helper::allowed_tags(['svg']));

        wp_send_json_success(str_replace('</svg>1', '</svg>', ob_get_clean()), 200);
    }

    /**
     * Create elementor template
     *
     * @since 1.3.0
     */
    public function create_template()
    {
        check_ajax_referer('afeb_ajax_nonce', 'nonce');

        $type = isset($_POST['data']['type']) ? sanitize_text_field(wp_unslash($_POST['data']['type'])) : '';

        if (!trim($type)) {
            wp_send_json_error(['message' => esc_html__('Please use a valid template type', 'addons-for-elementor-builder')]);
        }

        $name = isset($_POST['data']['name']) ? sanitize_text_field(wp_unslash($_POST['data']['name'])) : '';

        $id = wp_insert_post([
            'post_status' => 'publish',
            'post_title' => $name,
            'post_type' => Builder::BUILDER_POST_TYPE,
            'post_name' => Builder::BUILDER_POST_TYPE
        ]);

        if ($id) {
            $template_name = '';
            $page_settings = [
                // 'enable_display_conditons' => 'no',
                'display_condition' => [['_id' => 'ff0d1cf', 'conditon_group' => 'entire']],
                'display_condition_temp' => [],
                'activeItemIndex' => 1
            ];

            switch ($type) {
                case 'archive':
                    $template_name = 'Archive';
                    $page_settings['display_condition'][0]['conditon_group'] = 'archive';
                    break;
                case 'dynamic-loop-item':
                    $template_name = 'Dynamic Loop Item';
                    $page_settings = [];
                    break;
                case 'footer':
                    $template_name = 'Footer';
                    break;
                case 'header':
                    $template_name = 'Header';
                    break;
                case 'single':
                    $template_name = 'Single';
                    $page_settings['display_condition'][0]['conditon_group'] = 'singular';
                    break;
            }

            if ($name == '') {
                $id = intval($id);
                wp_update_post([
                    'ID' => $id,
                    'post_title' => "Vertex {$template_name} Template_{$id}"
                ]);
            }

            update_post_meta($id, '_afeb_document_type', $type);
            update_post_meta($id, '_elementor_template_type', Builder::BUILDER_POST_TYPE);

            if (count($page_settings))
                update_post_meta($id, '_elementor_page_settings', $page_settings);

            wp_send_json_success([
                'redirect' => Plugin::$instance->documents->get($id)->get_edit_url(),
                'message' => esc_html__('The new template has been created', 'addons-for-elementor-builder')
            ]);
        }

        wp_send_json_error(['message' => esc_html__('Something went wrong, Please try again', 'addons-for-elementor-builder')]);
    }

    /**
     * Create elementor popup
     *
     * @since 1.2.0
     */
    public function create_popup()
    {
        check_ajax_referer('afeb_ajax_nonce', 'nonce');

        $name = isset($_POST['data']['name']) ? sanitize_text_field(wp_unslash($_POST['data']['name'])) : '';

        $id = wp_insert_post([
            'post_status' => 'publish',
            'post_title' => $name,
            'post_type' => Popup::POPUP_POST_TYPE,
            'post_name' => Popup::POPUP_POST_TYPE
        ]);

        if ($id) {
            if ($name == '') {
                $id = intval($id);
                wp_update_post([
                    'ID' => $id,
                    'post_title' => "Vertex Popup_{$id}"
                ]);
            }

            update_post_meta($id, '_elementor_template_type', Popup::POPUP_POST_TYPE);

            wp_send_json_success([
                'redirect' => Plugin::$instance->documents->get($id)->get_edit_url(),
                'message' => esc_html__('The new popup has been created', 'addons-for-elementor-builder')
            ]);
        }

        wp_send_json_error(['message' => esc_html__('Something went wrong, Please try again', 'addons-for-elementor-builder')]);
    }
}
