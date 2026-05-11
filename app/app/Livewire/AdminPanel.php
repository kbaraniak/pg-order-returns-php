<?php

namespace App\Livewire;

use App\Services\AdminDisputeService;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;

class AdminPanel extends Component
{
    public string $section = 'users';

    public ?string $actionNotice = null;

    public string $userSearch = '';

    public string $orderSearch = '';
    public string $orderStatus = 'all';
    public string $orderSeller = 'all';
    public string $orderCustomer = 'all';
    public ?string $orderDateFrom = null;
    public ?string $orderDateTo = null;

    public ?string $selectedOrderId = null;

    public string $caseSearch = '';
    public string $caseStatus = 'needs_review';
    public ?string $selectedCaseKey = null;
    public string $resolutionDecision = 'approved';
    public string $resolutionNote = '';

    public ?string $reportDateFrom = null;
    public ?string $reportDateTo = null;
    public string $reportSeller = 'all';

    public string $newDeliveryName = '';
    public string $newDeliveryMaxHeight = '';
    public string $newDeliveryMaxWidth = '';
    public string $newDeliveryMaxLength = '';
    public string $newDeliveryCost = '';
    public string $newDeliveryPriority = '1';

    public string $newVatCode = '';
    public string $newVatValue = '';

    public string $newReasonName = '';
    public string $newReasonCategory = 'general';

    // seller management fields
    public string $newSellerFirst = '';
    public string $newSellerLast = '';
    public bool $showAddSellerModal = false;
    public ?string $sellerAssignUserId = null;
    public string $sellerAssignRole = 'seller';
    public bool $sellerCreateNew = false;
    public string $newSellerName = '';
    public string $newSellerEmail = '';
    public string $newSellerPassword = '';

    public function mount(?string $section = null): void
    {
        $this->section = $this->normalizeSection($section ?? 'users');
        $this->selectedOrderId = $this->orderRows()[0]['id'] ?? null;
        $this->selectedCaseKey = $this->caseRows()[0]['case_key'] ?? null;
    }

    public function setSection(string $section): void
    {
        $this->section = $this->normalizeSection($section);
        $this->actionNotice = null;
    }

    public function selectOrder(string $orderId): void
    {
        $this->selectedOrderId = $orderId;
    }

    public function selectCase(string $caseKey): void
    {
        $this->selectedCaseKey = $caseKey;
    }

    public function toggleUserActive(int|string $userId): void
    {
        if (! Schema::hasColumn('users', 'is_active')) {
            $this->actionNotice = 'Kolumna users.is_active nie istnieje. Uruchom migracje.';

            return;
        }

        $current = DB::table('users')->where('id', $userId)->value('is_active');
        DB::table('users')->where('id', $userId)->update(['is_active' => ! (bool) $current]);

        AuditLogger::log(
            loggableType: 'users',
            loggableId: (string) $userId,
            action: 'toggle_active',
            oldValue: ['is_active' => (bool) $current],
            newValue: ['is_active' => ! (bool) $current],
            actorType: 'admin',
            actorId: 'mvp'
        );

        $this->flushCachedLists();

        $this->actionNotice = 'Status użytkownika został zmieniony.';
    }

    public function assignSellerRole(int|string $userId): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            $this->actionNotice = 'Kolumna users.role nie istnieje. Uruchom migracje.';

