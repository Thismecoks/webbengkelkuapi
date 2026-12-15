@extends('layouts.app')

@section('title', 'Dokumentasi REST API - BengkelKu')

@section('content')
<div class="bg-dark-bg text-gray-100 min-h-screen">
<!-- Navigation Bar -->
<header class="sticky top-0 z-50 bg-dark-bg/90 backdrop-blur-md border-b border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="/" class="flex items-center gap-2.5 group">
                <div class="w-10 h-10 rounded-xl gradient-brand flex items-center justify-center text-white shadow-lg shadow-brand-500/20 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-wrench text-lg"></i>
                </div>
                <div>
                    <span class="font-heading font-extrabold text-xl text-white tracking-tight">Bengkel<span class="text-brand-500">Ku</span></span>
                    <span class="block text-[10px] text-gray-400 -mt-1 font-semibold uppercase tracking-wider">REST API v1.0</span>
                </div>
            </a>
            <span class="hidden sm:inline-block text-xs px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-medium">
                ● Live on Herd (webbengkelkuapi.test)
            </span>
        </div>

        <div class="flex items-center gap-3">
            <a href="/" class="px-4 py-2 rounded-xl text-sm font-semibold bg-dark-card hover:bg-dark-card2 border border-dark-border text-gray-300 hover:text-white transition-all flex items-center gap-2">
                <i class="fa-solid fa-desktop"></i>
                <span>Buka Aplikasi Web</span>
            </a>
        </div>
    </div>
</header>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-dark-card via-dark-card2 to-dark-card border border-dark-border p-6 sm:p-8 mb-8">
        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/10 text-brand-400 text-xs font-semibold mb-3 border border-brand-500/20">
                <i class="fa-solid fa-bolt"></i> Dokumentasi & Explorer Interaktif
            </div>
            <h1 class="text-2xl sm:text-3xl font-heading font-extrabold text-white mb-2">
                BengkelKu Backend REST API
            </h1>
            <p class="text-gray-400 text-sm sm:text-base leading-relaxed mb-6">
                API lengkap untuk aplikasi e-commerce sparepart, booking jadwal servis bengkel, manajemen keranjang, diskon promo, autentikasi pelanggan, dan panel manajemen admin. Siap diintegrasikan ke aplikasi web maupun aplikasi mobile Flutter.
            </p>

            <!-- Auth Quick Helper -->
            <div class="bg-dark-bg/80 border border-dark-border rounded-xl p-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex-1 w-full">
                    <label class="block text-xs font-semibold text-gray-400 mb-1">Bearer Token Otorisasi (Sanctum Auth)</label>
                    <input type="text" id="api-token-input" placeholder="Masukkan Bearer token atau klik Authorize untuk menguji..." class="w-full bg-dark-card border border-dark-border rounded-lg px-3 py-2 text-xs font-mono text-gray-200 focus:outline-none focus:border-brand-500">
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <button onclick="quickLoginDemo('admin')" class="px-3 py-2 rounded-lg text-xs font-semibold bg-brand-500/20 text-brand-400 border border-brand-500/30 hover:bg-brand-500 hover:text-white transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-lock"></i> Authorize Admin
                    </button>
                    <button onclick="quickLoginDemo('customer')" class="px-3 py-2 rounded-lg text-xs font-semibold bg-blue-500/20 text-blue-400 border border-blue-500/30 hover:bg-blue-500 hover:text-white transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-key"></i> Authorize Customer
                    </button>
                    <button onclick="clearToken()" class="px-3 py-2 rounded-lg text-xs font-semibold bg-dark-card text-gray-400 hover:text-white border border-dark-border transition-all">
                        Reset Token
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Overview Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="p-4 rounded-xl bg-dark-card border border-dark-border flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center text-lg">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div>
                <div class="text-xs text-gray-400">Total Produk</div>
                <div class="text-lg font-bold text-white" id="stat-products">12 Produk</div>
            </div>
        </div>
        <div class="p-4 rounded-xl bg-dark-card border border-dark-border flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-lg">
                <i class="fa-solid fa-wrench"></i>
            </div>
            <div>
                <div class="text-xs text-gray-400">Layanan Servis</div>
                <div class="text-lg font-bold text-white" id="stat-services">8 Layanan</div>
            </div>
        </div>
        <div class="p-4 rounded-xl bg-dark-card border border-dark-border flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-brand-500/10 text-brand-400 flex items-center justify-center text-lg">
                <i class="fa-solid fa-network-wired"></i>
            </div>
            <div>
                <div class="text-xs text-gray-400">Endpoint API</div>
                <div class="text-lg font-bold text-white">45 Endpoints</div>
            </div>
        </div>
        <div class="p-4 rounded-xl bg-dark-card border border-dark-border flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-purple-500/10 text-purple-400 flex items-center justify-center text-lg">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <div class="text-xs text-gray-400">Security</div>
                <div class="text-lg font-bold text-white">Laravel Sanctum</div>
            </div>
        </div>
    </div>

    <!-- API Groups Section -->
    <div class="space-y-6" id="api-endpoints-container">
        <!-- Rendered via JS below -->
    </div>
