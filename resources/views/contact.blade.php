<x-layouts.homepage title="Kontak Sekolah">

    <style>
        /* --- STYLE KHUSUS HALAMAN INI --- */

        /* Style Kartu Kontak (Mode Terang) - Disamakan dengan Biodata */
        .contact-card {
            border-radius: 14px;
            padding: 25px;
            background: rgba(255, 255, 255, 0.9); /* Putih transparan */
            backdrop-filter: blur(6px);
            transition: all 0.3s ease;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.6);
        }

        .contact-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            background: #ffffff;
        }

        .contact-icon {
            font-size: 2.8rem;
            margin-bottom: 10px;
            color: #0d6efd;
        }

        /* Link Style */
        .contact-card a {
            text-decoration: none;
            color: inherit;
            font-weight: 600;
        }
        .contact-card a:hover {
            color: #0d6efd;
        }

        /* ================================================= */
        /* 🔥 DARK MODE (SESUAI BIODATA) 🔥                 */
        /* ================================================= */
        /* Background & Overlay sudah diatur di Layout Utama */

        /* Kartu jadi Gelap Transparan di Dark Mode */
        body.dark .contact-card {
            background: rgba(20, 29, 45, 0.9) !important;
            color: #e7f0ff !important;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        /* Icon & Link jadi Terang */
        body.dark .contact-icon { color: #60a5fa !important; }
        body.dark .contact-card a { color: #e7f0ff !important; }
        body.dark .contact-card h5 { color: #e7f0ff !important; }
        body.dark .contact-card p { color: #e7f0ff !important; }

    </style>

    <div class="container py-4">

        <h2 class="mb-5 text-center fw-bold" style="text-shadow: 2px 2px 4px rgba(255,255,255,0.5);">Kontak Sekolah</h2>

        <div class="row g-4 justify-content-center">

            {{-- Alamat --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm contact-card h-100">
                    <i class="bi bi-geo-alt-fill contact-icon"></i>
                    <h5 class="fw-bold">Alamat</h5>
                    <p class="mb-0">Jl. Garuda No.44 Kemayoran, Jakarta Pusat</p>
                </div>
            </div>

            {{-- Telepon --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm contact-card h-100">
                    <i class="bi bi-telephone-fill contact-icon"></i>
                    <h5 class="fw-bold">Telepon</h5>
                    <p class="mb-0">021-4208347</p>
                </div>
            </div>

            {{-- Email --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm contact-card h-100">
                    <i class="bi bi-envelope-fill contact-icon"></i>
                    <h5 class="fw-bold">Email</h5>
                    <p class="mb-0">smktamansiswa2jkt@gmail.com</p>
                </div>
            </div>

            {{-- Website --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm contact-card h-100">
                    <i class="bi bi-globe2 contact-icon"></i>
                    <h5 class="fw-bold">Website</h5>
                    <a href="https://smktamansiswa2jakarta.sch.id/" target="_blank">
                        smktamansiswa2jakarta.sch.id
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-layouts.homepage>
