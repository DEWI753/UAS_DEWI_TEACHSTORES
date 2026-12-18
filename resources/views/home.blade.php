
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TECHSTORE | Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102744;
            --blue: #3478c8;
            --bg: #f3f6fb;
            --muted: #7b899c;
        }

        * { font-family: 'Inter', sans-serif; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            background: var(--bg);
            color: #263449;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid #e8edf4;
            box-shadow: 0 3px 15px rgba(16,39,68,.05);
        }

        .brand {
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
            text-decoration: none;
        }

        .brand span { color: var(--blue); }

        .nav-link {
            color: #43536a;
            font-size: 13px;
            font-weight: 650;
        }

        .user-badge {
            background: #eaf1fa;
            color: var(--navy);
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .hero {
            background: linear-gradient(115deg, #102744, #1b4778 75%, #28609a);
            color: white;
            border-radius: 20px;
            padding: 42px;
            box-shadow: 0 12px 30px rgba(16,39,68,.13);
        }

        .hero h1 {
            font-size: clamp(27px, 4vw, 39px);
            font-weight: 800;
        }

        .hero p {
            color: #dce8f7;
            max-width: 580px;
            font-size: 14px;
            line-height: 1.8;
        }

        .hero-visual {
            font-size: 95px;
            color: #b9d9ff;
        }

        .section-heading {
            color: var(--navy);
            font-size: 21px;
            font-weight: 800;
        }

        .muted {
            color: var(--muted);
            font-size: 13px;
        }

        .stat-card, .quick-card, .panel, .product-card {
            background: white;
            border: 1px solid #e8edf4;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(16,39,68,.04);
        }

        .stat-card {
            padding: 21px;
            height: 100%;
        }

        .stat-icon, .quick-icon {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #eaf2fc;
            color: var(--blue);
            font-size: 21px;
        }

        .stat-number {
            color: var(--navy);
            font-size: 26px;
            font-weight: 800;
        }

        .quick-card {
            display: block;
            height: 100%;
            padding: 22px;
            text-decoration: none;
            color: inherit;
            transition: .2s;
        }

        .quick-card:hover {
            transform: translateY(-4px);
            border-color: #b9d2ef;
        }

        .quick-icon { margin-bottom: 15px; }

        .quick-card h6 {
            color: var(--navy);
            font-weight: 750;
        }

        .product-card {
            overflow: hidden;
            height: 100%;
            transition: .2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
        }

        .product-image {
            height: 205px;
            background: #f0f4fa;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .image-placeholder {
            color: #9aacc2;
            font-size: 55px;
        }

        .product-body { padding: 19px; }

        .product-name {
            color: var(--navy);
            font-size: 15px;
            font-weight: 750;
            min-height: 40px;
        }

        .product-description {
            color: var(--muted);
            font-size: 12px;
            min-height: 38px;
        }

        .price {
            color: #174d86;
            font-size: 18px;
            font-weight: 800;
        }

        .stock-label {
            color: #748399;
            font-size: 12px;
        }

        .btn-main {
            background: var(--navy);
            border: none;
            color: white;
            font-weight: 650;
            font-size: 13px;
            border-radius: 8px;
            padding: 11px 15px;
        }

        .btn-main:hover {
            background: var(--blue);
            color: white;
        }

        .btn-outline-main {
            border: 1px solid #d6e0ed;
            color: var(--navy);
            background: white;
            font-weight: 650;
            font-size: 13px;
            border-radius: 8px;
        }

        .panel { padding: 22px; }

        .cart-item {
            border-bottom: 1px solid #edf0f5;
            padding: 13px 0;
            font-size: 12px;
        }

        .footer {
            background: var(--navy);
            color: white;
        }

        .footer p { color: #b8c9dc; }

        @media(max-width:767px) {
            .hero { padding: 27px 23px; }
            .hero-visual { font-size: 60px; }
            .product-image { height: 165px; }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-Expand-md sticky-top">
    <div class="container py-2">
        <a href="/" class="brand">TECH<span>STORE</span></a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        

<nav class="navbar navbar-expand-md sticky-top">
    <div class="container py-2">

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-3">

                <li class="nav-item">
                    <a class="nav-link" href="#dashboard">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#produk">Katalog Produk</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">
                        Kelola Produk
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#transaksi">Keranjang</a>
                </li>

                <li class="nav-item">
                    <span class="user-badge">UAS_DEWI</span>
                </li>

                <li class="nav-item">
                    <a href="{{ route('login') }}" class="btn btn-main">
                        Login
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<main class="container py-4" id="dashboard">

    <section class="hero mb-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary mb-3">ELECTRONICS ONLINE STORE</span>
                <h1>Selamat Datang di TECHSTORE</h1>
                <p class="mt-3 mb-4">
                    Temukan berbagai pilihan laptop, smartphone,
                    komputer, dan perlengkapan elektronik.
                    Belanja praktis dengan pengalaman yang nyaman.
                </p>
                <a href="#produk" class="btn btn-light fw-bold px-4 py-2">Lihat Katalog</a>
                <a href="{{ route('products.create') }}"
                   class="btn btn-outline-light px-4 py-2 ms-2">Tambah Produk</a>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <i class="bi bi-laptop hero-visual"></i>
                <div class="fw-bold mt-2">Technology For Everyone</div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="mb-3">
            <h4 class="section-heading mb-1">Ringkasan Dashboard</h4>
            <p class="muted">Informasi persediaan produk TECHSTORE.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon mb-3"><i class="bi bi-box-seam"></i></div>
                    <div class="muted">Total Produk</div>
                    <div class="stat-number" id="totalProducts">0</div>
                    <small class="text-secondary">Produk terdaftar</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon mb-3"><i class="bi bi-boxes"></i></div>
                    <div class="muted">Total Stok</div>
                    <div class="stat-number" id="totalStock">0</div>
                    <small class="text-secondary">Unit tersedia</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon mb-3"><i class="bi bi-cash-stack"></i></div>
                    <div class="muted">Nilai Persediaan</div>
                    <div class="stat-number fs-4" id="inventoryValue">Rp0</div>
                    <small class="text-secondary">Harga dikali stok</small>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="mb-3">
            <h4 class="section-heading mb-1">Menu Pengelolaan</h4>
            <p class="muted">Seluruh fitur TECHSTORE dapat diakses dari sini.</p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <a href="{{ route('products.index') }}" class="quick-card">
                    <div class="quick-icon"><i class="bi bi-box-seam"></i></div>
                    <h6>Kelola Produk</h6>
                    <p class="muted mb-2">Lihat, tambah, edit dan hapus produk.</p>
                    <span class="small fw-bold text-primary">Buka fitur →</span>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('products.create') }}" class="quick-card">
                    <div class="quick-icon"><i class="bi bi-plus-square"></i></div>
                    <h6>Tambah Produk</h6>
                    <p class="muted mb-2">Tambahkan produk dan upload foto.</p>
                    <span class="small fw-bold text-primary">Buka fitur →</span>
                </a>
            </div>

            <div class="col-md-4">
                <a href="#transaksi" class="quick-card">
                    <div class="quick-icon"><i class="bi bi-cart-check"></i></div>
                    <h6>Penjualan</h6>
                    <p class="muted mb-2">Pilih produk dan selesaikan transaksi.</p>
                    <span class="small fw-bold text-primary">Buka fitur →</span>
                </a>
            </div>
        </div>
    </section>

    <div class="row g-4" id="produk">
        <section class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h4 class="section-heading mb-1">Katalog Produk</h4>
                    <p class="muted mb-0">Produk TECHSTORE yang tersedia.</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-main px-3 py-2">
                    Lihat Semua Produk
                </a>
            </div>

            <div class="row g-3" id="products">
                <div class="col-12">
                    <div class="panel text-center text-secondary">
                        <div class="spinner-border spinner-border-sm me-2"></div>
                        Memuat produk...
                    </div>
                </div>
            </div>
        </section>

        <aside class="col-lg-4" id="transaksi">
            <div class="panel sticky-lg-top" style="top:95px">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="section-heading mb-0">
                        <i class="bi bi-cart3 me-2"></i>Keranjang
                    </h5>
                    <span class="badge text-bg-primary" id="cartCount">0 Item</span>
                </div>

                <hr>

                <div id="cart" class="text-secondary small">
                    Belum ada produk di keranjang.
                </div>

                <hr>

                <div class="d-flex justify-content-between fw-bold mb-3">
                    <span>Total Belanja</span>
                    <span class="text-primary" id="total">Rp0</span>
                </div>

                <label class="form-label small fw-bold">Nama Pelanggan</label>
                <input type="text" id="customer"
                       class="form-control form-control-sm mb-3"
                       placeholder="Masukkan nama pelanggan">

                <label class="form-label small fw-bold">Metode Pembayaran</label>
                <select id="payment_method"
                        class="form-select form-select-sm mb-3"
                        onchange="togglePayment()">
                    <option value="">Pilih Metode Pembayaran</option>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                </select>

                <div id="cashPayment" style="display:none;">
                    <label class="form-label small fw-bold">Nominal Uang Dibayar</label>
                    <input type="number" id="amount_paid"
                           class="form-control form-control-sm mb-2"
                           min="0" step="1"
                           placeholder="Masukkan nominal uang">
                    <small class="text-muted d-block mb-3">
                        Kembalian dihitung otomatis oleh sistem.
                    </small>
                </div>

                <div id="transferPayment" style="display:none;">
                    <div class="alert alert-light border small mb-3">
                        Pembayaran melalui Transfer Bank.
                        Status transaksi menunggu konfirmasi pembayaran.
                    </div>
                </div>

                <button class="btn btn-main w-100 py-2"
                        id="checkoutButton" onclick="checkout()">
                    <i class="bi bi-receipt me-1"></i>
                    Selesaikan Transaksi
                </button>

                <div id="msg" class="small mt-3"></div>

                <div class="alert alert-info mt-3 mb-0 py-2 small">
                    Pastikan produk, jumlah, dan total belanja sudah benar
                    sebelum menyelesaikan transaksi.
                </div>
            </div>
        </aside>
    </div>
</main>

<footer class="footer mt-5 py-4">
    <div class="container text-center">
        <h5 class="fw-bold">TECHSTORE</h5>
        <p class="small mb-1">Technology For Everyone</p>
        <p class="small mb-0">© 2026 TECHSTORE. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const money = n => new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
}).format(Number(n) || 0);

