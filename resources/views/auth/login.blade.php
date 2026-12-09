<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Staf - {{ \App\Models\SiteSetting::get('site_name', 'Warung Order') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF7F2] text-[#1F1815] flex flex-col justify-between p-4 sm:p-6 antialiased">
    <header class="max-w-md w-full mx-auto pt-2">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#5C514B] hover:text-[#1F1815] py-2 min-h-[44px] transition">
            <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
            <span>Kembali ke Halaman Warung</span>
        </a>
    </header>

    <main class="w-full max-w-md mx-auto my-8">
        <div class="bg-white rounded-2xl border border-[#E6DDD2] p-6 sm:p-8 shadow-sm">
            <div class="mb-7">
                <div class="w-12 h-12 rounded-xl bg-[#B91C1C] text-white flex items-center justify-center mb-4" aria-hidden="true">
                    <i class="fas fa-utensils text-lg"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-[#1F1815] tracking-tight">Masuk Panel Staf</h1>
                <p class="text-sm text-[#5C514B] mt-1">Kelola pesanan, kasir POS, dan menu {{ \App\Models\SiteSetting::get('site_name', 'Warung Order') }}.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-[#1F1815] mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                        class="w-full px-3.5 py-3 border border-[#E6DDD2] rounded-xl text-sm text-[#1F1815] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] min-h-[46px] transition"
                        placeholder="email@warung.com">
                    @error('email')
                        <p role="alert" class="text-[#B91C1C] text-xs font-medium mt-1.5 flex items-center gap-1.5">
                            <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#1F1815] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full pl-3.5 pr-12 py-3 border border-[#E6DDD2] rounded-xl text-sm text-[#1F1815] bg-[#FAF7F2] focus:bg-white focus:border-[#B91C1C] min-h-[46px] transition"
                            placeholder="Masukkan kata sandi">
                        <button type="button" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-lg text-[#5C514B] hover:bg-[#F4EFE6] flex items-center justify-center">
                            <i id="pwd-icon" class="fas fa-eye text-sm" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <p role="alert" class="text-[#B91C1C] text-xs font-medium mt-1.5 flex items-center gap-1.5">
                            <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div class="pt-1">
                    <label for="remember" class="inline-flex items-center gap-2.5 text-sm text-[#5C514B] min-h-[44px]">
                        <input id="remember" type="checkbox" name="remember" class="w-4 h-4 rounded border-[#D6CBC0] text-[#B91C1C] focus:ring-[#B91C1C]">
                        <span>Ingat sesi saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-[#B91C1C] hover:bg-[#991B1B] active:bg-[#7F1D1D] text-white py-3.5 rounded-xl font-bold text-sm transition min-h-[48px]">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
    </main>

    <footer class="text-center text-xs text-[#5C514B] pb-2">
        &copy; {{ date('Y') }} {{ \App\Models\SiteSetting::get('site_name', 'Warung Order System') }}
    </footer>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('pwd-icon');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !isHidden);
            icon.classList.toggle('fa-eye-slash', isHidden);
        }
    </script>
</body>
</html>
