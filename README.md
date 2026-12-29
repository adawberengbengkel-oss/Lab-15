# Pertemuan 15 — Presentasi Proyek & Strategi Mengajarkan OOP

- **Nama:** Rabiatul Adawiyah
- **NIM:** 24.24.032999
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Ringkasan Arsitektur Proyek
- **PDO & Config (`config/database.php`):** Koneksi basis data terpusat dengan *prepared statement* (aman dari SQL Injection).
- **Repository Pattern (`src/Repositories/`):** Memisahkan akses data dari logika bisnis.
- **Service & Strategy (`src/Services/`):** Menghitung nilai akhir (`RataRata` / `Berbobot` 30%/30%/40%).
- **MVC Controller (`src/Controllers/` & `public/index.php`):** Mengatur alur permintaan dan respons.

## Strategi Mengajarkan OOP di SMK
1. Mulai dari analogi dunia nyata (misalnya kartu siswa dan rapor).
2. Kenalkan enkapsulasi dan *interface* sebelum *design pattern*.
3. Latih membaca kode lewat *code review* berpasangan.
