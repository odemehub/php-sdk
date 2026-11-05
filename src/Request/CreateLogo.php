<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * A logo to keep for the team's checkout page, sent as base64 text: a
 * JPG, PNG or WEBP picture of at most 2 MB and 3000×3000 pixels. The
 * address that comes back is sent as the design's `logo`.
 */
final readonly class CreateLogo extends Message
{
    public function __construct(
        /** The picture as base64, bare or as a data URI (`data:image/png;base64,...`). */
        public string $content,
    ) {}

    /**
     * A logo from the picture's own bytes, e.g. what `file_get_contents()`
     * reads off it.
     */
    public static function fromBytes(string $bytes): self
    {
        return new self(base64_encode($bytes));
    }

    public function path(): string
    {
        return 'create-logo';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['logo' => ['content' => $this->content]];
    }
}
