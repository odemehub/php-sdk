<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * The modules a partner's team is to be left with, sent with the
 * partner's credentials to `PartnerClient::updateTeamModules()` and named
 * by its slug in the address and again in the body. The modules sent are
 * the ones on afterwards, every other one a partner may switch goes off;
 * an empty list turns them all off. The ones only ödemehub switches stay
 * as they are. Not available in the sandbox, where every module is on.
 */
final readonly class UpdateTeamModules extends Message
{
    /**
     * @param  list<string>  $modules  `api`, `orders`, `subscription`, `payment_links`, `saved_cards`, `bank_transactions`.
     */
    public function __construct(
        /** The team's ten-digit workspace id. */
        public string $slug,
        public array $modules,
    ) {}

    public function path(): string
    {
        return 'update-team-modules/'.$this->slug;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'slug' => $this->slug,
            'modules' => array_values($this->modules),
        ];
    }
}
