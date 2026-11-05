<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to keeping a logo: the address it is kept at, to be sent as
 * the design's `logo` with `updateCheckoutDesign()`.
 */
final readonly class LogoDetails
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        /** The logo's address. */
        public string $url,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        $logo = self::object($body['logo'] ?? null) ?? [];

        return new self(
            result: Result::fromArray($body),
            url: self::text($logo['url'] ?? null),
        );
    }
}
