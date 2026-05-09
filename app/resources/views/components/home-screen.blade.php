@blaze
<div class="min-h-screen bg-slate-100 text-slate-900">
    <div class="mx-auto flex min-h-screen w-full max-w-7xl flex-col px-4 py-6 sm:px-6 lg:px-8">
        <header class="mb-6 flex flex-col gap-4 rounded-3xl bg-slate-900 px-5 py-4 text-white shadow-lg sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-md">
                    <span class="text-xl font-black">R</span>
                </div>
                <div>
                    <p class="text-sm uppercase tracking-[0.25em] text-slate-400">Order Returns - PHP</p>
                    <h1 class="text-xl font-semibold">Witaj na początku</h1>
                </div>
            </div>
            <div class="rounded-full bg-slate-800 px-4 py-2 text-sm text-slate-300 shadow-inner">
                Laravel + Livewire + PostgreSQL + Blaze
            </div>
        </header>

        <main class="grid flex-1 gap-6 lg:grid-cols-[1.35fr_0.95fr]">
            <section class="rounded-3xl bg-white p-6 shadow-xl ring-1 ring-slate-200">
                <div class="mb-6 inline-flex rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-900">
                    Strona startowa - wybierz moduł
                </div>

                <h2 class="max-w-2xl text-4xl font-black tracking-tight text-slate-950 sm:text-5xl">
                    Wybierz sekcję by przejść dalej
                </h2>

                <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">
                    Od sprzedawcy, przez panel zamówień, faktury, aż po admina. Każda sekcja to osobny moduł z dedykowanymi funkcjami i interfejsem.
                </p>

                <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    <a href="{{ route('orders') }}" class="group rounded-3xl bg-slate-900 p-5 text-white shadow-lg transition hover:-translate-y-0.5 hover:shadow-2xl">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-xl font-bold">Panel zamówień</h3>
                            <span class="rounded-full bg-emerald-400 px-3 py-1 text-xs font-black uppercase tracking-[0.2em] text-emerald-950">Open</span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-300">Zobacz aktualne zamówienia</p>
                    </a>

                    <a href="{{ route('seller') }}" class="group rounded-3xl bg-amber-50 p-5 shadow-lg ring-1 ring-amber-200 transition hover:-translate-y-0.5 hover:shadow-2xl">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-xl font-bold text-slate-950">Panel sprzedawcy</h3>
                            <span class="rounded-full bg-amber-200 px-3 py-1 text-xs font-black uppercase tracking-[0.2em] text-amber-900">Open</span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-700">Zamówienia, wysyłki, reklamacje, zwroty</p>
                    </a>

                    <a href="{{ route('invoices') }}" class="group rounded-3xl bg-sky-50 p-5 shadow-lg ring-1 ring-sky-200 transition hover:-translate-y-0.5 hover:shadow-2xl">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-xl font-bold text-slate-950">Faktury</h3>
                            <span class="rounded-full bg-sky-200 px-3 py-1 text-xs font-black uppercase tracking-[0.2em] text-sky-900">Open</span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-700">Zarządzanie wystawionymi fakturami: druk i usuwanie.</p>
                    </a>

                    <a href="{{ route('admin.users') }}" class="group rounded-3xl bg-rose-50 p-5 shadow-lg ring-1 ring-rose-200 transition hover:-translate-y-0.5 hover:shadow-2xl">
                        <div class="flex items-center justify-between gap-4">
                            <h3 class="text-xl font-bold text-slate-950">Panel admina</h3>
                            <span class="rounded-full bg-rose-200 px-3 py-1 text-xs font-black uppercase tracking-[0.2em] text-rose-900">Open</span>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-700">Użytkownicy, arbitraż, raporty i ustawienia systemowe.</p>
                    </a>
                </div>
            </section>

            <aside class="rounded-3xl bg-slate-900 p-6 text-white shadow-xl ring-1 ring-slate-800">
                <h2 class="text-2xl font-black tracking-tight">Co dalej?</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">
                    Projekt rozwijany w ramach nauki Laravel, Livewire i Tailwind CSS. Z wsparciem sztucznej inteligencji do automatyzacji i optymalizacji kodu.
                </p>

                <div class="mt-6 space-y-4">
                    <div class="rounded-2xl bg-slate-800 p-4 shadow-sm ring-1 ring-slate-700">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">Status</p>
                        <p class="mt-2 text-lg font-bold">Start ready</p>
                    </div>
                    <div class="rounded-2xl bg-slate-800 p-4 shadow-sm ring-1 ring-slate-700">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">UI direction</p>
                        <p class="mt-2 text-lg font-bold">Material ui styled</p>
                    </div>
                    <div class="rounded-2xl bg-slate-800 p-4 shadow-sm ring-1 ring-slate-700">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-400">Optimization</p>
                        <p class="mt-2 text-lg font-bold">Blaze on components</p>
                    </div>
                </div>
            </aside>
        </main>
    </div>
</div>
