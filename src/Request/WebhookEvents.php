<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

use Gurmehub\Odemehub\Enum\WebhookEvent;

/**
 * Webhook events as they travel: an event named by its enum or by its own
 * text, so one the gateway adds before this client knows of it can still
 * be asked for.
 *
 * @internal
 */
final class WebhookEvents
{
    /**
     * @param  list<WebhookEvent|string>  $events
     * @return list<string>
     */
    public static function values(array $events): array
    {
        return array_values(array_map(
            static fn (WebhookEvent|string $event): string => $event instanceof WebhookEvent ? $event->value : $event,
            $events,
        ));
    }
}
