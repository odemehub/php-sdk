<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

use Gurmehub\Odemehub\Enum\CardScheme;
use Gurmehub\Odemehub\Enum\POSPaymentType;

/**
 * One part of a split POS sale, as the device took it: how much, in cash
 * or on a card, and whether it has been paid or given back.
 */
final readonly class POSSalePayment
{
    use ReadsFields;

    public function __construct(
        /** `Cash` or `Card`; null for a type this client does not know. */
        public ?POSPaymentType $type,
        /** How much the part is, as digits with the kurus behind a point. */
        public string $amount,
        /** The bank's approval code for a card part, once it is paid. */
        public ?string $authorizationCode,
        /** When the part was paid, ISO 8601 UTC; null until it is. */
        public ?string $paidAt,
        /** When the part was given back, ISO 8601 UTC; null unless it was. */
        public ?string $cancelledAt,
        /** The card's scheme for a card part, once it is paid; null when the device does not say. */
        public ?CardScheme $scheme = null,
        /** The card's last four digits, the same way. */
        public ?string $lastFourDigit = null,
    ) {}

    /**
     * @param  array<string, mixed>  $payment
     */
    public static function fromArray(array $payment): self
    {
        return new self(
            type: self::oneOf(POSPaymentType::class, $payment['type'] ?? null),
            amount: self::text($payment['amount'] ?? null),
            authorizationCode: self::said($payment['authorization_code'] ?? null),
            paidAt: self::said($payment['paid_at'] ?? null),
            cancelledAt: self::said($payment['cancelled_at'] ?? null),
            scheme: self::oneOf(CardScheme::class, $payment['scheme'] ?? null),
            lastFourDigit: self::said($payment['last_four_digit'] ?? null),
        );
    }
}
