<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * One setting a payment provider asks for: the key it is sent under in
 * `settings`, what the panel calls it and, for a choice, the values it
 * may take.
 */
final readonly class ProviderField
{
    use ReadsFields;

    /**
     * @param  array<array-key, string>|null  $options  For a `select`, the values it may take, each with what the panel calls it; null for `text`.
     */
    public function __construct(
        /** The key the setting is sent under in `settings`, e.g. `api_key`; its test one has a `test_` prefix. */
        public string $key,
        /** Whether the setting has to be given for the environment the team works in. */
        public bool $required,
        /** `text` or `select`. */
        public string $type,
        /** What the panel calls the setting, e.g. `API Key`. */
        public string $label,
        public ?array $options,
    ) {}

    /**
     * @param  array<string, mixed>  $field
     */
    public static function fromArray(array $field): self
    {
        $options = self::object($field['options'] ?? null);

        return new self(
            key: self::text($field['key'] ?? null),
            required: (bool) ($field['required'] ?? false),
            type: self::text($field['type'] ?? null),
            label: self::text($field['label'] ?? null),
            options: $options === null ? null : array_map(self::text(...), $options),
        );
    }
}
