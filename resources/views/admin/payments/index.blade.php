@extends('layouts.admin')

@section('header', 'Pembayaran')

@section('content')
<div class="space-y-5">
    {{-- Summary Strip --}}
    <section aria-label="Ringkasan pembayaran hari ini" class="bg-white rounded-2xl border border-[#E6DDD2] overflow-hidden">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 divide-x divide-[#E6DDD2]">
            <div class="p-4 sm:p-5">
                <p class="text-xs font-semibold text-[#5C514B]">Pendapatan Hari Ini</p>
                <p class="text-xl sm:text-2xl font-extrabold text-emerald-800 mt-1 price-num truncate">Rp {{ number_format($stats['total_today'], 0, ',', '.') }}</p>
            </div>
            <div class="p-4 sm:p-5">
                <p class="text-xs font-semibold text-[#5C514B]">Menunggu Verifikasi</p>
                <p class="text-2xl font-extrabold text-[#92400E] mt-1 price-num">{{ $stats['pending_count'] }}</p>
            </div>
            <div class="p-4 sm:p-5">
                <p class="text-xs font-semibold text-[#5C514B]">Transaksi Lunas Hari Ini</p>
                <p class="text-2xl font-extrabold text-[#1F1815] mt-1 price-num">{{ $stats['completed_today'] }}</p>
            </div>
            <div class="p-4 sm:p-5 {{ $stats['unpaid_orders'] > 0 ? 'bg-[#FEF2F2]' : '' }}">
                <p class="text-xs font-semibold {{ $stats['unpaid_orders'] > 0 ? 'text-[#991B1B]' : 'text-[#5C514B]' }}">Pesanan Belum Bayar</p>
                <p class="text-2xl font-extrabold {{ $stats['unpaid_orders'] > 0 ? 'text-[#B91C1C]' : 'text-[#1F1815]' }} mt-1 price-num">{{ $stats['unpaid_orders'] }}</p>
            </div>
        </div>
    </section>

    {{-- Filter Bar --}}
    <section aria-label="Filter pembayaran" class="bg-white rounded-2xl border border-[#E6DDD2] overflow-hidden">
        <form action="{{ route('admin.payments.index') }}" method="GET" class="p-4 sm:p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                <div>
                    <label for="search" class="block text-xs font-semibold text-[#5C514B] mb-1.5">Cari</label>
                    <input type="search" name="search" id="search" value="{{ request('search') }}"
                        placeholder="No. bayar atau pelanggan"
                        class="w-full px-3.5 py-2.5 border border-[#E6DDD2] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] rounded-xl text-sm text-[#1F1815] placeholder:text-[#5C514B]/70 min-h-[44px]">
                </div>
                <div>
                    <label for="payment_method" class="block text-xs font-semibold text-[#5C514B] mb-1.5">Metode</label>
                    <select name="payment_method" id="payment_method"
                        class="w-full border border-[#E6DDD2] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] rounded-xl py-2.5 px-3 text-sm text-[#1F1815] min-h-[44px]">
                        <option value="">Semua Metode</option>
                        <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Tunai</option>
                        <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                        <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="e-wallet" {{ request('payment_method') == 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-xs font-semibold text-[#5C514B] mb-1.5">Status</label>
                    <select name="status" id="status"
                        class="w-full border border-[#E6DDD2] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] rounded-xl py-2.5 px-3 text-sm text-[#1F1815] min-h-[44px]">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Lunas</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Gagal</option>
                        <option value="refund" {{ request('status') == 'refund' ? 'selected' : '' }}>Refund</option>
                    </select>
                </div>
                <div>
                    <label for="date" class="block text-xs font-semibold text-[#5C514B] mb-1.5">Tanggal</label>
                    <input type="date" name="date" id="date" value="{{ request('date') }}"
                        class="w-full border border-[#E6DDD2] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] rounded-xl py-2.5 px-3 text-sm text-[#1F1815] min-h-[44px]">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 bg-[#B91C1C] hover:bg-[#991B1B] text-white font-bold py-2.5 px-4 rounded-xl transition text-sm min-h-[44px]">
                        Filter
                    </button>
                    <a href="{{ route('admin.payments.index') }}" aria-label="Reset filter" title="Reset filter"
                        class="bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] font-bold py-2.5 px-3.5 rounded-xl transition text-sm min-h-[44px] inline-flex items-center justify-center">
                        <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </form>
    </section>

    {{-- Payments Table --}}
    <section aria-labelledby="payments-heading" class="bg-white rounded-2xl border border-[#E6DDD2] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E6DDD2] flex items-center justify-between gap-3">
            <h2 id="payments-heading" class="text-base font-bold text-[#1F1815]">Riwayat Pembayaran</h2>
            <span class="text-xs font-semibold text-[#5C514B] bg-[#FAF7F2] border border-[#E6DDD2] px-3 py-1 rounded-lg price-num">
                {{ $payments->total() }} transaksi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] border-b border-[#E6DDD2]">
                        <th class="px-5 py-3 text-left text-xs font-bold text-[#5C514B]">Pembayaran</th>
                        <th class="px-5 py-3 text-left text-xs font-bold text-[#5C514B]">Pesanan</th>
                        <th class="px-5 py-3 text-left text-xs font-bold text-[#5C514B]">Pelanggan</th>
                        <th class="px-5 py-3 text-left text-xs font-bold text-[#5C514B]">Metode</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-[#5C514B]">Jumlah</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-[#5C514B]">Status</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-[#5C514B]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F4EFE6]">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-[#FAF7F2]/70 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <p class="font-mono font-bold text-[#1F1815] text-xs">{{ $payment->payment_number }}</p>
                                <p class="text-xs text-[#5C514B] mt-0.5 price-num">{{ $payment->created_at->format('d/m/Y H:i') }}</p>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $payment->order) }}"
                                    class="font-mono text-xs font-bold text-[#B91C1C] hover:underline">
                                    {{ $payment->order->order_number }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5 text-[#1F1815]">
                                {{ $payment->order->customer_name ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">{!! $payment->method_label !!}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap font-bold text-[#1F1815] price-num">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">{!! $payment->status_badge !!}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if($payment->status === 'pending')
                                        <form action="{{ route('admin.payments.confirm', $payment) }}" method="POST"
                                            onsubmit="return confirmAction(this, 'Konfirmasi Pembayaran', 'Yakin ingin mengkonfirmasi pembayaran ini?', 'Ya, Konfirmasi', '#15803D')" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-lg min-h-[38px] transition">
                                                Konfirmasi
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.payments.reject', $payment) }}" method="POST"
                                            onsubmit="return confirmAction(this, 'Tolak Pembayaran', 'Yakin ingin menolak pembayaran ini?', 'Ya, Tolak', '#B91C1C')" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-2 bg-white hover:bg-[#FEF2F2] text-[#B91C1C] border border-[#FECACA] text-xs font-bold rounded-lg min-h-[38px] transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                    @if($payment->status === 'completed')
                                        <a href="{{ route('admin.payments.receipt', $payment) }}"
                                            class="inline-flex items-center gap-1 px-3 py-2 bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] text-xs font-bold rounded-lg min-h-[38px] transition">
                                            Struk
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.orders.show', $payment->order) }}" aria-label="Lihat detail pesanan {{ $payment->order->order_number }}"
                                        class="inline-flex items-center justify-center w-9 h-9 bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] rounded-lg transition">
                                        <i class="fa-solid fa-eye text-xs" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <p class="text-sm font-bold text-[#1F1815]">Belum ada data pembayaran</p>
                                <p class="text-xs text-[#5C514B] mt-1">Riwayat transaksi akan tampil di sini setelah ada pembayaran masuk.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="px-5 py-4 border-t border-[#E6DDD2] bg-[#FAF7F2]">
                {{ $payments->appends(request()->query())->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
