<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PLV Account Verification</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            padding: 40px;
            text-align: center;
        }
        .email-container {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin: auto;
            max-width: 480px;
            padding: 30px;
        }
        .logo {
            width: 80px;
            margin-bottom: 20px;
        }
        h2 {
            color: #007bff;
            font-weight: 700;
        }
        .otp-box {
            font-size: 2rem;
            font-weight: bold;
            background: #e9f3ff;
            color: #0056b3;
            padding: 15px 25px;
            border-radius: 10px;
            display: inline-block;
            letter-spacing: 6px;
            margin: 20px 0;
        }
        p {
            font-size: 1rem;
            color: #555;
        }
        .footer {
            margin-top: 30px;
            font-size: 0.85rem;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <img src="{{ asset('uploads/PamantasanNgLungsodNgValenzuelaLogo.png') }}" alt="PLV Logo" class="logo">
        <h2>PLV Account Verification</h2>
        <p>Your one-time verification code is:</p>
        <div class="otp-box">{{ $otp }}</div>
        <p>This code will expire soon. Please do not share it with anyone.</p>
        <div class="footer">
            Pamantasan ng Lungsod ng Valenzuela<br>
            PLV Campus Navigation System
        </div>
    </div>
</body>
</html>
