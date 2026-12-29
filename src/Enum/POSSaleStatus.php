<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Enum;

/**
 * Where a POS sale stands. `Pending` is queued and `Processing` is at the
 * device; `Printed` is a Shopify POS sale whose receipt is out but whose
 * order is not yet marked paid. `Completed` is done. `Unprinted` took the
 * money but printed no receipt: send the same reference again to print it.
 * `Failed` took nothing or stopped partway: send it again, or give up on it.
 * `Abandoned` was given up on; `Refunded` was done and then given back.
 */
enum POSSaleStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Printed = 'printed';
    case Completed = 'completed';
    case Unprinted = 'unprinted';
    case Failed = 'failed';
    case Abandoned = 'abandoned';
    case Refunded = 'refunded';
}
