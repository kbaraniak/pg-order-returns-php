<div class="relative min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(255,247,237,0.95),_rgba(226,232,240,0.8)_42%,_rgba(15,23,42,0.08))] px-4 py-6 text-slate-950 sm:px-6 lg:px-8">
    @if ($actionNotice)
        <div class="fixed left-1/2 top-4 z-50 w-[min(92vw,42rem)] -translate-x-1/2 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 shadow-[0_20px_60px_-24px_rgba(16,185,129,0.55)]">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 inline-flex h-2.5 w-2.5 shrink-0 rounded-full bg-emerald-500"></span>
                <p>{{ $actionNotice }}</p>
            </div>
        </div>
    @endif

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
        <header class="relative overflow-hidden rounded-[2rem] border border-white/60 bg-slate-950 text-white shadow-[0_28px_80px_-32px_rgba(15,23,42,0.85)]">
            <div class="flex flex-col gap-6 px-6 py-6 sm:px-8 lg:flex-row lg:items-end lg:justify-between lg:px-10 lg:py-8">
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-700 bg-slate-800 text-white shadow-sm hover:bg-slate-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                </div>

                <div class="max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.32em] text-amber-300">Panel sprzedawcy</p>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-5xl">Moduły zamówień, wysyłek, reklamacji i zwrotów</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300 sm:text-base">
                        Każda karta otwiera osobny podmoduł na jednej stronie /seller, dzięki czemu sprzedawca może pracować bez przeładowywania panelu.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:min-w-[420px] xl:min-w-[560px] xl:grid-cols-4">
                    @foreach ($tabOptions as $key => $label)
                        <div class="rounded-2xl border px-4 py-4 backdrop-blur {{ $tab === $key ? 'border-amber-400/30 bg-amber-400/10' : 'border-white/10 bg-white/5' }}">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $tab === $key ? 'text-amber-200' : 'text-slate-400' }}">{{ $label }}</p>
                            <p class="mt-2 text-base font-black {{ $tab === $key ? 'text-amber-100' : 'text-white' }}">{{ $tabCounts[$key] ?? 0 }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </header>

        {{-- Modal windows centered on page --}}
        @if ($showAddModal)
            <div class="absolute left-1/2 top-1/2 z-50 w-[min(92vw,42rem)] -translate-x-1/2 -translate-y-1/2">
                <div class="rounded-[1.2rem] border border-slate-200 bg-white p-6 shadow-lg">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-amber-400">Nowe zamówienie</p>
                            <h3 class="mt-2 text-2xl font-black text-slate-950">Dodaj zamówienie</h3>
                        </div>
                        <button type="button" wire:click="closeAddModal" class="rounded-full border px-3 py-2 text-sm">Zamknij</button>
                    </div>

                    <form class="mt-4 space-y-4" wire:submit.prevent="addOrder">
                        <div>
                            <label class="text-sm font-medium">Klient</label>
                            <select wire:model="selectedClient" class="mt-1 block w-full rounded-2xl border bg-white px-3 py-2">
                                @foreach ($clients as $client)
                                    <option value="{{ $client['id'] }}">{{ $client['pelna_nazwa'] }}{{ $client['email'] ? ' · ' . $client['email'] : '' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-medium">Produkty</label>
                            <div class="mt-2 space-y-2">
                                @foreach ($products as $key => $prod)
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" wire:model="selectedProducts" value="{{ $key }}" id="prod-{{ $key }}" class="h-4 w-4" />
                                        <label for="prod-{{ $key }}" class="flex-1">{{ $prod['name'] }} — {{ number_format($prod['price'], 2, ',', ' ') }} zł</label>
                                        <input type="number" min="1" wire:model="productQuantities.{{ $key }}" value="1" class="w-20 rounded-2xl border px-2 py-1" />
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" wire:click="closeAddModal" class="rounded-full border px-4 py-2">Anuluj</button>
                            <button type="submit" class="rounded-full bg-amber-400 px-4 py-2 font-semibold text-white">Dodaj</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if ($showAddShipmentModal)
            <div class="absolute left-1/2 top-1/2 z-50 w-[min(92vw,42rem)] -translate-x-1/2 -translate-y-1/2">
                <div class="rounded-[1.2rem] border border-slate-200 bg-white p-6 shadow-lg">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-cyan-400">Nowa wysyłka</p>
                            <h3 class="mt-2 text-2xl font-black text-slate-950">Dodaj wysyłkę</h3>
                        </div>
                        <button type="button" wire:click="closeAddShipmentModal" class="rounded-full border px-3 py-2 text-sm">Zamknij</button>
                    </div>

                    <form class="mt-4 space-y-4" wire:submit.prevent="saveShipment">
                        <div>
                            <label class="text-sm font-medium">Numer zamówienia</label>
                            <select wire:model="selectedShipmentOrderId" class="mt-1 block w-full rounded-2xl border bg-white px-3 py-2">
                                @foreach ($shipmentOrders as $order)
                                    <option value="{{ $order['id'] }}">{{ $order['numer_zamowienia'] }} · {{ $order['klient']['pelna_nazwa'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                                Firma dostawy
                                <select wire:model="shipmentCarrierId" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none">
                                    @foreach ($carriers as $carrier)
                                        <option value="{{ $carrier['id'] }}">{{ $carrier['firma'] }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                                Status
                                <select wire:model="shipmentStatus" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none">
                                    @foreach ($shipmentStatusOptions as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                                Numer śledzenia
                                <input type="text" wire:model="shipmentTracking" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900" />
                            </label>
                            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                                Data nadania
                                <input type="text" wire:model="shipmentDispatchDate" placeholder="2026-05-03 12:00:00+02" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900" />
                            </label>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" wire:click="closeAddShipmentModal" class="rounded-full border px-4 py-2">Anuluj</button>
                            <button type="submit" class="rounded-full bg-cyan-500 px-4 py-2 font-semibold text-white">Dodaj wysyłkę</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="flex flex-wrap items-center gap-3 rounded-[1.75rem] border border-slate-200 bg-white p-3 shadow-[0_18px_50px_-28px_rgba(15,23,42,0.18)]">
            @foreach ($tabOptions as $key => $label)
                <button
                    type="button"
                    wire:click="setTab('{{ $key }}')"
                    class="rounded-full px-5 py-3 text-sm font-semibold transition {{ $tab === $key ? 'bg-slate-950 text-white shadow-lg' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                    {{ $label }}
                </button>
            @endforeach

                <div class="ml-auto flex flex-wrap items-center gap-3">
                    @if ($tab === 'orders')
                        <button type="button" wire:click="openAddModal" class="rounded-full border border-amber-400 bg-amber-50 px-5 py-3 text-sm font-semibold text-amber-900 transition hover:-translate-y-0.5 hover:bg-amber-100">
                            Dodaj zamówienie
                        </button>
                    @elseif ($tab === 'shipments')
                        <button type="button" wire:click="openAddShipmentModal" class="rounded-full border border-cyan-400 bg-cyan-50 px-5 py-3 text-sm font-semibold text-cyan-900 transition hover:-translate-y-0.5 hover:bg-cyan-100">
                            Dodaj wysyłkę
                        </button>
                    @endif
                </div>
        </div>

        @if ($tab === 'orders')
            @include('livewire.seller-panel.partials.orders-tab')
        @elseif ($tab === 'shipments')
            @include('livewire.seller-panel.partials.shipments-tab')
        @elseif ($tab === 'complaints')
            @include('livewire.seller-panel.partials.complaints-tab')
        @elseif ($tab === 'returns')
            @include('livewire.seller-panel.partials.returns-tab')
        @endif
    </div>
</div>
