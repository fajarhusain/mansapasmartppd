<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB MAN 1 PATI</title>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
    }

    .hero-gradient {
        background: linear-gradient(135deg, #0d6b28 0%, #189c48 50%, #0f7a34 100%);
        position: relative;
        overflow: hidden;
    }

    .hero-gradient::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    .countdown-card {
        background: linear-gradient(145deg, #ffffff, #f5f7fa);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border-radius: 16px;
        overflow: hidden;
        position: relative;
    }

    .countdown-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #0d6b28, #189c48);
    }

    .countdown-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
    }

    .countdown-item {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        padding: 12px 8px;
    }

    .btn-primary {
        background: linear-gradient(90deg, #0f6d2f, #139c49);
        box-shadow: 0 4px 15px rgba(15, 109, 47, 0.3);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(15, 109, 47, 0.4);
    }

    .info-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(15, 109, 47, 0.4);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(15, 109, 47, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(15, 109, 47, 0);
        }
    }
    </style>
</head>

<body class="bg-gray-50">
    <div class="container mx-auto pt-5 px-4">
        <!-- HEADER WELCOME (IMPROVED) -->
        <div class="my-4 text-center py-12 rounded-2xl shadow-xl hero-gradient relative">
            <div class="relative z-10">
                <h2
                    class="font-extrabold text-4xl md:text-5xl lg:text-6xl tracking-wide text-white drop-shadow-lg mb-4">
                    Selamat Datang di <span class="text-yellow-300">PPDB</span>
                </h2>
                <h3 class="font-bold text-2xl md:text-3xl text-white mb-2">MAN 1 PATI</h3>
                <p class="text-white text-lg md:text-xl mt-4 opacity-90 max-w-2xl mx-auto">
                    Madrasah Hebat • Bermartabat • Berprestasi
                </p>
                <div class="mt-6 flex justify-center space-x-4">
                    <div class="bg-white bg-opacity-20 rounded-full px-4 py-2">
                        <i class="fas fa-calendar-alt text-white mr-2"></i>
                        <span class="text-white font-medium">Tahun Ajaran 2025/2026</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- COUNTDOWN SECTION -->
        <div class="text-center mt-10 mb-6">
            <h4 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">Hitung Mundur Pendaftaran</h4>
            <p class="text-gray-600 max-w-2xl mx-auto">Jangan lewatkan kesempatan untuk bergabung dengan MAN 1 PATI.
                Segera daftarkan diri Anda!</p>
        </div>

        <div class="flex flex-col lg:flex-row items-stretch justify-center gap-8 p-3 md:p-0 mb-10">
            <!-- Countdown Jalur Afirmatif dan Prestasi -->
            <section class="countdown-card p-6 w-full max-w-md">
                <div class="flex items-center mb-4">
                    <div class="bg-green-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-trophy text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Jalur Afirmatif & Prestasi</h3>
                </div>

                <div x-data="{
                    startDate: new Date('May 05, 2025 00:00:01').getTime(),
                    endDate: new Date('May 09, 2025 23:59:00').getTime(),
                    remainingTime: 0,
                    countdownMessage: '',
                    formatTime(time) {
                        const days = Math.floor(time / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((time % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const minutes = Math.floor((time % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((time % (1000 * 60)) / 1000);
                        return { days, hours, minutes, seconds };
                    }
                }" x-init="() => {
                    const updateCountdown = () => {
                        const now = new Date().getTime();
                        if (now < startDate) {
                            $data.remainingTime = startDate - now;
                            $data.countdownMessage = 'Pendaftaran Dimulai Dalam';
                        } else if (now >= startDate && now < endDate) {
                            $data.remainingTime = endDate - now;
                            $data.countdownMessage = 'Pendaftaran Berakhir Dalam';
                        } else {
                            $data.remainingTime = 0;
                            $data.countdownMessage = 'PENDAFTARAN TELAH DITUTUP';
                        }
                    };
                    updateCountdown();
                    setInterval(updateCountdown, 1000);
                }">
                    <div class="min-h-[140px] flex flex-col justify-center">
                        <template x-if="remainingTime > 0">
                            <div>
                                <div class="text-center text-lg font-semibold mb-5 text-gray-700"
                                    x-text="countdownMessage"></div>
                                <div class="flex justify-between text-center gap-3">
                                    <div class="countdown-item flex-1">
                                        <div class="text-2xl md:text-3xl font-bold text-green-600"
                                            x-text="formatTime(remainingTime).days"></div>
                                        <div class="text-xs text-gray-500 mt-1">Hari</div>
                                    </div>
                                    <div class="countdown-item flex-1">
                                        <div class="text-2xl md:text-3xl font-bold text-green-600"
                                            x-text="formatTime(remainingTime).hours"></div>
                                        <div class="text-xs text-gray-500 mt-1">Jam</div>
                                    </div>
                                    <div class="countdown-item flex-1">
                                        <div class="text-2xl md:text-3xl font-bold text-green-600"
                                            x-text="formatTime(remainingTime).minutes"></div>
                                        <div class="text-xs text-gray-500 mt-1">Menit</div>
                                    </div>
                                    <div class="countdown-item flex-1">
                                        <div class="text-2xl md:text-3xl font-bold text-green-600"
                                            x-text="formatTime(remainingTime).seconds"></div>
                                        <div class="text-xs text-gray-500 mt-1">Detik</div>
                                    </div>
                                </div>
                                <div class="mt-4 text-sm text-gray-500">
                                    <i class="far fa-calendar mr-1"></i>
                                    5 - 9 Mei 2025
                                </div>
                            </div>
                        </template>
                        <template x-if="remainingTime <= 0">
                            <div class="text-center">
                                <div class="text-xl font-bold text-red-500 mb-2" x-text="countdownMessage"></div>
                                <div class="text-sm text-gray-500">
                                    <i class="far fa-calendar mr-1"></i>
                                    5 - 9 Mei 2025
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            <!-- Countdown Jalur Reguler -->
            <section class="countdown-card p-6 w-full max-w-md">
                <div class="flex items-center mb-4">
                    <div class="bg-blue-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Jalur Reguler</h3>
                </div>

                <div x-data="{
                    startDate: new Date('May 26, 2025 00:00:01').getTime(),
                    endDate: new Date('June 05, 2025 23:59:00').getTime(),
                    remainingTime: 0,
                    countdownMessage: '',
                    formatTime(time) {
                        const days = Math.floor(time / (1000 * 60 * 60 * 24));
                        const hours = Math.floor((time % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                        const minutes = Math.floor((time % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((time % (1000 * 60)) / 1000);
                        return { days, hours, minutes, seconds };
                    }
                }" x-init="() => {
                    const updateCountdown = () => {
                        const now = new Date().getTime();
                        if (now < startDate) {
                            $data.remainingTime = startDate - now;
                            $data.countdownMessage = 'Pendaftaran Dimulai Dalam';
                        } else if (now >= startDate && now < endDate) {
                            $data.remainingTime = endDate - now;
                            $data.countdownMessage = 'Pendaftaran Berakhir Dalam';
                        } else {
                            $data.remainingTime = 0;
                            $data.countdownMessage = 'PENDAFTARAN TELAH DITUTUP';
                        }
                    };
                    updateCountdown();
                    setInterval(updateCountdown, 1000);
                }">
                    <div class="min-h-[140px] flex flex-col justify-center">
                        <template x-if="remainingTime > 0">
                            <div>
                                <div class="text-center text-lg font-semibold mb-5 text-gray-700"
                                    x-text="countdownMessage"></div>
                                <div class="flex justify-between text-center gap-3">
                                    <div class="countdown-item flex-1">
                                        <div class="text-2xl md:text-3xl font-bold text-blue-600"
                                            x-text="formatTime(remainingTime).days"></div>
                                        <div class="text-xs text-gray-500 mt-1">Hari</div>
                                    </div>
                                    <div class="countdown-item flex-1">
                                        <div class="text-2xl md:text-3xl font-bold text-blue-600"
                                            x-text="formatTime(remainingTime).hours"></div>
                                        <div class="text-xs text-gray-500 mt-1">Jam</div>
                                    </div>
                                    <div class="countdown-item flex-1">
                                        <div class="text-2xl md:text-3xl font-bold text-blue-600"
                                            x-text="formatTime(remainingTime).minutes"></div>
                                        <div class="text-xs text-gray-500 mt-1">Menit</div>
                                    </div>
                                    <div class="countdown-item flex-1">
                                        <div class="text-2xl md:text-3xl font-bold text-blue-600"
                                            x-text="formatTime(remainingTime).seconds"></div>
                                        <div class="text-xs text-gray-500 mt-1">Detik</div>
                                    </div>
                                </div>
                                <div class="mt-4 text-sm text-gray-500">
                                    <i class="far fa-calendar mr-1"></i>
                                    26 Mei - 5 Juni 2025
                                </div>
                            </div>
                        </template>
                        <template x-if="remainingTime <= 0">
                            <div class="text-center">
                                <div class="text-xl font-bold text-red-500 mb-2" x-text="countdownMessage"></div>
                                <div class="text-sm text-gray-500">
                                    <i class="far fa-calendar mr-1"></i>
                                    26 Mei - 5 Juni 2025
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </section>
        </div>

        <!-- CTA BUTTON -->
        <div class="text-center mt-8 mb-12">
            <a href="/register"
                class="inline-block px-10 py-5 rounded-full text-lg font-bold text-white btn-primary pulse-animation">
                <i class="fas fa-user-plus mr-2"></i>
                Daftar Sekarang
            </a>
            <p class="text-gray-600 mt-4">Sudah punya akun?
                <a href="/login" class="text-green-600 font-semibold hover:underline">Masuk di sini</a>
            </p>
        </div>

        <!-- INFO SECTION -->
        <section class="my-12">
            <h3 class="text-2xl md:text-3xl font-bold text-center text-gray-800 mb-10">Informasi PPDB</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="info-card p-6">
                    <div class="bg-green-100 w-14 h-14 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-info-circle text-green-600 text-xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">Persyaratan</h4>
                    <p class="text-gray-600">Lihat persyaratan lengkap untuk setiap jalur pendaftaran dan pastikan Anda
                        memenuhi semua kriteria.</p>
                    <a href="#" class="inline-block mt-4 text-green-600 font-medium hover:underline">
                        Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <div class="info-card p-6">
                    <div class="bg-blue-100 w-14 h-14 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">Panduan</h4>
                    <p class="text-gray-600">Download panduan lengkap PPDB untuk membantu proses pendaftaran Anda dari
                        awal hingga akhir.</p>
                    <a href="#" class="inline-block mt-4 text-blue-600 font-medium hover:underline">
                        Download <i class="fas fa-download ml-1"></i>
                    </a>
                </div>

                <div class="info-card p-6">
                    <div class="bg-purple-100 w-14 h-14 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-question-circle text-purple-600 text-xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-3">FAQ</h4>
                    <p class="text-gray-600">Temukan jawaban atas pertanyaan yang sering diajukan mengenai proses PPDB
                        MAN 1 PATI.</p>
                    <a href="#" class="inline-block mt-4 text-purple-600 font-medium hover:underline">
                        Baca FAQ <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- JADWAL SECTION (placeholder for livewire component) -->
        <section class="my-12">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Jadwal PPDB</h3>
                <div class="text-center py-10 text-gray-500">
                    <i class="fas fa-calendar-day text-4xl mb-4 text-green-500"></i>
                    <p>Jadwal lengkap PPDB akan ditampilkan di sini</p>
                </div>
            </div>
        </section>
    </div>

    <!-- FOOTER -->
    <footer class="bg-gray-800 text-white py-10 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h4 class="text-xl font-bold mb-4">MAN 1 PATI</h4>
                    <p class="text-gray-300">Madrasah Aliyah Negeri 1 Pati merupakan lembaga pendidikan menengah atas
                        yang berkomitmen mencetak generasi unggul dan berakhlak mulia.</p>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Kontak Kami</h4>
                    <div class="space-y-2 text-gray-300">
                        <p><i class="fas fa-map-marker-alt mr-2"></i> Jl. Raya Pati - Kudus KM. 5, Pati</p>
                        <p><i class="fas fa-phone mr-2"></i> (0295) 382000</p>
                        <p><i class="fas fa-envelope mr-2"></i> info@man1pati.sch.id</p>
                    </div>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-green-400 transition-colors">Beranda</a></li>
                        <li><a href="#" class="hover:text-green-400 transition-colors">Persyaratan</a></li>
                        <li><a href="#" class="hover:text-green-400 transition-colors">Jadwal</a></li>
                        <li><a href="#" class="hover:text-green-400 transition-colors">Kontak</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                <p>&copy; 2025 PPDB MAN 1 PATI. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>
</body>

</html>