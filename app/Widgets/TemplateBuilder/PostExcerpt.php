<?php

namespace AFEB\Widgets\TemplateBuilder;

use AFEB\Modules\DynamicTags\Tags\Post\PostExcerpt as PostExcerptTag;
use Elementor\Plugin;
use Elementor\Utils;
use Elementor\Widget_Heading;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * "Vertex Addons for Elementor" PostExcerpt Widget Class
 * 
 * @class PostExcerpt
 * @version 1.3.0
 */
class PostExcerpt extends Widget_Heading
{
    /**
     * Get widget name
     *
     * @since 1.3.0
     *
     * @return string Widget name
     */
    public function get_name()
    {
        return 'afeb_post_excerpt';
    }

    /**
     * Get widget title
     *
     * @since 1.3.0
     *
     * @return string Widget title
     */
    public function get_title()
    {
        return esc_html__('Post Excerpt', 'addons-for-elementor-builder');
    }

    /**
     * Get widget icon
     *
     * @since 1.3.0
     *
     * @return string Widget icon
     */
    public function get_icon()
    {
        return 'afeb-iconsvg-post-excerpt';
    }

    /**
     * Get widget categories
     *
     * @since 1.3.0
     *
     * @return array Widget categories
     */
    public function get_categories()
    {
        return ['recommended', 'theme-elements-single'];
    }

    /**
     * Get widget keywords
     *
     * @since 1.3.0
     *
     * @return array Widget keywords
     */
    public function get_keywords()
    {
        return ['post', 'excerpt', 'description'];
    }

    /**
     * Register PostExcerpt widget controls
     *
     * @since 1.3.0
     */
    public function register_controls()
    {
        parent::register_controls();

        $post_excerpt = new PostExcerptTag();
        $dynamic_tag_name = $post_excerpt->get_name();

        $this->update_control(
            'title',
            [
                'dynamic' => ['default' => Plugin::instance()->dynamic_tags->tag_data_to_tag_text(null, $dynamic_tag_name),],
            ],
            ['recursive' => true,]
        );

        $this->update_control(
            'header_size',
            ['default' => 'div',]
        );

        if (! Utils::has_pro()) {
            $this->update_control(
                Utils::ANIMATED_HEADLINE . '_promotion',
                [
                    'condition' => [
                        'condition' => 'no'
                    ],
                ]
            );
        }

        $this->update_control(
            'title_color',
            ['selectors' => [
                '{{WRAPPER}} .elementor-heading-title,' .
                    '{{WRAPPER}} .elementor-heading-title>a' => 'color: {{VALUE}}',
            ]]
        );

        $this->update_control(
            'title_hover_color',
            ['selectors' => [
                '{{WRAPPER}} .elementor-heading-title:hover,' .
                    '{{WRAPPER}} .elementor-heading-title:hover>a' => 'color: {{VALUE}}',
            ]]
        );
    }

    /**
     * Register PostExcerpt widget controls
     *
     * @since 1.3.0
     */
    public function render()
    {
        return parent::render();
    }
}
