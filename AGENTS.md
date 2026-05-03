AGENTS — Custom Fonts & /orders Layout
=====================================

This file documents the custom typography and layout changes made for the `/orders` panel.

Summary
-------
- Fonts added: **Lexend** (for semibold UI text) and **Exo 2** (for headings).
- Fonts loaded via Google Fonts import in `resources/css/app.css` and scoped to the `/orders` panel using the CSS class `orders-panel`.
- The `orders-panel` wrapper is applied to the Livewire view `resources/views/livewire/order-panel.blade.php`.

Where changes were made
----------------------
- Font import + scoping rules: `resources/css/app.css`
- Orders view wrapper and markup: `resources/views/livewire/order-panel.blade.php`
- Livewire component and status color mapping: `app/app/Livewire/OrderPanel.php`
- Invoice PDF template: `resources/views/invoices/order-invoice.blade.php`
- Route replacement: `app/routes/web.php` now routes `/orders` to `OrderPanel` Livewire component (was `OrderCounter`).

Notes about typography
----------------------
- Lexend is used for `font-semibold` in the `orders-panel` scope so semibold labels and UI microcopy use Lexend.
- Exo 2 is used for headings and strong accents (`h1..h6`, `.font-black`, `.font-bold`) inside the `orders-panel` scope.
- The scoping prevents the new fonts from affecting other parts of the app.

Status badges and colours
-------------------------
Badge color mapping lives in `app/app/Livewire/OrderPanel.php` in the `statusBadgeClasses()` method. Current mapping:
- `nowe` -> blue (`bg-sky-100 text-sky-800`)
- `w_realizacji` -> amber/yellow (`bg-amber-100 text-amber-800`)
- `wyslane` -> green (`bg-emerald-100 text-emerald-800`)
- `zwrocone` -> red (`bg-rose-100 text-rose-800`)

UI adjustments
--------------
- Badges are compact, non-wrapping (`whitespace-nowrap`) and use `inline-flex` centering to avoid text overflow.
- The detail section originally included a separate "Status" card; this was removed and the grid switched from 3 columns to 2 columns for better balance.

Invoice generation (PDF)
------------------------
- `barryvdh/laravel-dompdf` was installed and used to generate a PDF from a Blade template.
- Template: `resources/views/invoices/order-invoice.blade.php` — minimal invoice layout optimized for DomPDF.
- The Livewire action `confirmInvoiceGeneration()` in `OrderPanel.php` returns a `streamDownload` response that streams the PDF to the browser.

Files changed (high level)
--------------------------
- `app/routes/web.php` — route now uses `OrderPanel`
- `app/app/Livewire/OrderPanel.php` — new component, status colors, invoice action
- `app/resources/views/livewire/order-panel.blade.php` — main panel view (typography wrapper added)
- `app/resources/css/app.css` — Google Fonts import + scoped CSS variables/classes
- `app/resources/views/invoices/order-invoice.blade.php` — invoice PDF template

How to test locally (quick)
---------------------------
1. Enter the nix shell (project uses Nix):

```bash
nix-shell
```

2. From the project root run the Laravel dev server (inside `app` if your `artisan` is in `app/`):

```bash
cd app
php artisan serve --host=127.0.0.1 --port=8000
```

3. Open `http://127.0.0.1:8000/orders` and verify:
- Fonts for headings and semibold text in the orders panel use Exo 2 and Lexend respectively.
- Status badges display correct colors and do not wrap.
- Clicking the invoice button opens the modal and "Generuj fakturę" triggers a PDF download.

Reverting or moving fonts
-------------------------
- To revert the fonts globally, remove the Google Fonts import from `resources/css/app.css` and the `orders-panel` rules.
- To apply the fonts globally, replace the CSS `--font-sans` or add the fonts to the global `:root`.

Notes
-----
- The PDF generation relies on `barryvdh/laravel-dompdf` and a working PHP environment (DomPDF requires fonts available on the hosting environment; DomPDF includes DejaVu fonts by default).
- The current implementation uses mocked order data in the Livewire component; replace with Eloquent models and database-backed data for production.

If you want, I can also:
- Move this documentation to another file or a more formal design token file.
- Generate a small CSS snippet exporting the color palette and font tokens to a centralized file.
