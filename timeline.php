<?php
date_default_timezone_set('Asia/Jakarta');

$aksi  = $_POST['action'] ?? 'unknown';
$waktu = date('d-m-Y H:i:s') . ' WIB';
$ip    = $_SERVER['REMOTE_ADDR'];

switch ($aksi) {
    case 'page_opened':
        $pesan = 'Pengguna mengakses link web dan halaman terbuka';
        break;
    case 'form_filled':
        $pesan = 'Pengguna mulai mengisi data';
        break;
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
    "$waktu | IP: $ip | $pesan\n",
    FILE_APPEND
);

http_response_code(204);
