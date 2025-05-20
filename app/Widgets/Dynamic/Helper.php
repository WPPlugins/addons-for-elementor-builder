<?php

namespace AFEB\Widgets\Dynamic;

use AFEB\Helper as AFEBHelper;
use DOMDocument;
use Elementor\Plugin;
use WP_Query;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * "Vertex Addons for Elementor" DynamicGrid Widget Helper Class
 * 
 * @class Helper
 * @version 1.3.0
 */
class Helper
{
    /**
     * Render DynamicGridCarousel widget output on the frontend
     *
     * @since 1.3.0
     */
    public function render_items($context, $settings = [])
    {
        $document_id = !empty($settings['dgrd_tmp']) ? intval($settings['dgrd_tmp']) : false;
        $msg = '';

        if ($document_id === false)
            $msg = esc_html__('Please select a template to continue.', 'addons-for-elementor-builder');

        $document_states  = get_post_field('post_status', $document_id);

        if ($document_states !== 'publish')
            $msg = esc_html__('This template is not available. Please use another template to continue.', 'addons-for-elementor-builder');

        if (trim($msg)) {
            echo wp_kses(AFEBHelper::front_notice($msg, 'error'), AFEBHelper::allowed_tags(['div']));
            return;
        }

        $query = $this->get_query($settings);
        $carousel_data = '';
        if ($settings['dgrd_lyt'] == 'carousel') {
            $slick = [
                'adaptiveHeight' => false,
                'arrows' => $settings['dgrd_sldr_arrows'] ? true : false,
                'autoplay' => $settings['dgrd_sldr_ato_ply'] ? true : false,
                'autoplaySpeed' => $settings['dgrd_sldr_ato_ply_spd'] ?
                    intval($settings['dgrd_sldr_ato_ply_spd']) : 2000,
                'centerMode' => false,
                'dots' => $settings['dgrd_sldr_dots'] == 'dots' ? true : false,
                'infinite' => $settings['dgrd_sldr_infnt_scrl'] ? true : false,
                'nextArrow' => '<i class="slick-next '
                    . (isset($settings['dgrd_sldr_arr_nxt_ic']['value']) ?
                        esc_attr($settings['dgrd_sldr_arr_nxt_ic']['value']) : '') . '"></i>',
                'pauseOnHover' => $settings['dgrd_sldr_puse_on_hvr'] ? true : false,
                'prevArrow' => '<i class="slick-prev '
                    . (isset($settings['dgrd_sldr_arr_prv_ic']['value']) ?
                        esc_attr($settings['dgrd_sldr_arr_prv_ic']['value']) : '') . '"></i>',
                'responsive' => [
                    [
                        'breakpoint' => 769,
                        'settings' => [
                            'slidesToShow' => !empty($settings['dgrd_sldr_on_dsply_tablet']['size']) ?
                                intval($settings['dgrd_sldr_on_dsply_tablet']['size']) : 2,
                            'slidesToScroll' => !empty($settings['dgrd_sldr_on_scrl_tablet']['size']) ?
                                intval($settings['dgrd_sldr_on_scrl_tablet']['size']) : 1,
                            'touchMove' => true
                        ]
                    ],
                    [
                        'breakpoint' => 481,
                        'settings' => [
                            'slidesToShow' => !empty($settings['dgrd_sldr_on_dsply_mobile']['size']) ?
                                intval($settings['dgrd_sldr_on_dsply_mobile']['size']) : 1,
                            'slidesToScroll' => !empty($settings['dgrd_sldr_on_scrl_mobile']['size']) ?
                                intval($settings['dgrd_sldr_on_scrl_mobile']['size']) : 1,
                            'touchMove' => true
                        ]
                    ]
                ],
                'slidesToShow' => !empty($settings['dgrd_sldr_on_dsply']['size']) ?
                    intval($settings['dgrd_sldr_on_dsply']['size']) : 3,
                'slidesToScroll' => !empty($settings['dgrd_sldr_on_scrl']['size']) ?
                    intval($settings['dgrd_sldr_on_scrl']['size']) : 1,
            ];

            $context->add_render_attribute([
                'dynamic_carousel' => [
                    'data-slick' => [wp_json_encode($slick)]
                ]
            ]);

            $carousel_data = $context->get_render_attribute_string('dynamic_carousel');
        }

        echo '<div class="afeb-dynamic-grid-carousel-items targets"' . $carousel_data . '>';
        $is_content = $this->dynamic_loop_item($document_id, $query->posts);

        if ($is_content === false) {
            $msg = !empty($settings['dgrd_msg_nth_fnd']) ?
                $settings['dgrd_msg_nth_fnd'] : esc_html__('There is no item to display', 'addons-for-elementor-builder');
            echo wp_kses(AFEBHelper::front_notice($msg, 'error'), AFEBHelper::allowed_tags(['div']));
        }

        echo '</div>';

        if (!empty($settings['dgrd_pge']) && (strpos($settings['dgrd_pge'], 'load_on_click') === false)) {

            echo '<div class="afeb-dynamic-grid-pagination">';

            $total = $GLOBALS['wp_query']->max_num_pages;
            $GLOBALS['wp_query']->max_num_pages = $query->max_num_pages;

            $prev_lbl = !empty($settings['dgrd_pge_prv_lbl']) ?
                $settings['dgrd_pge_prv_lbl'] : esc_html__('Previous', 'addons-for-elementor-builder');

            $nxt_lbl = !empty($settings['dgrd_pge_nxt_lbl']) ?
                $settings['dgrd_pge_nxt_lbl'] : esc_html__('Next', 'addons-for-elementor-builder');

            if ($settings['dgrd_pge'] == 'prev_next') {
                previous_posts_link($prev_lbl);
                next_posts_link($nxt_lbl);
            } else {
                $current = isset($GLOBALS['wp_query']->query['paged']) ?
                    $GLOBALS['wp_query']->query['paged'] : 1;

                if ($settings['dgrd_pge'] == 'numbers') {
                    $prev_lbl = $nxt_lbl = '';
                }

                $mid_size = empty($settings['dgrd_pge_shrtn']) ? 99999 : 2;

                the_posts_pagination(
                    [
                        'current' => $current,
                        'mid_size' => $mid_size,
                        'prev_text' => $prev_lbl,
                        'next_text' => $nxt_lbl
                    ]
                );
            }

            $GLOBALS['wp_query']->max_num_pages = $total;

            echo '</div>';
        }
    }

