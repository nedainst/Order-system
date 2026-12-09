@extends('layouts.customer')

@section('title', 'Pembayaran - ' . $order->order_number)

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
                    <h1 class="font-bold text-base text-[#1F1815] truncate leading-tight">Pembayaran</h1>
                    <p class="text-xs text-[#5C514B] truncate">{{ $settings['site_name'] ?? 'Warung Order' }}</p>
                </div>
            </div>
            <a href="{{ route('order.track', $order->id) }}" class="text-xs font-semibold text-[#5C514B] hover:text-primary px-3 py-2 rounded-lg hover:bg-[#F4EFE6] min-h-[44px] inline-flex items-center transition">
                Lacak Pesanan
            </a>
        </div>
    </header>

    <main class="max-w-2xl mx-auto px-4 py-6 space-y-5 pb-12">
        {{-- Order Summary Card --}}
        <section class="bg-white rounded-2xl border border-[#E6DDD2] p-5 sm:p-6" aria-labelledby="summary-heading">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <p class="text-xs font-medium text-[#5C514B]">Nomor Pesanan</p>
                    <h2 id="summary-heading" class="font-mono font-bold text-base text-[#1F1815] mt-0.5">{{ $order->order_number }}</h2>
                </div>
                {!! $order->status_badge !!}
            </div>

            <div class="space-y-2.5 py-3 receipt-divider">
                @foreach($order->items as $item)
                <div class="flex justify-between gap-3 text-sm">
                    <span class="text-[#1F1815]"><span class="font-semibold price-num">{{ $item->quantity }}x</span> {{ $item->menuItem->name }}</span>
                    <span class="text-[#1F1815] font-semibold shrink-0 price-num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

            <div class="receipt-divider pt-3 space-y-1.5">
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
                <div class="flex justify-between font-bold text-lg text-[#1F1815] pt-2.5 mt-2 receipt-divider">
                    <span>Total Bayar</span>
                    <span class="text-primary price-num">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </section>

        {{-- Payment Method Selection --}}
        <section class="bg-white rounded-2xl border border-[#E6DDD2] p-5 sm:p-6" aria-labelledby="method-heading">
            <h2 id="method-heading" class="font-bold text-base text-[#1F1815] mb-1">Pilih Metode Pembayaran</h2>
            <p class="text-xs text-[#5C514B] mb-4">Pilih cara pembayaran yang paling nyaman untuk Anda.</p>

            <div class="grid grid-cols-2 gap-3" id="payment-methods" role="group" aria-label="Metode pembayaran">
                <button type="button" onclick="selectMethod('cash')" aria-pressed="false" data-method="cash"
                    class="payment-option relative text-left border-2 border-[#E6DDD2] bg-[#FAF7F2] hover:bg-white hover:border-[#B91C1C]/60 rounded-xl p-4 transition min-h-[104px]">
                    <span class="check-mark hidden absolute top-3 right-3 w-5 h-5 rounded-full bg-primary text-white text-[10px] flex items-center justify-center" aria-hidden="true">
                        <i class="fas fa-check"></i>
                    </span>
                    <div class="w-10 h-10 mb-3 rounded-lg bg-white border border-[#E6DDD2] text-emerald-700 flex items-center justify-center" aria-hidden="true">
                        <i class="fas fa-money-bill-wave text-base"></i>
                    </div>
                    <p class="font-bold text-[#1F1815] text-sm">Tunai</p>
                    <p class="text-xs text-[#5C514B] mt-0.5">Bayar di kasir</p>
                </button>

                <button type="button" onclick="selectMethod('qris')" aria-pressed="false" data-method="qris"
                    class="payment-option relative text-left border-2 border-[#E6DDD2] bg-[#FAF7F2] hover:bg-white hover:border-[#B91C1C]/60 rounded-xl p-4 transition min-h-[104px]">
                    <span class="check-mark hidden absolute top-3 right-3 w-5 h-5 rounded-full bg-primary text-white text-[10px] flex items-center justify-center" aria-hidden="true">
                        <i class="fas fa-check"></i>
                    </span>
                    <div class="w-10 h-10 mb-3 rounded-lg bg-white border border-[#E6DDD2] text-primary flex items-center justify-center" aria-hidden="true">
                        <i class="fas fa-qrcode text-base"></i>
                    </div>
                    <p class="font-bold text-[#1F1815] text-sm">QRIS</p>
                    <p class="text-xs text-[#5C514B] mt-0.5">Scan kode QRIS</p>
                </button>

                <button type="button" onclick="selectMethod('transfer')" aria-pressed="false" data-method="transfer"
                    class="payment-option relative text-left border-2 border-[#E6DDD2] bg-[#FAF7F2] hover:bg-white hover:border-[#B91C1C]/60 rounded-xl p-4 transition min-h-[104px]">
                    <span class="check-mark hidden absolute top-3 right-3 w-5 h-5 rounded-full bg-primary text-white text-[10px] flex items-center justify-center" aria-hidden="true">
                        <i class="fas fa-check"></i>
                    </span>
                    <div class="w-10 h-10 mb-3 rounded-lg bg-white border border-[#E6DDD2] text-[#1F1815] flex items-center justify-center" aria-hidden="true">
                        <i class="fas fa-university text-base"></i>
                    </div>
                    <p class="font-bold text-[#1F1815] text-sm">Transfer Bank</p>
                    <p class="text-xs text-[#5C514B] mt-0.5">Ke rekening warung</p>
                </button>

                <button type="button" onclick="selectMethod('ewallet')" aria-pressed="false" data-method="ewallet"
                    class="payment-option relative text-left border-2 border-[#E6DDD2] bg-[#FAF7F2] hover:bg-white hover:border-[#B91C1C]/60 rounded-xl p-4 transition min-h-[104px]">
                    <span class="check-mark hidden absolute top-3 right-3 w-5 h-5 rounded-full bg-primary text-white text-[10px] flex items-center justify-center" aria-hidden="true">
                        <i class="fas fa-check"></i>
                    </span>
                    <div class="w-10 h-10 mb-3 rounded-lg bg-white border border-[#E6DDD2] text-amber-800 flex items-center justify-center" aria-hidden="true">
                        <i class="fas fa-wallet text-base"></i>
                    </div>
                    <p class="font-bold text-[#1F1815] text-sm">E-Wallet</p>
                    <p class="text-xs text-[#5C514B] mt-0.5">GoPay, OVO, DANA</p>
                </button>
            </div>

            {{-- Payment Instructions --}}
            <div id="payment-info" class="hidden mt-4" aria-live="polite">
                <div id="info-cash" class="payment-info-panel hidden bg-[#FAF7F2] border border-[#E6DDD2] rounded-xl p-4">
                    <p class="font-bold text-[#1F1815] text-sm">Petunjuk Pembayaran Tunai</p>
                    <p class="text-[#5C514B] text-xs mt-1 leading-relaxed">Silakan menuju meja kasir dan tunjukkan nomor pesanan <strong>{{ $order->order_number }}</strong> untuk menyelesaikan pembayaran.</p>
                </div>
                <div id="info-qris" class="payment-info-panel hidden bg-[#FAF7F2] border border-[#E6DDD2] rounded-xl p-4">
                    <p class="font-bold text-[#1F1815] text-sm">Petunjuk Pembayaran QRIS</p>
                    <p class="text-[#5C514B] text-xs mt-1 leading-relaxed">Scan kode QRIS yang tersedia di meja kasir, lalu konfirmasikan bukti transaksi kepada kasir.</p>
                </div>
                <div id="info-transfer" class="payment-info-panel hidden bg-[#FAF7F2] border border-[#E6DDD2] rounded-xl p-4">
                    <p class="font-bold text-[#1F1815] text-sm">Petunjuk Transfer Bank</p>
                    <p class="text-[#5C514B] text-xs mt-1 leading-relaxed">Lakukan transfer ke rekening warung dan tunjukkan bukti transfer ke kasir untuk verifikasi.</p>
                </div>
                <div id="info-ewallet" class="payment-info-panel hidden bg-[#FAF7F2] border border-[#E6DDD2] rounded-xl p-4">
                    <p class="font-bold text-[#1F1815] text-sm">Petunjuk E-Wallet</p>
                    <p class="text-[#5C514B] text-xs mt-1 leading-relaxed">Bayar menggunakan GoPay, OVO, atau DANA sesuai nominal total, lalu tunjukkan bukti ke kasir.</p>
                </div>
            </div>

            <button type="button" id="btn-confirm-payment" onclick="confirmPayment()" disabled
                class="w-full mt-5 bg-primary hover:opacity-92 disabled:bg-[#E6DDD2] disabled:text-[#5C514B] text-white py-3.5 rounded-xl font-bold text-sm transition min-h-[48px]">
                Konfirmasi Metode Pembayaran
            </button>
        </section>

        <div class="text-center">
            <a href="{{ route('order.track', $order->id) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#5C514B] hover:text-[#1F1815] px-4 py-2.5 rounded-lg hover:bg-[#F4EFE6] min-h-[44px] transition">
                <i class="fas fa-clock text-xs" aria-hidden="true"></i>
                <span>Bayar nanti dan lacak pesanan</span>
            </a>
        </div>
    </main>
