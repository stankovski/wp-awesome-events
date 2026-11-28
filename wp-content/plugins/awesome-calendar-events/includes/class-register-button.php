<?php
/**
 * Standalone Register block and its button child.
 */

if (!defined('ABSPATH')) { exit; }

class Awesome_Calendar_Events_Register_Button {
    public function __construct() {
        if (!function_exists('register_block_type')) {
            return;
        }

        wp_register_script(
            'awesome-calendar-events-register-button',
            AWESOME_CALENDAR_EVENTS_PLUGIN_URL . 'assets/js/register-button.js',
            ['wp-blocks', 'wp-element', 'wp-i18n', 'wp-block-editor'],
            AWESOME_CALENDAR_EVENTS_VERSION,
            true
        );

        register_block_type('awesome-calendar-events/registration', [
            'api_version' => 3,
            'editor_script' => 'awesome-calendar-events-register-button',
            'category' => 'awesome-calendar-events',
            'title' => __('Register', 'awesome-calendar-events'),
            'description' => __('Adds a Buttons group with a link to the event registration URL.', 'awesome-calendar-events'),
            'supports' => ['html' => false],
        ]);

        register_block_type('awesome-calendar-events/register', [
            'api_version' => 3,
            'editor_script' => 'awesome-calendar-events-register-button',
            'style' => wp_style_is('wp-block-button', 'registered') ? 'wp-block-button' : 'wp-block-library',
            'category' => 'awesome-calendar-events',
            'title' => __('Register', 'awesome-calendar-events'),
            'description' => __('Links to the registration URL in the post’s event settings.', 'awesome-calendar-events'),
            'attributes' => [
                'text' => ['type' => 'string', 'role' => 'content'],
            ],
            'parent' => ['core/buttons'],
            'supports' => ['html' => false],
            'uses_context' => ['postId'],
            'render_callback' => [$this, 'render'],
        ]);
    }

    public function render($attributes, $content = '', $block = null) {
        $post_id = $block->context['postId'] ?? get_the_ID();
        if (!$post_id) {
            return '';
        }

        $url = Awesome_Calendar_Events_Event_Meta::sanitize_registration_url(
            awecal_get_post_meta($post_id, '_awecal_event_registration_url', true)
        );
        $href = esc_url($url, ['http', 'https']);
        if ($href === '') {
            return '';
        }

        $label = wp_strip_all_tags($attributes['text'] ?? '');
        if ($label === '') {
            $label = __('Register', 'awesome-calendar-events');
        }

        return sprintf(
            '<div %1$s><a class="wp-block-button__link wp-element-button" href="%2$s">%3$s</a></div>',
            get_block_wrapper_attributes(['class' => 'wp-block-button']),
            $href,
            esc_html($label)
        );
    }
}
