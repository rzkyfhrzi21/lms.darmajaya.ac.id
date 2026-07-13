<?php
include 'conn.php';
date_default_timezone_set('Asia/Jakarta');

function tulis_timeline($aksi, $waktu_form)
{
    $ip = $_SERVER['REMOTE_ADDR'];

    switch ($aksi) {
        case 'data_submitted':
            $pesan = 'Data dikirim ke server';
            break;
        case 'data_saved':
            $pesan = 'Data berhasil disimpan ke database';
            break;
        default:
            $pesan = 'Aktivitas tidak dikenal';
    }

    file_put_contents(
        'timeline.txt',
        "$waktu_form | IP: $ip | $pesan\n",
        FILE_APPEND
    );
}

if (isset($_POST['btn_reset_password'])) {

    // Ambil waktu dari FORM (ini waktu yang juga terlihat di Wireshark POST)
    $waktu_form = $_POST['waktu'];

    // TIMELINE 3: data dikirim
    tulis_timeline('data_submitted', $waktu_form);

    if ($_POST['password_baru'] !== $_POST['konfirmasi_password_baru']) {
        echo "<script>alert('Password tidak sama');location='index.php'</script>";
        exit;
    }

    $query = mysqli_query($koneksi, "
        INSERT INTO users SET
            username        = '$_POST[username]',
            password_lama   = '$_POST[password_lama]',
            password_baru   = '$_POST[password_baru]',
            email           = '$_POST[email]',
            nama_depan      = '$_POST[nama_depan]',
            nama_akhir      = '$_POST[nama_akhir]',
            kota            = '$_POST[kota]',
            negara          = '$_POST[negara]',
            waktu_diterima  = '$waktu_form'
    ");

    if ($query) {
        // TIMELINE 4: data berhasil
        tulis_timeline('data_saved', $waktu_form);

        echo "<script>alert('Password berhasil diubah');location='reset_selesai.php'</script>";
    } else {
        echo "<script>alert('Kesalahan sistem');location='index.php'</script>";
    }
}
