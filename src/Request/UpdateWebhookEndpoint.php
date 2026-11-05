<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

use Gurmehub\Odemehub\Enum\WebhookEvent;

/**
 * A change to a webhook address, named by its token in the address and
 * again in the body: the address itself, the events it hears about —
 * events sent replace every event there was — and whether it is on.
 */
final readonly class UpdateWebhookEndpoint extends Message
{
    /**
     * @param  list<WebhookEvent|string>|null  $events  Takes the place of every event there was.
     */
    public function __construct(
        /** The address's token in the gateway. */
        public string $token,
        public ?string $url = null,
        public ?array $events = null,
        public ?bool $isActive = null,
    ) {}

    public function path(): string
    {
        return 'update-webhook-endpoint/'.$this->token;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'token' => $this->token,
            'webhook_endpoint' => self::said([
                'url' => $this->url,
                'events' => $this->events === null ? null : WebhookEvents::values($this->events),
                'is_active' => $this->isActive,
            ]),
        ];
    }
}
