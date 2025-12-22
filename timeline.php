<?php
date_default_timezone_set('Asia/Jakarta');

$aksi = $_GET['action'] ?? 'unknown';
$waktu = date('Y-m-d H:i:s');

echo "OK | $aksi | $waktu";
