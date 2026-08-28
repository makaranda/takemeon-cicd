<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $subject ?? 'Admin Message' }}</title>
</head>
<body style="background:#f3f5f7;padding:20px;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:8px;padding:30px;">

                {{-- Logo --}}
                <tr>
                    <td align="center">
                        <img src="https://takemeon.lk/public/assets/frontend/img/logo.png" width="250" alt="{{ env('APP_NAME') }}">
                    </td>
                </tr>

                {{-- Subject --}}
                <tr>
                    <td align="center" style="padding:20px 0;">
                        <h2>{{ $subject ?? 'Message from Admin Team' }}</h2>
                    </td>
                </tr>

                {{-- Body --}}
                <tr>
                    <td>
                        <p>Hi <strong>{{ $user->name }}</strong>,</p>

                        <p>
                            You have received a new message from the admin team regarding your account/profile.
                        </p>

                        <p><strong>Message Details:</strong></p>

                        <div style="padding:15px;background:#f9f9f9;border-radius:6px;border:1px solid #ddd;">
                            {!! $messageBody !!}
                        </div>

                        <p style="margin-top:20px;">
                            If you have any questions or need assistance, please contact our support team.
                        </p>

                        <p>
                            Best Regards,<br>
                            {{ env('APP_NAME') }} Team
                        </p>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td align="center" style="padding-top:30px;font-size:12px;color:#999;">
                        Copyright © {{ date('Y') }}
                        <a href="{{ env('APP_URL') }}">{{ env('APP_NAME') }}</a>
                        All Rights Reserved.
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>