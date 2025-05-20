<?php

use AFEB\Form;
use AFEB\Helper;
use AFEB\Strs;

if (!defined('ABSPATH')) exit; ?>
<table class="form-table">
    <tbody>
        <?php
        global $post;
        $id = isset($post->ID) ? $post->ID : -1;
        $form_fields = get_post_meta($id, 'afeb_form_fields', true);

        if (is_array($form_fields) && count($form_fields) > 0) {
            $unknown = esc_html__('Unknown', 'addons-for-elementor-builder');
            foreach ($form_fields as $form_field_key => $form_field_value) {
        ?>
                <tr>
                    <th scope="row">
                        <label for="">
                            <?php echo !empty($form_field_value['label']) ? esc_html($form_field_value['label']) : $unknown; ?>
                        </label>
                    </th>
                    <td>
                        <?php
                        $value = !empty($form_field_value['value']) ? $form_field_value['value'] : '';
                        $type = !empty($form_field_value['type']) ? $form_field_value['type'] : '';
                        $new_options = $explode_options = [];
                        $options = !empty($form_field_value['options']) ? preg_split("/\\r\\n|\\r|\\n/", $form_field_value['options']) : [];

                        foreach ($options as $key => $option) {
                            $explode_options = explode(' ', $option);
                        }

                        foreach ($explode_options as $key => $option) {
                            if (strpos($option, '|') !== false) {
                                list($label, $key) = explode('|', $option);
                                $new_options[$key] = $label;
                            }
                        }

                        switch ($type) {
                            case 'text':
                            case 'email':
                            case 'url':
                            case 'number':
                            case 'tel':
                            case 'date':
                            case 'time':
                            case 'password':
                            case 'hidden':
                            case 'textarea':
                                echo Form::input([
                                    'class' => 'widefat',
                                    'type' => $type,
                                    'name' => "afeb-form-fields[$form_field_key]",
                                    'value' => $value
                                ], $value);
                                break;
                            case 'radio':
                            case 'checkbox':
                                $radio_hidden = false;
                                foreach ($new_options as $option_value => $label) {
                                    $args = [
                                        'class' => 'widefat',
                                        'type' => $type,
                                        'name' => "afeb-form-fields[$form_field_key]",
                                        'value' => $option_value
                                    ];

                                    echo '<label>';

                                    if ($type == 'checkbox') {

                                        if (count($new_options) > 1) {
                                            $args['name'] = $args['name'] . '[]';
                                        }

                                        $new_args = $args;
                                        $new_args['type'] = 'hidden';
                                        $new_args['value'] = '';

                                        echo Form::input($new_args);

                                        if ((is_array($value) && in_array($option_value, $value)) || $option_value == $value) {
                                            $args['checked'] = 'yes';
                                        }
                                    }

                                    if ($type == 'radio') {

                                        if ($radio_hidden === false) {
                                            $new_args = $args;
                                            $new_args['type'] = 'hidden';
                                            $new_args['value'] = '';

                                            echo Form::input($new_args);
                                            $radio_hidden = true;
                                        }

                                        if ($option_value == $value) {
                                            $args['checked'] = 'yes';
                                        }
                                    }

                                    echo Form::input($args) . $label . '<br><br></label>';
                                }
                                break;
                            case 'select':
                                echo Form::select([
                                    'class' => 'widefat',
                                    'name' => "afeb-form-fields[$form_field_key]"
                                ], ['values' => $new_options, 'selected' => $value]);
                                break;
                            case 'upload':
                                if (is_array($value)) {
                                    foreach ($value as $i => $url) {
                                        $title = end(explode('/', $url));
                                        echo '<a href="' . esc_url($url) . '" target="_blank" title="' . esc_attr($title) . '" style="text-decoration:none">' . esc_html($title) . '</a><br><br>';
                                    }
                                } else {
                                    $value = trim($value, '|');
                                    $title = end(explode('/', $value));
                                    echo '<a href="' . esc_url($value) . '" target="_blank" title="' . esc_attr($title) . '" style="text-decoration:none">' . esc_html($title) . '</a><br><br>';
                                }
                                break;
                        }
                        ?>
                    </td>
                </tr>
        <?php
            }

            wp_nonce_field('afeb_submissions_cpt', '_afeb_submissions_nonce'); /* Security Nonce */
        } else {
            echo '<tr><td>' . wp_kses(Helper::front_notice(Strs::msgs('no_itm'), 'error'), Helper::allowed_tags(['div'])) . '<td></tr>';
        }
        ?>
    </tbody>
</table>