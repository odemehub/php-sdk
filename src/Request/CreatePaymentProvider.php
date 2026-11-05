<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * A payment account to add: the provider it is with, what the panel calls
 * it and the settings the provider asks for. Every setting has a live and
 * a test version, the test one under its key with a `test_` prefix; the
 * ones of the environment the team works in are the required ones. The
 * provider is not asked whether it takes them. An added account is named
 * by the token the gateway gives it from then on.
 */
final readonly class CreatePaymentProvider extends Message
{
    /**
     * @param  array<string, string|null>|null  $settings  The provider's settings, keyed the way `retrieveProviders()` lists them, test ones with a `test_` prefix, e.g. `test_api_key`.
     */
    public function __construct(
        /** The provider's id, as `retrieveProviders()` lists it, e.g. `iyzico`. */
        public string $provider,
        /** What the account is called in the panel. */
        public string $name,
        public ?array $settings = null,
    ) {}

    public function path(): string
    {
        return 'create-payment-provider';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'payment_provider' => self::said([
                'provider' => $this->provider,
                'name' => $this->name,
                'settings' => $this->settings,
            ]),
        ];
    }
}
