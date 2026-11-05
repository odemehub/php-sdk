<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * Taking a webhook address away, named by its token in the address and
 * again in the body.
 */
final readonly class DeleteWebhookEndpoint extends Message
{
    public function __construct(
        /** The address's token in the gateway. */
        public string $token,
    ) {}

    public function path(): string
    {
        return 'delete-webhook-endpoint/'.$this->token;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['token' => $this->token];
    }
}
