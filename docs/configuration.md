# Configuration

## MailManager Defaults

### Default From Address

`MailManager` resolves the "from" address in this order:

1. Explicitly set via `from()` on the `Mailable` (overrides MailManager default)
2. Default set via `setFrom()` on the `MailManager` (applied when creating mailables)
3. Falls back to `get_option('admin_email')` and `get_option('blogname')`

```php
$mailManager = $app->make(MailManager::class);

// Set default from for all emails
$mailManager->setFrom('noreply@mysite.com', 'My Plugin');
```

### Default Template Path

When `MailManager` creates a `Mailable`, it automatically sets the template path to your plugin's `resources/mail` directory (if the directory exists).

```
your-plugin/
├── resources/
│   └── mail/
│       ├── welcome.php
│       ├── invoice.php
│       └── notification.php
└── ...
```

Usage:

```php
// Automatically resolves to {plugin_path}/resources/mail/welcome.php
$mailManager->to('user@example.com')
    ->subject('Welcome')
    ->view('welcome', ['name' => 'John'])
    ->send();
```

### Custom Template Path

Override the template path per-mailable:

```php
$mail = new Mailable();
$mail->templatePath('/custom/path/to/templates')
    ->view('my-template', $data);
```

## SMTP Configuration

WPZylos Mail delegates transport to `wp_mail()`. SMTP settings are configured through WordPress or an SMTP plugin — there are no SMTP-specific settings in this package.

### Recommended SMTP Plugins

| Plugin | Description |
|--------|-------------|
| WP Mail SMTP | Most popular, supports Gmail, Outlook, SendGrid, etc. |
| FluentSMTP | Free, supports Amazon SES, Gmail, Outlook, etc. |
| Post SMTP | Feature-rich, includes email logging |

## WordPress Hooks

WPZylos Mail uses `wp_mail()`, so all standard WordPress mail hooks apply:

### `wp_mail_from`

Filter the from email address:

```php
add_filter('wp_mail_from', function (string $email): string {
    return 'noreply@mysite.com';
});
```

### `wp_mail_from_name`

Filter the from name:

```php
add_filter('wp_mail_from_name', function (string $name): string {
    return 'My Plugin';
});
```

### `wp_mail_content_type`

Filter the content type:

```php
add_filter('wp_mail_content_type', function (): string {
    return 'text/html';
});
```

### `wp_mail`

Filter all `wp_mail()` arguments:

```php
add_filter('wp_mail', function (array $args): array {
    // Modify $args['to'], $args['subject'], etc.
    return $args;
});
```

## Email Layout Customization

The built-in HTML layout (used by component body) provides:

- Centered 600px card layout
- White background with subtle shadow
- System font stack for cross-client compatibility
- Responsive design

To customize the layout, use `html()` with your own HTML or `view()` with a custom template instead of the component-based body.
