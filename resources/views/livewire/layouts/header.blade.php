<header
    class="sticky top-0 inset-x-0 flex flex-wrap md:justify-start md:flex-nowrap z-40 w-full
    bg-white border-b border-gray-200 text-sm py-2.5
    lg:ps-[260px] dark:bg-neutral-800 dark:border-neutral-700 transition-all duration-300">
    <nav class="px-4 sm:px-6 flex basis-full items-center w-full mx-auto">


        {{-- 🔸 Logo --}}
        <div class="flex items-center me-auto lg:me-0">
            <a href="{{ auth()->user()->hasRole('superadmin') ? route('superadmin.dashboard') : route('admin.dashboard') }}"
                class="block">
                @if (setting('logo_small'))
                    <img src="{{ asset('storage/' . setting('logo_small')) }}" alt="Dishub Small Logo"
                        class="h-8 w-auto object-contain">
                @else
                    <img src="{{ asset('assets/images/logo-dishub.png') }}" alt="Default Logo"
                        class="h-8 w-auto object-contain">
                @endif
            </a>
        </div>

        {{-- 🔸 Right Section --}}
        <div class="w-full flex items-center justify-end ms-auto gap-x-3">

            {{-- User Dropdown --}}
            <div class="hs-dropdown [--placement:bottom-right] relative inline-flex">
                <button id="hs-dropdown-account" type="button"
                    class="group inline-flex items-center gap-x-2 py-2 px-3 text-sm font-medium rounded-lg border border-transparent text-gray-800 hover:bg-gray-100 dark:text-white dark:hover:bg-neutral-700"
                    aria-haspopup="menu" aria-expanded="false" aria-label="Dropdown">
                    <div
                        class="flex items-center justify-center size-8 rounded-full bg-gray-200 text-gray-700 font-semibold text-xs dark:bg-neutral-700 dark:text-neutral-300">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="hidden md:block text-start">
                        <p class="text-xs text-gray-500 dark:text-neutral-400">Halo,</p>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            {{ Str::limit(auth()->user()->name, 15) }}</p>
                    </div>
                    <svg class="size-4 text-gray-500 dark:text-neutral-500" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>

                <div class="hs-dropdown-menu hidden min-w-60 bg-white shadow-md rounded-xl mt-2 dark:bg-neutral-800 dark:border dark:border-neutral-700"
                    role="menu" aria-labelledby="hs-dropdown-account">

                    <div
                        class="py-3 px-4 bg-gray-50 rounded-t-xl border-b border-gray-100 dark:bg-neutral-900 dark:border-neutral-700">
                        <div class="flex items-center gap-x-3">
                            <div
                                class="flex items-center justify-center size-10 rounded-full bg-gray-200 text-gray-700 font-semibold dark:bg-neutral-700 dark:text-neutral-300">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate dark:text-white">
                                    {{ auth()->user()->name }}
                                </p>
                                <p class="text-xs text-gray-500 truncate dark:text-neutral-400">
                                    {{ ucfirst(auth()->user()->roles->first()->name ?? 'User') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="p-1.5 space-y-0.5">
                        <div
                            class="flex items-center gap-x-3 py-2.5 px-3 rounded-lg text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/10 cursor-pointer">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" x2="9" y1="12" y2="12" />
                            </svg>
                            <livewire:auth.logout />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
