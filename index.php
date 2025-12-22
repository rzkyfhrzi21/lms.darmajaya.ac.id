<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Anggota Baru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap 4.5 -->
    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    />

    <style>
      /* ===== WARNA UTAMA ===== */
      :root {
        --nav: #007db5;
        --save: #0173a4;
        --cancel: #009fe5;
        --hover-red: #c0392b;
      }

      body {
        background: #fff;
        font-family: Arial, Helvetica, sans-serif;
      }

      /* ===== NAVBAR ===== */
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

      /* ===== CARD FORM ===== */
      .form-wrapper {
        max-width: 820px;
        margin: 30px auto;
      }

      .section-title {
        color: var(--hover-red);
        font-size: 22px;
        font-weight: normal;
      }

      /* ===== CAPTCHA ===== */
      .captcha-box {
        background: #f8f9f8;
        border: 1px solid #ccc;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      /* ===== BUTTON ===== */
      .btn-save {
        background: var(--save);
        color: #fff;
        border: none;
      }

      .btn-save:hover {
        background: var(--hover-red);
        /* 🔴 hover merah */
        color: #fff;
      }

      .btn-cancel {
        background: var(--cancel);
        color: #fff;
        border: none;
      }

      .btn-cancel:hover {
        opacity: 0.85;
        color: #fff;
      }

      /* ===== FOOTER ===== */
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
    <!-- ================= NAVBAR ================= -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
      <a class="navbar-brand" href="#">
        <img src="logo-panjang.png" height="45" />
      </a>

      <button
        class="navbar-toggler"
        data-toggle="collapse"
        data-target="#navMenu"
      >
        ☰
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-toggle="dropdown"
              >Kategori</a
            >
            <div class="dropdown-menu">
              <a class="dropdown-item" href="#">Ilmu Komputer</a>
              <a class="dropdown-item" href="#">Ekonomi & Bisnis</a>
              <a class="dropdown-item" href="#">Desain, Hukum & Pariwisata</a>
              <a class="dropdown-item" href="#">IBI</a>
              <a class="dropdown-item" href="#">Kemahasiswaan</a>
            </div>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-toggle="dropdown"
              >Panduan Penggunaan</a
            >
            <div class="dropdown-menu">
              <a class="dropdown-item" href="#">Panduan Dosen</a>
              <a class="dropdown-item" href="#">Panduan Mahasiswa</a>
            </div>
          </li>

          <li class="nav-item"><a class="nav-link" href="#">Bantuan</a></li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-toggle="dropdown"
              >Jadwal Ujian</a
            >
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
          Anda belum login. <u>Masuk</u>
        </span>
      </div>
    </nav>

    <!-- ================= FORM ================= -->
    <div class="container form-wrapper">
      <div class="card">
        <div class="card-body">
          <img src="logo.png" width="70" class="mb-3" />

          <h4 class="section-title">Anggota baru</h4>
          <hr />

          <div id="accordion">
            <!-- SECTION 1 -->
            <div class="card border-0">
              <div class="card-header bg-white">
                <a class="text-danger" data-toggle="collapse" href="#sec1">
                  Tulis nama pengguna dan kata sandi
                </a>
              </div>
              <div id="sec1" class="collapse show" data-parent="#accordion">
                <div class="card-body">
                  <div class="form-group">
                    <label>Nama pengguna</label>
                    <input type="text" class="form-control" />
                  </div>

                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-control" />
                    <small class="form-text text-muted">
                      Minimal 8 karakter, huruf besar, kecil, angka & simbol.
                    </small>
                  </div>
                </div>
              </div>
            </div>

            <!-- SECTION 2 -->
            <div class="card border-0">
              <div class="card-header bg-white">
                <a class="text-danger" data-toggle="collapse" href="#sec2">
                  Silakan masukkan beberapa informasi mengenai diri Anda
                </a>
              </div>
              <div id="sec2" class="collapse show" data-parent="#accordion">
                <div class="card-body">
                  <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" />
                  </div>

                  <div class="form-group">
                    <label>Email (lagi)</label>
                    <input type="email" class="form-control" />
                  </div>

                  <div class="form-group">
                    <label>Nama depan</label>
                    <input type="text" class="form-control" />
                  </div>

                  <div class="form-group">
                    <label>Nama akhir</label>
                    <input type="text" class="form-control" />
                  </div>

                  <div class="form-group">
                    <label>Kota</label>
                    <input
                      type="text"
                      class="form-control"
                      value="Bandar Lampung"
                    />
                  </div>

                  <div class="form-group">
                    <label>Negara</label>
                    <select class="form-control">
                      <option>Indonesia</option>
                    </select>
                  </div>

                  <div class="captcha-box mb-3">
                    <div><input type="checkbox" /> Saya bukan robot</div>
                    <small class="text-muted">
                      reCAPTCHA<br />Privasi - Ketentuan
                    </small>
                  </div>

                  <div class="text-center">
                    <button class="btn btn-save mr-2">
                      BUAT KEANGGOTAAN BARU
                    </button>
                    <button class="btn btn-cancel">BATAL</button>
                  </div>

                  <p class="text-right mt-3">
                    Ada ruas yang harus diisi dalam formulir ini yang ditandai
                    <span class="text-danger">●</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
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
              style="width: 40px; height: 40px; line-height: 40px"
            >
              f
            </div>
          </div>
        </div>
      </div>
      <div class="copyright">Hak Cipta © 2024 - IIB DARMAJAYA</div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  </body>
</html>
