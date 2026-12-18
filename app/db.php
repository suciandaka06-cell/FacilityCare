
<?php
// Mengambil pengaturan koneksi dari Docker
$host = getenv('DB_HOST') ?: 'database';
$dbname = getenv('DB_NAME') ?: 'facilitycare';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

try {
    // Membuat koneksi ke database MySQL
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Mengatur penanganan error database
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>
