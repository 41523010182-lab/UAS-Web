<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleepy Panda - Daftar</title>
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

        .register-container {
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
            display: none;
            font-weight: 500;
            min-height: 0;
        }

        .error-message.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-register {
            background: #20c997;
            border: none;
            border-radius: 10px;
            color: #1e1e3f;
            font-weight: 600;
            font-size: 15px;
            padding: 12px;
            width: 100%;
            transition: all 0.3s;
            margin-top: 20px;
            margin-bottom: 15px;
        }

        .btn-register:hover {
            background: #1baa80;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(32, 201, 151, 0.3);
        }

        .btn-login {
            background: transparent;
            border: 2px solid #20c997;
            border-radius: 10px;
            color: #20c997;
            font-weight: 600;
            font-size: 15px;
            padding: 12px;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background: rgba(32, 201, 151, 0.1);
            color: #20c997;
        }

        .login-link {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            margin-top: 15px;
        }

        .login-link a {
            color: #20c997;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            color: #1baa80;
        }

        .is-invalid {
            border-color: #ff6b6b !important;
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
            .register-container {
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
            .register-container {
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
            .btn-register {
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
            .register-container {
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
            .btn-register {
                padding: 16px;
                font-size: 17px;
            }
            .login-link {
                font-size: 15px;
            }
        }

        .button-group {
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="phone-frame">
        <div class="register-container">
        <div class="logo-section">
            <div class="panda-icon">
                <img 
                    src="{{ asset('images/panda-icon.png') }}" 
                    alt="Sleepy Panda Logo"
                    class="panda-img"
                >
            </div>

            <div class="brand-name">Sleepy Panda</div>
            <p class="welcome-text">Mulai dengan masuk atau<br>mendaftar untuk melihat analisa<br>tidur mu</p>
        </div>

        <form action="{{ route('register.submit') }}" method="POST" id="registerForm">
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
                    <span class="error-message show">{{ $message }}</span>
                @else
                    <span class="error-message" id="emailError">Email tidak boleh kosong</span>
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
                    <span class="error-message show">{{ $message }}</span>
                @else
                    <span class="error-message" id="passwordError">Password tidak boleh kosong</span>
                @enderror
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-register" id="registerBtn">Daftar</button>
            </div>
        </form>

        <div class="login-link">
            Sudah memiliki akun? <a href="{{ route('login') }}">Masuk sekarang</a>
        </div>
        </div>
    </div>

    <script>
        // Ambil semua elemen
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const registerBtn = document.getElementById('registerBtn');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');

        // Domain yang diizinkan
        const allowedDomains = ['gmail.com', 'yahoo.com', 'outlook.com'];

        // State validasi
        let isEmailValid = false;
        let isPasswordValid = false;

        // Fungsi validasi email
        function validateEmail() {
            const email = emailInput.value.trim();
            
            // Cek apakah kosong
            if (email === '') {
                emailInput.classList.add('is-invalid');
                emailError.textContent = 'Email tidak boleh kosong';
                emailError.classList.add('show');
                isEmailValid = false;
                return;
            }

            // Cek format email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                emailInput.classList.add('is-invalid');
                emailError.textContent = 'Username/Password incorrect';
                emailError.classList.add('show');
                isEmailValid = false;
                return;
            }

            // Cek domain
            const emailParts = email.split('@');
            if (emailParts.length === 2) {
                const domain = emailParts[1].toLowerCase();
                
                if (!allowedDomains.includes(domain)) {
                    emailInput.classList.add('is-invalid');
                    emailError.textContent = 'Username/Password incorrect';
                    emailError.classList.add('show');
                    isEmailValid = false;
                    return;
                }
            }

            // Jika semua validasi lolos
            emailInput.classList.remove('is-invalid');
            emailError.classList.remove('show');
            isEmailValid = true;
        }

        // Fungsi validasi password
        function validatePassword() {
            const password = passwordInput.value;
            
            if (password === '') {
                passwordInput.classList.add('is-invalid');
                passwordError.textContent = 'Password tidak boleh kosong';
                passwordError.classList.add('show');
                isPasswordValid = false;
            } else if (password.length < 8) {
                passwordInput.classList.add('is-invalid');
                passwordError.textContent = 'Password minimal 8 karakter';
                passwordError.classList.add('show');
                isPasswordValid = false;
            } else {
                passwordInput.classList.remove('is-invalid');
                passwordError.classList.remove('show');
                isPasswordValid = true;
            }
        }

        // Event listeners - validasi real-time saat mengetik
        emailInput.addEventListener('input', validateEmail);
        passwordInput.addEventListener('input', validatePassword);

        // Event listeners - validasi saat blur (keluar dari input)
        emailInput.addEventListener('blur', validateEmail);
        passwordInput.addEventListener('blur', validatePassword);

        // Validasi saat form submit
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            validateEmail();
            validatePassword();
            
            if (!isEmailValid || !isPasswordValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>