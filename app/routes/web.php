<?php

use App\Livewire\OrderPanel;
use App\Livewire\AdminPanel;
use App\Livewire\InvoicesPanel;
use App\Livewire\SellerPanel;
use App\Services\AdminDisputeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/orders', OrderPanel::class)->name('orders');
Route::get('/seller', SellerPanel::class)->name('seller');
Route::get('/invoices', InvoicesPanel::class)->name('invoices');
Route::get('/admin', AdminPanel::class)->defaults('section', 'users')->name('admin');
Route::get('/admin/users', AdminPanel::class)->defaults('section', 'users')->name('admin.users');
Route::get('/admin/orders', AdminPanel::class)->defaults('section', 'orders')->name('admin.orders');
Route::get('/admin/complaints', AdminPanel::class)->defaults('section', 'complaints')->name('admin.complaints');
Route::get('/admin/reports', AdminPanel::class)->defaults('section', 'reports')->name('admin.reports');
Route::get('/admin/settings', AdminPanel::class)->defaults('section', 'settings')->name('admin.settings');

Route::patch('/admin/complaints/{id}/resolve', function (string $id) {
    $decision = request()->string('decision')->toString();
    $note = request()->string('note')->toString();

    $ok = AdminDisputeService::resolveCase(
        caseId: $id,
        decision: $decision,
        adminId: 'mvp-admin',
        note: $note !== '' ? $note : null
    );

    if (! $ok) {
        return response()->json(['ok' => false, 'message' => 'Nie udało się rozstrzygnąć sprawy.'], 422);
    }

    return response()->json(['ok' => true]);
})->name('admin.complaints.resolve');

Route::get('/admin/reports/sales.pdf', function () {
    $data = (new \App\Livewire\AdminPanel())->salesReportRows();
    return Barryvdh\DomPDF\Facade\Pdf::loadView('reports.sales', ['report' => $data])->download('sales-report.pdf');
})->name('admin.reports.sales.pdf');

Route::get('/admin/reports/refunds.pdf', function () {
    $data = (new \App\Livewire\AdminPanel())->refundReportRows();
    return Barryvdh\DomPDF\Facade\Pdf::loadView('reports.refunds', ['report' => $data])->download('refunds-report.pdf');
})->name('admin.reports.refunds.pdf');

Route::get('/admin/reports/orders.pdf', function () {
    $data = (new \App\Livewire\AdminPanel())->orderRows();
    return Barryvdh\DomPDF\Facade\Pdf::loadView('reports.orders', ['orders' => $data])->download('orders-report.pdf');
})->name('admin.reports.orders.pdf');

