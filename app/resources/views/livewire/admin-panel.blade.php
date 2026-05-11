<div class="admin-panel min-h-screen bg-slate-100 px-4 py-6 sm:px-6 lg:px-8">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
        <header class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Admin Panel</p>
                    <h1 class="mt-2 text-3xl font-black text-slate-950">System Control</h1>
                    <p class="mt-2 text-sm text-slate-600">MVP: panel administracyjny działa bez logowania. Traktuj jako tryb tymczasowy.</p>
                </div>
                <a href="{{ route('home') }}" class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-100">Powrót</a>
            </div>

            <nav class="mt-5 flex flex-wrap gap-2">
                @foreach ($sections as $key => $label)
                    <a
                        href="{{ route('admin.' . $key) }}"
                        class="rounded-full px-4 py-2 text-sm font-semibold {{ $section === $key ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </header>

        @if ($actionNotice)
            <div class="rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-900">
                {{ $actionNotice }}
            </div>
        @endif

        @if ($section === 'users')
            <section class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-2xl font-black text-slate-950">Użytkownicy</h2>
                    <input wire:model.live.debounce.300ms="userSearch" placeholder="Szukaj po nazwie lub email" class="w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm sm:w-80" />
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left uppercase tracking-[0.14em] text-slate-500">
                            <tr>
                                <th class="px-3 py-2">ID</th>
                                <th class="px-3 py-2">Nazwa</th>
                                <th class="px-3 py-2">Email</th>
                                <th class="px-3 py-2">Rola</th>
                                <th class="px-3 py-2">Aktywny</th>
                                <th class="px-3 py-2">Akcje</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($users as $user)
                                <tr>
                                    <td class="px-3 py-2">{{ $user->id }}</td>
                                    <td class="px-3 py-2 font-semibold text-slate-900">{{ $user->name }}</td>
                                    <td class="px-3 py-2">{{ $user->email }}</td>
                                    <td class="px-3 py-2">{{ $user->role ?? 'customer' }}</td>
                                    <td class="px-3 py-2">{{ isset($user->is_active) ? ($user->is_active ? 'tak' : 'nie') : 'n/d' }}</td>
                                    <td class="px-3 py-2">
                                        <div class="flex flex-wrap gap-2">
                                            <button wire:click="toggleUserActive('{{ $user->id }}')" class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">Enable/Disable</button>
                                            <button wire:click="assignSellerRole('{{ $user->id }}')" class="rounded-full bg-amber-500 px-3 py-1 text-xs font-semibold text-amber-950">Nadaj seller</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-3 py-8 text-center text-slate-500">Brak użytkowników.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    <h3 class="text-lg font-bold">Sprzedawcy</h3>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <button wire:click.prevent="$set('showAddSellerModal', true)" class="rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Dodaj sprzedawcę</button>
                    </div>

                    <div class="mt-4 space-y-2">
                        @foreach ($sellersList as $sellerItem)
                            <div class="flex items-center justify-between rounded-xl border border-slate-200 p-3 text-sm">
                                <div>{{ $sellerItem->name }}</div>
                                <div>
                                    <button wire:click="deleteSeller('{{ $sellerItem->id }}')" class="rounded-full border border-rose-200 bg-white px-3 py-1 text-xs font-semibold text-rose-800">Usuń</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Add Seller Modal -->
                @if($showAddSellerModal)
                    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                        <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-lg">
                            <h3 class="text-xl font-bold">Dodaj sprzedawcę</h3>
                            <div class="mt-4 grid gap-3">
                                <p class="text-sm text-slate-600">Sprzedawcy są reprezentowani przez rekordy w tabeli użytkowników.</p>

                                <label class="inline-flex items-center gap-2 text-sm">
                                    <input type="checkbox" wire:model="sellerCreateNew" class="rounded" />
                                    <span>Utwórz nowego użytkownika</span>
                                </label>

                                <div class="grid gap-2">
                                    <div class="">
                                        <label class="text-sm font-semibold">Wybierz istniejącego użytkownika:</label>
                                        <select wire:model.live="sellerAssignUserId" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm" {{ $sellerCreateNew ? 'disabled' : '' }}>
                                            <option value="">-- wybierz użytkownika --</option>
                                            @foreach($users as $u)
                                                <option value="{{ $u->id }}">{{ $u->name }} — {{ $u->email }}</option>
                                            @endforeach
                                        </select>
                                        @if($sellerCreateNew)
                                            <p class="text-xs text-slate-400 mt-1">(Wybieranie istniejącego użytkownika jest wyłączone podczas tworzenia nowego.)</p>
                                        @endif
                                    </div>

                                    @if($sellerCreateNew)
                                        <input wire:model.live.debounce.300ms="newSellerName" placeholder="Imię i nazwisko" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm" />
                                        <input wire:model.live.debounce.300ms="newSellerEmail" placeholder="Email" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm" />
                                        <input wire:model.live.debounce.300ms="newSellerPassword" type="password" placeholder="Hasło" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm" />
                                    @else
                                        <p class="text-sm text-slate-500">Lub wybierz istniejącego użytkownika powyżej.</p>
                                    @endif

                                    <label class="text-sm font-semibold">Rola:</label>
                                    <select wire:model.live="sellerAssignRole" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm">
                                        <option value="seller">seller</option>
                                        <option value="admin">admin</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-5 flex items-center justify-end gap-3">
                                <button wire:click="$set('showAddSellerModal', false)" class="rounded-full border px-4 py-2 text-sm">Anuluj</button>
                                <button wire:click="addSeller" class="rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Dodaj</button>
                            </div>
                        </div>
                    </div>
                @endif
            </section>
        @endif

        @if ($section === 'orders')
            <section class="grid gap-6 xl:grid-cols-[360px_minmax(0,1fr)]">
                <aside class="rounded-3xl bg-white p-5 shadow-lg ring-1 ring-slate-200">
                    <h2 class="text-xl font-black text-slate-950">Filtry zamówień</h2>
                    <div class="mt-4 grid gap-3">
                        <input wire:model.live.debounce.300ms="orderSearch" placeholder="Numer zamówienia" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm" />
                        <select wire:model.live="orderStatus" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                            <option value="all">Wszystkie statusy</option>
                            <option value="nowe">Nowe</option>
                            <option value="oplacone">Opłacone</option>
                            <option value="w_realizacji">W realizacji</option>
                            <option value="wyslane">Wysłane</option>
                            <option value="zwrocone">Zwrócone</option>
                        </select>
                        <select wire:model.live="orderSeller" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                            <option value="all">Wszyscy sprzedawcy</option>
                            @foreach ($sellers as $seller)
                                <option value="{{ $seller->id }}">{{ $seller->name }}</option>
                            @endforeach
                        </select>
                        <select wire:model.live="orderCustomer" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                            <option value="all">Wszyscy klienci</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                        <input type="date" wire:model.live="orderDateFrom" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm" />
                        <input type="date" wire:model.live="orderDateTo" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm" />
                    </div>

                    <div class="mt-5 space-y-2">
                        @forelse ($orders as $order)
                            <button wire:key="order-{{ $order['id'] }}" wire:click="selectOrder('{{ $order['id'] }}')" class="w-full rounded-2xl border p-3 text-left {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-slate-50' }}">
                                <p class="text-xs uppercase tracking-[0.18em] {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $order['status'] }}</p>
                                <p class="mt-1 font-semibold">{{ $order['numer_zamowienia'] }}</p>
                                <p class="mt-1 text-xs {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $order['customer'] }} · {{ $order['seller'] }}</p>
                            </button>
                        @empty
                            <p class="text-sm text-slate-500">Brak zamówień.</p>
                        @endforelse
                    </div>
                </aside>

                <article class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
                    @if ($selectedOrder)
                        <h3 class="text-2xl font-black text-slate-950">{{ $selectedOrder['numer_zamowienia'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $selectedOrder['customer'] }} · {{ $selectedOrder['seller'] }}</p>

                        <div class="mt-5 grid gap-4 md:grid-cols-3">
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Płatność</p>
                                <p class="mt-2 font-semibold">{{ $selectedOrder['payment_status'] }}</p>
                                <p class="text-sm">{{ number_format($selectedOrder['payment_amount'], 2, ',', ' ') }} zł</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Wysyłka</p>
                                <p class="mt-2 font-semibold">{{ $selectedOrder['shipment_status'] }}</p>
                                <p class="text-sm">{{ $selectedOrder['shipment_carrier'] }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Tracking</p>
                                <p class="mt-2 font-semibold">{{ $selectedOrder['shipment_tracking'] }}</p>
                            </div>
                        </div>

                        <div class="mt-6 grid gap-6 lg:grid-cols-2">
                            <div>
                                <h4 class="text-lg font-bold">Pozycje</h4>
                                <div class="mt-2 space-y-2">
                                    @foreach ($selectedOrder['positions'] as $position)
                                        @php $pos = is_array($position) ? $position : (array) $position; @endphp
                                        <div class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                                            {{ $pos['wariant'] ?? 'produkt' }} · {{ $pos['ilosc'] ?? 0 }} szt. · {{ number_format((float) ($pos['cena_brutto'] ?? 0), 2, ',', ' ') }} zł
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold">Historia statusów</h4>
                                <div class="mt-2 space-y-2">
                                    @foreach ($selectedOrder['history'] as $status)
                                        @php $st = is_array($status) ? $status : (array) $status; @endphp
                                        <div class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                                            {{ $st['status'] ?? '-' }} · {{ $st['data_zmiany'] ?? '' }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-slate-500">Wybierz zamówienie po lewej stronie.</p>
                    @endif
                </article>
            </section>
        @endif

        @if ($section === 'complaints')
            <section class="grid gap-6 xl:grid-cols-[360px_minmax(0,1fr)]">
                <aside class="rounded-3xl bg-white p-5 shadow-lg ring-1 ring-slate-200">
                    <h2 class="text-xl font-black text-slate-950">Spory i reklamacje</h2>
                    <div class="mt-4 grid gap-3">
                        <input wire:model.live.debounce.300ms="caseSearch" placeholder="Szukaj" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm" />
                        <select wire:model.live="caseStatus" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                            <option value="open">Otwarte (needs_review/disputed)</option>
                            <option value="needs_review">needs_review</option>
                            <option value="disputed">disputed</option>
                            <option value="resolved">resolved</option>
                            <option value="all">Wszystkie</option>
                        </select>
                    </div>

                    <div class="mt-5 space-y-2">
                        @forelse ($cases as $case)
                            <button wire:key="case-{{ $case['case_key'] }}" wire:click="selectCase('{{ $case['case_key'] }}')" class="w-full rounded-2xl border p-3 text-left {{ $selectedCase && $selectedCase['case_key'] === $case['case_key'] ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-slate-50' }}">
                                <p class="text-xs uppercase tracking-[0.18em] {{ $selectedCase && $selectedCase['case_key'] === $case['case_key'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $case['table'] }} · {{ $case['status'] }}</p>
                                <p class="mt-1 font-semibold">{{ $case['customer'] }}</p>
                                <p class="mt-1 text-xs {{ $selectedCase && $selectedCase['case_key'] === $case['case_key'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $case['reason'] }}</p>
                            </button>
                        @empty
                            <p class="text-sm text-slate-500">Brak spraw.</p>
                        @endforelse
                    </div>
                </aside>

                <article class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
                    @if ($selectedCase)
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Resolve Dispute</p>
                        <h3 class="mt-2 text-2xl font-black text-slate-950">Sprawa {{ $selectedCase['id'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600">Zamówienie: {{ $selectedCase['order_number'] }} · Klient: {{ $selectedCase['customer'] }}</p>

                        <div class="mt-5 rounded-2xl bg-slate-50 p-4 text-sm">
                            <p><strong>Powód:</strong> {{ $selectedCase['reason'] }}</p>
                            <p class="mt-2"><strong>Płatność:</strong> {{ $selectedCase['payment_status'] }} · {{ number_format($selectedCase['payment_amount'], 2, ',', ' ') }} zł</p>
                        </div>

                        <div class="mt-5 grid gap-3">
                            <select wire:model="resolutionDecision" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                                <option value="approved">approved (refund)</option>
                                <option value="rejected">rejected</option>
                            </select>
                            <textarea wire:model="resolutionNote" rows="4" placeholder="Notatka admina / uzasadnienie" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm"></textarea>
                            <button wire:click="resolveSelectedCase" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Rozstrzygnij sprawę</button>
                        </div>
                    @else
                        <p class="text-slate-500">Wybierz sprawę po lewej stronie.</p>
                    @endif
                </article>
            </section>
        @endif

        @if ($section === 'reports')
            <section class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
                <div class="flex flex-wrap gap-3">
                    <input type="date" wire:model.live="reportDateFrom" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm" />
                    <input type="date" wire:model.live="reportDateTo" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm" />
                    <select wire:model.live="reportSeller" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm">
                        <option value="all">Wszyscy sprzedawcy</option>
                        @foreach ($sellers as $seller)
                            <option value="{{ $seller->id }}">{{ $seller->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-3 flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.reports.sales.pdf') }}" class="rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold">Pobierz raport sprzedaży (PDF)</a>
                        <a href="{{ route('admin.reports.refunds.pdf') }}" class="rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold">Pobierz raport zwrotów (PDF)</a>
                        <a href="{{ route('admin.reports.orders.pdf') }}" class="rounded-full bg-slate-100 px-3 py-2 text-sm font-semibold">Pobierz raport zamówień (PDF)</a>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-emerald-50 p-5 ring-1 ring-emerald-200">
                        <p class="text-xs uppercase tracking-[0.2em] text-emerald-700">SalesReport</p>
                        <p class="mt-2 text-3xl font-black text-emerald-950">{{ number_format($salesReport['revenue'], 2, ',', ' ') }} zł</p>
                        <div class="mt-4 space-y-1 text-sm text-emerald-900">
                            @foreach ($salesReport['vatBreakdown'] as $vat)
                                @php
                                    $kategoria = is_array($vat) ? ($vat['kategoria'] ?? '-') : ($vat->kategoria ?? '-');
                                    $gross = is_array($vat) ? ($vat['gross'] ?? 0) : ($vat->gross ?? 0);
                                @endphp
                                <p>VAT {{ $kategoria }}: {{ number_format((float) $gross, 2, ',', ' ') }} zł</p>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl bg-rose-50 p-5 ring-1 ring-rose-200">
                        <p class="text-xs uppercase tracking-[0.2em] text-rose-700">RefundReport</p>
                        <p class="mt-2 text-3xl font-black text-rose-950">{{ number_format($refundReport['totalRefunds'], 2, ',', ' ') }} zł</p>
                        <div class="mt-4 space-y-1 text-sm text-rose-900">
                            @foreach ($refundReport['byReason'] as $reason)
                                @php
                                    $powod = is_array($reason) ? ($reason['powod'] ?? '-') : ($reason->powod ?? '-');
                                    $count = is_array($reason) ? ($reason['count'] ?? 0) : ($reason->count ?? 0);
                                @endphp
                                <p>{{ $powod }}: {{ $count }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if ($section === 'settings')
            <section class="flex flex-col lg:flex-row gap-6">
                <article class="rounded-3xl bg-white p-5 shadow-lg ring-1 ring-slate-200">
                    <h3 class="text-xl font-black text-slate-950">Dostawy</h3>
                    <div class="mt-4 grid gap-2">
                        <input wire:model="newDeliveryName" placeholder="Firma" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <input wire:model="newDeliveryMaxHeight" placeholder="Max wysokość" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <input wire:model="newDeliveryMaxWidth" placeholder="Max szerokość" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <input wire:model="newDeliveryMaxLength" placeholder="Max długość" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <input wire:model="newDeliveryCost" placeholder="Koszt" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <input wire:model="newDeliveryPriority" placeholder="Priorytet" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <button wire:click="saveDeliveryProvider" class="rounded-full bg-slate-900 px-3 py-2 text-sm font-semibold text-white">Dodaj</button>
                    </div>

                    <div class="mt-4 space-y-2">
                        @foreach ($deliveryProviders as $provider)
                            <div class="rounded-xl border border-slate-200 p-3 text-xs">
                                <input value="{{ $provider->firma }}" wire:change="updateDeliveryField('{{ $provider->id }}', 'firma', $event.target.value)" class="mb-1 w-full rounded border border-slate-200 px-2 py-1" />
                                <div class="grid grid-cols-2 gap-1">
                                    <input value="{{ $provider->max_wysokosc }}" wire:change="updateDeliveryField('{{ $provider->id }}', 'max_wysokosc', $event.target.value)" class="rounded border border-slate-200 px-2 py-1" />
                                    <input value="{{ $provider->max_szerokosc }}" wire:change="updateDeliveryField('{{ $provider->id }}', 'max_szerokosc', $event.target.value)" class="rounded border border-slate-200 px-2 py-1" />
                                    <input value="{{ $provider->max_dlugosc }}" wire:change="updateDeliveryField('{{ $provider->id }}', 'max_dlugosc', $event.target.value)" class="rounded border border-slate-200 px-2 py-1" />
                                    <input value="{{ $provider->kwota }}" wire:change="updateDeliveryField('{{ $provider->id }}', 'kwota', $event.target.value)" class="rounded border border-slate-200 px-2 py-1" />
                                    <input value="{{ $provider->piorytet }}" wire:change="updateDeliveryField('{{ $provider->id }}', 'piorytet', $event.target.value)" class="rounded border border-slate-200 px-2 py-1" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                </article>

                <article class="rounded-3xl bg-white p-5 shadow-lg ring-1 ring-slate-200">
                    <h3 class="text-xl font-black text-slate-950">Kategorie VAT</h3>
                    <div class="mt-4 grid gap-2">
                        <input wire:model="newVatCode" placeholder="Kod (A/B/C)" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <input wire:model="newVatValue" placeholder="Wartość" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <button wire:click="saveVatCategory" class="rounded-full bg-slate-900 px-3 py-2 text-sm font-semibold text-white">Dodaj</button>
                    </div>

                    <div class="mt-4 space-y-2">
                        @foreach ($vatRows as $vat)
                            <div class="rounded-xl border border-slate-200 p-3 text-sm">
                                <p class="font-semibold">{{ $vat->kategoria }}</p>
                                <input value="{{ $vat->wartosc }}" wire:change="updateVatValue('{{ $vat->id }}', $event.target.value)" class="mt-2 w-full rounded border border-slate-200 px-2 py-1" />
                            </div>
                        @endforeach
                    </div>
                </article>

                <article class="rounded-3xl bg-white p-5 shadow-lg ring-1 ring-slate-200">
                    <h3 class="text-xl font-black text-slate-950">Powody reklamacji</h3>
                    <div class="mt-4 grid gap-2">
                        <input wire:model="newReasonName" placeholder="Nazwa powodu" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <input wire:model="newReasonCategory" placeholder="Kategoria" class="rounded-xl border border-slate-200 px-3 py-2 text-sm" />
                        <button wire:click="saveComplaintReason" class="rounded-full bg-slate-900 px-3 py-2 text-sm font-semibold text-white">Dodaj</button>
                    </div>

                    <div class="mt-4 space-y-2">
                        @foreach ($complaintReasons as $reason)
                            <div class="rounded-xl border border-slate-200 p-3 text-xs">
                                <input value="{{ $reason->name }}" wire:change="updateComplaintReasonField('{{ $reason->id }}', 'name', $event.target.value)" class="mb-1 w-full rounded border border-slate-200 px-2 py-1" />
                                <input value="{{ $reason->category }}" wire:change="updateComplaintReasonField('{{ $reason->id }}', 'category', $event.target.value)" class="w-full rounded border border-slate-200 px-2 py-1" />
                            </div>
                        @endforeach
                    </div>
                </article>
            </section>
        @endif
    </div>
</div>
