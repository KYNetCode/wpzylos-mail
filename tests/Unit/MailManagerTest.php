<?php

defined('ABSPATH') || exit;

declare(strict_types=1);

namespace WPZylos\Framework\Mail\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WPZylos\Framework\Mail\MailManager;
use WPZylos\Framework\Mail\Mailable;

/**
 * Tests for the MailManager class.
 */
class MailManagerTest extends TestCase
{
    private function createMockContext(): object
    {
        return new class {
            public function path(string $subPath = ''): string
            {
                return '/mock/plugin/' . $subPath;
            }
        };
    }

    public function test_to_returns_mailable_instance(): void
    {
        /** @var \WPZylos\Framework\Core\Contracts\ContextInterface $context */
        $context = $this->createMockContext();
        $manager = new MailManager($context);

        $mailable = $manager->to('user@example.com');

        $this->assertInstanceOf(Mailable::class, $mailable);
        $this->assertSame(['user@example.com'], $mailable->getTo());
    }

    public function test_set_from_applies_defaults(): void
    {
        /** @var \WPZylos\Framework\Core\Contracts\ContextInterface $context */
        $context = $this->createMockContext();
        $manager = new MailManager($context);

        $manager->setFrom('noreply@example.com', 'My Plugin');

        $this->assertSame('noreply@example.com', $manager->getFromAddress());
        $this->assertSame('My Plugin', $manager->getFromName());
    }

    public function test_get_from_address_defaults_to_admin_email(): void
    {
        /** @var \WPZylos\Framework\Core\Contracts\ContextInterface $context */
        $context = $this->createMockContext();
        $manager = new MailManager($context);

        $this->assertSame('admin@example.com', $manager->getFromAddress());
    }

    public function test_get_from_name_defaults_to_blogname(): void
    {
        /** @var \WPZylos\Framework\Core\Contracts\ContextInterface $context */
        $context = $this->createMockContext();
        $manager = new MailManager($context);

        $this->assertSame('Test Blog', $manager->getFromName());
    }

    public function test_send_delegates_to_mailable(): void
    {
        global $wpzylos_test_last_mail;

        /** @var \WPZylos\Framework\Core\Contracts\ContextInterface $context */
        $context = $this->createMockContext();
        $manager = new MailManager($context);

        $mailable = new Mailable();
        $mailable->to('user@example.com')
            ->subject('Manager Send')
            ->line('Testing manager send.');

        $result = $manager->send($mailable);

        $this->assertTrue($result);
        $this->assertNotNull($wpzylos_test_last_mail);
        $this->assertSame('Manager Send', $wpzylos_test_last_mail['subject']);
    }

    public function test_create_mailable_applies_defaults(): void
    {
        /** @var \WPZylos\Framework\Core\Contracts\ContextInterface $context */
        $context = $this->createMockContext();
        $manager = new MailManager($context);
        $manager->setFrom('custom@example.com', 'Custom Sender');

        $mailable = $manager->createMailable();

        // The mailable should have from defaults applied
        $built = $mailable->to('user@example.com')
            ->subject('Defaults')
            ->line('Test defaults')
            ->build();

        $this->assertContains('From: Custom Sender <custom@example.com>', $built['headers']);
    }
}
