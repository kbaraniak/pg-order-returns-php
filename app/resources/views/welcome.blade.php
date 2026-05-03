<!DOCTYPE html>
<html lang="pl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Start</title>
        <style>
            :root {
                color-scheme: dark;
                --bg: #0b1220;
                --panel: rgba(15, 23, 42, 0.82);
                --panel-border: rgba(148, 163, 184, 0.22);
                --text: #e2e8f0;
                --muted: #94a3b8;
                --accent: #f59e0b;
                --accent-2: #38bdf8;
                --success: #22c55e;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                background:
                    radial-gradient(circle at top left, rgba(245, 158, 11, 0.16), transparent 30%),
                    radial-gradient(circle at top right, rgba(56, 189, 248, 0.12), transparent 28%),
                    linear-gradient(180deg, #0f172a 0%, #0b1220 100%);
                color: var(--text);
            }

            a {
                color: inherit;
                text-decoration: none;
            }

            .wrap {
                width: min(1120px, calc(100% - 32px));
                margin: 0 auto;
                padding: 32px 0 48px;
            }

            .topbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 16px;
                margin-bottom: 28px;
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: 12px;
                font-weight: 700;
                letter-spacing: 0.02em;
            }

            .brand-mark {
                width: 42px;
                height: 42px;
                border-radius: 14px;
                background: linear-gradient(135deg, var(--accent), #fb7185);
                box-shadow: 0 10px 30px rgba(245, 158, 11, 0.28);
            }

            .pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 10px 14px;
                border-radius: 999px;
                border: 1px solid var(--panel-border);
                background: rgba(15, 23, 42, 0.55);
                color: var(--muted);
                font-size: 14px;
            }

            .hero {
                display: grid;
                grid-template-columns: 1.35fr 0.95fr;
                gap: 20px;
                align-items: stretch;
                margin-bottom: 20px;
            }

            .card {
                border: 1px solid var(--panel-border);
                background: var(--panel);
                backdrop-filter: blur(18px);
                border-radius: 28px;
                box-shadow: 0 30px 80px rgba(2, 6, 23, 0.45);
            }

            .hero-main {
                padding: 34px;
            }

            .eyebrow {
                color: #fcd34d;
                font-size: 13px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.18em;
                margin-bottom: 16px;
            }

            h1 {
                margin: 0;
                font-size: clamp(36px, 6vw, 66px);
                line-height: 0.98;
                letter-spacing: -0.06em;
                max-width: 10ch;
            }

            .lead {
                margin: 18px 0 0;
                max-width: 62ch;
                color: var(--muted);
                font-size: 18px;
                line-height: 1.65;
            }

            .stats {
                margin-top: 28px;
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }

            .stat {
                padding: 16px;
                border-radius: 20px;
                background: rgba(148, 163, 184, 0.08);
                border: 1px solid rgba(148, 163, 184, 0.12);
            }

            .stat strong {
                display: block;
                font-size: 20px;
                margin-bottom: 4px;
            }

            .stat span {
                color: var(--muted);
                font-size: 14px;
            }

            .hero-side {
                padding: 26px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                gap: 16px;
            }

            .side-title {
                margin: 0 0 10px;
                font-size: 22px;
            }

            .option-list {
                display: grid;
                gap: 12px;
            }

            .option {
                display: block;
                padding: 18px;
                border-radius: 22px;
                border: 1px solid rgba(148, 163, 184, 0.15);
                background: rgba(15, 23, 42, 0.7);
                transition: transform 160ms ease, border-color 160ms ease, background 160ms ease;
            }

            .option:hover {
                transform: translateY(-2px);
                border-color: rgba(56, 189, 248, 0.35);
                background: rgba(15, 23, 42, 0.9);
            }

            .option-head {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                margin-bottom: 8px;
            }

            .option-head strong {
                font-size: 18px;
            }

            .badge {
                padding: 6px 10px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 700;
                background: rgba(245, 158, 11, 0.14);
                color: #fcd34d;
            }

            .badge.live {
                background: rgba(34, 197, 94, 0.14);
                color: #86efac;
            }

            .option p {
                margin: 0;
                color: var(--muted);
                line-height: 1.55;
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px;
                margin-top: 20px;
            }

            .tile {
                padding: 22px;
            }

            .tile h2 {
                margin: 0 0 10px;
                font-size: 20px;
            }

            .tile p {
                margin: 0;
                color: var(--muted);
                line-height: 1.6;
            }

            .tile a,
            .tile span {
                display: inline-flex;
                margin-top: 16px;
                color: #e0f2fe;
                font-weight: 700;
            }

            .tile.primary {
                background: linear-gradient(180deg, rgba(56, 189, 248, 0.12), rgba(15, 23, 42, 0.82));
            }

            .tile.accent {
                background: linear-gradient(180deg, rgba(245, 158, 11, 0.16), rgba(15, 23, 42, 0.82));
            }

            .tile.neutral {
                background: linear-gradient(180deg, rgba(148, 163, 184, 0.09), rgba(15, 23, 42, 0.82));
            }

            .footer {
                margin-top: 18px;
                color: var(--muted);
                font-size: 14px;
                line-height: 1.6;
            }

            @media (max-width: 900px) {
                .hero,
                .grid,
                .stats {
                    grid-template-columns: 1fr;
                }

                .topbar {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .hero-main,
                .hero-side {
                    padding: 22px;
                }
            }
        </style>
    </head>
    <body>
        <div class="wrap">
            <div class="topbar">
                <div class="brand">
                    <div class="brand-mark"></div>
                    <div>
                        <div>{{ config('app.name', 'Laravel') }}</div>
                        <div style="color: var(--muted); font-size: 14px; font-weight: 500;">Order Returns - PHP</div>
                    </div>
                </div>
                <div class="pill">Start screen - wybierz sekcje projektu</div>
            </div>

            <section class="hero">
                <div class="card hero-main">
                    <div class="eyebrow">Panel startowy</div>
                    <h1>Wybierz, od czego zaczynasz.</h1>
                    <p class="lead">
                        To jest lekka strona wejściowa pod projekt sprzedażowo-zwrotowy. Nie udaje panelu glownego, tylko prowadzi do wlasciwych modulow i zostawia miejsce na rozbudowe po stronie sprzedawcy oraz admina.
                    </p>

                    <div class="stats">
                        <div class="stat">
                            <strong>/</strong>
                            <span>strona startowa projektu</span>
                        </div>
                        <div class="stat">
                            <strong>/orders</strong>
                            <span>aktualny moduł Livewire</span>
                        </div>
                        <div class="stat">
                            <strong>Postgres</strong>
                            <span>backend danych pod sklep</span>
                        </div>
                    </div>
                </div>

                <aside class="card hero-side">
                    <div>
                        <h2 class="side-title">Szybki wybor</h2>
                        <div class="option-list">
                            <a class="option" href="{{ route('orders') }}">
                                <div class="option-head">
                                    <strong>Panel zamowien</strong>
                                    <span class="badge live">Dostępne</span>
                                </div>
                                <p>Przejdz do obecnego modułu i sprawdz licznik / obsluge zamowien.</p>
                            </a>

                            <div class="option">
                                <div class="option-head">
                                    <strong>Panel sprzedawcy</strong>
                                    <span class="badge">W budowie</span>
                                </div>
                                <p>Miejsce na późniejszy widok obslugi zamowien, wysyłek i reklamacji.</p>
                            </div>

                            <div class="option">
                                <div class="option-head">
                                    <strong>Panel admina</strong>
                                    <span class="badge">W budowie</span>
                                </div>
                                <p>Docelowo tutaj podepniesz zarzadzanie slownikami, VAT, produktami i logistyka.</p>
                            </div>
                        </div>
                    </div>

                    <div class="footer">
                        Technicznie: Laravel + Blade + Livewire + PostgreSQL. Ta strona ma tylko prowadzic dalej, bez ciezkiego UI.
                    </div>
                </aside>
            </section>

            <section class="grid">
                <div class="card tile primary">
                    <h2>Sprzedaz</h2>
                    <p>Zamowienia, pozycje zamowien, platnosci i wysylki.</p>
                    <a href="{{ route('orders') }}">Wejdź do zamowien</a>
                </div>

                <div class="card tile accent">
                    <h2>Zwroty i reklamacje</h2>
                    <p>Przestrzen na workflow po stronie sprzedawcy, bez mieszania z panelem startowym.</p>
                    <span>Dodasz tutaj kolejny modul</span>
                </div>

                <div class="card tile neutral">
                    <h2>Model danych</h2>
                    <p>Projekt jest oparty o PostgreSQL i znormalizowany model pod sklep z reklamacjami.</p>
                    <span>Backend-first, potem UI</span>
                </div>
            </section>
        </div>
    </body>
</html>
