<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * Webhook addresses asked after, oldest first. The answer is always a
 * list, and an empty one when nothing matched.
 */
final readonly class WebhookEndpointList
{
    use ReadsFields;

    /**
     * @param  list<WebhookEndpoint>  $webhookEndpoints
     */
    public function __construct(
        public Result $result,
        public array $webhookEndpoints,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            webhookEndpoints: self::each($body['webhook_endpoints'] ?? null, WebhookEndpoint::fromArray(...)),
        );
    }
}
