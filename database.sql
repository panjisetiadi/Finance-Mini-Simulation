CREATE DATABASE finance_app;
USE finance_app;

CREATE TABLE kontrak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kontrak_no VARCHAR(20),
    client_name VARCHAR(100),
    otr BIGINT,
    dp BIGINT,
    tenor INT,
    bunga DECIMAL(5,2),
    pokok_utang BIGINT,
    angsuran_per_bulan BIGINT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jadwal_angsuran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kontrak_no VARCHAR(20),
    angsuran_ke INT,
    angsuran_per_bulan BIGINT,
    tanggal_jatuh_tempo DATE
);