let products = [];
let basket = [];

function safe(value) {
    return String(value ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[c]));
}

async function loadProducts() {
    const response = await fetch('/api/products', {
        headers: { 'Accept': 'application/json' }
    });

    if (!response.ok) {
        throw new Error('Produk gagal dimuat. Periksa koneksi API produk.');
    }

    const result = await response.json();

    if (!result.success) {
        throw new Error('Data produk gagal dimuat.');
    }

    products = result.data || [];

    document.getElementById('totalProducts').textContent = products.length;

    const stock = products.reduce(
        (sum, p) => sum + Number(p.stock || 0), 0
    );

    const value = products.reduce(
        (sum, p) => sum + Number(p.price || 0) * Number(p.stock || 0), 0
    );

    document.getElementById('totalStock').textContent =
        stock.toLocaleString('id-ID');

    document.getElementById('inventoryValue').textContent = money(value);

    renderProducts();
}

function renderProducts() {
    const container = document.getElementById('products');

    if (!products.length) {
        container.innerHTML = `
            <div class="col-12">
                <div class="panel text-center text-secondary">
                    Belum ada produk.
                </div>
            </div>`;
        return;
    }

    container.innerHTML = products.map(p => {
        const image = p.image_path
            ? '/storage/' + p.image_path.split('/').map(encodeURIComponent).join('/')
            : null;

        return `
            <div class="col-md-6">
                <div class="product-card">
                    <div class="product-image">
                        ${image
                            ? `<img src="${safe(image)}" alt="${safe(p.name)}"
                                   onerror="this.style.display='none'">`
                            : `<div class="image-placeholder"><i class="bi bi-image"></i></div>`
                        }
                    </div>

                    <div class="product-body">
                        <h6 class="product-name">${safe(p.name)}</h6>
                        <p class="product-description">
                            ${safe(p.descriptions || 'Produk elektronik TECHSTORE')}
                        </p>
                        <div class="price mb-2">${money(p.price)}</div>
                        <div class="stock-label mb-3">
                            <i class="bi bi-box-seam me-1"></i>
                            Stok tersedia: ${Number(p.stock)}
                        </div>

                        <button class="btn btn-main w-100 mb-2"
                                onclick="addToCart(${Number(p.id)})"
                                ${Number(p.stock) < 1 ? 'disabled' : ''}>
                            <i class="bi bi-cart-plus me-1"></i>
                            ${Number(p.stock) < 1 ? 'Stok Habis' : 'Tambah ke Keranjang'}
                        </button>

                        <div class="d-flex gap-2">
                            <a href="/products/${Number(p.id)}/edit"
                               class="btn btn-outline-primary btn-sm flex-fill">
                                <i class="bi bi-pencil-square me-1"></i>Edit
                            </a>

                            <form action="/products/${Number(p.id)}"
                                  method="POST" class="flex-fill"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                <input type="hidden" name="_token"
                                       value="${document.querySelector('meta[name=csrf-token]').content}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm w-100">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>`;
    }).join('');
}

