{{-- resources/views/components/modal-login-required.blade.php --}}
{{-- Taruh sekali di layout utama: <x-modal-login-required /> --}}

<!-- Modal Login Required -->
<div id="modalLoginRequired" class="fixed inset-0 z-50 hidden items-center justify-center" role="dialog" aria-modal="true"
    aria-labelledby="modalLoginTitle">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="tutupModalLogin()"></div>

    {{-- Panel --}}
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 p-6
                transform transition-all duration-200 scale-95 opacity-0"
        id="modalLoginPanel">

        {{-- Icon --}}
        <div class="flex justify-center mb-4">
            <div class="w-16 h-16 rounded-full bg-orange-100 flex items-center justify-center">
                <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7
                             7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
        </div>

        {{-- Teks --}}
        <h2 id="modalLoginTitle" class="text-center text-lg font-bold text-gray-800 mb-1">
            Login Dulu, Yuk!
        </h2>
        <p class="text-center text-sm text-gray-500 mb-6">
            Kamu perlu masuk ke akun terlebih dahulu
            sebelum bisa memesan produk.
        </p>

        {{-- Tombol --}}
        <div class="flex flex-col gap-2">
            <a href="{{ route('login') }}"
                class="w-full text-center py-2.5 px-4 rounded-xl bg-orange-500
                      hover:bg-orange-600 text-white font-semibold text-sm
                      transition-colors duration-150">
                Masuk ke Akun
            </a>
            <a href="{{ route('register') }}"
                class="w-full text-center py-2.5 px-4 rounded-xl border border-gray-200
                      hover:bg-gray-50 text-gray-700 font-semibold text-sm
                      transition-colors duration-150">
                Daftar Akun Baru
            </a>
            <button onclick="tutupModalLogin()"
                class="w-full text-center py-2 text-sm text-gray-400
                           hover:text-gray-600 transition-colors duration-150">
                Lanjut Lihat-Lihat
            </button>
        </div>

        {{-- Tombol X --}}
        <button onclick="tutupModalLogin()" class="absolute top-3 right-3 text-gray-300 hover:text-gray-500 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>

<script>
    function bukaPesanLogin() {
        const modal = document.getElementById('modalLoginRequired');
        const panel = document.getElementById('modalLoginPanel');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        // Sedikit delay supaya transisi keliatan
        setTimeout(() => {
            panel.classList.remove('scale-95', 'opacity-0');
            panel.classList.add('scale-100', 'opacity-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function tutupModalLogin() {
        const modal = document.getElementById('modalLoginRequired');
        const panel = document.getElementById('modalLoginPanel');
        panel.classList.remove('scale-100', 'opacity-100');
        panel.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }, 200);
    }

    // Tutup dengan Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') tutupModalLogin();
    });
</script>
