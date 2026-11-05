<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * A payment account, as the gateway shows it: named by its token and never
 * with its settings, which hold its secrets.
 */
final readonly class PaymentProvider
{
    use ReadsFields;

    public function __construct(
        /** The account's token in the gateway; a payment is routed to it as `paymentProviderToken`. */
        public string $token,
        /** What the account is called in the panel. */
        public string $name,
        /** The provider's id, as `retrieveProviders()` lists it, e.g. `iyzico`. */
        public string $provider,
        /** Whether payments go to it when nothing else routes them. */
        public bool $isDefault,
        public ?string $createdAt,
    ) {}

    /**
     * @param  array<string, mixed>  $paymentProvider
     */
    public static function fromArray(array $paymentProvider): self
    {
        return new self(
            token: self::text($paymentProvider['token'] ?? null),
            name: self::text($paymentProvider['name'] ?? null),
            provider: self::text($paymentProvider['provider'] ?? null),
            isDefault: (bool) ($paymentProvider['is_default'] ?? false),
            createdAt: self::said($paymentProvider['created_at'] ?? null),
        );
    }
}
