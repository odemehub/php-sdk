<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to opening a partner's team or switching its modules: the
 * team as it now stands, with its credentials.
 */
final readonly class PartnerTeamDetails
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        public PartnerTeam $team,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            team: PartnerTeam::fromArray(self::object($body['team'] ?? null) ?? []),
        );
    }
}
