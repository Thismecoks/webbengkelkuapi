@extends('layouts.app')

@section('title', 'BengkelKu - Solusi Otomotif Terpercaya')

@section('content')
<!-- Header Navbar -->
<header class="sticky top-0 z-40 bg-dark-bg/95 backdrop-blur-md border-b border-dark-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-3 flex-shrink-0 group">
            <div class="w-11 h-11 rounded-2xl gradient-brand flex items-center justify-center text-white shadow-lg shadow-brand-500/25 group-hover:scale-105 transition-transform">
                <i class="fa-solid fa-car-wrench text-xl"></i>
            </div>
            <div>
                <span class="font-heading font-extrabold text-2xl text-white tracking-tight">Bengkel<span class="text-brand-500">Ku</span></span>
                <span class="hidden sm:block text-[11px] text-gray-400 -mt-1 font-medium">Solusi Otomotif Terpercaya</span>
            </div>
        </a>

        <!-- Live Search Bar -->
        <div class="flex-1 max-w-lg hidden md:block relative">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" id="global-search-input" placeholder="Cari oli, ban, filter, aki, kampas rem..." class="w-full bg-dark-card border border-dark-border hover:border-gray-600 focus:border-brand-500 rounded-full pl-11 pr-10 py-2.5 text-sm text-gray-200 placeholder-gray-500 focus:outline-none transition-all shadow-inner">
                <button id="search-clear-btn" class="hidden absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Navigation Actions -->
        <div class="flex items-center gap-2 sm:gap-3">
            <a href="/docs" class="hidden lg:flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-dark-card hover:bg-dark-card2 border border-dark-border text-gray-300 hover:text-white transition-all">
                <i class="fa-solid fa-code text-brand-500"></i>
                <span>API Docs</span>
            </a>

            <!-- Wishlist Button -->
            <button onclick="openWishlistModal()" class="relative p-2.5 rounded-xl bg-dark-card hover:bg-dark-card2 border border-dark-border text-gray-300 hover:text-brand-500 transition-all" title="Wishlist">
                <i class="fa-regular fa-heart text-lg"></i>
                <span id="wishlist-badge" class="hidden absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-brand-500 text-white text-[10px] font-bold flex items-center justify-center">0</span>
            </button>

            <!-- Cart Button -->
            <button onclick="openCartDrawer()" class="relative p-2.5 rounded-xl bg-dark-card hover:bg-dark-card2 border border-dark-border text-gray-300 hover:text-brand-500 transition-all" title="Keranjang">
                <i class="fa-solid fa-cart-shopping text-lg"></i>
                <span id="cart-badge" class="hidden absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full gradient-brand text-white text-[10px] font-bold flex items-center justify-center shadow-md">0</span>
            </button>

            <!-- Notifications Dropdown -->
            <div class="relative">
                <button onclick="toggleNotifications()" class="relative p-2.5 rounded-xl bg-dark-card hover:bg-dark-card2 border border-dark-border text-gray-300 hover:text-brand-500 transition-all" title="Notifikasi">
                    <i class="fa-regular fa-bell text-lg"></i>
                    <span id="notif-badge" class="hidden absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                </button>

                <!-- Notifications Dropdown Panel -->
                <div id="notif-dropdown" class="hidden absolute right-0 mt-3 w-80 sm:w-96 rounded-2xl bg-dark-card border border-dark-border shadow-2xl p-4 z-50">
                    <div class="flex items-center justify-between pb-3 border-b border-dark-border">
                        <span class="font-heading font-bold text-sm text-white">Notifikasi</span>
                        <button onclick="markAllNotificationsRead()" class="text-[11px] text-brand-500 hover:underline font-semibold">Tandai Sudah Dibaca</button>
                    </div>
                    <div id="notif-list" class="max-h-72 overflow-y-auto divide-y divide-dark-border/60 py-1">
                        <!-- Loaded dynamically -->
                    </div>
                </div>
            </div>

            <!-- User Auth Profile -->
            <div id="user-nav-container">
                <!-- If guest: Login button. If authenticated: Avatar & menu -->
            </div>
        </div>
    </div>
</header>

<main class="flex-1 pb-20">
    <!-- Hero Banner Carousel -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-4">
        <div class="relative rounded-3xl overflow-hidden border border-dark-border bg-dark-card shadow-2xl">
            <!-- Carousel Slides -->
            <div id="hero-slider" class="relative h-64 sm:h-80 md:h-96 w-full overflow-hidden">
                <!-- Slides injected via JS -->
            </div>

            <!-- Controls -->
            <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-dark-bg/60 hover:bg-dark-bg text-white border border-dark-border flex items-center justify-center transition-all backdrop-blur-md">
                <i class="fa-solid fa-chevron-left text-sm"></i>
            </button>
            <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-dark-bg/60 hover:bg-dark-bg text-white border border-dark-border flex items-center justify-center transition-all backdrop-blur-md">
                <i class="fa-solid fa-chevron-right text-sm"></i>
            </button>

            <!-- Indicators -->
            <div id="hero-indicators" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2"></div>
        </div>

        <!-- Trust Badges Bar -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mt-6">
            <div class="p-4 rounded-2xl bg-dark-card border border-dark-border flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-brand-500/10 text-brand-500 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-shield-check"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sm text-white">100% Original</h4>
                    <p class="text-xs text-gray-400">Sparepart resmi terverifikasi</p>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-dark-card border border-dark-border flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sm text-white">Booking Mudah</h4>
                    <p class="text-xs text-gray-400">Pilih jam tanpa antri lama</p>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-dark-card border border-dark-border flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sm text-white">Antar ke Rumah</h4>
                    <p class="text-xs text-gray-400">Pengiriman cepat 1-2 jam</p>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-dark-card border border-dark-border flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sm text-white">Mekanik Handal</h4>
                    <p class="text-xs text-gray-400">Teknisi otomotif berpengalaman</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Navigation Anchor Tabs -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between gap-4 border-b border-dark-border pb-4">
            <div class="flex items-center gap-2 sm:gap-4 overflow-x-auto pb-1 no-scrollbar">
                <button onclick="scrollToSection('catalog-section')" class="px-5 py-2.5 rounded-full font-heading font-bold text-xs sm:text-sm bg-brand-500 text-white shadow-lg shadow-brand-500/25 flex items-center gap-2 flex-shrink-0">
                    <i class="fa-solid fa-box-open"></i>
                    <span>Katalog Sparepart</span>
                </button>
                <button onclick="scrollToSection('services-section')" class="px-5 py-2.5 rounded-full font-heading font-bold text-xs sm:text-sm bg-dark-card hover:bg-dark-card2 border border-dark-border text-gray-300 hover:text-white transition-all flex items-center gap-2 flex-shrink-0">
                    <i class="fa-solid fa-screwdriver-wrench text-brand-500"></i>
                    <span>Layanan & Servis</span>
                </button>
                <button onclick="openBookingWizard()" class="px-5 py-2.5 rounded-full font-heading font-bold text-xs sm:text-sm bg-dark-card hover:bg-dark-card2 border border-dark-border text-emerald-400 hover:text-emerald-300 transition-all flex items-center gap-2 flex-shrink-0">
                    <i class="fa-regular fa-calendar-plus"></i>
                    <span>Booking Sekarang</span>
                </button>
            </div>

            <!-- Admin Shortcut Button (Shows only if logged in as admin) -->
            <button id="admin-panel-shortcut" onclick="openAdminPanel()" class="hidden px-4 py-2.5 rounded-full text-xs sm:text-sm font-bold bg-purple-500/20 text-purple-300 border border-purple-500/40 hover:bg-purple-500 hover:text-white transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Panel Admin</span>
            </button>
        </div>
    </section>

    <!-- Category Filter Chips -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-2 no-scrollbar" id="category-chips-container">
            <!-- Injected via JS -->
        </div>
    </section>

    <!-- Product Catalog Section -->
    <section id="catalog-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-heading font-extrabold text-white flex items-center gap-2.5">
                    <span>Sparepart & Aksesoris Pilihan</span>
                    <span id="product-count-badge" class="text-xs px-2.5 py-0.5 rounded-full bg-dark-card border border-dark-border text-gray-400 font-semibold">Memuat...</span>
                </h2>
                <p class="text-xs sm:text-sm text-gray-400">Komponen berkualitas untuk menjaga performa optimal kendaraan Anda</p>
            </div>

            <!-- Sorting & Filter Options -->
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-400 hidden sm:inline">Urutkan:</span>
                <select id="product-sort-select" onchange="onSortChange(this.value)" class="bg-dark-card border border-dark-border text-gray-200 text-xs sm:text-sm rounded-xl px-3 py-2 focus:outline-none focus:border-brand-500">
                    <option value="Populer">Paling Populer</option>
                    <option value="Terbaru">Produk Terbaru</option>
                    <option value="Harga Terendah">Harga: Rendah ke Tinggi</option>
                    <option value="Harga Tertinggi">Harga: Tinggi ke Rendah</option>
                    <option value="Rating Tertinggi">Rating Tertinggi</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div id="products-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <!-- Product cards injected via JS -->
        </div>

        <!-- Empty Products State -->
        <div id="products-empty-state" class="hidden text-center py-16 bg-dark-card rounded-2xl border border-dark-border my-6">
            <div class="w-16 h-16 rounded-full bg-dark-card2 border border-dark-border flex items-center justify-center text-2xl text-gray-500 mx-auto mb-3">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <h3 class="font-heading font-bold text-lg text-white mb-1">Produk Tidak Ditemukan</h3>
            <p class="text-xs sm:text-sm text-gray-400 max-w-sm mx-auto mb-4">Coba cari dengan kata kunci lain atau pilih kategori yang berbeda.</p>
            <button onclick="resetFilters()" class="px-4 py-2 rounded-xl text-xs font-semibold gradient-brand text-white shadow-lg shadow-brand-500/20">Reset Filter</button>
        </div>
    </section>

    <!-- Workshop Services Section -->
    <section id="services-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 mt-6 border-t border-dark-border">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/10 text-brand-400 text-xs font-semibold mb-2 border border-brand-500/20">
                    <i class="fa-solid fa-wrench"></i> Servis Profesional
                </div>
                <h2 class="text-xl sm:text-3xl font-heading font-extrabold text-white">
                    Layanan Bengkel & Perawatan
                </h2>
                <p class="text-xs sm:text-sm text-gray-400">Dikerjakan oleh teknisi bersertifikasi dengan alat modern dan garansi pengerjaan</p>
            </div>

            <button onclick="openBookingWizard()" class="px-5 py-2.5 rounded-xl font-heading font-bold text-sm gradient-brand text-white shadow-xl shadow-brand-500/20 hover:scale-105 transition-all flex items-center gap-2 self-start sm:self-auto">
                <i class="fa-regular fa-calendar-check"></i>
                <span>Booking Servis Online</span>
            </button>
        </div>

        <!-- Services Cards Grid -->
        <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Service cards injected via JS -->
        </div>
    </section>
</main>

<!-- Footer -->
<footer class="bg-dark-card border-t border-dark-border pt-12 pb-8 text-gray-400 text-xs sm:text-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
            <!-- Brand Info -->
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl gradient-brand flex items-center justify-center text-white">
                        <i class="fa-solid fa-car-wrench"></i>
                    </div>
                    <span class="font-heading font-extrabold text-2xl text-white">Bengkel<span class="text-brand-500">Ku</span></span>
                </div>
                <p class="text-gray-400 max-w-md text-xs sm:text-sm leading-relaxed mb-4">
                    Pusat belanja sparepart mobil terlengkap dan layanan booking servis otomotif terpercaya. Mengedepankan transparansi biaya, kecepatan, dan kepuasan pelanggan.
                </p>
                <div class="flex items-center gap-3 text-white text-base">
                    <a href="#" class="w-9 h-9 rounded-lg bg-dark-card2 border border-dark-border flex items-center justify-center hover:text-brand-500 hover:border-brand-500 transition-colors"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-dark-card2 border border-dark-border flex items-center justify-center hover:text-brand-500 hover:border-brand-500 transition-colors"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-dark-card2 border border-dark-border flex items-center justify-center hover:text-brand-500 hover:border-brand-500 transition-colors"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-dark-card2 border border-dark-border flex items-center justify-center hover:text-brand-500 hover:border-brand-500 transition-colors"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <!-- Jam Operasional -->
            <div>
                <h4 class="font-heading font-bold text-white text-sm mb-3">Jam Operasional</h4>
                <ul class="space-y-2 text-xs">
                    <li class="flex justify-between"><span class="text-gray-400">Senin - Jumat:</span> <span class="text-gray-200 font-semibold">08:00 - 18:00</span></li>
                    <li class="flex justify-between"><span class="text-gray-400">Sabtu:</span> <span class="text-gray-200 font-semibold">08:00 - 17:00</span></li>
                    <li class="flex justify-between"><span class="text-gray-400">Minggu / Libur:</span> <span class="text-brand-500 font-semibold">09:00 - 15:00</span></li>
                </ul>
            </div>

            <!-- Kontak & Alamat -->
            <div>
                <h4 class="font-heading font-bold text-white text-sm mb-3">Bengkel Pusat</h4>
                <p class="text-xs text-gray-400 leading-relaxed mb-3">
                    Jl. Jenderal Sudirman No. 88, Menteng, Jakarta Pusat, DKI Jakarta 10310
                </p>
                <div class="text-xs space-y-1">
                    <div><i class="fa-solid fa-phone text-brand-500 mr-2"></i> +62 812-3456-7890</div>
                    <div><i class="fa-solid fa-envelope text-brand-500 mr-2"></i> support@bengkelku.com</div>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-dark-border flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div>&copy; 2026 PT BengkelKu Mandiri Indonesia. Hak Cipta Dilindungi Undang-Undang.</div>
            <div class="flex items-center gap-4">
                <a href="/docs" class="text-gray-400 hover:text-brand-500 transition-colors">Dokumentasi API</a>
                <span class="text-gray-600">·</span>
                <a href="javascript:void(0)" onclick="openAuthModal('login')" class="text-gray-400 hover:text-brand-500 transition-colors">Portal Staf / Admin</a>
                <span class="text-gray-600">·</span>
                <span class="text-gray-500">v1.0 Production</span>
            </div>
        </div>
    </div>
</footer>

<!-- ========================================================================= -->
<!-- MODALS & DRAWERS CONTAINER                                                -->
<!-- ========================================================================= -->

<!-- Cart Slide-over Drawer -->
<div id="cart-drawer-backdrop" onclick="closeCartDrawer()" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-50 transition-opacity"></div>
<div id="cart-drawer" class="fixed top-0 right-0 h-full w-full max-w-md bg-dark-card border-l border-dark-border z-50 transform translate-x-full transition-transform duration-300 flex flex-col shadow-2xl">
    <!-- Cart Header -->
    <div class="p-5 border-b border-dark-border flex items-center justify-between">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-cart-shopping text-brand-500 text-lg"></i>
            <h3 class="font-heading font-bold text-lg text-white">Keranjang Belanja</h3>
            <span id="cart-drawer-count" class="text-xs px-2 py-0.5 rounded-full bg-dark-card2 text-gray-300 font-bold">0</span>
        </div>
        <button onclick="closeCartDrawer()" class="w-8 h-8 rounded-lg bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Cart Item List -->
    <div id="cart-items-container" class="flex-1 overflow-y-auto p-5 space-y-4 divide-y divide-dark-border/50">
        <!-- Rendered via JS -->
    </div>

    <!-- Cart Summary & Checkout -->
    <div class="p-5 bg-dark-card2/80 border-t border-dark-border space-y-4">
        <!-- Promo Coupon Code -->
        <div class="flex gap-2">
            <input type="text" id="cart-promo-input" placeholder="Kode Promo (BENGKEL10)" class="flex-1 bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2 text-xs uppercase font-mono text-gray-200 focus:outline-none focus:border-brand-500">
            <button onclick="applyCartPromo()" class="px-4 py-2 rounded-xl text-xs font-bold bg-dark-bg hover:bg-brand-500 hover:text-white border border-dark-border text-gray-200 transition-all">
                Terapkan
            </button>
        </div>
        <div id="promo-applied-info" class="hidden text-xs text-emerald-400 flex items-center justify-between bg-emerald-500/10 border border-emerald-500/20 px-3 py-2 rounded-lg">
            <span id="promo-name">Promo diterapkan</span>
            <button onclick="removeCartPromo()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Breakdown -->
        <div class="space-y-1.5 text-xs text-gray-400">
            <div class="flex justify-between">
                <span>Subtotal Item:</span>
                <span id="cart-subtotal" class="font-semibold text-gray-200">Rp 0</span>
            </div>
            <div class="flex justify-between text-emerald-400" id="cart-discount-row">
                <span>Diskon Promo:</span>
                <span id="cart-discount">- Rp 0</span>
            </div>
            <div class="flex justify-between text-sm font-bold text-white pt-2 border-t border-dark-border">
                <span>Total Estimasi:</span>
                <span id="cart-total" class="text-brand-500 font-heading text-lg">Rp 0</span>
            </div>
        </div>

        <button onclick="proceedToCheckout()" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm gradient-brand text-white shadow-lg shadow-brand-500/25 hover:opacity-95 transition-all flex items-center justify-center gap-2">
            <span>Lanjut ke Pembayaran</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </button>
    </div>
