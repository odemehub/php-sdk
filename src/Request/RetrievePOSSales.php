<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * POS sales asked after: the ones sent through the gateway, and the
 * Shopify POS sales rung up on the team's devices, which carry no
 * reference and are found by token or by the days they were made on.
 */
final readonly class RetrievePOSSales extends Retrieve
{
    public function path(): string
    {
        return 'retrieve-pos-sales';
    }
}
