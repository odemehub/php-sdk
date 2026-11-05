<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to adding a payment account or changing one: the account as
 * it now stands.
 */
final readonly class PaymentProviderDetails
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        public PaymentProvider $paymentProvider,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            paymentProvider: PaymentProvider::fromArray(self::object($body['payment_provider'] ?? null) ?? []),
        );
    }
}
