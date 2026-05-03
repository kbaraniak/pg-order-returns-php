<section class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
    <aside class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)] sm:p-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Reklamacje</p>
                <h2 class="mt-1 text-2xl font-black text-slate-950">Zgłoszenia klientów</h2>
            </div>
            <span class="rounded-full bg-rose-200 px-3 py-1 text-xs font-black uppercase tracking-[0.2em] text-rose-900">Nowe</span>
        </div>

        <div class="mt-5">
            <label class="grid gap-2 text-sm font-semibold text-slate-700">
                Szukaj
                <input
                    type="text"
                    wire:model.live.debounce.300ms="complaintSearch"
                    placeholder="Numer zamówienia, powód, klient"
                    class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white"
                />
            </label>
        </div>

        <div class="mt-6 space-y-3">
            @forelse ($reklamacje as $complaint)
                <button
                    type="button"
                    wire:click="selectComplaint('{{ $complaint['id'] }}')"
                    class="w-full rounded-3xl border p-4 text-left transition duration-200 {{ $selectedComplaint && $selectedComplaint['id'] === $complaint['id'] ? 'border-slate-950 bg-slate-950 text-white shadow-[0_16px_40px_-22px_rgba(15,23,42,0.95)]' : 'border-slate-200 bg-slate-50 hover:border-slate-300 hover:bg-white' }}"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] {{ $selectedComplaint && $selectedComplaint['id'] === $complaint['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $complaint['nr_zamowienia'] }}</p>
                            <h3 class="mt-1 text-lg font-bold">{{ $complaint['klient'] }}</h3>
                            <p class="mt-1 text-sm {{ $selectedComplaint && $selectedComplaint['id'] === $complaint['id'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $complaint['data_reklamacji'] }}</p>
                        </div>
                        <span class="inline-flex items-center justify-center rounded-full bg-rose-100 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap text-rose-800 ring-1 ring-rose-200">
                            Reklamacja
                        </span>
                    </div>
                    <p class="mt-4 line-clamp-3 text-sm {{ $selectedComplaint && $selectedComplaint['id'] === $complaint['id'] ? 'text-slate-200' : 'text-slate-600' }}">{{ $complaint['powod'] }}</p>
                </button>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center text-sm text-slate-500">
                    Brak reklamacji dla sprzedawcy.
                </div>
            @endforelse
        </div>
    </aside>

    <article class="rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)]">
        <div class="border-b border-slate-200 px-6 py-6 sm:px-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Dodaj reklamację</p>
                    <h2 class="mt-2 text-3xl font-black text-slate-950">Nowe zgłoszenie</h2>
                    <p class="mt-2 text-sm text-slate-500">Reklamacje są przypisywane do numeru zamówienia i sprzedawcy.</p>
                </div>

                <button type="button" wire:click="saveComplaint" class="rounded-full border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-semibold text-rose-900 transition hover:-translate-y-0.5 hover:bg-rose-100">
                    {{ $selectedComplaint ? 'Zapisz zmiany' : 'Stwórz reklamację' }}
                </button>
            </div>
        </div>

        <div class="grid gap-6 px-6 py-6 sm:px-8 xl:grid-cols-[minmax(0,1fr)_360px]">
            <form class="space-y-4" wire:submit.prevent="saveComplaint">
                <label class="grid gap-2 text-sm font-semibold text-slate-700">
                    Zamówienie
                    <select wire:model="complaintOrderId" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white">
                        @foreach ($orders as $order)
                            <option value="{{ $order['id'] }}">{{ $order['numer_zamowienia'] }} · {{ $order['klient']['pelna_nazwa'] }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="grid gap-2 text-sm font-semibold text-slate-700">
                    Powód reklamacji
                    <textarea wire:model="complaintReason" rows="8" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-950 focus:bg-white"></textarea>
                </label>
            </form>

            <div class="space-y-4 rounded-3xl border border-slate-200 bg-slate-50 p-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Wybrana reklamacja</p>
                    @if ($selectedComplaint)
                        <div class="mt-3 space-y-3 text-sm text-slate-700">
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-500">Numer zamówienia</span>
                                <span class="font-semibold">{{ $selectedComplaint['nr_zamowienia'] }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-500">Klient</span>
                                <span class="font-semibold">{{ $selectedComplaint['klient'] }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-500">Data</span>
                                <span class="font-semibold">{{ $selectedComplaint['data_reklamacji'] }}</span>
                            </div>
                            <div class="rounded-2xl bg-white p-4 text-slate-700 ring-1 ring-slate-200">
                                {{ $selectedComplaint['powod'] }}
                            </div>
                            <button type="button" wire:click="deleteReklamacja('{{ $selectedComplaint['id'] }}')" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                                Usuń zgłoszenie
                            </button>
                        </div>
                    @else
                        <p class="mt-3 text-sm leading-6 text-slate-600">Brak wybranej reklamacji.</p>
                    @endif
                </div>

                <p class="text-sm leading-6 text-slate-600">
                    Formularz tworzy nowy rekord w tabeli reklamacje. Po zapisaniu nowa pozycja stanie się aktywna na liście po lewej stronie.
                </p>
            </div>
        </div>
    </article>
</section>
