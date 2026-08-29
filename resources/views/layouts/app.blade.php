<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }"
      x-init="$watch('darkMode', val => localStorage.setItem('theme', val ? 'dark' : 'light'))"
      x-bind:class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Drive Clear') }} - Premium Auto Care</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 dark:bg-[#060913] dark:text-gray-100 transition-colors duration-500 overflow-x-hidden selection:bg-brand-500/30 selection:text-brand-300">
    
    <!-- Subtle Background Glow -->
    <div class="fixed inset-0 pointer-events-none z-[-1]">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-brand-500/10 blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-cyan-500/10 blur-[120px]"></div>
    </div>

    <!-- Premium Floating Navigation -->
    <nav class="fixed top-6 inset-x-0 z-50 transition-all duration-500 mx-4" 
         x-data="{ scrolled: false, mobileMenuOpen: false }"
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="{ 'translate-y-[-10px]': scrolled, 'translate-y-0': !scrolled }">
        
        <div class="max-w-5xl mx-auto rounded-full border border-white/10 dark:border-white/5 bg-white/70 dark:bg-[#0a0f1c]/70 backdrop-blur-xl shadow-[0_8px_32px_0_rgba(0,0,0,0.1)] transition-all duration-500"
             :class="{ 'shadow-[0_8px_32px_0_rgba(0,255,200,0.05)] dark:bg-[#0a0f1c]/90': scrolled }">
            <div class="px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-brand-500 to-cyan-400 flex items-center justify-center text-white shadow-lg shadow-brand-500/20 group-hover:shadow-brand-500/40 transition-shadow">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div class="flex flex-col items-start justify-center gap-0">
                                <span class="text-[9px] font-black tracking-[0.25em] text-gray-500 uppercase leading-none ml-0.5">Vehicle Inspection</span>
                                <span class="text-xl font-bold tracking-tight text-gray-900 dark:text-white leading-none mt-0.5">
                                    Drive<span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-cyan-400">Clear</span>
                                </span>
                            </div>
                        </a>
                    </div>
    
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('home') }}#services" class="px-4 py-2 rounded-full text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-500/10 transition-all">Services</a>
                        
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-full text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-500/10 transition-all">Dashboard</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-full text-sm font-medium text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-all">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-500/10 transition-all">Admin</a>
                        @endauth
    
                        <div class="w-px h-6 bg-gray-200 dark:bg-white/10 mx-2"></div>
    
                        <!-- Theme Toggle -->
                        <button @click="darkMode = !darkMode" class="p-2 rounded-full text-gray-500 dark:text-gray-400 hover:text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-500/10 transition-all focus:outline-none">
                            <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                            <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </button>
                        
                        <a href="{{ route('home') }}#contact" class="ml-4 px-6 py-2.5 rounded-full text-sm font-medium text-white bg-gradient-to-r from-brand-600 to-brand-500 hover:from-brand-500 hover:to-cyan-400 shadow-[0_0_15px_rgba(16,185,129,0.3)] hover:shadow-[0_0_25px_rgba(16,185,129,0.5)] transition-all transform hover:-translate-y-0.5">
                            Book Now
                        </a>
                    </div>
    
                    <!-- Mobile menu button -->
                    <div class="flex md:hidden items-center gap-2">
                        <button @click="darkMode = !darkMode" class="p-2 rounded-full text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                            <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                            <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </button>
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 text-gray-600 dark:text-gray-300 hover:text-brand-500 focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
    
            <!-- Mobile Menu Dropdown -->
            <div x-show="mobileMenuOpen" x-transition.opacity.duration.300ms x-cloak class="md:hidden border-t border-gray-200 dark:border-white/10 bg-white/80 dark:bg-[#0a0f1c]/90 rounded-b-3xl">
                <div class="px-4 py-4 space-y-2">
                    <a href="{{ route('home') }}#services" @click="mobileMenuOpen = false" class="block px-4 py-3 rounded-xl text-base font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">Services</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-xl text-base font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 rounded-xl text-base font-medium text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-3 rounded-xl text-base font-medium hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">Admin Login</a>
                    @endauth
                    <div class="pt-2">
                        <a href="{{ route('home') }}#contact" @click="mobileMenuOpen = false" class="block w-full text-center px-4 py-3 rounded-xl text-base font-medium text-white bg-brand-600 shadow-[0_0_15px_rgba(16,185,129,0.3)]">Book Inspection</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white/50 dark:bg-black/20 backdrop-blur-lg border-t border-gray-200/50 dark:border-white/5 py-12 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0 flex items-center gap-2">
                <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-brand-500 to-cyan-400 flex items-center justify-center text-white">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="text-xl font-bold tracking-tighter text-gray-900 dark:text-white">
                    Drive<span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-400 to-cyan-400">Clear</span>
                </span>
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400 font-medium">
                &copy; {{ date('Y') }} Drive Clear. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
