<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik KDKMP - Kesehatan untuk Semua</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary:   #FF6B6B;
            --secondary: #4ECDC4;
            --accent:    #FFE66D;
            --purple:    #A855F7;
            --green:     #22C55E;
            --orange:    #FB923C;
            --bg:        #FFF8F0;
            --text:      #2D3748;
            --muted:     #718096;
            --white:     #FFFFFF;
            --card-shadow: 0 8px 32px rgba(0,0,0,0.10);
        }
 
        * { margin: 0; padding: 0; box-sizing: border-box; }
 
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
        }
 
        /* ===== NAVBAR ===== */
        nav {
            background: var(--white);
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            box-shadow: 0 2px 16px rgba(255,107,107,0.10);
            position: sticky;
            top: 0;
            z-index: 100;
        }
 
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1.4rem;
            color: var(--primary);
            text-decoration: none;
        }
 
        .nav-logo span {
            background: linear-gradient(135deg, var(--primary), var(--purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
 
        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--orange));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }
 
        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }
 
        .nav-links a {
            text-decoration: none;
            color: var(--text);
            font-weight: 600;
            font-size: 0.95rem;
            transition: color 0.2s;
            position: relative;
        }
 
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.2s;
            border-radius: 2px;
        }
 
        .nav-links a:hover { color: var(--primary); }
        .nav-links a:hover::after { width: 100%; }
 
        .btn-nav {
            background: linear-gradient(135deg, var(--primary), var(--orange));
            color: white !important;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(255,107,107,0.35);
            transition: transform 0.2s, box-shadow 0.2s !important;
        }
 
        .btn-nav::after { display: none !important; }
        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255,107,107,0.45) !important;
        }
 
        /* ===== HERO ===== */
        .hero {
            min-height: 88vh;
            background: linear-gradient(135deg, #FFF0F0 0%, #F0FDFC 50%, #FFF8E1 100%);
            display: flex;
            align-items: center;
            padding: 60px 5%;
            position: relative;
            overflow: hidden;
        }
 
        .hero::before {
            content: '';
            position: absolute;
            top: -100px; right: -100px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(255,107,107,0.15), transparent 70%);
            border-radius: 50%;
        }
 
        .hero::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -80px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(78,205,196,0.15), transparent 70%);
            border-radius: 50%;
        }
 
        .hero-content {
            max-width: 580px;
            z-index: 1;
        }
 
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,107,107,0.12);
            color: var(--primary);
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 24px;
            border: 1px solid rgba(255,107,107,0.25);
        }
 
        .hero h1 {
            font-family: 'Nunito', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 20px;
            color: var(--text);
        }
 
        .hero h1 .highlight {
            background: linear-gradient(135deg, var(--primary), var(--purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
 
        .hero p {
            font-size: 1.05rem;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 36px;
            max-width: 460px;
        }
 
        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
 
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--orange));
            color: white;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(255,107,107,0.35);
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
 
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(255,107,107,0.45);
        }
 
        .btn-outline {
            background: white;
            color: var(--primary);
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            border: 2px solid var(--primary);
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
 
        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }
 
        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1;
        }
 
        .hero-illustration {
            width: 420px;
            height: 420px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 50%, var(--secondary) 100%);
            border-radius: 40% 60% 60% 40% / 40% 40% 60% 60%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9rem;
            box-shadow: 0 20px 60px rgba(255,107,107,0.3);
            animation: morphBlob 6s ease-in-out infinite;
            position: relative;
        }
 
        @keyframes morphBlob {
            0%, 100% { border-radius: 40% 60% 60% 40% / 40% 40% 60% 60%; }
            33% { border-radius: 60% 40% 40% 60% / 60% 60% 40% 40%; }
            66% { border-radius: 50% 50% 60% 40% / 50% 60% 40% 50%; }
        }
 
        .hero-stats {
            display: flex;
            gap: 32px;
            margin-top: 40px;
        }
 
        .stat {
            text-align: center;
        }
 
        .stat-number {
            font-family: 'Nunito', sans-serif;
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--primary);
        }
 
        .stat-label {
            font-size: 0.8rem;
            color: var(--muted);
            font-weight: 600;
        }
 
        /* ===== SECTIONS ===== */
        section { padding: 80px 5%; }
 
        .section-header {
            text-align: center;
            margin-bottom: 56px;
        }
 
        .section-badge {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 14px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
 
        .badge-red   { background: rgba(255,107,107,0.12); color: var(--primary); }
        .badge-teal  { background: rgba(78,205,196,0.12);  color: var(--secondary); }
        .badge-purple{ background: rgba(168,85,247,0.12);  color: var(--purple); }
        .badge-green { background: rgba(34,197,94,0.12);   color: var(--green); }
 
        .section-header h2 {
            font-family: 'Nunito', sans-serif;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            font-weight: 900;
            color: var(--text);
            margin-bottom: 14px;
        }
 
        .section-header p {
            color: var(--muted);
            font-size: 1rem;
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.7;
        }
 
        /* ===== LAYANAN ===== */
        .layanan { background: white; }
 
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
        }
 
        .card-layanan {
            background: var(--bg);
            border-radius: 24px;
            padding: 32px 28px;
            transition: all 0.3s;
            border: 2px solid transparent;
            cursor: pointer;
        }
 
        .card-layanan:hover {
            transform: translateY(-8px);
            box-shadow: var(--card-shadow);
            border-color: var(--primary);
        }
 
        .card-icon {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }
 
        .icon-red    { background: rgba(255,107,107,0.15); }
        .icon-teal   { background: rgba(78,205,196,0.15); }
        .icon-purple { background: rgba(168,85,247,0.15); }
        .icon-green  { background: rgba(34,197,94,0.15); }
        .icon-orange { background: rgba(251,146,60,0.15); }
        .icon-yellow { background: rgba(255,230,109,0.3); }
 
        .card-layanan h3 {
            font-family: 'Nunito', sans-serif;
            font-size: 1.15rem;
            font-weight: 800;
            margin-bottom: 10px;
            color: var(--text);
        }
 
        .card-layanan p {
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }
 
        /* ===== DOKTER ===== */
        .dokter { background: linear-gradient(135deg, #FFF0F0, #F0FDFC); }
 
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px;
        }
 
        .card-dokter {
            background: white;
            border-radius: 24px;
            padding: 28px 20px;
            text-align: center;
            box-shadow: var(--card-shadow);
            transition: all 0.3s;
        }
 
        .card-dokter:hover { transform: translateY(-6px); }
 
        .dokter-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }
 
        .card-dokter h3 {
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 1rem;
            margin-bottom: 6px;
            color: var(--text);
        }
 
        .dokter-spesialis {
            color: var(--primary);
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
 
        .dokter-jadwal {
            background: var(--bg);
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 0.78rem;
            color: var(--muted);
            font-weight: 500;
        }
 
        /* ===== CARA DAFTAR ===== */
        .cara-daftar { background: white; }
 
        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 32px;
            position: relative;
        }
 
        .step {
            text-align: center;
            padding: 32px 20px;
            border-radius: 24px;
            background: var(--bg);
            position: relative;
            transition: all 0.3s;
        }
 
        .step:hover { transform: translateY(-6px); box-shadow: var(--card-shadow); }
 
        .step-number {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1.3rem;
            color: white;
            margin: 0 auto 18px;
        }
 
        .step h3 {
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            margin-bottom: 10px;
            color: var(--text);
        }
 
        .step p {
            color: var(--muted);
            font-size: 0.88rem;
            line-height: 1.6;
        }
 
        /* ===== TESTIMONI ===== */
        .testimoni { background: linear-gradient(135deg, #F0F4FF, #FFF0FC); }
 
        .grid-testi {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }
 
        .card-testi {
            background: white;
            border-radius: 24px;
            padding: 28px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s;
        }
 
        .card-testi:hover { transform: translateY(-4px); }
 
        .stars { color: var(--accent); font-size: 1.1rem; margin-bottom: 14px; }
 
        .testi-text {
            color: var(--text);
            font-size: 0.92rem;
            line-height: 1.7;
            font-style: italic;
            margin-bottom: 20px;
        }
 
        .testi-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
 
        .testi-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
 
        .testi-name { font-weight: 700; font-size: 0.9rem; color: var(--text); }
        .testi-role { font-size: 0.78rem; color: var(--muted); }
 
        /* ===== CTA ===== */
        .cta {
            background: linear-gradient(135deg, var(--primary), var(--purple), var(--secondary));
            padding: 80px 5%;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
 
        .cta::before {
            content: '❤️';
            position: absolute;
            font-size: 8rem;
            opacity: 0.08;
            top: -20px;
            left: 5%;
        }
 
        .cta::after {
            content: '🏥';
            position: absolute;
            font-size: 8rem;
            opacity: 0.08;
            bottom: -20px;
            right: 5%;
        }
 
        .cta h2 {
            font-family: 'Nunito', sans-serif;
            font-size: clamp(1.8rem, 3vw, 2.8rem);
            font-weight: 900;
            margin-bottom: 16px;
        }
 
        .cta p {
            font-size: 1.05rem;
            opacity: 0.9;
            margin-bottom: 36px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
 
        .btn-white {
            background: white;
            color: var(--primary);
            padding: 14px 36px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            transition: all 0.25s;
        }
 
        .btn-white:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,0.2); }
 
        /* ===== FOOTER ===== */
        footer {
            background: #1a202c;
            color: #a0aec0;
            padding: 60px 5% 30px;
        }
 
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 48px;
        }
 
        .footer-brand .nav-logo { margin-bottom: 16px; display: inline-flex; }
        .footer-brand p { font-size: 0.88rem; line-height: 1.7; max-width: 260px; }
 
        .footer-col h4 {
            color: white;
            font-weight: 700;
            margin-bottom: 18px;
            font-size: 0.95rem;
        }
 
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 10px; }
        .footer-col ul li a {
            color: #a0aec0;
            text-decoration: none;
            font-size: 0.88rem;
            transition: color 0.2s;
        }
        .footer-col ul li a:hover { color: var(--primary); }
 
        .footer-bottom {
            border-top: 1px solid #2d3748;
            padding-top: 24px;
            text-align: center;
            font-size: 0.85rem;
        }
 
        .social-links {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }
 
        .social-link {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #2d3748;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a0aec0;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
 
        .social-link:hover { background: var(--primary); color: white; }
 
        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero { flex-direction: column; text-align: center; padding-top: 40px; }
            .hero-content { order: 2; }
            .hero-image { order: 1; }
            .hero-illustration { width: 260px; height: 260px; font-size: 6rem; }
            .hero-buttons { justify-content: center; }
            .hero-stats { justify-content: center; }
            .nav-links { display: none; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
 
        @media (max-width: 480px) {
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
 
<!-- NAVBAR -->
<nav>
    <a href="#" class="nav-logo">
        <div class="logo-icon"><i class="fas fa-heart-pulse"></i></div>
        <span>Klinik KDKMP</span>
    </a>
    <ul class="nav-links">
        <li><a href="#layanan">Layanan</a></li>
        <li><a href="#dokter">Dokter</a></li>
        <li><a href="#cara-daftar">Cara Daftar</a></li>
        <li><a href="#testimoni">Testimoni</a></li>
        <li><a href="#" class="btn-nav">Buat Janji</a></li>
    </ul>
</nav>
 
<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">
            <i class="fas fa-circle-check"></i>
            Klinik Terpercaya Sejak 2015
        </div>
        <h1>
            Kesehatan Anda,<br>
            <span class="highlight">Prioritas Kami</span> 💛
        </h1>
        <p>Klinik KDKMP hadir memberikan layanan kesehatan berkualitas dengan dokter berpengalaman, suasana ramah, dan harga terjangkau untuk seluruh keluarga.</p>
        <div class="hero-buttons">
            <a href="#" class="btn-primary"><i class="fas fa-calendar-plus"></i> Buat Janji Sekarang</a>
            <a href="#layanan" class="btn-outline"><i class="fas fa-stethoscope"></i> Lihat Layanan</a>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <div class="stat-number">5000+</div>
                <div class="stat-label">Pasien Puas</div>
            </div>
            <div class="stat">
                <div class="stat-number">12</div>
                <div class="stat-label">Dokter Ahli</div>
            </div>
            <div class="stat">
                <div class="stat-number">9+</div>
                <div class="stat-label">Tahun Beroperasi</div>
            </div>
        </div>
    </div>
    <div class="hero-image">
        <div class="hero-illustration">🏥</div>
    </div>
</section>
 
<!-- LAYANAN -->
<section class="layanan" id="layanan">
    <div class="section-header">
        <div class="section-badge badge-red">✨ Layanan Kami</div>
        <h2>Apa yang Kami Tawarkan</h2>
        <p>Berbagai layanan kesehatan lengkap tersedia untuk memenuhi kebutuhan Anda dan keluarga.</p>
    </div>
    <div class="grid-3">
        <div class="card-layanan">
            <div class="card-icon icon-red">🩺</div>
            <h3>Poli Umum</h3>
            <p>Pemeriksaan umum, konsultasi kesehatan harian, dan penanganan penyakit ringan oleh dokter umum berpengalaman.</p>
        </div>
        <div class="card-layanan">
            <div class="card-icon icon-purple">👶</div>
            <h3>Poli Anak</h3>
            <p>Layanan kesehatan khusus anak, imunisasi, tumbuh kembang, serta konsultasi gizi untuk si kecil.</p>
        </div>
        <div class="card-layanan">
            <div class="card-icon icon-teal">🦷</div>
            <h3>Poli Gigi</h3>
            <p>Perawatan gigi lengkap mulai dari tambal, cabut, scaling, hingga pemasangan kawat gigi.</p>
        </div>
        <div class="card-layanan">
            <div class="card-icon icon-orange">💊</div>
            <h3>Apotek & Farmasi</h3>
            <p>Apotek lengkap dengan stok obat-obatan berkualitas dan farmasis siap membantu 7 hari seminggu.</p>
        </div>
        <div class="card-layanan">
            <div class="card-icon icon-green">🔬</div>
            <h3>Laboratorium</h3>
            <p>Pemeriksaan laboratorium darah, urin, dan berbagai tes diagnostik dengan hasil akurat dan cepat.</p>
        </div>
        <div class="card-layanan">
            <div class="card-icon icon-yellow">🤰</div>
            <h3>KIA & Kebidanan</h3>
            <p>Pelayanan ibu hamil, persalinan, KB, dan kesehatan reproduksi oleh bidan dan dokter spesialis.</p>
        </div>
    </div>
</section>
 
<!-- DOKTER -->
<section class="dokter" id="dokter">
    <div class="section-header">
        <div class="section-badge badge-purple">👨‍⚕️ Tim Medis</div>
        <h2>Dokter Kami yang Berpengalaman</h2>
        <p>Ditangani oleh dokter profesional dan berdedikasi tinggi untuk kesehatan Anda.</p>
    </div>
    <div class="grid-4">
        <div class="card-dokter">
            <div class="dokter-avatar" style="background: rgba(255,107,107,0.15);">👩‍⚕️</div>
            <h3>dr. Sari Rahayu</h3>
            <div class="dokter-spesialis">Dokter Umum</div>
            <div class="dokter-jadwal">📅 Sen–Jum | 08.00–14.00</div>
        </div>
        <div class="card-dokter">
            <div class="dokter-avatar" style="background: rgba(78,205,196,0.15);">👨‍⚕️</div>
            <h3>dr. Budi Santoso</h3>
            <div class="dokter-spesialis">Dokter Anak</div>
            <div class="dokter-jadwal">📅 Sen–Sab | 09.00–15.00</div>
        </div>
        <div class="card-dokter">
            <div class="dokter-avatar" style="background: rgba(168,85,247,0.15);">👩‍⚕️</div>
            <h3>drg. Mira Putri</h3>
            <div class="dokter-spesialis">Dokter Gigi</div>
            <div class="dokter-jadwal">📅 Sel–Sab | 10.00–16.00</div>
        </div>
        <div class="card-dokter">
            <div class="dokter-avatar" style="background: rgba(34,197,94,0.15);">👩‍⚕️</div>
            <h3>dr. Dewi Lestari</h3>
            <div class="dokter-spesialis">Kebidanan & KIA</div>
            <div class="dokter-jadwal">📅 Sen–Jum | 13.00–19.00</div>
        </div>
    </div>
</section>
 
<!-- CARA DAFTAR -->
<section class="cara-daftar" id="cara-daftar">
    <div class="section-header">
        <div class="section-badge badge-teal">📋 Cara Daftar</div>
        <h2>Mudah & Cepat dalam 4 Langkah</h2>
        <p>Daftarkan diri Anda dengan mudah, tanpa antrian panjang.</p>
    </div>
    <div class="steps">
        <div class="step">
            <div class="step-number" style="background: linear-gradient(135deg, var(--primary), var(--orange));">1</div>
            <h3>Pilih Layanan</h3>
            <p>Pilih poli atau layanan kesehatan yang Anda butuhkan dari daftar yang tersedia.</p>
        </div>
        <div class="step">
            <div class="step-number" style="background: linear-gradient(135deg, var(--purple), #6366F1);">2</div>
            <h3>Pilih Dokter & Jadwal</h3>
            <p>Pilih dokter yang tersedia dan waktu kunjungan yang paling sesuai dengan Anda.</p>
        </div>
        <div class="step">
            <div class="step-number" style="background: linear-gradient(135deg, var(--secondary), #0EA5E9);">3</div>
            <h3>Isi Data Diri</h3>
            <p>Lengkapi informasi pribadi Anda untuk proses pendaftaran pasien baru atau lama.</p>
        </div>
        <div class="step">
            <div class="step-number" style="background: linear-gradient(135deg, var(--green), #10B981);">4</div>
            <h3>Konfirmasi & Datang</h3>
            <p>Terima notifikasi konfirmasi dan datang sesuai jadwal. Kami siap menyambut Anda!</p>
        </div>
    </div>
</section>
 
<!-- TESTIMONI -->
<section class="testimoni" id="testimoni">
    <div class="section-header">
        <div class="section-badge badge-green">⭐ Testimoni</div>
        <h2>Kata Pasien Kami</h2>
        <p>Kepuasan pasien adalah kebanggaan terbesar kami.</p>
    </div>
    <div class="grid-testi">
        <div class="card-testi">
            <div class="stars">⭐⭐⭐⭐⭐</div>
            <p class="testi-text">"Pelayanan di Klinik KDKMP sangat ramah dan profesional. Dokternya sabar menjelaskan kondisi kesehatan saya. Pasti balik lagi!"</p>
            <div class="testi-author">
                <div class="testi-avatar" style="background: rgba(255,107,107,0.15);">👩</div>
                <div>
                    <div class="testi-name">Ibu Rina Susanti</div>
                    <div class="testi-role">Pasien Poli Umum</div>
                </div>
            </div>
        </div>
        <div class="card-testi">
            <div class="stars">⭐⭐⭐⭐⭐</div>
            <p class="testi-text">"Anak saya selalu periksa di sini. dr. Budi orangnya sabar banget sama anak kecil. Kliniknya juga bersih dan nyaman!"</p>
            <div class="testi-author">
                <div class="testi-avatar" style="background: rgba(78,205,196,0.15);">👨</div>
                <div>
                    <div class="testi-name">Pak Hendra W.</div>
                    <div class="testi-role">Orang Tua Pasien Anak</div>
                </div>
            </div>
        </div>
        <div class="card-testi">
            <div class="stars">⭐⭐⭐⭐⭐</div>
            <p class="testi-text">"Daftar online-nya gampang banget! Tinggal pilih jadwal, konfirmasi, dan langsung datang. Tidak perlu antri lama. Recommended!"</p>
            <div class="testi-author">
                <div class="testi-avatar" style="background: rgba(168,85,247,0.15);">👩</div>
                <div>
                    <div class="testi-name">Mbak Desi Amalia</div>
                    <div class="testi-role">Pasien Poli Gigi</div>
                </div>
            </div>
        </div>
    </div>
</section>
 
<!-- CTA -->
<section class="cta">
    <h2>Siap Menjaga Kesehatan Anda? 🌟</h2>
    <p>Jangan tunda lagi. Buat janji sekarang dan rasakan pelayanan kesehatan terbaik bersama Klinik KDKMP.</p>
    <a href="#" class="btn-white"><i class="fas fa-calendar-heart"></i> Buat Janji Sekarang</a>
</section>
 
<!-- FOOTER -->
<footer>
    <div class="footer-grid">
        <div class="footer-brand">
            <a href="#" class="nav-logo" style="-webkit-text-fill-color: #FF6B6B;">
                <div class="logo-icon"><i class="fas fa-heart-pulse"></i></div>
                <span style="background: none; -webkit-text-fill-color: #FF6B6B;">Klinik KDKMP</span>
            </a>
            <p>Memberikan layanan kesehatan terbaik untuk Anda dan keluarga. Kesehatan Anda adalah misi kami.</p>
            <div class="social-links">
                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Layanan</h4>
            <ul>
                <li><a href="#">Poli Umum</a></li>
                <li><a href="#">Poli Anak</a></li>
                <li><a href="#">Poli Gigi</a></li>
                <li><a href="#">Laboratorium</a></li>
                <li><a href="#">KIA & Kebidanan</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Informasi</h4>
            <ul>
                <li><a href="#">Tentang Kami</a></li>
                <li><a href="#">Tim Dokter</a></li>
                <li><a href="#">Cara Daftar</a></li>
                <li><a href="#">Jadwal Praktek</a></li>
                <li><a href="#">Kontak</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Kontak</h4>
            <ul>
                <li><a href="#"><i class="fas fa-phone"></i> (0711) 123-4567</a></li>
                <li><a href="#"><i class="fas fa-envelope"></i> info@kdkmp.id</a></li>
                <li><a href="#"><i class="fas fa-location-dot"></i> Jl. Kesehatan No.1, Palembang</a></li>
                <li><a href="#"><i class="fas fa-clock"></i> Sen–Sab: 08.00–20.00</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2025 Klinik KDKMP. Dibuat dengan ❤️ untuk kesehatan masyarakat.</p>
    </div>
</footer>
 
</body>
</html>
 