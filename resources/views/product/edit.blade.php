
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk | TECHSTORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f5fa;
            color: #1c2b45;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #172b4d;
        }

        .brand {
            color: white;
            font-size: 24px;
            font-weight: 800;
        }

        .form-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(20,40,70,.07);
        }

        .form-control {
            padding: 12px;
            border-radius: 9px;
        }

        .btn-main {
            background: #1b355c;
            color: white;
            border-radius: 9px;
        }

        .btn-main:hover {
            background: #294c7b;
            color: white;
        }

        .preview {
            width: 220px;
            height: 160px;
            object-fit: contain;
            background: #f3f5fa;
            border-radius: 12px;
            padding: 10px;
        }
    </style>
</head>

<body>

<nav class="navbar py-3">
    <div class="container">
        <a href="/" class="navbar-brand brand">TECHSTORE</a>
        <span class="text-white">Uas_DEWI</span>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <a href="{{ route('products.index') }}"
           class="text-decoration-none text-secondary">
            ← Kembali ke Kelola Produk
        </a>

        <h2 class="fw-bold mt-3">Edit Produk</h2>
        <p class="text-secondary">
            Perbarui informasi dan foto produk TECHSTORE.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card p-4 p-md-5">

        <form action="{{ route('products.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $product->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi Produk</label>
                <textarea name="descriptions"
                          class="form-control"
                          rows="4">{{ old('descriptions', $product->descriptions) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number"
                           name="price"
                           class="form-control"
                           value="{{ old('price', $product->price) }}"
                           min="0"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stok Produk</label>
                    <input type="number"
                           name="stock"
                           class="form-control"
                           value="{{ old('stock', $product->stock) }}"
                           min="0"
                           required>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">Foto Produk</h5>

            @if ($product->image_path)
                <div class="mb-3">
                    <p class="text-secondary small">Foto saat ini:</p>
                    <img src="{{ asset('storage/' . $product->image_path) }}"
                         class="preview"
                         alt="{{ $product->name }}">
                </div>
            @else
                <p class="text-secondary">
                    Produk ini belum memiliki foto.
                </p>
            @endif

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    Pilih Foto Baru
                </label>

                <input type="file"
                       name="image"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-secondary">
                    JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti foto.
                </small>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-main px-4 py-2">
                    Simpan Perubahan
                </button>

                <a href="{{ route('products.index') }}"
                   class="btn btn-outline-secondary px-4 py-2">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

</body>
</html>
