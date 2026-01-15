<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda - Password Berhasil Direset</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e1e3f 0%, #2d2d5f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .success-container {
            background: rgba(30, 30, 63, 0.9);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .success-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            background: rgba(32, 201, 151, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .success-icon i {
            font-size: 50px;
            color: #20c997;
        }

        .brand-name {
            color: #ffffff;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .success-text {
            color: #20c997;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .info-text {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .password-box {
            background: rgba(32, 201, 151, 0.1);
            border: 2px solid #20c997;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .password-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .password-label i {
            margin-right: 8px;
            color: #20c997;
        }

        .password-display {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 15px;
            position: relative;
            margin-bottom: 10px;
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .success-container {
                padding: 30px 25px;
                margin: 15px;
            }
            .success-icon {
                width: 80px;
                height: 80px;
            }
            .success-icon i {
                font-size: 40px;
            }
            .brand-name {
                font-size: 20px;
            }
            .success-text {
                font-size: 16px;
            }
            .info-text {
                font-size: 13px;
            }
        }

        @media (min-width: 481px) and (max-width: 768px) {
            .success-container {
                padding: 45px;
                max-width: 550px;
            }
            .success-icon {
                width: 110px;
                height: 110px;
            }
            .success-icon i {
                font-size: 55px;
            }
            .brand-name {
                font-size: 26px;
            }
            .success-text {
                font-size: 20px;
            }
        }

        @media (min-width: 769px) {
            .success-container {
                padding: 50px;
                max-width: 600px;
            }
            .success-icon {
                width: 120px;
                height: 120px;
            }
            .success-icon i {
                font-size: 60px;
            }
            .brand-name {
                font-size: 28px;
            }
            .success-text {
                font-size: 22px;
            }
            .info-text {
                font-size: 15px;
            }
        }

        .password-text {
            color: #ffffff;
            font-size: 20px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            letter-spacing: 2px;
            word-break: break-all;
            text-align: center;
        }

        .copy-button {
            background: #20c997;
            border: none;
            border-radius: 8px;
            color: #1e1e3f;
            font-weight: 600;
            font-size: 13px;
            padding: 10px;
            width: 100%;
            transition: all 0.3s;
            cursor: pointer;
        }

        .copy-button:hover {
            background: #1baa80;
            transform: translateY(-1px);
        }

        .copy-button i {
            margin-right: 5px;
        }

        .email-display {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
        }

        .email-label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
            margin-bottom: 5px;
        }

        .email-text {
            color: #20c997;
            font-size: 14px;
            font-weight: 600;
            word-break: break-all;
        }

        .warning-box {
            background: rgba(255, 193, 7, 0.1);
            border-left: 3px solid #ffc107;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 5px;
        }

        .warning-box p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            margin: 0;
            line-height: 1.5;
        }

        .warning-box i {
            color: #ffc107;
            margin-right: 8px;
        }

        .btn-login {
            background: #20c997;
            border: none;
            border-radius: 10px;
            color: #1e1e3f;
            font-weight: 600;
            font-size: 15px;
            padding: 12px;
            width: 100%;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-login:hover {
            background: #1baa80;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(32, 201, 151, 0.3);
            color: #1e1e3f;
        }

        .copied-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #20c997;
            color: #1e1e3f;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 12px rgba(32, 201, 151, 0.3);
            display: none;
            z-index: 1000;
        }

        .copied-notification.show {
            display: block;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <div class="copied-notification" id="copiedNotification">
        <i class="fas fa-check-circle"></i> Password berhasil disalin!
    </div>

    <div class="success-container">
        <div class="logo-section">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="brand-name">Password Berhasil Direset!</div>
            <p class="success-text">Reset Password Berhasil</p>
            <p class="info-text">Password baru Anda telah berhasil dibuat.<br>Gunakan password berikut untuk login.</p>
        </div>

        <div class="email-display">
            <div class="email-label">Email Anda</div>
            <div class="email-text">{{ $email }}</div>
        </div>

        <div class="password-box">
            <div class="password-label">
                <i class="fas fa-key"></i> Password Baru Anda
            </div>
            <div class="password-display">
                <div class="password-text" id="passwordText">{{ $password }}</div>
            </div>
            <button class="copy-button" onclick="copyPassword()">
                <i class="fas fa-copy"></i> Salin Password
            </button>
        </div>

        <div class="warning-box">
            <p>
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Penting!</strong> Simpan password ini dengan aman. Kami sangat menyarankan Anda untuk mengganti password ini setelah login.
            </p>
        </div>

        <a href="{{ route('login') }}" class="btn-login">
            <i class="fas fa-sign-in-alt me-2"></i> Login Sekarang
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyPassword() {
            const passwordText = document.getElementById('passwordText').textContent;
            
            // Copy to clipboard
            navigator.clipboard.writeText(passwordText).then(function() {
                // Show notification
                const notification = document.getElementById('copiedNotification');
                notification.classList.add('show');
                
                // Hide notification after 2 seconds
                setTimeout(function() {
                    notification.classList.remove('show');
                }, 2000);
            }).catch(function(err) {
                console.error('Failed to copy: ', err);
                
                // Fallback method
                const textArea = document.createElement('textarea');
                textArea.value = passwordText;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                
                // Show notification
                const notification = document.getElementById('copiedNotification');
                notification.classList.add('show');
                setTimeout(function() {
                    notification.classList.remove('show');
                }, 2000);
            });
        }
    </script>
</body>
</html>
