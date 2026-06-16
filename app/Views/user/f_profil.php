<!doctype html>
<html lang="id">

<head>
    <title>Profil Saya</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-w: 270px;
            --header-h: 68px;
            --blue-50: #e8f4ff;
            --blue-100: #c8e3ff;
            --blue-500: #2b82ef;
            --blue-600: #1a6ed4;
            --blue-700: #1558ab;
            --blue-900: #0a2c60;
            --teal-50: #e2f8f3;
            --teal-500: #0ea97a;
            --teal-700: #07744f;
            --amber-50: #fff7e6;
            --amber-500: #f59c0a;
            --red-50: #fef1f1;
            --red-500: #dc3545;
            --red-700: #a32d2d;
            --neutral-50: #f7f8fa;
            --neutral-100: #eef0f4;
            --neutral-200: #dde1e9;
            --neutral-400: #9aa0ad;
            --neutral-600: #59616e;
            --neutral-800: #252932;
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,.07), 0 2px 6px rgba(0,0,0,.05);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--neutral-50);
            color: var(--neutral-800);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--blue-900);
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow: hidden;
        }
        .sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 40% at 10% 15%, rgba(43,130,239,.18) 0%, transparent 70%),
                radial-gradient(ellipse 50% 60% at 90% 80%, rgba(124,92,219,.12) 0%, transparent 70%);
            pointer-events: none;
        }
        .sidebar-brand {
            padding: 22px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            flex-shrink: 0;
            position: relative;
        }
        .brand-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .brand-name { font-family: 'Playfair Display', serif; font-size: 22px; color: white; letter-spacing: -.3px; }
        .brand-tag  { font-size: 10px; color: rgba(255,255,255,.45); letter-spacing: 1.5px; font-weight: 500; margin-top: -2px; }

        .sidebar-scroll {
            flex: 1; overflow-y: auto; scrollbar-width: none;
            padding: 12px 0 20px; position: relative;
        }
        .sidebar-scroll::-webkit-scrollbar { display: none; }

        .nav-section-label {
            font-size: 10px; font-weight: 600; letter-spacing: 1.8px;
            color: rgba(255,255,255,.3); padding: 16px 24px 6px;
        }
        .nav-item { margin: 2px 12px; border-radius: var(--radius-sm); overflow: hidden; }
        .nav-link {
            display: flex; align-items: center; gap: 12px; padding: 11px 14px;
            color: rgba(255,255,255,.65); text-decoration: none;
            font-size: 14px; font-weight: 400; border-radius: var(--radius-sm); transition: all .2s;
        }
        .nav-link:hover  { background: rgba(255,255,255,.07); color: rgba(255,255,255,.9); }
        .nav-link.active { background: rgba(43,130,239,.25); color: #7dbeff; font-weight: 500; }
        .nav-link.active .nav-icon { color: #7dbeff; }
        .nav-icon { font-size: 17px; width: 20px; text-align: center; flex-shrink: 0; }

        .sidebar-footer {
            padding: 16px; border-top: 1px solid rgba(255,255,255,.08);
            flex-shrink: 0; position: relative;
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: var(--radius-sm);
            background: rgba(255,255,255,.06);
        }
        .sidebar-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--blue-500); display: flex;
            align-items: center; justify-content: center;
            font-size: 13px; font-weight: 600; color: white; flex-shrink: 0;
        }
        .sidebar-user-name { font-size: 13px; font-weight: 500; color: rgba(255,255,255,.85); }
        .sidebar-user-role { font-size: 11px; color: rgba(255,255,255,.4); }

        /* ── TOPBAR ── */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0;
            height: var(--header-h);
            background: rgba(247,248,250,.85);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--neutral-200);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px; z-index: 90;
        }
        .topbar-left  { display: flex; align-items: center; gap: 14px; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .menu-btn {
            display: none; background: none; border: none;
            font-size: 20px; color: var(--neutral-600); cursor: pointer;
            padding: 6px; border-radius: var(--radius-sm);
        }
        .topbar-greeting { font-size: 15px; font-weight: 500; color: var(--neutral-800); }
        .topbar-greeting span { color: var(--blue-600); }
        .icon-btn {
            width: 36px; height: 36px; border: 1px solid var(--neutral-200);
            background: white; border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: var(--neutral-600);
            cursor: pointer; text-decoration: none; transition: all .2s;
        }
        .icon-btn:hover { border-color: var(--neutral-400); color: var(--neutral-800); }
        .header-profile {
            display: flex; align-items: center; gap: 10px;
            padding: 6px 12px 6px 6px; background: white;
            border: 1px solid var(--neutral-200); border-radius: 40px;
            cursor: pointer; text-decoration: none; position: relative;
        }
        .header-avatar { width: 30px; height: 30px; border-radius: 50%; object-fit: cover; }
        .header-name { font-size: 13px; font-weight: 500; color: var(--neutral-800); }

        /* ── MAIN ── */
        .main {
            margin-left: var(--sidebar-w);
            margin-top: var(--header-h);
            padding: 28px;
            min-height: calc(100vh - var(--header-h));
        }

        /* ── PROFILE LAYOUT ── */
        .profile-container { max-width: 800px; margin: 0 auto; }

        .profile-card {
            background: white;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-lg);
            overflow: hidden;
            margin-bottom: 24px;
        }
        .profile-header {
            padding: 32px 32px 24px;
            text-align: center;
            background: linear-gradient(135deg, var(--blue-50) 0%, white 100%);
            border-bottom: 1px solid var(--neutral-200);
        }
        .profile-avatar-large {
            width: 100px; height: 100px; border-radius: 50%;
            background: linear-gradient(135deg, var(--blue-500), #5e9fff);
            display: flex; align-items: center; justify-content: center;
            font-size: 40px; color: white; margin: 0 auto 16px;
            font-family: 'Playfair Display', serif; font-weight: 700;
        }
        .profile-name-large { font-size: 24px; font-weight: 600; color: var(--neutral-800); margin-bottom: 4px; }
        .profile-role-large { font-size: 14px; color: var(--neutral-400); }
        .profile-body { padding: 32px; }

        /* ── FORM ── */
        .form-group { margin-bottom: 24px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--neutral-600); margin-bottom: 8px; }
        .form-label i { margin-right: 6px; color: var(--blue-500); }
        .form-control {
            width: 100%; padding: 10px 14px;
            border: 1px solid var(--neutral-200);
            border-radius: var(--radius-md);
            font-size: 14px; font-family: 'DM Sans', sans-serif; transition: all .2s;
        }
        .form-control:focus {
            outline: none; border-color: var(--blue-500);
            box-shadow: 0 0 0 3px rgba(43,130,239,.1);
        }
        .form-control.is-invalid { border-color: var(--red-500); }
        .invalid-feedback { font-size: 12px; color: var(--red-500); margin-top: 6px; }
        .form-text { font-size: 12px; color: var(--neutral-400); margin-top: 6px; }

        .section-divider { margin: 32px 0 24px; border-top: 1px solid var(--neutral-200); }
        .section-title {
            font-size: 18px; font-weight: 600; color: var(--neutral-800);
            margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
        }

        /* ── ALERTS ── */
        .alert {
            border-radius: var(--radius-md); padding: 12px 18px;
            font-size: 14px; margin-bottom: 24px;
            display: flex; align-items: center; gap: 10px;
        }
        .alert-success {
            background: var(--teal-50);
            border: 1px solid rgba(14,169,122,.2);
            border-left: 3px solid var(--teal-500);
            color: var(--teal-700);
        }
        .alert-danger {
            background: var(--red-50);
            border: 1px solid rgba(220,53,69,.2);
            border-left: 3px solid var(--red-500);
            color: var(--red-700);
        }

        /* ── BUTTONS ── */
        .btn-save {
            background: var(--blue-600); color: white; border: none;
            padding: 12px 28px; border-radius: var(--radius-md);
            font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-save:hover { background: var(--blue-700); transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .btn-secondary {
            background: var(--neutral-100); color: var(--neutral-600); border: none;
            padding: 12px 28px; border-radius: var(--radius-md);
            font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s;
            display: inline-flex; align-items: center; gap: 8px; text-decoration: none;
        }
        .btn-secondary:hover { background: var(--neutral-200); }

        /* ── FOOTER ── */
        .footer {
            margin-left: var(--sidebar-w);
            border-top: 1px solid var(--neutral-200);
            background: white; padding: 14px 28px;
            font-size: 13px; color: var(--neutral-400);
            display: flex; align-items: center; justify-content: space-between;
        }

        .loader {
            width: 50px;
            aspect-ratio: 1;
            --_c: no-repeat radial-gradient(farthest-side, #121a87 92%, #0000);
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

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-270px); width: 270px; transition: transform .3s ease; }
            .sidebar.open { transform: translateX(0); }
            .topbar { left: 0; }
            .menu-btn { display: flex; }
            .main { margin-left: 0; padding: 18px; }
            .footer { margin-left: 0; }
            .profile-body { padding: 20px; }
            :root { --sidebar-w: 0px; }
        }
    </style>
</head>

<body>
<?php
    // Hitung initials di view — controller hanya kirim $user dan $title
    $namaPelanggan = $user['nama_pelanggan'] ?? 'U';
    $initials      = strtoupper(mb_substr($namaPelanggan, 0, 1));

    // Kumpulkan errors dari session (dikirim via with('errors', ...) di controller)
    $errors = session('errors') ?? [];
?>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <a href="<?= base_url('') ?>" class="brand-logo">
                <img src="<?= base_url('assets/images/logo/logobirucf.png') ?>" alt="logo" style="width:50px;">
                <div>
                    <div class="brand-name">Cleanify</div>
                    <div class="brand-tag">CLEANING SERVICE</div>
                </div>
            </a>
        </div>

        <div class="sidebar-scroll">
            <div class="nav-section-label">MENU UTAMA</div>
            <div class="nav-item">
                <a href="<?= base_url('dashboardpelanggan') ?>" class="nav-link">
                    <i class="bi bi-grid-1x2-fill nav-icon"></i> Dashboard
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('services') ?>" class="nav-link">
                    <i class="bi bi-stars nav-icon"></i> Daftar Layanan
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('bookings') ?>" class="nav-link">
                    <i class="bi bi-calendar3 nav-icon"></i> Booking Saya
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('ratings') ?>" class="nav-link">
                    <i class="bi bi-star-half nav-icon"></i> Review Saya
                </a>
            </div>

            <div class="nav-section-label">AKUN</div>
            <div class="nav-item">
                <a href="<?= base_url('profil') ?>" class="nav-link active">
                    <i class="bi bi-person nav-icon"></i> Profil Saya
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('logout') ?>" class="nav-link">
                    <i class="bi bi-box-arrow-left nav-icon"></i> Logout
                </a>
            </div>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar"><?= $initials ?></div>
                <div>
                    <div class="sidebar-user-name"><?= esc($namaPelanggan) ?></div>
                    <div class="sidebar-user-role">Pelanggan</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-btn" id="menu-btn" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-greeting">
                Profil, <span><?= esc($namaPelanggan) ?></span>
            </div>
        </div>
        <div class="topbar-right">
            <a href="<?= base_url('bookings') ?>" class="icon-btn" title="Booking Saya">
                <i class="bi bi-calendar3"></i>
            </a>
            <a href="#" class="icon-btn" title="Notifikasi">
                <i class="bi bi-bell"></i>
            </a>
            <a href="<?= base_url('profil') ?>" class="header-profile">
                <img src=""
                    alt="<?= esc($namaPelanggan) ?>"
                    class="header-avatar"
                    onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($namaPelanggan) ?>&background=1a6ed4&color=fff&size=60'">
                <span class="header-name"><?= esc($namaPelanggan) ?></span>
                <i class="bi bi-chevron-down" style="font-size:11px;color:var(--neutral-400);"></i>
            </a>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main">
        <div class="profile-container">

            <!-- Flash: sukses -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <!-- Flash: error umum -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Profile Card -->
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar-large"><?= $initials ?></div>
                    <div class="profile-name-large"><?= esc($user['nama_pelanggan']) ?></div>
                    <div class="profile-role-large">Pelanggan Cleanify</div>
                </div>

                <div class="profile-body">
                    <form action="<?= base_url('updateprofil') ?>" method="POST">
                        <?= csrf_field() ?>

                        <!-- INFORMASI DASAR -->
                        <div class="section-title">
                            <i class="bi bi-person-badge"></i>
                            Informasi Dasar
                        </div>

                        <!-- Username -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-person-circle"></i>Username
                            </label>
                            <input type="text"
                                class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                                name="username"
                                value="<?= old('username', esc($user['username'] ?? '')) ?>">
                            <?php if (isset($errors['username'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['username']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-person"></i>Nama Lengkap
                            </label>
                            <input type="text"
                                class="form-control <?= isset($errors['nama_pelanggan']) ? 'is-invalid' : '' ?>"
                                name="nama_pelanggan"
                                value="<?= old('nama_pelanggan', esc($user['nama_pelanggan'] ?? '')) ?>"
                                required>
                            <?php if (isset($errors['nama_pelanggan'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['nama_pelanggan']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-house-door-fill"></i>Alamat
                            </label>
                            <textarea
                                class="form-control <?= isset($errors['alamat']) ? 'is-invalid' : '' ?>"
                                name="alamat"
                                rows="3"
                                required><?= old('alamat', esc($user['alamat'] ?? '')) ?></textarea>
                            <?php if (isset($errors['alamat'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['alamat']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Nomor HP -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-telephone"></i>Nomor Telepon
                            </label>
                            <input type="tel"
                                class="form-control <?= isset($errors['no_hp']) ? 'is-invalid' : '' ?>"
                                name="no_hp"
                                value="<?= old('no_hp', esc($user['no_hp'] ?? '')) ?>"
                                placeholder="081234567890">
                            <?php if (isset($errors['no_hp'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['no_hp']) ?></div>
                            <?php endif; ?>
                            <div class="form-text">Nomor telepon aktif untuk keperluan konfirmasi booking</div>
                        </div>

                        <div class="section-divider"></div>

                        <!-- KEAMANAN AKUN -->
                        <div class="section-title">
                            <i class="bi bi-shield-lock"></i>
                            Keamanan Akun
                        </div>

                        <!-- Password Baru -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-key"></i>Password Baru
                            </label>
                            <input type="password"
                                class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                name="password"
                                placeholder="Kosongkan jika tidak ingin mengubah password">
                            <?php if (isset($errors['password'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['password']) ?></div>
                            <?php endif; ?>
                            <div class="form-text">Minimal 6 karakter</div>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-repeat"></i>Konfirmasi Password Baru
                            </label>
                            <input type="password"
                                class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                name="confirm_password"
                                placeholder="Ketik ulang password baru">
                            <?php if (isset($errors['confirm_password'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['confirm_password']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div style="display:flex; gap:12px; margin-top:32px;">
                            <button type="submit" class="btn-save">
                                <i class="bi bi-check-lg"></i>Simpan Perubahan
                            </button>
                            <a href="<?= base_url('dashboardpelanggan') ?>" class="btn-secondary">
                                <i class="bi bi-arrow-left"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Akun -->
            <div class="profile-card">
                <div class="profile-body">
                    <div class="section-title">
                        <i class="bi bi-info-circle"></i>
                        Informasi Akun
                    </div>
                    <div style="display:grid; gap:12px;">
                        <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--neutral-100);">
                            <span style="color:var(--neutral-600);">ID Pelanggan</span>
                            <span style="font-weight:500;">#<?= esc($user['id_pelanggan']) ?></span>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--neutral-100);">
                            <span style="color:var(--neutral-600);">Bergabung Sejak</span>
                            <span style="font-weight:500;">
                                <?= date('d F Y', strtotime($user['created_at'] ?? 'now')) ?></span>
                            </span>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding:8px 0;">
                            <span style="color:var(--neutral-600);">Status Akun</span>
                            <span style="background:var(--teal-50); color:var(--teal-700);
                                         padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600;">
                                Aktif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /profile-container -->
    </main>

    <footer class="footer">
        <span>© 2026 Cleanify</span>
    </footer>

    <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div class="loader"></div>
    </div>

    <script>
        document.getElementById('menu-btn')?.addEventListener('click', function () {
            document.getElementById('sidebar')?.classList.toggle('open');
        });

        document.querySelectorAll('a[href]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                // Abaikan anchor link dan javascript:void
                if (!href || href.startsWith('#') || href.startsWith('javascript')) return;
                document.getElementById('loader').style.display = 'flex';
            });
        });
    </script>
</body>
</html>