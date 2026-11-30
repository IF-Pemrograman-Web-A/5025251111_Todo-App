# 5025251111_Todo-App

# Identitas

Nama : Ahmad Rafli Syarif Attallah<br>
NRP : 5025251111<br>
Kelas : Pemrograman Web (A)<br>

# Deskripsi
# [E07] The Surface Realm — Web Deployment

## Informasi Deployment
- **Live URL (HTTPS):** https://username.alwaysdata.net
- **Jenis Hosting:** PaaS / Managed Cloud Hosting (AlwaysData)
- **Web Server & Database:** Apache + PHP 8.2 (`mysqli`) + MySQL

## Langkah-Langkah Deployment
1. **Persiapan Kode & Environment:**
   - Memisahkan kredensial database ke dalam file `.env` dan menambahkan `.env` ke `.gitignore`.
   - Menyediakan template `.env.example` pada repositori.
2. **Export & Import Database:**
   - Melakukan export struktur dan data awal dari database lokal ke file `todo_app.sql`.
   - Membuat database dan user khusus di server hosting, lalu mengimpor `todo_app.sql` melalui phpMyAdmin.
3. **Upload Aplikasi & Konfigurasi Produksi:**
   - Mengunggah seluruh file frontend, `api/tasks.php`, dan aset PWA ke direktori root web server (`www/`).
   - Membuat file `.env` khusus produksi di server dengan `APP_ENV=production` dan `APP_DEBUG=false`.
4. **Verifikasi HTTPS & API:**
   - Memastikan sertifikat SSL/TLS aktif sehingga aplikasi dapat diakses melalui protokol `https://` serta seluruh endpoint REST API (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`) berjalan normal.
