<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>
</head>
<body style="background:#f3f5f7;padding:20px;">

<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:8px;padding:30px;">
                
                <tr>
                    <td align="center">
                        <img src="https://takemeon.lk/public/assets/frontend/img/logo.png" width="250">
                    </td>
                </tr>

                <tr>
                    <td align="center" style="padding:20px 0;">
                        <h2>Thank You for Contacting {{ env('APP_NAME') }}</h2>
                    </td>
                </tr>

                <tr>
                    <td>
                        <p>Hi <strong>{{ $data['name'] }}</strong>,</p>

                        <p>Thank you for reaching out to us.</p>

                        <p>We have received your message successfully. Our team will review your inquiry and get back to you as soon as possible.</p>

                        <p><strong>Your Submitted Details:</strong></p>

                        <p>
                            Subject: {{ $data['subject'] }} <br>
                            Email: {{ $data['email'] }} <br>
                            Message: {{ $data['message'] }}
                        </p>

                        <p>We appreciate your interest in our services.</p>

                        <p>Best Regards,<br>{{ env('APP_NAME') }} Team</p>
                    </td>
                </tr>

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