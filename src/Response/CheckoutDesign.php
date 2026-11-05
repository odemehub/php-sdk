<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Response;

/**
 * How the team's checkout page is dressed. A team that never changed it
 * reads at the defaults. The fixed sets of values are left as text, so a
 * value the gateway adds later never stops the answer from being read.
 */
final readonly class CheckoutDesign
{
    use ReadsFields;

    public function __construct(
        /** The logo's address; null when there is none. */
        public ?string $logo,
        /** `standard` or `card`. */
        public string $layout,
        /** Whether the order summary and the form swap sides. */
        public bool $isReversed,
        /** The summary's colour, as `#rrggbb`. */
        public string $summaryColor,
        /** The colour of buttons and links, as `#rrggbb`. */
        public string $accentColor,
        /** The typeface, e.g. `default`, `inter`, `roboto`. */
        public string $font,
        /** `rounded`, `rectangular` or `pill`. */
        public string $formStyle,
        /** Whether the payer may enter a coupon. */
        public bool $takesCoupons,
        /** Whether the payer picks one of the team's shipping methods. */
        public bool $offersShippingMethods,
        /** What the pay button says: `auto`, `pay`, `book`, `donate` or `subscribe`. */
        public string $submitType,
        /** How payment methods are shown: `list` or `tabs`. */
        public string $paymentMethodStyle,
        /** Whether the payer has to accept the terms before paying. */
        public bool $requiresTerms,
        /** The address of the terms; null when there is none. */
        public ?string $termsUrl,
        /** Whether the payer may bill a company. */
        public bool $takesCompany,
    ) {}

    /**
     * @param  array<string, mixed>  $checkoutDesign
     */
    public static function fromArray(array $checkoutDesign): self
    {
        return new self(
            logo: self::said($checkoutDesign['logo'] ?? null),
            layout: self::text($checkoutDesign['layout'] ?? null),
            isReversed: (bool) ($checkoutDesign['is_reversed'] ?? false),
            summaryColor: self::text($checkoutDesign['summary_color'] ?? null),
            accentColor: self::text($checkoutDesign['accent_color'] ?? null),
            font: self::text($checkoutDesign['font'] ?? null),
            formStyle: self::text($checkoutDesign['form_style'] ?? null),
            takesCoupons: (bool) ($checkoutDesign['takes_coupons'] ?? false),
            offersShippingMethods: (bool) ($checkoutDesign['offers_shipping_methods'] ?? false),
            submitType: self::text($checkoutDesign['submit_type'] ?? null),
            paymentMethodStyle: self::text($checkoutDesign['payment_method_style'] ?? null),
            requiresTerms: (bool) ($checkoutDesign['requires_terms'] ?? false),
            termsUrl: self::said($checkoutDesign['terms_url'] ?? null),
            takesCompany: (bool) ($checkoutDesign['takes_company'] ?? false),
        );
    }
}
