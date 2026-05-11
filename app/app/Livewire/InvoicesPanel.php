<?php

namespace App\Livewire;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class InvoicesPanel extends Component
{
    public ?string $actionNotice = null;
    public ?string $selectedInvoiceId = null;
    public string $invoiceSearch = '';
    public ?string $invoiceDateFrom = null;
    public ?string $invoiceDateTo = null;
    public ?string $invoiceMinAmount = null;
    public ?string $invoiceMaxAmount = null;

    #[\Livewire\Attributes\Computed]
    public function selectedInvoiceDetail(): ?array
    {
        if (! $this->selectedInvoiceId) {
            return null;
        }

        return $this->buildInvoiceDetail($this->selectedInvoiceId);
    }

    public function mount(): void
    {
        $this->selectedInvoiceId = DB::table('faktury')->orderBy('data_wystawienia', 'desc')->value('id');
    }

    public function updatedInvoiceSearch(): void
    {
        $this->syncSelectionWithFilters();
    }

    public function updatedInvoiceDateFrom(): void
    {
        $this->syncSelectionWithFilters();
    }

    public function updatedInvoiceDateTo(): void
    {
        $this->syncSelectionWithFilters();
    }

    public function updatedInvoiceMinAmount(): void
    {
        $this->syncSelectionWithFilters();
    }

    public function updatedInvoiceMaxAmount(): void
    {
        $this->syncSelectionWithFilters();
    }

    public function selectInvoice(string $invoiceId): void
    {
        $this->selectedInvoiceId = $invoiceId;
        $this->actionNotice = null;
    }

    public function deleteInvoice(string $invoiceId): void
    {
        DB::table('faktury')->where('id', $invoiceId)->delete();
        Cache::tags(['invoices', 'orders', 'admin'])->flush();
        $this->actionNotice = 'Faktura usunięta.';
        $this->syncSelectionWithFilters();
    }

    public function printInvoice(string $invoiceId)
    {
        $order = $this->invoiceOrderData($invoiceId);

        if (! $order) {
            $this->actionNotice = 'Nie znaleziono faktury.';

            return;
        }

        $safeOrderNumber = trim((string) preg_replace('/[^A-Za-z0-9._-]+/', '-', (string) $order['numer_zamowienia']), '-_.');
        $filename = sprintf('%s-faktura.pdf', $safeOrderNumber !== '' ? $safeOrderNumber : 'faktura');

        return Pdf::loadView('invoices.order-invoice', [
            'order' => $order,
            'issuedAt' => now(),
        ])->download($filename);
    }

