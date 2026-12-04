@extends('layouts.app')

@section('title', 'Data Platform - Manajemen Konten')
@section('page-title', 'Data Master Platform')

@push('styles')
    <style>
        .platform-page {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .platform-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 28px;
        }

        .platform-title {
            font-size: 26px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .platform-subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 0;
        }

        .platform-card {
            background: #fff;
            border: 1px solid #ffedd5;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .04);
            overflow: hidden;
            width: 100%;
        }

        .platform-card-header {
            padding: 22px 24px;
            border-bottom: 1px solid #f1f5f9;
        }

        .platform-card-header h5 {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .platform-card-body {
            padding: 22px 24px;
        }

        .platform-table {
            width: 100%;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .platform-table thead th {
            background: #fff7ed;
            color: #9a3412;
            font-size: 13px;
            font-weight: 700;
            padding: 15px;
            border-bottom: 1px solid #fed7aa;
            white-space: nowrap;
        }

        .platform-table tbody td {
            padding: 15px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .platform-table tbody tr:last-child td {
            border-bottom: none;
        }

        .platform-table tbody tr:hover td {
            background: #fffbf7;
        }

        .platform-name {
            font-weight: 600;
            color: #1e293b;
        }

        .platform-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-add-platform {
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

        .btn-add-platform:hover {
            background: #c2410c;
            border-color: #c2410c;
            color: #fff;
        }

        .btn-edit-platform {
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #fdba74;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-edit-platform:hover {
            background: #ffedd5;
            color: #9a3412;
        }

        .btn-delete-platform {
            background: #fff;
            color: #dc2626;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-delete-platform:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        .platform-empty {
            text-align: center;
            padding: 45px 20px !important;
            color: #94a3b8 !important;
        }

        .platform-form-modal .modal-content {
            border: 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 16px 65px rgba(15, 23, 42, .17);
        }

        .platform-form-modal .modal-header {
            padding: 22px 24px;
            background: #fff7ed;
            border-bottom: 1px solid #ffedd5;
        }

        .platform-form-modal .modal-body {
            padding: 24px;
        }

        .platform-form-modal .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #f1f5f9;
        }

        .platform-form-modal .form-label {
            font-weight: 600;
            color: #334155;
            font-size: 14px;
        }

        .platform-form-modal .form-control:focus {
            border-color: #fb923c;
            box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .12);
        }

        /* CSS ini hanya untuk popup platform. Jangan mengubah .modal secara global. */
        #tambahPlatformModal:not(.show),
        .platform-edit-modal:not(.show) {
            display: none !important;
        }

        @media (max-width: 575px) {
            .platform-title {
                font-size: 22px;
            }

            .platform-card-header,
            .platform-card-body {
                padding: 16px;
            }

            .btn-add-platform {
                width: 100%;
            }

            .platform-form-modal .modal-body,
            .platform-form-modal .modal-header {
                padding: 18px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="platform-page">
        <div class="platform-header">
            <div>
                <h2 class="platform-title">Data Master Platform</h2>
                <p class="platform-subtitle">Kelola daftar platform media sosial yang digunakan.</p>
            </div>

            <!-- Tombol ini membuka modal, bukan menuju halaman create -->
            <button type="button" class="btn-add-platform" data-bs-toggle="modal" data-bs-target="#tambahPlatformModal">
                + Tambah Platform
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Data belum berhasil disimpan.</strong> Periksa formulir yang sedang kamu edit.
            </div>
        @endif

        <div class="platform-card">
            <div class="platform-card-header">
                <h5>Daftar Platform</h5>
            </div>
            <div class="platform-card-body">
                <div class="table-responsive">
                    <table class="table platform-table">
                        <thead>
                            <tr>
                                <th style="width:80px">No</th>
                                <th>Nama Platform</th>
                                <th style="width:190px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($platforms as $platform)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="platform-name">{{ $platform->name }}</span></td>
                                    <td>
                                        <div class="platform-actions">
                                            <button type="button" class="btn-edit-platform" data-bs-toggle="modal"
                                                data-bs-target="#editPlatformModal{{ $platform->id }}">
                                                Edit
                                            </button>
                                            <form action="{{ route('platforms.destroy', $platform) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus platform ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete-platform">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="platform-empty">Belum ada data platform.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- POPUP TAMBAH PLATFORM -->
    <div class="modal fade platform-form-modal" id="tambahPlatformModal" tabindex="-1"
        aria-labelledby="tambahPlatformModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold mb-1" id="tambahPlatformModalLabel">Tambah Platform Baru</h5>
                        <p class="text-muted small mb-0">Masukkan nama platform untuk digunakan pada konten.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form action="{{ route('platforms.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_modal_form" value="create_platform">
                    <div class="modal-body">
                        @if ($errors->any() && old('_modal_form') !== 'edit_platform')
                            <div class="alert alert-danger" role="alert">
                                <strong>Periksa kembali:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <label for="namaPlatformBaru" class="form-label">Nama Platform <span
                                class="text-danger">*</span></label>
                        <input type="text" id="namaPlatformBaru" name="name" maxlength="255"
                            value="{{ old('_modal_form') !== 'edit_platform' ? old('name') : '' }}"
                            class="form-control @if (old('_modal_form') !== 'edit_platform') @error('name') is-invalid @enderror @endif"
                            placeholder="Contoh: Instagram" autocomplete="off" required autofocus>
                        @if (old('_modal_form') !== 'edit_platform')
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                        <div class="form-text">Pastikan nama platform belum terdaftar sebelumnya.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Platform</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- POPUP EDIT PLATFORM - SETIAP DATA MEMILIKI MODAL SENDIRI -->
    @foreach ($platforms as $platform)
        <div class="modal fade platform-form-modal platform-edit-modal" id="editPlatformModal{{ $platform->id }}"
            tabindex="-1" aria-labelledby="editPlatformTitle{{ $platform->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title fw-bold mb-1" id="editPlatformTitle{{ $platform->id }}">
                                Edit Platform
                            </h5>
                            <p class="text-muted small mb-0">Perbarui nama platform yang sudah terdaftar.</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form action="{{ route('platforms.update', $platform) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_modal_form" value="edit_platform">
                        <input type="hidden" name="_platform_id" value="{{ $platform->id }}">

                        <div class="modal-body">
                            @if ($errors->any() && old('_modal_form') === 'edit_platform' && (string) old('_platform_id') === (string) $platform->id)
                                <div class="alert alert-danger" role="alert">
                                    <strong>Periksa kembali:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <label for="namaPlatformEdit{{ $platform->id }}" class="form-label">
                                Nama Platform <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="namaPlatformEdit{{ $platform->id }}" name="name"
                                maxlength="255"
                                value="{{ old('_modal_form') === 'edit_platform' && (string) old('_platform_id') === (string) $platform->id ? old('name', $platform->name) : $platform->name }}"
                                class="form-control @if (old('_modal_form') === 'edit_platform' && (string) old('_platform_id') === (string) $platform->id) @error('name') is-invalid @enderror @endif"
                                required>
                            @if (old('_modal_form') === 'edit_platform' && (string) old('_platform_id') === (string) $platform->id)
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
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
                @if (old('_modal_form') === 'edit_platform' && old('_platform_id'))
                    const modalElement = document.getElementById('editPlatformModal{{ old('_platform_id') }}');
                @else
                    const modalElement = document.getElementById('tambahPlatformModal');
                @endif
                if (modalElement && window.bootstrap && window.bootstrap.Modal) {
                    window.bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif
@endpush
