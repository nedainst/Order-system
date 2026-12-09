@extends('layouts.customer')

@section('title', $settings['site_name'] ?? 'Warung Order')

@section('content')
<div class="min-h-screen flex flex-col bg-[#FAF7F2]">
    {{-- Top Bar --}}
    <header class="bg-white border-b border-[#E6DDD2]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                @if(isset($settings['site_logo']) && $settings['site_logo'])
                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Warung Order' }}" width="40" height="40" fetchpriority="high" class="w-10 h-10 rounded-xl object-cover border border-[#E6DDD2] shrink-0">
                @else
                    <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center shrink-0" aria-hidden="true">
                        <i class="fas fa-utensils text-base"></i>
                    </div>
                @endif
                <span class="font-bold text-base sm:text-lg text-[#1F1815] truncate">{{ $settings['site_name'] ?? 'Warung Order' }}</span>
            </div>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#5C514B] hover:text-[#1F1815] px-3 py-2.5 rounded-lg hover:bg-[#F4EFE6] transition min-h-[44px]">
                <i class="fas fa-user-shield text-xs" aria-hidden="true"></i>
                <span>Masuk Staf</span>
            </a>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        {{-- Hero Band --}}
        <section class="max-w-4xl mx-auto px-4 sm:px-6 pt-10 pb-8 sm:pt-14 sm:pb-10">
            <div class="bg-white rounded-2xl border border-[#E6DDD2] overflow-hidden">
                <div class="p-6 sm:p-10 md:grid md:grid-cols-12 md:gap-8 md:items-center">
                    <div class="md:col-span-7">
                        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#1F1815] leading-tight">
                            {{ $settings['site_name'] ?? 'Warung Order' }}
                        </h1>
                        <p class="text-[#5C514B] text-base sm:text-lg mt-3 leading-relaxed">
                            {{ $settings['site_tagline'] ?? 'Pesan makanan dan minuman langsung dari meja Anda tanpa antre di kasir.' }}
                        </p>
                        @if(isset($settings['welcome_message']) && $settings['welcome_message'])
                            <p class="text-sm text-[#5C514B] mt-4 pt-4 receipt-divider">
                                {{ $settings['welcome_message'] }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-6 md:mt-0 md:col-span-5">
                        <div class="bg-[#FAF7F2] rounded-xl border border-[#E6DDD2] p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-11 h-11 rounded-xl bg-primary text-white flex items-center justify-center shrink-0" aria-hidden="true">
                                    <i class="fas fa-qrcode text-lg"></i>
                                </div>
                                <div>
                                    <h2 class="font-bold text-sm text-[#1F1815]">Cara Pesan di Meja</h2>
                                    <p class="text-xs text-[#5C514B]">Tanpa instal aplikasi</p>
                                </div>
                            </div>
                            <ol class="space-y-2.5 text-sm text-[#1F1815] mt-4">
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-md bg-white border border-[#E6DDD2] text-xs font-bold text-primary flex items-center justify-center shrink-0 mt-0.5 price-num">1</span>
                                    <span>Arahkan kamera ponsel ke kode QR yang tertempel di meja Anda.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-md bg-white border border-[#E6DDD2] text-xs font-bold text-primary flex items-center justify-center shrink-0 mt-0.5 price-num">2</span>
                                    <span>Pilih menu, atur jumlah, lalu tambahkan catatan jika perlu.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-md bg-white border border-[#E6DDD2] text-xs font-bold text-primary flex items-center justify-center shrink-0 mt-0.5 price-num">3</span>
                                    <span>Kirim pesanan ke dapur dan pantau statusnya langsung dari layar.</span>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Restaurant Info --}}
        @php
            $hasInfo = !empty($settings['opening_hours']) || !empty($settings['site_address']) || !empty($settings['site_phone']) || !empty($settings['wifi_password']);
        @endphp
        @if($hasInfo)
        <section class="max-w-4xl mx-auto px-4 sm:px-6 pb-12" aria-labelledby="info-heading">
            <h2 id="info-heading" class="text-base font-bold text-[#1F1815] mb-4">Informasi Warung</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if(!empty($settings['opening_hours']))
                <div class="bg-white rounded-xl border border-[#E6DDD2] p-5 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#F4EFE6] text-primary flex items-center justify-center shrink-0" aria-hidden="true">
                        <i class="fas fa-clock text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-sm text-[#1F1815]">Jam Buka</h3>
                        <p class="text-sm text-[#5C514B] mt-1">{{ $settings['opening_hours'] }}</p>
                    </div>
                </div>
                @endif

                @if(!empty($settings['site_address']))
                <div class="bg-white rounded-xl border border-[#E6DDD2] p-5 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#F4EFE6] text-primary flex items-center justify-center shrink-0" aria-hidden="true">
                        <i class="fas fa-map-marker-alt text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-sm text-[#1F1815]">Alamat</h3>
                        <p class="text-sm text-[#5C514B] mt-1">{{ $settings['site_address'] }}</p>
                    </div>
                </div>
                @endif

                @if(!empty($settings['site_phone']))
                <div class="bg-white rounded-xl border border-[#E6DDD2] p-5 flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#F4EFE6] text-primary flex items-center justify-center shrink-0" aria-hidden="true">
                        <i class="fas fa-phone text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-semibold text-sm text-[#1F1815]">Telepon</h3>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['site_phone']) }}" class="text-sm font-medium text-primary hover:underline mt-1 inline-block">
                            {{ $settings['site_phone'] }}
                        </a>
                    </div>
                </div>
                @endif

                @if(!empty($settings['wifi_password']))
                <div class="bg-white rounded-xl border border-[#E6DDD2] p-5 flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-11 h-11 rounded-xl bg-[#F4EFE6] text-primary flex items-center justify-center shrink-0" aria-hidden="true">
                            <i class="fas fa-wifi text-base"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-sm text-[#1F1815]">Kata Sandi WiFi</h3>
                            <p id="wifi-pass-text" class="text-sm text-[#5C514B] font-mono mt-1 break-all">{{ $settings['wifi_password'] }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="copyWifiPassword()" id="copy-wifi-btn" class="shrink-0 px-3 py-2 rounded-lg border border-[#E6DDD2] bg-[#FAF7F2] hover:bg-[#F4EFE6] text-xs font-semibold text-[#1F1815] transition min-h-[44px]">
                        Salin
                    </button>
                </div>
                @endif
            </div>
        </section>
        @endif
    </main>

    {{-- Footer --}}
    <footer class="border-t border-[#E6DDD2] bg-white py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-[#5C514B]">
            <p>{{ $settings['footer_text'] ?? '© ' . date('Y') . ' ' . ($settings['site_name'] ?? 'Warung Order') . '.' }}</p>
            <a href="{{ route('login') }}" class="text-xs font-semibold text-[#5C514B] hover:text-primary transition">Portal Admin &amp; Kasir</a>
        </div>
    </footer>
</div>

@if(!empty($settings['wifi_password']))
@push('scripts')
<script>
    function copyWifiPassword() {
        const text = document.getElementById('wifi-pass-text').textContent.trim();
        const btn = document.getElementById('copy-wifi-btn');
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => {
                btn.textContent = 'Tersalin';
                setTimeout(() => { btn.textContent = 'Salin'; }, 2000);
            });
        }
    }
</script>
@endpush
@endif
@endsection
