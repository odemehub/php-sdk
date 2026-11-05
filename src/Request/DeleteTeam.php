<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * Deleting a partner's team for good, sent with the partner's credentials
 * to `PartnerClient::deleteTeam()` and named by its slug in the address
 * and again in the body. Everything in the team goes with it.
 */
final readonly class DeleteTeam extends Message
{
    public function __construct(
        /** The team's ten-digit workspace id. */
        public string $slug,
    ) {}

    public function path(): string
    {
        return 'delete-team/'.$this->slug;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['slug' => $this->slug];
    }
}
