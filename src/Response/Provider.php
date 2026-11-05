<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * A payment provider an account may be added for, with the settings it
 * asks for. Every setting is sent twice, once for each environment: under
 * its key for live and under its key with a `test_` prefix for test.
 */
final readonly class Provider
{
    use ReadsFields;

    /**
     * @param  list<ProviderField>  $fields  The settings the provider asks for, each sent in `settings` under its key.
     */
    public function __construct(
        /** The provider's id, sent as `provider` when an account is added, e.g. `iyzico`. */
        public string $id,
        /** The provider's name, e.g. `iyzico`. */
        public string $title,
        /** Whether it is an alternative payment method rather than a virtual POS; one cannot be the team's default account. */
        public bool $isAlternative,
        public array $fields,
    ) {}

    /**
     * @param  array<string, mixed>  $provider
     */
    public static function fromArray(array $provider): self
    {
        return new self(
            id: self::text($provider['id'] ?? null),
            title: self::text($provider['title'] ?? null),
            isAlternative: (bool) ($provider['is_alternative'] ?? false),
            fields: self::each($provider['fields'] ?? null, ProviderField::fromArray(...)),
        );
    }
}
