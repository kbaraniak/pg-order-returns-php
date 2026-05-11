<?php

namespace App\Livewire;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class OrderPanel extends Component
{
    public string $search = '';

    public string $statusFilter = 'all';

    public ?string $selectedOrderId = null;

    public ?string $actionNotice = null;

    public bool $showInvoiceModal = false;
    public bool $showComplaintModal = false;
    public bool $showReturnModal = false;

    public ?string $complaintOrderId = null;
    public ?string $returnOrderId = null;
    public string $complaintReason = '';
    public string $returnReason = '';

    public function mount(): void
    {
        $this->selectedOrderId = $this->ordersCatalog()[0]['id'] ?? null;
    }

    public function updatedSearch(): void
    {
        $this->syncSelectionWithFilters();
    }

    public function updatedStatusFilter(): void
    {
        $this->syncSelectionWithFilters();
    }

    public function selectOrder(string $orderId): void
    {
        $this->selectedOrderId = $orderId;
        $this->actionNotice = null;
    }

    public function stageAction(string $action): void
    {
        if ($action === 'invoice') {
            $this->showInvoiceModal = true;
            $this->actionNotice = null;

            return;
        }

        if ($action === 'complaint') {
            $this->showComplaintModal = true;
            $this->complaintOrderId = $this->selectedOrderId;
            $this->complaintReason = '';
            $this->actionNotice = null;

            return;
        }

        if ($action === 'return') {
            $this->showReturnModal = true;
            $this->returnOrderId = $this->selectedOrderId;
            $this->returnReason = '';
            $this->actionNotice = null;

            return;
        }

        $this->actionNotice = 'Akcja przygotowana do nastepnego etapu.';
    }

    public function closeInvoiceModal(): void
    {
        $this->showInvoiceModal = false;
    }

    public function closeComplaintModal(): void
    {
        $this->showComplaintModal = false;
    }

    public function closeReturnModal(): void
    {
        $this->showReturnModal = false;
    }

    public function confirmInvoiceGeneration()
    {
        $this->showInvoiceModal = false;

        if ($this->selectedOrderId === null) {
            $this->actionNotice = 'Nie mozna wygenerowac faktury bez wybranego zamowienia.';

            return;
        }

        $invoice = $this->ensureInvoiceRecordForOrder($this->selectedOrderId);
        $order = $this->buildOrderDataForInvoice($this->selectedOrderId);

        if ($order === null) {
            $this->actionNotice = 'Nie znaleziono zamówienia.';

            return;
        }

        if ($invoice && empty($order['invoice_number'])) {
            $order['invoice_number'] = $invoice->nr_faktury;
        }

        Cache::tags(['orders', 'invoices', 'admin'])->flush();

        $safeInvoiceNumber = trim((string) preg_replace('/[^A-Za-z0-9._-]+/', '-', (string) ($order['invoice_number'] ?? $order['numer_zamowienia'])), '-_.');
        $filename = sprintf('%s-faktura.pdf', $safeInvoiceNumber !== '' ? $safeInvoiceNumber : 'faktura');

        // Dispatch PDF generation to queue (Redis) — job will store file to public disk
        \App\Jobs\GenerateInvoicePdf::dispatch($order, $filename)->onQueue('invoices');

        $this->actionNotice = 'Zadanie generowania faktury zostało wysłane do kolejki. Plik będzie dostępny w katalogu /storage/invoices.';

        return null;
    }

    public function saveComplaint(): void
    {
        if ($this->selectedOrderId === null) {
            $this->actionNotice = 'Brak wybranego zamówienia.';

            return;
        }

        $sellerId = DB::table('zamowienia')->where('id', $this->selectedOrderId)->value('sprzedawca_id');

        if (! $sellerId) {
            $this->actionNotice = 'Nie udało się ustalić sprzedawcy.';

            return;
        }

        $this->validate([
            'complaintOrderId' => 'required|string|max:255',
            'complaintReason' => 'required|string|max:1000',
        ]);

        $id = (string) Str::uuid();

        DB::table('reklamacje')->insert([
            'id' => $id,
            'nr_zamowienia' => $this->complaintOrderId ?? $this->selectedOrderId,
            'powod' => trim($this->complaintReason),
            'sprzedawca_id' => $sellerId,
            'data_reklamacji' => now()->toDateString(),
        ]);

        Cache::tags(['orders', 'seller', 'admin'])->flush();

        $this->showComplaintModal = false;
        $this->actionNotice = 'Reklamacja została dodana.';
    }

