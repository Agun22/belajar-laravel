<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengujian &amp; Debugging</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef1f5; margin: 0; padding: 32px 16px; color: #2c3e50; }
        .wrap { max-width: 1100px; margin: auto; background: #fff; border-radius: 12px; padding: 26px; box-shadow: 0 4px 14px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 6px; font-size: 24px; }
        h2 { font-size: 18px; margin: 28px 0 10px; border-bottom: 2px solid #16a085; padding-bottom: 6px; }
        .sub { margin: 0; color: #5f6b7a; font-size: 14px; }
        .ringkas { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 18px; }
        .stat { flex: 1 1 160px; background: #f4f8f7; border-left: 4px solid #16a085; padding: 12px 14px; border-radius: 6px; }
        .stat b { display: block; font-size: 22px; }
        .stat span { font-size: 13px; color: #5f6b7a; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 760px; }
        th { background: #2c3e50; color: #fff; text-align: left; padding: 10px; vertical-align: top; }
        td { padding: 10px; border-bottom: 1px solid #e6e9ee; vertical-align: top; line-height: 1.5; }
        tr:nth-child(even) td { background: #fafbfc; }
        .pass { background: #27ae60; color: #fff; font-weight: bold; padding: 3px 8px; border-radius: 10px; font-size: 11px; white-space: nowrap; }
        .open { background: #e67e22; color: #fff; font-weight: bold; padding: 3px 8px; border-radius: 10px; font-size: 11px; white-space: nowrap; }
        code { background: #f2f4f7; padding: 1px 5px; border-radius: 4px; color: #c0392b; word-break: break-all; }
        a { color: #2980b9; }
        .kembali { display: inline-block; margin-top: 22px; padding: 8px 16px; background: #2c3e50; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Laporan Hasil Temuan Uji Coba &amp; Debugging</h1>
        <p class="sub">Tugas Pertemuan 16. Proyek mandiri: <b>Direktori &amp; Inventaris Laboratorium</b> (fitur Simulasi Sesi Praktikum).</p>

        <div class="ringkas">
            <div class="stat"><b>31 / 31</b><span>test PASS (<code>php artisan test</code>, 122 assertion)</span></div>
            <div class="stat"><b>10</b><span>skenario di <code>LaboratoriumMandiriTest</code></span></div>
            <div class="stat"><b>2</b><span>bug ditemukan dan diperbaiki</span></div>
        </div>

        <h2>Tabel Temuan Pengujian (Proyek Mandiri)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Fitur / URL</th>
                        <th>Jenis Error / Skenario Uji</th>
                        <th>Penyebab Masalah (Hasil Debugging)</th>
                        <th>Solusi Error Handling / Perbaikan Kode</th>
                        <th>Status (php artisan test)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa[]=10') }}"><code>/laboratorium/simulasi/LAB01?mahasiswa[]=10</code></a></td>
                        <td>Runtime Error (input ekstrem berupa array)</td>
                        <td>Test pertama gagal dengan status <b>500</b>: <code>TypeError: htmlspecialchars(): Argument #1 must be of type string, array given</code>. Parameter URL berbentuk array diteruskan ke view, dan crash terjadi saat render di luar blok try.</td>
                        <td>Di Controller, input array diubah menjadi string kosong (<code>is_array()</code>) sebelum diproses, sehingga ditolak oleh validasi dan ditampilkan sebagai peringatan try-catch.</td>
                        <td><span class="pass">PASS</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa=0.5') }}"><code>/laboratorium/simulasi/LAB01?mahasiswa=0.5</code></a></td>
                        <td>Logical Error (tanpa pesan error, hasil salah)</td>
                        <td>Validasi memakai <code>is_numeric()</code>, sehingga 0.5 dianggap sah, lalu <code>(int)</code> membulatkannya menjadi 0. Halaman menampilkan "Dibutuhkan 0 sesi praktikum".</td>
                        <td>Validasi diganti dengan <code>ctype_digit()</code> + <code>&gt; 0</code>, sehingga hanya bilangan bulat positif yang diterima. Selain itu, dilempar <code>throw new \Exception</code>.</td>
                        <td><span class="pass">PASS</span></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><a href="{{ url('/laboratorium/simulasi/LAB05') }}"><code>/laboratorium/simulasi/LAB05</code></a></td>
                        <td>Exception Test (pembagian dengan nol)</td>
                        <td>LAB05 memiliki <code>kapasitas_pc = 0</code>, sehingga rumus jumlah mahasiswa / kapasitas akan membagi dengan nol.</td>
                        <td>Dicegah dengan <code>throw new \Exception</code> di dalam try, ditangkap <code>catch (\Throwable $e)</code>, dicatat dengan <code>Log::error()</code>, lalu ditampilkan sebagai kotak peringatan.</td>
                        <td><span class="pass">PASS</span></td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td><a href="{{ url('/laboratorium/simulasi/LAB01?mahasiswa=-5') }}"><code>/laboratorium/simulasi/LAB01?mahasiswa=-5</code></a></td>
                        <td>Exception Test (nilai negatif)</td>
                        <td>Jumlah mahasiswa negatif tidak masuk akal untuk dihitung.</td>
                        <td>Ditolak oleh validasi yang sama dengan No. 2 dan ditampilkan sebagai peringatan try-catch.</td>
                        <td><span class="pass">PASS</span></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td><a href="{{ url('/laboratorium/detail/LAB99') }}"><code>/laboratorium/detail/LAB99</code></a>, <a href="{{ url('/laboratorium/simulasi/LAB99') }}"><code>/laboratorium/simulasi/LAB99</code></a></td>
                        <td>Negative Test (404)</td>
                        <td>Kode lab tidak terdaftar di Model, sehingga <code>cariKodeLab()</code> mengembalikan null.</td>
                        <td><code>abort(404, ...)</code> dengan pesan khusus, ditambah <code>Log::warning()</code> pada fitur simulasi.</td>
                        <td><span class="pass">PASS</span></td>
                    </tr>
                    <tr>
                        <td>6</td>
                        <td><a href="{{ url('/laboratorium') }}"><code>/laboratorium</code></a>, <code>/laboratorium/status/...</code>, simulasi LAB01 (100 mhs)</td>
                        <td>Positive Test (skenario normal)</td>
                        <td>Memastikan halaman utama tampil (200), total 115 unit PC benar, filter status tepat, dan 100 mahasiswa / 40 PC menghasilkan 3 sesi.</td>
                        <td>Tidak ada perbaikan. Fitur berjalan sesuai spesifikasi.</td>
                        <td><span class="pass">PASS</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2>Temuan pada File Lama (Belum Diubah)</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>File</th>
                        <th>Jenis</th>
                        <th>Penyebab</th>
                        <th>Usulan Perbaikan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><code>resources/views/client_mahasiswa.blade.php</code></td>
                        <td>Celah keamanan (XSS)</td>
                        <td>Data dari API (misalnya nama mahasiswa) disisipkan ke tabel dengan <code>innerHTML</code>, sehingga teks berisi tag HTML/script akan dijalankan oleh browser.</td>
                        <td>Membuat sel tabel dengan <code>textContent</code>, seperti pada halaman Katalog Buku API. Sudah diterapkan pada audit keamanan Pertemuan 19 (<a href="{{ url('/audit-keamanan') }}">lihat audit</a>).</td>
                        <td><span class="pass">DIPERBAIKI</span></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><code>app/Models/Matakuliah.php</code></td>
                        <td>Potensi Runtime Error</td>
                        <td>Nama class <code>MataKuliah</code> tidak sama dengan nama file <code>Matakuliah.php</code>. Di Windows tetap jalan, tetapi di server Linux (hosting) akan muncul "Class not found".</td>
                        <td>Ganti nama file menjadi <code>MataKuliah.php</code>.</td>
                        <td><span class="open">MENUNGGU</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <a href="{{ url('/daftar-tugas') }}" class="kembali">&laquo; Kembali ke Daftar Tugas &amp; Latihan</a>
    </div>
</body>
</html>
