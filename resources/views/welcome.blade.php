<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Media Content — Sistem Manajemen Konten</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --orange: #ea580c;
            --dark-orange: #9a3412;
            --ink: #1e293b;
            --muted: #64748b;
            --cream: #fffaf5;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--ink);
            font-family: Arial, Helvetica, sans-serif;
        }

        .navbar-landing {
            background: rgba(255, 250, 245, .96);
            border-bottom: 1px solid #ffedd5;
        }

        .brand-mark {
            display: inline-flex;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(135deg, #f97316, #c2410c);
            font-size: 20px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 19px;
            letter-spacing: -.5px;
            font-weight: 800;
            color: #7c2d12;
        }

        .navbar-landing .nav-link {
            color: #475569;
            font-size: 14px;
            font-weight: 600;
        }

        .navbar-landing .nav-link:hover {
            color: var(--orange);
        }

        .btn-main {
            background: var(--orange);
            color: #fff;
            border: 1px solid var(--orange);
            border-radius: 10px;
            padding: 11px 22px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-main:hover {
            background: #c2410c;
            border-color: #c2410c;
            color: white;
        }

        .btn-soft {
            color: var(--dark-orange);
            background: white;
            border: 1px solid #fdba74;
            border-radius: 10px;
            padding: 11px 22px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-soft:hover {
            background: #fff7ed;
            color: #7c2d12;
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 96px 0 94px;
            background: radial-gradient(circle at 80% 30%, #ffedd5 0%, transparent 42%), linear-gradient(135deg, #fffaf5 40%, #fff2e5 100%);
        }

        .eyebrow {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #fed7aa;
            background: white;
            border-radius: 999px;
            color: #9a3412;
            font-size: 12px;
            font-weight: 700;
        }

        .hero h1 {
            font-size: clamp(34px, 4.8vw, 62px);
            font-weight: 800;
            letter-spacing: -1.9px;
            line-height: 1.15;
            margin: 24px 0 18px;
        }

        .hero h1 span {
            color: var(--orange);
        }

        .hero p {
            max-width: 570px;
            font-size: 17px;
            color: var(--muted);
            line-height: 1.75;
        }

        .hero-preview {
            background: white;
            border: 1px solid #ffedd5;
            box-shadow: 0 18px 55px rgba(154, 52, 18, .1);
            border-radius: 22px;
            padding: 24px;
            transform: rotate(-1deg);
        }

        .preview-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .preview-pill {
            padding: 6px 10px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 999px;
            background: #fff7ed;
            color: #c2410c;
        }

        .preview-stat {
            padding: 17px;
            border: 1px solid #ffedd5;
            border-radius: 13px;
            background: #fffdfb;
        }

        .preview-stat small {
            color: #64748b;
            font-size: 11px;
        }

        .preview-stat strong {
            display: block;
            color: var(--orange);
            font-size: 27px;
            margin-top: 8px;
        }

        .preview-row {
            padding: 12px 13px;
            background: #fffaf5;
            border-radius: 10px;
            margin-top: 9px;
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
        }

        .preview-row span:last-child {
            white-space: nowrap;
        }

        .section-pad {
            padding: 86px 0;
        }

        .section-label {
            color: var(--orange);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .section-heading {
            font-size: clamp(26px, 3.2vw, 38px);
            font-weight: 800;
            letter-spacing: -.7px;
            margin: 12px 0;
        }

        .section-desc {
            color: var(--muted);
            line-height: 1.75;
        }

        .feature-card {
            height: 100%;
            border: 1px solid #ffedd5;
            border-radius: 17px;
            background: #fff;
            padding: 27px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .025);
        }

        .feature-symbol {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: #fff1e6;
            color: #c2410c;
            border-radius: 12px;
            width: 44px;
            height: 44px;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .feature-card h3 {
            font-size: 17px;
            font-weight: 800;
        }

        .feature-card p {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 0;
        }

        .cta-banner {
            border-radius: 22px;
            padding: 44px;
            background: linear-gradient(110deg, #c2410c, #9a3412);
            color: white;
        }

        .cta-banner p {
            color: #ffedd5;
            margin: 0;
        }

        footer {
            padding: 25px 0;
            border-top: 1px solid #ffedd5;
            color: #64748b;
            font-size: 13px;
        }

        #loginModal .modal-content {
            border: 0;
            border-radius: 19px;
            overflow: hidden;
        }

        #loginModal .modal-header {
            background: #fff7ed;
            border-bottom: 1px solid #ffedd5;
            padding: 22px 25px;
        }

        #loginModal .modal-body {
            padding: 25px;
        }

        #loginModal .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
        }

        #loginModal .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        #loginModal .form-control:focus {
            border-color: #fb923c;
            box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .12);
        }

        @media (max-width: 991px) {
            .hero {
                padding: 62px 0;
            }

            .hero-preview {
                margin-top: 38px;
                transform: none;
            }
        }

        @media (max-width: 575px) {
            .section-pad {
                padding: 62px 0;
            }

            .cta-banner {
                padding: 30px 24px;
            }

            .hero h1 {
                letter-spacing: -1px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-landing sticky-top">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <span class="brand-mark">M</span><span class="brand-name">Media Content</span>
            </a>
            <div class="d-flex align-items-center gap-2 order-lg-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-main btn-sm px-3 py-2">Buka Dashboard</a>
                @else
                    <button type="button" class="btn btn-main btn-sm px-3 py-2" data-bs-toggle="modal"
                        data-bs-target="#loginModal">Login</button>
                @endauth
            </div>
            <button class="navbar-toggler ms-auto me-2 order-lg-2" type="button" data-bs-toggle="collapse"
                data-bs-target="#landingMenu" aria-controls="landingMenu" aria-expanded="false"
                aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse order-lg-2" id="landingMenu">
                <div class="navbar-nav mx-lg-auto gap-lg-3 mt-3 mt-lg-0">
                    <a class="nav-link" href="#fitur">Fitur</a>
                    <a class="nav-link" href="#tentang">Tentang Sistem</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero" id="beranda">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <span class="eyebrow">Sistem Manajemen Konten Digital</span>
                        <h1>Kelola Konten Lebih <span>Rapi, Mudah,</span> dan Terpantau.</h1>
                        <p>Catat ide, atur platform dan kategori, pantau progres publikasi, serta kelola aktivitas
                            konten dalam satu dashboard.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn btn-main">Masuk Dashboard</a>
                            @else
                                <button type="button" class="btn btn-main" data-bs-toggle="modal"
                                    data-bs-target="#loginModal">Mulai Kelola Konten</button>
                            @endauth
                            <a href="#fitur" class="btn btn-soft">Lihat Fitur</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-preview" aria-label="Ilustrasi ringkasan dashboard">
                            <div class="preview-top"><strong>Ringkasan Aktivitas</strong><span
                                    class="preview-pill">Dashboard</span></div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="preview-stat"><small>Konten</small><strong>24</strong></div>
                                </div>
                                <div class="col-6">
                                    <div class="preview-stat"><small>Dipublikasi</small><strong>16</strong></div>
                                </div>
                            </div>
                            <p class="fw-bold mt-4 mb-2" style="font-size: 13px;">Aktivitas Konten</p>
                            <div class="preview-row"><span>Ide konten edukasi</span><span
                                    class="badge text-bg-secondary">Direncanakan</span></div>
                            <div class="preview-row"><span>Konten promosi</span><span
                                    class="badge text-bg-warning">Proses</span></div>
                            <div class="preview-row"><span>Tips media sosial</span><span
                                    class="badge text-bg-success">Dipublikasi</span></div>
                            <p class="text-muted mt-3 mb-0" style="font-size: 11px;">* Ilustrasi tampilan, bukan data
                                aktual pengguna.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-pad" id="fitur">
            <div class="container">
                <div class="text-center mb-5"><span class="section-label">Fitur Sistem</span>
                    <h2 class="section-heading">Satu Tempat untuk Mengelola Konten</h2>
                    <p class="section-desc">Semua kebutuhan dasar pencatatan dan pemantauan konten dibuat lebih
                        sederhana.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-card">
                            <div class="feature-symbol">01</div>
                            <h3>Transaksi Konten</h3>
                            <p>Tambah dan edit ide konten, simpan deskripsi, serta atur tanggal publikasi.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-card">
                            <div class="feature-symbol">02</div>
                            <h3>Data Platform</h3>
                            <p>Kelola daftar platform media sosial yang digunakan oleh tim.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-card">
                            <div class="feature-symbol">03</div>
                            <h3>Data Kategori</h3>
                            <p>Kelompokkan konten berdasarkan tema agar lebih mudah ditemukan.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="feature-card">
                            <div class="feature-symbol">04</div>
                            <h3>Pemantauan Status</h3>
                            <p>Lihat progres konten dari direncanakan, proses, hingga dipublikasi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="pb-5" id="tentang">
            <div class="container">
                <div class="cta-banner d-lg-flex align-items-center justify-content-between gap-4">
                    <div>
                        <h2 class="fw-bold mb-2">Siap mengelola konten lebih teratur?</h2>
                        <p>Masuk menggunakan akun yang diberikan administrator.</p>
                    </div>
                    <div class="mt-4 mt-lg-0">
                        @auth <a href="{{ route('dashboard') }}" class="btn btn-light fw-bold px-4 py-3">Buka
                                Dashboard</a>
                        @else
                            <button type="button" class="btn btn-light fw-bold px-4 py-3" data-bs-toggle="modal"
                            data-bs-target="#loginModal">Login Sekarang</button> @endauth
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <div class="container d-flex flex-wrap justify-content-between gap-2"><span>© {{ date('Y') }} Media
                Content</span><span>Sistem Manajemen Konten</span></div>
    </footer>

    @guest
        <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg">
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title fw-bold" id="loginModalTitle">Login Media Content</h5>
                            <p class="text-muted small mb-0">Masuk dengan akun yang sudah terdaftar.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                        @endif
                        @if (session('status'))
                            <div class="alert alert-info">{{ session('status') }}</div>
                        @endif
                        <form method="POST" action="{{ url('/login') }}">
                            @csrf
                            <div class="mb-3"><label for="loginEmail" class="form-label">Email</label><input
                                    id="loginEmail" name="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                    autocomplete="username" placeholder="nama@contoh.com" required autofocus></div>
                            <div class="mb-3"><label for="loginPassword" class="form-label">Password</label><input
                                    id="loginPassword" name="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    autocomplete="current-password" placeholder="Masukkan password" required></div>
                            <div class="form-check mb-4"><input class="form-check-input" type="checkbox" value="1"
                                    id="remember" name="remember"><label class="form-check-label small"
                                    for="remember">Ingat saya</label></div>
                            <button type="submit" class="btn btn-main w-100">Masuk ke Dashboard</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endguest

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @guest
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const params = new URLSearchParams(window.location.search);
                const openFromRedirect = params.get('login') === '1';
                const hasLoginErrors = @json($errors->any());

                if (!openFromRedirect && !hasLoginErrors) {
                    return;
                }

                const modalElement = document.getElementById('loginModal');
                if (!modalElement || !window.bootstrap || !window.bootstrap.Modal) {
                    console.error('Modal Login atau Bootstrap JavaScript tidak ditemukan.');
                    return;
                }

                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            });
        </script>
    @endguest
</body>

</html>
