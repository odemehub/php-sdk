<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * A change to the team itself: its name, its timezone, or both. What is
 * not given stays as it is.
 */
final readonly class UpdateTeam extends Message
{
    public function __construct(
        /** What the team is called in the panel. */
        public ?string $name = null,
        /** The timezone its days are counted in, e.g. `Europe/Istanbul`. */
        public ?string $timezone = null,
    ) {}

    public function path(): string
    {
        return 'update-team';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'team' => self::said([
                'name' => $this->name,
                'timezone' => $this->timezone,
            ]),
        ];
    }
}
