@extends('layouts.app')

@section('title', 'Data Kategori - Manajemen Konten')
@section('page-title', 'Data Master Kategori')

@push('styles')
    <style>
        .category-page {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .category-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
        }

        .category-title {
            font-size: 26px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .category-subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 0;
        }

        .category-card {
            width: 100%;
            min-width: 0;
            background: #fff;
            border: 1px solid #ffedd5;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .04);
            overflow: hidden;
        }

        .category-card-header {
            padding: 22px 24px;
            border-bottom: 1px solid #f1f5f9;
        }

        .category-card-header h5 {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .category-card-body {
            padding: 22px 24px;
        }

        .category-table {
            width: 100%;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .category-table thead th {
            background: #fff7ed;
            color: #9a3412;
            font-size: 13px;
            font-weight: 700;
            padding: 15px;
            border-bottom: 1px solid #fed7aa;
            white-space: nowrap;
        }

        .category-table tbody td {
            padding: 15px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .category-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .category-table tbody tr:hover td {
            background: #fffbf7;
        }

        .category-name {
            font-weight: 600;
            color: #1e293b;
            overflow-wrap: anywhere;
        }

        .category-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-add-category {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: #ea580c;
            color: #fff;
            border: 1px solid #ea580c;
            border-radius: 10px;
            padding: 11px 18px;
            font-size: 14px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-add-category:hover {
            background: #c2410c;
            border-color: #c2410c;
            color: #fff;
        }

        .btn-edit-category {
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #fdba74;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-edit-category:hover {
            background: #ffedd5;
            color: #9a3412;
        }

        .btn-delete-category {
            background: #fff;
            color: #dc2626;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-delete-category:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        .category-empty {
            text-align: center;
            padding: 45px 20px !important;
            color: #94a3b8 !important;
        }

        .category-modal .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 18px 65px rgba(15, 23, 42, .13);
        }

        .category-modal .modal-header {
            background: #fff7ed;
            border-bottom: 1px solid #ffedd5;
            padding: 20px 24px;
        }

        .category-modal .modal-body {
            padding: 24px;
        }

        .category-modal .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #f1f5f9;
        }

        .category-modal .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #334155;
        }

        .category-modal .form-control:focus {
            border-color: #fb923c;
            box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .12);
        }

        .category-modal .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }

        .category-modal .form-hint {
            font-size: 12px;
            color: #64748b;
        }

        @media (max-width: 575px) {
            .category-title {
                font-size: 22px;
            }

            .category-card-header,
            .category-card-body {
                padding: 16px;
            }

            .btn-add-category {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="category-page">
        <!-- HEADER -->
        <div class="category-header">
            <div>
                <h2 class="category-title">Data Master Kategori</h2>
                <p class="category-subtitle">Kelola kategori untuk mengelompokkan konten media sosial.</p>
            </div>
            <button type="button" class="btn-add-category" data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
                + Tambah Kategori
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Data belum berhasil disimpan.</strong> Periksa kembali isian pada popup.
            </div>
        @endif

        <!-- DAFTAR KATEGORI -->
        <div class="category-card">
            <div class="category-card-header">
                <h5>Daftar Kategori</h5>
            </div>
            <div class="category-card-body">
                <div class="table-responsive">
                    <table class="table category-table">
                        <thead>
                            <tr>
                                <th style="width: 80px">No</th>
                                <th>Nama Kategori</th>
                                <th style="width: 190px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="category-name">{{ $category->name }}</span></td>
                                    <td>
                                        <div class="category-actions">
                                            <button type="button" class="btn-edit-category" data-bs-toggle="modal"
                                                data-bs-target="#editKategoriModal{{ $category->id }}">
                                                Edit
                                            </button>
                                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete-category">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="category-empty">Belum ada data kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- POPUP TAMBAH KATEGORI -->
    <div class="modal fade category-modal" id="tambahKategoriModal" tabindex="-1" aria-labelledby="tambahKategoriTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="tambahKategoriTitle">Tambah Kategori</h5>
                        <p class="text-muted small mb-0">Masukkan nama kategori baru.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_modal_form" value="tambah_kategori">
                    <div class="modal-body">
                        @if ($errors->any() && old('_modal_form') === 'tambah_kategori')
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <label for="namaKategoriBaru" class="form-label">Nama Kategori <span
                                class="text-danger">*</span></label>
                        <input type="text" id="namaKategoriBaru" name="name"
                            value="{{ old('_modal_form') === 'tambah_kategori' ? old('name') : '' }}" class="form-control"
                            maxlength="255" required autofocus placeholder="Contoh: Edukasi">
                        <p class="form-hint mt-2 mb-0">Nama kategori digunakan saat mengelompokkan konten.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- POPUP EDIT KATEGORI -->
    @foreach ($categories as $category)
        <div class="modal fade category-modal" id="editKategoriModal{{ $category->id }}" tabindex="-1"
            aria-labelledby="editKategoriTitle{{ $category->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title" id="editKategoriTitle{{ $category->id }}">Edit Kategori</h5>
                            <p class="text-muted small mb-0">Perbarui nama kategori yang dipilih.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_modal_form" value="edit_kategori">
                        <input type="hidden" name="_modal_id" value="{{ $category->id }}">
                        <div class="modal-body">
                            @if ($errors->any() && old('_modal_form') === 'edit_kategori' && (string) old('_modal_id') === (string) $category->id)
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <label for="namaKategori{{ $category->id }}" class="form-label">Nama Kategori <span
                                    class="text-danger">*</span></label>
                            <input type="text" id="namaKategori{{ $category->id }}" name="name"
                                value="{{ old('_modal_form') === 'edit_kategori' && (string) old('_modal_id') === (string) $category->id ? old('name') : $category->name }}"
                                class="form-control" maxlength="255" required>
                        </div>
                        <div class="modal-footer">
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
                const formType = @json(old('_modal_form'));
                const editId = @json(old('_modal_id'));
                let modalId = null;
                if (formType === 'tambah_kategori') {
                    modalId = 'tambahKategoriModal';
                } else if (formType === 'edit_kategori' && editId !== null) {
                    modalId = 'editKategoriModal' + editId;
                }
                if (modalId) {
                    const element = document.getElementById(modalId);
                    if (element) bootstrap.Modal.getOrCreateInstance(element).show();
                }
            });
        </script>
    @endif
@endpush
