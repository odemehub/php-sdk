<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * A change to a payment account, named by its token in the address and
 * again in the body: its name, the settings given, the rest staying as
 * they are, and whether it becomes the team's default. Its provider does
 * not change.
 */
final readonly class UpdatePaymentProvider extends Message
{
    /**
     * @param  array<string, string|null>|null  $settings  Only the settings to replace.
     */
    public function __construct(
        /** The account's token in the gateway. */
        public string $token,
        public ?string $name = null,
        public ?array $settings = null,
        /** True makes it the team's default in place of the one there was; an alternative payment method cannot be. An account stops being the default only when another is made it, so only true means anything. */
        public ?bool $isDefault = null,
    ) {}

    public function path(): string
    {
        return 'update-payment-provider/'.$this->token;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'token' => $this->token,
            'payment_provider' => self::said([
                'name' => $this->name,
                'settings' => $this->settings,
                'is_default' => $this->isDefault,
            ]),
        ];
    }
}
