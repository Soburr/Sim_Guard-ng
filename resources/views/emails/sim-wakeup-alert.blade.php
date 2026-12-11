<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SIMGuard Security Alert</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #f8fafc; padding: 24px; color: #0f172a;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 2px solid #dc2626; border-radius: 16px; padding: 28px;">
        <div style="display: inline-block; background: #dc2626; color: #ffffff; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 999px; letter-spacing: 0.05em;">
            CRITICAL SIM SECURITY ALERT
        </div>

        <h1 style="font-size: 20px; margin: 16px 0 8px;">
            {{ $sim->local_number }} Just Came Back Online
        </h1>

        <p style="font-size: 14px; line-height: 1.6; color: #334155; margin: 0 0 20px;">
            Your monitored {{ strtoupper($sim->telco) }} line
            @if($sim->label) ({{ $sim->label }}) @endif
            previously marked dormant has reconnected to the mobile network. If you do not have this SIM card in your possession, your telco may have recycled and resold it.
        </p>

        <p style="font-size: 13px; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 12px;">
            Dial These Codes Immediately to Block USSD Access:
        </p>

        @foreach($sim->bankLinks as $link)
            <div style="border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; margin-bottom: 10px; background: #fef2f2;">
                <div style="font-weight: 700; font-size: 15px; color: #0f172a;">
                    {{ $link->bank_details['name'] }}
                </div>
                <div style="margin: 6px 0;">
                    <a href="{{ $link->bank_details['dial_uri'] }}" style="display: inline-block; background: #dc2626; color: #ffffff; text-decoration: none; font-family: monospace; font-size: 16px; font-weight: 700; padding: 8px 14px; border-radius: 8px;">
                        Dial {{ $link->bank_details['ussd_block_code'] }}
                    </a>
                </div>
                <p style="font-size: 12px; color: #475569; margin: 4px 0 0;">
                    {{ $link->bank_details['instructions'] }}
                </p>
            </div>
        @endforeach

        <p style="font-size: 12px; color: #64748b; margin-top: 20px;">
            You can dial these codes from <strong>any</strong> working Nigerian phone line—you do not need the compromised SIM to freeze your USSD profile.
        </p>
    </div>
</body>
</html>