-- Zeta Pilates Veritabanı Şeması (MySQL)
-- Bu dosya PHPMyAdmin veya herhangi bir MySQL istemcisi ile çalıştırılabilir.

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') DEFAULT 'student',
    is_verified TINYINT(1) DEFAULT 0,
    verification_code VARCHAR(10),
    verification_expires_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type ENUM('VIP', 'Duet', 'Group') NOT NULL,
    price INT NOT NULL,
    total_sessions INT NOT NULL DEFAULT 10,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    remaining_sessions INT NOT NULL,
    total_sessions_taken INT DEFAULT 0,
    status ENUM('Active', 'Completed', 'Cancelled') DEFAULT 'Active',
    start_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    class_date DATE NOT NULL,
    class_time TIME NOT NULL,
    class_type ENUM('VIP', 'Duet', 'Group') NOT NULL,
    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Varsayılan Paketleri Ekleyelim (Zehra Hanım'ın fiyatlarına göre)
INSERT INTO packages (name, type, price, total_sessions, description) VALUES
('Birebir Özel Ders (VIP Eğitim)', 'VIP', 8000, 10, 'Tamamen size özel tasarlanmış, hedeflerinize odaklı birebir çalışmalar.'),
('Düet Ders (İki Kişilik)', 'Duet', 6000, 10, 'Eşiniz veya arkadaşınızla birlikte katılabileceğiniz avantajlı özel ders seansları. Fiyat kişi başıdır.'),
('Grup Dersleri', 'Group', 5000, 10, 'Maksimum 4 kişilik butik gruplar halinde, eğitmen gözetiminde verimli çalışmalar.');

-- Test/Admin hesabı (Şifre: 123456 - Canlıya alırken değiştirilmeli)
-- bcrypt ile hashlenmis 123456 sifresi
INSERT INTO users (full_name, email, password_hash, role, is_verified) VALUES 
('Zehra A.', 'admin@zetapilates.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1),
('Test Öğrenci', 'ogrenci@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 1);

-- Test öğrencisine paket ekleyelim
INSERT INTO user_packages (user_id, package_id, remaining_sessions, total_sessions_taken, start_date) 
VALUES (2, 1, 8, 2, '2026-04-01');

-- Test öğrencisi için yaklaşan ders takvimi
INSERT INTO schedules (user_id, class_date, class_time, class_type, status) VALUES
(2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00', 'VIP', 'Scheduled'),
(2, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '14:30:00', 'VIP', 'Scheduled');
