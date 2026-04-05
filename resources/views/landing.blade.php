<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saranify | Platform Aspirasi SMKN 4 Tangerang</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --brand-primary: #1e40af; /* Biru deep */
            --brand-blue: #3b82f6;
            --brand-accent: #f59e0b; 
            --text-main: #0f172a;
            --text-muted: #64748b;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: var(--text-main); 
            background: #ffffff; 
            overflow-x: hidden;
        }

        /* --- NAVBAR (Glass Effect) --- */
        .navbar {
            padding: 20px 0;
            background: rgba(255, 255, 255, 0.85); /* Lebih transparan */
            backdrop-filter: blur(15px); /* Blur lebih kuat */
            border-bottom: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .navbar-brand {
            display: flex; align-items: center; gap: 10px;
            font-weight: 800; font-size: 1.35rem; color: var(--brand-primary);
            letter-spacing: -0.5px;
        }
        .navbar-brand img { height: 38px; width: auto; }
        
        .nav-link {
            font-weight: 600; color: var(--text-muted); font-size: 0.95rem; margin: 0 15px;
            transition: 0.2s; position: relative;
        }
        .nav-link:hover, .nav-link.active { color: var(--brand-primary); }
        /* Garis bawah animasi saat hover */
        .nav-link::after {
            content: ''; position: absolute; width: 0; height: 2px;
            bottom: 0; left: 0; background-color: var(--brand-primary);
            transition: width 0.3s;
        }
        .nav-link:hover::after { width: 100%; }

        .btn-login {
            background: var(--brand-primary);
            color: white !important;
            font-weight: 700;
            padding: 10px 28px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.25);
            transition: all 0.3s ease;
        }
        .btn-login:hover { 
            background: #172554; 
            transform: translateY(-2px); 
            box-shadow: 0 8px 25px rgba(30, 64, 175, 0.35); 
        }

        /* --- HERO SECTION --- */
        .hero-section {
            padding: 180px 0 120px;
            background: linear-gradient(120deg, #f0f9ff 0%, #ffffff 50%, #fff7ed 100%);
            position: relative; overflow: hidden;
        }
        
        .hero-title { 
            font-size: clamp(2.5rem, 5vw, 4rem); 
            font-weight: 800; 
            line-height: 1.15; 
            letter-spacing: -1.5px;
            margin-bottom: 25px;
            color: #0f172a;
        }
        .hero-title span { 
            background: linear-gradient(135deg, var(--brand-blue), var(--brand-primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero-lead { 
            font-size: 1.2rem; 
            line-height: 1.7; 
            color: var(--text-muted); 
            margin-bottom: 40px;
            font-weight: 500;
            max-width: 580px;
        }

        .btn-cta {
            background: linear-gradient(135deg, var(--brand-blue), var(--brand-primary));
            color: white;
            font-weight: 700;
            padding: 16px 45px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 1.1rem;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.35);
            transition: all 0.3s ease;
            display: inline-flex; align-items: center; gap: 10px;
        }
        .btn-cta:hover { 
            transform: translateY(-4px) scale(1.02); 
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.45); 
            color: white; 
        }

        /* Ilustrasi Abstrak */
        .hero-illustration {
            position: relative; height: 450px; width: 100%;
            display: flex; align-items: center; justify-content: center;
        }
        .blob-1 {
            position: absolute; width: 400px; height: 400px;
            background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: blobby 8s infinite alternate; z-index: 0;
        }
        .blob-2 {
            position: absolute; width: 300px; height: 300px;
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            animation: blobby 10s infinite alternate-reverse;
            z-index: 0; top: 0; right: 20px; opacity: 0.6;
        }
        .card-floating {
            position: absolute; background: white; padding: 20px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.08);
            z-index: 2; animation: float 6s ease-in-out infinite;
            display: flex; align-items: center; gap: 15px;
            border: 1px solid rgba(255,255,255,0.8);
            backdrop-filter: blur(5px);
        }
        .card-1 { top: 15%; right: 5%; animation-delay: 0s; }
        .card-2 { bottom: 15%; left: 0%; animation-delay: 3s; }

        @keyframes blobby {
            0% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; transform: scale(1) rotate(0deg); }
            100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; transform: scale(1.1) rotate(20deg); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* --- FEATURES SECTION --- */
        .feature-section { padding: 120px 0; background: #ffffff; }
        .section-header { text-align: center; margin-bottom: 80px; max-width: 700px; margin-left: auto; margin-right: auto; }
        .section-title { font-weight: 800; font-size: 2.5rem; color: #0f172a; margin-bottom: 15px; }
        
        .feature-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 28px;
            padding: 45px 35px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%; position: relative; overflow: hidden;
        }
        .feature-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 5px;
            background: var(--brand-blue); transform: scaleX(0); transform-origin: left;
            transition: transform 0.4s ease;
        }
        .feature-card:hover {
            border-color: transparent;
            box-shadow: 0 30px 60px rgba(0,0,0,0.08);
            transform: translateY(-10px);
        }
        .feature-card:hover::before { transform: scaleX(1); }
        
        .icon-box {
            width: 70px; height: 70px;
            background: #eff6ff;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px; color: var(--brand-blue);
            margin-bottom: 30px; transition: 0.4s;
        }
        .feature-card:hover .icon-box { background: var(--brand-blue); color: white; transform: rotate(10deg); }
        .feature-card h5 { font-weight: 700; margin-bottom: 15px; font-size: 1.35rem; }
        .feature-card p { color: var(--text-muted); font-size: 1.05rem; line-height: 1.7; margin: 0; }

        /* --- FOOTER --- */
        .footer { 
            background: #0f172a; /* Warna background gelap */
            color: #f8fafc; /* Warna teks dasar terang (hampir putih) */
            padding: 100px 0 40px; 
        }
        .footer-brand-text { font-size: 1.8rem; font-weight: 800; letter-spacing: -1px; display: block; margin-bottom: 25px; color: white; }
        .footer-desc { color: #cbd5e1; /* Abu-abu sangat terang */ line-height: 1.8; font-size: 1rem; margin-bottom: 30px; max-width: 400px; }
        .footer-heading { font-weight: 700; margin-bottom: 25px; color: white; font-size: 1.2rem; }
        
        .footer-link { 
            color: #cbd5e1; /* Abu-abu terang */
            text-decoration: none; display: block; margin-bottom: 16px; 
            transition: 0.3s; font-size: 1rem; 
        }
        .footer-link:hover { color: var(--brand-blue); transform: translateX(8px); }
        
        .social-link {
            width: 45px; height: 45px; border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.2rem; transition: 0.3s;
            text-decoration: none;
        }
        .social-link:hover { background: var(--brand-blue); transform: translateY(-5px); }

        .copyright { 
            border-top: 1px solid rgba(255,255,255,0.1); /* Garis pemisah transparan */
            padding-top: 40px; margin-top: 80px; 
            text-align: center; 
            color: #94a3b8; /* Abu-abu medium untuk copyright */
            font-size: 0.9rem; 
        }

        @media (max-width: 991px) {
            .hero-section { padding-top: 140px; text-align: center; }
            .hero-lead { margin: 0 auto 35px; }
            .hero-illustration { height: 350px; margin-top: 60px; }
            .blob-1 { width: 300px; height: 300px; }
            .blob-2 { width: 220px; height: 220px; }
            .btn-cta { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <nav class="navbar fixed-top navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('img/logo-s.png') }}" alt="S">
                <span>SARANIFY</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur Unggulan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
            </div>
            <div class="d-none d-lg-block">
                <a href="{{ route('login') }}" class="btn-login">Masuk</a>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="hero-title">
                        Suarakan Aspirasi,<br>
                        Wujudkan <span>Perubahan.</span>
                    </h1>
                    <p class="hero-lead">
                        Platform digital resmi SMKN 4 Tangerang untuk pelaporan fasilitas dan saran. Cepat, transparan, dan berdampak nyata bagi kenyamanan belajar kita.
                    </p>
                    
                    <div class="d-flex flex-wrap gap-3 mb-5 justify-content-center justify-content-lg-start">
                        <a href="{{ route('login') }}" class="btn-cta">
                            Buat Laporan Sekarang <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="d-flex gap-5 justify-content-center justify-content-lg-start text-muted">
                        <div class="d-flex align-items-center gap-2" data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-patch-check-fill text-success fs-5"></i>
                            <span class="fw-bold text-dark">Respon Cepat</span>
                        </div>
                        <div class="d-flex align-items-center gap-2" data-aos="fade-up" data-aos-delay="400">
                            <i class="bi bi-shield-lock-fill text-primary fs-5"></i>
                            <span class="fw-bold text-dark">Data Terjamin</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1200">
                    <div class="hero-illustration">
                        <div class="blob-1"></div>
                        <div class="blob-2"></div>
                        
                        <div class="card-floating card-1">
                            <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary">
                                <i class="bi bi-send-fill fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark mb-1">Laporan Terkirim</div>
                                <div class="text-muted small">Langsung diterima admin</div>
                            </div>
                        </div>

                        <div class="card-floating card-2">
                            <div class="rounded-circle bg-success bg-opacity-10 p-3 text-success">
                                <i class="bi bi-check-circle-fill fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark mb-1">Masalah Selesai</div>
                                <div class="text-muted small">Perbaikan tuntas 100%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="feature-section">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">Kenapa Harus Saranify?</h2>
                <p class="text-muted fs-5">Kami mendesain sistem ini untuk mempermudah, bukan mempersulit.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>Validasi NISN</h5>
                        <p>Sistem keamanan yang memastikan hanya siswa aktif yang dapat melapor, menjaga kualitas dan validitas data.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <h5>Real-time Update</h5>
                        <p>Tidak perlu bertanya-tanya. Pantau status laporan Anda secara langsung dari dashboard siswa kapan saja.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="icon-box">
                            <i class="bi bi-chat-left-text"></i>
                        </div>
                        <h5>Feedback Langsung</h5>
                        <p>Dapatkan tanggapan dan penjelasan langsung dari admin sekolah mengenai tindak lanjut laporan Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="kontak" class="footer">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-4">
                    <span class="footer-brand-text">SARANIFY</span>
                    <p class="footer-desc">
                        Menghubungkan aspirasi siswa dengan kebijakan sekolah demi terciptanya lingkungan belajar yang kondusif, nyaman, dan berkualitas.
                    </p>
                </div>
                <div class="col-lg-2 offset-lg-2">
                    <h6 class="footer-heading">Navigasi</h6>
                    <a href="#" class="footer-link">Beranda</a>
                    <a href="#fitur" class="footer-link">Fitur Utama</a>
                    <a href="{{ route('login') }}" class="footer-link">Login Siswa</a>
                    <a href="{{ route('login') }}" class="footer-link">Login Admin</a>
                </div>
                <div class="col-lg-4">
                    <h6 class="footer-heading">Kontak Sekolah</h6>
                    <p class="text-white mb-2" style="opacity: 0.9;"><i class="bi bi-geo-alt-fill me-2 text-primary"></i>Jl. Veteran No. 1A Babakan, Tangerang, Kota Tangerang - Banten</p>
                    <p class="text-white mb-4" style="opacity: 0.9;"><i class="bi bi-envelope-fill me-2 text-primary"></i>smkn4kotatng@yahoo.co.id</p>
                    
                    <div class="d-flex gap-3">
                        <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-link"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                &copy; 2026 Saranify Project - Rekayasa Perangkat Lunak. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 50
        });
    </script>
</body>
</html>