<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales report</title>
    <style>body{font-family: DejaVu Sans, Arial, sans-serif; font-size:12px;} .h{font-weight:700}</style>
</head>
<body>
    <h1>Sales Report</h1>
    <p>Total revenue: {{ number_format($report['revenue'], 2, ',', ' ') }} zł</p>
    <h3>VAT breakdown</h3>
    <table width="100%" border="1" cellpadding="4" cellspacing="0">
        <thead>
            <tr><th>VAT</th><th>Gross</th></tr>
        </thead>
        <tbody>
            @foreach($report['vatBreakdown'] as $vat)
                @php $v = is_array($vat) ? $vat : (array) $vat; @endphp
                <tr>
                    <td>{{ $v['kategoria'] ?? '-' }}</td>
                    <td style="text-align:right">{{ number_format((float) ($v['gross'] ?? 0), 2, ',', ' ') }} zł</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>