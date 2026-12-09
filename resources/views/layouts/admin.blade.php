<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - {{ \App\Models\SiteSetting::get('site_name', 'Warung Order') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar-link {
            transition: background-color 0.15s ease, color 0.15s ease;
            border-radius: 0.625rem;
            min-height: 44px;
        }
        .sidebar-link:hover {
            background-color: #F4EFE6;
            color: #1F1815;
        }
        .sidebar-link.active {
            background-color: #FEF2F2;
            color: #B91C1C;
            font-weight: 700;
            box-shadow: inset 3px 0 0 0 #B91C1C;
        }
        .sidebar-link.active i {
            color: #B91C1C;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FAF7F2] text-[#1F1815] antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar Navigation --}}
        <aside id="sidebar" aria-label="Navigasi Admin"
            class="w-64 bg-white border-r border-[#E6DDD2] fixed inset-y-0 left-0 z-30 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 flex flex-col">
            {{-- Brand --}}
            <div class="px-5 h-16 border-b border-[#E6DDD2] flex items-center justify-between gap-2 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-[#B91C1C] text-white flex items-center justify-center shrink-0" aria-hidden="true">
                        <i class="fas fa-utensils text-sm"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-sm font-extrabold text-[#1F1815] truncate leading-tight">{{ \App\Models\SiteSetting::get('site_name', 'Warung Order') }}</span>
                        <span class="block text-[11px] font-medium text-[#5C514B]">Panel Operasional</span>
                    </div>
                </a>
                <button type="button" onclick="closeSidebar()" aria-label="Tutup menu navigasi"
                    class="lg:hidden w-10 h-10 rounded-lg text-[#5C514B] hover:bg-[#F4EFE6] flex items-center justify-center">
                    <i class="fas fa-times text-base" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Nav Groups --}}
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
                {{-- Primary POS Action --}}
                <div>
                    <a href="{{ route('admin.pos.index') }}"
                        class="flex items-center justify-between gap-2 px-4 py-3 rounded-xl font-bold text-sm bg-[#B91C1C] hover:bg-[#991B1B] active:bg-[#7F1D1D] text-white transition min-h-[46px]">
                        <span class="flex items-center gap-2.5">
                            <i class="fas fa-cash-register w-4 text-center" aria-hidden="true"></i>
                            <span>Buka POS Kasir</span>
                        </span>
                        <i class="fas fa-external-link-alt text-[11px] opacity-80" aria-hidden="true"></i>
                    </a>
                </div>

                {{-- Operasional --}}
                <div>
                    <p class="px-3 mb-1.5 text-[11px] font-bold uppercase tracking-wider text-[#5C514B]">Operasional</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-[#1F1815] {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                            <i class="fas fa-th-large w-4 text-center text-[#5C514B]" aria-hidden="true"></i>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-[#1F1815] {{ request()->routeIs('admin.orders.*') && !request()->routeIs('admin.orders.report') ? 'active' : '' }}" @if(request()->routeIs('admin.orders.*') && !request()->routeIs('admin.orders.report')) aria-current="page" @endif>
                            <i class="fas fa-receipt w-4 text-center text-[#5C514B]" aria-hidden="true"></i>
                            <span>Pesanan</span>
                            @php $pendingCount = \App\Models\Order::whereIn('status', ['pending'])->count(); @endphp
                            @if($pendingCount > 0)
                                <span class="ml-auto bg-[#B91C1C] text-white text-xs font-bold px-2 py-0.5 rounded-md price-num">{{ $pendingCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.payments.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-[#1F1815] {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" @if(request()->routeIs('admin.payments.*')) aria-current="page" @endif>
                            <i class="fas fa-credit-card w-4 text-center text-[#5C514B]" aria-hidden="true"></i>
                            <span>Pembayaran</span>
                            @php $unpaidCount = \App\Models\Payment::where('status', 'pending')->count(); @endphp
                            @if($unpaidCount > 0)
                                <span class="ml-auto bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A] text-xs font-bold px-2 py-0.5 rounded-md price-num">{{ $unpaidCount }}</span>
                            @endif
                        </a>
                    </div>
                </div>

                {{-- Katalog & Meja --}}
                <div>
                    <p class="px-3 mb-1.5 text-[11px] font-bold uppercase tracking-wider text-[#5C514B]">Katalog &amp; Meja</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.categories.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-[#1F1815] {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif>
                            <i class="fas fa-tags w-4 text-center text-[#5C514B]" aria-hidden="true"></i>
                            <span>Kategori</span>
                        </a>
                        <a href="{{ route('admin.menu-items.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-[#1F1815] {{ request()->routeIs('admin.menu-items.*') ? 'active' : '' }}" @if(request()->routeIs('admin.menu-items.*')) aria-current="page" @endif>
                            <i class="fas fa-utensils w-4 text-center text-[#5C514B]" aria-hidden="true"></i>
                            <span>Menu</span>
                        </a>
                        <a href="{{ route('admin.tables.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-[#1F1815] {{ request()->routeIs('admin.tables.*') ? 'active' : '' }}" @if(request()->routeIs('admin.tables.*')) aria-current="page" @endif>
                            <i class="fas fa-chair w-4 text-center text-[#5C514B]" aria-hidden="true"></i>
                            <span>Meja &amp; QR</span>
                        </a>
                    </div>
                </div>

                {{-- Laporan & Sistem --}}
                <div>
                    <p class="px-3 mb-1.5 text-[11px] font-bold uppercase tracking-wider text-[#5C514B]">Laporan &amp; Sistem</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.orders.report') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-[#1F1815] {{ request()->routeIs('admin.orders.report') ? 'active' : '' }}" @if(request()->routeIs('admin.orders.report')) aria-current="page" @endif>
                            <i class="fas fa-chart-bar w-4 text-center text-[#5C514B]" aria-hidden="true"></i>
                            <span>Laporan</span>
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-[#1F1815] {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" @if(request()->routeIs('admin.settings.*')) aria-current="page" @endif>
                            <i class="fas fa-cog w-4 text-center text-[#5C514B]" aria-hidden="true"></i>
                            <span>Pengaturan</span>
                        </a>
                    </div>
                </div>
            </nav>

            {{-- Footer / Logout --}}
            <div class="p-3 border-t border-[#E6DDD2] shrink-0">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link flex items-center gap-3 px-3 py-2.5 text-sm font-semibold text-[#5C514B] hover:text-[#B91C1C] hover:bg-[#FEF2F2] w-full text-left">
                        <i class="fas fa-sign-out-alt w-4 text-center" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Shell --}}
        <div class="flex-1 flex flex-col min-w-0 lg:ml-64">
            {{-- Top Bar --}}
            <header class="bg-white border-b border-[#E6DDD2] px-4 sm:px-6 h-16 flex items-center justify-between gap-4 sticky top-0 z-20">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="sidebar-toggle" aria-expanded="false" aria-controls="sidebar"
                        class="lg:hidden inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-[#E6DDD2] bg-[#FAF7F2] hover:bg-[#F4EFE6] text-sm font-semibold text-[#1F1815] min-h-[44px]">
                        <i class="fas fa-bars text-sm" aria-hidden="true"></i>
                        <span>Menu</span>
                    </button>
                    <h1 class="text-lg sm:text-xl font-bold text-[#1F1815] truncate">@yield('header', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"
                        class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-[#5C514B] hover:text-[#1F1815] px-3 py-2 rounded-lg hover:bg-[#F4EFE6] min-h-[40px] transition">
                        <i class="fas fa-store text-xs" aria-hidden="true"></i>
                        <span>Halaman Depan</span>
                    </a>
                    <div class="inline-flex items-center gap-2 bg-[#FAF7F2] border border-[#E6DDD2] px-3 py-1.5 rounded-lg text-xs font-semibold text-[#1F1815]">
                        <span class="w-6 h-6 rounded-md bg-[#B91C1C] text-white flex items-center justify-center text-[11px] font-bold" aria-hidden="true">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile Sidebar Overlay --}}
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden" onclick="closeSidebar()" aria-hidden="true"></div>

    <script>
        const sidebarEl = document.getElementById('sidebar');
        const overlayEl = document.getElementById('sidebar-overlay');
        const toggleBtn = document.getElementById('sidebar-toggle');

        function openSidebar() {
            sidebarEl.classList.remove('-translate-x-full');
            overlayEl.classList.remove('hidden');
            toggleBtn?.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebarEl.classList.add('-translate-x-full');
            overlayEl.classList.add('hidden');
            toggleBtn?.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        function toggleSidebar() {
            if (sidebarEl.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        }

        toggleBtn?.addEventListener('click', toggleSidebar);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !sidebarEl.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                closeSidebar();
                toggleBtn?.focus();
            }
        });

        window.addEventListener('DOMContentLoaded', () => {
            if (typeof Swal === 'undefined') return;
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('success')),
                    confirmButtonColor: '#B91C1C',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end',
                });
            @endif
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: @json(session('error')),
                    confirmButtonColor: '#B91C1C',
                });
            @endif
            @if(session('warning'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: @json(session('warning')),
                    confirmButtonColor: '#B91C1C',
                });
            @endif
            @if(session('info'))
                Swal.fire({
                    icon: 'info',
                    title: 'Informasi',
                    text: @json(session('info')),
                    confirmButtonColor: '#B91C1C',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end',
                });
            @endif
        });

        function confirmDelete(formEl, message = 'Data yang dihapus tidak bisa dikembalikan.') {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#B91C1C',
                cancelButtonColor: '#5C514B',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) formEl.submit();
            });
            return false;
        }

        function confirmAction(formEl, title, message, btnText = 'Ya, Lanjutkan', btnColor = '#B91C1C') {
            Swal.fire({
                title: title,
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: btnColor,
                cancelButtonColor: '#5C514B',
                confirmButtonText: btnText,
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) formEl.submit();
            });
            return false;
        }
    </script>
    @stack('scripts')
</body>
</html>
