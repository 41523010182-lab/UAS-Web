<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sleepy Panda</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #1e1e3f 0%, #2d2d5f 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        .message {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .otp-box {
            background: linear-gradient(135deg, #20c997 0%, #1baa80 100%);
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            margin: 30px 0;
        }
        .otp-label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-bottom: 10px;
        }
        .otp-code {
            font-size: 36px;
            font-weight: bold;
            color: #ffffff;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #20c997;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .info-box p {
            margin: 5px 0;
            font-size: 13px;
            color: #666;
        }
        .warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .warning p {
            margin: 5px 0;
            font-size: 13px;
            color: #856404;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        .footer p {
            margin: 5px 0;
        }
        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #ddd, transparent);
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>🐼 Sleepy Panda</h1>
            <p>Reset Password Request</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                Halo, {{ $user->name ?? 'Pengguna' }}!
            </div>
            
            <div class="message">
                <p>Kami menerima permintaan untuk reset password akun Anda. Gunakan kode OTP berikut untuk melanjutkan proses reset password:</p>
            </div>
            
            <div class="otp-box">
                <div class="otp-label">KODE OTP ANDA</div>
                <div class="otp-code">{{ $otp }}</div>
            </div>
            
            <div class="info-box">
                <p><strong>ℹ️ Informasi Penting:</strong></p>
                <p>• Kode OTP ini berlaku selama <strong>10 menit</strong></p>
                <p>• Setelah verifikasi berhasil, password baru akan digenerate otomatis</p>
                <p>• Password baru akan ditampilkan di halaman berikutnya</p>
            </div>
            
            <div class="warning">
                <p><strong>⚠️ Perhatian:</strong></p>
                <p>Jika Anda tidak meminta reset password, abaikan email ini. Akun Anda tetap aman.</p>
            </div>
            
            <div class="divider"></div>
            
            <div class="message">
                <p style="margin: 0;">Terima kasih telah menggunakan Sleepy Panda!</p>
                <p style="margin: 10px 0 0 0; color: #999; font-size: 12px;">Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Sleepy Panda. All rights reserved.</p>
            <p>Jika Anda memiliki pertanyaan, hubungi support kami di support@sleepypanda.com</p>
        </div>
    </div>
</body>
</html>
