<!doctype html>
<html lang="en"><!-- [Head] start -->

<head>
    <title>Register</title><!-- [Meta] -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=0,minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Dashboardkit is trending dashboard template made using Bootstrap 5 design framework. Dashboardkit is available in Bootstrap, React, CodeIgniter, Angular,  and .net Technologies.">
    <meta name="keywords" content="Bootstrap admin template, Dashboard UI Kit, Dashboard Template, Backend Panel, react dashboard, angular dashboard">
    <meta name="author" content="Codedthemes"><!-- [Favicon] icon -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Two+Tone" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="icon" href="<?= base_url('assets/images/logothumb.png') ?>" type="image/x-icon"><!-- [Google Font : Public Sans] icon -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@700..700&display=swap" rel="stylesheet"><!-- [phosphor Icons] https://phosphoricons.com/ -->
    <link rel="stylesheet" href="<?= base_url('assets/fonts/phosphor/duotone/style.css') ?>"><!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="<?= base_url('assets/fonts/tabler-icons.min.css') ?>"><!-- [Feather Icons] https://feathericons.com -->
    <link rel="stylesheet" href="<?= base_url('assets/fonts/feather.css') ?>"><!-- [Font Awesome Icons] https://fontawesome.com/icons -->
    <link rel="stylesheet" href="<?= base_url('assets/fonts/fontawesome.css') ?>"><!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="<?= base_url('assets/fonts/material.css') ?>"><!-- [Template CSS Files] -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>" id="main-style-link">
    <style>
        body {
            font-family: 'DM Sans', sans-serif;
        }

        .login-link {
            text-align: center;
            font-size: 13px;
            color: #2d5a2d;
            margin-top: 1.25rem;
        }

        .login-link a {
            color: #2d5a2d;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: border-color 0.15s;
        }

        .login-link a:hover {
            border-color: #2d5a2d;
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
    </style>
</head><!-- [Head] end --><!-- [Body] Start -->

<body data-pc-preset="preset-1" data-pc-sidebar-theme="dark" data-pc-header-theme="light" data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme="light"><!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="pc-loader">
            <div class="loader-fill"></div>
        </div>
    </div><!-- [ Pre-loader ] End -->
    <div class="auth-main v1">
        <div class="bg-overlay bg-success"></div>
        <div class="auth-wrapper">
            <div>
                <div class="card mx-1 my-2">
                    <div class="card-body"><img src="<?= base_url('assets/images/logoutamacf.png') ?>" alt="" class="img-fluid mb-2 img-logo align-items-center" style="width: 250px; height: 60px;">
                        <h4 class="mb-2 f-w-300">Register</h4>
                        <?= validation_list_errors() ?>
                        <form action="<?= base_url('proses_register') ?>" method="POST">
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i data-feather="user"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Username" required>
                            </div>

                            <div class="input-group mb-2">
                                <span class="input-group-text"><i data-feather="user"></i></span>
                                <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Pelanggan" required>
                            </div>

                            <div class="input-group mb-2">
                                <span class="input-group-text"><i data-feather="phone"></i></span>
                                <input type="text" name="no_hp" class="form-control" placeholder="Nomor HP">
                            </div>

                            <div class="input-group mb-2">
                                <span class="input-group-text"><i data-feather="home"></i></span>
                                <textarea name="alamat" class="form-control" placeholder="Alamat"></textarea>
                            </div>

                            <div class="input-group mb-2">
                                <span class="input-group-text"><i data-feather="lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Password" required>
                            </div>

                            <div class="input-group mb-2">
                                <span class="input-group-text"><i data-feather="lock"></i></span>
                                <input type="password" name="ulang_password" class="form-control" placeholder="Ulangi Password" required>
                            </div>

                            <button type="submit" class="btn btn-success btn-block mb-2">Register</button>

                            <p class="mb-2">Sudah punya akun? <a href="<?= base_url('login') ?>" class="login-link">Login</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div><!-- [ Main Content ] end --><!-- Required Js -->
        <div id="loader" style="display:none; position:fixed; inset:0; background:rgba(255,255,255,0.7); z-index:9999; align-items:center; justify-content:center;">
            <div class="loader"></div>
        </div>
        <script src="<?= base_url('assets/js/plugins/popper.min.js') ?>"></script>
        <script src="<?= base_url('assets/js/plugins/simplebar.min.js') ?>"></script>
        <script src="<?= base_url('assets/js/plugins/bootstrap.min.js') ?>"></script>
        <script src="<?= base_url('assets/js/fonts/custom-font.js') ?>"></script>
        <script src="<?= base_url('assets/js/pcoded.js') ?>"></script>
        <script src="<?= base_url('assets/js/plugins/feather.min.js') ?>"></script>
        <script>
            layout_change('light');
        </script>
        <script>
            layout_sidebar_change('dark');
        </script><!-- --------------------- -->
        <script>
            layout_sidebar_change('dark');
        </script><!-- --------------------- -->
        <script>
            change_box_container('false');
        </script>
        <script>
            layout_caption_change('true');
        </script>
        <script>
            layout_rtl_change('false');
        </script>
        <script>
            preset_change('preset-1');
        </script>
        <script>
            document.querySelector('form').addEventListener('submit', function() {
                const loaderWrapper = document.getElementById('loader');
                loaderWrapper.style.display = 'flex';
            });
        </script>
</body><!-- [Body] end -->

</html>