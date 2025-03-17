<?php

namespace AFEB\Handler\Widgets;

use AFEB\Handler;
use AFEB\PostTypes\Submissions;
use AFEB\Widgets;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * "Vertex Addons for Elementor" FormBuilderHandler Class
 * 
 * @class FormBuilderHandler
 * @version 1.4.0
 */
class FormBuilderHandler extends Handler
{
    /**
     * @var PageID
     */
    private $page_id;

    /**
     * @var FormID
     */
    private $form_id;

    /**
     * @var ErrorMessage
     */
    private $err_msg;

    /**
     * @var SuccessMessage
     */
    private $sucs_msg;

    /**
     * @var Settings
     */
    private $settings;

    /**
     * Initialize "Vertex Addons for Elementor" FormBuilderHandler
     * 
     * @since 1.4.0
     */
    public function init()
    {
        $this->actions();
    }

    /**
     * FormBuilderHandler Class Actions
     * 
     * @since 1.4.0
     */
    public function actions()
    {
        add_action('init', [$this, 'form_builder_handler']);
    }

    /**
     * Login or register user handler
     * 
     * @since 1.4.0
     */
    public function form_builder_handler()
    {
        do_action('afeb/form_builder/before_form_handler', $_POST);

        if (isset($_POST['afeb-form-submit']))
            $this->form_submit();

        do_action('afeb/form_builder/after_form_handler', $_POST);
    }

