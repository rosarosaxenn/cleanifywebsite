<!doctype html>
<html lang="id">

<head>
    <title>Login</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=0,minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= base_url('assets/fonts/feather.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/fonts/fontawesome.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" id="main-style-link">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f0ede8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -120px;
            right: -120px;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, #d4c9b8 0%, transparent 70%);
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, #c8d4c0 0%, transparent 70%);
            pointer-events: none;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 720px;
            padding: 1.5rem;
        }

        .login-card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, .06), 0 20px 60px -10px rgba(0, 0, 0, .14);
            animation: fadeUp 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* LEFT PANEL */
        .panel-left {
            background: #1a2e1a;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2.5rem;
            overflow: hidden;
        }

        .panel-left-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.35;
        }

        .panel-left-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top,
                    rgba(12, 28, 12, 0.95) 0%,
                    rgba(12, 28, 12, 0.4) 50%,
                    rgba(12, 28, 12, 0.1) 100%);
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 100px;
            padding: 6px 14px;
            margin-bottom: 1.5rem;
        }

        .brand-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #7ec87e;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.4;
            }
        }

        .brand-badge span {
            color: rgba(255, 255, 255, 0.85);
            font-size: 11.5px;
            font-weight: 500;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .panel-left h2 {
            font-family: 'Instrument Serif', serif;
            font-size: 2rem;
            font-weight: 400;
            color: #ffffff;
            line-height: 1.25;
            margin-bottom: 0.75rem;
        }

        .panel-left h2 em {
            color: #a8d4a8;
            font-style: italic;
        }

        .panel-left p {
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.5);
            line-height: 1.6;
            max-width: 260px;
        }

        .dots-pattern {
            position: absolute;
            top: 2rem;
            right: 2rem;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 7px;
            opacity: 0.2;
        }

        .dots-pattern span {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: #fff;
            display: block;
        }

        /* RIGHT PANEL */
        .panel-right {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-wrap {
            margin-bottom: 2rem;
        }

        .logo-wrap img {
            height: 70px;
            width: auto;
            object-fit: contain;
        }

        .form-header {
            margin-bottom: 1.2rem;
        }

        .form-header h1 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.3rem;
            letter-spacing: -0.02em;
        }

        .form-header p {
            font-size: 13.5px;
            color: #6b7280;
        }

        .alert {
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-danger {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }

        .alert-success {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .field-group {
            margin-bottom: 0.5rem;
        }

        .field-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
            letter-spacing: 0.01em;
        }

        .field-input-wrap {
            position: relative;
        }

        .field-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            display: flex;
            align-items: center;
            pointer-events: none;
        }

        .field-input {
            width: 100%;
            height: 30px;
            padding: 0 14px 0 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            color: #111827;
            background: #f9fafb;
            outline: none;
            transition: border-color 0.18s, background 0.18s, box-shadow 0.18s;
        }

        .field-input::placeholder {
            color: #9ca3af;
        }

        .field-input:hover {
            border-color: #d1d5db;
            background: #fff;
        }

        .field-input:focus {
            border-color: #3d6e3d;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(61, 110, 61, 0.12);
        }

        .field-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            display: flex;
            align-items: center;
            padding: 4px;
            border-radius: 4px;
            transition: color 0.15s;
        }

        .field-toggle:hover {
            color: #4b5563;
        }

        .btn-login {
            font-family: 'DM Sans', sans-serif;
            margin-top: 15px;
            width: 100%;
            height: 30px;
            background: #25b125;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.01em;
            transition: background 0.18s, transform 0.1s, box-shadow 0.18s;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover {
            background: #234723;
            box-shadow: 0 4px 16px rgba(26, 58, 26, 0.25);
        }

        .btn-login:active {
            transform: scale(0.99);
        }

        .register-link {
            text-align: center;
            font-size: 13px;
            color: #6b7280;
            margin-top: 1.25rem;
        }

        .register-link a {
            color: #2d5a2d;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: border-color 0.15s;
        }

        .register-link a:hover {
            border-color: #2d5a2d;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 1.25rem 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f0ede8;
        }

        .divider span {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            color: #d1d5db;
            text-transform: uppercase;
        }

        /* HTML: <div class="loader"></div> */
        .loader {
            width: 50px;
            aspect-ratio: 1;
            --_c: no-repeat radial-gradient(farthest-side, #25b09b 92%, #0000);
            background:
                var(--_c) top,
                var(--_c) left,
                var(--_c) right,
                var(--_c) bottom;
            background-size: 12px 12px;
            animation: l7 1s infinite;
        }

        @keyframes l7 {
            to {
                transform: rotate(.5turn)
            }
        }

        @media (max-width: 640px) {
            .login-card {
                grid-template-columns: 1fr;
            }

            .panel-left {
                display: none;
            }

            .panel-right {
                padding: 2.5rem 2rem;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">

            <!-- LEFT PANEL -->
            <div class="panel-left">
                <img class="panel-left-img" src="<?= base_url('assets/images/piclogin.jpg') ?>" alt="">
                <div class="panel-left-overlay"></div>

                <div class="dots-pattern">
                    <?php for ($i = 0; $i < 25; $i++): ?><span></span><?php endfor; ?>
                </div>

            </div>

            <!-- RIGHT PANEL -->
            <div class="panel-right">
                <div class="logo-wrap">
                    <img src="<?= base_url('assets/images/logoutamacf.png') ?>" alt="Logo">
                </div>

                <div class="form-header">
                    <h1>Masuk ke Akun</h1>
                    <p>Gunakan username dan password Anda untuk melanjutkan.</p>
                </div>

                <?= validation_list_errors() ?>

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('ceklogin') ?>" method="post" autocomplete="off">
                    <?= csrf_field(); ?>

                    <div class="field-group">
                        <label class="field-label" for="username">Username</label>
                        <div class="field-input-wrap">
                            <span class="field-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </span>
                            <input type="text" id="username" name="username" class="field-input" placeholder="Masukkan username" required autocomplete="username">
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="password">Password</label>
                        <div class="field-input-wrap">
                            <span class="field-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </span>
                            <input type="password" id="password" name="password" class="field-input" placeholder="Masukkan password" required autocomplete="current-password">
                            <button type="button" class="field-toggle" id="togglePassword" aria-label="Tampilkan password">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        Masuk Sekarang
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg>
                    </button>
                </form>

                <div class="divider"><span>atau</span></div>

                <p class="register-link">
                    Belum punya akun? <a href="<?= base_url('daftar') ?>">Daftar di sini</a>
                </p>
            </div>

        </div>
    </div>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>
    <script src="<?= base_url('assets/js/plugins/popper.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/plugins/simplebar.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/plugins/bootstrap.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/pcoded.js') ?>"></script>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        const eyeOpenSVG = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
        const eyeClosedSVG = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`;

        toggleBtn.addEventListener('click', function() {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.innerHTML = isPassword ? eyeClosedSVG : eyeOpenSVG;
        });

        document.querySelector('form').addEventListener('submit', function() {
            const loaderWrapper = document.getElementById('loader');
            loaderWrapper.style.display = 'flex';
        });
    </script>
</body>

</html>