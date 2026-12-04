@extends('layouts.app')

@section('title', 'Kelola Karyawan - Manajemen Konten')
@section('page-title', 'Kelola Karyawan')

@push('styles')
    <style>
        .employee-page {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        .employee-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .employee-title {
            font-size: 26px;
            font-weight: 700;
            color: #1e293b;
            margin: 0 0 6px;
        }

        .employee-subtitle {
            font-size: 14px;
            color: #64748b;
            margin: 0;
        }

        .employee-panel {
            background: #fff;
            border: 1px solid #ffedd5;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .04);
            min-width: 0;
            overflow: hidden;
        }

        .employee-panel-heading {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .employee-panel-heading h5 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
        }

        .employee-panel-body {
            padding: 24px;
        }

        .employee-page .form-label {
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .employee-page .form-control {
            border-radius: 9px;
            border-color: #e2e8f0;
            padding: 11px 12px;
        }

        .employee-page .form-control:focus {
            border-color: #fb923c;
            box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .12);
        }

        .employee-primary {
            background: #ea580c;
            border: 1px solid #ea580c;
            color: #fff;
            font-weight: 600;
            border-radius: 9px;
            padding: 10px 18px;
        }

        .employee-primary:hover {
            background: #c2410c;
            border-color: #c2410c;
            color: #fff;
        }

        .employee-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .employee-item {
            min-width: 0;
            border: 1px solid #e9eaf0;
            border-radius: 12px;
            padding: 18px;
            background: #fff;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .employee-item-top {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-width: 0;
        }

        .employee-avatar {
            flex: 0 0 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #ffedd5;
            color: #9a3412;
            font-weight: 700;
            font-size: 17px;
        }

        .employee-identity {
            flex: 1;
            min-width: 0;
        }

        .employee-name {
            color: #1e293b;
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 4px;
            overflow-wrap: anywhere;
        }

        .employee-email {
            color: #64748b;
            font-size: 13px;
            margin: 0 0 8px;
            overflow-wrap: anywhere;
        }

        .employee-role {
            display: inline-flex;
            align-items: center;
            border-radius: 7px;
            background: #fff7ed;
            color: #c2410c;
            padding: 4px 9px;
            font-size: 11px;
            font-weight: 700;
        }

        .employee-actions {
            margin-top: auto;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
        }

        .employee-actions .btn {
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 11px;
        }

        .employee-edit {
            border: 1px solid #fdba74;
            color: #c2410c;
            background: #fff7ed;
        }

        .employee-edit:hover {
            background: #ffedd5;
            color: #9a3412;
        }

        .employee-reset {
            border: 1px solid #cbd5e1;
            color: #475569;
            background: #f8fafc;
        }

        .employee-reset:hover {
            background: #e2e8f0;
            color: #334155;
        }

        .employee-delete {
            border: 1px solid #fca5a5;
            color: #dc2626;
            background: #fff;
        }

        .employee-delete:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        .employee-empty {
            text-align: center;
            color: #64748b;
            padding: 32px 12px;
        }

        .employee-page .modal-content {
            border-radius: 16px;
            overflow: hidden;
        }

        .employee-page .modal-title {
            font-size: 18px;
            color: #1e293b;
        }

        @media (max-width: 1100px) {
            .employee-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 575px) {
            .employee-title {
                font-size: 22px;
            }

            .employee-panel-heading,
            .employee-panel-body {
                padding: 17px;
            }

            .employee-actions .btn {
                flex-grow: 1;
            }
        }
    </style>
@endpush

@section('content')
    <div class="employee-page">
        <div class="employee-header">
            <div>
                <h2 class="employee-title">Kelola Karyawan</h2>
                <p class="employee-subtitle">Manajemen akun pengguna sistem</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Data gagal diproses:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="employee-panel mb-4">
            <div class="employee-panel-heading">
                <h5>Tambah Akun Karyawan</h5>
            </div>
            <div class="employee-panel-body">
                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="new-employee-name" class="form-label">Nama Lengkap</label>
                            <input id="new-employee-name" type="text" name="name" value="{{ old('name') }}"
                                class="form-control" placeholder="Masukkan nama karyawan" autocomplete="name" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="new-employee-email" class="form-label">Email</label>
                            <input id="new-employee-email" type="email" name="email" value="{{ old('email') }}"
                                class="form-control" placeholder="nama@contoh.com" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="new-employee-password" class="form-label">Password</label>
                            <input id="new-employee-password" type="password" name="password" class="form-control"
                                minlength="10" autocomplete="new-password" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="new-employee-password-confirmation" class="form-label">Konfirmasi Password</label>
                            <input id="new-employee-password-confirmation" type="password" name="password_confirmation"
                                class="form-control" minlength="10" autocomplete="new-password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn employee-primary mt-4">+ Tambah Karyawan</button>
                </form>
            </div>
        </section>

        <section class="employee-panel">
            <div class="employee-panel-heading">
                <h5>Daftar Akun Karyawan</h5>
                <span class="text-muted small">{{ $employees->count() }} akun ditampilkan</span>
            </div>
            <div class="employee-panel-body">
                <div class="employee-list">
                    @forelse($employees as $employee)
                        <article class="employee-item">
                            <div class="employee-item-top">
                                <span class="employee-avatar"
                                    aria-hidden="true">{{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}</span>
                                <div class="employee-identity">
                                    <h6 class="employee-name">{{ $employee->name }}</h6>
                                    <p class="employee-email">{{ $employee->email }}</p>
                                    <span class="employee-role">Karyawan</span>
                                </div>
                            </div>
                            <div class="employee-actions">
                                <button type="button" class="btn employee-edit" data-bs-toggle="modal"
                                    data-bs-target="#editEmployee{{ $employee->id }}">Edit Akun</button>
                                <button type="button" class="btn employee-reset" data-bs-toggle="modal"
                                    data-bs-target="#passwordEmployee{{ $employee->id }}">Reset Password</button>
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn employee-delete">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="employee-empty">Belum ada akun karyawan.</div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Modal ditempatkan di luar grid supaya tidak terpengaruh tata letak card. --}}
        @foreach ($employees as $employee)
            <div class="modal fade" id="editEmployee{{ $employee->id }}" tabindex="-1"
                aria-labelledby="editEmployeeTitle{{ $employee->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="editEmployeeTitle{{ $employee->id }}">Edit Akun Karyawan
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <form action="{{ route('employees.update', $employee) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label for="editName{{ $employee->id }}" class="form-label">Nama Lengkap</label>
                                    <input id="editName{{ $employee->id }}" name="name" type="text"
                                        class="form-control" value="{{ $employee->name }}" required>
                                </div>
                                <div>
                                    <label for="editEmail{{ $employee->id }}" class="form-label">Email</label>
                                    <input id="editEmail{{ $employee->id }}" name="email" type="email"
                                        class="form-control" value="{{ $employee->email }}" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary"
                                    data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn employee-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="passwordEmployee{{ $employee->id }}" tabindex="-1"
                aria-labelledby="passwordEmployeeTitle{{ $employee->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="passwordEmployeeTitle{{ $employee->id }}">Reset Password
                                Karyawan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>
                        <form action="{{ route('employees.reset-password', $employee) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body p-4">
                                <p class="text-muted small mb-3">Ubah password akun
                                    <strong>{{ $employee->name }}</strong>.</p>
                                <div class="mb-3">
                                    <label for="resetPassword{{ $employee->id }}" class="form-label">Password
                                        Baru</label>
                                    <input id="resetPassword{{ $employee->id }}" type="password" name="password"
                                        class="form-control" minlength="10" autocomplete="new-password" required>
                                </div>
                                <div>
                                    <label for="resetPasswordConfirmation{{ $employee->id }}"
                                        class="form-label">Konfirmasi Password</label>
                                    <input id="resetPasswordConfirmation{{ $employee->id }}" type="password"
                                        name="password_confirmation" class="form-control" minlength="10"
                                        autocomplete="new-password" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary"
                                    data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn employee-primary">Simpan Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
