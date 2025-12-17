<x-layouts.homepage title="Biodata Sekolah">

    <style>
        /* --- PERBAIKAN BACKGROUND --- */
        body {
            /* SEKARANG MENGGUNAKAN  */
            background: url('{{ asset('school1.png') }}') center/cover no-repeat fixed !important;
            background-attachment: fixed;
        }

        /* Menetralkan lapisan warna di depan background agar tidak kuning */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.2) !important; /* Putih transparan tipis */
            z-index: -1;
        }

        /* Efek hover card */
        .bio-card {
            transition: all 0.3s ease;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.9); /* Sedikit lebih tebal agar tulisan jelas */
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.6);
        }

        .bio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            background: #ffffff; /* Jadi putih penuh saat disentuh */
        }

        /* CSS Judul */
        h2.page-title {
            color: #2c3e50;
            text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8);
        }

        /* DARK MODE SETTINGS */
        body.dark {
            background: #0f1b2c !important;
        }
        body.dark::before {
            background: none !important;
        }
        body.dark .bio-card {
            background: rgba(20, 29, 45, 0.9) !important;
            color: #e7f0ff !important;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
        body.dark h2.page-title {
            color: #e7f0ff !important;
            text-shadow: none;
        }
    </style>

    <div class="container py-4">
        {{-- Judul Halaman --}}
        <h2 class="text-center mb-5 fw-bold page-title">Biodata Sekolah</h2>

        <div class="row g-4">

            {{-- Nama Sekolah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm bio-card p-4 h-100">
                    <h5 class="fw-bold text-primary"><i class="bi bi-building"></i> Nama Sekolah</h5>
                    <p class="mb-0 mt-2 fs-5">SMK TAMAN SISWA 2</p>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm bio-card p-4 h-100">
                    <h5 class="fw-bold text-danger"><i class="bi bi-geo-alt-fill"></i> Alamat</h5>
                    <p class="mb-0 mt-2">Jl. Garuda No.44 Kemayoran, Jakarta Pusat</p>
                </div>
            </div>

            {{-- Akreditasi --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm bio-card p-4 h-100">
                    <h5 class="fw-bold text-warning"><i class="bi bi-star-fill"></i> Akreditasi</h5>
                    <p class="mb-0 mt-2 fs-4 fw-bold">A (Unggul)</p>
                </div>
            </div>

            {{-- Kepala Sekolah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm bio-card p-4 h-100">
                    <h5 class="fw-bold text-success"><i class="bi bi-person-badge-fill"></i> Kepala Sekolah</h5>
                    <p class="mb-0 mt-2 fw-semibold">Ki Rohmat Tulloh</p>
                </div>
            </div>

            {{-- Jurusan Perminatan --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm bio-card p-4 h-100">
                    <h5 class="fw-bold text-info"><i class="bi bi-laptop"></i> Jurusan / Program</h5>
                    <p class="mb-0 mt-2">
                        Teknik Instalasi Tenaga Listrik, Teknik Pemesinan, Teknik Kendaraan Ringan, Teknik Komputer dan Jaringan, Rekayasa Perangkat Lunak, Teknik dan Bisnis Sepeda Motor
                    </p>
                </div>
            </div>

            {{-- Jumlah Kelas --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm bio-card p-4 h-100">
                    <h5 class="fw-bold text-secondary"><i class="bi bi-grid-3x3-gap-fill"></i> Jumlah Rombel</h5>
                    <p class="mb-0 mt-2 fs-4">42 Kelas</p>
                </div>
            </div>

        </div>

    </div>

</x-layouts.homepage>
