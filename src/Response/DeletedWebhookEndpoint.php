<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to taking a webhook address away. There is nothing left of
 * the address to show, so it comes back carrying only the token it had.
 */
final readonly class DeletedWebhookEndpoint
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        /** The token the address had. */
        public string $webhookEndpointToken,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        $webhookEndpoint = self::object($body['webhook_endpoint'] ?? null) ?? [];

        return new self(
            result: Result::fromArray($body),
            webhookEndpointToken: self::text($webhookEndpoint['token'] ?? null),
        );
    }
}