    /**
     * Get DynamicGridCarousel Query
     *
     * @since 1.3.0
     *
     * @return array
     */
    public function get_query($settings = [])
    {
        $args = [
            'post_status' => 'publish',
            'posts_per_page' => $settings['dgrd_lyt'] == 'carousel' ?
                (!empty($settings['dgrd_sldr_num_of_sldr']) ?
                    intval($settings['dgrd_sldr_num_of_sldr']) : -1)
                : (!empty($settings['dgrd_itm_pr_pge']) ?
                    intval($settings['dgrd_itm_pr_pge']) : -1),
            'orderby' => !empty($settings['dgrd_ordrby']) ? sanitize_text_field($settings['dgrd_ordrby']) : 'date',
            'order' => !empty($settings['dgrd_ordr']) ? sanitize_text_field($settings['dgrd_ordr']) : 'DESC',
            'paged' => get_query_var('paged') ? get_query_var('paged') : get_query_var('page')
        ];

        switch ($settings['dgrd_src']) {
            case 'posts':
                $args['post_type'] = 'post';

                if (isset($settings['dgrd_slct']) && $settings['dgrd_slct'] == 'manual')
                    $args['post__in'] = !empty($settings['dgrd_slct_pst']) ? $settings['dgrd_slct_pst'] : [''];

                $args['ignore_sticky_posts'] = 1;
                $tax_query = [];

                if (!empty($settings['dgrd_cat_include'])) {

                    $term = is_array($settings['dgrd_cat_include']) ?
                        $settings['dgrd_cat_include'] : explode(',', str_replace(', ', ',', $settings['dgrd_cat_include']));
                    $term = map_deep($term, 'intval');
                    $tax_query[] = [
                        'taxonomy' => 'category',
                        'field' => 'term_id',
                        'terms' => $term
                    ];
                }

                if (!empty($settings['dgrd_cat_exclude'])) {

                    $term = is_array($settings['dgrd_cat_exclude']) ?
                        $settings['dgrd_cat_exclude'] : explode(',', str_replace(', ', ',', $settings['dgrd_cat_exclude']));
                    $term = map_deep($term, 'intval');
                    $tax_query[] = [
                        'taxonomy' => 'category',
                        'field' => 'term_id',
                        'terms' => $term,
                        'operator' => 'NOT IN',
                    ];
                }

                if (!empty($settings['dgrd_tag_include'])) {

                    $term = is_array($settings['dgrd_tag_include']) ?
                        $settings['dgrd_tag_include'] : explode(',', str_replace(', ', ',', $settings['dgrd_tag_include']));
                    $term = map_deep($term, 'intval');
                    $tax_query[] = [
                        'taxonomy' => 'post_tag',
                        'field' => 'term_id',
                        'terms' => $term,
                    ];
                }

                if (!empty($settings['dgrd_tag_exclude'])) {

                    $term = is_array($settings['dgrd_tag_exclude']) ?
                        $settings['dgrd_tag_exclude'] : explode(',', str_replace(', ', ',', $settings['dgrd_tag_exclude']));
                    $term = map_deep($term, 'intval');
                    $tax_query[] = [
                        'taxonomy' => 'post_tag',
                        'field' => 'term_id',
                        'terms' => $term,
                        'operator' => 'NOT IN',
                    ];
                }

                if (count($tax_query) > 0)
                    $args['tax_query'] = $tax_query;
                break;
            case 'pages':
                $args['post_type'] = 'page';

                if (isset($settings['dgrd_slct']) && $settings['dgrd_slct'] == 'manual')
                    $args['post__in'] = !empty($settings['dgrd_slct_pge']) ? $settings['dgrd_slct_pge'] : [''];

                $args['ignore_sticky_posts'] = 1;
                break;
            case 'archive':
                global $wp_query;
                $args = wp_parse_args($args, $wp_query->query_vars);
                break;
        };

        $query = new WP_Query($args);
        wp_reset_query();

        return $query;
    }

