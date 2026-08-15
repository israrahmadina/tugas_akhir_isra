<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kode OTP Lupa Password</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            color: #334155;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            border: 1px solid #f1f5f9;
        }
        .header {
            background-color: #1A3636;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .content {
            padding: 40px;
            text-align: center;
        }
        .content p {
            font-size: 15px;
            line-height: 1.6;
            color: #64748b;
            margin-top: 0;
            margin-bottom: 24px;
        }
        .otp-container {
            background-color: #f0fdf4;
            border: 1px dashed #bbf7d0;
            border-radius: 16px;
            padding: 24px;
            display: inline-block;
            margin: 20px 0;
        }
        .otp-code {
            font-size: 36px;
            font-weight: 900;
            color: #1a202c;
            letter-spacing: 6px;
            font-family: monospace;
            margin: 0;
        }
        .expiry {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 600;
            margin-top: 10px;
        }
        .footer {
            background-color: #f8fafc;
            padding: 24px;
            text-align: center;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
            color: #94a3b8;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sistem Pelaporan KPHL</h1>
        </div>
        <div class="content">
            <p>Halo, <strong>{{ $userName }}</strong>.</p>
            <p>Kami menerima permintaan reset password untuk akun Anda. Gunakan kode OTP di bawah ini untuk melanjutkan proses reset password:</p>
            
            <div class="otp-container">
                <div class="otp-code">{{ $otpCode }}</div>
                <div class="expiry">Kode ini hanya berlaku selama 15 menit</div>
            </div>

            <p style="margin-bottom: 0;">Jika Anda tidak meminta perubahan sandi, silakan abaikan email ini secara aman.</p>
        </div>
        <div class="footer">
            &copy; 2026 UPTD KPHL. All rights reserved.
        </div>
    </div>
</body>
</html>
