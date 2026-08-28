<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
</head>
<body>

<div style="background-color:#f3f5f7;margin:0!important;padding:0!important">

    <table border="0" cellpadding="0" cellspacing="0" width="100%">

        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px">
                    <tr>
                        <td align="center" valign="top" style="padding:40px 10px 10px 10px">
                            <img src="https://takemeon.lk/public/assets/frontend/img/logo.png" width="300px">
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td align="center" style="padding:0px 10px 0px 10px">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px">
                    <tr>
                        <td bgcolor="#ffffff" align="center" valign="top" style="padding:10px 20px 20px 20px;border-radius:4px 4px 0px 0px">
                            <h1 style="font-size:28px;font-weight:600;margin:0;font-family:Poppins,sans-serif;text-align:center">
                                Subscription {{ $statusMessage }}
                            </h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td align="center" style="padding:0px 10px 0px 10px">

                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px">

                    <tr>
                        <td bgcolor="#ffffff" align="left" style="padding:0px 30px 20px 30px;color:#666666;font-family:sans-serif;font-size:16px;line-height:25px">

                            <p>Hi <strong>{{ $user->name }}</strong>,</p>

                            <p>
                                Your subscription status has been updated successfully.
                            </p>

                            <p>
                                <strong>Subscription Details</strong><br>
                                Plan Name - {{ $subscription->plan->name }}<br>
                                Status - {{ $statusMessage }}<br>
                                Email - {{ $user->email }}<br>
                                Phone - {{ $user->phone }}
                            </p>

                            <p>
                                Thank you for staying with us.
                            </p>

                        </td>
                    </tr>

                    <tr>
                        <td bgcolor="#ffffff" align="left" style="padding:0px 30px 40px 30px;color:#666666;font-family:Poppins,sans-serif;font-size:14px;line-height:25px">
                            <p style="margin:0">Cheers,<br>{{ env('APP_NAME') }} Team</p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>

        <tr>
            <td align="center" style="padding:30px;color:#333333;font-family:Poppins,sans-serif;font-size:12px;">
                <p style="margin:0">
                    Copyright © {{ date('Y') }}
                    <a href="{{ env('APP_URL') }}" target="_blank">{{ env('APP_NAME') }}</a>
                    All Rights Reserved.
                </p>
            </td>
        </tr>

    </table>

</div>

</body>
</html>