</div>
</div>

@push('scripts')
<script>
    // Load stored token
    const tokenInput = document.getElementById('api-token-input');
    const savedToken = localStorage.getItem('bengkelku_token');
    if (savedToken) {
        tokenInput.value = savedToken;
    }

    tokenInput.addEventListener('input', (e) => {
        localStorage.setItem('bengkelku_token', e.target.value.trim());
    });

    function clearToken() {
        tokenInput.value = '';
        localStorage.removeItem('bengkelku_token');
        showToast('Token dibersihkan.', 'info');
    }

    async function quickLoginDemo(role) {
        const creds = role === 'admin' 
            ? { email: 'admin@bengkelku.com', password: 'admin123' }
            : { email: 'budi@gmail.com', password: 'password' };

        try {
            showToast(`Sedang login sebagai ${role}...`, 'info');
            const res = await fetch('/api/auth/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(creds)
            });
            const json = await res.json();
            if (res.ok && json.data?.token) {
                tokenInput.value = json.data.token;
                localStorage.setItem('bengkelku_token', json.data.token);
                localStorage.setItem('bengkelku_user', JSON.stringify(json.data.user));
                showToast(`Berhasil login sebagai ${json.data.user.name}! Token telah tersimpan.`, 'success');
            } else {
                showToast(json.message || 'Login gagal.', 'error');
            }
        } catch (err) {
            showToast('Koneksi gagal: ' + err.message, 'error');
        }
    }

    // Endpoint Definitions
    const API_GROUPS = [
        {
            group: '1. Autentikasi Pengguna & Profil',
            icon: 'fa-user-lock',
            endpoints: [
                {
                    title: 'Pendaftaran Akun Baru',
                    desc: 'Daftar akun pelanggan baru. Otomatis mendapatkan bonus 100 poin loyalitas.',
                    method: 'POST',
                    path: '/api/auth/register',
                    auth: false,
                    body: {
                        name: 'Rudi Hermawan',
                        email: 'rudi_' + Math.floor(Math.random() * 1000) + '@gmail.com',
                        phone: '081234567899',
                        password: 'password123'
                    }
                },
                {
                    title: 'Login Pengguna / Admin',
                    desc: 'Login menggunakan email dan password untuk mendapatkan Bearer Token.',
                    method: 'POST',
                    path: '/api/auth/login',
                    auth: false,
                    body: {
                        email: 'budi@gmail.com',
                        password: 'password'
                    }
                },
                {
                    title: 'Ambil Profil Saya (Current User)',
                    desc: 'Mendapatkan data pengguna yang sedang login beserta alamat dan daftar wishlist.',
                    method: 'GET',
                    path: '/api/auth/me',
                    auth: true
                },
                {
                    title: 'Perbarui Profil',
                    desc: 'Mengubah nama, nomor telepon, atau foto profil.',
                    method: 'PUT',
                    path: '/api/auth/profile',
                    auth: true,
                    body: {
                        name: 'Budi Santoso Updated',
                        phone: '081234567890'
                    }
                },
                {
                    title: 'Logout',
                    desc: 'Menghapus token akses saat ini.',
                    method: 'POST',
                    path: '/api/auth/logout',
                    auth: true
                }
            ]
        },
        {
            group: '2. Katalog Produk Sparepart & Aksesoris',
            icon: 'fa-boxes-stacked',
            endpoints: [
                {
                    title: 'Daftar Produk (Filter & Pagination)',
                    desc: 'Mengambil daftar produk dengan filter kategori, pencarian, dan pengurutan.',
                    method: 'GET',
                    path: '/api/products?category=Semua&sort=Populer&per_page=6',
                    auth: false
                },
                {
                    title: 'Daftar Kategori Produk',
                    desc: 'Mendapatkan daftar semua kategori beserta jumlah item produk di dalamnya.',
                    method: 'GET',
                    path: '/api/products/categories',
                    auth: false
                },
                {
                    title: 'Produk Unggulan (Popular, New, Promo)',
                    desc: 'Mengambil produk terlaris, produk terbaru, dan produk berdiskon.',
                    method: 'GET',
                    path: '/api/products/featured',
                    auth: false
                },
                {
                    title: 'Detail Produk & Ulasan',
                    desc: 'Mengambil rincian produk, spesifikasi teknis, kecocokan mobil, ulasan, dan produk terkait.',
                    method: 'GET',
                    path: '/api/products/1',
                    auth: false
                },
                {
                    title: 'Kirim Ulasan Produk',
                    desc: 'Pelanggan memberikan rating bintang 1-5 dan ulasan komentar.',
                    method: 'POST',
                    path: '/api/products/1/reviews',
                    auth: true,
                    body: {
                        rating: 5,
                        comment: 'Produk original sangat memuaskan, pengiriman super kilat!'
                    }
                }
            ]
        },
        {
            group: '3. Layanan & Booking Servis Bengkel',
            icon: 'fa-screwdriver-wrench',
            endpoints: [
                {
                    title: 'Daftar Layanan Servis',
                    desc: 'Mengambil daftar semua paket servis bengkel, rincian pekerjaan, dan durasi.',
                    method: 'GET',
                    path: '/api/services',
                    auth: false
                },
                {
                    title: 'Kategori Layanan Servis',
                    desc: 'Kategori servis (Servis Rutin, Ganti Oli, Tune Up, AC, Rem, dll).',
                    method: 'GET',
                    path: '/api/services/categories',
                    auth: false
                },
                {
                    title: 'Cek Ketersediaan Jam & Pit Servis',
                    desc: 'Mengecek slot jam yang tersedia, sudah terbooking, penuh, atau di luar jam operasional per tanggal & layanan.',
                    method: 'GET',
                    path: '/api/services/availability?service_id=1',
                    auth: false
                },
                {
                    title: 'Detail Layanan Servis',
                    desc: 'Rincian paket servis tertentu beserta poin-poin pengerjaan.',
                    method: 'GET',
                    path: '/api/services/1',
                    auth: false
                },
                {
                    title: 'Buat Booking Servis Baru',
                    desc: 'Mengajukan booking servis kendaraan dengan tanggal, jam, dan data mobil.',
                    method: 'POST',
                    path: '/api/bookings',
                    auth: false,
                    body: {
                        service_id: 1,
                        booking_date: new Date(Date.now() + 86400000 * 2).toISOString().split('T')[0],
                        time_slot: '09:00 - 10:30',
                        vehicle_info: 'Toyota Avanza 1.3 G 2021 (B 2345 XYZ)',
                        notes: 'Keluhan rem berbunyi sedikit saat macet.'
                    }
                },
                {
                    title: 'Daftar Booking Saya / Admin',
                    desc: 'Melihat riwayat booking servis (user melihat miliknya, admin melihat semua).',
                    method: 'GET',
                    path: '/api/bookings',
                    auth: true
                },
                {
                    title: 'Update Status Booking',
                    desc: 'Admin mengubah status booking (Menunggu Konfirmasi, Dikonfirmasi, Sedang Dikerjakan, Selesai, Dibatalkan).',
                    method: 'PATCH',
                    path: '/api/bookings/1/status',
                    auth: true,
                    body: {
                        status: 'Dikonfirmasi'
                    }
                },
                {
                    title: 'Batalkan Booking Servis',
                    desc: 'Pelanggan atau admin membatalkan booking yang masih menunggu/dikonfirmasi agar slot pit tersedia lagi.',
                    method: 'PATCH',
                    path: '/api/bookings/1/cancel',
                    auth: true
                }
            ]
        },
        {
            group: '4. Transaksi & Checkout Pesanan',
            icon: 'fa-cart-shopping',
            endpoints: [
                {
                    title: 'Cek Kode Promo Diskon',
                    desc: 'Validasi voucher diskon (BENGKEL10, NEWUSER20, HEMAT50K, SERVIS15).',
                    method: 'POST',
                    path: '/api/promo/check',
                    auth: false,
                    body: {
                        code: 'BENGKEL10',
                        subtotal: 250000
                    }
                },
                {
                    title: 'Buat Pesanan Baru (Checkout)',
                    desc: 'Membuat order pembelian item sparepart, potong stok otomatis, dan hitung poin loyalitas.',
                    method: 'POST',
                    path: '/api/orders',
                    auth: false,
                    body: {
                        items: [
                            { product_id: 1, quantity: 2 },
                            { product_id: 5, quantity: 1 }
                        ],
                        shipping_method: 'Antar ke Lokasi',
                        shipping_cost: 15000,
                        payment_method: 'Bayar di Tempat (COD)',
                        shipping_address: 'Budi Santoso - Jl. Merdeka No. 45, Jakarta Pusat',
                        notes: 'Tolong packing ekstra bubble wrap ya.',
                        promo_code: 'BENGKEL10'
                    }
                },
                {
                    title: 'Daftar Pesanan (User / Admin)',
                    desc: 'Riwayat pesanan pelanggan atau daftar semua pesanan untuk admin.',
                    method: 'GET',
                    path: '/api/orders',
                    auth: true
                },
                {
                    title: 'Detail Pesanan',
                    desc: 'Melihat detail faktur dan item dari pesanan berdasarkan ID atau Order Number.',
                    method: 'GET',
                    path: '/api/orders/1',
                    auth: false
                },
                {
                    title: 'Update Status Pesanan (Admin)',
                    desc: 'Admin mengubah status pesanan (Menunggu Konfirmasi, Dikonfirmasi, Diproses, Siap Diambil, Selesai, Dibatalkan).',
                    method: 'PATCH',
                    path: '/api/orders/1/status',
                    auth: true,
                    body: {
                        status: 'Diproses'
                    }
                },
                {
                    title: 'Batalkan Pesanan',
                    desc: 'Membatalkan pesanan dan mengembalikan stok produk.',
                    method: 'PATCH',
                    path: '/api/orders/1/cancel',
                    auth: true
                }
            ]
        },
        {
            group: '5. Alamat Tersimpan & Wishlist',
            icon: 'fa-map-location-dot',
            endpoints: [
                {
                    title: 'Daftar Alamat Pengiriman',
                    desc: 'Melihat daftar alamat tersimpan user.',
                    method: 'GET',
                    path: '/api/addresses',
                    auth: true
                },
                {
                    title: 'Tambah Alamat Baru',
                    desc: 'Menyimpan alamat pengiriman baru.',
                    method: 'POST',
                    path: '/api/addresses',
                    auth: true,
                    body: {
                        label: 'Rumah Orang Tua',
                        recipient_name: 'Budi Santoso',
                        phone: '081234567890',
                        address: 'Jl. Melati No. 12',
                        city: 'Bekasi',
                        province: 'Jawa Barat',
                        postal_code: '17145',
                        is_default: false
                    }
                },
                {
                    title: 'Toggle Wishlist',
                    desc: 'Menambahkan atau menghapus produk dari wishlist favorit.',
                    method: 'POST',
                    path: '/api/wishlist/toggle',
                    auth: true,
                    body: {
                        product_id: 1
                    }
                },
                {
                    title: 'Daftar Wishlist Saya',
                    desc: 'Melihat seluruh produk favorit yang disimpan.',
                    method: 'GET',
                    path: '/api/wishlist',
                    auth: true
                }
            ]
        },
        {
            group: '6. Admin Panel API & Statistik',
            icon: 'fa-chart-pie',
            endpoints: [
                {
                    title: 'Statistik Dashboard Admin',
                    desc: 'Total pendapatan, total produk, pesanan, booking, dan user.',
                    method: 'GET',
                    path: '/api/admin/stats',
                    auth: true
                },
                {
                    title: 'Daftar Semua Pengguna Terdaftar',
                    desc: 'Daftar user beserta jumlah pesanan dan booking masing-masing.',
                    method: 'GET',
                    path: '/api/admin/users',
                    auth: true
                },
                {
                    title: 'Tambah Produk Baru (Admin)',
                    desc: 'Admin menambahkan produk sparepart baru ke katalog.',
                    method: 'POST',
                    path: '/api/admin/products',
                    auth: true,
                    body: {
                        name: 'Oli Mesin Mobil 1 ESP 5W-30',
                        price: 240000,
                        original_price: 280000,
                        category: 'Oli & Pelumas',
                        stock: 25,
                        brand: 'Mobil 1',
                        sku: 'MOB-ESP-5W30',
                        is_popular: true,
                        is_new: true,
                        description: 'Oli sintetis performa tinggi untuk perlindungan ekstra mesin turbo.',
                        image_url: '/images/products/shell-helix-ultra-1.webp'
                    }
                },
                {
                    title: 'Upload & Optimasi Gambar (Admin)',
                    desc: 'Unggah file gambar (JPG/PNG/WebP) dan konversi otomatis ke WebP lokal.',
                    method: 'POST',
                    path: '/api/admin/upload-image',
                    auth: true,
                    body: {
                        folder: 'products'
                    }
                },
                {
                    title: 'Update Stok Produk (Admin)',
                    desc: 'Admin memperbarui jumlah stok produk.',
                    method: 'PATCH',
                    path: '/api/admin/products/1/stock',
                    auth: true,
                    body: {
                        stock: 75
                    }
                }
            ]
        }
    ];

    function renderEndpoints() {
        const container = document.getElementById('api-endpoints-container');
        container.innerHTML = '';

        API_GROUPS.forEach((group, gIdx) => {
            const groupCard = document.createElement('div');
            groupCard.className = 'rounded-2xl bg-dark-card border border-dark-border overflow-hidden';

            let groupHtml = `
                <div class="px-6 py-4 bg-dark-card2/60 border-b border-dark-border flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-brand-500/10 text-brand-500 flex items-center justify-center text-sm">
                            <i class="fa-solid ${group.icon}"></i>
                        </div>
                        <h2 class="text-base sm:text-lg font-heading font-bold text-white">${group.group}</h2>
                    </div>
                    <span class="text-xs text-gray-400 font-medium">${group.endpoints.length} Endpoints</span>
                </div>
                <div class="divide-y divide-dark-border">
            `;

            group.endpoints.forEach((ep, epIdx) => {
                const uniqueId = `ep-${gIdx}-${epIdx}`;
                const methodColors = {
                    'GET': 'bg-blue-500/10 text-blue-400 border-blue-500/30',
                    'POST': 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
                    'PUT': 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                    'PATCH': 'bg-purple-500/10 text-purple-400 border-purple-500/30',
                    'DELETE': 'bg-rose-500/10 text-rose-400 border-rose-500/30'
                };

                const methodBadge = methodColors[ep.method] || 'bg-gray-500/10 text-gray-400';

                groupHtml += `
                    <div class="p-5 hover:bg-dark-card2/30 transition-colors">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 mb-3">
                            <div class="flex items-center gap-3 flex-wrap">
                                <span class="px-2.5 py-1 rounded-md text-xs font-mono font-bold border ${methodBadge}">
                                    ${ep.method}
                                </span>
                                <span class="font-mono text-sm text-gray-200 font-semibold break-all">${ep.path}</span>
                                ${ep.auth 
                                    ? '<span class="text-[11px] px-2 py-0.5 rounded bg-brand-500/10 text-brand-400 border border-brand-500/20 font-medium"><i class="fa-solid fa-lock text-[9px] mr-1"></i>Bearer Token</span>' 
                                    : '<span class="text-[11px] px-2 py-0.5 rounded bg-gray-500/10 text-gray-400 border border-gray-500/20">Publik</span>'
                                }
                            </div>
                            <button onclick="toggleEndpointConsole('${uniqueId}')" class="self-start lg:self-auto px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-dark-bg hover:bg-brand-500 hover:text-white border border-dark-border text-gray-300 transition-all flex items-center gap-1.5">
                                <i class="fa-solid fa-play text-[10px]"></i>
                                <span>Coba Endpoint</span>
                            </button>
                        </div>
                        <div class="text-sm font-semibold text-white mb-1">${ep.title}</div>
                        <div class="text-xs text-gray-400 mb-2">${ep.desc}</div>

                        <!-- Console Box (Hidden by default) -->
                        <div id="${uniqueId}-console" class="hidden mt-4 pt-4 border-t border-dark-border/60">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="text-xs font-bold text-gray-300">Request URL & Parameters</span>
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" id="${uniqueId}-url" value="${ep.path}" class="w-full bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-xs font-mono text-gray-200 focus:outline-none focus:border-brand-500">
                                    </div>

                                    ${ep.body ? `
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-xs font-bold text-gray-300">Request Body (JSON)</span>
                                        </div>
                                        <textarea id="${uniqueId}-body" rows="6" class="w-full bg-dark-bg border border-dark-border rounded-lg p-3 text-xs font-mono text-emerald-400 focus:outline-none focus:border-brand-500">${JSON.stringify(ep.body, null, 2)}</textarea>
                                    ` : ''}

                                    <div class="mt-3">
                                        <button onclick="executeApiCall('${uniqueId}', '${ep.method}', ${ep.auth})" id="${uniqueId}-btn" class="w-full py-2.5 rounded-xl font-semibold text-xs gradient-brand text-white shadow-lg shadow-brand-500/20 hover:opacity-95 transition-all flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-paper-plane"></i>
                                            <span>Kirim Permintaan (Send Request)</span>
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="text-xs font-bold text-gray-300">Server Response</span>
                                        <span id="${uniqueId}-status" class="text-xs font-mono text-gray-500">Menunggu request...</span>
                                    </div>
                                    <pre id="${uniqueId}-response" class="w-full h-56 bg-dark-bg border border-dark-border rounded-lg p-3 text-xs font-mono text-gray-400 overflow-auto">Klik "Kirim Permintaan" untuk menguji endpoint ini secara langsung.</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            groupHtml += '</div>';
            groupCard.innerHTML = groupHtml;
            container.appendChild(groupCard);
        });
    }

    function toggleEndpointConsole(id) {
        const consoleEl = document.getElementById(`${id}-console`);
        consoleEl.classList.toggle('hidden');
    }

    async function executeApiCall(id, method, isAuth) {
        const urlInput = document.getElementById(`${id}-url`);
        const bodyInput = document.getElementById(`${id}-body`);
        const statusEl = document.getElementById(`${id}-status`);
        const responseEl = document.getElementById(`${id}-response`);
        const btn = document.getElementById(`${id}-btn`);

        const token = tokenInput.value.trim();

        if (isAuth && !token) {
            showToast('Endpoint ini memerlukan autentikasi. Silakan klik "Login Demo" di atas.', 'error');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';
        statusEl.innerHTML = '<span class="text-gray-400">Loading...</span>';
        responseEl.textContent = 'Menghubungi server...';

        const startTime = performance.now();

        try {
            const headers = {
                'Accept': 'application/json'
            };

            if (token) {
                headers['Authorization'] = `Bearer ${token}`;
            }

            let options = {
                method: method,
                headers: headers
            };

            if (['POST', 'PUT', 'PATCH'].includes(method) && bodyInput) {
                headers['Content-Type'] = 'application/json';
                options.body = bodyInput.value;
            }

            const url = urlInput.value;
            const res = await fetch(url, options);
            const duration = Math.round(performance.now() - startTime);

            const json = await res.json();

            const statusClass = res.ok ? 'text-emerald-400' : 'text-rose-400';
            statusEl.innerHTML = `<span class="${statusClass} font-bold">${res.status} ${res.statusText || ''}</span> · <span class="text-gray-400">${duration}ms</span>`;

            responseEl.className = `w-full h-56 bg-dark-bg border ${res.ok ? 'border-emerald-500/30' : 'border-rose-500/30'} rounded-lg p-3 text-xs font-mono text-gray-200 overflow-auto`;
            responseEl.textContent = JSON.stringify(json, null, 2);

            showToast(`Response ${res.status} diterima (${duration}ms)`, res.ok ? 'success' : 'error');
        } catch (err) {
            statusEl.innerHTML = '<span class="text-rose-400 font-bold">Network Error</span>';
            responseEl.textContent = 'Error: ' + err.message;
            showToast('Request gagal: ' + err.message, 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Kirim Permintaan (Send Request)';
        }
    }

    renderEndpoints();
</script>
@endpush
@endsection
