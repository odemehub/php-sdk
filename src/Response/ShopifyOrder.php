<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The Shopify order a Shopify POS sale was rung up for, as Shopify names
 * it.
 */
final readonly class ShopifyOrder
{
    use ReadsFields;

    public function __construct(
        /** Shopify's own id for the order. */
        public string $id,
        /** The order's name as Shopify shows it, e.g. `#1001`. */
        public string $name,
    ) {}

    /**
     * @param  array<string, mixed>  $shopifyOrder
     */
    public static function fromArray(array $shopifyOrder): self
    {
        return new self(
            id: self::text($shopifyOrder['id'] ?? null),
            name: self::text($shopifyOrder['name'] ?? null),
        );
    }
}
