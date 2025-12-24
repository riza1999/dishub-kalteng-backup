<div>
    <div id="hs-application-sidebar"
        class="hs-overlay [--auto-close:lg]
    hs-overlay-open:translate-x-0
    -translate-x-full transition-all duration-300 transform
    w-65 h-[calc(100vh-0px)]
    fixed inset-y-0 start-0 z-60
    bg-white border-e border-gray-200
    lg:block lg:translate-x-0 lg:end-auto lg:bottom-0
    dark:bg-neutral-800 dark:border-neutral-700
    -mt-[12px]">


        <!-- Logo -->
        @role('superadmin')
            <!-- Logo -->
            <div class="w-full px-4 pt-3 lg:pt-7 pb-3 border-b border-gray-200 dark:border-neutral-700">
                <a href="{{ auth()->user()->hasRole('superadmin') ? route('superadmin.dashboard') : route('admin.dashboard') }}"
                    class="block text-center">
                    @if (setting('logo_small'))
                        <img src="{{ asset('storage/' . setting('logo_small')) }}" alt="Dishub Small Logo"
                            class="w-auto h-12 mx-auto object-contain">
                    @else
                        <img src="{{ asset('assets/images/logo-dishub.png') }}" alt="Default Logo"
                            class="w-auto h-12 mx-auto object-contain">
                    @endif
                </a>
            </div>
        @endrole

        @role('admin')
            <div class="w-full px-4 pt-3 lg:pt-7 pb-3 border-b border-gray-200 dark:border-neutral-700">
                <a href="{{ auth()->user()->hasRole('superadmin') ? route('superadmin.dashboard') : route('admin.dashboard') }}"
                    class="block text-center">
                    @if (setting('logo_small'))
                        <img src="{{ asset('storage/' . setting('logo_small')) }}" alt="Dishub Small Logo"
                            class="w-auto h-12 mx-auto object-contain">
                    @else
                        <img src="{{ asset('assets/images/logo-dishub.png') }}" alt="Default Logo"
                            class="w-auto h-12 mx-auto object-contain">
                    @endif
                </a>
            </div>
        @endrole
        <!-- End Logo -->

        <!-- Content -->
        <div
            class="h-full overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-neutral-700 dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500">
            <nav class="hs-accordion-group p-3 w-full flex flex-col flex-wrap" data-hs-accordion-always-open>
                <ul class="flex flex-col space-y-1">

                    {{-- ===================== COMMON MENU (UNTUK SEMUA ROLE) ===================== --}}
                    <li>
                        <a href="{{ auth()->user()->hasRole('superadmin') ? route('superadmin.dashboard') : route('admin.dashboard') }}"
                            class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
            {{ request()->routeIs('superadmin.dashboard') || request()->routeIs('admin.dashboard')
                ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                            <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <polyline points="9 22 9 12 15 12 15 22" />
                            </svg>
                            Dashboard
                        </a>
                    </li>


                    {{-- ===================== SUPERADMIN MENU ===================== --}}
                    @role('superadmin')
                        <li>
                            <a href="{{ route('superadmin.users.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.users.*')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                Users
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('superadmin.blog.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.blog.*')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 19.5V4a2 2 0 0 1 2-2h9.5L20 6.5V20a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z" />
                                    <path d="M14 2v4h4" />
                                    <path d="M8 13h8M8 17h5" />
                                </svg>
                                Blog
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('superadmin.gallery.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.gallery.*')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="16" rx="2" />
                                    <circle cx="9" cy="10" r="2" />
                                    <path d="M21 16l-4.5-4.5a2 2 0 0 0-2.8 0L7 18" />
                                </svg>
                                Galeri
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('superadmin.logo.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.logo.index')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="3" />
                                    <path
                                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33
                                                                                                             1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51
                                                                                                             1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06
                                                                                                             a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09
                                                                                                             a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06
                                                                                                             a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33
                                                                                                             1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09
                                                                                                             a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06
                                                                                                             a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82
                                                                                                             1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09
                                                                                                             a1.65 1.65 0 0 0-1.51 1z" />
                                </svg>
                                Setting Logo
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('superadmin.profileorganization.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.profileorganization.*')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <circle cx="12" cy="12" r="6" />
                                    <circle cx="12" cy="12" r="2" />
                                </svg>
                                Sambutan & Visi Misi
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('superadmin.profiledinas.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.profiledinas.*')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 21h18" />
                                    <path d="M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16" />
                                    <path d="M9 9h.01M15 9h.01M9 13h6" />
                                </svg>
                                Profile & Struktur Organisasi
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('superadmin.produkhukum.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.produkhukum*')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M12 3v18" />
                                    <path d="M5 7h14" />
                                    <path d="M7 7l-3 6h6l-3-6z" />
                                    <path d="M17 7l-3 6h6l-3-6z" />
                                </svg>
                                Produk Hukum
                            </a>
                        </li>

                        <li x-data="{
                            open: {{ request()->routeIs('superadmin.dokumenkinerja*') || request()->routeIs('superadmin.dokumenprestasi*') ? 'true' : 'false' }}
                        }">

                            {{-- TOGGLE --}}
                            <button @click="open = !open"
                                class="w-full flex items-center justify-between gap-x-3.5
               py-2 px-2.5 text-sm rounded-lg transition
               {{ request()->routeIs('superadmin.dokumenkinerja*') || request()->routeIs('superadmin.dokumenprestasi*')
                   ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                   : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <div class="flex items-center gap-x-3.5">
                                    {{-- ICON UTAMA --}}
                                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M6 2h8l4 4v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" />
                                        <path d="M14 2v4h4" />
                                        <path d="M8 12h8" />
                                        <path d="M8 16h6" />
                                    </svg>

                                    <span>Dokumen Instansi</span>
                                </div>

                                {{-- ARROW --}}
                                <svg class="size-4 transition-transform" :class="open ? 'rotate-90' : ''"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            {{-- SUB MENU --}}
                            <ul x-show="open" x-collapse class="mt-1 space-y-1 pl-6">

                                {{-- KINERJA --}}
                                <li>
                                    <a href="{{ route('superadmin.dokumenkinerja.index') }}"
                                        class="flex items-center gap-x-3 py-2 px-2.5 text-sm rounded-lg transition
               {{ request()->routeIs('superadmin.dokumenkinerja*')
                   ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300'
                   : 'text-gray-700 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        Kinerja Instansi
                                    </a>
                                </li>

                                {{-- PRESTASI --}}
                                <li>
                                    <a href="{{ route('superadmin.dokumenprestasi.index') }}"
                                        class="flex items-center gap-x-3 py-2 px-2.5 text-sm rounded-lg transition
               {{ request()->routeIs('superadmin.dokumenprestasi*')
                   ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300'
                   : 'text-gray-700 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        Prestasi Instansi
                                    </a>
                                </li>

                            </ul>
                        </li>


                        <li x-data="{
                            open: {{ request()->routeIs('superadmin.maklumat*') || request()->routeIs('superadmin.standarpelayanan*') ? 'true' : 'false' }}
                        }">
                            {{-- TOGGLE --}}
                            <button @click="open = !open"
                                class="w-full flex items-center justify-between gap-x-3.5
               py-2 px-2.5 text-sm rounded-lg transition
               {{ request()->routeIs('superadmin.maklumat*') || request()->routeIs('superadmin.standarpelayanan*')
                   ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                   : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <div class="flex items-center gap-x-3.5">
                                    {{-- ICON UTAMA --}}
                                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="6" r="2" />
                                        <path d="M9 10h6v3H9z" />
                                        <path d="M3 14h18" />
                                        <path d="M5 14v6" />
                                        <path d="M19 14v6" />
                                    </svg>


                                    <span>Pelayanan Publik</span>
                                </div>

                                {{-- ARROW --}}
                                <svg class="size-4 transition-transform" :class="open ? 'rotate-90' : ''"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            {{-- SUB MENU --}}
                            <ul x-show="open" x-collapse class="mt-1 space-y-1 pl-6">

                                {{-- MAKLUMAT --}}
                                <li>
                                    <a href="{{ route('superadmin.maklumat.index') }}"
                                        class="flex items-center gap-x-3 py-2 px-2.5 text-sm rounded-lg transition
               {{ request()->routeIs('superadmin.maklumat*')
                   ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300'
                   : 'text-gray-700 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        Maklumat Pelayanan
                                    </a>
                                </li>

                                {{-- STANDAR --}}
                                <li>
                                    <a href="{{ route('superadmin.standarpelayanan.index') }}"
                                        class="flex items-center gap-x-3 py-2 px-2.5 text-sm rounded-lg transition
               {{ request()->routeIs('superadmin.standarpelayanan*')
                   ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300'
                   : 'text-gray-700 hover:bg-gray-100 dark:text-neutral-300 dark:hover:bg-neutral-700' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        Standar Pelayanan
                                    </a>
                                </li>

                            </ul>
                        </li>

                        {{-- <li>
                            <a href="{{ route('superadmin.strukturorganisasi.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.strukturorganisasi*')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 21h18" />
                                    <path d="M6 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16" />
                                    <path d="M9 9h.01M15 9h.01M9 13h6" />
                                </svg>
                                Sementara
                            </a>
                        </li> --}}

                        <li>
                            <a href="{{ route('superadmin.contact.edit') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.contact.*')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
                                    <polyline points="22,6 12,13 2,6" />
                                </svg>
                                Kontak Website
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('superadmin.sociallink.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.sociallink.*')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M2 12h20M12 2a15.3 15.3 0 0 1 0 20M12 2a15.3 15.3 0 0 0 0 20" />
                                </svg>
                                Social Media
                            </a>
                        </li>

                        {{-- <li>
                            <a href="{{ route('superadmin.rate-limit.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('superadmin.rate-limit.index')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                Limit Log
                            </a>
                        </li> --}}
                    @endrole


                    {{-- ===================== ADMIN MENU ===================== --}}
                    @role('admin')
                        <li>
                            <a href="{{ route('admin.blog.index') }}"
                                class="flex items-center gap-x-3.5 py-2 px-2.5 text-sm rounded-lg
                {{ request()->routeIs('admin.blog.index', 'admin.blog.create', 'admin.blog.edit')
                    ? 'bg-gray-100 text-gray-800 dark:bg-neutral-700 dark:text-white'
                    : 'text-gray-800 hover:bg-gray-100 dark:bg-neutral-800 dark:hover:bg-neutral-700 dark:text-neutral-200' }}">
                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 19.5V4a2 2 0 0 1 2-2h9.5L20 6.5V20a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z" />
                                    <path d="M14 2v4h4" />
                                    <path d="M8 13h8M8 17h5" />
                                </svg>
                                Blog/Berita
                            </a>
                        </li>
                    @endrole

                </ul>

            </nav>
        </div>
        <!-- End Content -->
    </div>
</div>
</div>
