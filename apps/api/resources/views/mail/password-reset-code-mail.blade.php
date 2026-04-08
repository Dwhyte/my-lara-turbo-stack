<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Password Reset Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
        }
        .code {
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 8px;
            background: #fff;
            border: 2px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            font-family: monospace;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Password Reset Code</h1>

        <p>Hi {{ $userName }},</p>

        <p>You requested to reset your password. Enter this code on the password reset screen:</p>

        <div class="code">{{ $code }}</div>

        <div class="warning">
            <strong>Security Notice:</strong> This code will expire in 15 minutes and can only be used once.
        </div>

        <p>If you didn't request a password reset, please ignore this email and your account will remain secure.</p>

        <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">
        <p style="font-size: 12px; color: #666;">
            This email was sent from {{ config('app.name') }}. Please do not reply to this email.
        </p>
    </div>
</body>
</html>
