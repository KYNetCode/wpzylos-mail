<?php

declare(strict_types=1);

namespace WPZylos\Framework\Mail;

/**
 * Fluent email builder.
 *
 * Builds an email message with a chainable API and sends via wp_mail().
 *
 * @package WPZylos\Framework\Mail
 */
class Mailable
{
    /** @var array<string, string> */
    private array $theme = [
        'brand_name' => 'WordPress',
        'preheader' => '',
        'logo_url' => '',
        'primary_color' => '#2271b1',
        'background_color' => '#f5f7fa',
        'footer_text' => '',
        'footer_url' => '',
    ];

    /** @var string[] */
    private array $to = [];

    /** @var string[] */
    private array $cc = [];

    /** @var string[] */
    private array $bcc = [];

    private ?string $replyToAddress = null;
    private ?string $fromAddress = null;
    private ?string $fromName = null;
    private string $subjectLine = '';
    private string $htmlBody = '';
    private string $textBody = '';
    private ?string $viewTemplate = null;

    /** @var array<string, mixed> */
    private array $viewData = [];

    /** @var string[] Lines of text content */
    private array $lines = [];

    private ?string $greetingText = null;

    /** @var array{text: string, url: string}|null */
    private ?array $actionButton = null;

    /** @var string[] */
    private array $attachments = [];

    /** @var string[] */
    private array $headers = [];

    /** @var string|null Base path for view templates */
    private ?string $templatePath = null;

    /**
     * Set recipient(s).
     *
     * @param string|string[] $address Email address(es)
     *
     * @return static
     */
    public function to(string|array $address): static
    {
        $this->to = array_merge($this->to, $this->validateAddresses($address));

        return $this;
    }

    /**
     * Set CC recipient(s).
     *
     * @param string|string[] $address Email address(es)
     *
     * @return static
     */
    public function cc(string|array $address): static
    {
        $this->cc = array_merge($this->cc, $this->validateAddresses($address));

        return $this;
    }

    /**
     * Set BCC recipient(s).
     *
     * @param string|string[] $address Email address(es)
     *
     * @return static
     */
    public function bcc(string|array $address): static
    {
        $this->bcc = array_merge($this->bcc, $this->validateAddresses($address));

        return $this;
    }

    /**
     * Set reply-to address.
     *
     * @param string $address Email address
     *
     * @return static
     */
    public function replyTo(string $address): static
    {
        $this->replyToAddress = $this->validateAddresses($address)[0];

        return $this;
    }

    /**
     * Set from address and optional name.
     *
     * @param string $address Email address
     * @param string $name Display name
     *
     * @return static
     */
    public function from(string $address, string $name = ''): static
    {
        $this->fromAddress = $this->validateAddresses($address)[0];
        $this->fromName = $name !== '' ? $this->sanitizeHeaderValue($name) : null;

        return $this;
    }

    /**
     * Set the subject line.
     *
     * @param string $subject Email subject
     *
     * @return static
     */
    public function subject(string $subject): static
    {
        $this->subjectLine = $this->sanitizeHeaderValue($subject);

        return $this;
    }

    /**
     * Set raw HTML body.
     *
     * @param string $html HTML content
     *
     * @return static
     */
    public function html(string $html): static
    {
        $this->htmlBody = $html;

        return $this;
    }

    /**
     * Set plain text body.
     *
     * @param string $text Plain text
     *
     * @return static
     */
    public function text(string $text): static
    {
        $this->textBody = $text;

        return $this;
    }

    /**
     * Set a PHP view template for the body.
     *
     * @param string $template Template name (without .php extension)
     * @param array<string, mixed> $data Data to pass to template
     *
     * @return static
     */
    public function view(string $template, array $data = []): static
    {
        $this->viewTemplate = $template;
        $this->viewData = $data;

        return $this;
    }

    /**
     * Add a line of text to the email body.
     *
     * @param string $text Line of text
     *
     * @return static
     */
    public function line(string $text): static
    {
        $this->lines[] = $text;

        return $this;
    }

    /**
     * Set a greeting line.
     *
     * @param string $greeting Greeting text
     *
     * @return static
     */
    public function greeting(string $greeting): static
    {
        $this->greetingText = $greeting;

        return $this;
    }

    /**
     * Add a call-to-action button.
     *
     * @param string $text Button label
     * @param string $url Button URL
     *
     * @return static
     */
    public function action(string $text, string $url): static
    {
        if (!$this->isSafeHttpUrl($url)) {
            throw new \InvalidArgumentException('Email action URL must use HTTP or HTTPS.');
        }

        $this->actionButton = ['text' => $text, 'url' => $url];

        return $this;
    }