function addToCart(id) {
    const product = products.find(p => Number(p.id) === id);
    if (!product) return;

    const row = basket.find(x => x.product_id === id);
    const quantity = row ? row.quantity : 0;

    if (quantity + 1 > Number(product.stock)) {
        showMessage('Stok produk tidak mencukupi.', 'danger');
        return;
    }

    if (row) row.quantity++;
    else basket.push({ product_id: id, quantity: 1 });

    renderCart();
    showMessage('Produk berhasil ditambahkan ke keranjang.', 'success');
}

function renderCart() {
    const cart = document.getElementById('cart');

    if (!basket.length) {
        cart.innerHTML = 'Belum ada produk di keranjang.';
    } else {
        cart.innerHTML = basket.map(item => {
            const p = products.find(x => Number(x.id) === item.product_id);

            return `
                <div class="cart-item">
                    <div class="d-flex justify-content-between gap-2">
                        <div>
                            <strong>${safe(p.name)}</strong>
                            <div class="text-secondary">
                                ${item.quantity} × ${money(p.price)}
                            </div>
                        </div>
                        <div class="text-end">
                            <strong>${money(p.price * item.quantity)}</strong><br>
                            <button class="btn btn-sm text-danger p-0"
                                    onclick="removeItem(${p.id})">Hapus</button>
                        </div>
                    </div>
                </div>`;
        }).join('');
    }

    const total = basket.reduce((sum, item) => {
        const p = products.find(x => Number(x.id) === item.product_id);
        return sum + Number(p.price) * item.quantity;
    }, 0);

    const count = basket.reduce((sum, item) => sum + item.quantity, 0);

    document.getElementById('total').textContent = money(total);
    document.getElementById('cartCount').textContent = count + ' Item';
}

