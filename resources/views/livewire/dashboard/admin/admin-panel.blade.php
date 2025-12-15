@section('title', 'Dashboard Admin')

<div
    class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-neutral-900 dark:to-neutral-800 p-4 sm:p-6 lg:p-8">
    <div class="max-w-7xl mx-auto space-y-8">

        {{-- ====================== --}}
        {{-- 👋 HEADER WELCOME --}}
        {{-- ====================== --}}
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-8 text-white">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Selamat Datang Kembali! 👋</h1>
                    <p class="text-blue-100">Mari lihat progres menulis Anda hari ini</p>
                </div>
                <div class="bg-white/20 backdrop-blur-sm rounded-xl px-6 py-3">
                    <p class="text-sm text-blue-100">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
        </div>

        {{-- ====================== --}}
        {{-- 📊 STATISTIK CARDS --}}
        {{-- ====================== --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Card 1 --}}
            <div
                class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                        <span class="text-blue-600 dark:text-blue-400 text-sm font-semibold">Total</span>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white mb-1">{{ $totalBlogs }}</h3>
                    <p class="text-gray-600 dark:text-neutral-400 text-sm">Total Berita Saya</p>
                </div>
                <div class="h-1 bg-gradient-to-r from-blue-400 to-blue-600"></div>
            </div>

            {{-- Card 2 --}}
            <div
                class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="bg-green-100 dark:bg-green-900/30 p-3 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="text-green-600 dark:text-green-400 text-sm font-semibold">Aktif</span>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white mb-1">{{ $activeBlogs }}</h3>
                    <p class="text-gray-600 dark:text-neutral-400 text-sm">Berita Aktif</p>
                </div>
                <div class="h-1 bg-gradient-to-r from-green-400 to-green-600"></div>
            </div>

            {{-- Card 3 --}}
            <div
                class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="bg-amber-100 dark:bg-amber-900/30 p-3 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="text-amber-600 dark:text-amber-400 text-sm font-semibold">Bulan Ini</span>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white mb-1">{{ $thisMonthBlogs ?? '0' }}</h3>
                    <p class="text-gray-600 dark:text-neutral-400 text-sm">Berita Bulan Ini</p>
                </div>
                <div class="h-1 bg-gradient-to-r from-amber-400 to-amber-600"></div>
            </div>

            {{-- Card 4 --}}
            <div
                class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="bg-cyan-100 dark:bg-cyan-900/30 p-3 rounded-xl group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12a9 9 0 1018 0A9 9 0 003 12zm9-4v4l3 3" />
                            </svg>
                        </div>
                        <span class="text-cyan-600 dark:text-cyan-400 text-sm font-semibold">Mingguan</span>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white mb-1">{{ $weeklyBlogs }}</h3>
                    <p class="text-gray-600 dark:text-neutral-400 text-sm">Aktivitas Minggu Ini</p>
                </div>
                <div class="h-1 bg-gradient-to-r from-cyan-400 to-cyan-600"></div>
            </div>
        </div>

        {{-- ====================== --}}
        {{-- 📈 GRAFIK --}}
        {{-- ====================== --}}
        <div class="grid lg:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg overflow-hidden">
                <div
                    class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-neutral-700 dark:to-neutral-800 px-6 py-5 border-b border-gray-200 dark:border-neutral-700">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        📊 Aktivitas Menulis {{ date('Y') }}
                    </h2>
                    <p class="text-sm text-gray-600 dark:text-neutral-400 mt-1">Jumlah berita per bulan</p>
                </div>
                <div class="p-6">
                    <div id="chart-blog-monthly"></div>
                </div>
            </div>

            <div class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg overflow-hidden">
                <div
                    class="bg-gradient-to-r from-green-50 to-green-100 dark:from-neutral-700 dark:to-neutral-800 px-6 py-5 border-b border-gray-200 dark:border-neutral-700">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        📈 Status Berita
                    </h2>
                    <p class="text-sm text-gray-600 dark:text-neutral-400 mt-1">Perbandingan aktif vs nonaktif</p>
                </div>
                <div class="p-6">
                    <div id="chart-blog-status"></div>
                </div>
            </div>
        </div>

                {{-- ====================== --}}
        {{-- 🗂️ BERITA & PENULIS --}}
        {{-- ====================== --}}
        <div class="grid lg:grid-cols-3 gap-6">
            {{-- Berita Terbaru --}}
            <div class="lg:col-span-2 bg-white dark:bg-neutral-800 rounded-2xl shadow-lg overflow-hidden">
                <div
                    class="bg-gradient-to-r from-indigo-50 to-indigo-100 dark:from-neutral-700 dark:to-neutral-800 px-6 py-5 border-b border-gray-200 dark:border-neutral-700">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        <span class="text-2xl">📰</span>
                        Berita Terbaru
                    </h2>
                    <p class="text-sm text-gray-600 dark:text-neutral-400 mt-1">5 berita terakhir yang kamu buat</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                        <thead class="bg-gray-50 dark:bg-neutral-700/50">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    Judul</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                                    Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                            @forelse ($recentBlogs as $item)
                                <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/30 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $item->title }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($item->is_active)
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Aktif
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-neutral-400">
                                        {{ $item->created_at->translatedFormat('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center">
                                        <div
                                            class="flex flex-col items-center justify-center text-gray-500 dark:text-gray-400">
                                            <svg class="w-16 h-16 mb-4 text-gray-300 dark:text-neutral-600"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <p class="text-sm font-medium">Belum ada berita</p>
                                            <p class="text-xs mt-1">Mulai menulis berita pertamamu!</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Top Penulis --}}
            <div class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg overflow-hidden">
                <div
                    class="bg-gradient-to-r from-yellow-50 to-yellow-100 dark:from-neutral-700 dark:to-neutral-800 px-6 py-5 border-b border-gray-200 dark:border-neutral-700">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        <span class="text-2xl">🏆</span>
                        Top Penulis
                    </h2>
                    <p class="text-sm text-gray-600 dark:text-neutral-400 mt-1">Bulan ini</p>
                </div>
                <div class="p-6">
                    <ul class="space-y-4">
                        @foreach ($topAuthors as $index => $author)
                            <li
                                class="flex items-center justify-between p-4 bg-gray-50 dark:bg-neutral-700/30 rounded-xl hover:bg-gray-100 dark:hover:bg-neutral-700/50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex items-center justify-center w-10 h-10 rounded-full {{ $index === 0 ? 'bg-yellow-400 text-yellow-900' : ($index === 1 ? 'bg-gray-300 text-gray-700' : 'bg-orange-300 text-orange-900') }} font-bold text-sm">
                                        #{{ $index + 1 }}
                                    </div>
                                    <span class="font-semibold text-gray-800 dark:text-white">
                                        {{ $author->user->name ?? 'Unknown' }}
                                    </span>
                                </div>
                                <span
                                    class="inline-flex items-center px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 rounded-full text-xs font-semibold">
                                    {{ $author->total }} berita
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- ====================== --}}
        {{-- ⚡ AKSI CEPAT --}}
        {{-- ====================== --}}
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-xl p-8">
            <h3 class="text-2xl font-bold text-white mb-6 text-center">Aksi Cepat</h3>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="{{ route('admin.blog.create') }}"
                    class="group inline-flex items-center gap-2 px-6 py-3 bg-white text-blue-600 rounded-xl font-semibold hover:bg-blue-50 transform hover:scale-105 transition-all duration-300 shadow-lg">
                    <svg class="w-5 h-5 group-hover:rotate-90 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Berita
                </a>
                <a href="{{ route('admin.blog.index') }}"
                    class="group inline-flex items-center gap-2 px-6 py-3 bg-white/20 backdrop-blur-sm text-white rounded-xl font-semibold hover:bg-white/30 transform hover:scale-105 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Berita Saya
                </a>
                <a href="{{ route('admin.blog.all') }}"
                    class="group inline-flex items-center gap-2 px-6 py-3 bg-yellow-400 text-yellow-900 rounded-xl font-semibold hover:bg-yellow-300 transform hover:scale-105 transition-all duration-300 shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                    </svg>
                    Semua Berita
                </a>
            </div>
        </div>

        {{-- ====================== --}}
        {{-- 💬 MOTIVASI --}}
        {{-- ====================== --}}
        <div
            class="bg-white dark:bg-neutral-800 rounded-2xl shadow-lg p-8 text-center border-4 border-dashed border-blue-200 dark:border-blue-900/30">
            <div class="text-5xl mb-4">🎉</div>
            <p class="text-lg text-gray-700 dark:text-neutral-300">
                Kamu sudah menulis <span
                    class="text-3xl font-bold text-blue-600 dark:text-blue-400 mx-2">{{ $thisMonthBlogs }}</span>
                berita bulan ini
            </p>
            <p class="text-gray-600 dark:text-neutral-400 mt-2 text-sm">Terus produktif dan tetap semangat! 💪✨</p>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('assets/vendor/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rawData = @json($monthlyBlogs);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const monthlyData = Array.from({
                length: 12
            }, (_, i) => rawData[i + 1] ?? 0);
            const active = {{ $activeBlogs }};
            const inactive = {{ $totalBlogs - $activeBlogs }};

            // Detect mode
            const isDark = document.documentElement.classList.contains('dark');
            const tooltipTheme = isDark ? 'dark' : 'light';
            const tooltipColors = isDark ? '#F3F4F6' : '#111827';

            // Chart Bulanan
            new ApexCharts(document.querySelector("#chart-blog-monthly"), {
                chart: {
                    type: "bar",
                    height: 300,
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800
                    }
                },
                series: [{
                    name: "Jumlah Berita",
                    data: monthlyData
                }],
                xaxis: {
                    categories: months,
                    labels: {
                        style: {
                            colors: '#9CA3AF'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#9CA3AF'
                        }
                    }
                },
                colors: ['#2563eb'],
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        columnWidth: '50%',
                        dataLabels: {
                            position: 'top'
                        }
                    }
                },
                dataLabels: {
                    enabled: false
                },
                grid: {
                    borderColor: '#E5E7EB',
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: tooltipTheme,
                    style: {
                        fontSize: '13px',
                        color: tooltipColors
                    },
                    y: {
                        formatter: val => `${val} berita`
                    }
                }
            }).render();

            // Chart Status
            new ApexCharts(document.querySelector("#chart-blog-status"), {
                chart: {
                    type: 'donut',
                    height: 300,
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800
                    }
                },
                series: [active, inactive],
                labels: ['Aktif', 'Nonaktif'],
                colors: ['#16a34a', '#dc2626'],
                legend: {
                    position: 'bottom',
                    fontSize: '14px'
                },
                tooltip: {
                    theme: tooltipTheme,
                    style: {
                        fontSize: '13px',
                        color: tooltipColors
                    },
                    y: {
                        formatter: val => `${val} berita`
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total Berita',
                                    fontSize: '16px',
                                    color: tooltipColors
                                }
                            }
                        }
                    }
                },
                stroke: {
                    width: 2,
                    colors: ['#fff']
                }
            }).render();
        });
    </script>
@endpush
