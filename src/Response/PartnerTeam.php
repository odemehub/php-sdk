<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * A team a partner opened, as the partner is told of it: what it is
 * called, the modules it uses, and everything needed to reach its own
 * gateway — the address, whether payments there are test ones, and the
 * team's credentials. `PartnerClient::teamClient()` builds its client.
 */
final readonly class PartnerTeam
{
    use ReadsFields;

    /**
     * @param  list<string>  $modules  The modules it uses, e.g. `orders`; ones only ödemehub switches may be among them.
     */
    public function __construct(
        /** The ten-digit workspace id its gateway address carries; the team is named by it. */
        public string $slug,
        public string $name,
        /** The timezone its days are counted in, e.g. `Europe/Istanbul`. */
        public string $timezone,
        /** Whether payments on it are test ones. */
        public bool $isTest,
        public array $modules,
        /** The address of its gateway, e.g. `https://app.odemehub.com/api/1000000001/gateway`. */
        public string $gatewayUrl,
        /** The team's own API key. */
        public string $apiKey,
        /** The team's own secret; keep it as safe as the partner's. */
        public string $apiSecret,
        public ?string $createdAt,
    ) {}

    /**
     * @param  array<string, mixed>  $team
     */
    public static function fromArray(array $team): self
    {
        $modules = $team['modules'] ?? null;

        return new self(
            slug: self::text($team['slug'] ?? null),
            name: self::text($team['name'] ?? null),
            timezone: self::text($team['timezone'] ?? null),
            isTest: (bool) ($team['is_test'] ?? false),
            modules: is_array($modules) ? array_values(array_map(self::text(...), $modules)) : [],
            gatewayUrl: self::text($team['gateway_url'] ?? null),
            apiKey: self::text($team['api_key'] ?? null),
            apiSecret: self::text($team['api_secret'] ?? null),
            createdAt: self::said($team['created_at'] ?? null),
        );
    }
}
