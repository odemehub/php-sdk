<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * The partner's teams asked after, sent with the partner's credentials to
 * `PartnerClient::retrieveTeams()`: the ones whose slugs are given, or
 * every team the partner opened when none is. A slug that is not one of
 * the partner's finds nothing. The answer comes a page at a time; asked
 * without `page` or `perPage`, it is the first 250 teams.
 */
final readonly class RetrieveTeams extends Message
{
    /**
     * @param  list<string>  $slugs  The teams' ten-digit workspace ids, at most 250; empty for every team.
     */
    public function __construct(
        public array $slugs = [],
        /** The page, from 1. */
        public ?int $page = null,
        /** How many teams a page holds, at most 250; 50 when a page is given without it, 250 when neither is. */
        public ?int $perPage = null,
    ) {}

    public function path(): string
    {
        return 'retrieve-teams';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return self::said([
            'slugs' => $this->slugs === [] ? null : array_values($this->slugs),
            'page' => $this->page,
            'per_page' => $this->perPage,
        ]);
    }
}
