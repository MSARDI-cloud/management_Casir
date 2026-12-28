
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Dapur - Bakso Kisaran</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #EAF4E8, #F7FBF6);
        }

        .login-card {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .input-field {
            transition: all 0.2s ease;
        }

        .input-field:focus {
            border-color: #78AD78;
            box-shadow: 0 0 0 3px rgba(120, 173, 120, 0.15);
            outline: none;
        }

        .login-button {
            transition: all 0.2s ease;
        }

        .login-button:hover {
            background: #568B5A;
            transform: translateY(-1px);
        }
    </style>
</head>

<body class="flex min-h-screen items-center justify-center px-4 py-8">

    <div class="login-card w-full max-w-md rounded-3xl border border-[#DCE9D9] bg-white p-8 shadow-xl sm:p-10">

        <!-- LOGO DAN JUDUL -->
        <div class="mb-8 text-center">

            <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#78AD78] text-2xl font-extrabold text-white shadow-lg">
                BK
            </div>

            <h1 class="text-2xl font-extrabold tracking-wide text-[#285333]">
                BAKSO KISARAN
            </h1>

            <div class="mx-auto mt-3 h-1 w-12 rounded-full bg-[#78AD78]"></div>

            <h2 class="mt-5 text-xl font-bold text-[#285333]">
                Login Petugas Dapur
            </h2>

            <p class="mt-2 text-sm text-[#78927A]">
                Silakan masuk menggunakan akun Petugas Dapur Anda.
            </p>

        </div>

        <!-- PESAN ERROR -->
        @if ($errors->any())
            <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v4m0 4h.01M10.3 3.9 2.8 17.5A2 2 0 0 0 4.5 20.5h15a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                </svg>

                <span>{{ $errors->first() }}</span>

            </div>
        @endif

        <!-- FORM LOGIN -->
        <form action="{{ route('dapur.login.process') }}" method="POST">
            @csrf

            <!-- EMAIL -->
            <div class="mb-5">

                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Email Petugas Dapur
                </label>

                <div class="relative">

                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#78927A]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 7l9 6 9-6M5 19h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2Z"/>
                        </svg>
                    </div>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        class="input-field w-full rounded-xl border border-[#DCE9D9] bg-[#F7FBF6] py-3.5 pl-12 pr-4 text-sm text-[#285333]"
                        placeholder="Masukkan email Petugas Dapur">

                </div>

            </div>

            <!-- PASSWORD -->
            <div class="mb-7">

                <label class="mb-2 block text-sm font-semibold text-[#285333]">
                    Password
                </label>

                <div class="relative">

                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#78927A]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M7 10V7a5 5 0 0 1 10 0v3m-12 0h14v11H5V10Z"/>
                        </svg>
                    </div>

                    <input
                        type="password"
                        id="dapurPassword"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="input-field w-full rounded-xl border border-[#DCE9D9] bg-[#F7FBF6] py-3.5 pl-12 pr-12 text-sm text-[#285333]"
                        placeholder="Masukkan password">

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 flex items-center px-4 text-[#78927A] hover:text-[#285333]"
                        aria-label="Tampilkan atau sembunyikan password">

                        <svg id="eyeIcon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                    </button>

                </div>

            </div>

            <!-- TOMBOL LOGIN -->
            <button
                type="submit"
                class="login-button w-full rounded-xl bg-[#78AD78] px-4 py-3.5 font-bold text-white shadow-md">
                Masuk sebagai Petugas Dapur
            </button>

        </form>

        <!-- KEMBALI -->
        <div class="mt-7 text-center">

            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#568B5A] transition hover:text-[#285333]">

                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 18l-6-6 6-6M9 12h12"/>
                </svg>

                Kembali ke pilihan login

            </a>

        </div>

        <!-- COPYRIGHT -->
        <div class="mt-8 border-t border-[#DCE9D9] pt-5 text-center text-xs text-[#9AAA9A]">
            © {{ date('Y') }} Bakso Kisaran. All Rights Reserved.
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('dapurPassword');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {
                password.type = 'text';

                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9.9 5.2A10.5 10.5 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8M6.2 6.2C3.5 8.1 2 12 2 12s3.5 7 10 7a10 10 0 0 0 3.8-.7"/>
                `;
            } else {
                password.type = 'password';

                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        }
    </script>

</body>
</html>
