<?php

defined('ABSPATH') || exit;

declare(strict_types=1);

namespace WPZylos\Framework\Mail\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WPZylos\Framework\Mail\Mailable;

/**
 * Tests for the Mailable class.
 */
class MailableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        global $wpzylos_test_last_mail;
        $wpzylos_test_last_mail = null;
    }

    public function test_basic_email_can_be_built(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('Test Subject')
            ->greeting('Hello!')
            ->line('This is a test.')
            ->build();

        $this->assertSame(['user@example.com'], $result['to']);
        $this->assertSame('Test Subject', $result['subject']);
        $this->assertNotEmpty($result['message']);
        $this->assertIsArray($result['headers']);
        $this->assertIsArray($result['attachments']);
    }

    public function test_to_accepts_multiple_recipients(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('a@example.com')
            ->to(['b@example.com', 'c@example.com'])
            ->subject('Multi')
            ->build();

        $this->assertSame(['a@example.com', 'b@example.com', 'c@example.com'], $result['to']);
    }

    public function test_cc_and_bcc_added_as_headers(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->cc('cc@example.com')
            ->bcc('bcc@example.com')
            ->subject('CC Test')
            ->line('Body')
            ->build();

        $this->assertContains('Cc: cc@example.com', $result['headers']);
        $this->assertContains('Bcc: bcc@example.com', $result['headers']);
    }

    public function test_from_and_reply_to_headers(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->from('sender@example.com', 'Sender Name')
            ->replyTo('reply@example.com')
            ->subject('Headers Test')
            ->line('Body')
            ->build();

        $this->assertContains('From: Sender Name <sender@example.com>', $result['headers']);
        $this->assertContains('Reply-To: reply@example.com', $result['headers']);
    }

    public function test_from_without_name(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->from('sender@example.com')
            ->subject('From Test')
            ->line('Body')
            ->build();

        $this->assertContains('From: sender@example.com', $result['headers']);
    }

    public function test_html_body_takes_priority(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('HTML')
            ->html('<h1>Hello</h1>')
            ->text('Fallback text')
            ->build();

        $this->assertSame('<h1>Hello</h1>', $result['message']);
    }

    public function test_text_body_used_when_no_html(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('Plain')
            ->text('Plain text content')
            ->build();

        $this->assertSame('Plain text content', $result['message']);
    }

    public function test_greeting_renders_in_body(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('Greeting')
            ->greeting('Hello World!')
            ->line('Content here.')
            ->build();

        $this->assertStringContainsString('Hello World!', $result['message']);
        $this->assertStringContainsString('Content here.', $result['message']);
    }

    public function test_action_button_renders(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('Action')
            ->action('Click Here', 'https://example.com')
            ->build();

        $this->assertStringContainsString('Click Here', $result['message']);
        $this->assertStringContainsString('https://example.com', $result['message']);
    }

    public function test_attachments_are_collected(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('Attach')
            ->line('See attached.')
            ->attach('/path/to/file.pdf')
            ->attach('/path/to/other.zip')
            ->build();

        $this->assertSame(['/path/to/file.pdf', '/path/to/other.zip'], $result['attachments']);
    }

    public function test_custom_headers_are_added(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('Custom')
            ->header('X-Priority', '1')
            ->header('X-Mailer', 'WPZylos')
            ->line('Content')
            ->build();

        $this->assertContains('X-Priority: 1', $result['headers']);
        $this->assertContains('X-Mailer: WPZylos', $result['headers']);
    }

    public function test_content_type_header_set_for_html(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('CT')
            ->html('<p>HTML</p>')
            ->build();

        $this->assertContains('Content-Type: text/html; charset=UTF-8', $result['headers']);
    }

    public function test_content_type_header_set_for_lines(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('CT Lines')
            ->line('A line of text')
            ->build();

        $this->assertContains('Content-Type: text/html; charset=UTF-8', $result['headers']);
    }

    public function test_empty_body_returns_empty_string(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('Empty')
            ->build();

        $this->assertSame('', $result['message']);
    }

    public function test_send_calls_wp_mail(): void
    {
        global $wpzylos_test_last_mail;

        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('Send Test')
            ->greeting('Hi!')
            ->line('Testing send.')
            ->send();

        $this->assertTrue($result);
        $this->assertNotNull($wpzylos_test_last_mail);
        $this->assertSame(['user@example.com'], $wpzylos_test_last_mail['to']);
        $this->assertSame('Send Test', $wpzylos_test_last_mail['subject']);
    }

    public function test_get_subject_returns_subject(): void
    {
        $mailable = new Mailable();
        $mailable->subject('My Subject');

        $this->assertSame('My Subject', $mailable->getSubject());
    }

    public function test_get_to_returns_recipients(): void
    {
        $mailable = new Mailable();
        $mailable->to('a@example.com')->to('b@example.com');

        $this->assertSame(['a@example.com', 'b@example.com'], $mailable->getTo());
    }

    public function test_component_body_wraps_in_html_layout(): void
    {
        $mailable = new Mailable();
        $result = $mailable
            ->to('user@example.com')
            ->subject('Layout')
            ->greeting('Hello!')
            ->line('Content')
            ->build();

        $this->assertStringContainsString('<!DOCTYPE html>', $result['message']);
        $this->assertStringContainsString('<html>', $result['message']);
        $this->assertStringContainsString('</html>', $result['message']);
    }

    public function test_fluent_chaining_returns_same_instance(): void
    {
        $mailable = new Mailable();

        $result = $mailable
            ->to('user@example.com')
            ->cc('cc@example.com')
            ->bcc('bcc@example.com')
            ->from('sender@example.com')
            ->replyTo('reply@example.com')
            ->subject('Chain Test')
            ->greeting('Hello')
            ->line('Line')
            ->action('Click', 'https://example.com')
            ->attach('/file.pdf')
            ->header('X-Test', 'value')
            ->templatePath('/templates');

        $this->assertSame($mailable, $result);
    }
}
