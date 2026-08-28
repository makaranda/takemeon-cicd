<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Subscription Alert</title>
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
                            <h2>New User Subscription Notification</h2>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <p>Hello Admin,</p>

                            <p>A user subscription payment has been completed successfully.</p>

                            <p><strong>User Details:</strong></p>

                            <p>
                                Name: {{ $user->name }} <br>
                                Username: {{ $user->username }} <br>
                                Email: {{ $user->email }} <br>
                                Phone: {{ $user->phone }}
                            </p>

                            <p><strong>Subscription Details:</strong></p>

                            <p>
                                Plan Name: {{ $plan->name }} <br>
                                Amount: Rs. {{ $amount }} <br>
                                Start Date: {{ $start_date->format('Y-m-d') }} <br>
                                End Date: {{ $end_date->format('Y-m-d') }}
                            </p>

                            <p>Please review the subscription if required.</p>

                            <p>Regards,<br>{{ env('APP_NAME') }} System</p>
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