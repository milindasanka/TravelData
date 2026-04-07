<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Your Verification Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            color: #333;
        }

        .container {
            background-color: #fff;
            max-width: 600px;
            margin: 0 auto;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            color: #2c3e50;
        }

        .content {
            text-align: center;
        }

        .otp-code {
            font-size: 36px;
            font-weight: bold;
            color: #3498db;
            letter-spacing: 5px;
            margin: 30px 0;
            padding: 15px;
            background-color: #ecf0f1;
            border-radius: 8px;
            display: inline-block;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <img src="{{ $message->embed(public_path('images/travel-data-logo-cropped.png')) }}" alt="Travel Data Logo"
                style="max-height: 50px; margin-bottom: 15px;">
            <h2>Ticket Issuance Verification</h2>
        </div>
        <div class="content">
            <p>Dear Customer,</p>
            <p>You have requested to issue a ticket for booking <strong>{{ $pnr }}</strong>.</p>
            <p>Total Payment Amount: <strong>{{ $amount }}</strong></p>
            <p>Please use the following One-Time Password (OTP) to verify your request and proceed with the payment:</p>

            <div class="otp-code">{{ $otp }}</div>

            <p>This code is valid for 10 minutes. If you did not request this, please ignore this email.</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Travel Data Tours & Travels PVT LTD. All rights reserved.</p>
        </div>
    </div>
</body>

</html>