<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Refunds report</title>
    <style>body{font-family: DejaVu Sans, Arial, sans-serif; font-size:12px;} .h{font-weight:700}</style>
</head>
<body>
    <h1>Refunds Report</h1>
    <p>Total refunds: {{ number_format($report['totalRefunds'], 2, ',', ' ') }} zł</p>
    <h3>By reason</h3>
    <table width="100%" border="1" cellpadding="4" cellspacing="0">
        <thead>
            <tr><th>Reason</th><th>Count</th></tr>
        </thead>
        <tbody>
            @foreach($report['byReason'] as $r)
                <tr>
                    <td>{{ $r->powod }}</td>
                    <td style="text-align:right">{{ $r->count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>