            return;
        }

        $oldRole = DB::table('users')->where('id', $userId)->value('role');
        DB::table('users')->where('id', $userId)->update(['role' => 'seller']);

        AuditLogger::log(
            loggableType: 'users',
            loggableId: (string) $userId,
            action: 'assign_seller_role',
            oldValue: ['role' => $oldRole],
            newValue: ['role' => 'seller'],
            actorType: 'admin',
            actorId: 'mvp'
        );

        $this->flushCachedLists();

        $this->actionNotice = 'Rola seller została przypisana.';
    }

    public function resolveSelectedCase(): void
    {
        if (! $this->selectedCaseKey) {
            $this->actionNotice = 'Wybierz sprawę do rozstrzygnięcia.';

            return;
        }

        [, $caseId] = $this->splitCaseKey($this->selectedCaseKey);

        $ok = AdminDisputeService::resolveCase(
            caseId: $caseId,
            decision: $this->resolutionDecision,
            adminId: 'mvp-admin',
            note: trim($this->resolutionNote) !== '' ? trim($this->resolutionNote) : null
        );

        if (! $ok) {
            $this->actionNotice = 'Nie udało się rozstrzygnąć sprawy.';

            return;
        }

        $this->resolutionNote = '';
        $this->actionNotice = 'Sprawa została rozstrzygnięta, a refund wykonany dla decyzji approved.';
        $this->selectedCaseKey = $this->caseRows()[0]['case_key'] ?? null;
        $this->flushCachedLists();
    }

    public function saveDeliveryProvider(): void
    {
        $this->validate([
            'newDeliveryName' => 'required|string|max:255',
            'newDeliveryMaxHeight' => 'required|numeric|min:0',
            'newDeliveryMaxWidth' => 'required|numeric|min:0',
            'newDeliveryMaxLength' => 'required|numeric|min:0',
            'newDeliveryCost' => 'required|numeric|min:0',
            'newDeliveryPriority' => 'required|integer|min:0',
        ]);

        DB::table('dostawy')->insert([
            'id' => (string) Str::uuid(),
            'firma' => trim($this->newDeliveryName),
            'max_wysokosc' => (float) $this->newDeliveryMaxHeight,
            'max_szerokosc' => (float) $this->newDeliveryMaxWidth,
            'max_dlugosc' => (float) $this->newDeliveryMaxLength,
            'kwota' => (float) $this->newDeliveryCost,
            'opakowania_id' => DB::table('opakowania')->value('id'),
            'czas_dostawy' => 2,
            'piorytet' => (int) $this->newDeliveryPriority,
        ]);

        $this->flushCachedLists();

        $this->newDeliveryName = '';
        $this->newDeliveryMaxHeight = '';
        $this->newDeliveryMaxWidth = '';
        $this->newDeliveryMaxLength = '';
        $this->newDeliveryCost = '';
        $this->newDeliveryPriority = '1';

        $this->actionNotice = 'Dodano nowego dostawcę.';
    }

    public function updateDeliveryField(string $id, string $field, string $value): void
    {
        $allowed = ['firma', 'max_wysokosc', 'max_szerokosc', 'max_dlugosc', 'kwota', 'piorytet'];
        if (! in_array($field, $allowed, true)) {
            return;
        }

        $casted = in_array($field, ['max_wysokosc', 'max_szerokosc', 'max_dlugosc', 'kwota'], true)
            ? (float) $value
            : (in_array($field, ['piorytet'], true) ? (int) $value : trim($value));

        DB::table('dostawy')->where('id', $id)->update([$field => $casted]);
        $this->flushCachedLists();
        $this->actionNotice = 'Dostawca został zaktualizowany.';
    }

    public function saveVatCategory(): void
    {
        $this->validate([
            'newVatCode' => 'required|string|max:10',
            'newVatValue' => 'required|numeric|min:0',
        ]);

        DB::table('vat')->insert([
            'id' => (string) Str::uuid(),
            'kategoria' => strtoupper(trim($this->newVatCode)),
            'wartosc' => (float) $this->newVatValue,
        ]);

        $this->flushCachedLists();

        $this->newVatCode = '';
        $this->newVatValue = '';

        $this->actionNotice = 'Dodano kategorię VAT.';
    }

    public function updateVatValue(string $id, string $value): void
    {
        DB::table('vat')->where('id', $id)->update(['wartosc' => (float) $value]);
        $this->flushCachedLists();
        $this->actionNotice = 'Stawka VAT została zaktualizowana.';
    }

    public function saveComplaintReason(): void
    {
        if (! Schema::hasTable('complaint_reasons')) {
            $this->actionNotice = 'Brak tabeli complaint_reasons. Uruchom migracje.';

            return;
        }

        $this->validate([
            'newReasonName' => 'required|string|max:120',
            'newReasonCategory' => 'required|string|max:60',
        ]);

        DB::table('complaint_reasons')->insert([
            'id' => (string) Str::uuid(),
            'name' => trim($this->newReasonName),
            'category' => trim($this->newReasonCategory),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->flushCachedLists();

        $this->newReasonName = '';
        $this->newReasonCategory = 'general';

        $this->actionNotice = 'Dodano powód reklamacji.';
    }

    public function updateComplaintReasonField(string $id, string $field, string $value): void
    {
        if (! Schema::hasTable('complaint_reasons')) {
            return;
        }

        if (! in_array($field, ['name', 'category'], true)) {
            return;
        }

        DB::table('complaint_reasons')->where('id', $id)->update([
            $field => trim($value),
            'updated_at' => now(),
        ]);

        $this->flushCachedLists();

        $this->actionNotice = 'Powód reklamacji został zaktualizowany.';
    }

    public function render()
    {
        $orders = $this->orderRows();
        $cases = $this->caseRows();

        return view('livewire.admin-panel', [
            'sections' => $this->sections(),
            'users' => $this->userRows(),
            'orders' => $orders,
            'selectedOrder' => $this->selectedOrder($orders),
            'cases' => $cases,
            'selectedCase' => $this->selectedCase($cases),
            'salesReport' => $this->salesReportRows(),
            'refundReport' => $this->refundReportRows(),
            'sellers' => $this->sellerOptions(),
            'sellersList' => DB::table('users')->where('role', 'seller')->select('id', 'name')->orderBy('name')->get(),
            'customers' => $this->customerOptions(),
            'deliveryProviders' => DB::table('dostawy')->orderBy('piorytet', 'desc')->orderBy('firma')->get(),
            'vatRows' => DB::table('vat')->orderBy('kategoria')->get(),
            'complaintReasons' => Schema::hasTable('complaint_reasons')
                ? DB::table('complaint_reasons')->orderBy('category')->orderBy('name')->get()
                : collect(),
        ])->layout('layouts.app', ['title' => 'Admin Panel']);
    }

    public function addSeller(): void
    {
        // Allow either creating a new user or assigning role to existing user.
        if ($this->sellerCreateNew) {
            $this->validate([
                'newSellerName' => 'required|string|max:255',
                'newSellerEmail' => 'required|email|max:255|unique:users,email',
                'newSellerPassword' => 'required|string|min:6',
                'sellerAssignRole' => 'required|string',
            ]);

            $id = (string) Str::uuid();
            DB::table('users')->insert([
                'id' => $id,
                'name' => trim($this->newSellerName),
                'email' => trim($this->newSellerEmail),
                'password' => Hash::make($this->newSellerPassword),
                'role' => $this->sellerAssignRole,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->newSellerName = '';
            $this->newSellerEmail = '';
            $this->newSellerPassword = '';
            $this->sellerAssignRole = 'seller';
            $this->sellerCreateNew = false;
            $this->showAddSellerModal = false;
            $this->flushCachedLists();
            $this->actionNotice = 'Utworzono nowego użytkownika i przypisano rolę seller.';
            return;
        }

        // Assign role to existing user
        if (! $this->sellerAssignUserId || trim($this->sellerAssignUserId) === '') {
            $this->actionNotice = 'Wybierz istniejącego użytkownika lub zaznacz "Utwórz nowego użytkownika".';
            return;
        }

        DB::table('users')->where('id', $this->sellerAssignUserId)->update(['role' => $this->sellerAssignRole]);

        $this->flushCachedLists();

        $this->sellerAssignUserId = null;
        $this->sellerAssignRole = 'seller';
        $this->showAddSellerModal = false;
        $this->actionNotice = 'Rola seller została przypisana wybranemu użytkownikowi.';
    }

    // When toggling create-new, clear selected existing user to avoid conflicts
    public function updatedSellerCreateNew(bool $value): void
    {
        if ($value) {
            $this->sellerAssignUserId = null;
        } else {
            $this->newSellerName = '';
            $this->newSellerEmail = '';
            $this->newSellerPassword = '';
        }
    }

    // When selecting an existing user, disable create-new inputs
    public function updatedSellerAssignUserId($value): void
    {
        if ($value && trim((string) $value) !== '') {
            $this->sellerCreateNew = false;
            $this->newSellerName = '';
            $this->newSellerEmail = '';
            $this->newSellerPassword = '';
        }
    }

    public function deleteSeller(string $id): void
    {
        // Clear seller role on the user record so sellers are represented by users only.
        DB::table('users')->where('id', $id)->update(['role' => null]);
        $this->flushCachedLists();
        $this->actionNotice = 'Rola seller została usunięta z użytkownika.';
    }

    protected function sections(): array
    {
        return [
            'users' => 'Użytkownicy',
            'orders' => 'Zamówienia',
            'complaints' => 'Arbitraż',
            'reports' => 'Raporty',
            'settings' => 'Ustawienia',
        ];
    }

    protected function normalizeSection(string $section): string
    {
        return array_key_exists($section, $this->sections()) ? $section : 'users';
    }

    protected function flushCachedLists(): void
    {
        Cache::tags(['admin', 'orders', 'seller', 'invoices', 'reference'])->flush();
    }

    protected function userRows()
    {
        $select = ['id', 'name', 'email', 'created_at'];
        if (Schema::hasColumn('users', 'role')) {
            $select[] = 'role';
        }
        if (Schema::hasColumn('users', 'is_active')) {
            $select[] = 'is_active';
        }

        $q = DB::table('users')->select($select)->orderBy('created_at', 'desc');

        if (trim($this->userSearch) !== '') {
            $search = '%' . trim($this->userSearch) . '%';
            $q->where(function ($w) use ($search) {
                $w->where('name', 'ilike', $search)->orWhere('email', 'ilike', $search);
            });
        }

        return $q->limit(200)->get();
    }

    public function orderRows(): array
    {
        $cacheKey = 'order-rows:' . md5(json_encode([
            $this->orderSearch,
            $this->orderStatus,
            $this->orderSeller,
            $this->orderCustomer,
            $this->orderDateFrom,
            $this->orderDateTo,
        ], JSON_UNESCAPED_UNICODE));

        return Cache::tags(['admin', 'orders'])->remember($cacheKey, 300, function () {
            $q = DB::table('zamowienia as z')
                ->select(
                    'z.id',
                    'z.numer_zamowienia',
                    'z.data_zamowienia',
                    'z.sprzedawca_id',
                    'z.klient_id',
                    'k.imie as k_imie',
                    'k.nazwisko as k_nazwisko',
                    's.imie as s_imie',
                    's.nazwisko as s_nazwisko'
                )
                ->leftJoin('klienci as k', 'z.klient_id', '=', 'k.id')
                ->leftJoin('sprzedawcy as s', 'z.sprzedawca_id', '=', 's.id')
                ->orderBy('z.data_zamowienia', 'desc');

            if (trim($this->orderSearch) !== '') {
                $search = '%' . trim($this->orderSearch) . '%';
                $q->where('z.numer_zamowienia', 'ilike', $search);
            }

            if ($this->orderSeller !== 'all') {
                $q->where('z.sprzedawca_id', $this->orderSeller);
            }

            if ($this->orderCustomer !== 'all') {
                $q->where('z.klient_id', $this->orderCustomer);
            }

            if ($this->orderDateFrom) {
                $q->whereDate('z.data_zamowienia', '>=', $this->orderDateFrom);
            }

            if ($this->orderDateTo) {
                $q->whereDate('z.data_zamowienia', '<=', $this->orderDateTo);
            }

            $rows = $q->limit(250)->get();
            $orders = [];

            foreach ($rows as $row) {
                $latestStatus = DB::table('statusy_zamowienia')
                    ->where('zamowienie_id', $row->id)
                    ->orderBy('data_zmiany', 'desc')
                    ->value('status');

                if ($this->orderStatus !== 'all' && $latestStatus !== $this->orderStatus) {
                    continue;
                }

                $payment = DB::table('platnosci')
                    ->where('zamowienie_id', $row->id)
                    ->orderBy('data', 'desc')
                    ->first();

                $shipment = DB::table('wysylki as w')
                    ->select('w.status', 'w.numer_sledzenia', 'd.firma as firma')
                    ->leftJoin('dostawy as d', 'w.dostawa_id', '=', 'd.id')
                    ->where('w.zamowienie_id', $row->id)
                    ->orderBy('w.data_nadania', 'desc')
                    ->first();

                $orders[] = [
                    'id' => $row->id,
                    'numer_zamowienia' => $row->numer_zamowienia,
                    'data_zamowienia' => $row->data_zamowienia,
                    'status' => $latestStatus ?? 'nowe',
                    'customer' => trim(($row->k_imie ?? '') . ' ' . ($row->k_nazwisko ?? '')) ?: 'Klient',
                    'seller' => trim(($row->s_imie ?? '') . ' ' . ($row->s_nazwisko ?? '')) ?: 'Sprzedawca',
                    'payment_status' => $payment->status ?? 'brak',
                    'payment_method' => $payment->metoda ?? '-',
                    'payment_amount' => (float) ($payment->kwota ?? 0),
                    'shipment_status' => $shipment->status ?? 'brak',
                    'shipment_tracking' => $shipment->numer_sledzenia ?? '-',
                    'shipment_carrier' => $shipment->firma ?? '-',
                ];
            }

            return $orders;
        });
    }

    protected function selectedOrder(array $orders): ?array
    {
        $id = $this->selectedOrderId ?? ($orders[0]['id'] ?? null);
        if (! $id) {
            return null;
        }

        foreach ($orders as $order) {
            if ($order['id'] === $id) {
                $history = DB::table('statusy_zamowienia')->where('zamowienie_id', $id)->orderBy('data_zmiany', 'desc')->get();
                $positions = DB::table('pozycje_zamowienia as p')
                    ->select('p.ilosc', 'p.cena_jednostkowa', 'p.cena_brutto', 'w.nazwa as wariant')
                    ->leftJoin('warianty_produktu as w', 'p.wariant_id', '=', 'w.id')
                    ->where('p.zamowienie_id', $id)
                    ->get();

                $order['history'] = collect($history)->map(fn ($item) => (array) $item)->all();
                $order['positions'] = collect($positions)->map(fn ($item) => (array) $item)->all();

                return $order;
            }
        }

        return null;
    }

    protected function caseRows(): array
    {
        $result = [];
        $statusFilter = $this->caseStatus;

        if (Schema::hasTable('reklamacje')) {
            $hasAdminStatus = Schema::hasColumn('reklamacje', 'admin_status');
            $hasAdminDecision = Schema::hasColumn('reklamacje', 'admin_decision');

            $q = DB::table('reklamacje as r')
                ->select('r.id', 'r.nr_zamowienia', 'r.powod', 'r.data_reklamacji', 'k.imie as k_imie', 'k.nazwisko as k_nazwisko')
                ->leftJoin('zamowienia as z', 'r.nr_zamowienia', '=', 'z.id')
                ->leftJoin('klienci as k', 'z.klient_id', '=', 'k.id')
                ->orderBy('r.data_reklamacji', 'desc');

            if ($hasAdminStatus) {
                $q->addSelect('r.admin_status');
            }

            if ($hasAdminDecision) {
                $q->addSelect('r.admin_decision');
            }

            if ($hasAdminStatus && $statusFilter !== 'all') {
                if ($statusFilter === 'open') {
                    $q->whereIn('r.admin_status', ['needs_review', 'disputed']);
                } else {
                    $q->where('r.admin_status', $statusFilter);
                }
            }

            foreach ($q->get() as $row) {
                $result[] = [
                    'case_key' => 'reklamacje:' . $row->id,
                    'table' => 'reklamacje',
                    'id' => $row->id,
                    'order_id' => $row->nr_zamowienia,
                    'reason' => $row->powod,
                    'date' => $row->data_reklamacji,
                    'status' => $row->admin_status ?? 'needs_review',
                    'decision' => $row->admin_decision,
                    'customer' => trim(($row->k_imie ?? '') . ' ' . ($row->k_nazwisko ?? '')) ?: 'Klient',
                ];
            }
        }

        if (Schema::hasTable('zwroty')) {
            $hasAdminStatus = Schema::hasColumn('zwroty', 'admin_status');
            $hasAdminDecision = Schema::hasColumn('zwroty', 'admin_decision');

            $q = DB::table('zwroty as z')
                ->select('z.id', 'z.nr_zamowienia', 'z.powod', 'z.data_reklamacji', 'k.imie as k_imie', 'k.nazwisko as k_nazwisko')
                ->leftJoin('zamowienia as o', 'z.nr_zamowienia', '=', 'o.id')
                ->leftJoin('klienci as k', 'o.klient_id', '=', 'k.id')
                ->orderBy('z.data_reklamacji', 'desc');

            if ($hasAdminStatus) {
                $q->addSelect('z.admin_status');
            }

            if ($hasAdminDecision) {
                $q->addSelect('z.admin_decision');
            }

            if ($hasAdminStatus && $statusFilter !== 'all') {
                if ($statusFilter === 'open') {
                    $q->whereIn('z.admin_status', ['needs_review', 'disputed']);
                } else {
                    $q->where('z.admin_status', $statusFilter);
                }
            }

            foreach ($q->get() as $row) {
                $result[] = [
                    'case_key' => 'zwroty:' . $row->id,
                    'table' => 'zwroty',
                    'id' => $row->id,
                    'order_id' => $row->nr_zamowienia,
                    'reason' => $row->powod,
                    'date' => $row->data_reklamacji,
                    'status' => $row->admin_status ?? 'needs_review',
                    'decision' => $row->admin_decision,
                    'customer' => trim(($row->k_imie ?? '') . ' ' . ($row->k_nazwisko ?? '')) ?: 'Klient',
                ];
            }
        }

        if (trim($this->caseSearch) !== '') {
            $search = mb_strtolower(trim($this->caseSearch));
            $result = array_values(array_filter($result, function (array $row) use ($search) {
                return str_contains(mb_strtolower($row['reason']), $search)
                    || str_contains(mb_strtolower($row['customer']), $search)
                    || str_contains(mb_strtolower((string) $row['order_id']), $search);
            }));
        }

        usort($result, fn ($a, $b) => strcmp((string) ($b['date'] ?? ''), (string) ($a['date'] ?? '')));

        return $result;
    }

    protected function selectedCase(array $cases): ?array
    {
        $caseKey = $this->selectedCaseKey ?? ($cases[0]['case_key'] ?? null);
        if (! $caseKey) {
            return null;
        }

        foreach ($cases as $case) {
            if ($case['case_key'] === $caseKey) {
                $order = DB::table('zamowienia')->where('id', $case['order_id'])->first();
                $payment = DB::table('platnosci')->where('zamowienie_id', $case['order_id'])->orderBy('data', 'desc')->first();
                $case['order_number'] = $order->numer_zamowienia ?? $case['order_id'];
                $case['payment_status'] = $payment->status ?? 'brak';
                $case['payment_amount'] = (float) ($payment->kwota ?? 0);

                return $case;
            }
        }

        return null;
    }

    public function salesReportRows(): array
    {
        $cacheKey = 'sales-report:' . md5(json_encode([
            $this->reportDateFrom,
            $this->reportDateTo,
            $this->reportSeller,
        ], JSON_UNESCAPED_UNICODE));

        return Cache::tags(['admin', 'orders'])->remember($cacheKey, 300, function () {
            $q = DB::table('platnosci as p')
                ->selectRaw('coalesce(sum(p.kwota), 0) as revenue')
                ->leftJoin('zamowienia as z', 'p.zamowienie_id', '=', 'z.id')
                ->where('p.status', 'opłacona');

            if ($this->reportSeller !== 'all') {
                $q->where('z.sprzedawca_id', $this->reportSeller);
            }

            if ($this->reportDateFrom) {
                $q->whereDate('p.data', '>=', $this->reportDateFrom);
            }

            if ($this->reportDateTo) {
                $q->whereDate('p.data', '<=', $this->reportDateTo);
            }

            $revenue = (float) ($q->value('revenue') ?? 0);

            $vatRows = DB::table('pozycje_zamowienia as pz')
                ->select('v.kategoria', DB::raw('coalesce(sum(pz.cena_brutto * pz.ilosc), 0) as gross'))
                ->leftJoin('vat as v', 'pz.vat_id', '=', 'v.id')
                ->leftJoin('zamowienia as z', 'pz.zamowienie_id', '=', 'z.id')
                ->groupBy('v.kategoria')
                ->get()
                ->map(fn ($item) => (array) $item)
                ->all();

            return [
                'revenue' => $revenue,
                'vatBreakdown' => $vatRows,
            ];
        });
    }

    public function refundReportRows()
    {
        $cacheKey = 'refund-report:' . md5(json_encode([
            $this->reportDateFrom,
            $this->reportDateTo,
        ], JSON_UNESCAPED_UNICODE));

        return Cache::tags(['admin', 'orders'])->remember($cacheKey, 300, function () {
            $q = DB::table('platnosci as p')
                ->selectRaw('coalesce(sum(p.kwota), 0) as total_refunds')
                ->where('p.status', 'zwrócona');

            if ($this->reportDateFrom) {
                $q->whereDate('p.data', '>=', $this->reportDateFrom);
            }

            if ($this->reportDateTo) {
                $q->whereDate('p.data', '<=', $this->reportDateTo);
            }

            $totalRefunds = (float) ($q->value('total_refunds') ?? 0);

            $complaints = Schema::hasTable('reklamacje')
                ? DB::table('reklamacje')->select('powod', DB::raw('count(*) as count'))->groupBy('powod')->orderByDesc('count')->get()
                    ->map(fn ($item) => (array) $item)
                    ->all()
                : [];

            return [
                'totalRefunds' => $totalRefunds,
                'byReason' => $complaints,
            ];
        });
    }

    protected function sellerOptions()
    {
        // Return fresh stdClass results to avoid unserialize issues from cached objects
        return DB::table('sprzedawcy')
            ->select('id', DB::raw("trim(imie || ' ' || nazwisko) as name"))
            ->orderBy('nazwisko')
            ->get();
    }

    protected function customerOptions()
    {
        // Return fresh stdClass results to avoid unserialize issues from cached objects
        return DB::table('klienci')
            ->select('id', DB::raw("trim(imie || ' ' || nazwisko) as name"))
            ->orderBy('nazwisko')
            ->get();
    }

    protected function splitCaseKey(string $caseKey): array
    {
        $parts = explode(':', $caseKey, 2);

        return [$parts[0] ?? '', $parts[1] ?? ''];
    }
}
