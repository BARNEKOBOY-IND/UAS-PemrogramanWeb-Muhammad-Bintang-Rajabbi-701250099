# Sistem Manajemen Keuangan Pribadi

Proyek UAS Pemrograman Web 2 dengan tema **Sistem Manajemen Keuangan Pribadi** (NIM berakhiran `9`).

## Identitas
- **Nama:** Muhammad Bintang Rajabbi
- **NIM:** 701250099
- **Program Studi:** Sistem Informasi, Fakultas Sains dan Teknologi, UIN STS Jambi

## Fitur Utama
- **OOP PHP (`KeuanganPribadi`):** Menerapkan *encapsulation* (`private` pada `$saldo` dan `$transaksi`), *constructor*, *getter*, `tambahTransaksi()`, `cekStatus()`, dan `hitungTotal()`.
- **Percabangan & Perulangan:** Menggunakan `if`/`else` untuk validasi dan status saldo, `switch-case` untuk jenis transaksi (`masuk` / `keluar`), serta `foreach` untuk menghitung total dan merender riwayat transaksi.
- **Penyimpanan Session (`$_SESSION`):** Menyimpan *object* dan data transaksi selama sesi aktif tanpa basis data eksternal.
- **Antarmuka:** HTML dan Bootstrap.

## Cara Menjalankan
1. Simpan folder proyek di `htdocs` XAMPP (`C:\xampp\htdocs\Keuangan-Pribadi`).
2. Jalankan modul **Apache** di XAMPP (PHP 7.4.3).
3. Buka `http://localhost/Keuangan-Pribadi/` di browser.
