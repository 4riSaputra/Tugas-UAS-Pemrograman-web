<x-layouts.homepage title="Beranda Sekolah">

    <style>
        /* ANIMASI */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.7); }
            to   { opacity: 1; transform: scale(1); }
        }

        .title-animated {
            animation: fadeIn 1.2s ease-out forwards;
        }

        .info-card {
            border-radius: 18px;
            transition: 0.3s;
            animation: slideUp 1.3s ease-out;
            background: white;
            color: #222;
        }

        .info-card:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
        }

        .info-icon {
            font-size: 55px;
            animation: zoomIn 1.3s ease-out;
        }

        /* DARK MODE SUPPORT */
        body.dark-mode {
            background: #0d1b2a !important;
        }

        body.dark-mode .info-card {
            background: #1b263b !important;
            color: #e0e6f5 !important;
            box-shadow: 0 10px 25px rgba(255, 255, 255, 0.1);
        }

        body.dark-mode .info-card:hover {
            box-shadow: 0 15px 35px rgba(255, 255, 255, 0.18);
        }

        body.dark-mode h2,
        body.dark-mode h3,
        body.dark-mode p {
            color: #e0e6f5 !important;
        }

        /* TOGGLE BUTTON */
        .mode-toggle {
            position: fixed;
            right: 25px;
            bottom: 25px;
            background: white;
            border-radius: 50%;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
            transition: 0.3s;
            z-index: 999;
        }

        .mode-toggle:hover {
            transform: scale(1.1);
        }

        body.dark-mode .mode-toggle {
            background: #1b263b;
            color: white;
            box-shadow: 0 6px 20px rgba(255, 255, 255, 0.2);
        }
    </style>

    <div class="container my-5">

        <h2 class="text-center mb-4 text-white title-animated">
            Informasi Sekolah
        </h2>

        <div class="row text-center">

            <!-- BIODATA -->
            <div class="col-md-4 mb-3">
                <div class="card shadow info-card p-3">
                    <div class="info-icon mb-2">📘</div>
                    <h3>Biodata</h3>
                    <p>Informasi lengkap mengenai profil sekolah.</p>
                    <a href="/biodata" class="btn btn-primary">Buka</a>
                </div>
            </div>

            <!-- SEJARAH -->
            <div class="col-md-4 mb-3">
                <div class="card shadow info-card p-3">
                    <div class="info-icon mb-2">🏫</div>
                    <h3>Sejarah</h3>
                    <p>Sejarah berdirinya sekolah dari awal hingga kini.</p>
                    <a href="/sejarah" class="btn btn-primary">Buka</a>
                </div>
            </div>

            <!-- KONTAK -->
            <div class="col-md-4 mb-3">
                <div class="card shadow info-card p-3">
                    <div class="info-icon mb-2">📞</div>
                    <h3>Kontak</h3>
                    <p>Alamat & nomor telepon sekolah.</p>
                    <a href="/contact" class="btn btn-primary">Buka</a>
                </div>
            </div>

        </div>
    </div>

    <!-- DARK MODE BUTTON -->
    <div class="mode-toggle" id="modeToggle">🌙</div>

    <script>
        const toggleBtn = document.getElementById('modeToggle');

        toggleBtn.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');

            toggleBtn.textContent = 
                document.body.classList.contains('dark-mode') ? "☀️" : "🌙";
        });
    </script>

</x-layouts.homepage>
