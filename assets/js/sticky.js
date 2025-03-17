(function ($, elementor) {

    'use strict';

    let afeb_Sticky = {
        init: function () {
            $(document).ready(function () {
                let sticky_objects = $('.afeb-sticky-yes');

                sticky_objects.each(function () {
                    let $this = $(this);
                    let $container = $this.find('>.elementor-widget-container');
                    let offset = 0;
                    let settings = $this.data('settings');
                    let device_mode = elementorFrontend.getCurrentDeviceMode();

                    if ($container.length == 0)
                        $container = $this;

                    if (device_mode == 'tablet') {
                        offset = typeof settings.top_spacing_tablet !== undefined ?
                            settings.top_spacing_tablet : 0;
                    } else if (device_mode == 'mobile') {
                        offset = typeof settings.top_spacing_mobile !== undefined ?
                            settings.top_spacing_mobile : 0;
                    } else {
                        offset = typeof settings.top_spacing !== undefined ?
                            settings.top_spacing : 0;
                    }

                    VertexAddonsSticky($container, {
                        to: 'top',
                        offset: offset,
                        effectsOffset: 0,
                        classes: {
                            sticky: 'afeb-sticky',
                            stickyActive: 'afeb-sticky-active',
                            stickyEffects: 'afeb-sticky-effects',
                            spacer: 'afeb-sticky-spacer',
                        },
                        isRTL: elementorFrontend.config.is_rtl,
                        handleScrollbarWidth: elementorFrontend.isEditMode(),
                    });
                });
            });
        },
    }

    afeb_Sticky.init();

}(jQuery, window.elementorFrontend));