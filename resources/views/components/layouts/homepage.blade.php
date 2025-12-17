<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Homepage Sekolah' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ======================== */
        /* 1. STYLE DASAR (LIGHT)   */
        /* ======================== */
        body {
            /* Background Default */
            background: url('{{ asset('school1.png') }}') center/cover no-repeat fixed !important;
            font-family: 'Poppins', sans-serif;
            background-attachment: fixed;
            transition: 0.3s ease-in-out;
        }

        /* Overlay Putih Transparan (Agar tulisan terbaca di mode terang) */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.3) !important;
            z-index: -1;
            transition: 0.3s ease-in-out;
        }

        /* NAVBAR */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(233, 179, 4, 0.85) !important;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transition: 0.3s;
        }
        .navbar-brand { color: black !important; transition: 0.3s; }
        .nav-link { font-weight: 600; font-family: 'Quicksand', sans-serif; color: black; }
        .nav-link:hover .bi { transform: translateY(-2px); }

        /* HERO SECTION */
        .hero {
            min-height: 60vh;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            padding: 50px 20px;
        }
        .typing {
            margin-top: 30px; font-size: 2.3rem; font-weight: 700; color: black;
            text-align: center; animation: geserKananKeTengah 1.5s ease-out forwards;
        }
        @keyframes geserKananKeTengah { 0% { opacity: 0; transform: translateX(100px); } 100% { opacity: 1; transform: translateX(0); } }

        /* STYLE KARTU (LIGHT MODE) */
        .content-card, .location-card {
            background: rgba(255, 255, 255, 0.9); /* Putih Transparan */
            border-radius: 20px;
            backdrop-filter: blur(7px);
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border: 1px solid rgba(255,255,255,0.6);
            transition: 0.3s;
        }

        footer {
            background: rgba(255, 255, 255, 0.9);
            transition: 0.3s;
            color: #333;
        }

        /* TOMBOL DARK MODE (SATU-SATUNYA) */
        .dark-toggle {
            position: fixed; right: 25px; bottom: 25px; width: 55px; height: 55px;
            background: white; color: #333; border-radius: 50%; display: flex;
            justify-content: center; align-items: center; font-size: 26px; cursor: pointer;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3); z-index: 9999;
            border: 2px solid #ddd;
        }

        /* ======================== */
        /* 2. MODE GELAP (DARK)     */
        /* ======================== */

        /* Background Layar: Biru Gelap */
        body.dark {
            background: #0f1b2c !important;
            background-image: none !important; /* Hilangkan gambar saat mode gelap */
            color: #ffffff !important;
        }

        /* Hilangkan Overlay Putih */
        body.dark::before { display: none; }

        /* Style Kartu Saat Dark Mode: JADI PUTIH (Sesuai request Kontak) */
        body.dark .location-card,
        body.dark .content-card,
        body.dark .bio-card,      /* Untuk Biodata */
        body.dark .contact-card,  /* Untuk Kontak */
        body.dark .modern-card    /* Untuk Sejarah */
        {
            background: #ffffff !important; /* Kartu jadi Putih */
            color: #000000 !important;      /* Teks jadi Hitam/Gelap */
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.5);
        }

        /* Paksa teks di dalam kartu jadi warna gelap/biru */
        body.dark h1, body.dark h2, body.dark h3, body.dark h4, body.dark h5,
        body.dark p, body.dark span, body.dark strong, body.dark small,
        body.dark li {
            color: #0d6efd !important; /* Warna Biru agar kontras di kartu putih */
        }

        /* Teks Khusus di Footer & Hero tetap Putih karena backgroundnya gelap */
        body.dark .hero .typing,
        body.dark footer small {
            color: #ffffff !important;
        }
        body.dark footer {
            background: #1e293b !important; /* Footer tetap gelap */
            color: white !important;
        }

        /* Navbar saat Dark Mode */
        body.dark .navbar { background: #111827 !important; }
        body.dark .navbar-brand { color: #ffffff !important; }
        body.dark .nav-link { color: #ffffff !important; }

        /* Tombol Toggle saat Dark Mode */
        body.dark .dark-toggle {
            background: #162033; color: yellow; border: 1px solid white;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">SMK TAMANSISWA 2 JAKARTA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="/"><i class="bi bi-house-fill text-primary"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/biodata"><i class="bi bi-person-badge-fill text-primary"></i> Biodata</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sejarah"><i class="bi bi-journal-richtext text-primary"></i> Sejarah</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact"><i class="bi bi-telephone-fill text-primary"></i> Kontak</a></li>
                </ul>
                <a href="/login" class="btn btn-light btn-sm px-3 fw-semibold">Login</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <img src="{{ asset('smk tamansiswa2 .png') }}" class="hero-logo" alt="Logo Sekolah" style="width: 270px; filter: drop-shadow(0 5px 12px rgba(0,0,0,0.8));">
        <div class="typing">Selamat Datang di Website Resmi SMK TAMANSISWA 2 JAKARTA</div>
    </section>

    <div class="container my-5 pb-4">
        <div class="location-card p-4 rounded shadow">
            <h3 class="fw-bold mb-3 text-primary">📍 Lokasi Sekolah</h3>
            <p class="mb-4" style="font-size: 1.1rem;">
                <strong>SMK TAMANSISWA 2 JAKARTA</strong><br>
                SMK Tamansiswa 2 Jakarta, Jl. Garuda No.44, RT.1/RW.5, Kemayoran,<br>
                Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10610
            </p>
            <div>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2597.0131415614937!2d106.84289727163316!3d-6.161672143986325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5b93e6e3f5b%3A0x7e99f8c57e5377d3!2sSMK%20Tamansiswa%202!5e0!3m2!1sid!2sid!4v1765771230970!5m2!1sid!2sid"
            width="1240"
            height="600"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

    <main class="container">
        <div class="content-card">
            {{ $slot }}
        </div>
    </main>

    <footer class="text-center py-4 mt-5">
        <small>© {{ date('Y') }} SMK TAMANSISWA 2 JAKARTA </small>
    </footer>

    <div class="dark-toggle" id="darkToggle">🌙</div>

    <script>
        const darkBtn = document.getElementById('darkToggle');

        // Cek Local Storage agar mode tersimpan
        if (localStorage.getItem('darkMode') === 'active') {
            document.body.classList.add('dark');
            darkBtn.textContent = "☀️";
        }

        // Fungsi Klik Tombol
        darkBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark');
            const isDark = document.body.classList.contains('dark');

            // Simpan status ke memori browser
            localStorage.setItem('darkMode', isDark ? 'active' : 'inactive');
            darkBtn.textContent = isDark ? "☀️" : "🌙";
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
