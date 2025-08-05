Dokumentasi API Video
Selamat datang di dokumentasi API Video! Proyek ini menyediakan API untuk mengambil daftar video dari folder processed beserta thumbnail-nya dari folder thumbnail. Video hanya dapat diakses melalui pemutar khusus di player.php. Dokumentasi ini menjelaskan cara penggunaan endpoint API, parameter yang didukung, format respons, dan cara mengembed video.
Fitur Utama

Metode HTTP: Mendukung GET dan OPTIONS.
Format Respons: JSON.
CORS: Mengizinkan akses dari semua domain (*). Dapat diubah ke domain spesifik jika diperlukan.
Caching: Menggunakan header Cache-Control dengan max-age=3600 (1 jam) dan ETag.
Keamanan: Video hanya dapat diakses melalui player.php atau domain videyz.com. API juga melakukan validasi path untuk mencegah path traversal.
Pencarian dan Pagination: Mendukung pencarian berdasarkan nama file (case-insensitive) dan pagination dengan parameter page dan limit.

Struktur Proyek

api.php: Endpoint utama untuk mengambil daftar video.
player.php: Pemutar khusus untuk menampilkan video.
processed/: Folder yang berisi file video (hanya mendukung ekstensi mp4, webm, ogg).
thumbnail/: Folder yang berisi thumbnail video.
index.html: Dokumentasi API dalam format HTML.

Persyaratan

Server: PHP 7.4 atau lebih tinggi.
Web Server: Apache/Nginx dengan konfigurasi CORS yang sesuai.
Folder: Pastikan folder processed dan thumbnail ada dan dapat diakses oleh server.
Batasan Hosting: Ukuran maksimum file video adalah 500MB.

Instalasi

Clone repository ini ke server Anda:git clone https://github.com/username/repository.git


Pastikan folder processed dan thumbnail ada di direktori root proyek.
Konfigurasi izin folder agar dapat dibaca oleh server:chmod -R 755 processed thumbnail


Host proyek pada server web dengan PHP yang mendukung CORS.
Akses dokumentasi melalui index.html atau langsung ke endpoint api.php.

Penggunaan API
Endpoint: GET /api.php
Mengambil daftar video dengan dukungan pagination dan pencarian.
Parameter Query



Nama
Tipe
Deskripsi
Wajib
Default



page
Integer
Nomor halaman untuk pagination
Tidak
1


limit
Integer
Jumlah video per halaman (maks. 100)
Tidak
10


search
String
Kata kunci untuk pencarian video
Tidak
''


Contoh Permintaan
GET /api.php?page=1&limit=10&search=example

Contoh Respons
{
    "total": 25,
    "page": 1,
    "limit": 10,
    "videos": [
        {
            "code": "video1",
            "video_url": "https://videyz.com/processed/video1.mp4",
            "thumbnail": "https://videyz.com/thumbnail/video1.jpg",
            "size": 5242880,
            "created_at": "2025-08-06 02:00:00"
        },
        ...
    ]
}

Respons Error

405 Method Not Allowed:{"error": "Metode HTTP tidak diizinkan"}


404 Not Found:{"error": "Endpoint tidak ditemukan"}


500 Internal Server Error:{"error": "Gagal membaca folder video atau thumbnail"}



Mengembed Video
Gunakan player.php untuk menampilkan video dengan parameter video yang berisi nama file video (termasuk ekstensi). Contoh:
<iframe src="https://videyz.com/player.php?video=video1.mp4" width="640" height="360" frameborder="0" allowfullscreen></iframe>

Catatan

Parameter video harus menyertakan ekstensi file (misalnya, .mp4).
Video hanya dapat diakses melalui player.php untuk alasan keamanan.
Jika video tidak ditemukan, player akan mengembalikan error 404.

Struktur Data Video
Setiap objek video dalam respons memiliki properti berikut:



Properti
Tipe
Deskripsi



code
String
Nama file tanpa ekstensi


video_url
String
URL lengkap ke file video


thumbnail
String
URL ke thumbnail atau default jika tidak ada


size
Integer
Ukuran file video dalam byte


created_at
String
Waktu pembuatan file (YYYY-MM-DD HH:MM:SS)


Keamanan

Validasi path untuk mencegah path traversal.
Hanya ekstensi file mp4, webm, dan ogg yang diizinkan.
Akses langsung ke folder processed diblokir kecuali melalui player.php atau domain videyz.com.

Keterbatasan

Maksimum limit adalah 100 video per halaman.
Thumbnail default digunakan jika thumbnail spesifik tidak ditemukan.
Error log dibuat jika folder processed atau thumbnail tidak dapat diakses.
Ukuran maksimum file video adalah 500MB.

Kontribusi
Silakan buat pull request untuk perbaikan atau penambahan fitur. Pastikan kode sesuai dengan standar keamanan dan dokumentasi diperbarui.
Lisensi
Proyek ini dilisensikan di bawah MIT License.