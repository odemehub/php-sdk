<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * How the team's checkout page is dressed. Nothing is sent but the
 * signature.
 */
final readonly class RetrieveCheckoutDesign extends Message
{
    public function path(): string
    {
        return 'retrieve-checkout-design';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [];
    }
}
