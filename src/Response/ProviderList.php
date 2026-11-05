<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The payment providers an account may be added for, each with the
 * settings it asks for.
 */
final readonly class ProviderList
{
    use ReadsFields;

    /**
     * @param  list<Provider>  $providers
     */
    public function __construct(
        public Result $result,
        public array $providers,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            providers: self::each($body['providers'] ?? null, Provider::fromArray(...)),
        );
    }
}
