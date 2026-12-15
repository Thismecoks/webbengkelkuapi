@extends('layouts.app')

@section('title', 'BengkelKu - Solusi Otomotif Terpercaya')

@section('content')
<!-- Header Navbar (Nordic Warmth Top App Bar) -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-nordic-stroke">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between gap-2 sm:gap-3">
        <!-- Left: Hamburger Menu + Brand -->
        <div class="flex items-center gap-2 sm:gap-3 relative shrink-0" id="quick-nav-container">
            <button type="button" onclick="toggleQuickNavMenu(event)" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg hover:bg-nordic-soft text-nordic-onyx flex items-center justify-center transition-colors" aria-label="Menu Navigasi">
                <i class="fa-solid fa-bars text-sm sm:text-base"></i>
            </button>

            <!-- Quick Nav Dropdown -->
            <div id="quick-nav-dropdown" class="hidden absolute left-0 top-12 w-60 rounded-2xl bg-white border border-nordic-stroke shadow-xl p-2 z-50">
                <a href="javascript:void(0)" onclick="closeQuickNavMenu(); scrollToSection('catalog-section');" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold text-nordic-onyx hover:bg-nordic-soft transition-colors">
                    <i class="fa-solid fa-box-open w-4 text-center text-nordic-terracotta"></i>
                    <span>Katalog Sparepart</span>
                </a>
                <a href="javascript:void(0)" onclick="closeQuickNavMenu(); scrollToSection('daily-deals-section');" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold text-nordic-onyx hover:bg-nordic-soft transition-colors">
                    <i class="fa-solid fa-tag w-4 text-center text-nordic-terracotta"></i>
                    <span>Promo Hari Ini</span>
                </a>
                <a href="javascript:void(0)" onclick="closeQuickNavMenu(); scrollToSection('services-section');" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold text-nordic-onyx hover:bg-nordic-soft transition-colors">
                    <i class="fa-solid fa-screwdriver-wrench w-4 text-center text-nordic-onyx"></i>
                    <span>Layanan & Servis</span>
                </a>
                <a href="javascript:void(0)" onclick="closeQuickNavMenu(); openBookingWizard();" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold text-nordic-onyx hover:bg-nordic-soft transition-colors">
                    <i class="fa-regular fa-calendar-check w-4 text-center text-emerald-600"></i>
                    <span>Booking Servis</span>
                </a>
                <div class="my-1 border-t border-nordic-stroke"></div>
                <a href="/docs" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold text-nordic-ash hover:bg-nordic-soft hover:text-nordic-onyx transition-colors">
                    <i class="fa-solid fa-code w-4 text-center text-nordic-terracotta"></i>
                    <span>Dokumentasi API</span>
                </a>
            </div>
        </div>

        <!-- Center: Spaced Minimalist Wordmark -->
        <a href="/" class="flex flex-col items-center justify-center group select-none min-w-0 shrink-0">
            <span class="font-heading font-bold text-[12px] sm:text-[14px] tracking-[0.14em] sm:tracking-[0.26em] text-nordic-onyx uppercase leading-none whitespace-nowrap">BENGKELKU</span>
            <span class="text-[7.5px] sm:text-[9px] font-medium tracking-[0.12em] sm:tracking-[0.26em] text-nordic-ash uppercase mt-0.5 sm:mt-1 leading-none whitespace-nowrap">OTOMOTIF &amp; SERVIS</span>
        </a>

        <!-- Right: Utility Actions -->
        <div class="flex items-center gap-1 sm:gap-2.5 shrink-0">
            <a href="/docs" class="hidden lg:flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-nordic-soft hover:bg-nordic-stroke text-nordic-onyx transition-colors">
                <i class="fa-solid fa-code text-nordic-terracotta"></i>
                <span>API Docs</span>
            </a>

            <!-- Wishlist Button -->
            <button onclick="openWishlistModal()" class="relative w-8 h-8 sm:w-9 sm:h-9 rounded-lg hover:bg-nordic-soft text-nordic-onyx hover:text-nordic-terracotta transition-colors flex items-center justify-center" title="Wishlist">
                <i class="fa-regular fa-heart text-[16px] sm:text-[18px]"></i>
                <span id="wishlist-badge" class="hidden absolute top-0.5 right-0.5 min-w-[14px] h-[14px] px-1 rounded-full bg-nordic-terracotta text-white text-[9px] font-bold flex items-center justify-center">0</span>
            </button>

            <!-- Cart Button -->
            <button onclick="openCartDrawer()" class="relative w-8 h-8 sm:w-9 sm:h-9 rounded-lg hover:bg-nordic-soft text-nordic-onyx hover:text-nordic-terracotta transition-colors flex items-center justify-center" title="Keranjang">
                <i class="fa-solid fa-bag-shopping text-[16px] sm:text-[18px]"></i>
                <span id="cart-badge" class="hidden absolute top-0.5 right-0.5 min-w-[14px] h-[14px] px-1 rounded-full bg-nordic-terracotta text-white text-[9px] font-bold flex items-center justify-center shadow-sm">0</span>
            </button>

            <!-- Notifications Dropdown -->
            <div class="relative" id="notif-nav-container">
                <button onclick="toggleNotifications()" class="relative w-8 h-8 sm:w-9 sm:h-9 rounded-lg hover:bg-nordic-soft text-nordic-onyx hover:text-nordic-terracotta transition-colors flex items-center justify-center" title="Notifikasi">
                    <i class="fa-regular fa-bell text-[16px] sm:text-[18px]"></i>
                    <span id="notif-badge" class="hidden absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-nordic-terracotta"></span>
                </button>

                <!-- Notifications Dropdown Panel -->
                <div id="notif-dropdown" class="hidden absolute right-0 mt-3 w-80 sm:w-96 rounded-2xl bg-white border border-nordic-stroke shadow-xl p-4 z-50">
                    <div class="flex items-center justify-between pb-3 border-b border-nordic-stroke">
                        <span class="font-heading font-bold text-sm text-nordic-onyx">Notifikasi</span>
                        <button onclick="markAllNotificationsRead()" class="text-[11px] text-nordic-terracotta hover:underline font-semibold">Tandai Sudah Dibaca</button>
                    </div>
                    <div id="notif-list" class="max-h-72 overflow-y-auto divide-y divide-nordic-stroke py-1">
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

