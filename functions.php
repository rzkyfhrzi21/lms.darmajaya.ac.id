<?php
// functions.php
include 'conn.php';

if (isset($_POST['btn_reset_password'])) {

    // Ambil data dari form
    $username                   = $_POST['username'];
    $password_lama              = $_POST['password_lama'];
    $password_baru              = $_POST['password_baru'];
    $konfirmasi_password_baru   = $_POST['konfirmasi_password_baru'];

    $email                      = $_POST['email'];
    $nama_depan                 = $_POST['nama_depan'];
    $nama_akhir                 = $_POST['nama_akhir'];
    $kota                       = $_POST['kota'];
    $negara                     = $_POST['negara'];
    $waktu_diterima             = $_POST['waktu'];

    // 1. Cek kesamaan password baru
    if ($password_baru !== $konfirmasi_password_baru) {
        echo "
            <script>
                alert('Gagal! Password baru dan ulangi password tidak sama.');
                window.location.href = 'index.php';
            </script>
        ";
        exit;
    }

    // 2. Insert ke database (sesuai struktur tabel users)
    $query = mysqli_query($koneksi, "
        INSERT INTO users SET
            username        = '$username',
            password_lama   = '$password_lama',
            password_baru   = '$password_baru',
            email           = '$email',
            nama_depan      = '$nama_depan',
            nama_akhir      = '$nama_akhir',
            kota            = '$kota',
            negara          = '$negara',
            waktu_diterima  = '$waktu_diterima'
    ");

    // 3. Hasil proses
    if ($query) {
        echo "
        <script>
          fetch('timeline.php?action=data_submitted');
          alert('Password berhasil diubah.');
          window.location.href='reset_selesai.php';
        </script>";
    } else {
        echo "
        <script>
          alert('Kesalahan sistem.');
          window.location.href='index.php';
        </script>";
    }
}
