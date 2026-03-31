<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShasClean Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a6b8a;
            --accent: #f0c040;
            --light: #f4f9fc;
            --dark: #0d2b38;
            --soft: #e0f0f7;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            overflow-x: hidden;
        }

        h1, h2, h3 { font-family: 'Playfair Display', serif; }

        /* ===== NAVBAR ===== */
        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 20px rgba(26,107,138,0.08); padding: 1rem 0; position: sticky; top: 0; z-index: 999; }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: var(--primary) !important; font-weight: 900; }
        .navbar-brand span { color: var(--accent); }
        .nav-btn-login { border: 2px solid var(--primary); color: var(--primary); border-radius: 50px; padding: 0.4rem 1.4rem; font-weight: 500; transition: all 0.3s; text-decoration: none; }
        .nav-btn-login:hover { background: var(--primary); color: white; }
        .nav-btn-register { background: var(--primary); color: white !important; border-radius: 50px; padding: 0.4rem 1.4rem; font-weight: 500; transition: all 0.3s; text-decoration: none; border: none; cursor: pointer; }
        .nav-btn-register:hover { background: var(--dark); transform: translateY(-1px); }
        .dropdown-menu { border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.12); padding: 0.5rem; min-width: 180px; }
        .dropdown-item { border-radius: 8px; padding: 0.5rem 1rem; font-size: 0.9rem; }
        .dropdown-item:hover { background: var(--soft); }

        /* ===== ALERT SUCCESS ===== */
        .alert-success-custom { background: linear-gradient(135deg, #d4edda, #c3e6cb); border: none; border-left: 5px solid #28a745; border-radius: 16px; padding: 1.2rem 1.5rem; display: flex; align-items: center; gap: 1rem; animation: slideDown 0.5s ease; box-shadow: 0 8px 25px rgba(40,167,69,0.15); }
        .alert-success-custom .alert-icon { width: 45px; height: 45px; border-radius: 50%; background: #28a745; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
        .alert-success-custom .alert-text strong { display: block; color: #155724; font-size: 1rem; }
        .alert-success-custom .alert-text span { color: #1e7e34; font-size: 0.88rem; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-15px); } to { opacity: 1; transform: translateY(0); } }

        /* ===== HERO ===== */
        .hero { min-height: 90vh; background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 60%, #2a9dc7 100%); display: flex; align-items: center; position: relative; overflow: hidden; }
        .hero::before { content: ''; position: absolute; width: 600px; height: 600px; border-radius: 50%; background: rgba(255,255,255,0.04); top: -150px; right: -100px; }
        .hero::after { content: ''; position: absolute; width: 400px; height: 400px; border-radius: 50%; background: rgba(240,192,64,0.08); bottom: -100px; left: -80px; }
        .hero-badge { display: inline-block; background: rgba(240,192,64,0.2); color: var(--accent); border: 1px solid rgba(240,192,64,0.4); border-radius: 50px; padding: 0.3rem 1rem; font-size: 0.85rem; font-weight: 500; margin-bottom: 1.2rem; letter-spacing: 1px; }
        .hero h1 { font-size: 3.8rem; color: white; line-height: 1.15; margin-bottom: 1.2rem; }
        .hero h1 span { color: var(--accent); }
        .hero p { color: rgba(255,255,255,0.75); font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem; max-width: 480px; }
        .btn-hero-primary { background: var(--accent); color: var(--dark); border: none; border-radius: 50px; padding: 0.85rem 2.2rem; font-weight: 700; font-size: 1rem; text-decoration: none; display: inline-block; transition: all 0.3s; box-shadow: 0 8px 25px rgba(240,192,64,0.35); }
        .btn-hero-primary:hover { transform: translateY(-3px); box-shadow: 0 12px 35px rgba(240,192,64,0.5); color: var(--dark); }
        .btn-hero-secondary { background: transparent; color: white; border: 2px solid rgba(255,255,255,0.4); border-radius: 50px; padding: 0.85rem 2.2rem; font-weight: 500; font-size: 1rem; text-decoration: none; display: inline-block; transition: all 0.3s; }
        .btn-hero-secondary:hover { border-color: white; background: rgba(255,255,255,0.1); color: white; }
        .hero-img-circle { width: 420px; height: 420px; border-radius: 50%; background: rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; margin: 0 auto; border: 2px solid rgba(255,255,255,0.12); }
        .hero-img-circle i { font-size: 10rem; color: rgba(255,255,255,0.15); }
        .hero-float-card { position: absolute; background: white; border-radius: 16px; padding: 0.8rem 1.2rem; box-shadow: 0 10px 40px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 0.7rem; animation: float 3s ease-in-out infinite; }
        .hero-float-card.card-1 { top: 60px; left: -30px; animation-delay: 0s; }
        .hero-float-card.card-2 { bottom: 80px; right: -20px; animation-delay: 1.5s; }
        .hero-float-card .icon { width: 40px; height: 40px; border-radius: 10px; background: var(--soft); display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.1rem; }
        .hero-float-card .text strong { display: block; font-size: 0.85rem; color: var(--dark); }
        .hero-float-card .text span { font-size: 0.75rem; color: #888; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

        /* ===== STATS ===== */
        .stats-section { background: white; padding: 3rem 0; border-bottom: 1px solid #eee; }
        .stat-item { text-align: center; padding: 1rem; }
        .stat-number { font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 900; color: var(--primary); }
        .stat-label { color: #888; font-size: 0.9rem; margin-top: 0.3rem; }

        /* ===== RIWAYAT PESANAN ===== */
        .riwayat-section { padding: 4rem 0; background: white; border-bottom: 1px solid #eef3f6; }
        .section-label { color: var(--primary); font-size: 0.85rem; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 0.5rem; }
        .section-title { font-size: 2rem; color: var(--dark); margin-bottom: 0.5rem; }
        .order-card { background: var(--light); border-radius: 18px; padding: 1.3rem 1.5rem; border: 1.5px solid #e0ecf3; transition: all 0.3s; }
        .order-card:hover { border-color: var(--primary); box-shadow: 0 8px 25px rgba(26,107,138,0.1); }
        .order-card .order-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.8rem; }
        .order-card .order-service { font-family: 'Playfair Display', serif; font-size: 1.05rem; color: var(--dark); font-weight: 700; }
        .order-card .order-date { font-size: 0.8rem; color: #999; margin-top: 0.2rem; }
        .order-card .order-meta { display: flex; gap: 1rem; font-size: 0.85rem; color: #666; margin-bottom: 0.8rem; flex-wrap: wrap; }
        .order-card .order-meta span { display: flex; align-items: center; gap: 0.3rem; }
        .order-card .order-meta i { color: var(--primary); }
        .order-card .order-footer { display: flex; justify-content: space-between; align-items: center; }
        .order-card .order-total { font-weight: 700; color: var(--primary); font-size: 1rem; }
        .badge-status { border-radius: 50px; padding: 0.3rem 0.9rem; font-size: 0.78rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.3rem; }
        .badge-proses  { background: #fff3cd; color: #856404; }
        .badge-selesai { background: #d1ecf1; color: #0c5460; }
        .badge-diambil { background: #d4edda; color: #155724; }
        .empty-orders { text-align: center; padding: 3rem 1rem; color: #aaa; }
        .empty-orders i { font-size: 3rem; margin-bottom: 1rem; color: #ddd; display: block; }

        /* ===== SERVICES ===== */
        .services-section { padding: 6rem 0; background: var(--light); }
        .section-subtitle { color: #888; max-width: 500px; margin: 0 auto 3rem; line-height: 1.7; }
        .service-card { background: white; border-radius: 20px; padding: 2rem; text-align: center; transition: all 0.3s; border: 1px solid #eef3f6; height: 100%; }
        .service-card:hover { transform: translateY(-8px); box-shadow: 0 20px 50px rgba(26,107,138,0.12); }
        .service-icon { width: 70px; height: 70px; border-radius: 18px; background: var(--soft); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.2rem; font-size: 1.8rem; color: var(--primary); transition: all 0.3s; }
        .service-card:hover .service-icon { background: var(--primary); color: white; }
        .service-card h5 { font-family: 'Playfair Display', serif; font-size: 1.2rem; margin-bottom: 0.7rem; color: var(--dark); }
        .service-card p { color: #888; font-size: 0.9rem; line-height: 1.7; }
        .service-price { margin-top: 1rem; font-weight: 700; color: var(--primary); }

        /* ===== WHY US ===== */
        .why-section { padding: 6rem 0; background: white; }
        .why-item { display: flex; gap: 1.2rem; margin-bottom: 2rem; align-items: flex-start; }
        .why-icon { width: 50px; height: 50px; border-radius: 14px; background: var(--soft); display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.2rem; flex-shrink: 0; }
        .why-text h6 { font-family: 'Playfair Display', serif; font-size: 1.05rem; margin-bottom: 0.3rem; color: var(--dark); }
        .why-text p { color: #888; font-size: 0.9rem; line-height: 1.6; }
        .why-img-box { width: 100%; height: 420px; background: linear-gradient(135deg, var(--soft), #c8e6f5); border-radius: 24px; display: flex; align-items: center; justify-content: center; font-size: 8rem; color: var(--primary); opacity: 0.4; }
        .why-badge { position: absolute; bottom: 30px; left: -20px; background: var(--primary); color: white; border-radius: 16px; padding: 1rem 1.5rem; box-shadow: 0 10px 30px rgba(26,107,138,0.3); }
        .why-badge strong { display: block; font-size: 1.8rem; font-family: 'Playfair Display', serif; }
        .why-badge span { font-size: 0.85rem; opacity: 0.85; }

        /* ===== CTA ===== */
        .cta-section { padding: 6rem 0; background: linear-gradient(135deg, var(--dark), var(--primary)); text-align: center; position: relative; overflow: hidden; }
        .cta-section h2 { color: white; font-size: 2.8rem; margin-bottom: 1rem; }
        .cta-section p { color: rgba(255,255,255,0.7); font-size: 1.05rem; margin-bottom: 2rem; }

        /* ===== FOOTER ===== */
        footer { background: var(--dark); color: rgba(255,255,255,0.6); text-align: center; padding: 1.5rem 0; font-size: 0.9rem; }
        footer span { color: var(--accent); }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.4rem; }
            .hero-img-circle { width: 280px; height: 280px; }
            .hero-img-circle i { font-size: 6rem; }
            .hero-float-card { display: none; }
            .section-title { font-size: 1.9rem; }
        }
    </style>
</head>
<body>

    {{-- ===== NAVBAR ===== --}}
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">Shas<span>Clean</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kenapa-kami">Kenapa Kami</a></li>
                    @auth
                        @if(Auth::user()->role === 'customer')
                            <li class="nav-item"><a class="nav-link" href="#riwayat">Riwayat Pesanan</a></li>
                        @endif
                    @endauth
                </ul>
                <div class="d-flex gap-2 align-items-center">
                    @guest
                        <a href="{{ route('login') }}" class="nav-btn-login">Masuk</a>
                        <a href="{{ route('register') }}" class="nav-btn-register">Daftar Sekarang</a>
                    @else
                        <div class="dropdown">
                            <button class="nav-btn-register dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->role === 'super_admin' || Auth::user()->role === 'admin')
                                    <li>
                                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                                            <i class="fa fa-gauge me-2"></i>Dashboard
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fa fa-right-from-bracket me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    {{-- ===== NOTIFIKASI PESANAN BERHASIL ===== --}}
    @if(session('success'))
        <div class="container mt-3" id="alert-wrap">
            <div class="alert-success-custom">
                <div class="alert-icon"><i class="fa fa-check"></i></div>
                <div class="alert-text">
                    <strong>Pesanan Berhasil Dikirim! 🎉</strong>
                    <span>{{ session('success') }} Tim kami akan segera memproses laundry kamu.</span>
                </div>
                <button type="button" class="btn-close ms-auto" onclick="document.getElementById('alert-wrap').style.display='none'"></button>
            </div>
        </div>
    @endif

    {{-- ===== HERO ===== --}}
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="hero-badge">
                        <i class="fa fa-star me-1"></i> Laundry Terpercaya #1
                    </div>
                    <h1>Bersih, Wangi, & <span>Tepat Waktu</span></h1>
                    <p>Layanan laundry profesional untuk pakaian, selimut, dan kebutuhan cuci kamu. Antar jemput tersedia, harga terjangkau!</p>
                    <div class="d-flex flex-wrap gap-2">
                        @guest
                            {{-- Belum login --}}
                            <a href="{{ route('register') }}" class="btn-hero-primary">
                                <i class="fa fa-user-plus me-2"></i>Daftar Gratis
                            </a>
                        @else
                            @if(Auth::user()->role === 'super_admin' || Auth::user()->role === 'admin')
                                {{-- Admin/Super Admin --}}
                                <a href="{{ route('dashboard') }}" class="btn-hero-primary">
                                    <i class="fa fa-gauge me-2"></i>Ke Dashboard
                                </a>
                            @else
                                {{-- Customer --}}
                                <a href="{{ route('customerpage.create') }}" class="btn-hero-primary">
                                    <i class="fa fa-soap me-2"></i>Pesan Sekarang
                                </a>
                            @endif
                        @endguest
                        <a href="#layanan" class="btn-hero-secondary">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <div class="hero-img-circle"><i class="fa fa-shirt"></i></div>
                        <div class="hero-float-card card-1">
                            <div class="icon"><i class="fa fa-check"></i></div>
                            <div class="text"><strong>Selesai Tepat Waktu</strong><span>Garansi 24 jam</span></div>
                        </div>
                        <div class="hero-float-card card-2">
                            <div class="icon"><i class="fa fa-truck"></i></div>
                            <div class="text"><strong>Antar Jemput</strong><span>Gratis area terdekat</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== STATS ===== --}}
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">500+</div><div class="stat-label">Pelanggan Puas</div></div></div>
                <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">5+</div><div class="stat-label">Tahun Pengalaman</div></div></div>
                <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">10rb+</div><div class="stat-label">Orderan Selesai</div></div></div>
                <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">4.9★</div><div class="stat-label">Rating Pelanggan</div></div></div>
            </div>
        </div>
    </section>

    {{-- ===== RIWAYAT PESANAN (hanya untuk customer) ===== --}}
    @auth
        @if(Auth::user()->role === 'customer')
        <section class="riwayat-section" id="riwayat">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <div class="section-label">Pesanan Kamu</div>
                        <h2 class="section-title mb-0">Riwayat Pesanan</h2>
                    </div>
                    <a href="{{ route('customerpage.create') }}" class="btn-hero-primary" style="padding: 0.6rem 1.5rem; font-size: 0.9rem;">
                        <i class="fa fa-plus me-2"></i>Pesan Lagi
                    </a>
                </div>

                @if(isset($transaksis) && $transaksis->count() > 0)
                    <div class="row g-3">
                        @foreach($transaksis as $trx)
                        <div class="col-md-6 col-lg-4">
                            <div class="order-card">
                                <div class="order-header">
                                    <div>
                                        <div class="order-service">{{ $trx->service->nama_service ?? '-' }}</div>
                                        <div class="order-date">
                                            <i class="fa fa-calendar-days me-1"></i>
                                            {{ \Carbon\Carbon::parse($trx->tanggal)->translatedFormat('d M Y') }}
                                        </div>
                                    </div>
                                    @if($trx->status === 'proses')
                                        <span class="badge-status badge-proses"><i class="fa fa-spinner fa-spin"></i> Diproses</span>
                                    @elseif($trx->status === 'selesai')
                                        <span class="badge-status badge-selesai"><i class="fa fa-check-circle"></i> Selesai</span>
                                    @elseif($trx->status === 'diambil')
                                        <span class="badge-status badge-diambil"><i class="fa fa-bag-shopping"></i> Diambil</span>
                                    @endif
                                </div>
                                <div class="order-meta">
                                    <span><i class="fa fa-weight-hanging"></i> {{ $trx->berat }} kg</span>
                                    <span><i class="fa fa-tag"></i> Rp {{ number_format($trx->service->harga ?? 0, 0, ',', '.') }}/{{ $trx->service->satuan ?? 'kg' }}</span>
                                </div>
                                <div class="order-footer">
                                    <div class="order-total">Total: Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</div>
                                    @if(in_array($trx->status, ['selesai', 'diambil']))
                                        <a href="{{ route('customerpage.create') }}" style="background: var(--soft); color: var(--primary); border-radius: 50px; font-weight: 600; font-size: 0.8rem; padding: 0.3rem 0.9rem; text-decoration: none;">
                                            <i class="fa fa-rotate-right me-1"></i>Pesan Lagi
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-orders">
                        <i class="fa fa-box-open"></i>
                        <p>Belum ada pesanan. Yuk mulai laundry pertamamu!</p>
                        <a href="{{ route('customerpage.create') }}" class="btn-hero-primary mt-3" style="font-size: 0.9rem; padding: 0.7rem 1.8rem;">
                            <i class="fa fa-soap me-2"></i>Pesan Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </section>
        @endif
    @endauth

    {{-- ===== LAYANAN ===== --}}
    <section class="services-section" id="layanan">
        <div class="container">
            <div class="text-center">
                <div class="section-label">Layanan Kami</div>
                <h2 class="section-title">Apa yang Kami Tawarkan</h2>
                <p class="section-subtitle">Pilih layanan sesuai kebutuhanmu. Semua dikerjakan dengan standar kebersihan tinggi.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4"><div class="service-card"><div class="service-icon"><i class="fa fa-shirt"></i></div><h5>Cuci Reguler</h5><p>Cuci dan kering pakaian harian dengan detergen berkualitas dan pewangi pilihan.</p><div class="service-price">Mulai Rp 7.000/kg</div></div></div>
                <div class="col-md-4"><div class="service-card"><div class="service-icon"><i class="fa fa-wind"></i></div><h5>Cuci + Setrika</h5><p>Pakaian bersih, rapi, dan siap pakai. Setrika manual untuk hasil terbaik.</p><div class="service-price">Mulai Rp 10.000/kg</div></div></div>
                <div class="col-md-4"><div class="service-card"><div class="service-icon"><i class="fa fa-bolt"></i></div><h5>Cuci Express</h5><p>Butuh cepat? Layanan express selesai dalam 3-6 jam dengan prioritas penuh.</p><div class="service-price">Mulai Rp 15.000/kg</div></div></div>
                <div class="col-md-4"><div class="service-card"><div class="service-icon"><i class="fa fa-bed"></i></div><h5>Cuci Selimut/Bed Cover</h5><p>Cuci selimut, bed cover, dan sprei tebal dengan mesin kapasitas besar.</p><div class="service-price">Mulai Rp 20.000/pcs</div></div></div>
                <div class="col-md-4"><div class="service-card"><div class="service-icon"><i class="fa fa-shoe-prints"></i></div><h5>Cuci Sepatu</h5><p>Perawatan sepatu dengan teknik khusus agar tetap bersih dan awet.</p><div class="service-price">Mulai Rp 25.000/pasang</div></div></div>
                <div class="col-md-4"><div class="service-card"><div class="service-icon"><i class="fa fa-truck"></i></div><h5>Antar Jemput</h5><p>Kami jemput dan antar pakaianmu langsung ke rumah. Praktis dan hemat waktu!</p><div class="service-price">Gratis area terdekat</div></div></div>
            </div>
        </div>
    </section>

    {{-- ===== KENAPA KAMI ===== --}}
    <section class="why-section" id="kenapa-kami">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <div class="position-relative">
                        <div class="why-img-box"><i class="fa fa-soap"></i></div>
                        <div class="why-badge"><strong>100%</strong><span>Kepuasan Pelanggan</span></div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="section-label">Keunggulan Kami</div>
                    <h2 class="section-title mb-4">Kenapa Pilih ShasClean?</h2>
                    <div class="why-item"><div class="why-icon"><i class="fa fa-leaf"></i></div><div class="why-text"><h6>Detergen Ramah Lingkungan</h6><p>Kami menggunakan detergen berkualitas yang aman untuk pakaian dan lingkungan.</p></div></div>
                    <div class="why-item"><div class="why-icon"><i class="fa fa-clock"></i></div><div class="why-text"><h6>Tepat Waktu Selalu</h6><p>Komitmen kami adalah menyelesaikan cucianmu sesuai jadwal yang dijanjikan.</p></div></div>
                    <div class="why-item"><div class="why-icon"><i class="fa fa-shield-halved"></i></div><div class="why-text"><h6>Pakaian Aman & Terjamin</h6><p>Setiap pakaian dicatat dan dikemas rapi. Kami bertanggung jawab penuh atas keamanannya.</p></div></div>
                    <div class="why-item"><div class="why-icon"><i class="fa fa-tags"></i></div><div class="why-text"><h6>Harga Terjangkau</h6><p>Kualitas premium dengan harga yang bersahabat. Ada diskon khusus untuk member setia!</p></div></div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CTA ===== --}}
    <section class="cta-section">
        <div class="container position-relative">
            <h2>Siap Mulai Laundry?</h2>
            @guest
                <p>Daftar sekarang dan nikmati kemudahan layanan laundry kami kapan saja!</p>
                <a href="{{ route('register') }}" class="btn-hero-primary">
                    <i class="fa fa-user-plus me-2"></i>Daftar Sekarang — Gratis!
                </a>
            @else
                @if(Auth::user()->role === 'super_admin' || Auth::user()->role === 'admin')
                    {{-- Admin/Super Admin --}}
                    <p>Kelola semua transaksi dan data laundry dari dashboard admin.</p>
                    <a href="{{ route('dashboard') }}" class="btn-hero-primary">
                        <i class="fa fa-gauge me-2"></i>Buka Dashboard
                    </a>
                @else
                    {{-- Customer --}}
                    <p>Yuk pesan laundry sekarang, kami siap menjemput!</p>
                    <a href="{{ route('customerpage.create') }}" class="btn-hero-primary">
                        <i class="fa fa-soap me-2"></i>Pesan Sekarang
                    </a>
                @endif
            @endguest
        </div>
    </section>

    {{-- ===== FOOTER ===== --}}
    <footer>
        <div class="container">
            <p>© 2025 <span>ShasClean Laundry</span>. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        setTimeout(() => {
            const wrap = document.getElementById('alert-wrap');
            if (wrap) {
                wrap.style.transition = 'opacity 0.5s ease';
                wrap.style.opacity = '0';
                setTimeout(() => wrap.style.display = 'none', 500);
            }
        }, 5000);
    </script>
</body>
</html>