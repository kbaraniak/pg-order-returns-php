<section class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
    <aside class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)] sm:p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Zwroty</p>
                <h2 class="mt-1 text-2xl font-black text-slate-950">Obsługa zwrotów</h2>
            </div>
            <span class="rounded-full bg-emerald-200 px-3 py-1 text-xs font-black uppercase tracking-[0.2em] text-emerald-900">Aktywne</span>
        </div>

        <div class="mt-5">
            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                Szukaj
                <input
                    type="text"
                    wire:model.live.debounce.300ms="returnSearch"
                    placeholder="Numer zamówienia, powód, klient"
                    class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white"
                />
            </label>
        </div>

        <div class="mt-6 space-y-3">
            @forelse ($zwroty as $returnItem)
                <button
                    type="button"
                    wire:click="selectReturn('{{ $returnItem['id'] }}')"
                    class="w-full rounded-3xl border p-4 text-left transition duration-200 {{ $selectedReturn && $selectedReturn['id'] === $returnItem['id'] ? 'border-slate-950 bg-slate-950 text-white shadow-[0_16px_40px_-22px_rgba(15,23,42,0.95)]' : 'border-slate-200 bg-slate-50 hover:border-slate-300 hover:bg-white' }}"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] {{ $selectedReturn && $selectedReturn['id'] === $returnItem['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $returnItem['nr_zamowienia'] }}</p>
                            <h3 class="mt-1 text-lg font-bold">{{ $returnItem['klient'] }}</h3>
                            <p class="mt-1 text-sm {{ $selectedReturn && $selectedReturn['id'] === $returnItem['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $returnItem['data_reklamacji'] }}</p>
                        </div>
                        <span class="inline-flex items-center justify-center rounded-full bg-emerald-100 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap text-emerald-800 ring-1 ring-emerald-200">
                            Zwrot
                        </span>
                    </div>
                    <p class="mt-4 line-clamp-3 text-sm {{ $selectedReturn && $selectedReturn['id'] === $returnItem['id'] ? 'text-slate-200' : 'text-slate-600' }}">{{ $returnItem['powod'] }}</p>
                </button>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center text-sm text-slate-500">
                    Brak zwrotów dla sprzedawcy.
                </div>
            @endforelse
        </div>
    </aside>

    <article class="rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)]">
        <div class="border-b border-slate-200 px-6 py-6 sm:px-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Dodaj zwrot</p>
                    <h2 class="mt-2 text-3xl font-black text-slate-950">Nowy zwrot</h2>
                    <p class="mt-2 text-sm text-slate-500">Zwroty są przypisywane do numeru zamówienia i sprzedawcy.</p>
                </div>

                <button type="button" wire:click="saveReturn" class="rounded-full border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-900 transition hover:-translate-y-0.5 hover:bg-emerald-100">
                    {{ $selectedReturn ? 'Zapisz zmiany' : 'Stwórz zwrot' }}
                </button>
            </div>
        </div>

        <div class="grid gap-6 px-6 py-6 sm:px-8 xl:grid-cols-[minmax(0,1fr)_360px]">
            <form class="space-y-4" wire:submit.prevent="saveReturn">
                <label class="grid gap-2 text-sm font-semibold text-slate-700">
                    Zamówienie
                    <select wire:model="returnOrderId" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white">
                        @foreach ($orders as $order)
                            <option value="{{ $order['id'] }}">{{ $order['numer_zamowienia'] }} · {{ $order['klient']['pelna_nazwa'] }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700">
                    Powód zwrotu
                    <textarea wire:model="returnReason" rows="8" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white"></textarea>
                </label>
            </form>

            <div class="space-y-4 rounded-3xl border border-slate-200 bg-slate-50 p-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Wybrany zwrot</p>
                    @if ($selectedReturn)
                        <div class="mt-3 space-y-3 text-sm text-slate-700">
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-500">Numer zamówienia</span>
                                <span class="font-semibold">{{ $selectedReturn['nr_zamowienia'] }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-500">Klient</span>
                                <span class="font-semibold">{{ $selectedReturn['klient'] }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-500">Data</span>
                                <span class="font-semibold">{{ $selectedReturn['data_reklamacji'] }}</span>
                            </div>
                            <div class="rounded-2xl bg-white p-4 text-slate-700 ring-1 ring-slate-200">
                                {{ $selectedReturn['powod'] }}
                            </div>
                            <button type="button" wire:click="deleteZwrot('{{ $selectedReturn['id'] }}')" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                                Usuń zwrot
                            </button>
                        </div>
                    @else
                        <p class="mt-3 text-sm leading-6 text-slate-600">Brak wybranego zwrotu.</p>
                    @endif
                </div>

                <p class="text-sm leading-6 text-slate-600">
                    Formularz tworzy nowy rekord w tabeli zwroty. Po zapisaniu nowa pozycja stanie się aktywna na liście po lewej stronie.
                </p>
            </div>
        </div>
    </article>
</section>
