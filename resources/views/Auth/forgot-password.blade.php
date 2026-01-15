    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sleepy Panda - Lupa Password</title>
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

            .forgot-container {
                width: 100%;
                padding: 40px;
            }

            .logo-section {
                text-align: center;
                margin-bottom: 30px;
            }

            .panda-icon {
                width: 80px;
                height: 80px;
                margin-bottom: 15px;
            }

            .brand-name {
                color: #ffffff;
                font-size: 24px;
                font-weight: 600;
                margin-bottom: 10px;
            }

            .welcome-text {
                color: rgba(255, 255, 255, 0.7);
                font-size: 14px;
                line-height: 1.6;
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
                margin-bottom: 15px;
                display: block;
                font-weight: 500;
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
                .forgot-container {
                    padding: 30px 25px;
                }
                .panda-icon {
                    width: 70px;
                    height: 70px;
                }
                .brand-name {
                    font-size: 20px;
                }
                .welcome-text {
                    font-size: 13px;
                }
            }

            @media (min-width: 481px) and (max-width: 768px) {
                .phone-frame {
                    max-width: 500px;
                    border-radius: 20px;
                }
                .forgot-container {
                    padding: 50px 45px;
                }
                .panda-icon {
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
                    padding: 14px 15px 14px 50px;
                    font-size: 15px;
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
                .forgot-container {
                    padding: 60px 50px;
                }
                .logo-section {
                    margin-bottom: 40px;
                }
                .panda-icon {
                    width: 110px;
                    height: 110px;
                }
                .brand-name {
                    font-size: 30px;
                }
                .welcome-text {
                    font-size: 17px;
                }
                .form-control {
                    padding: 15px 15px 15px 55px;
                    font-size: 16px;
                }
                .input-wrapper i {
                    font-size: 16px;
                    top: 15px;
                }
                .btn-submit,
                .btn-back {
                    padding: 16px;
                    font-size: 17px;
                }
            }
        </style>
    </head>
    <body>
        <div class="phone-frame">
            <div class="forgot-container">
            <div class="logo-section">
                <img src="{{ asset('images/panda-icon.png') }}" alt="Sleepy Panda" class="panda-icon">
                <div class="brand-name">Sleepy Panda</div>
                <p class="welcome-text">Mulai dengan masuk atau<br>mendaftar untuk melihat analisa<br>tidur mu</p>
            </div>

            @if (session('status'))
                <div class="success-message">
                    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        id="email" 
                        name="email" 
                        placeholder="Email"
                        value="{{ old('email') }}">
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-submit">Reset Password</button>
                
                <a href="{{ route('login') }}" class="btn btn-back">Kembali ke Login</a>
            </form>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>