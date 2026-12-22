<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub\Request;

/**
 * Where a customer is billed, or where their goods go. A payment and a
 * kept card need the person fields on the billing address, unless the team fills what is left out from its default payer
 * (Varsayılan Ödeyen); an order or a subscription takes whatever is known
 * and asks the payer for the rest on the checkout page.
 *
 * The three company fields are read on the billing address only, and
 * always together: a company is no use on an invoice half given, and the
 * gateway turns down an address that names one of them without the others.
 *
 * Outside Türkiye (`country` other than `TR`) the province is the city, the
 * district is the state or region and may be left out, and so may the
 * postal code anywhere.
 */
final readonly class Address
{
    public function __construct(
        public ?string $firstname = null,
        public ?string $lastname = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $address = null,
        public ?string $district = null,
        public ?string $province = null,
        public ?string $country = null,
        /** The company the customer is billed as. Billing address only. */
        public ?string $companyTitle = null,
        public ?string $taxNumber = null,
        public ?string $taxOffice = null,
        /** Optional everywhere; asked of a customer abroad. */
        public ?string $postalCode = null,
    ) {}

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return array_filter([
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'district' => $this->district,
            'province' => $this->province,
            'country' => $this->country,
            'postal_code' => $this->postalCode,
            'company_title' => $this->companyTitle,
            'tax_number' => $this->taxNumber,
            'tax_office' => $this->taxOffice,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