<main class="flex-1 pb-20 bg-white">
    <!-- Search Pill Field & Hero Banner Card -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-2 space-y-5">
        <!-- Search Pill Field (44px high, 12px radius, #ECECED border) -->
        <div class="max-w-2xl mx-auto lg:max-w-none">
            <div class="relative flex items-center h-11 rounded-xl border border-nordic-stroke bg-white px-3.5 focus-within:border-nordic-onyx transition-colors">
                <i class="fa-solid fa-magnifying-glass text-nordic-ash text-sm mr-3 flex-shrink-0"></i>
                <input type="text" id="global-search-input" placeholder="Cari oli, ban, filter, aki, kampas rem..." class="w-full bg-transparent text-xs sm:text-sm text-nordic-onyx placeholder-nordic-ash focus:outline-none">
                <button id="search-clear-btn" class="hidden text-nordic-ash hover:text-nordic-onyx mr-2" aria-label="Hapus pencarian">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
                <button type="button" onclick="scrollToSection('catalog-section')" class="text-nordic-onyx hover:text-nordic-terracotta pl-2.5 border-l border-nordic-stroke transition-colors" title="Filter & Urutkan">
                    <i class="fa-solid fa-sliders text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Warm Editorial Hero Banner Card (#FDF4F0, 18px radius) -->
        <div class="relative rounded-[18px] overflow-hidden bg-[#FDF4F0] border border-[#F2E3DC]">
            <!-- Carousel Slides -->
            <div id="hero-slider" class="relative h-56 sm:h-72 md:h-80 w-full overflow-hidden">
                <!-- Slides injected via JS -->
            </div>

            <!-- Controls -->
            <button onclick="prevSlide()" class="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/85 hover:bg-white text-nordic-onyx border border-nordic-stroke/80 shadow-sm items-center justify-center transition-all backdrop-blur-sm z-20" aria-label="Slide sebelumnya">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>
            <button onclick="nextSlide()" class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/85 hover:bg-white text-nordic-onyx border border-nordic-stroke/80 shadow-sm items-center justify-center transition-all backdrop-blur-sm z-20" aria-label="Slide berikutnya">
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>

            <!-- Indicators -->
            <div id="hero-indicators" class="absolute bottom-3.5 left-1/2 -translate-x-1/2 flex items-center gap-1.5 px-2.5 py-1.5 rounded-full bg-white/85 backdrop-blur-sm border border-black/[0.04] shadow-xs z-20"></div>
        </div>
    </section>

    <!-- Pastel Squircle Category Tiles -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-2">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-heading font-bold text-[18px] tracking-tight text-nordic-onyx">Kategori Pilihan</h2>
            <button id="admin-panel-shortcut" onclick="openAdminPanel()" class="hidden px-3 py-1.5 rounded-lg text-xs font-bold bg-nordic-tint text-nordic-terracotta hover:bg-nordic-terracotta hover:text-white transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Panel Admin</span>
            </button>
        </div>
        <div class="flex items-start gap-3 overflow-x-auto py-1 px-0.5 no-scrollbar md:grid md:grid-cols-5 lg:grid-cols-10 md:gap-3.5 md:overflow-visible md:px-0" id="category-chips-container">
            <!-- Squircle Category Tiles injected via JS -->
        </div>
    </section>

    <!-- Daily Deals Section (Discounted items with Countdown Capsule) -->
    <section id="daily-deals-section" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-2">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2.5">
                <h2 class="font-heading font-bold text-[18px] tracking-tight text-nordic-onyx">Promo Hari Ini</h2>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-nordic-tint text-nordic-terracotta uppercase tracking-wider">Daily Deals</span>
            </div>
            <button onclick="setEditorialTab('promo')" class="text-xs font-semibold text-nordic-terracotta hover:underline">
                Lihat Semua
            </button>
        </div>
        <div id="daily-deals-grid" class="flex gap-3 overflow-x-auto pb-2 no-scrollbar sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:overflow-visible">
            <!-- Daily Deal cards injected via JS -->
        </div>
    </section>

    <!-- Editorial Tab Bar & Product Catalog Section -->
    <section id="catalog-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-nordic-stroke pb-3 mb-5">
            <!-- Editorial Tab Bar (14px labels, 16px gap, 2px terracotta indicator) -->
            <div class="flex items-center gap-5 overflow-x-auto no-scrollbar" id="editorial-tabs">
                <button type="button" onclick="setEditorialTab('all')" id="ed-tab-all" class="relative pb-2 text-[14px] font-semibold text-nordic-onyx whitespace-nowrap transition-colors">
                    <span>Semua</span>
                    <span class="ed-tab-line absolute left-0 right-0 -bottom-[1px] h-[2px] bg-nordic-terracotta rounded-full"></span>
                </button>
                <button type="button" onclick="setEditorialTab('popular')" id="ed-tab-popular" class="relative pb-2 text-[14px] font-medium text-nordic-ash hover:text-nordic-onyx whitespace-nowrap transition-colors">
                    <span>Populer</span>
                    <span class="ed-tab-line hidden absolute left-0 right-0 -bottom-[1px] h-[2px] bg-nordic-terracotta rounded-full"></span>
                </button>
                <button type="button" onclick="setEditorialTab('new')" id="ed-tab-new" class="relative pb-2 text-[14px] font-medium text-nordic-ash hover:text-nordic-onyx whitespace-nowrap transition-colors">
                    <span>Terbaru</span>
                    <span class="ed-tab-line hidden absolute left-0 right-0 -bottom-[1px] h-[2px] bg-nordic-terracotta rounded-full"></span>
                </button>
                <button type="button" onclick="setEditorialTab('promo')" id="ed-tab-promo" class="relative pb-2 text-[14px] font-medium text-nordic-ash hover:text-nordic-onyx whitespace-nowrap transition-colors">
                    <span>Promo</span>
                    <span class="ed-tab-line hidden absolute left-0 right-0 -bottom-[1px] h-[2px] bg-nordic-terracotta rounded-full"></span>
                </button>
                <button type="button" onclick="scrollToSection('services-section')" class="relative pb-2 text-[14px] font-medium text-nordic-ash hover:text-nordic-onyx whitespace-nowrap transition-colors">
                    <span>Layanan Servis</span>
                </button>
            </div>

            <!-- Sorting & Product Count -->
            <div class="flex items-center justify-between sm:justify-end gap-3">
                <span id="product-count-badge" class="text-[11px] px-2.5 py-1 rounded-full bg-nordic-soft text-nordic-ash font-semibold">Memuat...</span>
                <select id="product-sort-select" onchange="onSortChange(this.value)" class="bg-white border border-nordic-stroke text-nordic-onyx text-xs font-medium rounded-xl px-3 py-2 focus:outline-none focus:border-nordic-onyx">
                    <option value="Populer">Paling Populer</option>
                    <option value="Terbaru">Produk Terbaru</option>
                    <option value="Harga Terendah">Harga: Rendah ke Tinggi</option>
                    <option value="Harga Tertinggi">Harga: Tinggi ke Rendah</option>
                    <option value="Rating Tertinggi">Rating Tertinggi</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div id="products-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
            <!-- Product cards injected via JS -->
        </div>

        <!-- Empty Products State -->
        <div id="products-empty-state" class="hidden text-center py-14 bg-nordic-soft rounded-2xl my-6">
            <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center text-xl text-nordic-ash mx-auto mb-3 shadow-sm">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <h3 class="font-heading font-bold text-base text-nordic-onyx mb-1">Produk Tidak Ditemukan</h3>
            <p class="text-xs text-nordic-ash max-w-sm mx-auto mb-4">Coba cari dengan kata kunci lain atau pilih kategori yang berbeda.</p>
            <button onclick="resetFilters()" class="px-4 py-2 rounded-lg text-xs font-semibold bg-nordic-terracotta hover:bg-brand-600 text-white transition-colors">Reset Filter</button>
        </div>
    </section>

    <!-- Workshop Services Section -->
    <section id="services-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-4 border-t border-nordic-stroke">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-nordic-tint text-nordic-terracotta text-[11px] font-bold">
                        <i class="fa-solid fa-wrench text-[10px]"></i> SERVIS PROFESIONAL
                    </div>
                    <div id="workshop-status-pill" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-nordic-soft text-nordic-onyx text-[11px] font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Memuat jadwal bengkel...</span>
                    </div>
                </div>
                <h2 class="text-xl sm:text-2xl font-heading font-bold text-nordic-onyx tracking-tight">
                    Layanan Bengkel & Perawatan
                </h2>
                <p class="text-xs sm:text-sm text-nordic-ash mt-0.5">Teknisi bersertifikasi, cek slot pit real-time, dan garansi pengerjaan</p>
            </div>

            <button onclick="openBookingWizard()" class="px-5 py-2.5 rounded-lg font-heading font-semibold text-xs sm:text-sm bg-nordic-terracotta hover:bg-brand-600 text-white transition-all flex items-center gap-2 self-start sm:self-auto">
                <i class="fa-regular fa-calendar-check"></i>
                <span>Booking & Cek Jadwal</span>
            </button>
        </div>

        <!-- Service Category Filter Chips -->
        <div id="service-category-chips" class="flex items-center gap-2 overflow-x-auto pb-3 mb-4 no-scrollbar">
            <!-- Injected via JS -->
        </div>

        <!-- Services Cards Grid -->
        <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- Service cards injected via JS -->
        </div>

        <!-- Empty Services State -->
        <div id="services-empty-state" class="hidden text-center py-12 bg-nordic-soft rounded-2xl my-4">
            <p class="text-sm text-nordic-ash mb-3">Belum ada layanan pada kategori ini.</p>
            <button onclick="filterServicesByCategory('Semua')" class="px-4 py-2 rounded-lg text-xs font-semibold bg-nordic-terracotta text-white">Tampilkan Semua Layanan</button>
        </div>
    </section>

    <!-- Minimalist Trust Bar -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="p-4 rounded-2xl bg-nordic-soft flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-nordic-peach text-nordic-terracotta flex items-center justify-center text-base flex-shrink-0">
                    <i class="fa-solid fa-shield-check"></i>
                </div>
                <div>
                    <h4 class="font-bold text-xs sm:text-sm text-nordic-onyx">100% Original</h4>
                    <p class="text-[11px] text-nordic-ash">Sparepart resmi terverifikasi</p>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-nordic-soft flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-nordic-blue text-blue-600 flex items-center justify-center text-base flex-shrink-0">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div>
                    <h4 class="font-bold text-xs sm:text-sm text-nordic-onyx">Booking Mudah</h4>
                    <p class="text-[11px] text-nordic-ash">Pilih jam tanpa antri lama</p>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-nordic-soft flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-nordic-sage text-emerald-600 flex items-center justify-center text-base flex-shrink-0">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <div>
                    <h4 class="font-bold text-xs sm:text-sm text-nordic-onyx">Antar ke Rumah</h4>
                    <p class="text-[11px] text-nordic-ash">Pengiriman cepat 1-2 jam</p>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-nordic-soft flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-nordic-lilac text-purple-600 flex items-center justify-center text-base flex-shrink-0">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div>
                    <h4 class="font-bold text-xs sm:text-sm text-nordic-onyx">Mekanik Handal</h4>
                    <p class="text-[11px] text-nordic-ash">Teknisi berpengalaman</p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Footer -->
<footer class="bg-nordic-soft border-t border-nordic-stroke pt-12 pb-8 text-nordic-ash text-xs sm:text-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
            <!-- Brand Info -->
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-xl bg-nordic-charcoal flex items-center justify-center text-white">
                        <i class="fa-solid fa-car-wrench text-sm"></i>
                    </div>
                    <span class="font-heading font-bold text-lg tracking-[0.16em] text-nordic-onyx uppercase">BENGKELKU</span>
                </div>
                <p class="text-nordic-ash max-w-md text-xs sm:text-sm leading-relaxed mb-4">
                    Pusat belanja sparepart mobil terlengkap dan layanan booking servis otomotif terpercaya dengan desain bersih, transparan, dan cepat.
                </p>
                <div class="flex items-center gap-2.5 text-nordic-onyx text-sm">
                    <a href="#" class="w-9 h-9 rounded-xl bg-white border border-nordic-stroke flex items-center justify-center hover:text-nordic-terracotta hover:border-nordic-terracotta transition-colors"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-white border border-nordic-stroke flex items-center justify-center hover:text-nordic-terracotta hover:border-nordic-terracotta transition-colors"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-white border border-nordic-stroke flex items-center justify-center hover:text-nordic-terracotta hover:border-nordic-terracotta transition-colors"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="#" class="w-9 h-9 rounded-xl bg-white border border-nordic-stroke flex items-center justify-center hover:text-nordic-terracotta hover:border-nordic-terracotta transition-colors"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <!-- Jam Operasional -->
            <div>
                <h4 class="font-heading font-bold text-nordic-onyx text-sm mb-3">Jam Operasional</h4>
                <ul class="space-y-2 text-xs">
                    <li class="flex justify-between"><span>Senin - Jumat:</span> <span class="text-nordic-onyx font-semibold">08:00 - 18:00</span></li>
                    <li class="flex justify-between"><span>Sabtu:</span> <span class="text-nordic-onyx font-semibold">08:00 - 17:00</span></li>
                    <li class="flex justify-between"><span>Minggu / Libur:</span> <span class="text-nordic-terracotta font-semibold">09:00 - 15:00</span></li>
                </ul>
            </div>

            <!-- Kontak & Alamat -->
            <div>
                <h4 class="font-heading font-bold text-nordic-onyx text-sm mb-3">Bengkel Pusat</h4>
                <p class="text-xs text-nordic-ash leading-relaxed mb-3">
                    Jl. Jenderal Sudirman No. 88, Menteng, Jakarta Pusat, DKI Jakarta 10310
                </p>
                <div class="text-xs space-y-1 text-nordic-onyx">
                    <div><i class="fa-solid fa-phone text-nordic-terracotta mr-2"></i> +62 812-3456-7890</div>
                    <div><i class="fa-solid fa-envelope text-nordic-terracotta mr-2"></i> support@bengkelku.com</div>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-nordic-stroke flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div>&copy; 2026 PT BengkelKu Mandiri Indonesia. Hak Cipta Dilindungi Undang-Undang.</div>
            <div class="flex items-center gap-4">
                <a href="/docs" class="hover:text-nordic-terracotta transition-colors">Dokumentasi API</a>
                <span>·</span>
                <a href="javascript:void(0)" onclick="openAuthModal('login')" class="hover:text-nordic-terracotta transition-colors">Portal Staf / Admin</a>
                <span>·</span>
                <span>v1.0 Production</span>
            </div>
        </div>
    </div>
</footer>

<!-- ========================================================================= -->
<!-- MODALS & DRAWERS CONTAINER                                                -->
<!-- ========================================================================= -->

<!-- Cart Slide-over Drawer -->
<div id="cart-drawer-backdrop" onclick="closeCartDrawer()" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 transition-opacity"></div>
<div id="cart-drawer" class="fixed top-0 right-0 h-full w-full max-w-md bg-white border-l border-nordic-stroke z-50 transform translate-x-full transition-transform duration-300 flex flex-col shadow-2xl">
    <!-- Cart Header -->
    <div class="p-5 border-b border-nordic-stroke flex items-center justify-between">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-bag-shopping text-nordic-terracotta text-lg"></i>
            <h3 class="font-heading font-bold text-lg text-nordic-onyx">Keranjang Belanja</h3>
            <span id="cart-drawer-count" class="text-xs px-2 py-0.5 rounded-full bg-nordic-soft text-nordic-onyx font-bold">0</span>
        </div>
        <button onclick="closeCartDrawer()" class="w-8 h-8 rounded-lg bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center transition-colors">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Cart Item List -->
    <div id="cart-items-container" class="flex-1 overflow-y-auto p-5 space-y-4 divide-y divide-nordic-stroke">
        <!-- Rendered via JS -->
    </div>

    <!-- Cart Summary & Checkout -->
    <div class="p-5 bg-nordic-soft border-t border-nordic-stroke space-y-4">
        <!-- Promo Coupon Code -->
        <div class="flex gap-2">
            <input type="text" id="cart-promo-input" placeholder="Kode Promo (BENGKEL10)" class="flex-1 bg-white border border-nordic-stroke rounded-xl px-3.5 py-2 text-xs uppercase font-mono text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx">
            <button onclick="applyCartPromo()" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-charcoal hover:bg-nordic-onyx text-white transition-all">
                Terapkan
            </button>
        </div>
        <div id="promo-applied-info" class="hidden text-xs text-emerald-700 flex items-center justify-between bg-emerald-50 border border-emerald-200 px-3 py-2 rounded-xl">
            <span id="promo-name">Promo diterapkan</span>
            <button onclick="removeCartPromo()" class="text-emerald-700 hover:text-emerald-900"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Breakdown -->
        <div class="space-y-1.5 text-xs text-nordic-ash">
            <div class="flex justify-between">
                <span>Subtotal Item:</span>
                <span id="cart-subtotal" class="font-semibold text-nordic-onyx">Rp 0</span>
            </div>
            <div class="flex justify-between text-emerald-600" id="cart-discount-row">
                <span>Diskon Promo:</span>
                <span id="cart-discount">- Rp 0</span>
            </div>
            <div class="flex justify-between text-sm font-bold text-nordic-onyx pt-2 border-t border-nordic-stroke">
                <span>Total Estimasi:</span>
                <span id="cart-total" class="text-nordic-terracotta font-heading text-lg">Rp 0</span>
            </div>
        </div>

        <button onclick="proceedToCheckout()" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm bg-nordic-terracotta hover:bg-brand-600 text-white transition-all flex items-center justify-center gap-2">
            <span>Lanjut ke Pembayaran</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </button>
    </div>
</div>

<!-- Product Detail Modal -->
<div id="product-detail-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/45 backdrop-blur-sm p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-3xl rounded-2xl bg-white border border-nordic-stroke shadow-2xl overflow-hidden my-4 sm:my-8" id="product-detail-content">
        <!-- Rendered via JS -->
    </div>
</div>

<!-- Service Detail Modal -->
<div id="service-detail-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/45 backdrop-blur-sm p-4 sm:p-6 flex justify-center items-start">
    <div id="service-detail-content" class="relative w-full max-w-2xl rounded-2xl bg-white border border-nordic-stroke shadow-2xl overflow-hidden my-4 sm:my-8">
        <!-- Populated dynamically -->
    </div>
</div>

<!-- Service Booking Wizard Modal -->
<div id="booking-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/45 backdrop-blur-sm p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-2xl rounded-2xl bg-white border border-nordic-stroke shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-nordic-stroke mb-5">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-nordic-tint text-nordic-terracotta flex items-center justify-center">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-lg text-nordic-onyx">Booking Servis Online</h3>
                    <p class="text-xs text-nordic-ash">Cek ketersediaan pit mekanik secara real-time sebelum datang</p>
                </div>
            </div>
            <button onclick="closeBookingWizard()" class="w-8 h-8 rounded-lg bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="booking-form" onsubmit="submitServiceBooking(event)" class="space-y-4">
            <!-- Select Service -->
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">1. Pilih Paket Layanan Servis</label>
                <select id="booking-service-select" required class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-sm text-nordic-onyx focus:outline-none focus:border-nordic-onyx">
                    <!-- Populated dynamically -->
                </select>
            </div>

            <!-- Booking Date -->
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                    <label class="block text-xs font-semibold text-nordic-onyx">2. Pilih Tanggal Kedatangan</label>
                    <div class="flex items-center gap-1.5" id="booking-quick-dates">
                        <!-- Quick date buttons injected via JS -->
                    </div>
                </div>
                <input type="date" id="booking-date" required onchange="loadBookingAvailability()" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-sm text-nordic-onyx focus:outline-none focus:border-nordic-onyx">
                <div id="booking-hours-info" class="text-[11px] text-nordic-ash mt-1.5 flex items-center gap-1.5">
                    <i class="fa-regular fa-clock text-nordic-terracotta"></i>
                    <span>Memuat jam operasional...</span>
                </div>
            </div>

            <!-- Real-time Time Slot Picker -->
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <label class="block text-xs font-semibold text-nordic-onyx">3. Pilih Jam Tersedia (2 Pit Mekanik)</label>
                    <div class="flex flex-wrap items-center gap-2.5 text-[10px] text-nordic-ash">
                        <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Tersedia</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-500"></span> 1 Terbooking</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Penuh</span>
                        <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-gray-400"></span> Lewat/Tutup</span>
                    </div>
                </div>

                <input type="hidden" id="booking-time-slot" required>
                <div id="booking-slots-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    <!-- Slot cards injected via JS -->
                </div>

                <!-- Day Active Bookings Summary -->
                <div id="booking-day-agenda" class="mt-3 p-3 rounded-xl bg-nordic-soft border border-nordic-stroke text-[11px] text-nordic-ash">
                    Memuat jadwal antrean bengkel...
                </div>
            </div>

            <!-- Vehicle Info -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold text-nordic-onyx">4. Informasi Kendaraan (Mobil/Motor)</label>
                    <button type="button" id="booking-use-last-vehicle" onclick="applyLastVehicle()" class="hidden text-[11px] text-nordic-terracotta hover:underline font-semibold">
                        Gunakan kendaraan terakhir
                    </button>
                </div>
                <input type="text" id="booking-vehicle" required placeholder="Contoh: Toyota Avanza 2021 (B 1234 XYZ)" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-sm text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx">
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">Keluhan atau Catatan Tambahan (Opsional)</label>
                <textarea id="booking-notes" rows="2" placeholder="Contoh: Rem belakang berbunyi, sekalian cek filter udara..." class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-sm text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx"></textarea>
            </div>

            <!-- Total Price & Selected Slot Preview -->
            <div class="p-3.5 rounded-xl bg-nordic-soft border border-nordic-stroke flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] text-nordic-ash">Jadwal Terpilih:</div>
                    <div id="booking-selected-summary" class="text-xs font-bold text-nordic-onyx mt-0.5">Belum memilih jam</div>
                </div>
                <div class="text-right">
                    <div class="text-[11px] text-nordic-ash">Estimasi Biaya:</div>
                    <div id="booking-price-preview" class="font-heading font-extrabold text-base text-nordic-terracotta">Rp 0</div>
                </div>
            </div>

            <button type="submit" id="booking-submit-btn" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm bg-nordic-terracotta hover:bg-brand-600 text-white transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                Konfirmasi & Kirim Booking
            </button>
        </form>
    </div>
</div>

<!-- Checkout Modal -->
<div id="checkout-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/45 backdrop-blur-sm p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-2xl rounded-2xl bg-white border border-nordic-stroke shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-nordic-stroke mb-6">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-nordic-tint text-nordic-terracotta flex items-center justify-center">
                    <i class="fa-solid fa-credit-card text-lg"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-lg text-nordic-onyx">Konfirmasi & Pembayaran</h3>
                    <p class="text-xs text-nordic-ash">Pilih alamat pengiriman dan metode pembayaran</p>
                </div>
            </div>
            <button onclick="closeCheckoutModal()" class="w-8 h-8 rounded-lg bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="checkout-form" onsubmit="submitCheckoutOrder(event)" class="space-y-4">
            <!-- Shipping Address -->
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">Alamat Pengiriman</label>
                <div id="checkout-address-select-container" class="mb-2">
                    <!-- Populated if logged in with saved addresses -->
                </div>
                <textarea id="checkout-address-text" required rows="2" placeholder="Masukkan alamat lengkap pengiriman, kota, patokan..." class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-xs text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx"></textarea>
            </div>

            <!-- Shipping Method -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <label class="relative p-3 rounded-xl border border-nordic-stroke bg-nordic-soft hover:border-nordic-terracotta cursor-pointer transition-all flex flex-col justify-between">
                    <input type="radio" name="checkout_shipping" value="Ambil Sendiri" data-cost="0" checked onchange="updateCheckoutTotals()" class="accent-[#E76C55] mb-2">
                    <span class="text-xs font-bold text-nordic-onyx">Ambil Sendiri</span>
                    <span class="text-[11px] text-nordic-ash">Gratis (Di Bengkel)</span>
                    <span class="text-xs font-semibold text-emerald-600 mt-1">Rp 0</span>
                </label>

                <label class="relative p-3 rounded-xl border border-nordic-stroke bg-nordic-soft hover:border-nordic-terracotta cursor-pointer transition-all flex flex-col justify-between">
                    <input type="radio" name="checkout_shipping" value="Antar ke Lokasi" data-cost="15000" onchange="updateCheckoutTotals()" class="accent-[#E76C55] mb-2">
                    <span class="text-xs font-bold text-nordic-onyx">Antar ke Lokasi</span>
                    <span class="text-[11px] text-nordic-ash">1-2 Jam Cepat</span>
                    <span class="text-xs font-semibold text-nordic-terracotta mt-1">Rp 15.000</span>
                </label>

                <label class="relative p-3 rounded-xl border border-nordic-stroke bg-nordic-soft hover:border-nordic-terracotta cursor-pointer transition-all flex flex-col justify-between">
                    <input type="radio" name="checkout_shipping" value="Pengiriman Reguler" data-cost="10000" onchange="updateCheckoutTotals()" class="accent-[#E76C55] mb-2">
                    <span class="text-xs font-bold text-nordic-onyx">Reguler</span>
                    <span class="text-[11px] text-nordic-ash">1-3 Hari Kerja</span>
                    <span class="text-xs font-semibold text-nordic-terracotta mt-1">Rp 10.000</span>
                </label>
            </div>

            <!-- Payment Method -->
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">Metode Pembayaran</label>
                <select id="checkout-payment-method" required class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-sm text-nordic-onyx focus:outline-none focus:border-nordic-onyx">
                    <option value="Bayar di Tempat (COD)">Bayar di Tempat (COD)</option>
                    <option value="Transfer Bank">Transfer Bank (BCA / Mandiri / BRI / BNI)</option>
                    <option value="Dompet Digital">Dompet Digital (QRIS / GoPay / OVO / ShopeePay)</option>
                </select>
            </div>

            <!-- Order Notes -->
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">Catatan Pesanan (Opsional)</label>
                <input type="text" id="checkout-notes" placeholder="Contoh: Tolong titipkan di pos satpam..." class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2 text-xs text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx">
            </div>

            <!-- Total Review -->
            <div class="p-4 rounded-xl bg-nordic-soft border border-nordic-stroke space-y-2 text-xs text-nordic-ash">
                <div class="flex justify-between">
                    <span>Subtotal Barang:</span>
                    <span id="checkout-subtotal" class="font-semibold text-nordic-onyx">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span>Biaya Pengiriman:</span>
                    <span id="checkout-shipping-cost" class="font-semibold text-nordic-onyx">Rp 0</span>
                </div>
                <div class="flex justify-between text-emerald-600" id="checkout-discount-row">
                    <span>Diskon Promo:</span>
                    <span id="checkout-discount">- Rp 0</span>
                </div>
                <div class="flex justify-between text-sm font-bold text-nordic-onyx pt-2 border-t border-nordic-stroke">
                    <span>Total Pembayaran:</span>
                    <span id="checkout-total" class="font-heading text-lg text-nordic-terracotta">Rp 0</span>
                </div>
            </div>

            <button type="submit" id="checkout-submit-btn" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm bg-nordic-terracotta hover:bg-brand-600 text-white transition-all">
                Bayar &amp; Pesan Sekarang
            </button>
        </form>
    </div>
</div>

<!-- Order Success Modal -->
<div id="order-success-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/45 backdrop-blur-sm">
    <div class="relative w-full max-w-md rounded-2xl bg-white border border-nordic-stroke shadow-2xl p-6 sm:p-8 text-center">
        <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center text-3xl mx-auto mb-4">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h3 class="font-heading font-bold text-2xl text-nordic-onyx mb-1">Pesanan Berhasil!</h3>
        <p class="text-xs text-nordic-ash mb-4">Terima kasih telah berbelanja di BengkelKu. Pesanan Anda sedang kami siapkan.</p>
        
        <div class="p-4 rounded-2xl bg-nordic-soft border border-nordic-stroke mb-6 text-left space-y-2 text-xs">
            <div class="flex justify-between">
                <span class="text-nordic-ash">Nomor Pesanan:</span>
                <span id="success-order-num" class="font-mono font-bold text-nordic-terracotta text-sm">#BK...</span>
            </div>
            <div class="flex justify-between">
                <span class="text-nordic-ash">Metode Bayar:</span>
                <span id="success-order-pay" class="text-nordic-onyx font-semibold">-</span>
            </div>
            <div class="flex justify-between">
                <span class="text-nordic-ash">Total Tagihan:</span>
                <span id="success-order-total" class="text-nordic-onyx font-bold text-sm">-</span>
            </div>
        </div>

        <div class="flex flex-col gap-2.5">
            <button onclick="closeOrderSuccessModal(); openUserPortal('orders');" class="w-full py-3 rounded-xl font-bold text-xs bg-nordic-terracotta hover:bg-brand-600 text-white">
                Lihat Riwayat Pesanan Saya
            </button>
            <button onclick="closeOrderSuccessModal()" class="w-full py-2.5 rounded-xl text-xs font-semibold bg-nordic-soft text-nordic-onyx hover:bg-nordic-stroke">
                Lanjut Belanja
            </button>
        </div>
    </div>
</div>

<!-- Wishlist Modal -->
<div id="wishlist-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/45 backdrop-blur-sm p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-2xl rounded-2xl bg-white border border-nordic-stroke shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-nordic-stroke mb-6">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-nordic-tint text-nordic-terracotta flex items-center justify-center">
                    <i class="fa-solid fa-heart text-lg"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-lg text-nordic-onyx">Daftar Wishlist Favorit</h3>
                    <p class="text-xs text-nordic-ash">Produk-produk pilihan yang Anda simpan</p>
                </div>
            </div>
            <button onclick="closeWishlistModal()" class="w-8 h-8 rounded-lg bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div id="wishlist-items-container" class="space-y-3 max-h-96 overflow-y-auto divide-y divide-nordic-stroke">
            <!-- Injected via JS -->
        </div>
    </div>
</div>

<!-- Auth Modal (Login & Register) -->
<div id="auth-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/45 backdrop-blur-sm p-4 flex justify-center items-start sm:items-center">
    <div class="relative w-full max-w-md rounded-2xl bg-white border border-nordic-stroke shadow-2xl p-6 sm:p-8 my-auto sm:my-8">
        <button onclick="closeAuthModal()" class="absolute right-5 top-5 w-8 h-8 rounded-lg bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center transition-colors">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Modal Header -->
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-2xl bg-nordic-charcoal flex items-center justify-center text-white mx-auto mb-3">
                <i class="fa-solid fa-user-lock text-lg"></i>
            </div>
            <h3 class="font-heading font-bold text-xl text-nordic-onyx">Akun Pelanggan BengkelKu</h3>
            <p class="text-xs text-nordic-ash mt-1">Masuk untuk melihat riwayat servis, transaksi, dan poin loyalitas</p>
        </div>

        <div class="flex items-center gap-4 mb-5 border-b border-nordic-stroke">
            <button id="tab-btn-login" onclick="switchAuthTab('login')" class="flex-1 pb-2.5 font-heading font-bold text-sm text-nordic-onyx border-b-2 border-nordic-terracotta transition-colors">
                Masuk
            </button>
            <button id="tab-btn-register" onclick="switchAuthTab('register')" class="flex-1 pb-2.5 font-heading font-bold text-sm text-nordic-ash border-b-2 border-transparent hover:text-nordic-onyx transition-colors">
                Daftar Baru
            </button>
        </div>

        <!-- Google OAuth Sign-In / Sign-Up -->
        <div class="mb-5">
            <a href="{{ route('auth.google.redirect') }}" class="w-full py-2.5 px-4 rounded-xl border border-nordic-stroke bg-white hover:bg-nordic-soft text-nordic-onyx font-heading font-semibold text-sm transition-colors flex items-center justify-center gap-2.5">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                <span>Lanjutkan dengan Google</span>
            </a>

            <div class="relative flex items-center justify-center my-4">
                <div class="border-t border-nordic-stroke w-full"></div>
                <span class="bg-white px-3 text-[11px] font-medium text-nordic-ash whitespace-nowrap">atau dengan email</span>
                <div class="border-t border-nordic-stroke w-full"></div>
            </div>
        </div>

        <!-- Login Form -->
        <form id="login-form" onsubmit="handleLoginSubmit(event)" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">Alamat Email</label>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-nordic-ash text-xs"></i>
                    <input type="email" id="login-email" required placeholder="nama@email.com" class="w-full bg-white border border-nordic-stroke rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx transition-colors">
                </div>
            </div>
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold text-nordic-onyx">Kata Sandi</label>
                    <a href="javascript:void(0)" onclick="showToast('Silakan hubungi WhatsApp Layanan Pelanggan di +62 812-3456-7890 untuk bantuan reset kata sandi.', 'info')" class="text-[11px] text-nordic-terracotta hover:underline font-medium">Lupa sandi?</a>
                </div>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-nordic-ash text-xs"></i>
                    <input type="password" id="login-password" required placeholder="••••••••" class="w-full bg-white border border-nordic-stroke rounded-xl pl-9 pr-10 py-2.5 text-sm text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx transition-colors">
                    <button type="button" onclick="togglePasswordVisibility('login-password', this)" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-nordic-ash hover:text-nordic-onyx" title="Tampilkan sandi">
                        <i class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-nordic-ash pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" id="remember-me" checked class="rounded border-nordic-stroke text-nordic-terracotta focus:ring-0">
                    <span>Ingat Saya</span>
                </label>
                <span class="text-[11px] text-nordic-ash flex items-center gap-1"><i class="fa-solid fa-shield-halved text-emerald-600"></i> Terenkripsi SSL</span>
            </div>

            <button type="submit" id="login-submit-btn" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm bg-nordic-terracotta hover:bg-brand-600 text-white transition-all mt-2">
                Masuk ke Akun
            </button>

            <div class="text-center pt-2">
                <p class="text-xs text-nordic-ash">
                    Belum memiliki akun? 
                    <button type="button" onclick="switchAuthTab('register')" class="text-nordic-terracotta hover:underline font-bold ml-1">
                        Daftar sekarang
                    </button>
                </p>
            </div>
        </form>

        <!-- Register Form -->
        <form id="register-form" onsubmit="handleRegisterSubmit(event)" class="hidden space-y-4">
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">Nama Lengkap</label>
                <div class="relative">
                    <i class="fa-solid fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-nordic-ash text-xs"></i>
                    <input type="text" id="reg-name" required placeholder="Nama lengkap Anda" class="w-full bg-white border border-nordic-stroke rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">Alamat Email</label>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-nordic-ash text-xs"></i>
                    <input type="email" id="reg-email" required placeholder="nama@email.com" class="w-full bg-white border border-nordic-stroke rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">Nomor Handphone (WhatsApp)</label>
                <div class="relative">
                    <i class="fa-solid fa-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-nordic-ash text-xs"></i>
                    <input type="tel" id="reg-phone" required placeholder="081234567890" class="w-full bg-white border border-nordic-stroke rounded-xl pl-9 pr-3.5 py-2.5 text-sm text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-nordic-onyx mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-nordic-ash text-xs"></i>
                    <input type="password" id="reg-password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full bg-white border border-nordic-stroke rounded-xl pl-9 pr-10 py-2.5 text-sm text-nordic-onyx placeholder-nordic-ash focus:outline-none focus:border-nordic-onyx">
                    <button type="button" onclick="togglePasswordVisibility('reg-password', this)" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-nordic-ash hover:text-nordic-onyx" title="Tampilkan sandi">
                        <i class="fa-regular fa-eye text-xs"></i>
                    </button>
                </div>
            </div>

            <button type="submit" id="reg-submit-btn" class="w-full py-3.5 rounded-xl font-heading font-bold text-sm bg-nordic-terracotta hover:bg-brand-600 text-white transition-all mt-2">
                Daftar &amp; Dapatkan 100 Poin Loyalitas
            </button>

            <div class="text-center pt-2">
                <p class="text-xs text-nordic-ash">
                    Sudah memiliki akun? 
                    <button type="button" onclick="switchAuthTab('login')" class="text-nordic-terracotta hover:underline font-bold ml-1">
                        Masuk sekarang
                    </button>
                </p>
            </div>
        </form>
    </div>
</div>

<!-- Customer Portal Modal (Akun Saya: Orders, Bookings, Addresses, Profile) -->
<div id="user-portal-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/45 backdrop-blur-sm p-4 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-4xl rounded-2xl bg-white border border-nordic-stroke shadow-2xl p-6 sm:p-8 my-4 sm:my-8 flex flex-col">
        <!-- Portal Header -->
        <div class="flex items-center justify-between pb-6 border-b border-nordic-stroke">
            <div class="flex items-center gap-3">
                <img id="portal-user-avatar" src="/images/placeholders/avatar-default.svg" onerror="this.onerror=null;this.src='/images/placeholders/avatar-default.svg'" class="w-12 h-12 rounded-full border border-nordic-stroke object-cover bg-nordic-soft">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 id="portal-user-name" class="font-heading font-bold text-lg text-nordic-onyx">Nama Pengguna</h3>
                        <span id="portal-user-tier" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-nordic-tint text-nordic-terracotta">Gold</span>
                    </div>
                    <div class="text-xs text-nordic-ash flex items-center gap-3 mt-0.5">
                        <span id="portal-user-email">email@domain.com</span>
                        <span>·</span>
                        <span class="text-nordic-terracotta font-semibold"><i class="fa-solid fa-coins mr-1"></i><span id="portal-user-points">0</span> Poin Loyalitas</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="handleLogout()" id="portal-logout-btn" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold flex items-center gap-1.5 transition-all" title="Keluar dari Akun">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
                <button onclick="closeUserPortal()" class="w-8 h-8 rounded-lg bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex items-center gap-2 border-b border-nordic-stroke py-3 overflow-x-auto no-scrollbar">
            <button onclick="switchPortalTab('orders')" id="portal-tab-orders" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-terracotta text-white transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-receipt"></i>
                <span>Riwayat Pesanan</span>
            </button>
            <button onclick="switchPortalTab('bookings')" id="portal-tab-bookings" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Jadwal Booking</span>
            </button>
            <button onclick="switchPortalTab('addresses')" id="portal-tab-addresses" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-map-location-dot"></i>
                <span>Alamat Tersimpan</span>
            </button>
            <button onclick="switchPortalTab('profile')" id="portal-tab-profile" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0">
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
                    <span class="text-xs font-bold text-nordic-ash">Daftar Alamat Pengiriman Anda</span>
                    <button onclick="toggleAddAddressForm()" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-nordic-tint text-nordic-terracotta hover:bg-nordic-terracotta hover:text-white transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-plus text-[10px]"></i> Tambah Alamat
                    </button>
                </div>

                <!-- Add Address Form (Hidden) -->
                <div id="add-address-form-box" class="hidden p-4 rounded-2xl bg-nordic-soft border border-nordic-stroke space-y-3 mb-4">
                    <h4 class="text-xs font-bold text-nordic-onyx">Tambah Alamat Baru</h4>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" id="new-addr-label" placeholder="Label (Rumah, Kantor)" class="bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx">
                        <input type="text" id="new-addr-recipient" placeholder="Nama Penerima" class="bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="tel" id="new-addr-phone" placeholder="No. Handphone" class="bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx">
                        <input type="text" id="new-addr-postal" placeholder="Kode Pos" class="bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx">
                    </div>
                    <textarea id="new-addr-address" rows="2" placeholder="Alamat Lengkap" class="w-full bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx"></textarea>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" id="new-addr-city" placeholder="Kota" class="bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx">
                        <input type="text" id="new-addr-province" placeholder="Provinsi" class="bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button onclick="toggleAddAddressForm()" class="px-3 py-1.5 text-xs text-nordic-ash hover:text-nordic-onyx">Batal</button>
                        <button onclick="submitNewAddress()" class="px-4 py-1.5 rounded-lg text-xs font-bold bg-nordic-terracotta text-white">Simpan Alamat</button>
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
                        <label class="block text-xs font-semibold text-nordic-onyx mb-1">Nama Lengkap</label>
                        <input type="text" id="edit-profile-name" required class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-sm text-nordic-onyx">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-nordic-onyx mb-1">Nomor Telepon (WhatsApp)</label>
                        <input type="tel" id="edit-profile-phone" required class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-sm text-nordic-onyx">
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-xs bg-nordic-terracotta hover:bg-brand-600 text-white">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Admin Panel Modal (Full-fledged workshop management) -->
<div id="admin-panel-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm p-3 sm:p-6 flex justify-center items-start">
    <div class="relative w-full max-w-6xl rounded-2xl bg-white border border-nordic-stroke shadow-2xl p-6 sm:p-8 my-4 sm:my-8 flex flex-col">
        <!-- Admin Header -->
        <div class="flex items-center justify-between pb-6 border-b border-nordic-stroke flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-nordic-charcoal text-white flex items-center justify-center text-xl">
                    <i class="fa-solid fa-gauge-high"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-heading font-bold text-xl text-nordic-onyx">Panel Manajemen BengkelKu</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-nordic-tint text-nordic-terracotta">ADMINISTRATOR</span>
                    </div>
                    <p class="text-xs text-nordic-ash">Kelola katalog produk, layanan servis bengkel, pesanan pelanggan, dan booking</p>
                </div>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span id="admin-sync-indicator">Live Sync Aktif (4s)</span>
                </div>
                <button onclick="refreshActiveAdminTab(true)" id="admin-refresh-btn" class="px-3.5 py-1.5 rounded-xl bg-nordic-soft hover:bg-nordic-stroke text-nordic-onyx text-xs font-bold flex items-center gap-2 transition-all active:scale-95" title="Muat Ulang Data Terbaru">
                    <i class="fa-solid fa-arrows-rotate text-nordic-terracotta" id="admin-refresh-icon"></i>
                    <span>Segarkan Data</span>
                </button>
                <button onclick="handleLogout()" id="admin-logout-btn" class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold flex items-center gap-2 transition-all active:scale-95" title="Keluar dari Akun">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
                <button onclick="closeAdminPanel()" class="w-9 h-9 rounded-xl bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Admin Navigation Tabs -->
        <div class="flex items-center gap-2 border-b border-nordic-stroke py-3 overflow-x-auto no-scrollbar">
            <button onclick="switchAdminTab('overview')" id="admin-tab-overview" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-terracotta text-white transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Ringkasan Statistik</span>
            </button>
            <button onclick="switchAdminTab('products')" id="admin-tab-products" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Kelola Produk</span>
            </button>
            <button onclick="switchAdminTab('services')" id="admin-tab-services" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-screwdriver-wrench"></i>
                <span>Kelola Layanan</span>
            </button>
            <button onclick="switchAdminTab('orders')" id="admin-tab-orders" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-receipt"></i>
                <span>Kelola Pesanan</span>
            </button>
            <button onclick="switchAdminTab('bookings')" id="admin-tab-bookings" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Kelola Booking</span>
            </button>
            <button onclick="switchAdminTab('users')" id="admin-tab-users" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0">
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
                    <div class="p-4 rounded-2xl bg-nordic-soft">
                        <div class="text-xs text-nordic-ash mb-1">Total Pendapatan</div>
                        <div class="font-heading font-extrabold text-xl text-emerald-600" id="admin-stat-revenue">Rp 0</div>
                        <div class="text-[11px] text-nordic-ash mt-1">Dari transaksi pesanan selesai</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-nordic-soft">
                        <div class="text-xs text-nordic-ash mb-1">Total Pesanan</div>
                        <div class="font-heading font-extrabold text-xl text-blue-600" id="admin-stat-orders">0</div>
                        <div class="text-[11px] text-nordic-ash mt-1">Order sparepart &amp; aksesoris</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-nordic-soft">
                        <div class="text-xs text-nordic-ash mb-1">Total Booking Servis</div>
                        <div class="font-heading font-extrabold text-xl text-nordic-terracotta" id="admin-stat-bookings">0</div>
                        <div class="text-[11px] text-nordic-ash mt-1">Jadwal perawatan kendaraan</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-nordic-soft">
                        <div class="text-xs text-nordic-ash mb-1">Pelanggan Terdaftar</div>
                        <div class="font-heading font-extrabold text-xl text-nordic-onyx" id="admin-stat-users">0</div>
                        <div class="text-[11px] text-nordic-ash mt-1">User akun member</div>
                    </div>
                </div>

                <!-- Recent Activities Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="p-5 rounded-2xl bg-nordic-soft">
                        <h4 class="font-heading font-bold text-sm text-nordic-onyx mb-3">Pesanan Terbaru</h4>
                        <div id="admin-recent-orders-list" class="space-y-2.5">
                            <!-- Injected via JS -->
                        </div>
                    </div>
                    <div class="p-5 rounded-2xl bg-nordic-soft">
                        <h4 class="font-heading font-bold text-sm text-nordic-onyx mb-3">Booking Servis Terbaru</h4>
                        <div id="admin-recent-bookings-list" class="space-y-2.5">
                            <!-- Injected via JS -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Products Management -->
            <div id="admin-content-products" class="hidden space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-nordic-ash font-semibold" id="admin-products-count">Memuat produk...</span>
                    <button onclick="openAddProductModal()" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-terracotta hover:bg-brand-600 text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-plus"></i> Tambah Produk Baru
                    </button>
                </div>
                <div class="rounded-2xl border border-nordic-stroke overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-nordic-soft text-nordic-ash uppercase text-[10px] tracking-wider border-b border-nordic-stroke">
                                <tr>
                                    <th class="p-3">Produk</th>
                                    <th class="p-3">Kategori</th>
                                    <th class="p-3">Harga</th>
                                    <th class="p-3">Stok</th>
                                    <th class="p-3">Populer</th>
                                    <th class="p-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-products-table-body" class="divide-y divide-nordic-stroke">
                                <!-- Injected via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 3. Services Management -->
            <div id="admin-content-services" class="hidden space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-nordic-ash font-semibold" id="admin-services-count">Memuat layanan...</span>
                    <button onclick="openAddServiceModal()" class="px-4 py-2 rounded-xl text-xs font-bold bg-nordic-terracotta hover:bg-brand-600 text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-plus"></i> Tambah Layanan Baru
                    </button>
                </div>
                <div class="rounded-2xl border border-nordic-stroke overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-nordic-soft text-nordic-ash uppercase text-[10px] tracking-wider border-b border-nordic-stroke">
                                <tr>
                                    <th class="p-3">Layanan</th>
                                    <th class="p-3">Kategori</th>
                                    <th class="p-3">Biaya</th>
                                    <th class="p-3">Durasi</th>
                                    <th class="p-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-services-table-body" class="divide-y divide-nordic-stroke">
                                <!-- Injected via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 4. Orders Management -->
            <div id="admin-content-orders" class="hidden space-y-4">
                <div class="rounded-2xl border border-nordic-stroke overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-nordic-soft text-nordic-ash uppercase text-[10px] tracking-wider border-b border-nordic-stroke">
                                <tr>
                                    <th class="p-3">No. Order</th>
                                    <th class="p-3">Pelanggan</th>
                                    <th class="p-3">Item</th>
                                    <th class="p-3">Total</th>
                                    <th class="p-3">Status Saat Ini</th>
                                    <th class="p-3 text-right">Update Status</th>
                                </tr>
                            </thead>
                            <tbody id="admin-orders-table-body" class="divide-y divide-nordic-stroke">
                                <!-- Injected via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 5. Bookings Management -->
            <div id="admin-content-bookings" class="hidden space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <select id="admin-booking-status-filter" onchange="fetchAdminBookings(false)" class="bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                            <option value="Dikonfirmasi">Dikonfirmasi</option>
                            <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Dibatalkan">Dibatalkan</option>
                        </select>
                        <input type="date" id="admin-booking-date-filter" onchange="fetchAdminBookings(false)" class="bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx">
                        <button type="button" onclick="resetAdminBookingFilters()" class="px-3 py-2 rounded-xl bg-nordic-soft hover:bg-nordic-stroke text-xs text-nordic-onyx">Reset Filter</button>
                    </div>
                    <div id="admin-bookings-count" class="text-xs text-nordic-ash font-semibold">Total: 0 Booking</div>
                </div>
                <div class="rounded-2xl border border-nordic-stroke overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-nordic-soft text-nordic-ash uppercase text-[10px] tracking-wider border-b border-nordic-stroke">
                                <tr>
                                    <th class="p-3">No. Booking</th>
                                    <th class="p-3">Pelanggan</th>
                                    <th class="p-3">Layanan Servis</th>
                                    <th class="p-3">Jadwal &amp; Jam</th>
                                    <th class="p-3">Kendaraan</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3 text-right">Update Status</th>
                                </tr>
                            </thead>
                            <tbody id="admin-bookings-table-body" class="divide-y divide-nordic-stroke">
                                <!-- Injected via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 6. Users Management -->
            <div id="admin-content-users" class="hidden space-y-4">
                <div class="rounded-2xl border border-nordic-stroke overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-nordic-soft text-nordic-ash uppercase text-[10px] tracking-wider border-b border-nordic-stroke">
                                <tr>
                                    <th class="p-3">Pengguna</th>
                                    <th class="p-3">Kontak</th>
                                    <th class="p-3">Tier</th>
                                    <th class="p-3">Poin</th>
                                    <th class="p-3">Pesanan</th>
                                    <th class="p-3">Booking</th>
                                </tr>
                            </thead>
                            <tbody id="admin-users-table-body" class="divide-y divide-nordic-stroke">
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
<div id="admin-add-product-modal" class="hidden fixed inset-0 z-[60] overflow-y-auto bg-black/45 backdrop-blur-sm p-4 flex justify-center items-start">
    <div class="relative w-full max-w-xl rounded-2xl bg-white border border-nordic-stroke shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-nordic-stroke mb-6">
            <h3 class="font-heading font-bold text-lg text-nordic-onyx">Tambah Produk Baru</h3>
            <button onclick="closeAddProductModal()" class="w-8 h-8 rounded-lg bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="admin-add-product-form" onsubmit="submitNewProduct(event)" class="space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-nordic-onyx mb-1">Nama Produk</label>
                <input type="text" id="new-prod-name" required placeholder="Contoh: Oli Mesin Motul 300V" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-nordic-onyx mb-1">Kategori</label>
                    <select id="new-prod-category" required onchange="updateNewProductImagePreview()" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
                        <option value="Oli & Pelumas">Oli &amp; Pelumas</option>
                        <option value="Ban & Velg">Ban &amp; Velg</option>
                        <option value="Aki & Elektrik">Aki &amp; Elektrik</option>
                        <option value="Filter">Filter</option>
                        <option value="Rem & Kopling">Rem &amp; Kopling</option>
                        <option value="Lampu">Lampu</option>
                        <option value="Aksesoris">Aksesoris</option>
                        <option value="Mesin">Mesin</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-nordic-onyx mb-1">Brand</label>
                    <input type="text" id="new-prod-brand" placeholder="Shell, GS Astra, Motul" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-nordic-onyx mb-1">Harga (Rp)</label>
                    <input type="number" id="new-prod-price" required min="0" placeholder="185000" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
                </div>
                <div>
                    <label class="block font-semibold text-nordic-onyx mb-1">Harga Coret (Diskon)</label>
                    <input type="number" id="new-prod-orig-price" min="0" placeholder="220000" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
                </div>
                <div>
                    <label class="block font-semibold text-nordic-onyx mb-1">Stok Awal</label>
                    <input type="number" id="new-prod-stock" required min="0" value="20" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
                </div>
            </div>
            <div class="p-3.5 rounded-2xl bg-nordic-soft border border-nordic-stroke space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block font-semibold text-nordic-onyx">Gambar Produk (Otomatis Optimasi WebP)</label>
                    <span id="new-prod-image-status" class="text-[11px] text-nordic-ash">Default sesuai kategori</span>
                </div>
                <div class="flex items-start gap-3.5">
                    <div class="w-20 h-20 rounded-xl bg-white border border-nordic-stroke overflow-hidden flex-shrink-0">
                        <img id="new-prod-image-preview" src="/images/placeholders/cat-oli.svg" alt="Preview Gambar" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 space-y-2 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <label class="cursor-pointer px-3 py-1.5 rounded-lg bg-nordic-tint hover:bg-nordic-terracotta hover:text-white text-nordic-terracotta font-semibold inline-flex items-center gap-1.5 transition-colors">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <span>Upload Gambar</span>
                                <input type="file" id="new-prod-image-file" accept="image/jpeg,image/png,image/webp,image/gif" onchange="handleProductImageUpload(event)" class="hidden">
                            </label>
                            <button type="button" onclick="clearNewProductImage()" class="px-2.5 py-1.5 rounded-lg bg-white border border-nordic-stroke hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-colors">
                                Reset Default
                            </button>
                        </div>
                        <input type="text" id="new-prod-image" oninput="updateNewProductImagePreview()" placeholder="Atau tempel URL gambar (https://... / /images/...)" class="w-full bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-nordic-onyx">
                        <p class="text-[10px] text-nordic-ash">Upload file atau tempel URL akan otomatis dikonversi ke WebP lokal agar loading super cepat.</p>
                    </div>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-nordic-onyx mb-1">Deskripsi Produk</label>
                <textarea id="new-prod-desc" rows="3" placeholder="Jelaskan spesifikasi dan manfaat produk..." class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx"></textarea>
            </div>
            <div class="flex items-center gap-4 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="new-prod-popular" class="accent-[#E76C55]">
                    <span class="text-nordic-onyx">Tampilkan di Produk Populer</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" id="new-prod-new" checked class="accent-[#E76C55]">
                    <span class="text-nordic-onyx">Badge Produk Baru</span>
                </label>
            </div>
            <button type="submit" id="new-prod-submit-btn" class="w-full py-3 rounded-xl font-bold bg-nordic-terracotta hover:bg-brand-600 text-white mt-2">
                Simpan Produk
            </button>
        </form>
    </div>
</div>

<!-- Add Service Modal (Admin) -->
<div id="admin-add-service-modal" class="hidden fixed inset-0 z-[60] overflow-y-auto bg-black/45 backdrop-blur-sm p-4 flex justify-center items-start">
    <div class="relative w-full max-w-xl rounded-2xl bg-white border border-nordic-stroke shadow-2xl p-6 sm:p-8 my-4 sm:my-8">
        <div class="flex items-center justify-between pb-4 border-b border-nordic-stroke mb-6">
            <h3 class="font-heading font-bold text-lg text-nordic-onyx">Tambah Layanan Servis Baru</h3>
            <button onclick="closeAddServiceModal()" class="w-8 h-8 rounded-lg bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="admin-add-service-form" onsubmit="submitNewService(event)" class="space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-nordic-onyx mb-1">Nama Layanan Servis</label>
                <input type="text" id="new-svc-name" required placeholder="Contoh: Servis Kaki-Kaki & Understeel" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-nordic-onyx mb-1">Kategori</label>
                    <select id="new-svc-category" required class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
                        <option value="Servis Rutin">Servis Rutin</option>
                        <option value="Ganti Oli">Ganti Oli</option>
                        <option value="Tune Up">Tune Up</option>
                        <option value="Balancing & Spooring">Balancing &amp; Spooring</option>
                        <option value="Servis AC">Servis AC</option>
                        <option value="Servis Rem">Servis Rem</option>
                        <option value="Servis Kelistrikan">Servis Kelistrikan</option>
                        <option value="Cat & Body Repair">Cat &amp; Body Repair</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-nordic-onyx mb-1">Estimasi Durasi (Menit)</label>
                    <input type="number" id="new-svc-duration" required min="10" value="60" placeholder="60" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-nordic-onyx mb-1">Biaya Layanan (Rp)</label>
                    <input type="number" id="new-svc-price" required min="0" placeholder="250000" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
                </div>
                <div>
                    <label class="block font-semibold text-nordic-onyx mb-1">Harga Coret (Diskon)</label>
                    <input type="number" id="new-svc-orig-price" min="0" placeholder="300000" class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
                </div>
            </div>
            <div class="p-3.5 rounded-2xl bg-nordic-soft border border-nordic-stroke space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block font-semibold text-nordic-onyx">Gambar Layanan (Opsional)</label>
                    <span id="new-svc-image-status" class="text-[11px] text-nordic-ash">Default layanan</span>
                </div>
                <div class="flex items-start gap-3.5">
                    <div class="w-24 h-16 rounded-xl bg-white border border-nordic-stroke overflow-hidden flex-shrink-0">
                        <img id="new-svc-image-preview" src="/images/placeholders/service-default.svg" alt="Preview Layanan" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 space-y-2 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <label class="cursor-pointer px-3 py-1.5 rounded-lg bg-nordic-tint hover:bg-nordic-terracotta hover:text-white text-nordic-terracotta font-semibold inline-flex items-center gap-1.5 transition-colors">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <span>Upload Gambar</span>
                                <input type="file" id="new-svc-image-file" accept="image/jpeg,image/png,image/webp,image/gif" onchange="handleServiceImageUpload(event)" class="hidden">
                            </label>
                            <button type="button" onclick="clearNewServiceImage()" class="px-2.5 py-1.5 rounded-lg bg-white border border-nordic-stroke hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-colors">
                                Reset Default
                            </button>
                        </div>
                        <input type="text" id="new-svc-image" oninput="updateNewServiceImagePreview()" placeholder="Atau tempel URL gambar (https://... / /images/...)" class="w-full bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-nordic-onyx">
                    </div>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-nordic-onyx mb-1">Poin-poin Pekerjaan (Pisahkan dengan koma)</label>
                <input type="text" id="new-svc-includes" placeholder="Cek Kaki-kaki, Cek Bushing, Cek Shockbreaker..." class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx">
            </div>
            <div>
                <label class="block font-semibold text-nordic-onyx mb-1">Deskripsi Layanan</label>
                <textarea id="new-svc-desc" rows="3" placeholder="Rincian prosedur perawatan..." class="w-full bg-white border border-nordic-stroke rounded-xl px-3.5 py-2.5 text-nordic-onyx"></textarea>
            </div>
            <button type="submit" id="new-svc-submit-btn" class="w-full py-3 rounded-xl font-bold bg-nordic-terracotta hover:bg-brand-600 text-white mt-2">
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
        currentEditorialTab: 'all',
        currentServiceCategory: 'Semua',
        workshopStatus: null,
        todayAvailability: null,
        bookingAvailability: null,
        selectedTimeSlot: null,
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

    // Fast Local Image & Optimization Helpers
    const PRODUCT_CATEGORY_PLACEHOLDERS = {
        'Oli & Pelumas': '/images/placeholders/cat-oli.svg',
        'Ban & Velg': '/images/placeholders/cat-ban.svg',
        'Aki & Elektrik': '/images/placeholders/cat-aki.svg',
        'Filter': '/images/placeholders/cat-filter.svg',
        'Rem & Kopling': '/images/placeholders/cat-rem.svg',
        'Lampu': '/images/placeholders/cat-lampu.svg',
        'Aksesoris': '/images/placeholders/cat-aksesoris.svg',
        'Mesin': '/images/placeholders/cat-mesin.svg'
    };

    function getFallbackImage(type = 'product', category = '') {
        if (type === 'service') return '/images/placeholders/service-default.svg';
        if (type === 'banner') return '/images/placeholders/banner-default.svg';
        if (type === 'avatar') return '/images/placeholders/avatar-default.svg';
        return PRODUCT_CATEGORY_PLACEHOLDERS[category] || '/images/placeholders/product-default.svg';
    }

    function resolveFastImageUrl(rawUrl, options = {}) {
        const { type = 'product', category = '', width = 600 } = options;
        if (!rawUrl || typeof rawUrl !== 'string' || !rawUrl.trim()) {
            return getFallbackImage(type, category);
        }

        const trimmed = rawUrl.trim();
        if (trimmed.startsWith('/images/') || trimmed.startsWith('data:')) {
            return trimmed;
        }

        try {
            const parsed = new URL(trimmed, window.location.origin);
            if (parsed.pathname.startsWith('/images/') && parsed.origin === window.location.origin) {
                return parsed.pathname;
            }
        } catch (e) {}

        if (trimmed.startsWith('http://') || trimmed.startsWith('https://')) {
            const params = new URLSearchParams({
                url: trimmed,
                w: String(width),
                type: type,
                cat: category || ''
            });
            return `/img-opt?${params.toString()}`;
        }

        return trimmed;
    }

    function handleImageError(imgEl, type = 'product', category = '') {
        imgEl.onerror = null;
        imgEl.src = getFallbackImage(type, category);
        imgEl.classList.remove('animate-pulse', 'opacity-0');
    }

    // Initialize App on DOM Ready
    document.addEventListener('DOMContentLoaded', async () => {
        const googleAuthPayload = @json(session('google_auth_payload'));
        const googleAuthError = @json(session('google_auth_error'));

        if (googleAuthError) {
            showToast(googleAuthError, 'error');
        } else if (googleAuthPayload && googleAuthPayload.token && googleAuthPayload.user) {
            state.user = googleAuthPayload.user;
            state.token = googleAuthPayload.token;
            if (Array.isArray(state.user.wishlists)) {
                state.wishlistIds = new Set(state.user.wishlists.map(w => w.product_id));
                localStorage.setItem('bengkelku_wishlist', JSON.stringify([...state.wishlistIds]));
            }
            localStorage.setItem('bengkelku_user', JSON.stringify(state.user));
            localStorage.setItem('bengkelku_token', state.token);
            showToast(googleAuthPayload.message || 'Login dengan Google berhasil.', 'success');
        }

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
            if (res.status === 401) {
                clearAuthSession();
                return;
            }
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

    let dealCountdownTimer = null;
    function getDealCountdownString() {
        const now = new Date();
        const jakartaNow = new Date(now.toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
        const endOfDay = new Date(jakartaNow);
        endOfDay.setHours(23, 59, 59, 999);
        const diffSec = Math.max(0, Math.floor((endOfDay - jakartaNow) / 1000));
        const hrs = String(Math.floor(diffSec / 3600)).padStart(2, '0');
        const mins = String(Math.floor((diffSec % 3600) / 60)).padStart(2, '0');
        const secs = String(diffSec % 60).padStart(2, '0');
        return `${hrs}:${mins}:${secs}`;
    }

    function ensureDealCountdownTicker() {
        if (dealCountdownTimer) return;
        dealCountdownTimer = setInterval(() => {
            const text = getDealCountdownString();
            document.querySelectorAll('.deal-countdown-text').forEach(el => {
                el.textContent = text;
            });
        }, 1000);
    }

    function getEditorialFilteredProducts() {
        if (state.currentEditorialTab === 'popular') {
            return state.products.filter(p => p.is_popular);
        }
        if (state.currentEditorialTab === 'new') {
            return state.products.filter(p => p.is_new);
        }
        if (state.currentEditorialTab === 'promo') {
            return state.products.filter(p => p.has_discount);
        }
        return state.products;
    }

    function setEditorialTab(tab) {
        state.currentEditorialTab = tab;
        ['all', 'popular', 'new', 'promo'].forEach(t => {
            const btn = document.getElementById(`ed-tab-${t}`);
            if (!btn) return;
            const line = btn.querySelector('.ed-tab-line');
            if (t === tab) {
                btn.className = 'relative pb-2 text-[14px] font-semibold text-nordic-onyx whitespace-nowrap transition-colors';
                if (line) line.classList.remove('hidden');
            } else {
                btn.className = 'relative pb-2 text-[14px] font-medium text-nordic-ash hover:text-nordic-onyx whitespace-nowrap transition-colors';
                if (line) line.classList.add('hidden');
            }
        });
        applyCurrentProductView();
    }

    function applyCurrentProductView() {
        const grid = document.getElementById('products-grid');
        const emptyState = document.getElementById('products-empty-state');
        const countBadge = document.getElementById('product-count-badge');
        const filtered = getEditorialFilteredProducts();

        countBadge.textContent = `${filtered.length} Produk`;

        if (filtered.length === 0) {
            grid.innerHTML = '';
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
            renderProductGrid(filtered);
        }
    }

    async function fetchProducts() {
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
                renderDailyDeals();
                applyCurrentProductView();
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
                state.workshopStatus = json.workshop_status || null;
                state.todayAvailability = json.today_availability || null;
                renderWorkshopStatusPill();
                renderServiceCategoryChips();
                renderServicesGrid(getFilteredServices());
                populateBookingServiceSelect(state.services);
            }
        } catch (e) {
            console.error('Failed to fetch services', e);
        }
    }

    function renderWorkshopStatusPill() {
        const pill = document.getElementById('workshop-status-pill');
        if (!pill || !state.workshopStatus) return;

        const ws = state.workshopStatus;
        const avail = state.todayAvailability?.available_slots ?? 0;
        const dotClass = ws.is_open ? (ws.is_break ? 'bg-amber-400' : 'bg-emerald-400 animate-pulse') : 'bg-rose-400';
        const slotText = avail > 0 ? ` · ${avail} Slot Tersedia Hari Ini` : ' · Slot Hari Ini Penuh';

        pill.innerHTML = `
            <span class="w-2 h-2 rounded-full ${dotClass}"></span>
            <span>${ws.day_name}: ${ws.status_text} (${ws.open} - ${ws.close})${ws.is_open ? slotText : ''}</span>
        `;
    }

    function getFilteredServices() {
        if (state.currentServiceCategory === 'Semua') {
            return state.services;
        }
        return state.services.filter(s => s.category === state.currentServiceCategory);
    }

    function renderServiceCategoryChips() {
        const container = document.getElementById('service-category-chips');
        if (!container) return;

        const counts = {};
        state.services.forEach(s => {
            counts[s.category] = (counts[s.category] || 0) + 1;
        });

        const categories = ['Semua', ...Object.keys(counts)];
        container.innerHTML = '';

        categories.forEach(cat => {
            const btn = document.createElement('button');
            const isActive = cat === state.currentServiceCategory;
            const count = cat === 'Semua' ? state.services.length : (counts[cat] || 0);
            btn.className = `px-3.5 py-2 rounded-full text-xs font-semibold whitespace-nowrap transition-all flex items-center gap-1.5 ${
                isActive
                    ? 'bg-nordic-charcoal text-white'
                    : 'bg-nordic-soft hover:bg-nordic-stroke text-nordic-onyx'
            }`;
            btn.innerHTML = `<span>${cat}</span> <span class="text-[10px] opacity-70 font-mono">(${count})</span>`;
            btn.onclick = () => filterServicesByCategory(cat);
            container.appendChild(btn);
        });
    }

    function filterServicesByCategory(category) {
        state.currentServiceCategory = category;
        renderServiceCategoryChips();
        renderServicesGrid(getFilteredServices());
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
    let heroCarouselTimer = null;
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
            const bannerImg = resolveFastImageUrl(banner.image_url, { type: 'banner', width: 1000 });
            slide.innerHTML = `
                <img src="${bannerImg}" alt="${banner.title}" loading="${idx === 0 ? 'eager' : 'lazy'}" ${idx === 0 ? 'fetchpriority="high"' : ''} decoding="async" onerror="handleImageError(this, 'banner')" class="w-full h-full object-cover object-center">
                <div class="absolute inset-0 flex items-center p-5 sm:p-10 md:p-14" style="background: linear-gradient(90deg, #FDF4F0 0%, rgba(253, 244, 240, 0.95) 46%, rgba(253, 244, 240, 0.55) 74%, rgba(253, 244, 240, 0.15) 100%);">
                    <div class="max-w-lg">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/90 border border-[#F0DDD4] text-[10px] sm:text-[11px] font-bold text-nordic-terracotta uppercase tracking-[0.14em] mb-3 shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-nordic-terracotta"></span>
                            FEATURED · PROMO SPESIAL
                        </span>
                        <h2 class="text-[22px] sm:text-3xl md:text-4xl font-heading font-extrabold text-nordic-onyx leading-[1.15] tracking-tight mb-2">
                            ${banner.title}
                        </h2>
                        <p class="text-xs sm:text-sm font-medium text-[#5A5D66] mb-5 line-clamp-2">
                            ${banner.subtitle || 'Penawaran terbaik untuk servis dan sparepart mobil Anda.'}
                        </p>
                        <div class="flex items-center gap-2.5">
                            <button onclick="scrollToSection('catalog-section')" class="px-4 sm:px-5 py-2.5 rounded-xl font-heading font-bold text-xs sm:text-sm bg-nordic-terracotta hover:bg-brand-600 text-white shadow-sm transition-all">
                                Belanja Sekarang
                            </button>
                            <button onclick="openBookingWizard()" class="px-4 sm:px-5 py-2.5 rounded-xl font-heading font-semibold text-xs sm:text-sm bg-white/90 hover:bg-white text-nordic-onyx border border-nordic-stroke shadow-sm transition-all">
                                Booking Servis
                            </button>
                        </div>
                    </div>
                </div>
            `;
            slider.appendChild(slide);

            const dot = document.createElement('button');
            dot.className = `h-1.5 rounded-full transition-all ${idx === 0 ? 'bg-nordic-terracotta w-6' : 'bg-nordic-onyx/25 hover:bg-nordic-onyx/45 w-1.5'}`;
            dot.onclick = () => setSlide(idx);
            dot.id = `hero-dot-${idx}`;
            indicators.appendChild(dot);
        });

        if (heroCarouselTimer) clearInterval(heroCarouselTimer);
        heroCarouselTimer = setInterval(() => {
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
                    dot.className = 'w-6 h-1.5 rounded-full bg-nordic-terracotta transition-all';
                } else {
                    slide.classList.remove('opacity-100', 'z-10');
                    slide.classList.add('opacity-0', 'z-0');
                    dot.className = 'w-1.5 h-1.5 rounded-full bg-nordic-onyx/25 hover:bg-nordic-onyx/45 transition-all';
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
    /* UI RENDERING: PASTEL SQUIRCLE CATEGORY TILES                              */
    /* ========================================================================= */
    const CATEGORY_TILE_STYLES = {
        'Semua': { bg: '#F7F7F8', icon: 'fa-border-all', color: '#191A1E' },
        'Oli & Pelumas': { bg: '#FDF2ED', icon: 'fa-oil-can', color: '#E76C55' },
        'Ban & Velg': { bg: '#EDF4FB', icon: 'fa-circle-dot', color: '#3B7DDD' },
        'Aki & Elektrik': { bg: '#FEF6E8', icon: 'fa-car-battery', color: '#D98218' },
        'Filter': { bg: '#EFF6F1', icon: 'fa-filter', color: '#2F855A' },
        'Rem & Kopling': { bg: '#FDEEF2', icon: 'fa-compact-disc', color: '#D53F6A' },
        'Lampu': { bg: '#F3F0F8', icon: 'fa-lightbulb', color: '#7C5AC2' },
        'Aksesoris': { bg: '#EEF7F8', icon: 'fa-gem', color: '#2B8A9C' },
        'Body & Cat': { bg: '#FCEEEB', icon: 'fa-spray-can', color: '#C85A32' },
        'Mesin': { bg: '#FDF2ED', icon: 'fa-gears', color: '#C05621' },
    };

    function renderCategoryChips() {
        const container = document.getElementById('category-chips-container');
        container.innerHTML = '';

        const fallbackPastels = ['#FDF2ED', '#EFF6F1', '#F3F0F8', '#EDF4FB'];

        state.categories.forEach((cat, idx) => {
            const isActive = cat.name === state.currentCategory;
            const style = CATEGORY_TILE_STYLES[cat.name] || {
                bg: fallbackPastels[idx % fallbackPastels.length],
                icon: 'fa-toolbox',
                color: '#191A1E',
            };

            const tileBtn = document.createElement('button');
            tileBtn.type = 'button';
            tileBtn.className = 'group flex flex-col items-center w-[78px] flex-shrink-0 md:w-full focus:outline-none';
            tileBtn.onclick = () => {
                state.currentCategory = cat.name;
                renderCategoryChips();
                fetchProducts();
            };

            tileBtn.innerHTML = `
                <div class="w-[74px] h-[74px] md:w-full md:h-[92px] lg:h-[96px] rounded-[20px] flex items-center justify-center transition-all duration-200 ${
                    isActive
                        ? 'border-2 border-nordic-terracotta shadow-sm'
                        : 'border border-black/[0.04] group-hover:-translate-y-0.5 group-hover:shadow-sm'
                }" style="background-color: ${style.bg};">
                    <i class="fa-solid ${style.icon} text-[26px] md:text-[32px] transition-transform duration-200 group-hover:scale-105" style="color: ${style.color};"></i>
                </div>
                <span class="mt-2 text-[11px] md:text-[13px] leading-snug text-center line-clamp-1 ${
                    isActive ? 'font-bold text-nordic-onyx' : 'font-medium text-nordic-ash group-hover:text-nordic-onyx'
                }">${cat.name}</span>
            `;
            container.appendChild(tileBtn);
        });
    }

    /* ========================================================================= */
    /* UI RENDERING: DAILY DEALS & NORDIC WARMTH PRODUCT CARDS                   */
    /* ========================================================================= */
    function buildNordicProductCardHtml(p, idx, isDealStrip = false) {
        const isWishlisted = state.wishlistIds.has(p.id);
        const productImg = resolveFastImageUrl(p.image_url, { type: 'product', category: p.category, width: 600 });
        const safeCat = (p.category || '').replace(/'/g, "\\'");
        const countdown = getDealCountdownString();

        return `
            <div>
                <!-- Top Row: Sale/New Pill & Wishlist Heart -->
                <div class="flex items-center justify-between gap-2 mb-2 min-h-[28px]">
                    <div class="flex items-center gap-1 flex-wrap">
                        ${p.has_discount ? `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-nordic-terracotta text-white">-${p.discount_percent}%</span>` : ''}
                        ${!p.has_discount && p.is_new ? `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-nordic-charcoal text-white">Baru</span>` : ''}
                        ${!p.has_discount && !p.is_new && p.is_popular ? `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-nordic-tint text-nordic-terracotta">Populer</span>` : ''}
                    </div>
                    <button onclick="toggleWishlist(${p.id}, event)" class="w-7 h-7 rounded-full bg-white flex items-center justify-center transition-colors shadow-sm ${isWishlisted ? 'text-nordic-terracotta' : 'text-nordic-ash hover:text-nordic-terracotta'}" aria-label="Simpan Wishlist">
                        <i class="${isWishlisted ? 'fa-solid' : 'fa-regular'} fa-heart text-xs"></i>
                    </button>
                </div>

                <!-- Centered Studio Cutout Image -->
                <div class="relative w-full aspect-square rounded-xl bg-white/70 overflow-hidden mb-3 cursor-pointer flex items-center justify-center p-2" onclick="openProductDetail(${p.id})">
                    <img src="${productImg}" alt="${p.name}" loading="${idx < 4 ? 'eager' : 'lazy'}" decoding="async" onerror="handleImageError(this, 'product', '${safeCat}')" class="w-full h-full object-contain rounded-lg studio-shadow group-hover:scale-105 transition-transform duration-500">
                </div>

                <!-- Brand + Rating -->
                <div class="flex items-center justify-between text-[11px] text-nordic-ash mb-1">
                    <span class="font-medium truncate max-w-[110px]">${p.brand || p.category}</span>
                    <div class="flex items-center gap-1">
                        <i class="fa-solid fa-star text-[10px] text-amber-400"></i>
                        <span class="font-semibold text-nordic-onyx text-[11px]">${p.rating}</span>
                    </div>
                </div>

                <!-- Product Name -->
                <h3 class="font-heading font-semibold text-[14px] leading-snug text-nordic-onyx line-clamp-2 mb-2 group-hover:text-nordic-terracotta transition-colors cursor-pointer min-h-[38px]" onclick="openProductDetail(${p.id})">
                    ${p.name}
                </h3>

                <!-- Bold Price + Strikethrough -->
                <div class="flex items-baseline gap-2 flex-wrap mb-2.5">
                    <span class="font-heading font-bold text-[15px] text-nordic-onyx">
                        ${formatRupiah(p.price)}
                    </span>
                    ${p.has_discount ? `
                        <span class="text-[11px] text-nordic-ash line-through">
                            ${formatRupiah(p.original_price)}
                        </span>
                    ` : ''}
                </div>
            </div>

            <div>
                ${p.has_discount ? `
                    <!-- Deal Countdown Capsule -->
                    <div class="flex items-center justify-between gap-1.5 mb-2.5 pt-1">
                        <span class="text-[10px] text-nordic-ash whitespace-nowrap">Berakhir dlm</span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-nordic-tint text-nordic-terracotta text-[10px] font-mono font-bold">
                            <i class="fa-regular fa-clock text-[9px]"></i>
                            <span class="deal-countdown-text">${countdown}</span>
                        </span>
                    </div>
                ` : ''}

                <!-- Action Footer -->
                <div class="flex items-center gap-2 pt-1">
                    <button onclick="openProductDetail(${p.id})" class="flex-1 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-nordic-stroke text-nordic-onyx transition-colors text-center">
                        Detail
                    </button>
                    <button onclick="addToCart(${p.id})" ${!p.is_in_stock ? 'disabled' : ''} class="px-3 py-2 rounded-lg text-xs font-bold ${p.is_in_stock ? 'bg-nordic-terracotta hover:bg-brand-600 text-white' : 'bg-gray-200 text-nordic-ash cursor-not-allowed'} transition-colors flex items-center justify-center" title="Tambah ke Keranjang">
                        <i class="fa-solid fa-cart-plus"></i>
                    </button>
                </div>
            </div>
        `;
    }

    function renderDailyDeals() {
        const section = document.getElementById('daily-deals-section');
        const grid = document.getElementById('daily-deals-grid');
        if (!section || !grid) return;

        const deals = state.products.filter(p => p.has_discount).slice(0, 4);
        if (!deals.length) {
            section.classList.add('hidden');
            return;
        }

        section.classList.remove('hidden');
        grid.innerHTML = '';

        deals.forEach((p, idx) => {
            const card = document.createElement('div');
            card.className = 'group rounded-2xl bg-nordic-soft p-3 flex flex-col justify-between card-glow min-w-[205px] sm:min-w-0';
            card.innerHTML = buildNordicProductCardHtml(p, idx, true);
            grid.appendChild(card);
        });

        ensureDealCountdownTicker();
    }

    function renderProductGrid(products) {
        const grid = document.getElementById('products-grid');
        grid.innerHTML = '';

        products.forEach((p, idx) => {
            const card = document.createElement('div');
            card.className = 'group rounded-2xl bg-nordic-soft p-3 flex flex-col justify-between card-glow';
            card.innerHTML = buildNordicProductCardHtml(p, idx, false);
            grid.appendChild(card);
        });

        if (products.some(p => p.has_discount)) {
            ensureDealCountdownTicker();
        }
    }

    /* ========================================================================= */
    /* UI RENDERING: SERVICES GRID                                               */
    /* ========================================================================= */
    function renderServicesGrid(services) {
        const grid = document.getElementById('services-grid');
        const emptyState = document.getElementById('services-empty-state');
        grid.innerHTML = '';

        if (!services.length) {
            if (emptyState) emptyState.classList.remove('hidden');
            return;
        }
        if (emptyState) emptyState.classList.add('hidden');

        services.forEach(s => {
            const card = document.createElement('div');
            card.className = 'rounded-2xl bg-nordic-soft p-3 flex flex-col justify-between card-glow';
            const serviceImg = resolveFastImageUrl(s.image_url, { type: 'service', category: s.category, width: 800 });
            const extraCount = Math.max(0, (s.includes || []).length - 3);

            const includesHtml = (s.includes || []).slice(0, 3).map(inc => `
                <li class="flex items-center gap-2 text-xs text-nordic-onyx">
                    <i class="fa-solid fa-check text-[10px] text-nordic-terracotta"></i>
                    <span class="truncate">${inc}</span>
                </li>
            `).join('');

            card.innerHTML = `
                <div>
                    <div class="relative w-full h-40 rounded-xl bg-white overflow-hidden cursor-pointer mb-3" onclick="openServiceDetail(${s.id})">
                        <img src="${serviceImg}" alt="${s.name}" loading="lazy" decoding="async" onerror="handleImageError(this, 'service')" class="w-full h-full object-cover">
                        <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/95 text-nordic-onyx shadow-sm">
                            ${s.category}
                        </span>
                        <span class="absolute bottom-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-nordic-charcoal/90 text-white flex items-center gap-1">
                            <i class="fa-regular fa-clock text-[9px] text-nordic-terracotta"></i> ${s.duration_text}
                        </span>
                    </div>

                    <div class="px-1">
                        <h3 onclick="openServiceDetail(${s.id})" class="font-heading font-bold text-[15px] text-nordic-onyx mb-1 hover:text-nordic-terracotta transition-colors cursor-pointer">${s.name}</h3>
                        <p class="text-xs text-nordic-ash line-clamp-2 mb-3">${s.description || ''}</p>

                        <div class="flex items-baseline gap-2 mb-3">
                            <div class="font-heading font-bold text-base text-nordic-onyx">
                                ${formatRupiah(s.price)}
                            </div>
                            ${s.has_discount ? `<div class="text-[11px] text-nordic-ash line-through">${formatRupiah(s.original_price)}</div>` : ''}
                        </div>

                        <ul class="space-y-1.5 mb-2">
                            ${includesHtml}
                        </ul>
                        ${extraCount > 0 ? `<div class="text-[11px] text-nordic-terracotta font-semibold">+${extraCount} item pekerjaan lainnya</div>` : ''}
                    </div>
                </div>

                <div class="pt-3 flex gap-2">
                    <button onclick="openServiceDetail(${s.id})" class="px-3 py-2 rounded-lg text-xs font-semibold bg-white hover:bg-nordic-stroke text-nordic-onyx transition-colors">
                        Detail
                    </button>
                    <button onclick="openBookingWizard(${s.id})" class="flex-1 py-2 rounded-lg font-heading font-bold text-xs bg-nordic-terracotta hover:bg-brand-600 text-white transition-colors flex items-center justify-center gap-1.5">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span>Booking &amp; Cek Jam</span>
                    </button>
                </div>
            `;
            grid.appendChild(card);
        });
    }

    function openServiceDetail(serviceId) {
        const s = state.services.find(item => item.id === serviceId);
        if (!s) return;

        const modal = document.getElementById('service-detail-modal');
        const content = document.getElementById('service-detail-content');
        const imgUrl = resolveFastImageUrl(s.image_url, { type: 'service', category: s.category, width: 800 });

        const includesList = (s.includes || []).map(inc => `
            <li class="flex items-center gap-2.5 text-xs text-nordic-onyx bg-nordic-soft px-3 py-2 rounded-xl">
                <i class="fa-solid fa-circle-check text-nordic-terracotta"></i>
                <span>${inc}</span>
            </li>
        `).join('');

        content.innerHTML = `
            <button onclick="closeServiceDetail()" class="absolute right-4 top-4 w-8 h-8 rounded-lg bg-white/90 text-nordic-onyx hover:bg-white flex items-center justify-center z-10 shadow-sm">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="relative h-52 sm:h-64 bg-nordic-charcoal overflow-hidden">
                <img src="${imgUrl}" alt="${s.name}" onerror="handleImageError(this, 'service')" class="w-full h-full object-cover opacity-80">
                <div class="absolute inset-0 bg-gradient-to-t from-[#1E1F24] via-[#1E1F24]/45 to-transparent"></div>
                <div class="absolute bottom-4 left-6 right-6 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-nordic-terracotta text-white mb-2">${s.category}</span>
                        <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-white">${s.name}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/15 text-white backdrop-blur-sm">
                        <i class="fa-regular fa-clock text-nordic-terracotta mr-1"></i> Estimasi ${s.duration_text}
                    </span>
                </div>
            </div>
            <div class="p-6 space-y-5 bg-white">
                <p class="text-xs sm:text-sm text-nordic-ash leading-relaxed">${s.description || ''}</p>
                <div>
                    <h4 class="text-xs font-bold text-nordic-onyx uppercase tracking-wider mb-2.5">Rincian Pengerjaan (${(s.includes || []).length} Poin)</h4>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2">${includesList}</ul>
                </div>
                <div class="pt-4 border-t border-nordic-stroke flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-[11px] text-nordic-ash">Biaya Paket Servis</div>
                        <div class="flex items-center gap-2">
                            <span class="font-heading font-extrabold text-2xl text-nordic-onyx">${formatRupiah(s.price)}</span>
                            ${s.has_discount ? `<span class="text-xs text-nordic-ash line-through">${formatRupiah(s.original_price)}</span>` : ''}
                        </div>
                    </div>
                    <button onclick="closeServiceDetail(); openBookingWizard(${s.id});" class="px-6 py-3 rounded-xl font-heading font-bold text-xs sm:text-sm bg-nordic-terracotta hover:bg-brand-600 text-white transition-all flex items-center gap-2">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span>Cek Slot &amp; Booking Sekarang</span>
                    </button>
                </div>
            </div>
        `;
        modal.classList.remove('hidden');
    }

    function closeServiceDetail() {
        document.getElementById('service-detail-modal').classList.add('hidden');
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
                <div class="text-center py-16 text-nordic-ash">
                    <i class="fa-solid fa-bag-shopping text-4xl mb-3 text-nordic-stroke"></i>
                    <p class="text-sm font-semibold text-nordic-onyx">Keranjang Belanja Kosong</p>
                    <p class="text-xs text-nordic-ash mt-1">Pilih sparepart mobil yang Anda butuhkan.</p>
                </div>
            `;
            calculateCartTotals();
            return;
        }

        state.cart.forEach((item, index) => {
            const p = item.product;
            const itemRow = document.createElement('div');
            itemRow.className = 'pt-3 flex items-center gap-3';
            const cartImg = resolveFastImageUrl(p.image_url, { type: 'product', category: p.category, width: 200 });
            const safeCat = (p.category || '').replace(/'/g, "\\'");
            itemRow.innerHTML = `
                <img src="${cartImg}" alt="${p.name}" loading="lazy" decoding="async" onerror="handleImageError(this, 'product', '${safeCat}')" class="w-16 h-16 rounded-xl object-contain bg-nordic-soft p-1 flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-xs text-nordic-onyx truncate">${p.name}</h4>
                    <div class="text-xs font-semibold text-nordic-terracotta mt-0.5">${formatRupiah(p.price)}</div>
                    
                    <div class="flex items-center gap-2 mt-2">
                        <div class="flex items-center rounded-lg bg-nordic-soft border border-nordic-stroke">
                            <button onclick="changeCartQty(${index}, -1)" class="w-6 h-6 text-xs text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">-</button>
                            <span class="w-7 text-center text-xs font-bold text-nordic-onyx">${item.quantity}</span>
                            <button onclick="changeCartQty(${index}, 1)" class="w-6 h-6 text-xs text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">+</button>
                        </div>
                        <button onclick="removeCartItem(${index})" class="text-xs text-rose-500 hover:text-rose-700 ml-2" title="Hapus">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
                <div class="text-xs font-bold text-nordic-onyx text-right">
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
                <select id="checkout-saved-address-select" onchange="onSavedAddressSelect(this.value)" class="w-full bg-white border border-nordic-stroke rounded-xl px-3 py-2 text-xs text-nordic-onyx focus:outline-none focus:border-nordic-onyx mb-2">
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
    /* SERVICE BOOKING WIZARD (REAL-TIME PIT & SLOT SCHEDULING)                  */
    /* ========================================================================= */
    function getJakartaDateString(offsetDays = 0) {
        const target = new Date(Date.now() + offsetDays * 86400000);
        return new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Jakarta' }).format(target);
    }

    function populateBookingServiceSelect(services) {
        const select = document.getElementById('booking-service-select');
        select.innerHTML = '';
        services.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = `${s.name} - ${formatRupiah(s.price)} (${s.duration_text})`;
            select.appendChild(opt);
        });

        const today = getJakartaDateString(0);
        const dateInput = document.getElementById('booking-date');
        dateInput.min = today;
        if (!dateInput.value || dateInput.value < today) {
            dateInput.value = today;
        }

        renderQuickBookingDates();

        select.onchange = () => {
            updateBookingPricePreview();
            loadBookingAvailability();
        };
        updateBookingPricePreview();
    }

    function renderQuickBookingDates() {
        const container = document.getElementById('booking-quick-dates');
        if (!container) return;

        const currentDate = document.getElementById('booking-date').value;
        const quickOptions = [
            { label: 'Hari Ini', date: getJakartaDateString(0) },
            { label: 'Besok', date: getJakartaDateString(1) },
            { label: 'Lusa', date: getJakartaDateString(2) }
        ];

        container.innerHTML = quickOptions.map(opt => {
            const active = currentDate === opt.date;
            return `
                <button type="button" onclick="setQuickBookingDate('${opt.date}')" class="px-2.5 py-1 rounded-lg text-[11px] font-semibold border transition-all ${
                    active
                        ? 'bg-nordic-terracotta text-white border-nordic-terracotta'
                        : 'bg-nordic-soft hover:bg-nordic-stroke text-nordic-onyx border-nordic-stroke'
                }">
                    ${opt.label}
                </button>
            `;
        }).join('');
    }

    function setQuickBookingDate(dateStr) {
        document.getElementById('booking-date').value = dateStr;
        renderQuickBookingDates();
        loadBookingAvailability();
    }

    function updateBookingPricePreview() {
        const select = document.getElementById('booking-service-select');
        const svcId = parseInt(select.value);
        const svc = state.services.find(s => s.id === svcId);
        if (svc) {
            document.getElementById('booking-price-preview').textContent = formatRupiah(svc.price);
        }
        updateBookingSummary();
    }

    function updateBookingSummary() {
        const summaryEl = document.getElementById('booking-selected-summary');
        const submitBtn = document.getElementById('booking-submit-btn');
        if (!summaryEl || !submitBtn) return;

        const dateVal = document.getElementById('booking-date').value;
        const slotVal = document.getElementById('booking-time-slot').value;
        const dayName = state.bookingAvailability?.day_name || '';

        if (!slotVal) {
            summaryEl.textContent = 'Belum ada jam tersedia / dipilih';
            summaryEl.className = 'text-xs font-bold text-rose-600 mt-0.5';
            submitBtn.disabled = true;
            return;
        }

        const formattedDate = dateVal ? new Date(`${dateVal}T00:00:00`).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : '';
        summaryEl.textContent = `${dayName ? dayName + ', ' : ''}${formattedDate} · ${slotVal}`;
        summaryEl.className = 'text-xs font-bold text-nordic-onyx mt-0.5';
        submitBtn.disabled = false;
    }

    async function loadBookingAvailability() {
        const dateVal = document.getElementById('booking-date').value || getJakartaDateString(0);
        const serviceId = document.getElementById('booking-service-select').value;
        const slotsGrid = document.getElementById('booking-slots-grid');
        const agendaEl = document.getElementById('booking-day-agenda');
        const hoursInfoEl = document.getElementById('booking-hours-info');

        renderQuickBookingDates();
        slotsGrid.innerHTML = '<div class="col-span-full py-6 text-center text-xs text-nordic-ash"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Mengecek ketersediaan pit mekanik...</div>';

        try {
            const params = new URLSearchParams({ date: dateVal });
            if (serviceId) params.set('service_id', serviceId);

            const res = await fetch(`/api/services/availability?${params.toString()}`, {
                headers: getAuthHeaders()
            });
            const json = await res.json();

            if (!res.ok || !json.data) {
                slotsGrid.innerHTML = '<div class="col-span-full py-4 text-center text-xs text-rose-600">Gagal memuat ketersediaan jam.</div>';
                return;
            }

            const data = json.data;
            state.bookingAvailability = data;

            const hrs = data.operating_hours;
            hoursInfoEl.innerHTML = `
                <i class="fa-regular fa-clock text-nordic-terracotta"></i>
                <span>${data.day_name}: Buka <strong>${hrs.open} - ${hrs.close} WIB</strong> (Istirahat ${hrs.break_start} - ${hrs.break_end}) · ${data.summary.available_slots} jam masih tersedia</span>
            `;

            renderBookingSlots(data);
            renderBookingDayAgenda(data, agendaEl);
        } catch (e) {
            slotsGrid.innerHTML = '<div class="col-span-full py-4 text-center text-xs text-rose-600">Kesalahan koneksi saat memuat jadwal.</div>';
        }
    }

    function renderBookingSlots(data) {
        const slotsGrid = document.getElementById('booking-slots-grid');
        const hiddenInput = document.getElementById('booking-time-slot');

        const availableSlots = data.slots.filter(s => s.is_available);
        const stillValid = availableSlots.find(s => s.time_slot === state.selectedTimeSlot);
        state.selectedTimeSlot = stillValid ? stillValid.time_slot : (availableSlots[0]?.time_slot || '');
        hiddenInput.value = state.selectedTimeSlot;

        if (!data.slots.length) {
            slotsGrid.innerHTML = '<div class="col-span-full py-4 text-center text-xs text-nordic-ash">Tidak ada slot tersedia untuk tanggal ini.</div>';
            updateBookingSummary();
            return;
        }

        slotsGrid.innerHTML = data.slots.map(slot => {
            const isSelected = slot.is_available && slot.time_slot === state.selectedTimeSlot;
            let cardClass = '';
            let badgeHtml = '';

            if (!slot.is_available) {
                if (slot.status === 'full') {
                    cardClass = 'bg-rose-50 border-rose-200 text-nordic-ash cursor-not-allowed opacity-80';
                    badgeHtml = `<span class="text-[10px] font-bold text-rose-600">Penuh (${slot.booked_count}/${slot.max_capacity} Pit)</span>`;
                } else {
                    cardClass = 'bg-nordic-soft border-nordic-stroke text-nordic-ash cursor-not-allowed opacity-65';
                    badgeHtml = `<span class="text-[10px] text-nordic-ash">${slot.status === 'past' ? 'Sudah Lewat' : 'Melebihi Tutup'}</span>`;
                }
            } else if (isSelected) {
                cardClass = 'bg-nordic-tint border-nordic-terracotta text-nordic-onyx ring-1 ring-nordic-terracotta cursor-pointer';
                badgeHtml = slot.status === 'limited'
                    ? `<span class="text-[10px] font-bold text-amber-700">${slot.booked_count} Terbooking · Sisa ${slot.remaining_capacity}</span>`
                    : `<span class="text-[10px] font-bold text-nordic-terracotta">Dipilih · ${slot.remaining_capacity}/${slot.max_capacity} Pit</span>`;
            } else if (slot.status === 'limited') {
                cardClass = 'bg-amber-50 hover:bg-amber-100/70 border-amber-200 text-nordic-onyx cursor-pointer';
                badgeHtml = `<span class="text-[10px] font-bold text-amber-700">${slot.booked_count} Terbooking · Sisa ${slot.remaining_capacity}</span>`;
            } else {
                cardClass = 'bg-white hover:bg-nordic-soft border-nordic-stroke hover:border-nordic-terracotta text-nordic-onyx cursor-pointer';
                badgeHtml = `<span class="text-[10px] font-semibold text-emerald-600">Tersedia (${slot.remaining_capacity}/${slot.max_capacity} Pit)</span>`;
            }

            const myBadge = slot.is_booked_by_me
                ? `<span class="ml-1 px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 text-[9px] font-bold">Jadwal Anda</span>`
                : '';

            return `
                <button type="button"
                    ${slot.is_available ? `onclick="selectBookingSlot('${slot.time_slot}')"` : 'disabled'}
                    title="${slot.reason || 'Klik untuk memilih jam ini'}"
                    class="p-2.5 rounded-xl border text-left transition-all flex flex-col justify-between gap-1 ${cardClass}">
                    <div class="flex items-center justify-between gap-1">
                        <span class="font-mono font-bold text-xs">${slot.time_slot}</span>
                        <span class="text-[10px] text-nordic-ash">${slot.period}</span>
                    </div>
                    <div class="flex items-center justify-between gap-1 flex-wrap">
                        ${badgeHtml}
                        ${myBadge}
                    </div>
                </button>
            `;
        }).join('');

        updateBookingSummary();
    }

    function renderBookingDayAgenda(data, agendaEl) {
        if (!data.active_bookings || data.active_bookings.length === 0) {
            agendaEl.innerHTML = `
                <div class="flex items-center gap-2 text-emerald-700">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Belum ada booking aktif pada ${data.day_name}, ${formatDate(data.date)} — semua pit mekanik masih kosong.</span>
                </div>
            `;
            return;
        }

        const itemsHtml = data.active_bookings.map(b => `
            <div class="flex items-center justify-between gap-2 py-1 border-b border-nordic-stroke last:border-b-0">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="px-1.5 py-0.5 rounded bg-white font-mono text-[10px] text-nordic-terracotta border border-nordic-stroke">Pit ${b.bay_number}</span>
                    <span class="font-mono font-bold text-nordic-onyx">${b.time_slot}</span>
                    <span class="text-nordic-ash truncate">${b.service_name}</span>
                    ${b.is_mine ? '<span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 text-[9px] font-bold">Milik Anda</span>' : ''}
                </div>
                <span class="text-[10px] text-nordic-ash flex-shrink-0">${b.status}</span>
            </div>
        `).join('');

        agendaEl.innerHTML = `
            <div class="font-semibold text-nordic-onyx mb-1.5 flex items-center gap-1.5">
                <i class="fa-solid fa-list-check text-nordic-terracotta"></i>
                <span>Jadwal Sudah Terbooking pada ${data.day_name}, ${formatDate(data.date)} (${data.active_bookings.length} antrean):</span>
            </div>
            <div>${itemsHtml}</div>
        `;
    }

    function selectBookingSlot(timeSlot) {
        state.selectedTimeSlot = timeSlot;
        document.getElementById('booking-time-slot').value = timeSlot;
        if (state.bookingAvailability) {
            renderBookingSlots(state.bookingAvailability);
        }
    }

    function applyLastVehicle() {
        const lastVehicle = localStorage.getItem('bengkelku_last_vehicle');
        if (lastVehicle) {
            document.getElementById('booking-vehicle').value = lastVehicle;
        }
    }

    function openBookingWizard(serviceId = null) {
        if (serviceId) {
            document.getElementById('booking-service-select').value = serviceId;
            updateBookingPricePreview();
        }

        const lastVehicle = localStorage.getItem('bengkelku_last_vehicle');
        const lastBtn = document.getElementById('booking-use-last-vehicle');
        const vehicleInput = document.getElementById('booking-vehicle');
        if (lastVehicle && lastBtn) {
            lastBtn.classList.remove('hidden');
            if (!vehicleInput.value) {
                vehicleInput.value = lastVehicle;
            }
        } else if (lastBtn) {
            lastBtn.classList.add('hidden');
        }

        document.getElementById('booking-modal').classList.remove('hidden');
        loadBookingAvailability();
    }

    function closeBookingWizard() {
        document.getElementById('booking-modal').classList.add('hidden');
    }

    async function submitServiceBooking(e) {
        e.preventDefault();
        const timeSlot = document.getElementById('booking-time-slot').value;
        if (!timeSlot) {
            showToast('Silakan pilih jam servis yang tersedia terlebih dahulu.', 'error');
            return;
        }

        const submitBtn = document.getElementById('booking-submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Mengajukan Jadwal...';

        const serviceId = parseInt(document.getElementById('booking-service-select').value);
        const bookingDate = document.getElementById('booking-date').value;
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
                localStorage.setItem('bengkelku_last_vehicle', vehicle);
                document.getElementById('booking-notes').value = '';
                closeBookingWizard();
                showToast(`Booking #${json.data.booking_number} (${bookingDate} · ${timeSlot}) berhasil diajukan!`, 'success');
                fetchServices();
                if (state.token) {
                    fetchNotifications();
                }
            } else {
                const errMsg = json.errors?.time_slot?.[0] || json.errors?.booking_date?.[0] || json.message || 'Gagal mengajukan booking servis.';
                showToast(errMsg, 'error');
                loadBookingAvailability();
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
        content.innerHTML = '<div class="p-12 text-center text-nordic-ash"><i class="fa-solid fa-spinner fa-spin text-2xl mb-2"></i><p>Memuat rincian produk...</p></div>';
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
                        <div class="flex justify-between py-1.5 border-b border-nordic-stroke text-xs">
                            <span class="text-nordic-ash font-medium">${k}</span>
                            <span class="text-nordic-onyx font-semibold">${v}</span>
                        </div>
                    `).join('');
                }

                let vehiclesHtml = '';
                if (p.compatible_vehicles && p.compatible_vehicles.length > 0) {
                    vehiclesHtml = p.compatible_vehicles.map(v => `
                        <span class="px-2.5 py-1 rounded-lg text-xs bg-white text-nordic-onyx border border-nordic-stroke">${v}</span>
                    `).join('');
                }

                let reviewsHtml = reviews.length === 0 ? '<p class="text-xs text-nordic-ash py-3">Belum ada ulasan untuk produk ini.</p>' : reviews.map(r => `
                    <div class="py-3 border-b border-nordic-stroke">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-bold text-nordic-onyx">${r.user_name}</span>
                            <div class="flex text-amber-400 text-xs">
                                ${Array(5).fill(0).map((_, i) => `<i class="${i < r.rating ? 'fa-solid' : 'fa-regular'} fa-star"></i>`).join('')}
                            </div>
                        </div>
                        <p class="text-xs text-nordic-ash leading-relaxed">${r.comment}</p>
                    </div>
                `).join('');

                content.innerHTML = `
                    <button onclick="closeProductDetail()" class="absolute right-5 top-5 w-8 h-8 rounded-lg bg-nordic-soft text-nordic-ash hover:text-nordic-onyx flex items-center justify-center z-10">
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 sm:p-8 bg-white">
                        <!-- Product Gallery -->
                        <div>
                            <div class="relative w-full aspect-square rounded-2xl overflow-hidden bg-nordic-soft p-4 mb-3 flex items-center justify-center">
                                <img id="detail-main-img" src="${resolveFastImageUrl(p.image_url, { type: 'product', category: p.category, width: 800 })}" alt="${p.name}" decoding="async" onerror="handleImageError(this, 'product', '${(p.category || '').replace(/'/g, "\\'")}')" class="w-full h-full object-contain studio-shadow">
                            </div>
                            <div class="flex gap-2 overflow-x-auto pb-1">
                                ${(p.images || [p.image_url]).map(img => {
                                    const thumbSrc = resolveFastImageUrl(img, { type: 'product', category: p.category, width: 200 });
                                    const mainSrc = resolveFastImageUrl(img, { type: 'product', category: p.category, width: 800 });
                                    const safeCat = (p.category || '').replace(/'/g, "\\'");
                                    return `
                                    <img src="${thumbSrc}" loading="lazy" decoding="async" onerror="handleImageError(this, 'product', '${safeCat}')" onclick="document.getElementById('detail-main-img').src='${mainSrc}'" class="w-14 h-14 rounded-xl object-contain bg-nordic-soft p-1 border border-nordic-stroke cursor-pointer hover:border-nordic-terracotta transition-all flex-shrink-0">
                                `;
                                }).join('')}
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-nordic-tint text-nordic-terracotta">${p.category}</span>
                                    <span class="text-xs text-nordic-ash font-mono">SKU: ${p.sku || '-'}</span>
                                </div>

                                <h2 class="font-heading font-bold text-xl text-nordic-onyx mb-2">${p.name}</h2>
                                
                                <div class="flex items-center gap-2 mb-4 text-xs">
                                    <div class="flex items-center text-amber-400 gap-1 font-bold">
                                        <i class="fa-solid fa-star text-xs"></i>
                                        <span class="text-nordic-onyx">${p.rating}</span>
                                    </div>
                                    <span class="text-nordic-ash">·</span>
                                    <span class="text-nordic-ash">${p.review_count} Ulasan</span>
                                    <span class="text-nordic-ash">·</span>
                                    <span class="${p.is_in_stock ? 'text-emerald-600' : 'text-rose-600'} font-semibold">
                                        ${p.is_in_stock ? `Stok: ${p.stock}` : 'Stok Habis'}
                                    </span>
                                </div>

                                <div class="p-3.5 rounded-2xl bg-nordic-soft mb-4">
                                    <div class="font-heading font-extrabold text-2xl text-nordic-onyx">
                                        ${formatRupiah(p.price)}
                                    </div>
                                    ${p.has_discount ? `
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-xs text-nordic-ash line-through">${formatRupiah(p.original_price)}</span>
                                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-nordic-terracotta text-white font-bold">Hemat ${p.discount_percent}%</span>
                                        </div>
                                    ` : ''}
                                </div>

                                <p class="text-xs text-nordic-ash leading-relaxed mb-4">${p.description || ''}</p>
                            </div>

                            <div class="space-y-3 pt-4 border-t border-nordic-stroke">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center rounded-xl bg-nordic-soft border border-nordic-stroke">
                                        <button onclick="changeDetailQty(-1)" class="w-8 h-8 text-sm text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">-</button>
                                        <span id="detail-qty" class="w-8 text-center text-xs font-bold text-nordic-onyx">1</span>
                                        <button onclick="changeDetailQty(1)" class="w-8 h-8 text-sm text-nordic-ash hover:text-nordic-onyx flex items-center justify-center">+</button>
                                    </div>
                                    <button onclick="addCurrentDetailToCart(${p.id})" ${!p.is_in_stock ? 'disabled' : ''} class="flex-1 py-3 rounded-xl font-heading font-bold text-xs bg-nordic-terracotta hover:bg-brand-600 text-white transition-all flex items-center justify-center gap-2 disabled:opacity-50">
                                        <i class="fa-solid fa-cart-plus"></i>
                                        <span>Tambah ke Keranjang</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs: Specs & Compatibility & Reviews -->
                    <div class="border-t border-nordic-stroke p-6 sm:p-8 bg-nordic-soft">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Specifications -->
                            <div>
                                <h4 class="font-heading font-bold text-sm text-nordic-onyx mb-2.5">Spesifikasi Teknis</h4>
                                <div class="space-y-1">
                                    ${specsHtml || '<p class="text-xs text-nordic-ash">Tidak ada spesifikasi tambahan.</p>'}
                                </div>

                                ${vehiclesHtml ? `
                                    <h4 class="font-heading font-bold text-sm text-nordic-onyx mt-4 mb-2">Kompatibilitas Kendaraan</h4>
                                    <div class="flex flex-wrap gap-1.5">${vehiclesHtml}</div>
                                ` : ''}
                            </div>

                            <!-- Customer Reviews -->
                            <div>
                                <div class="flex items-center justify-between mb-2.5">
                                    <h4 class="font-heading font-bold text-sm text-nordic-onyx">Ulasan Pembeli (${reviews.length})</h4>
                                    <button onclick="toggleWriteReviewForm()" class="text-xs text-nordic-terracotta hover:underline font-semibold">Tulis Ulasan</button>
                                </div>

                                <!-- Write Review Form (Hidden) -->
                                <div id="write-review-box" class="hidden p-3.5 rounded-xl bg-white border border-nordic-stroke mb-3 space-y-2.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-nordic-onyx">Rating:</span>
                                        <select id="new-review-rating" class="bg-nordic-soft text-xs text-nordic-onyx rounded px-2 py-1 border border-nordic-stroke">
                                            <option value="5">★★★★★ (5 Bintang)</option>
                                            <option value="4">★★★★☆ (4 Bintang)</option>
                                            <option value="3">★★★☆☆ (3 Bintang)</option>
                                            <option value="2">★★☆☆☆ (2 Bintang)</option>
                                            <option value="1">★☆☆☆☆ (1 Bintang)</option>
                                        </select>
                                    </div>
                                    <textarea id="new-review-comment" rows="2" placeholder="Bagikan pengalaman Anda menggunakan produk ini..." class="w-full bg-white border border-nordic-stroke rounded-lg p-2 text-xs text-nordic-onyx focus:outline-none"></textarea>
                                    <button onclick="submitProductReview(${p.id})" class="px-4 py-1.5 rounded-lg text-xs font-bold bg-nordic-terracotta text-white">Kirim Ulasan</button>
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
            content.innerHTML = '<div class="p-8 text-center text-rose-600">Gagal memuat rincian produk.</div>';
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
                renderDailyDeals();
                applyCurrentProductView();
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
        container.innerHTML = '<div class="py-8 text-center text-nordic-ash"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memuat wishlist...</div>';
        modal.classList.remove('hidden');

        try {
            const res = await fetch('/api/wishlist', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                if (json.data.length === 0) {
                    container.innerHTML = '<div class="py-12 text-center text-nordic-ash"><i class="fa-regular fa-heart text-3xl mb-2 text-nordic-stroke"></i><p>Wishlist masih kosong.</p></div>';
                } else {
                    container.innerHTML = json.data.map(p => {
                        const wishImg = resolveFastImageUrl(p.image_url, { type: 'product', category: p.category, width: 200 });
                        const safeCat = (p.category || '').replace(/'/g, "\\'");
                        return `
                        <div class="pt-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="${wishImg}" alt="${p.name}" loading="lazy" decoding="async" onerror="handleImageError(this, 'product', '${safeCat}')" class="w-14 h-14 rounded-xl object-contain bg-nordic-soft p-1 flex-shrink-0">
                                <div class="min-w-0">
                                    <h4 class="font-bold text-xs text-nordic-onyx truncate">${p.name}</h4>
                                    <div class="text-xs font-semibold text-nordic-terracotta mt-0.5">${formatRupiah(p.price)}</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button onclick="addToCart(${p.id}); closeWishlistModal();" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-nordic-terracotta hover:bg-brand-600 text-white">
                                    + Keranjang
                                </button>
                                <button onclick="toggleWishlist(${p.id}); openWishlistModal();" class="text-xs text-rose-500 hover:text-rose-700 p-1.5" title="Hapus">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    }).join('');
                }
            }
        } catch (e) {
            container.innerHTML = '<div class="py-8 text-center text-rose-600">Gagal memuat wishlist.</div>';
        }
    }

    function closeWishlistModal() {
        document.getElementById('wishlist-modal').classList.add('hidden');
    }

    /* ========================================================================= */
    /* NOTIFICATIONS                                                             */
    /* ========================================================================= */
    function toggleNotifications() {
        closeUserMenu();
        closeQuickNavMenu();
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
            list.innerHTML = '<div class="py-6 text-center text-xs text-nordic-ash">Tidak ada notifikasi saat ini.</div>';
            return;
        }

        state.notifications.forEach(n => {
            const item = document.createElement('div');
            item.className = `p-3 rounded-xl transition-colors ${n.is_read ? 'opacity-70' : 'bg-nordic-soft'}`;
            item.innerHTML = `
                <div class="flex items-start gap-2.5">
                    <div class="w-2 h-2 rounded-full ${n.is_read ? 'bg-transparent' : 'bg-nordic-terracotta'} mt-1.5 flex-shrink-0"></div>
                    <div class="flex-1">
                        <div class="font-bold text-xs text-nordic-onyx">${n.title}</div>
                        <p class="text-[11px] text-nordic-ash mt-0.5 leading-relaxed">${n.message}</p>
                        <div class="text-[10px] text-nordic-ash mt-1">${formatDate(n.created_at)}</div>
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
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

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

            const navAvatar = resolveFastImageUrl(state.user.avatar_url, { type: 'avatar', width: 200 });
            const safeName = escapeHtml(state.user.name || 'Pengguna');
            const safeEmail = escapeHtml(state.user.email || '');
            const roleBadge = state.user.is_admin
                ? '<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-nordic-tint text-nordic-terracotta">Admin</span>'
                : `<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-nordic-soft text-nordic-onyx">${escapeHtml(state.user.member_level || 'Bronze')}</span>`;

            container.innerHTML = `
                <div class="relative">
                    <button type="button" id="user-menu-toggle" onclick="toggleUserMenu(event)" aria-expanded="false" aria-haspopup="true" class="flex items-center gap-2 p-1 pr-2.5 rounded-full bg-nordic-soft hover:bg-nordic-stroke transition-all">
                        <img src="${navAvatar}" alt="${safeName}" decoding="async" onerror="handleImageError(this, 'avatar')" class="w-7 h-7 rounded-full object-cover border border-nordic-stroke bg-white">
                        <span class="text-xs font-bold text-nordic-onyx max-w-[90px] truncate hidden sm:inline">${safeName}</span>
                        <i id="user-menu-chevron" class="fa-solid fa-chevron-down text-[10px] text-nordic-ash transition-transform duration-200"></i>
                    </button>

                    <!-- User Account Dropdown -->
                    <div id="user-menu-dropdown" class="hidden absolute right-0 mt-3 w-64 rounded-2xl bg-white border border-nordic-stroke shadow-xl p-2 z-50">
                        <div class="px-3 py-2.5 border-b border-nordic-stroke mb-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-heading font-bold text-sm text-nordic-onyx truncate">${safeName}</span>
                                ${roleBadge}
                            </div>
                            <div class="text-[11px] text-nordic-ash truncate mt-0.5">${safeEmail}</div>
                        </div>

                        <button type="button" onclick="closeUserMenu(); openUserPortal('orders');" class="w-full px-3 py-2 rounded-xl text-left text-xs font-semibold text-nordic-onyx hover:bg-nordic-soft transition-colors flex items-center gap-2.5">
                            <i class="fa-regular fa-user w-4 text-center text-nordic-terracotta"></i>
                            <span>Akun Saya &amp; Riwayat</span>
                        </button>
                        <button type="button" onclick="closeUserMenu(); openUserPortal('profile');" class="w-full px-3 py-2 rounded-xl text-left text-xs font-semibold text-nordic-onyx hover:bg-nordic-soft transition-colors flex items-center gap-2.5">
                            <i class="fa-solid fa-user-pen w-4 text-center text-nordic-ash"></i>
                            <span>Edit Profil</span>
                        </button>
                        ${state.user.is_admin ? `
                            <button type="button" onclick="closeUserMenu(); openAdminPanel();" class="w-full px-3 py-2 rounded-xl text-left text-xs font-semibold text-nordic-terracotta hover:bg-nordic-tint transition-colors flex items-center gap-2.5">
                                <i class="fa-solid fa-gauge-high w-4 text-center"></i>
                                <span>Panel Admin</span>
                            </button>
                        ` : ''}

                        <div class="my-1.5 border-t border-nordic-stroke"></div>

                        <button type="button" id="nav-logout-btn" onclick="handleLogout()" class="w-full px-3 py-2 rounded-xl text-left text-xs font-bold text-rose-600 hover:bg-rose-50 transition-colors flex items-center gap-2.5">
                            <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                            <span>Keluar (Logout)</span>
                        </button>
                    </div>
                </div>
            `;
        } else {
            adminBtn.classList.add('hidden');
            container.innerHTML = `
                <button onclick="openAuthModal('login')" class="px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-lg text-[11px] sm:text-xs font-bold bg-nordic-terracotta hover:bg-brand-600 text-white transition-all flex items-center gap-1 sm:gap-1.5 whitespace-nowrap">
                    <i class="fa-regular fa-user"></i>
                    <span>Masuk</span>
                </button>
            `;
        }
    }

    function toggleQuickNavMenu(event) {
        if (event) event.stopPropagation();
        closeUserMenu();
        const notifDropdown = document.getElementById('notif-dropdown');
        if (notifDropdown) notifDropdown.classList.add('hidden');
        const dd = document.getElementById('quick-nav-dropdown');
        if (dd) dd.classList.toggle('hidden');
    }

    function closeQuickNavMenu() {
        const dd = document.getElementById('quick-nav-dropdown');
        if (dd) dd.classList.add('hidden');
    }

    function toggleUserMenu(event) {
        if (event) event.stopPropagation();
        closeQuickNavMenu();
        const dropdown = document.getElementById('user-menu-dropdown');
        const toggleBtn = document.getElementById('user-menu-toggle');
        const chevron = document.getElementById('user-menu-chevron');
        const notifDropdown = document.getElementById('notif-dropdown');

        if (notifDropdown) notifDropdown.classList.add('hidden');
        if (!dropdown) return;

        const isHidden = dropdown.classList.toggle('hidden');
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', String(!isHidden));
        if (chevron) chevron.classList.toggle('rotate-180', !isHidden);
    }

    function closeUserMenu() {
        const dropdown = document.getElementById('user-menu-dropdown');
        const toggleBtn = document.getElementById('user-menu-toggle');
        const chevron = document.getElementById('user-menu-chevron');

        if (dropdown) dropdown.classList.add('hidden');
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.classList.remove('rotate-180');
    }

    document.addEventListener('click', (event) => {
        const quickNavContainer = document.getElementById('quick-nav-container');
        if (quickNavContainer && !quickNavContainer.contains(event.target)) {
            closeQuickNavMenu();
        }

        const userContainer = document.getElementById('user-nav-container');
        if (userContainer && !userContainer.contains(event.target)) {
            closeUserMenu();
        }

        const notifContainer = document.getElementById('notif-nav-container');
        const notifDropdown = document.getElementById('notif-dropdown');
        if (notifContainer && notifDropdown && !notifContainer.contains(event.target)) {
            notifDropdown.classList.add('hidden');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeQuickNavMenu();
            closeUserMenu();
            const notifDropdown = document.getElementById('notif-dropdown');
            if (notifDropdown) notifDropdown.classList.add('hidden');
        }
    });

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
            tabLogin.className = 'flex-1 pb-2.5 font-heading font-bold text-sm text-nordic-onyx border-b-2 border-nordic-terracotta transition-colors';
            tabReg.className = 'flex-1 pb-2.5 font-heading font-bold text-sm text-nordic-ash border-b-2 border-transparent hover:text-nordic-onyx transition-colors';
        } else {
            loginForm.classList.add('hidden');
            regForm.classList.remove('hidden');
            tabReg.className = 'flex-1 pb-2.5 font-heading font-bold text-sm text-nordic-onyx border-b-2 border-nordic-terracotta transition-colors';
            tabLogin.className = 'flex-1 pb-2.5 font-heading font-bold text-sm text-nordic-ash border-b-2 border-transparent hover:text-nordic-onyx transition-colors';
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

    function clearAuthSession() {
        state.user = null;
        state.token = null;
        state.wishlistIds = new Set();
        state.notifications = [];
        lastKnownOrderCount = null;
        lastKnownBookingCount = null;

        localStorage.removeItem('bengkelku_user');
        localStorage.removeItem('bengkelku_token');
        localStorage.removeItem('bengkelku_wishlist');

        closeQuickNavMenu();
        closeUserMenu();
        closeUserPortal();
        closeAdminPanel();
        closeWishlistModal();
        renderUserNav();
        updateWishlistBadge();
        renderNotifications();
        renderDailyDeals();
        applyCurrentProductView();
    }

    let isLoggingOut = false;
    async function handleLogout() {
        if (isLoggingOut) return;
        isLoggingOut = true;

        try {
            if (state.token) {
                try {
                    await fetch('/api/auth/logout', { method: 'POST', headers: getAuthHeaders() });
                } catch (e) {}
            }
            clearAuthSession();
            showToast('Berhasil keluar (logout).', 'info');
        } finally {
            isLoggingOut = false;
        }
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
        const portalAvatar = document.getElementById('portal-user-avatar');
        portalAvatar.onerror = () => handleImageError(portalAvatar, 'avatar');
        portalAvatar.src = resolveFastImageUrl(state.user.avatar_url, { type: 'avatar', width: 200 });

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
                btn.className = 'px-4 py-2 rounded-xl text-xs font-bold bg-nordic-terracotta text-white transition-all flex items-center gap-2 flex-shrink-0';
                content.classList.remove('hidden');
            } else {
                btn.className = 'px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0';
                content.classList.add('hidden');
            }
        });

        if (tab === 'orders') fetchUserOrders();
        if (tab === 'bookings') fetchUserBookings();
        if (tab === 'addresses') fetchUserAddresses();
    }

    async function fetchUserOrders() {
        const list = document.getElementById('portal-orders-list');
        list.innerHTML = '<div class="py-8 text-center text-nordic-ash"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memuat pesanan...</div>';

        try {
            const res = await fetch('/api/orders', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                if (json.data.length === 0) {
                    list.innerHTML = '<div class="py-12 text-center text-nordic-ash"><i class="fa-solid fa-receipt text-3xl mb-2 text-nordic-stroke"></i><p>Belum ada riwayat pesanan.</p></div>';
                    return;
                }

                list.innerHTML = json.data.map(o => {
                    const statusColors = {
                        'Menunggu Konfirmasi': 'bg-amber-50 text-amber-700 border-amber-200',
                        'Dikonfirmasi': 'bg-blue-50 text-blue-700 border-blue-200',
                        'Diproses': 'bg-nordic-tint text-nordic-terracotta border-rose-200',
                        'Siap Diambil': 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'Selesai': 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'Dibatalkan': 'bg-rose-50 text-rose-700 border-rose-200'
                    };
                    const badge = statusColors[o.status] || 'bg-nordic-soft text-nordic-ash border-nordic-stroke';

                    const itemsList = (o.items || []).map(i => `
                        <div class="flex justify-between text-xs py-1">
                            <span class="text-nordic-ash">${i.quantity}x ${i.product_name}</span>
                            <span class="text-nordic-onyx font-semibold">${formatRupiah(i.subtotal)}</span>
                        </div>
                    `).join('');

                    return `
                        <div class="p-4 rounded-2xl bg-nordic-soft border border-nordic-stroke">
                            <div class="flex items-center justify-between pb-2 mb-2 border-b border-nordic-stroke">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-xs text-nordic-terracotta">#${o.order_number}</span>
                                    <span class="text-[10px] text-nordic-ash">${formatDate(o.created_at)}</span>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border ${badge}">${o.status}</span>
                            </div>
                            <div class="divide-y divide-nordic-stroke mb-3">${itemsList}</div>
                            <div class="flex items-center justify-between pt-2 border-t border-nordic-stroke text-xs">
                                <span class="text-nordic-ash">Total Tagihan: <span class="text-nordic-onyx font-bold">${formatRupiah(o.total)}</span></span>
                                ${['Menunggu Konfirmasi', 'Dikonfirmasi'].includes(o.status) ? `
                                    <button onclick="cancelOrder(${o.id})" class="text-xs text-rose-600 hover:text-rose-700 font-semibold">Batalkan Pesanan</button>
                                ` : ''}
                            </div>
                        </div>
                    `;
                }).join('');
            }
        } catch (e) {
            list.innerHTML = '<div class="py-8 text-center text-rose-600">Gagal memuat pesanan.</div>';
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
        list.innerHTML = '<div class="py-8 text-center text-nordic-ash"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memuat booking...</div>';

        try {
            const res = await fetch('/api/bookings', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                if (json.data.length === 0) {
                    list.innerHTML = '<div class="py-12 text-center text-nordic-ash"><i class="fa-solid fa-calendar-check text-3xl mb-2 text-nordic-stroke"></i><p>Belum ada jadwal booking servis.</p></div>';
                    return;
                }

                const statusColors = {
                    'Menunggu Konfirmasi': 'bg-amber-50 text-amber-700 border-amber-200',
                    'Dikonfirmasi': 'bg-blue-50 text-blue-700 border-blue-200',
                    'Sedang Dikerjakan': 'bg-purple-50 text-purple-700 border-purple-200',
                    'Selesai': 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'Dibatalkan': 'bg-rose-50 text-rose-700 border-rose-200'
                };

                list.innerHTML = json.data.map(b => {
                    const badge = statusColors[b.status] || 'bg-nordic-soft text-nordic-ash border-nordic-stroke';
                    const canCancel = ['Menunggu Konfirmasi', 'Dikonfirmasi'].includes(b.status);

                    return `
                        <div class="p-4 rounded-2xl bg-nordic-soft border border-nordic-stroke">
                            <div class="flex items-center justify-between pb-2 mb-2 border-b border-nordic-stroke">
                                <span class="font-mono font-bold text-xs text-nordic-terracotta">#${b.booking_number}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border ${badge}">${b.status}</span>
                            </div>
                            <div class="flex items-start justify-between gap-2">
                                <h4 class="font-bold text-sm text-nordic-onyx">${b.service ? b.service.name : 'Layanan Servis'}</h4>
                                <span class="text-xs font-bold text-emerald-700">${formatRupiah(b.total_price || b.service?.price || 0)}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-xs text-nordic-ash my-2">
                                <div><i class="fa-regular fa-calendar text-nordic-terracotta mr-1.5"></i> ${formatDate(b.booking_date)}</div>
                                <div><i class="fa-regular fa-clock text-nordic-terracotta mr-1.5"></i> ${b.time_slot}</div>
                                <div class="col-span-2 text-nordic-onyx"><i class="fa-solid fa-car text-nordic-terracotta mr-1.5"></i> ${b.vehicle_info}</div>
                                ${b.notes ? `<div class="col-span-2 text-[11px] text-nordic-ash italic">"${b.notes}"</div>` : ''}
                            </div>
                            ${canCancel ? `
                                <div class="pt-2 border-t border-nordic-stroke flex justify-end">
                                    <button onclick="cancelUserBooking(${b.id})" class="text-xs text-rose-600 hover:text-rose-700 font-semibold">Batalkan Jadwal</button>
                                </div>
                            ` : ''}
                        </div>
                    `;
                }).join('');
            }
        } catch (e) {
            list.innerHTML = '<div class="py-8 text-center text-rose-600">Gagal memuat jadwal booking.</div>';
        }
    }

    async function cancelUserBooking(id) {
        if (!confirm('Batalkan jadwal booking servis ini? Slot pit akan dibuka kembali untuk pelanggan lain.')) return;
        try {
            const res = await fetch(`/api/bookings/${id}/cancel`, {
                method: 'PATCH',
                headers: getAuthHeaders()
            });
            const json = await res.json();
            if (res.ok) {
                showToast('Booking servis berhasil dibatalkan.', 'info');
                fetchUserBookings();
                fetchServices();
            } else {
                showToast(json.message || 'Gagal membatalkan booking.', 'error');
            }
        } catch (e) {
            showToast('Kesalahan koneksi.', 'error');
        }
    }

    async function fetchUserAddresses() {
        const list = document.getElementById('portal-addresses-list');
        list.innerHTML = '<div class="py-8 text-center text-nordic-ash"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memuat alamat...</div>';

        try {
            const res = await fetch('/api/addresses', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                state.user.addresses = json.data;
                localStorage.setItem('bengkelku_user', JSON.stringify(state.user));

                if (json.data.length === 0) {
                    list.innerHTML = '<div class="py-8 text-center text-nordic-ash text-xs">Belum ada alamat tersimpan. Klik "+ Tambah Alamat" di atas.</div>';
                    return;
                }

                list.innerHTML = json.data.map(a => `
                    <div class="p-3.5 rounded-xl bg-nordic-soft border ${a.is_default ? 'border-nordic-terracotta' : 'border-nordic-stroke'} flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs text-nordic-onyx">${a.label}</span>
                                ${a.is_default ? '<span class="text-[9px] px-1.5 py-0.5 rounded bg-nordic-terracotta text-white font-bold">Utama</span>' : ''}
                            </div>
                            <div class="text-xs text-nordic-onyx mt-1">${a.recipient_name} · ${a.phone}</div>
                            <div class="text-[11px] text-nordic-ash">${a.address}, ${a.city}, ${a.province} ${a.postal_code}</div>
                        </div>
                        <div class="flex items-center gap-2">
                            ${!a.is_default ? `<button onclick="setDefaultAddress(${a.id})" class="text-xs text-nordic-ash hover:text-nordic-onyx font-semibold">Jadikan Utama</button>` : ''}
                            <button onclick="deleteAddress(${a.id})" class="text-xs text-rose-500 hover:text-rose-700 ml-2"><i class="fa-regular fa-trash-can"></i></button>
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
    let currentAdminTab = 'overview';
    let adminPollingTimer = null;
    let lastKnownOrderCount = null;
    let lastKnownBookingCount = null;

    function openAdminPanel() {
        if (!state.user || !state.user.is_admin) {
            showToast('Akses dibatasi hanya untuk Administrator.', 'error');
            return;
        }
        document.getElementById('admin-panel-modal').classList.remove('hidden');
        switchAdminTab('overview');
        startAdminPolling();
    }

    function closeAdminPanel() {
        document.getElementById('admin-panel-modal').classList.add('hidden');
        stopAdminPolling();
    }

    function startAdminPolling() {
        stopAdminPolling();
        adminPollingTimer = setInterval(async () => {
            const modal = document.getElementById('admin-panel-modal');
            if (!modal || modal.classList.contains('hidden')) {
                stopAdminPolling();
                return;
            }
            if (currentAdminTab === 'overview') {
                await fetchAdminStats(true);
            } else if (currentAdminTab === 'orders') {
                await fetchAdminOrders(true);
            } else if (currentAdminTab === 'bookings') {
                await fetchAdminBookings(true);
            }
        }, 4000);
    }

    function stopAdminPolling() {
        if (adminPollingTimer) {
            clearInterval(adminPollingTimer);
            adminPollingTimer = null;
        }
    }

    async function refreshActiveAdminTab(isManual = false) {
        const icon = document.getElementById('admin-refresh-icon');
        if (icon) icon.classList.add('fa-spin');

        if (currentAdminTab === 'overview') await fetchAdminStats(false);
        else if (currentAdminTab === 'products') await fetchAdminProducts();
        else if (currentAdminTab === 'services') await fetchAdminServices();
        else if (currentAdminTab === 'orders') await fetchAdminOrders(false);
        else if (currentAdminTab === 'bookings') await fetchAdminBookings(false);
        else if (currentAdminTab === 'users') await fetchAdminUsers();

        setTimeout(() => {
            if (icon) icon.classList.remove('fa-spin');
            if (isManual) showToast('Data terbaru berhasil diperbarui.', 'success');
        }, 400);
    }

    function switchAdminTab(tab) {
        currentAdminTab = tab;
        ['overview', 'products', 'services', 'orders', 'bookings', 'users'].forEach(t => {
            const btn = document.getElementById(`admin-tab-${t}`);
            const content = document.getElementById(`admin-content-${t}`);
            if (t === tab) {
                btn.className = 'px-4 py-2 rounded-xl text-xs font-bold bg-nordic-terracotta text-white transition-all flex items-center gap-2 flex-shrink-0';
                content.classList.remove('hidden');
            } else {
                btn.className = 'px-4 py-2 rounded-xl text-xs font-bold bg-nordic-soft hover:bg-nordic-stroke text-nordic-ash hover:text-nordic-onyx transition-all flex items-center gap-2 flex-shrink-0';
                content.classList.add('hidden');
            }
        });

        if (tab === 'overview') fetchAdminStats(false);
        if (tab === 'products') fetchAdminProducts();
        if (tab === 'services') fetchAdminServices();
        if (tab === 'orders') fetchAdminOrders(false);
        if (tab === 'bookings') fetchAdminBookings(false);
        if (tab === 'users') fetchAdminUsers();
    }

    async function fetchAdminStats(isSilent = false) {
        try {
            const res = await fetch('/api/admin/stats', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                const d = json.data;

                // Live check incoming orders & bookings from mobile
                if (lastKnownOrderCount !== null && d.total_orders > lastKnownOrderCount) {
                    const diff = d.total_orders - lastKnownOrderCount;
                    showToast(`🔔 Ada ${diff} pesanan baru masuk dari aplikasi!`, 'success');
                }
                lastKnownOrderCount = d.total_orders;

                if (lastKnownBookingCount !== null && d.total_bookings > lastKnownBookingCount) {
                    const diff = d.total_bookings - lastKnownBookingCount;
                    showToast(`📅 Ada ${diff} booking servis baru masuk!`, 'info');
                }
                lastKnownBookingCount = d.total_bookings;

                document.getElementById('admin-stat-revenue').textContent = formatRupiah(d.total_revenue);
                document.getElementById('admin-stat-orders').textContent = d.total_orders;
                document.getElementById('admin-stat-bookings').textContent = d.total_bookings;
                document.getElementById('admin-stat-users').textContent = d.total_users;

                // Recent Orders list
                const roList = document.getElementById('admin-recent-orders-list');
                roList.innerHTML = (d.recent_orders || []).map(o => `
                    <div class="p-3 rounded-xl bg-white border border-nordic-stroke flex items-center justify-between text-xs hover:border-nordic-terracotta transition-colors">
                        <div>
                            <span class="font-mono font-bold text-nordic-terracotta">#${o.order_number}</span>
                            <span class="text-nordic-ash ml-2">${formatRupiah(o.total)}</span>
                        </div>
                        <span class="text-[10px] font-bold text-amber-700">${o.status}</span>
                    </div>
                `).join('') || '<div class="text-xs text-nordic-ash">Belum ada pesanan.</div>';

                // Recent Bookings list
                const rbList = document.getElementById('admin-recent-bookings-list');
                rbList.innerHTML = (d.recent_bookings || []).map(b => `
                    <div class="p-3 rounded-xl bg-white border border-nordic-stroke flex items-center justify-between text-xs hover:border-emerald-400 transition-colors">
                        <div>
                            <span class="font-mono font-bold text-emerald-700">#${b.booking_number}</span>
                            <span class="text-nordic-onyx ml-2">${b.service ? b.service.name : 'Servis'}</span>
                        </div>
                        <span class="text-[10px] font-bold text-blue-700">${b.status}</span>
                    </div>
                `).join('') || '<div class="text-xs text-nordic-ash">Belum ada booking.</div>';
            }
        } catch (e) {
            if (!isSilent) console.error('Failed to load admin stats', e);
        }
    }

    async function fetchAdminProducts() {
        const tbody = document.getElementById('admin-products-table-body');
        tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-nordic-ash">Memuat data produk...</td></tr>';

        try {
            const res = await fetch('/api/products?all=true');
            const json = await res.json();
            if (res.ok && json.data) {
                document.getElementById('admin-products-count').textContent = `Total: ${json.data.length} Produk`;
                tbody.innerHTML = json.data.map(p => {
                    const rowImg = resolveFastImageUrl(p.image_url, { type: 'product', category: p.category, width: 200 });
                    const safeCat = (p.category || '').replace(/'/g, "\\'");
                    return `
                    <tr class="hover:bg-nordic-soft/70 transition-colors">
                        <td class="p-3 flex items-center gap-3">
                            <img src="${rowImg}" alt="${p.name}" loading="lazy" decoding="async" onerror="handleImageError(this, 'product', '${safeCat}')" class="w-10 h-10 rounded-lg object-contain bg-nordic-soft p-0.5 border border-nordic-stroke">
                            <div>
                                <div class="font-bold text-nordic-onyx">${p.name}</div>
                                <div class="text-[10px] text-nordic-ash font-mono">${p.sku || '-'}</div>
                            </div>
                        </td>
                        <td class="p-3 text-nordic-ash">${p.category}</td>
                        <td class="p-3 font-semibold text-nordic-onyx">${formatRupiah(p.price)}</td>
                        <td class="p-3">
                            <input type="number" value="${p.stock}" onchange="updateProductStock(${p.id}, this.value)" class="w-16 bg-white border border-nordic-stroke rounded px-2 py-1 text-xs text-nordic-onyx">
                        </td>
                        <td class="p-3">
                            <button onclick="toggleAdminPopular(${p.id})" class="px-2 py-0.5 rounded text-[10px] font-bold ${p.is_popular ? 'bg-nordic-tint text-nordic-terracotta' : 'bg-nordic-soft text-nordic-ash'}">
                                ${p.is_popular ? 'Ya' : 'Tidak'}
                            </button>
                        </td>
                        <td class="p-3 text-right">
                            <button onclick="deleteProduct(${p.id})" class="text-xs text-rose-500 hover:text-rose-700 p-1" title="Hapus">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `;
                }).join('');
            }
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-rose-600">Gagal memuat produk.</td></tr>';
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

    async function uploadAdminImageFile(file, folder, urlInputId, previewId, statusId, type, category = '') {
        if (!file) return;

        const statusEl = document.getElementById(statusId);
        const previewEl = document.getElementById(previewId);
        const urlInput = document.getElementById(urlInputId);

        statusEl.textContent = 'Mengoptimasi WebP...';
        statusEl.className = 'text-[11px] text-amber-400';

        // Instant local preview before upload finishes
        const objectUrl = URL.createObjectURL(file);
        previewEl.src = objectUrl;

        try {
            const formData = new FormData();
            formData.append('image', file);
            formData.append('folder', folder);

            const headers = { 'Accept': 'application/json' };
            if (state.token) {
                headers['Authorization'] = `Bearer ${state.token}`;
            }

            const res = await fetch('/api/admin/upload-image', {
                method: 'POST',
                headers,
                body: formData
            });
            const json = await res.json();

            if (res.ok && json.data?.url) {
                urlInput.value = json.data.url;
                previewEl.src = json.data.url;
                const sizeKb = Math.max(1, Math.round((json.data.size_bytes || 0) / 1024));
                statusEl.textContent = `WebP siap (${sizeKb} KB)`;
                statusEl.className = 'text-[11px] text-emerald-400 font-semibold';
                showToast('Gambar berhasil diupload & dikompres ke WebP!', 'success');
            } else {
                statusEl.textContent = 'Upload gagal';
                statusEl.className = 'text-[11px] text-rose-400';
                previewEl.src = getFallbackImage(type, category);
                showToast(json.message || 'Gagal mengunggah gambar.', 'error');
            }
        } catch (err) {
            statusEl.textContent = 'Kesalahan upload';
            statusEl.className = 'text-[11px] text-rose-400';
            previewEl.src = getFallbackImage(type, category);
            showToast('Kesalahan koneksi saat mengunggah gambar.', 'error');
        } finally {
            URL.revokeObjectURL(objectUrl);
        }
    }

    function updateNewProductImagePreview() {
        const rawUrl = document.getElementById('new-prod-image').value.trim();
        const category = document.getElementById('new-prod-category').value;
        const previewEl = document.getElementById('new-prod-image-preview');
        const statusEl = document.getElementById('new-prod-image-status');

        previewEl.onerror = () => handleImageError(previewEl, 'product', category);

        if (!rawUrl) {
            previewEl.src = getFallbackImage('product', category);
            statusEl.textContent = 'Default sesuai kategori';
            statusEl.className = 'text-[11px] text-gray-400';
            return;
        }

        previewEl.src = resolveFastImageUrl(rawUrl, { type: 'product', category, width: 400 });
        if (!statusEl.textContent.startsWith('WebP siap')) {
            statusEl.textContent = rawUrl.startsWith('/images/') ? 'Gambar lokal siap' : 'URL eksternal (akan di-cache)';
            statusEl.className = 'text-[11px] text-brand-400';
        }
    }

    function handleProductImageUpload(e) {
        const file = e.target.files?.[0];
        const category = document.getElementById('new-prod-category').value;
        uploadAdminImageFile(file, 'products', 'new-prod-image', 'new-prod-image-preview', 'new-prod-image-status', 'product', category);
    }

    function clearNewProductImage() {
        document.getElementById('new-prod-image').value = '';
        document.getElementById('new-prod-image-file').value = '';
        document.getElementById('new-prod-image-status').textContent = 'Default sesuai kategori';
        document.getElementById('new-prod-image-status').className = 'text-[11px] text-gray-400';
        updateNewProductImagePreview();
    }

    function openAddProductModal() {
        document.getElementById('admin-add-product-form').reset();
        document.getElementById('new-prod-stock').value = 20;
        document.getElementById('new-prod-new').checked = true;
        clearNewProductImage();
        document.getElementById('admin-add-product-modal').classList.remove('hidden');
    }
    function closeAddProductModal() {
        document.getElementById('admin-add-product-modal').classList.add('hidden');
    }

    async function submitNewProduct(e) {
        e.preventDefault();
        const btn = document.getElementById('new-prod-submit-btn');
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Menyimpan produk...';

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
            const json = await res.json();
            if (res.ok) {
                showToast('Produk baru berhasil disimpan!', 'success');
                closeAddProductModal();
                fetchAdminProducts();
                fetchProducts();
                fetchCategories();
            } else {
                showToast(json.message || 'Gagal menyimpan produk.', 'error');
            }
        } catch (e) {
            showToast('Kesalahan koneksi.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }

    async function fetchAdminServices() {
        const tbody = document.getElementById('admin-services-table-body');
        tbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-nordic-ash">Memuat layanan...</td></tr>';

        try {
            const res = await fetch('/api/services');
            const json = await res.json();
            if (res.ok && json.data) {
                document.getElementById('admin-services-count').textContent = `Total: ${json.data.length} Layanan`;
                tbody.innerHTML = json.data.map(s => `
                    <tr class="hover:bg-nordic-soft/70 transition-colors">
                        <td class="p-3 font-bold text-nordic-onyx">${s.name}</td>
                        <td class="p-3 text-nordic-ash">${s.category}</td>
                        <td class="p-3 font-semibold text-emerald-700">${formatRupiah(s.price)}</td>
                        <td class="p-3 text-nordic-ash">${s.duration_text}</td>
                        <td class="p-3 text-right">
                            <button onclick="deleteService(${s.id})" class="text-xs text-rose-500 hover:text-rose-700 p-1" title="Hapus">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-rose-600">Gagal memuat layanan.</td></tr>';
        }
    }

    function updateNewServiceImagePreview() {
        const rawUrl = document.getElementById('new-svc-image').value.trim();
        const previewEl = document.getElementById('new-svc-image-preview');
        const statusEl = document.getElementById('new-svc-image-status');

        previewEl.onerror = () => handleImageError(previewEl, 'service');

        if (!rawUrl) {
            previewEl.src = getFallbackImage('service');
            statusEl.textContent = 'Default layanan';
            statusEl.className = 'text-[11px] text-gray-400';
            return;
        }

        previewEl.src = resolveFastImageUrl(rawUrl, { type: 'service', width: 400 });
        if (!statusEl.textContent.startsWith('WebP siap')) {
            statusEl.textContent = rawUrl.startsWith('/images/') ? 'Gambar lokal siap' : 'URL eksternal (akan di-cache)';
            statusEl.className = 'text-[11px] text-brand-400';
        }
    }

    function handleServiceImageUpload(e) {
        const file = e.target.files?.[0];
        uploadAdminImageFile(file, 'services', 'new-svc-image', 'new-svc-image-preview', 'new-svc-image-status', 'service');
    }

    function clearNewServiceImage() {
        document.getElementById('new-svc-image').value = '';
        document.getElementById('new-svc-image-file').value = '';
        document.getElementById('new-svc-image-status').textContent = 'Default layanan';
        document.getElementById('new-svc-image-status').className = 'text-[11px] text-gray-400';
        updateNewServiceImagePreview();
    }

    function openAddServiceModal() {
        document.getElementById('admin-add-service-form').reset();
        document.getElementById('new-svc-duration').value = 60;
        clearNewServiceImage();
        document.getElementById('admin-add-service-modal').classList.remove('hidden');
    }
    function closeAddServiceModal() {
        document.getElementById('admin-add-service-modal').classList.add('hidden');
    }

    async function submitNewService(e) {
        e.preventDefault();
        const btn = document.getElementById('new-svc-submit-btn');
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Menyimpan layanan...';

        const includesRaw = document.getElementById('new-svc-includes').value.trim();
        const includes = includesRaw ? includesRaw.split(',').map(s => s.trim()).filter(Boolean) : [];

        const payload = {
            name: document.getElementById('new-svc-name').value.trim(),
            category: document.getElementById('new-svc-category').value,
            duration_minutes: parseInt(document.getElementById('new-svc-duration').value),
            price: parseFloat(document.getElementById('new-svc-price').value),
            original_price: document.getElementById('new-svc-orig-price').value ? parseFloat(document.getElementById('new-svc-orig-price').value) : null,
            image_url: document.getElementById('new-svc-image').value.trim() || null,
            includes: includes,
            description: document.getElementById('new-svc-desc').value.trim() || ''
        };

        try {
            const res = await fetch('/api/admin/services', {
                method: 'POST',
                headers: getAuthHeaders(),
                body: JSON.stringify(payload)
            });
            const json = await res.json();
            if (res.ok) {
                showToast('Layanan servis baru berhasil ditambahkan!', 'success');
                closeAddServiceModal();
                fetchAdminServices();
                fetchServices();
            } else {
                showToast(json.message || 'Gagal menyimpan layanan.', 'error');
            }
        } catch (e) {
            showToast('Kesalahan koneksi.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = originalText;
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

    async function fetchAdminOrders(isSilent = false) {
        const tbody = document.getElementById('admin-orders-table-body');
        if (!isSilent) {
            tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-nordic-ash">Memuat pesanan...</td></tr>';
        }

        try {
            const res = await fetch('/api/orders', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                if (json.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-nordic-ash">Belum ada pesanan masuk.</td></tr>';
                    return;
                }
                tbody.innerHTML = json.data.map(o => `
                    <tr class="hover:bg-nordic-soft/70 transition-colors">
                        <td class="p-3 font-mono font-bold text-nordic-terracotta">#${o.order_number}</td>
                        <td class="p-3 text-nordic-onyx">${o.user ? o.user.name : (o.shipping_address ? o.shipping_address.split(',')[0] : 'Pelanggan')}</td>
                        <td class="p-3 text-nordic-ash">${o.items ? o.items.length : 0} item</td>
                        <td class="p-3 font-semibold text-nordic-onyx">${formatRupiah(o.total)}</td>
                        <td class="p-3 font-bold text-amber-700 text-xs">${o.status}</td>
                        <td class="p-3 text-right">
                            <select onchange="updateAdminOrderStatus(${o.id}, this.value)" class="bg-white border border-nordic-stroke text-xs text-nordic-onyx rounded px-2 py-1">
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
            if (!isSilent) {
                tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-rose-600">Gagal memuat pesanan.</td></tr>';
            }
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
                fetchAdminOrders(false);
            }
        } catch (e) {}
    }

    function resetAdminBookingFilters() {
        const statusEl = document.getElementById('admin-booking-status-filter');
        const dateEl = document.getElementById('admin-booking-date-filter');
        if (statusEl) statusEl.value = '';
        if (dateEl) dateEl.value = '';
        fetchAdminBookings(false);
    }

    async function fetchAdminBookings(isSilent = false) {
        const tbody = document.getElementById('admin-bookings-table-body');
        if (!isSilent) {
            tbody.innerHTML = '<tr><td colspan="7" class="p-4 text-center text-nordic-ash">Memuat booking servis...</td></tr>';
        }

        const statusFilter = document.getElementById('admin-booking-status-filter')?.value || '';
        const dateFilter = document.getElementById('admin-booking-date-filter')?.value || '';
        const params = new URLSearchParams();
        if (statusFilter) params.set('status', statusFilter);
        if (dateFilter) params.set('date', dateFilter);

        try {
            const query = params.toString() ? `?${params.toString()}` : '';
            const res = await fetch(`/api/bookings${query}`, { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                const countEl = document.getElementById('admin-bookings-count');
                if (countEl) countEl.textContent = `Total: ${json.data.length} Booking`;

                if (json.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" class="p-4 text-center text-nordic-ash">Belum ada booking servis sesuai filter.</td></tr>';
                    return;
                }

                const statusColors = {
                    'Menunggu Konfirmasi': 'text-amber-700',
                    'Dikonfirmasi': 'text-blue-700',
                    'Sedang Dikerjakan': 'text-purple-700',
                    'Selesai': 'text-emerald-700',
                    'Dibatalkan': 'text-rose-600'
                };

                tbody.innerHTML = json.data.map(b => `
                    <tr class="hover:bg-nordic-soft/70 transition-colors">
                        <td class="p-3 font-mono font-bold text-emerald-700">#${b.booking_number}</td>
                        <td class="p-3 font-semibold text-nordic-onyx">${b.user ? b.user.name : 'Pelanggan'}</td>
                        <td class="p-3 text-nordic-onyx font-medium">${b.service ? b.service.name : 'Servis'}</td>
                        <td class="p-3 text-nordic-ash text-xs">${formatDate(b.booking_date)} · ${b.time_slot}</td>
                        <td class="p-3 text-nordic-ash text-xs">
                            <div>${b.vehicle_info || '-'}</div>
                            ${b.notes ? `<div class="text-[10px] text-nordic-ash truncate max-w-[180px]" title="${b.notes}">${b.notes}</div>` : ''}
                        </td>
                        <td class="p-3 font-bold ${statusColors[b.status] || 'text-nordic-onyx'} text-xs">${b.status}</td>
                        <td class="p-3 text-right">
                            <select onchange="updateAdminBookingStatus(${b.id}, this.value)" class="bg-white border border-nordic-stroke text-xs text-nordic-onyx rounded px-2 py-1">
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
            if (!isSilent) {
                tbody.innerHTML = '<tr><td colspan="7" class="p-4 text-center text-rose-600">Gagal memuat booking servis.</td></tr>';
            }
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
        tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-nordic-ash">Memuat data user...</td></tr>';

        try {
            const res = await fetch('/api/admin/users', { headers: getAuthHeaders() });
            const json = await res.json();
            if (res.ok && json.data) {
                tbody.innerHTML = json.data.map(u => `
                    <tr class="hover:bg-nordic-soft/70 transition-colors">
                        <td class="p-3 font-bold text-nordic-onyx flex items-center gap-2">
                            <span>${u.name}</span>
                            ${u.is_admin ? '<span class="text-[9px] px-1.5 py-0.5 rounded bg-nordic-tint text-nordic-terracotta font-bold">Admin</span>' : ''}
                        </td>
                        <td class="p-3 text-nordic-ash">${u.email}<br><span class="text-nordic-ash text-[10px]">${u.phone || '-'}</span></td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-nordic-soft text-nordic-onyx">${u.member_level || 'Bronze'}</span></td>
                        <td class="p-3 font-semibold text-nordic-terracotta">${u.loyalty_points || 0}</td>
                        <td class="p-3 text-nordic-onyx">${u.orders_count || 0}</td>
                        <td class="p-3 text-nordic-onyx">${u.bookings_count || 0}</td>
                    </tr>
                `).join('');
            }
        } catch (e) {
            tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-rose-600">Gagal memuat user.</td></tr>';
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
        state.currentEditorialTab = 'all';
        state.searchQuery = '';
        state.currentSort = 'Populer';
        document.getElementById('global-search-input').value = '';
        document.getElementById('search-clear-btn').classList.add('hidden');
        document.getElementById('product-sort-select').value = 'Populer';
        setEditorialTab('all');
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
