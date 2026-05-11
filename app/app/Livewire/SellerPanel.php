<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Pagination\LengthAwarePaginator;

class SellerPanel extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    public string $search = '';

    public string $statusFilter = 'all';

    public ?string $selectedOrderId = null;

    public ?string $selectedShipmentOrderId = null;

    public ?string $selectedComplaintId = null;

    public ?string $selectedReturnId = null;

    public ?string $sellerId = null;

    public string $seller = '';

    public ?string $actionNotice = null;

    public bool $showAddModal = false;
    public bool $showAddShipmentModal = false;

    public ?string $selectedClient = null;

    public array $selectedProducts = [];

    public array $productQuantities = [];

    public string $shipmentSearch = '';

    public string $shipmentStatus = 'przygotowanie';

    public string $shipmentTracking = '';

    public ?string $shipmentCarrierId = null;

    public ?string $shipmentDispatchDate = null;

    public ?string $shipmentDeliveryDate = null;

    public string $complaintSearch = '';

    public ?string $complaintOrderId = null;

    public string $complaintReason = '';

    public string $returnSearch = '';

    public ?string $returnOrderId = null;

    public string $returnReason = '';

    public string $tab = 'orders';

    public int $perPage = 15;

    public bool $showStatusModal = false;

    public ?string $selectedStatusForChange = null;

    public function openStatusModal(): void
    {
        $this->showStatusModal = true;
        $this->selectedStatusForChange = null;
    }

    public function closeStatusModal(): void
    {
        $this->showStatusModal = false;
        $this->selectedStatusForChange = null;
    }

    public function confirmStatusChange(): void
    {
        Log::debug('confirmStatusChange fired', [
            'selectedOrderId' => $this->selectedOrderId,
            'selectedStatusForChange' => $this->selectedStatusForChange,
        ]);

        if (! $this->selectedStatusForChange || ! $this->selectedOrderId) {
            $this->actionNotice = 'Wybierz status.';
            Log::warning('confirmStatusChange: missing data', [
                'hasStatus' => !empty($this->selectedStatusForChange),
                'hasOrderId' => !empty($this->selectedOrderId),
            ]);

            return;
        }

        // Call setOrderStatus to update the DB
        $this->setOrderStatus($this->selectedOrderId, $this->selectedStatusForChange);

        // Close the modal and refresh data
        $this->showStatusModal = false;
        $this->selectedStatusForChange = null;

        // Sync selection to refresh the order details
        $this->syncSelectionWithFilters();
    }

    public function tabOptions(): array
    {
        return [
            'orders' => 'Zamówienia',
            'shipments' => 'Wysyłki',
            'complaints' => 'Reklamacje',
            'returns' => 'Zwroty',
        ];
    }

    public function setTab(string $tabName): void
    {
        if (isset($this->tabOptions()[$tabName])) {
            $this->tab = $tabName;
        }
    }

    public function saveReturn(): void
    {
        $sellerId = $this->getSellerId();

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
            'nr_zamowienia' => $this->returnOrderId,
            'powod' => trim($this->returnReason),
            'sprzedawca_id' => $sellerId,
            'data_reklamacji' => now()->toDateString(),
        ]);

        $this->selectedReturnId = $id;
        $this->returnReason = '';
        $this->actionNotice = 'Zwrot został dodany.';
    }

    public function setOrderStatus(string $orderId, string $targetStatus): void
    {
        Log::debug('setOrderStatus called', [
            'orderId' => $orderId,
            'targetStatus' => $targetStatus,
        ]);

        // normalize common diacritics and variants
        $normalized = mb_strtolower($targetStatus);
        $normalized = str_replace(['ł', 'ó', 'ę', 'ą', 'ś', 'ć', 'ż', 'ź', 'ń'], ['l', 'o', 'e', 'a', 's', 'c', 'z', 'z', 'n'], $normalized);
        $normalized = str_replace([' ', '-'], '_', $normalized);

        Log::debug('setOrderStatus normalized', [
            'original' => $targetStatus,
            'normalized' => $normalized,
        ]);

        // allowed statuses (keys used in UI) - exclude 'all'
        $allowedStatuses = ['nowe', 'oplacone', 'w_realizacji', 'wyslane', 'zakonczone', 'anulowane', 'zwrocone'];

        if (! in_array($normalized, $allowedStatuses, true)) {
            $this->actionNotice = 'Nieobsługiwany status zamówienia: ' . $targetStatus;
            Log::warning('setOrderStatus: invalid status', [
                'normalized' => $normalized,
                'allowed' => $allowedStatuses,
            ]);

            return;
        }

        // map UI keys to DB-allowed values (DB uses Polish diacritics in CHECK constraint)
        $statusMap = [
            'nowe' => 'nowe',
            'oplacone' => 'opłacone',
            'w_realizacji' => 'w_realizacji',
            'wyslane' => 'wysłane',
            'zakonczone' => 'zakończone',
            'anulowane' => 'anulowane',
            'zwrocone' => 'zwrócone',
        ];

        $dbStatus = $statusMap[$normalized] ?? null;

        if (! $dbStatus) {
            $this->actionNotice = 'Nieobsługiwany status zamówienia: ' . $targetStatus;
            Log::warning('setOrderStatus: mapping missing for status', ['normalized' => $normalized]);

            return;
        }

        $orderExists = DB::table('zamowienia')->where('id', $orderId)->exists();

        if (! $orderExists) {
            $this->actionNotice = 'Nie znaleziono zamówienia.';
            Log::warning('setOrderStatus: order not found', ['orderId' => $orderId]);

            return;
        }

        // payment status: only 'oplacone' means paid, others = oczekuje
        $paymentStatus = $normalized === 'oplacone' ? 'oplacona' : 'oczekuje';

        DB::transaction(function () use ($orderId, $normalized, $paymentStatus, $dbStatus) {
            DB::table('statusy_zamowienia')->insert([
                'id' => (string) Str::uuid(),
                'zamowienie_id' => $orderId,
                'status' => $dbStatus,
                'data_zmiany' => now(),
            ]);

            Log::debug('setOrderStatus: status record inserted', [
                'orderId' => $orderId,
                'status' => $dbStatus,
            ]);

            $latestPaymentId = DB::table('platnosci')
                ->where('zamowienie_id', $orderId)
                ->orderBy('data', 'desc')
                ->value('id');

            if ($latestPaymentId) {
                DB::table('platnosci')
                    ->where('id', $latestPaymentId)
                    ->update([
                        'status' => $paymentStatus,
                        'data' => now(),
                    ]);

                Log::debug('setOrderStatus: payment record updated', [
                    'paymentId' => $latestPaymentId,
                    'status' => $paymentStatus,
                ]);

                return;
            }

            $kwota = DB::table('pozycje_zamowienia')
                ->where('zamowienie_id', $orderId)
                ->selectRaw('COALESCE(SUM(cena_brutto * ilosc), 0) as kwota')
                ->value('kwota');

            DB::table('platnosci')->insert([
                'id' => (string) Str::uuid(),
                'zamowienie_id' => $orderId,
                'metoda' => 'przelew',
                'kwota' => floatval($kwota ?? 0),
                'status' => $paymentStatus,
                'data' => now(),
                'numer_transakcji' => null,
            ]);

            Log::debug('setOrderStatus: new payment record created', [
                'orderId' => $orderId,
                'status' => $paymentStatus,
            ]);
        });

        // Clear any cached catalogs so the UI shows updated status immediately
        $this->flushCatalogCaches();

        $this->selectedOrderId = $orderId;
        $this->selectedStatusForChange = null;
        $this->showStatusModal = false;
        $this->actionNotice = 'Status zamówienia został zaktualizowany.';

        Log::info('setOrderStatus: success', [
            'orderId' => $orderId,
            'newStatus' => $normalized,
        ]);
    }

    public function getSellerId(): ?string
    {
        return $this->sellerId ?? DB::table('sprzedawcy')->orderBy('nazwisko')->value('id');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
        $this->syncSelectionWithFilters();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
        $this->syncSelectionWithFilters();
    }

    public function selectOrder(string $orderId): void
    {
        $this->selectedOrderId = $orderId;
        $this->actionNotice = null;
    }

    public function selectShipment(string $orderId): void
    {
        $this->selectedShipmentOrderId = $orderId;
        $this->actionNotice = null;

        $this->hydrateShipmentEditor($this->resolveSelectedShipment($this->shipmentsCatalog($this->getSellerId())));
    }

    public function selectComplaint(string $complaintId): void
    {
        $this->selectedComplaintId = $complaintId;
        $this->actionNotice = null;
    }

    public function selectReturn(string $returnId): void
    {
        $this->selectedReturnId = $returnId;
        $this->actionNotice = null;
    }

    public function statusBadgeClasses(string $status): string
    {
        $normalized = mb_strtolower($status);
        $normalized = str_replace(['ł', 'ó', 'ę', 'ą', 'ś', 'ć', 'ż', 'ź', 'ń'], ['l', 'o', 'e', 'a', 's', 'c', 'z', 'z', 'n'], $normalized);

        return match ($normalized) {
            'nowe' => 'bg-sky-100 text-sky-800 ring-1 ring-sky-200',
            'oplacone' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
            'nieoplacone' => 'bg-rose-100 text-rose-800 ring-1 ring-rose-200',
            'w_realizacji' => 'bg-amber-100 text-amber-800 ring-1 ring-amber-200',
            'wyslane' => 'bg-cyan-100 text-cyan-800 ring-1 ring-cyan-200',
            'zakonczone' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
            'anulowane' => 'bg-slate-200 text-slate-700 ring-1 ring-slate-300',
            'zwrocone' => 'bg-rose-100 text-rose-800 ring-1 ring-rose-200',
            'nadana' => 'bg-cyan-100 text-cyan-800 ring-1 ring-cyan-200',
            'dostarczona' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
            default => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200',
        };
    }

    public function shipmentStatusOptions(): array
    {
        return [
            'przygotowanie' => 'Przygotowanie',
            'nadana' => 'Nadana',
            'w_drodze' => 'W drodze',
            'dostarczona' => 'Dostarczona',
            'anulowana' => 'Anulowana',
        ];
    }

    protected function flushCatalogCaches(): void
    {
        Cache::tags(['orders', 'seller', 'admin', 'invoices'])->flush();
    }
    

    public function saveShipment(): void
    {
        $sellerId = $this->getSellerId();

        if (! $sellerId || $this->selectedShipmentOrderId === null) {
            $this->actionNotice = 'Wybierz zamówienie do obsługi wysyłki.';

            return;
        }

        $orderExists = DB::table('zamowienia')
            ->where('id', $this->selectedShipmentOrderId)
            ->exists();

        if (! $orderExists) {
            $this->actionNotice = 'Wysyłkę można dodać tylko do zamówienia z bazy.';

            return;
        }

        $this->validate([
            'shipmentStatus' => 'required|string|max:64',
            'shipmentTracking' => 'nullable|string|max:255',
            'shipmentCarrierId' => 'nullable|string|max:255',
            'shipmentDispatchDate' => 'nullable|string|max:255',
            'shipmentDeliveryDate' => 'nullable|string|max:255',
        ]);

        DB::table('wysylki')->updateOrInsert(
            ['zamowienie_id' => $this->selectedShipmentOrderId],
            [
                'dostawa_id' => $this->shipmentCarrierId,
                'numer_sledzenia' => trim($this->shipmentTracking) !== '' ? trim($this->shipmentTracking) : null,
                'status' => $this->shipmentStatus,
                'data_nadania' => $this->shipmentDispatchDate !== '' ? $this->shipmentDispatchDate : null,
                'data_doreczenia' => $this->shipmentDeliveryDate !== '' ? $this->shipmentDeliveryDate : null,
            ]
        );

        $this->flushCatalogCaches();

        $this->actionNotice = 'Wysyłka zapisana.';
        // if this save came from the header modal, close it and refresh selection
        if ($this->showAddShipmentModal) {
            $this->showAddShipmentModal = false;
            $this->hydrateShipmentEditor($this->resolveSelectedShipment($this->shipmentsCatalog($this->getSellerId())));
        }
    }

    public function saveComplaint(): void
    {
        $sellerId = $this->getSellerId();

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
            'nr_zamowienia' => $this->complaintOrderId,
            'powod' => trim($this->complaintReason),
            'sprzedawca_id' => $sellerId,
            'data_reklamacji' => now()->toDateString(),
        ]);

        $this->flushCatalogCaches();

        $this->selectedComplaintId = $id;
        $this->complaintReason = '';
        $this->actionNotice = 'Reklamacja została dodana.';
    }
    

    public function addOrder(): void
    {
        $this->validate([
            'selectedClient' => 'required|uuid|exists:klienci,id',
            'selectedProducts' => 'required|array|min:1',
            'selectedProducts.*' => 'uuid|exists:warianty_produktu,id',
        ]);

        $products = $this->productsCatalog();
        $sellerId = $this->getSellerId();

        if (! $sellerId) {
            $this->actionNotice = 'Nie udało się ustalić sprzedawcy.';

            return;
        }

        $positions = [];
        $net = 0.0;
        $vatTotal = 0.0;

        foreach ($this->selectedProducts as $variantId) {
            if (! isset($products[$variantId])) {
                continue;
            }

            $prod = $products[$variantId];
            $qty = max(1, (int) ($this->productQuantities[$variantId] ?? 1));

            $lineNet = $prod['price'] * $qty;
            $lineVat = round($lineNet * ($prod['vat_percent'] / 100), 2);
            $lineBrutto = $lineNet + $lineVat;

            $positions[] = [
                'nazwa' => $prod['name'],
                'ilosc' => $qty,
                'cena_jednostkowa' => $prod['price'],
                'vat' => $prod['vat_code'],
                'cena_brutto' => $lineBrutto,
                'wariant_id' => $variantId,
                'vat_id' => $prod['vat_id'],
            ];

            $net += $lineNet;
            $vatTotal += $lineVat;
        }

        $brutto = $net + $vatTotal;

        DB::transaction(function () use ($positions, $brutto, $net, $sellerId) {
            $orderId = (string) Str::uuid();
            $orderNumber = $this->generateOrderNumber();

            DB::table('zamowienia')->insert([
                'id' => $orderId,
                'klient_id' => $this->selectedClient,
                'sprzedawca_id' => $sellerId,
                'numer_zamowienia' => $orderNumber,
                'data_zamowienia' => now(),
                'uwagi' => null,
            ]);

            DB::table('statusy_zamowienia')->insert([
                'id' => (string) Str::uuid(),
                'zamowienie_id' => $orderId,
                'status' => 'nowe',
                'data_zmiany' => now(),
            ]);

            DB::table('platnosci')->insert([
                'id' => (string) Str::uuid(),
                'zamowienie_id' => $orderId,
                'metoda' => 'przelew',
                'kwota' => $brutto,
                'status' => 'oczekuje',
                'data' => now(),
                'numer_transakcji' => null,
            ]);

            DB::table('faktury')->insert([
                'id' => (string) Str::uuid(),
                'nr_faktury' => $this->generateInvoiceNumber(),
                'zamowienie_id' => $orderId,
                'klient_id' => $this->selectedClient,
                'sprzedawca_id' => $sellerId,
                'nip_sprzedawcy' => null,
                'cena_netto' => round($net, 2),
                'cena_brutto' => round($brutto, 2),
                'data_wystawienia' => now()->toDateString(),
            ]);

            foreach ($positions as $position) {
                DB::table('pozycje_zamowienia')->insert([
                    'id' => (string) Str::uuid(),
                    'zamowienie_id' => $orderId,
                    'wariant_id' => $position['wariant_id'],
                    'ilosc' => $position['ilosc'],
                    'cena_jednostkowa' => $position['cena_jednostkowa'],
                    'rabat' => 0,
                    'vat_id' => $position['vat_id'],
                    'cena_brutto' => $position['cena_brutto'],
                ]);
            }

            $this->selectedOrderId = $orderId;

            $this->flushCatalogCaches();
        });

        $this->showAddModal = false;
        $this->actionNotice = 'Dodano nowe zamówienie.';
    }

    protected function syncSelectionWithFilters(): void
    {
        $ordersPaginator = $this->filteredOrders();
        $orders = $ordersPaginator->items();
        $this->selectedOrderId = $orders[0]['id'] ?? null;
    }

    protected function resolveSelectedOrder(array $orders): ?array
    {
        if ($this->selectedOrderId === null) {
            return $orders[0] ?? null;
        }

        foreach ($orders as $order) {
            if ($order['id'] === $this->selectedOrderId) {
                return $order;
            }
        }

        return $orders[0] ?? null;
    }

    protected function resolveSelectedShipment(array $shipments): ?array
    {
        if ($this->selectedShipmentOrderId === null) {
            return $shipments[0] ?? null;
        }

        foreach ($shipments as $shipment) {
            if ($shipment['id'] === $this->selectedShipmentOrderId) {
                return $shipment;
            }
        }

        return $shipments[0] ?? null;
    }

    protected function resolveSelectedComplaint(array $complaints): ?array
    {
        if ($this->selectedComplaintId === null) {
            return $complaints[0] ?? null;
        }

        foreach ($complaints as $complaint) {
            if ($complaint['id'] === $this->selectedComplaintId) {
                return $complaint;
            }
        }

        return $complaints[0] ?? null;
    }

    protected function resolveSelectedReturn(array $returns): ?array
    {
        if ($this->selectedReturnId === null) {
            return $returns[0] ?? null;
        }

        foreach ($returns as $returnItem) {
            if ($returnItem['id'] === $this->selectedReturnId) {
                return $returnItem;
            }
        }

        return $returns[0] ?? null;
    }

    protected function filteredOrders(): LengthAwarePaginator
    {
        $search = mb_strtolower(trim($this->search));
        $ordersSource = $this->ordersCatalog();
        $sellerId = $this->getSellerId();
        $orders = array_filter($ordersSource, function (array $order) use ($search, $sellerId) {
            $isSeller = $sellerId === null || ($order['sprzedawca_id'] ?? null) === $sellerId;

            $matchesSearch = $search === ''
                || str_contains(mb_strtolower($order['numer_zamowienia']), $search)
                || str_contains(mb_strtolower($order['klient']['pelna_nazwa']), $search);

            $normalizedOrderStatus = str_replace('ł', 'l', mb_strtolower((string) $order['status']));
            $normalizedFilterStatus = str_replace('ł', 'l', mb_strtolower($this->statusFilter));

            $matchesStatus = $this->statusFilter === 'all' || $normalizedOrderStatus === $normalizedFilterStatus;

            return $isSeller && $matchesSearch && $matchesStatus;
        });

        $filtered = array_values($orders);

        $total = count($filtered);
        $page = max(1, (int) ($this->page ?? 1));
        $perPage = max(1, (int) $this->perPage);
        $offset = ($page - 1) * $perPage;

        $items = array_slice($filtered, $offset, $perPage);

        return new LengthAwarePaginator($items, $total, $perPage, $page, [
            'path' => request()?->url() ?? '',
            'query' => request()?->query() ?? [],
        ]);
    }

    protected function filteredShipments(?string $sellerId = null): array
    {
        $search = mb_strtolower(trim($this->shipmentSearch));
        $shipments = $this->shipmentsCatalog($sellerId);

        $shipments = array_filter($shipments, function (array $shipment) use ($search) {
            return $search === ''
                || str_contains(mb_strtolower($shipment['numer_zamowienia']), $search)
                || str_contains(mb_strtolower($shipment['klient']), $search)
                || str_contains(mb_strtolower($shipment['status']), $search)
                || str_contains(mb_strtolower($shipment['numer_sledzenia']), $search);
        });

        return array_values($shipments);
    }

    protected function filteredComplaints(?string $sellerId = null): array
    {
        $search = mb_strtolower(trim($this->complaintSearch));
        $complaints = $this->complaintsCatalog($sellerId);

        $complaints = array_filter($complaints, function (array $complaint) use ($search) {
            return $search === ''
                || str_contains(mb_strtolower($complaint['nr_zamowienia']), $search)
                || str_contains(mb_strtolower($complaint['powod']), $search)
                || str_contains(mb_strtolower($complaint['klient']), $search);
        });

        return array_values($complaints);
    }

    protected function filteredReturns(?string $sellerId = null): array
    {
        $search = mb_strtolower(trim($this->returnSearch));
        $returns = $this->returnsCatalog($sellerId);

        $returns = array_filter($returns, function (array $returnItem) use ($search) {
            return $search === ''
                || str_contains(mb_strtolower($returnItem['nr_zamowienia']), $search)
                || str_contains(mb_strtolower($returnItem['powod']), $search)
                || str_contains(mb_strtolower($returnItem['klient']), $search);
        });

        return array_values($returns);
    }

    protected function hydrateShipmentEditor(?array $shipment): void
    {
        $carriers = $this->carrierOptions();

        if ($shipment === null) {
            $this->shipmentCarrierId = $carriers[0]['id'] ?? null;
            $this->shipmentStatus = 'przygotowanie';
            $this->shipmentTracking = '';
            $this->shipmentDispatchDate = null;
            $this->shipmentDeliveryDate = null;

            return;
        }

        $this->shipmentCarrierId = $shipment['dostawa_id'] ?? ($carriers[0]['id'] ?? null);
        $this->shipmentStatus = $shipment['status'] ?? 'przygotowanie';
        $this->shipmentTracking = $shipment['numer_sledzenia'] ?? '';
        $this->shipmentDispatchDate = $shipment['data_nadania'] ?? null;
        $this->shipmentDeliveryDate = $shipment['data_doreczenia'] ?? null;
    }

    protected function carrierOptions(): array
    {
        return DB::table('dostawy')
            ->select('id', 'firma')
            ->orderBy('piorytet', 'desc')
            ->orderBy('firma')
            ->get()
            ->map(function ($carrier) {
                return [
                    'id' => $carrier->id,
                    'firma' => $carrier->firma,
                ];
            })
            ->all();
    }

    protected function shipmentsCatalog(?string $sellerId = null): array
    {
        if (! $sellerId) {
            return [];
        }

        $rows = DB::table('zamowienia as z')
            ->select(
                'z.id',
                'z.numer_zamowienia',
                'z.data_zamowienia',
                'k.imie as k_imie',
                'k.nazwisko as k_nazwisko',
                'w.id as wysylka_id',
                'w.status',
                'w.numer_sledzenia',
                'w.data_nadania',
                'w.data_doreczenia',
                'd.firma as dostawa_firma',
                'd.id as dostawa_id'
            )
            ->leftJoin('klienci as k', 'z.klient_id', '=', 'k.id')
            ->leftJoin('wysylki as w', 'w.zamowienie_id', '=', 'z.id')
            ->leftJoin('dostawy as d', 'w.dostawa_id', '=', 'd.id')
            ->where('z.sprzedawca_id', $sellerId)
            ->orderBy('z.data_zamowienia', 'desc')
            ->get();

        $shipments = [];

        foreach ($rows as $row) {
            $shipments[] = [
                'id' => $row->id,
                'wysylka_id' => $row->wysylka_id,
                'numer_zamowienia' => $row->numer_zamowienia,
                'data_zamowienia' => $row->data_zamowienia,
                'klient' => trim(($row->k_imie ?? '') . ' ' . ($row->k_nazwisko ?? '')) ?: 'Klient',
                'status' => $row->status ?? 'przygotowanie',
                'numer_sledzenia' => $row->numer_sledzenia ?? '-',
                'data_nadania' => $row->data_nadania ?? null,
                'data_doreczenia' => $row->data_doreczenia ?? null,
                'dostawa_firma' => $row->dostawa_firma ?? '-',
                'dostawa_id' => $row->dostawa_id ?? null,
            ];
        }

        return $shipments;
    }

    protected function complaintsCatalog(?string $sellerId = null): array
    {
        if (! $sellerId) {
            return [];
        }

        $rows = DB::table('reklamacje as r')
            ->select(
                'r.id',
                'r.nr_zamowienia',
                'r.powod',
                'r.data_reklamacji',
                'z.data_zamowienia',
                'k.imie as k_imie',
                'k.nazwisko as k_nazwisko'
            )
            ->leftJoin('zamowienia as z', 'r.nr_zamowienia', '=', 'z.id')
            ->leftJoin('klienci as k', 'z.klient_id', '=', 'k.id')
            ->where('r.sprzedawca_id', $sellerId)
            ->orderBy('r.data_reklamacji', 'desc')
            ->get();

        return $rows->map(function ($row) {
            return [
                'id' => $row->id,
                'nr_zamowienia' => $row->nr_zamowienia,
                'powod' => $row->powod,
                'data_reklamacji' => $row->data_reklamacji,
                'data_zamowienia' => $row->data_zamowienia,
                'klient' => trim(($row->k_imie ?? '') . ' ' . ($row->k_nazwisko ?? '')) ?: 'Klient',
            ];
        })->all();
    }

    protected function returnsCatalog(?string $sellerId = null): array
    {
        if (! $sellerId) {
            return [];
        }

        $rows = DB::table('zwroty as z')
            ->select(
                'z.id',
                'z.nr_zamowienia',
                'z.powod',
                'z.data_reklamacji',
                'o.data_zamowienia',
                'k.imie as k_imie',
                'k.nazwisko as k_nazwisko'
            )
            ->leftJoin('zamowienia as o', 'z.nr_zamowienia', '=', 'o.id')
            ->leftJoin('klienci as k', 'o.klient_id', '=', 'k.id')
            ->where('z.sprzedawca_id', $sellerId)
            ->orderBy('z.data_reklamacji', 'desc')
            ->get();

        return $rows->map(function ($row) {
            return [
                'id' => $row->id,
                'nr_zamowienia' => $row->nr_zamowienia,
                'powod' => $row->powod,
                'data_reklamacji' => $row->data_reklamacji,
                'data_zamowienia' => $row->data_zamowienia,
                'klient' => trim(($row->k_imie ?? '') . ' ' . ($row->k_nazwisko ?? '')) ?: 'Klient',
            ];
        })->all();
    }

    protected function clientsCatalog(): array
    {
        return DB::table('klienci as k')
            ->select('k.id', 'k.imie', 'k.nazwisko', 'dc.email as email', 't.kod_kraju as kod_kraju', 't.numer as telefon')
            ->leftJoin('dane_kontaktowe as dc', 'k.dane_kontaktowe_id', '=', 'dc.id')
            ->leftJoin('telefony as t', 'dc.telefon_id', '=', 't.id')
            ->orderBy('k.nazwisko')
            ->orderBy('k.imie')
            ->get()
            ->map(function ($client) {
                return [
                    'id' => $client->id,
                    'pelna_nazwa' => trim(($client->imie ?? '') . ' ' . ($client->nazwisko ?? '')) ?: 'Klient',
                    'email' => $client->email ?? null,
                    'telefon' => trim(($client->kod_kraju ?? '') . ' ' . ($client->telefon ?? '')) ?: null,
                ];
            })
            ->all();
    }

    protected function productsCatalog(): array
    {
        return DB::table('warianty_produktu as w')
            ->select(
                'w.id',
                'w.nazwa as wariant_nazwa',
                'w.sku',
                DB::raw('coalesce(w.cena, p.cena) as cena'),
                'w.aktywny',
                'p.nazwa as produkt_nazwa',
                'v.id as vat_id',
                'v.kategoria as vat_code',
                'v.wartosc as vat_percent'
            )
            ->leftJoin('produkt as p', 'w.produkt_id', '=', 'p.id')
            ->leftJoin('vat as v', 'p.vat_id', '=', 'v.id')
            ->where('w.aktywny', true)
            ->orderBy('p.nazwa')
            ->orderBy('w.nazwa')
            ->get()
            ->mapWithKeys(function ($variant) {
                return [
                    $variant->id => [
                        'id' => $variant->id,
                        'name' => trim(($variant->produkt_nazwa ?? '') . ' · ' . ($variant->wariant_nazwa ?? '')),
                        'price' => (float) ($variant->cena ?? 0),
                        'vat_percent' => (float) ($variant->vat_percent ?? 0),
                        'vat_code' => $variant->vat_code ?? 'A',
                        'vat_id' => $variant->vat_id,
                        'sku' => $variant->sku,
                    ],
                ];
            })
            ->all();
    }

    protected function sellerOrdersCatalog(): array
    {
        $sellerId = $this->getSellerId();

        if (! $sellerId) {
            return [];
        }

        return array_values(array_filter($this->ordersCatalog(), function (array $order) use ($sellerId) {
            return ($order['sprzedawca_id'] ?? null) === $sellerId;
        }));
    }

    protected function firstSellerId(): ?string
    {
        return DB::table('sprzedawcy')->orderBy('nazwisko')->value('id');
    }

    protected function firstSellerName(?string $sellerId = null): ?string
    {
        if (! $sellerId) {
            return null;
        }

        $seller = DB::table('sprzedawcy as s')
            ->select('s.imie', 's.nazwisko')
            ->where('s.id', $sellerId)
            ->first();

        if (! $seller) {
            return null;
        }

        return trim(($seller->imie ?? '') . ' ' . ($seller->nazwisko ?? '')) ?: null;
    }

    protected function generateOrderNumber(): string
    {
        $year = now()->format('Y');
        $count = DB::table('zamowienia')
            ->whereYear('data_zamowienia', now()->year)
            ->count() + 1;

        return sprintf('ZAM/%s/%04d', $year, $count);
    }

    protected function generateInvoiceNumber(): string
    {
        $year = now()->format('Y');
        $count = DB::table('faktury')
            ->whereYear('data_wystawienia', now()->year)
            ->count() + 1;

        return sprintf('FV/%s/%04d', $year, $count);
    }

    protected function firstSellerOrderId(): ?string
    {
        $orders = $this->sellerOrdersCatalog();

        return $orders[0]['id'] ?? null;
    }

    protected function firstSellerOrderNumber(): ?string
    {
        $orders = $this->filteredOrders();

        return $orders[0]['numer_zamowienia'] ?? null;
    }

    protected function firstShipmentOrderId(?string $sellerId = null): ?string
    {
        $shipments = $this->shipmentsCatalog($sellerId ?? $this->getSellerId());

        return $shipments[0]['id'] ?? null;
    }

    protected function firstComplaintId(?string $sellerId = null): ?string
    {
        $complaints = $this->complaintsCatalog($sellerId ?? $this->getSellerId());

        return $complaints[0]['id'] ?? null;
    }

    protected function firstReturnId(?string $sellerId = null): ?string
    {
        $returns = $this->returnsCatalog($sellerId ?? $this->getSellerId());

        return $returns[0]['id'] ?? null;
    }

    protected function statusOptions(): array
    {
        return [
            'all' => 'Wszystkie statusy',
            'nowe' => 'Nowe',
            'oplacone' => 'Opłacone',
            'nieoplacone' => 'Nieopłacone',
            'w_realizacji' => 'W realizacji',
            'wyslane' => 'Wysłane',
            'zakonczone' => 'Zakończone',
            'anulowane' => 'Anulowane',
            'zwrocone' => 'Zwrócone',
        ];
    }

    protected function ordersCatalog(): array
    {
        return Cache::tags(['orders', 'seller'])->remember('orders-catalog', 3600, function () {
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

    public function render()
    {
        $orders = $this->filteredOrders();
        $shipments = $this->filteredShipments($this->getSellerId());
        $complaints = $this->filteredComplaints($this->getSellerId());
        $returns = $this->filteredReturns($this->getSellerId());

        $selectedOrder = $this->resolveSelectedOrder($orders);
        $selectedShipment = $this->resolveSelectedShipment($shipments);
        $selectedComplaint = $this->resolveSelectedComplaint($complaints);
        $selectedReturn = $this->resolveSelectedReturn($returns);

        $clients = $this->clientsCatalog();
        $products = $this->productsCatalog();
        $carriers = $this->carrierOptions();

        $tabOptions = $this->tabOptions();
        $tabCounts = [
            'orders' => $ordersPaginator->total(),
            'shipments' => count($shipments),
            'complaints' => count($complaints),
            'returns' => count($returns),
        ];

        return view('livewire.seller-panel', [
            'orders' => $orders,
            'ordersPaginator' => $ordersPaginator,
            'selectedOrder' => $selectedOrder,
            'shipments' => $shipments,
            'selectedShipment' => $selectedShipment,
            'complaints' => $complaints,
            'selectedComplaint' => $selectedComplaint,
            'returns' => $returns,
            'selectedReturn' => $selectedReturn,
            'clients' => $clients,
            'products' => $products,
            'carriers' => $carriers,
            'shipmentOrders' => $this->sellerOrdersCatalog(),
            'shipmentStatusOptions' => $this->shipmentStatusOptions(),
            'statusOptions' => $this->statusOptions(),
            'tabOptions' => $tabOptions,
            'tabCounts' => $tabCounts,
            'tab' => $this->tab,
            'showStatusModal' => $this->showStatusModal,
            'selectedStatusForChange' => $this->selectedStatusForChange,
        ])->layout('layouts.app');
    }
}
