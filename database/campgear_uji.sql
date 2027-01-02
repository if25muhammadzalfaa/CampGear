SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS batas_login (
    kunci CHAR(64)
        CHARACTER SET ascii
        COLLATE ascii_bin
        PRIMARY KEY,

    gagal SMALLINT UNSIGNED
        NOT NULL DEFAULT 0,

    sampai BIGINT UNSIGNED
        NOT NULL DEFAULT 0,

    INDEX idx_sampai (sampai)
) ENGINE=InnoDB;

CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) DEFAULT NULL,

    created_at TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    email_akun VARCHAR(100)
        GENERATED ALWAYS AS (
            CASE
                WHEN password_hash IS NOT NULL
                THEN email
                ELSE NULL
            END
        ) STORED,

    UNIQUE KEY uq_pelanggan_email_akun (
        email_akun
    )
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE alat (
    id_alat INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    foto VARCHAR(255) DEFAULT NULL,
    harga_per_hari DECIMAL(10,2) NOT NULL,
    stok_total INT NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,

    CHECK (harga_per_hari > 0),
    CHECK (stok_total >= 0),
    CHECK (aktif IN (0, 1)),

    FOREIGN KEY (id_kategori)
        REFERENCES kategori(id_kategori)
        ON UPDATE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT NOT NULL,
    id_admin INT DEFAULT NULL,

    tgl_pesan DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL,
    tgl_kembali DATE DEFAULT NULL,

    total_biaya DECIMAL(12,2) NOT NULL DEFAULT 0,
    denda DECIMAL(12,2) NOT NULL DEFAULT 0,

    status ENUM(
        'menunggu',
        'dikonfirmasi',
        'berjalan',
        'selesai',
        'dibatalkan'
    ) NOT NULL DEFAULT 'menunggu',

    kesepakatan_pengambilan TEXT,
    disetujui_pada DATETIME DEFAULT NULL,
    wajib_verifikasi TINYINT(1) NOT NULL DEFAULT 0,

    CHECK (tgl_selesai >= tgl_mulai),
    CHECK (total_biaya >= 0 AND denda >= 0),
    CHECK (wajib_verifikasi IN (0, 1)),

    INDEX idx_periode (
        tgl_mulai,
        tgl_selesai,
        status
    ),

    FOREIGN KEY (id_pelanggan)
        REFERENCES pelanggan(id_pelanggan),

    FOREIGN KEY (id_admin)
        REFERENCES admin(id_admin)
        ON DELETE SET NULL
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE detail_transaksi (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_alat INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,

    CHECK (jumlah > 0),
    CHECK (harga_satuan > 0 AND subtotal >= 0),

    UNIQUE KEY uq_detail_alat (
        id_transaksi,
        id_alat
    ),

    FOREIGN KEY (id_transaksi)
        REFERENCES transaksi(id_transaksi)
        ON DELETE CASCADE,

    FOREIGN KEY (id_alat)
        REFERENCES alat(id_alat)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,

    metode ENUM(
        'transfer',
        'qris',
        'tunai'
    ) NOT NULL,

    jumlah DECIMAL(12,2) NOT NULL,

    tgl_bayar DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    status ENUM(
        'menunggu',
        'lunas',
        'ditolak'
    ) NOT NULL DEFAULT 'menunggu',

    CHECK (jumlah > 0),

    FOREIGN KEY (id_transaksi)
        REFERENCES transaksi(id_transaksi)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE favorit_alat (
    id_pelanggan INT NOT NULL,
    id_alat INT NOT NULL,

    disimpan_pada TIMESTAMP NULL
        DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (
        id_pelanggan,
        id_alat
    ),

    FOREIGN KEY (id_pelanggan)
        REFERENCES pelanggan(id_pelanggan)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    FOREIGN KEY (id_alat)
        REFERENCES alat(id_alat)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE reset_password (
    id_pelanggan INT PRIMARY KEY,

    token_hash CHAR(64)
        CHARACTER SET ascii
        COLLATE ascii_bin
        NOT NULL,

    dibuat_pada DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    kedaluwarsa_pada DATETIME
        GENERATED ALWAYS AS (
            DATE_ADD(
                dibuat_pada,
                INTERVAL 15 MINUTE
            )
        ) STORED,

    digunakan_pada DATETIME DEFAULT NULL,

    UNIQUE KEY uq_reset_token (
        token_hash
    ),

    INDEX idx_reset_kedaluwarsa (
        kedaluwarsa_pada
    ),

    FOREIGN KEY (id_pelanggan)
        REFERENCES pelanggan(id_pelanggan)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE verifikasi_sewa (
    id_transaksi INT PRIMARY KEY,
    foto_identitas MEDIUMBLOB NOT NULL,
    foto_selfie MEDIUMBLOB NOT NULL,

    FOREIGN KEY (id_transaksi)
        REFERENCES transaksi(id_transaksi)
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


START TRANSACTION;


INSERT INTO admin (
    id_admin,
    nama,
    email,
    password_hash
) VALUES (
    1,
    'Admin Demo',
    'admin.demo@campgear.test',
    '$2y$12$EgqtSYyNiL43mPPTf1h/nODMjm1rGjoCqq7rMbNhNTqiN7TrfNX0.'
);


INSERT INTO pelanggan (
    id_pelanggan,
    nama,
    email,
    no_hp,
    password_hash,
    created_at
) VALUES (
    1,
    'Pelanggan Demo',
    'pelanggan.demo@campgear.test',
    '080000000000',
    '$2y$12$C.avE0/bpk3XgM5dTZ7T9uDpdx9XxdzubmLaFMRoppovUON/ataEy',
    '2026-10-01 09:00:00'
);


-- CAMPGEAR KATALOG 2 MULAI
INSERT INTO kategori (id_kategori, nama_kategori) VALUES
    (1, 'Tenda'),
    (2, CONVERT(X'54617320262043617272696572' USING utf8mb4)),
    (3, 'Perlengkapan Tidur'),
    (4, 'Peralatan Masak'),
    (5, 'Penerangan'),
    (6, 'Alas Kaki');

INSERT INTO alat (id_alat, id_kategori, nama_alat, deskripsi, foto, harga_per_hari, stok_total, aktif) VALUES
    (1, 1, 'Tenda Dome 4 Orang', NULL, '412477f8a13a120e.jpg', 60000, 6, 1),
    (2, 1, 'Tenda Dome 2 Orang', NULL, '2bcefeb5d0a98230.jpg', 40000, 6, 1),
    (3, 2, 'Carrier 60L', NULL, '6042076e95692775.jpg', 80000, 5, 1),
    (4, 3, 'Sleeping Bag', NULL, '96102851a4e59a89.jpg', 15000, 12, 1),
    (5, 3, 'Matras Gulung', NULL, 'ac4e70a611e9d068.jpg', 8000, 15, 1),
    (6, 4, 'Kompor Portable', NULL, 'eb6af2094ab5ae81.jpg', 15000, 7, 1),
    (7, 4, 'Nesting Set', NULL, '097c152dc58101da.jpg', 15000, 6, 1),
    (8, 5, 'Headlamp', 'Lampu kepala untuk menerangi jalan atau mencari barang di dalam tenda. Kedua tangan tetap bebas saat digunakan.', 'ff5ba4d820a39c3f.jpg', 10000, 10, 1),
    (9, 5, 'Lampu Tenda LED', NULL, 'a359d5ed73e9f2fb.jpg', 8000, 10, 1),
    (11, 1, 'Flysheet', '', '4ce98017372fbd1c.jpg', 10000, 10, 1),
    (12, 2, 'Carrier 45L', 'Cocok untuk 2-3 hari', 'c98ebf7a273e2275.jpg', 30000, 6, 1),
    (13, 1, 'Kursi Outdoor', 'Untuk bersantai sambil melihat pemandangan', 'b83d5c8a4c87a435.jpg', 10000, 15, 1),
    (14, 3, 'manset', 'membantu menghatkan badan saat tidur', NULL, 20000, 6, 0),
    (15, 3, 'manset', 'membantu menghatkan badan saat tidur', NULL, 20000, 6, 0),
    (16, 3, 'manset', 'membantu menghatkan badan saat tidur', '2831cbcbe9e95676.jpg', 20000, 6, 1),
    (17, 3, 'thermal jacket', 'membantu menghangatkan badan', NULL, 20000, 6, 0),
    (18, 4, 'kompor portable', '', NULL, 9500, 5, 0),
    (19, 4, 'kompor portable', '', NULL, 8000, 7, 0),
    (20, 3, 'jaket termal', '', 'e210c6ea5d56e5d1.jpg', 15000, 8, 1),
    (21, 6, 'sepatu', '', '252704027b503dc8.jpg', 15000, 25, 1),
    (22, 1, 'tenda 6 orang', '', NULL, 50000, 4, 1),
    (23, 2, 'trakingpool', '', NULL, 55000, 4, 0),
    (24, 2, 'trakingpool', '', NULL, 15000, 5, 1),
    (25, 2, 'trakingpool', '', NULL, 15000, 5, 1),
    (26, 2, 'trakingpool', '', NULL, 20000, 6, 1);
-- CAMPGEAR KATALOG 2 SELESAI


INSERT INTO favorit_alat (
    id_pelanggan,
    id_alat
) VALUES (
    1,
    2
);


INSERT INTO transaksi (
    id_transaksi,
    id_pelanggan,
    id_admin,
    tgl_pesan,
    tgl_mulai,
    tgl_selesai,
    tgl_kembali,
    total_biaya,
    denda,
    status,
    kesepakatan_pengambilan,
    disetujui_pada,
    wajib_verifikasi
) VALUES

(
    1,
    1,
    1,
    '2026-10-02 09:00:00',
    '2026-10-05',
    '2026-10-07',
    '2026-10-07',
    158000,
    0,
    'selesai',
    'Simulasi pengambilan alat.',
    '2026-10-02 09:00:00',
    1
),

(
    2,
    1,
    NULL,
    '2026-10-10 10:00:00',
    '2026-10-15',
    '2026-10-16',
    NULL,
    60000,
    0,
    'dibatalkan',
    'Simulasi pembatalan oleh pelanggan.',
    '2026-10-10 10:00:00',
    1
);


INSERT INTO detail_transaksi (
    id_transaksi,
    id_alat,
    jumlah,
    harga_satuan,
    subtotal
) VALUES
    (1, 2, 1, 40000, 108000),
    (1, 6, 1, 15000, 50000),
    (2, 4, 2, 15000, 60000);


INSERT INTO pembayaran (
    id_transaksi,
    metode,
    jumlah,
    tgl_bayar,
    status
) VALUES (
    1,
    'qris',
    158000,
    '2026-10-02 09:10:00',
    'lunas'
);


COMMIT;
