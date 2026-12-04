@extends('layouts.app')

@section('title', 'Transaksi Konten')
@section('page-title', 'Transaksi Konten')

@push('styles')
    <style>
        .content-page {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .page-subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 0;
        }

        .btn-add-content {
            background: #f97316;
            border: 1px solid #f97316;
            border-radius: 10px;
            padding: 11px 20px;
            color: white;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-add-content:hover {
            background: #ea580c;
            border-color: #ea580c;
            color: white;
        }

        .content-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .content-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.06);
        }

        .card-content {
            padding: 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
        }

        .badge-platform {
            display: inline-block;
            background: #fff1e6;
            color: #c2410c;
            border-radius: 7px;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-category {
            display: inline-block;
            background: #f1f5f9;
            color: #475569;
            border-radius: 7px;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 600;
        }

        .content-title {
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 16px;
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .content-description {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
            min-height: 45px;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .info-label {
            color: #94a3b8;
            flex-shrink: 0;
        }

        .info-value {
            color: #334155;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .status-label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .status-select {
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
        }

        .status-direncanakan {
            background: #f1f5f9;
            color: #475569;
        }

        .status-proses {
            background: #fef3c7;
            color: #92400e;
        }

        .status-dipublikasi {
            background: #dcfce7;
            color: #166534;
        }

        .links-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 12px;
            margin-top: 18px;
        }

        .link-label {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 7px;
        }

        .link-button {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 8px;
            text-align: center;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 9px;
            color: #c2410c;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            overflow-wrap: anywhere;
        }

        .link-button:hover {
            background: #ffedd5;
            color: #9a3412;
        }

        .link-empty {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
        }

        .card-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: auto;
            padding-top: 20px;
        }

        .card-actions .btn {
            width: 100%;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            padding: 10px;
        }

        .btn-edit-content {
            background: #fff7ed;
            border: 1px solid #fdba74;
            color: #c2410c;
        }

        .btn-edit-content:hover {
            background: #ffedd5;
            color: #9a3412;
        }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
            background: white;
            border: 1px dashed #cbd5e1;
            border-radius: 16px;
        }

        @media (max-width: 575px) {
            .page-title {
                font-size: 22px;
            }

            .card-content {
                padding: 18px;
            }

            .btn-add-content {
                width: 100%;
                text-align: center;
            }
        }

        /* Popup form khusus halaman Transaksi Konten */
        .content-form-modal {
            position: fixed !important;
            inset: 0 !important;
            z-index: 1055 !important;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .content-form-modal:not(.show) {
            display: none !important;
        }

        .content-form-modal.show {
            display: block !important;
        }

        .content-form-modal .modal-dialog {
            max-width: 800px;
        }

        .content-form-modal .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
        }

        .content-form-modal .modal-header {
            background: #fff7ed;
            border-bottom: 1px solid #ffedd5;
        }

        .content-form-modal .modal-body {
            max-height: 65vh;
            overflow-y: auto;
        }

        .content-form-modal .form-label {
            color: #334155;
            font-weight: 600;
            font-size: 13px;
        }

        .content-form-modal .form-control:focus,
        .content-form-modal .form-select:focus {
            border-color: #fb923c;
            box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .12);
        }

        .content-form-modal .modal-content,
        .content-form-modal .modal-dialog {
            pointer-events: auto;
        }

        @media (max-width: 850px) {
            .content-form-modal .modal-dialog {
                margin: 1rem;
            }
        }
    </style>
@endpush

