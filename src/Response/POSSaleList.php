<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * One page of the POS sales asked after, oldest first, Shopify POS sales
 * among them; an empty page when nothing matched. The days answered are
 * the ones the gateway used when the sales were asked for by days: the
 * ones asked for, or the last seven when none were.
 */
final readonly class POSSaleList
{
    use ReadsFields;

    /**
     * @param  list<POSSale>  $posSales
     */
    public function __construct(
        public Result $result,
        /** The first day listed, as `YYYY-MM-DD` in the team's timezone; null when asked by token or reference. */
        public ?string $createdFrom,
        /** The last day listed, the same way. */
        public ?string $createdTo,
        public Pagination $pagination,
        public array $posSales,
    ) {}

    /**
     * @param  array<string, mixed>  $body
     */
    public static function fromArray(array $body): self
    {
        return new self(
            result: Result::fromArray($body),
            createdFrom: self::said($body['created_from'] ?? null),
            createdTo: self::said($body['created_to'] ?? null),
            pagination: Pagination::fromArray(self::object($body['pagination'] ?? null) ?? []),
            posSales: self::each($body['pos_sales'] ?? null, POSSale::fromArray(...)),
        );
    }
}
