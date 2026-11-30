<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Kerja Git</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef1f5; margin: 0; padding: 32px 16px; color: #2c3e50; }
        .wrap { max-width: 1100px; margin: auto; background: #fff; border-radius: 12px; padding: 26px; box-shadow: 0 4px 14px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 6px; font-size: 24px; }
        h2 { font-size: 18px; margin: 28px 0 10px; border-bottom: 2px solid #d35400; padding-bottom: 6px; }
        .sub { margin: 0; color: #5f6b7a; font-size: 14px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .lebar { min-width: 760px; }
        th { background: #1f3a5f; color: #fff; text-align: left; padding: 10px; vertical-align: top; }
        td { padding: 10px; border-bottom: 1px solid #e6e9ee; vertical-align: top; line-height: 1.5; }
        tr:nth-child(even) td { background: #fafbfc; }
        .identitas td:first-child { width: 34%; font-weight: bold; }
        .isi { color: #8a94a3; font-style: italic; }
        code { background: #f2f4f7; padding: 1px 5px; border-radius: 4px; color: #c0392b; }
        pre { background: #1e1e1e; color: #e6e6e6; padding: 14px; border-radius: 8px; overflow-x: auto; font-size: 13px; line-height: 1.5; }
        .ok { background: #27ae60; color: #fff; font-weight: bold; padding: 3px 8px; border-radius: 10px; font-size: 11px; white-space: nowrap; }
        .open { background: #e67e22; color: #fff; font-weight: bold; padding: 3px 8px; border-radius: 10px; font-size: 11px; white-space: nowrap; }
        ul, ol { padding-left: 20px; line-height: 1.7; font-size: 14px; }
        .kembali { display: inline-block; margin-top: 22px; padding: 8px 16px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Lembar Kerja Mahasiswa (LKM): Pengelolaan Proyek dengan Git</h1>
        <p class="sub">Tugas Pertemuan 18. Riwayat di bawah ini adalah hasil perintah Git yang benar-benar dijalankan pada proyek ini.</p>

        <h2>Identitas Mahasiswa &amp; Repositori</h2>
        <div class="table-wrap">
            <table class="identitas">
                <tr><td>Nama Lengkap / NIM</td><td>Agun Afriansah / 231011402455</td></tr>
                <tr><td>Kelas / Program Studi</td><td>07TPLP013 / Teknik Informatika</td></tr>
                <tr><td>Nama Proyek Web Laravel Mandiri</td><td>Sistem Informasi Direktori &amp; Inventaris Laboratorium Komputer Kampus (repositori <code>belajar-laravel</code>)</td></tr>
                <tr><td>URL Repositori GitHub</td><td><a href="https://github.com/Agun22/belajar-laravel" target="_blank">https://github.com/Agun22/belajar-laravel</a></td></tr>
                <tr><td>Verifikasi .gitignore (.env &amp; vendor aman?)</td><td><span class="ok">YA</span> Sudah diabaikan. Dari 98 file di commit awal, tidak ada <code>.env</code> maupun file di <code>vendor/</code>.</td></tr>
            </table>
        </div>

        <h2>Tabel Pencatatan Aktivitas Git Command &amp; Riwayat Commit</h2>
        <div class="table-wrap">
            <table class="lebar">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tahap / Aktivitas</th>
                        <th>Perintah Git yang Dijalankan</th>
                        <th>Branch &amp; Hash Commit</th>
                        <th>Status / Hasil Output</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Konfigurasi Identitas &amp; Inisialisasi</td>
                        <td><code>git config --global user.name</code> (sudah terisi), <code>git init</code>, <code>git branch -M main</code></td>
                        <td>main / (belum ada hash sebelum commit pertama)</td>
                        <td><span class="ok">Berhasil</span> Branch bawaan masih <code>master</code>, lalu diganti ke <code>main</code>.</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Commit Awal Proyek Mandiri</td>
                        <td><code>git add .</code> &amp;&amp; <code>git commit -m "Inisialisasi proyek belajar-laravel (Pertemuan 13-16)"</code></td>
                        <td>main / <code>a7e79a3</code></td>
                        <td><span class="ok">Berhasil</span> 98 file tercatat.</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Pembuatan &amp; Commit Branch Fitur 1</td>
                        <td><code>git checkout -b fitur-laporan-lab</code>, <code>git commit -m "Menambahkan laporan inventaris laboratorium ..."</code></td>
                        <td>fitur-laporan-lab / <code>14c13e9</code></td>
                        <td><span class="ok">Berhasil</span> Fitur Tugas 17 (PDF, CSV, cetak).</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Pembuatan &amp; Commit Branch Fitur 2</td>
                        <td><code>git checkout -b fitur-readme-dokumentasi</code>, <code>git commit -m "Menambahkan dokumentasi README proyek"</code></td>
                        <td>fitur-readme-dokumentasi / <code>29718bf</code></td>
                        <td><span class="ok">Berhasil</span> README.md + halaman LKM ini.</td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Penggabungan ke Branch Utama</td>
                        <td><code>git checkout main</code> &amp;&amp; <code>git merge fitur-laporan-lab</code></td>
                        <td>main / <code>14c13e9</code></td>
                        <td><span class="ok">Fast-forward</span> Tanpa conflict. Cabang <code>fitur-readme-dokumentasi</code> digabung dengan cara yang sama.</td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td>Sinkronisasi ke GitHub (Push)</td>
                        <td><code>git remote add origin https://github.com/Agun22/belajar-laravel.git</code> &amp; <code>git push -u origin main</code></td>
                        <td>origin/main</td>
                        <td><span class="ok">Tampil di GitHub: Ya</span> Output: <code>* [new branch] main -&gt; main</code>, 196 objek terkirim.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2>Riwayat Commit (<code>git log --oneline --graph --decorate</code>)</h2>
<pre>* 29718bf Menambahkan dokumentasi README proyek            (fitur-readme-dokumentasi)
* fecc967 Menambahkan halaman kontak kampus                 (fitur-kontak, Latihan 18.4)
* 6704144 Menambahkan modul halaman profil mahasiswa        (fitur-profil, Latihan 18 Praktik 3)
* 14c13e9 Menambahkan laporan inventaris laboratorium ...   (fitur-laporan-lab, Tugas 17)
* d10bfad Menambahkan modul laporan kas himpunan ...        (fitur-laporan-kas, Latihan 17)
* 82f500a Menambahkan route halaman tentang kampus          (Latihan 18 Praktik 2)
* a7e79a3 Inisialisasi proyek belajar-laravel (Pertemuan 13-16)</pre>
        <p class="sub">Jalankan <code>git log --oneline --graph --decorate</code> di terminal untuk melihat riwayat terbaru, termasuk commit halaman LKM ini.</p>

        <h2>Catatan Kendala / Analisis Refleksi</h2>
        <ol>
            <li><b>Nama branch bawaan <code>master</code>.</b> Setelah <code>git init</code>, branch aktif bernama <code>master</code>, sedangkan modul memakai <code>main</code>. Solusi: <code>git branch -M main</code>. Agar proyek berikutnya langsung <code>main</code>, jalankan <code>git config --global init.defaultBranch main</code>.</li>
            <li><b>Peringatan "CRLF will be replaced by LF".</b> Ini muncul karena Windows memakai akhir baris CRLF. Peringatan ini bukan error; isi kode tetap sama, Git hanya menyeragamkan akhir baris saat menyimpan.</li>
            <li><b>Paket baru mengubah <code>composer.json</code> dan <code>composer.lock</code>.</b> Pemasangan <code>barryvdh/laravel-dompdf</code> mengubah kedua file ini, jadi keduanya ikut di-commit. Dengan begitu, siapa pun yang meng-<code>clone</code> cukup menjalankan <code>composer install</code> untuk mendapat versi paket yang sama. Folder <code>vendor/</code> tetap tidak ikut ter-commit.</li>
            <li><b>Commit tercatat atas nama akun GitHub orang lain.</b> Identitas Git di laptop masih memakai email lama (<code>Agun@gmail.com</code>). GitHub mencocokkan penulis commit berdasarkan email, sehingga commit tampil atas nama akun lain yang memakai email tersebut. Solusi: atur ulang identitas dengan <code>git config --global user.name "Agun Afriansah"</code> dan <code>git config --global user.email</code> (email akun GitHub Agun22), tulis ulang penulis commit lama, lalu <code>git push --force origin --all</code>. Akibatnya semua hash commit berubah, dan tabel di atas sudah memakai hash yang baru.</li>
            <li><b>Push ke GitHub.</b> GitHub tidak menerima password biasa lewat HTTPS. Login dilakukan lewat jendela Git Credential Manager, lalu <code>git push -u origin main</code> berhasil tanpa kendala.</li>
        </ol>

        <h2>Bahan Diskusi Kelas (Bagian A)</h2>
        <p><b>Kasus 1: <code>.gitignore</code> dihapus lalu di-push ke repositori Public.</b></p>
        <ul>
            <li><b>Ukuran repositori:</b> folder <code>vendor/</code> (dan <code>node_modules/</code> bila ada) ikut terunggah. Isinya ribuan file berukuran puluhan sampai ratusan MB, padahal bisa diunduh ulang dengan <code>composer install</code>. Akibatnya push dan clone jadi sangat lambat, dan riwayat Git membengkak permanen.</li>
            <li><b>Keamanan:</b> file <code>.env</code> ikut terbuka untuk publik, termasuk <code>APP_KEY</code>, password database, dan API key. Siapa pun bisa memakainya untuk masuk ke database atau memalsukan sesi/enkripsi. Menghapus file di commit berikutnya tidak cukup karena isinya tetap ada di riwayat. Semua rahasia harus diganti, lalu jalankan <code>git rm --cached .env</code>.</li>
        </ul>
        <p><b>Kasus 2: tiga orang bekerja langsung di <code>main</code> tanpa branch.</b></p>
        <ul>
            <li>Kode yang belum selesai atau masih error dari satu orang langsung merusak <code>main</code> milik semua orang. Perubahan pada file bersama seperti <code>routes/web.php</code> juga sering saling bentrok atau tertimpa, sehingga menjelang presentasi tidak ada versi yang pasti stabil.</li>
            <li><b>Solusi branching:</b> setiap orang bekerja di cabang sendiri (<code>fitur-login</code>, <code>fitur-crud</code>, <code>fitur-laporan-pdf</code>). <code>main</code> tetap stabil, dan fitur baru digabung lewat <code>git merge</code> (atau Pull Request) setelah diuji. Kalau terjadi conflict, cukup diselesaikan satu kali di bagian yang bentrok.</li>
        </ul>

        <a href="{{ url('/daftar-tugas') }}" class="kembali">&laquo; Kembali ke Daftar Tugas &amp; Latihan</a>
    </div>
</body>
</html>
