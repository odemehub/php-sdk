<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub;

use Gurmehub\Odemehub\Exception\SignatureException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;

/**
 * The gateway, as this application talks to it. Every request leaves signed
 * with the team's secret and every answer is checked against it, so both
 * sides can tell the other really is who it says it is.
 *
 * There is one method per endpoint, named after it: `create-order` is
 * `createOrder()`, and takes a `Request\CreateOrder`.
 */
final class Client
{
    private readonly Signature $signature;

    private readonly Transport $transport;

    public function __construct(
        private readonly Options $options,
        ?ClientInterface $http = null,
    ) {
        $this->signature = new Signature($options->apiSecret);
        $this->transport = new Transport($http ?? new GuzzleClient(['timeout' => 60]), $this->signature, $options->apiKey);
    }

    /**
     * Start a payment the customer confirms with their bank. A successful
     * answer is not a settled payment: the customer still has to be sent
     * to the address it comes back with, and `retrievePayments` says what
     * became of it once they are back.
     */
    public function securePayment(Request\SecurePayment $payment): Response\SecurePayment
    {
        return Response\SecurePayment::fromArray($this->send($payment));
    }

    /**
     * Charge a payment straight to the card. A successful answer is a
     * settled payment.
     */
    public function regularPayment(Request\RegularPayment $payment): Response\Payment
    {
        return Response\Payment::fromArray($this->send($payment));
    }

    /**
     * Give money back out of a payment the provider has settled, whole or
     * in part.
     */
    public function refundPayment(Request\RefundPayment $refund): Response\GiveBack
    {
        return Response\GiveBack::fromArray($this->send($refund));
    }

    /**
     * Take back the whole of a payment the provider has not settled yet.
     */
    public function cancelPayment(Request\CancelPayment $cancel): Response\GiveBack
    {
        return Response\GiveBack::fromArray($this->send($cancel));
    }

    /**
     * Payments as they stand — by token, every attempt under one of the
     * merchant's own references, or the ones made between two days — each
     * with its state, amount and what became of its money.
     */
    public function retrievePayments(Request\RetrievePayments $payments): Response\PaymentList
    {
        return Response\PaymentList::fromArray($this->send($payments));
    }

    /**
     * Ask what is known about a card from the head of its number, and how
     * the amount may be paid off on it. Nothing is charged and nothing is
     * written down.
     */
    public function retrieveBin(Request\RetrieveBin $bin): Response\Bin
    {
        return Response\Bin::fromArray($this->send($bin));
    }

    /**
     * Open an order to be paid on the gateway's own page. Every call opens
     * a new order under a new token, even under a reference sent before;
     * keep the token to change it or ask after it. Nothing is charged here;
     * the customer is sent to the address that comes back and pays there.
     */
    public function createOrder(Request\CreateOrder $order): Response\OrderDetails
    {
        return Response\OrderDetails::fromArray($this->send($order));
    }

    /**
     * Orders as they stand — by token, by the merchant's own reference, or
     * the ones opened between two days — each with its customer.
     */
    public function retrieveOrders(Request\RetrieveOrders $orders): Response\OrderList
    {
        return Response\OrderList::fromArray($this->send($orders));
    }

    /**
     * Change an open order. Only what is sent is written.
     */
    public function updateOrder(Request\UpdateOrder $order): Response\OrderDetails
    {
        return Response\OrderDetails::fromArray($this->send($order));
    }

    /**
     * Open a payment link. Every call opens a new link under a new token,
     * even under a reference sent before; keep the token to change it or
     * ask after it. The address that comes back is the link itself.
     */
    public function createPaymentLink(Request\CreatePaymentLink $link): Response\PaymentLinkDetails
    {
        return Response\PaymentLinkDetails::fromArray($this->send($link));
    }

    /**
     * Payment links as they stand, each with the latest fifty payment
     * attempts made on it and how many there have been in all.
     */
    public function retrievePaymentLinks(Request\RetrievePaymentLinks $links): Response\PaymentLinkList
    {
        return Response\PaymentLinkList::fromArray($this->send($links));
    }

    /**
     * Change a payment link: its lines or the amount the payer picks, its
     * money, its last day, whether it takes payments. Only what is sent is
     * written.
     */
    public function updatePaymentLink(Request\UpdatePaymentLink $link): Response\PaymentLinkDetails
    {
        return Response\PaymentLinkDetails::fromArray($this->send($link));
    }

