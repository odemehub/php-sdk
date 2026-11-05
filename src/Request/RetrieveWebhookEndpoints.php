<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * Webhook addresses asked after: the ones whose tokens are given, at most
 * fifty, or every address of the team's when none is. A token that is not
 * the team's finds nothing. Nothing is changed by asking.
 */
final readonly class RetrieveWebhookEndpoints extends Message
{
    /**
     * @param  list<string>  $tokens  The addresses' tokens; empty for every address.
     */
    public function __construct(
        public array $tokens = [],
    ) {}

    public function path(): string
    {
        return 'retrieve-webhook-endpoints';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->tokens === [] ? [] : ['tokens' => array_values($this->tokens)];
    }
}