</div>

<!-- Product Detail Modal -->
<div id="product-detail-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-md p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-3xl rounded-3xl bg-dark-card border border-dark-border shadow-2xl overflow-hidden my-4 sm:my-8" id="product-detail-content">
        <!-- Rendered via JS -->
    </div>
</div>

<!-- Service Booking Wizard Modal -->
<div id="booking-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-md p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-xl rounded-3xl bg-dark-card border border-dark-border shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-dark-border mb-6">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-brand-500/10 text-brand-500 flex items-center justify-center">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-white">Booking Servis Online</h3>
                    <p class="text-xs text-gray-400">Pilih waktu kedatangan tanpa perlu antre di bengkel</p>
                </div>
            </div>
            <button onclick="closeBookingWizard()" class="w-8 h-8 rounded-lg bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="booking-form" onsubmit="submitServiceBooking(event)" class="space-y-4">
            <!-- Select Service -->
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Pilih Paket Layanan Servis</label>
                <select id="booking-service-select" required class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-sm text-gray-200 focus:outline-none focus:border-brand-500">
                    <!-- Populated dynamically -->
                </select>
            </div>

            <!-- Booking Date & Time Slot -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-300 mb-1.5">Tanggal Servis</label>
                    <input type="date" id="booking-date" required class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-sm text-gray-200 focus:outline-none focus:border-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-300 mb-1.5">Slot Waktu</label>
                    <select id="booking-time-slot" required class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-sm text-gray-200 focus:outline-none focus:border-brand-500">
                        <option value="09:00 - 10:30">09:00 - 10:30 (Pagi)</option>
                        <option value="10:30 - 12:00">10:30 - 12:00 (Siang)</option>
                        <option value="13:00 - 15:00">13:00 - 15:00 (Siang)</option>
                        <option value="15:00 - 17:00">15:00 - 17:00 (Sore)</option>
                    </select>
                </div>
            </div>

            <!-- Vehicle Info -->
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Informasi Kendaraan (Mobil/Motor)</label>
                <input type="text" id="booking-vehicle" required placeholder="Contoh: Toyota Avanza 2021 (B 1234 XYZ)" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-sm text-gray-200 focus:outline-none focus:border-brand-500">
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Keluhan atau Catatan Tambahan (Opsional)</label>
                <textarea id="booking-notes" rows="3" placeholder="Contoh: Rem belakang berbunyi, sekalian cek filter udara..." class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-sm text-gray-200 focus:outline-none focus:border-brand-500"></textarea>
            </div>

            <!-- Total Price Preview -->
            <div class="p-3.5 rounded-xl bg-dark-card2 border border-dark-border flex items-center justify-between">
                <span class="text-xs text-gray-400">Estimasi Biaya Servis:</span>
                <span id="booking-price-preview" class="font-heading font-extrabold text-base text-brand-500">Rp 0</span>
            </div>

            <button type="submit" id="booking-submit-btn" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm gradient-brand text-white shadow-xl shadow-brand-500/20 hover:opacity-95 transition-all">
                Konfirmasi & Kirim Booking
            </button>
        </form>
    </div>
</div>

<!-- Checkout Modal -->
<div id="checkout-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-md p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-2xl rounded-3xl bg-dark-card border border-dark-border shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-dark-border mb-6">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-brand-500/10 text-brand-500 flex items-center justify-center">
                    <i class="fa-solid fa-credit-card text-lg"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-white">Konfirmasi & Pembayaran</h3>
                    <p class="text-xs text-gray-400">Pilih alamat pengiriman dan metode pembayaran</p>
                </div>
            </div>
            <button onclick="closeCheckoutModal()" class="w-8 h-8 rounded-lg bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="checkout-form" onsubmit="submitCheckoutOrder(event)" class="space-y-4">
            <!-- Shipping Address -->
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Alamat Pengiriman</label>
                <div id="checkout-address-select-container" class="mb-2">
                    <!-- Populated if logged in with saved addresses -->
                </div>
                <textarea id="checkout-address-text" required rows="2" placeholder="Masukkan alamat lengkap pengiriman, kota, patokan..." class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-xs text-gray-200 focus:outline-none focus:border-brand-500"></textarea>
            </div>

            <!-- Shipping Method -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <label class="relative p-3 rounded-xl border border-dark-border bg-dark-bg hover:border-brand-500/50 cursor-pointer transition-all flex flex-col justify-between">
                    <input type="radio" name="checkout_shipping" value="Ambil Sendiri" data-cost="0" checked onchange="updateCheckoutTotals()" class="accent-brand-500 mb-2">
                    <span class="text-xs font-bold text-white">Ambil Sendiri</span>
                    <span class="text-[11px] text-gray-400">Gratis (Di Bengkel)</span>
                    <span class="text-xs font-semibold text-emerald-400 mt-1">Rp 0</span>
                </label>

                <label class="relative p-3 rounded-xl border border-dark-border bg-dark-bg hover:border-brand-500/50 cursor-pointer transition-all flex flex-col justify-between">
                    <input type="radio" name="checkout_shipping" value="Antar ke Lokasi" data-cost="15000" onchange="updateCheckoutTotals()" class="accent-brand-500 mb-2">
                    <span class="text-xs font-bold text-white">Antar ke Lokasi</span>
                    <span class="text-[11px] text-gray-400">1-2 Jam Cepat</span>
                    <span class="text-xs font-semibold text-brand-400 mt-1">Rp 15.000</span>
                </label>

                <label class="relative p-3 rounded-xl border border-dark-border bg-dark-bg hover:border-brand-500/50 cursor-pointer transition-all flex flex-col justify-between">
                    <input type="radio" name="checkout_shipping" value="Pengiriman Reguler" data-cost="10000" onchange="updateCheckoutTotals()" class="accent-brand-500 mb-2">
                    <span class="text-xs font-bold text-white">Reguler</span>
                    <span class="text-[11px] text-gray-400">1-3 Hari Kerja</span>
                    <span class="text-xs font-semibold text-brand-400 mt-1">Rp 10.000</span>
                </label>
            </div>

            <!-- Payment Method -->
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Metode Pembayaran</label>
                <select id="checkout-payment-method" required class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-sm text-gray-200 focus:outline-none focus:border-brand-500">
                    <option value="Bayar di Tempat (COD)">Bayar di Tempat (COD)</option>
                    <option value="Transfer Bank">Transfer Bank (BCA / Mandiri / BRI / BNI)</option>
                    <option value="Dompet Digital">Dompet Digital (QRIS / GoPay / OVO / ShopeePay)</option>
                </select>
            </div>

            <!-- Order Notes -->
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Catatan Pesanan (Opsional)</label>
                <input type="text" id="checkout-notes" placeholder="Contoh: Tolong titipkan di pos satpam..." class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2 text-xs text-gray-200 focus:outline-none focus:border-brand-500">
            </div>

            <!-- Total Review -->
            <div class="p-4 rounded-xl bg-dark-card2 border border-dark-border space-y-2 text-xs text-gray-400">
                <div class="flex justify-between">
                    <span>Subtotal Barang:</span>
                    <span id="checkout-subtotal" class="font-semibold text-gray-200">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span>Biaya Pengiriman:</span>
                    <span id="checkout-shipping-cost" class="font-semibold text-gray-200">Rp 0</span>
                </div>
                <div class="flex justify-between text-emerald-400" id="checkout-discount-row">
                    <span>Diskon Promo:</span>
                    <span id="checkout-discount">- Rp 0</span>
                </div>
                <div class="flex justify-between text-sm font-bold text-white pt-2 border-t border-dark-border">
                    <span>Total Pembayaran:</span>
                    <span id="checkout-total" class="font-heading text-lg text-brand-500">Rp 0</span>
                </div>
            </div>

            <button type="submit" id="checkout-submit-btn" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm gradient-brand text-white shadow-xl shadow-brand-500/25 hover:opacity-95 transition-all">
                Bayar & Pesan Sekarang
            </button>
        </form>
    </div>
</div>

<!-- Order Success Modal -->
<div id="order-success-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-md">
    <div class="relative w-full max-w-md rounded-3xl bg-dark-card border border-dark-border shadow-2xl p-6 sm:p-8 text-center">
        <div class="w-16 h-16 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 flex items-center justify-center text-3xl mx-auto mb-4">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h3 class="font-heading font-extrabold text-2xl text-white mb-1">Pesanan Berhasil!</h3>
        <p class="text-xs text-gray-400 mb-4">Terima kasih telah berbelanja di BengkelKu. Pesanan Anda sedang kami siapkan.</p>
        
        <div class="p-4 rounded-2xl bg-dark-card2 border border-dark-border mb-6 text-left space-y-2 text-xs">
            <div class="flex justify-between">
                <span class="text-gray-400">Nomor Pesanan:</span>
                <span id="success-order-num" class="font-mono font-bold text-brand-500 text-sm">#BK...</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Metode Bayar:</span>
                <span id="success-order-pay" class="text-gray-200 font-semibold">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Total Tagihan:</span>
                <span id="success-order-total" class="text-white font-bold text-sm">-</span>
            </div>
        </div>

        <div class="flex flex-col gap-2.5">
            <button onclick="closeOrderSuccessModal(); openUserPortal('orders');" class="w-full py-3 rounded-xl font-bold text-xs gradient-brand text-white shadow-lg shadow-brand-500/25">
                Lihat Riwayat Pesanan Saya
            </button>
            <button onclick="closeOrderSuccessModal()" class="w-full py-2.5 rounded-xl text-xs font-semibold bg-dark-card2 text-gray-400 hover:text-white border border-dark-border">
                Lanjut Belanja
            </button>
        </div>
    </div>
</div>

<!-- Wishlist Modal -->
<div id="wishlist-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-md p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-2xl rounded-3xl bg-dark-card border border-dark-border shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-dark-border mb-6">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-brand-500/10 text-brand-500 flex items-center justify-center">
                    <i class="fa-solid fa-heart text-lg"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-lg text-white">Daftar Wishlist Favorit</h3>
                    <p class="text-xs text-gray-400">Produk-produk pilihan yang Anda simpan</p>
                </div>
            </div>
            <button onclick="closeWishlistModal()" class="w-8 h-8 rounded-lg bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div id="wishlist-items-container" class="space-y-3 max-h-96 overflow-y-auto divide-y divide-dark-border/50">
            <!-- Injected via JS -->
        </div>
    </div>
</div>

<!-- Auth Modal (Login & Register) -->
<div id="auth-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/85 backdrop-blur-md p-4 flex justify-center items-start sm:items-center">
    <div class="relative w-full max-w-md rounded-3xl bg-dark-card border border-dark-border shadow-2xl p-6 sm:p-8 my-auto sm:my-8 animate-fade-in">
        <button onclick="closeAuthModal()" class="absolute right-5 top-5 w-8 h-8 rounded-lg bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center transition-colors">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Modal Header -->
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-2xl gradient-brand flex items-center justify-center text-white mx-auto mb-3 shadow-lg shadow-brand-500/25">
                <i class="fa-solid fa-user-lock text-xl"></i>
            </div>
            <h3 class="font-heading font-extrabold text-xl text-white">Akun Pelanggan BengkelKu</h3>
            <p class="text-xs text-gray-400 mt-1">Masuk untuk melihat riwayat servis, transaksi, dan poin loyalitas</p>
        </div>

        <div class="flex items-center gap-2 mb-6 border-b border-dark-border pb-3">
            <button id="tab-btn-login" onclick="switchAuthTab('login')" class="flex-1 py-2 font-heading font-bold text-sm text-brand-500 border-b-2 border-brand-500 transition-colors">
                Masuk
            </button>
            <button id="tab-btn-register" onclick="switchAuthTab('register')" class="flex-1 py-2 font-heading font-bold text-sm text-gray-400 border-b-2 border-transparent hover:text-gray-200 transition-colors">
                Daftar Baru
            </button>
        </div>

        <!-- Login Form -->
        <form id="login-form" onsubmit="handleLoginSubmit(event)" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Alamat Email</label>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                    <input type="email" id="login-email" required placeholder="nama@email.com" class="w-full bg-dark-bg border border-dark-border rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-gray-200 placeholder-gray-500 focus:outline-none focus:border-brand-500 transition-colors">
                </div>
            </div>
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold text-gray-300">Kata Sandi</label>
                    <a href="javascript:void(0)" onclick="showToast('Silakan hubungi WhatsApp Layanan Pelanggan di +62 812-3456-7890 untuk bantuan reset kata sandi.', 'info')" class="text-[11px] text-brand-500 hover:underline font-medium">Lupa sandi?</a>
                </div>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                    <input type="password" id="login-password" required placeholder="••••••••" class="w-full bg-dark-bg border border-dark-border rounded-xl pl-9 pr-10 py-2.5 text-sm text-gray-200 placeholder-gray-500 focus:outline-none focus:border-brand-500 transition-colors">
                    <button type="button" onclick="togglePasswordVisibility('login-password', this)" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300" title="Tampilkan sandi">
                        <i class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-gray-400 pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" id="remember-me" checked class="rounded border-dark-border text-brand-500 focus:ring-0 bg-dark-bg">
                    <span>Ingat Saya</span>
                </label>
                <span class="text-[11px] text-gray-500 flex items-center gap-1"><i class="fa-solid fa-shield-halved text-emerald-400"></i> Terenkripsi SSL</span>
            </div>

            <button type="submit" id="login-submit-btn" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm gradient-brand text-white shadow-xl shadow-brand-500/25 hover:opacity-95 transition-all mt-2">
                Masuk ke Akun
            </button>

            <div class="text-center pt-2">
                <p class="text-xs text-gray-400">
                    Belum memiliki akun? 
                    <button type="button" onclick="switchAuthTab('register')" class="text-brand-500 hover:underline font-bold ml-1">
                        Daftar sekarang
                    </button>
                </p>
            </div>
        </form>

        <!-- Register Form -->
        <form id="register-form" onsubmit="handleRegisterSubmit(event)" class="hidden space-y-4">
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Nama Lengkap</label>
                <div class="relative">
                    <i class="fa-solid fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                    <input type="text" id="reg-name" required placeholder="Nama lengkap Anda" class="w-full bg-dark-bg border border-dark-border rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-gray-200 placeholder-gray-500 focus:outline-none focus:border-brand-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Alamat Email</label>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                    <input type="email" id="reg-email" required placeholder="nama@email.com" class="w-full bg-dark-bg border border-dark-border rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-gray-200 placeholder-gray-500 focus:outline-none focus:border-brand-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Nomor Handphone (WhatsApp)</label>
                <div class="relative">
                    <i class="fa-solid fa-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                    <input type="tel" id="reg-phone" required placeholder="081234567890" class="w-full bg-dark-bg border border-dark-border rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-gray-200 placeholder-gray-500 focus:outline-none focus:border-brand-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                    <input type="password" id="reg-password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full bg-dark-bg border border-dark-border rounded-xl pl-9 pr-10 py-2.5 text-sm text-gray-200 placeholder-gray-500 focus:outline-none focus:border-brand-500">
                    <button type="button" onclick="togglePasswordVisibility('reg-password', this)" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-300" title="Tampilkan sandi">
                        <i class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>
            </div>

            <button type="submit" id="reg-submit-btn" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm gradient-brand text-white shadow-xl shadow-brand-500/25 hover:opacity-95 transition-all mt-2">
                Daftar & Dapatkan 100 Poin Loyalitas
            </button>

            <div class="text-center pt-2">
                <p class="text-xs text-gray-400">
                    Sudah memiliki akun? 
                    <button type="button" onclick="switchAuthTab('login')" class="text-brand-500 hover:underline font-bold ml-1">
                        Masuk sekarang
                    </button>
                </p>
            </div>
        </form>
    </div>
