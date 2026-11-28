<?php

use PHPUnit\Framework\TestCase;

class EventRestApiTest extends TestCase {
    protected function setUp(): void {
        awecal_test_reset_meta();
    }

    public function test_event_posts_includes_configured_meta_and_omits_empty_fields() {
        $GLOBALS['__awecal_query_posts'] = [
            awecal_test_create_post(11, 'First Event'),
            awecal_test_create_post(12, 'Second Event'),
        ];
        update_post_meta(11, '_awecal_event_registration_url', 'https://example.com/register?event=11&ref=calendar');
        update_post_meta(11, '_awecal_announcement', 'Registration is open');
        update_post_meta(11, '_awecal_announcement_expiration', '2030-06-15 18:00:00');
        update_post_meta(12, '_awecal_event_registration_url', '');
        update_post_meta(12, '_awecal_announcement', '');
        update_post_meta(12, '_awecal_announcement_expiration', '');

        $request = new class {
            public function get_param($name) {
                return null;
            }
        };
        $posts = (new Awesome_Calendar_Events_Event_REST_API())->get_event_posts($request)->data;

        $this->assertCount(2, $posts);
        $this->assertSame('First Event', $posts[0]['title']);
        $this->assertSame('https://example.com/register?event=11&ref=calendar', $posts[0]['registration_url']);
        $this->assertSame('Registration is open', $posts[0]['announcement']);
        $this->assertSame('2030-06-15 18:00:00', $posts[0]['announcement_expiration']);
        $this->assertSame('Second Event', $posts[1]['title']);
        $this->assertArrayNotHasKey('registration_url', $posts[1]);
        $this->assertArrayNotHasKey('announcement', $posts[1]);
        $this->assertArrayNotHasKey('announcement_expiration', $posts[1]);
    }

    public function test_event_display_includes_meta_for_an_announcement_without_an_expiration() {
        awecal_test_create_post(21);
        update_post_meta(21, '_awecal_event_registration_url', 'https://example.com/register');
        update_post_meta(21, '_awecal_announcement', 'Registration is open');

        $response = (new Awesome_Calendar_Events_Event_REST_API())->get_event_display(['id' => 21])->data;

        $this->assertSame('https://example.com/register', $response['registration_url']);
        $this->assertSame('Registration is open', $response['announcement']);
        $this->assertArrayNotHasKey('announcement_expiration', $response);
    }
}
