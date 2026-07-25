<?php

declare(strict_types=1);

namespace WPZylos\Framework\Mail;

use WPZylos\Framework\Core\Contracts\ContextInterface;

/**
 * Central mail manager.
 *
 * Provides a convenient API for sending emails through the Mailable class.
 *
 * @package WPZylos\Framework\Mail
 */
class MailManager
{
    private ContextInterface $context;
    private ?string $defaultFromAddress = null;
    private ?string $defaultFromName = null;

    /** @var array<string, string> */
    private array $defaultTheme = [];

    /**
     * Create mail manager.
     *
     * @param ContextInterface $context Plugin context
     */
    public function __construct(ContextInterface $context)
    {
        $this->context = $context;
    }

    /**
     * Create a new mailable addressed to recipient(s).
     *
     * @param string|string[] $address Recipient email(s)
     *
     * @return Mailable
     */
    public function to(string|array $address): Mailable
    {
        $mailable = $this->createMailable();

        return $mailable->to($address);
    }

    /**
     * Send a mailable.
     *
     * @param Mailable $mailable The email to send
     *
     * @return bool True on success
     */
    public function send(Mailable $mailable): bool
    {
        return $mailable->send();
    }

    /**
     * Create a new mailable with defaults applied.
     *
     * @return Mailable
     */
    public function createMailable(): Mailable
    {
        $mailable = new Mailable();

        // Apply default from
        $from = $this->getFromAddress();
        $name = $this->getFromName();
        if ($from) {
            $mailable->from($from, $name);
        }

        // Set default template path
        $templatePath = $this->context->path('resources/mail');
        if (is_dir($templatePath)) {
            $mailable->templatePath($templatePath);
        }

        return $mailable->theme($this->defaultTheme);
    }

    /**
     * Set the default from address.
     *
     * @param string $address Email address
     * @param string $name Display name
     *
     * @return void
     */
    public function setFrom(string $address, string $name = ''): void
    {
        $this->defaultFromAddress = $address;
        $this->defaultFromName = $name ?: null;
    }

    /**
     * Set default visual tokens for new messages.
     *
     * @param array<string, string> $theme Theme tokens
     *
     * @return void
     */
    public function setTheme(array $theme): void
    {
        $this->defaultTheme = $theme;
    }

    /**
     * Get the default from address.
     *
     * @return string
     */
    public function getFromAddress(): string
    {
        if ($this->defaultFromAddress) {
            return $this->defaultFromAddress;
        }

        // Fall back to WordPress default
        return get_option('admin_email', '');
    }

    /**
     * Get the default from name.
     *
     * @return string
     */
    public function getFromName(): string
    {
        if ($this->defaultFromName) {
            return $this->defaultFromName;
        }

        return get_option('blogname', 'WordPress');
    }
}
