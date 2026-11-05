<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * A team for a partner to open, sent with the partner's credentials to
 * `PartnerClient::createTeam()`. Everything is optional: a team opened
 * with nothing gets a name of its own, the default timezone and no
 * modules. In the sandbox every module is on whatever is asked for.
 */
final readonly class CreateTeam extends Message
{
    /**
     * @param  list<string>|null  $modules  The modules it starts with: `api`, `orders`, `subscription`, `payment_links`, `saved_cards`, `bank_transactions`.
     */
    public function __construct(
        /** What the team is called in the panel. */
        public ?string $name = null,
        /** The timezone its days are counted in, e.g. `Europe/Istanbul`. */
        public ?string $timezone = null,
        public ?array $modules = null,
    ) {}

    public function path(): string
    {
        return 'create-team';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $team = self::said([
            'name' => $this->name,
            'timezone' => $this->timezone,
            'modules' => $this->modules === null ? null : array_values($this->modules),
        ]);

        return $team === [] ? [] : ['team' => $team];
    }
}