</div>

<!-- Customer Portal Modal (Akun Saya: Orders, Bookings, Addresses, Profile) -->
<div id="user-portal-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/85 backdrop-blur-md p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-4xl rounded-3xl bg-dark-card border border-dark-border shadow-2xl p-6 sm:p-8 my-4 sm:my-8 flex flex-col">
        <!-- Portal Header -->
        <div class="flex items-center justify-between pb-6 border-b border-dark-border">
            <div class="flex items-center gap-3">
                <img id="portal-user-avatar" src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&h=100&fit=crop" class="w-12 h-12 rounded-full border border-dark-border object-cover">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 id="portal-user-name" class="font-heading font-extrabold text-lg text-white">Nama Pengguna</h3>
                        <span id="portal-user-tier" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">Gold</span>
                    </div>
                    <div class="text-xs text-gray-400 flex items-center gap-3 mt-0.5">
                        <span id="portal-user-email">email@domain.com</span>
                        <span>·</span>
                        <span class="text-brand-400 font-semibold"><i class="fa-solid fa-coins mr-1"></i><span id="portal-user-points">0</span> Poin Loyalitas</span>
                    </div>
                </div>
            </div>
            <button onclick="closeUserPortal()" class="w-8 h-8 rounded-lg bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex items-center gap-2 border-b border-dark-border py-3 overflow-x-auto no-scrollbar">
            <button onclick="switchPortalTab('orders')" id="portal-tab-orders" class="px-4 py-2 rounded-xl text-xs font-bold bg-brand-500 text-white transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-receipt"></i>
                <span>Riwayat Pesanan</span>
            </button>
            <button onclick="switchPortalTab('bookings')" id="portal-tab-bookings" class="px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Jadwal Booking</span>
            </button>
            <button onclick="switchPortalTab('addresses')" id="portal-tab-addresses" class="px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Alamat Tersimpan</span>
            </button>
            <button onclick="switchPortalTab('profile')" id="portal-tab-profile" class="px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-user-pen"></i>
                <span>Edit Profil</span>
            </button>
        </div>

        <!-- Tab Content Areas -->
        <div class="flex-1 py-6 overflow-y-auto">
            <!-- Tab: Orders -->
            <div id="portal-content-orders" class="space-y-4">
                <div id="portal-orders-list" class="space-y-3">
                    <!-- Populated via JS -->
                </div>
            </div>

            <!-- Tab: Bookings -->
            <div id="portal-content-bookings" class="hidden space-y-4">
                <div id="portal-bookings-list" class="space-y-3">
                    <!-- Populated via JS -->
                </div>
            </div>

            <!-- Tab: Addresses -->
            <div id="portal-content-addresses" class="hidden space-y-4">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-xs font-bold text-gray-400">Daftar Alamat Pengiriman Anda</span>
                    <button onclick="toggleAddAddressForm()" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-500/20 text-brand-400 hover:bg-brand-500 hover:text-white transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-plus text-[10px]"></i> Tambah Alamat
                    </button>
                </div>

                <!-- Add Address Form (Hidden) -->
                <div id="add-address-form-box" class="hidden p-4 rounded-2xl bg-dark-card2 border border-dark-border space-y-3 mb-4">
                    <h4 class="text-xs font-bold text-white">Tambah Alamat Baru</h4>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" id="new-addr-label" placeholder="Label (Rumah, Kantor)" class="bg-dark-bg border border-dark-border rounded-xl px-3 py-2 text-xs text-white">
                        <input type="text" id="new-addr-recipient" placeholder="Nama Penerima" class="bg-dark-bg border border-dark-border rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="tel" id="new-addr-phone" placeholder="No. Handphone" class="bg-dark-bg border border-dark-border rounded-xl px-3 py-2 text-xs text-white">
                        <input type="text" id="new-addr-postal" placeholder="Kode Pos" class="bg-dark-bg border border-dark-border rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                    <textarea id="new-addr-address" rows="2" placeholder="Alamat Lengkap" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3 py-2 text-xs text-white"></textarea>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" id="new-addr-city" placeholder="Kota" class="bg-dark-bg border border-dark-border rounded-xl px-3 py-2 text-xs text-white">
                        <input type="text" id="new-addr-province" placeholder="Provinsi" class="bg-dark-bg border border-dark-border rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button onclick="toggleAddAddressForm()" class="px-3 py-1.5 text-xs text-gray-400 hover:text-white">Batal</button>
                        <button onclick="submitNewAddress()" class="px-4 py-1.5 rounded-lg text-xs font-bold gradient-brand text-white">Simpan Alamat</button>
                    </div>
                </div>

                <div id="portal-addresses-list" class="space-y-3">
                    <!-- Populated via JS -->
                </div>
            </div>

            <!-- Tab: Profile -->
            <div id="portal-content-profile" class="hidden space-y-4 max-w-lg">
                <form onsubmit="submitProfileUpdate(event)" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">Nama Lengkap</label>
                        <input type="text" id="edit-profile-name" required class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-sm text-gray-200">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1">Nomor Telepon (WhatsApp)</label>
                        <input type="tel" id="edit-profile-phone" required class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-sm text-gray-200">
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-xs gradient-brand text-white shadow-lg shadow-brand-500/25">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Admin Panel Modal (Full-fledged workshop management) -->
<div id="admin-panel-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/90 backdrop-blur-md p-3 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-6xl rounded-3xl bg-dark-card border border-dark-border shadow-2xl p-6 sm:p-8 my-4 sm:my-8 flex flex-col">
        <!-- Admin Header -->
        <div class="flex items-center justify-between pb-6 border-b border-dark-border">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-400 border border-purple-500/40 flex items-center justify-center text-xl shadow-lg">
                    <i class="fa-solid fa-gauge-high"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-heading font-extrabold text-xl text-white">Panel Manajemen BengkelKu</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-500/20 text-purple-300 border border-purple-500/40">ADMINISTRATOR</span>
                    </div>
                    <p class="text-xs text-gray-400">Kelola katalog produk, layanan servis bengkel, pesanan pelanggan, dan booking</p>
                </div>
            </div>
            <button onclick="closeAdminPanel()" class="w-9 h-9 rounded-xl bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center border border-dark-border">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Admin Navigation Tabs -->
        <div class="flex items-center gap-2 border-b border-dark-border py-3 overflow-x-auto no-scrollbar">
            <button onclick="switchAdminTab('overview')" id="admin-tab-overview" class="px-4 py-2 rounded-xl text-xs font-bold bg-brand-500 text-white transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Ringkasan Statistik</span>
            </button>
            <button onclick="switchAdminTab('products')" id="admin-tab-products" class="px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Kelola Produk</span>
            </button>
            <button onclick="switchAdminTab('services')" id="admin-tab-services" class="px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-screwdriver-wrench"></i>
                <span>Kelola Layanan</span>
            </button>
            <button onclick="switchAdminTab('orders')" id="admin-tab-orders" class="px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-receipt"></i>
                <span>Kelola Pesanan</span>
            </button>
            <button onclick="switchAdminTab('bookings')" id="admin-tab-bookings" class="px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Kelola Booking</span>
            </button>
            <button onclick="switchAdminTab('users')" id="admin-tab-users" class="px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-users"></i>
                <span>Data Pelanggan</span>
            </button>
        </div>

        <!-- Admin Content Panels -->
        <div class="flex-1 py-6 overflow-y-auto">
            <!-- 1. Overview -->
            <div id="admin-content-overview" class="space-y-6">
                <!-- Stats Row -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 rounded-2xl bg-dark-card2 border border-dark-border">
                        <div class="text-xs text-gray-400 mb-1">Total Pendapatan</div>
                        <div class="font-heading font-extrabold text-xl text-emerald-400" id="admin-stat-revenue">Rp 0</div>
                        <div class="text-[11px] text-gray-500 mt-1">Dari transaksi pesanan selesai</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-dark-card2 border border-dark-border">
                        <div class="text-xs text-gray-400 mb-1">Total Pesanan</div>
                        <div class="font-heading font-extrabold text-xl text-blue-400" id="admin-stat-orders">0</div>
                        <div class="text-[11px] text-gray-500 mt-1">Order sparepart & aksesoris</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-dark-card2 border border-dark-border">
                        <div class="text-xs text-gray-400 mb-1">Total Booking Servis</div>
                        <div class="font-heading font-extrabold text-xl text-amber-400" id="admin-stat-bookings">0</div>
                        <div class="text-[11px] text-gray-500 mt-1">Jadwal perawatan kendaraan</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-dark-card2 border border-dark-border">
                        <div class="text-xs text-gray-400 mb-1">Pelanggan Terdaftar</div>
                        <div class="font-heading font-extrabold text-xl text-purple-400" id="admin-stat-users">0</div>
                        <div class="text-[11px] text-gray-500 mt-1">User akun member</div>
                    </div>
                </div>

                <!-- Recent Activities Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="p-5 rounded-2xl bg-dark-card2 border border-dark-border">
                        <h4 class="font-heading font-bold text-sm text-white mb-3">Pesanan Terbaru</h4>
                        <div id="admin-recent-orders-list" class="space-y-2.5">
                            <!-- Injected via JS -->
                        </div>
                    </div>
                    <div class="p-5 rounded-2xl bg-dark-card2 border border-dark-border">
                        <h4 class="font-heading font-bold text-sm text-white mb-3">Booking Servis Terbaru</h4>
                        <div id="admin-recent-bookings-list" class="space-y-2.5">
                            <!-- Injected via JS -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Products Management -->
            <div id="admin-content-products" class="hidden space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-400 font-semibold" id="admin-products-count">Memuat produk...</span>
                    <button onclick="openAddProductModal()" class="px-4 py-2 rounded-xl text-xs font-bold gradient-brand text-white shadow-md flex items-center gap-1.5">
                        <i class="fa-solid fa-plus"></i> Tambah Produk Baru
                    </button>
                </div>
                <div class="rounded-2xl border border-dark-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-dark-card2 text-gray-400 uppercase text-[10px] tracking-wider border-b border-dark-border">
                                <tr>
                                    <th class="p-3">Produk</th>
                                    <th class="p-3">Kategori</th>
                                    <th class="p-3">Harga</th>
                                    <th class="p-3">Stok</th>
                                    <th class="p-3">Populer</th>
                                    <th class="p-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-products-table-body" class="divide-y divide-dark-border">
                                <!-- Injected via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 3. Services Management -->
            <div id="admin-content-services" class="hidden space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-400 font-semibold" id="admin-services-count">Memuat layanan...</span>
                    <button onclick="openAddServiceModal()" class="px-4 py-2 rounded-xl text-xs font-bold gradient-brand text-white shadow-md flex items-center gap-1.5">
                        <i class="fa-solid fa-plus"></i> Tambah Layanan Baru
                    </button>
                </div>
                <div class="rounded-2xl border border-dark-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-dark-card2 text-gray-400 uppercase text-[10px] tracking-wider border-b border-dark-border">
                                <tr>
                                    <th class="p-3">Layanan</th>
                                    <th class="p-3">Kategori</th>
                                    <th class="p-3">Biaya</th>
                                    <th class="p-3">Durasi</th>
                                    <th class="p-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-services-table-body" class="divide-y divide-dark-border">
                                <!-- Injected via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 4. Orders Management -->
            <div id="admin-content-orders" class="hidden space-y-4">
                <div class="rounded-2xl border border-dark-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-dark-card2 text-gray-400 uppercase text-[10px] tracking-wider border-b border-dark-border">
                                <tr>
                                    <th class="p-3">No. Order</th>
                                    <th class="p-3">Pelanggan</th>
                                    <th class="p-3">Item</th>
                                    <th class="p-3">Total</th>
                                    <th class="p-3">Status Saat Ini</th>
                                    <th class="p-3 text-right">Update Status</th>
                                </tr>
                            </thead>
                            <tbody id="admin-orders-table-body" class="divide-y divide-dark-border">
                                <!-- Injected via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 5. Bookings Management -->
            <div id="admin-content-bookings" class="hidden space-y-4">
                <div class="rounded-2xl border border-dark-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-dark-card2 text-gray-400 uppercase text-[10px] tracking-wider border-b border-dark-border">
                                <tr>
                                    <th class="p-3">No. Booking</th>
                                    <th class="p-3">Layanan</th>
                                    <th class="p-3">Jadwal & Jam</th>
                                    <th class="p-3">Kendaraan</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3 text-right">Update Status</th>
                                </tr>
                            </thead>
                            <tbody id="admin-bookings-table-body" class="divide-y divide-dark-border">
                                <!-- Injected via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 6. Users Management -->
            <div id="admin-content-users" class="hidden space-y-4">
                <div class="rounded-2xl border border-dark-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-dark-card2 text-gray-400 uppercase text-[10px] tracking-wider border-b border-dark-border">
                                <tr>
                                    <th class="p-3">Pengguna</th>
                                    <th class="p-3">Kontak</th>
                                    <th class="p-3">Tier</th>
                                    <th class="p-3">Poin</th>
                                    <th class="p-3">Pesanan</th>
                                    <th class="p-3">Booking</th>
                                </tr>
                            </thead>
                            <tbody id="admin-users-table-body" class="divide-y divide-dark-border">
                                <!-- Injected via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Product Modal (Admin) -->
<div id="admin-add-product-modal" class="hidden fixed inset-0 z-[60] overflow-y-auto bg-black/85 backdrop-blur-md p-4 flex justify-center items-start">
    <div class="relative w-full max-w-xl rounded-3xl bg-dark-card border border-dark-border shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-dark-border mb-6">
            <h3 class="font-heading font-extrabold text-lg text-white">Tambah Produk Baru</h3>
            <button onclick="closeAddProductModal()" class="w-8 h-8 rounded-lg bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form onsubmit="submitNewProduct(event)" class="space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-gray-300 mb-1">Nama Produk</label>
                <input type="text" id="new-prod-name" required placeholder="Contoh: Oli Mesin Motul 300V" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-300 mb-1">Kategori</label>
                    <select id="new-prod-category" required class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
                        <option value="Oli & Pelumas">Oli & Pelumas</option>
                        <option value="Ban & Velg">Ban & Velg</option>
                        <option value="Aki & Elektrik">Aki & Elektrik</option>
                        <option value="Filter">Filter</option>
                        <option value="Rem & Kopling">Rem & Kopling</option>
                        <option value="Lampu">Lampu</option>
                        <option value="Aksesoris">Aksesoris</option>
                        <option value="Mesin">Mesin</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-300 mb-1">Brand</label>
                    <input type="text" id="new-prod-brand" placeholder="Shell, GS Astra, Motul" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-gray-300 mb-1">Harga (Rp)</label>
                    <input type="number" id="new-prod-price" required min="0" placeholder="185000" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
                </div>
                <div>
                    <label class="block font-semibold text-gray-300 mb-1">Harga Coret (Diskon)</label>
                    <input type="number" id="new-prod-orig-price" min="0" placeholder="220000" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
                </div>
                <div>
                    <label class="block font-semibold text-gray-300 mb-1">Stok Awal</label>
                    <input type="number" id="new-prod-stock" required min="0" value="20" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-gray-300 mb-1">URL Gambar Produk</label>
                <input type="url" id="new-prod-image" placeholder="https://..." class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
            </div>
            <div>
                <label class="block font-semibold text-gray-300 mb-1">Deskripsi Produk</label>
                <textarea id="new-prod-desc" rows="3" placeholder="Jelaskan spesifikasi dan manfaat produk..." class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white"></textarea>
            </div>
            <div class="flex items-center gap-4 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="new-prod-popular" class="accent-brand-500">
                    <span class="text-gray-300">Tampilkan di Produk Populer</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="new-prod-new" checked class="accent-brand-500">
                    <span class="text-gray-300">Badge Produk Baru</span>
                </label>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl font-bold gradient-brand text-white shadow-lg shadow-brand-500/25 mt-2">
                Simpan Produk
            </button>
        </form>
    </div>
