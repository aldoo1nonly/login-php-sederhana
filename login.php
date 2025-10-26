<?php
// ---------------------------
// Konfigurasi kredensial demo
// ---------------------------
$VALID_USERNAME = "admin";
$VALID_PASSWORD = "12345";

// Ambil data form (POST)
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Fungsi redirect dengan pesan
function go_back($status, $message) {
    $qs = http_build_query([
        'status' => $status,
        'msg'    => $message
    ]);
    header("Location: login.html?$qs");
    exit;
}

// Validasi request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    go_back('error', 'Akses tidak valid. Gunakan form login.');
}

// Validasi input kosong (server-side)
if ($username === '' || $password === '') {
    go_back('error', 'Username dan password wajib diisi.');
}

// Cek kecocokan
if ($username === $VALID_USERNAME && $password === $VALID_PASSWORD) {
    // Tampilkan halaman sukses sederhana (bisa juga redirect ke dashboard.php)
    $safeUser = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    echo <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Berhasil</title>
  <style>
    body{font-family:system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; display:grid; place-items:center; height:100vh; background:#f9fafb; margin:0}
    .wrap{background:#fff; padding:28px 32px; border-radius:14px; box-shadow:0 12px 28px rgba(0,0,0,.12); text-align:center; width:min(560px, 92vw)}
    h2{margin:0 0 8px; color:#065f46}
    p{margin:0 0 16px; color:#374151}
    a.btn{display:inline-block; padding:10px 14px; border-radius:10px; background:#2563eb; color:#fff; text-decoration:none; font-weight:600}
    a.btn:hover{background:#1d4ed8}
  </style>
</head>
<body>
  <div class="wrap">
    <h2>Login berhasil 🎉</h2>
    <p>Selamat datang, <strong>{$safeUser}</strong>.</p>
    <a class="btn" href="login.html">Kembali</a>
  </div>
</body>
</html>
HTML;
    exit;
} else {
    go_back('error', 'Login gagal! Username atau password salah.');
}
