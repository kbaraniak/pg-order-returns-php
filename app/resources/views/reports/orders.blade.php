<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Orders report</title>
    <style>body{font-family: DejaVu Sans, Arial, sans-serif; font-size:11px;} table{border-collapse:collapse} td,th{border:1px solid #ccc;padding:6px}</style>
</head>
<body>
    <h1>Orders Report</h1>
    <table width="100%">
        <thead>
            <tr><th>Order</th><th>Date</th><th>Customer</th><th>Seller</th><th>Status</th><th>Amount</th></tr>
        </thead>
        <tbody>
            @foreach($orders as $o)
                <tr>
                    <td>{{ $o['numer_zamowienia'] }}</td>
                    <td>{{ $o['data_zamowienia'] }}</td>
                    <td>{{ $o['klient']['pelna_nazwa'] ?? '-' }}</td>
                    <td>{{ $o['sprzedawca']['pelna_nazwa'] ?? '-' }}</td>
                    <td>{{ $o['status'] }}</td>
                    <td style="text-align:right">{{ number_format($o['wartosci']['brutto'] ?? 0, 2, ',', ' ') }} zł</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>