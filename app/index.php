
<?php
// Menghubungkan ke database
require_once 'db.php';

// Mengambil data fasilitas dari database
$query = $pdo->query(
    "SELECT nama_fasilitas AS nama, lokasi, kondisi FROM fasilitas"
);
$fasilitas = $query->fetchAll();

// Menghitung jumlah seluruh fasilitas
$totalFasilitas = count($fasilitas);

// Menghitung fasilitas dengan kondisi baik
$fasilitasBaik = count(array_filter($fasilitas, function($f) {
    return $f["kondisi"] == "Baik";
}));

// Menghitung fasilitas yang perlu perhatian
$perluPerhatian = count(array_filter($fasilitas, function($f) {
    return $f["kondisi"] != "Baik";
}));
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

        .card {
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

        .table-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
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

            .cards {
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

        <div class="table-box">
            <h2>Daftar Fasilitas</h2>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Fasilitas</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($fasilitas as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1; ?></td>
                        <td><?= htmlspecialchars($item["nama"]); ?></td>
                        <td><?= htmlspecialchars($item["lokasi"]); ?></td>
                        <td>
                            <span class="status <?= strtolower($item["kondisi"]); ?>">
                                <?= htmlspecialchars($item["kondisi"]); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($fasilitas)): ?>
                    <tr>
                        <td colspan="4">Belum ada data fasilitas.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