    /**
     * Print dynamic loop item
     *
     * @since 1.3.0
     *
     * @return string
     */
    public function dynamic_loop_item($document_id, $items = [])
    {
        global $wp_query;
        $default_object = $wp_query->queried_object;
        $is_content = false;

        if (count($items)) {
            $is_content = true;
            $index = 0;
            foreach ($items as $item_object) {
                if (empty($item_object))
                    continue;

                $wp_query->queried_object = $item_object;

                $content = $this->get_dynamic_item($document_id, $item_object);
                echo $content;

                $index++;
            }

            wp_reset_query();

            $wp_query->queried_object = $default_object;
        }

        return $is_content;
    }

    /**
     * Get dynamic item
     *
     * @since 1.3.0
     *
     * @return string
     */
    public function get_dynamic_item($document_id, $item_object)
    {
        if ($item_object && get_class($item_object) === 'WP_Post') {
            global $post;
            $post = $item_object;
            setup_postdata($post);
        }

        $content = Plugin::instance()->frontend->get_builder_content($document_id, true);

        if (!empty($content)) {
            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $content);
            libxml_clear_errors();

            $divs = $dom->getElementsByTagName('div');
            if ($divs->length > 0) {
                $first_div = $divs->item(0);
                $current_class = $first_div->getAttribute('class');
                $new_class = implode(' ', get_post_class('afeb-dynamic-grid-carousel-item mix', !empty($item_object->ID) ? intval($item_object->ID) : -1));

                if (!empty($current_class)) {
                    $first_div->setAttribute('class', esc_attr($current_class) . ' ' . esc_attr($new_class));
                } else {
                    $first_div->setAttribute('class', esc_attr($new_class));
                }

                $content = $dom->saveHTML();
            }
        }

        return $content;
    }
}
