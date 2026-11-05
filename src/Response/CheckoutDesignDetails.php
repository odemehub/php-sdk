<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to asking after the team's checkout design or changing it:
 * the design as it now stands.
 */
final readonly class CheckoutDesignDetails
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        public CheckoutDesign $checkoutDesign,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            checkoutDesign: CheckoutDesign::fromArray(self::object($body['checkout_design'] ?? null) ?? []),
        );
    }
}
