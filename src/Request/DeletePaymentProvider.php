<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * Removing a payment account, named by its token in the address and again
 * in the body. One a Gate rule still routes payments to is not removed.
 */
final readonly class DeletePaymentProvider extends Message
{
    public function __construct(
        /** The account's token in the gateway. */
        public string $token,
    ) {}

    public function path(): string
    {
        return 'delete-payment-provider/'.$this->token;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['token' => $this->token];
    }
}
