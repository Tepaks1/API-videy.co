<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi API Video</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        h1, h2, h3 {
            color: #333;
        }
        pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
        }
        code {
            font-family: Consolas, monospace;
        }
        .endpoint {
            background: #e8f0fe;
            padding: 10px;
            border-left: 4px solid #4285f4;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f4f4f4;
        }
    </style>
</head>
<body>
    <h1>Dokumentasi API Video</h1>
    <p>API ini digunakan untuk mengambil daftar video dari folder <code>processed</code> beserta thumbnail-nya dari folder <code>thumbnail</code>. Video hanya dapat diakses melalui player khusus di <code>player.php</code>. Dokumentasi ini menjelaskan cara penggunaan endpoint API, parameter yang didukung, format respons, dan cara mengembed video.</p>

    <h2>Konfigurasi Umum</h2>
    <ul>
        <li><strong>Metode HTTP yang Didukung:</strong> GET, OPTIONS</li>
        <li><strong>Format Respons:</strong> JSON</li>
        <li><strong>Header CORS:</strong> Mengizinkan akses dari semua domain (<code>*</code>). Ubah ke domain spesifik jika diperlukan.</li>
        <li><strong>Cache:</strong> Menggunakan header <code>Cache-Control</code> dengan <code>max-age=3600</code> (1 jam) dan ETag untuk caching.</li>
        <li><strong>Akses Video:</strong> Video hanya dapat diakses melalui <code>player.php</code> atau domain <code>videyz.com</code> sesuai aturan keamanan.</li>
    </ul>

    <h2>Endpoint</h2>
    <div class="endpoint">
        <h3>GET /api.php</h3>
        <p>Mengambil daftar video dengan dukungan pagination dan pencarian.</p>
        
        <h4>Parameter Query</h4>
        <table>
            <tr>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Deskripsi</th>
                <th>Wajib</th>
                <th>Default</th>
            </tr>
            <tr>
                <td>page</td>
                <td>Integer</td>
                <td>Nomor halaman untuk pagination</td>
                <td>Tidak</td>
                <td>1</td>
            </tr>
            <tr>
                <td>limit</td>
                <td>Integer</td>
                <td>Jumlah video per halaman (maksimum 100)</td>
                <td>Tidak</td>
                <td>10</td>
            </tr>
            <tr>
                <td>search</td>
                <td>String</td>
                <td>Kata kunci untuk mencari video berdasarkan nama file (case-insensitive)</td>
                <td>Tidak</td>
                <td>'' (kosong)</td>
            </tr>
        </table>

        <h4>Contoh Permintaan</h4>
        <pre><code>GET /api.php?page=1&limit=10&search=example</code></pre>

        <h4>Contoh Respons</h4>
        <pre><code>{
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
}</code></pre>

        <h4>Respons Error</h4>
        <ul>
            <li><strong>405 Method Not Allowed</strong>: Jika metode HTTP selain GET atau OPTIONS digunakan.</li>
            <pre><code>{"error": "Metode HTTP tidak diizinkan"}</code></pre>
            <li><strong>404 Not Found</strong>: Jika endpoint tidak ditemukan.</li>
            <pre><code>{"error": "Endpoint tidak ditemukan"}</code></pre>
            <li><strong>500 Internal Server Error</strong>: Jika folder video atau thumbnail tidak dapat diakses.</li>
            <pre><code>{"error": "Gagal membaca folder video atau thumbnail"}</code></pre>
        </ul>
    </div>

    <h2>Cara Mengembed Video</h2>
    <p>Untuk menampilkan video di situs web Anda, gunakan <code>player.php</code> dengan parameter <code>video</code> yang berisi nama file video (termasuk ekstensi) dari respons API. Video hanya dapat diakses melalui player ini untuk alasan keamanan.</p>
    <h4>Contoh Embed dengan Iframe</h4>
    <pre><code>&lt;iframe src="https://videyz.com/player.php?video=video1.mp4" width="640" height="360" frameborder="0" allowfullscreen&gt;&lt;/iframe&gt;</code></pre>
    <p>Ganti <code>video1.mp4</code> dengan nama file video dari properti <code>video_url</code> di respons API (bagian setelah <code>/processed/</code>).</p>
    
    <h4>Catatan</h4>
    <ul>
        <li>Parameter <code>video</code> harus menyertakan ekstensi file (misalnya, <code>.mp4</code>, <code>.webm</code>, atau <code>.ogg</code>).</li>
        <li>Video akan diputar menggunakan pemutar HTML5 dengan dukungan autoplay dan kontrol.</li>
        <li>Jika video tidak ditemukan, player akan mengembalikan error 404.</li>
    </ul>

    <h2>Struktur Data Video</h2>
    <p>Setiap objek video dalam respons memiliki properti berikut:</p>
    <table>
        <tr>
            <th>Properti</th>
            <th>Tipe</th>
            <th>Deskripsi</th>
        </tr>
        <tr>
            <td>code</td>
            <td>String</td>
            <td>Nama file tanpa ekstensi</td>
        </tr>
        <tr>
            <td>video_url</td>
            <td>String</td>
            <td>URL lengkap ke file video (akses hanya melalui <code>player.php</code>)</td>
        </tr>
        <tr>
            <td>thumbnail</td>
            <td>String</td>
            <td>URL ke thumbnail video atau default thumbnail jika tidak ada</td>
        </tr>
        <tr>
            <td>size</td>
            <td>Integer</td>
            <td>Ukuran file video dalam byte</td>
        </tr>
        <tr>
            <td>created_at</td>
            <td>String</td>
            <td>Waktu pembuatan file (format: YYYY-MM-DD HH:MM:SS)</td>
        </tr>
    </table>

    <h2>Catatan Keamanan</h2>
    <ul>
        <li>API melakukan validasi path untuk mencegah path traversal.</li>
        <li>Ekstensi file yang diizinkan hanya <code>mp4</code>, <code>webm</code>, dan <code>ogg</code>.</li>
        <li>Pencarian bersifat case-insensitive dan berdasarkan nama file tanpa ekstensi.</li>
        <li>Pengurutan video dilakukan secara alfanumerik berdasarkan nama file (case-insensitive).</li>
        <li>Akses langsung ke file video di folder <code>processed</code> diblokir kecuali melalui <code>player.php</code> atau domain <code>videyz.com</code>.</li>
    </ul>

    <h2>Keterbatasan</h2>
    <ul>
        <li>Batas maksimum <code>limit</code> adalah 100 video per halaman.</li>
        <li>Thumbnail default digunakan jika thumbnail spesifik untuk video tidak ditemukan.</li>
        <li>Error log akan dibuat jika folder video atau thumbnail tidak dapat diakses.</li>
        <li>Ukuran maksimum file video untuk upload adalah 500MB (sesuai informasi hosting).</li>
    </ul>
</body>
</html>