    /**
     * Payments made at the team's links as they stand — by token, by their
     * `LINKPAY` number, or the ones made between two days — each with what
     * was paid, the link it was paid at, the payer as they billed
     * themselves and, once it is paid, the attempt that paid it.
     */
    public function retrieveLinkPayments(Request\RetrieveLinkPayments $linkPayments): Response\LinkPaymentList
    {
        return Response\LinkPaymentList::fromArray($this->send($linkPayments));
    }

    /**
     * Open a subscription, its first renewal to be paid on the gateway's
     * own page and the rest taken from the card kept then. Every call opens
     * a new subscription under a new token, even under a reference sent
     * before; keep the token to change, cancel or ask after it.
     */
    public function createSubscription(Request\CreateSubscription $subscription): Response\SubscriptionDetails
    {
        return Response\SubscriptionDetails::fromArray($this->send($subscription));
    }

    /**
     * Subscriptions as they stand, each with its customer and the renewal
     * it is on.
     */
    public function retrieveSubscriptions(Request\RetrieveSubscriptions $subscriptions): Response\SubscriptionList
    {
        return Response\SubscriptionList::fromArray($this->send($subscriptions));
    }

    /**
     * Change a subscription, or call it off with the status `cancelled`.
     * Only what is sent is written. Nothing is given back on a
     * cancellation: the customer is served to the end of what they paid
     * for, and nothing is charged after that.
     */
    public function updateSubscription(Request\UpdateSubscription $subscription): Response\SubscriptionDetails
    {
        return Response\SubscriptionDetails::fromArray($this->send($subscription));
    }

    /**
     * Keep a card for a customer without making a payment on it.
     */
    public function createSavedCard(Request\CreateSavedCard $savedCard): Response\SavedCardDetails
    {
        return Response\SavedCardDetails::fromArray($this->send($savedCard));
    }

    /**
     * Kept cards — by token, every card of a customer by their reference,
     * or the ones kept between two days — each with its customer, the
     * default first.
     */
    public function retrieveSavedCards(Request\RetrieveSavedCards $savedCards): Response\SavedCardList
    {
        return Response\SavedCardList::fromArray($this->send($savedCards));
    }

    /**
     * Make a kept card the one its customer pays with by default.
     */
    public function updateSavedCard(Request\UpdateSavedCard $savedCard): Response\SavedCardDetails
    {
        return Response\SavedCardDetails::fromArray($this->send($savedCard));
    }

    /**
     * Let go of a kept card, at the provider and with the gateway.
     */
    public function deleteSavedCard(Request\DeleteSavedCard $savedCard): Response\DeletedSavedCard
    {
        return Response\DeletedSavedCard::fromArray($this->send($savedCard));
    }

    /**
     * The banks whose accounts may be added for Banka Hareketleri, each
     * with the credentials it asks for.
     */
    public function retrieveBanks(Request\RetrieveBanks $banks): Response\BankList
    {
        return Response\BankList::fromArray($this->send($banks));
    }

    /**
     * Add a bank account whose movements are to be read. The bank is asked
     * first; credentials it turns down add nothing, and the answer says
     * why. Keep the token: the account's movements are asked for by it.
     */
    public function createBankAccount(Request\CreateBankAccount $bankAccount): Response\BankAccountDetails
    {
        return Response\BankAccountDetails::fromArray($this->send($bankAccount));
    }

    /**
     * Bank accounts as they stand — by token, or every account of the
     * team's — each with when its movements were last read from the bank.
     */
    public function retrieveBankAccounts(Request\RetrieveBankAccounts $bankAccounts): Response\BankAccountList
    {
        return Response\BankAccountList::fromArray($this->send($bankAccounts));
    }

    /**
     * Rename a bank account or replace its credentials. New credentials
     * are tried against the bank first; ones it turns down change nothing.
     */
    public function updateBankAccount(Request\UpdateBankAccount $bankAccount): Response\BankAccountDetails
    {
        return Response\BankAccountDetails::fromArray($this->send($bankAccount));
    }

    /**
     * Remove a bank account, with every movement read off it.
     */
    public function deleteBankAccount(Request\DeleteBankAccount $bankAccount): Response\DeletedBankAccount
    {
        return Response\DeletedBankAccount::fromArray($this->send($bankAccount));
    }

