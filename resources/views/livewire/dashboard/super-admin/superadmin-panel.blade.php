@section('title', 'Super Admin Dashboard')

<div class="p-4 sm:p-6 lg:p-8 space-y-8">

    <!-- HEADER SECTION -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Dashboard Overview</h1>
        <p class="text-gray-600 dark:text-neutral-400">Selamat datang kembali! Berikut ringkasan aktivitas sistem Anda.
        </p>
    </div>

    {{-- Style Graphic --}}
    @push('style')
        <style>
            /* Tooltip fix untuk ApexCharts Dark Mode */
            .apexcharts-tooltip.apexcharts-theme-dark {
                background: rgba(31, 41, 55, 0.95) !important;
                /* bg-neutral-800 transparan */
                color: #f3f4f6 !important;
                /* text-gray-100 */
                border: 1px solid rgba(75, 85, 99, 0.6) !important;
                /* border abu */
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.6) !important;
                backdrop-filter: blur(6px);
                border-radius: 10px !important;
            }

            /* Tooltip title */
            .apexcharts-tooltip-title {
                background: transparent !important;
                color: #d1d5db !important;
                /* text-gray-300 */
                border-bottom: 1px solid rgba(107, 114, 128, 0.3) !important;
            }

            /* Tooltip text (value) */
            .apexcharts-tooltip-text-y-value {
                color: #ffffff !important;
                font-weight: 600 !important;
            }
        </style>
    @endpush

    <!-- GRID STATISTIC - Enhanced with Icons & Gradients -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4 lg:gap-6">
        @php
            $stats = [
                [
                    'label' => 'Total Users',
                    'value' => $totalUsers ?? 0,
                    'icon' => '👥',
                    'gradient' => 'from-blue-500 to-blue-600',
                ],
                [
                    'label' => 'Total Admin',
                    'value' => $totalAdmins ?? 0,
                    'icon' => '👨‍💼',
                    'gradient' => 'from-purple-500 to-purple-600',
                ],
                [
                    'label' => 'Total Blog',
                    'value' => $totalBlogs ?? 0,
                    'icon' => '📝',
                    'gradient' => 'from-green-500 to-green-600',
                ],
                [
                    'label' => 'Active Blogs',
                    'value' => $activeBlogs ?? 0,
                    'icon' => '✅',
                    'gradient' => 'from-emerald-500 to-emerald-600',
                ],
                [
                    'label' => 'Total Galleries',
                    'value' => $totalGalleries ?? 0,
                    'icon' => '🖼️',
                    'gradient' => 'from-orange-500 to-orange-600',
                ],
            ];
        @endphp

        @foreach ($stats as $stat)
            <div
                class="relative overflow-hidden bg-white dark:bg-neutral-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group">
                <!-- Gradient Background -->
                <div
                    class="absolute inset-0 bg-gradient-to-br {{ $stat['gradient'] }} opacity-0 group-hover:opacity-10 transition-opacity duration-300">
                </div>

                <div class="relative p-6">
                    <!-- Icon -->
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $stat['gradient'] }} flex items-center justify-center text-2xl shadow-lg">
                            {{ $stat['icon'] }}
                        </div>
                    </div>

                    <!-- Content -->
                    <div>
                        <p
                            class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-neutral-400 mb-2">
                            {{ $stat['label'] }}
                        </p>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white">
                            {{ number_format($stat['value']) }}
                        </h3>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <!-- END GRID -->

    <!-- CHARTS SECTION -->
    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Produktivitas Penulis -->
        <div
            class="bg-white dark:bg-neutral-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-neutral-700">
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-6">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center text-3xl">
                        🏆
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">
                            Produktivitas Penulis
                        </h2>
                        <p class="text-sm text-indigo-100 mt-1">Jumlah berita yang ditulis bulan ini</p>
                    </div>
                </div>
            </div>
            <div class="p-6 bg-gray-50 dark:bg-neutral-900/50">
                <div id="chart-top-authors"></div>
            </div>
        </div>

        <!-- Aktivitas Blog -->
        <div
            class="bg-white dark:bg-neutral-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-neutral-700">
            <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-6">
                <div class="flex items-center gap-3">
                    <div
                        class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center text-3xl">
                        📊
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">
                            Aktivitas Blog
                        </h2>
                        <p class="text-sm text-green-100 mt-1">Perbandingan blog aktif vs nonaktif</p>
                    </div>
                </div>
            </div>
            <div class="p-6 bg-gray-50 dark:bg-neutral-900/50">
                <div id="chart-blog-activity"></div>
            </div>
        </div>
    </div>
    <!-- END CHARTS -->

    <!-- LATEST USERS TABLE -->
    <div
        class="bg-white dark:bg-neutral-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-neutral-700">
        <div
            class="bg-gradient-to-r from-slate-50 to-gray-100 dark:from-neutral-800 dark:to-neutral-900 px-6 py-6 border-b border-gray-200 dark:border-neutral-700">
            <div class="flex items-center gap-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center text-2xl shadow-lg">
                    👤
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Latest Users</h2>
                    <p class="text-sm text-gray-600 dark:text-neutral-400">Daftar 5 pengguna terakhir yang mendaftar</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                <thead class="bg-gray-50 dark:bg-neutral-900">
                    <tr>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                            #
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                            Nama
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                            Email
                        </th>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-neutral-300 uppercase tracking-wider">
                            Tanggal Daftar
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-neutral-800 divide-y divide-gray-200 dark:divide-neutral-700">
                    @forelse ($latestUsers as $index => $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-neutral-700/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-sm font-semibold">
                                    {{ $index + 1 }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div
                                        class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center text-white font-semibold mr-3">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ $user->name }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-400">
                                {{ $user->email }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                    {{ $user->created_at->format('d M Y') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div
                                        class="w-16 h-16 rounded-full bg-gray-100 dark:bg-neutral-700 flex items-center justify-center mb-4">
                                        <span class="text-3xl">📭</span>
                                    </div>
                                    <p class="text-gray-500 dark:text-neutral-400 font-medium">
                                        Belum ada data pengguna
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <!-- END TABLE -->
</div>

{{-- Script style --}}

{{-- CHARTS SCRIPT --}}
@push('scripts')
    <script src="{{ asset('assets/vendor/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const darkMode = document.documentElement.classList.contains('dark');

            // === PRODUKTIVITAS PENULIS ===
            const authors = @json($topAuthors->pluck('user.name'));
            const totals = @json($topAuthors->pluck('total'));

            if (authors.length > 0) {
                new ApexCharts(document.querySelector("#chart-top-authors"), {
                    chart: {
                        type: 'bar',
                        height: 350,
                        toolbar: {
                            show: false
                        },
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 800
                        },
                    },
                    series: [{
                        name: 'Berita Ditulis',
                        data: totals
                    }],
                    xaxis: {
                        categories: authors,
                        labels: {
                            style: {
                                colors: darkMode ? '#e5e7eb' : '#4b5563',
                                fontSize: '13px',
                                fontWeight: 500
                            }
                        },
                        axisTicks: {
                            show: false
                        },
                        axisBorder: {
                            show: false
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                colors: darkMode ? '#e5e7eb' : '#4b5563',
                                fontWeight: 500
                            }
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 8,
                            barHeight: '40%',
                            distributed: true,
                        }
                    },
                    colors: [
                        '#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444'
                    ],
                    dataLabels: {
                        enabled: true,
                        style: {
                            colors: ['#ffffff'],
                            fontWeight: 700,
                            fontSize: '12px'
                        },
                        formatter: val => val + ' berita',
                        offsetX: 0
                    },
                    grid: {
                        borderColor: darkMode ? '#374151' : '#e5e7eb',
                        strokeDashArray: 4,
                        xaxis: {
                            lines: {
                                show: true
                            }
                        },
                        yaxis: {
                            lines: {
                                show: false
                            }
                        }
                    },
                    tooltip: {
                        theme: darkMode ? 'dark' : 'light',
                        y: {
                            formatter: val => `${val} berita`
                        },
                        style: {
                            fontSize: '13px'
                        }
                    },
                    legend: {
                        show: false
                    }
                }).render();
            }

            // === AKTIVITAS BLOG ===
            const activeData = @json(array_values($blogActivityData['active']));
            const inactiveData = @json(array_values($blogActivityData['inactive']));
            const blogLabels = @json($userGrowthLabels);

            if (activeData.length > 0 || inactiveData.length > 0) {
                new ApexCharts(document.querySelector("#chart-blog-activity"), {
                    chart: {
                        type: 'bar',
                        height: 350,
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
                            name: 'Aktif',
                            data: activeData
                        },
                        {
                            name: 'Nonaktif',
                            data: inactiveData
                        }
                    ],
                    xaxis: {
                        categories: blogLabels,
                        labels: {
                            style: {
                                colors: darkMode ? '#d1d5db' : '#374151',
                                fontWeight: 500
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                colors: darkMode ? '#d1d5db' : '#374151',
                                fontWeight: 500
                            }
                        }
                    },
                    plotOptions: {
                        bar: {
                            columnWidth: '50%',
                            borderRadius: 8
                        }
                    },
                    colors: ['#10b981', '#ef4444'],
                    dataLabels: {
                        enabled: false
                    },
                    grid: {
                        borderColor: darkMode ? '#374151' : '#e5e7eb',
                        strokeDashArray: 4
                    },
                    tooltip: {
                        theme: darkMode ? 'dark' : 'light',
                        y: {
                            formatter: val => `${val} berita`
                        },
                        style: {
                            fontSize: '13px'
                        }
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'right',
                        labels: {
                            colors: darkMode ? '#e5e7eb' : '#374151'
                        },
                        markers: {
                            radius: 4
                        }
                    }
                }).render();
            }
        });
    </script>
@endpush
