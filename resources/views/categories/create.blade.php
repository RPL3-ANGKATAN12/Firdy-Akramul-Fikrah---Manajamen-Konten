
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Tambah Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5" style="max-width:650px">

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h3 class="mb-4">Tambah Kategori Konten</h3>

            <form action="{{ route('categories.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nama Kategori
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Contoh: Hiburan"
                           maxlength="100"
                           required>

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit"
                        class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('categories.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