    /**
     * Checks if there is an initial error
     * 
     * @since 1.4.0
     */
    public function check_common_errors()
    {
        $this->page_id = 0;
        $this->err_msg = '';

        if (!empty($_POST['page_id'])) {
            $this->page_id = intval($_POST['page_id'], 10);

            if (in_array(get_post_status($this->page_id), ['future', 'draft', 'pending']))
                $this->err_msg = esc_html__('Please publish the page first and then try again', 'addons-for-elementor-builder');
        } elseif (empty($this->err_msg)) {
            $this->err_msg = esc_html__('The page ID is not set', 'addons-for-elementor-builder');
        }

        $this->form_id = false;
        if (empty($this->err_msg)) {
            if (!empty($_POST['form_id'])) {
                $this->form_id = sanitize_text_field($_POST['form_id']);
                setcookie('afeb_form_submit_error_' . $this->form_id, '', time() + 2);
            } else {
                $this->err_msg = esc_html__('The form ID is not set', 'addons-for-elementor-builder');
            }
        }
        if (empty($this->err_msg)) {
            if (empty($_POST['afeb-form-submit-nonce']))
                $this->err_msg = esc_html__('The submitted form is not secure, Nonce is not set', 'addons-for-elementor-builder');
        }
        if (empty($this->err_msg) && !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['afeb-form-submit-nonce'])), 'afeb-form-submit-action'))
            $this->err_msg = esc_html__('Security token did not match', 'addons-for-elementor-builder');

        if (!empty($this->err_msg)) {
            if ($this->form_id !== false && !empty($this->form_id))
                setcookie('afeb_form_submit_error_' . $this->form_id, esc_html($this->err_msg), time() + 2);

            if (!empty($_SERVER['HTTP_REFERER'])) {
                wp_safe_redirect(esc_url_raw($_SERVER['HTTP_REFERER']));
                exit();
            }
        }
    }

    /**
     * Form Submit
     * 
     * @since 1.4.0
     */
    public function form_submit()
    {
        $this->check_common_errors();

        $settings = Widgets::get_widget_settings($this->page_id, $this->form_id);
        $form_fields = isset($_POST['form_fields']) && is_array($_POST['form_fields']) ?
            array_values($_POST['form_fields']) : [];
        $settings_form_fields = isset($settings['form_fields']) ? $settings['form_fields'] : [];
        $new_form_fields = [];

        foreach ($settings_form_fields as $form_field_key => $form_field) {
            $new_form_fields[$form_field_key]['_id'] = isset($form_field['field_id']) ?
                sanitize_text_field($form_field['field_id']) : '';

            $new_form_fields[$form_field_key]['label'] = isset($form_field['field_label']) ?
                sanitize_text_field($form_field['field_label']) : '';

            $new_form_fields[$form_field_key]['type'] = isset($form_field['field_type']) ?
                sanitize_text_field($form_field['field_type']) : '';

            $new_form_fields[$form_field_key]['options'] = isset($form_field['field_options']) ?
                sanitize_text_field($form_field['field_options']) : '';

            switch ($new_form_fields[$form_field_key]['type']) {
                case 'text':
                case 'radio':
                case 'select':
                case 'search':
                case 'date':
                case 'time':
                case 'password':
                case 'html':
                case 'hidden':
                    $new_form_fields[$form_field_key]['value'] = isset($form_fields[$form_field_key]) ?
                        sanitize_text_field($form_fields[$form_field_key]) : '';
                    break;
                case 'checkbox':
                    $options = !empty($form_field['field_options']) ?
                        preg_split("/\\r\\n|\\r|\\n/", $form_field['field_options']) : [];

                    $values = isset($form_fields[$form_field_key]) ?
                        (is_array($form_fields[$form_field_key]) ?
                            map_deep($form_fields[$form_field_key], 'sanitize_text_field') :
                            [sanitize_text_field($form_fields[$form_field_key])]) : [];

                    if (count($options) > 0) {
                        $temp = $new_form_fields[$form_field_key];
                        $index = 0;
                        unset($new_form_fields[$form_field_key]);


                        foreach ($options as $option_value) {
                            $new_form_fields[] = [
                                'label' => isset($temp['label']) ? $temp['label'] : '',
                                'type' => 'checkbox',
                                'options' => $option_value,
                                'value' => isset($values[$index]) ? $values[$index] : '',
                            ];

                            $index++;
                        }
                    }
                    break;
                case 'tel':
                case 'number':
                    $new_form_fields[$form_field_key]['value'] = isset($form_fields[$form_field_key]) ?
                        preg_replace('/[^\d+]/', '', $form_fields[$form_field_key]) : '';
                    break;
                case 'email':
                    $new_form_fields[$form_field_key]['value'] = isset($form_fields[$form_field_key]) ?
                        sanitize_email($form_fields[$form_field_key]) : '';
                    break;
                case 'url':
                    $new_form_fields[$form_field_key]['value'] = isset($form_fields[$form_field_key]) ?
                        sanitize_url($form_fields[$form_field_key]) : '';
                    break;
                case 'textarea':
                    $new_form_fields[$form_field_key]['value'] = isset($form_fields[$form_field_key]) ?
                        sanitize_textarea_field($form_fields[$form_field_key]) : '';
                    break;
            }
        }

        $new_form_fields = array_values($new_form_fields);
        $submission = isset($_POST['submission']) ? sanitize_text_field($_POST['submission']) : '';
        $email = isset($_POST['email']) ? sanitize_text_field($_POST['email']) : '';
        $redirect = isset($_POST['redirect']) ? sanitize_url($_POST['redirect']) : '';
        $error = false;

        if ($submission === 'submission') {
            $form_title = isset($_POST['form_name']) ? sanitize_text_field($_POST['form_name']) : '';
            $id = wp_insert_post([
                'post_status' => 'publish',
                'post_title' => $form_title,
                'post_type' => Submissions::SUBMISSIONS_POST_TYPE,
                'post_name' => Submissions::SUBMISSIONS_POST_TYPE
            ]);

            if ($id) {
                if ($form_title == '') {
                    $id = intval($id);
                    wp_update_post([
                        'ID' => $id,
                        'post_title' => "Vertex Submission_{$id}"
                    ]);
                }

                $form_name = isset($_POST['form_name']) ? sanitize_text_field($_POST['form_name']) : '';

                if (trim($form_name))
                    update_post_meta($id, 'afeb_form_name', $form_name);

                update_post_meta($id, 'afeb_form_id', $this->form_id);
                update_post_meta($id, 'afeb_page_id', $this->page_id);
                update_post_meta($id, 'afeb_user_ip', $this->get_client_ip());
                update_post_meta($id, 'afeb_user_agent', sanitize_textarea_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])));
                update_post_meta($id, 'afeb_form_fields', $new_form_fields);
            } else {
                $error = true;
            }
        }

        if ($email === 'email') {
            if ($this->send_email($settings, $new_form_fields) === false) {
                $error = true;
            }
        }

        if ($error) {
            $this->err_msg = !empty($settings['error_message']) ?
                $settings['error_message'] : esc_html__('The operation was not successful.', 'addons-for-elementor-builder');
            setcookie('afeb_form_submit_error_' . $this->form_id, esc_html($this->err_msg), time() + 2);
        } else {
            $this->sucs_msg = !empty($settings['success_message']) ?
                $settings['success_message'] : esc_html__('The operation was successful.', 'addons-for-elementor-builder');
            setcookie('afeb_form_submit_success_' . $this->form_id, esc_html($this->sucs_msg), time() + 2);
        }

        if ($redirect != '') {
            wp_safe_redirect(esc_url_raw($redirect));
            exit();
        }

        if (isset($_SERVER['HTTP_REFERER'])) {
            wp_safe_redirect(esc_url_raw($_SERVER['HTTP_REFERER']));
            exit();
        }
    }

    public function _unstable_get_super_global_value($super_global, $key)
    {
        if (!isset($super_global[$key]))
            return null;

        if ($super_global === $_FILES) {
            $super_global[$key]['name'] = sanitize_file_name($super_global[$key]['name']);
            return $super_global[$key];
        }

        return wp_kses_post_deep(wp_unslash($super_global[$key]));
    }

    public function get_client_ip()
    {
        $server_ip_keys = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR',
        ];

        foreach ($server_ip_keys as $key) {
            $value = $this->_unstable_get_super_global_value($_SERVER, $key);
            if ($value && filter_var($value, FILTER_VALIDATE_IP))
                return $value;
        }

        // Fallback Local IP
        return '127.0.0.1';
    }

    public function send_email($settings = [], $form_fields = [])
    {
        $GLOBALS['afeb_form_fields'] = $form_fields;

        $content_type = isset($settings['email_content_type']) ?
            sanitize_text_field($settings['email_content_type']) : 'html';

        $line_break = $content_type == 'html' ? '<br>' : "\n";
        $email_content = isset($settings['email_content']) ?
            sanitize_textarea_field($settings['email_content']) : '[all-fields]';

        if (
            $email_content == '[all-fields]' ||
            str_contains($email_content, '[all-fields]')
        ) {
            $all_email_content = [];
            $replace_shortcode_with_value = function ($matches) {
                $field_id = $matches[1];

                foreach ($GLOBALS['afeb_form_fields'] as $form_field) {
                    $id = isset($form_field['_id']) ? $form_field['_id'] : '';

                    if ($id == $field_id) {
                        $value = isset($form_field['value']) ? $form_field['value'] : '';
                        return is_array($value) ? implode("\n",  $value) . "\n" : $value . "\n";
                    }
                }

                return '';
            };

            foreach ($GLOBALS['afeb_form_fields'] as $form_field) {
                $label = isset($form_field['label']) ? $form_field['label'] : '';
                $value = isset($form_field['value']) ? $form_field['value'] : '';

                $all_email_content[] = is_array($value) ? trim($label) . ': ' . implode("\n", $value) . "\n" : trim($label) . ': ' . $value . "\n";
            }

            $all_email_content = implode("\n", $all_email_content);
            $processed_message = str_replace('[all-fields]', $all_email_content, $email_content);
            $processed_message = preg_replace_callback(
                '/\[id="([^"]+)"\]/',
                $replace_shortcode_with_value,
                $processed_message
            );
        } else {
            $replace_shortcode_with_value = function ($matches) {
                $field_id = $matches[1];

                foreach ($GLOBALS['afeb_form_fields'] as $form_field) {
                    $id = isset($form_field['_id']) ? $form_field['_id'] : '';

                    if ($id == $field_id) {
                        $label = isset($form_field['label']) ? $form_field['label'] : '';
                        $value = isset($form_field['value']) ? $form_field['value'] : '';

                        return is_array($value) ? trim($label) . ': ' . implode("\n", $value) . "\n" : trim($label) . ': ' . $value . "\n";
                    }
                }

                return '';
            };

            $processed_message = preg_replace_callback(
                '/\[id="([^"]+)"\]/',
                $replace_shortcode_with_value,
                $email_content
            );
        }

        $meta_keys = isset($settings['form_metadata']) ?
            $settings['form_metadata'] : ['date', 'time', 'credit'];
        $meta_fields = [];

        foreach ($meta_keys as $metadata_type) {
            switch ($metadata_type) {
                case 'date':
                    $meta_fields['date'] = [
                        'title' => esc_html__('Date', 'addons-for-elementor-builder'),
                        'value' => date_i18n(get_option('date_format')),
                    ];
                    break;

                case 'time':
                    $meta_fields['time'] = [
                        'title' => esc_html__('Time', 'addons-for-elementor-builder'),
                        'value' => date_i18n(get_option('time_format')),
                    ];
                    break;

                case 'page_url':
                    $value = isset($_POST['referrer']) ? sanitize_url($_POST['referrer']) : '';
                    $meta_fields['page_url'] = [
                        'title' => esc_html__('Page URL', 'addons-for-elementor-builder'),
                        'value' => $value,
                    ];
                    break;

                case 'page_title':
                    $value = isset($_POST['referer_title']) ? sanitize_url($_POST['referer_title']) : '';
                    $meta_fields['page_title'] = [
                        'title' => esc_html__('Page Title', 'addons-for-elementor-builder'),
                        'value' => $value
                    ];
                    break;

                case 'user_agent':
                    $meta_fields['user_agent'] = [
                        'title' => esc_html__('User Agent', 'addons-for-elementor-builder'),
                        'value' => isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_textarea_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : '',
                    ];
                    break;

                case 'remote_ip':
                    $meta_fields['remote_ip'] = [
                        'title' => esc_html__('Remote IP', 'addons-for-elementor-builder'),
                        'value' => $this->get_client_ip(),
                    ];
                    break;

                case 'credit':
                    $meta_fields['credit'] = [
                        'title' => esc_html__('Powered by', 'addons-for-elementor-builder'),
                        'value' => esc_html__('Vertex Addons', 'addons-for-elementor-builder'),
                    ];
                    break;
            }
        }

        $email_meta = [];

        foreach ($meta_fields as $value)
            $email_meta[] = $value['title'] . ': ' . $value['value'];

        $fields = [
            'email_to' => isset($settings['email_to']) ?
                sanitize_email($settings['email_to']) : get_option('admin_email'),

            /* translators: %s: Site title. */
            'email_subject' => isset($settings['email_subject']) ?
                sanitize_text_field($settings['email_subject']) : sprintf(esc_html__('New message from "%s"', 'elementor-pro'), get_bloginfo('name')),

            'email_content' => $processed_message . $line_break . '-----' . $line_break . implode($line_break, $email_meta),

            'email_from_name' => isset($settings['email_from_name']) ?
                sanitize_text_field($settings['email_from_name']) : get_bloginfo('name'),

            'email_from' => isset($settings['email_from']) ?
                sanitize_email($settings['email_from']) : get_bloginfo('admin_email'),

            'email_reply_to' => isset($settings['email_reply_to']) ?
                sanitize_email($settings['email_reply_to']) : '',

            'email_to_cc' => isset($settings['email_to_cc']) ?
                $settings['email_to_cc'] : '',

            'email_to_bcc' => isset($settings['email_to_bcc']) ?
                $settings['email_to_bcc'] : '',
        ];

        $headers = sprintf('From: %s <%s>' . "\r\n", $fields['email_from_name'], $fields['email_from']);
        $headers .= sprintf('Reply-To: %s' . "\r\n", $fields['email_reply_to']);

        if ($content_type == 'html')
            $headers .= 'Content-Type: text/html; charset=UTF-8' . "\r\n";


        $cc_header = '';
        if (!empty($fields['email_to_cc']))
            $cc_header = 'Cc: ' . $fields['email_to_cc'] . "\r\n";

        $email_sent = wp_mail(
            $fields['email_to'],
            $fields['email_subject'],
            $fields['email_content'],
            $headers . $cc_header,
        );

        if (!empty($fields['email_to_bcc'])) {
            $bcc_emails = explode(',', $fields['email_to_bcc']);
            foreach ($bcc_emails as $bcc_email) {
                wp_mail(
                    trim($bcc_email),
                    $fields['email_subject'],
                    $fields['email_content'],
                    $headers,
                );
            }
        }

        return $email_sent ? true : false;
    }
}
