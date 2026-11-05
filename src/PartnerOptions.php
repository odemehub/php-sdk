<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub;

/**
 * The address ödemehub is reached at and a partner's own credentials. The
 * pair is the partner's, not any team's: it opens only the partner's own
 * endpoints, the ones that open, list, switch and delete its teams. What
 * is done inside a team goes through that team's gateway, with the
 * credentials the team comes back with.
 */
final readonly class PartnerOptions
{
    public function __construct(
        /** The address the application is served from, e.g. https://sandbox.odemehub.com while building and https://app.odemehub.com once live. */
        public string $baseUrl,
        public string $apiKey,
        public string $apiSecret,
    ) {}

    /**
     * The path of a partner endpoint, as it is signed: with its leading
     * slash and nothing in front of it.
     */
    public function path(string $endpoint): string
    {
        return '/api/partner/'.$endpoint;
    }

    /**
     * The full address of a partner endpoint.
     */
    public function url(string $endpoint): string
    {
        return rtrim($this->baseUrl, '/').$this->path($endpoint);
    }
}
