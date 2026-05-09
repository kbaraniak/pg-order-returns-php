<div class="orders-panel min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(248,250,252,0.95),_rgba(226,232,240,0.88)_40%,_rgba(15,23,42,0.08))] px-4 py-6 text-slate-950 sm:px-6 lg:px-8">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
        <header class="overflow-hidden rounded-[2rem] border border-white/60 bg-slate-950 text-white shadow-[0_28px_80px_-32px_rgba(15,23,42,0.85)]">
            <div class="flex flex-col gap-6 px-6 py-6 sm:px-8 lg:flex-row lg:items-end lg:justify-between lg:px-10 lg:py-8">
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-slate-800 border border-slate-700 text-white shadow-sm hover:bg-slate-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                </div>
                <div class="max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.32em] text-sky-300">Panel zamówień</p>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-5xl">Zamówienia, płatności i wysyłki w jednym miejscu</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300 sm:text-base">
                        Panel pokazuje listę zamówień, szczególy, płatności, wysyłki czy reklamacje lub zwroty.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-3 lg:min-w-[420px] lg:grid-cols-1 xl:min-w-[560px] xl:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-4 backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Razem</p>
                        <p class="mt-2 text-base font-black">{{ $summary['total'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-amber-400/20 bg-amber-400/10 px-4 py-4 backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-200">Oczekuje płatność</p>
                        <p class="mt-2 text-base font-black text-amber-100">{{ $summary['awaitingPayment'] }}</p>
                    </div>
                    <div class="rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-4 backdrop-blur">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">W toku / wysłane</p>
                        <p class="mt-2 text-base font-black text-emerald-100">{{ $summary['inProgress'] + $summary['shipped'] }}</p>
                    </div>
                </div>
            </div>
        </header>

        @if ($actionNotice)
            <div class="rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-900 shadow-sm">
                {{ $actionNotice }}
            </div>
        @endif

        <section class="grid gap-6 xl:grid-cols-[420px_minmax(0,1fr)]">
            <aside class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_70px_-35px_rgba(15,23,42,0.35)] sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Filtry</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-950">Lista zamówień</h2>
                    </div>
                    <span class="rounded-full bg-slate-950 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-white">
                        {{ count($orders) }} pozycji
                    </span>
                </div>

                <div class="mt-5 grid gap-3">
                    <label class="grid gap-2 text-sm font-semibold text-slate-700">
                        Szukaj
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Numer zamówienia, klient, sprzedawca"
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

                <div class="mt-6 flex items-center justify-between border-b border-slate-200 pb-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">Wybór</p>
                        <p class="text-sm text-slate-500">Kliknij pozycję, aby zobaczyć szczegóły</p>
                    </div>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($orders as $order)
                        <button
                            type="button"
                            wire:click="selectOrder('{{ $order['id'] }}')"
                            class="group w-full rounded-3xl border p-4 text-left transition duration-200 {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'border-slate-950 bg-slate-950 text-white shadow-[0_16px_40px_-22px_rgba(15,23,42,0.95)]' : 'border-slate-200 bg-slate-50 hover:border-slate-300 hover:bg-white' }}"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'text-slate-300' : 'text-slate-500' }}">
                                        {{ $order['numer_zamowienia'] }}
                                    </p>
                                    <h3 class="mt-1 text-lg font-bold">{{ $order['klient']['pelna_nazwa'] }}</h3>
                                    <p class="mt-1 text-sm {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'text-slate-300' : 'text-slate-500' }}">
                                        {{ $order['sprzedawca']['pelna_nazwa'] }} · {{ $order['data_zamowienia'] }}
                                    </p>
                                </div>

                                <span class="inline-flex items-center justify-center rounded-full px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap {{ $this->statusBadgeClasses($order['status']) }}">
                                    {{ $order['status'] }}
                                </span>
                            </div>

                            <div class="mt-4 grid grid-cols-3 gap-3 text-sm">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.18em] {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'text-slate-400' : 'text-slate-500' }}">Płatność</p>
                                    <p class="mt-1 font-semibold">{{ $order['platnosc']['status'] }}</p>
                                </div>
                                <div>
                                    <p class="text-xs uppercase tracking-[0.18em] {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'text-slate-400' : 'text-slate-500' }}">Wysyłka</p>
                                    <p class="mt-1 font-semibold">{{ $order['wysylka']['status'] }}</p>
                                </div>
                                <div>
                                    <p class="text-xs uppercase tracking-[0.18em] {{ $selectedOrder && $selectedOrder['id'] === $order['id'] ? 'text-slate-400' : 'text-slate-500' }}">Brutto</p>
                                    <p class="mt-1 font-semibold">{{ number_format($order['wartosci']['brutto'], 2, ',', ' ') }} zł</p>
                                </div>
                            </div>
                        </button>
                    @empty
                        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center text-sm text-slate-500">
                            Brak zamówień dla podanych filtrów.
                        </div>
                    @endforelse
                </div>
            </aside>

            <article class="rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_70px_-35px_rgba(15,23,42,0.35)]">
                @if ($selectedOrder)
                    <div class="border-b border-slate-200 px-6 py-6 sm:px-8">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Szczegóły zamówienia</p>
                                <h2 class="mt-2 text-3xl font-black text-slate-950">{{ $selectedOrder['numer_zamowienia'] }}</h2>
                                <p class="mt-2 text-sm text-slate-500">{{ $selectedOrder['klient']['pelna_nazwa'] }} · {{ $selectedOrder['sprzedawca']['pelna_nazwa'] }}</p>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <button type="button" wire:click="stageAction('complaint')" class="rounded-full border border-slate-950 bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-800">
                                    Dodaj reklamację
                                </button>
                                <button type="button" wire:click="stageAction('return')" class="rounded-full border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-900 transition hover:-translate-y-0.5 hover:bg-slate-50">
                                    Zgłoś zwrot
                                </button>
                                <!-- <button type="button" wire:click="stageAction('invoice')" class="rounded-full border border-sky-200 bg-sky-50 px-5 py-3 text-sm font-semibold text-sky-900 transition hover:-translate-y-0.5 hover:bg-sky-100">
                                    Faktura
                                </button> -->
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-6 px-6 py-6 sm:px-8 xl:grid-cols-[minmax(0,1.15fr)_360px]">
                        <section class="space-y-6">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="rounded-3xl bg-emerald-50 p-5 text-emerald-950 ring-1 ring-emerald-200">
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">Płatność</p>
                                    <div class="mt-3 flex">
                                        <span class="inline-flex w-full items-center justify-center rounded-full bg-emerald-100 px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap text-emerald-800 ring-1 ring-emerald-200">
                                            {{ $selectedOrder['platnosc']['status'] }}
                                        </span>
                                    </div>
                                </div>
                                <div class="rounded-3xl bg-amber-50 p-5 text-amber-950 ring-1 ring-amber-200">
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700">Wysyłka</p>
                                    <div class="mt-3 flex">
                                        <span class="inline-flex w-full items-center justify-center rounded-full bg-amber-100 px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap text-amber-800 ring-1 ring-amber-200">
                                            {{ $selectedOrder['wysylka']['status'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <div class="flex items-center justify-between gap-4">
                                    <h3 class="text-lg font-bold text-slate-950">Pozycje zamówienia</h3>
                                    <p class="text-sm text-slate-500">{{ count($selectedOrder['pozycje']) }} pozycji</p>
                                </div>

                                <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white">
                                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                                        <thead class="bg-slate-50 text-left text-xs uppercase tracking-[0.16em] text-slate-500">
                                            <tr>
                                                <th class="px-4 py-3">Produkt</th>
                                                <th class="px-4 py-3">Ilość</th>
                                                <th class="px-4 py-3">Cena</th>
                                                <th class="px-4 py-3">VAT</th>
                                                <th class="px-4 py-3 text-right">Brutto</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach ($selectedOrder['pozycje'] as $position)
                                                <tr>
                                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $position['nazwa'] }}</td>
                                                    <td class="px-4 py-3 text-slate-600">{{ $position['ilosc'] }}</td>
                                                    <td class="px-4 py-3 text-slate-600">{{ number_format($position['cena_jednostkowa'], 2, ',', ' ') }} zł</td>
                                                    <td class="px-4 py-3 text-slate-600">{{ $position['vat'] }}</td>
                                                    <td class="px-4 py-3 text-right font-semibold text-slate-900">{{ number_format($position['cena_brutto'], 2, ',', ' ') }} zł</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="flex flex-col gap-6">
                                <div class="rounded-3xl border border-slate-200 p-5">
                                    <h3 class="text-lg font-bold text-slate-950">Historia statusów</h3>
                                    <div class="mt-4 space-y-3">
                                        @foreach ($selectedOrder['historia_statusow'] as $step)
                                            <div class="rounded-2xl bg-slate-50 px-4 py-4">
                                                <div class="flex w-full flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">
                                                    <span class="inline-flex w-fit max-w-full items-center justify-center rounded-full px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap {{ $this->statusBadgeClasses($step['status']) }}">{{ $step['status'] }}</span>
                                                    <span class="break-words text-sm leading-6 text-slate-500 sm:text-right">{{ $step['data'] }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="rounded-3xl border border-slate-200 p-5">
                                    <h3 class="text-lg font-bold text-slate-950">Dane kontaktowe</h3>
                                    <div class="mt-4 space-y-5 text-sm text-slate-600">
                                        <div class="space-y-1">
                                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Klient</p>
                                            <p class="break-words font-medium leading-6 text-slate-900">{{ $selectedOrder['klient']['pelna_nazwa'] }}</p>
                                            <p class="break-words leading-6">{{ $selectedOrder['klient']['email'] ?? '—' }}</p>
                                            <p class="break-words leading-6">{{ $selectedOrder['klient']['telefon'] ?? '—' }}</p>
                                        </div>
                                        <div class="space-y-1">
                                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Sprzedawca</p>
                                            <p class="break-words font-medium leading-6 text-slate-900">{{ $selectedOrder['sprzedawca']['pelna_nazwa'] }}</p>
                                            <p class="break-words leading-6">{{ $selectedOrder['sprzedawca']['email'] ?? '—' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <aside class="space-y-6">
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="text-lg font-bold text-slate-950">Płatność</h3>
                                <div class="mt-4 space-y-3 text-sm text-slate-600">
                                    <div class="flex items-center justify-between gap-4">
                                        <span>Metoda</span>
                                        <span class="font-semibold text-slate-950">{{ $selectedOrder['platnosc']['metoda'] }}</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <span>Kwota</span>
                                        <span class="font-semibold text-slate-950">{{ number_format($selectedOrder['platnosc']['kwota'], 2, ',', ' ') }} zł</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <span>Status</span>
                                        <span class="font-semibold text-slate-950">{{ $selectedOrder['platnosc']['status'] }}</span>
                                    </div>
                                    <div class="rounded-2xl bg-white px-4 py-3 ring-1 ring-slate-200">
                                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Numer transakcji</p>
                                        <p class="mt-1 font-medium text-slate-950">{{ $selectedOrder['platnosc']['numer_transakcji'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="text-lg font-bold text-slate-950">Wysyłka</h3>
                                <div class="mt-4 space-y-3 text-sm text-slate-600">
                                    <div class="flex items-center justify-between gap-4">
                                        <span>Firma</span>
                                        <span class="font-semibold text-slate-950">{{ $selectedOrder['wysylka']['firma'] }}</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <span>Status</span>
                                        <span class="font-semibold text-slate-950">{{ $selectedOrder['wysylka']['status'] }}</span>
                                    </div>
                                    <div class="rounded-2xl bg-white px-4 py-3 ring-1 ring-slate-200">
                                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Śledzenie</p>
                                        <p class="mt-1 font-medium text-slate-950">{{ $selectedOrder['wysylka']['numer_sledzenia'] }}</p>
                                    </div>
                                    <div class="rounded-2xl bg-white px-4 py-3 ring-1 ring-slate-200">
                                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Nadanie</p>
                                        <p class="mt-1 font-medium text-slate-950">{{ $selectedOrder['wysylka']['data_nadania'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-3xl border border-slate-200 bg-slate-950 p-5 text-white">
                                <h3 class="text-lg font-bold">Podsumowanie</h3>
                                <div class="mt-4 space-y-3 text-sm text-slate-300">
                                    <div class="flex items-center justify-between gap-4">
                                        <span>Netto</span>
                                        <span class="font-semibold text-white">{{ number_format($selectedOrder['wartosci']['netto'], 2, ',', ' ') }} zł</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <span>VAT</span>
                                        <span class="font-semibold text-white">{{ number_format($selectedOrder['wartosci']['vat'], 2, ',', ' ') }} zł</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4 border-t border-white/10 pt-3 text-base">
                                        <span>Brutto</span>
                                        <span class="font-black text-white">{{ number_format($selectedOrder['wartosci']['brutto'], 2, ',', ' ') }} zł</span>
                                    </div>
                                </div>

                                <div class="mt-5 rounded-2xl bg-white/5 px-4 py-3 text-sm text-slate-200">
                                    {{ $selectedOrder['uwagi'] }}
                                </div>
                            </div>
                        </aside>
                    </div>
                @else
                    <div class="flex min-h-[520px] items-center justify-center px-6 py-10 text-center">
                        <div class="max-w-md">
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Brak wyniku</p>
                            <h2 class="mt-3 text-3xl font-black text-slate-950">Nie znaleziono zamówień</h2>
                            <p class="mt-3 text-sm leading-6 text-slate-500">
                                Zmień filtr lub wyczyść wyszukiwanie, aby zobaczyć dostępne pozycje w panelu.
                            </p>
                        </div>
                    </div>
                @endif
            </article>
        </section>

        @if ($showInvoiceModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6">
                <button
                    type="button"
                    class="absolute inset-0 bg-slate-950/70 backdrop-blur-[2px]"
                    wire:click="closeInvoiceModal"
                    aria-label="Zamknij okno faktury"
                ></button>

                <div class="relative z-10 w-full max-w-xl rounded-[2rem] border border-white/70 bg-white p-6 shadow-[0_28px_90px_-30px_rgba(15,23,42,0.6)] sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-sky-600">Generowanie faktury</p>
                            <h3 class="mt-2 text-2xl font-black text-slate-950">Potwierdź utworzenie faktury</h3>
                        </div>
                        <button type="button" wire:click="closeInvoiceModal" class="rounded-full border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Zamknij
                        </button>
                    </div>

                    <div class="mt-5 rounded-3xl bg-slate-50 p-5 text-sm leading-6 text-slate-700">
                        Faktura zostanie wygenerowana na podstawie aktualnych danych zamówienia, pozycji, VAT oraz danych sprzedawcy i klienta. W tej fazie to jeszcze potwierdzenie UI, bez zapisu do bazy.
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <button type="button" wire:click="closeInvoiceModal" class="rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-50">
                            Anuluj
                        </button>
                        <button type="button" wire:click="confirmInvoiceGeneration" class="rounded-full border border-slate-950 bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Generuj fakturę
                        </button>
                    </div>
                </div>
            </div>
        @endif
        @if ($showComplaintModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6">
                <button
                    type="button"
                    class="absolute inset-0 bg-slate-950/70 backdrop-blur-[2px]"
                    wire:click="closeComplaintModal"
                    aria-label="Zamknij okno reklamacji"
                ></button>

                <div class="relative z-10 w-full max-w-xl rounded-[2rem] border border-white/70 bg-white p-6 shadow-[0_28px_90px_-30px_rgba(15,23,42,0.6)] sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-rose-600">Nowa reklamacja</p>
                            <h3 class="mt-2 text-2xl font-black text-slate-950">Stwórz reklamację</h3>
                        </div>
                        <button type="button" wire:click="closeComplaintModal" class="rounded-full border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Zamknij
                        </button>
                    </div>

                    <form class="mt-5 space-y-4" wire:submit.prevent="saveComplaint">
                        <div>
                            <label class="text-sm font-medium">Zamówienie</label>
                            <div class="mt-1 rounded-2xl border bg-slate-50 px-4 py-3 text-sm text-slate-900">{{ $selectedOrder['numer_zamowienia'] ?? '-' }}</div>
                        </div>

                        <div>
                            <label class="text-sm font-medium">Powód reklamacji</label>
                            <textarea wire:model="complaintReason" rows="6" class="mt-1 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900"></textarea>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" wire:click="closeComplaintModal" class="rounded-full border px-4 py-2">Anuluj</button>
                            <button type="submit" class="rounded-full bg-rose-600 px-4 py-2 font-semibold text-white">Stwórz reklamację</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if ($showReturnModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6">
                <button
                    type="button"
                    class="absolute inset-0 bg-slate-950/70 backdrop-blur-[2px]"
                    wire:click="closeReturnModal"
                    aria-label="Zamknij okno zwrotu"
                ></button>

                <div class="relative z-10 w-full max-w-xl rounded-[2rem] border border-white/70 bg-white p-6 shadow-[0_28px_90px_-30px_rgba(15,23,42,0.6)] sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-emerald-600">Nowy zwrot</p>
                            <h3 class="mt-2 text-2xl font-black text-slate-950">Zgłoś zwrot</h3>
                        </div>
                        <button type="button" wire:click="closeReturnModal" class="rounded-full border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Zamknij
                        </button>
                    </div>

                    <form class="mt-5 space-y-4" wire:submit.prevent="saveReturn">
                        <div>
                            <label class="text-sm font-medium">Zamówienie</label>
                            <div class="mt-1 rounded-2xl border bg-slate-50 px-4 py-3 text-sm text-slate-900">{{ $selectedOrder['numer_zamowienia'] ?? '-' }}</div>
                        </div>

                        <div>
                            <label class="text-sm font-medium">Powód zwrotu</label>
                            <textarea wire:model="returnReason" rows="6" class="mt-1 block w-full rounded-2xl border bg-white px-4 py-3 text-sm text-slate-900"></textarea>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" wire:click="closeReturnModal" class="rounded-full border px-4 py-2">Anuluj</button>
                            <button type="submit" class="rounded-full bg-emerald-600 px-4 py-2 font-semibold text-white">Zgłoś zwrot</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>