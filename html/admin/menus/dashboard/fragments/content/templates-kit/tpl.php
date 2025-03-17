<?php

use AFEB\Base;
use AFEB\TemplatesKit;

if (!defined('ABSPATH')) {
    exit;
}
?>
<!-- Start Search Elements Section -->
<div class="afeb-space afeb-mr-20"></div>
<div class="afeb-row">
    <div class="afeb-col-lg-4"></div>
    <div class="afeb-col-lg-4">
        <div class="afeb-elements-heading">
            <h2 class=""><?php echo esc_html_e('What type of website are you building?', 'addons-for-elementor-builder'); ?></h2>
        </div>
        <!-- <div class="afeb-elements-search-section">
            <span class="afeb-elements-search-input-icon fa fa-search"></span>
            <input class="afeb-elements-search-input" type="text" placeholder="<?php esc_html_e('Search the demos', 'addons-for-elementor-builder'); ?>">
        </div> -->
    </div>
    <div class="afeb-col-lg-4"></div>
</div>
<div class="afeb-space afeb-mr-20"></div>
<!-- End Search Elements Section -->

<!-- Start Elements Section -->
<div class="afeb-row">
    <?php
    $count = 0;
    $kits = TemplatesKit::kits();
    $sorted_kits = [];

    foreach ($kits as $slug => $kit) {
        foreach ($kit as $version => $data)
            $sorted_kits[$slug . '-' . $version] = $data;
    }

    // Sort by Priority
    uasort($sorted_kits, function ($item1, $item2) {
        if ($item1['priority'] == $item2['priority']) return 0;
        return $item1['priority'] < $item2['priority'] ? -1 : 1;
    });

    foreach ($sorted_kits as $kit_id => $data):
        $data_plugins = !empty($data['plugins']) ? "data-plugins='" . esc_attr(wp_json_encode($data['plugins'])) . "'" : '';
    ?>
        <!-- Start Element Section -->
        <div class="afeb-element-search-section afeb-col-lg-4 <?php echo $count > 2 ? 'afeb-mr-top-20' : ''; ?>">
            <div class="afeb-box-section afeb-element-section afeb-template-kit-section afeb-template-kit-section-<?php echo esc_attr($kit_id) ?>" <?php echo $data_plugins; ?>>
                <div class="afeb-box-header">
                    <span class="afeb-loader fa fa-spin fa-spinner"></span>
                    <img src="<?php echo esc_url(Base::AFEB_URL . '/' . 'wp-content/uploads/templates-kit/' . $kit_id . '/home.webp'); ?>">
                </div>
                <div class="afeb-box-body">
                    <h3 class="afeb-element-search-text"><?php echo esc_html($data['name']); ?></h3>
                    <h5><?php echo esc_html($data['description']); ?></h5>
                    <div class="afeb-template-kit-btns">

                        <a class="afeb-template-kit-preview-btn" href="<?php echo esc_url(Base::AFEB_DEMO_URL . '/' . $kit_id); ?>" target="_blank">
                            <?php esc_html_e('Preview', 'addons-for-elementor-builder'); ?>
                            <span class="fa fa-eye"></span>
                        </a>

                        <button class="afeb-template-kit-import-btn">
                            <?php esc_html_e('Import', 'addons-for-elementor-builder'); ?>
                            <span class="fa fa-download"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Element Section -->
    <?php
        $count++;
    endforeach;
    ?>
</div>
<!-- End Elements Section -->
<?php $this->get_template_part(__DIR__ . '/dialogs/import'); ?>