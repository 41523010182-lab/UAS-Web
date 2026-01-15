<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda - Login</title>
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

        .login-container {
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

        .input-wrapper {
            position: relative;
            margin-bottom: 0.5rem;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 13px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 14px;
            pointer-events: none;
            z-index: 1;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #ffffff;
            padding: 12px 15px 12px 45px;
            font-size: 14px;
            transition: all 0.3s;
            width: 100%;
        }

        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus,
        .form-control:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px rgba(30, 30, 63, 0.9) inset !important;
            -webkit-text-fill-color: #ffffff !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #20c997;
            box-shadow: 0 0 0 0.2rem rgba(32, 201, 151, 0.15);
            color: #ffffff;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .error-message {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            display: block;
            font-weight: 500;
        }

        .forgot-password {
            text-align: right;
            margin-top: 5px;
            margin-bottom: 20px;
        }

        .forgot-password a {
            color: #20c997;
            font-size: 13px;
            text-decoration: none;
            transition: color 0.3s;
        }

        .forgot-password a:hover {
            color: #1baa80;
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
            margin-bottom: 15px;
        }

        .btn-login:hover {
            background: #1baa80;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(32, 201, 151, 0.3);
        }

        .register-link {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
        }

        .register-link a {
            color: #20c997;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            color: #1baa80;
        }

        .is-invalid {
            border-color: #ff6b6b !important;
        }

        .success-message {
            background: rgba(32, 201, 151, 0.1);
            border: 1px solid #20c997;
            border-radius: 10px;
            color: #20c997;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            text-align: center;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: flex-end;
            justify-content: center;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-content {
            background: #2B2F5C;
            border-radius: 30px 30px 0 0;
            padding: 25px 25px 30px 25px;
            width: 100%;
            max-width: 375px;
            box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.5);
            position: relative;
            animation: slideUpFromBottom 0.3s ease;
            transform-origin: bottom;
        }

        .modal-content::before {
            content: '';
            display: block;
            width: 40px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 2px;
            margin: 0 auto 20px auto;
        }

        @keyframes slideUpFromBottom {
            from {
                opacity: 0;
                transform: translateY(100%);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-title {
            color: #ffffff;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            text-align: center;
            display: block;
            width: 100%;
        }

        .modal-description {
            color: rgba(255, 255, 255, 0.6);
            font-size: 11px;
            line-height: 1.5;
            margin-bottom: 25px;
            text-align: center;
            display: block;
            width: 100%;
        }

        .modal-input-wrapper {
            position: relative;
            margin-bottom: 20px;
        }

        .modal-input-wrapper i {
            position: absolute;
            left: 15px;
            top: 13px;
            color: rgba(43, 47, 92, 0.5);
            font-size: 14px;
            z-index: 1;
        }

        .modal-input {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            color: #2B2F5C;
            padding: 12px 15px 12px 45px;
            font-size: 14px;
            width: 100%;
        }

        .modal-input::placeholder {
            color: rgba(43, 47, 92, 0.4);
        }

        .modal-input:focus {
            outline: none;
            border-color: #20c997;
            background: rgba(255, 255, 255, 1);
        }

        .btn-reset {
            background: #20B2AA;
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font-weight: 600;
            font-size: 15px;
            padding: 14px;
            width: 100%;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-reset:hover {
            background: #1A9B94;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(32, 178, 170, 0.4);
        }

        .modal-error {
            color: #ff6b6b;
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .modal-error.show {
            display: block;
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
            .login-container {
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
            .modal-content {
                border-radius: 20px 20px 0 0;
                padding: 20px;
            }
        }

        @media (min-width: 481px) and (max-width: 768px) {
            .phone-frame {
                max-width: 500px;
                border-radius: 20px;
            }
            .login-container {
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
            .form-control,
            .modal-input {
                padding: 14px 15px 14px 50px;
                font-size: 15px;
            }
            .btn-login,
            .btn-reset {
                padding: 15px;
                font-size: 16px;
            }
            .modal-content {
                max-width: 450px;
                padding: 30px;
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
            .login-container {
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
            .form-control,
            .modal-input {
                padding: 15px 15px 15px 55px;
                font-size: 16px;
            }
            .input-wrapper i,
            .modal-input-wrapper i {
                font-size: 16px;
                top: 15px;
            }
            .btn-login,
            .btn-reset {
                padding: 16px;
                font-size: 17px;
            }
            .forgot-password,
            .register-link {
                font-size: 15px;
            }
            .modal-content {
                max-width: 500px;
                padding: 35px;
                border-radius: 30px;
            }
            .modal-title {
                font-size: 24px;
            }
            .modal-description {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="phone-frame">
        <div class="login-container">
        <div class="logo-section">
            <div class="panda-icon">
                <img 
                    src="{{ asset('images/panda-icon.png') }}" 
                    alt="Sleepy Panda Logo"
                    class="panda-img"
                >
            </div>

            <div class="brand-name">Sleepy Panda</div>
            <p class="welcome-text">
                Masuk menggunakan akun yang<br>sudah kamu daftarkan
            </p>
        </div>


        @if(session('success'))
            <div class="success-message">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="input-wrapper">
                <i class="fas fa-envelope"></i>
                <input type="text" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       placeholder="Email"
                       value="{{ old('email') }}">
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="input-wrapper">
                <i class="fas fa-lock"></i>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="Password">
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="forgot-password">
                <a href="#" id="forgotPasswordLink">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-login">Masuk</button>

            <div class="register-link">
                Belum memiliki akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </form>
        </div>
    </div>

    <!-- Modal Forgot Password -->
    <div class="modal-overlay" id="forgotPasswordModal">
        <div class="modal-content">
            <h3 class="modal-title">Lupa password?</h3>
            <p class="modal-description">
                Instruksi untuk melakukan reset password akan dikirim melalui email yang kamu gunakan untuk mendaftar
            </p>
            
            <form action="{{ route('password.email') }}" method="POST" id="resetPasswordForm">
                @csrf
                <div class="modal-input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" 
                           class="modal-input" 
                           id="resetEmail" 
                           name="email" 
                           placeholder="Email"
                           required>
                    <span class="modal-error" id="emailError">Email tidak valid</span>
                </div>
                
                <button type="submit" class="btn btn-reset">Reset Password</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Modal control
        const forgotPasswordLink = document.getElementById('forgotPasswordLink');
        const forgotPasswordModal = document.getElementById('forgotPasswordModal');
        
        // Open modal
        forgotPasswordLink.addEventListener('click', function(e) {
            e.preventDefault();
            forgotPasswordModal.classList.add('show');
        });
        
        // Close modal when clicking outside
        forgotPasswordModal.addEventListener('click', function(e) {
            if (e.target === forgotPasswordModal) {
                forgotPasswordModal.classList.remove('show');
            }
        });
        
        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                forgotPasswordModal.classList.remove('show');
            }
        });
    </script>
</body>
</html>