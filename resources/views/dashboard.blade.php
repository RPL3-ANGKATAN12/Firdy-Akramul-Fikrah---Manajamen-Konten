    @extends('layouts.app')

    @section('title', 'Dashboard - Manajemen Konten')
    @section('page-title', 'Ringkasan Aktivitas Konten')

    @push('styles')
        <style>
            /* Menjaga konten tidak meluas ke belakang sidebar. */
            *,
            *::before,
            *::after {
                box-sizing: border-box;
            }

            html,
            body {
                max-width: 100%;
                overflow-x: clip;
            }

            body>main.main {
                margin-left: 250px !important;
                width: calc(100% - 250px) !important;
                max-width: calc(100% - 250px) !important;
                min-width: 0 !important;
                padding: 35px;
            }

            body>aside.sidebar {
                width: 250px;
                z-index: 100;
            }

            .dashboard-page {
                width: 100%;
                max-width: 100%;
                min-width: 0;
            }

            .dashboard-page .row>* {
                min-width: 0;
            }

            .dashboard-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 16px;
                margin-bottom: 26px;
            }

            .dashboard-title {
                font-size: 27px;
                font-weight: 700;
                color: #1e293b;
                margin-bottom: 4px;
            }

            .dashboard-subtitle {
                font-size: 14px;
                color: #64748b;
                margin: 0;
            }

            .stat-card,
            .dashboard-panel,
            .latest-content-card {
                background: #fff;
                border: 1px solid #ffedd5;
                border-radius: 15px;
                box-shadow: 0 4px 18px rgba(0, 0, 0, .035);
            }

            .stat-card,
            .dashboard-panel {
                height: 100%;
            }

            .stat-label {
                font-size: 14px;
                color: #64748b;
                margin-bottom: 20px;
            }

            .stat-number {
                color: #ea580c;
                font-size: 34px;
                font-weight: 700;
                line-height: 1;
            }

            .dashboard-panel-number {
                font-size: 28px;
                color: #c2410c;
                font-weight: 700;
            }

            .dashboard-link {
                color: #c2410c;
                font-size: 14px;
                font-weight: 600;
                text-decoration: none;
            }

            .dashboard-link:hover {
                text-decoration: underline;
                color: #9a3412;
            }

            .latest-content-card {
                width: 100%;
                min-width: 0;
                overflow: hidden;
            }

            .latest-heading {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
            }

            .latest-heading h5 {
                margin: 0;
                font-weight: 700;
            }

            .latest-heading p {
                margin: 5px 0 0;
                color: #64748b;
                font-size: 13px;
            }

            /* CSS Grid tidak memakai margin negatif seperti Bootstrap .row */
            .mini-content-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 14px;
                width: 100%;
                min-width: 0;
                margin-top: 21px;
            }

            .mini-content-card {
                width: 100%;
                min-width: 0;
                min-height: 170px;
                background: #fff;
                border: 1px solid #ffedd5;
                border-radius: 13px;
                text-align: left;
                padding: 17px;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 9px;
                cursor: pointer;
                transition: border-color .2s, box-shadow .2s, transform .2s;
            }

            .mini-content-card:hover {
                border-color: #fb923c;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(194, 65, 12, .08);
            }

            .mini-content-card:focus-visible {
                outline: 3px solid #fdba74;
                outline-offset: 2px;
            }

            .mini-platform {
                display: inline-block;
                background: #fff7ed;
                color: #c2410c;
                border-radius: 7px;
                padding: 5px 9px;
                font-size: 11px;
                font-weight: 600;
                max-width: 100%;
                overflow-wrap: anywhere;
            }

            .mini-content-title {
                font-size: 16px;
                color: #1e293b;
                font-weight: 700;
                margin: 0;
                overflow-wrap: anywhere;
            }

            .mini-content-info {
                color: #64748b;
                font-size: 12px;
                overflow-wrap: anywhere;
            }

            .mini-content-card .badge {
                margin-top: auto;
            }

            .detail-label {
                color: #64748b;
                font-size: 13px;
                margin-bottom: 4px;
            }

            .detail-value {
                color: #334155;
                font-size: 14px;
                font-weight: 600;
                overflow-wrap: anywhere;
            }

            .detail-description {
                background: #fffaf5;
                border-radius: 10px;
                padding: 15px;
                font-size: 14px;
                white-space:
                    pre-line;
                overflow-wrap: anywhere;
            }

            .empty-mini {
                grid-column: 1 / -1;
                text-align: center;
                padding: 30px 10px;
                color: #64748b;
            }

            /* Pastikan semua modal tidak ikut alur halaman meski theme.css menimpa Bootstrap. */
            #tambahKontenModal,
            .dashboard-detail-modal,
            .dashboard-edit-modal {
                position: fixed !important;
                inset: 0 !important;
                z-index: 1055 !important;
                width: 100% !important;
                height: 100% !important;
                overflow-x: hidden;
                overflow-y: auto;
                outline: 0;
            }

            #tambahKontenModal:not(.show),
            .dashboard-detail-modal:not(.show),
            .dashboard-edit-modal:not(.show) {
                display: none !important;
            }

            #tambahKontenModal.show,
            .dashboard-detail-modal.show,
            .dashboard-edit-modal.show {
                display: block !important;
            }

            #tambahKontenModal .modal-dialog,
            .dashboard-detail-modal .modal-dialog,
            .dashboard-edit-modal .modal-dialog {
                position: relative;
                width: auto;
                max-width: 800px;
                margin: 1.75rem auto;
                pointer-events: none;
            }

            #tambahKontenModal .modal-content,
            .dashboard-detail-modal .modal-content,
            .dashboard-edit-modal .modal-content {
                position: relative;
                display: flex;
                flex-direction: column;
                width: 100%;
                pointer-events: auto;
                background: #fff;
            }

            @media (max-width: 850px) {

                #tambahKontenModal .modal-dialog,
                .dashboard-detail-modal .modal-dialog,
                .dashboard-edit-modal .modal-dialog {
                    margin: 1rem;
                }
            }

            .create-content-modal .modal-content,
            .dashboard-edit-modal .modal-content {
                border: 0;
                border-radius: 16px;
                overflow: hidden;
            }

            .create-content-modal .modal-header,
            .dashboard-edit-modal .modal-header {
                background: #fff7ed;
                border-bottom: 1px solid #ffedd5;
            }

            .create-content-modal .form-label,
            .dashboard-edit-modal .form-label {
                font-size: 13px;
                font-weight: 600;
                color: #334155;
            }

            .create-content-modal .form-control:focus,
            .create-content-modal .form-select:focus,
            .dashboard-edit-modal .form-control:focus,
            .dashboard-edit-modal .form-select:focus {
                border-color: #fb923c;
                box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .13);
            }

            .create-content-modal .modal-body,
            .dashboard-edit-modal .modal-body {
                max-height: min(68vh, 620px);
                overflow-y: auto;
            }

            .create-content-modal .hint,
            .dashboard-edit-modal .hint {
                color: #94a3b8;
                font-size: 12px;
            }


            @media (max-width: 1350px) {
                .mini-content-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 991px) {
                .mini-content-grid {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 768px) {
                body>aside.sidebar {
                    width: 100%;
                }

                body>main.main {
                    margin-left: 0 !important;
                    width: 100% !important;
                    max-width: 100% !important;
                    padding: 18px;
                }

                .dashboard-title {
                    font-size: 23px;
                }

                .mini-content-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    @endpush

    @section('content')
        <div class="dashboard-page">
            <div class="dashboard-header">
                <div>
                    <h2 class="dashboard-title">Dashboard</h2>
                    <p class="dashboard-subtitle">Selamat datang, {{ auth()->user()->name }}!</p>
                </div>
                <button type="button" class="btn btn-primary px-4 py-2" data-bs-toggle="modal"
                    data-bs-target="#tambahKontenModal">
                    + Tambah Konten
                </button>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card p-4">
                        <p class="stat-label">Total Konten</p>
                        <div class="stat-number">{{ $totalKonten }}</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card p-4">
                        <p class="stat-label">Direncanakan</p>
                        <div class="stat-number">{{ $direncanakan }}</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card p-4">
                        <p class="stat-label">Dalam Proses</p>
                        <div class="stat-number">{{ $dalamProses }}</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card p-4">
                        <p class="stat-label">Dipublikasi</p>
                        <div class="stat-number">{{ $dipublikasi }}</div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <div class="dashboard-panel p-4">
                        <h6 class="text-muted mb-3">Total Platform</h6>
                        <div class="dashboard-panel-number mb-2">{{ $totalPlatform }}</div>
                        <a href="{{ route('platforms.index') }}" class="dashboard-link">Kelola Platform</a>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="dashboard-panel p-4">
                        <h6 class="text-muted mb-3">Total Kategori</h6>
                        <div class="dashboard-panel-number mb-2">{{ $totalKategori }}</div>
                        <a href="{{ route('categories.index') }}" class="dashboard-link">Kelola Kategori</a>
                    </div>
                </div>
            </div>

            <section class="latest-content-card p-4">
                <div class="latest-heading">
                    <div>
                        <h5>Transaksi Konten Terbaru</h5>
                        <p>Klik kartu untuk melihat informasi lengkap.</p>
                    </div>
                    <a href="{{ route('contents.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
                </div>

                <div class="mini-content-grid">
                    @forelse($kontenTerbaru as $konten)
                        <button type="button" class="mini-content-card" data-bs-toggle="modal"
                            data-bs-target="#detailKonten{{ $konten->id }}"
                            aria-label="Lihat detail {{ $konten->title }}">
                            <span class="mini-platform">{{ $konten->platform?->name ?? '-' }}</span>
                            <h6 class="mini-content-title">{{ $konten->title }}</h6>
                            <span class="mini-content-info">{{ $konten->publish_date }}</span>
                            <span class="mini-content-info">Oleh: {{ $konten->user?->name ?? '-' }}</span>
                            @if ($konten->status === 'Dipublikasi')
                                <span class="badge bg-success">Dipublikasi</span>
                            @elseif($konten->status === 'Proses')
                                <span class="badge bg-warning text-dark">Proses</span>
                            @else
                                <span class="badge bg-secondary">Direncanakan</span>
                            @endif
                        </button>
                    @empty
                        <div class="empty-mini">Belum ada transaksi konten.</div>
                    @endforelse
                </div>
            </section>
        </div>



        @foreach ($kontenTerbaru as $konten)
            <div class="modal fade dashboard-detail-modal" id="detailKonten{{ $konten->id }}" tabindex="-1"
                aria-labelledby="judulDetail{{ $konten->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                    <div class="modal-content border-0 rounded-4">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="judulDetail{{ $konten->id }}">Detail Konten</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body p-4">
                            <h4 class="fw-bold mb-3">{{ $konten->title }}</h4>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="detail-label">Platform</div>
                                    <div class="detail-value">{{ $konten->platform?->name ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-label">Kategori</div>
                                    <div class="detail-value">{{ $konten->category?->name ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-label">Tanggal Publikasi</div>
                                    <div class="detail-value">{{ $konten->publish_date }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-label">Ditambahkan Oleh</div>
                                    <div class="detail-value">{{ $konten->user?->name ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-label">Status</div>
                                    @if ($konten->status === 'Dipublikasi')
                                        <span class="badge bg-success">Dipublikasi</span>
                                    @elseif($konten->status === 'Proses')
                                        <span class="badge bg-warning text-dark">Proses</span>
                                    @else
                                        <span class="badge bg-secondary">Direncanakan</span>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="detail-label">Deskripsi</div>
                            <div class="detail-description mb-3">{{ $konten->description ?: 'Tidak ada deskripsi.' }}</div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="detail-label">Link Referensi</div>
                                    @if ($konten->reference_link && in_array(parse_url($konten->reference_link, PHP_URL_SCHEME), ['http', 'https'], true))
                                        <a class="btn btn-outline-primary btn-sm" href="{{ $konten->reference_link }}"
                                            target="_blank" rel="noopener noreferrer">Buka Referensi</a>
                                    @else
                                        <div class="detail-value">-</div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="detail-label">Link Script</div>
                                    @if ($konten->script_link && in_array(parse_url($konten->script_link, PHP_URL_SCHEME), ['http', 'https'], true))
                                        <a class="btn btn-outline-primary btn-sm" href="{{ $konten->script_link }}"
                                            target="_blank" rel="noopener noreferrer">Buka Script</a>
                                    @else
                                        <div class="detail-value">-</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">Tutup</button>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#editKonten{{ $konten->id }}">
                                Edit Konten
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT KONTEN: FIELD OTOMATIS TERISI DARI DATABASE -->
            <div class="modal fade dashboard-edit-modal" id="editKonten{{ $konten->id }}" tabindex="-1"
                aria-labelledby="editKontenTitle{{ $konten->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                    <div class="modal-content border-0 rounded-4">
                        <div class="modal-header px-4 py-3">
                            <div>
                                <h5 class="modal-title fw-bold" id="editKontenTitle{{ $konten->id }}">Edit Konten</h5>
                                <p class="text-muted small mb-0">Perbarui informasi konten yang dipilih.</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>
                        <form action="{{ route('contents.update', $konten) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="redirect_to" value="dashboard">
                            <input type="hidden" name="_modal_form" value="edit_konten_{{ $konten->id }}">
                            <div class="modal-body px-4 py-3">
                                @if ($errors->any() && old('_modal_form') === 'edit_konten_' . $konten->id)
                                    <div class="alert alert-danger" role="alert">
                                        <strong>Periksa kembali data konten:</strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label" for="editTitle{{ $konten->id }}">Judul Konten <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" id="editTitle{{ $konten->id }}" type="text"
                                            name="title"
                                            value="{{ old('_modal_form') === 'edit_konten_' . $konten->id ? old('title', $konten->title) : $konten->title }}"
                                            maxlength="255" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="editDescription{{ $konten->id }}">Deskripsi
                                            Konten <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="editDescription{{ $konten->id }}" name="description" rows="3" required>{{ old('_modal_form') === 'edit_konten_' . $konten->id ? old('description', $konten->description) : $konten->description }}</textarea>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="editPlatform{{ $konten->id }}">Platform <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" id="editPlatform{{ $konten->id }}"
                                            name="platform_id" required>
                                            <option value="">Pilih platform</option>
                                            @foreach ($platformOptions as $platform)
                                                <option value="{{ $platform->id }}" @selected((string) (old('_modal_form') === 'edit_konten_' . $konten->id ? old('platform_id', $konten->platform_id) : $konten->platform_id) === (string) $platform->id)>
                                                    {{ $platform->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="editCategory{{ $konten->id }}">Kategori <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" id="editCategory{{ $konten->id }}"
                                            name="category_id" required>
                                            <option value="">Pilih kategori</option>
                                            @foreach ($categoryOptions as $category)
                                                <option value="{{ $category->id }}" @selected((string) (old('_modal_form') === 'edit_konten_' . $konten->id ? old('category_id', $konten->category_id) : $konten->category_id) === (string) $category->id)>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="editPublishDate{{ $konten->id }}">Tanggal
                                            Publikasi <span class="text-danger">*</span></label>
                                        <input class="form-control" id="editPublishDate{{ $konten->id }}"
                                            type="date" name="publish_date"
                                            value="{{ old('_modal_form') === 'edit_konten_' . $konten->id ? old('publish_date', substr((string) $konten->publish_date, 0, 10)) : substr((string) $konten->publish_date, 0, 10) }}"
                                            required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="editStatus{{ $konten->id }}">Status <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" id="editStatus{{ $konten->id }}" name="status"
                                            required>
                                            @foreach (['Direncanakan', 'Proses', 'Dipublikasi'] as $status)
                                                <option value="{{ $status }}" @selected((old('_modal_form') === 'edit_konten_' . $konten->id ? old('status', $konten->status) : $konten->status) === $status)>
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="editReference{{ $konten->id }}">Link Referensi
                                            <span class="hint">(opsional)</span></label>
                                        <input class="form-control" id="editReference{{ $konten->id }}" type="url"
                                            name="reference_link"
                                            value="{{ old('_modal_form') === 'edit_konten_' . $konten->id ? old('reference_link', $konten->reference_link) : $konten->reference_link }}"
                                            placeholder="https://...">
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="editScript{{ $konten->id }}">Link Script <span
                                                class="hint">(opsional)</span></label>
                                        <input class="form-control" id="editScript{{ $konten->id }}" type="url"
                                            name="script_link"
                                            value="{{ old('_modal_form') === 'edit_konten_' . $konten->id ? old('script_link', $konten->script_link) : $konten->script_link }}"
                                            placeholder="https://...">
                                    </div>
                                </div>
                                <p class="hint mt-3 mb-0">Pembuat konten tidak diubah saat mengedit.</p>
                            </div>
                            <div class="modal-footer px-4 py-3">
                                <button type="button" class="btn btn-outline-secondary"
                                    data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- MODAL TAMBAH KONTEN -->
        <div class="modal fade create-content-modal" id="tambahKontenModal" tabindex="-1"
            aria-labelledby="tambahKontenTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header px-4 py-3">
                        <div>
                            <h5 class="modal-title fw-bold" id="tambahKontenTitle">Tambah Konten Baru</h5>
                            <p class="text-muted small mb-0">Lengkapi informasi konten yang akan dikelola.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form action="{{ route('contents.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="_modal_form" value="tambah_konten">
                        <input type="hidden" name="redirect_to" value="dashboard">
                        <div class="modal-body px-4 py-3">
                            @if ($errors->any() && old('_modal_form') === 'tambah_konten')
                                <div class="alert alert-danger" role="alert">
                                    <strong>Periksa kembali data konten:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="kontenTitle" class="form-label">Judul Konten <span
                                            class="text-danger">*</span></label>
                                    <input id="kontenTitle" type="text" name="title" maxlength="255"
                                        class="form-control @error('title') is-invalid @enderror"
                                        value="{{ old('title') }}" placeholder="Contoh: Tips konten edukasi" required>
                                </div>
                                <div class="col-12">
                                    <label for="kontenDesc" class="form-label">Deskripsi Konten <span
                                            class="text-danger">*</span></label>
                                    <textarea id="kontenDesc" name="description" rows="3"
                                        class="form-control @error('description') is-invalid @enderror" placeholder="Tulis penjelasan atau ide konten..."
                                        required>{{ old('description') }}</textarea>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="kontenPlatform" class="form-label">Platform <span
                                            class="text-danger">*</span></label>
                                    <select id="kontenPlatform" name="platform_id"
                                        class="form-select @error('platform_id') is-invalid @enderror" required>
                                        <option value="">Pilih platform</option>
                                        @foreach ($platformOptions as $platform)
                                            <option value="{{ $platform->id }}" @selected(old('platform_id') == $platform->id)>
                                                {{ $platform->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="kontenCategory" class="form-label">Kategori <span
                                            class="text-danger">*</span></label>
                                    <select id="kontenCategory" name="category_id"
                                        class="form-select @error('category_id') is-invalid @enderror" required>
                                        <option value="">Pilih kategori</option>
                                        @foreach ($categoryOptions as $category)
                                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                                {{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="kontenDate" class="form-label">Tanggal Publikasi <span
                                            class="text-danger">*</span></label>
                                    <input id="kontenDate" type="date" name="publish_date"
                                        class="form-control @error('publish_date') is-invalid @enderror"
                                        value="{{ old('publish_date') }}" required>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="kontenStatus" class="form-label">Status <span
                                            class="text-danger">*</span></label>
                                    <select id="kontenStatus" name="status"
                                        class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="Direncanakan" @selected(old('status', 'Direncanakan') === 'Direncanakan')>Direncanakan</option>
                                        <option value="Proses" @selected(old('status') === 'Proses')>Proses</option>
                                        <option value="Dipublikasi" @selected(old('status') === 'Dipublikasi')>Dipublikasi</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="kontenReference" class="form-label">Link Referensi <span
                                            class="hint">(opsional)</span></label>
                                    <input id="kontenReference" type="url" name="reference_link"
                                        class="form-control @error('reference_link') is-invalid @enderror"
                                        value="{{ old('reference_link') }}" placeholder="https://...">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="kontenScript" class="form-label">Link Script <span
                                            class="hint">(opsional)</span></label>
                                    <input id="kontenScript" type="url" name="script_link"
                                        class="form-control @error('script_link') is-invalid @enderror"
                                        value="{{ old('script_link') }}" placeholder="https://...">
                                </div>
                            </div>
                            <p class="hint mt-3 mb-0">Nama pembuat otomatis diambil dari akun yang sedang login.</p>
                        </div>
                        <div class="modal-footer px-4 py-3">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4">Simpan Konten</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    @endsection

    @push('scripts')
        @if ($errors->any() && old('_modal_form') === 'tambah_konten')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const element = document.getElementById('tambahKontenModal');
                    if (element && window.bootstrap) {
                        bootstrap.Modal.getOrCreateInstance(element).show();
                    }
                });
            </script>
        @endif
        @if ($errors->any() && str_starts_with(old('_modal_form', ''), 'edit_konten_'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const modalId = @json('editKonten' . substr(old('_modal_form'), strlen('edit_konten_')));
                    const element = document.getElementById(modalId);
                    if (element && window.bootstrap) {
                        bootstrap.Modal.getOrCreateInstance(element).show();
                    }
                });
            </script>
        @endif
    @endpush
