CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE targets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(120) NOT NULL,
    jenis ENUM('Hafalan','Amalan') NOT NULL DEFAULT 'Hafalan',
    deskripsi TEXT NULL,
    target_total INT NOT NULL DEFAULT 1,
    satuan VARCHAR(30) NOT NULL DEFAULT 'Halaman',
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_targets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    target_id INT NOT NULL,
    user_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    kelancaran ENUM('Lancar','Perlu Murojaah') NOT NULL DEFAULT 'Lancar',
    catatan VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_progress_target FOREIGN KEY (target_id) REFERENCES targets(id) ON DELETE CASCADE,
    CONSTRAINT fk_progress_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_progress_user_date ON progress(user_id, tanggal);
