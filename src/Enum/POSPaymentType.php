<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Enum;

/**
 * How the customer pays for a POS sale: in cash, by card, or split into
 * parts. A part of a split sale is itself cash or card, never split.
 */
enum POSPaymentType: string
{
    case Cash = 'cash';
    case Card = 'card';
    case Split = 'split';
}
