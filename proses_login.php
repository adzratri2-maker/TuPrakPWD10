<?php
require_once 'koneksi.php';
require_once 'Auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_input = $_POST['username'];
    $pass_input = $_POST['password'];

    $auth = new Auth($pdo);
    $result = $auth->login($user_input, $pass_input);

    if ($result === 0) {
        // Admin ke Halaman A
        header("Location: halaman_a.php");
        exit();
    } elseif ($result === 1) {
        // User ke Halaman B
        header("Location: halaman_b.php");
        exit();
    } else {
        // Jika gagal, balik ke index
        header("Location: index.php?pesan=gagal");
        exit();
    }
}
?>