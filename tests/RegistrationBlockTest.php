<?php

use PHPUnit\Framework\TestCase;

class RegistrationBlockTest extends TestCase {
    protected function setUp(): void {
        awecal_test_reset_meta();
    }

    protected function tearDown(): void {
        unset($GLOBALS['post'], $GLOBALS['__awecal_patterns']);
    }

    public function test_register_button_uses_block_post_context_and_escapes_href() {
        $GLOBALS['post'] = awecal_test_create_post(20);
        update_post_meta(20, '_awecal_event_registration_url', 'https://example.com/wrong-event');
        update_post_meta(21, '_awecal_event_registration_url', 'https://example.com/register?event=21&ref=calendar');
        $block = new Awesome_Calendar_Events_Register_Button();

        $html = $block->render([], '', (object) ['context' => ['postId' => 21]]);
        $this->assertStringContainsString('href="https://example.com/register?event=21&amp;ref=calendar"', $html);
        $this->assertStringContainsString('>Register</a>', $html);
        $this->assertStringContainsString('href="https://example.com/wrong-event"', $block->render([]));
    }

    public function test_register_button_is_hidden_without_a_valid_url() {
        $block = new Awesome_Calendar_Events_Register_Button();
        $this->assertSame('', $block->render([]));

        $context = (object) ['context' => ['postId' => 21]];
        $this->assertSame('', $block->render([], '', $context));

        update_post_meta(21, '_awecal_event_registration_url', 'javascript:alert(1)');
        $this->assertSame('', $block->render([], '', $context));
    }

    public function test_register_button_renders_custom_plain_text_and_falls_back_when_cleared() {
        $post = awecal_test_create_post(21);
        update_post_meta($post->ID, '_awecal_event_registration_url', 'https://example.com/register');
        $block = new Awesome_Calendar_Events_Register_Button();
        $context = (object) ['context' => ['postId' => $post->ID]];

        $html = $block->render(['text' => 'Reserve a spot &amp; <strong>bring a guest</strong>'], '', $context);
        $this->assertStringContainsString('href="https://example.com/register">Reserve a spot &amp; bring a guest</a>', $html);

        $html = $block->render(['text' => '  '], '', $context);
        $this->assertStringContainsString('>Register</a>', $html);
    }

    public function test_registration_pattern_places_add_to_calendar_before_register() {
        (new Awesome_Calendar_Events_Block_Patterns())->register_patterns();
        $original = $GLOBALS['__awecal_patterns']['awesome-calendar-events/event-details']['content'];
        $pattern = $GLOBALS['__awecal_patterns']['awesome-calendar-events/event-details-with-registration'];

        $this->assertSame('Event Details with Registration', $pattern['title']);
        $details = strstr($original, '<!-- wp:buttons -->', true);
        $this->assertStringStartsWith($details . '<!-- wp:awesome-calendar-events/add-to-calendar -->', $pattern['content']);
        $this->assertSame(1, substr_count($pattern['content'], '<!-- wp:buttons -->'));
        $this->assertMatchesRegularExpression(
            '~<!-- wp:buttons -->\s*<div class="wp-block-buttons"><!-- wp:button .*?<!-- /wp:button -->\s*<!-- wp:awesome-calendar-events/register /--></div>\s*<!-- /wp:buttons -->\s*<!-- /wp:awesome-calendar-events/add-to-calendar -->$~s',
            $pattern['content']
        );
        $this->assertStringContainsString('"className":"is-style-outline"', $pattern['content']);
        $this->assertStringContainsString('class="wp-block-button is-style-outline"', $pattern['content']);
        $this->assertStringContainsString('href="#add-to-calendar"', $pattern['content']);
        $this->assertStringContainsString('is-style-add-to-calendar', $original);
    }
}
