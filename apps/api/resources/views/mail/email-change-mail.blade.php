<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Your New Email Address</title>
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
        .button {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .button:hover {
            background: #0056b3;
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
        <h1>📧 Verify Your New Email</h1>

        <p>Hi {{ $userName }},</p>

        <p>You requested to change your email address to this one. Click the button below to verify and complete the change:</p>

        <a href="{{ $url }}" class="button">Verify Email Address</a>

        <div class="warning">
            <strong>Security Notice:</strong> This link will expire in 1 hour and can only be used once. After verification, you will need to log in again with your new email.
        </div>

        <p>If the button doesn't work, you can copy and paste this link into your browser:</p>
        <p style="word-break: break-all; background: #f0f0f0; padding: 10px; border-radius: 3px; font-family: monospace;">
            {{ $url }}
        </p>

        <p>If you didn't request this email change, please ignore this email and your account will remain unchanged.</p>

        <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">
        <p style="font-size: 12px; color: #666;">
            This email was sent from {{ config('app.name') }}. Please do not reply to this email.
        </p>
    </div>
</body>
</html>
