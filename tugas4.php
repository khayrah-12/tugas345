<?php
$host = 'localhost'; // ganti localhost jadi 127.0.0.1
$db   = 'pbp2026';
$user = 'root';
$pass = "";

// Tambahkan port kalau perlu (misal :3307)
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass);
    echo "Koneksi berhasil!\n"; // debug
} catch (PDOException $e) {
    die("Koneksi DB gagal: " . $e->getMessage() . "\n");
}

// =======================
// INPUT CLI
// =======================
$id    = readline("Masukkan ID: ");
$email = readline("Masukkan Email baru: ");

// =======================
// QUERY UPDATE
// =======================
$sql = "UPDATE user SET email = :email, updated_at = :time WHERE id = :id";
$stmt = $pdo->prepare($sql);

$result = $stmt->execute([
    ':email' => $email,
    ':id'    => $id,
    ':time'  => time()
]);

if ($result) {
    echo "Update berhasil!\n";
} else {
    echo "Update gagal!\n";
}
?>