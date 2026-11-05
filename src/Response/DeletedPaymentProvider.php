<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to removing a payment account. There is nothing left of the
 * account to show, so it comes back carrying only the token it had.
 */
final readonly class DeletedPaymentProvider
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        /** The token the account had. */
        public string $paymentProviderToken,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        $paymentProvider = self::object($body['payment_provider'] ?? null) ?? [];

        return new self(
            result: Result::fromArray($body),
            paymentProviderToken: self::text($paymentProvider['token'] ?? null),
        );
    }
}
