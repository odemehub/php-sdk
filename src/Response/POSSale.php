<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

use Gurmehub\Odemehub\Enum\CardScheme;
use Gurmehub\Odemehub\Enum\Currency;
use Gurmehub\Odemehub\Enum\POSPaymentType;
use Gurmehub\Odemehub\Enum\POSSaleStatus;

/**
 * A POS sale as the gateway keeps it: what was rung up, how it is paid,
 * the device it went to, where it stands and the receipt the device
 * printed. The same shape comes back whether the sale has just been sent,
 * given up on or asked after; a `pos_sale.*` webhook only names it by token.
 * A sale sent through the gateway carries the merchant's reference; a
 * Shopify POS sale carries none, but its Shopify order instead.
 */
final readonly class POSSale
{
    use ReadsFields;

    /**
     * @param  list<POSSalePayment>  $payments  The parts of a split sale; empty for a sale paid one way.
     * @param  list<POSSaleItem>  $items  What was rung up.
     */
    public function __construct(
        /** The sale's token in the gateway; name it here to ask after or give up on it. */
        public string $token,
        /** The merchant's own reference for the sale; null for a Shopify POS sale. */
        public ?string $reference,
        /** The Shopify order a Shopify POS sale was rung up for; null for a sale sent through the gateway. */
        public ?ShopifyOrder $shopifyOrder,
        /** Where it stands; null for a state this client does not know. */
        public ?POSSaleStatus $status,
        /** What the lines come to, their discounts taken off. */
        public string $amount,
        public ?Currency $currency,
        /** How the customer pays; null for a type this client does not know. */
        public ?POSPaymentType $paymentType,
        public array $payments,
        public array $items,
        /** The device the sale went to. */
        public POSSaleDevice $posDevice,
        /** The number of the receipt the device printed; null until it has. */
        public ?string $receiptNo,
        /** The bank's approval code for a card sale, once it is paid. */
        public ?string $authorizationCode,
        /** The device's code for why it stopped, e.g. `ERR_NO_PAPER`; null when it did not. */
        public ?string $errorCode,
        /** Why it stopped, in words; null when it did not. */
        public ?string $errorMessage,
        /** Whether it was rung up in the test environment. */
        public ?bool $isTest,
        /** When it was done, ISO 8601 UTC; null until it is. */
        public ?string $completedAt,
        public ?string $createdAt,
        /** The scheme of the card a card sale was paid with; null until it is paid, or when the device does not say. */
        public ?CardScheme $scheme = null,
        /** The last four digits of that card, the same way. */
        public ?string $lastFourDigit = null,
    ) {}

    /**
     * @param  array<string, mixed>  $posSale
     */
    public static function fromArray(array $posSale): self
    {
        $shopifyOrder = self::object($posSale['shopify_order'] ?? null);

        return new self(
            token: self::text($posSale['token'] ?? null),
            reference: self::said($posSale['reference'] ?? null),
            shopifyOrder: $shopifyOrder === null ? null : ShopifyOrder::fromArray($shopifyOrder),
            status: self::oneOf(POSSaleStatus::class, $posSale['status'] ?? null),
            amount: self::text($posSale['amount'] ?? null),
            currency: self::oneOf(Currency::class, $posSale['currency'] ?? null),
            paymentType: self::oneOf(POSPaymentType::class, $posSale['payment_type'] ?? null),
            payments: self::each($posSale['payments'] ?? null, POSSalePayment::fromArray(...)),
            items: self::each($posSale['items'] ?? null, POSSaleItem::fromArray(...)),
            posDevice: POSSaleDevice::fromArray(self::object($posSale['pos_device'] ?? null) ?? []),
            receiptNo: self::said($posSale['receipt_no'] ?? null),
            authorizationCode: self::said($posSale['authorization_code'] ?? null),
            errorCode: self::said($posSale['error_code'] ?? null),
            errorMessage: self::said($posSale['error_message'] ?? null),
            isTest: self::flag($posSale['is_test'] ?? null),
            completedAt: self::said($posSale['completed_at'] ?? null),
            createdAt: self::said($posSale['created_at'] ?? null),
            scheme: self::oneOf(CardScheme::class, $posSale['scheme'] ?? null),
            lastFourDigit: self::said($posSale['last_four_digit'] ?? null),
        );
    }
}
