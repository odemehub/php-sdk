<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * A change to how the team's checkout page is dressed. Only what is given
 * is written; the rest stays as it is. Terms the payer has to accept need
 * an address to point at, sent now or kept from before.
 */
final readonly class UpdateCheckoutDesign extends Message
{
    /**
     * @param  list<string>  $clear  Fields to set to nothing: 'logo', 'terms_url'.
     */
    public function __construct(
        /** The logo's address, as `createLogo()` gives it back. */
        public ?string $logo = null,
        /** `standard` or `card`. */
        public ?string $layout = null,
        /** Whether the order summary and the form swap sides. */
        public ?bool $isReversed = null,
        /** The summary's colour, as `#rrggbb`. */
        public ?string $summaryColor = null,
        /** The colour of buttons and links, as `#rrggbb`. */
        public ?string $accentColor = null,
        /** The typeface, e.g. `default`, `inter`, `roboto`. */
        public ?string $font = null,
        /** `rounded`, `rectangular` or `pill`. */
        public ?string $formStyle = null,
        /** Whether the payer may enter a coupon. */
        public ?bool $takesCoupons = null,
        /** Whether the payer picks one of the team's shipping methods. */
        public ?bool $offersShippingMethods = null,
        /** What the pay button says: `auto`, `pay`, `book`, `donate` or `subscribe`. */
        public ?string $submitType = null,
        /** How payment methods are shown: `list` or `tabs`. */
        public ?string $paymentMethodStyle = null,
        /** Whether the payer has to accept the terms before paying. */
        public ?bool $requiresTerms = null,
        /** The address of the terms, http or https. */
        public ?string $termsUrl = null,
        /** Whether the payer may bill a company. */
        public ?bool $takesCompany = null,
        public array $clear = [],
    ) {}

    public function path(): string
    {
        return 'update-checkout-design';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $design = self::said([
            'logo' => $this->logo,
            'layout' => $this->layout,
            'is_reversed' => $this->isReversed,
            'summary_color' => $this->summaryColor,
            'accent_color' => $this->accentColor,
            'font' => $this->font,
            'form_style' => $this->formStyle,
            'takes_coupons' => $this->takesCoupons,
            'offers_shipping_methods' => $this->offersShippingMethods,
            'submit_type' => $this->submitType,
            'payment_method_style' => $this->paymentMethodStyle,
            'requires_terms' => $this->requiresTerms,
            'terms_url' => $this->termsUrl,
            'takes_company' => $this->takesCompany,
        ]);

        foreach ($this->clear as $field) {
            $design[$field] = null;
        }

        return ['checkout_design' => $design];
    }
}
