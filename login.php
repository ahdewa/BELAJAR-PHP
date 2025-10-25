<?php
// Username dan password yang valid (bisa kamu ubah sesuai keinginan)
$valid_username = "dewaa";
$valid_password = "12345";

// Ambil input dari form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Validasi
if ($username === $valid_username && $password === $valid_password) {
    echo "<h2>Login berhasil! Selamat datang, $username.</h2>";
} else {
    echo "<h2>Login gagal! Username atau password salah.</h2>";
    echo '<a href="login.html">Kembali ke halaman login</a>';
}
?>
