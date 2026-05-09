<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $headline }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background: #f8fafc; margin: 0; padding: 24px; color: #0f172a;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 680px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0;">
        <tr>
            <td style="padding: 24px;">
                <p style="font-size: 12px; letter-spacing: 0.12em; text-transform: uppercase; color: #475569; margin: 0;">Order Returns</p>
                <h1 style="font-size: 24px; margin: 10px 0 16px;">{{ $headline }}</h1>
                <p style="font-size: 15px; line-height: 1.65; margin: 0 0 18px;">{{ $messageBody }}</p>

                @if (! empty($meta))
                    <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
                        @foreach ($meta as $label => $value)
                            <tr>
                                <td style="width: 35%; background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #334155;"><strong>{{ $label }}</strong></td>
                                <td style="border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #0f172a;">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
