# WPZylos Mail

**Fluent email abstraction for WPZylos Framework**

WPZylos Mail provides a clean, chainable API for building and sending emails in WordPress. It wraps `wp_mail()` with a modern developer experience — greeting lines, action buttons, PHP template rendering, and a responsive HTML layout out of the box.

## Quick Start

```php
use WPZylos\Framework\Mail\Mailable;

$mail = new Mailable();
$mail->to('user@example.com')
    ->subject('Welcome!')
    ->greeting('Hello John!')
    ->line('Thanks for joining our platform.')
    ->action('Visit Dashboard', 'https://example.com/dashboard')
    ->line('We are happy to have you.')
    ->send();
```

## What You Get

- **Fluent Mailable Builder** — Build emails with a chainable API
- **MailManager** — Central mail service with configurable from address and template paths
- **PHP Template Rendering** — Use PHP view files for complex email layouts
- **Responsive HTML Layout** — Built-in responsive email wrapper
- **wp_mail() Integration** — Works with any WordPress SMTP plugin
- **File Attachments** — Attach files with a single method call
- **ServiceProvider** — Container registration out of the box

## Documentation

| Section | Description |
|---------|-------------|
| [Overview](overview.md) | Architecture and design patterns |
| [Installation](installation.md) | Requirements and setup |
| [Usage Guide](usage.md) | Detailed usage instructions |
| [Configuration](configuration.md) | Configuration options |
| [API Reference](api-reference.md) | Complete API documentation |
| [Examples](examples.md) | Real-world examples |
| [Testing](testing.md) | Testing with WPZylos Mail |
| [Security](security.md) | Security considerations |
| [Troubleshooting](troubleshooting.md) | Common issues and solutions |
