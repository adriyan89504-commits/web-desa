
CREATE DATABASE IF NOT EXISTS db_desa;

USE db_desa;



CREATE TABLE IF NOT EXISTS berita (

    id INT AUTO_INCREMENT PRIMARY KEY,

    judul VARCHAR(150) NOT NULL,

    isi TEXT NOT NULL,

    tanggal DATE NOT NULL

);



CREATE TABLE IF NOT EXISTS layanan_warga (

    id INT AUTO_INCREMENT PRIMARY KEY,

    nama_warga VARCHAR(100) NOT NULL,

    nik VARCHAR(20) NOT NULL,

    jenis_layanan VARCHAR(100) NOT NULL,

    keterangan TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);



INSERT INTO berita (judul, isi, tanggal) VALUES

('Musyawarah Perencanaan Pembangunan Desa 2026', 'Pemerintah desa mengundang perwakilan warga untuk membahas prioritas pembangunan infrastruktur dan pemberdayaan UMKM desa.', '2026-11-20'),

('Jadwal Posyandu & Pemeriksaan Kesehatan Gratis', 'Kegiatan pelayanan kesehatan ibu, balita, dan lansia bertempat di Balai Desa mulai pukul 08.00 WIB.', '2026-11-25');

