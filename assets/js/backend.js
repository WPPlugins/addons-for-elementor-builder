jQuery(document).ready(function ($) {
    $(document).off('keyup', '.afeb-elements-search-input')
        .on('keyup', '.afeb-elements-search-input', function () {
            let filter = $(this).val();

            $('.afeb-element-search-section').each(function () {
                if ($(this).find('.afeb-element-search-text').text().trim().search(new RegExp(filter, 'i')) < 0) {
                    $(this).fadeOut(150);
                } else {
                    $(this).fadeIn(150);
                }
            });
        });
    $(document).off('click', '.afeb-elements-activate-all-btn')
        .on('click', '.afeb-elements-activate-all-btn', function () {
            $('.afeb-element-status').removeClass('afeb-element-status-deactive');
            $('.afeb-element-checkbox-box').removeClass('afeb-deactive-checkbox');
            $('.afeb-element-section .afeb-checkbox').prop('checked', true);
        });
    $(document).off('click', '.afeb-elements-deactivate-all-btn')
        .on('click', '.afeb-elements-deactivate-all-btn', function () {
            $('.afeb-element-status').addClass('afeb-element-status-deactive');
            $('.afeb-element-checkbox-box').addClass('afeb-deactive-checkbox');
            $('.afeb-element-section .afeb-checkbox').prop('checked', false);
        });
    $(document).off('change', '.afeb-element-checkbox-box .afeb-checkbox')
        .on('change', '.afeb-element-checkbox-box .afeb-checkbox', function () {
            if ($(this).is(':checked')) {
                $(this).parent().removeClass('afeb-deactive-checkbox');
                $(this).parent().parent().parent().find('.afeb-element-status').removeClass('afeb-element-status-deactive');
            } else {
                $(this).parent().addClass('afeb-deactive-checkbox');
                $(this).parent().parent().parent().find('.afeb-element-status').addClass('afeb-element-status-deactive');
            }
        });

    // ==== Popup Builder ==== \\
    $(".page-title-action[href$='post_type=afeb-popup']").removeAttr('href').attr({ id: 'afeb-create-new-popup' });
    $(document).off('click', '#afeb-create-new-popup')
        .on('click', '#afeb-create-new-popup', function (e) {
            e.preventDefault();
            let body = $('.afeb-body');
            if (!body.hasClass('ui-dialog-show'))
                $('.afeb-body').addClass('ui-dialog-show');

            $('input[name="afeb_new_popup_name"]').val('');
            $('.afeb-new-popup-msg').remove();
            $('#afeb-new-popup-dialog').dialog('open');

        });
    $(document).off('click', '#afeb-new-popup-dialog>button')
        .on('click', '#afeb-new-popup-dialog>button', function (e) {
            e.preventDefault();

            let $this = $(this);
            let loading = $this.find('>span');

            if (loading.css('display') != 'none') return;

            let name_input = $('input[name="afeb_new_popup_name"]').val();

            $this.parent().find('.afeb-new-popup-msg').remove();
            loading.css('display', 'inline-block');
            $.ajax({
                url: AFEB.ajax_url, type: 'POST',
                data: {
                    action: 'afeb_create_popup', nonce: AFEB.nonce, data: { name: name_input }
                },
                success: function (res) {
                    loading.css('display', 'none');
                    if (res.success) {
                        $this.after('<h4 class="afeb-new-popup-msg afeb-sucs">' + res.data.message + '</h4>');
                        setTimeout(function () {
                            window.location.href = res.data.redirect;
                        }, 100);
                    } else $this.after('<h4 class="afeb-new-popup-msg afeb-err">' + res.data.message + '</h4>');
                },
                error: function () {
                    loading.css('display', 'none');
                    $this.after('<h4 class="afeb-new-popup-msg afeb-err">' + $this.data('err-msg') + '</h4>');
                },
            });
        });
    $(document).off('keypress', '.afeb-new-popup-name>input')
        .on('keypress', '.afeb-new-popup-name>input', function (e) {
            if (e.originalEvent.keyCode == 13)
                $('#afeb-new-popup-dialog>button').click();
        });
    $(document).off('input', '.afeb-new-popup-name>input')
        .on('input', '.afeb-new-popup-name>input', function (e) {
            if ($(this).val().trim() != '')
                $(this).parent().parent().find('.afeb-new-popup-msg').remove();
        });
});