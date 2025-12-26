<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Cancera.AI - Deteksi Dini Kanker</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans bg-white">
        
        <div class="min-h-screen flex flex-col lg:flex-row">
            
            {{-- BAGIAN KIRI: Visual & Branding (Biru dengan Awan) --}}
            <div class="lg:w-1/2 bg-gradient-to-br from-blue-600 to-cyan-500 relative overflow-hidden flex flex-col justify-center items-center text-white p-12">
                
                {{-- Dekorasi Background (Lingkaran/Awan Abstrak) --}}
                <div class="absolute top-0 left-0 w-64 h-64 bg-white opacity-10 rounded-full mix-blend-overlay filter blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-400 opacity-20 rounded-full mix-blend-overlay filter blur-3xl translate-x-1/3 translate-y-1/3"></div>

                <div class="relative z-10 text-center">
                    {{-- Logo SVG Besar --}}
                    <div class="bg-white/10 backdrop-blur-lg p-6 rounded-3xl shadow-xl inline-block mb-8 border border-white/20">
                        <svg class="w-24 h-24 text-white" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="32" cy="12" r="6" fill="currentColor" class="text-white"/>
                            <circle cx="14" cy="32" r="6" fill="currentColor" class="text-blue-200"/>
                            <circle cx="32" cy="52" r="6" fill="currentColor" class="text-teal-200"/>
                            <path d="M32 12C20 12 14 22 14 32C14 42 20 52 32 52" stroke="currentColor" stroke-width="4" stroke-linecap="round" class="text-white opacity-90"/>
                            <path d="M32 12L38 18" stroke="currentColor" stroke-width="3" stroke-linecap="round" class="text-white opacity-60"/>
                            <path d="M14 32L22 32" stroke="currentColor" stroke-width="3" stroke-linecap="round" class="text-white opacity-60"/>
                            <path d="M32 52L38 46" stroke="currentColor" stroke-width="3" stroke-linecap="round" class="text-white opacity-60"/>
                        </svg>
                    </div>

                    <h1 class="text-5xl font-extrabold tracking-tight mb-4">Cancera.AI</h1>
                    <p class="text-xl text-blue-100 max-w-md mx-auto leading-relaxed">
                        Teknologi kecerdasan buatan untuk masa depan kesehatan yang lebih baik. Deteksi dini, hidup lebih pasti.
                    </p>
                </div>

                {{-- Efek Gelombang (Wave) di sisi kanan (untuk tampilan desktop) --}}
                <svg class="absolute right-0 top-0 h-full w-24 text-white hidden lg:block translate-x-[1px]" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 0 C 50 20 50 80 0 100 Z" fill="none"/> 
                    {{-- Bentuk awan/ombak vertikal --}}
                    <path d="M100 0 H0 C 60 25 20 50 60 75 80 85 40 100 0 100 H100 Z" fill="currentColor"/>
                </svg>
                
                {{-- Efek Gelombang Bawah (untuk tampilan mobile) --}}
                <svg class="absolute bottom-0 left-0 w-full text-white lg:hidden translate-y-[1px]" viewBox="0 0 1440 320" fill="currentColor">
                    <path fill-opacity="1" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,224C672,245,768,267,864,261.3C960,256,1056,224,1152,197.3C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
                </svg>
            </div>

            {{-- BAGIAN KANAN: Form Login/Register --}}
            <div class="lg:w-1/2 bg-white flex flex-col justify-center items-center p-8 lg:p-24">
                <div class="w-full max-w-md space-y-8">
                    
                    <div class="text-center lg:text-left">
                        <h2 class="text-3xl font-bold text-gray-900">Selamat Datang 👋</h2>
                        <p class="mt-2 text-gray-600">Silakan masuk ke akun Anda atau buat akun baru untuk memulai konsultasi.</p>
                    </div>

                    <div class="space-y-4 mt-8">
                        @if (Route::has('login'))
                            <div class="flex flex-col gap-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform hover:-translate-y-1">
                                        Kembali ke Dashboard
                                    </a>
                                @else
                                    {{-- Tombol Login --}}
                                    <a href="{{ route('login') }}" class="w-full flex justify-center items-center py-4 px-4 border-2 border-blue-100 rounded-xl text-lg font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 hover:border-blue-300 transition-all duration-200">
                                        Masuk Akun
                                    </a>

                                    <div class="relative flex py-2 items-center">
                                        <div class="flex-grow border-t border-gray-200"></div>
                                        <span class="flex-shrink-0 mx-4 text-gray-400 text-sm">Belum punya akun?</span>
                                        <div class="flex-grow border-t border-gray-200"></div>
                                    </div>

                                    @if (Route::has('register'))
                                        {{-- Tombol Register (Warna Pink/Aksen) --}}
                                        <a href="{{ route('register') }}" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-gradient-to-r from-pink-500 to-rose-500 hover:from-pink-600 hover:to-rose-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition-all transform hover:-translate-y-1">
                                            Daftar Sekarang
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>

                    {{-- Footer Kecil --}}
                    <p class="mt-8 text-center text-xs text-gray-400">
                        &copy; {{ date('Y') }} Cancera.AI. All rights reserved. <br>
                        <a href="#" class="underline hover:text-blue-500">Privacy Policy</a> &bull; <a href="#" class="underline hover:text-blue-500">Terms of Service</a>
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>