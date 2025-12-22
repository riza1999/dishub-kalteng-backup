<div>
    <style>
        .tab-button {
            position: relative;
            transition: all .3s ease;
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            border-radius: 2px 2px 0 0;
        }

        .tab-button.active {
            background: #eff6ff;
            color: #2563eb;
        }

        .dark .tab-button.active {
            background: rgba(37, 99, 235, .2);
            color: #93c5fd;
        }

        .fade-in {
            animation: fadeIn .6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Enhanced Card Styles */
        .profile-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: visible;
        }

        .profile-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.15);
        }

        .photo-container {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #fecdd3 0%, #fda4af 100%);
        }

        .photo-container img {
            transition: transform 0.4s ease;
        }

        .profile-card:hover .photo-container img {
            transform: scale(1.03);
        }

        .accent-line {
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #4f46e5);
            margin: 0 20px;
        }

        .name-title {
            font-weight: 700;
            color: #1f2937;
            font-size: 1.125rem;
            line-height: 1.4;
            margin-bottom: 4px;
            text-align: center;
        }

        .dark .name-title {
            color: #f9fafb;
        }

        .role-text {
            font-size: 0.875rem;
            color: #6b7280;
            line-height: 1.5;
            text-align: center;
        }

        .dark .role-text {
            color: #9ca3af;
        }

        .action-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            transform: translate(-50%, -50%);
            transition: width 0.5s, height 0.5s;
        }

        .action-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .action-btn:active {
            transform: scale(0.97);
        }

        /* Pagination Styles */
        .pagination-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 3rem;
            flex-wrap: wrap;
            padding: 0 1rem;
        }

        .pagination-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            cursor: pointer;
            border: none;
            font-size: 0.875rem;
            white-space: nowrap;
        }

        .pagination-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .pagination-btn:active:not(:disabled) {
            transform: translateY(0);
        }

        .pagination-btn:disabled {
            background: linear-gradient(135deg, #9ca3af 0%, #6b7280 100%);
            cursor: not-allowed;
            opacity: 0.5;
            box-shadow: none;
        }

        .pagination-info {
            padding: 0.625rem 1.25rem;
            background: white;
            border-radius: 10px;
            font-weight: 600;
            color: #4b5563;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            font-size: 0.875rem;
            min-width: 70px;
            text-align: center;
        }

        .dark .pagination-info {
            background: #262626;
            color: #d1d5db;
        }

        .pagination-btn svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* Mobile Responsive */
        @media (max-width: 640px) {
            .pagination-container {
                gap: 0.5rem;
            }

            .pagination-btn {
                padding: 0.5rem 1rem;
                font-size: 0.8125rem;
                border-radius: 8px;
            }

            .pagination-btn svg {
                width: 16px;
                height: 16px;
            }

            .pagination-info {
                padding: 0.5rem 1rem;
                font-size: 0.8125rem;
                min-width: 60px;
            }
        }

        @media (max-width: 400px) {
            .pagination-btn span {
                display: none;
            }

            .pagination-btn {
                padding: 0.625rem;
                min-width: 44px;
                justify-content: center;
            }
        }
    </style>

    <section id="dinas"
        class="scroll-mt-14 py-20 bg-gradient-to-br from-gray-50 to-indigo-50
    dark:from-neutral-900 dark:to-neutral-800">

        <div class="container mx-auto px-4 max-w-7xl">

            {{-- HEADER --}}
            <div class="text-center mb-16">
                <span
                    class="inline-block px-4 py-2 bg-indigo-100 dark:bg-indigo-900/30
                    text-indigo-600 dark:text-indigo-400 rounded-full text-sm font-semibold mb-4">
                    🏢 Profil Dinas
                </span>

                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-neutral-100 mb-4">
                    Dinas Perhubungan
                </h2>

                <p class="text-gray-600 dark:text-neutral-400 max-w-2xl mx-auto text-lg">
                    Provinsi Kalimantan Tengah
                </p>
            </div>

            {{-- TABS --}}
            <div class="flex justify-center mb-12">
                <div
                    class="inline-flex bg-white dark:bg-neutral-800
                    rounded-xl shadow-md border border-gray-100 dark:border-neutral-700
                    p-2 gap-2">

                    <button onclick="showTab('profil')" id="profilTab"
                        class="tab-button active px-6 py-2.5 rounded-lg font-semibold">
                        🏢 Data Profil Dinas
                    </button>

                    <button onclick="showTab('struktur')" id="strukturTab"
                        class="tab-button px-6 py-2.5 rounded-lg font-semibold">
                        🧑‍🤝‍🧑 Struktur Organisasi
                    </button>
                </div>
            </div>

            {{-- ================= PROFIL DINAS ================= --}}
            <div id="profilContent" class="fade-in">

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-x-6 gap-y-10 justify-items-center"
                    id="profileGrid">

                    @forelse ($profilDinas as $profile)
                        <div class="profile-card profile-item w-full max-w-[280px]
                bg-white dark:bg-neutral-800
                rounded-2xl shadow-md
                overflow-hidden"
                            style="display: none;">

                            {{-- FOTO (PORTRAIT SERAGAM) --}}
                            <div class="photo-container aspect-[3/4] flex items-end justify-center">
                                @if ($profile->foto)
                                    <img src="{{ asset('storage/' . $profile->foto) }}" alt="{{ $profile->nama }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <div class="flex flex-col items-center justify-center h-full">
                                        <svg class="w-20 h-20 mb-2
        text-gray-400 dark:text-white/60"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>

                                        <span class="text-xs font-medium
        text-gray-500 dark:text-white/80">
                                            Foto Tidak Tersedia
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- ACCENT LINE --}}
                            <div class="accent-line"></div>

                            {{-- CONTENT --}}
                            <div class="p-5 pb-6">
                                <div class="min-h-[90px] mb-4 flex flex-col items-center justify-center">
                                    <h3 class="name-title min-h-[50px] flex items-center justify-center capitalize">
                                        {{ $profile->nama }}
                                    </h3>

                                    @if ($profile->jabatan)
                                        <p class="role-text capitalize">
                                            {{ $profile->jabatan }}
                                        </p>
                                    @endif
                                </div>

                                {{-- ACTION BUTTONS --}}
                                <div class="flex gap-2 justify-center">

                                    {{-- LHKPN --}}
                                    @if ($profile->lhkpn_type === 'embed' && $profile->lhkpn_embed_url)
                                        <a href="{{ $profile->lhkpn_embed_url }}" target="_blank"
                                            class="action-btn flex items-center justify-center px-4 py-2.5
                                rounded-lg text-xs
                                bg-blue-500 hover:bg-blue-600
                                text-white transition shadow-sm hover:shadow-md
                                relative z-10">
                                            LHKPN
                                        </a>
                                    @elseif ($profile->lhkpn_type === 'pdf' && $profile->lhkpn_pdf_path)
                                        <a href="{{ asset('storage/' . $profile->lhkpn_pdf_path) }}" target="_blank"
                                            class="action-btn flex items-center justify-center px-4 py-2.5
                                rounded-lg text-xs
                                bg-blue-500 hover:bg-blue-600
                                text-white transition shadow-sm hover:shadow-md
                                relative z-10">
                                            LHKPN
                                        </a>
                                    @endif

                                    {{-- SELENGKAPNYA --}}
                                    @if ($profile->detail_type === 'embed' && $profile->detail_embed_url)
                                        <a href="{{ $profile->detail_embed_url }}" target="_blank"
                                            class="action-btn flex items-center justify-center px-4 py-2.5
                                rounded-lg text-xs
                                bg-indigo-500 hover:bg-indigo-600
                                text-white transition shadow-sm hover:shadow-md
                                relative z-10">
                                            Selengkapnya
                                        </a>
                                    @elseif ($profile->detail_type === 'pdf' && $profile->detail_pdf_path)
                                        <a href="{{ asset('storage/' . $profile->detail_pdf_path) }}" target="_blank"
                                            class="action-btn flex items-center justify-center px-4 py-2.5
                                rounded-lg text-xs
                                bg-indigo-500 hover:bg-indigo-600
                                text-white transition shadow-sm hover:shadow-md
                                relative z-10">
                                            Selengkapnya
                                        </a>
                                    @endif

                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-20">
                            <div class="inline-block p-8 bg-white dark:bg-neutral-800 rounded-2xl shadow-lg">
                                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="text-gray-500 dark:text-neutral-400 font-medium">
                                    Data profil dinas belum tersedia.
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>

                {{-- PAGINATION CONTROLS --}}
                <div class="pagination-container">
                    <button onclick="previousPage()" id="prevBtn" class="pagination-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Previous</span>
                    </button>

                    <div class="pagination-info" id="pageInfo">
                        <span id="currentPageDisplay">1</span> / <span id="totalPagesDisplay">1</span>
                    </div>

                    <button onclick="nextPage()" id="nextBtn" class="pagination-btn">
                        <span>Next</span>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- ================= STRUKTUR ORGANISASI ================= --}}
            <div id="strukturContent" class="hidden fade-in">
                <div
                    class="bg-white dark:bg-neutral-800
        rounded-xl shadow-md border border-gray-100 dark:border-neutral-700
        p-6">

                    @if ($strukturorganisasi && $strukturorganisasi->foto)
                        <div class="flex justify-center">
                            <img src="{{ asset('storage/' . $strukturorganisasi->foto) }}" alt="Struktur Organisasi"
                                class="w-full max-w-5xl object-contain rounded-lg">
                        </div>
                    @else
                        <div class="text-center text-gray-500 dark:text-neutral-400">
                            Struktur organisasi belum tersedia.
                        </div>
                    @endif

                </div>
            </div>


        </div>

        {{-- SCRIPT --}}
        <script>
            /* =============================
           STATE
        ============================= */
            let currentPage = 1;
            const itemsPerPage = 5;
            let totalItems = 0;
            let totalPages = 1;
            let isInitialLoad = true;

            /* =============================
               INIT PAGINATION
            ============================= */
            function initPagination() {
                const items = document.querySelectorAll('.profile-item');
                totalItems = items.length;
                totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));

                showPage(1, true); // true = initial load (NO SCROLL)
            }

            /* =============================
               SHOW PAGE
            ============================= */
            function showPage(page, silent = false) {
                const items = document.querySelectorAll('.profile-item');
                const start = (page - 1) * itemsPerPage;
                const end = start + itemsPerPage;

                items.forEach((item, index) => {
                    item.style.display = (index >= start && index < end) ?
                        'block' :
                        'none';
                });

                currentPage = page;
                updatePaginationDisplay();

                // ❌ JANGAN scroll saat load pertama
                if (!silent && !isInitialLoad) {
                    const grid = document.getElementById('profileGrid');
                    if (grid) {
                        grid.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }

                isInitialLoad = false;
            }

            /* =============================
               PAGINATION UI
            ============================= */
            function updatePaginationDisplay() {
                document.getElementById('currentPageDisplay').textContent = currentPage;
                document.getElementById('totalPagesDisplay').textContent = totalPages;

                document.getElementById('prevBtn').disabled = currentPage === 1;
                document.getElementById('nextBtn').disabled = currentPage === totalPages;
            }

            /* =============================
               PAGINATION ACTIONS
            ============================= */
            function nextPage() {
                if (currentPage < totalPages) {
                    showPage(currentPage + 1);
                }
            }

            function previousPage() {
                if (currentPage > 1) {
                    showPage(currentPage - 1);
                }
            }

            /* =============================
               TAB SWITCHING
            ============================= */
            function showTab(tab) {
                const profilTab = document.getElementById('profilTab');
                const strukturTab = document.getElementById('strukturTab');
                const profilContent = document.getElementById('profilContent');
                const strukturContent = document.getElementById('strukturContent');

                if (tab === 'profil') {
                    profilTab.classList.add('active');
                    strukturTab.classList.remove('active');
                    profilContent.classList.remove('hidden');
                    strukturContent.classList.add('hidden');
                } else {
                    strukturTab.classList.add('active');
                    profilTab.classList.remove('active');
                    strukturContent.classList.remove('hidden');
                    profilContent.classList.add('hidden');
                }
            }

            /* =============================
               INIT ON LOAD
            ============================= */
            document.addEventListener('DOMContentLoaded', () => {
                initPagination();
            });
        </script>

    </section>
</div>
