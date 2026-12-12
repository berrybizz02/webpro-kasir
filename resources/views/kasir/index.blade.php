<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <title>Kasir - Gegares</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .produk-card { cursor: pointer; transition: transform .1s; }
        .produk-card:hover { transform: translateY(-2px); box-shadow: 0 .25rem .75rem rgba(0,0,0,.12); }
        .grid-scroll { max-height: calc(100vh - 170px); overflow-y: auto; }
        .navbar-brand-logo { width: 150px; height: auto; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand mb-0">
        <img src="{{ asset('images/gegares-logo.svg') }}" alt="Gegares" class="navbar-brand-logo">
    </span>
    <div class="d-flex align-items-center gap-2">
        <span class="text-white-50 small">{{ Auth::user()->nama }}</span>
        @if (Auth::user()->isAdmin())
            <a href="{{ route('backend.beranda') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-gear"></i> Admin</a>
        @endif
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </form>
    </div>
</nav>

<div class="container-fluid p-3">
    <div class="row g-3">
        <!-- Daftar produk -->
        <div class="col-lg-7">
            <input type="text" id="cari" class="form-control mb-3" placeholder="Cari nama / kode produk...">
            <div class="grid-scroll">
                <div class="row g-2" id="grid-produk">
                    @foreach ($produk as $p)
                        <div class="col-6 col-md-4 col-xl-3 item-produk" data-cari="{{ strtolower($p->nama_produk . ' ' . $p->kode) }}">
                            <div class="card produk-card h-100 border-0 shadow-sm btn-add"
                                 data-id="{{ $p->id }}" data-nama="{{ $p->nama_produk }}"
                                 data-harga="{{ $p->harga_jual }}" data-stok="{{ $p->stok }}">
                                <div class="card-body p-2">
                                    @if ($p->image_path)
                                        <img src="{{ asset('storage/' . $p->image_path) }}" alt="Gambar {{ $p->nama_produk }}" class="w-100 rounded mb-2" style="height: 110px; object-fit: cover;">
                                    @endif
                                    <div class="small text-muted">{{ $p->kategori->nama_kategori }}</div>
                                    <div class="fw-semibold">{{ $p->nama_produk }}</div>
                                    <div class="text-primary">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</div>
                                    <div class="small {{ $p->stok <= $p->stok_minimal ? 'text-danger' : 'text-muted' }}">Stok: {{ $p->stok }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Keranjang -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-cart"></i> Keranjang</h5>
                    <div id="alert-box"></div>
                    <table class="table table-sm align-middle">
                        <thead><tr><th>Produk</th><th style="width:110px">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                        <tbody id="keranjang"></tbody>
                    </table>
                    <div id="kosong" class="text-center text-muted py-4">Keranjang kosong. Klik produk untuk menambah.</div>

                    <hr>
                    <div class="d-flex justify-content-between fs-5 fw-bold"><span>Total</span><span id="total">Rp 0</span></div>

                    <!-- Data pelanggan (opsional, untuk invoice PDF & WhatsApp) -->
                    <div class="row g-2 mt-1">
                        <div class="col-6">
                            <label class="form-label mb-1 small">Nama Pelanggan <span class="text-muted">(opsional)</span></label>
                            <input type="text" id="pelanggan" class="form-control form-control-sm" maxlength="100" placeholder="Nama">
                        </div>
                        <div class="col-6">
                            <label class="form-label mb-1 small">No. WhatsApp <span class="text-muted">(opsional)</span></label>
                            <input type="tel" id="nohp" class="form-control form-control-sm" maxlength="20" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <!-- Metode pembayaran -->
                    <div class="mt-2">
                        <label class="form-label mb-1">Metode Pembayaran</label>
                        <div class="btn-group w-100" role="group" id="metode-group">
                            @foreach (config('kasir.metode_bayar') as $kode => $label)
                                <input type="radio" class="btn-check" name="metode" id="metode-{{ $kode }}" value="{{ $kode }}" {{ $loop->first ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary btn-sm" for="metode-{{ $kode }}">{{ $label }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-2" id="box-bayar">
                        <label class="form-label mb-1">Uang Bayar</label>
                        <input type="number" id="bayar" class="form-control form-control-lg" min="0" placeholder="0">
                    </div>
                    <div class="d-flex justify-content-between mt-2" id="box-kembalian"><span>Kembalian</span><strong id="kembalian">Rp 0</strong></div>
                    <div class="small text-muted mt-1" id="info-nontunai" style="display:none">Pembayaran non-tunai dibayar pas sesuai total.</div>
                    <div class="d-grid gap-2 mt-3">
                        <button id="btn-bayar" class="btn btn-success btn-lg" disabled><i class="bi bi-check2-circle"></i> Proses Transaksi</button>
                        <button id="btn-reset" class="btn btn-outline-secondary">Kosongkan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const rupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let cart = {}; // {produk_id: {id, nama, harga, stok, qty}}

    const $ = (s) => document.querySelector(s);

    function metodeDipilih() {
        return document.querySelector('input[name="metode"]:checked').value;
    }

    // Kirim invoice ke WhatsApp beserta file PDF.
    // 1) Jika perangkat mendukung berbagi file (Web Share), PDF langsung ikut ke WhatsApp.
    // 2) Jika tidak, PDF diunduh otomatis lalu WhatsApp dibuka; PDF tinggal dilampirkan dari folder Downloads.
    async function kirimWaDenganPdf(waLink, pdfUrl, namaFile, pesan) {
        try {
            const res = await fetch(pdfUrl, { credentials: 'same-origin' });
            if (!res.ok) throw new Error('PDF tidak bisa diambil');
            const blob = await res.blob();
            const file = new File([blob], namaFile, { type: 'application/pdf' });
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                await navigator.share({ files: [file], text: pesan, title: namaFile });
                return 'share';
            }
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = namaFile;
            document.body.appendChild(a); a.click(); a.remove();
        } catch (e) {
            if (e && e.name === 'AbortError') return 'batal';
        }
        window.open(waLink, '_blank');
        return 'unduh';
    }

    function hitungTotal() {
        return Object.values(cart).reduce((t, i) => t + i.harga * i.qty, 0);
    }

    function render() {
        const tbody = $('#keranjang');
        tbody.innerHTML = '';
        const items = Object.values(cart);
        $('#kosong').style.display = items.length ? 'none' : 'block';

        items.forEach((i) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${i.nama.replace(/</g, '&lt;')}<div class="small text-muted">${rupiah(i.harga)}</div></td>
                <td>
                    <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary" data-aksi="kurang" data-id="${i.id}">-</button>
                        <input class="form-control text-center" value="${i.qty}" readonly>
                        <button class="btn btn-outline-secondary" data-aksi="tambah" data-id="${i.id}">+</button>
                    </div>
                </td>
                <td class="text-end">${rupiah(i.harga * i.qty)}</td>
                <td><button class="btn btn-sm btn-link text-danger" data-aksi="hapus" data-id="${i.id}"><i class="bi bi-x-lg"></i></button></td>`;
            tbody.appendChild(tr);
        });

        const total = hitungTotal();
        const tunai = metodeDipilih() === 'tunai';
        const bayar = tunai ? (Number($('#bayar').value) || 0) : total;
        $('#box-bayar').style.display = tunai ? '' : 'none';
        $('#box-kembalian').style.display = tunai ? '' : 'none';
        $('#info-nontunai').style.display = tunai ? 'none' : '';
        $('#total').textContent = rupiah(total);
        $('#kembalian').textContent = rupiah(Math.max(bayar - total, 0));
        $('#btn-bayar').disabled = !(items.length && bayar >= total);
    }

    function showAlert(msg, type = 'danger') {
        $('#alert-box').innerHTML = `<div class="alert alert-${type} py-2">${msg}</div>`;
    }

    // tambah produk dari grid
    document.querySelectorAll('.btn-add').forEach((el) => {
        el.addEventListener('click', () => {
            const id = el.dataset.id;
            const stok = Number(el.dataset.stok);
            if (!cart[id]) cart[id] = { id, nama: el.dataset.nama, harga: Number(el.dataset.harga), stok, qty: 0 };
            if (cart[id].qty >= stok) return showAlert('Stok ' + cart[id].nama + ' hanya ' + stok);
            cart[id].qty++;
            $('#alert-box').innerHTML = '';
            render();
        });
    });

    // aksi di keranjang
    $('#keranjang').addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-aksi]');
        if (!btn) return;
        const i = cart[btn.dataset.id];
        if (btn.dataset.aksi === 'tambah') {
            if (i.qty >= i.stok) return showAlert('Stok ' + i.nama + ' hanya ' + i.stok);
            i.qty++;
        } else if (btn.dataset.aksi === 'kurang') {
            i.qty--;
            if (i.qty <= 0) delete cart[i.id];
        } else {
            delete cart[i.id];
        }
        render();
    });

    $('#bayar').addEventListener('input', render);
    document.querySelectorAll('input[name="metode"]').forEach((el) => el.addEventListener('change', render));
    $('#btn-reset').addEventListener('click', () => {
        cart = {};
        document.querySelector('input[name="metode"]').checked = true;
        $('#bayar').value = ''; $('#pelanggan').value = ''; $('#nohp').value = '';
        $('#alert-box').innerHTML = '';
        render();
    });

    // pencarian
    $('#cari').addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('.item-produk').forEach((el) => {
            el.style.display = el.dataset.cari.includes(q) ? '' : 'none';
        });
    });

    // proses transaksi
    $('#btn-bayar').addEventListener('click', async () => {
        const btn = $('#btn-bayar');
        btn.disabled = true;
        try {
            const res = await fetch(@json(route('kasir.store')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({
                    items: Object.values(cart).map((i) => ({ produk_id: i.id, qty: i.qty })),
                    metode_bayar: metodeDipilih(),
                    bayar: metodeDipilih() === 'tunai' ? Number($('#bayar').value) : hitungTotal(),
                    nama_pelanggan: $('#pelanggan').value.trim() || null,
                    no_hp: $('#nohp').value.trim() || null,
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                const msg = data.errors ? Object.values(data.errors).flat().join('<br>') : (data.message || 'Gagal');
                showAlert(msg);
                btn.disabled = false;
                return;
            }

            window.open(data.struk_url, '_blank');

            let html = '<div class="alert alert-success py-2">Transaksi <b>' + data.kode + '</b> berhasil. Kembalian: <b>'
                + rupiah(data.kembalian) + '</b><div class="mt-2 d-flex flex-wrap gap-2 align-items-center">'
                + '<a class="btn btn-sm btn-outline-dark" target="_blank" href="' + data.struk_url + '">Struk</a>';
            if (data.invoice_url) html += '<a class="btn btn-sm btn-outline-primary" target="_blank" href="' + data.invoice_url + '">Invoice PDF</a>';
            if (data.wa_link && data.invoice_url) html += '<button type="button" class="btn btn-sm btn-success" id="btn-wa-pdf"><i class="bi bi-whatsapp"></i> Kirim WA + PDF</button>';
            else if (data.wa_link) html += '<a class="btn btn-sm btn-success" target="_blank" rel="noopener" href="' + data.wa_link + '"><i class="bi bi-whatsapp"></i> Buka WhatsApp</a>';
            if (data.wa_status && !data.wa_link) html += '<span class="badge bg-info">WhatsApp: ' + data.wa_status + '</span>';
            html += '<button class="btn btn-sm btn-primary" onclick="location.reload()">Transaksi baru</button></div></div>';
            $('#alert-box').innerHTML = html;

            const btnWa = document.getElementById('btn-wa-pdf');
            if (btnWa) {
                btnWa.addEventListener('click', async () => {
                    const hasil = await kirimWaDenganPdf(data.wa_link, data.invoice_url, 'INV-' + data.kode + '.pdf', data.wa_pesan || '');
                    if (hasil === 'unduh') {
                        showAlert('PDF invoice sudah diunduh. Di WhatsApp klik ikon lampiran (klip) &rarr; Dokumen &rarr; pilih file <b>INV-' + data.kode + '.pdf</b>, lalu kirim.', 'info');
                    }
                });
            }
        } catch (err) {
            showAlert('Terjadi kesalahan jaringan');
            btn.disabled = false;
        }
    });

    render();
</script>
</body>
</html>
