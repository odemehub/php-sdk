<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The POS device a sale was sent to, named by its token and the name it
 * was given in the panel.
 */
final readonly class POSSaleDevice
{
    use ReadsFields;

    public function __construct(
        /** The device's token in the gateway; a sale is sent to it by it. */
        public string $token,
        public string $name,
    ) {}

    /**
     * @param  array<string, mixed>  $posDevice
     */
    public static function fromArray(array $posDevice): self
    {
        return new self(
            token: self::text($posDevice['token'] ?? null),
            name: self::text($posDevice['name'] ?? null),
        );
    }
}
