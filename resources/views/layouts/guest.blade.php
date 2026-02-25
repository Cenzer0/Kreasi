<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Kreasi Tour and Travel') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <x-page-loader />
        <div class="min-h-screen flex text-gray-900 bg-white">
            
            <!-- Side Banner (Hidden on mobile) -->
            <div class="hidden lg:flex lg:w-1/2 relative bg-black items-center justify-center overflow-hidden">
                <img src="https://images.unsplash.com/photo-1542281286-9e0a16bb7366?auto=format&fit=crop&q=80&w=2000" alt="Travel Banner" class="absolute inset-0 w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-90"></div>
                <div class="absolute inset-0 bg-kreasi-500 mix-blend-multiply opacity-20"></div>
                
                <div class="relative z-10 p-12 text-center">
                    <img src="/images/logo.png" alt="Kreasi Logo" class="h-24 w-auto object-contain mx-auto mb-6 drop-shadow-lg shadow-black p-2 bg-black/50 backdrop-blur-sm rounded-2xl">
                    <h1 class="text-4xl font-extrabold text-white tracking-tight mb-4 drop-shadow-md">
                        Mulai Petualangan Anda
                    </h1>
                    <p class="text-lg text-gray-200 max-w-lg mx-auto drop-shadow">
                        Temukan destinasi impian dengan layanan pemesanan perjalanan terbaik dan terpercaya hanya bersama Kreasi Tour & Travel.
                    </p>
                </div>
            </div>

            <!-- Form Container -->
            <div class="w-full lg:w-1/2 flex flex-col items-center justify-center p-8 sm:p-12 relative overflow-hidden bg-gray-50">
                
                <!-- Background Decoration (Mobile only) -->
                <div class="lg:hidden absolute top-0 inset-x-0 h-64 bg-black overflow-hidden z-0">
                    <img src="https://images.unsplash.com/photo-1542281286-9e0a16bb7366?auto=format&fit=crop&q=80&w=1000" alt="Travel" class="w-full h-full object-cover opacity-50">
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-gray-50"></div>
                </div>

                <!-- Content -->
                <div class="w-full max-w-md relative z-10">
                    
                    <!-- Mobile Logo -->
                    <div class="lg:hidden text-center mb-8">
                        <a href="/">
                            <img src="/images/logo.png" alt="Kreasi Logo" class="h-16 w-auto object-contain mx-auto rounded-xl p-1 bg-black shadow-lg">
                        </a>
                    </div>
                    
                    <div class="bg-white/80 backdrop-blur-xl shadow-2xl rounded-3xl p-8 border border-white">
                        {{ $slot }}
                    </div>
                    
                    <!-- Footer Link -->
                    <div class="text-center mt-8">
                        <a href="/" class="text-sm font-medium text-gray-500 hover:text-kreasi-500 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
