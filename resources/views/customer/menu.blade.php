@extends('layouts.customer')

@section('title', 'Menu - ' . ($settings['site_name'] ?? 'Warung Order'))

@push('styles')
<style>
    .category-pill.active {
        background-color: var(--primary);
        color: #FFFFFF;
        border-color: var(--primary);
    }
    .cart-sidebar {
        transition: transform 0.25s ease;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-[#FAF7F2] pb-32">
    {{-- Compact Sticky Header --}}
    <header class="bg-white border-b border-[#E6DDD2] sticky top-0 z-30">
        <div class="max-w-3xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                @if(isset($settings['site_logo']) && $settings['site_logo'])
                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Warung Order' }}" width="40" height="40" fetchpriority="high" class="w-10 h-10 rounded-xl object-cover border border-[#E6DDD2] shrink-0">
                @else
                    <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center shrink-0" aria-hidden="true">
                        <i class="fas fa-utensils text-base"></i>
                    </div>
                @endif
                <div class="min-w-0">
                    <h1 class="font-bold text-base text-[#1F1815] truncate leading-tight">{{ $settings['site_name'] ?? 'Warung Order' }}</h1>
                    <p class="text-xs text-[#5C514B] font-medium flex items-center gap-1.5 mt-0.5">
                        <i class="fas fa-chair text-[11px] text-primary" aria-hidden="true"></i>
                        <span>{{ $table->name }}</span>
                    </p>
                </div>
            </div>

            <button type="button" onclick="toggleCart()" aria-label="Buka keranjang pesanan" class="relative inline-flex items-center gap-2 bg-[#FAF7F2] hover:bg-[#F4EFE6] active:bg-[#E6DDD2] border border-[#E6DDD2] text-[#1F1815] px-3.5 py-2 rounded-xl min-h-[44px] transition">
                <i class="fas fa-shopping-bag text-primary" aria-hidden="true"></i>
                <span class="text-sm font-semibold hidden sm:inline">Keranjang</span>
                <span id="cart-count" class="bg-primary text-white text-xs font-bold min-w-[22px] h-[22px] px-1.5 rounded-md flex items-center justify-center hidden price-num">0</span>
            </button>
        </div>

        {{-- Category Rail (integrated into sticky header cleanly, total height stays compact) --}}
        <nav aria-label="Kategori menu" class="border-t border-[#F4EFE6] bg-white">
            <div class="max-w-3xl mx-auto px-4 py-2 flex items-center gap-2 overflow-x-auto no-scrollbar">
                <button type="button" onclick="filterCategory('all')" class="category-pill active shrink-0 px-3.5 py-2 rounded-lg text-xs font-semibold border border-[#E6DDD2] bg-[#FAF7F2] text-[#1F1815] min-h-[38px] transition" data-category="all" aria-pressed="true">
                    Semua
                </button>
                @foreach($categories as $category)
                    @if($category->menuItems->count() > 0)
                    <button type="button" onclick="filterCategory('{{ $category->id }}')" class="category-pill shrink-0 px-3.5 py-2 rounded-lg text-xs font-semibold border border-[#E6DDD2] bg-[#FAF7F2] text-[#1F1815] hover:bg-[#F4EFE6] min-h-[38px] transition" data-category="{{ $category->id }}" aria-pressed="false">
                        {{ $category->name }}
                    </button>
                    @endif
                @endforeach
            </div>
        </nav>
    </header>

    <main class="max-w-3xl mx-auto px-4 pt-4">
        {{-- Search Bar (scrolls naturally so sticky chrome stays compact) --}}
        <div class="mb-5">
            <label for="search-input" class="sr-only">Cari menu</label>
            <div class="relative">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-[#5C514B] text-sm" aria-hidden="true"></i>
                <input type="search" id="search-input" placeholder="Cari makanan atau minuman..." autocomplete="off"
                    class="w-full pl-10 pr-11 py-3 rounded-xl border border-[#E6DDD2] bg-white text-sm text-[#1F1815] placeholder:text-[#5C514B]/70 focus:border-primary transition min-h-[46px]">
                <button type="button" id="clear-search-btn" onclick="clearSearch()" aria-label="Hapus pencarian"
                    class="hidden absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg text-[#5C514B] hover:bg-[#F4EFE6] flex items-center justify-center">
                    <i class="fas fa-times text-sm" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        {{-- Featured Items --}}
        @if($featured->count() > 0)
        <section id="featured-section" class="mb-7" aria-labelledby="featured-heading">
            <div class="flex items-center justify-between mb-3">
                <h2 id="featured-heading" class="text-base font-bold text-[#1F1815]">Menu Rekomendasi</h2>
                <span class="text-xs font-medium text-[#5C514B]">{{ $featured->count() }} pilihan</span>
            </div>
            <div class="flex gap-3 overflow-x-auto no-scrollbar pb-1">
                @foreach($featured as $item)
                <article class="shrink-0 w-48 bg-white rounded-xl border border-[#E6DDD2] overflow-hidden flex flex-col">
                    <div class="w-full h-28 bg-[#F4EFE6] relative overflow-hidden">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" width="192" height="112" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-[#B8ABA0]" aria-hidden="true">
                                <i class="fas fa-utensils text-2xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-3 flex-1 flex flex-col justify-between gap-2">
                        <div>
                            <h3 class="font-semibold text-sm text-[#1F1815] leading-snug line-clamp-2">{{ $item->name }}</h3>
                            <p class="text-primary font-bold text-sm mt-1 price-num">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <div class="item-control" data-item-id="{{ $item->id }}" data-item-name="{{ $item->name }}" data-item-price="{{ $item->price }}" data-item-image="{{ $item->image ? asset('storage/' . $item->image) : '' }}">
                            <button type="button" onclick="addToCart({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, '{{ $item->image ? asset('storage/' . $item->image) : '' }}')"
                                class="w-full bg-[#FAF7F2] hover:bg-primary hover:text-white border border-[#E6DDD2] hover:border-primary text-[#1F1815] text-xs font-bold py-2 px-3 rounded-lg min-h-[40px] transition">
                                + Tambah
                            </button>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Menu Items by Category --}}
        <div id="menu-sections">
            @forelse($categories as $category)
                @if($category->menuItems->count() > 0)
                <section class="category-section mb-7" data-category-id="{{ $category->id }}" aria-labelledby="cat-heading-{{ $category->id }}">
                    <div class="flex items-center justify-between mb-3">
                        <h2 id="cat-heading-{{ $category->id }}" class="text-base font-bold text-[#1F1815] flex items-center gap-2">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="" width="24" height="24" class="w-6 h-6 rounded-md object-cover border border-[#E6DDD2]">
                            @endif
                            <span>{{ $category->name }}</span>
                        </h2>
                        <span class="text-xs font-medium text-[#5C514B] price-num">{{ $category->menuItems->count() }} menu</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($category->menuItems as $item)
                        <article class="menu-item-card bg-white rounded-xl border border-[#E6DDD2] hover:border-[#D6CBC0] overflow-hidden flex transition"
                            data-name="{{ strtolower($item->name . ' ' . ($item->description ?? '')) }}"
                            data-category="{{ $category->id }}">
                            <div class="w-28 sm:w-32 bg-[#F4EFE6] shrink-0 relative">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" width="128" height="128" loading="lazy" class="w-full h-full object-cover min-h-[112px]">
                                @else
                                    <div class="w-full h-full min-h-[112px] flex items-center justify-center text-[#B8ABA0]" aria-hidden="true">
                                        <i class="fas fa-utensils text-xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 p-3.5 flex flex-col justify-between min-w-0">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-semibold text-sm text-[#1F1815] leading-snug">{{ $item->name }}</h3>
                                        @if($item->is_featured)
                                            <span class="bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A] text-[10px] px-1.5 py-0.5 rounded font-semibold shrink-0">Favorit</span>
                                        @endif
                                    </div>
                                    @if($item->description)
                                        <p class="text-xs text-[#5C514B] mt-1 line-clamp-2 leading-relaxed">{{ $item->description }}</p>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between gap-2 mt-3 pt-2 border-t border-[#F4EFE6]">
                                    <span class="text-primary font-bold text-sm price-num">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                    <div class="item-control" data-item-id="{{ $item->id }}" data-item-name="{{ $item->name }}" data-item-price="{{ $item->price }}" data-item-image="{{ $item->image ? asset('storage/' . $item->image) : '' }}">
                                        <button type="button" onclick="addToCart({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }}, '{{ $item->image ? asset('storage/' . $item->image) : '' }}')"
                                            class="bg-primary hover:opacity-90 active:opacity-80 text-white px-3.5 py-2 rounded-lg text-xs font-bold min-h-[40px] min-w-[82px] transition">
                                            + Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </section>
                @endif
            @empty
                <div class="bg-white rounded-2xl border border-[#E6DDD2] p-10 text-center">
                    <div class="w-12 h-12 rounded-xl bg-[#F4EFE6] text-[#5C514B] flex items-center justify-center mx-auto mb-3" aria-hidden="true">
                        <i class="fas fa-utensils text-lg"></i>
                    </div>
                    <h2 class="font-bold text-base text-[#1F1815]">Menu belum tersedia</h2>
                    <p class="text-sm text-[#5C514B] mt-1">Silakan hubungi staf warung untuk ketersediaan menu saat ini.</p>
                </div>
            @endforelse
        </div>

        {{-- Empty State for Search --}}
        <div id="empty-search" class="hidden bg-white rounded-2xl border border-[#E6DDD2] p-10 text-center">
            <div class="w-12 h-12 rounded-xl bg-[#F4EFE6] text-[#5C514B] flex items-center justify-center mx-auto mb-3" aria-hidden="true">
                <i class="fas fa-search text-lg"></i>
            </div>
            <h2 class="font-bold text-base text-[#1F1815]">Menu tidak ditemukan</h2>
            <p class="text-sm text-[#5C514B] mt-1">Coba kata kunci lain atau lihat semua kategori menu.</p>
            <button type="button" onclick="resetFilters()" class="mt-4 px-4 py-2.5 rounded-lg border border-[#E6DDD2] bg-[#FAF7F2] hover:bg-[#F4EFE6] text-sm font-semibold text-[#1F1815] min-h-[44px]">
                Tampilkan Semua Menu
            </button>
        </div>
    </main>
</div>

{{-- Cart Drawer --}}
<div id="cart-overlay" class="fixed inset-0 bg-black/50 z-40 hidden" onclick="closeCart()" aria-hidden="true"></div>
<aside id="cart-sidebar" role="dialog" aria-modal="true" aria-labelledby="cart-title"
    class="cart-sidebar fixed right-0 top-0 bottom-0 w-full max-w-md bg-white z-50 border-l border-[#E6DDD2] transform translate-x-full flex flex-col">
    {{-- Cart Header --}}
    <div class="px-5 py-4 border-b border-[#E6DDD2] flex items-center justify-between bg-white">
        <div>
            <h2 id="cart-title" class="text-base font-bold text-[#1F1815]">Keranjang Pesanan</h2>
            <p class="text-xs text-[#5C514B]">{{ $table->name }}</p>
        </div>
        <button type="button" onclick="closeCart()" aria-label="Tutup keranjang" class="w-11 h-11 rounded-xl hover:bg-[#F4EFE6] text-[#1F1815] flex items-center justify-center transition">
            <i class="fas fa-times text-lg" aria-hidden="true"></i>
        </button>
    </div>

    {{-- Cart Items --}}
    <div id="cart-items" class="flex-1 overflow-y-auto p-4 space-y-3 bg-[#FAF7F2]">
        <div id="cart-empty" class="text-center py-14 px-4">
            <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-white border border-[#E6DDD2] flex items-center justify-center text-[#5C514B]" aria-hidden="true">
                <i class="fas fa-shopping-bag text-xl"></i>
            </div>
            <p class="font-semibold text-sm text-[#1F1815]">Keranjang masih kosong</p>
            <p class="text-[#5C514B] text-xs mt-1">Pilih menu dari daftar untuk mulai memesan.</p>
        </div>
    </div>

    {{-- Customer Name & Notes --}}
    <div id="cart-form" class="hidden px-5 py-3.5 border-t border-[#E6DDD2] bg-white space-y-3">
        <div>
            <label for="customer-name" class="block text-xs font-semibold text-[#1F1815] mb-1">Nama Pemesan (opsional)</label>
            <input type="text" id="customer-name" placeholder="Nama Anda"
                class="w-full px-3.5 py-2.5 border border-[#E6DDD2] rounded-lg text-sm text-[#1F1815] bg-[#FAF7F2] focus:bg-white focus:border-primary min-h-[44px]">
        </div>
        <div>
            <label for="order-notes" class="block text-xs font-semibold text-[#1F1815] mb-1">Catatan untuk Dapur (opsional)</label>
            <textarea id="order-notes" placeholder="Contoh: tidak pedas, es sedikit" rows="2"
                class="w-full px-3.5 py-2.5 border border-[#E6DDD2] rounded-lg text-sm text-[#1F1815] bg-[#FAF7F2] focus:bg-white focus:border-primary resize-none"></textarea>
        </div>
    </div>

    {{-- Cart Footer --}}
    <div id="cart-footer" class="hidden border-t border-[#E6DDD2] p-5 bg-white pb-safe">
        <div class="space-y-1.5 mb-4">
            <div class="flex justify-between text-sm text-[#5C514B]">
                <span>Subtotal</span>
                <span id="cart-subtotal" class="font-medium text-[#1F1815] price-num">Rp 0</span>
            </div>
            @if(isset($settings['tax_rate']) && $settings['tax_rate'] > 0)
            <div class="flex justify-between text-sm text-[#5C514B]">
                <span>Pajak ({{ $settings['tax_rate'] }}%)</span>
                <span id="cart-tax" class="font-medium text-[#1F1815] price-num">Rp 0</span>
            </div>
            @endif
            <div class="flex justify-between font-bold text-[#1F1815] text-base pt-2.5 mt-2 receipt-divider">
                <span>Total Bayar</span>
                <span id="cart-total" class="text-primary price-num">Rp 0</span>
            </div>
        </div>
        <button type="button" onclick="submitOrder()" id="btn-order"
            class="w-full bg-primary hover:opacity-92 active:opacity-85 text-white py-3.5 rounded-xl font-bold text-sm transition disabled:opacity-50 min-h-[48px]">
            Kirim Pesanan ke Dapur
        </button>
    </div>
</aside>

{{-- Floating Cart Bar --}}
<div id="floating-cart" class="fixed bottom-0 left-0 right-0 z-30 px-4 pt-2 pb-safe bg-gradient-to-t from-[#FAF7F2] via-[#FAF7F2]/95 to-transparent hidden">
    <div class="max-w-3xl mx-auto">
        <button type="button" onclick="toggleCart()"
            class="w-full bg-primary hover:opacity-95 active:opacity-90 text-white py-3.5 px-5 rounded-xl font-bold shadow-lg flex items-center justify-between gap-4 min-h-[54px] transition">
            <div class="flex items-center gap-3">
                <span class="bg-white/20 px-2.5 py-1 rounded-lg text-xs font-bold price-num" id="floating-cart-count">0 item</span>
                <span class="text-sm font-semibold">Lihat Keranjang</span>
            </div>
            <span id="floating-cart-total" class="text-base font-extrabold price-num">Rp 0</span>
        </button>
    </div>
</div>

{{-- Order Success Modal --}}
<div id="success-modal" role="dialog" aria-modal="true" aria-labelledby="success-title"
    class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-2xl border border-[#E6DDD2] max-w-sm w-full p-7 text-center shadow-xl">
        <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-700" aria-hidden="true">
            <i class="fas fa-check text-2xl"></i>
        </div>
        <h2 id="success-title" class="text-xl font-bold text-[#1F1815]">Pesanan Terkirim</h2>
        <p class="text-sm text-[#5C514B] mt-1.5">Pesanan Anda sudah masuk ke dapur.</p>
        <div class="bg-[#FAF7F2] border border-[#E6DDD2] rounded-xl px-4 py-3 mt-4 mb-6">
            <p class="text-xs text-[#5C514B]">Nomor Pesanan</p>
            <p id="order-number" class="font-mono font-bold text-base text-[#1F1815] mt-0.5"></p>
        </div>
        <a id="track-order-link" href="#" class="block w-full bg-primary hover:opacity-92 text-white py-3.5 rounded-xl font-bold text-sm mb-2.5 min-h-[48px] flex items-center justify-center transition">
            Lanjut ke Pembayaran
        </a>
        <button type="button" onclick="closeSuccessModal()" class="w-full py-2.5 rounded-xl text-sm font-semibold text-[#5C514B] hover:text-[#1F1815] hover:bg-[#F4EFE6] min-h-[44px] transition">
            Pesan Menu Lagi
        </button>
    </div>
</div>

@push('scripts')
<script>
    const tableId = {{ $table->id }};
    const taxRate = {{ isset($settings['tax_rate']) ? (float)$settings['tax_rate'] : 0 }};
    let cart = {};
    let activeCategory = 'all';

    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(amount));
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function addToCart(id, name, price, image) {
        if (cart[id]) {
            cart[id].quantity++;
        } else {
            cart[id] = { id, name, price, image, quantity: 1, notes: '' };
        }
        updateCartUI();
    }

    function removeFromCart(id) {
        delete cart[id];
        updateCartUI();
    }

    function updateQuantity(id, delta) {
        if (cart[id]) {
            cart[id].quantity += delta;
            if (cart[id].quantity <= 0) {
                delete cart[id];
            }
        }
        updateCartUI();
    }

    function syncInlineControls() {
        document.querySelectorAll('.item-control').forEach(wrap => {
            const id = Number(wrap.dataset.itemId);
            const name = wrap.dataset.itemName;
            const price = Number(wrap.dataset.itemPrice);
            const image = wrap.dataset.itemImage;
            const inCart = cart[id];

            if (inCart && inCart.quantity > 0) {
                wrap.innerHTML = `
                    <div class="inline-flex items-center gap-1 bg-[#FAF7F2] border border-[#E6DDD2] rounded-lg p-0.5">
                        <button type="button" onclick="updateQuantity(${id}, -1)" aria-label="Kurangi ${escapeHtml(name)}"
                            class="w-9 h-9 rounded-md bg-white hover:bg-[#FEF2F2] text-primary font-bold text-base flex items-center justify-center border border-[#E6DDD2] transition">
                            -
                        </button>
                        <span class="min-w-[28px] text-center text-sm font-bold text-[#1F1815] price-num">${inCart.quantity}</span>
                        <button type="button" onclick="updateQuantity(${id}, 1)" aria-label="Tambah ${escapeHtml(name)}"
                            class="w-9 h-9 rounded-md bg-primary hover:opacity-90 text-white font-bold text-base flex items-center justify-center transition">
                            +
                        </button>
                    </div>
                `;
            } else {
                const isFeatured = wrap.closest('#featured-section') !== null;
                const safeName = name.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                const safeImg = image.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                if (isFeatured) {
                    wrap.innerHTML = `
                        <button type="button" onclick="addToCart(${id}, '${safeName}', ${price}, '${safeImg}')"
                            class="w-full bg-[#FAF7F2] hover:bg-primary hover:text-white border border-[#E6DDD2] hover:border-primary text-[#1F1815] text-xs font-bold py-2 px-3 rounded-lg min-h-[40px] transition">
                            + Tambah
                        </button>
                    `;
                } else {
                    wrap.innerHTML = `
                        <button type="button" onclick="addToCart(${id}, '${safeName}', ${price}, '${safeImg}')"
                            class="bg-primary hover:opacity-90 active:opacity-80 text-white px-3.5 py-2 rounded-lg text-xs font-bold min-h-[40px] min-w-[82px] transition">
                            + Tambah
                        </button>
                    `;
                }
            }
        });
    }

    function updateCartUI() {
        syncInlineControls();

        const items = Object.values(cart);
        const totalItems = items.reduce((sum, item) => sum + item.quantity, 0);
        const subtotal = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = subtotal * (taxRate / 100);
        const total = subtotal + tax;

        const badge = document.getElementById('cart-count');
        if (totalItems > 0) {
            badge.textContent = totalItems;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }

        const floatingCart = document.getElementById('floating-cart');
        if (totalItems > 0) {
            floatingCart.classList.remove('hidden');
            document.getElementById('floating-cart-count').textContent = totalItems + ' item';
            document.getElementById('floating-cart-total').textContent = formatRupiah(total);
        } else {
            floatingCart.classList.add('hidden');
        }

        const cartItemsDiv = document.getElementById('cart-items');
        const cartForm = document.getElementById('cart-form');
        const cartFooter = document.getElementById('cart-footer');

        if (items.length === 0) {
            cartForm.classList.add('hidden');
            cartFooter.classList.add('hidden');
            cartItemsDiv.innerHTML = `
                <div id="cart-empty" class="text-center py-14 px-4">
                    <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-white border border-[#E6DDD2] flex items-center justify-center text-[#5C514B]" aria-hidden="true">
                        <i class="fas fa-shopping-bag text-xl"></i>
                    </div>
                    <p class="font-semibold text-sm text-[#1F1815]">Keranjang masih kosong</p>
                    <p class="text-[#5C514B] text-xs mt-1">Pilih menu dari daftar untuk mulai memesan.</p>
                </div>
            `;
            return;
        }

        cartForm.classList.remove('hidden');
        cartFooter.classList.remove('hidden');

        cartItemsDiv.innerHTML = items.map(item => `
            <div class="bg-white rounded-xl border border-[#E6DDD2] p-3 flex gap-3">
                ${item.image ?
                    `<img src="${item.image}" alt="${escapeHtml(item.name)}" width="64" height="64" class="w-16 h-16 rounded-lg object-cover shrink-0 bg-[#F4EFE6]">` :
                    `<div class="w-16 h-16 rounded-lg bg-[#F4EFE6] flex items-center justify-center shrink-0 text-[#B8ABA0]" aria-hidden="true"><i class="fas fa-utensils"></i></div>`
                }
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <h4 class="font-semibold text-sm text-[#1F1815] leading-snug">${escapeHtml(item.name)}</h4>
                        <button type="button" onclick="removeFromCart(${item.id})" aria-label="Hapus ${escapeHtml(item.name)}" class="w-8 h-8 rounded-lg text-[#5C514B] hover:text-primary hover:bg-[#FEF2F2] flex items-center justify-center shrink-0 transition">
                            <i class="fas fa-trash-alt text-xs" aria-hidden="true"></i>
                        </button>
                    </div>
                    <p class="text-xs text-[#5C514B] mt-0.5 price-num">${formatRupiah(item.price)} / porsi</p>
                    <div class="flex items-center justify-between gap-2 mt-2">
                        <div class="inline-flex items-center gap-1 bg-[#FAF7F2] border border-[#E6DDD2] rounded-lg p-0.5">
                            <button type="button" onclick="updateQuantity(${item.id}, -1)" aria-label="Kurangi ${escapeHtml(item.name)}" class="w-8 h-8 rounded-md bg-white hover:bg-[#FEF2F2] text-primary font-bold text-sm flex items-center justify-center border border-[#E6DDD2]">-</button>
                            <span class="min-w-[24px] text-center text-xs font-bold text-[#1F1815] price-num">${item.quantity}</span>
                            <button type="button" onclick="updateQuantity(${item.id}, 1)" aria-label="Tambah ${escapeHtml(item.name)}" class="w-8 h-8 rounded-md bg-primary text-white font-bold text-sm flex items-center justify-center">+</button>
                        </div>
                        <span class="text-sm font-bold text-[#1F1815] price-num">${formatRupiah(item.price * item.quantity)}</span>
                    </div>
                </div>
            </div>
        `).join('');

        document.getElementById('cart-subtotal').textContent = formatRupiah(subtotal);
        if (document.getElementById('cart-tax')) {
            document.getElementById('cart-tax').textContent = formatRupiah(tax);
        }
        document.getElementById('cart-total').textContent = formatRupiah(total);
    }

    function openCart() {
        document.getElementById('cart-sidebar').classList.remove('translate-x-full');
        document.getElementById('cart-overlay').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeCart() {
        document.getElementById('cart-sidebar').classList.add('translate-x-full');
        document.getElementById('cart-overlay').classList.add('hidden');
        document.body.style.overflow = '';
    }

    function toggleCart() {
        const isClosed = document.getElementById('cart-sidebar').classList.contains('translate-x-full');
        if (isClosed) openCart(); else closeCart();
    }

    async function submitOrder() {
        const items = Object.values(cart);
        if (items.length === 0) return;

        const btn = document.getElementById('btn-order');
        btn.disabled = true;
        btn.textContent = 'Mengirim pesanan...';

        try {
            const response = await fetch('{{ route("order.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    table_id: tableId,
                    customer_name: document.getElementById('customer-name').value,
                    notes: document.getElementById('order-notes').value,
                    items: items.map(item => ({
                        menu_item_id: item.id,
                        quantity: item.quantity,
                        notes: item.notes,
                    })),
                }),
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById('order-number').textContent = data.order.order_number;
                document.getElementById('track-order-link').href = '/order/' + data.order.id + '/payment';
                document.getElementById('success-modal').classList.remove('hidden');
                document.getElementById('success-modal').classList.add('flex');

                cart = {};
                updateCartUI();
                closeCart();

                if ('vibrate' in navigator) {
                    navigator.vibrate(150);
                }
            } else {
                Swal.fire({icon:'error',title:'Pesanan gagal',text:data.message||'Terjadi kesalahan. Silakan coba lagi.',confirmButtonColor:'#B91C1C'});
            }
        } catch (error) {
            Swal.fire({icon:'error',title:'Koneksi terganggu',text:'Pastikan Anda terhubung ke internet lalu coba lagi.',confirmButtonColor:'#B91C1C'});
            console.error(error);
        }

        btn.disabled = false;
        btn.textContent = 'Kirim Pesanan ke Dapur';
    }

    function closeSuccessModal() {
        document.getElementById('success-modal').classList.add('hidden');
        document.getElementById('success-modal').classList.remove('flex');
    }

    function applyFilters() {
        const query = document.getElementById('search-input').value.trim().toLowerCase();
        document.getElementById('clear-search-btn').classList.toggle('hidden', query === '');

        const featured = document.getElementById('featured-section');
        if (featured) {
            featured.classList.toggle('hidden', query !== '' || activeCategory !== 'all');
        }

        const cards = document.querySelectorAll('.menu-item-card[data-name]');
        const sections = document.querySelectorAll('.category-section');
        let visibleCount = 0;

        cards.forEach(card => {
            const matchesQuery = query === '' || card.dataset.name.includes(query);
            const matchesCat = activeCategory === 'all' || card.dataset.category === activeCategory;
            const show = matchesQuery && matchesCat;
            card.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        sections.forEach(section => {
            const visibleItems = section.querySelectorAll('.menu-item-card[data-name]:not([style*="display: none"])');
            section.style.display = visibleItems.length > 0 ? '' : 'none';
        });

        document.getElementById('empty-search').classList.toggle('hidden', visibleCount > 0);
    }

    function clearSearch() {
        const input = document.getElementById('search-input');
        input.value = '';
        input.focus();
        applyFilters();
    }

    function resetFilters() {
        document.getElementById('search-input').value = '';
        filterCategory('all');
    }

    function filterCategory(categoryId) {
        activeCategory = categoryId;
        document.querySelectorAll('.category-pill').forEach(pill => {
            const isActive = pill.dataset.category === categoryId;
            pill.classList.toggle('active', isActive);
            pill.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
        applyFilters();
    }

    document.getElementById('search-input').addEventListener('input', applyFilters);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (!document.getElementById('cart-sidebar').classList.contains('translate-x-full')) {
                closeCart();
            }
            if (!document.getElementById('success-modal').classList.contains('hidden')) {
                closeSuccessModal();
            }
        }
    });
</script>
@endpush
@endsection
