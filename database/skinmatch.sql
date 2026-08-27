-- ============================================================
-- DATABASE: skinmatch
-- SPK Pemilihan Produk Skincare - Hybrid AHP, SAW & TOPSIS
-- Amelinda Renjani - 20220040163
-- ============================================================

CREATE DATABASE IF NOT EXISTS skinmatch
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE skinmatch;

-- ============================================================
-- TABEL MASTER
-- ============================================================

-- Jenis Kulit
CREATE TABLE jenis_kulit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jenis VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- Brands
CREATE TABLE brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_brand VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Kategori Produk
CREATE TABLE kategori_produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    jenis_kulit_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (jenis_kulit_id) REFERENCES jenis_kulit(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Bahan Aktif (Knowledge Base)
CREATE TABLE bahan_aktif (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_populer VARCHAR(100) NOT NULL,
    fungsi_umum VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- INCI Name Mapping (1 bahan aktif bisa punya banyak nama INCI)
CREATE TABLE inci_mapping (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bahan_aktif_id INT NOT NULL,
    nama_inci VARCHAR(255) NOT NULL,
    FOREIGN KEY (bahan_aktif_id) REFERENCES bahan_aktif(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Kategori Tujuan (6 kategori)
CREATE TABLE kategori_tujuan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(10) NOT NULL,
    nama_tujuan VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Kriteria Bahan (relasi bahan aktif per tujuan)
CREATE TABLE kriteria_bahan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_tujuan_id INT NOT NULL,
    bahan_aktif_id INT NOT NULL,
    FOREIGN KEY (kategori_tujuan_id) REFERENCES kategori_tujuan(id) ON DELETE CASCADE,
    FOREIGN KEY (bahan_aktif_id) REFERENCES bahan_aktif(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Produk
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand_id INT NOT NULL,
    kategori_produk_id INT NOT NULL,
    nama_produk VARCHAR(255) NOT NULL,
    jumlah_bahan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_produk_id) REFERENCES kategori_produk(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Produk Komposisi (posisi bahan pada label produk)
CREATE TABLE produk_komposisi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produk_id INT NOT NULL,
    bahan_aktif_id INT NULL,
    nama_bahan_label VARCHAR(255) NOT NULL,
    posisi_urutan INT NOT NULL,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE,
    FOREIGN KEY (bahan_aktif_id) REFERENCES bahan_aktif(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Kontraindikasi (Warning Rules)
CREATE TABLE kontraindikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_kulit_id INT NOT NULL,
    nama_bahan_pemicu VARCHAR(255) NOT NULL,
    nama_inci_pemicu VARCHAR(255) NULL,
    keterangan TEXT NOT NULL,
    FOREIGN KEY (jenis_kulit_id) REFERENCES jenis_kulit(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABEL AHP
-- ============================================================

-- AHP Matriks (header per sesi AHP per goal)
CREATE TABLE ahp_matriks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_tujuan_id INT NOT NULL,
    admin_id INT NOT NULL,
    consistency_ratio FLOAT NULL,
    is_consistent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_tujuan_id) REFERENCES kategori_tujuan(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- AHP Perbandingan (nilai pairwise comparison)
CREATE TABLE ahp_perbandingan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ahp_matriks_id INT NOT NULL,
    bahan_id_baris INT NOT NULL,
    bahan_id_kolom INT NOT NULL,
    nilai_perbandingan FLOAT NOT NULL,
    FOREIGN KEY (ahp_matriks_id) REFERENCES ahp_matriks(id) ON DELETE CASCADE,
    FOREIGN KEY (bahan_id_baris) REFERENCES bahan_aktif(id) ON DELETE CASCADE,
    FOREIGN KEY (bahan_id_kolom) REFERENCES bahan_aktif(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- AHP Bobot (hasil eigenvector)
CREATE TABLE ahp_bobot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ahp_matriks_id INT NOT NULL,
    bahan_aktif_id INT NOT NULL,
    nilai_bobot FLOAT NOT NULL,
    FOREIGN KEY (ahp_matriks_id) REFERENCES ahp_matriks(id) ON DELETE CASCADE,
    FOREIGN KEY (bahan_aktif_id) REFERENCES bahan_aktif(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABEL RIWAYAT REKOMENDASI
-- ============================================================

-- Riwayat Rekomendasi (header)
CREATE TABLE riwayat_rekomendasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    kategori_tujuan_id INT NOT NULL,
    jenis_kulit_id INT NULL,
    kategori_produk_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (kategori_tujuan_id) REFERENCES kategori_tujuan(id),
    FOREIGN KEY (jenis_kulit_id) REFERENCES jenis_kulit(id) ON DELETE SET NULL,
    FOREIGN KEY (kategori_produk_id) REFERENCES kategori_produk(id)
) ENGINE=InnoDB;

-- Detail Rekomendasi (hasil per produk)
CREATE TABLE detail_rekomendasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    riwayat_rekomendasi_id INT NOT NULL,
    produk_id INT NOT NULL,
    nilai_preferensi FLOAT NOT NULL,
    peringkat INT NOT NULL,
    has_warning BOOLEAN DEFAULT FALSE,
    warning_message TEXT NULL,
    FOREIGN KEY (riwayat_rekomendasi_id) REFERENCES riwayat_rekomendasi(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Jenis Kulit
INSERT INTO jenis_kulit (nama_jenis) VALUES
('Normal'),
('Kering'),
('Berminyak'),
('Kombinasi'),
('Sensitif'),
('Berjerawat');

-- Kategori Produk
INSERT INTO kategori_produk (nama_kategori) VALUES
('Facial Wash'),
('Toner'),
('Serum'),
('Moisturizer');

-- Kategori Tujuan (6 Goal)
INSERT INTO kategori_tujuan (kode, nama_tujuan) VALUES
('C1', 'Mencerahkan'),
('C2', 'Mengatasi Jerawat'),
('C3', 'Melembabkan'),
('C4', 'Anti-Penuaan'),
('C5', 'Eksfoliasi'),
('C6', 'Menenangkan Kemerahan');

-- 12 Brands Lokal Indonesia
INSERT INTO brands (nama_brand) VALUES
('Wardah'),
('Emina'),
('Somethinc'),
('Whitelab'),
('Avoskin'),
('Azarine'),
('Scarlett Whitening'),
('Finally Found You'),
('Aboveboard'),
('NPure'),
('Glowfx'),
('Elsheskin');

-- Bahan Aktif (42 bahan)
INSERT INTO bahan_aktif (id, nama_populer, fungsi_umum) VALUES
(1, 'Vitamin C', 'Brightening, antioksidan'),
(2, 'Niacinamide', 'Brightening, anti-acne'),
(3, 'Panthenol', 'Melembapkan, soothing'),
(4, 'Retinol', 'Anti-aging'),
(5, 'Retinal', 'Anti-aging'),
(6, 'Hyaluronic Acid', 'Hidrasi'),
(7, 'Alpha Arbutin', 'Brightening'),
(8, 'Tranexamic Acid', 'Brightening'),
(9, 'Kojic Acid', 'Brightening'),
(10, 'Glutathione', 'Brightening, antioksidan'),
(11, 'Azelaic Acid', 'Brightening, anti-acne'),
(12, 'Salicylic Acid', 'Anti-acne, eksfoliasi'),
(13, 'Tea Tree', 'Anti-acne'),
(14, 'Benzoyl Peroxide', 'Anti-acne'),
(15, 'Sulfur', 'Anti-acne'),
(16, 'Succinic Acid', 'Anti-acne'),
(17, 'Zinc PCA', 'Anti-acne, kontrol sebum'),
(18, 'Mugwort', 'Soothing, anti-acne'),
(19, 'Centella Asiatica', 'Soothing, anti-inflammatory'),
(20, 'Glycerin', 'Melembapkan'),
(21, 'Ceramide', 'Barrier repair, melembapkan'),
(22, 'Squalane', 'Melembapkan, emolien'),
(23, 'Polyglutamic Acid', 'Hidrasi'),
(24, 'Aloe Vera', 'Soothing, melembapkan'),
(25, 'Bakuchiol', 'Anti-aging'),
(26, 'Peptide', 'Anti-aging'),
(27, 'Adenosine', 'Anti-aging, anti-wrinkle'),
(28, 'Collagen', 'Anti-aging, elastisitas'),
(29, 'Coenzyme Q10', 'Anti-aging, antioksidan'),
(30, 'Ginseng', 'Anti-aging, revitalisasi'),
(31, 'Glycolic Acid', 'Eksfoliasi'),
(32, 'Lactic Acid', 'Eksfoliasi'),
(33, 'Mandelic Acid', 'Eksfoliasi'),
(34, 'PHA', 'Eksfoliasi ringan'),
(35, 'LHA', 'Eksfoliasi'),
(36, 'Allantoin', 'Soothing, regenerasi'),
(37, 'Chamomile', 'Soothing'),
(38, 'Calendula', 'Soothing, anti-inflammatory'),
(39, 'Oat Extract', 'Soothing'),
(40, 'Bisabolol', 'Soothing, anti-irritasi'),
(41, 'Licorice', 'Brightening'),
(42, 'Melasyl', 'Brightening');

-- INCI Name Mapping
INSERT INTO inci_mapping (bahan_aktif_id, nama_inci) VALUES
-- Vitamin C (id=1)
(1, 'Ascorbic Acid'),
(1, 'Sodium Ascorbyl Phosphate'),
(1, 'Ascorbyl Glucoside'),
(1, 'Ethyl Ascorbic Acid'),
-- Niacinamide (id=2)
(2, 'Niacinamide'),
-- Panthenol (id=3)
(3, 'Panthenol'),
(3, 'Dexpanthenol'),
-- Retinol (id=4)
(4, 'Retinol'),
-- Retinal (id=5)
(5, 'Retinaldehyde'),
-- Hyaluronic Acid (id=6)
(6, 'Sodium Hyaluronate'),
(6, 'Hyaluronic Acid'),
-- Alpha Arbutin (id=7)
(7, 'Alpha-Arbutin'),
-- Tranexamic Acid (id=8)
(8, 'Tranexamic Acid'),
-- Kojic Acid (id=9)
(9, 'Kojic Acid'),
(9, 'Kojic Dipalmitate'),
-- Glutathione (id=10)
(10, 'Glutathione'),
-- Azelaic Acid (id=11)
(11, 'Azelaic Acid'),
-- Salicylic Acid (id=12)
(12, 'Salicylic Acid'),
-- Tea Tree (id=13)
(13, 'Melaleuca Alternifolia Leaf Oil'),
-- Benzoyl Peroxide (id=14)
(14, 'Benzoyl Peroxide'),
-- Sulfur (id=15)
(15, 'Sulfur'),
-- Succinic Acid (id=16)
(16, 'Succinic Acid'),
-- Zinc PCA (id=17)
(17, 'Zinc PCA'),
-- Mugwort (id=18)
(18, 'Artemisia Vulgaris Extract'),
(18, 'Artemisia Princeps Extract'),
-- Centella Asiatica (id=19)
(19, 'Centella Asiatica Extract'),
(19, 'Madecassoside'),
(19, 'Asiaticoside'),
-- Glycerin (id=20)
(20, 'Glycerin'),
-- Ceramide (id=21)
(21, 'Ceramide NP'),
(21, 'Ceramide AP'),
(21, 'Ceramide EOP'),
-- Squalane (id=22)
(22, 'Squalane'),
-- Polyglutamic Acid (id=23)
(23, 'Polyglutamic Acid'),
-- Aloe Vera (id=24)
(24, 'Aloe Barbadensis Leaf Extract'),
-- Bakuchiol (id=25)
(25, 'Bakuchiol'),
-- Peptide (id=26)
(26, 'Palmitoyl Tripeptide-1'),
(26, 'Acetyl Hexapeptide-8'),
(26, 'Copper Tripeptide-1'),
-- Adenosine (id=27)
(27, 'Adenosine'),
-- Collagen (id=28)
(28, 'Hydrolyzed Collagen'),
(28, 'Soluble Collagen'),
-- Coenzyme Q10 (id=29)
(29, 'Ubiquinone'),
-- Ginseng (id=30)
(30, 'Panax Ginseng Root Extract'),
-- Glycolic Acid (id=31)
(31, 'Glycolic Acid'),
-- Lactic Acid (id=32)
(32, 'Lactic Acid'),
-- Mandelic Acid (id=33)
(33, 'Mandelic Acid'),
-- PHA (id=34)
(34, 'Gluconolactone'),
-- LHA (id=35)
(35, 'Capryloyl Salicylic Acid'),
-- Allantoin (id=36)
(36, 'Allantoin'),
-- Chamomile (id=37)
(37, 'Chamomilla Recutita Flower Extract'),
-- Calendula (id=38)
(38, 'Calendula Officinalis Flower Extract'),
-- Oat Extract (id=39)
(39, 'Avena Sativa Kernel Extract'),
-- Bisabolol (id=40)
(40, 'Alpha-Bisabolol'),
-- Licorice (id=41)
(41, 'Glycyrrhiza Glabra Root Extract'),
-- Melasyl (id=42)
(42, 'Melasyl');

-- Kriteria Bahan per Tujuan
-- C1: Mencerahkan (goal_id=1)
INSERT INTO kriteria_bahan (kategori_tujuan_id, bahan_aktif_id) VALUES
(1, 2),  -- Niacinamide
(1, 1),  -- Vitamin C
(1, 7),  -- Alpha Arbutin
(1, 8),  -- Tranexamic Acid
(1, 41), -- Licorice
(1, 9),  -- Kojic Acid
(1, 10), -- Glutathione
(1, 11), -- Azelaic Acid
(1, 42); -- Melasyl

-- C2: Mengatasi Jerawat (goal_id=2)
INSERT INTO kriteria_bahan (kategori_tujuan_id, bahan_aktif_id) VALUES
(2, 12), -- Salicylic Acid
(2, 13), -- Tea Tree
(2, 14), -- Benzoyl Peroxide
(2, 15), -- Sulfur
(2, 16), -- Succinic Acid
(2, 17), -- Zinc PCA
(2, 18), -- Mugwort
(2, 19); -- Centella Asiatica

-- C3: Melembabkan (goal_id=3)
INSERT INTO kriteria_bahan (kategori_tujuan_id, bahan_aktif_id) VALUES
(3, 6),  -- Hyaluronic Acid
(3, 20), -- Glycerin
(3, 21), -- Ceramide
(3, 3),  -- Panthenol
(3, 22), -- Squalane
(3, 23), -- Polyglutamic Acid
(3, 24); -- Aloe Vera

-- C4: Anti-Penuaan (goal_id=4)
INSERT INTO kriteria_bahan (kategori_tujuan_id, bahan_aktif_id) VALUES
(4, 4),  -- Retinol
(4, 5),  -- Retinal
(4, 25), -- Bakuchiol
(4, 26), -- Peptide
(4, 27), -- Adenosine
(4, 28), -- Collagen
(4, 29), -- Coenzyme Q10
(4, 30); -- Ginseng

-- C5: Eksfoliasi (goal_id=5)
INSERT INTO kriteria_bahan (kategori_tujuan_id, bahan_aktif_id) VALUES
(5, 31), -- Glycolic Acid
(5, 32), -- Lactic Acid
(5, 33), -- Mandelic Acid
(5, 34), -- PHA
(5, 35); -- LHA

-- C6: Menenangkan Kemerahan (goal_id=6)
INSERT INTO kriteria_bahan (kategori_tujuan_id, bahan_aktif_id) VALUES
(6, 19), -- Centella Asiatica
(6, 36), -- Allantoin
(6, 37), -- Chamomile
(6, 38), -- Calendula
(6, 39), -- Oat Extract
(6, 40); -- Bisabolol

-- Kontraindikasi (Warning Rules)
INSERT INTO kontraindikasi (jenis_kulit_id, nama_bahan_pemicu, nama_inci_pemicu, keterangan) VALUES
-- Kulit Berjerawat (id=6)
(6, 'Isopropyl Myristate', 'Isopropyl Myristate', 'Bahan ini bersifat komedogenik tinggi dan dapat memperparah jerawat.'),
(6, 'Coconut Oil', 'Cocos Nucifera Oil', 'Coconut Oil memiliki tingkat komedogenik tinggi, tidak disarankan untuk kulit berjerawat.'),
(6, 'SLS', 'Sodium Lauryl Sulfate', 'SLS dapat mengiritasi kulit berjerawat dan memperparah peradangan.'),
(6, 'Lanolin', 'Lanolin', 'Lanolin bersifat komedogenik dan dapat menyumbat pori-pori.'),
(6, 'Myristic Acid', 'Myristic Acid', 'Myristic Acid memiliki potensi komedogenik yang dapat memicu jerawat.'),
-- Kulit Kering (id=2)
(2, 'Alcohol', 'Alcohol Denat', 'Alcohol dapat menghilangkan kelembapan alami kulit kering.'),
(2, 'Witch Hazel', 'Hamamelis Virginiana Water', 'Witch Hazel dalam konsentrasi tinggi dapat mengeringkan kulit.'),
(2, 'Salicylic Acid', 'Salicylic Acid', 'BHA dapat terlalu kering untuk kulit yang sudah kering.'),
-- Kulit Sensitif (id=5)
(5, 'Fragrance', 'Fragrance', 'Fragrance/Parfum adalah penyebab utama iritasi pada kulit sensitif.'),
(5, 'Pewarna Sintetis', 'CI 19140', 'Pewarna sintetis dapat memicu reaksi alergi pada kulit sensitif.'),
(5, 'Menthol', 'Menthol', 'Menthol dapat menyebabkan sensasi iritasi pada kulit sensitif.'),
(5, 'Essential Oil Citrus', 'Citrus Limon Peel Oil', 'Essential oil sitrus bersifat fotosensitif dan iritan untuk kulit sensitif.'),
-- Kulit Berminyak (id=3)
(3, 'Mineral Oil', 'Mineral Oil', 'Mineral Oil terlalu berat dan dapat menyumbat pori kulit berminyak.'),
(3, 'Petrolatum', 'Petrolatum', 'Petrolatum sangat oklusif dan tidak cocok untuk kulit berminyak.'),
(3, 'Paraffin', 'Paraffinum Liquidum', 'Paraffin dapat menambah rasa berminyak pada kulit.'),
(3, 'Oleic Acid', 'Oleic Acid', 'Oleic Acid dapat meningkatkan produksi sebum pada kulit berminyak.');

-- Admin default
INSERT INTO users (nama, email, password, role) VALUES
('Admin SkinMatch', 'admin@skinmatch.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Password: password

-- ============================================================
-- REVISI: Multi Jenis Kulit & Multi Tujuan
-- ============================================================

-- Tabel relasi many-to-many: riwayat <-> jenis kulit
CREATE TABLE IF NOT EXISTS riwayat_jenis_kulit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    riwayat_rekomendasi_id INT NOT NULL,
    jenis_kulit_id INT NOT NULL,
    FOREIGN KEY (riwayat_rekomendasi_id) REFERENCES riwayat_rekomendasi(id) ON DELETE CASCADE,
    FOREIGN KEY (jenis_kulit_id) REFERENCES jenis_kulit(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Kolom group_id untuk mengelompokkan riwayat multi-tujuan
ALTER TABLE riwayat_rekomendasi ADD COLUMN IF NOT EXISTS group_id VARCHAR(36) NULL AFTER user_id;