</div>

@push('scripts')
<script>
    let selectedMethod = null;

    function selectMethod(method) {
        selectedMethod = method;

        document.querySelectorAll('.payment-option').forEach(el => {
            const isSelected = el.dataset.method === method;
            el.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            el.classList.toggle('border-primary', isSelected);
            el.classList.toggle('bg-[#FEF2F2]', isSelected);
            el.classList.toggle('border-[#E6DDD2]', !isSelected);
            el.classList.toggle('bg-[#FAF7F2]', !isSelected);
            el.querySelector('.check-mark').classList.toggle('hidden', !isSelected);
        });

        document.getElementById('payment-info').classList.remove('hidden');
        document.querySelectorAll('.payment-info-panel').forEach(el => el.classList.add('hidden'));
        document.getElementById(`info-${method}`).classList.remove('hidden');

        document.getElementById('btn-confirm-payment').disabled = false;
    }

    async function confirmPayment() {
        if (!selectedMethod) return;

        const btn = document.getElementById('btn-confirm-payment');
        btn.disabled = true;
        btn.textContent = 'Menyimpan pilihan...';

        try {
            const response = await fetch('{{ route("order.payment.select", $order->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    payment_method: selectedMethod,
                }),
            });

            const data = await response.json();

            if (data.success) {
                window.location.href = data.redirect;
            } else {
                Swal.fire({icon:'error',title:'Gagal',text:data.message||'Terjadi kesalahan.',confirmButtonColor:'#B91C1C'});
            }
        } catch (error) {
            Swal.fire({icon:'error',title:'Koneksi terganggu',text:'Silakan coba lagi beberapa saat.',confirmButtonColor:'#B91C1C'});
            console.error(error);
        }

        btn.disabled = false;
        btn.textContent = 'Konfirmasi Metode Pembayaran';
    }
</script>
@endpush
@endsection
