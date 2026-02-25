<!DOCTYPE html>
<html lang="en" x-data x-bind:class="$store.theme.isDark ? 'dark' : ''">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="color-scheme" content="light dark">
    
    <meta name="description" content="Kreasi Tour and Travel - Platform pemesanan paket wisata impian Anda dengan layanan profesional.">
    <meta name="keywords" content="kreasi tour, paket tour, wisata indonesia, open trip, private trip">
    <meta name="author" content="PT Kreasi Tour and Travel">
    
    <title>{{ $title ?? 'Kreasi Tour and Travel' }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Theme: prevent flash of wrong theme -->
    <script>
        (function() {
            const stored = localStorage.getItem('kreasi_theme') || 'system';
            let dark = false;
            if (stored === 'dark') dark = true;
            else if (stored === 'system') dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (dark) document.documentElement.classList.add('dark');
        })();
    </script>

    <!-- Vite Directives -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-950 flex flex-col min-h-screen transition-colors duration-300">
    
    <!-- Page Loader -->
    <x-page-loader />
    
    <!-- Navbar -->
    <x-layouts.navbar />

    <!-- Main Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <x-layouts.footer />

    <!-- Alpine Global Store: Theme -->
    <script>
        document.addEventListener('alpine:init', () => {
            // Theme Store
            Alpine.store('theme', {
                mode: localStorage.getItem('kreasi_theme') || 'system',
                
                get isDark() {
                    if (this.mode === 'dark') return true;
                    if (this.mode === 'light') return false;
                    return window.matchMedia('(prefers-color-scheme: dark)').matches;
                },

                set(mode) {
                    this.mode = mode;
                    localStorage.setItem('kreasi_theme', mode);
                }
            });

            // Listen for system theme changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                // Force reactivity when in system mode
                if (Alpine.store('theme').mode === 'system') {
                    Alpine.store('theme').mode = 'system';
                }
            });

            // Theme Toggle Component
            Alpine.data('themeToggle', () => ({
                get theme() { return Alpine.store('theme').mode; },
                get themeLabel() {
                    const m = { light: 'Mode Terang', dark: 'Mode Gelap', system: 'Ikuti Sistem' };
                    return m[this.theme] || m.system;
                },
                cycleTheme() {
                    const order = ['light', 'dark', 'system'];
                    const next = order[(order.indexOf(this.theme) + 1) % 3];
                    Alpine.store('theme').set(next);
                }
            }));

            // Notification Bell Component  
            Alpine.data('notificationBell', () => ({
                open: false,
                announcements: [],
                readIds: JSON.parse(localStorage.getItem('kreasi_read_announcements') || '[]'),

                async loadAnnouncements() {
                    try {
                        const res = await fetch('/api/announcements', { headers: { 'Accept': 'application/json' } });
                        this.announcements = await res.json();
                    } catch(e) { this.announcements = []; }
                },

                get unreadCount() {
                    return this.announcements.filter(a => !this.readIds.includes(a.id)).length;
                },

                isRead(id) { return this.readIds.includes(id); },

                markRead(id) {
                    if (!this.readIds.includes(id)) {
                        this.readIds.push(id);
                        localStorage.setItem('kreasi_read_announcements', JSON.stringify(this.readIds));
                    }
                },

                markAllRead() {
                    this.readIds = this.announcements.map(a => a.id);
                    localStorage.setItem('kreasi_read_announcements', JSON.stringify(this.readIds));
                }
            }));
        });
    </script>

    <!-- Optional Modals / Scripts -->
    @stack('modals')
    @stack('scripts')
</body>
</html>
