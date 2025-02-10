jQuery(document).ready(function ($) {
    elementor.on("panel:init", function () {
        let afeb_extensionGoingup = function (newValue) {
            let attrs = this.model.attributes;
            let data = {
                afeb_gup_ic: attrs.afeb_gup_ic,
                afeb_gup_ttl_sh: attrs.afeb_gup_ttl_sh,
                afeb_gup_ttl: attrs.afeb_gup_ttl
            }

            $("#elementor-preview-iframe")[0].contentWindow.postMessage(data);
        }
        let changeHandler = ['afeb_gup_ic', 'afeb_gup_ttl_sh', 'afeb_gup_ttl'];
        $.each(changeHandler, function (i, value) {
            elementor.settings.page.addChangeCallback(value, afeb_extensionGoingup);
        });
    });

    $(document).off('change', 'select[data-setting="template_type"]')
        .on('change', 'select[data-setting="template_type"]', function () {
            $e.run('document/save/auto', {
                force: true,
                onSuccess: function () {
                    elementor.reloadPreview();
                    elementor.once('preview:loaded', () => {
                        $e.route('panel/page-settings/settings');
                    });
                }
            });
        });

    $(document).off('click', '.afeb-update-preview>button')
        .on('click', '.afeb-update-preview>button', function () {
            $e.run('document/save/auto', {
                force: true,
                onSuccess: function () {
                    elementor.dynamicTags.cleanCache();
                    let is_initial_document = elementor.config.initial_document.id === elementor.documents.getCurrentId();

                    if (is_initial_document) elementor.reloadPreview();
                    else $e.internal('editor/documents/attach-preview');
                }
            });
        });

    setInterval(function () {
        $(document).find('.elementor-control-display_condition_archive_advanced_section')
            .parent().find('.elementor-control-display_condition.elementor-control-type-repeater select[data-setting="conditon_group"]').val('archive').change();

        $(document).find('.elementor-control-display_condition_single_advanced_section')
            .parent().find('.elementor-control-display_condition.elementor-control-type-repeater select[data-setting="conditon_group"]').val('singular').change();
    }, 100);
});