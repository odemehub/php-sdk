<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

use Gurmehub\Odemehub\Enum\POSPaymentType;

/**
 * One part of a split POS sale: how much of it is paid in cash or on one
 * card. A sale is split into two to six parts, at most one of them cash
 * and one to five of them cards, and the parts add up to the sale.
 */
final readonly class POSSalePayment
{
    public function __construct(
        /** `Cash` or `Card`; a part is never split itself. */
        public POSPaymentType $type,
        /** How much the part is, as digits with the kurus behind a point: '250.00'. */
        public string $amount,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type->value,
            'amount' => $this->amount,
        ];
    }
}
