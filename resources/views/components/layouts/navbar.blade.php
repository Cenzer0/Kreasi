<nav class="bg-white dark:bg-gray-900 sticky top-0 z-50 shadow-sm dark:shadow-gray-800/40 transition-colors duration-300" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="/" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Kreasi Tour Logo" class="w-16 h-16 rounded-xl object-contain shadow-sm transition-transform group-hover:scale-105 p-1 bg-black">
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden sm:ml-8 sm:flex sm:space-x-8">
                <a href="/" class="{{ request()->is('/') ? 'text-kreasi-500 border-kreasi-500' : 'text-gray-500 dark:text-gray-300 border-transparent hover:text-gray-700 dark:hover:text-white hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Beranda</a>
                
                <a href="{{ route('front.tours') }}" class="{{ request()->is('tours*') ? 'text-kreasi-500 border-kreasi-500' : 'text-gray-500 dark:text-gray-300 border-transparent hover:text-gray-700 dark:hover:text-white hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Paket Tour</a>

                <a href="{{ route('front.destinasi') }}" class="{{ request()->is('destinasi*') ? 'text-kreasi-500 border-kreasi-500' : 'text-gray-500 dark:text-gray-300 border-transparent hover:text-gray-700 dark:hover:text-white hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Destinasi</a>
                
                <a href="{{ route('front.galeri') }}" class="{{ request()->is('galeri*') ? 'text-kreasi-500 border-kreasi-500' : 'text-gray-500 dark:text-gray-300 border-transparent hover:text-gray-700 dark:hover:text-white hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Galeri</a>
                
                <a href="{{ route('front.tentang_kami') }}" class="{{ request()->is('tentang-kami*') ? 'text-kreasi-500 border-kreasi-500' : 'text-gray-500 dark:text-gray-300 border-transparent hover:text-gray-700 dark:hover:text-white hover:border-gray-300' }} inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Tentang Kami</a>
            </div>

            <!-- Right Side: Notifications + Theme + Auth -->
            <div class="hidden sm:ml-6 sm:flex sm:items-center sm:gap-3">

                <!-- Notification Bell -->
                <div x-data="notificationBell()" x-init="loadAnnouncements()" class="relative">
                    <button @click="open = !open" class="relative p-2 rounded-lg text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <template x-if="unreadCount > 0">
                            <span class="absolute -top-0.5 -right-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white" x-text="unreadCount"></span>
                        </template>
                    </button>
                    <!-- Dropdown -->
                    <div x-show="open" @click.outside="open = false" x-transition
                         class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 overflow-hidden z-50" style="display:none">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                            <h3 class="font-bold text-gray-900 dark:text-white text-sm">Pengumuman</h3>
                            <button @click="markAllRead()" x-show="unreadCount > 0" class="text-xs text-kreasi-500 hover:text-kreasi-600 font-medium">Tandai semua dibaca</button>
                        </div>
                        <div class="max-h-80 overflow-y-auto divide-y divide-gray-50 dark:divide-gray-700">
                            <template x-if="announcements.length === 0">
                                <div class="p-6 text-center text-gray-400 text-sm">Belum ada pengumuman</div>
                            </template>
                            <template x-for="a in announcements" :key="a.id">
                                <div class="px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer transition-colors"
                                     :class="!isRead(a.id) ? 'bg-kreasi-50/50 dark:bg-kreasi-900/20' : ''"
                                     @click="markRead(a.id)">
                                    <div class="flex items-start gap-3">
                                        <span class="mt-1 flex-shrink-0 w-2 h-2 rounded-full" :class="{
                                            'bg-green-500': a.type === 'promo',
                                            'bg-blue-500': a.type === 'info',
                                            'bg-yellow-500': a.type === 'warning',
                                        }"></span>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex justify-between items-center gap-2">
                                                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate" x-text="a.title"></p>
                                                <span class="text-[10px] text-gray-400 whitespace-nowrap" x-text="a.time_ago"></span>
                                            </div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-2" x-text="a.excerpt"></p>
                                            <template x-if="a.type === 'promo'">
                                                <span class="inline-block mt-1 px-2 py-0.5 bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400 text-[10px] font-bold rounded-full uppercase">Promo</span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Theme Toggle -->
                <div x-data="themeToggle()" class="relative">
                    <button @click="cycleTheme()" class="p-2 rounded-lg text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors" :title="themeLabel">
                        <template x-if="theme === 'light'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </template>
                        <template x-if="theme === 'dark'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        </template>
                        <template x-if="theme === 'system'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </template>
                    </button>
                </div>

                <!-- Auth Buttons -->
                @auth
                    @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')
                        <a href="/admin" class="flex items-center gap-2 text-gray-700 dark:text-gray-300 hover:text-kreasi-500 font-medium text-sm transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            Admin
                        </a>
                    @else
                        <a href="/dashboard" class="flex items-center gap-2 text-gray-700 dark:text-gray-300 hover:text-kreasi-500 font-medium text-sm transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Pesanan
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-500 dark:text-gray-400 hover:text-red-500 font-medium text-sm transition-colors">Keluar</button>
                    </form>
                @else
                    <a href="/login" class="flex items-center gap-2 border border-kreasi-500 text-kreasi-500 hover:bg-kreasi-50 dark:hover:bg-kreasi-950 font-bold py-2 px-5 rounded-lg text-sm transition-colors">Masuk</a>
                    <a href="/register" class="bg-kreasi-500 hover:bg-kreasi-600 text-white font-bold py-2 px-5 rounded-lg text-sm transition-colors shadow-sm">Daftar</a>
                @endauth
            </div>

            <!-- Mobile: notification + theme + burger -->
            <div class="flex items-center sm:hidden gap-2">
                <!-- Mobile Notification -->
                <div x-data="notificationBell()" x-init="loadAnnouncements()" class="relative">
                    <button @click="open = !open" class="relative p-2 rounded-lg text-gray-500 dark:text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <template x-if="unreadCount > 0">
                            <span class="absolute -top-0.5 -right-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white" x-text="unreadCount"></span>
                        </template>
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition
                         class="absolute right-0 mt-2 w-72 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 overflow-hidden z-50" style="display:none">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700">
                            <h3 class="font-bold text-gray-900 dark:text-white text-sm">Pengumuman</h3>
                        </div>
                        <div class="max-h-60 overflow-y-auto divide-y divide-gray-50 dark:divide-gray-700">
                            <template x-if="announcements.length === 0">
                                <div class="p-6 text-center text-gray-400 text-sm">Belum ada pengumuman</div>
                            </template>
                            <template x-for="a in announcements" :key="a.id">
                                <div class="px-4 py-3" :class="!isRead(a.id) ? 'bg-kreasi-50/50 dark:bg-kreasi-900/20' : ''" @click="markRead(a.id)">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="a.title"></p>
                                    <p class="text-xs text-gray-500 mt-0.5 line-clamp-2" x-text="a.excerpt"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Mobile Theme Toggle -->
                <div x-data="themeToggle()">
                    <button @click="cycleTheme()" class="p-2 rounded-lg text-gray-500 dark:text-gray-300">
                        <template x-if="theme === 'light'"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></template>
                        <template x-if="theme === 'dark'"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg></template>
                        <template x-if="theme === 'system'"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></template>
                    </button>
                </div>

                <!-- Hamburger -->
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-300 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none">
                    <svg x-show="!mobileMenuOpen" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" class="sm:hidden" x-transition style="display: none;">
        <div class="pt-2 pb-3 space-y-1">
            <a href="/" class="{{ request()->is('/') ? 'bg-kreasi-50 dark:bg-kreasi-900/30 border-kreasi-500 text-kreasi-700 dark:text-kreasi-400' : 'border-transparent text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Beranda</a>
            <a href="{{ route('front.tours') }}" class="{{ request()->is('tours*') ? 'bg-kreasi-50 dark:bg-kreasi-900/30 border-kreasi-500 text-kreasi-700 dark:text-kreasi-400' : 'border-transparent text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Paket Tour</a>
            <a href="{{ route('front.destinasi') }}" class="{{ request()->is('destinasi*') ? 'bg-kreasi-50 dark:bg-kreasi-900/30 border-kreasi-500 text-kreasi-700 dark:text-kreasi-400' : 'border-transparent text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Destinasi</a>
            <a href="{{ route('front.galeri') }}" class="{{ request()->is('galeri*') ? 'bg-kreasi-50 dark:bg-kreasi-900/30 border-kreasi-500 text-kreasi-700 dark:text-kreasi-400' : 'border-transparent text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Galeri</a>
            <a href="{{ route('front.tentang_kami') }}" class="{{ request()->is('tentang-kami*') ? 'bg-kreasi-50 dark:bg-kreasi-900/30 border-kreasi-500 text-kreasi-700 dark:text-kreasi-400' : 'border-transparent text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Tentang Kami</a>
        </div>
        
        <div class="pt-4 pb-4 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center px-4 gap-4">
                @auth
                    @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')
                        <a href="/admin" class="w-full text-center bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 font-medium py-2 px-4 rounded-lg">Admin Panel</a>
                    @else
                        <a href="/dashboard" class="w-full text-center bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 font-medium py-2 px-4 rounded-lg">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full justify-center bg-kreasi-50 dark:bg-kreasi-900/30 text-kreasi-600 dark:text-kreasi-400 font-medium py-2 px-4 rounded-lg">Keluar</button>
                    </form>
                @else
                    <a href="/login" class="w-full text-center bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 font-medium py-2 px-4 rounded-lg">Masuk</a>
                    <a href="/register" class="w-full text-center bg-kreasi-500 text-white font-medium py-2 px-4 rounded-lg shadow-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
