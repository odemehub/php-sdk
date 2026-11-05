<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * The payment providers an account may be added for, each with the
 * settings it asks for. Nothing is sent but the signature.
 */
final readonly class RetrieveProviders extends Message
{
    public function path(): string
    {
        return 'retrieve-providers';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [];
    }
}
