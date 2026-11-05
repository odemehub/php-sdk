<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to putting down a webhook address or changing one: the
 * address as it now stands.
 */
final readonly class WebhookEndpointDetails
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        public WebhookEndpoint $webhookEndpoint,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            webhookEndpoint: WebhookEndpoint::fromArray(self::object($body['webhook_endpoint'] ?? null) ?? []),
        );
    }
}
