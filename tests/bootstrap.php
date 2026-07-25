<?php

defined('ABSPATH') || exit;

declare(strict_types=1);

/**
 * PHPUnit bootstrap file for WPZylos Mail.
 *
 * Mocks WordPress functions used by the mail classes.
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';

// Mock wp_mail() — records calls for testing
if (!function_exists('wp_mail')) {
    /**
     * @param string|string[] $to
     * @param string $subject
     * @param string $message
     * @param string|string[] $headers
     * @param string|string[] $attachments
     * @return bool
     */
    function wp_mail($to, $subject, $message, $headers = '', $attachments = []): bool
    {
        global $wpzylos_test_last_mail;

        $wpzylos_test_last_mail = [
            'to'          => (array) $to,
            'subject'     => $subject,
            'message'     => $message,
            'headers'     => (array) $headers,
            'attachments' => (array) $attachments,
        ];

        return true;
    }
}

// Mock esc_url()
if (!function_exists('esc_url')) {
    function esc_url(string $url): string
    {
        return filter_var($url, FILTER_SANITIZE_URL) ?: '';
    }
}

// Mock esc_html()
if (!function_exists('esc_html')) {
    function esc_html(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

// Mock get_option()
if (!function_exists('get_option')) {
    function get_option(string $option, $default = false)
    {
        $options = [
            'admin_email' => 'admin@example.com',
            'blogname'    => 'Test Blog',
        ];

        return $options[$option] ?? $default;
    }
}

// Mock is_dir() override is not needed — uses native PHP is_dir()
