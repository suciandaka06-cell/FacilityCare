<?php
// Menghubungkan ke database
require_once 'db.php';

// Fungsi untuk mengamankan tampilan teks
function aman($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// Memproses data yang dikirim melalui form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    // Menambahkan fasilitas baru
    if ($aksi === 'tambah') {
        $nama = trim($_POST['nama_fasilitas']);
        $kategori = trim($_POST['kategori']);
        $lokasi = trim($_POST['lokasi']);
        $kondisi = $_POST['kondisi'];
        $keterangan = trim($_POST['keterangan']);

        $sql = "INSERT INTO fasilitas
                (nama_fasilitas, kategori, lokasi, kondisi, keterangan)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $kategori, $lokasi, $kondisi, $keterangan]);

        header("Location: index.php?pesan=tambah");
        exit;
    }

    // Mengedit data fasilitas
    if ($aksi === 'edit') {
        $id = (int) $_POST['id'];
        $nama = trim($_POST['nama_fasilitas']);
        $kategori = trim($_POST['kategori']);
        $lokasi = trim($_POST['lokasi']);
        $kondisi = $_POST['kondisi'];
        $keterangan = trim($_POST['keterangan']);

        $sql = "UPDATE fasilitas SET
                nama_fasilitas = ?,
                kategori = ?,
                lokasi = ?,
                kondisi = ?,
                keterangan = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $kategori, $lokasi, $kondisi, $keterangan, $id]);

        header("Location: index.php?pesan=edit");
        exit;
    }

    // Menghapus data fasilitas
    if ($aksi === 'hapus') {
        $id = (int) $_POST['id'];

        $stmt = $pdo->prepare("DELETE FROM fasilitas WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: index.php?pesan=hapus");
        exit;
    }
}

// Mengambil data yang akan diedit
$dataEdit = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM fasilitas WHERE id = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $dataEdit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Mengambil kata pencarian
$cari = trim($_GET['cari'] ?? '');

// Mengambil data fasilitas berdasarkan nama atau lokasi
$query = $pdo->prepare(
    "SELECT * FROM fasilitas
     WHERE nama_fasilitas LIKE ? OR lokasi LIKE ?
     ORDER BY id DESC"
);

$query->execute(["%$cari%", "%$cari%"]);
$fasilitas = $query->fetchAll(PDO::FETCH_ASSOC);

// Menghitung jumlah fasilitas
$totalFasilitas = count($fasilitas);

// Menghitung fasilitas dengan kondisi baik
$fasilitasBaik = count(array_filter($fasilitas, function($f) {
    return $f['kondisi'] === 'Baik';
}));

