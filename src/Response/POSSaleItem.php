<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * One line of a POS sale, as the receipt was printed with it: the name cut
 * to what a receipt line takes, the unit price with the tax inside it.
 */
final readonly class POSSaleItem
{
    use ReadsFields;

    public function __construct(
        public string $name,
        public int $quantity,
        /** The price of one, tax included, as digits with the kurus behind a point. */
        public string $unitAmount,
        /** The tax inside the price, as a percentage: 0, 1, 10 or 20. */
        public int $taxRate,
        /** What was taken off the whole line; null when nothing was. */
        public ?string $discountAmount,
    ) {}

    /**
     * @param  array<string, mixed>  $item
     */
    public static function fromArray(array $item): self
    {
        return new self(
            name: self::text($item['name'] ?? null),
            quantity: (int) ($item['quantity'] ?? 0),
            unitAmount: self::text($item['unit_amount'] ?? null),
            taxRate: (int) ($item['tax_rate'] ?? 0),
            discountAmount: self::said($item['discount_amount'] ?? null),
        );
    }
}
