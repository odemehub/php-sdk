<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * Giving up on a POS sale, named by its token in the address and again in
 * the body. Only a sale sent through the gateway, and only one that
 * failed: a Shopify POS sale is given up on in Shopify POS.
 */
final readonly class AbandonPOSSale extends Message
{
    public function __construct(
        /** The sale's token in the gateway. */
        public string $token,
    ) {}

    public function path(): string
    {
        return 'abandon-pos-sale/'.$this->token;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['token' => $this->token];
    }
}