    /**
     * One bank movement by its token, as a `bank_transaction.*` webhook
     * names it, or the movements on one or more bank accounts over at most
     * seven days, a page at a time, oldest first. They are read from what
     * the gateway keeps, which it reads from the bank within the hour.
     */
    public function retrieveBankTransactions(Request\RetrieveBankTransactions $bankTransactions): Response\BankTransactionList
    {
        return Response\BankTransactionList::fromArray($this->send($bankTransactions));
    }

    /**
     * Send a sale to one of the team's POS devices, the default one when
     * none is named. The answer comes at once, the sale usually still
     * `pending`: the device takes the card after it, and `retrievePOSSales`
     * or a `pos_sale.*` webhook says what became of it. A reference is rung
     * up once; send the same one again after a timeout, never a new one.
     */
    public function createPOSSale(Request\CreatePOSSale $posSale): Response\POSSaleDetails
    {
        return Response\POSSaleDetails::fromArray($this->send($posSale));
    }

    /**
     * POS sales as they stand — by token, by the merchant's own reference,
     * or the ones made between two days — a page at a time, oldest first,
     * the Shopify POS sales on the team's devices among them.
     */
    public function retrievePOSSales(Request\RetrievePOSSales $posSales): Response\POSSaleList
    {
        return Response\POSSaleList::fromArray($this->send($posSales));
    }

    /**
     * Give up on a sale sent through the gateway that failed. A split sale
     * gives its cards back one call at a time: call again while the sale
     * that comes back is still `failed`, until it is `abandoned`. A step
     * the device refuses changes nothing, and the result says why.
     */
    public function abandonPOSSale(Request\AbandonPOSSale $posSale): Response\POSSaleDetails
    {
        return Response\POSSaleDetails::fromArray($this->send($posSale));
    }

    /**
     * The payment providers an account may be added for, each with the
     * settings it asks for. Open only to a team a partner opened.
     */
    public function retrieveProviders(Request\RetrieveProviders $providers = new Request\RetrieveProviders): Response\ProviderList
    {
        return Response\ProviderList::fromArray($this->send($providers));
    }

    /**
     * Add a payment account. The provider is not asked whether it takes
     * the settings, as the panel does not ask either; keep the token, a
     * payment is routed to the account by it. Open only to a team a
     * partner opened.
     */
    public function createPaymentProvider(Request\CreatePaymentProvider $paymentProvider): Response\PaymentProviderDetails
    {
        return Response\PaymentProviderDetails::fromArray($this->send($paymentProvider));
    }

    /**
     * Payment accounts as they stand — by token, or every account of the
     * team's — never with their settings. Open only to a team a partner
     * opened.
     */
    public function retrievePaymentProviders(Request\RetrievePaymentProviders $paymentProviders = new Request\RetrievePaymentProviders): Response\PaymentProviderList
    {
        return Response\PaymentProviderList::fromArray($this->send($paymentProviders));
    }

    /**
     * Rename a payment account, replace some of its settings, or make it
     * the team's default. Only what is sent is written. Open only to a
     * team a partner opened.
     */
    public function updatePaymentProvider(Request\UpdatePaymentProvider $paymentProvider): Response\PaymentProviderDetails
    {
        return Response\PaymentProviderDetails::fromArray($this->send($paymentProvider));
    }

    /**
     * Remove a payment account. One a Gate rule still routes payments to
     * is not removed (422). Open only to a team a partner opened.
     */
    public function deletePaymentProvider(Request\DeletePaymentProvider $paymentProvider): Response\DeletedPaymentProvider
    {
        return Response\DeletedPaymentProvider::fromArray($this->send($paymentProvider));
    }

    /**
     * Put down an address webhooks are posted to, with the events it
     * hears about. Open only to a team a partner opened.
     */
    public function createWebhookEndpoint(Request\CreateWebhookEndpoint $webhookEndpoint): Response\WebhookEndpointDetails
    {
        return Response\WebhookEndpointDetails::fromArray($this->send($webhookEndpoint));
    }

    /**
     * Webhook addresses as they stand — by token, or every address of the
     * team's. Open only to a team a partner opened.
     */
    public function retrieveWebhookEndpoints(Request\RetrieveWebhookEndpoints $webhookEndpoints = new Request\RetrieveWebhookEndpoints): Response\WebhookEndpointList
    {
        return Response\WebhookEndpointList::fromArray($this->send($webhookEndpoints));
    }

