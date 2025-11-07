<div style="background: linear-gradient(90deg, #0f6d2f, #139c49);"
    class="w-full sticky top-0 left-0 right-0 z-50 shadow-lg">

    <nav class="flex justify-between items-center container mx-auto py-3 px-4">
        <!-- LOGO + TITLE -->
        <a href="/" class="flex items-center gap-3">
            <img class="w-12 drop-shadow-lg rounded-lg" src="logoman.webp" alt="Logo">
            <div class="leading-tight">
                <h1 class="text-lg md:text-xl font-extrabold text-white">PPDB</h1>
                <h1 class="text-lg md:text-xl font-extrabold text-white">MAN 1 PATI</h1>
            </div>
        </a>

        <!-- Desktop Menu -->
        <ul class="hidden lg:flex items-center text-white font-semibold gap-6">
            <li><a href="/" class="hover:text-yellow-300 transition">Beranda</a></li>
            <li><a href="/persyaratan" class="hover:text-yellow-300 transition">Persyaratan</a></li>
            <li><a href="/alurpendaftaran" class="hover:text-yellow-300 transition">Alur Pendaftaran</a></li>
        </ul>

        <!-- Auth Button Desktop -->
        <div class="hidden lg:flex items-center gap-4">
            @if (Auth::check())
            <a href="{{ route('siswa.dashboard') }}"
                class="text-white border border-white px-6 py-2 rounded-full text-sm font-bold hover:bg-white hover:text-green-700 transition">
                Dashboard
            </a>
            @else
            <a href="/login"
                class="text-white border border-white px-6 py-2 rounded-full text-sm font-bold hover:bg-white hover:text-green-700 transition">
                Masuk
            </a>
            <!-- <a href="/register"
                class="px-6 py-2 bg-white text-green-700 rounded-full text-sm font-bold hover:bg-yellow-300 hover:text-green-900 transition">
                Daftar
            </a> -->
            @endif
        </div>

        <!-- Mobile Toggle Button -->
        <button id="menuToggle" class="lg:hidden text-white text-3xl focus:outline-none">
            ☰
        </button>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden flex-col bg-[#0f6d2f] lg:hidden">
        <ul class="text-center text-white font-semibold py-3">
            <li class="py-3 border-b border-white/20 hover:bg-[#139c49] transition"><a href="/">Beranda</a></li>
            <li class="py-3 border-b border-white/20 hover:bg-[#139c49] transition"><a
                    href="/persyaratan">Persyaratan</a></li>
            <li class="py-3 border-b border-white/20 hover:bg-[#139c49] transition"><a href="/alurpendaftaran">Alur
                    Pendaftaran</a></li>
        </ul>

        <div class="flex justify-center gap-4 px-4 pb-4 mt-2">
            @if (Auth::check())
            <a href="{{ route('siswa.dashboard') }}"
                class="text-white border border-white px-6 py-3 rounded-full font-bold text-sm hover:bg-white hover:text-green-700 transition">
                Dashboard
            </a>
            @else
            <a href="/login"
                class="text-white border border-white px-6 py-3 rounded-full font-bold text-sm hover:bg-white hover:text-green-700 transition">
                Masuk
            </a>
            <a href="/register"
                class="px-6 py-3 bg-white text-green-700 rounded-full font-bold text-sm hover:bg-yellow-300 hover:text-green-900 transition">
                Daftar
            </a>
            @endif
        </div>
    </div>
</div>

<!-- SCRIPT MENU MOBILE -->
<script>
document.getElementById('menuToggle').onclick = () => {
    document.getElementById('mobileMenu').classList.toggle('hidden');
};
</script>

<div class="h-20"></div>