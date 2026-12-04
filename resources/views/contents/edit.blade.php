<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Konten</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5" style="max-width:750px">
        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h3 class="mb-4">Edit Transaksi Konten</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        Periksa kembali data yang kamu masukkan.
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contents.update', $content) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Judul Konten</label>
                        <input type="text" name="title" value="{{ old('title', $content->title) }}"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Platform</label>
                        <select name="platform_id" class="form-select" required>
                            @foreach ($platforms as $platform)
                                <option value="{{ $platform->id }}" @selected(old('platform_id', $content->platform_id) == $platform->id)>
                                    {{ $platform->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $content->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Publikasi</label>
                        <input type="date" name="publish_date"
                            value="{{ old('publish_date', $content->publish_date) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            @foreach (['Direncanakan', 'Proses', 'Dipublikasi'] as $status)
                                <option value="{{ $status }}" @selected(old('status', $content->status) == $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description', $content->description) }}</textarea>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Link Referensi</label>
                        <input type="url" name="reference_link"
                            value="{{ old('reference_link', $content->reference_link) }}"
                            class="form-control @error('reference_link') is-invalid @enderror"
                            placeholder="https://www.pinterest.com/...">

                        @error('reference_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Link Script</label>
                        <input type="url" name="script_link"
                            value="{{ old('script_link', $content->script_link) }}"
                            class="form-control @error('script_link') is-invalid @enderror"
                            placeholder="https://docs.google.com/...">

                        @error('script_link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('contents.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </form>

            </div>
        </div>
    </div>

</body>

</html>
