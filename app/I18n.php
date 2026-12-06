<?php

namespace AFEB;

/**
 * "Vertex Addons for Elementor" I18N Class
 *
 * @class I18n
 * @version 1.0.0
 */
class I18n extends Base
{
    private const DOMAIN = 'addons-for-elementor-builder';

    /**
     * Initialize "Vertex Addons for Elementor" I18N
     *
     * @since 1.0.0
     */
    public function init()
    {
        add_filter('override_load_textdomain', [$this, 'load_language_override'], 10, 4);
        add_action('init', [$this, 'load_languages'], 0);
    }

    /**
     * Load plugin languages
     *
     * @since 1.0.0
     */
    public function load_languages()
    {
        load_plugin_textdomain(self::DOMAIN, false, dirname(AFEB_BASENAME) . '/i18n/languages');

        $override = $this->get_language_override(determine_locale());
        if (is_readable($override))
        {
            load_textdomain(self::DOMAIN, $override);
        }
    }

    /**
     * Honor the legacy override if WordPress loads its language pack before init.
     */
    public function load_language_override($loaded, $domain, $mofile, $locale = null)
    {
        if ($loaded || $domain !== self::DOMAIN)
        {
            return $loaded;
        }

        $override = $this->get_language_override($locale ?: determine_locale());
        if (wp_normalize_path($mofile) !== wp_normalize_path($override) && is_readable($override))
        {
            return load_textdomain($domain, $override, $locale);
        }

        return $loaded;
    }

    private function get_language_override($locale)
    {
        $locale = apply_filters('afeb/i18n/locale', $locale, self::DOMAIN);
        return WP_LANG_DIR . '/' . self::DOMAIN . '-' . $locale . '.mo';
    }
}