    public function render()
    {
        $query = DB::table('faktury as f')
            ->select('f.id', 'f.nr_faktury', 'f.zamowienie_id', 'f.cena_netto', 'f.cena_brutto', 'f.data_wystawienia', 'z.numer_zamowienia')
            ->leftJoin('zamowienia as z', 'f.zamowienie_id', '=', 'z.id');

        $search = trim($this->invoiceSearch);
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('f.nr_faktury', 'ilike', "%{$search}%")
                  ->orWhere('z.numer_zamowienia', 'ilike', "%{$search}%");
            });
        }

        if ($this->invoiceDateFrom) {
            $query->whereDate('f.data_wystawienia', '>=', $this->invoiceDateFrom);
        }

        if ($this->invoiceDateTo) {
            $query->whereDate('f.data_wystawienia', '<=', $this->invoiceDateTo);
        }

        if ($this->invoiceMinAmount !== null && $this->invoiceMinAmount !== '') {
            $query->where('f.cena_brutto', '>=', floatval($this->invoiceMinAmount));
        }

        if ($this->invoiceMaxAmount !== null && $this->invoiceMaxAmount !== '') {
            $query->where('f.cena_brutto', '<=', floatval($this->invoiceMaxAmount));
        }

        $invoices = $query->orderBy('f.data_wystawienia', 'desc')->get();
        $selectedInvoice = $this->resolveSelectedInvoice($invoices);

        if ($selectedInvoice?->id !== $this->selectedInvoiceId) {
            $this->selectedInvoiceId = $selectedInvoice?->id;
        }

        return view('livewire.invoices-panel', [
            'invoices' => $invoices,
            'selectedInvoice' => $selectedInvoice,
            'selectedInvoiceDetail' => $this->selectedInvoiceDetail(),
        ])->layout('layouts.app');
    }

    protected function resolveSelectedInvoice($invoices): ?object
    {
        if ($this->selectedInvoiceId === null) {
            return $invoices[0] ?? null;
        }

        foreach ($invoices as $invoice) {
            if ($invoice->id === $this->selectedInvoiceId) {
                return $invoice;
            }
        }

        return $invoices[0] ?? null;
    }

    protected function syncSelectionWithFilters(): void
    {
        $query = DB::table('faktury as f')
            ->select('f.id')
            ->leftJoin('zamowienia as z', 'f.zamowienie_id', '=', 'z.id');

        $search = trim($this->invoiceSearch);
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('f.nr_faktury', 'ilike', "%{$search}%")
                  ->orWhere('z.numer_zamowienia', 'ilike', "%{$search}%");
            });
        }

        if ($this->invoiceDateFrom) {
            $query->whereDate('f.data_wystawienia', '>=', $this->invoiceDateFrom);
        }

        if ($this->invoiceDateTo) {
            $query->whereDate('f.data_wystawienia', '<=', $this->invoiceDateTo);
        }

        if ($this->invoiceMinAmount !== null && $this->invoiceMinAmount !== '') {
            $query->where('f.cena_brutto', '>=', floatval($this->invoiceMinAmount));
        }

        if ($this->invoiceMaxAmount !== null && $this->invoiceMaxAmount !== '') {
            $query->where('f.cena_brutto', '<=', floatval($this->invoiceMaxAmount));
        }

        $this->selectedInvoiceId = $query->orderBy('f.data_wystawienia', 'desc')->value('id');
    }

    protected function buildInvoiceDetail(string $invoiceId): ?array
    {
        $invoice = DB::table('faktury as f')
            ->select(
                'f.id',
                'f.nr_faktury',
                'f.zamowienie_id',
                'f.cena_netto',
                'f.cena_brutto',
                'f.data_wystawienia',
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
            ->leftJoin('zamowienia as z', 'f.zamowienie_id', '=', 'z.id')
            ->leftJoin('klienci as k', 'z.klient_id', '=', 'k.id')
            ->leftJoin('dane_kontaktowe as kd', 'k.dane_kontaktowe_id', '=', 'kd.id')
            ->leftJoin('telefony as kt', 'kd.telefon_id', '=', 'kt.id')
            ->leftJoin('sprzedawcy as s', 'z.sprzedawca_id', '=', 's.id')
            ->leftJoin('dane_kontaktowe as sd', 's.dane_kontaktowe_id', '=', 'sd.id')
            ->leftJoin('telefony as st', 'sd.telefon_id', '=', 'st.id')
            ->where('f.id', $invoiceId)
            ->first();

        if (! $invoice) {
            return null;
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

        $klientName = trim(($invoice->k_imie ?? '') . ' ' . ($invoice->k_nazwisko ?? '')) ?: 'Klient';
        $sprzedawcaName = trim(($invoice->s_imie ?? '') . ' ' . ($invoice->s_nazwisko ?? '')) ?: 'Sprzedawca';

        return [
            'invoice' => $invoice,
            'order' => [
                'id' => $invoice->zamowienie_id,
                'numer_zamowienia' => $invoice->numer_zamowienia,
                'invoice_number' => str_replace('FAK', 'FV', (string) ($invoice->nr_faktury ?? '')),
                'data_zamowienia' => $invoice->data_zamowienia,
                'uwagi' => $invoice->uwagi,
                'klient' => [
                    'id' => null,
                    'pelna_nazwa' => $klientName,
                    'email' => $invoice->k_email ?? null,
                    'telefon' => trim(($invoice->k_kod_kraju ?? '') . ' ' . ($invoice->k_telefon ?? '')) ?: null,
                ],
                'sprzedawca' => [
                    'id' => null,
                    'pelna_nazwa' => $sprzedawcaName,
                    'email' => $invoice->s_email ?? null,
                    'telefon' => trim(($invoice->s_kod_kraju ?? '') . ' ' . ($invoice->s_telefon ?? '')) ?: null,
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
            ],
            'pozycje' => $positions,
        ];
    }

    public function invoiceOrderData(string $invoiceId): ?array
    {
        $detail = $this->buildInvoiceDetail($invoiceId);

        return $detail['order'] ?? null;
    }

    protected function ordersCatalog(): array
    {
        return Cache::tags(['invoices', 'orders'])->remember('orders-catalog', 3600, function () {
            $rows = DB::table('zamowienia as z')
                ->select(
                    'z.id',
                    'z.klient_id',
                    'z.sprzedawca_id',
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
                ->orderBy('z.data_zamowienia', 'desc')
                ->get();

            $orders = [];

            foreach ($rows as $r) {
                $orderId = $r->id;

                $klientName = trim(($r->k_imie ?? '') . ' ' . ($r->k_nazwisko ?? '')) ?: 'Klient';
                $sprzedawcaName = trim(($r->s_imie ?? '') . ' ' . ($r->s_nazwisko ?? '')) ?: 'Sprzedawca';

                $statusRow = DB::table('statusy_zamowienia')
                    ->where('zamowienie_id', $orderId)
                    ->orderBy('data_zmiany', 'desc')
                    ->first();

                $status = $statusRow->status ?? 'nowe';

                $platnosc = DB::table('platnosci')
                    ->where('zamowienie_id', $orderId)
                    ->orderBy('data', 'desc')
                    ->first();

                $platnoscArr = [
                    'metoda' => $platnosc->metoda ?? 'przelew',
                    'status' => $platnosc->status ?? 'oczekuje',
                    'kwota' => isset($platnosc->kwota) ? floatval($platnosc->kwota) : 0.0,
                    'numer_transakcji' => $platnosc->numer_transakcji ?? '-',
                ];

                $wysylka = DB::table('wysylki as w')
                    ->select('w.status', 'w.numer_sledzenia', 'w.data_nadania', 'd.firma as dostawa_firma')
                    ->leftJoin('dostawy as d', 'w.dostawa_id', '=', 'd.id')
                    ->where('w.zamowienie_id', $orderId)
                    ->orderBy('w.data_nadania', 'desc')
                    ->first();

                $positionsRows = DB::table('pozycje_zamowienia as p')
                    ->select('p.ilosc', 'p.cena_jednostkowa', 'p.vat_id', 'p.cena_brutto', 'w.nazwa as wariant_nazwa')
                    ->leftJoin('warianty_produktu as w', 'p.wariant_id', '=', 'w.id')
                    ->where('p.zamowienie_id', $orderId)
                    ->get();

                $positions = [];
                foreach ($positionsRows as $pos) {
                    $positions[] = [
                        'nazwa' => $pos->wariant_nazwa ?? 'produkt',
                        'ilosc' => $pos->ilosc,
                        'cena_jednostkowa' => floatval($pos->cena_jednostkowa ?? 0),
                        'vat' => $pos->vat_id ?? null,
                        'cena_brutto' => floatval($pos->cena_brutto ?? 0),
                    ];
                }

                $historyRows = DB::table('statusy_zamowienia')
                    ->where('zamowienie_id', $orderId)
                    ->orderBy('data_zmiany', 'asc')
                    ->get();

                $history = [];
                foreach ($historyRows as $h) {
                    $history[] = ['status' => $h->status, 'data' => $h->data_zmiany];
                }

                $brutto = 0.0;
                foreach ($positions as $p) {
                    $brutto += floatval($p['cena_brutto']) * intval($p['ilosc']);
                }

                $orders[] = [
                    'id' => $orderId,
                    'klient_id' => $r->klient_id,
                    'sprzedawca_id' => $r->sprzedawca_id,
                    'numer_zamowienia' => $r->numer_zamowienia,
                    'data_zamowienia' => $r->data_zamowienia,
                    'status' => $status,
                    'uwagi' => $r->uwagi,
                    'klient' => [
                        'id' => $r->klient_id,
                        'pelna_nazwa' => $klientName,
                        'email' => $r->k_email ?? null,
                        'telefon' => trim(($r->k_kod_kraju ?? '') . ' ' . ($r->k_telefon ?? '')) ?: null,
                    ],
                    'sprzedawca' => [
                        'id' => $r->sprzedawca_id,
                        'pelna_nazwa' => $sprzedawcaName,
                        'email' => $r->s_email ?? null,
                        'telefon' => trim(($r->s_kod_kraju ?? '') . ' ' . ($r->s_telefon ?? '')) ?: null,
                    ],
                    'platnosc' => $platnoscArr,
                    'wysylka' => [
                        'firma' => $wysylka->dostawa_firma ?? '-',
                        'status' => $wysylka->status ?? 'przygotowanie',
                        'numer_sledzenia' => $wysylka->numer_sledzenia ?? '-',
                        'data_nadania' => $wysylka->data_nadania ?? '-',
                    ],
                    'wartosci' => [
                        'netto' => 0.0,
                        'vat' => 0.0,
                        'brutto' => round($brutto, 2),
                    ],
                    'pozycje' => $positions,
                    'historia_statusow' => $history,
                ];
            }

            return $orders;
        });
    }
}
