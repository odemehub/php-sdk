<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to changing the team: the team as it now stands.
 */
final readonly class TeamDetails
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        public Team $team,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            team: Team::fromArray(self::object($body['team'] ?? null) ?? []),
        );
    }
}