@section('content')

    <div class="content-page">

        <!-- HEADER HALAMAN -->
        <div class="page-header">

            <div>
                <h2 class="page-title">
                    Transaksi Konten
                </h2>

                <p class="page-subtitle">
                    Kelola seluruh aktivitas dan referensi konten.
                </p>
            </div>

            <button type="button" class="btn-add-content" data-bs-toggle="modal" data-bs-target="#tambahKontenModal">
                + Tambah Konten
            </button>

        </div>

        <!-- NOTIFIKASI BERHASIL -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
        @endif

        <!-- NOTIFIKASI GAGAL -->
        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <!-- VALIDASI -->
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                Data belum berhasil disimpan. Silakan periksa form pada popup.
            </div>
        @endif

        <!-- DAFTAR CARD KONTEN -->
        <div class="row g-4">

            @forelse($contents as $content)
                <div class="col-12 col-lg-6 col-xxl-4">

                    <div class="content-card">

                        <div class="card-content">

                            <!-- PLATFORM & KATEGORI -->
                            <div class="d-flex flex-wrap gap-2">

                                <span class="badge-platform">
                                    {{ $content->platform?->name ?? '-' }}
                                </span>

                                <span class="badge-category">
                                    {{ $content->category?->name ?? '-' }}
                                </span>

                            </div>

                            <!-- JUDUL -->
                            <h5 class="content-title">
                                {{ $content->title }}
                            </h5>

                            <!-- DESKRIPSI -->
                            <p class="content-description">
                                {{ $content->description ?: 'Tidak ada deskripsi.' }}
                            </p>

                            <hr class="my-3">

                            <!-- TANGGAL PUBLIKASI -->
                            <div class="info-row">

                                <span class="info-label">
                                    Tanggal Publikasi
                                </span>

                                <span class="info-value">
                                    {{ $content->publish_date }}
                                </span>

                            </div>

                            <!-- DITAMBAHKAN OLEH -->
                            <div class="info-row">

                                <span class="info-label">
                                    Ditambahkan Oleh
                                </span>

                                <span class="info-value">
                                    {{ $content->user?->name ?? '-' }}
                                </span>

                            </div>

                            <!-- STATUS KONTEN -->
                            <div class="mt-2 mb-2">

                                <div class="status-label">
                                    Status Konten
                                </div>

                                <form action="{{ route('contents.update-status', $content) }}" method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <select name="status"
                                        class="status-select {{ $content->status === 'Dipublikasi' ? 'status-dipublikasi' : ($content->status === 'Proses' ? 'status-proses' : 'status-direncanakan') }}"
                                        aria-label="Status {{ $content->title }}" onchange="this.form.requestSubmit()">

                                        <option value="Direncanakan" @selected($content->status === 'Direncanakan')>
                                            Direncanakan
                                        </option>

                                        <option value="Proses" @selected($content->status === 'Proses')>
                                            Proses
                                        </option>

                                        <option value="Dipublikasi" @selected($content->status === 'Dipublikasi')>
                                            Dipublikasi
                                        </option>

                                    </select>

                                </form>

                            </div>

                            <!-- LINK REFERENSI DAN SCRIPT -->
                            <div class="links-grid">

                                <!-- REFERENSI -->
                                <div>

                                    <div class="link-label">
                                        Link Referensi
                                    </div>

                                    @if ($content->reference_link && in_array(parse_url($content->reference_link, PHP_URL_SCHEME), ['http', 'https'], true))
                                        <a href="{{ $content->reference_link }}" target="_blank" rel="noopener noreferrer"
                                            class="link-button">
                                            Buka Referensi ↗
                                        </a>
                                    @else
                                        <div class="link-button link-empty">
                                            -
                                        </div>
                                    @endif

                                </div>

                                <!-- SCRIPT -->
                                <div>

                                    <div class="link-label">
                                        Link Script
                                    </div>

                                    @if ($content->script_link && in_array(parse_url($content->script_link, PHP_URL_SCHEME), ['http', 'https'], true))
                                        <a href="{{ $content->script_link }}" target="_blank" rel="noopener noreferrer"
                                            class="link-button">
                                            Buka Script ↗
                                        </a>
                                    @else
                                        <div class="link-button link-empty">
                                            -
                                        </div>
                                    @endif

                                </div>

                            </div>

                            <!-- TOMBOL EDIT DAN HAPUS -->
                            <div class="card-actions">

                                <button type="button" class="btn btn-edit-content" data-bs-toggle="modal"
                                    data-bs-target="#editKontenModal{{ $content->id }}">
                                    Edit Konten
                                </button>

                                <form action="{{ route('contents.destroy', $content) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus konten ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <!-- JIKA BELUM ADA DATA -->
                <div class="col-12">

                    <div class="empty-state">

                        <h5 class="fw-bold mb-2">
                            Belum Ada Konten
                        </h5>

                        <p class="text-muted">
                            Mulai tambahkan referensi atau ide konten baru.
                        </p>

                        <button type="button" class="btn-add-content d-inline-block mt-2" data-bs-toggle="modal"
                            data-bs-target="#tambahKontenModal">
                            + Tambah Konten Pertama
                        </button>

                    </div>

                </div>
            @endforelse

        </div>

    </div>



    <!-- POPUP TAMBAH KONTEN: seluruh popup diletakkan di luar grid card -->
    <div class="modal fade content-form-modal" id="tambahKontenModal" tabindex="-1" aria-labelledby="tambahKontenTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header px-4 py-3">
                    <div>
                        <h5 class="modal-title fw-bold" id="tambahKontenTitle">Tambah Konten Baru</h5>
                        <p class="text-muted small mb-0">Lengkapi informasi konten.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('contents.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_modal_form" value="tambah_konten">
                    <input type="hidden" name="redirect_to" value="contents">
                    <div class="modal-body px-4 py-3">
                        @if ($errors->any() && old('_modal_form') === 'tambah_konten')
                            <div class="alert alert-danger">
                                <strong>Periksa data yang diisi:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="createTitle" class="form-label">Judul Konten *</label>
                                <input id="createTitle" type="text" name="title" maxlength="255"
                                    value="{{ old('_modal_form') === 'tambah_konten' ? old('title') : '' }}"
                                    class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label for="createDescription" class="form-label">Deskripsi Konten *</label>
                                <textarea id="createDescription" name="description" rows="3" class="form-control" required>{{ old('_modal_form') === 'tambah_konten' ? old('description') : '' }}</textarea>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="createPlatform" class="form-label">Platform *</label>
                                <select id="createPlatform" name="platform_id" class="form-select" required>
                                    <option value="">Pilih platform</option>
                                    @foreach ($platformOptions as $platform)
                                        <option value="{{ $platform->id }}" @selected(old('_modal_form') === 'tambah_konten' && old('platform_id') == $platform->id)>
                                            {{ $platform->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="createCategory" class="form-label">Kategori *</label>
                                <select id="createCategory" name="category_id" class="form-select" required>
                                    <option value="">Pilih kategori</option>
                                    @foreach ($categoryOptions as $category)
                                        <option value="{{ $category->id }}" @selected(old('_modal_form') === 'tambah_konten' && old('category_id') == $category->id)>
                                            {{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="createDate" class="form-label">Tanggal Publikasi *</label>
                                <input id="createDate" type="date" name="publish_date" class="form-control"
                                    value="{{ old('_modal_form') === 'tambah_konten' ? old('publish_date') : '' }}"
                                    required>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="createStatus" class="form-label">Status *</label>
                                <select id="createStatus" name="status" class="form-select" required>
                                    <option value="Direncanakan" @selected(old('_modal_form') !== 'tambah_konten' || old('status') === 'Direncanakan')>Direncanakan</option>
                                    <option value="Proses" @selected(old('_modal_form') === 'tambah_konten' && old('status') === 'Proses')>Proses</option>
                                    <option value="Dipublikasi" @selected(old('_modal_form') === 'tambah_konten' && old('status') === 'Dipublikasi')>Dipublikasi</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="createReference" class="form-label">Link Referensi (opsional)</label>
                                <input id="createReference" type="url" name="reference_link" class="form-control"
                                    placeholder="https://..."
                                    value="{{ old('_modal_form') === 'tambah_konten' ? old('reference_link') : '' }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="createScript" class="form-label">Link Script (opsional)</label>
                                <input id="createScript" type="url" name="script_link" class="form-control"
                                    placeholder="https://..."
                                    value="{{ old('_modal_form') === 'tambah_konten' ? old('script_link') : '' }}">
                            </div>
                        </div>
                        <p class="small text-muted mt-3 mb-0">Pembuat konten mengikuti akun yang sedang login.</p>
                    </div>
                    <div class="modal-footer px-4 py-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Konten</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- POPUP EDIT KONTEN: satu popup untuk setiap card -->
    @foreach ($contents as $content)
        <div class="modal fade content-form-modal" id="editKontenModal{{ $content->id }}" tabindex="-1"
            aria-labelledby="editKontenTitle{{ $content->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header px-4 py-3">
                        <div>
                            <h5 class="modal-title fw-bold" id="editKontenTitle{{ $content->id }}">Edit Konten</h5>
                            <p class="text-muted small mb-0">Perbarui informasi konten yang dipilih.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form action="{{ route('contents.update', $content) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_modal_form" value="edit_konten">
                        <input type="hidden" name="_edit_content_id" value="{{ $content->id }}">
                        <input type="hidden" name="redirect_to" value="contents">
                        <div class="modal-body px-4 py-3">
                            @if (
                                $errors->any() &&
                                    old('_modal_form') === 'edit_konten' &&
                                    (string) old('_edit_content_id') === (string) $content->id)
                                <div class="alert alert-danger">
                                    <strong>Periksa perubahan konten:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @php($isEditingThis = old('_modal_form') === 'edit_konten' && (string) old('_edit_content_id') === (string) $content->id)
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="editTitle{{ $content->id }}" class="form-label">Judul Konten *</label>
                                    <input id="editTitle{{ $content->id }}" type="text" name="title"
                                        maxlength="255" class="form-control"
                                        value="{{ $isEditingThis ? old('title') : $content->title }}" required>
                                </div>
                                <div class="col-12">
                                    <label for="editDescription{{ $content->id }}" class="form-label">Deskripsi Konten
                                        *</label>
                                    <textarea id="editDescription{{ $content->id }}" name="description" rows="3" class="form-control" required>{{ $isEditingThis ? old('description') : $content->description }}</textarea>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="editPlatform{{ $content->id }}" class="form-label">Platform *</label>
                                    <select id="editPlatform{{ $content->id }}" name="platform_id" class="form-select"
                                        required>
                                        <option value="">Pilih platform</option>
                                        @foreach ($platformOptions as $platform)
                                            <option value="{{ $platform->id }}" @selected(($isEditingThis ? old('platform_id') : $content->platform_id) == $platform->id)>
                                                {{ $platform->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="editCategory{{ $content->id }}" class="form-label">Kategori *</label>
                                    <select id="editCategory{{ $content->id }}" name="category_id" class="form-select"
                                        required>
                                        <option value="">Pilih kategori</option>
                                        @foreach ($categoryOptions as $category)
                                            <option value="{{ $category->id }}" @selected(($isEditingThis ? old('category_id') : $content->category_id) == $category->id)>
                                                {{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="editDate{{ $content->id }}" class="form-label">Tanggal Publikasi
                                        *</label>
                                    <input id="editDate{{ $content->id }}" type="date" name="publish_date"
                                        class="form-control"
                                        value="{{ $isEditingThis ? old('publish_date') : ($content->publish_date ? \Illuminate\Support\Carbon::parse($content->publish_date)->format('Y-m-d') : '') }}"
                                        required>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="editStatus{{ $content->id }}" class="form-label">Status *</label>
                                    <select id="editStatus{{ $content->id }}" name="status" class="form-select"
                                        required>
                                        <option value="Direncanakan" @selected(($isEditingThis ? old('status') : $content->status) === 'Direncanakan')>Direncanakan</option>
                                        <option value="Proses" @selected(($isEditingThis ? old('status') : $content->status) === 'Proses')>Proses</option>
                                        <option value="Dipublikasi" @selected(($isEditingThis ? old('status') : $content->status) === 'Dipublikasi')>Dipublikasi</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="editReference{{ $content->id }}" class="form-label">Link Referensi
                                        (opsional)</label>
                                    <input id="editReference{{ $content->id }}" type="url" name="reference_link"
                                        class="form-control" placeholder="https://..."
                                        value="{{ $isEditingThis ? old('reference_link') : $content->reference_link }}">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="editScript{{ $content->id }}" class="form-label">Link Script
                                        (opsional)</label>
                                    <input id="editScript{{ $content->id }}" type="url" name="script_link"
                                        class="form-control" placeholder="https://..."
                                        value="{{ $isEditingThis ? old('script_link') : $content->script_link }}">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer px-4 py-3">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

@endsection

@push('scripts')
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (!window.bootstrap) return;
                @if (old('_modal_form') === 'tambah_konten')
                    const modal = document.getElementById('tambahKontenModal');
                @elseif (old('_modal_form') === 'edit_konten')
                    const modal = document.getElementById('editKontenModal{{ old('_edit_content_id') }}');
                @else
                    const modal = null;
                @endif
                if (modal) bootstrap.Modal.getOrCreateInstance(modal).show();
            });
        </script>
    @endif
@endpush
