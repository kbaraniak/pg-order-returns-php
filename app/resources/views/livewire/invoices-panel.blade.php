<div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.95),_rgba(241,245,249,0.9)_42%)] px-4 py-6 text-slate-900 sm:px-6 lg:px-8">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6">
        <header class="overflow-hidden rounded-[2rem] border border-white/60 bg-white text-slate-950 shadow-[0_20px_60px_-20px_rgba(15,23,42,0.1)]">
            <div class="flex flex-col gap-6 px-6 py-6 sm:px-8 lg:flex-row lg:items-end lg:justify-between lg:px-10 lg:py-8">
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-700 shadow-sm hover:bg-slate-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                </div>

                <div class="max-w-3xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.32em] text-sky-500">Faktury</p>
                    <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-5xl">Zarządzanie wystawionymi fakturami</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">
                        Ten moduł pozwala drukować i usuwać wystawione faktury.
                    </p>
                </div>
            </div>
        </header>

        @if ($actionNotice)
            <div class="rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-900 shadow-sm">
                {{ $actionNotice }}
            </div>
        @endif

        <section class="grid gap-6 xl:grid-cols-[380px_minmax(0,1fr)]">
            <aside class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)] sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Faktury</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-950">Lista dokumentów</h2>
                    </div>
                    <span class="rounded-full bg-slate-950 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-white">{{ count($invoices) }} pozycji</span>
                </div>

                <div class="mt-5 grid gap-3">
                    <input wire:model.live.debounce.300ms="invoiceSearch" placeholder="Szukaj (nr faktury lub nr zamówienia)" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm" />
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input type="date" wire:model.live.debounce.300ms="invoiceDateFrom" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm" />
                        <input type="date" wire:model.live.debounce.300ms="invoiceDateTo" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm" />
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <input type="number" step="0.01" wire:model.live.debounce.300ms="invoiceMinAmount" placeholder="Min brutto" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm w-full" />
                        <input type="number" step="0.01" wire:model.live.debounce.300ms="invoiceMaxAmount" placeholder="Max brutto" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm w-full" />
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    @forelse ($invoices as $invoice)
                        <button
                            type="button"
                            wire:key="invoice-{{ $invoice->id }}"
                            wire:click="selectInvoice('{{ $invoice->id }}')"
                            class="w-full rounded-3xl border p-4 text-left transition duration-200 {{ $selectedInvoice && $selectedInvoice->id === $invoice->id ? 'border-slate-950 bg-slate-950 text-white shadow-[0_16px_40px_-22px_rgba(15,23,42,0.95)]' : 'border-slate-200 bg-slate-50 hover:border-slate-300 hover:bg-white' }}"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] {{ $selectedInvoice && $selectedInvoice->id === $invoice->id ? 'text-slate-300' : 'text-slate-500' }}">{{ $invoice->nr_faktury }}</p>
                                    <h3 class="mt-1 text-lg font-bold">{{ $invoice->numer_zamowienia ?? '-' }}</h3>
                                    <p class="mt-1 text-sm {{ $selectedInvoice && $selectedInvoice->id === $invoice->id ? 'text-slate-300' : 'text-slate-500' }}">{{ $invoice->data_wystawienia }}</p>
                                </div>
                                <span class="inline-flex items-center justify-center rounded-full px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] leading-none whitespace-nowrap bg-sky-100 text-sky-800 ring-1 ring-sky-200">
                                    Faktura
                                </span>
                            </div>
                            <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.18em] {{ $selectedInvoice && $selectedInvoice->id === $invoice->id ? 'text-slate-400' : 'text-slate-500' }}">Netto</p>
                                    <p class="mt-1 font-semibold">{{ number_format((float) $invoice->cena_netto, 2, ',', ' ') }} zł</p>
                                </div>
                                <div>
                                    <p class="text-xs uppercase tracking-[0.18em] {{ $selectedInvoice && $selectedInvoice->id === $invoice->id ? 'text-slate-400' : 'text-slate-500' }}">Brutto</p>
                                    <p class="mt-1 font-semibold">{{ number_format((float) $invoice->cena_brutto, 2, ',', ' ') }} zł</p>
                                </div>
                            </div>
                        </button>
                    @empty
                        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-5 py-8 text-center text-sm text-slate-500">
                            Brak faktur do wyświetlenia.
                        </div>
                    @endforelse
                </div>
            </aside>

            <article class="rounded-[2rem] border border-slate-200 bg-white shadow-[0_24px_70px_-35px_rgba(15,23,42,0.12)]">
                @if ($selectedInvoiceDetail)
                    <div class="border-b border-slate-200 px-6 py-6 sm:px-8">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Szczegóły faktury</p>
                                <h2 class="mt-2 text-3xl font-black text-slate-950">{{ $selectedInvoiceDetail['invoice']->nr_faktury }}</h2>
                                <p class="mt-2 text-sm text-slate-500">{{ $selectedInvoiceDetail['order']['numer_zamowienia'] }} · {{ $selectedInvoiceDetail['order']['klient']['pelna_nazwa'] }} · {{ $selectedInvoiceDetail['order']['sprzedawca']['pelna_nazwa'] }}</p>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('invoices.download', $selectedInvoiceDetail['invoice']->id) }}" class="rounded-full border border-sky-200 bg-sky-50 px-5 py-3 text-sm font-semibold text-sky-900 transition hover:-translate-y-0.5 hover:bg-sky-100">
                                    Drukuj
                                </a>
                                <button type="button" wire:click="deleteInvoice('{{ $selectedInvoiceDetail['invoice']->id }}')" class="rounded-full border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-semibold text-rose-900 transition hover:-translate-y-0.5 hover:bg-rose-100">
                                    Usuń
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-6 px-6 py-6 sm:px-8 xl:grid-cols-[minmax(0,1fr)_380px]">
                        <section class="space-y-6">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="rounded-3xl bg-emerald-50 p-5 text-emerald-950 ring-1 ring-emerald-200">
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-700">Netto</p>
                                    <p class="mt-3 text-2xl font-black">{{ number_format((float) $selectedInvoiceDetail['invoice']->cena_netto, 2, ',', ' ') }} zł</p>
                                </div>
                                <div class="rounded-3xl bg-sky-50 p-5 text-sky-950 ring-1 ring-sky-200">
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sky-700">Brutto</p>
                                    <p class="mt-3 text-2xl font-black">{{ number_format((float) $selectedInvoiceDetail['invoice']->cena_brutto, 2, ',', ' ') }} zł</p>
                                </div>
                            </div>

                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <div class="flex items-center justify-between gap-4">
                                    <h3 class="text-lg font-bold text-slate-950">Pozycje faktury</h3>
                                    <p class="text-sm text-slate-500">{{ count($selectedInvoiceDetail['pozycje']) }} pozycji</p>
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
                                            @foreach ($selectedInvoiceDetail['pozycje'] as $position)
                                                <tr>
                                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $position['nazwa'] }}</td>
                                                    <td class="px-4 py-3 text-slate-600">{{ $position['ilosc'] }}</td>
                                                    <td class="px-4 py-3 text-slate-600">{{ number_format($position['cena_jednostkowa'], 2, ',', ' ') }} zł</td>
                                                    <td class="px-4 py-3 text-slate-600">{{ $position['vat'] ?? '-' }}</td>
                                                    <td class="px-4 py-3 text-right font-semibold text-slate-900">{{ number_format($position['cena_brutto'], 2, ',', ' ') }} zł</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="rounded-3xl border border-slate-200 p-5">
                                <h3 class="text-lg font-bold text-slate-950">Powiązane zamówienie</h3>
                                <div class="mt-4 space-y-3 text-sm text-slate-600">
                                    <div class="flex items-start justify-between gap-4">
                                        <span>Klient</span>
                                        <span class="font-semibold text-slate-950">{{ $selectedInvoiceDetail['order']['klient']['pelna_nazwa'] }}</span>
                                    </div>
                                    <div class="flex items-start justify-between gap-4">
                                        <span>Sprzedawca</span>
                                        <span class="font-semibold text-slate-950">{{ $selectedInvoiceDetail['order']['sprzedawca']['pelna_nazwa'] }}</span>
                                    </div>
                                    <div class="flex items-start justify-between gap-4">
                                        <span>Data zamówienia</span>
                                        <span class="font-semibold text-slate-950">{{ $selectedInvoiceDetail['order']['data_zamowienia'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <aside class="space-y-6">
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="text-lg font-bold text-slate-950">Kontakt</h3>
                                <div class="mt-4 space-y-5 text-sm text-slate-600">
                                    <div class="space-y-1">
                                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Klient</p>
                                        <p class="break-words font-medium leading-6 text-slate-900">{{ $selectedInvoiceDetail['order']['klient']['pelna_nazwa'] }}</p>
                                        <p class="break-words leading-6">{{ $selectedInvoiceDetail['order']['klient']['email'] ?? '—' }}</p>
                                        <p class="break-words leading-6">{{ $selectedInvoiceDetail['order']['klient']['telefon'] ?? '—' }}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Sprzedawca</p>
                                        <p class="break-words font-medium leading-6 text-slate-900">{{ $selectedInvoiceDetail['order']['sprzedawca']['pelna_nazwa'] }}</p>
                                        <p class="break-words leading-6">{{ $selectedInvoiceDetail['order']['sprzedawca']['email'] ?? '—' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                                <h3 class="text-lg font-bold text-slate-950">Uwagi</h3>
                                <p class="mt-4 text-sm leading-6 text-slate-600">{{ $selectedInvoiceDetail['order']['uwagi'] ?: 'Brak uwag do zamówienia.' }}</p>
                            </div>
                        </aside>
                    </div>
                @else
                    <div class="flex min-h-[520px] items-center justify-center px-6 py-10 text-center">
                        <div class="max-w-md">
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">Brak wyniku</p>
                            <h2 class="mt-3 text-3xl font-black text-slate-950">Nie znaleziono faktur</h2>
                            <p class="mt-3 text-sm leading-6 text-slate-500">
                                Zmień filtr lub wyczyść wyszukiwanie, aby zobaczyć dostępne faktury.
                            </p>
                        </div>
                    </div>
                @endif
            </article>
        </section>
</div>
</div>