    /**
     * Add a file attachment.
     *
     * @param string $path Absolute file path
     *
     * @return static
     */
    public function attach(string $path): static
    {
        $resolved = realpath($path);
        if ($resolved === false || !is_file($resolved) || !is_readable($resolved)) {
            throw new \InvalidArgumentException('Email attachment must be a readable file.');
        }

        $this->attachments[] = $resolved;

        return $this;
    }

    /**
     * Add a custom header.
     *
     * @param string $key Header name
     * @param string $value Header value
     *
     * @return static
     */
    public function header(string $key, string $value): static
    {
        if (!preg_match('/^[A-Za-z0-9-]+$/', $key)) {
            throw new \InvalidArgumentException('Email header name contains invalid characters.');
        }

        $this->headers[] = "{$key}: {$this->sanitizeHeaderValue($value)}";

        return $this;
    }

    /**
     * Set the base template path.
     *
     * @param string $path Absolute path to template directory
     *
     * @return static
     */
    public function templatePath(string $path): static
    {
        $resolved = realpath($path);
        if ($resolved === false || !is_dir($resolved)) {
            throw new \InvalidArgumentException('Email template path must be an existing directory.');
        }

        $this->templatePath = rtrim($resolved, '/\\');

        return $this;
    }

    /**
     * Configure reusable visual tokens for component-based messages.
     *
     * @param array<string, string> $theme Theme tokens
     *
     * @return static
     */
    public function theme(array $theme): static
    {
        $allowed = array_intersect_key($theme, $this->theme);

        foreach (['primary_color', 'background_color'] as $key) {
            if (isset($allowed[$key]) && !preg_match('/^#[0-9a-fA-F]{6}$/', $allowed[$key])) {
                throw new \InvalidArgumentException('Email theme colors must use six-digit hexadecimal values.');
            }
        }

        foreach (['logo_url', 'footer_url'] as $key) {
            if (isset($allowed[$key]) && $allowed[$key] !== '' && !$this->isSafeHttpUrl($allowed[$key])) {
                throw new \InvalidArgumentException('Email theme URLs must use HTTP or HTTPS.');
            }
        }

        $this->theme = array_merge($this->theme, $allowed);

        return $this;
    }

    /**
     * Build the email into components for wp_mail().
     *
     * @return array{to: string[], subject: string, message: string, headers: string[], attachments: string[]}
     */
    public function build(): array
    {
        if ($this->to === []) {
            throw new \LogicException('At least one valid email recipient is required.');
        }

        $headers = $this->buildHeaders();
        $message = $this->buildBody();

        return [
            'to' => $this->to,
            'subject' => $this->subjectLine,
            'message' => $message,
            'headers' => $headers,
            'attachments' => $this->attachments,
        ];
    }

    /**
     * Send the email via wp_mail().
     *
     * @return bool True on success
     */
    public function send(): bool
    {
        $built = $this->build();

        do_action('wpzylos_mail_sending', $this, $built);

        $sent = wp_mail(
            $built['to'],
            $built['subject'],
            $built['message'],
            $built['headers'],
            $built['attachments']
        );

        do_action('wpzylos_mail_sent', $this, $sent, $built);

        return $sent;
    }

    /**
     * Build email headers.
     *
     * @return string[]
     */
    private function buildHeaders(): array
    {
        $headers = $this->headers;

        // Content type
        if ($this->htmlBody || $this->viewTemplate || !empty($this->lines)) {
            $headers[] = 'Content-Type: text/html; charset=UTF-8';
        }

        // From
        if ($this->fromAddress) {
            $from = $this->fromName
                ? "{$this->fromName} <{$this->fromAddress}>"
                : $this->fromAddress;
            $headers[] = "From: {$from}";
        }

        // Reply-To
        if ($this->replyToAddress) {
            $headers[] = "Reply-To: {$this->replyToAddress}";
        }

        // CC
        foreach ($this->cc as $cc) {
            $headers[] = "Cc: {$cc}";
        }

        // BCC
        foreach ($this->bcc as $bcc) {
            $headers[] = "Bcc: {$bcc}";
        }

        return $headers;
    }

