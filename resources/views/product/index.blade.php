
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Produk | TECHSTORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            color: #1e293b;
        }

        .navbar {
            background: #102b50;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 800;
        }

        .panel {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(15,35,65,.07);
        }

        .btn-main {
            background: #163d6b;
            color: white;
        }

        .btn-main:hover {
            background: #102b50;
            color: white;
        }

        .table thead {
            background: #eaf0f8;
        }
    </style>
</head>

<body>

<nav class="navbar py-3">
    <div class="container">
        <a class="navbar-brand brand" href="/">TECHSTORE</a>
        <span class="text-white fw-bold">UAS_DEWI</span>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Daftar Produk</h3>
            <p class="text-secondary mb-0">
                Kelola produk TECHSTORE
            </p>
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-main">
            + Tambah Produk
        </a>
    </div>

    
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="panel">

    <div class="table-responsive">
        {{-- Tabel produk tetap seperti kode sebelumnya --}}
    </div>

</div>


    <div class="panel">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $product->name }}
                            </td>

                            <td>
                                {{ $product->descriptions }}
                            </td>

                            <td>
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $product->stock }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                Belum ada produk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <a href="/" class="btn btn-outline-secondary mt-3">
            Kembali ke Home
        </a>

    </div>

</div>

</body>
</html>