    public function saveReturn(): void
    {
        if ($this->selectedOrderId === null) {
            $this->actionNotice = 'Brak wybranego zamówienia.';

            return;
        }

        $sellerId = DB::table('zamowienia')->where('id', $this->selectedOrderId)->value('sprzedawca_id');

        if (! $sellerId) {
            $this->actionNotice = 'Nie udało się ustalić sprzedawcy.';

            return;
        }

        $this->validate([
            'returnOrderId' => 'required|string|max:255',
            'returnReason' => 'required|string|max:1000',
        ]);

        $id = (string) Str::uuid();

        DB::table('zwroty')->insert([
            'id' => $id,
            'nr_zamowienia' => $this->returnOrderId ?? $this->selectedOrderId,
            'powod' => trim($this->returnReason),
            'sprzedawca_id' => $sellerId,
            'data_reklamacji' => now()->toDateString(),
        ]);

        Cache::tags(['orders', 'seller', 'admin'])->flush();

        $this->showReturnModal = false;
        $this->actionNotice = 'Zwrot został dodany.';
    }

    public function statusBadgeClasses(string $status): string
    {
        return match ($status) {
            'nowe' => 'bg-sky-100 text-sky-800 ring-1 ring-sky-200',
            'w_realizacji' => 'bg-amber-100 text-amber-800 ring-1 ring-amber-200',
            'wyslane' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
            'zwrocone' => 'bg-rose-100 text-rose-800 ring-1 ring-rose-200',
            default => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
        };
    }

    public function render()
    {
        $orders = $this->filteredOrders();
        $selectedOrder = $this->resolveSelectedOrder($orders);

        return view('livewire.order-panel', [
            'orders' => $orders,
            'selectedOrder' => $selectedOrder,
            'summary' => $this->buildSummary($orders),
            'statusOptions' => $this->statusOptions(),
        ])->layout('layouts.app');
    }

    protected function syncSelectionWithFilters(): void
    {
        $orders = $this->filteredOrders();
        $this->selectedOrderId = $orders[0]['id'] ?? null;
    }

    protected function resolveSelectedOrder(array $orders): ?array
    {
        if ($this->selectedOrderId === null) {
            return null;
        }

        foreach ($orders as $order) {
            if ($order['id'] === $this->selectedOrderId) {
                return $order;
            }
        }

        return $orders[0] ?? null;
    }

    protected function getSelectedOrder(): ?array
    {
        $orders = $this->filteredOrders();

        return $this->resolveSelectedOrder($orders);
    }

    protected function filteredOrders(): array
    {
        $search = mb_strtolower(trim($this->search));

        $orders = array_filter($this->ordersCatalog(), function (array $order) use ($search) {
            $matchesSearch = $search === ''
                || str_contains(mb_strtolower($order['numer_zamowienia']), $search)
                || str_contains(mb_strtolower($order['klient']['pelna_nazwa']), $search)
                || str_contains(mb_strtolower($order['sprzedawca']['pelna_nazwa']), $search);

            $matchesStatus = $this->statusFilter === 'all' || $order['status'] === $this->statusFilter;

            return $matchesSearch && $matchesStatus;
        });

        return array_values($orders);
    }

