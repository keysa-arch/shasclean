<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Laundry — ShasClean</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a6b8a;
            --accent: #f0c040;
            --light: #f4f9fc;
            --dark: #0d2b38;
            --soft: #e0f0f7;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--light); min-height: 100vh; color: var(--dark); }

        nav { display: flex; align-items: center; justify-content: space-between; padding: 1.2rem 2.5rem; background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); box-shadow: 0 2px 20px rgba(26,107,138,0.08); position: sticky; top: 0; z-index: 100; }
        .nav-brand { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 900; color: var(--primary); }
        .nav-brand span { color: var(--accent); }
        .nav-back { color: var(--primary); text-decoration: none; font-weight: 500; font-size: .9rem; border: 2px solid var(--primary); border-radius: 50px; padding: .4rem 1.2rem; transition: all .2s; }
        .nav-back:hover { background: var(--primary); color: white; }

        .page-hero { background: linear-gradient(135deg, var(--dark), var(--primary)); padding: 2.5rem 0; text-align: center; color: white; }
        .page-hero h1 { font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: .4rem; }
        .page-hero p { color: rgba(255,255,255,.7); font-size: .95rem; }

        .container { max-width: 700px; margin: 0 auto; padding: 2.5rem 1.5rem 5rem; }

        .alert-error { background: #fdecea; color: #c0392b; border: none; border-left: 4px solid #e74c3c; border-radius: 12px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; font-size: .9rem; }
        .alert-error ul { margin: .4rem 0 0 1rem; }

        .form-card { background: white; border-radius: 20px; padding: 2rem; box-shadow: 0 10px 40px rgba(26,107,138,0.08); border: 1px solid #eef3f6; margin-bottom: 1.2rem; }
        .card-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--dark); margin-bottom: 1.2rem; padding-bottom: .7rem; border-bottom: 2px solid var(--soft); }

        .form-group { margin-bottom: 1.2rem; }
        .form-label { display: block; font-weight: 600; font-size: .88rem; color: var(--dark); margin-bottom: .4rem; }
        .form-label span { color: #aaa; font-weight: 400; font-size: .78rem; margin-left: .3rem; }
        .form-control { width: 100%; padding: .75rem 1rem; border: 1.5px solid #e0ecf3; border-radius: 12px; font-family: 'DM Sans', sans-serif; font-size: .92rem; color: var(--dark); background: #fafcfe; transition: all .25s; outline: none; }
        .form-control:focus { border-color: var(--primary); background: white; box-shadow: 0 0 0 3px rgba(26,107,138,.1); }
        .input-hint { color: #aaa; font-size: .78rem; margin-top: .3rem; }
        .error-msg { color: #e05252; font-size: .78rem; margin-top: .3rem; }

        .service-grid { display: grid; grid-template-columns: 1fr 1fr; gap: .8rem; }
        .service-option { border: 2px solid #e0ecf3; border-radius: 14px; padding: 1rem; cursor: pointer; transition: all .25s; position: relative; background: #fafcfe; }
        .service-option:hover { border-color: var(--primary); background: var(--soft); }
        .service-option.selected { border-color: var(--primary); background: var(--soft); }
        .service-option input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
        .service-option .svc-name { font-weight: 600; font-size: .88rem; color: var(--dark); }
        .service-option .svc-price { font-size: .8rem; color: var(--primary); font-weight: 700; margin-top: .2rem; }
        .service-option .check { position: absolute; top: 8px; right: 8px; width: 20px; height: 20px; border-radius: 50%; background: var(--primary); color: white; font-size: .65rem; display: none; align-items: center; justify-content: center; }
        .service-option.selected .check { display: flex; }

        .total-box { background: linear-gradient(135deg, var(--dark), var(--primary)); border-radius: 14px; padding: 1.2rem; color: white; text-align: center; margin-top: .8rem; }
        .total-box .total-label { font-size: .82rem; opacity: .75; margin-bottom: .3rem; }
        .total-box .total-amount { font-family: 'Playfair Display', serif; font-size: 1.9rem; font-weight: 900; }
        .total-box .total-note { font-size: .72rem; opacity: .6; margin-top: .2rem; }

        .btn-submit { width: 100%; background: var(--primary); color: white; border: none; padding: 1rem; border-radius: 50px; font-family: 'DM Sans', sans-serif; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all .3s; box-shadow: 0 8px 24px rgba(26,107,138,.25); }
        .btn-submit:hover { background: var(--dark); transform: translateY(-2px); }
        .btn-cancel { display: block; text-align: center; color: #aaa; text-decoration: none; margin-top: .8rem; font-size: .9rem; padding: .5rem; }
        .btn-cancel:hover { color: var(--dark); }

        @media (max-width: 600px) {
            nav { padding: 1rem 1.25rem; }
            .service-grid { grid-template-columns: 1fr; }
            .form-card { padding: 1.5rem; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">Shas<span>Clean</span></div>
    <a href="/" class="nav-back">← Kembali</a>
</nav>

<div class="page-hero">
    <h1>🧺 Pesan Laundry</h1>
    <p>Halo, <strong>{{ Auth::user()->name }}</strong>! Isi form berikut untuk memesan.</p>
</div>

<div class="container">

    @if($errors->any())
        <div class="alert-error">
            <strong>⚠ Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/customer-page/store">
        @csrf

        {{-- PILIH LAYANAN --}}
        <div class="form-card">
            <div class="card-title">🧼 Pilih Layanan</div>
            <div class="service-grid">
                @foreach($services as $service)
                    <label class="service-option {{ old('service_id') == $service->id ? 'selected' : '' }}"
                           onclick="selectService(this, {{ $service->harga }})">
                        <input type="radio" name="service_id" value="{{ $service->id }}"
                               {{ old('service_id') == $service->id ? 'checked' : '' }} required>
                        <div class="check">✓</div>
                        <div class="svc-name">{{ $service->nama_service }}</div>
                        <div class="svc-price">Rp {{ number_format($service->harga, 0, ',', '.') }}/{{ $service->satuan }}</div>
                    </label>
                @endforeach
            </div>
            @error('service_id')<p class="error-msg">⚠ {{ $message }}</p>@enderror
        </div>

        {{-- BERAT & TOTAL --}}
        <div class="form-card">
            <div class="card-title">⚖️ Perkiraan Berat</div>
            <div class="form-group">
                <label class="form-label">Estimasi Berat (kg) <span>*wajib diisi</span></label>
                <input type="number" name="berat" id="berat" class="form-control"
                       placeholder="Contoh: 3" min="1" step="0.5"
                       value="{{ old('berat') }}" required oninput="hitungTotal()">
                <p class="input-hint">Minimal 1 kg. Berat aktual ditimbang saat pickup.</p>
                @error('berat')<p class="error-msg">⚠ {{ $message }}</p>@enderror
            </div>
            <div class="total-box">
                <div class="total-label">Estimasi Total Bayar</div>
                <div class="total-amount" id="total-display">Rp 0</div>
                <div class="total-note">*Harga final sesuai berat aktual</div>
            </div>
            <input type="hidden" name="total_bayar" id="total_bayar" value="0">
        </div>

        {{-- ANTAR JEMPUT --}}
        <div class="form-card">
            <div class="card-title">🚚 Informasi Penjemputan</div>
            <div class="form-group">
                <label class="form-label">Tanggal Penjemputan <span>*wajib diisi</span></label>
                <input type="date" name="tanggal_jemput" class="form-control"
                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                       value="{{ old('tanggal_jemput', date('Y-m-d', strtotime('+1 day'))) }}"
                       required>
                <p class="input-hint">Minimal pemesanan H+1.</p>
                @error('tanggal_jemput')<p class="error-msg">⚠ {{ $message }}</p>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Alamat Penjemputan <span>*wajib diisi</span></label>
                <textarea name="alamat_jemput" class="form-control" rows="3"
                          placeholder="Masukkan alamat lengkap penjemputan..."
                          required>{{ old('alamat_jemput') }}</textarea>
                @error('alamat_jemput')<p class="error-msg">⚠ {{ $message }}</p>@enderror
            </div>
        </div>

        {{-- CATATAN --}}
        <div class="form-card">
            <div class="card-title">📝 Catatan Tambahan <small style="font-size:.75rem;color:#aaa;font-family:'DM Sans',sans-serif;">(opsional)</small></div>
            <textarea name="catatan" class="form-control" rows="3"
                      placeholder="Contoh: ada noda bandel di bagian kerah...">{{ old('catatan') }}</textarea>
        </div>

        <button type="submit" class="btn-submit">🧺 Kirim Pesanan</button>
        <a href="/" class="btn-cancel">Batal</a>

    </form>
</div>

<script>
    let hargaPerSatuan = 0;

    function selectService(el, harga) {
        document.querySelectorAll('.service-option').forEach(o => o.classList.remove('selected'));
        el.classList.add('selected');
        el.querySelector('input[type="radio"]').checked = true;
        hargaPerSatuan = harga;
        hitungTotal();
    }

    function hitungTotal() {
        const berat = parseFloat(document.getElementById('berat').value) || 0;
        const total = Math.round(berat * hargaPerSatuan);
        document.getElementById('total-display').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('total_bayar').value = total;
    }

    document.querySelectorAll('.service-option input[type="radio"]').forEach(radio => {
        if (radio.checked) radio.closest('.service-option').classList.add('selected');
    });
</script>

</body>
</html>