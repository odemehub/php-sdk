<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

use Gurmehub\Odemehub\Enum\WebhookEvent;

/**
 * An address webhooks are to be posted to, and the events it hears about.
 * What is posted there is signed with the team's own secret. An address
 * put down is named by the token the gateway gives it from then on.
 */
final readonly class CreateWebhookEndpoint extends Message
{
    /**
     * @param  list<WebhookEvent|string>  $events  The events posted to it, e.g. `WebhookEvent::OrderPaid` or `'order.paid'`.
     */
    public function __construct(
        /** The address, http or https. */
        public string $url,
        public array $events,
        /** Whether webhooks are posted to it; on when not given. */
        public ?bool $isActive = null,
    ) {}

    public function path(): string
    {
        return 'create-webhook-endpoint';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'webhook_endpoint' => self::said([
                'url' => $this->url,
                'events' => WebhookEvents::values($this->events),
                'is_active' => $this->isActive,
            ]),
        ];
    }
}
