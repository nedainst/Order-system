@extends('layouts.admin')

@section('header', 'Daftar Pesanan')

@section('content')
<div class="space-y-5">
    {{-- Filter Bar --}}
    <section aria-label="Filter pesanan" class="bg-white rounded-2xl border border-[#E6DDD2] overflow-hidden">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="p-4 sm:p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
                <div>
                    <label for="filter-status" class="block text-xs font-semibold text-[#5C514B] mb-1.5">Status Pesanan</label>
                    <select id="filter-status" name="status" class="w-full border border-[#E6DDD2] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] rounded-xl px-3 py-2.5 text-sm text-[#1F1815] min-h-[44px]">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="preparing" {{ request('status') === 'preparing' ? 'selected' : '' }}>Diproses</option>
                        <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Siap</option>
                        <option value="served" {{ request('status') === 'served' ? 'selected' : '' }}>Disajikan</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div>
                    <label for="filter-date" class="block text-xs font-semibold text-[#5C514B] mb-1.5">Tanggal</label>
                    <input id="filter-date" type="date" name="date" value="{{ request('date') }}" class="w-full border border-[#E6DDD2] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] rounded-xl px-3 py-2.5 text-sm text-[#1F1815] min-h-[44px]">
                </div>

                <div>
                    <label for="filter-search" class="block text-xs font-semibold text-[#5C514B] mb-1.5">Cari</label>
                    <input id="filter-search" type="search" name="search" value="{{ request('search') }}" placeholder="No. pesanan atau pelanggan"
                        class="w-full border border-[#E6DDD2] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] rounded-xl px-3.5 py-2.5 text-sm text-[#1F1815] placeholder:text-[#5C514B]/70 min-h-[44px]">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-[#B91C1C] hover:bg-[#991B1B] text-white px-4 py-2.5 rounded-xl text-sm font-bold min-h-[44px] transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('admin.orders.index') }}" aria-label="Reset filter" title="Reset filter"
                        class="bg-[#FAF7F2] hover:bg-[#F4EFE6] border border-[#E6DDD2] text-[#1F1815] px-3.5 py-2.5 rounded-xl text-sm font-semibold min-h-[44px] inline-flex items-center justify-center transition">
                        <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </form>
    </section>

    {{-- Orders Table --}}
    <section aria-labelledby="orders-table-heading" class="bg-white rounded-2xl border border-[#E6DDD2] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E6DDD2] flex items-center justify-between gap-3">
            <h2 id="orders-table-heading" class="text-base font-bold text-[#1F1815]">Semua Pesanan</h2>
            <span class="text-xs font-semibold text-[#5C514B] bg-[#FAF7F2] border border-[#E6DDD2] px-3 py-1 rounded-lg price-num">
                {{ $orders->total() }} pesanan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] border-b border-[#E6DDD2]">
                        <th class="px-5 py-3 text-left text-xs font-bold text-[#5C514B]">No. Pesanan</th>
                        <th class="px-5 py-3 text-left text-xs font-bold text-[#5C514B]">Meja</th>
                        <th class="px-5 py-3 text-left text-xs font-bold text-[#5C514B]">Pelanggan</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-[#5C514B]">Item</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-[#5C514B]">Total</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-[#5C514B]">Status</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-[#5C514B]">Pembayaran</th>
                        <th class="px-5 py-3 text-right text-xs font-bold text-[#5C514B]">Waktu</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-[#5C514B]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F4EFE6]">
                    @forelse($orders as $order)
                    <tr class="hover:bg-[#FAF7F2]/70 transition">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs font-bold text-[#B91C1C] hover:underline">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap font-medium text-[#1F1815]">
                            {{ $order->table->name ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5 text-[#1F1815]">
                            {{ $order->customer_name ?? '-' }}
                        </td>
                        <td class="px-5 py-3.5 text-center price-num">
                            <span class="inline-flex items-center justify-center bg-[#F4EFE6] text-[#1F1815] text-xs font-bold px-2 py-0.5 rounded-md min-w-[28px]">
                                {{ $order->items_count ?? $order->items->count() }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-bold text-[#1F1815] whitespace-nowrap price-num">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-center whitespace-nowrap">{!! $order->status_badge !!}</td>
                        <td class="px-5 py-3.5 text-center whitespace-nowrap">{!! $order->payment_status_badge !!}</td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap price-num">
                            <span class="block text-xs font-medium text-[#1F1815]">{{ $order->created_at->format('d/m/Y') }}</span>
                            <span class="block text-xs text-[#5C514B]">{{ $order->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}"
                                class="inline-flex items-center justify-center bg-[#FAF7F2] hover:bg-[#FEF2F2] border border-[#E6DDD2] hover:border-[#FECACA] text-[#1F1815] hover:text-[#B91C1C] px-3 py-2 rounded-lg text-xs font-bold min-h-[38px] transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-14 text-center">
                            <p class="text-sm font-bold text-[#1F1815]">Tidak ada pesanan ditemukan</p>
                            <p class="text-xs text-[#5C514B] mt-1">Ubah filter di atas atau tunggu pesanan baru masuk.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
        <div class="px-5 py-4 border-t border-[#E6DDD2] bg-[#FAF7F2]">
            {{ $orders->appends(request()->query())->links() }}
        </div>
        @endif
    </section>
</div>
@endsection
