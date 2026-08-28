<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
</head>
<body>

<div style="background:#f3f5f7;padding:20px;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;padding:30px;">

                    <tr>
                        <td align="center">
                            <img src="https://takemeon.lk/public/assets/frontend/img/logo.png" width="250">
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:20px 0;">
                            <h2>Welcome to {{ env('APP_NAME') }}</h2>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <p>Hi <strong>{{ $user->name }}</strong>,</p>

                            <p>Thank you for registering with us.</p>

                            <p>Your account has been created successfully.</p>

                            <p><strong>Your Account Details:</strong></p>

                            <p>
                                Username: {{ $user->username }} <br>
                                Email: {{ $user->email }} <br>
                                Password: {{ $password }} <br>
                                OTP Code: <strong>{{ $otp }}</strong>
                            </p>

                            <p>This OTP is valid for 5 minutes.</p>

                            <p>
                                Login URL:
                                <a href="{{ $loginURL }}">{{ $loginURL }}</a>
                            </p>

                            <p>Please verify your account and login.</p>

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

</div>

</body>
</html>