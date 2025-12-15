<div class="mt-7 bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-700 rounded-xl shadow-2xs">
    <div class="p-4 sm:p-3">
        <!-- Header -->
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl shadow-lg mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Welcome Back</h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Sign in to continue to your account</p>
        </div>

        <!-- Card -->
        <div
            class="bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-2xl shadow-xl backdrop-blur-sm">
            <div class="p-8">
                <!-- Form -->
                <form wire:submit.prevent="login" class="space-y-5">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
                            Email address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input type="email" id="email" wire:model="email"
                                class="py-3 px-4 pl-11 block w-full
                                      border border-gray-300 dark:border-neutral-700 rounded-xl text-sm
                                      bg-white dark:bg-neutral-800 text-gray-900 dark:text-gray-200
                                      placeholder-gray-400 dark:placeholder-gray-500
                                      focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:focus:ring-blue-500/40
                                      transition-all duration-200"
                                placeholder="you@example.com" required>
                        </div>
                        @error('email')
                            <p class="text-xs text-red-600 mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Password
                            </label>

                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input type="password" id="password" wire:model="password"
                                class="py-3 px-4 pl-11 block w-full
                                      border border-gray-300 dark:border-neutral-700 rounded-xl text-sm
                                      bg-white dark:bg-neutral-800 text-gray-900 dark:text-gray-200
                                      placeholder-gray-400 dark:placeholder-gray-500
                                      focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:focus:ring-blue-500/40
                                      transition-all duration-200"
                                placeholder="••••••••" required>
                        </div>
                        @error('password')
                            <p class="text-xs text-red-600 mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input id="remember" type="checkbox" wire:model="remember"
                            class="w-4 h-4 border-gray-300 dark:border-neutral-700 rounded text-blue-600 focus:ring-2 focus:ring-blue-500/20 dark:bg-neutral-800 transition-all">
                        <label for="remember" class="ml-3 text-sm text-gray-700 dark:text-gray-300">
                            Remember me
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold
                               rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 text-white
                               hover:from-blue-700 hover:to-purple-700
                               focus:outline-none focus:ring-2 focus:ring-blue-500/50
                               transform hover:scale-[1.02] active:scale-[0.98]
                               transition-all duration-200
                               disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none
                               shadow-lg shadow-blue-500/30">
                        <span>Sign in</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </form>
                <!-- End Form -->
            </div>

            <!-- Footer -->
            <div
                class="px-8 py-6 bg-gray-50 dark:bg-neutral-800/50 border-t border-gray-200 dark:border-neutral-800 rounded-b-2xl">
                <a href="{{ route('landing') }}"
                    class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold
          rounded-xl bg-gradient-to-r from-purple-600 to-blue-600 text-white
          hover:from-purple-700 hover:to-blue-700
          focus:outline-none focus:ring-2 focus:ring-purple-500/50
          transform hover:scale-[1.02] active:scale-[0.98]
          transition-all duration-200
          disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none
          shadow-lg shadow-purple-500/30">

                    <!-- Arrow LEFT -->
                    <svg class="w-4 h-4 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 7l-5 5m0 0l5 5m-5-5h14" />
                    </svg>

                    <span>Halaman Utama Berita</span>
                </a>

            </div>
        </div>

        <!-- Additional Info -->
        <p class="mt-6 text-center text-xs text-gray-500 dark:text-gray-500">
            By signing in, you agree to our
            <a href="#" class="text-blue-600 dark:text-blue-400 hover:underline">Terms of Service</a> and
            <a href="#" class="text-blue-600 dark:text-blue-400 hover:underline">Privacy Policy</a>
        </p>
    </div>
</div>
