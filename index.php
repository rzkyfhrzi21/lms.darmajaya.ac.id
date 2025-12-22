<?php
date_default_timezone_set('Asia/Jakarta');
file_put_contents(
  'timeline.log',
  date('Y-m-d H:i:s') . " - Halaman reset sandi diakses\n",
  FILE_APPEND
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>E-Learning Darmajaya: Pengaturan Ulang Password LMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" href="logo.png">

  <!-- Bootstrap 4.5 -->
  <link rel="stylesheet"
    href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
</head>

<body>

  <!-- ===== NAVBAR (TETAP) ===== -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background:#007db5;min-height:80px;">
    <a class="navbar-brand" href="#">
      <img src="logo-panjang.png" height="45">
    </a>
  </nav>

  <!-- ===== FORM ===== -->
  <div class="container mt-4">
    <div class="card">
      <div class="card-body">

        <h4 class="text-danger">Pengaturan Ulang Password</h4>
        <hr>

        <form method="POST" action="functions.php" autocomplete="off">

          <!-- SECTION AKUN -->
          <div class="form-group">
            <label>Username / Email</label>
            <input type="text" name="username" class="form-control"
              required minlength="4" maxlength="60">
          </div>

          <div class="form-group">
            <label>Password Lama</label>
            <input type="password" name="password_lama" class="form-control"
              required minlength="6" maxlength="64">
          </div>

          <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password_baru" class="form-control"
              required minlength="8" maxlength="64">
          </div>

          <div class="form-group">
            <label>Ulangi Password Baru</label>
            <input type="password" name="konfirmasi_password_baru"
              class="form-control" required minlength="8" maxlength="64">
          </div>

          <!-- DATA PRIBADI -->
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
              required maxlength="80">
          </div>

          <div class="form-group">
            <label>Nama Depan</label>
            <input type="text" name="nama_depan" class="form-control"
              required maxlength="30">
          </div>

          <div class="form-group">
            <label>Nama Akhir</label>
            <input type="text" name="nama_akhir" class="form-control"
              required maxlength="30">
          </div>

          <div class="form-group">
            <label>Kota</label>
            <input type="text" name="kota" class="form-control"
              required maxlength="40">
          </div>

          <div class="form-group">
            <label>Negara</label>
            <select name="negara" class="form-control" required>
              <option value="Indonesia">Indonesia</option>
            </select>
          </div>

          <input type="hidden" name="waktu" value="<?= $waktu_sekarang ?>">

          <button type="submit" name="btn_reset_password"
            class="btn btn-danger">
            SIMPAN PERUBAHAN SANDI
          </button>

        </form>
      </div>
    </div>
  </div>

  <!-- ===== TIMELINE EVENT ===== -->
  <script>
    // 1. Halaman dibuka
    fetch("timeline.php?action=page_opened");

    // 2. Form mulai diisi
    let logged = false;
    document.querySelector("form").addEventListener("input", function() {
      if (!logged) {
        fetch("timeline.php?action=form_filled");
        logged = true;
      }
    });
  </script>

</body>

</html>