    /**
     * Build the email body content.
     *
     * @return string
     */
    private function buildBody(): string
    {
        // Priority 1: Raw HTML
        if ($this->htmlBody) {
            return $this->htmlBody;
        }

        // Priority 2: Plain text
        if ($this->textBody) {
            return $this->textBody;
        }

        // Priority 3: View template
        if ($this->viewTemplate) {
            return $this->renderView($this->viewTemplate, $this->viewData);
        }

        // Priority 4: Build from lines/greeting/action
        if (!empty($this->lines) || $this->greetingText || $this->actionButton) {
            return $this->buildComponentBody();
        }

        return '';
    }

    /**
     * Build body from component parts (greeting, lines, action).
     *
     * @return string
     */
    private function buildComponentBody(): string
    {
        $parts = [];

        if ($this->greetingText) {
            $parts[] = '<h1 style="margin:0 0 18px;color:#172033;font-size:24px;line-height:1.3;">'
                . esc_html($this->greetingText) . '</h1>';
        }

        foreach ($this->lines as $line) {
            $parts[] = '<p style="margin:0 0 16px;color:#465269;font-size:15px;line-height:1.7;">'
                . nl2br(esc_html($line)) . '</p>';
        }

        if ($this->actionButton) {
            $parts[] = sprintf(
                '<p style="margin:24px 0 8px;"><a href="%s" style="display:inline-block;padding:12px 22px;background-color:%s;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:700;">%s</a></p>',
                esc_url($this->actionButton['url']),
                esc_html($this->theme['primary_color']),
                esc_html($this->actionButton['text'])
            );
        }

        $body = implode("\n", $parts);

        return $this->wrapInLayout($body);
    }

    /**
     * Render a PHP template file.
     *
     * @param string $template Template name
     * @param array<string, mixed> $data Variables to extract
     *
     * @return string Rendered HTML
     */
    private function renderView(string $template, array $data): string
    {
        if (
            $this->templatePath === null
            || $template === ''
            || str_contains($template, '..')
            || !preg_match('#^[A-Za-z0-9_./-]+$#', $template)
        ) {
            throw new \InvalidArgumentException('Email template name is invalid or no template path is configured.');
        }

        $path = realpath($this->templatePath . '/' . ltrim($template, '/\\') . '.php');
        $base = $this->templatePath . DIRECTORY_SEPARATOR;
        if ($path === false || !str_starts_with($path, $base) || !is_file($path)) {
            throw new \RuntimeException('Email template was not found in the configured template directory.');
        }

        ob_start();
        extract($data, EXTR_SKIP);
        include $path;

        return ob_get_clean() ?: '';
    }

    /**
     * Wrap content in a simple HTML email layout.
     *
     * @param string $content Inner content
     *
     * @return string Full HTML email
     */
    private function wrapInLayout(string $content): string
    {
        $brand = esc_html($this->theme['brand_name']);
        $preheader = esc_html($this->theme['preheader']);
        $primary = esc_html($this->theme['primary_color']);
        $background = esc_html($this->theme['background_color']);
        $footerText = esc_html($this->theme['footer_text'] ?: $this->theme['brand_name']);

        return <<<HTML
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;background-color:{$background};">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">{$preheader}</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:{$background};padding:32px 12px;">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background-color:#ffffff;border:1px solid #dce4ef;border-radius:8px;box-shadow:0 8px 28px rgba(28,45,75,0.08);overflow:hidden;">
<tr><td style="height:5px;background:{$primary};font-size:0;line-height:0;">&nbsp;</td></tr>
<tr><td style="padding:28px 32px 20px;border-bottom:1px solid #e8edf4;color:#172033;font-size:18px;font-weight:800;">{$brand}</td></tr>
<tr><td style="padding:32px;">{$content}</td></tr>
<tr><td style="padding:20px 32px;background:#f8fafc;border-top:1px solid #e8edf4;color:#728097;font-size:12px;text-align:center;">{$footerText}</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
HTML;
    }

    /**
     * Get subject line.
     *
     * @return string
     */
    public function getSubject(): string
    {
        return $this->subjectLine;
    }

    /**
     * Get recipients.
     *
     * @return string[]
     */
    public function getTo(): array
    {
        return $this->to;
    }

    private function validateAddresses(string|array $addresses): array
    {
        $valid = [];
        foreach ((array) $addresses as $address) {
            $address = trim($address);
            if ($address === '' || str_contains($address, "\r") || str_contains($address, "\n") || !is_email($address)) {
                throw new \InvalidArgumentException('A valid email address is required.');
            }
            $valid[] = $address;
        }

        return $valid;
    }

    private function sanitizeHeaderValue(string $value): string
    {
        return trim(str_replace(["\r", "\n"], ' ', $value));
    }

    private function isSafeHttpUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false
            && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
    }
}
