<section class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
    <aside class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)] sm:p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Wysyłki</p>
                <h2 class="mt-1 text-2xl font-black text-slate-950">Rejestr dostaw</h2>
            </div>
            <span class="rounded-full bg-cyan-200 px-3 py-1 text-xs font-black uppercase tracking-[0.2em] text-cyan-900">Status</span>
        </div>

        <div class="mt-5">
            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                Szukaj
                <input
                    type="text"
                    wire:model.live.debounce.300ms="shipmentSearch"
                    placeholder="Numer zamówienia, klient, tracking"
                    class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white"
                />
            </label>
        </div>

        <div class="mt-6 space-y-3">
            @forelse ($shipments as $shipment)
                <button
                    type="button"
                    wire:click="selectShipment('{{ $shipment['id'] }}')"
                    class="w-full rounded-3xl border p-4 text-left transition duration-200 {{ $selectedShipment && $selectedShipment['id'] === $shipment['id'] ? 'border-slate-950 bg-slate-950 text-white shadow-[0_16px_40px_-22px_rgba(15,23,42,0.95)]' : 'border-slate-200 bg-slate-50 hover:border-slate-300 hover:bg-white' }}"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] {{ $selectedShipment && $selectedShipment['id'] === $shipment['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $shipment['numer_zamowienia'] }}</p>
                            <h3 class="mt-1 text-lg font-bold">{{ $shipment['klient'] }}</h3>
                            <p class="mt-1 text-sm {{ $selectedShipment && $selectedShipment['id'] === $shipment['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $shipment['dostawa_firma'] }} · {{ $shipment['data_zamowienia'] }}</p>
                        </div>
                        <span class="inline-flex items-center justify-center rounded-full px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap {{ $this->statusBadgeClasses($shipment['status']) }}">
                            {{ $shipment['status'] }}
                        </span>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] {{ $selectedShipment && $selectedShipment['id'] === $shipment['id'] ? 'text-slate-400' : 'text-slate-500' }}">Tracking</p>
                            <p class="mt-1 font-semibold">{{ $shipment['numer_sledzenia'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.18em] {{ $selectedShipment && $selectedShipment['id'] === $shipment['id'] ? 'text-slate-400' : 'text-slate-500' }}">Dostawa</p>
                            <p class="mt-1 font-semibold">{{ $shipment['dostawa_firma'] }}</p>
                        </div>
                    </div>
                </button>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center text-sm text-slate-500">
                    Brak wysyłek dla sprzedawcy.
                </div>
            @endforelse
        </div>
    </aside>

    <article class="rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)]">
        <div class="border-b border-slate-200 px-6 py-6 sm:px-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Edycja wysyłki</p>
                    <h2 class="mt-2 text-3xl font-black text-slate-950">{{ $selectedShipment['numer_zamowienia'] ?? 'Wybierz zamówienie' }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ $selectedShipment['klient'] ?? 'Brak danych' }}</p>
                </div>

                <button type="button" wire:click="saveShipment" class="rounded-full border border-cyan-200 bg-cyan-50 px-5 py-3 text-sm font-semibold text-cyan-900 transition hover:-translate-y-0.5 hover:bg-cyan-100">
                    {{ $selectedShipment ? 'Zapisz zmiany' : 'Stwórz wysyłkę' }}
                </button>
            </div>
        </div>

        <div class="grid gap-6 px-6 py-6 sm:px-8 xl:grid-cols-[minmax(0,1fr)_380px]">
            <form class="space-y-4" wire:submit.prevent="saveShipment">
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="grid gap-2 text-sm font-semibold text-slate-700">
                        Firma dostawy
                        <select wire:model="shipmentCarrierId" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white">
                            @foreach ($carriers as $carrier)
                                <option value="{{ $carrier['id'] }}">{{ $carrier['firma'] }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="grid gap-2 text-sm font-semibold text-slate-700">
                        Status
                        <select wire:model="shipmentStatus" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white">
                            @foreach ($shipmentStatusOptions as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="grid gap-2 text-sm font-semibold text-slate-700">
                        Numer śledzenia
                        <input type="text" wire:model="shipmentTracking" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white" />
                    </label>
                    <label class="grid gap-2 text-sm font-semibold text-slate-700">
                        Data nadania
                        <input type="text" wire:model="shipmentDispatchDate" placeholder="2026-05-03 12:00:00+02" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white" />
                    </label>
                </div>

                <label class="grid gap-2 text-sm font-semibold text-slate-700">
                    Data doręczenia
                    <input type="text" wire:model="shipmentDeliveryDate" placeholder="2026-05-05 12:00:00+02" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white" />
                </label>
            </form>

            <div class="space-y-4 rounded-3xl border border-slate-200 bg-slate-50 p-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Stan bieżący</p>
                    <div class="mt-3 space-y-3 text-sm text-slate-700">
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Status</span>
                            <span class="font-semibold">{{ $selectedShipment['status'] ?? 'przygotowanie' }}</span>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Tracking</span>
                            <span class="font-semibold">{{ $selectedShipment['numer_sledzenia'] ?? '-' }}</span>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Dostawa</span>
                            <span class="font-semibold">{{ $selectedShipment['dostawa_firma'] ?? '-' }}</span>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Nadanie</span>
                            <span class="font-semibold">{{ $selectedShipment['data_nadania'] ?? '-' }}</span>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Doręczenie</span>
                            <span class="font-semibold">{{ $selectedShipment['data_doreczenia'] ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <p class="text-sm leading-6 text-slate-600">
                    Formularz zapisuje dane do tabeli wysyłek dla wybranego zamówienia. Przy pustym numerze śledzenia rekord zostanie zapisany bez tracking code.
                </p>
            </div>
        </div>
    </article>
</section>
