<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShasClean — Laundry Bersih, Hidup Nyaman</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue-light: #d6eaff;
            --blue-mid:   #a8d4f5;
            --blue-main:  #5aabf7;
            --blue-dark:  #2a7dc9;
            --white:      #ffffff;
            --soft:       #f0f7ff;
            --text:       #1a2e44;
            --muted:      #6b8aab;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--white); color: var(--text); overflow-x: hidden; }

        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.2rem 2.5rem;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(90,171,247,.15);
        }
        .nav-brand { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 900; color: var(--blue-dark); }
        .nav-brand span { color: var(--blue-main); }
        .nav-actions { display: flex; gap: 1rem; align-items: center; }
        .btn-pesan {
            background: var(--blue-dark); color: #fff; border: none;
            padding: .65rem 1.5rem; border-radius: 2rem;
            font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: .9rem;
            cursor: pointer; text-decoration: none; transition: all .25s;
        }
        .btn-pesan:hover { background: var(--blue-main); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(42,125,201,.3); }

        .hero {
            min-height: 100vh; display: flex; align-items: center;
            padding: 6rem 2.5rem 3rem;
            background: linear-gradient(145deg, var(--soft) 0%, var(--blue-light) 50%, var(--white) 100%);
            position: relative; overflow: hidden;
        }
        .hero::before {
            content: ''; position: absolute; width: 600px; height: 600px; border-radius: 50%;
            background: radial-gradient(circle, rgba(90,171,247,.2) 0%, transparent 70%);
            top: -100px; right: -100px; animation: float 8s ease-in-out infinite;
        }
        .hero::after {
            content: ''; position: absolute; width: 400px; height: 400px; border-radius: 50%;
            background: radial-gradient(circle, rgba(168,212,245,.3) 0%, transparent 70%);
            bottom: -50px; left: 10%; animation: float 10s ease-in-out infinite reverse;
        }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-30px); } }

        .hero-content {
            max-width: 1100px; margin: 0 auto;
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 4rem; align-items: center; position: relative; z-index: 1; width: 100%;
        }
        .hero-tag {
            display: inline-flex; align-items: center; gap: .5rem;
            background: rgba(90,171,247,.15); color: var(--blue-dark);
            padding: .4rem 1rem; border-radius: 2rem; font-size: .8rem; font-weight: 600;
            margin-bottom: 1.5rem; border: 1px solid rgba(90,171,247,.3);
        }
        .hero-title { font-family: 'Playfair Display', serif; font-size: clamp(2.5rem, 5vw, 3.8rem); font-weight: 900; line-height: 1.1; margin-bottom: 1.2rem; }
        .hero-title .highlight { color: var(--blue-main); }
        .hero-desc { font-size: 1.05rem; color: var(--muted); line-height: 1.7; margin-bottom: 2rem; }
        .hero-cta { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }
        .btn-primary-hero {
            background: var(--blue-dark); color: #fff; border: none;
            padding: .9rem 2rem; border-radius: 2rem;
            font-family: 'DM Sans', sans-serif; font-weight: 600; font-size: 1rem;
            cursor: pointer; text-decoration: none; transition: all .3s;
            display: inline-flex; align-items: center; gap: .6rem;
            box-shadow: 0 8px 24px rgba(42,125,201,.3);
        }
        .btn-primary-hero:hover { background: var(--blue-main); transform: translateY(-3px); box-shadow: 0 12px 32px rgba(42,125,201,.4); }
        .btn-secondary-hero { color: var(--blue-dark); font-weight: 600; font-size: .95rem; text-decoration: none; display: inline-flex; align-items: center; gap: .4rem; transition: gap .2s; }
        .btn-secondary-hero:hover { gap: .7rem; }

        .hero-card {
            background: var(--white); border-radius: 2rem; padding: 2rem;
            box-shadow: 0 20px 60px rgba(42,125,201,.15); width: 100%; max-width: 360px;
            animation: slideUp .8s ease both; border: 1px solid rgba(90,171,247,.2);
        }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .hero-card-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--blue-light), var(--blue-mid));
            border-radius: 1.2rem; display: flex; align-items: center; justify-content: center;
            font-size: 2rem; margin-bottom: 1rem;
        }
        .hero-card h3 { font-family: 'Playfair Display', serif; font-size: 1.3rem; margin-bottom: .5rem; }
        .hero-card p { color: var(--muted); font-size: .9rem; line-height: 1.6; margin-bottom: 1.2rem; }
        .status-badge { display: inline-flex; align-items: center; gap: .4rem; background: #e8f8f0; color: #2d7d52; padding: .35rem .9rem; border-radius: 2rem; font-size: .8rem; font-weight: 600; }
        .status-dot { width: 7px; height: 7px; background: #2d7d52; border-radius: 50%; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .4; } }

        .section { padding: 5rem 2.5rem; max-width: 1100px; margin: 0 auto; }
        .section-label { font-size: .8rem; font-weight: 700; color: var(--blue-main); letter-spacing: 2px; text-transform: uppercase; margin-bottom: .75rem; }
        .section-title { font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 3vw, 2.5rem); font-weight: 900; margin-bottom: .75rem; }
        .section-sub { color: var(--muted); font-size: 1rem; margin-bottom: 3rem; max-width: 500px; }

        .layanan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; }
        .layanan-card { background: var(--soft); border-radius: 1.5rem; padding: 1.8rem; border: 1px solid rgba(90,171,247,.15); transition: all .3s; }
        .layanan-card:hover { background: var(--white); border-color: var(--blue-mid); transform: translateY(-4px); box-shadow: 0 12px 32px rgba(42,125,201,.12); }
        .layanan-icon { font-size: 2.2rem; margin-bottom: 1rem; }
        .layanan-card h4 { font-weight: 700; font-size: 1.05rem; margin-bottom: .4rem; }
        .layanan-card p { color: var(--muted); font-size: .85rem; line-height: 1.5; }

        .keunggulan-bg { background: linear-gradient(135deg, var(--blue-light) 0%, var(--soft) 100%); padding: 5rem 2.5rem; }
        .keunggulan-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; max-width: 1100px; margin: 0 auto; }
        .keunggulan-num { font-family: 'Playfair Display', serif; font-size: 3rem; font-weight: 900; color: var(--blue-dark); line-height: 1; margin-bottom: .3rem; }
        .keunggulan-item { text-align: center; }
        .keunggulan-item p { color: var(--muted); font-size: .9rem; font-weight: 500; }

        .cta-section { padding: 5rem 2.5rem; text-align: center; }
        .cta-box { background: linear-gradient(135deg, var(--blue-dark) 0%, var(--blue-main) 100%); border-radius: 2.5rem; padding: 4rem 2rem; max-width: 700px; margin: 0 auto; position: relative; overflow: hidden; }
        .cta-box::before { content: '🧺'; position: absolute; font-size: 8rem; opacity: .08; right: -1rem; top: -1rem; }
        .cta-box h2 { font-family: 'Playfair Display', serif; font-size: 2.2rem; color: #fff; margin-bottom: 1rem; }
        .cta-box p { color: rgba(255,255,255,.8); margin-bottom: 2rem; }
        .btn-cta-white { background: #fff; color: var(--blue-dark); border: none; padding: .9rem 2.5rem; border-radius: 2rem; font-family: 'DM Sans', sans-serif; font-weight: 700; font-size: 1rem; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: .6rem; transition: all .3s; box-shadow: 0 8px 24px rgba(0,0,0,.15); }
        .btn-cta-white:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,.2); }

        footer { background: var(--text); color: rgba(255,255,255,.6); text-align: center; padding: 2rem; font-size: .85rem; }
        footer strong { color: #fff; }

        @media (max-width: 768px) {
            .hero-content { grid-template-columns: 1fr; }
            .hero-card { display: none; }
            nav { padding: 1rem 1.5rem; }
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav-brand">Shas<span>Clean</span></div>
        <div class="nav-actions">
            <span style="color:var(--muted); font-size:.85rem">Halo, {{ auth()->user()->name }}! 👋</span>
            {{-- DIPERBAIKI: mengarah ke customer.transaksi.create --}}
            <a href="{{ route('customer.transaksi.create') }}" class="btn-pesan">🧺 Pesan Sekarang</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--muted);font-size:.85rem;font-weight:500;font-family:'DM Sans',sans-serif">Logout</button>
            </form>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <div>
                <div class="hero-tag">✨ Laundry Terpercaya di Kota Anda</div>
                <h1 class="hero-title">Pakaian Bersih,<br>Hidup Lebih <span class="highlight">Nyaman</span></h1>
                <p class="hero-desc">ShasClean hadir untuk memberikan layanan laundry berkualitas tinggi. Bersih sempurna, wangi tahan lama, dan tepat waktu — dijamin!</p>
                <div class="hero-cta">
                    {{-- DIPERBAIKI: mengarah ke customer.transaksi.create --}}
                    <a href="{{ route('customer.transaksi.create') }}" class="btn-primary-hero">🧺 Pesan Sekarang</a>
                    <a href="#layanan" class="btn-secondary-hero">Lihat Layanan →</a>
                </div>
            </div>
            <div style="display:flex; justify-content:center">
                <div class="hero-card">
                    <div class="hero-card-icon">🧼</div>
                    <h3>Laundry Kiloan</h3>
                    <p>Cuci bersih dan rapi dengan deterjen premium. Cocok untuk pakaian harian.</p>
                    <span class="status-badge"><span class="status-dot"></span> Tersedia Sekarang</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="layanan">
        <div class="section-label">Layanan Kami</div>
        <h2 class="section-title">Apa yang Kami Tawarkan?</h2>
        <p class="section-sub">Berbagai pilihan layanan laundry untuk kebutuhan kamu sehari-hari.</p>
        <div class="layanan-grid">
            <div class="layanan-card"><div class="layanan-icon">👕</div><h4>Cuci Kiloan</h4><p>Layanan cuci pakaian harian dengan harga terjangkau per kilogram.</p></div>
            <div class="layanan-card"><div class="layanan-icon">✨</div><h4>Cuci Setrika</h4><p>Pakaian dicuci bersih lalu disetrika rapi, siap dipakai langsung.</p></div>
            <div class="layanan-card"><div class="layanan-icon">⚡</div><h4>Cuci Express</h4><p>Selesai dalam hitungan jam. Untuk kamu yang butuh cepat dan bersih.</p></div>
            <div class="layanan-card"><div class="layanan-icon">🧥</div><h4>Dry Cleaning</h4><p>Perawatan khusus untuk pakaian berbahan halus dan bernilai tinggi.</p></div>
        </div>
    </section>

    <div class="keunggulan-bg">
        <div style="max-width:1100px;margin:0 auto;padding-bottom:2rem;text-align:center">
            <div class="section-label">Mengapa ShasClean?</div>
            <h2 class="section-title" style="margin-bottom:3rem">Dipercaya Ribuan Pelanggan</h2>
        </div>
        <div class="keunggulan-grid">
            <div class="keunggulan-item"><div class="keunggulan-num">500+</div><p>Pelanggan Puas</p></div>
            <div class="keunggulan-item"><div class="keunggulan-num">24h</div><p>Layanan Express</p></div>
            <div class="keunggulan-item"><div class="keunggulan-num">100%</div><p>Bersih Terjamin</p></div>
            <div class="keunggulan-item"><div class="keunggulan-num">5★</div><p>Rating Pelanggan</p></div>
        </div>
    </div>

    <section class="cta-section">
        <div class="cta-box">
            <h2>Siap Laundry Sekarang?</h2>
            <p>Isi form pemesanan dan kami akan segera memproses pakaianmu.</p>
            {{-- DIPERBAIKI: mengarah ke customer.transaksi.create --}}
            <a href="{{ route('customer.transaksi.create') }}" class="btn-cta-white">🧺 Buat Pesanan</a>
        </div>
    </section>

    <footer>
        <p>&copy; {{ date('Y') }} <strong>ShasClean</strong> — Laundry Bersih, Hidup Nyaman</p>
    </footer>

</body>
</html>