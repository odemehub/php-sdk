<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * One line of a POS sale, as the receipt is printed with it. The unit
 * price includes the tax, and the tax rate is always said, as a fiscal
 * receipt needs it. What the sale comes to is never sent; the gateway adds
 * the lines up, each line's discount taken off.
 */
final readonly class POSSaleItem
{
    public function __construct(
        /** What is sold; the receipt shows the first 40 characters. */
        public string $name,
        /** 1 to 9999. */
        public int $quantity,
        /** The price of one, tax included, as digits with the kurus behind a point: '50.00'. */
        public string $unitAmount,
        /** The tax inside the price, as a percentage: 0, 1, 10 or 20. */
        public int $taxRate,
        /** What is taken off the whole line, less than the line comes to: '10.00'. */
        public ?string $discountAmount = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'quantity' => $this->quantity,
            'unit_amount' => $this->unitAmount,
            'tax_rate' => $this->taxRate,
            'discount_amount' => $this->discountAmount,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