</div>

<!-- Add Service Modal (Admin) -->
<div id="admin-add-service-modal" class="hidden fixed inset-0 z-[60] overflow-y-auto bg-black/85 backdrop-blur-md p-4 flex justify-center items-start">
    <div class="relative w-full max-w-xl rounded-3xl bg-dark-card border border-dark-border shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-dark-border mb-6">
            <h3 class="font-heading font-extrabold text-lg text-white">Tambah Layanan Servis Baru</h3>
            <button onclick="closeAddServiceModal()" class="w-8 h-8 rounded-lg bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form onsubmit="submitNewService(event)" class="space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-gray-300 mb-1">Nama Layanan Servis</label>
                <input type="text" id="new-svc-name" required placeholder="Contoh: Servis Kaki-Kaki & Understeel" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-300 mb-1">Kategori</label>
                    <select id="new-svc-category" required class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
                        <option value="Servis Rutin">Servis Rutin</option>
                        <option value="Ganti Oli">Ganti Oli</option>
                        <option value="Tune Up">Tune Up</option>
                        <option value="Balancing & Spooring">Balancing & Spooring</option>
                        <option value="Servis AC">Servis AC</option>
                        <option value="Servis Rem">Servis Rem</option>
                        <option value="Servis Kelistrikan">Servis Kelistrikan</option>
                        <option value="Cat & Body Repair">Cat & Body Repair</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-300 mb-1">Estimasi Durasi (Menit)</label>
                    <input type="number" id="new-svc-duration" required min="10" value="60" placeholder="60" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-300 mb-1">Biaya Layanan (Rp)</label>
                    <input type="number" id="new-svc-price" required min="0" placeholder="250000" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
                </div>
                <div>
                    <label class="block font-semibold text-gray-300 mb-1">Harga Coret (Diskon)</label>
                    <input type="number" id="new-svc-orig-price" min="0" placeholder="300000" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-gray-300 mb-1">Poin-poin Pekerjaan (Pisahkan dengan koma)</label>
                <input type="text" id="new-svc-includes" placeholder="Cek Kaki-kaki, Cek Bushing, Cek Shockbreaker..." class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white">
            </div>
            <div>
                <label class="block font-semibold text-gray-300 mb-1">Deskripsi Layanan</label>
                <textarea id="new-svc-desc" rows="3" placeholder="Rincian prosedur perawatan..." class="w-full bg-dark-bg border border-dark-border rounded-xl px-3.5 py-2.5 text-white"></textarea>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl font-bold gradient-brand text-white shadow-lg shadow-brand-500/25 mt-2">
                Simpan Layanan
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    /* ========================================================================= */
    /* APPLICATION STATE STORE & INITIALIZATION                                  */
    /* ========================================================================= */
    const state = {
        user: JSON.parse(localStorage.getItem('bengkelku_user')) || null,
        token: localStorage.getItem('bengkelku_token') || null,
        cart: JSON.parse(localStorage.getItem('bengkelku_cart')) || [],
        wishlistIds: new Set(JSON.parse(localStorage.getItem('bengkelku_wishlist')) || []),
        promo: JSON.parse(localStorage.getItem('bengkelku_promo')) || null,
        products: [],
        services: [],
        categories: [],
        banners: [],
        notifications: [],
        currentCategory: 'Semua',
        currentSort: 'Populer',
        searchQuery: '',
        heroSlideIndex: 0
    };

    // Helper: Header with Bearer Token
    function getAuthHeaders() {
        const headers = { 'Accept': 'application/json', 'Content-Type': 'application/json' };
        if (state.token) {
            headers['Authorization'] = `Bearer ${state.token}`;
        }
        return headers;
    }

    // Initialize App on DOM Ready
    document.addEventListener('DOMContentLoaded', async () => {
        setupSearchInput();
        renderUserNav();
        updateCartBadge();
        updateWishlistBadge();
        
        // Fetch all required data concurrently from API
        await Promise.all([
            fetchBanners(),
            fetchCategories(),
            fetchProducts(),
            fetchServices(),
            fetchNotifications()
        ]);

        // If authenticated, sync with /api/auth/me
        if (state.token) {
            syncUserProfile();
        }
    });

    /* ========================================================================= */
    /* API DATA FETCHING                                                         */
    /* ========================================================================= */
    async function syncUserProfile() {
        try {
            const res = await fetch('/api/auth/me', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data?.user) {
                state.user = json.data.user;
                if (json.data.wishlist_ids) {
                    state.wishlistIds = new Set(json.data.wishlist_ids);
                    localStorage.setItem('bengkelku_wishlist', JSON.stringify([...state.wishlistIds]));
                }
                localStorage.setItem('bengkelku_user', JSON.stringify(state.user));
                renderUserNav();
                updateWishlistBadge();
            }
        } catch (e) {
            console.error('Failed to sync profile', e);
        }
    }

    async function fetchBanners() {
        try {
            const res = await fetch('/api/banners');
            const json = await res.json();
            if (res.ok && json.data) {
                state.banners = json.data;
                renderHeroCarousel();
            }
        } catch (e) {
            console.error('Failed to fetch banners', e);
        }
    }

    async function fetchCategories() {
        try {
            const res = await fetch('/api/products/categories');
            const json = await res.json();
            if (res.ok && json.data) {
                state.categories = json.data;
                renderCategoryChips();
            }
        } catch (e) {
            console.error('Failed to fetch categories', e);
        }
    }

    async function fetchProducts() {
        const grid = document.getElementById('products-grid');
        const emptyState = document.getElementById('products-empty-state');
        const countBadge = document.getElementById('product-count-badge');

        let url = `/api/products?sort=${encodeURIComponent(state.currentSort)}&all=true`;
        if (state.currentCategory !== 'Semua') {
            url += `&category=${encodeURIComponent(state.currentCategory)}`;
        }
        if (state.searchQuery) {
            url += `&search=${encodeURIComponent(state.searchQuery)}`;
        }

        try {
            const res = await fetch(url);
            const json = await res.json();
            if (res.ok && json.data) {
                state.products = json.data;
                countBadge.textContent = `${state.products.length} Produk`;

                if (state.products.length === 0) {
                    grid.innerHTML = '';
                    emptyState.classList.remove('hidden');
                } else {
                    emptyState.classList.add('hidden');
                    renderProductGrid(state.products);
                }
            }
        } catch (e) {
            console.error('Failed to fetch products', e);
            countBadge.textContent = 'Gagal memuat';
        }
    }

    async function fetchServices() {
        try {
            const res = await fetch('/api/services');
            const json = await res.json();
            if (res.ok && json.data) {
                state.services = json.data;
                renderServicesGrid(state.services);
                populateBookingServiceSelect(state.services);
            }
        } catch (e) {
            console.error('Failed to fetch services', e);
        }
    }

    async function fetchNotifications() {
        if (!state.token) return;
        try {
            const res = await fetch('/api/notifications', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                state.notifications = json.data;
                renderNotifications();
            }
        } catch (e) {
            console.error('Failed to fetch notifications', e);
        }
    }

    /* ========================================================================= */
    /* UI RENDERING: HERO CAROUSEL                                               */
    /* ========================================================================= */
    function renderHeroCarousel() {
        const slider = document.getElementById('hero-slider');
        const indicators = document.getElementById('hero-indicators');
        slider.innerHTML = '';
        indicators.innerHTML = '';

        if (!state.banners.length) return;

        state.banners.forEach((banner, idx) => {
            const slide = document.createElement('div');
            slide.className = `absolute inset-0 transition-opacity duration-700 ease-in-out ${idx === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0'}`;
            slide.id = `hero-slide-${idx}`;
            slide.innerHTML = `
                <img src="${banner.image_url}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-black/95 via-black/75 to-transparent flex items-center p-6 sm:p-12 md:p-16">
                    <div class="max-w-xl">
                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold bg-brand-500 text-white uppercase tracking-wider mb-3">
                            Promo Spesial
                        </span>
                        <h2 class="text-2xl sm:text-4xl md:text-5xl font-heading font-extrabold text-white leading-tight mb-2">
                            ${banner.title}
                        </h2>
                        <p class="text-sm sm:text-base text-gray-300 mb-6 line-clamp-2">
                            ${banner.subtitle || 'Dapatkan penawaran terbaik untuk servis dan sparepart mobil Anda.'}
                        </p>
                        <div class="flex items-center gap-3">
                            <button onclick="scrollToSection('catalog-section')" class="px-5 py-3 rounded-xl font-heading font-bold text-xs sm:text-sm gradient-brand text-white shadow-xl shadow-brand-500/25 hover:scale-105 transition-all">
                                Belanja Sparepart
                            </button>
                            <button onclick="openBookingWizard()" class="px-5 py-3 rounded-xl font-heading font-bold text-xs sm:text-sm bg-dark-card2/80 hover:bg-dark-card border border-dark-border text-white transition-all backdrop-blur-md">
                                Booking Servis
                            </button>
                        </div>
                    </div>
                </div>
            `;
            slider.appendChild(slide);

            const dot = document.createElement('button');
            dot.className = `w-2.5 h-2.5 rounded-full transition-all ${idx === 0 ? 'bg-brand-500 w-7' : 'bg-white/40'}`;
            dot.onclick = () => setSlide(idx);
            dot.id = `hero-dot-${idx}`;
            indicators.appendChild(dot);
        });

        // Auto rotation
        setInterval(() => {
            nextSlide();
        }, 5000);
    }

    function setSlide(index) {
        state.heroSlideIndex = index;
        state.banners.forEach((_, idx) => {
            const slide = document.getElementById(`hero-slide-${idx}`);
            const dot = document.getElementById(`hero-dot-${idx}`);
            if (slide && dot) {
                if (idx === index) {
                    slide.classList.remove('opacity-0', 'z-0');
                    slide.classList.add('opacity-100', 'z-10');
                    dot.className = 'w-7 h-2.5 rounded-full bg-brand-500 transition-all';
                } else {
                    slide.classList.remove('opacity-100', 'z-10');
                    slide.classList.add('opacity-0', 'z-0');
                    dot.className = 'w-2.5 h-2.5 rounded-full bg-white/40 transition-all';
                }
            }
        });
    }

    function nextSlide() {
        if (!state.banners.length) return;
        const next = (state.heroSlideIndex + 1) % state.banners.length;
        setSlide(next);
    }

    function prevSlide() {
        if (!state.banners.length) return;
        const prev = (state.heroSlideIndex - 1 + state.banners.length) % state.banners.length;
        setSlide(prev);
    }

    /* ========================================================================= */
    /* UI RENDERING: CATEGORY CHIPS                                              */
    /* ========================================================================= */
    function renderCategoryChips() {
        const container = document.getElementById('category-chips-container');
        container.innerHTML = '';

        state.categories.forEach(cat => {
            const btn = document.createElement('button');
            const isActive = cat.name === state.currentCategory;
            btn.className = `px-4 py-2 rounded-full text-xs font-semibold whitespace-nowrap transition-all border flex items-center gap-1.5 ${
                isActive 
                    ? 'bg-brand-500 text-white border-brand-500 shadow-md shadow-brand-500/20' 
                    : 'bg-dark-card hover:bg-dark-card2 border-dark-border text-gray-300 hover:text-white'
            }`;

            btn.innerHTML = `<span>${cat.name}</span> <span class="text-[10px] opacity-75 font-mono">(${cat.count})</span>`;
            btn.onclick = () => {
                state.currentCategory = cat.name;
                renderCategoryChips();
                fetchProducts();
            };
            container.appendChild(btn);
        });
    }

    /* ========================================================================= */
    /* UI RENDERING: PRODUCTS GRID                                               */
    /* ========================================================================= */
    function renderProductGrid(products) {
        const grid = document.getElementById('products-grid');
        grid.innerHTML = '';

        products.forEach(p => {
            const isWishlisted = state.wishlistIds.has(p.id);
            const card = document.createElement('div');
            card.className = 'group rounded-2xl bg-dark-card border border-dark-border overflow-hidden flex flex-col justify-between transition-all duration-300 card-glow hover:-translate-y-1';

            card.innerHTML = `
                <div>
                    <!-- Product Image & Badges -->
                    <div class="relative w-full aspect-square bg-dark-card2 overflow-hidden">
                        <img src="${p.image_url}" alt="${p.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.src='https://images.unsplash.com/photo-1486006920555-c77dce18193b?w=400&h=400&fit=crop'">
                        
                        <!-- Badges top left -->
                        <div class="absolute top-2.5 left-2.5 flex flex-col gap-1 items-start">
                            ${p.has_discount ? `<span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-rose-500 text-white shadow">-${p.discount_percent}%</span>` : ''}
                            ${p.is_popular ? `<span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-brand-500 text-white shadow">Populer</span>` : ''}
                            ${p.is_new ? `<span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-blue-500 text-white shadow">Baru</span>` : ''}
                        </div>

                        <!-- Wishlist button top right -->
                        <button onclick="toggleWishlist(${p.id}, event)" class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-dark-bg/70 hover:bg-dark-bg backdrop-blur-md text-gray-300 hover:text-rose-500 border border-dark-border flex items-center justify-center transition-all ${isWishlisted ? 'text-rose-500' : ''}">
                            <i class="${isWishlisted ? 'fa-solid' : 'fa-regular'} fa-heart text-xs"></i>
                        </button>
                    </div>

                    <!-- Details -->
                    <div class="p-4">
                        <div class="flex items-center justify-between text-[11px] text-gray-400 mb-1">
                            <span class="font-medium truncate max-w-[120px]">${p.brand || p.category}</span>
                            <div class="flex items-center text-amber-400 gap-1">
                                <i class="fa-solid fa-star text-[10px]"></i>
                                <span class="font-bold text-gray-200 text-xs">${p.rating}</span>
                                <span class="text-[10px] text-gray-500">(${p.review_count})</span>
                            </div>
                        </div>

                        <h3 class="font-heading font-bold text-sm text-white line-clamp-2 mb-2 group-hover:text-brand-400 transition-colors cursor-pointer" onclick="openProductDetail(${p.id})">
                            ${p.name}
                        </h3>

                        <div class="mb-3">
                            <div class="font-heading font-extrabold text-base text-brand-500">
                                ${formatRupiah(p.price)}
                            </div>
                            ${p.has_discount ? `
                                <div class="text-[11px] text-gray-500 line-through">
                                    ${formatRupiah(p.original_price)}
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>

                <!-- Action Button Footer -->
                <div class="p-4 pt-0 flex gap-2">
                    <button onclick="openProductDetail(${p.id})" class="flex-1 py-2 rounded-xl text-xs font-semibold bg-dark-card2 hover:bg-dark-border text-gray-300 hover:text-white transition-all text-center">
                        Detail
                    </button>
                    <button onclick="addToCart(${p.id})" ${!p.is_in_stock ? 'disabled' : ''} class="px-3.5 py-2 rounded-xl text-xs font-bold ${p.is_in_stock ? 'gradient-brand text-white shadow-md hover:opacity-95' : 'bg-gray-800 text-gray-500 cursor-not-allowed'} transition-all flex items-center justify-center gap-1.5" title="Tambah ke Keranjang">
                        <i class="fa-solid fa-cart-plus"></i>
                    </button>
                </div>
            `;
            grid.appendChild(card);
        });
    }

    /* ========================================================================= */
    /* UI RENDERING: SERVICES GRID                                               */
    /* ========================================================================= */
    function renderServicesGrid(services) {
        const grid = document.getElementById('services-grid');
        grid.innerHTML = '';

        services.forEach(s => {
            const card = document.createElement('div');
            card.className = 'rounded-2xl bg-dark-card border border-dark-border overflow-hidden flex flex-col justify-between transition-all card-glow hover:-translate-y-1';

            const includesHtml = (s.includes || []).slice(0, 3).map(inc => `
                <li class="flex items-center gap-2 text-xs text-gray-300">
                    <i class="fa-solid fa-check text-[10px] text-emerald-400"></i>
                    <span class="truncate">${inc}</span>
                </li>
            `).join('');

            card.innerHTML = `
                <div>
                    <div class="relative w-full h-44 bg-dark-card2 overflow-hidden">
                        <img src="${s.image_url}" alt="${s.name}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-dark-card via-transparent to-transparent"></div>
                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-dark-bg/80 backdrop-blur-md text-brand-400 border border-dark-border">
                            ${s.category}
                        </span>
                        <span class="absolute bottom-3 right-3 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-dark-bg/80 backdrop-blur-md text-gray-300 border border-dark-border flex items-center gap-1">
                            <i class="fa-regular fa-clock text-[9px]"></i> ${s.duration_text}
                        </span>
                    </div>

                    <div class="p-5">
                        <h3 class="font-heading font-extrabold text-base text-white mb-1.5">${s.name}</h3>
                        <p class="text-xs text-gray-400 line-clamp-2 mb-3">${s.description || ''}</p>

                        <div class="mb-4">
                            <div class="font-heading font-extrabold text-lg text-emerald-400">
                                ${formatRupiah(s.price)}
                            </div>
                            ${s.has_discount ? `<div class="text-[11px] text-gray-500 line-through">${formatRupiah(s.original_price)}</div>` : ''}
                        </div>

                        <ul class="space-y-1.5 mb-2">
                            ${includesHtml}
                        </ul>
                    </div>
                </div>

                <div class="p-5 pt-0">
                    <button onclick="openBookingWizard(${s.id})" class="w-full py-2.5 rounded-xl font-heading font-bold text-xs gradient-brand text-white shadow-lg shadow-brand-500/20 hover:opacity-95 transition-all flex items-center justify-center gap-1.5">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span>Booking Servis</span>
                    </button>
                </div>
            `;
            grid.appendChild(card);
        });
    }

    /* ========================================================================= */
    /* CART & CHECKOUT LOGIC                                                     */
    /* ========================================================================= */
    function addToCart(productId, quantity = 1) {
        const product = state.products.find(p => p.id === productId);
        if (!product) return;

        const existing = state.cart.find(item => item.product_id === productId);
        if (existing) {
            existing.quantity += quantity;
        } else {
            state.cart.push({
                product_id: product.id,
                product: product,
                quantity: quantity
            });
        }

        saveCart();
        updateCartBadge();
        showToast(`"${product.name}" ditambahkan ke keranjang!`, 'success');
        openCartDrawer();
    }

    function saveCart() {
        localStorage.setItem('bengkelku_cart', JSON.stringify(state.cart));
    }

    function updateCartBadge() {
        const badge = document.getElementById('cart-badge');
        const drawerCount = document.getElementById('cart-drawer-count');
        const totalItems = state.cart.reduce((sum, item) => sum + item.quantity, 0);

        if (totalItems > 0) {
            badge.textContent = totalItems;
            badge.classList.remove('hidden');
            badge.classList.add('flex');
            drawerCount.textContent = totalItems;
        } else {
            badge.classList.add('hidden');
            badge.classList.remove('flex');
            drawerCount.textContent = '0';
        }
    }

    function openCartDrawer() {
        renderCartItems();
        document.getElementById('cart-drawer-backdrop').classList.remove('hidden');
        document.getElementById('cart-drawer').classList.remove('translate-x-full');
    }

    function closeCartDrawer() {
        document.getElementById('cart-drawer').classList.add('translate-x-full');
        document.getElementById('cart-drawer-backdrop').classList.add('hidden');
    }

    function renderCartItems() {
        const container = document.getElementById('cart-items-container');
        container.innerHTML = '';

        if (state.cart.length === 0) {
            container.innerHTML = `
                <div class="text-center py-16 text-gray-500">
                    <i class="fa-solid fa-cart-shopping text-4xl mb-3 text-gray-600"></i>
                    <p class="text-sm font-semibold">Keranjang Belanja Kosong</p>
                    <p class="text-xs text-gray-500 mt-1">Pilih sparepart mobil yang Anda butuhkan.</p>
                </div>
            `;
            calculateCartTotals();
            return;
        }

        state.cart.forEach((item, index) => {
            const p = item.product;
            const itemRow = document.createElement('div');
            itemRow.className = 'pt-3 flex items-center gap-3';
            itemRow.innerHTML = `
                <img src="${p.image_url}" class="w-16 h-16 rounded-xl object-cover bg-dark-bg border border-dark-border flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-xs text-white truncate">${p.name}</h4>
                    <div class="text-xs font-semibold text-brand-500 mt-0.5">${formatRupiah(p.price)}</div>
                    
                    <div class="flex items-center gap-2 mt-2">
                        <div class="flex items-center rounded-lg bg-dark-bg border border-dark-border">
                            <button onclick="changeCartQty(${index}, -1)" class="w-6 h-6 text-xs text-gray-400 hover:text-white flex items-center justify-center">-</button>
                            <span class="w-7 text-center text-xs font-bold text-white">${item.quantity}</span>
                            <button onclick="changeCartQty(${index}, 1)" class="w-6 h-6 text-xs text-gray-400 hover:text-white flex items-center justify-center">+</button>
                        </div>
                        <button onclick="removeCartItem(${index})" class="text-xs text-rose-400 hover:text-rose-300 ml-2" title="Hapus">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
                <div class="text-xs font-bold text-white text-right">
                    ${formatRupiah(p.price * item.quantity)}
                </div>
            `;
            container.appendChild(itemRow);
        });

        calculateCartTotals();
    }

    function changeCartQty(index, delta) {
        if (!state.cart[index]) return;
        state.cart[index].quantity += delta;
        if (state.cart[index].quantity <= 0) {
            state.cart.splice(index, 1);
        }
        saveCart();
        updateCartBadge();
        renderCartItems();
    }

    function removeCartItem(index) {
        state.cart.splice(index, 1);
        saveCart();
        updateCartBadge();
        renderCartItems();
    }

    function calculateCartTotals() {
        const subtotal = state.cart.reduce((sum, item) => sum + (item.product.price * item.quantity), 0);
        let discount = 0;

        if (state.promo) {
            discount = state.promo.discount || 0;
            document.getElementById('promo-applied-info').classList.remove('hidden');
            document.getElementById('promo-name').textContent = `Kupon ${state.promo.code} (-${formatRupiah(discount)})`;
        } else {
            document.getElementById('promo-applied-info').classList.add('hidden');
        }

        const total = Math.max(0, subtotal - discount);

        document.getElementById('cart-subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('cart-discount').textContent = `- ${formatRupiah(discount)}`;
        document.getElementById('cart-total').textContent = formatRupiah(total);
    }

    async function applyCartPromo() {
        const codeInput = document.getElementById('cart-promo-input');
        const code = codeInput.value.trim().toUpperCase();
        if (!code) {
            showToast('Masukkan kode promo terlebih dahulu.', 'error');
            return;
        }

        const subtotal = state.cart.reduce((sum, item) => sum + (item.product.price * item.quantity), 0);
        if (subtotal === 0) {
            showToast('Keranjang belanja masih kosong.', 'error');
            return;
        }

        try {
            const res = await fetch('/api/promo/check', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ code: code, subtotal: subtotal })
            });
            const json = await res.json();
            if (res.ok && json.data) {
                state.promo = json.data;
                localStorage.setItem('bengkelku_promo', JSON.stringify(state.promo));
                calculateCartTotals();
                showToast(`Kupon ${code} berhasil digunakan!`, 'success');
            } else {
                showToast(json.message || 'Kupon tidak berlaku.', 'error');
            }
        } catch (e) {
            showToast('Gagal memvalidasi kupon.', 'error');
        }
    }

    function removeCartPromo() {
        state.promo = null;
        localStorage.removeItem('bengkelku_promo');
        calculateCartTotals();
        showToast('Kupon promo dilepas.', 'info');
    }

    /* ========================================================================= */
    /* CHECKOUT MODAL FLOW                                                       */
    /* ========================================================================= */
    function proceedToCheckout() {
        if (state.cart.length === 0) {
            showToast('Keranjang masih kosong.', 'error');
            return;
        }

        closeCartDrawer();
        document.getElementById('checkout-modal').classList.remove('hidden');

        // Pre-fill user addresses if available
        const addrContainer = document.getElementById('checkout-address-select-container');
        addrContainer.innerHTML = '';

        if (state.user && state.user.addresses && state.user.addresses.length > 0) {
            let selectHtml = `
                <select id="checkout-saved-address-select" onchange="onSavedAddressSelect(this.value)" class="w-full bg-dark-bg border border-dark-border rounded-xl px-3 py-2 text-xs text-gray-200 focus:outline-none focus:border-brand-500 mb-2">
                    <option value="">-- Pilih dari Alamat Tersimpan --</option>
            `;
            state.user.addresses.forEach(a => {
                selectHtml += `<option value="${a.recipient_name} (${a.label}) - ${a.address}, ${a.city}, ${a.province}">${a.label}: ${a.recipient_name} (${a.city})</option>`;
            });
            selectHtml += `</select>`;
            addrContainer.innerHTML = selectHtml;

            // Default to default address
            const def = state.user.addresses.find(a => a.is_default) || state.user.addresses[0];
            if (def) {
                document.getElementById('checkout-address-text').value = `${def.recipient_name} (${def.label}) - ${def.address}, ${def.city}, ${def.province} (${def.phone})`;
            }
        }

        updateCheckoutTotals();
    }

    function onSavedAddressSelect(val) {
        if (val) {
            document.getElementById('checkout-address-text').value = val;
        }
    }

    function closeCheckoutModal() {
        document.getElementById('checkout-modal').classList.add('hidden');
    }

    function updateCheckoutTotals() {
        const subtotal = state.cart.reduce((sum, item) => sum + (item.product.price * item.quantity), 0);
        const selectedShipping = document.querySelector('input[name="checkout_shipping"]:checked');
        const shippingCost = selectedShipping ? parseFloat(selectedShipping.getAttribute('data-cost')) : 0;
        const discount = state.promo ? (state.promo.discount || 0) : 0;
        const total = Math.max(0, subtotal + shippingCost - discount);

        document.getElementById('checkout-subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('checkout-shipping-cost').textContent = formatRupiah(shippingCost);
        document.getElementById('checkout-discount').textContent = `- ${formatRupiah(discount)}`;
        document.getElementById('checkout-total').textContent = formatRupiah(total);
    }

    async function submitCheckoutOrder(e) {
        e.preventDefault();
        const submitBtn = document.getElementById('checkout-submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Memproses Pesanan...';

        const selectedShipping = document.querySelector('input[name="checkout_shipping"]:checked');
        const shippingMethod = selectedShipping ? selectedShipping.value : 'Ambil Sendiri';
        const shippingCost = selectedShipping ? parseFloat(selectedShipping.getAttribute('data-cost')) : 0;
        const paymentMethod = document.getElementById('checkout-payment-method').value;
        const shippingAddress = document.getElementById('checkout-address-text').value.trim();
        const notes = document.getElementById('checkout-notes').value.trim();

        const payload = {
            items: state.cart.map(item => ({
                product_id: item.product_id,
                quantity: item.quantity
            })),
            shipping_method: shippingMethod,
            shipping_cost: shippingCost,
            payment_method: paymentMethod,
            shipping_address: shippingAddress,
            notes: notes || null,
            promo_code: state.promo ? state.promo.code : null
        };

        try {
            const res = await fetch('/api/orders', {
                method: 'POST',
                headers: getAuthHeaders(),
                body: JSON.stringify(payload)
            });

            const json = await res.json();

            if (res.ok && json.data) {
                // Clear cart
                state.cart = [];
                state.promo = null;
                saveCart();
                localStorage.removeItem('bengkelku_promo');
                updateCartBadge();

                closeCheckoutModal();

                // Open Order Success Modal
                document.getElementById('success-order-num').textContent = '#' + json.data.order_number;
                document.getElementById('success-order-pay').textContent = json.data.payment_method;
                document.getElementById('success-order-total').textContent = formatRupiah(json.data.total);
                document.getElementById('order-success-modal').classList.remove('hidden');

                // Re-sync user points if logged in
                if (state.token) {
                    syncUserProfile();
                }
            } else {
                showToast(json.message || 'Gagal memproses pesanan.', 'error');
            }
        } catch (err) {
            showToast('Kesalahan koneksi saat checkout.', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Bayar & Pesan Sekarang';
        }
    }

    function closeOrderSuccessModal() {
        document.getElementById('order-success-modal').classList.add('hidden');
    }

    /* ========================================================================= */
    /* SERVICE BOOKING WIZARD                                                    */
    /* ========================================================================= */
    function populateBookingServiceSelect(services) {
        const select = document.getElementById('booking-service-select');
        select.innerHTML = '';
        services.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = `${s.name} - ${formatRupiah(s.price)} (${s.duration_text})`;
            select.appendChild(opt);
        });

        // Set min date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('booking-date').min = today;
        document.getElementById('booking-date').value = today;

        select.addEventListener('change', updateBookingPricePreview);
        updateBookingPricePreview();
    }

    function updateBookingPricePreview() {
        const select = document.getElementById('booking-service-select');
        const svcId = parseInt(select.value);
        const svc = state.services.find(s => s.id === svcId);
        if (svc) {
            document.getElementById('booking-price-preview').textContent = formatRupiah(svc.price);
        }
    }

    function openBookingWizard(serviceId = null) {
        if (serviceId) {
            document.getElementById('booking-service-select').value = serviceId;
            updateBookingPricePreview();
        }
        document.getElementById('booking-modal').classList.remove('hidden');
    }

    function closeBookingWizard() {
        document.getElementById('booking-modal').classList.add('hidden');
    }

    async function submitServiceBooking(e) {
        e.preventDefault();
        const submitBtn = document.getElementById('booking-submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Mengajukan Jadwal...';

        const serviceId = parseInt(document.getElementById('booking-service-select').value);
        const bookingDate = document.getElementById('booking-date').value;
        const timeSlot = document.getElementById('booking-time-slot').value;
        const vehicle = document.getElementById('booking-vehicle').value.trim();
        const notes = document.getElementById('booking-notes').value.trim();

        const payload = {
            service_id: serviceId,
            booking_date: bookingDate,
            time_slot: timeSlot,
            vehicle_info: vehicle,
            notes: notes || null
        };

        try {
            const res = await fetch('/api/bookings', {
                method: 'POST',
                headers: getAuthHeaders(),
                body: JSON.stringify(payload)
            });
            const json = await res.json();
            if (res.ok && json.data) {
                closeBookingWizard();
                showToast(`Booking #${json.data.booking_number} berhasil diajukan! Mekanik kami akan segera konfirmasi.`, 'success');
                if (state.token) {
                    fetchNotifications();
                }
            } else {
                showToast(json.message || 'Gagal mengajukan booking servis.', 'error');
            }
        } catch (err) {
            showToast('Kesalahan koneksi saat booking.', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Konfirmasi & Kirim Booking';
        }
    }

    /* ========================================================================= */
    /* PRODUCT DETAIL MODAL                                                      */
    /* ========================================================================= */
    async function openProductDetail(productId) {
        const modal = document.getElementById('product-detail-modal');
        const content = document.getElementById('product-detail-content');
        content.innerHTML = '<div class="p-12 text-center text-gray-400"><i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i><p>Memuat rincian produk...</p></div>';
        modal.classList.remove('hidden');

        try {
            const res = await fetch(`/api/products/${productId}`);
            const json = await res.json();
            if (res.ok && json.data?.product) {
                const p = json.data.product;
                const reviews = p.reviews || [];

                let specsHtml = '';
                if (p.specifications && Object.keys(p.specifications).length > 0) {
                    specsHtml = Object.entries(p.specifications).map(([k, v]) => `
                        <div class="flex justify-between py-1.5 border-b border-dark-border text-xs">
                            <span class="text-gray-400 font-medium">${k}</span>
                            <span class="text-gray-200 font-semibold">${v}</span>
                        </div>
                    `).join('');
                }

                let vehiclesHtml = '';
                if (p.compatible_vehicles && p.compatible_vehicles.length > 0) {
                    vehiclesHtml = p.compatible_vehicles.map(v => `
                        <span class="px-2.5 py-1 rounded-lg text-xs bg-dark-bg text-gray-300 border border-dark-border">${v}</span>
                    `).join('');
                }

                let reviewsHtml = reviews.length === 0 ? '<p class="text-xs text-gray-500 py-3">Belum ada ulasan untuk produk ini.</p>' : reviews.map(r => `
                    <div class="py-3 border-b border-dark-border/60">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-bold text-white">${r.user_name}</span>
                            <div class="flex text-amber-400 text-xs">
                                ${Array(5).fill(0).map((_, i) => `<i class="${i < r.rating ? 'fa-solid' : 'fa-regular'} fa-star"></i>`).join('')}
                            </div>
                        </div>
                        <p class="text-xs text-gray-300 leading-relaxed">${r.comment}</p>
                    </div>
                `).join('');

                content.innerHTML = `
                    <button onclick="closeProductDetail()" class="absolute right-5 top-5 w-8 h-8 rounded-lg bg-dark-card2 text-gray-400 hover:text-white flex items-center justify-center z-10">
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 sm:p-8">
                        <!-- Product Gallery -->
                        <div>
                            <div class="relative w-full aspect-square rounded-2xl overflow-hidden bg-dark-bg border border-dark-border mb-3">
                                <img id="detail-main-img" src="${p.image_url}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex gap-2 overflow-x-auto pb-1">
                                ${(p.images || [p.image_url]).map(img => `
                                    <img src="${img}" onclick="document.getElementById('detail-main-img').src='${img}'" class="w-14 h-14 rounded-xl object-cover border border-dark-border cursor-pointer hover:border-brand-500 transition-all flex-shrink-0">
                                `).join('')}
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-brand-500/10 text-brand-400 border border-brand-500/20">${p.category}</span>
                                    <span class="text-xs text-gray-500 font-mono">SKU: ${p.sku || '-'}</span>
                                </div>

                                <h2 class="font-heading font-extrabold text-xl text-white mb-2">${p.name}</h2>
                                
                                <div class="flex items-center gap-2 mb-4 text-xs">
                                    <div class="flex items-center text-amber-400 gap-1 font-bold">
                                        <i class="fa-solid fa-star text-xs"></i>
                                        <span>${p.rating}</span>
                                    </div>
                                    <span class="text-gray-500">·</span>
                                    <span class="text-gray-400">${p.review_count} Ulasan</span>
                                    <span class="text-gray-500">·</span>
                                    <span class="${p.is_in_stock ? 'text-emerald-400' : 'text-rose-400'} font-semibold">
                                        ${p.is_in_stock ? `Stok: ${p.stock}` : 'Stok Habis'}
                                    </span>
                                </div>

                                <div class="p-3.5 rounded-2xl bg-dark-card2 border border-dark-border mb-4">
                                    <div class="font-heading font-extrabold text-2xl text-brand-500">
                                        ${formatRupiah(p.price)}
                                    </div>
                                    ${p.has_discount ? `
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-xs text-gray-500 line-through">${formatRupiah(p.original_price)}</span>
                                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-rose-500/20 text-rose-300 font-bold">Hemat ${p.discount_percent}%</span>
                                        </div>
                                    ` : ''}
                                </div>

                                <p class="text-xs text-gray-300 leading-relaxed mb-4">${p.description || ''}</p>
                            </div>

                            <div class="space-y-3 pt-4 border-t border-dark-border">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center rounded-xl bg-dark-bg border border-dark-border">
                                        <button onclick="changeDetailQty(-1)" class="w-8 h-8 text-sm text-gray-400 hover:text-white flex items-center justify-center">-</button>
                                        <span id="detail-qty" class="w-8 text-center text-xs font-bold text-white">1</span>
                                        <button onclick="changeDetailQty(1)" class="w-8 h-8 text-sm text-gray-400 hover:text-white flex items-center justify-center">+</button>
                                    </div>
                                    <button onclick="addCurrentDetailToCart(${p.id})" ${!p.is_in_stock ? 'disabled' : ''} class="flex-1 py-3 rounded-xl font-heading font-bold text-xs gradient-brand text-white shadow-lg shadow-brand-500/25 hover:opacity-95 transition-all flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-cart-plus"></i>
                                        <span>Tambah ke Keranjang</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs: Specs & Compatibility & Reviews -->
                    <div class="border-t border-dark-border p-6 sm:p-8 bg-dark-card2/40">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Specifications -->
                            <div>
                                <h4 class="font-heading font-bold text-sm text-white mb-2.5">Spesifikasi Teknis</h4>
                                <div class="space-y-1">
                                    ${specsHtml || '<p class="text-xs text-gray-500">Tidak ada spesifikasi tambahan.</p>'}
                                </div>

                                ${vehiclesHtml ? `
                                    <h4 class="font-heading font-bold text-sm text-white mt-4 mb-2">Kompatibilitas Kendaraan</h4>
                                    <div class="flex flex-wrap gap-1.5">${vehiclesHtml}</div>
                                ` : ''}
                            </div>

                            <!-- Customer Reviews -->
                            <div>
                                <div class="flex items-center justify-between mb-2.5">
                                    <h4 class="font-heading font-bold text-sm text-white">Ulasan Pembeli (${reviews.length})</h4>
                                    <button onclick="toggleWriteReviewForm()" class="text-xs text-brand-500 hover:underline font-semibold">Tulis Ulasan</button>
                                </div>

                                <!-- Write Review Form (Hidden) -->
                                <div id="write-review-box" class="hidden p-3.5 rounded-xl bg-dark-bg border border-dark-border mb-3 space-y-2.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-gray-300">Rating:</span>
                                        <select id="new-review-rating" class="bg-dark-card text-xs text-white rounded px-2 py-1 border border-dark-border">
                                            <option value="5">★★★★★ (5 Bintang)</option>
                                            <option value="4">★★★★☆ (4 Bintang)</option>
                                            <option value="3">★★★☆☆ (3 Bintang)</option>
                                            <option value="2">★★☆☆☆ (2 Bintang)</option>
                                            <option value="1">★☆☆☆☆ (1 Bintang)</option>
                                        </select>
                                    </div>
                                    <textarea id="new-review-comment" rows="2" placeholder="Bagikan pengalaman Anda menggunakan produk ini..." class="w-full bg-dark-card border border-dark-border rounded-lg p-2 text-xs text-white focus:outline-none"></textarea>
                                    <button onclick="submitProductReview(${p.id})" class="px-4 py-1.5 rounded-lg text-xs font-bold gradient-brand text-white">Kirim Ulasan</button>
                                </div>

                                <div class="max-h-56 overflow-y-auto pr-1">
                                    ${reviewsHtml}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
        } catch (e) {
            content.innerHTML = '<div class="p-8 text-center text-rose-400">Gagal memuat rincian produk.</div>';
        }
    }

    function closeProductDetail() {
        document.getElementById('product-detail-modal').classList.add('hidden');
    }

    let currentDetailQty = 1;
    function changeDetailQty(delta) {
        currentDetailQty = Math.max(1, currentDetailQty + delta);
        document.getElementById('detail-qty').textContent = currentDetailQty;
    }

    function addCurrentDetailToCart(productId) {
        addToCart(productId, currentDetailQty);
        closeProductDetail();
        currentDetailQty = 1;
    }

    function toggleWriteReviewForm() {
        const box = document.getElementById('write-review-box');
        if (box) box.classList.toggle('hidden');
    }

    async function submitProductReview(productId) {
        if (!state.token) {
            showToast('Silakan login terlebih dahulu untuk menulis ulasan.', 'error');
            openAuthModal('login');
            return;
        }

        const rating = document.getElementById('new-review-rating').value;
        const comment = document.getElementById('new-review-comment').value.trim();

        if (!comment) {
            showToast('Komentar ulasan tidak boleh kosong.', 'error');
            return;
        }

        try {
            const res = await fetch(`/api/products/${productId}/reviews`, {
                method: 'POST',
                headers: getAuthHeaders(),
                body: JSON.stringify({ rating: parseFloat(rating), comment: comment })
            });

            const json = await res.json();
            if (res.ok) {
                showToast('Ulasan Anda berhasil dikirim!', 'success');
                openProductDetail(productId);
            } else {
                showToast(json.message || 'Gagal mengirim ulasan.', 'error');
            }
        } catch (e) {
            showToast('Kesalahan koneksi ulasan.', 'error');
        }
    }

    /* ========================================================================= */
    /* WISHLIST TOGGLE & MODAL                                                   */
    /* ========================================================================= */
    async function toggleWishlist(productId, e) {
        if (e) e.stopPropagation();
        if (!state.token) {
            showToast('Silakan login terlebih dahulu untuk menyimpan wishlist.', 'info');
            openAuthModal('login');
            return;
        }

        try {
            const res = await fetch('/api/wishlist/toggle', {
                method: 'POST',
                headers: getAuthHeaders(),
                body: JSON.stringify({ product_id: productId })
            });
            const json = await res.json();
            if (res.ok && json.data) {
                if (json.data.is_wishlisted) {
                    state.wishlistIds.add(productId);
                    showToast('Produk ditambahkan ke wishlist!', 'success');
                } else {
                    state.wishlistIds.delete(productId);
                    showToast('Produk dihapus dari wishlist.', 'info');
                }
                localStorage.setItem('bengkelku_wishlist', JSON.stringify([...state.wishlistIds]));
                updateWishlistBadge();
                renderProductGrid(state.products);
            }
        } catch (err) {
            showToast('Gagal mengubah wishlist.', 'error');
        }
    }

    function updateWishlistBadge() {
        const badge = document.getElementById('wishlist-badge');
        const count = state.wishlistIds.size;
        if (count > 0) {
            badge.textContent = count;
            badge.classList.remove('hidden');
            badge.classList.add('flex');
        } else {
            badge.classList.add('hidden');
            badge.classList.remove('flex');
        }
    }

    async function openWishlistModal() {
        if (!state.token) {
            showToast('Silakan login untuk melihat wishlist.', 'info');
            openAuthModal('login');
            return;
        }

        const modal = document.getElementById('wishlist-modal');
        const container = document.getElementById('wishlist-items-container');
        container.innerHTML = '<div class="py-8 text-center text-gray-400"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memuat wishlist...</div>';
        modal.classList.remove('hidden');

        try {
            const res = await fetch('/api/wishlist', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                if (json.data.length === 0) {
                    container.innerHTML = '<div class="py-12 text-center text-gray-500"><i class="fa-regular fa-heart text-3xl mb-2 text-gray-600"></i><p>Wishlist masih kosong.</p></div>';
                } else {
                    container.innerHTML = json.data.map(p => `
                        <div class="pt-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="${p.image_url}" class="w-14 h-14 rounded-xl object-cover bg-dark-bg border border-dark-border flex-shrink-0">
                                <div class="min-w-0">
                                    <h4 class="font-bold text-xs text-white truncate">${p.name}</h4>
                                    <div class="text-xs font-semibold text-brand-500 mt-0.5">${formatRupiah(p.price)}</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button onclick="addToCart(${p.id}); closeWishlistModal();" class="px-3 py-1.5 rounded-lg text-xs font-bold gradient-brand text-white">
                                    + Keranjang
                                </button>
                                <button onclick="toggleWishlist(${p.id}); openWishlistModal();" class="text-xs text-rose-400 hover:text-rose-300 p-1.5" title="Hapus">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    `).join('');
                }
            }
        } catch (e) {
            container.innerHTML = '<div class="py-8 text-center text-rose-400">Gagal memuat wishlist.</div>';
        }
    }

    function closeWishlistModal() {
        document.getElementById('wishlist-modal').classList.add('hidden');
    }

    /* ========================================================================= */
    /* NOTIFICATIONS                                                             */
    /* ========================================================================= */
    function toggleNotifications() {
        const dd = document.getElementById('notif-dropdown');
        dd.classList.toggle('hidden');
        if (!dd.classList.contains('hidden') && state.token) {
            fetchNotifications();
        }
    }

    function renderNotifications() {
        const list = document.getElementById('notif-list');
        const badge = document.getElementById('notif-badge');
        list.innerHTML = '';

        const unread = state.notifications.filter(n => !n.is_read);
        if (unread.length > 0) {
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }

        if (state.notifications.length === 0) {
            list.innerHTML = '<div class="py-6 text-center text-xs text-gray-500">Tidak ada notifikasi saat ini.</div>';
            return;
        }

        state.notifications.forEach(n => {
            const item = document.createElement('div');
            item.className = `p-3 rounded-xl transition-colors ${n.is_read ? 'opacity-70' : 'bg-dark-card2'}`;
            item.innerHTML = `
                <div class="flex items-start gap-2.5">
                    <div class="w-2 h-2 rounded-full ${n.is_read ? 'bg-transparent' : 'bg-brand-500'} mt-1.5 flex-shrink-0"></div>
                    <div class="flex-1">
                        <div class="font-bold text-xs text-white">${n.title}</div>
                        <p class="text-[11px] text-gray-300 mt-0.5 leading-relaxed">${n.message}</p>
                        <div class="text-[10px] text-gray-500 mt-1">${formatDate(n.created_at)}</div>
                    </div>
                </div>
            `;
            list.appendChild(item);
        });
    }

    async function markAllNotificationsRead() {
        if (!state.token) return;
        try {
            await fetch('/api/notifications/read', { method: 'PATCH', headers: getAuthHeaders() });
            state.notifications.forEach(n => n.is_read = true);
            renderNotifications();
            showToast('Semua notifikasi ditandai dibaca.', 'info');
        } catch (e) {}
    }

    /* ========================================================================= */
    /* USER AUTHENTICATION & PORTAL                                              */
    /* ========================================================================= */
    function renderUserNav() {
        const container = document.getElementById('user-nav-container');
        const adminBtn = document.getElementById('admin-panel-shortcut');

        if (state.user && state.token) {
            // Show Admin shortcut if admin
            if (state.user.is_admin) {
                adminBtn.classList.remove('hidden');
            } else {
                adminBtn.classList.add('hidden');
            }

            container.innerHTML = `
                <div class="relative group">
                    <button onclick="openUserPortal()" class="flex items-center gap-2.5 p-1.5 pr-3 rounded-full bg-dark-card hover:bg-dark-card2 border border-dark-border transition-all">
                        <img src="${state.user.avatar_url || 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&h=100&fit=crop'}" class="w-8 h-8 rounded-full object-cover border border-dark-border">
                        <span class="text-xs font-bold text-white max-w-[90px] truncate hidden sm:inline">${state.user.name}</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-gray-400"></i>
                    </button>
                </div>
            `;
        } else {
            adminBtn.classList.add('hidden');
            container.innerHTML = `
                <button onclick="openAuthModal('login')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold gradient-brand text-white shadow-lg shadow-brand-500/20 hover:opacity-95 transition-all flex items-center gap-1.5">
                    <i class="fa-regular fa-user"></i>
                    <span>Masuk</span>
                </button>
            `;
        }
    }

    function openAuthModal(tab = 'login') {
        document.getElementById('auth-modal').classList.remove('hidden');
        switchAuthTab(tab);
    }

    function closeAuthModal() {
        document.getElementById('auth-modal').classList.add('hidden');
    }

    function switchAuthTab(tab) {
        const loginForm = document.getElementById('login-form');
        const regForm = document.getElementById('register-form');
        const tabLogin = document.getElementById('tab-btn-login');
        const tabReg = document.getElementById('tab-btn-register');

        if (tab === 'login') {
            loginForm.classList.remove('hidden');
            regForm.classList.add('hidden');
            tabLogin.className = 'flex-1 py-2 font-heading font-bold text-sm text-brand-500 border-b-2 border-brand-500 transition-colors';
            tabReg.className = 'flex-1 py-2 font-heading font-bold text-sm text-gray-400 border-b-2 border-transparent hover:text-gray-200 transition-colors';
        } else {
            loginForm.classList.add('hidden');
            regForm.classList.remove('hidden');
            tabReg.className = 'flex-1 py-2 font-heading font-bold text-sm text-brand-500 border-b-2 border-brand-500 transition-colors';
            tabLogin.className = 'flex-1 py-2 font-heading font-bold text-sm text-gray-400 border-b-2 border-transparent hover:text-gray-200 transition-colors';
        }
    }

    async function handleLoginSubmit(e) {
        e.preventDefault();
        const email = document.getElementById('login-email').value.trim();
        const password = document.getElementById('login-password').value;
        const btn = document.getElementById('login-submit-btn');

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Masuk...';

        try {
            const res = await fetch('/api/auth/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ email: email, password: password })
            });
            const json = await res.json();
            if (res.ok && json.data) {
                state.user = json.data.user;
                state.token = json.data.token;
                localStorage.setItem('bengkelku_user', JSON.stringify(state.user));
                localStorage.setItem('bengkelku_token', state.token);

                closeAuthModal();
                renderUserNav();
                showToast(`Selamat datang kembali, ${state.user.name}!`, 'success');

                if (state.user.is_admin) {
                    openAdminPanel();
                }
            } else {
                showToast(json.message || 'Login gagal.', 'error');
            }
        } catch (err) {
            showToast('Kesalahan koneksi saat login.', 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Masuk ke Akun';
        }
    }

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        const icon = btn.querySelector('i');
        if (icon) {
            icon.className = isPassword ? 'fa-regular fa-eye-slash text-xs' : 'fa-regular fa-eye text-xs';
        }
    }

    async function handleRegisterSubmit(e) {
        e.preventDefault();
        const name = document.getElementById('reg-name').value.trim();
        const email = document.getElementById('reg-email').value.trim();
        const phone = document.getElementById('reg-phone').value.trim();
        const password = document.getElementById('reg-password').value;
        const btn = document.getElementById('reg-submit-btn');

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Mendaftarkan...';

        try {
            const res = await fetch('/api/auth/register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ name, email, phone, password })
            });
            const json = await res.json();
            if (res.ok && json.data) {
                state.user = json.data.user;
                state.token = json.data.token;
                localStorage.setItem('bengkelku_user', JSON.stringify(state.user));
                localStorage.setItem('bengkelku_token', state.token);

                closeAuthModal();
                renderUserNav();
                showToast('Pendaftaran sukses! Anda mendapatkan 100 poin bonus!', 'success');
            } else {
                showToast(json.message || 'Pendaftaran gagal.', 'error');
            }
        } catch (err) {
            showToast('Kesalahan koneksi saat mendaftar.', 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Daftar & Dapatkan 100 Poin';
        }
    }

    async function handleLogout() {
        if (state.token) {
            try {
                await fetch('/api/auth/logout', { method: 'POST', headers: getAuthHeaders() });
            } catch (e) {}
        }
        state.user = null;
        state.token = null;
        localStorage.removeItem('bengkelku_user');
        localStorage.removeItem('bengkelku_token');
        renderUserNav();
        closeUserPortal();
        closeAdminPanel();
        showToast('Berhasil keluar (logout).', 'info');
    }

    /* ========================================================================= */
    /* CUSTOMER PORTAL (Akun Saya)                                               */
    /* ========================================================================= */
    function openUserPortal(defaultTab = 'orders') {
        if (!state.user) {
            openAuthModal('login');
            return;
        }

        document.getElementById('portal-user-name').textContent = state.user.name;
        document.getElementById('portal-user-email').textContent = state.user.email;
        document.getElementById('portal-user-tier').textContent = state.user.member_level || 'Bronze';
        document.getElementById('portal-user-points').textContent = state.user.loyalty_points || 0;
        document.getElementById('portal-user-avatar').src = state.user.avatar_url || 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100&h=100&fit=crop';

        document.getElementById('edit-profile-name').value = state.user.name;
        document.getElementById('edit-profile-phone').value = state.user.phone || '';

        document.getElementById('user-portal-modal').classList.remove('hidden');
        switchPortalTab(defaultTab);
    }

    function closeUserPortal() {
        document.getElementById('user-portal-modal').classList.add('hidden');
    }

    function switchPortalTab(tab) {
        ['orders', 'bookings', 'addresses', 'profile'].forEach(t => {
            const btn = document.getElementById(`portal-tab-${t}`);
            const content = document.getElementById(`portal-content-${t}`);
            if (t === tab) {
                btn.className = 'px-4 py-2 rounded-xl text-xs font-bold bg-brand-500 text-white transition-all flex items-center gap-2 flex-shrink-0';
                content.classList.remove('hidden');
            } else {
                btn.className = 'px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0';
                content.classList.add('hidden');
            }
        });

        if (tab === 'orders') fetchUserOrders();
        if (tab === 'bookings') fetchUserBookings();
        if (tab === 'addresses') fetchUserAddresses();
    }

    async function fetchUserOrders() {
        const list = document.getElementById('portal-orders-list');
        list.innerHTML = '<div class="py-8 text-center text-gray-400"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memuat pesanan...</div>';

        try {
            const res = await fetch('/api/orders', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                if (json.data.length === 0) {
                    list.innerHTML = '<div class="py-12 text-center text-gray-500"><i class="fa-solid fa-receipt text-3xl mb-2 text-gray-600"></i><p>Belum ada riwayat pesanan.</p></div>';
                    return;
                }

                list.innerHTML = json.data.map(o => {
                    const statusColors = {
                        'Menunggu Konfirmasi': 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                        'Dikonfirmasi': 'bg-blue-500/10 text-blue-400 border-blue-500/30',
                        'Diproses': 'bg-brand-500/10 text-brand-400 border-brand-500/30',
                        'Siap Diambil': 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
                        'Selesai': 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40',
                        'Dibatalkan': 'bg-rose-500/10 text-rose-400 border-rose-500/30'
                    };
                    const badge = statusColors[o.status] || 'bg-gray-500/10 text-gray-400';

                    const itemsList = (o.items || []).map(i => `
                        <div class="flex justify-between text-xs py-1">
                            <span class="text-gray-300">${i.quantity}x ${i.product_name}</span>
                            <span class="text-gray-200 font-semibold">${formatRupiah(i.subtotal)}</span>
                        </div>
                    `).join('');

                    return `
                        <div class="p-4 rounded-2xl bg-dark-card2 border border-dark-border">
                            <div class="flex items-center justify-between pb-2 mb-2 border-b border-dark-border/60">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-xs text-brand-500">#${o.order_number}</span>
                                    <span class="text-[10px] text-gray-500">${formatDate(o.created_at)}</span>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border ${badge}">${o.status}</span>
                            </div>
                            <div class="divide-y divide-dark-border/30 mb-3">${itemsList}</div>
                            <div class="flex items-center justify-between pt-2 border-t border-dark-border/60 text-xs">
                                <span class="text-gray-400">Total Tagihan: <span class="text-white font-bold">${formatRupiah(o.total)}</span></span>
                                ${['Menunggu Konfirmasi', 'Dikonfirmasi'].includes(o.status) ? `
                                    <button onclick="cancelOrder(${o.id})" class="text-xs text-rose-400 hover:text-rose-300 font-semibold">Batalkan Pesanan</button>
                                ` : ''}
                            </div>
                        </div>
                    `;
                }).join('');
            }
        } catch (e) {
            list.innerHTML = '<div class="py-8 text-center text-rose-400">Gagal memuat pesanan.</div>';
        }
    }

    async function cancelOrder(orderId) {
        if (!confirm('Yakin ingin membatalkan pesanan ini?')) return;
        try {
            const res = await fetch(`/api/orders/${orderId}/cancel`, { method: 'PATCH', headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok) {
                showToast('Pesanan berhasil dibatalkan.', 'info');
                fetchUserOrders();
            } else {
                showToast(json.message || 'Gagal membatalkan pesanan.', 'error');
            }
        } catch (e) {
            showToast('Kesalahan koneksi.', 'error');
        }
    }

    async function fetchUserBookings() {
        const list = document.getElementById('portal-bookings-list');
        list.innerHTML = '<div class="py-8 text-center text-gray-400"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memuat booking...</div>';

        try {
            const res = await fetch('/api/bookings', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                if (json.data.length === 0) {
                    list.innerHTML = '<div class="py-12 text-center text-gray-500"><i class="fa-solid fa-calendar-check text-3xl mb-2 text-gray-600"></i><p>Belum ada jadwal booking servis.</p></div>';
                    return;
                }

                list.innerHTML = json.data.map(b => `
                    <div class="p-4 rounded-2xl bg-dark-card2 border border-dark-border">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-dark-border/60">
                            <span class="font-mono font-bold text-xs text-brand-500">#${b.booking_number}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">${b.status}</span>
                        </div>
                        <h4 class="font-bold text-sm text-white">${b.service ? b.service.name : 'Layanan Servis'}</h4>
                        <div class="grid grid-cols-2 gap-2 text-xs text-gray-300 my-2">
                            <div><i class="fa-regular fa-calendar text-brand-500 mr-1.5"></i> ${formatDate(b.booking_date)}</div>
                            <div><i class="fa-regular fa-clock text-brand-500 mr-1.5"></i> ${b.time_slot}</div>
                            <div class="col-span-2"><i class="fa-solid fa-car text-brand-500 mr-1.5"></i> ${b.vehicle_info}</div>
                        </div>
                    </div>
                `).join('');
            }
        } catch (e) {
            list.innerHTML = '<div class="py-8 text-center text-rose-400">Gagal memuat jadwal booking.</div>';
        }
    }

    async function fetchUserAddresses() {
        const list = document.getElementById('portal-addresses-list');
        list.innerHTML = '<div class="py-8 text-center text-gray-400"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memuat alamat...</div>';

        try {
            const res = await fetch('/api/addresses', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                state.user.addresses = json.data;
                localStorage.setItem('bengkelku_user', JSON.stringify(state.user));

                if (json.data.length === 0) {
                    list.innerHTML = '<div class="py-8 text-center text-gray-500 text-xs">Belum ada alamat tersimpan. Klik "+ Tambah Alamat" di atas.</div>';
                    return;
                }

                list.innerHTML = json.data.map(a => `
                    <div class="p-3.5 rounded-xl bg-dark-card2 border ${a.is_default ? 'border-brand-500/50' : 'border-dark-border'} flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-white">${a.label}</span>
                                ${a.is_default ? '<span class="text-[9px] px-1.5 py-0.5 rounded bg-brand-500 text-white font-bold">Utama</span>' : ''}
                            </div>
                            <div class="text-xs text-gray-300 mt-1">${a.recipient_name} · ${a.phone}</div>
                            <div class="text-[11px] text-gray-400">${a.address}, ${a.city}, ${a.province} ${a.postal_code}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            ${!a.is_default ? `<button onclick="setDefaultAddress(${a.id})" class="text-xs text-gray-400 hover:text-white font-semibold">Jadikan Utama</button>` : ''}
                            <button onclick="deleteAddress(${a.id})" class="text-xs text-rose-400 hover:text-rose-300 ml-2"><i class="fa-regular fa-trash-can"></i></button>
                        </div>
                    </div>
                `).join('');
            }
        } catch (e) {
            list.innerHTML = '<div class="py-8 text-center text-rose-400">Gagal memuat alamat.</div>';
        }
    }

    function toggleAddAddressForm() {
        document.getElementById('add-address-form-box').classList.toggle('hidden');
    }

    async function submitNewAddress() {
        const label = document.getElementById('new-addr-label').value.trim();
        const recipient = document.getElementById('new-addr-recipient').value.trim();
        const phone = document.getElementById('new-addr-phone').value.trim();
        const address = document.getElementById('new-addr-address').value.trim();
        const city = document.getElementById('new-addr-city').value.trim();
        const province = document.getElementById('new-addr-province').value.trim();
        const postal = document.getElementById('new-addr-postal').value.trim();

        if (!recipient || !address || !city) {
            showToast('Lengkapi nama, alamat, dan kota.', 'error');
            return;
        }

        try {
            const res = await fetch('/api/addresses', {
                method: 'POST',
                headers: getAuthHeaders(),
                body: JSON.stringify({
                    label: label || 'Rumah',
                    recipient_name: recipient,
                    phone: phone || state.user.phone,
                    address: address,
                    city: city,
                    province: province || 'DKI Jakarta',
                    postal_code: postal || '10000',
                    is_default: false
                })
            });
            if (res.ok) {
                showToast('Alamat berhasil disimpan.', 'success');
                toggleAddAddressForm();
                fetchUserAddresses();
            }
        } catch (e) {
            showToast('Gagal menyimpan alamat.', 'error');
        }
    }

    async function setDefaultAddress(id) {
        try {
            const res = await fetch(`/api/addresses/${id}/default`, { method: 'PATCH', headers: getAuthHeaders() });
            if (res.ok) {
                showToast('Alamat utama diperbarui.', 'success');
                fetchUserAddresses();
            }
        } catch (e) {}
    }

    async function deleteAddress(id) {
        if (!confirm('Hapus alamat ini?')) return;
        try {
            const res = await fetch(`/api/addresses/${id}`, { method: 'DELETE', headers: getAuthHeaders() });
            if (res.ok) {
                showToast('Alamat berhasil dihapus.', 'info');
                fetchUserAddresses();
            }
        } catch (e) {}
    }

    async function submitProfileUpdate(e) {
        e.preventDefault();
        const name = document.getElementById('edit-profile-name').value.trim();
        const phone = document.getElementById('edit-profile-phone').value.trim();

        try {
            const res = await fetch('/api/auth/profile', {
                method: 'PUT',
                headers: getAuthHeaders(),
                body: JSON.stringify({ name, phone })
            });
            const json = await res.json();
            if (res.ok && json.data) {
                state.user = json.data.user;
                localStorage.setItem('bengkelku_user', JSON.stringify(state.user));
                renderUserNav();
                showToast('Profil Anda berhasil diperbarui!', 'success');
            }
        } catch (e) {
            showToast('Gagal memperbarui profil.', 'error');
        }
    }

    /* ========================================================================= */
    /* ADMIN MANAGEMENT PANEL                                                    */
    /* ========================================================================= */
    function openAdminPanel() {
        if (!state.user || !state.user.is_admin) {
            showToast('Akses dibatasi hanya untuk Administrator.', 'error');
            return;
        }
        document.getElementById('admin-panel-modal').classList.remove('hidden');
        switchAdminTab('overview');
    }

    function closeAdminPanel() {
        document.getElementById('admin-panel-modal').classList.add('hidden');
    }

    function switchAdminTab(tab) {
        ['overview', 'products', 'services', 'orders', 'bookings', 'users'].forEach(t => {
            const btn = document.getElementById(`admin-tab-${t}`);
            const content = document.getElementById(`admin-content-${t}`);
            if (t === tab) {
                btn.className = 'px-4 py-2 rounded-xl text-xs font-bold bg-brand-500 text-white transition-all flex items-center gap-2 flex-shrink-0';
                content.classList.remove('hidden');
            } else {
                btn.className = 'px-4 py-2 rounded-xl text-xs font-bold bg-dark-card2 hover:bg-dark-bg text-gray-400 hover:text-white border border-dark-border transition-all flex items-center gap-2 flex-shrink-0';
                content.classList.add('hidden');
            }
        });

        if (tab === 'overview') fetchAdminStats();
        if (tab === 'products') fetchAdminProducts();
        if (tab === 'services') fetchAdminServices();
        if (tab === 'orders') fetchAdminOrders();
        if (tab === 'bookings') fetchAdminBookings();
        if (tab === 'users') fetchAdminUsers();
    }

    async function fetchAdminStats() {
        try {
            const res = await fetch('/api/admin/stats', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                const d = json.data;
                document.getElementById('admin-stat-revenue').textContent = formatRupiah(d.total_revenue);
                document.getElementById('admin-stat-orders').textContent = d.total_orders;
                document.getElementById('admin-stat-bookings').textContent = d.total_bookings;
                document.getElementById('admin-stat-users').textContent = d.total_users;

                // Recent Orders list
                const roList = document.getElementById('admin-recent-orders-list');
                roList.innerHTML = (d.recent_orders || []).map(o => `
                    <div class="p-3 rounded-xl bg-dark-bg border border-dark-border flex items-center justify-between text-xs">
                        <div>
                            <span class="font-mono font-bold text-brand-500">#${o.order_number}</span>
                            <span class="text-gray-400 ml-2">${formatRupiah(o.total)}</span>
                        </div>
                        <span class="text-[10px] font-bold text-amber-400">${o.status}</span>
                    </div>
                `).join('') || '<div class="text-xs text-gray-500">Belum ada pesanan.</div>';

                // Recent Bookings list
                const rbList = document.getElementById('admin-recent-bookings-list');
                rbList.innerHTML = (d.recent_bookings || []).map(b => `
                    <div class="p-3 rounded-xl bg-dark-bg border border-dark-border flex items-center justify-between text-xs">
                        <div>
                            <span class="font-mono font-bold text-emerald-400">#${b.booking_number}</span>
                            <span class="text-gray-300 ml-2">${b.service ? b.service.name : 'Servis'}</span>
                        </div>
                        <span class="text-[10px] font-bold text-blue-400">${b.status}</span>
                    </div>
                `).join('') || '<div class="text-xs text-gray-500">Belum ada booking.</div>';
            }
        } catch (e) {
            console.error('Failed to load admin stats', e);
        }
    }

    async function fetchAdminProducts() {
        const tbody = document.getElementById('admin-products-table-body');
        tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-gray-400">Memuat data produk...</td></tr>';

        try {
            const res = await fetch('/api/products?all=true');
            const json = await res.json();
            if (res.ok && json.data) {
                document.getElementById('admin-products-count').textContent = `Total: ${json.data.length} Produk`;
                tbody.innerHTML = json.data.map(p => `
                    <tr class="hover:bg-dark-card2/50 transition-colors">
                        <td class="p-3 flex items-center gap-3">
                            <img src="${p.image_url}" class="w-10 h-10 rounded-lg object-cover bg-dark-bg border border-dark-border">
                            <div>
                                <div class="font-bold text-white">${p.name}</div>
                                <div class="text-[10px] text-gray-500 font-mono">${p.sku || '-'}</div>
                            </div>
                        </td>
                        <td class="p-3 text-gray-300">${p.category}</td>
                        <td class="p-3 font-semibold text-brand-500">${formatRupiah(p.price)}</td>
                        <td class="p-3">
                            <input type="number" value="${p.stock}" onchange="updateProductStock(${p.id}, this.value)" class="w-16 bg-dark-bg border border-dark-border rounded px-2 py-1 text-xs text-white">
                        </td>
                        <td class="p-3">
                            <button onclick="toggleAdminPopular(${p.id})" class="px-2 py-0.5 rounded text-[10px] font-bold ${p.is_popular ? 'bg-brand-500/20 text-brand-400 border border-brand-500/40' : 'bg-gray-800 text-gray-500'}">
                                ${p.is_popular ? 'Ya' : 'Tidak'}
                            </button>
                        </td>
                        <td class="p-3 text-right">
                            <button onclick="deleteProduct(${p.id})" class="text-xs text-rose-400 hover:text-rose-300 p-1" title="Hapus">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-rose-400">Gagal memuat produk.</td></tr>';
        }
    }

    async function updateProductStock(id, newStock) {
        try {
            const res = await fetch(`/api/admin/products/${id}/stock`, {
                method: 'PATCH',
                headers: getAuthHeaders(),
                body: JSON.stringify({ stock: parseInt(newStock) })
            });
            if (res.ok) {
                showToast('Stok produk diperbarui.', 'success');
                fetchProducts();
            }
        } catch (e) {}
    }

    async function toggleAdminPopular(id) {
        try {
            const res = await fetch(`/api/admin/products/${id}/toggle-popular`, {
                method: 'PATCH',
                headers: getAuthHeaders()
            });
            if (res.ok) {
                showToast('Status populer produk diubah.', 'success');
                fetchAdminProducts();
                fetchProducts();
            }
        } catch (e) {}
    }

    async function deleteProduct(id) {
        if (!confirm('Hapus produk ini secara permanen?')) return;
        try {
            const res = await fetch(`/api/admin/products/${id}`, {
                method: 'DELETE',
                headers: getAuthHeaders()
            });
            if (res.ok) {
                showToast('Produk berhasil dihapus.', 'info');
                fetchAdminProducts();
                fetchProducts();
            }
        } catch (e) {}
    }

    function openAddProductModal() {
        document.getElementById('admin-add-product-modal').classList.remove('hidden');
    }
    function closeAddProductModal() {
        document.getElementById('admin-add-product-modal').classList.add('hidden');
    }

    async function submitNewProduct(e) {
        e.preventDefault();
        const payload = {
            name: document.getElementById('new-prod-name').value.trim(),
            category: document.getElementById('new-prod-category').value,
            brand: document.getElementById('new-prod-brand').value.trim() || 'BengkelKu',
            price: parseFloat(document.getElementById('new-prod-price').value),
            original_price: document.getElementById('new-prod-orig-price').value ? parseFloat(document.getElementById('new-prod-orig-price').value) : null,
            stock: parseInt(document.getElementById('new-prod-stock').value),
            image_url: document.getElementById('new-prod-image').value.trim() || null,
            description: document.getElementById('new-prod-desc').value.trim() || '',
            is_popular: document.getElementById('new-prod-popular').checked,
            is_new: document.getElementById('new-prod-new').checked
        };

        try {
            const res = await fetch('/api/admin/products', {
                method: 'POST',
                headers: getAuthHeaders(),
                body: JSON.stringify(payload)
            });
            if (res.ok) {
                showToast('Produk baru berhasil disimpan!', 'success');
                closeAddProductModal();
                fetchAdminProducts();
                fetchProducts();
            } else {
                showToast('Gagal menyimpan produk.', 'error');
            }
        } catch (e) {
            showToast('Kesalahan koneksi.', 'error');
        }
    }

    async function fetchAdminServices() {
        const tbody = document.getElementById('admin-services-table-body');
        tbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-gray-400">Memuat layanan...</td></tr>';

        try {
            const res = await fetch('/api/services');
            const json = await res.json();
            if (res.ok && json.data) {
                document.getElementById('admin-services-count').textContent = `Total: ${json.data.length} Layanan`;
                tbody.innerHTML = json.data.map(s => `
                    <tr class="hover:bg-dark-card2/50 transition-colors">
                        <td class="p-3 font-bold text-white">${s.name}</td>
                        <td class="p-3 text-gray-300">${s.category}</td>
                        <td class="p-3 font-semibold text-emerald-400">${formatRupiah(s.price)}</td>
                        <td class="p-3 text-gray-400">${s.duration_text}</td>
                        <td class="p-3 text-right">
                            <button onclick="deleteService(${s.id})" class="text-xs text-rose-400 hover:text-rose-300 p-1" title="Hapus">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-rose-400">Gagal memuat layanan.</td></tr>';
        }
    }

    function openAddServiceModal() {
        document.getElementById('admin-add-service-modal').classList.remove('hidden');
    }
    function closeAddServiceModal() {
        document.getElementById('admin-add-service-modal').classList.add('hidden');
    }

    async function submitNewService(e) {
        e.preventDefault();
        const includesRaw = document.getElementById('new-svc-includes').value.trim();
        const includes = includesRaw ? includesRaw.split(',').map(s => s.trim()).filter(Boolean) : [];

        const payload = {
            name: document.getElementById('new-svc-name').value.trim(),
            category: document.getElementById('new-svc-category').value,
            duration_minutes: parseInt(document.getElementById('new-svc-duration').value),
            price: parseFloat(document.getElementById('new-svc-price').value),
            original_price: document.getElementById('new-svc-orig-price').value ? parseFloat(document.getElementById('new-svc-orig-price').value) : null,
            includes: includes,
            description: document.getElementById('new-svc-desc').value.trim() || ''
        };

        try {
            const res = await fetch('/api/admin/services', {
                method: 'POST',
                headers: getAuthHeaders(),
                body: JSON.stringify(payload)
            });
            if (res.ok) {
                showToast('Layanan servis baru berhasil ditambahkan!', 'success');
                closeAddServiceModal();
                fetchAdminServices();
                fetchServices();
            } else {
                showToast('Gagal menyimpan layanan.', 'error');
            }
        } catch (e) {
            showToast('Kesalahan koneksi.', 'error');
        }
    }

    async function deleteService(id) {
        if (!confirm('Hapus layanan servis ini?')) return;
        try {
            const res = await fetch(`/api/admin/services/${id}`, {
                method: 'DELETE',
                headers: getAuthHeaders()
            });
            if (res.ok) {
                showToast('Layanan berhasil dihapus.', 'info');
                fetchAdminServices();
                fetchServices();
            }
        } catch (e) {}
    }

    async function fetchAdminOrders() {
        const tbody = document.getElementById('admin-orders-table-body');
        tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-gray-400">Memuat pesanan...</td></tr>';

        try {
            const res = await fetch('/api/orders', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                tbody.innerHTML = json.data.map(o => `
                    <tr class="hover:bg-dark-card2/50 transition-colors">
                        <td class="p-3 font-mono font-bold text-brand-500">#${o.order_number}</td>
                        <td class="p-3 text-white">${o.user ? o.user.name : 'Tamu'}</td>
                        <td class="p-3 text-gray-300">${o.items ? o.items.length : 0} barang</td>
                        <td class="p-3 font-semibold text-white">${formatRupiah(o.total)}</td>
                        <td class="p-3 font-bold text-amber-400 text-xs">${o.status}</td>
                        <td class="p-3 text-right">
                            <select onchange="updateAdminOrderStatus(${o.id}, this.value)" class="bg-dark-bg border border-dark-border text-xs text-white rounded px-2 py-1">
                                <option value="" disabled selected>Ubah Status...</option>
                                <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                                <option value="Dikonfirmasi">Dikonfirmasi</option>
                                <option value="Diproses">Diproses</option>
                                <option value="Siap Diambil">Siap Diambil</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Dibatalkan">Dibatalkan</option>
                            </select>
                        </td>
                    </tr>
                `).join('');
            }
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-rose-400">Gagal memuat pesanan.</td></tr>';
        }
    }

    async function updateAdminOrderStatus(id, status) {
        try {
            const res = await fetch(`/api/orders/${id}/status`, {
                method: 'PATCH',
                headers: getAuthHeaders(),
                body: JSON.stringify({ status: status })
            });
            if (res.ok) {
                showToast(`Status order #${id} diubah ke ${status}.`, 'success');
                fetchAdminOrders();
            }
        } catch (e) {}
    }

    async function fetchAdminBookings() {
        const tbody = document.getElementById('admin-bookings-table-body');
        tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-gray-400">Memuat booking servis...</td></tr>';

        try {
            const res = await fetch('/api/bookings', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                tbody.innerHTML = json.data.map(b => `
                    <tr class="hover:bg-dark-card2/50 transition-colors">
                        <td class="p-3 font-mono font-bold text-emerald-400">#${b.booking_number}</td>
                        <td class="p-3 text-white">${b.service ? b.service.name : '-'}</td>
                        <td class="p-3 text-gray-300">${formatDate(b.booking_date)} · ${b.time_slot}</td>
                        <td class="p-3 text-gray-400">${b.vehicle_info}</td>
                        <td class="p-3 font-bold text-blue-400 text-xs">${b.status}</td>
                        <td class="p-3 text-right">
                            <select onchange="updateAdminBookingStatus(${b.id}, this.value)" class="bg-dark-bg border border-dark-border text-xs text-white rounded px-2 py-1">
                                <option value="" disabled selected>Ubah Status...</option>
                                <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                                <option value="Dikonfirmasi">Dikonfirmasi</option>
                                <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Dibatalkan">Dibatalkan</option>
                            </select>
                        </td>
                    </tr>
                `).join('');
            }
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-rose-400">Gagal memuat booking.</td></tr>';
        }
    }

    async function updateAdminBookingStatus(id, status) {
        try {
            const res = await fetch(`/api/bookings/${id}/status`, {
                method: 'PATCH',
                headers: getAuthHeaders(),
                body: JSON.stringify({ status: status })
            });
            if (res.ok) {
                showToast(`Status booking #${id} diubah ke ${status}.`, 'success');
                fetchAdminBookings();
            }
        } catch (e) {}
    }

    async function fetchAdminUsers() {
        const tbody = document.getElementById('admin-users-table-body');
        tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-gray-400">Memuat data user...</td></tr>';

        try {
            const res = await fetch('/api/admin/users', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                tbody.innerHTML = json.data.map(u => `
                    <tr class="hover:bg-dark-card2/50 transition-colors">
                        <td class="p-3 font-bold text-white flex items-center gap-2">
                            <span>${u.name}</span>
                            ${u.is_admin ? '<span class="text-[9px] px-1.5 py-0.5 rounded bg-purple-500/20 text-purple-300 font-bold">Admin</span>' : ''}
                        </td>
                        <td class="p-3 text-gray-300">${u.email}<br><span class="text-gray-500 text-[10px]">${u.phone || '-'}</span></td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">${u.member_level || 'Bronze'}</span></td>
                        <td class="p-3 font-semibold text-brand-400">${u.loyalty_points || 0}</td>
                        <td class="p-3 text-gray-300">${u.orders_count || 0}</td>
                        <td class="p-3 text-gray-300">${u.bookings_count || 0}</td>
                    </tr>
                `).join('');
            }
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-rose-400">Gagal memuat user.</td></tr>';
        }
    }

    /* ========================================================================= */
    /* LIVE SEARCH & SORTING HELPERS                                             */
    /* ========================================================================= */
    let searchDebounce = null;
    function setupSearchInput() {
        const input = document.getElementById('global-search-input');
        const clearBtn = document.getElementById('search-clear-btn');

        input.addEventListener('input', (e) => {
            const query = e.target.value.trim();
            if (query) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }

            clearTimeout(searchDebounce);
            searchDebounce = setTimeout(() => {
                state.searchQuery = query;
                fetchProducts();
            }, 300);
        });

        clearBtn.addEventListener('click', () => {
            input.value = '';
            clearBtn.classList.add('hidden');
            state.searchQuery = '';
            fetchProducts();
        });
    }

    function onSortChange(value) {
        state.currentSort = value;
        fetchProducts();
    }

    function resetFilters() {
        state.currentCategory = 'Semua';
        state.searchQuery = '';
        state.currentSort = 'Populer';
        document.getElementById('global-search-input').value = '';
        document.getElementById('search-clear-btn').classList.add('hidden');
        document.getElementById('product-sort-select').value = 'Populer';
        renderCategoryChips();
        fetchProducts();
    }

    function scrollToSection(id) {
        const el = document.getElementById(id);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth' });
        }
    }
</script>
@endpush
@endsection
