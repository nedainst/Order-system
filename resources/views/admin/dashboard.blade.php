@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
{{-- Unpaid Alert Strip (only shown when action is needed) --}}
@if($stats['unpaid_orders'] > 0)
<div class="mb-5 bg-[#FEF2F2] border border-[#FECACA] rounded-xl px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-lg bg-[#B91C1C] text-white flex items-center justify-center shrink-0" aria-hidden="true">
            <i class="fas fa-exclamation-triangle text-sm"></i>
        </div>
        <div>
            <p class="text-sm font-bold text-[#991B1B]">{{ $stats['unpaid_orders'] }} pesanan menunggu pembayaran</p>
            <p class="text-xs text-[#5C514B]">Segera konfirmasi atau proses di halaman pembayaran.</p>
        </div>
    </div>
    <a href="{{ route('admin.payments.index') }}?status=pending"
        class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs font-bold min-h-[40px] shrink-0 transition">
        Periksa Pembayaran
    </a>
</div>
@endif

{{-- Compact Operational Summary Strip --}}
<section aria-label="Ringkasan hari ini" class="bg-white rounded-2xl border border-[#E6DDD2] mb-6 overflow-hidden">
    <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 divide-x divide-[#E6DDD2]">
        <div class="p-4 sm:p-5">
            <p class="text-xs font-semibold text-[#5C514B]">Pesanan Aktif</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#B91C1C] mt-1 price-num">{{ $stats['pending_orders'] }}</p>
            <p class="text-xs text-[#5C514B] mt-1">dari <span class="font-semibold text-[#1F1815] price-num">{{ $stats['total_orders_today'] }}</span> total hari ini</p>
        </div>

        <div class="p-4 sm:p-5">
            <p class="text-xs font-semibold text-[#5C514B]">Pendapatan Hari Ini</p>
            <p class="text-xl sm:text-2xl font-extrabold text-[#1F1815] mt-1 price-num truncate">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
            <p class="text-xs text-emerald-800 font-medium mt-1 price-num">Terbayar: Rp {{ number_format($stats['paid_today'], 0, ',', '.') }}</p>
        </div>

        <div class="p-4 sm:p-5">
            <p class="text-xs font-semibold text-[#5C514B]">Meja Terisi</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#1F1815] mt-1 price-num">
                {{ $stats['occupied_tables'] }}<span class="text-base font-semibold text-[#5C514B]">/{{ $stats['total_tables'] }}</span>
            </p>
            <p class="text-xs text-[#5C514B] mt-1">
                <a href="{{ route('admin.tables.index') }}" class="font-semibold text-[#B91C1C] hover:underline">Kelola meja</a>
            </p>
        </div>

        <div class="p-4 sm:p-5">
            <p class="text-xs font-semibold text-[#5C514B]">Menu Tersedia</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-[#1F1815] mt-1 price-num">{{ $stats['total_menu_items'] }}</p>
            <p class="text-xs text-[#5C514B] mt-1">
                <a href="{{ route('admin.menu-items.index') }}" class="font-semibold text-[#B91C1C] hover:underline">Atur katalog</a>
            </p>
        </div>
    </div>
</section>

{{-- Primary Focal Point: Active Orders Queue --}}
<section aria-labelledby="active-orders-heading" class="bg-white rounded-2xl border border-[#E6DDD2] mb-6 overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E6DDD2] flex flex-wrap items-center justify-between gap-3 bg-[#FAF7F2]">
        <div class="flex items-center gap-2.5">
            <h2 id="active-orders-heading" class="text-base font-bold text-[#1F1815]">Antrean Pesanan Aktif</h2>
            <span id="pending-badge" class="bg-[#B91C1C] text-white text-xs font-bold px-2.5 py-0.5 rounded-md price-num">{{ $pendingOrders->count() }}</span>
        </div>
        <div class="flex items-center gap-3 text-xs text-[#5C514B]">
            <span class="inline-flex items-center gap-1.5 font-medium">
                <span class="w-2 h-2 rounded-full bg-emerald-700" aria-hidden="true"></span>
                <span>Pembaruan otomatis aktif</span>
            </span>
            <a href="{{ route('admin.pos.index') }}" class="inline-flex items-center gap-1.5 font-bold text-[#B91C1C] hover:underline">
                <i class="fas fa-plus text-[10px]" aria-hidden="true"></i>
                <span>Order POS</span>
            </a>
        </div>
    </div>

    <div id="pending-orders" class="p-4 sm:p-5">
        @if($pendingOrders->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($pendingOrders as $order)
                <article class="bg-[#FAF7F2] rounded-xl border border-[#E6DDD2] p-4 flex flex-col justify-between gap-3" id="order-{{ $order->id }}">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-mono font-bold text-sm text-[#1F1815] hover:text-[#B91C1C] hover:underline">{{ $order->order_number }}</a>
                                    {!! $order->status_badge !!}
                                </div>
                                <p class="text-xs text-[#5C514B] mt-1 font-medium">
                                    <span class="font-bold text-[#1F1815]">{{ $order->table->name }}</span>
                                    @if($order->customer_name)
                                        <span class="mx-1">&middot;</span>{{ $order->customer_name }}
                                    @endif
                                    <span class="mx-1">&middot;</span>{{ $order->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <span class="font-extrabold text-sm text-[#1F1815] shrink-0 price-num">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 mt-2.5">
                            {!! $order->payment_status_badge !!}
                            @if($order->payment_method)
                            <span class="text-xs font-medium text-[#5C514B]">
                                @switch($order->payment_method)
                                    @case('cash') Tunai @break
                                    @case('qris') QRIS @break
                                    @case('transfer') Transfer @break
                                    @case('ewallet') E-Wallet @break
                                @endswitch
                            </span>
                            @endif
                        </div>

                        <ul class="mt-3 pt-3 receipt-divider space-y-1">
                            @foreach($order->items as $item)
                            <li class="text-xs text-[#1F1815] flex items-center justify-between gap-2">
                                <span><strong class="price-num">{{ $item->quantity }}x</strong> {{ $item->menuItem->name }}</span>
                            </li>
                            @endforeach
                        </ul>

                        @if($order->notes)
                        <p class="text-xs text-[#92400E] bg-[#FFFBEB] border border-[#FDE68A] px-3 py-2 rounded-lg mt-3">
                            <strong>Catatan:</strong> {{ $order->notes }}
                        </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-2 pt-3 receipt-divider">
                        @if($order->status === 'pending')
                            <button type="button" onclick="updateStatus({{ $order->id }}, 'confirmed', this)"
                                class="flex-1 bg-[#B91C1C] hover:bg-[#991B1B] text-white px-3.5 py-2.5 rounded-lg text-xs font-bold min-h-[44px] transition">
                                Konfirmasi Pesanan
                            </button>
                            <button type="button" onclick="updateStatus({{ $order->id }}, 'cancelled', this)"
                                class="bg-white hover:bg-[#FEF2F2] text-[#B91C1C] border border-[#FECACA] px-3.5 py-2.5 rounded-lg text-xs font-bold min-h-[44px] transition">
                                Tolak
                            </button>
                        @elseif($order->status === 'confirmed')
                            <button type="button" onclick="updateStatus({{ $order->id }}, 'preparing', this)"
                                class="flex-1 bg-[#B91C1C] hover:bg-[#991B1B] text-white px-3.5 py-2.5 rounded-lg text-xs font-bold min-h-[44px] transition">
                                Mulai Masak
                            </button>
                        @elseif($order->status === 'preparing')
                            <button type="button" onclick="updateStatus({{ $order->id }}, 'ready', this)"
                                class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white px-3.5 py-2.5 rounded-lg text-xs font-bold min-h-[44px] transition">
                                Tandai Siap Saji
                            </button>
                        @elseif($order->status === 'ready')
                            <button type="button" onclick="updateStatus({{ $order->id }}, 'served', this)"
                                class="flex-1 bg-[#1F1815] hover:bg-[#3A2E29] text-white px-3.5 py-2.5 rounded-lg text-xs font-bold min-h-[44px] transition">
                                Tandai Disajikan
                            </button>
                        @elseif($order->status === 'served')
                            <button type="button" onclick="updateStatus({{ $order->id }}, 'completed', this)"
                                class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white px-3.5 py-2.5 rounded-lg text-xs font-bold min-h-[44px] transition">
                                Selesaikan Pesanan
                            </button>
                        @endif
                    </div>
                </article>
                @endforeach
            </div>
        @else
            <div class="py-10 text-center">
                <div class="w-12 h-12 bg-[#FAF7F2] border border-[#E6DDD2] rounded-xl flex items-center justify-center mx-auto mb-3 text-[#5C514B]" aria-hidden="true">
                    <i class="fa-solid fa-check text-lg"></i>
                </div>
                <p class="text-sm font-bold text-[#1F1815]">Semua pesanan sudah tertangani</p>
                <p class="text-xs text-[#5C514B] mt-1">Pesanan baru dari QR meja atau POS akan muncul di sini otomatis.</p>
            </div>
        @endif
    </div>
</section>

{{-- Recent Orders Table --}}
<section aria-labelledby="recent-orders-heading" class="bg-white rounded-2xl border border-[#E6DDD2] overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E6DDD2] flex items-center justify-between gap-3">
        <h2 id="recent-orders-heading" class="text-base font-bold text-[#1F1815]">Riwayat Pesanan Terbaru</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#B91C1C] hover:underline py-1">Lihat Semua Pesanan</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#FAF7F2] border-b border-[#E6DDD2]">
                    <th class="px-5 py-3 text-left text-xs font-bold text-[#5C514B]">No. Pesanan</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-[#5C514B]">Meja</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-[#5C514B]">Item</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-[#5C514B]">Total</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-[#5C514B]">Status</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-[#5C514B]">Pembayaran</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-[#5C514B]">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F4EFE6]">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-[#FAF7F2]/70 transition">
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs font-bold text-[#B91C1C] hover:underline">{{ $order->order_number }}</a>
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap font-medium text-[#1F1815]">{{ $order->table->name }}</td>
                    <td class="px-5 py-3.5 text-center price-num">
                        <span class="inline-flex items-center justify-center bg-[#F4EFE6] text-[#1F1815] text-xs font-bold px-2 py-0.5 rounded-md min-w-[28px]">{{ $order->items->count() }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-right font-bold text-[#1F1815] whitespace-nowrap price-num">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="px-5 py-3.5 text-center whitespace-nowrap">{!! $order->status_badge !!}</td>
                    <td class="px-5 py-3.5 text-center whitespace-nowrap">{!! $order->payment_status_badge !!}</td>
                    <td class="px-5 py-3.5 text-right text-xs text-[#5C514B] whitespace-nowrap">{{ $order->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-10 text-center text-sm text-[#5C514B]">Belum ada pesanan masuk hari ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@push('scripts')
<script>
    const notificationSound = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdW+Kj4CAaFZYZ3aDiYJ6bmRic3qFh4N+eXZ5foKEg4F/fn+AgYKCgYB/f4CAgYGBgIB/gICAgICAgIB/gICAgIAAAAA=');

    async function updateStatus(orderId, status, btnEl) {
        const originalText = btnEl ? btnEl.textContent : '';
        if (btnEl) {
            btnEl.disabled = true;
            btnEl.textContent = 'Menyimpan...';
        }
        try {
            const response = await fetch(`/admin/orders/${orderId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ status }),
            });

            const data = await response.json();
            if (data.success) {
                location.reload();
                return;
            }
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'error', title: 'Gagal memperbarui status', text: data.message || 'Silakan coba lagi.', confirmButtonColor: '#B91C1C' });
            }
        } catch (error) {
            console.error('Error updating status:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'error', title: 'Koneksi terganggu', text: 'Gagal menghubungi server.', confirmButtonColor: '#B91C1C' });
            }
        }
        if (btnEl) {
            btnEl.disabled = false;
            btnEl.textContent = originalText;
        }
    }

    if (window.Echo) {
        window.Echo.channel('admin.orders')
            .listen('.order.new', (e) => {
                notificationSound.play().catch(() => {});
                if (Notification.permission === 'granted') {
                    new Notification('Pesanan Baru', {
                        body: `Pesanan #${e.order_number} dari ${e.customer_name} - Meja ${e.table_number}`,
                        icon: '/favicon.ico',
                    });
                }
                location.reload();
            })
            .listen('.order.updated', () => location.reload())
            .listen('.payment.received', () => location.reload());
    } else {
        let lastCheck = '{{ now()->toDateTimeString() }}';
        setInterval(async () => {
            try {
                const response = await fetch(`/admin/orders/new?last_check=${encodeURIComponent(lastCheck)}`);
                const data = await response.json();
                if (data.orders && data.orders.length > 0) {
                    notificationSound.play().catch(() => {});
                    location.reload();
                }
                lastCheck = data.timestamp;
            } catch (error) {
                console.error('Polling error:', error);
            }
        }, 5000);
    }

    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }
</script>
@endpush
@endsection
