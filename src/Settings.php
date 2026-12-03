<?php

/**
 * Settings.php
 *
 * @author Your Name <username@example.com>
 * @license GPL-2.0-or-later http://www.gnu.org/licenses/gpl-2.0.txt
 * @link https://example.com/plugin-name
 */

declare(strict_types=1);

namespace Company\WordPress\PluginName;

use function __;
use function add_action;
use function add_options_page;
use function add_settings_field;
use function add_settings_section;
use function checked;
use function current_user_can;
use function do_settings_sections;
use function esc_attr;
use function esc_html__;
use function esc_textarea;
use function get_option;
use function register_setting;
use function sanitize_text_field;
use function sanitize_textarea_field;
use function selected;
use function settings_errors;
use function settings_fields;
use function submit_button;

/**
 * Settings API examples, stored together in one WordPress option.
 */
final class Settings
{
    public const OPTION_NAME = 'plugin_slug_settings';

    private const PAGE_SLUG = 'plugin-slug';

    public function register(): void
    {
        add_action('admin_menu', [$this, 'addPage'], 10, 0);
        add_action('admin_init', [$this, 'registerSettings'], 10, 0);
    }

    public function addPage(): void
    {
        add_options_page(
            __('Plugin Name settings', 'plugin-slug'),
            __('Plugin Name', 'plugin-slug'),
            'manage_options',
            self::PAGE_SLUG,
            [$this, 'renderPage']
        );
    }

    public function registerSettings(): void
    {
        register_setting(
            self::OPTION_NAME,
            self::OPTION_NAME,
            [
                'type' => 'array',
                'sanitize_callback' => [$this, 'sanitize'],
                'default' => $this->sanitize([]),
            ]
        );

        add_settings_section(
            'examples',
            __('Example settings', 'plugin-slug'),
            '__return_false',
            self::PAGE_SLUG
        );

        $fields = [
            'title' => [__('Title', 'plugin-slug'), 'renderTextField'],
            'limit' => [__('Item limit', 'plugin-slug'), 'renderNumberField'],
            'message' => [__('Message', 'plugin-slug'), 'renderTextareaField'],
            'enabled' => [__('Enable feature', 'plugin-slug'), 'renderCheckboxField'],
            'style' => [__('Appearance', 'plugin-slug'), 'renderSelectField'],
        ];

        foreach ($fields as $name => [$title, $callback]) {
            add_settings_field(
                $name,
                $title,
                [$this, $callback],
                self::PAGE_SLUG,
                'examples',
                ['label_for' => sprintf('plugin-slug-%s', $name)]
            );
        }
    }

    /**
     * @return array{title: string, limit: int, message: string, enabled: bool, style: string}
     */
    public function sanitize(mixed $input): array
    {
        $input = is_array($input) ? $input : [];
        $limit = filter_var($input['limit'] ?? 10, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return [
            'title' => is_string($input['title'] ?? null) ? sanitize_text_field($input['title']) : '',
            'limit' => $limit === false ? 10 : $limit,
            'message' => is_string($input['message'] ?? null) ? sanitize_textarea_field($input['message']) : '',
            'enabled' => in_array($input['enabled'] ?? false, [true, 1, '1'], true),
            'style' => in_array($input['style'] ?? '', ['light', 'dark'], true) ? $input['style'] : 'light',
        ];
    }

    /**
     * Read saved settings with defaults for missing or invalid values.
     *
     * @return array{title: string, limit: int, message: string, enabled: bool, style: string}
     */
    public function get(): array
    {
        return $this->sanitize(get_option(self::OPTION_NAME, []));
    }

    public function renderPage(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        printf('<div class="wrap"><h1>%s</h1>', esc_html__('Plugin Name settings', 'plugin-slug'));
        settings_errors();
        printf('<form action="options.php" method="post">');
        settings_fields(self::OPTION_NAME);
        do_settings_sections(self::PAGE_SLUG);
        submit_button();
        printf('</form></div>');
    }

    public function renderTextField(): void
    {
        printf(
            '<input class="regular-text" id="plugin-slug-title" name="%s[title]" type="text" value="%s">',
            esc_attr(self::OPTION_NAME),
            esc_attr($this->get()['title'])
        );
    }

    public function renderNumberField(): void
    {
        printf(
            '<input class="small-text" id="plugin-slug-limit" name="%s[limit]"
                type="number" min="1" step="1" value="%s">',
            esc_attr(self::OPTION_NAME),
            esc_attr((string) $this->get()['limit'])
        );
    }

    public function renderTextareaField(): void
    {
        printf(
            '<textarea class="large-text" id="plugin-slug-message" name="%s[message]" rows="4">%s</textarea>',
            esc_attr(self::OPTION_NAME),
            esc_textarea($this->get()['message'])
        );
    }

    public function renderCheckboxField(): void
    {
        printf(
            '<input id="plugin-slug-enabled" name="%s[enabled]" type="checkbox" value="1" %s>',
            esc_attr(self::OPTION_NAME),
            checked($this->get()['enabled'], true, false)
        );
    }

    public function renderSelectField(): void
    {
        printf(
            '<select id="plugin-slug-style" name="%1$s[style]">
                <option value="light" %2$s>%3$s</option>
                <option value="dark" %4$s>%5$s</option></select>',
            esc_attr(self::OPTION_NAME),
            selected($this->get()['style'], 'light', false),
            esc_html__('Light', 'plugin-slug'),
            selected($this->get()['style'], 'dark', false),
            esc_html__('Dark', 'plugin-slug')
        );
    }
}
