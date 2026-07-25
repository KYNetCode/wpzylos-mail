# Installation

## Requirements

| Requirement | Version |
|-------------|---------|
| PHP | ^8.0 |
| WordPress | 5.9+ |
| wpzylos-core | ^1.0 |

## Install via Composer

```bash
composer require KYNetCode/wpzylos-mail
```

## Register the ServiceProvider

Add `MailServiceProvider` to your plugin's service provider list:

```php
use WPZylos\Framework\Mail\MailServiceProvider;

// In your plugin bootstrap or Application setup
$app->register(new MailServiceProvider());
```

This registers:

- `MailManager::class` — as a singleton in the container
- `'mail'` — as an alias pointing to the same MailManager instance

## Verify Installation

```php
// Resolve from the container
$mailManager = $app->make(MailManager::class);
// or via alias
$mailManager = $app->make('mail');

// Send a test email
$mailManager->to('your-email@example.com')
    ->subject('WPZylos Mail Test')
    ->line('If you received this, the mail package is working!')
    ->send();
```

## SMTP Configuration

WPZylos Mail uses `wp_mail()` under the hood, so any SMTP plugin will work:

- [WP Mail SMTP](https://wordpress.org/plugins/wp-mail-smtp/)
- [FluentSMTP](https://wordpress.org/plugins/fluent-smtp/)
- [Post SMTP](https://wordpress.org/plugins/post-smtp-mailer/)

Install and configure your preferred SMTP plugin — no additional configuration is needed in WPZylos Mail.
