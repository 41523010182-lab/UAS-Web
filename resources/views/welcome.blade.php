<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sleepy Panda</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Poppins', sans-serif;
                background: #2B2F5C;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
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
                position: relative;
            }
            .container {
                width: 100%;
                padding: 2rem 1.5rem;
                text-align: center;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
            }
            .logo-container {
                margin-bottom: 3rem;
            }
            .panda-icon {
                width: 100px;
                height: auto;
                margin-bottom: 1rem;
            }
            .brand-name {
                font-size: 1.75rem;
                font-weight: 400;
                color: white;
                letter-spacing: 0.5px;
            }
            .description {
                font-size: 0.875rem;
                font-weight: 300;
                color: rgba(255, 255, 255, 0.7);
                margin-bottom: 10.1rem;
                line-height: 1.6;
                max-width: px;
            }
            .button-container {
                width: 100%;
                max-width: 280px;
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }
            .button {
                display: block;
                width: 100%;
                padding: 0.875rem 1.5rem;
                border-radius: 8px;
                font-size: 0.938rem;
                font-weight: 500;
                text-decoration: none;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
                font-family: 'Poppins', sans-serif;
                letter-spacing: 0.3px;
            }
            .btn-masuk {
                background-color: #20B2AA;
                color: white;
                box-shadow: 0 4px 12px rgba(32, 178, 170, 0.3);
            }
            .btn-masuk:hover {
                background-color: #1A9B94;
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(32, 178, 170, 0.4);
            }
            .btn-daftar {
                background-color: white;
                color: #2B2F5C;
                box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
            }
            .btn-daftar:hover {
                background-color: #F8F8F8;
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(255, 255, 255, 0.3);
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
                .container {
                    padding: 2rem 1.5rem;
                }
                .logo-container {
                    margin-bottom: 2rem;
                }
                .panda-icon {
                    width: 80px;
                }
                .brand-name {
                    font-size: 1.5rem;
                }
                .description {
                    font-size: 0.813rem;
                    margin-bottom: 8rem;
                }
                .button-container {
                    max-width: 100%;
                }
            }

            @media (min-width: 481px) and (max-width: 768px) {
                .phone-frame {
                    max-width: 500px;
                    border-radius: 20px;
                }
                .container {
                    padding: 3rem 2rem;
                }
                .panda-icon {
                    width: 120px;
                }
                .brand-name {
                    font-size: 2rem;
                }
                .description {
                    font-size: 1rem;
                    max-width: 400px;
                }
                .button-container {
                    max-width: 350px;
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
                .container {
                    padding: 4rem 3rem;
                }
                .logo-container {
                    margin-bottom: 4rem;
                }
                .panda-icon {
                    width: 140px;
                }
                .brand-name {
                    font-size: 2.5rem;
                }
                .description {
                    font-size: 1.125rem;
                    max-width: 500px;
                    margin-bottom: 12rem;
                }
                .button-container {
                    max-width: 400px;
                }
                .button {
                    padding: 1rem 2rem;
                    font-size: 1.063rem;
                }
            }
        </style>
    </head>
    <body>
        <div class="phone-frame">
            <div class="container">
                <div class="logo-container">
                    <img src="{{ asset('images/panda-icon.png') }}" alt="Sleepy Panda" class="panda-icon">
                    <h1 class="brand-name">Sleepy Panda</h1>
                </div>
                
                <p class="description">
                    Mulai dengan masuk atau mendaftar untuk melihat analisa tidur mu
                </p>
                
                <div class="button-container">
                    <a href="{{ route('login') }}" class="button btn-masuk">Masuk</a>
                    <a href="{{ route('register') }}" class="button btn-daftar">Daftar</a>
                </div>
            </div>
        </div>
    </body>
</html>
