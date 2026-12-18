
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tambah Produk | TECHSTORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #102744;
            --navy-light: #193d65;
            --blue: #3478c8;
            --bg: #f3f6fa;
            --muted: #718096;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--bg);
            color: #263449;
        }

        .topbar {
            background: var(--navy);
            padding: 17px 0;
            box-shadow: 0 4px 18px rgba(16,39,68,.12);
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .brand span {
            color: #75b8ff;
        }

        .user-tag {
            background: rgba(255,255,255,.12);
            color: white;
            border: 1px solid rgba(255,255,255,.18);
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 13px;
        }

        .breadcrumb-area {
            padding: 25px 0 10px;
            font-size: 13px;
            color: var(--muted);
        }

        .breadcrumb-area a {
            color: var(--blue);
            text-decoration: none;
        }

        .page-heading {
            margin: 15px 0 25px;
        }

        .page-heading h2 {
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -.7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .form-card {
            background: white;
            border-radius: 18px;
            border: 1px solid #e8edf4;
            box-shadow: 0 12px 35px rgba(24,48,78,.055);
            overflow: hidden;
        }

        .form-card-header {
            padding: 22px 28px;
            border-bottom: 1px solid #edf0f5;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .header-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: #eaf2fc;
            color: var(--blue);
            border-radius: 12px;
            font-size: 21px;
        }

        .form-card-header h5 {
            margin: 0;
            color: var(--navy);
            font-weight: 750;
        }

        .form-card-header p {
            margin: 3px 0 0;
            font-size: 12px;
            color: var(--muted);
        }

        .form-content {
            padding: 28px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #33445b;
            margin-bottom: 9px;
        }

        .form-control {
            border: 1px solid #dce4ee;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(52,120,200,.10);
        }

        .form-text {
            color: #91a0b3;
            font-size: 11px;
        }

        .upload-box {
            border: 2px dashed #cbd8e8;
            border-radius: 14px;
            background: #f8fafd;
            min-height: 245px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
            cursor: pointer;
            transition: .2s;
            overflow: hidden;
        }

        .upload-box:hover {
            border-color: var(--blue);
            background: #f1f7ff;
        }

        .upload-icon {
            font-size: 43px;
            color: #528bd0;
        }

        #imagePreview {
            display: none;
            width: 100%;
            height: 215px;
            object-fit: contain;
            border-radius: 10px;
        }

        .image-hint {
            font-size: 11px;
            color: #8998aa;
            line-height: 1.7;
        }

        .info-box {
            background: #eef5fd;
            border-left: 3px solid var(--blue);
            padding: 13px 15px;
            border-radius: 7px;
            font-size: 12px;
            color: #48617e;
        }

        .btn-save {
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 12px 23px;
            font-weight: 650;
            font-size: 13px;
            transition: .2s;
        }

        .btn-save:hover {
            background: var(--blue);
            color: white;
            transform: translateY(-1px);
        }

        .btn-back {
            background: white;
            color: #526278;
            border: 1px solid #dce4ee;
            border-radius: 9px;
            padding: 12px 20px;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #f3f6fa;
            color: var(--navy);
        }

        .footer-text {
            color: #98a5b5;
            font-size: 11px;
            padding: 25px 0;
        }

        @media (max-width: 767px) {
            .form-content {
                padding: 20px;
            }

            .page-heading h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<!-- HEADER -->
<header class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="/" class="brand">
            TECH<span>STORE</span>
        </a>

        <div class="user-tag">
            <i class="bi bi-person-circle me-1"></i>
            Uas_DEWI
        </div>
    </div>
</header>

<main class="container pb-4">

    <!-- BREADCRUMB -->
    <div class="breadcrumb-area">
        <a href="/">Home</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('products.index') }}">Kelola Produk</a>
        <i class="bi bi-chevron-right mx-2"></i>
        <span>Tambah Produk</span>
    </div>

    <!-- PAGE TITLE -->
    <div class="page-heading">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge rounded-pill text-bg-primary">
                PRODUCT MANAGEMENT
            </span>
            <span class="text-secondary small">TECHSTORE</span>
        </div>

        <h2>Tambah Produk Baru</h2>

        <p>
            Lengkapi informasi produk untuk menambah koleksi
            elektronik di katalog TECHSTORE.
        </p>
    </div>

    <!-- ERROR VALIDATION -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM -->
    <form action="{{ route('products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row g-4">

            <!-- LEFT FORM -->
            <div class="col-lg-8">

                <div class="form-card">

                    <div class="form-card-header">
                        <div class="header-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <div>
                            <h5>Informasi Produk</h5>
                            <p>Masukkan detail produk secara lengkap.</p>
                        </div>
                    </div>

                    <div class="form-content">

                        <div class="mb-4">
                            <label class="form-label">
                                Nama Produk <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: ASUS VivoBook 14"
                                   maxlength="255"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Deskripsi Produk
                            </label>

                            <textarea name="descriptions"
                                      class="form-control"
                                      rows="5"
                                      placeholder="Jelaskan spesifikasi dan keunggulan produk...">{{ old('descriptions') }}</textarea>

                            <div class="form-text">
                                Tuliskan informasi produk dengan jelas.
                            </div>
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">
                                    Harga Produk (Rp)
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        Rp
                                    </span>

                                    <input type="number"
                                           name="price"
                                           class="form-control"
                                           value="{{ old('price') }}"
                                           placeholder="7500000"
                                           min="0"
                                           required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Jumlah Stok
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="stock"
                                       class="form-control"
                                       value="{{ old('stock') }}"
                                       placeholder="Masukkan stok"
                                       min="0"
                                       required>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <!-- RIGHT UPLOAD -->
            <div class="col-lg-4">

                <div class="form-card">

                    <div class="form-card-header">
                        <div class="header-icon">
                            <i class="bi bi-image"></i>
                        </div>

                        <div>
                            <h5>Foto Produk</h5>
                            <p>Unggah gambar produk.</p>
                        </div>
                    </div>

                    <div class="form-content">

                        <label for="image" class="upload-box w-100">

                            <div id="uploadPlaceholder">
                                <div class="upload-icon mb-3">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>

                                <div class="fw-bold text-dark mb-2">
                                    Pilih Foto Produk
                                </div>

                                <div class="image-hint">
                                    Klik untuk memilih gambar dari komputer.
                                    <br>
                                    JPG, JPEG, PNG atau WEBP.
                                    <br>
                                    Maksimal 2 MB.
                                </div>
                            </div>

                            <img id="imagePreview" alt="Preview foto produk">

                        </label>

                        <input type="file"
                               name="image"
                               id="image"
                               class="d-none"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                        <div class="text-center mt-3">
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary"
                                    id="removeImage"
                                    style="display:none">
                                <i class="bi bi-trash me-1"></i>
                                Hapus Foto
                            </button>
                        </div>

                        <div class="info-box mt-4">
                            <i class="bi bi-info-circle me-1"></i>
                            Gunakan foto produk yang jelas dengan latar
                            belakang bersih agar katalog terlihat profesional.
                        </div>

                    </div>
                </div>

            </div>

        </div>

        <!-- ACTION BUTTON -->
        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-3">

            <a href="{{ route('products.index') }}" class="btn-back">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <button type="submit" class="btn-save">
                <i class="bi bi-check2-circle me-2"></i>
                Simpan Produk
            </button>

        </div>

    </form>

    <div class="footer-text text-center">
        © 2026 TECHSTORE · Product Management System
    </div>

</main>

<script>
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    const removeButton = document.getElementById('removeImage');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Gunakan format JPG, JPEG, PNG atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            imagePreview.src = event.target.result;
            imagePreview.style.display = 'block';
            placeholder.style.display = 'none';
            removeButton.style.display = 'inline-block';
        };

        reader.readAsDataURL(file);
    });

    removeButton.addEventListener('click', function () {
        imageInput.value = '';
        imagePreview.src = '';
        imagePreview.style.display = 'none';
        placeholder.style.display = 'block';
        removeButton.style.display = 'none';
    });
</script>

</body>
</html>
