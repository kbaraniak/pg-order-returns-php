<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8" />
    <style>
        @page {
            margin: 24px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 12px;
            line-height: 1.5;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #cbd5e1;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }

        .muted {
            color: #475569;
        }

        .card {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 14px;
        }

        .grid {
            width: 100%;
            border-collapse: collapse;
        }

        .grid th,
        .grid td {
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 6px;
            text-align: left;
        }

        .grid th {
            background: #f8fafc;
        }

        .right {
            text-align: right;
        }

        .summary {
            margin-top: 16px;
            width: 100%;
        }

        .summary td {
            padding: 4px 0;
        }

        .footer {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #cbd5e1;
            color: #64748b;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <p class="title">Faktura</p>
            <div class="muted">Nr faktury: {{ $order['invoice_number'] ?? str_replace('FAK', 'FV', $order['numer_zamowienia']) }}</div>
            <div class="muted">Data wystawienia: {{ $issuedAt->format('Y-m-d H:i') }}</div>
        </div>
        <div class="muted right">
            <div><strong>Sprzedawca:</strong> {{ $order['sprzedawca']['pelna_nazwa'] }}</div>
            <div>{{ $order['sprzedawca']['email'] }}</div>
        </div>
    </div>

    <div class="card">
        <strong>Dane klienta</strong><br>
        {{ $order['klient']['pelna_nazwa'] }}<br>
        {{ $order['klient']['email'] }}<br>
        {{ $order['klient']['telefon'] }}
    </div>

    <div class="card">
        <strong>Szczegóły zamówienia</strong><br>
        Zamówienie: {{ $order['numer_zamowienia'] }}<br>
        Status: {{ $order['status'] ?? 'nieznany' }}<br>
        Płatność: {{ data_get($order, 'platnosc.metoda', '-') }} / {{ data_get($order, 'platnosc.status', '-') }}
    </div>

    <table class="grid">
        <thead>
            <tr>
                <th>Produkt</th>
                <th>Ilość</th>
                <th>Cena jednostkowa</th>
                <th>VAT</th>
                <th class="right">Brutto</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order['pozycje'] as $position)
                <tr>
                    <td>{{ $position['nazwa'] }}</td>
                    <td>{{ $position['ilosc'] }}</td>
                    <td>{{ number_format($position['cena_jednostkowa'], 2, ',', ' ') }} zł</td>
                    <td>{{ $position['vat'] }}</td>
                    <td class="right">{{ number_format($position['cena_brutto'], 2, ',', ' ') }} zł</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td><strong>Netto</strong></td>
            <td class="right">{{ number_format($order['wartosci']['netto'], 2, ',', ' ') }} zł</td>
        </tr>
        <tr>
            <td><strong>VAT</strong></td>
            <td class="right">{{ number_format($order['wartosci']['vat'], 2, ',', ' ') }} zł</td>
        </tr>
        <tr>
            <td><strong>Brutto</strong></td>
            <td class="right"><strong>{{ number_format($order['wartosci']['brutto'], 2, ',', ' ') }} zł</strong></td>
        </tr>
    </table>

    <div class="footer">
        Dokument wygenerowany automatycznie z panelu zamówień.
    </div>
</body>
</html>