<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * The answer to sending a POS sale or giving up on one: the sale as it now
 * stands. A sale just sent is usually still `pending`; what became of it
 * is asked for with `retrievePOSSales`, or comes as a webhook. A step the
 * device refused is not an exception: the result says why, and the sale
 * is left as it was.
 */
final readonly class POSSaleDetails
{
    use ReadsFields;

    public function __construct(
        public Result $result,
        /** The sale as it now stands. */
        public ?POSSale $posSale,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        $posSale = self::object($body['pos_sale'] ?? null);

        return new self(
            result: Result::fromArray($body),
            posSale: $posSale === null ? null : POSSale::fromArray($posSale),
        );
    }
}