function removeItem(id) {
    basket = basket.filter(item => item.product_id !== id);
    renderCart();
}

function showMessage(text, type) {
    const msg = document.getElementById('msg');
    msg.className = 'small mt-3 text-' + type;
    msg.textContent = text;
}

function togglePayment() {
    const method = document.getElementById('payment_method').value;

    document.getElementById('cashPayment').style.display =
        method === 'Tunai' ? 'block' : 'none';

    document.getElementById('transferPayment').style.display =
        method === 'Transfer Bank' ? 'block' : 'none';

    if (method !== 'Tunai') {
        document.getElementById('amount_paid').value = '';
    }
}

async function checkout() {
    const name = document.getElementById('customer').value.trim();
    const method = document.getElementById('payment_method').value;
    const amountPaid = Number(document.getElementById('amount_paid').value || 0);
    const button = document.getElementById('checkoutButton');

    const total = basket.reduce((sum, item) => {
        const p = products.find(x => Number(x.id) === item.product_id);
        return sum + Number(p.price) * item.quantity;
    }, 0);

    if (!name || !basket.length) {
        showMessage('Isi nama pelanggan dan pilih produk.', 'danger');
        return;
    }

    if (!method) {
        showMessage('Pilih metode pembayaran terlebih dahulu.', 'danger');
        return;
    }

    if (method === 'Tunai' && amountPaid < total) {
        showMessage('Nominal uang dibayar kurang dari total belanja.', 'danger');
        return;
    }

    button.disabled = true;
    button.textContent = 'Memproses transaksi...';

    try {
        const response = await fetch('/api/transactions', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                customer_name: name,
                payment_method: method,
                amount_paid: method === 'Tunai' ? amountPaid : 0,
                items: basket
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Transaksi gagal.');
        }

        if (!result.data || !result.data.id) {
            throw new Error('Nomor transaksi tidak ditemukan.');
        }

        location.href = '/transactions/' + result.data.id + '/receipt';

    } catch (error) {
        showMessage(error.message, 'danger');
        button.disabled = false;
        button.innerHTML = '<i class="bi bi-receipt me-1"></i> Selesaikan Transaksi';
    }
}

loadProducts().catch(error => {
    document.getElementById('products').innerHTML = `
        <div class="col-12">
            <div class="alert alert-danger">${safe(error.message)}</div>
        </div>`;
});
</script>

</body>
</html>
