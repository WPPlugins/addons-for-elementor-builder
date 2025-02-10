(function ($, elementor) {
    'use strict';
    let afeb_widgetDynamicGridCarousel = function ($scope, $) {
        let init = function ($scope, $) {
            let carousel_items = $('.afeb-dynamic-carousel .afeb-dynamic-grid-carousel-items');

            if (carousel_items.find('>div.afeb-error').length !== 0)
                return;

            let carousel_item_styles = carousel_items.find('>style').html();

            carousel_items.find('>style').remove();
            $('head').append('<style>' + carousel_item_styles + '</style>');
            carousel_items.slick();
        }

        init($scope, $);
    }

    jQuery(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/afeb_dynamic_grid_carousel.default', afeb_widgetDynamicGridCarousel);
    });
}(jQuery, window.elementorFrontend));
