<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

use Gurmehub\Odemehub\Enum\Currency;
use Gurmehub\Odemehub\Enum\POSPaymentType;

/**
 * A sale sent to one of the team's POS devices, to be paid there and a
 * receipt printed for. The devices are added in the panel, under POS
 * Cihazları; the sale goes to the one named, or to the team's default.
 * What it comes to is not sent: the gateway adds up the lines.
 *
 * A reference is rung up once, so a call sent again — a timeout, a retry —
 * never charges the customer twice. Sent again while its sale is running
 * or after it went through, the sale comes back as it is; one that
 * stopped partway on its device is carried on there, and has to be sent
 * the same as before. One that failed leaving nothing behind, or was
 * given up on, starts over with what is sent now.
 */
final readonly class CreatePOSSale extends Message
{
    /**
     * @param  list<POSSaleItem>  $items  What is sold, 1 to 100 lines.
     * @param  list<POSSalePayment>|null  $payments  The parts of a split sale, 2 to 6; sent only with `paymentType` `Split`.
     */
    public function __construct(
        /** The merchant's own reference for the sale, at most 64 of A-Z, a-z, 0-9, `.`, `_` and `-`. */
        public string $reference,
        /** How the customer pays: `Cash`, `Card`, or `Split` into `payments`. */
        public POSPaymentType $paymentType,
        public array $items,
        /** The device the sale goes to. Left out, the team's default device. */
        public ?string $posDeviceToken = null,
        /** Only the lira is taken; left out, the lira. */
        public ?Currency $currency = null,
        public ?array $payments = null,
    ) {}

    public function path(): string
    {
        return 'create-pos-sale';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'pos_sale' => self::said([
                'reference' => $this->reference,
                'pos_device_token' => $this->posDeviceToken,
                'currency' => $this->currency?->value,
                'payment_type' => $this->paymentType->value,
                'payments' => $this->payments === null ? null : array_map(
                    static fn (POSSalePayment $payment): array => $payment->toArray(),
                    $this->payments,
                ),
                'items' => array_map(
                    static fn (POSSaleItem $item): array => $item->toArray(),
                    $this->items,
                ),
            ]),
        ];
    }
}
