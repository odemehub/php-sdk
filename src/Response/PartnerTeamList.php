<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * One page of the partner's teams asked after, oldest first; an empty page
 * when nothing matched.
 */
final readonly class PartnerTeamList
{
    use ReadsFields;

    /**
     * @param  list<PartnerTeam>  $teams
     */
    public function __construct(
        public Result $result,
        public Pagination $pagination,
        public array $teams,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            pagination: Pagination::fromArray(self::object($body['pagination'] ?? null) ?? []),
            teams: self::each($body['teams'] ?? null, PartnerTeam::fromArray(...)),
        );
    }
}
