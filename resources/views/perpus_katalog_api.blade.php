<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku E-Perpustakaan (RESTful API)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3efe6; padding: 40px 16px; margin: 0; }
        .card { max-width: 900px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 5px solid #8e5b2c; }
        .header-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; border-bottom: 2px solid #eee; padding-bottom: 12px; }
        h2 { margin: 0; color: #5d3a1a; }
        .badge-status { background: #27ae60; color: #fff; padding: 6px 14px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-status.gagal { background: #e74c3c; }
        .alert { display: none; padding: 10px 14px; border-radius: 5px; font-size: 13px; margin-top: 15px; }
        .alert-sukses { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .form-row { display: flex; gap: 10px; margin-top: 18px; flex-wrap: wrap; }
        .form-row input { flex: 1 1 140px; padding: 9px; border: 1px solid #ccc; border-radius: 5px; min-width: 0; }
        .btn-simpan { background: #8e5b2c; color: #fff; border: none; padding: 9px 18px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #5d3a1a; color: #fff; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .btn-hapus { background: #e74c3c; color: #fff; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer; }
        .catatan { font-size: 13px; color: #666; margin-top: 18px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header-row">
            <h2>Katalog Buku E-Perpustakaan (RESTful API)</h2>
            <span class="badge-status" id="indikatorApi">API STATUS: -</span>
        </div>

        <div id="kotakPesan" class="alert"></div>

        <!-- Form untuk mengirim request POST /api/buku -->
        <form id="formBuku" class="form-row">
            <input type="text" id="kode_buku" placeholder="Kode Buku (BK001)" required>
            <input type="text" id="judul_buku" placeholder="Judul Buku" required>
            <input type="text" id="penulis" placeholder="Penulis" required>
            <input type="number" id="stok" placeholder="Stok" min="0" required>
            <button type="submit" class="btn-simpan">+ Simpan ke API</button>
        </form>

        <!-- Pencarian & pengurutan: GET /api/buku?q=...&sort=... (diuji dengan payload SQL Injection & XSS) -->
        <form id="formCari" class="form-row">
            <input type="text" id="q" maxlength="50" placeholder="Cari kode / judul / penulis (coba: ' OR '1'='1)">
            <select id="sort" style="padding: 9px; border: 1px solid #ccc; border-radius: 5px;">
                <option value="id">Urutkan: Terbaru Ditambah</option>
                <option value="kode_buku">Urutkan: Kode Buku</option>
                <option value="judul_buku">Urutkan: Judul</option>
                <option value="penulis">Urutkan: Penulis</option>
                <option value="stok">Urutkan: Stok</option>
            </select>
            <button type="submit" class="btn-simpan">Cari</button>
        </form>

        <!-- Tabel diisi otomatis dari GET /api/buku -->
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                        <th>Aksi API</th>
                    </tr>
                </thead>
                <tbody id="tabelBuku">
                    <tr><td colspan="5">Memuat data dari endpoint /api/buku...</td></tr>
                </tbody>
            </table>
        </div>

        <p class="catatan">
            Data JSON mentah: <a href="{{ url('/api/buku') }}" target="_blank">/api/buku</a> &middot;
            <a href="{{ url('/daftar-tugas') }}">&laquo; Kembali ke Daftar Tugas &amp; Latihan</a>
        </p>
    </div>

    <script>
        const API_URL = @json(url('/api/buku'));

        function tampilkanPesan(teks, sukses = true) {
            const box = document.getElementById('kotakPesan');
            box.style.display = 'block';
            box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
            box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
        }

        function setIndikator(status) {
            const el = document.getElementById('indikatorApi');
            el.innerText = 'API STATUS: ' + status;
            el.className = 'badge-status' + (status >= 400 ? ' gagal' : '');
        }

        // Membuat satu sel tabel memakai textContent agar data dari API tidak dieksekusi sebagai HTML
        function sel(teks) {
            const td = document.createElement('td');
            td.textContent = teks;
            return td;
        }

        // 1. GET /api/buku (ikut membawa kata kunci & urutan dari form pencarian)
        async function muatBuku() {
            const tbody = document.getElementById('tabelBuku');
            const params = new URLSearchParams();
            const q = document.getElementById('q').value.trim();
            if (q !== '') params.set('q', q);
            params.set('sort', document.getElementById('sort').value);

            try {
                const res = await fetch(API_URL + '?' + params.toString(), { headers: { 'Accept': 'application/json' } });
                setIndikator(res.status);
                const json = await res.json();

                tbody.innerHTML = '';
                if (!res.ok) {
                    tbody.innerHTML = '<tr><td colspan="5">Parameter pencarian ditolak server.</td></tr>';
                    tampilkanPesan(json.pesan, false);
                    return;
                }
                if (!json.data || json.data.length === 0) {
                    tbody.innerHTML = q === ''
                        ? '<tr><td colspan="5">Belum ada buku di dalam katalog API.</td></tr>'
                        : '<tr><td colspan="5">Tidak ada buku yang cocok dengan kata kunci tersebut.</td></tr>';
                    return;
                }

                json.data.forEach(buku => {
                    const tr = document.createElement('tr');
                    tr.appendChild(sel(buku.kode_buku));
                    tr.appendChild(sel(buku.judul_buku));
                    tr.appendChild(sel(buku.penulis));
                    tr.appendChild(sel(buku.stok));

                    const tdAksi = document.createElement('td');
                    const btn = document.createElement('button');
                    btn.className = 'btn-hapus';
                    btn.textContent = 'Hapus (DELETE)';
                    btn.addEventListener('click', () => hapusBuku(buku.id));
                    tdAksi.appendChild(btn);
                    tr.appendChild(tdAksi);

                    tbody.appendChild(tr);
                });
            } catch (err) {
                tbody.innerHTML = '<tr><td colspan="5">Gagal menghubungi API.</td></tr>';
                tampilkanPesan('Gagal menghubungi API: ' + err.message, false);
            }
        }

        // 2. POST /api/buku
        document.getElementById('formBuku').addEventListener('submit', async function (e) {
            e.preventDefault();
            const payload = {
                kode_buku: document.getElementById('kode_buku').value,
                judul_buku: document.getElementById('judul_buku').value,
                penulis: document.getElementById('penulis').value,
                stok: document.getElementById('stok').value,
            };

            const res = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload),
            });
            setIndikator(res.status);
            const json = await res.json();

            if (res.status === 201) {
                tampilkanPesan(json.pesan, true);
                this.reset();
                muatBuku();
            } else {
                let detail = '';
                if (json.errors) {
                    detail = ' ' + Object.values(json.errors).flat().join(' ');
                }
                tampilkanPesan(json.pesan + detail, false);
            }
        });

        // Form pencarian memuat ulang tabel tanpa me-refresh halaman
        document.getElementById('formCari').addEventListener('submit', function (e) {
            e.preventDefault();
            muatBuku();
        });

        // 3. DELETE /api/buku/{id}
        async function hapusBuku(id) {
            const res = await fetch(API_URL + '/' + id, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' },
            });
            setIndikator(res.status);
            const json = await res.json();
            tampilkanPesan(json.pesan, res.ok);
            muatBuku();
        }

        muatBuku();
    </script>
</body>
</html>
