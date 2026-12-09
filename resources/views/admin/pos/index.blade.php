<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS Kasir - {{ \App\Models\SiteSetting::get('site_name', 'Warung Order') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    @vite(['resources/css/app.css'])
    <style>
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; }
        input[type=number] { -moz-appearance: textfield; }
        .cat.active {
            background-color: #B91C1C;
            color: #FFFFFF;
            border-color: #B91C1C;
        }
    </style>
</head>
<body class="bg-[#FAF7F2] text-[#1F1815] min-h-screen lg:h-screen lg:overflow-hidden antialiased">

<div class="flex flex-col lg:flex-row min-h-screen lg:h-screen">

    {{-- ====== LEFT: MENU AREA ====== --}}
    <div class="flex-1 flex flex-col min-w-0 lg:h-screen">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-[#E6DDD2] px-4 sm:px-5 h-16 flex items-center justify-between gap-3 sticky top-0 z-20 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('admin.dashboard') }}" aria-label="Kembali ke Dashboard Admin"
                    class="w-10 h-10 bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] rounded-xl flex items-center justify-center text-[#1F1815] shrink-0 transition">
                    <i class="fa-solid fa-arrow-left text-sm" aria-hidden="true"></i>
                </a>
                <div class="min-w-0">
                    <h1 class="text-sm sm:text-base font-extrabold text-[#1F1815] truncate leading-tight">POS Kasir</h1>
                    <p class="text-xs text-[#5C514B] truncate">{{ now()->translatedFormat('d M Y') }} &middot; {{ Auth::user()->name }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="loadRecent()"
                    class="inline-flex items-center gap-2 text-xs font-semibold bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] px-3.5 py-2 rounded-xl min-h-[42px] transition">
                    <i class="fa-solid fa-clock-rotate-left text-[#5C514B]" aria-hidden="true"></i>
                    <span>Riwayat</span>
                    <kbd class="hidden xl:inline-block text-[10px] font-mono bg-white border border-[#E6DDD2] px-1.5 py-0.5 rounded text-[#5C514B]">F12</kbd>
                </button>
            </div>
        </header>

        {{-- Search & Categories --}}
        <div class="bg-white border-b border-[#E6DDD2] px-4 sm:px-5 py-3 space-y-2.5 shrink-0">
            <div class="relative">
                <label for="search" class="sr-only">Cari menu</label>
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[#5C514B] text-sm" aria-hidden="true"></i>
                <input type="search" id="search" placeholder="Cari nama menu atau kategori... (Tekan F2)" autocomplete="off"
                    class="w-full pl-10 pr-11 py-2.5 border border-[#E6DDD2] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] rounded-xl text-sm text-[#1F1815] placeholder:text-[#5C514B]/70 min-h-[44px] transition">
                <button type="button" id="clearSearch" aria-label="Hapus pencarian"
                    class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg text-[#5C514B] hover:bg-[#F4EFE6] hidden flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                </button>
            </div>

            <div class="flex gap-2 overflow-x-auto no-scrollbar pb-0.5" id="cats" role="group" aria-label="Filter kategori">
                <button type="button" class="cat active text-xs font-bold px-3.5 py-2 rounded-lg whitespace-nowrap border border-[#E6DDD2] bg-[#FAF7F2] text-[#1F1815] min-h-[38px] transition" data-id="all" aria-pressed="true">Semua</button>
                @foreach($categories as $c)
                <button type="button" class="cat text-xs font-semibold px-3.5 py-2 rounded-lg whitespace-nowrap border border-[#E6DDD2] bg-[#FAF7F2] text-[#1F1815] hover:bg-[#F4EFE6] min-h-[38px] transition" data-id="{{ $c->id }}" aria-pressed="false">{{ $c->name }}</button>
                @endforeach
            </div>
        </div>

        {{-- Menu Grid --}}
        <main class="flex-1 lg:overflow-y-auto p-4 sm:p-5 pb-28 lg:pb-6" id="gridWrap">
            <div id="grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-3"></div>
            <div id="empty" class="hidden bg-white rounded-2xl border border-[#E6DDD2] text-center py-14 px-4 max-w-md mx-auto mt-6">
                <div class="w-12 h-12 rounded-xl bg-[#FAF7F2] border border-[#E6DDD2] flex items-center justify-center mx-auto mb-3 text-[#5C514B]" aria-hidden="true">
                    <i class="fa-solid fa-utensils text-lg"></i>
                </div>
                <p class="text-[#1F1815] text-sm font-bold">Menu tidak ditemukan</p>
                <p class="text-[#5C514B] text-xs mt-1">Coba kata kunci lain atau pilih kategori Semua.</p>
            </div>
        </main>
    </div>

    {{-- ====== MOBILE CART OVERLAY ====== --}}
    <div id="cartOverlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden" onclick="closeMobileCart()" aria-hidden="true"></div>

    {{-- ====== RIGHT: CART PANEL (Sidebar on desktop, slide-over drawer on mobile/tablet) ====== --}}
    <aside id="cartPanel" aria-label="Keranjang POS"
        class="fixed inset-y-0 right-0 z-40 w-full max-w-sm lg:static lg:w-[390px] lg:max-w-none bg-white border-l border-[#E6DDD2] flex flex-col h-screen transform translate-x-full lg:translate-x-0 transition-transform duration-200 shrink-0">

        {{-- Cart Header --}}
        <div class="px-5 h-16 border-b border-[#E6DDD2] flex items-center justify-between gap-2 shrink-0">
            <div class="flex items-center gap-2">
                <h2 class="text-base font-bold text-[#1F1815]">Keranjang</h2>
                <span id="cartBadge" class="bg-[#F4EFE6] text-[#1F1815] text-xs font-bold px-2 py-0.5 rounded-md price-num">0</span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="clearCart()" id="btnClear"
                    class="text-xs text-[#B91C1C] font-bold hover:underline px-2 py-1.5 rounded-lg hidden">
                    Kosongkan
                </button>
                <button type="button" onclick="closeMobileCart()" aria-label="Tutup keranjang"
                    class="lg:hidden w-10 h-10 rounded-lg hover:bg-[#F4EFE6] text-[#1F1815] flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-base" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        {{-- Meja & Customer --}}
        <div class="px-4 py-3 border-b border-[#E6DDD2] bg-[#FAF7F2] grid grid-cols-2 gap-2.5 shrink-0">
            <div>
                <label for="table" class="block text-xs font-semibold text-[#5C514B] mb-1">Meja</label>
                <select id="table" class="w-full border border-[#E6DDD2] bg-white rounded-lg px-2.5 py-2 text-xs font-semibold text-[#1F1815] min-h-[40px]">
                    @foreach($tables as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="customer" class="block text-xs font-semibold text-[#5C514B] mb-1">Pelanggan</label>
                <input type="text" id="customer" value="Walk-in" placeholder="Nama pelanggan"
                    class="w-full border border-[#E6DDD2] bg-white rounded-lg px-2.5 py-2 text-xs font-semibold text-[#1F1815] min-h-[40px]">
            </div>
        </div>

        {{-- Cart Items --}}
        <div class="flex-1 overflow-y-auto min-h-0 bg-white" id="cartArea">
            <div id="cartEmpty" class="flex flex-col items-center justify-center h-full text-center px-6 py-12">
                <div class="w-12 h-12 rounded-xl bg-[#FAF7F2] border border-[#E6DDD2] flex items-center justify-center mb-3 text-[#5C514B]" aria-hidden="true">
                    <i class="fa-solid fa-shopping-bag text-lg"></i>
                </div>
                <p class="text-sm text-[#1F1815] font-bold">Keranjang masih kosong</p>
                <p class="text-xs text-[#5C514B] mt-1">Pilih menu di sebelah kiri untuk mulai mencatat pesanan.</p>
            </div>
            <div id="cartList" class="hidden divide-y divide-[#F4EFE6]"></div>
        </div>

        {{-- Totals & Pay --}}
        <div class="border-t border-[#E6DDD2] bg-[#FAF7F2] px-5 py-4 space-y-3 shrink-0 pb-safe">
            <div class="space-y-1.5">
                <div class="flex justify-between text-xs text-[#5C514B]">
                    <span>Subtotal</span>
                    <span id="dSubtotal" class="font-semibold text-[#1F1815] price-num">Rp 0</span>
                </div>
                <div class="flex justify-between text-xs text-[#5C514B]">
                    <span>Pajak ({{ $taxRate }}%)</span>
                    <span id="dTax" class="font-semibold text-[#1F1815] price-num">Rp 0</span>
                </div>
                <div class="flex justify-between text-base font-extrabold text-[#1F1815] pt-2.5 mt-2 receipt-divider">
                    <span>Total Bayar</span>
                    <span id="dTotal" class="text-[#B91C1C] price-num">Rp 0</span>
                </div>
            </div>

            <button type="button" onclick="openPay()" id="btnPay" disabled
                class="w-full bg-[#B91C1C] hover:bg-[#991B1B] active:bg-[#7F1D1D] disabled:bg-[#E6DDD2] disabled:text-[#5C514B] text-white font-bold py-3.5 rounded-xl text-sm transition min-h-[48px] flex items-center justify-center gap-2">
                <span>Bayar Sekarang</span>
                <kbd class="hidden lg:inline-block text-[10px] font-mono bg-white/20 px-1.5 py-0.5 rounded">F9</kbd>
            </button>
        </div>
    </aside>
</div>

{{-- ====== MOBILE FLOATING CART BAR ====== --}}
<div id="mobileCartBar" class="fixed bottom-0 left-0 right-0 z-20 px-4 pt-2 pb-safe bg-gradient-to-t from-[#FAF7F2] via-[#FAF7F2]/95 to-transparent lg:hidden">
    <button type="button" onclick="openMobileCart()"
        class="w-full bg-[#B91C1C] hover:bg-[#991B1B] text-white py-3.5 px-5 rounded-xl font-bold shadow-lg flex items-center justify-between gap-4 min-h-[54px] transition">
        <div class="flex items-center gap-2.5">
            <span id="mobileCartCount" class="bg-white/20 px-2.5 py-1 rounded-lg text-xs font-bold price-num">0 item</span>
            <span class="text-sm font-semibold">Lihat Keranjang</span>
        </div>
        <span id="mobileCartTotal" class="text-base font-extrabold price-num">Rp 0</span>
    </button>
</div>

{{-- ====== PAYMENT MODAL ====== --}}
<div id="payModal" role="dialog" aria-modal="true" aria-labelledby="payModalTitle" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closePay()" aria-hidden="true"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[calc(100%-2rem)] max-w-md max-h-[90vh] bg-white rounded-2xl border border-[#E6DDD2] shadow-xl overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-[#E6DDD2] flex items-center justify-between bg-white">
            <h3 id="payModalTitle" class="text-base font-bold text-[#1F1815]">Pembayaran Kasir</h3>
            <button type="button" onclick="closePay()" aria-label="Tutup modal pembayaran" class="w-10 h-10 rounded-lg hover:bg-[#F4EFE6] text-[#1F1815] flex items-center justify-center">
                <i class="fa-solid fa-xmark text-base" aria-hidden="true"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-5 space-y-4">
            <div class="bg-[#FAF7F2] border border-[#E6DDD2] rounded-xl p-4 text-center">
                <p class="text-xs text-[#5C514B] font-semibold">Total Tagihan</p>
                <p id="payTotal" class="text-3xl font-extrabold text-[#B91C1C] mt-1 price-num">Rp 0</p>
            </div>

            <div>
                <p class="text-xs text-[#5C514B] font-bold mb-2">Metode Pembayaran</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="method" value="cash" class="peer sr-only" checked>
                        <div class="border-2 border-[#E6DDD2] peer-checked:border-[#B91C1C] peer-checked:bg-[#FEF2F2] rounded-xl p-2.5 text-center hover:border-[#D6CBC0] transition min-h-[64px] flex flex-col items-center justify-center">
                            <i class="fa-solid fa-money-bill-wave text-[#5C514B] peer-checked:text-[#B91C1C] text-base" aria-hidden="true"></i>
                            <span class="text-xs font-bold text-[#1F1815] mt-1">Tunai</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="method" value="qris" class="peer sr-only">
                        <div class="border-2 border-[#E6DDD2] peer-checked:border-[#B91C1C] peer-checked:bg-[#FEF2F2] rounded-xl p-2.5 text-center hover:border-[#D6CBC0] transition min-h-[64px] flex flex-col items-center justify-center">
                            <i class="fa-solid fa-qrcode text-[#5C514B] peer-checked:text-[#B91C1C] text-base" aria-hidden="true"></i>
                            <span class="text-xs font-bold text-[#1F1815] mt-1">QRIS</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="method" value="transfer" class="peer sr-only">
                        <div class="border-2 border-[#E6DDD2] peer-checked:border-[#B91C1C] peer-checked:bg-[#FEF2F2] rounded-xl p-2.5 text-center hover:border-[#D6CBC0] transition min-h-[64px] flex flex-col items-center justify-center">
                            <i class="fa-solid fa-building-columns text-[#5C514B] peer-checked:text-[#B91C1C] text-base" aria-hidden="true"></i>
                            <span class="text-xs font-bold text-[#1F1815] mt-1">Transfer</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="method" value="ewallet" class="peer sr-only">
                        <div class="border-2 border-[#E6DDD2] peer-checked:border-[#B91C1C] peer-checked:bg-[#FEF2F2] rounded-xl p-2.5 text-center hover:border-[#D6CBC0] transition min-h-[64px] flex flex-col items-center justify-center">
                            <i class="fa-solid fa-wallet text-[#5C514B] peer-checked:text-[#B91C1C] text-base" aria-hidden="true"></i>
                            <span class="text-xs font-bold text-[#1F1815] mt-1">E-Wallet</span>
                        </div>
                    </label>
                </div>
            </div>

            <div id="cashBox">
                <label for="paidAmt" class="text-xs text-[#5C514B] font-bold mb-1.5 block">Uang Diterima</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#5C514B] text-sm font-bold">Rp</span>
                    <input type="number" id="paidAmt" class="w-full pl-11 pr-3 py-3 border-2 border-[#E6DDD2] focus:border-[#B91C1C] rounded-xl text-xl font-extrabold text-[#1F1815] price-num" placeholder="0">
                </div>
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-1.5 mt-2.5">
                    <button type="button" class="qamt bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold py-2.5 rounded-lg min-h-[40px]" data-t="exact">Uang Pas</button>
                    <button type="button" class="qamt bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] text-xs font-bold py-2.5 rounded-lg min-h-[40px] price-num" data-t="add" data-v="5000">+5rb</button>
                    <button type="button" class="qamt bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] text-xs font-bold py-2.5 rounded-lg min-h-[40px] price-num" data-t="add" data-v="10000">+10rb</button>
                    <button type="button" class="qamt bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] text-xs font-bold py-2.5 rounded-lg min-h-[40px] price-num" data-t="add" data-v="20000">+20rb</button>
                    <button type="button" class="qamt bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] text-xs font-bold py-2.5 rounded-lg min-h-[40px] price-num" data-t="add" data-v="50000">+50rb</button>
                </div>
                <div id="changeBox" class="mt-3 rounded-xl p-3.5 flex items-center justify-between bg-emerald-50 border border-emerald-200">
                    <span id="changeLabel" class="text-sm font-bold text-emerald-800">Kembalian</span>
                    <span id="changeAmt" class="text-lg font-extrabold text-emerald-800 price-num">Rp 0</span>
                </div>
            </div>

            <div id="refBox" class="hidden">
                <label for="refNum" class="text-xs text-[#5C514B] font-bold mb-1.5 block">No. Referensi (opsional)</label>
                <input type="text" id="refNum" class="w-full border border-[#E6DDD2] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] rounded-xl py-2.5 px-3.5 text-sm font-medium min-h-[44px]" placeholder="Masukkan nomor referensi jika ada">
                <p class="text-xs text-[#5C514B] mt-2">Pastikan dana pembayaran non-tunai sudah masuk sebelum memproses.</p>
            </div>
        </div>

        <div class="p-5 border-t border-[#E6DDD2] bg-[#FAF7F2]">
            <button type="button" onclick="doProcess()" id="btnProcess" class="w-full bg-[#B91C1C] hover:bg-[#991B1B] text-white font-bold py-3.5 rounded-xl text-sm min-h-[48px] transition">
                Selesaikan Pembayaran
            </button>
        </div>
    </div>
</div>

{{-- ====== RECENT ORDERS MODAL ====== --}}
<div id="recentModal" role="dialog" aria-modal="true" aria-labelledby="recentModalTitle" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeRecent()" aria-hidden="true"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[calc(100%-2rem)] max-w-lg max-h-[82vh] bg-white rounded-2xl border border-[#E6DDD2] shadow-xl overflow-hidden flex flex-col">
        <div class="px-5 py-4 border-b border-[#E6DDD2] flex items-center justify-between bg-white">
            <h3 id="recentModalTitle" class="text-base font-bold text-[#1F1815]">Riwayat Pesanan Hari Ini</h3>
            <button type="button" onclick="closeRecent()" aria-label="Tutup riwayat pesanan" class="w-10 h-10 rounded-lg hover:bg-[#F4EFE6] text-[#1F1815] flex items-center justify-center">
                <i class="fa-solid fa-xmark text-base" aria-hidden="true"></i>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto" id="recentList">
            <div class="p-8 text-center text-sm text-[#5C514B]">Memuat riwayat pesanan...</div>
        </div>
    </div>
</div>

{{-- ====== SUCCESS MODAL ====== --}}
<div id="successModal" role="dialog" aria-modal="true" aria-labelledby="successModalTitle" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/50" aria-hidden="true"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[calc(100%-2rem)] max-w-sm bg-white rounded-2xl border border-[#E6DDD2] shadow-xl p-6 text-center">
        <div class="w-14 h-14 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-center mx-auto mb-4 text-emerald-700" aria-hidden="true">
            <i class="fa-solid fa-check text-2xl"></i>
        </div>
        <h3 id="successModalTitle" class="text-lg font-bold text-[#1F1815]">Transaksi Berhasil</h3>
        <p id="sOrderNum" class="text-xs font-mono font-semibold text-[#5C514B] mt-1"></p>
        <div class="bg-[#FAF7F2] border border-[#E6DDD2] rounded-xl p-4 mt-4 space-y-2 text-left text-sm">
            <div class="flex justify-between"><span class="text-[#5C514B]">Total</span><span id="sTotal" class="font-bold text-[#1F1815] price-num"></span></div>
            <div id="sChangeRow" class="flex justify-between hidden"><span class="text-[#5C514B]">Kembalian</span><span id="sChange" class="font-bold text-emerald-700 price-num"></span></div>
            <div class="flex justify-between"><span class="text-[#5C514B]">Metode</span><span id="sMethod" class="font-bold text-[#1F1815]"></span></div>
        </div>
        <div class="flex gap-2.5 mt-5">
            <a id="sReceipt" href="#" target="_blank" rel="noopener" class="flex-1 bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] font-bold py-3 rounded-xl text-sm text-center min-h-[46px] inline-flex items-center justify-center gap-1.5 transition">
                <i class="fa-solid fa-print text-xs" aria-hidden="true"></i>
                <span>Cetak Struk</span>
            </a>
            <button type="button" onclick="closeSuccess()" class="flex-1 bg-[#B91C1C] hover:bg-[#991B1B] text-white font-bold py-3 rounded-xl text-sm min-h-[46px] transition">
                Order Baru
            </button>
        </div>
    </div>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const TAX = {{ $taxRate }} / 100;
const ITEMS = @json($menuItemsJson);

let cart = [], catId = 'all', query = '';

function rp(n){ return 'Rp '+new Intl.NumberFormat('id-ID').format(Math.round(n)); }
function escapeHtml(s){ const d=document.createElement('div'); d.textContent=s; return d.innerHTML; }
function toast(m,t='success'){
    if (typeof Swal === 'undefined') return;
    Swal.fire({
        icon: t==='error'?'error':t==='info'?'info':'success',
        title: m,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
    });
}

function openMobileCart(){
    document.getElementById('cartPanel').classList.remove('translate-x-full');
    document.getElementById('cartOverlay').classList.remove('hidden');
}
function closeMobileCart(){
    document.getElementById('cartPanel').classList.add('translate-x-full');
    document.getElementById('cartOverlay').classList.add('hidden');
}

function render(){
    const g = document.getElementById('grid'), e = document.getElementById('empty');
    let f = ITEMS;
    if(catId!=='all') f = f.filter(i=>i.category_id==catId);
    if(query){ const q=query.toLowerCase(); f=f.filter(i=>i.name.toLowerCase().includes(q)||(i.category&&i.category.toLowerCase().includes(q))); }

    if(!f.length){ g.innerHTML=''; e.classList.remove('hidden'); return; }
    e.classList.add('hidden');

    g.innerHTML = f.map(item=>{
        const ci = cart.find(c=>c.id===item.id);
        const badge = ci ? `<span class="absolute top-2 right-2 min-w-[24px] h-6 px-1.5 bg-[#B91C1C] text-white rounded-md text-xs font-extrabold flex items-center justify-center price-num shadow-sm">${ci.qty}</span>` : '';
        const borderCls = ci ? 'border-[#B91C1C] ring-1 ring-[#B91C1C]/20' : 'border-[#E6DDD2] hover:border-[#B91C1C]/50';
        const img = item.image
            ? `<img src="${item.image}" alt="${escapeHtml(item.name)}" width="160" height="120" class="w-full h-full object-cover" loading="lazy">`
            : `<div class="w-full h-full bg-[#F4EFE6] flex items-center justify-center text-[#B8ABA0]" aria-hidden="true"><i class="fa-solid fa-utensils text-xl"></i></div>`;

        return `<button type="button" onclick="addItem(${item.id})"
            class="relative text-left bg-white border ${borderCls} rounded-xl overflow-hidden flex flex-col transition active:scale-[0.98]">
            ${badge}
            <div class="w-full aspect-[4/3] overflow-hidden bg-[#F4EFE6]">${img}</div>
            <div class="p-3 flex-1 flex flex-col justify-between w-full">
                <p class="text-xs font-bold text-[#1F1815] leading-snug line-clamp-2">${escapeHtml(item.name)}</p>
                <p class="text-xs font-extrabold text-[#B91C1C] mt-1.5 price-num">${item.formatted_price}</p>
            </div>
        </button>`;
    }).join('');
}

function addItem(id){
    const item = ITEMS.find(i=>i.id===id);
    if(!item) return;
    const ex = cart.find(c=>c.id===id);
    if(ex) ex.qty++; else cart.push({id:item.id, name:item.name, price:item.price, qty:1, image:item.image});
    updCart(); render();
}
function rmItem(id){ cart=cart.filter(c=>c.id!==id); updCart(); render(); }
function chgQty(id,d){
    const c=cart.find(x=>x.id===id); if(!c)return;
    c.qty+=d; if(c.qty<1){rmItem(id);return;} updCart(); render();
}
function clearCart(){
    if(!cart.length)return;
    Swal.fire({
        title:'Kosongkan keranjang?',
        text:'Semua item yang dipilih akan dihapus.',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#B91C1C',
        cancelButtonColor:'#5C514B',
        confirmButtonText:'Ya, Kosongkan',
        cancelButtonText:'Batal',
        reverseButtons:true,
    }).then(r=>{
        if(r.isConfirmed){cart=[];updCart();render();toast('Keranjang dikosongkan','info');}
    });
}

function sub(){ return cart.reduce((s,c)=>s+c.price*c.qty,0); }
function tax(){ return Math.round(sub()*TAX); }
function total(){ return sub()+tax(); }
function totalQty(){ return cart.reduce((s,c)=>s+c.qty,0); }

function updCart(){
    const list=document.getElementById('cartList'), empty=document.getElementById('cartEmpty');
    const btn=document.getElementById('btnPay'), clr=document.getElementById('btnClear'), badge=document.getElementById('cartBadge');

    const qty = totalQty();
    badge.textContent = qty;
    document.getElementById('mobileCartCount').textContent = qty + ' item';
    document.getElementById('mobileCartTotal').textContent = rp(total());

    if(!cart.length){
        list.classList.add('hidden'); empty.classList.remove('hidden');
        btn.disabled=true; clr.classList.add('hidden');
    } else {
        empty.classList.add('hidden'); list.classList.remove('hidden');
        btn.disabled=false; clr.classList.remove('hidden');
    }

    list.innerHTML = cart.map(c=>{
        const thumb = c.image
            ? `<img src="${c.image}" alt="" width="40" height="40" class="w-10 h-10 rounded-lg object-cover border border-[#E6DDD2] shrink-0">`
            : `<div class="w-10 h-10 rounded-lg bg-[#F4EFE6] flex items-center justify-center text-[#B8ABA0] shrink-0" aria-hidden="true"><i class="fa-solid fa-utensils text-xs"></i></div>`;
        return `<div class="px-4 py-3 flex gap-2.5 items-center hover:bg-[#FAF7F2]/60">
            ${thumb}
            <div class="flex-1 min-w-0">
                <p class="text-xs font-bold text-[#1F1815] truncate">${escapeHtml(c.name)}</p>
                <p class="text-xs text-[#5C514B] price-num">${rp(c.price)}</p>
            </div>
            <div class="flex items-center gap-1 bg-[#FAF7F2] border border-[#E6DDD2] rounded-lg p-0.5">
                <button type="button" onclick="chgQty(${c.id},-1)" aria-label="Kurangi ${escapeHtml(c.name)}" class="w-8 h-8 rounded-md bg-white hover:bg-[#FEF2F2] text-[#B91C1C] flex items-center justify-center text-xs border border-[#E6DDD2]">
                    <i class="fa-solid ${c.qty===1?'fa-trash-can':'fa-minus'}" aria-hidden="true"></i>
                </button>
                <span class="w-6 text-center text-xs font-bold text-[#1F1815] price-num">${c.qty}</span>
                <button type="button" onclick="chgQty(${c.id},1)" aria-label="Tambah ${escapeHtml(c.name)}" class="w-8 h-8 rounded-md bg-[#B91C1C] text-white flex items-center justify-center text-xs">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </button>
            </div>
            <span class="text-xs font-bold text-[#1F1815] w-20 text-right price-num shrink-0">${rp(c.price*c.qty)}</span>
        </div>`;
    }).join('');

    document.getElementById('dSubtotal').textContent = rp(sub());
    document.getElementById('dTax').textContent = rp(tax());
    document.getElementById('dTotal').textContent = rp(total());
}

document.querySelectorAll('.cat').forEach(b=>{
    b.onclick=()=>{
        document.querySelectorAll('.cat').forEach(x=>{
            x.classList.remove('active');
            x.setAttribute('aria-pressed', 'false');
        });
        b.classList.add('active');
        b.setAttribute('aria-pressed', 'true');
        catId=b.dataset.id; render();
    };
});

const si=document.getElementById('search'), cb=document.getElementById('clearSearch');
let st;
si.addEventListener('input',()=>{clearTimeout(st);st=setTimeout(()=>{query=si.value.trim();cb.classList.toggle('hidden',!query);render();},150);});
cb.onclick=()=>{si.value='';query='';cb.classList.add('hidden');render();si.focus();};

function openPay(){
    if(!cart.length) return;
    closeMobileCart();
    document.getElementById('payModal').classList.remove('hidden');
    document.getElementById('payTotal').textContent = rp(total());
    document.getElementById('paidAmt').value = total();
    document.querySelector('input[name=method][value=cash]').checked = true;
    togMethod(); calcChange();
    setTimeout(()=>document.getElementById('paidAmt').select(), 50);
}
function closePay(){ document.getElementById('payModal').classList.add('hidden'); }

document.querySelectorAll('input[name=method]').forEach(r=>r.onchange=togMethod);
function togMethod(){
    const m = document.querySelector('input[name=method]:checked').value;
    document.getElementById('cashBox').classList.toggle('hidden', m!=='cash');
    document.getElementById('refBox').classList.toggle('hidden', m==='cash');
}

document.querySelectorAll('.qamt').forEach(b=>{
    b.onclick=()=>{
        const inp=document.getElementById('paidAmt'), t=total();
        if(b.dataset.t==='exact') inp.value=t;
        else inp.value=t+parseInt(b.dataset.v, 10);
        calcChange();
    };
});

document.getElementById('paidAmt').addEventListener('input', calcChange);
function calcChange(){
    const paid=parseFloat(document.getElementById('paidAmt').value)||0;
    const ch=paid-total();
    const lbl=document.getElementById('changeLabel'), amt=document.getElementById('changeAmt'), box=document.getElementById('changeBox');
    if(ch>=0){
        box.className='mt-3 rounded-xl p-3.5 flex items-center justify-between bg-emerald-50 border border-emerald-200';
        lbl.textContent='Kembalian'; lbl.className='text-sm font-bold text-emerald-800';
        amt.textContent=rp(ch); amt.className='text-lg font-extrabold text-emerald-800 price-num';
    } else {
        box.className='mt-3 rounded-xl p-3.5 flex items-center justify-between bg-[#FEF2F2] border border-[#FECACA]';
        lbl.textContent='Kurang'; lbl.className='text-sm font-bold text-[#B91C1C]';
        amt.textContent='-'+rp(Math.abs(ch)); amt.className='text-lg font-extrabold text-[#B91C1C] price-num';
    }
}

let busy=false;
async function doProcess(){
    if(busy||!cart.length)return;
    const method=document.querySelector('input[name=method]:checked').value;
    const paid=parseFloat(document.getElementById('paidAmt').value)||0;
    if(method==='cash'&&paid<total()){toast('Nominal uang diterima masih kurang','error');return;}

    busy=true;
    const btn=document.getElementById('btnProcess');
    btn.textContent='Memproses transaksi...'; btn.disabled=true;

    try{
        const res=await fetch('{{ route("admin.pos.process") }}',{
            method:'POST',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
            body:JSON.stringify({
                table_id:document.getElementById('table').value,
                customer_name:document.getElementById('customer').value||'Walk-in',
                items:cart.map(c=>({menu_item_id:c.id,quantity:c.qty,notes:''})),
                payment_method:method,paid_amount:paid,notes:''
            })
        });
        const d=await res.json();
        if(d.success){
            closePay();
            document.getElementById('sOrderNum').textContent=d.order.order_number;
            document.getElementById('sTotal').textContent=d.order.formatted_total;
            document.getElementById('sMethod').textContent=d.payment.method;
            document.getElementById('sReceipt').href=d.receipt_url;
            if(d.order.change>0){document.getElementById('sChange').textContent=d.order.formatted_change;document.getElementById('sChangeRow').classList.remove('hidden');}
            else{document.getElementById('sChangeRow').classList.add('hidden');}
            document.getElementById('successModal').classList.remove('hidden');
            cart=[];updCart();render();
        } else { toast(d.message||'Transaksi gagal','error'); }
    }catch(e){console.error(e);toast('Koneksi jaringan terganggu','error');}
    finally{busy=false;btn.textContent='Selesaikan Pembayaran';btn.disabled=false;}
}
function closeSuccess(){document.getElementById('successModal').classList.add('hidden');document.getElementById('customer').value='Walk-in';}

async function loadRecent(){
    document.getElementById('recentModal').classList.remove('hidden');
    const el=document.getElementById('recentList');
    el.innerHTML='<div class="p-8 text-center text-sm text-[#5C514B]">Memuat riwayat pesanan...</div>';
    try{
        const r=await fetch('{{ route("admin.pos.recent") }}');
        const d=await r.json();
        if(!d.orders.length){el.innerHTML='<div class="p-10 text-center text-[#5C514B]"><p class="text-sm font-bold text-[#1F1815]">Belum ada pesanan hari ini</p><p class="text-xs mt-1">Transaksi POS yang selesai akan tampil di sini.</p></div>';return;}
        const sc={pending:'bg-[#FFFBEB] text-[#92400E]',confirmed:'bg-blue-50 text-blue-800',preparing:'bg-orange-50 text-orange-800',ready:'bg-emerald-50 text-emerald-800',served:'bg-indigo-50 text-indigo-800',completed:'bg-[#F4EFE6] text-[#1F1815]',cancelled:'bg-[#FEF2F2] text-[#B91C1C]'};
        const sl={pending:'Menunggu',confirmed:'Dikonfirmasi',preparing:'Diproses',ready:'Siap',served:'Disajikan',completed:'Selesai',cancelled:'Batal'};
        el.innerHTML='<div class="divide-y divide-[#F4EFE6]">'+d.orders.map(o=>`
            <div class="px-5 py-3.5 flex items-center gap-3 hover:bg-[#FAF7F2]">
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-1.5 mb-0.5">
                        <span class="font-mono text-xs font-bold text-[#1F1815]">${escapeHtml(o.order_number)}</span>
                        <span class="px-2 py-0.5 text-[11px] font-bold rounded ${sc[o.status]||'bg-[#F4EFE6] text-[#1F1815]'}">${sl[o.status]||o.status}</span>
                        <span class="px-2 py-0.5 text-[11px] font-bold rounded ${o.payment_status==='paid'?'bg-emerald-50 text-emerald-800':'bg-[#FEF2F2] text-[#B91C1C]'}">${o.payment_status==='paid'?'Lunas':'Belum'}</span>
                    </div>
                    <p class="text-xs text-[#5C514B]">${escapeHtml(o.table)} &middot; ${escapeHtml(o.customer_name)} &middot; ${o.items_count} item &middot; ${o.time}</p>
                </div>
                <div class="text-right shrink-0">
                    <p class="text-sm font-bold text-[#1F1815] price-num">${o.formatted_total}</p>
                    ${o.receipt_url?`<a href="${o.receipt_url}" target="_blank" rel="noopener" class="text-xs text-[#B91C1C] font-bold hover:underline">Cetak Struk</a>`:''}
                </div>
            </div>`).join('')+'</div>';
    }catch{el.innerHTML='<div class="p-8 text-center text-[#B91C1C]"><p class="text-sm font-bold">Gagal memuat riwayat</p><p class="text-xs text-[#5C514B] mt-1">Periksa koneksi lalu coba lagi.</p></div>';}
}
function closeRecent(){document.getElementById('recentModal').classList.add('hidden');}

document.addEventListener('keydown',e=>{
    if(e.key==='F2'){e.preventDefault();si.focus();}
    if(e.key==='F9'){e.preventDefault();if(cart.length)openPay();}
    if(e.key==='Escape'){closePay();closeRecent();closeSuccess();closeMobileCart();}
    if(e.key==='F12'){e.preventDefault();loadRecent();}
});

render(); updCart();
</script>
</body>
</html>
