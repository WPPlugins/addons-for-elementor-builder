<?php

namespace AFEB\Extensions;

use AFEB\Assets;
use AFEB\Controls\Helper as CHelper;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * "Vertex Addons for Elementor" Sticky Extension Class
 * 
 * @class Sticky
 * @version 1.4.0
 */
class Sticky
{
    /**
     * @var CHelper
     */
    private $controls;

    /**
     * @var array
     */
    public $sticky = [];

    /**
     * @var array
     */
    public $data = [];

    /**
     * Sticky Constructor
     * 
     * @since 1.4.0
     */
    public function __construct()
    {
        $this->actions();
    }

    /**
     * Sticky Class Actions
     * 
     * @since 1.4.0
     */
    public function actions()
    {
        add_action('elementor/element/common/_section_style/after_section_end', [$this, 'register_controls']);
        add_action('elementor/element/column/section_advanced/after_section_end', [$this, 'register_controls']);
        add_action('elementor/element/section/section_advanced/after_section_end', [$this, 'register_controls']);
        add_action('elementor/element/container/section_layout/after_section_end', [$this, 'register_controls']);

        add_action('wp_enqueue_scripts', [$this, 'enqueue_sticky']);
    }

    /**
     * Register Sticky extension controls
     *
     * @since 1.4.0
     * 
     * @param object $obj
     */
    public function register_controls($obj)
    {
        $this->controls = new CHelper($obj);
        $this->controls->tab_advanced_section('afeb-ext-sticky', [
            'label' => esc_html__('Sticky', 'addons-for-elementor-builder')
        ], function () {
            $this->controls->raw_html('sticky_panal_notice', [
                'raw' => sprintf(
                    '<strong> %s </strong> %s',
                    esc_html__('Sticky', 'addons-for-elementor-builder'),
                    esc_html__('Does not work in Editor page', 'addons-for-elementor-builder')
                ),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                'condition' => [
                    'enable_sticky' => 'yes',
                ],
            ]);

            $this->controls->yn_switcher('enable_sticky', [
                'label' => esc_html__('Enable Sticky', 'addons-for-elementor-builder'),
                'return_value' => 'yes',
                'default' => 'no',
                'prefix_class' => 'afeb-sticky-',
                'frontend_available' => true,
            ]);

            $this->controls->responsive()->number('top_spacing', [
                'label' => esc_html__('Top Spacing (PX)', 'addons-for-elementor-builder'),
                'default' => '',
                'min' => 0,
                'max' => 500,
                'step' => 1,
                'frontend_available' => true,
                'condition' => [
                    'enable_sticky' => 'yes',
                ],
            ]);
        });
    }

    /**
     * Add required scripts and styles
     *
     * @since 1.4.0
     */
    public function enqueue_sticky()
    {
        $assets = new Assets();
        $assets->sticky_pkg_script();
        $assets->sticky_script();
    }
}
