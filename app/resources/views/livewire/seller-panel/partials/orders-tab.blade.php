<section class="grid gap-6 xl:grid-cols-[420px_minmax(0,1fr)]">
    <aside class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)] sm:p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Lista</p>
                <h2 class="mt-1 text-2xl font-black text-slate-950">Zamówienia sprzedawcy</h2>
            </div>
            <span class="rounded-full bg-amber-200 px-3 py-1 text-xs font-black uppercase tracking-[0.2em] text-amber-900">Sprzedawca</span>
        </div>

        <div class="mt-5 grid gap-3">
            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                Szukaj
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Numer zamówienia, klient"
                    class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white"
                />
            </label>

            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                Status
                <select
                    wire:model.live="statusFilter"
                    class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white"
                >
                    @foreach ($statusOptions as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="mt-6 space-y-3">
            @forelse ($orders as $order)
                <button
                    type="button"
                    wire:click="selectOrder('{{ $order['id'] }}')"
                    class="w-full rounded-3xl border p-4 text-left transition duration-200 {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'border-slate-950 bg-slate-950 text-white shadow-[0_16px_40px_-22px_rgba(15,23,42,0.95)]' : 'border-slate-200 bg-slate-50 hover:border-slate-300 hover:bg-white' }}"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $order['numer_zamowienia'] }}</p>
                            <h3 class="mt-1 text-lg font-bold">{{ $order['klient']['pelna_nazwa'] }}</h3>
                            <p class="mt-1 text-sm {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $order['data_zamowienia'] }}</p>
                        </div>

                        <span class="inline-flex items-center justify-center rounded-full px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap {{ $this->statusBadgeClasses($order['status']) }}">
                            {{ $order['status'] }}
                        </span>
                    </div>
                </button>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center text-sm text-slate-500">
                    Brak zamówień dla sprzedawcy.
                </div>
            @endforelse
            <div class="mt-4">
                {{ $ordersPaginator->links() }}
            </div>
        </div>
    </aside>

    <article class="rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)]">
        @if ($selectedOrder)
            <div class="border-b border-slate-200 px-6 py-6 sm:px-8">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Szczegóły</p>
                        <h2 class="mt-2 text-3xl font-black text-slate-950">{{ $selectedOrder['numer_zamowienia'] }}</h2>
                        <p class="mt-2 text-sm text-slate-500">{{ $selectedOrder['klient']['pelna_nazwa'] }}</p>

                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Status:</span>
                            <span class="inline-flex items-center justify-center rounded-full px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap {{ $this->statusBadgeClasses($selectedOrder['status']) }}">
                                {{ $selectedOrder['status'] }}
                            </span>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <button
                                type="button"
                                wire:click="openStatusModal"
                                class="rounded-full border border-slate-300 bg-slate-100 px-4 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-slate-700 transition hover:bg-slate-200"
                            >
                                Zmień status
                            </button>
                        </div>

                        @if ($showStatusModal)
                            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                                <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-lg">
                                    <div class="flex items-start justify-between gap-4 mb-4">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Zmiana statusu</p>
                                            <h3 class="mt-2 text-xl font-black text-slate-950">{{ $selectedOrder['numer_zamowienia'] }}</h3>
                                        </div>
                                        <button type="button" wire:click="closeStatusModal" class="text-slate-500 hover:text-slate-700">×</button>
                                    </div>

                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nowy status</label>
                                            <select wire:model.defer="selectedStatusForChange" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none focus:border-slate-900 focus:bg-white">
                                                <option value="">-- Wybierz status --</option>
                                                @foreach ($statusOptions as $statusKey => $statusLabel)
                                                    @if ($statusKey !== 'all')
                                                        <option value="{{ $statusKey }}">{{ $statusLabel }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="flex justify-end gap-3 mt-5">
                                            <button type="button" wire:click="closeStatusModal" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                                Anuluj
                                            </button>
                                            <button type="button" wire:click="confirmStatusChange" wire:loading.attr="disabled" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                                <span wire:loading.remove>Zmień</span>
                                                <span wire:loading wire:target="confirmStatusChange">Zmieniam...</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-6">
                <h3 class="text-lg font-bold">Pozycje</h3>
                <div class="mt-4 space-y-3 text-sm text-slate-600">
                    @foreach ($selectedOrder['pozycje'] as $pos)
                        <div class="flex items-center justify-between">
                            <div>{{ $pos['nazwa'] }} x{{ $pos['ilosc'] }}</div>
                            <div class="font-semibold">{{ number_format($pos['cena_brutto'], 2, ',', ' ') }} zł</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="flex min-h-[420px] items-center justify-center px-6 py-10 text-center">
                <div class="max-w-md">
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Brak</p>
                    <h2 class="mt-3 text-3xl font-black text-slate-950">Brak zamówień</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Wybierz zamówienie po lewej stronie, aby zobaczyć szczegóły.</p>
                </div>
            </div>
        @endif
    </article>
</section>
