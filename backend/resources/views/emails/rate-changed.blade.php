<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exchange Rate Alert</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; margin: 0; padding: 0; background: #f8fafc; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .header { background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%); padding: 32px 40px; }
        .header h1 { color: #fff; margin: 0; font-size: 22px; font-weight: 700; }
        .header p { color: rgba(255,255,255,.8); margin: 4px 0 0; font-size: 14px; }
        .body { padding: 40px; }
        .greeting { font-size: 16px; color: #374151; margin-bottom: 24px; }
        .rate-card { background: #f8fafc; border-radius: 10px; padding: 24px; margin: 24px 0; border-left: 4px solid {{ $newRate > $oldRate ? '#ef4444' : '#22c55e' }}; }
        .rate-card .currency { font-size: 28px; font-weight: 800; color: #111827; }
        .rate-card .bank { font-size: 14px; color: #6b7280; margin-bottom: 16px; }
        .rate-row { display: flex; justify-content: space-between; margin: 8px 0; }
        .rate-label { color: #6b7280; font-size: 14px; }
        .rate-value { font-weight: 600; color: #111827; }
        .change-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 700; background: {{ $newRate > $oldRate ? '#fee2e2' : '#dcfce7' }}; color: {{ $newRate > $oldRate ? '#dc2626' : '#16a34a' }}; }
        .footer { background: #f1f5f9; padding: 24px 40px; text-align: center; }
        .footer p { color: #9ca3af; font-size: 12px; margin: 4px 0; }
        .btn { display: inline-block; padding: 12px 28px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 14px; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Exchange Rate Monitor</h1>
            <p>Significant rate change detected</p>
        </div>
        <div class="body">
            <p class="greeting">Hello, {{ $user->name }}!</p>
            <p style="color: #374151; font-size: 15px;">
                We detected a significant change in the exchange rate you're monitoring.
            </p>

            <div class="rate-card">
                <div class="currency">{{ $currencyCode }} / UAH</div>
                <div class="bank">{{ $bank->name }}</div>

                <div class="rate-row">
                    <span class="rate-label">Previous rate</span>
                    <span class="rate-value">{{ number_format($oldRate, 4) }} UAH</span>
                </div>
                <div class="rate-row">
                    <span class="rate-label">New rate</span>
                    <span class="rate-value">{{ number_format($newRate, 4) }} UAH</span>
                </div>
                <div class="rate-row" style="margin-top: 12px;">
                    <span class="rate-label">Change</span>
                    <span class="change-badge">
                        {{ $newRate > $oldRate ? '↑' : '↓' }} {{ $changePct }}%
                    </span>
                </div>
            </div>

            <a href="{{ config('app.url') }}" class="btn">View live rates</a>

            <p style="margin-top: 24px; color: #9ca3af; font-size: 13px;">
                You are receiving this because you subscribed to rate alerts.
                You can manage your subscriptions in your profile.
            </p>
        </div>
        <div class="footer">
            <p>Exchange Rate Monitor &middot; {{ now()->year }}</p>
            <p>This is an automated notification. Please do not reply.</p>
        </div>
    </div>
</body>
</html>
