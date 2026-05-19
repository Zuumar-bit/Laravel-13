<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kasir Modern</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
    </style>
</head>
<body class="h-screen overflow-hidden flex flex-col text-slate-800">
    
    <!-- Navbar -->
    <nav class="bg-indigo-600 text-white shadow-lg z-10 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fa-solid fa-store text-xl"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight">KasirKu</span>
                </div>
                <div class="flex gap-4">
                    <button onclick="document.getElementById('modal-add-product').classList.remove('hidden')" class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg font-medium transition-all text-sm flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Tambah Produk
                    </button>
                    <button onclick="loadHistory()" class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg font-medium transition-all text-sm flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left"></i> Riwayat
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 flex overflow-hidden">
        
        <!-- Product List Section (Left) -->
        <section class="flex-1 flex flex-col p-6 overflow-hidden">
            <div class="mb-6 flex justify-between items-end">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">Daftar Produk</h2>
                    <p class="text-slate-500 text-sm mt-1">Pilih produk untuk ditambahkan ke keranjang</p>
                </div>
                <div class="relative">
                    <i class="fa-solid fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                    <input type="text" id="search-product" placeholder="Cari produk..." class="pl-10 pr-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all w-64 shadow-sm">
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="flex-1 overflow-y-auto pr-2 pb-20">
                <div id="product-list" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <!-- Products will be injected here -->
                    <div class="col-span-full flex justify-center items-center h-40 text-slate-400">
                        <i class="fa-solid fa-circle-notch fa-spin text-3xl mr-3"></i> Memuat Produk...
                    </div>
                </div>
            </div>
        </section>

        <!-- Cart Section (Right) -->
        <section class="w-96 glass-panel flex flex-col relative z-20 shadow-[-10px_0_15px_-3px_rgba(0,0,0,0.05)] border-l border-slate-200">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-cart-shopping text-indigo-500"></i> Keranjang
                </h2>
                <span id="cart-count" class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2 py-1 rounded-full">0 Item</span>
            </div>
            
            <!-- Cart Items -->
            <div id="cart-items" class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50/30">
                <!-- Empty state -->
                <div id="empty-cart" class="flex flex-col items-center justify-center h-full text-slate-400 opacity-70">
                    <i class="fa-solid fa-basket-shopping text-5xl mb-4 text-slate-300"></i>
                    <p>Keranjang masih kosong</p>
                </div>
            </div>
            
            <!-- Checkout Panel -->
            <div class="p-6 bg-white border-t border-slate-200 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] relative z-10">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-slate-500">Total Harga</span>
                    <span id="cart-total" class="text-2xl font-bold text-slate-800">Rp 0</span>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Metode Pembayaran</label>
                    <select id="payment-method" class="w-full border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2 px-3 bg-slate-50 border">
                        <option value="cash">Tunai (Cash)</option>
                        <option value="qris">QRIS</option>
                        <option value="debit">Kartu Debit</option>
                    </select>
                </div>
                
                <button onclick="processCheckout()" id="btn-checkout" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-xl shadow-lg shadow-indigo-200 transition-all transform active:scale-[0.98] flex justify-center items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    <i class="fa-solid fa-check-circle"></i> Proses Pembayaran
                </button>
            </div>
        </section>
    </main>

    <!-- MODAL: Add Product -->
    <div id="modal-add-product" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50 hidden opacity-100 transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h3 class="text-lg font-bold text-slate-800">Tambah Produk Baru</h3>
                <button onclick="document.getElementById('modal-add-product').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form id="form-add-product" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk</label>
                    <input type="text" id="p-title" required class="w-full border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2 px-3 border outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                    <textarea id="p-desc" required rows="2" class="w-full border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2 px-3 border outline-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                        <input type="number" id="p-price" required min="0" class="w-full border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2 px-3 border outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                        <input type="number" id="p-stock" required min="1" class="w-full border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm py-2 px-3 border outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Produk</label>
                    <input type="file" id="p-image" required accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-slate-200 rounded-lg p-1">
                </div>
                
                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="document.getElementById('modal-add-product').classList.add('hidden')" class="flex-1 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium py-2 px-4 rounded-lg transition-colors">Batal</button>
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition-colors shadow-md shadow-indigo-200">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: History -->
    <div id="modal-history" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50 hidden opacity-100 transition-opacity">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden flex flex-col max-h-[85vh]">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50 shrink-0">
                <h3 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-clock-rotate-left text-indigo-500 mr-2"></i> Riwayat Transaksi</h3>
                <button onclick="document.getElementById('modal-history').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto flex-1 bg-slate-50/50">
                <div id="history-list" class="space-y-4">
                    <div class="text-center py-10 text-slate-400">
                        <i class="fa-solid fa-circle-notch fa-spin text-3xl mb-3"></i><br>Memuat riwayat...
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Javascript Logic -->
    <script>
        // State
        let products = [];
        let cart = [];
        
        // Formatter
        const formatRp = (num) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num);
        };
        
        // API Base URL
        const API_URL = '/api';

        // --- INIT ---
        document.addEventListener('DOMContentLoaded', () => {
            fetchProducts();
            
            // Search listener
            document.getElementById('search-product').addEventListener('input', (e) => {
                renderProducts(e.target.value);
            });
            
            // Add Product listener
            document.getElementById('form-add-product').addEventListener('submit', async (e) => {
                e.preventDefault();
                await submitProduct();
            });
        });

        // --- PRODUCTS ---
        async function fetchProducts() {
            try {
                const res = await fetch(`${API_URL}/products`);
                const data = await res.json();
                if(data.success) {
                    products = data.data;
                    renderProducts();
                }
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Gagal memuat produk', 'error');
            }
        }

        function renderProducts(searchQuery = '') {
            const container = document.getElementById('product-list');
            container.innerHTML = '';
            
            const filtered = products.filter(p => p.title.toLowerCase().includes(searchQuery.toLowerCase()));
            
            if(filtered.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full flex flex-col justify-center items-center h-64 text-slate-400">
                        <i class="fa-solid fa-box-open text-5xl mb-3 text-slate-300"></i>
                        <p>Belum ada produk atau tidak ditemukan.</p>
                    </div>`;
                return;
            }
            
            filtered.forEach(p => {
                // Determine image path (handling storage symlink issues by constructing proper URL)
                const imgUrl = `/product-image/${p.image}`;
                const isOutOfStock = p.stock <= 0;
                
                const div = document.createElement('div');
                div.className = `bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden transition-all hover:shadow-md ${isOutOfStock ? 'opacity-60 grayscale' : 'cursor-pointer hover:-translate-y-1'}`;
                
                // Only add click event if stock > 0
                if(!isOutOfStock) {
                    div.onclick = () => addToCart(p);
                }
                
                div.innerHTML = `
                    <div class="h-32 bg-slate-100 relative overflow-hidden group">
                        <!-- We use a placeholder if image fails to load -->
                        <img src="${imgUrl}" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(p.title)}&background=e0e7ff&color=4f46e5&size=200'" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        ${isOutOfStock ? `<div class="absolute inset-0 bg-red-500/80 flex items-center justify-center text-white font-bold backdrop-blur-sm">HABIS</div>` : ''}
                        ${!isOutOfStock ? `<div class="absolute inset-0 bg-indigo-600/0 group-hover:bg-indigo-600/20 transition-colors flex items-center justify-center"><i class="fa-solid fa-plus text-white opacity-0 group-hover:opacity-100 text-3xl transform scale-50 group-hover:scale-100 transition-all duration-300 drop-shadow-md"></i></div>` : ''}
                        
                        <button onclick="event.stopPropagation(); deleteProduct(${p.id})" class="absolute top-2 right-2 bg-white/90 hover:bg-red-500 hover:text-white text-red-500 w-8 h-8 rounded-full flex items-center justify-center shadow-md transition-colors z-10" title="Hapus Produk">
                            <i class="fa-solid fa-trash-can text-sm"></i>
                        </button>
                    </div>
                    <div class="p-3">
                        <h3 class="font-bold text-slate-800 truncate" title="${p.title}">${p.title}</h3>
                        <p class="text-xs text-slate-500 line-clamp-1 mb-2">${p.description}</p>
                        <div class="flex justify-between items-center mt-auto">
                            <span class="font-bold text-indigo-600">${formatRp(p.price)}</span>
                            <span class="text-xs font-medium bg-slate-100 px-2 py-1 rounded text-slate-600">Stok: ${p.stock}</span>
                        </div>
                    </div>
                `;
                container.appendChild(div);
            });
        }

        async function submitProduct() {
            const formData = new FormData();
            formData.append('title', document.getElementById('p-title').value);
            formData.append('description', document.getElementById('p-desc').value);
            formData.append('price', document.getElementById('p-price').value);
            formData.append('stock', document.getElementById('p-stock').value);
            
            const imageFile = document.getElementById('p-image').files[0];
            if(imageFile) {
                formData.append('image', imageFile);
            }
            
            // Show loading
            Swal.fire({ title: 'Menyimpan...', allowOutsideClick: false, didOpen: () => { Swal.showLoading() } });
            
            try {
                const res = await fetch(`${API_URL}/products`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                // Cek apakah response itu beneran JSON
                const contentType = res.headers.get("content-type");
                if (!contentType || !contentType.includes("application/json")) {
                    const text = await res.text();
                    console.error("Bukan JSON:", text);
                    Swal.fire('Error!', 'Server tidak mengembalikan data JSON. Kemungkinan gambar terlalu besar atau server error.', 'error');
                    return;
                }

                const data = await res.json();
                
                if(data.success) {
                    Swal.fire('Berhasil!', 'Produk telah ditambahkan', 'success');
                    document.getElementById('form-add-product').reset();
                    document.getElementById('modal-add-product').classList.add('hidden');
                    fetchProducts(); // Refresh list
                } else {
                    Swal.fire('Gagal!', data.message || 'Terjadi kesalahan', 'error');
                }
            } catch(err) {
                console.error(err);
                Swal.fire('Error!', 'Gagal menghubungi server', 'error');
            }
        }

        async function deleteProduct(id) {
            Swal.fire({
                title: 'Hapus Produk?',
                text: "Produk yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Menghapus...', allowOutsideClick: false, didOpen: () => { Swal.showLoading() } });
                    try {
                        const res = await fetch(`${API_URL}/products/${id}`, { method: 'DELETE' });
                        const data = await res.json();
                        if (data.success) {
                            Swal.fire('Terhapus!', 'Produk berhasil dihapus.', 'success');
                            cart = cart.filter(i => i.product_id !== id);
                            renderCart();
                            fetchProducts();
                        }
                    } catch (err) {
                        Swal.fire('Error', 'Gagal menghapus produk', 'error');
                    }
                }
            });
        }

        // --- CART ---
        function addToCart(product) {
            const existing = cart.find(item => item.product_id === product.id);
            
            if(existing) {
                if(existing.quantity < product.stock) {
                    existing.quantity++;
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Stok Terbatas',
                        text: 'Jumlah melebihi stok yang tersedia!',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            } else {
                cart.push({
                    product_id: product.id,
                    title: product.title,
                    price: product.price,
                    stock: product.stock,
                    image: product.image,
                    quantity: 1
                });
            }
            renderCart();
            
            // Audio feedback (optional soft click)
            try {
                const audio = new Audio('data:audio/wav;base64,UklGRlQAAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YTEAAAAcHBwcHBwcHBwcHBwcHBwcHBwcHBwcHBwcHBwcHBwcHBwcHBwcHBwcHBwcHBwcHBwc');
                audio.volume = 0.1;
                audio.play();
            } catch(e) {}
        }

        function updateCartQty(productId, delta) {
            const item = cart.find(i => i.product_id === productId);
            if(!item) return;
            
            const newQty = item.quantity + delta;
            
            if(newQty <= 0) {
                cart = cart.filter(i => i.product_id !== productId);
            } else if(newQty > item.stock) {
                 Swal.fire({
                    icon: 'warning',
                    title: 'Batas Stok',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
            } else {
                item.quantity = newQty;
            }
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-items');
            const btnCheckout = document.getElementById('btn-checkout');
            const cartCount = document.getElementById('cart-count');
            const cartTotal = document.getElementById('cart-total');
            
            if(cart.length === 0) {
                container.innerHTML = `
                    <div id="empty-cart" class="flex flex-col items-center justify-center h-full text-slate-400 opacity-70">
                        <i class="fa-solid fa-basket-shopping text-5xl mb-4 text-slate-300"></i>
                        <p>Keranjang masih kosong</p>
                    </div>`;
                btnCheckout.disabled = true;
                cartCount.innerText = '0 Item';
                cartTotal.innerText = 'Rp 0';
                return;
            }
            
            container.innerHTML = '';
            
            let total = 0;
            let count = 0;
            
            cart.forEach(item => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                count += item.quantity;
                
                const imgUrl = `/product-image/${item.image}`;
                
                const div = document.createElement('div');
                div.className = 'bg-white p-3 rounded-xl shadow-sm border border-slate-100 flex gap-3 animate-[slideIn_0.2s_ease-out]';
                div.innerHTML = `
                    <img src="${imgUrl}" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(item.title)}&background=e0e7ff&color=4f46e5'" class="w-14 h-14 rounded-lg object-cover bg-slate-100 shrink-0">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-semibold text-slate-800 text-sm truncate" title="${item.title}">${item.title}</h4>
                        <div class="text-indigo-600 font-bold text-sm mb-1">${formatRp(item.price)}</div>
                        <div class="flex items-center gap-2">
                            <button onclick="updateCartQty(${item.product_id}, -1)" class="w-6 h-6 rounded bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors"><i class="fa-solid fa-minus text-xs"></i></button>
                            <span class="text-sm font-bold w-6 text-center">${item.quantity}</span>
                            <button onclick="updateCartQty(${item.product_id}, 1)" class="w-6 h-6 rounded bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors"><i class="fa-solid fa-plus text-xs"></i></button>
                        </div>
                    </div>
                `;
                container.appendChild(div);
            });
            
            cartCount.innerText = `${count} Item`;
            cartTotal.innerText = formatRp(total);
            btnCheckout.disabled = false;
        }

        async function processCheckout() {
            if(cart.length === 0) return;
            
            const payload = {
                payment_method: document.getElementById('payment-method').value,
                items: cart.map(i => ({ product_id: i.product_id, quantity: i.quantity }))
            };
            
            Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => { Swal.showLoading() } });
            
            try {
                const res = await fetch(`${API_URL}/transactions`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                
                const contentType = res.headers.get("content-type");
                if (!contentType || !contentType.includes("application/json")) {
                    console.error("Bukan JSON:", await res.text());
                    Swal.fire('Error!', 'Server mengembalikan error (bukan JSON). Cek terminal Anda.', 'error');
                    return;
                }

                const data = await res.json();
                
                if(data.success) {
                    Swal.fire({
    icon: 'success',
    title: 'Transaksi Berhasil!',
    html: `Total Bayar: <b class="text-indigo-600">${formatRp(data.data.total_amount)}</b><br><a href="/receipt/${data.data.id}" target="_blank" class="receipt-link text-indigo-600 underline animate-pulse">Lihat Struk</a>`,
    confirmButtonColor: '#4f46e5'
});
                    cart = []; // clear cart
                    renderCart();
                    fetchProducts(); // refresh stock
                } else {
                    // Tampilkan pesan error spesifik jika stok kurang atau validasi gagal
                    const errorDetails = data.errors ? JSON.stringify(data.errors) : '';
                    Swal.fire('Gagal!', data.message + (errorDetails ? '<br><span class="text-xs text-red-500">' + errorDetails + '</span>' : ''), 'error');
                }
            } catch(err) {
                console.error("Checkout Error:", err);
                Swal.fire('Error!', 'Gagal menghubungi server: ' + err.message, 'error');
            }
        }

        // --- HISTORY ---
        async function loadHistory() {
            const modal = document.getElementById('modal-history');
            const container = document.getElementById('history-list');
            modal.classList.remove('hidden');
            
            container.innerHTML = `
                <div class="text-center py-10 text-slate-400">
                    <i class="fa-solid fa-circle-notch fa-spin text-3xl mb-3"></i><br>Memuat riwayat...
                </div>
            `;
            
            try {
                const res = await fetch(`${API_URL}/transactions`);
                const data = await res.json();
                
                if(data.success) {
                    container.innerHTML = '';
                    
                    if(data.data.length === 0) {
                        container.innerHTML = `
                            <div class="text-center py-10 text-slate-400">
                                <i class="fa-solid fa-receipt text-5xl mb-3 text-slate-300"></i>
                                <p>Belum ada transaksi.</p>
                            </div>`;
                        return;
                    }
                    
                    data.data.forEach(trx => {
                        const date = new Date(trx.created_at).toLocaleString('id-ID');
                        
                        let itemsHtml = '';
                        trx.items.forEach(item => {
                            const pName = item.product ? item.product.title : 'Produk Terhapus';
                            itemsHtml += `
                                <div class="flex justify-between text-sm py-1 border-b border-slate-50 last:border-0">
                                    <span class="text-slate-600">${item.quantity}x ${pName}</span>
                                    <span class="font-medium text-slate-800">${formatRp(item.subtotal)}</span>
                                </div>
                            `;
                        });
                        
                        const div = document.createElement('div');
                        div.className = 'bg-white border border-slate-200 rounded-xl p-4 shadow-sm relative overflow-hidden';
                        
                        // Badge method
                        let badgeColor = trx.payment_method === 'cash' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700';
                        
                        div.innerHTML = `
                            <div class="absolute top-0 right-0 w-2 h-full ${trx.payment_method === 'cash' ? 'bg-emerald-500' : 'bg-blue-500'}"></div>
                            <div class="flex justify-between items-start mb-3 border-b border-slate-100 pb-3 pr-4">
                                <div>
                                    <h4 class="font-bold text-slate-800">TRX-${trx.id.toString().padStart(4, '0')}</h4>
                                    <p class="text-xs text-slate-500">${date}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-2 py-1 rounded text-xs font-bold mb-1 uppercase ${badgeColor}">${trx.payment_method}</span>
                                    <div class="font-bold text-lg text-indigo-600">${formatRp(trx.total_amount)}</div>
                                </div>
                            </div>
                            <div class="pr-4 space-y-1">
                                ${itemsHtml}
                            </div>
                        `;
                        container.appendChild(div);
                    });
                }
            } catch(err) {
                console.error(err);
                container.innerHTML = `<div class="text-center text-red-500 py-10">Gagal memuat data riwayat.</div>`;
            }
        }
        
        // CSS Animation injected dynamically
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
