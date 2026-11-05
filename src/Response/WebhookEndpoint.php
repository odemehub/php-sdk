<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * An address webhooks are posted to, as the gateway shows it.
 */
final readonly class WebhookEndpoint
{
    use ReadsFields;

    /**
     * @param  list<string>  $events  The events posted to it, as their own text, e.g. `order.paid`; `Enum\WebhookEvent::tryFrom()` reads one.
     */
    public function __construct(
        /** The address's token in the gateway; null for one put down in the panel before addresses had tokens. */
        public ?string $token,
        public string $url,
        public array $events,
        /** Whether webhooks are posted to it. */
        public bool $isActive,
        public ?string $createdAt,
    ) {}

    /**
     * @param  array<string, mixed>  $webhookEndpoint
     */
    public static function fromArray(array $webhookEndpoint): self
    {
        $events = $webhookEndpoint['events'] ?? null;

        return new self(
            token: self::said($webhookEndpoint['token'] ?? null),
            url: self::text($webhookEndpoint['url'] ?? null),
            events: is_array($events) ? array_values(array_map(self::text(...), $events)) : [],
            isActive: (bool) ($webhookEndpoint['is_active'] ?? false),
            createdAt: self::said($webhookEndpoint['created_at'] ?? null),
        );
    }
}
