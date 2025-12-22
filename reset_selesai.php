<?php
// reset_selesai.php - Halaman Berhasil Reset Password (SIMULASI)
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>E-Learning Darmajaya: Reset Password Berhasil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="icon" href="logo.png">

    <!-- Bootstrap 4.5 -->
    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />

    <style>
        :root {
            --nav: #007db5;
            --success: #28a745;
            --hover-blue: #0173a4;
        }

        body {
            background: #fff;
            font-family: Arial, Helvetica, sans-serif;
        }

        .navbar-custom {
            background: var(--nav);
            min-height: 80px;
        }

        .navbar-nav .nav-link {
            color: #fff !important;
            text-transform: uppercase;
            font-size: 14px;
            padding: 20px 15px;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .result-wrapper {
            max-width: 600px;
            margin: 80px auto;
        }

        .success-icon {
            font-size: 50px;
            color: var(--success);
        }

        footer {
            margin-top: 40px;
        }

        .footer-line {
            height: 4px;
            background: var(--nav);
        }

        .copyright {
            text-align: center;
            padding: 15px;
            color: #007db5;
            border-top: 1px solid #ddd;
        }
    </style>
</head>

<body>

    <!-- ================= NAVBAR (TETAP) ================= -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <a class="navbar-brand" href="#">
            <img src="logo-panjang.png" height="45" />
        </a>

        <button
            class="navbar-toggler"
            data-toggle="collapse"
            data-target="#navMenu">
            ☰
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown">Kategori</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Ilmu Komputer</a>
                        <a class="dropdown-item" href="#">Ekonomi & Bisnis</a>
                        <a class="dropdown-item" href="#">Desain, Hukum & Pariwisata</a>
                        <a class="dropdown-item" href="#">IBI</a>
                        <a class="dropdown-item" href="#">Kemahasiswaan</a>
                    </div>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown">Panduan Penggunaan</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Panduan Dosen</a>
                        <a class="dropdown-item" href="#">Panduan Mahasiswa</a>
                    </div>
                </li>

                <li class="nav-item"><a class="nav-link" href="#">Bantuan</a></li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown">Jadwal Ujian</a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Jadwal UTS</a>
                        <a class="dropdown-item" href="#">Jadwal UAS</a>
                    </div>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-toggle="dropdown">
                        Bahasa Indonesia (ID)
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#">Bahasa Indonesia</a>
                        <a class="dropdown-item" href="#">English</a>
                    </div>
                </li>
            </ul>

            <span class="navbar-text text-white">
                Anda belum login. <u><a href="https://lms.darmajaya.ac.id/login/index.php" style="text-decoration: none;">Masuk</a></u>
            </span>
        </div>
    </nav>

    <!-- ================= CONTENT ================= -->
    <div class="container result-wrapper">
        <div class="card shadow-sm">
            <div class="card-body text-center">

                <div class="success-icon mb-3">✔</div>

                <h4 class="mb-3">Pengaturan Ulang Password Berhasil</h4>

                <p>

                    Silakan gunakan password baru Anda untuk masuk ke sistem
                    E-Learning Darmajaya.
                </p>

                <p class="text-muted">
                    Jika Anda tidak merasa melakukan pengaturan ulang password,
                    segera hubungi Pusat Layanan & Keamanan Akun LMS Darmajaya.
                </p>

                <a
                    href="https://lms.darmajaya.ac.id/login/index.php"
                    class="btn btn-primary mt-3">
                    Masuk
                </a>

            </div>
        </div>
    </div>

    <!-- ================= FOOTER ================= -->
    <footer>
        <div class="footer-line"></div>
        <div class="container py-4">
            <div class="row">
                <div class="col-md-3">
                    <img src="logo.png" width="180" />
                </div>
                <div class="col-md-3">
                    <h6>INFO</h6>
                    <p>IIB Darmajaya<br />SISKA<br />NOC<br />Digilib</p>
                </div>
                <div class="col-md-4">
                    <h6>CONTACT US</h6>
                    <p>
                        JL. ZA Pagar Alam No 93<br />
                        Telp: 0721-787214<br />
                        Email: info@darmajaya.ac.id
                    </p>
                </div>
                <div class="col-md-2">
                    <h6>GET SOCIAL</h6>
                    <div
                        class="bg-primary text-white text-center rounded"
                        style="width:40px;height:40px;line-height:40px">
                        f
                    </div>
                </div>
            </div>
        </div>

        <div class="copyright">
            Hak Cipta © 2025 - IIB DARMAJAYA
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>