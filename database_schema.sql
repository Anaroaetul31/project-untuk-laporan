-- Dasar Database untuk Sistem HRD & Absensi

-- 1. Tabel Lokasi Kantor (Untuk acuan jarak absensi)
CREATE TABLE office_locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    radius_allowed INT NOT NULL COMMENT 'Radius maksimal dalam meter',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Pegawai
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_code VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20),
    position VARCHAR(100),
    department VARCHAR(100),
    base_salary DECIMAL(15, 2) DEFAULT 0,
    office_id INT, -- Berelasi ke lokasi kantor tempat dia harus absen
    role ENUM('admin', 'hrd', 'employee') DEFAULT 'employee',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (office_id) REFERENCES office_locations(id)
);

-- 3. Tabel Absensi (Clock In & Clock Out)
CREATE TABLE attendances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    date DATE NOT NULL,
    
    -- Data Absen Masuk
    clock_in_time TIME,
    clock_in_lat DECIMAL(10, 8),
    clock_in_long DECIMAL(11, 8),
    clock_in_distance INT COMMENT 'Jarak meter dari kantor saat absen',
    clock_in_photo_url VARCHAR(255),
    
    -- Data Absen Pulang
    clock_out_time TIME,
    clock_out_lat DECIMAL(10, 8),
    clock_out_long DECIMAL(11, 8),
    clock_out_distance INT,
    clock_out_photo_url VARCHAR(255),
    
    status ENUM('present', 'late', 'half_day', 'absent') DEFAULT 'present',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id)
);

-- 4. Tabel Pengajuan Cuti / Sakit
CREATE TABLE leave_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    leave_type ENUM('sick', 'annual_leave', 'unpaid_leave') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT NOT NULL,
    attachment_url VARCHAR(255) COMMENT 'Bukti surat dokter dll',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by INT COMMENT 'ID HRD/Admin yang menyetujui',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (approved_by) REFERENCES employees(id)
);

-- 5. Tabel Penggajian (Payroll)
CREATE TABLE payrolls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    month VARCHAR(20) NOT NULL COMMENT 'Contoh: Oktober 2026',
    basic_salary DECIMAL(15, 2) NOT NULL,
    allowance DECIMAL(15, 2) DEFAULT 0,
    deduction DECIMAL(15, 2) DEFAULT 0 COMMENT 'Potongan telat/absen dll',
    net_salary DECIMAL(15, 2) NOT NULL,
    status ENUM('draft', 'paid') DEFAULT 'draft',
    payment_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id)
);
