# Checklist Code Review (Kelompok Lain)

- [ ] Penamaan kelas, metode, dan variabel konsisten (PSR-12 / camelCase).
- [ ] Menggunakan `declare(strict_types=1)` dan *type hint*.
- [ ] Akses database memakai PDO *prepared statement*.
- [ ] Logika bisnis tidak menumpuk di *controller* atau *view*.
- [ ] Dokumentasi instalasi dan contoh penggunaan tersedia di `README.md`.

## Catatan Temuan & Perbaikan
- **Temuan:** Validasi input nilai belum membatasi rentang `0–100`.
- **Rekomendasi:** Tambahkan guard clause di `PenilaianService` sebelum UAS pekan 16.