    /**
     * Change a webhook address, its events, or switch it on or off. Only
     * what is sent is written. Open only to a team a partner opened.
     */
    public function updateWebhookEndpoint(Request\UpdateWebhookEndpoint $webhookEndpoint): Response\WebhookEndpointDetails
    {
        return Response\WebhookEndpointDetails::fromArray($this->send($webhookEndpoint));
    }

    /**
     * Take a webhook address away. Open only to a team a partner opened.
     */
    public function deleteWebhookEndpoint(Request\DeleteWebhookEndpoint $webhookEndpoint): Response\DeletedWebhookEndpoint
    {
        return Response\DeletedWebhookEndpoint::fromArray($this->send($webhookEndpoint));
    }

    /**
     * Rename the team, or give it another timezone. Only what is sent is
     * written. Open only to a team a partner opened.
     */
    public function updateTeam(Request\UpdateTeam $team): Response\TeamDetails
    {
        return Response\TeamDetails::fromArray($this->send($team));
    }

    /**
     * How the team's checkout page is dressed. Open only to a team a
     * partner opened.
     */
    public function retrieveCheckoutDesign(Request\RetrieveCheckoutDesign $checkoutDesign = new Request\RetrieveCheckoutDesign): Response\CheckoutDesignDetails
    {
        return Response\CheckoutDesignDetails::fromArray($this->send($checkoutDesign));
    }

    /**
     * Change how the team's checkout page is dressed; every payer sees it
     * from the next page they open. Only what is sent is written. Open
     * only to a team a partner opened.
     */
    public function updateCheckoutDesign(Request\UpdateCheckoutDesign $checkoutDesign): Response\CheckoutDesignDetails
    {
        return Response\CheckoutDesignDetails::fromArray($this->send($checkoutDesign));
    }

    /**
     * Keep a logo and get the address it is kept at, to be sent as the
     * design's `logo` with `updateCheckoutDesign()`. Open only to a team a
     * partner opened.
     */
    public function createLogo(Request\CreateLogo $logo): Response\LogoDetails
    {
        return Response\LogoDetails::fromArray($this->send($logo));
    }

    /**
     * Read a word the gateway posted to one of the merchant's webhook
     * addresses. Hand it the request exactly as it arrived — the method,
     * the path of the address it came to (without the query string), the
     * raw body and the two headers — and nothing in it is believed until
     * the signature is checked against the secret.
     *
     *     $webhook = $client->webhook(
     *         $_SERVER['REQUEST_METHOD'],
     *         parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
     *         file_get_contents('php://input'),
     *         $_SERVER['HTTP_X_TIMESTAMP'] ?? null,
     *         $_SERVER['HTTP_X_SIGNATURE'] ?? null,
     *     );
     *
     * The word only names what it is about; ask the gateway what became
     * of it before acting on it. Answer the gateway with any 2xx once the
     * word is taken; it tries again, up to five times, until it hears one.
     *
     * @throws SignatureException
     */
    public function webhook(string $method, string $path, string $body, ?string $timestamp, ?string $signature): Response\Webhook
    {
        if (! $this->verifyWebhook($method, $path, $body, $timestamp, $signature)) {
            throw new SignatureException('Bildirimin imzası doğrulanamadı; bildirim ödeme geçidinden gelmemiş olabilir.');
        }

        return Response\Webhook::fromArray($this->transport->decode($body, 0));
    }

    /**
     * Whether a word that arrived at a webhook address was signed by the
     * gateway with this team's secret, recently enough to be taken. The
     * path is the address's own, with its leading slash and without the
     * query string; the body is the raw text, byte for byte.
     */
    public function verifyWebhook(string $method, string $path, string $body, ?string $timestamp, ?string $signature): bool
    {
        return $this->signature->verify($method, $path, $body, $timestamp, $signature);
    }

    /**
     * Sign what is being asked for, hand it to the team's gateway and read
     * the answer back.
     *
     * @return array<string, mixed>
     */
    private function send(Request\Message $message): array
    {
        return $this->transport->send($message, $this->options->path($message->path()), $this->options->url($message->path()));
    }
}
