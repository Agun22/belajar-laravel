<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Keamanan Web</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef1f5; margin: 0; padding: 32px 16px; color: #2c3e50; }
        .wrap { max-width: 1100px; margin: auto; background: #fff; border-radius: 12px; padding: 26px; box-shadow: 0 4px 14px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 6px; font-size: 24px; }
        h2 { font-size: 18px; margin: 28px 0 10px; border-bottom: 2px solid #1b365d; padding-bottom: 6px; }
        .sub { margin: 0; color: #5f6b7a; font-size: 14px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .lebar { min-width: 820px; }
        th { background: #1b365d; color: #fff; text-align: left; padding: 10px; vertical-align: top; }
        td { padding: 10px; border-bottom: 1px solid #e6e9ee; vertical-align: top; line-height: 1.5; }
        tr:nth-child(even) td { background: #fafbfc; }
        .identitas td:first-child { width: 30%; font-weight: bold; }
        code { background: #f2f4f7; padding: 1px 5px; border-radius: 4px; color: #c0392b; word-break: break-word; }
        .aman { background: #27ae60; color: #fff; font-weight: bold; padding: 3px 8px; border-radius: 10px; font-size: 11px; white-space: nowrap; }
        .fix { background: #2980b9; color: #fff; font-weight: bold; padding: 3px 8px; border-radius: 10px; font-size: 11px; white-space: nowrap; }
        .rentan { background: #c0392b; color: #fff; font-weight: bold; padding: 3px 8px; border-radius: 10px; font-size: 11px; white-space: nowrap; }
        .na { background: #95a5a6; color: #fff; font-weight: bold; padding: 3px 8px; border-radius: 10px; font-size: 11px; white-space: nowrap; }
        .ringkas { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 18px; }
        .stat { flex: 1 1 170px; background: #f2f6fb; border-left: 4px solid #1b365d; padding: 12px 14px; border-radius: 6px; }
        .stat b { display: block; font-size: 22px; }
        .stat span { font-size: 13px; color: #5f6b7a; }
        a { color: #2980b9; }
        .kembali { display: inline-block; margin-top: 22px; padding: 8px 16px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Lembar Kerja Audit Keamanan Web (XSS &amp; SQL Injection)</h1>
        <p class="sub">Tugas Pertemuan 19. Proyek mandiri: E-Perpustakaan Kampus &amp; Direktori Laboratorium Komputer (repositori <code>belajar-laravel</code>).</p>

        <div class="table-wrap" style="margin-top: 16px;">
            <table class="identitas">
                <tr><td>Nama Lengkap / NIM</td><td>Agun Afriansah / 231011402455</td></tr>
                <tr><td>Kelas / Program Studi</td><td>07TPLP013 / Teknik Informatika</td></tr>
                <tr><td>URL Repositori GitHub</td><td><a href="https://github.com/Agun22/belajar-laravel" target="_blank">https://github.com/Agun22/belajar-laravel</a></td></tr>
                <tr><td>Commit Audit</td><td><code>git commit -m "Audit keamanan XSS dan SQL Injection"</code> (branch <code>fitur-audit-keamanan</code>, digabung ke <code>main</code>)</td></tr>
            </table>
        </div>

        <div class="ringkas">
            <div class="stat"><b>0</b><span>view memakai <code>&#123;!! !!&#125;</code></span></div>
            <div class="stat"><b>0</b><span>query SQL mentah (raw) di folder <code>app/</code></span></div>
            <div class="stat"><b>1</b><span>celah XSS ditemukan &amp; diperbaiki</span></div>
            <div class="stat"><b>15</b><span>skenario uji otomatis <code>AuditKeamananTest</code> PASS</span></div>
        </div>

        <h2>1. Audit &amp; Uji Anti-XSS pada View Blade</h2>
        <div class="table-wrap">
            <table class="lebar">
                <thead><tr><th>No</th><th>Pemeriksaan</th><th>Lokasi</th><th>Hasil Audit</th><th>Status</th></tr></thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Pencarian sintaks <code>&#123;!! !!&#125;</code> di seluruh file <code>.blade.php</code></td>
                        <td><code>resources/views/</code> (semua file)</td>
                        <td>Tidak ada satu pun. Semua data dicetak dengan <code>&#123;&#123; &#125;&#125;</code> sehingga otomatis melewati <code>e()</code>/<code>htmlspecialchars</code>.</td>
                        <td><span class="aman">AMAN</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>JavaScript yang menyisipkan data API ke halaman lewat <code>innerHTML</code></td>
                        <td><code>client_mahasiswa.blade.php</code></td>
                        <td>Baris tabel disusun sebagai teks HTML dari data API (<code>nim</code>, <code>nama</code>, <code>jurusan</code>), lalu ditambahkan dengan <code>innerHTML +=</code>. Akibatnya, nama berisi <code>&lt;img src=x onerror=alert(1)&gt;</code> akan dijalankan browser setiap kali halaman dibuka (DOM-based/Stored XSS).</td>
                        <td><span class="fix">DIPERBAIKI</span> Diganti dengan <code>document.createElement</code> + <code>textContent</code>.</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>JavaScript katalog buku</td>
                        <td><code>perpus_katalog_api.blade.php</code></td>
                        <td>Sejak Tugas 15 sudah memakai <code>textContent</code>. <code>innerHTML</code> hanya dipakai untuk teks statis buatan sendiri (bukan data pengguna).</td>
                        <td><span class="aman">AMAN</span></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Input tautan URL (<code>href</code>) dari pengguna</td>
                        <td>Seluruh form proyek</td>
                        <td>Proyek tidak memiliki input URL dari pengguna, jadi aturan <code>url:http,https</code> belum diperlukan.</td>
                        <td><span class="na">TIDAK BERLAKU</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p><b>Hasil uji payload XSS</b> (dilihat di tampilan browser dan Inspect Element):</p>
        <div class="table-wrap">
            <table class="lebar">
                <thead><tr><th>No</th><th>Payload</th><th>Fitur / URL yang Diuji</th><th>Hasil di Browser</th><th>Hasil Inspect Element</th></tr></thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code></td>
                        <td>Nama pada <a href="{{ url('/perpus/register') }}">/perpus/register</a>, lalu ditampilkan di <code>/perpus/dashboard</code></td>
                        <td>Tidak ada pop-up. Nama tampil sebagai teks apa adanya.</td>
                        <td><code>&amp;lt;script&amp;gt;alert(&amp;#039;XSS&amp;#039;)&amp;lt;/script&amp;gt;</code></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><code>&lt;img src=x onerror=alert(1)&gt;</code></td>
                        <td>Judul buku di <a href="{{ url('/perpus/katalog-api') }}">/perpus/katalog-api</a> (Stored XSS lewat API)</td>
                        <td>Tidak ada pop-up. Judul tampil sebagai teks di tabel.</td>
                        <td>Sel tabel berisi node teks, bukan elemen <code>&lt;img&gt;</code>.</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><code>&lt;img src=x onerror=alert(1)&gt;</code></td>
                        <td>Nama mahasiswa di <a href="{{ url('/client-mahasiswa') }}">/client-mahasiswa</a></td>
                        <td><b>Sebelum perbaikan:</b> pop-up muncul. <b>Sesudah:</b> tampil sebagai teks.</td>
                        <td>Sesudah perbaikan berupa node teks (<code>textContent</code>).</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Kedua payload di atas</td>
                        <td>Parameter URL <a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa=%3Cscript%3Ealert(1)%3C%2Fscript%3E') }}">/laboratorium/simulasi/LAB01?mahasiswa=...</a> (Reflected XSS)</td>
                        <td>Ditolak validasi angka, lalu ditampilkan sebagai pesan try-catch berupa teks.</td>
                        <td>Payload tercetak sebagai entitas <code>&amp;lt;</code> <code>&amp;gt;</code>.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2>2. Audit &amp; Uji Anti-SQL Injection pada Controller/Model</h2>
        <div class="table-wrap">
            <table class="lebar">
                <thead><tr><th>No</th><th>Lokasi Kueri</th><th>Cara Akses Database</th><th>Status</th></tr></thead>
                <tbody>
                    <tr><td>1</td><td>Seluruh folder <code>app/</code></td><td>Dicari <code>DB::select</code>, <code>DB::statement</code>, <code>DB::unprepared</code>, <code>whereRaw</code>, <code>orderByRaw</code>, <code>havingRaw</code>: <b>tidak ditemukan</b>.</td><td><span class="aman">AMAN</span></td></tr>
                    <tr><td>2</td><td><code>Api/BukuApiController</code> (Tugas 15)</td><td>Eloquent <code>find()</code>, <code>create()</code>, <code>update()</code>. Pencarian baru <code>?q=</code> memakai <code>where('...', 'like', ...)</code> (parameter binding) + <code>Validator</code> (<code>nullable|string|max:50</code>). Pengurutan <code>?sort=</code> dibatasi whitelist <code>in_array(..., true)</code>.</td><td><span class="fix">DITAMBAHKAN AMAN</span></td></tr>
                    <tr><td>3</td><td><code>PerpusAuthController</code> &amp; <code>AuthController</code> (login)</td><td><code>$request-&gt;validate()</code> (format email) + <code>Auth::attempt()</code> (Eloquent binding + cek hash Bcrypt).</td><td><span class="aman">AMAN</span></td></tr>
                    <tr><td>4</td><td><code>Api/MahasiswaApiController</code></td><td>Eloquent <code>orderBy('id')</code>, <code>find()</code>, <code>create($request-&gt;only(...))</code>.</td><td><span class="aman">AMAN</span></td></tr>
                    <tr><td>5</td><td><code>LaboratoriumController</code>, <code>LaporanLaboratoriumController</code></td><td>Data dari Model statis (array), tidak ada kueri database. Filter status memakai whitelist.</td><td><span class="na">TANPA DATABASE</span></td></tr>
                </tbody>
            </table>
        </div>

        <p><b>Hasil uji payload SQL Injection:</b></p>
        <div class="table-wrap">
            <table class="lebar">
                <thead><tr><th>No</th><th>Payload</th><th>Fitur / URL yang Diuji</th><th>Hasil</th></tr></thead>
                <tbody>
                    <tr><td>1</td><td><code>' OR '1'='1</code></td><td>Pencarian <a href="{{ url('/api/buku?q=%27%20OR%20%271%27%3D%271') }}" target="_blank">/api/buku?q=...</a> dan form Cari di <code>/perpus/katalog-api</code></td><td>Status 200, <code>jumlah_data: 0</code>. Payload dicari sebagai teks biasa, tidak ada data yang bocor.</td></tr>
                    <tr><td>2</td><td><code>' UNION SELECT 1,2,3 -- </code></td><td>Pencarian yang sama</td><td>Status 200, <code>jumlah_data: 0</code>, tidak ada error SQL.</td></tr>
                    <tr><td>3</td><td><code>id;DROP TABLE bukus</code></td><td>Pengurutan <a href="{{ url('/api/buku?sort=id%3BDROP%20TABLE%20bukus') }}" target="_blank">/api/buku?sort=...</a></td><td>Ditolak whitelist, urutan kembali ke <code>id</code>, tabel <code>bukus</code> tetap utuh.</td></tr>
                    <tr><td>4</td><td><code>' OR '1'='1' -- </code></td><td>Kolom email di <a href="{{ url('/perpus/login') }}">/perpus/login</a></td><td>Ditolak validasi format email, tidak login.</td></tr>
                    <tr><td>5</td><td><code>' OR '1'='1</code></td><td>Kolom password di <code>/perpus/login</code></td><td>Login gagal ("email atau password salah"). Password dicocokkan sebagai hash, bukan bagian dari SQL.</td></tr>
                    <tr><td>6</td><td><code>q[]=x</code> (array) dan teks lebih dari 50 karakter</td><td><code>/api/buku?q[]=x</code></td><td>Ditolak dengan <b>422</b> JSON (bukan error 500).</td></tr>
                </tbody>
            </table>
        </div>

        <h2>3. Verifikasi Pertahanan Pendukung</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Pertahanan</th><th>Hasil Pemeriksaan</th><th>Status</th></tr></thead>
                <tbody>
                    <tr><td><code>@csrf</code> pada form POST</td><td>6 dari 6 form POST (login, register, logout pada Portal Akademik &amp; E-Perpustakaan) memakai <code>@csrf</code>, ditambah form komentar <code>/lab-keamanan</code>.</td><td><span class="aman">AMAN</span></td></tr>
                    <tr><td><code>protected $fillable</code></td><td><code>User</code> (name, email, password, role), <code>Mahasiswa</code>, <code>Buku</code>, <code>Anggota</code>, <code>Komentar</code>. <code>Laboratorium</code> &amp; <code>MataKuliah</code> bukan model Eloquent.</td><td><span class="aman">AMAN</span></td></tr>
                    <tr><td>Cookie sesi (<code>config/session.php</code>)</td><td><code>'http_only' =&gt; true</code>, <code>'same_site' =&gt; 'lax'</code>.</td><td><span class="aman">AMAN</span></td></tr>
                    <tr><td>Penyimpanan password</td><td><code>Hash::make()</code> (Bcrypt), terlihat acak di phpMyAdmin.</td><td><span class="aman">AMAN</span></td></tr>
                    <tr><td><code>APP_DEBUG</code></td><td>Bernilai <code>true</code> karena masih tahap pengembangan di laptop. Wajib diubah ke <code>false</code> dan <code>APP_ENV=production</code> saat di-hosting.</td><td><span class="na">CATATAN</span></td></tr>
                </tbody>
            </table>
        </div>

        <h2>4. Ringkasan Temuan &amp; Perbaikan</h2>
        <div class="table-wrap">
            <table class="lebar">
                <thead><tr><th>No</th><th>File / URL</th><th>Jenis Celah</th><th>Penyebab</th><th>Perbaikan</th><th>Status</th></tr></thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><code>client_mahasiswa.blade.php</code><br><a href="{{ url('/client-mahasiswa') }}">/client-mahasiswa</a></td>
                        <td>DOM-based / Stored XSS</td>
                        <td>Data API disisipkan ke tabel lewat <code>innerHTML +=</code>.</td>
                        <td>Setiap sel dibuat dengan <code>createElement</code> dan diisi <code>textContent</code>. Tombol hapus memakai <code>addEventListener</code>, bukan <code>onclick</code> di dalam teks HTML.</td>
                        <td><span class="fix">DIPERBAIKI</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><code>Api/BukuApiController@index</code><br><code>/perpus/katalog-api</code></td>
                        <td>Fitur pencarian belum ada</td>
                        <td>Katalog hanya bisa ditampilkan semua, sehingga uji SQLi pada pencarian belum bisa dilakukan.</td>
                        <td>Ditambahkan pencarian <code>?q=</code> + urutan <code>?sort=</code> dengan Validator, Eloquent binding, dan whitelist kolom.</td>
                        <td><span class="fix">DITAMBAHKAN</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><code>KeamananController@index</code> (Latihan 19)<br><a href="{{ url('/lab-keamanan?q[]=x') }}">/lab-keamanan?q[]=x</a></td>
                        <td>Runtime Error (bukan kebocoran data)</td>
                        <td>Kode modul tidak memvalidasi <code>q</code>, sehingga array memicu "Array to string conversion" dan error 500.</td>
                        <td>Tidak diubah karena kode latihan harus sama dengan modul. Solusinya sudah diterapkan di proyek sendiri (temuan no. 2): <code>'q' =&gt; 'nullable|string|max:50'</code>.</td>
                        <td><span class="na">CATATAN</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="sub" style="margin-top: 14px;">Seluruh skenario di atas diuji otomatis lewat <code>php artisan test --filter AuditKeamananTest</code> (Tugas) dan <code>KeamananLabTest</code> (Latihan).</p>

        <a href="{{ url('/daftar-tugas') }}" class="kembali">&laquo; Kembali ke Daftar Tugas &amp; Latihan</a>
    </div>
</body>
</html>
