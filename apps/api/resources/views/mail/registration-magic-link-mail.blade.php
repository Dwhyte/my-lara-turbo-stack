<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Complete Your Registration</title>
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
            background: #28a745;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .button:hover {
            background: #218838;
        }
        .welcome {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            color: #155724;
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
        <h1>🎉 Welcome to {{ config('app.name') }}!</h1>

        <div class="welcome">
            <strong>Hi {{ $name }}!</strong><br>
            You're almost ready to get started. Click the button below to complete your registration and create your account.
        </div>

        <a href="{{ $url }}" class="button">Complete Registration</a>

        <div class="warning">
            <strong>Security Notice:</strong> This registration link will expire in 15 minutes and can only be used once.
        </div>

        <p>If the button doesn't work, you can copy and paste this link into your browser:</p>
        <p style="word-break: break-all; background: #f0f0f0; padding: 10px; border-radius: 3px; font-family: monospace;">
            {{ $url }}
        </p>

        <p>If you didn't request this registration, please ignore this email.</p>

        <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">
        <p style="font-size: 12px; color: #666;">
            This email was sent from {{ config('app.name') }}. Please do not reply to this email.
        </p>
    </div>
</body>
</html>
