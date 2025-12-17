<x-layouts.homepage title="Sejarah Sekolah">

    <style>
        /* --- BACKGROUND SETTINGS --- */
        body {
            background: url('{{ asset('school1.png') }}') center/cover no-repeat fixed !important;
            background-attachment: fixed;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.3) !important;
            z-index: -1;
        }

        /* PERBAIKAN 3: JEDA JUDUL */
        .section-title {
            font-size: 2.2rem;
            font-weight: 800;
            text-align: center;

            /* Jarak Judul diperbesar (sebelumnya 40px) */
            margin-bottom: 70px;

            color: #2c3e50;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8);
            transition: .3s;
        }

        /* KARTU MODERN */
        .modern-card {
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.95);
            padding: 32px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: all .35s ease;
            backdrop-filter: blur(5px);
        }

        .modern-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 16px 35px rgba(0, 0, 0, 0.15);
        }

        .gradient-header {
            background: linear-gradient(135deg, #2b66ff, #40a9ff);
            padding: 12px 20px;
            color: white;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 700;
            text-align: center;
            font-size: 1.25rem;
            letter-spacing: 0.5px;
            transition: .3s;
        }

        .history-text,
        .visi-misi-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #444;
            text-align: justify;
            transition: .3s;
        }

        .misi-list li {
            font-size: 1.05rem;
            margin-bottom: 10px;
            color: #333;
            transition: .3s;
        }

        /* DARK MODE */
        body.dark {
            background: #0f1b2c !important;
        }
        body.dark::before {
            background: none !important;
        }
        body.dark .section-title {
            color: #e7f0ff !important;
            text-shadow: none;
        }
        body.dark .modern-card {
            background: rgba(20, 29, 45, 0.9) !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.45) !important;
        }
        body.dark .history-text,
        body.dark .visi-misi-text,
        body.dark .misi-list li {
            color: #dce7ff !important;
        }
        body.dark .gradient-header {
            background: linear-gradient(135deg, #0e47c0, #1f6bff) !important;
            color: #ffffff !important;
            box-shadow: 0 5px 12px rgba(0,0,0,0.4);
        }
    </style>


    <div class="container py-5">

        {{-- Judul Besar --}}
        <h1 class="section-title">Profil & Sejarah Sekolah</h1>

        {{-- CARD SEJARAH --}}
        <div class="row justify-content-center mb-4">
            <div class="col-lg-10">
                <div class="modern-card">
                    <div class="gradient-header">Sejarah SMK TAMANSISWA 2 JAKARTA</div>
                    <p class="history-text">
                        SMK Tamansiswa 2 Jakarta – yang dalam bahasa Tamansiswa nya disebut Taman Karya Madya Teknik (TKMT) –
                        merupakan Sekolah Teknologi Swasta di wilayah Kemayoran, Jakarta Pusat, yang didirikan tahun 1976 dengan Kepala
                        Sekolah pertamanya Ki Moh. Said Reksohadiprojo sekaligus merangkap Ketua Majelis Cabang Perguruan Tamansiswa Jakarta saat itu.
                    </p>
                </div>
            </div>
        </div>

        {{-- VISI & MISI --}}
        <div class="row justify-content-center g-4">
            {{-- VISI --}}
            <div class="col-lg-5">
                <div class="modern-card h-100">
                    <div class="gradient-header">Visi Sekolah</div>
                    <p class="visi-misi-text text-center fst-italic">
                        “Terwujudnya masyarakat tertib damai, salam dan bahagia"
                    </p>
                </div>
            </div>

            {{-- MISI --}}
            <div class="col-lg-5">
                <div class="modern-card h-100">
                    <div class="gradient-header">Misi Sekolah</div>
                    <ul class="misi-list">
                        <li>Menyelenggarakan pendidikan dalam arti luas secara formal, informal dan non formal</li>
                        <li>Mengembangkan Kebudayaan Nasional Indonesia</li>
                        <li>Menyebarkan ajaran hidup Tamansiswa (Zending Arbeid)</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</x-layouts.homepage>
