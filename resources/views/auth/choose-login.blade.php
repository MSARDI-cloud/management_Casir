
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bakso Kisaran - Pilih Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #EAF4E8, #F7FBF6);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            color: #285333;
        }

        .container {
            width: 100%;
            max-width: 1000px;
            background: #FFFFFF;
            border-radius: 24px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 0.85fr 1.15fr;
            box-shadow: 0 15px 45px rgba(40, 83, 51, 0.12);
        }

        .welcome-section {
            background: linear-gradient(145deg, #78AD78, #568B5A);
            color: #FFFFFF;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before,
        .welcome-section::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }

        .welcome-section::before {
            width: 250px;
            height: 250px;
            top: -90px;
            right: -100px;
        }

        .welcome-section::after {
            width: 180px;
            height: 180px;
            bottom: -70px;
            left: -60px;
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: #FFFFFF;
            color: #568B5A;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
        }

        .welcome-section h1 {
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .welcome-section p {
            font-size: 14px;
            line-height: 1.8;
            color: #F0F8EF;
            position: relative;
            z-index: 1;
        }

        .welcome-footer {
            margin-top: 55px;
            font-size: 12px;
            color: #E4F2E2;
            position: relative;
            z-index: 1;
        }

        .login-section {
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            margin-bottom: 25px;
        }

        .login-heading h2 {
            font-size: 25px;
            color: #285333;
            margin-bottom: 9px;
        }

        .login-heading p {
            font-size: 14px;
            color: #78927A;
            line-height: 1.6;
        }

        .login-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 18px;
            margin-bottom: 14px;
            border: 1px solid #DCE9D9;
            border-radius: 16px;
            text-decoration: none;
            background: #FFFFFF;
            transition: all 0.25s ease;
        }

        .login-card:hover {
            border-color: #78AD78;
            background: #F7FBF6;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(40, 83, 51, 0.09);
        }

        .card-icon {
            min-width: 53px;
            height: 53px;
            border-radius: 14px;
            background: #EAF4E8;
            color: #568B5A;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-icon svg {
            width: 27px;
            height: 27px;
        }

        .card-content {
            flex: 1;
        }

        .card-content h3 {
            font-size: 16px;
            color: #285333;
            margin-bottom: 5px;
        }

        .card-content p {
            font-size: 12px;
            color: #78927A;
            line-height: 1.5;
        }

        .card-arrow {
            font-size: 23px;
            color: #78AD78;
            font-weight: 600;
        }

        .login-note {
            margin-top: 5px;
            padding: 13px 15px;
            background: #F7FBF6;
            border-radius: 10px;
            color: #66816A;
            font-size: 12px;
            line-height: 1.6;
            text-align: center;
        }

        .copyright {
            margin-top: 22px;
            text-align: center;
            font-size: 11px;
            color: #9AAA9A;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .container {
                max-width: 430px;
                grid-template-columns: 1fr;
            }

            .welcome-section {
                padding: 30px;
            }

            .welcome-section h1 {
                font-size: 25px;
            }

            .brand-icon {
                width: 55px;
                height: 55px;
                margin-bottom: 18px;
            }

            .welcome-footer {
                margin-top: 22px;
            }

            .login-section {
                padding: 30px 22px;
            }

            .login-heading h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- BAGIAN SAMBUTAN -->
        <div class="welcome-section">

            <div class="brand-icon">BK</div>

            <h1>BAKSO KISARAN</h1>

            <p>
                Selamat datang di Sistem Informasi
                Manajemen Bakso Kisaran.
                Kelola pesanan, pembayaran, dan
                operasional dengan lebih mudah.
            </p>

            <div class="welcome-footer">
                Sistem Manajemen Bakso Kisaran
            </div>

        </div>

        <!-- BAGIAN PILIH LOGIN -->
        <div class="login-section">

            <div class="login-heading">
                <h2>Selamat Datang!</h2>
                <p>
                    Silakan pilih jenis akun untuk
                    melanjutkan ke halaman login.
                </p>
            </div>

            <!-- LOGIN ADMIN -->
            <a href="{{ route('login.admin') }}" class="login-card">

                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                        <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.7 2.94-.09-.03a1.7 1.7 0 0 0-1.85.48l-.06.07h-3.4l-.06-.07a1.7 1.7 0 0 0-1.85-.48l-.09.03L9 16.94l.06-.06A1.7 1.7 0 0 0 9.4 15l-.02-.09-2.94-1.7.03-.09a1.7 1.7 0 0 0-.48-1.85l-.07-.06V7.8l.07-.06a1.7 1.7 0 0 0 .48-1.85l-.03-.09 2.94-1.7.09.03a1.7 1.7 0 0 0 1.85-.48l.06-.07h3.4l.06.07a1.7 1.7 0 0 0 1.85.48l.09-.03 1.7 2.94-.06.06A1.7 1.7 0 0 0 19.4 9l.02.09 2.94 1.7-.03.09a1.7 1.7 0 0 0-.48 1.85l.03.09-2.94 1.7-.09-.03"/>
                    </svg>
                </div>

                <div class="card-content">
                    <h3>Login Admin</h3>
                    <p>Kelola menu, kategori, pengguna, dan laporan.</p>
                </div>

                <div class="card-arrow">›</div>

            </a>

            <!-- LOGIN KASIR -->
            <a href="{{ route('login.kasir') }}" class="login-card">

                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M7 8h10M7 12h4M7 16h2"/>
                        <path d="M15 14h3v3h-3z"/>
                    </svg>
                </div>

                <div class="card-content">
                    <h3>Login Kasir</h3>
                    <p>Kelola pesanan, transaksi, dan pembayaran.</p>
                </div>

                <div class="card-arrow">›</div>

            </a>

            <!-- LOGIN DAPUR -->
            <a href="{{ route('login.dapur') }}" class="login-card">

                <div class="card-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 13a6 6 0 0 1 12 0v2H6v-2Z"/>
                        <path d="M4 18h16M8 15v3M16 15v3"/>
                        <path d="M9 5c-1-1 1-2 0-3M15 5c-1-1 1-2 0-3"/>
                    </svg>
                </div>

                <div class="card-content">
                    <h3>Login Dapur</h3>
                    <p>Lihat pesanan dan perbarui status proses pesanan.</p>
                </div>

                <div class="card-arrow">›</div>

            </a>

            <div class="login-note">
                Pastikan Anda memilih akses sesuai
                dengan akun yang dimiliki.
            </div>

            <div class="copyright">
                © {{ date('Y') }} Bakso Kisaran. All Rights Reserved.
            </div>

        </div>

    </div>

</body>
</html>
