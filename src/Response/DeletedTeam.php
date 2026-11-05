<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to deleting a partner's team. There is nothing left of the
 * team to show, so it comes back carrying only the slug it had.
 */
final readonly class DeletedTeam
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        /** The ten-digit workspace id the team had. */
        public string $slug,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        $team = self::object($body['team'] ?? null) ?? [];

        return new self(
            result: Result::fromArray($body),
            slug: self::text($team['slug'] ?? null),
        );
    }
}
