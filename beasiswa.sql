CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama    VARCHAR(50),
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin', 'user') NOT NULL
);

CREATE TABLE beasiswa_data (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no INT,
  nama_siswa VARCHAR(255),
  nisn VARCHAR(50),
  kelas VARCHAR(20),
  nilai INT,
  penghasilan VARCHAR(100),
  keaktifan VARCHAR(100),
  ekstrakurikuler VARCHAR(100)
);

CREATE TABLE alternatif (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL,
  nama VARCHAR(100) NOT NULL
);


CREATE TABLE kriteria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  tipe_preferensi ENUM('usual','quasi','linear','level','linear_quasi','gaussian') NOT NULL,
  p DECIMAL(10,4) DEFAULT NULL,
  q DECIMAL(10,4) DEFAULT NULL,
  sigma DECIMAL(10,4) DEFAULT NULL,
  gunakan_bobot TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE nilai (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_alternatif INT NOT NULL,
  id_kriteria INT NOT NULL,
  nilai DECIMAL(10,4) NOT NULL,
  FOREIGN KEY (id_alternatif) REFERENCES alternatif(id) ON DELETE CASCADE,
  FOREIGN KEY (id_kriteria) REFERENCES kriteria(id) ON DELETE CASCADE
);

CREATE TABLE hasil_perhitungan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_siswa VARCHAR(100) NOT NULL,
  kode_alternatif VARCHAR(20) NOT NULL,
  leaving DECIMAL(10,4) NOT NULL,
  entering DECIMAL(10,4) NOT NULL,
  netflow DECIMAL(10,4) NOT NULL,
  peringkat INT NOT NULL,
  tahun YEAR NOT NULL,
  kuota INT NOT NULL,
  keterangan VARCHAR(20) NOT NULL
);

CREATE TABLE konversi_huruf (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_kriteria INT NOT NULL,
  huruf VARCHAR(10) NOT NULL,
  bobot INT NOT NULL,
  FOREIGN KEY (id_kriteria) REFERENCES kriteria(id) ON DELETE CASCADE
);

CREATE TABLE konversi_bobot (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_kriteria INT NOT NULL,
  min DECIMAL(10,4) NOT NULL,
  max DECIMAL(10,4) NOT NULL,
  bobot INT NOT NULL,
  keterangan VARCHAR(100),
  FOREIGN KEY (id_kriteria) REFERENCES kriteria(id) ON DELETE CASCADE
);

INSERT INTO users (nama, username, password, role) VALUES 
('Admin','admin', MD5('admin123'), 'admin'), 
('User','user', MD5('user123'), 'user');
