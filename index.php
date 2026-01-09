<?php
require_once 'config/config.php';

$url = $_GET['url'] ?? '';
$url = trim($url, '/');

switch ($url) {
    case '':
        require 'frontend/homepage.php';
        break;
    case 'tentang-kami':
        require 'frontend/tentang-kami.php';
        break;
    case 'cek-stunting':
        require 'frontend/cek-stunting.php';
        break;

    case 'diagnosa':
        require 'diagnosa.php';
        break;

    default:
        echo "404 - Halaman tidak ditemukan";
}
