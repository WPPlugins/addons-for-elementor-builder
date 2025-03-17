jQuery(function ($) {
    'use strict';

    if (typeof elementor != 'undefined' && elementor.hooks) {
        elementor.hooks.addAction('panel/open_editor/widget/afeb_form_builder', function (panel, model, view) {

            elementor.channels.editor.on('section:activated', function (sectionName, editor) {
                update_dynamic_options(view);
            });

            view.listenTo(view.model.get('settings').get('form_fields'), 'add change remove', function (e) {
                update_dynamic_options(view);
            });

            function update_dynamic_options() {
                let form_fields_model = view.model.get('settings').get('form_fields');
                let options = { 'none': 'None' };
                let prev_field_id;

                form_fields_model.each(function (field, index) {
                    let field_label = field.get('field_label');
                    let field_id = field.get('field_id');

                    if (prev_field_id == field_id) {
                        $('#elementor-panel').find(':input[value=' + field.attributes._id + ']').closest('.elementor-repeater-fields').find(':input[data-setting="field_id"]').val(field.attributes._id);
                        $('#elementor-panel').find(':input[value=' + field.attributes._id + ']').closest('.elementor-repeater-fields').find('.afeb-form-field-shortcode').val('id=["' + field.attributes._id + '"]');
                        field.attributes.field_id = field.attributes._id;
                    }

                    prev_field_id = field_id;

                    if (!field_id) {
                        $('#elementor-panel').find(':input[value=' + field.attributes._id + ']').closest('.elementor-repeater-fields').find(':input[data-setting="field_id"]').val(field.attributes._id);
                        $('#elementor-panel').find(':input[value=' + field.attributes._id + ']').closest('.elementor-repeater-fields').find('.afeb-form-field-shortcode').val('id=["' + field.attributes._id + '"]');
                        field.attributes.field_id = field.attributes._id;
                    }

                    options[field_id] = field_label;
                });
            };

            // Change the selector below to match the field_id field in your repeater
            const custom_id_field_selector = 'input[data-setting="field_id"]';

            // Change the selector below to match the shortcode field in your repeater
            const shortcode_field_selector = '.afeb-form-field-shortcode';

            // Listen for changes in the field_id field
            $('#elementor-panel').on('input', custom_id_field_selector, function () {

                // Get the new field_id value
                const new_field_id = $(this).val();

                // Find the corresponding shortcode field in the same repeater item
                const shortcode_field = $(this).closest('.elementor-repeater-fields').find(shortcode_field_selector);

                // Update the shortcode with the new field_id value
                let updated_shortcode;
                const current_shortcode = shortcode_field.val();
                const match = current_shortcode.match(/\[id="[^"]*"\]/);

                if (match) updated_shortcode = current_shortcode.replace(match[0], `[id="${new_field_id}"]`);
                else updated_shortcode = `[id="${new_field_id}"]`;

                // Set the updated shortcode in the shortcode field
                shortcode_field.val(updated_shortcode);
            });
        });
    }
});

(function ($, elementor) {
    'use strict';
    let afeb_widgetFormBuilder = function ($scope, $) {

        var afeb_form_content = {};
        var afeb_current_tab = 0;

        let init = function ($scope, $) {
            $scope.find('.afeb-button').on('click', function (e) {
                e.preventDefault();

                afeb_form_content = {};
                create_form_content($scope);

                if (validate_form($scope))
                    $(this).closest('form').trigger('submit');
            });
        }

        let create_form_content = function ($scope) {
            $scope.find(
                '.afeb-form-field,' +
                '.afeb-form-field-type-radio,' +
                '.afeb-form-field-type-checkbox,' +
                '.afeb-step-input'
            ).each(function () {
                let label = $(this).prev('label') ? $(this).prev('label').text().trim() : '';

                if ($(this).prop('tagName').toLowerCase() !== 'textarea') {
                    if ($(this).hasClass('afeb-select-wrap')) {
                        let selectValue = Array.isArray($(this).find('select').val()) ?
                            $(this).find('select').val().join(', ') : $(this).find('select').val();

                        afeb_form_content[$(this).find('select').attr('id').replace('-', '_')] = ['select', selectValue, label];
                    } else if ($(this).hasClass('afeb-form-field-type-radio') ||
                        $(this).hasClass('afeb-form-field-type-checkbox')) {
                        let array_values = [];
                        let checked_field = $(this).find('input');
                        let type = $(this).hasClass('afeb-form-field-type-radio') ?
                            'radio' : 'checkbox';
                        let input_label = $(this).find('.afeb-form-field-label').text().trim();

                        checked_field.each(function () {
                            array_values.push([$(this).val(), $(this).is(':checked'), $(this).attr('name'), $(this).attr('id')]);
                        });

                        if (checked_field.length > 0)
                            afeb_form_content[$(this).find('.afeb-form-field-option').data('key').replace('-', '_')] = [type, array_values, input_label];
                    } else if ($(this).hasClass('afeb-step-input')) {
                        afeb_form_content[$(this).attr('id').replace('-', '_')] = [$(this).attr('type'), '', $(this).val(), label];
                    } else {
                        afeb_form_content[$(this).attr('id').replace('-', '_')] = [$(this).attr('type'), $(this).val(), label];
                    }
                } else {
                    afeb_form_content[$(this).attr('id').replace('-', '_')] = [$(this).prop('tagName').toLowerCase(), $(this).val(), label];
                }
            });
        }

        let validate_form = function ($scope) {
            let valid = true;
            let step_tab = $scope.find(".afeb-step-tab");
            let types = ['text', 'email', 'password', 'file', 'url', 'tel', 'number', 'date', 'datetime-local', 'time', 'week', 'month', 'color']; // radio checkbox ?

            if (!(step_tab.length > 0)) {
                step_tab = $scope.find('.afeb-form-fields-wrap');
                afeb_current_tab = 0;
            }

            step_tab.eq(afeb_current_tab).find('input, select, textarea').each(function () {
                let type = $(this).attr('type');
                let required_field = $(this).closest('.afeb-field-group').find('.afeb-form-field').attr('required') === 'required' ||
                    $(this).closest('.afeb-field-group').find('.afeb-form-field-textual').attr('required') === 'required';

                if (type !== undefined && $.inArray(type, types) !== -1 && $(this).val() === '' && required_field) {
                    $(this).addClass("afeb-form-error");
                    valid = false;
                } else if (type === 'radio' || type === 'checkbox') {
                    let required_option = $(this).closest('.afeb-field-group').find('.afeb-form-field-option input').attr('required') === 'required';

                    if (required_option && step_tab.eq(afeb_current_tab).find('input[type="' + type + '"]:checked').length === 0) {
                        $(this).addClass("afeb-form-error");
                        valid = false;
                    }
                } else if (required_field && this.tagName === 'SELECT' && $(this).val().trim() === '') {
                    $(this).closest('.afeb-select-wrap').addClass('afeb-form-error-wrap');
                    $(this).addClass("afeb-form-error");
                    valid = false;
                } else if (required_field && this.tagName === 'TEXTAREA' && $(this).val().trim() === '') {
                    $(this).addClass("afeb-form-error");
                    valid = false;
                }
            });

            if (!valid) {
                step_tab.eq(afeb_current_tab).find('.afeb-form-error, .afeb-form-error-wrap').each(function () {
                    if (!($(this).closest('.afeb-field-group').find('.afeb-submit-error').length > 0)) {
                        if ($(this).is('select') || $(this).attr('type') === 'radio' || $(this).attr('type') === 'checkbox') {
                            $(this).closest('.afeb-field-group').append('<p class="afeb-submit-error">Please fill out this field</p>');
                        } else {
                            $(this).closest('.afeb-field-group').append('<p class="afeb-submit-error">Please fill out this field</p>');
                        }
                    }
                });
            }

            if (valid) {
                $scope.find(".afeb-step").eq(afeb_current_tab).addClass("afeb-step-finish");
            } else {
                if ($scope.find(".afeb-step").eq(afeb_current_tab).hasClass('afeb-step-finish'))
                    $scope.find(".afeb-step").eq(afeb_current_tab).removeClass('afeb-step-finish');
            }

            return valid;
        }

        init($scope, $);
    };

    jQuery(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/afeb_form_builder.default', afeb_widgetFormBuilder);
    });

}(jQuery, window.elementorFrontend));