<!DOCTYPE html>
<html lang="pl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Start</title>
        {{-- Styles removed — replaced by Tailwind utility classes --}}
    </head>
    <body class="min-h-screen text-slate-100 font-sans bg-[radial-gradient(ellipse_at_top_left,_rgba(245,158,11,0.16)_0%,_transparent_30%),radial-gradient(ellipse_at_top_right,_rgba(56,189,248,0.12)_0%,_transparent_28%),linear-gradient(180deg,#0f172a_0%,#0b1220_100%)]">
        <div class="max-w-[1120px] mx-auto px-4 py-10">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-7">
                <div class="flex items-center gap-3 font-semibold">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-500 to-pink-400 shadow-[0_10px_30px_rgba(245,158,11,0.28)]"></div>
                    <div>
                        <div>{{ config('app.name', 'Laravel') }}</div>
                        <div class="text-slate-400 text-sm font-medium">Order Returns - PHP</div>
                    </div>
                </div>

                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-full border border-slate-700 bg-slate-800/60 text-slate-400 text-sm">Start screen - wybierz sekcje projektu</div>
            </div>

            <section class="grid md:[grid-template-columns:1.35fr_0.95fr] gap-5 mb-6">
                <div class="border border-slate-700 bg-slate-900/70 backdrop-blur-lg rounded-2xl shadow-2xl p-8">
                    <div class="text-amber-400 text-xs font-bold uppercase tracking-widest mb-4">Panel startowy</div>
                    <h1 class="m-0 text-4xl md:text-6xl leading-tight -tracking-tighter max-w-[10ch]">Wybierz, od czego zaczynasz.</h1>
                    <p class="mt-4 max-w-prose text-slate-400 text-lg leading-relaxed">To jest lekka strona wejściowa pod projekt sprzedażowo-zwrotowy. Nie udaje panelu glownego, tylko prowadzi do wlasciwych modulow i zostawia miejsce na rozbudowe po stronie sprzedawcy oraz admina.</p>

                    <div class="mt-7 grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="p-4 rounded-lg bg-slate-800/40 border border-slate-700">
                            <strong class="block text-lg mb-1">/</strong>
                            <span class="text-slate-400 text-sm">strona startowa projektu</span>
                        </div>

                        <div class="p-4 rounded-lg bg-slate-800/40 border border-slate-700">
                            <strong class="block text-lg mb-1">/orders</strong>
                            <span class="text-slate-400 text-sm">aktualny moduł Livewire</span>
                        </div>

                        <div class="p-4 rounded-lg bg-slate-800/40 border border-slate-700">
                            <strong class="block text-lg mb-1">Postgres</strong>
                            <span class="text-slate-400 text-sm">backend danych pod sklep</span>
                        </div>
                    </div>
                </div>

                <aside class="border border-slate-700 bg-slate-900/70 backdrop-blur-lg rounded-2xl shadow-2xl p-6 flex flex-col justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-semibold mb-3">Szybki wybor</h2>
                        <div class="grid gap-3">
                            <a href="{{ route('orders') }}" class="block p-4 rounded-xl border border-slate-700 bg-slate-900/60 hover:bg-slate-900/80 transform hover:-translate-y-0.5 transition">
                                <div class="flex justify-between items-center mb-2">
                                    <strong class="text-lg">Panel zamowien</strong>
                                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-300">Dostępne</span>
                                </div>
                                <p class="m-0 text-slate-400 text-sm">Przejdz do obecnego modułu i sprawdz licznik / obsluge zamowien.</p>
                            </a>

                            <div class="p-4 rounded-xl border border-slate-700 bg-slate-900/60">
                                <div class="flex justify-between items-center mb-2">
                                    <strong class="text-lg">Panel sprzedawcy</strong>
                                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-300">W budowie</span>
                                </div>
                                <p class="m-0 text-slate-400 text-sm">Miejsce na późniejszy widok obslugi zamowien, wysyłek i reklamacji.</p>
                            </div>

                            <div class="p-4 rounded-xl border border-slate-700 bg-slate-900/60">
                                <div class="flex justify-between items-center mb-2">
                                    <strong class="text-lg">Panel admina</strong>
                                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-300">W budowie</span>
                                </div>
                                <p class="m-0 text-slate-400 text-sm">Docelowo tutaj podepniesz zarzadzanie slownikami, VAT, produktami i logistyka.</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-slate-400 text-sm">Technicznie: Laravel + Blade + Livewire + PostgreSQL. Ta strona ma tylko prowadzic dalej, bez ciezkiego UI.</div>
                </aside>
            </section>

            <section class="grid md:grid-cols-3 gap-4 mt-4">
                <div class="p-6 rounded-2xl bg-gradient-to-b from-sky-500/10 to-slate-900/80 border border-slate-700">
                    <h2 class="text-xl font-semibold mb-2">Sprzedaz</h2>
                    <p class="text-slate-400">Zamowienia, pozycje zamowien, platnosci i wysylki.</p>
                    <a href="{{ route('orders') }}" class="inline-flex mt-4 text-sky-200 font-bold">Wejdź do zamowien</a>
                </div>

                <div class="p-6 rounded-2xl bg-gradient-to-b from-amber-400/10 to-slate-900/80 border border-slate-700">
                    <h2 class="text-xl font-semibold mb-2">Zwroty i reklamacje</h2>
                    <p class="text-slate-400">Przestrzen na workflow po stronie sprzedawcy, bez mieszania z panelem startowym.</p>
                    <span class="inline-block mt-4 text-slate-200 font-bold">Dodasz tutaj kolejny modul</span>
                </div>

                <div class="p-6 rounded-2xl bg-gradient-to-b from-slate-400/6 to-slate-900/80 border border-slate-700">
                    <h2 class="text-xl font-semibold mb-2">Model danych</h2>
                    <p class="text-slate-400">Projekt jest oparty o PostgreSQL i znormalizowany model pod sklep z reklamacjami.</p>
                    <span class="inline-block mt-4 text-slate-200 font-bold">Backend-first, potem UI</span>
                </div>
            </section>
        </div>
    </body>
</html>
