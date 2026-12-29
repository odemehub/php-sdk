<?php

declare(strict_types=1);

require_once __DIR__.'/page.php';

use Gurmehub\Odemehub\Enum\POSPaymentType;
use Gurmehub\Odemehub\Enum\POSSaleStatus;
use Gurmehub\Odemehub\Request\AbandonPOSSale;
use Gurmehub\Odemehub\Request\CreatePOSSale;
use Gurmehub\Odemehub\Request\POSSaleItem;
use Gurmehub\Odemehub\Request\POSSalePayment;
use Gurmehub\Odemehub\Request\RetrievePOSSales;
use Gurmehub\Odemehub\Response\POSSale;

/*
|--------------------------------------------------------------------------
| POS satışları
|--------------------------------------------------------------------------
|
| Satış çalışma alanının panelden eklenmiş POS cihazlarından birine (cihaz
| verilmezse varsayılana) gönderilir; yanıt hemen, satış çoğunlukla
| `pending` durumundayken döner, cihaz kartı bundan sonra bekler. Sonuç
| retrievePOSSales ile ya da pos_sale.* webhook'uyla öğrenilir. Aynı
| referans bir kez çekilir: zaman aşımında yeni referans değil aynısı
| gönderilir. Tamamlanamayan (`failed`) satıştan vazgeçilir; parçalı satış
| kartlarını her çağrıda birer birer geri verir.
|
*/

$message = null;

/** @var array<string, list<string>> $errors */
$errors = [];

$action = isSubmitted() ? posted('action') : null;

// Formdaki ödeme tipi; tanınmayan değer kart sayılır.
$paymentType = POSPaymentType::tryFrom(posted('payment_type')) ?? POSPaymentType::Card;

$outcome = match ($action) {
    'create' => attempt(fn () => client()->createPOSSale(new CreatePOSSale(
        reference: posted('reference'),
        paymentType: $paymentType,
        items: [new POSSaleItem(
            name: posted('item_name'),
            quantity: (int) posted('item_quantity'),
            unitAmount: posted('item_unit_amount'),
            taxRate: (int) posted('item_tax_rate'),
            discountAmount: postedOrNull('item_discount_amount'),
        )],
        posDeviceToken: postedOrNull('pos_device_token'),
        payments: $paymentType === POSPaymentType::Split ? [
            new POSSalePayment(POSPaymentType::Cash, posted('cash_amount')),
            new POSSalePayment(POSPaymentType::Card, posted('card_amount')),
        ] : null,
    )), $message, $errors),
    'abandon' => attempt(fn () => client()->abandonPOSSale(new AbandonPOSSale(posted('pos_sale_token'))), $message, $errors),
    default => null,
};

$sales = attempt(fn () => client()->retrievePOSSales(match ($action) {
    'retrieve' => postedOrNull('token') !== null
        ? RetrievePOSSales::byToken(posted('token'))
        : (postedOrNull('reference') !== null
            ? RetrievePOSSales::byReference(posted('reference'))
            : new RetrievePOSSales(createdFrom: postedOrNull('created_from'), createdTo: postedOrNull('created_to'))),
    default => RetrievePOSSales::latest(),
}), $message, $errors);

pageStart('POS satışları');

if ($outcome !== null) {
    notice($outcome->result->message ?? 'Tamam: '.($outcome->posSale->status->value ?? '-'), $outcome->result->successful);
} else {
    notice($message);
}

form([
    'Satış' => [
        'reference' => 'Referans (sizdeki; aynısı bir kez çekilir)',
        'pos_device_token' => 'POS cihazı token (boş: varsayılan)',
        'payment_type' => 'Ödeme tipi (cash, card, split)',
    ],
    'Kalem' => [
        'item_name' => 'Ürün adı',
        'item_quantity' => 'Adet',
        'item_unit_amount' => 'Birim fiyat (KDV dahil)',
        'item_tax_rate' => 'KDV oranı (0, 1, 10, 20)',
        'item_discount_amount' => 'İndirim',
    ],
    'Parçalı ödeme (yalnız split)' => [
        'cash_amount' => 'Nakit tutar',
        'card_amount' => 'Kart tutarı',
    ],
], $errors, 'Satışı gönder', ['pos_device_token', 'item_discount_amount', 'cash_amount', 'card_amount'], 'pos_sale', ['action' => 'create']);

