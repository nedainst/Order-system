@extends('layouts.customer')

@section('title', 'Lacak Pesanan #' . $order->order_number)

@section('content')
<div class="min-h-screen bg-[#FAF7F2]">
    {{-- Header --}}
    <header class="bg-white border-b border-[#E6DDD2] sticky top-0 z-20">
        <div class="max-w-2xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                @if(isset($settings['site_logo']) && $settings['site_logo'])
                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Warung Order' }}" width="40" height="40" class="w-10 h-10 rounded-xl object-cover border border-[#E6DDD2] shrink-0">
                @else
                    <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center shrink-0" aria-hidden="true">
                        <i class="fas fa-utensils text-base"></i>
                    </div>
                @endif
                <div class="min-w-0">
                    <h1 class="font-bold text-base text-[#1F1815] truncate leading-tight">Lacak Pesanan</h1>
                    <p class="text-xs text-[#5C514B] truncate">{{ $settings['site_name'] ?? 'Warung Order' }}</p>
                </div>
            </div>
            <a href="{{ route('menu.show', $order->table_id) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1F1815] bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] px-3.5 py-2 rounded-lg min-h-[44px] transition">
                <i class="fas fa-plus text-[11px] text-primary" aria-hidden="true"></i>
                <span>Pesan Lagi</span>
            </a>
        </div>
    </header>

    <main class="max-w-2xl mx-auto px-4 py-6 space-y-5 pb-12">
        {{-- Order Info Card --}}
        <section class="bg-white rounded-2xl border border-[#E6DDD2] p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <p class="text-xs font-medium text-[#5C514B]">Nomor Pesanan</p>
                    <p class="font-mono font-bold text-base text-[#1F1815] mt-0.5">{{ $order->order_number }}</p>
                </div>
                <div>{!! $order->status_badge !!}</div>
            </div>

            <dl class="grid grid-cols-2 gap-4 text-sm pt-4 receipt-divider">
                <div>
                    <dt class="text-xs text-[#5C514B]">Meja</dt>
                    <dd class="font-semibold text-[#1F1815] mt-0.5">{{ $order->table->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#5C514B]">Waktu Pesan</dt>
                    <dd class="font-semibold text-[#1F1815] mt-0.5 price-num">{{ $order->created_at->format('H:i, d M Y') }}</dd>
                </div>
                @if($order->customer_name)
                <div>
                    <dt class="text-xs text-[#5C514B]">Nama Pemesan</dt>
                    <dd class="font-semibold text-[#1F1815] mt-0.5">{{ $order->customer_name }}</dd>
                </div>
                @endif
                <div>
                    <dt class="text-xs text-[#5C514B]">Status Bayar</dt>
                    <dd class="mt-1">{!! $order->payment_status_badge !!}</dd>
                </div>
            </dl>
        </section>

        {{-- Order Status Timeline --}}
        <section class="bg-white rounded-2xl border border-[#E6DDD2] p-5 sm:p-6" aria-labelledby="timeline-heading">
            <div class="flex items-center justify-between gap-2 mb-5">
                <h2 id="timeline-heading" class="font-bold text-base text-[#1F1815]">Progres Pesanan</h2>
                <span class="text-xs font-medium text-[#5C514B]">Otomatis diperbarui</span>
            </div>

            @php
                $statuses = [
                    'pending' => 'Menunggu Konfirmasi',
                    'confirmed' => 'Dikonfirmasi Dapur',
                    'preparing' => 'Sedang Dimasak',
                    'ready' => 'Siap Disajikan',
                    'served' => 'Sudah Disajikan',
                    'completed' => 'Selesai',
                ];
                $statusKeys = array_keys($statuses);
                $currentIndex = array_search($order->status, $statusKeys);
                $icons = [
                    'pending' => 'clock',
                    'confirmed' => 'check',
                    'preparing' => 'fire',
                    'ready' => 'bell',
                    'served' => 'utensils',
                    'completed' => 'flag-checkered',
                ];
            @endphp

            @if($order->status === 'cancelled')
                <div class="bg-[#FEF2F2] border border-[#FECACA] rounded-xl p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center shrink-0" aria-hidden="true">
                        <i class="fas fa-times"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-[#B91C1C]">Pesanan Dibatalkan</p>
                        <p class="text-xs text-[#5C514B] mt-0.5">Silakan hubungi staf warung jika membutuhkan bantuan.</p>
                    </div>
                </div>
            @else
                <ol class="space-y-1">
                    @foreach($statuses as $key => $label)
                    @php
                        $index = array_search($key, $statusKeys);
                        $isCompleted = $currentIndex !== false && $index < $currentIndex;
                        $isCurrent = $key === $order->status;
                    @endphp
                    <li class="flex items-start gap-3.5">
                        <div class="flex flex-col items-center">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 border {{ $isCurrent ? 'bg-primary border-primary text-white' : ($isCompleted ? 'bg-emerald-700 border-emerald-700 text-white' : 'bg-[#FAF7F2] border-[#E6DDD2] text-[#5C514B]') }}" aria-hidden="true">
                                <i class="fas fa-{{ $isCompleted ? 'check' : ($icons[$key] ?? 'circle') }} text-xs"></i>
                            </div>
                            @if(!$loop->last)
                                <div class="w-0.5 h-6 my-1 {{ $isCompleted ? 'bg-emerald-700' : 'bg-[#E6DDD2]' }}" aria-hidden="true"></div>
                            @endif
                        </div>
                        <div class="pt-1.5">
                            <p class="text-sm {{ $isCurrent ? 'font-bold text-[#1F1815]' : ($isCompleted ? 'font-semibold text-[#1F1815]' : 'font-medium text-[#5C514B]') }}">
                                {{ $label }}
                            </p>
                            @if($isCurrent)
                                <p class="text-xs font-semibold text-primary mt-0.5">Tahap saat ini</p>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ol>
            @endif
        </section>

        {{-- Payment Info --}}
        @if($order->payment_status !== 'paid' && $order->status !== 'cancelled')
        <section class="bg-white rounded-2xl border border-[#E6DDD2] p-5 sm:p-6">
            <h2 class="font-bold text-base text-[#1F1815] mb-3">Pembayaran</h2>
            @if($order->payment_method)
                <div class="bg-[#FFFBEB] border border-[#FDE68A] rounded-xl p-4 mb-4">
                    <p class="text-sm text-[#92400E] font-semibold">
                        Metode dipilih:
                        @switch($order->payment_method)
                            @case('cash') Tunai @break
                            @case('qris') QRIS @break
                            @case('transfer') Transfer Bank @break
                            @case('ewallet') E-Wallet @break
                        @endswitch
                    </p>
                    <p class="text-xs text-[#92400E] mt-1">
                        {{ $order->payment_method === 'cash' ? 'Silakan selesaikan pembayaran di kasir dengan menyebutkan nomor pesanan Anda.' : 'Menunggu verifikasi pembayaran oleh kasir.' }}
                    </p>
                </div>
            @endif
            <a href="{{ route('order.payment', $order->id) }}" class="w-full bg-primary hover:opacity-92 text-white py-3.5 px-4 rounded-xl font-bold text-sm flex items-center justify-center gap-2 min-h-[48px] transition">
                <i class="fas fa-wallet text-xs" aria-hidden="true"></i>
                <span>{{ $order->payment_method ? 'Ubah Metode Pembayaran' : 'Pilih Metode Pembayaran' }}</span>
            </a>
        </section>
        @elseif($order->payment_status === 'paid')
        <section class="bg-emerald-50 rounded-2xl border border-emerald-200 p-5 sm:p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-700 text-white flex items-center justify-center shrink-0" aria-hidden="true">
                <i class="fas fa-check text-lg"></i>
            </div>
            <div>
                <h2 class="font-bold text-emerald-900 text-base">Pembayaran Lunas</h2>
                <p class="text-xs text-emerald-800 mt-0.5">
                    Dibayar via
                    @switch($order->payment_method)
                        @case('cash') Tunai @break
                        @case('qris') QRIS @break
                        @case('transfer') Transfer Bank @break
                        @case('ewallet') E-Wallet @break
                    @endswitch
                    @if($order->paid_at)
                        pada {{ $order->paid_at->format('H:i, d M Y') }}
                    @endif
                </p>
            </div>
        </section>
        @endif

        {{-- Order Items --}}
        <section class="bg-white rounded-2xl border border-[#E6DDD2] p-5 sm:p-6" aria-labelledby="items-heading">
            <h2 id="items-heading" class="font-bold text-base text-[#1F1815] mb-4">Rincian Pesanan</h2>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-center justify-between gap-3 py-2.5 border-b border-[#F4EFE6] last:border-0">
                    <div class="flex items-center gap-3 min-w-0">
                        @if($item->menuItem->image)
                            <img src="{{ asset('storage/' . $item->menuItem->image) }}" alt="{{ $item->menuItem->name }}" width="48" height="48" class="w-12 h-12 rounded-lg object-cover border border-[#E6DDD2] shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-lg bg-[#F4EFE6] flex items-center justify-center text-[#B8ABA0] shrink-0" aria-hidden="true">
                                <i class="fas fa-utensils text-sm"></i>
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="font-semibold text-sm text-[#1F1815] truncate">{{ $item->menuItem->name }}</p>
                            <p class="text-xs text-[#5C514B] price-num">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <p class="font-bold text-sm text-[#1F1815] shrink-0 price-num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>

            <div class="mt-4 pt-4 receipt-divider space-y-1.5">
                <div class="flex justify-between text-sm text-[#5C514B]">
                    <span>Subtotal</span>
                    <span class="price-num">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->tax > 0)
                <div class="flex justify-between text-sm text-[#5C514B]">
                    <span>Pajak</span>
                    <span class="price-num">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between font-bold text-[#1F1815] text-base pt-2.5 mt-2 receipt-divider">
                    <span>Total</span>
                    <span class="text-primary price-num">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </section>
    </main>
</div>

@push('scripts')
<script>
    if (window.Echo) {
        const orderId = {{ $order->id }};
        window.Echo.channel(`order.${orderId}`)
            .listen('.order.updated', () => location.reload())
            .listen('.payment.received', () => location.reload());
    } else {
        setInterval(() => window.location.reload(), 15000);
    }
</script>
@endpush
@endsection