    protected function buildSummary(array $orders): array
    {
        $awaitingPayment = 0;
        $inProgress = 0;
        $shipped = 0;

        foreach ($orders as $order) {
            if ($order['platnosc']['status'] === 'oczekuje') {
                $awaitingPayment++;
            }

            if (in_array($order['status'], ['w_realizacji', 'wyslane'], true)) {
                $inProgress++;
            }

            if ($order['wysylka']['status'] === 'dostarczona') {
                $shipped++;
            }
        }

        return [
            'total' => count($orders),
            'awaitingPayment' => $awaitingPayment,
            'inProgress' => $inProgress,
            'shipped' => $shipped,
        ];
    }

    protected function statusOptions(): array
    {
        return [
            'all' => 'Wszystkie statusy',
            'nowe' => 'Nowe',
            'oplacone' => 'Opłacone',
            'w_realizacji' => 'W realizacji',
            'wyslane' => 'Wysłane',
            'zakonczone' => 'Zakończone',
            'anulowane' => 'Anulowane',
            'zwrocone' => 'Zwrócone',
        ];
    }

    public function ordersCatalog(): array
    {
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

            $wysylkaArr = [
                'firma' => $wysylka->dostawa_firma ?? '-',
                'status' => $wysylka->status ?? 'przygotowanie',
                'numer_sledzenia' => $wysylka->numer_sledzenia ?? '-',
                'data_nadania' => $wysylka->data_nadania ?? '-',
            ];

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
                'wysylka' => $wysylkaArr,
                'wartosci' => [
                    'netto' => 0.0,
                    'vat' => 0.0,
                    'brutto' => round($brutto, 2),
                ],
                'pozycje' => $positions,
                'historia_statusow' => $history,
            ];
        }

        return $this->utf8CleanRecursive($orders);
    }

    private function utf8CleanRecursive(array|object $data): array
    {
        // normalize to array
        $arr = is_array($data) ? $data : (array) $data;

        $clean = [];

        foreach ($arr as $k => $v) {
            if (is_array($v) || is_object($v)) {
                $clean[$k] = $this->utf8CleanRecursive($v);
                continue;
            }

            if (is_string($v)) {
                // strip invalid UTF-8 bytes (keeps valid characters)
                $clean[$k] = @iconv('UTF-8', 'UTF-8//IGNORE', $v);
                continue;
            }

            $clean[$k] = $v;
        }

        return $clean;
    }

    public function buildOrderDataForInvoice(string $orderId): ?array
    {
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
            ->where('z.id', $orderId)
            ->first();

        if (! $order) {
            return null;
        }

        $klientName = trim(($order->k_imie ?? '') . ' ' . ($order->k_nazwisko ?? '')) ?: 'Klient';
        $sprzedawcaName = trim(($order->s_imie ?? '') . ' ' . ($order->s_nazwisko ?? '')) ?: 'Sprzedawca';

        $statusRow = DB::table('statusy_zamowienia')
            ->where('zamowienie_id', $orderId)
            ->orderBy('data_zmiany', 'desc')
            ->first();

        $platnosc = DB::table('platnosci')
            ->where('zamowienie_id', $orderId)
            ->orderBy('data', 'desc')
            ->first();

        $wysylka = DB::table('wysylki as w')
            ->select('w.status', 'w.numer_sledzenia', 'w.data_nadania', 'd.firma as dostawa_firma')
            ->leftJoin('dostawy as d', 'w.dostawa_id', '=', 'd.id')
            ->where('w.zamowienie_id', $orderId)
            ->orderBy('w.data_nadania', 'desc')
            ->first();

        $invoice = DB::table('faktury')
            ->where('zamowienie_id', $orderId)
            ->first();

        $positionsRows = DB::table('pozycje_zamowienia as p')
            ->select('p.ilosc', 'p.cena_jednostkowa', 'p.rabat', 'p.vat_id', 'p.cena_brutto', 'v.wartosc as vat_percent', 'w.nazwa as wariant_nazwa')
            ->leftJoin('warianty_produktu as w', 'p.wariant_id', '=', 'w.id')
            ->leftJoin('vat as v', 'p.vat_id', '=', 'v.id')
            ->where('p.zamowienie_id', $orderId)
            ->get();

        $positions = [];
        $netto = 0.0;
        $brutto = 0.0;
        foreach ($positionsRows as $pos) {
            $positionNetto = floatval($pos->cena_jednostkowa ?? 0) * intval($pos->ilosc);
            $positionBrutto = floatval($pos->cena_brutto ?? 0) * intval($pos->ilosc);

            $positions[] = [
                'nazwa' => $pos->wariant_nazwa ?? 'produkt',
                'ilosc' => $pos->ilosc,
                'cena_jednostkowa' => floatval($pos->cena_jednostkowa ?? 0),
                'cena_netto' => floatval($pos->cena_jednostkowa ?? 0),
                'rabat' => floatval($pos->rabat ?? 0),
                'vat' => $pos->vat_id ?? null,
                'vat_percent' => $pos->vat_percent ?? null,
                'cena_brutto' => floatval($pos->cena_brutto ?? 0),
            ];
            $netto += $positionNetto;
            $brutto += $positionBrutto;
        }

        $storedNetto = isset($invoice->cena_netto) ? floatval($invoice->cena_netto) : round($netto, 2);
        $storedBrutto = isset($invoice->cena_brutto) ? floatval($invoice->cena_brutto) : round($brutto, 2);

        return [
            'id' => $orderId,
            'numer_zamowienia' => $order->numer_zamowienia,
            'invoice_number' => $invoice->nr_faktury ?? null,
            'data_zamowienia' => $order->data_zamowienia,
            'uwagi' => $order->uwagi,
            'status' => $statusRow->status ?? 'nowe',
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
            'platnosc' => [
                'metoda' => $platnosc->metoda ?? 'przelew',
                'status' => $platnosc->status ?? 'oczekuje',
            ],
            'wysylka' => [
                'firma' => $wysylka->dostawa_firma ?? '-',
                'status' => $wysylka->status ?? 'przygotowanie',
            ],
            'pozycje' => $positions,
            'wartosci' => [
                'netto' => round($storedNetto, 2),
                'vat' => round(max($storedBrutto - $storedNetto, 0), 2),
                'brutto' => round($storedBrutto, 2),
            ],
        ];
    }

    protected function ensureInvoiceRecordForOrder(string $orderId): ?object
    {
        $existing = DB::table('faktury')
            ->where('zamowienie_id', $orderId)
            ->first();

        if ($existing) {
            return $existing;
        }

        $order = DB::table('zamowienia')
            ->select('id', 'klient_id', 'sprzedawca_id')
            ->where('id', $orderId)
            ->first();

        if (! $order) {
            return null;
        }

        $positionsRows = DB::table('pozycje_zamowienia')
            ->select('ilosc', 'cena_jednostkowa', 'cena_brutto')
            ->where('zamowienie_id', $orderId)
            ->get();

        $netto = 0.0;
        $brutto = 0.0;

        foreach ($positionsRows as $position) {
            $netto += floatval($position->cena_jednostkowa ?? 0) * intval($position->ilosc);
            $brutto += floatval($position->cena_brutto ?? 0) * intval($position->ilosc);
        }

        $invoiceId = (string) Str::uuid();

        DB::table('faktury')->insert([
            'id' => $invoiceId,
            'nr_faktury' => $this->generateInvoiceNumber(),
            'zamowienie_id' => $order->id,
            'klient_id' => $order->klient_id,
            'sprzedawca_id' => $order->sprzedawca_id,
            'nip_sprzedawcy' => null,
            'cena_netto' => round($netto, 2),
            'cena_brutto' => round($brutto, 2),
            'data_wystawienia' => now()->toDateString(),
        ]);

        return DB::table('faktury')
            ->where('id', $invoiceId)
            ->first();
    }

    protected function generateInvoiceNumber(): string
    {
        $year = now()->format('Y');
        $count = DB::table('faktury')
            ->whereYear('data_wystawienia', now()->year)
            ->count() + 1;

        return sprintf('FV/%s/%04d', $year, $count);
    }
}