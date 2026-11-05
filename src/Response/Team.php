<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The team itself, as its own gateway shows it.
 */
final readonly class Team
{
    use ReadsFields;

    public function __construct(
        /** The ten-digit workspace id its gateway address carries. */
        public string $slug,
        public string $name,
        /** The timezone its days are counted in, e.g. `Europe/Istanbul`. */
        public string $timezone,
    ) {}

    /**
     * @param  array<string, mixed>  $team
     */
    public static function fromArray(array $team): self
    {
        return new self(
            slug: self::text($team['slug'] ?? null),
            name: self::text($team['name'] ?? null),
            timezone: self::text($team['timezone'] ?? null),
        );
    }
}
