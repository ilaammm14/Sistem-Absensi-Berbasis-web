-- ===================================
-- PANDUAN EDIT DATA MAHASISWA
-- ===================================

-- 1. LIHAT DATA MAHASISWA SAAT INI
SELECT id_user, username, nim, nama_lengkap, email, role 
FROM users 
WHERE role = 'mahasiswa';

-- 2. EDIT PASSWORD MAHASISWA
-- Contoh: Ganti password John Doe menjadi "john123"
UPDATE users 
SET password = '$2y$10$lQ.4uFEd3EvP0jnB0FYzIeme/JO2ADTr0.BACmGVLZXv3N/j7uVmu' 
WHERE username = 'mahasiswa1';

-- Contoh: Ganti password Jane Smith menjadi "jane123"
UPDATE users 
SET password = '$2y$10$79DmzRPo8YSZHYRQS6mx.O5ttTB55Za8VRFVI8P2ubZe8Rlk0Hc5.' 
WHERE username = 'mahasiswa2';

-- 3. EDIT NAMA MAHASISWA
-- Contoh: Ganti nama John Doe
UPDATE users 
SET nama_lengkap = 'John Doe Pratama' 
WHERE username = 'mahasiswa1';

-- 4. EDIT NIM MAHASISWA
-- Contoh: Ganti NIM John Doe
UPDATE users 
SET nim = '2024101' 
WHERE username = 'mahasiswa1';

-- 5. EDIT USERNAME MAHASISWA
-- Contoh: Ganti username John Doe
UPDATE users 
SET username = 'john_doe' 
WHERE username = 'mahasiswa1';

-- 6. EDIT EMAIL MAHASISWA
-- Contoh: Ganti email John Doe
UPDATE users 
SET email = 'john.doe@university.ac.id' 
WHERE username = 'mahasiswa1';

-- 7. EDIT MULTIPLE DATA SEKALIGUS
-- Contoh: Edit semua data John Doe sekaligus
UPDATE users 
SET 
    nama_lengkap = 'John Doe Pratama',
    nim = '2024101',
    username = 'john_doe',
    email = 'john.doe@university.ac.id',
    password = '$2y$10$lQ.4uFEd3EvP0jnB0FYzIeme/JO2ADTr0.BACmGVLZXv3N/j7uVmu'
WHERE id_user = 2;

-- 8. TAMBAH MAHASISWA BARU
INSERT INTO users (username, nim, role, email, password, nama_lengkap, created_at, updated_at) 
VALUES (
    'mahasiswa6',
    '2024006',
    'mahasiswa',
    'mahasiswa6@example.com',
    '$2y$10$XqlImjVOmfJcHGPHsQTU8etM6R8tc7hr6YxH4y1SkwtqtN327wMtK',
    'Andi Wijaya',
    NOW(),
    NOW()
);

-- 9. HAPUS MAHASISWA
-- HATI-HATI! Ini akan menghapus semua data absensi mahasiswa juga
DELETE FROM absensi WHERE id_user = 6;  -- Hapus absensi dulu
DELETE FROM users WHERE id_user = 6;    -- Baru hapus user

-- 10. VERIFIKASI PERUBAHAN
SELECT id_user, username, nim, nama_lengkap, email, role 
FROM users 
WHERE role = 'mahasiswa'
ORDER BY id_user;