echo '<form method="post"><input type="hidden" name="action" value="retrieve">';
echo '<h2>Sorgula (token, referans ya da en çok 7 gün; boş: son 7 gün)</h2><div class="grid">';
echo '<div><label for="token">Satış token</label><input id="token" name="token" value="'.e($action === 'retrieve' ? posted('token') : '').'"></div>';
echo '<div><label for="query_reference">Referans</label><input id="query_reference" name="reference" value="'.e($action === 'retrieve' ? posted('reference') : '').'"></div>';
echo '<div'.(isset($errors['created_to']) ? ' class="invalid"' : '').'><label for="created_from">Başlangıç (YYYY-AA-GG)</label><input id="created_from" name="created_from" value="'.e(posted('created_from')).'"></div>';
echo '<div><label for="created_to">Bitiş (YYYY-AA-GG)</label><input id="created_to" name="created_to" value="'.e(posted('created_to')).'"></div>';
echo '</div>';
echo '<div class="actions"><button class="button" type="submit">Satışları getir</button><a class="button" href="index.php">Başa dön</a></div></form>';

if ($outcome?->posSale !== null) {
    echo '<h2>Yanıttaki satış</h2>';
    posSaleTable($outcome->posSale);
}

if ($sales !== null) {
    echo '<h2>Satışlar (sayfa '.$sales->pagination->page.' / '.$sales->pagination->lastPage.'; toplam '.$sales->pagination->total.')</h2>';

    if ($sales->posSales === []) {
        echo '<p class="lead">Eşleşen satış yok.</p>';
    }

    foreach ($sales->posSales as $posSale) {
        posSaleTable($posSale);
    }
}

pageEnd();

/**
 * Bir satışın tablosu; tamamlanamayan API satışının altında vazgeçme düğmesi.
 */
function posSaleTable(POSSale $posSale): void
{
    echo '<form method="post"><table>';
    echo '<tr><td>token</td><td>'.e($posSale->token).'</td></tr>';
    echo '<tr><td>referans</td><td>'.e($posSale->reference ?? ($posSale->shopifyOrder === null ? '-' : 'Shopify '.$posSale->shopifyOrder->name)).'</td></tr>';
    echo '<tr><td>durum</td><td>'.e($posSale->status->value ?? '-').'</td></tr>';
    echo '<tr><td>tutar</td><td>'.e($posSale->amount.' '.($posSale->currency->value ?? '')).' — '.e($posSale->paymentType->value ?? '-').'</td></tr>';

    foreach ($posSale->payments as $payment) {
        echo '<tr><td>parça</td><td>'.e(($payment->type->value ?? '-').' '.$payment->amount).($payment->paidAt === null ? '' : ' ödendi').($payment->cancelledAt === null ? '' : ' iptal').'</td></tr>';
    }

    foreach ($posSale->items as $item) {
        echo '<tr><td>kalem</td><td>'.e($item->quantity.' × '.$item->name.' @ '.$item->unitAmount.' (%'.$item->taxRate.')'.($item->discountAmount === null ? '' : ' -'.$item->discountAmount)).'</td></tr>';
    }

    echo '<tr><td>cihaz</td><td>'.e($posSale->posDevice->name.' ('.$posSale->posDevice->token.')').'</td></tr>';
    echo '<tr><td>fiş no</td><td>'.e($posSale->receiptNo ?? '-').'</td></tr>';
    echo '<tr><td>hata</td><td>'.e($posSale->errorCode === null ? '-' : $posSale->errorCode.': '.$posSale->errorMessage).'</td></tr>';
    echo '<tr><td>created_at</td><td>'.e($posSale->createdAt ?? '-').'</td></tr>';
    echo '</table>';

    echo '<input type="hidden" name="pos_sale_token" value="'.e($posSale->token).'">';
    echo '<div class="actions">';

    if ($posSale->reference !== null && $posSale->status === POSSaleStatus::Failed) {
        echo '<button class="button" type="submit" name="action" value="abandon">Vazgeç</button>';
    }

    echo '</div></form>';
}
