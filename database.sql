-- Database untuk Sistem Absensi Kelas
-- Dibuat untuk aplikasi web absensi siswa

-- Membuat database
CREATE DATABASE IF NOT EXISTS absensi_kelas;
USE absensi_kelas;

-- Tabel users untuk autentikasi admin/guru
-- Tabel students untuk data siswa
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_siswa VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    foto_profil VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel absensi untuk mencatat kehadiran siswa
CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    hari ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu') NOT NULL,
    tanggal DATE NOT NULL,
    kehadiran ENUM('Hadir', 'Tidak Hadir', 'Sakit', 'Izin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Insert data user default (username: admin, password: admin123)
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: admin123

-- Insert data siswa contoh
INSERT INTO students (nama_siswa, jenis_kelamin) VALUES
('Ahmad Rahman', 'Laki-laki'),
('Siti Nurhaliza', 'Perempuan'),
('Budi Santoso', 'Laki-laki'),
('Maya Sari', 'Perempuan'),
('Rizki Pratama', 'Laki-laki'),
('Dewi Lestari', 'Perempuan'),
('Fajar Nugroho', 'Laki-laki'),
('Intan Permata', 'Perempuan'),
('Gilang Ramadhan', 'Laki-laki'),
('Nadia Putri', 'Perempuan');

-- Insert data absensi contoh
INSERT INTO absensi (student_id, hari, tanggal, kehadiran) VALUES
(1, 'Senin', '2025-01-13', 'Hadir'),
(2, 'Senin', '2025-01-13', 'Hadir'),
(3, 'Senin', '2025-01-13', 'Sakit'),
(4, 'Senin', '2025-01-13', 'Hadir'),
(5, 'Senin', '2025-01-13', 'Izin'),
(1, 'Selasa', '2025-01-14', 'Hadir'),
(2, 'Selasa', '2025-01-14', 'Tidak Hadir'),
(3, 'Selasa', '2025-01-14', 'Hadir'),
(4, 'Selasa', '2025-01-14', 'Hadir'),
(5, 'Selasa', '2025-01-14', 'Hadir');

-- Index untuk performa query yang lebih baik
CREATE INDEX idx_absensi_student_id ON absensi(student_id);
CREATE INDEX idx_absensi_tanggal ON absensi(tanggal);
CREATE INDEX idx_absensi_kehadiran ON absensi(kehadiran);
CREATE INDEX idx_students_nama ON students(nama_siswa);
