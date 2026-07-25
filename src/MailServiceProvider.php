<?php

declare(strict_types=1);

namespace WPZylos\Framework\Mail;

use WPZylos\Framework\Core\Contracts\ApplicationInterface;
use WPZylos\Framework\Core\Contracts\ServiceProviderInterface;

/**
 * Mail service provider.
 *
 * Registers MailManager in the application container.
 *
 * @package WPZylos\Framework\Mail
 */
class MailServiceProvider implements ServiceProviderInterface
{
    /**
     * Register mail services.
     *
     * @param ApplicationInterface $app Application instance
     *
     * @return void
     */
    public function register(ApplicationInterface $app): void
    {
        $app->singleton(MailManager::class, function () use ($app) {
            return new MailManager($app->context());
        });

        $app->singleton('mail', fn() => $app->make(MailManager::class));
    }

    /**
     * Boot mail services.
     *
     * @param ApplicationInterface $app Application instance
     *
     * @return void
     */
    public function boot(ApplicationInterface $app): void
    {
        // No boot actions needed
    }
}
