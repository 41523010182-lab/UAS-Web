<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda - Verifikasi OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #2B2F5C;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }

        .phone-frame {
            width: 100%;
            max-width: 375px;
            height: 100vh;
            max-height: 812px;
            background: #2B2F5C;
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-radius: 0;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
        }

        .verify-container {
            width: 100%;
            padding: 40px;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .panda-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 12px;
        }

        .panda-img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .brand-name {
            color: #ffffff;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .welcome-text {
            color: rgba(255, 255, 255, 0.65);
            font-size: 13px;
            line-height: 1.5;
        }

        .form-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .form-label i {
            margin-right: 8px;
            color: #20c997;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #ffffff;
            padding: 12px 15px;
            font-size: 18px;
            text-align: center;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #20c997;
            box-shadow: 0 0 0 0.2rem rgba(32, 201, 151, 0.15);
            color: #ffffff;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 4px;
        }

        .btn-submit {
            background: #20c997;
            border: none;
            border-radius: 10px;
            color: #1e1e3f;
            font-weight: 600;
            font-size: 15px;
            padding: 12px;
            width: 100%;
            transition: all 0.3s;
            margin-bottom: 15px;
        }

        .btn-submit:hover {
            background: #1baa80;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(32, 201, 151, 0.3);
        }

        .btn-back {
            background: transparent;
            border: 2px solid #20c997;
            border-radius: 10px;
            color: #20c997;
            font-weight: 600;
            font-size: 15px;
            padding: 12px;
            width: 100%;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-back:hover {
            background: rgba(32, 201, 151, 0.1);
            color: #20c997;
        }

        .success-message {
            background: rgba(32, 201, 151, 0.1);
            border: 1px solid #20c997;
            border-radius: 10px;
            color: #20c997;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-message {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }

        .is-invalid {
            border-color: #ff6b6b !important;
        }

        .info-box {
            background: rgba(32, 201, 151, 0.05);
            border-left: 3px solid #20c997;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
        }

        .info-box i {
            color: #20c997;
            margin-right: 8px;
        }

        .email-display {
            color: #20c997;
            font-weight: 600;
            word-break: break-all;
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            body {
                overflow: auto;
            }
            .phone-frame {
                border: none;
                border-radius: 0;
                max-height: none;
                height: auto;
                min-height: 100vh;
            }
            .verify-container {
                padding: 30px 25px;
            }
            .panda-img {
                width: 60px;
                height: 60px;
            }
            .brand-name {
                font-size: 20px;
            }
            .welcome-text {
                font-size: 12px;
            }
        }

        @media (min-width: 481px) and (max-width: 768px) {
            .phone-frame {
                max-width: 500px;
                border-radius: 20px;
            }
            .verify-container {
                padding: 50px 45px;
            }
            .panda-img {
                width: 90px;
                height: 90px;
            }
            .brand-name {
                font-size: 26px;
            }
            .welcome-text {
                font-size: 15px;
            }
            .form-control {
                padding: 14px 15px;
                font-size: 20px;
            }
            .btn-submit,
            .btn-back {
                padding: 15px;
                font-size: 16px;
            }
        }

        @media (min-width: 769px) {
            body {
                padding: 2rem;
            }
            .phone-frame {
                max-width: 600px;
                border-radius: 30px;
                max-height: 900px;
            }
            .verify-container {
                padding: 60px 50px;
            }
            .logo-section {
                margin-bottom: 40px;
            }
            .panda-img {
                width: 100px;
                height: 100px;
            }
            .brand-name {
                font-size: 28px;
            }
            .welcome-text {
                font-size: 16px;
            }
            .form-control {
                padding: 15px;
                font-size: 22px;
            }
            .btn-submit,
            .btn-back {
                padding: 16px;
                font-size: 17px;
            }
            .info-box {
                font-size: 14px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="phone-frame">
        <div class="verify-container">
        <div class="logo-section">
            <div class="panda-icon">
                <img 
                    src="{{ asset('images/panda-icon.png') }}" 
                    alt="Sleepy Panda Logo"
                    class="panda-img"
                >
            </div>

            <div class="brand-name">Verifikasi OTP</div>
            <p class="welcome-text">
                Masukkan kode OTP yang telah<br>dikirim ke email Anda
            </p>
        </div>

        @if (session('status'))
            <div class="success-message">
                <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
            </div>
        @endif

        <div class="info-box">
            <i class="fas fa-envelope"></i>
            <span>Kode OTP telah dikirim ke:</span><br>
            <span class="email-display">{{ $email }}</span>
        </div>

        <form action="{{ route('password.verify.submit') }}" method="POST">
            @csrf
            
            <input type="hidden" name="email" value="{{ $email }}">
            
            <div class="mb-3">
                <label for="otp" class="form-label">
                    <i class="fas fa-key"></i> Kode OTP (6 Digit)
                </label>
                <input type="text" 
                       class="form-control @error('otp') is-invalid @enderror" 
                       id="otp" 
                       name="otp" 
                       placeholder="000000"
                       maxlength="6"
                       value="{{ old('otp') }}"
                       autofocus>
                @error('otp')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-submit">Verifikasi OTP</button>
            
            <a href="{{ route('password.request') }}" class="btn btn-back">Kirim Ulang Kode</a>
        </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto format OTP input (only numbers)
        document.getElementById('otp').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</body>
</html>
