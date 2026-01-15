<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda - Reset Password</title>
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

        .reset-container {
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

        .is-invalid {
            border-color: #ff6b6b !important;
        }

        .btn-reset {
            background: #20c997;
            border: none;
            border-radius: 10px;
            color: #1e1e3f;
            font-weight: 600;
            font-size: 15px;
            padding: 12px;
            width: 100%;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-reset:hover {
            background: #1baa80;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(32, 201, 151, 0.3);
        }

        .password-requirements {
            background: rgba(32, 201, 151, 0.05);
            border-left: 3px solid #20c997;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
        }

        .password-requirements ul {
            margin: 8px 0 0 0;
            padding-left: 20px;
        }

        .password-requirements li {
            margin-bottom: 4px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 13px;
            color: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            z-index: 2;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: rgba(255, 255, 255, 0.7);
        }

        .success-message {
            background: rgba(32, 201, 151, 0.1);
            border: 1px solid #20c997;
            border-radius: 10px;
            color: #20c997;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            display: flex;
            align-items: center;
        }

        .success-message i {
            margin-right: 10px;
        }

        .password-strength {
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            margin-top: 8px;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
            border-radius: 2px;
        }

        .password-strength-bar.weak {
            width: 33.33%;
            background: #ff6b6b;
        }

        .password-strength-bar.medium {
            width: 66.66%;
            background: #ffd93d;
        }

        .password-strength-bar.strong {
            width: 100%;
            background: #20c997;
        }

        .password-strength-text {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 5px;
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
            .reset-container {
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
            .password-requirements {
                font-size: 11px;
                padding: 10px;
            }
        }

        @media (min-width: 481px) and (max-width: 768px) {
            .phone-frame {
                max-width: 500px;
                border-radius: 20px;
            }
            .reset-container {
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
                padding: 14px 15px 14px 50px;
                font-size: 15px;
            }
            .btn-reset {
                padding: 15px;
                font-size: 16px;
            }
            .password-requirements {
                font-size: 13px;
                padding: 14px;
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
            .reset-container {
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
                padding: 15px 15px 15px 55px;
                font-size: 16px;
            }
            .input-wrapper i {
                font-size: 16px;
                top: 15px;
            }
            .toggle-password {
                font-size: 16px;
                top: 15px;
            }
            .btn-reset {
                padding: 16px;
                font-size: 17px;
            }
            .password-requirements {
                font-size: 14px;
                padding: 15px;
            }
            .password-strength-text {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="phone-frame">
        <div class="reset-container">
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
                    Buat password baru untuk akun kamu
                </p>
            </div>

            @if(session('success'))
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>{{ session('success') }}
                </div>
            @endif

            <div class="password-requirements">
                <strong><i class="fas fa-info-circle"></i> Password harus:</strong>
                <ul>
                    <li>Minimal 8 karakter</li>
                    <li>Mengandung huruf dan angka</li>
                    <li>Password dan konfirmasi harus sama</li>
                </ul>
            </div>

            <form action="{{ route('password.reset.submit') }}" method="POST" id="resetForm" autocomplete="off">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="Password Baru"
                           autocomplete="new-password"
                           value=""
                           required>
                    <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="password-strength">
                    <div class="password-strength-bar" id="strengthBar"></div>
                </div>
                <div class="password-strength-text" id="strengthText"></div>

                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" 
                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           placeholder="Konfirmasi Password Baru"
                           autocomplete="new-password"
                           value=""
                           required>
                    <i class="fas fa-eye toggle-password" id="togglePasswordConfirm"></i>
                    @error('password_confirmation')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-reset">Reset Password</button>
            </form>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
        const passwordConfirmInput = document.getElementById('password_confirmation');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        togglePasswordConfirm.addEventListener('click', function() {
            const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirmInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Password strength checker
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;

            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;

            strengthBar.className = 'password-strength-bar';
            
            if (password.length === 0) {
                strengthText.textContent = '';
            } else if (strength <= 1) {
                strengthBar.classList.add('weak');
                strengthText.textContent = 'Password lemah';
                strengthText.style.color = '#ff6b6b';
            } else if (strength <= 2) {
                strengthBar.classList.add('medium');
                strengthText.textContent = 'Password sedang';
                strengthText.style.color = '#ffd93d';
            } else {
                strengthBar.classList.add('strong');
                strengthText.textContent = 'Password kuat';
                strengthText.style.color = '#20c997';
            }
        });

        // Form validation
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const passwordConfirm = passwordConfirmInput.value;

            if (password !== passwordConfirm) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak sama!');
                return false;
            }

            if (password.length < 8) {
                e.preventDefault();
                alert('Password minimal 8 karakter!');
                return false;
            }
        });
    </script>
</body>
</html>