Route::get('/invoices/{invoice}/pdf', function (string $invoiceId) {
    $invoice = DB::table('faktury')->where('id', $invoiceId)->first();

    if (! $invoice) {
        abort(404);
    }

    $order = DB::table('zamowienia as z')
        ->select(
            'z.id',
            'z.numer_zamowienia',
            'z.data_zamowienia',
            'z.uwagi',
            'k.imie as k_imie',
            'k.nazwisko as k_nazwisko',
            'kd.email as k_email',
            'kt.kod_kraju as k_kod_kraju',
            'kt.numer as k_telefon',
            's.imie as s_imie',
            's.nazwisko as s_nazwisko',
            'sd.email as s_email',
            'st.kod_kraju as s_kod_kraju',
            'st.numer as s_telefon'
        )
        ->leftJoin('klienci as k', 'z.klient_id', '=', 'k.id')
        ->leftJoin('dane_kontaktowe as kd', 'k.dane_kontaktowe_id', '=', 'kd.id')
        ->leftJoin('telefony as kt', 'kd.telefon_id', '=', 'kt.id')
        ->leftJoin('sprzedawcy as s', 'z.sprzedawca_id', '=', 's.id')
        ->leftJoin('dane_kontaktowe as sd', 's.dane_kontaktowe_id', '=', 'sd.id')
        ->leftJoin('telefony as st', 'sd.telefon_id', '=', 'st.id')
        ->where('z.id', $invoice->zamowienie_id)
        ->first();

    if (! $order) {
        abort(404);
    }

    $positionsRows = DB::table('pozycje_zamowienia as p')
        ->select(
            'p.ilosc',
            'p.cena_jednostkowa',
            'p.rabat',
            'p.cena_brutto',
            'v.kategoria as vat_code',
            'v.wartosc as vat_percent',
            'w.nazwa as wariant_nazwa',
            'pr.nazwa as produkt_nazwa'
        )
        ->leftJoin('warianty_produktu as w', 'p.wariant_id', '=', 'w.id')
        ->leftJoin('produkt as pr', 'w.produkt_id', '=', 'pr.id')
        ->leftJoin('vat as v', 'p.vat_id', '=', 'v.id')
        ->where('p.zamowienie_id', $invoice->zamowienie_id)
        ->get();

    $positions = [];
    foreach ($positionsRows as $pos) {
        $positions[] = [
            'nazwa' => trim(($pos->produkt_nazwa ?? '') . ' · ' . ($pos->wariant_nazwa ?? 'produkt')),
            'ilosc' => $pos->ilosc,
            'cena_jednostkowa' => floatval($pos->cena_jednostkowa ?? 0),
            'rabat' => floatval($pos->rabat ?? 0),
            'vat' => $pos->vat_code ?? null,
            'vat_percent' => $pos->vat_percent ?? null,
            'cena_brutto' => floatval($pos->cena_brutto ?? 0),
        ];
    }

    $statusRow = DB::table('statusy_zamowienia')
        ->where('zamowienie_id', $invoice->zamowienie_id)
        ->orderBy('data_zmiany', 'desc')
        ->first();

    $platnosc = DB::table('platnosci')
        ->where('zamowienie_id', $invoice->zamowienie_id)
        ->orderBy('data', 'desc')
        ->first();

    $klientName = trim(($order->k_imie ?? '') . ' ' . ($order->k_nazwisko ?? '')) ?: 'Klient';
    $sprzedawcaName = trim(($order->s_imie ?? '') . ' ' . ($order->s_nazwisko ?? '')) ?: 'Sprzedawca';

    $orderData = [
        'id' => $order->id,
        'numer_zamowienia' => $order->numer_zamowienia,
        'invoice_number' => str_replace('FAK', 'FV', (string) ($invoice->nr_faktury ?? '')),
        'data_zamowienia' => $order->data_zamowienia,
        'uwagi' => $order->uwagi,
        'klient' => [
            'pelna_nazwa' => $klientName,
            'email' => $order->k_email ?? null,
            'telefon' => trim(($order->k_kod_kraju ?? '') . ' ' . ($order->k_telefon ?? '')) ?: null,
        ],
        'sprzedawca' => [
            'pelna_nazwa' => $sprzedawcaName,
            'email' => $order->s_email ?? null,
            'telefon' => trim(($order->s_kod_kraju ?? '') . ' ' . ($order->s_telefon ?? '')) ?: null,
        ],
        'status' => $statusRow->status ?? 'nieznany',
        'platnosc' => [
            'metoda' => $platnosc->metoda ?? '-',
            'status' => $platnosc->status ?? '-',
        ],
        'pozycje' => $positions,
        'wartosci' => [
            'netto' => floatval($invoice->cena_netto ?? 0),
            'vat' => max(floatval($invoice->cena_brutto ?? 0) - floatval($invoice->cena_netto ?? 0), 0),
            'brutto' => floatval($invoice->cena_brutto ?? 0),
        ],
    ];

    $safeOrderNumber = trim((string) preg_replace('/[^A-Za-z0-9._-]+/', '-', (string) $orderData['numer_zamowienia']), '-_.');
    $filename = sprintf('%s-faktura.pdf', $safeOrderNumber !== '' ? $safeOrderNumber : 'faktura');

    return Pdf::loadView('invoices.order-invoice', [
        'order' => $orderData,
        'issuedAt' => now(),
    ])->download($filename);
})->name('invoices.download');
