
-- Membuat tabel fasilitas
CREATE TABLE IF NOT EXISTS fasilitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_fasilitas VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    kondisi VARCHAR(30) NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Menambahkan contoh data fasilitas
INSERT INTO fasilitas
(nama_fasilitas, kategori, lokasi, kondisi, keterangan)
VALUES
('Komputer', 'Elektronik', 'Laboratorium', 'Baik', 'Komputer untuk praktik'),
('Proyektor', 'Elektronik', 'Ruang Kelas', 'Rusak', 'Proyektor tidak menyala'),
('Meja', 'Perabotan', 'Ruang Dosen', 'Baik', 'Meja kerja dosen'),
('AC', 'Elektronik', 'Ruang Kelas', 'Perbaikan', 'Sedang diperiksa');