// Menghitung fasilitas yang perlu perhatian
$perluPerhatian = $totalFasilitas - $fasilitasBaik;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FacilityCare</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            color: #263247;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background: #172b4d;
            color: white;
            position: fixed;
            padding: 25px 20px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
        }

        .sidebar p {
            padding: 13px 10px;
            margin-bottom: 8px;
            border-radius: 7px;
            background: #29446b;
        }

        .main {
            margin-left: 230px;
            padding: 30px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            margin-bottom: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card, .table-box, .form-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .card h3 {
            color: #69778c;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .card h2 {
            font-size: 30px;
        }

        .form-box {
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        input, select, textarea {
            padding: 11px;
            border: 1px solid #d7deea;
            border-radius: 7px;
            width: 100%;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
        }

        button, .btn {
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            display: inline-block;
        }

        .btn-primary {
            background: #2456a6;
            color: white;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-cancel {
            background: #e5e7eb;
            color: #374151;
        }

        .table-box {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            text-align: left;
            padding: 15px;
            border-bottom: 1px solid #e8edf3;
        }

        th {
            color: #65748b;
            background: #f8fafc;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .baik {
            background: #dcfce7;
            color: #15803d;
        }

        .rusak {
            background: #fee2e2;
            color: #b91c1c;
        }

        .perbaikan {
            background: #fef3c7;
            color: #a16207;
        }

        .pesan {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .aksi {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .cards, .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>FacilityCare</h2>
    <p>Dashboard</p>
    <p>Data Fasilitas</p>
    <p>Kondisi Fasilitas</p>
</div>

<div class="main">

    <div class="header">
        <h1>Dashboard</h1>
        <p>Selamat datang di sistem pengelolaan fasilitas.</p>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
        <div class="pesan">
            <?php
            $pesan = [
                'tambah' => 'Data fasilitas berhasil ditambahkan.',
                'edit' => 'Data fasilitas berhasil diperbarui.',
                'hapus' => 'Data fasilitas berhasil dihapus.'
            ];

            echo aman($pesan[$_GET['pesan']] ?? 'Proses selesai.');
            ?>
        </div>
    <?php endif; ?>

    <div class="cards">
        <div class="card">
            <h3>Total Fasilitas</h3>
            <h2><?= $totalFasilitas; ?></h2>
        </div>

        <div class="card">
            <h3>Fasilitas Baik</h3>
            <h2><?= $fasilitasBaik; ?></h2>
        </div>

        <div class="card">
            <h3>Perlu Perhatian</h3>
            <h2><?= $perluPerhatian; ?></h2>
        </div>
    </div>

    <div class="form-box">
        <h2><?= $dataEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas'; ?></h2>

        <form method="POST">
            <input type="hidden" name="aksi"
                   value="<?= $dataEdit ? 'edit' : 'tambah'; ?>">

            <?php if ($dataEdit): ?>
                <input type="hidden" name="id"
                       value="<?= aman($dataEdit['id']); ?>">
            <?php endif; ?>

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Fasilitas</label>
                    <input type="text" name="nama_fasilitas"
                           placeholder="Contoh: Komputer"
                           value="<?= aman($dataEdit['nama_fasilitas'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori"
                           placeholder="Contoh: Elektronik"
                           value="<?= aman($dataEdit['kategori'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi"
                           placeholder="Contoh: Laboratorium"
                           value="<?= aman($dataEdit['lokasi'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Kondisi</label>
                    <select name="kondisi" required>
                        <?php
                        $pilihan = ['Baik', 'Rusak', 'Perbaikan'];
                        $kondisiSekarang = $dataEdit['kondisi'] ?? 'Baik';
                        foreach ($pilihan as $pilihanKondisi):
                        ?>
                            <option value="<?= $pilihanKondisi; ?>"
                                <?= $kondisiSekarang === $pilihanKondisi ? 'selected' : ''; ?>>
                                <?= $pilihanKondisi; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label>Keterangan</label>
                    <textarea name="keterangan" rows="3"
                              placeholder="Keterangan tambahan"><?= aman($dataEdit['keterangan'] ?? ''); ?></textarea>
                </div>

            </div>

            <br>

            <button type="submit" class="btn-primary">
                <?= $dataEdit ? 'Simpan Perubahan' : 'Tambah Fasilitas'; ?>
            </button>

            <?php if ($dataEdit): ?>
                <a href="index.php" class="btn btn-cancel">Batal</a>
            <?php endif; ?>
        </form>
    </div>

<div class="table-box">
    <h2>Daftar Fasilitas</h2>

    <form method="GET" style="display:flex; gap:10px; margin-top:20px; margin-bottom:15px;">
        <input
            type="text"
            name="cari"
            placeholder="Cari nama fasilitas atau lokasi..."
            value="<?= aman($cari); ?>"
        >

        <button type="submit" class="btn-primary">Cari</button>

        <a href="index.php" class="btn btn-cancel">Reset</a>
    </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Fasilitas</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($fasilitas as $index => $item): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= aman($item['nama_fasilitas']); ?></td>
                    <td><?= aman($item['kategori']); ?></td>
                    <td><?= aman($item['lokasi']); ?></td>
                    <td>
                        <span class="status <?= strtolower($item['kondisi']); ?>">
                            <?= aman($item['kondisi']); ?>
                        </span>
                    </td>
                    <td><?= aman($item['keterangan']); ?></td>
                    <td>
                        <div class="aksi">
                            <a class="btn btn-edit"
                               href="index.php?edit=<?= (int) $item['id']; ?>">
                                Edit
                            </a>

                            <form method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id"
                                       value="<?= (int) $item['id']; ?>">
                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($fasilitas)): ?>
                <tr>
                    <td colspan="7">Belum ada data fasilitas.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
