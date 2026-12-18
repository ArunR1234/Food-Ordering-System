<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $details['subject'] }}</title>
</head>

<body style="margin: 0; padding: 0; background: #f3f3f3; font-family: Arial, sans-serif; color: #222;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background: #f3f3f3; padding: 24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0"
                    style="max-width: 620px; background: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e6e6e6;">
                    <tr>
                        <td style="background: #111111; color: #DAA520; padding: 20px 24px; font-size: 22px; font-weight: 700;">
                            R Menu
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 24px;">
                            <h2 style="margin: 0 0 14px; color: #111111; font-size: 22px; line-height: 1.35;">
                                {{ $details['title'] }}
                            </h2>
                            <p style="margin: 0; color: #444444; font-size: 16px; line-height: 1.65; white-space: pre-line;">
                                {{ $details['body'] }}
                            </p>
                            @if (!empty($details['action_url']))
                                <p style="margin: 20px 0 0;">
                                    <a href="{{ $details['action_url'] }}"
                                        style="display: inline-block; padding: 12px 22px; background: #DAA520; color: #111111; text-decoration: none; font-weight: 700; border-radius: 6px;">
                                        {{ $details['action_text'] ?? 'Open Link' }}
                                    </a>
                                </p>
                                <p style="margin: 12px 0 0; color: #666666; font-size: 13px; word-break: break-all;">
                                    Or copy this link: <a href="{{ $details['action_url'] }}" style="color: #b5830b;">{{ $details['action_url'] }}</a>
                                </p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 16px 24px; background: #fafafa; color: #777777; font-size: 13px;">
                            This message was sent by the R Menu admin team.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
