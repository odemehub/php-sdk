<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * Payment accounts asked after, oldest first. The answer is always a
 * list, and an empty one when nothing matched.
 */
final readonly class PaymentProviderList
{
    use ReadsFields;

    /**
     * @param  list<PaymentProvider>  $paymentProviders
     */
    public function __construct(
        public Result $result,
        public array $paymentProviders,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            paymentProviders: self::each($body['payment_providers'] ?? null, PaymentProvider::fromArray(...)),
        );
    }
}
