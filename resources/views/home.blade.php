@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="relative pt-32 pb-16 lg:pt-40 lg:pb-20 overflow-hidden">
        <!-- Background Image & Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1614200187524-dc4b892acf16?q=80&w=2070&auto=format&fit=crop" alt="Premium Auto Care" class="w-full h-full object-cover opacity-100 dark:opacity-80">
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/90 via-slate-900/70 to-gray-50 dark:from-[#060913]/90 dark:via-[#060913]/80 dark:to-[#060913]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-brand-500/30 via-transparent to-transparent"></div>
        </div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center">
            <div class="flex flex-col items-center text-center space-y-8" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                
                <!-- Glowing Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-brand-500/30 backdrop-blur-md transition-all duration-1000 transform -translate-y-4 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                    </span>
                    <span class="text-xs font-semibold uppercase tracking-widest text-brand-300">Experience Precision</span>
                </div>

                <!-- Headline -->
                <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tighter text-white transition-all duration-1000 delay-100 transform translate-y-8 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    THE FUTURE <br class="hidden sm:block" />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-cyan-400 filter drop-shadow-[0_0_25px_rgba(16,185,129,0.4)]">OF AUTO CARE</span>
                </h1>
                
                <p class="max-w-2xl text-lg sm:text-xl font-medium text-gray-200 drop-shadow-md transition-all duration-1000 delay-200 transform translate-y-8 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    Experience Performance & Unmatched Expertise. We combine state-of-the-art diagnostics with unparalleled expertise to keep your vehicle running like new.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4 transition-all duration-1000 delay-300 transform translate-y-8 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    <a href="#contact" class="px-8 py-4 rounded-full text-sm font-bold uppercase tracking-wider text-white bg-gradient-to-r from-brand-600 to-brand-500 hover:from-brand-500 hover:to-cyan-400 shadow-[0_0_20px_rgba(16,185,129,0.4)] hover:shadow-[0_0_35px_rgba(16,185,129,0.6)] transition-all transform hover:-translate-y-1">
                        Get Started
                    </a>
                    <a href="#services" class="px-8 py-4 rounded-full text-sm font-bold uppercase tracking-wider text-white bg-white/10 backdrop-blur-md border border-white/20 hover:bg-white/20 transition-all transform hover:-translate-y-1">
                        Explore Services
                    </a>
                </div>
            </div>

            <!-- Bento Box Glass Cards - Hero Extension -->
            <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-6 transition-all duration-1000 delay-500 transform translate-y-12 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                
                <!-- Card 1 -->
                <div class="group relative p-1 rounded-3xl bg-gradient-to-b from-white/40 to-white/10 dark:from-white/10 dark:to-white/5 hover:from-brand-500/50 hover:to-cyan-500/50 transition-all duration-500">
                    <div class="absolute inset-0 bg-brand-500/20 blur-2xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative h-full bg-white/60 dark:bg-[#0a0f1c]/80 backdrop-blur-xl rounded-[23px] p-8 border border-white/20 dark:border-white/5 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-500 to-cyan-400 flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                                </div>
                                <span class="text-4xl font-black text-black/5 dark:text-white/5 group-hover:text-brand-500/20 transition-colors">1</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Computerized Diagnostics</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Real-time Scanning & Tuning</p>
                            <div class="mt-6 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-500/10 border border-brand-500/20 text-brand-600 dark:text-brand-400 text-xs font-bold w-max">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                100% Accuracy
                            </div>
                        </div>
                        <div class="mt-8 flex items-center text-brand-600 dark:text-brand-400 font-medium text-sm group-hover:translate-x-2 transition-transform">
                            Learn More 
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="group relative p-1 rounded-3xl bg-gradient-to-b from-white/40 to-white/10 dark:from-white/10 dark:to-white/5 hover:from-brand-500/50 hover:to-cyan-500/50 transition-all duration-500">
                    <div class="absolute inset-0 bg-brand-500/20 blur-2xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative h-full bg-white/60 dark:bg-[#0a0f1c]/80 backdrop-blur-xl rounded-[23px] p-8 border border-white/20 dark:border-white/5 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-500 to-cyan-400 flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <span class="text-4xl font-black text-black/5 dark:text-white/5 group-hover:text-brand-500/20 transition-colors">2</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Advanced Mechanical</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Suspension Fitting & Alignment</p>
                            <div class="mt-6 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-500/10 border border-brand-500/20 text-brand-600 dark:text-brand-400 text-xs font-bold w-max">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                100% Precision
                            </div>
                        </div>
                        <div class="mt-8 flex items-center text-brand-600 dark:text-brand-400 font-medium text-sm group-hover:translate-x-2 transition-transform">
                            Learn More 
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="group relative p-1 rounded-3xl bg-gradient-to-b from-white/40 to-white/10 dark:from-white/10 dark:to-white/5 hover:from-brand-500/50 hover:to-cyan-500/50 transition-all duration-500">
                    <div class="absolute inset-0 bg-brand-500/20 blur-2xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative h-full bg-white/60 dark:bg-[#0a0f1c]/80 backdrop-blur-xl rounded-[23px] p-8 border border-white/20 dark:border-white/5 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-500 to-cyan-400 flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <span class="text-4xl font-black text-black/5 dark:text-white/5 group-hover:text-brand-500/20 transition-colors">3</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Performance Tuning</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Engine Calibration & ECU Remapping</p>
                            <div class="mt-6 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-500/10 border border-brand-500/20 text-brand-600 dark:text-brand-400 text-xs font-bold w-max">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                100% Satisfaction
                            </div>
                        </div>
                        <div class="mt-8 flex items-center text-brand-600 dark:text-brand-400 font-medium text-sm group-hover:translate-x-2 transition-transform">
                            Learn More 
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Dedicated Services Section -->
    <div id="services" class="relative py-24 bg-gray-50 dark:bg-transparent overflow-hidden border-t border-gray-100 dark:border-white/5">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-gray-100/50 to-transparent dark:via-white/5 pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" x-data="{ show: false }" x-intersect.once="show = true">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 dark:text-white mb-4 transition-all duration-1000 transform translate-y-8 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    Comprehensive <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-cyan-400">Services</span>
                </h2>
                <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto transition-all duration-1000 delay-100 transform translate-y-8 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    We offer a complete suite of inspection services to ensure every inch of your vehicle is in perfect condition before you hit the road.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="group p-8 rounded-3xl bg-white dark:bg-[#0a0f1c] border border-gray-100 dark:border-white/5 hover:border-brand-500/50 dark:hover:border-brand-500/50 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10 transform hover:-translate-y-2 opacity-0 transition-all duration-700" :class="show ? 'translate-y-0 opacity-100' : ''" style="transition-delay: 200ms;">
                    <div class="w-14 h-14 rounded-2xl bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 mb-6 group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Computerized Diagnostics</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Deep system scan of OBD-II ports for hidden engine codes, sensor issues, and electronic faults.</p>
                </div>
                
                <!-- Service 2 -->
                <div class="group p-8 rounded-3xl bg-white dark:bg-[#0a0f1c] border border-gray-100 dark:border-white/5 hover:border-brand-500/50 dark:hover:border-brand-500/50 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10 transform hover:-translate-y-2 opacity-0 transition-all duration-700" :class="show ? 'translate-y-0 opacity-100' : ''" style="transition-delay: 300ms;">
                    <div class="w-14 h-14 rounded-2xl bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 mb-6 group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Engine & Transmission</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Thorough check of engine health, belts, fluid conditions, and transmission shifting smoothness.</p>
                </div>
                
                <!-- Service 3 -->
                <div class="group p-8 rounded-3xl bg-white dark:bg-[#0a0f1c] border border-gray-100 dark:border-white/5 hover:border-brand-500/50 dark:hover:border-brand-500/50 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10 transform hover:-translate-y-2 opacity-0 transition-all duration-700" :class="show ? 'translate-y-0 opacity-100' : ''" style="transition-delay: 400ms;">
                    <div class="w-14 h-14 rounded-2xl bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 mb-6 group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Suspension & Brakes</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Inspection of shock absorbers, brake pads, rotors, wheel alignment, and overall undercarriage.</p>
                </div>
                
                <!-- Service 4 -->
                <div class="group p-8 rounded-3xl bg-white dark:bg-[#0a0f1c] border border-gray-100 dark:border-white/5 hover:border-brand-500/50 dark:hover:border-brand-500/50 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10 transform hover:-translate-y-2 opacity-0 transition-all duration-700" :class="show ? 'translate-y-0 opacity-100' : ''" style="transition-delay: 500ms;">
                    <div class="w-14 h-14 rounded-2xl bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 mb-6 group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Electrical Systems</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Complete analysis of the battery, alternator, starter, and interior/exterior lighting functionality.</p>
                </div>

                <!-- Service 5 -->
                <div class="group p-8 rounded-3xl bg-white dark:bg-[#0a0f1c] border border-gray-100 dark:border-white/5 hover:border-brand-500/50 dark:hover:border-brand-500/50 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10 transform hover:-translate-y-2 opacity-0 transition-all duration-700" :class="show ? 'translate-y-0 opacity-100' : ''" style="transition-delay: 600ms;">
                    <div class="w-14 h-14 rounded-2xl bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 mb-6 group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Exterior & Paint</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Paint depth measuring to detect previous accidents, rust inspection, and body panel alignment.</p>
                </div>

                <!-- Service 6 -->
                <div class="group p-8 rounded-3xl bg-white dark:bg-[#0a0f1c] border border-gray-100 dark:border-white/5 hover:border-brand-500/50 dark:hover:border-brand-500/50 transition-all duration-500 hover:shadow-2xl hover:shadow-brand-500/10 transform hover:-translate-y-2 opacity-0 transition-all duration-700" :class="show ? 'translate-y-0 opacity-100' : ''" style="transition-delay: 700ms;">
                    <div class="w-14 h-14 rounded-2xl bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 mb-6 group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all duration-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Interior & AC</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Checking AC cooling efficiency, upholstery condition, seatbelts, and all cabin electronics.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Overall Performance / Stats Section -->
    <div class="relative py-12 lg:py-16 bg-white dark:bg-[#060913] overflow-hidden" id="performance-stats">
        <!-- Glow effect -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[400px] bg-brand-500/10 blur-[120px] rounded-full pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16" x-data="{ show: false }" x-intersect.once="show = true">
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-4 transition-all duration-1000 transform translate-y-8 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    Unmatched <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-cyan-400">Precision</span>
                </h2>
                <p class="text-gray-500 dark:text-gray-400 transition-all duration-1000 delay-100 transform translate-y-8 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    Our computerized diagnostics ensure every component is inspected with absolute accuracy.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-12">
                <!-- Stat 1 -->
                <div class="flex flex-col items-center justify-center group"
                     x-data="{ target: 100, current: 0, circumference: 2 * Math.PI * 50 }"
                     x-intersect.once="
                        setTimeout(() => {
                            let start = Date.now();
                            let duration = 2000;
                            let timer = setInterval(() => {
                                let timePassed = Date.now() - start;
                                if (timePassed >= duration) { current = target; clearInterval(timer); return; }
                                let p = timePassed / duration;
                                current = Math.round((1 - Math.pow(1 - p, 3)) * target);
                            }, 16);
                        }, 200)
                     ">
                    <div class="relative w-40 h-40 flex items-center justify-center mb-6 transition-transform duration-500 group-hover:scale-110">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="50" stroke-width="8" class="stroke-gray-100 dark:stroke-white/5" fill="none"></circle>
                            <circle cx="60" cy="60" r="50" stroke-width="8" class="stroke-brand-500 drop-shadow-[0_0_15px_rgba(16,185,129,0.6)]" fill="none" stroke-linecap="round"
                                :stroke-dasharray="circumference"
                                :stroke-dashoffset="circumference - (current / 100) * circumference"
                                style="transition: stroke-dashoffset 0.1s ease-out">
                            </circle>
                        </svg>
                        <span class="text-4xl font-black text-gray-900 dark:text-white" x-text="current + '%'">0%</span>
                    </div>
                    <span class="text-base font-bold text-gray-600 dark:text-gray-300 group-hover:text-brand-500 transition-colors text-center tracking-wide uppercase">Customer Satisfaction</span>
                </div>

                <!-- Stat 2 -->
                <div class="flex flex-col items-center justify-center group"
                     x-data="{ target: 100, current: 0, circumference: 2 * Math.PI * 50 }"
                     x-intersect.once="
                        setTimeout(() => {
                            let start = Date.now();
                            let duration = 2000;
                            let timer = setInterval(() => {
                                let timePassed = Date.now() - start;
                                if (timePassed >= duration) { current = target; clearInterval(timer); return; }
                                current = Math.round((1 - Math.pow(1 - (timePassed / duration), 3)) * target);
                            }, 16);
                        }, 400)
                     ">
                    <div class="relative w-40 h-40 flex items-center justify-center mb-6 transition-transform duration-500 group-hover:scale-110">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="50" stroke-width="8" class="stroke-gray-100 dark:stroke-white/5" fill="none"></circle>
                            <circle cx="60" cy="60" r="50" stroke-width="8" class="stroke-yellow-400 drop-shadow-[0_0_15px_rgba(250,204,21,0.6)]" fill="none" stroke-linecap="round"
                                :stroke-dasharray="circumference"
                                :stroke-dashoffset="circumference - (current / 100) * circumference"
                                style="transition: stroke-dashoffset 0.1s ease-out">
                            </circle>
                        </svg>
                        <span class="text-4xl font-black text-gray-900 dark:text-white" x-text="current + '%'">0%</span>
                    </div>
                    <span class="text-base font-bold text-gray-600 dark:text-gray-300 group-hover:text-yellow-400 transition-colors text-center tracking-wide uppercase">On-Time Delivery</span>
                </div>

                <!-- Stat 3 -->
                <div class="flex flex-col items-center justify-center group"
                     x-data="{ target: 100, current: 0, circumference: 2 * Math.PI * 50 }"
                     x-intersect.once="
                        setTimeout(() => {
                            let start = Date.now();
                            let duration = 2000;
                            let timer = setInterval(() => {
                                let timePassed = Date.now() - start;
                                if (timePassed >= duration) { current = target; clearInterval(timer); return; }
                                current = Math.round((1 - Math.pow(1 - (timePassed / duration), 3)) * target);
                            }, 16);
                        }, 600)
                     ">
                    <div class="relative w-40 h-40 flex items-center justify-center mb-6 transition-transform duration-500 group-hover:scale-110">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="50" stroke-width="8" class="stroke-gray-100 dark:stroke-white/5" fill="none"></circle>
                            <circle cx="60" cy="60" r="50" stroke-width="8" class="stroke-cyan-400 drop-shadow-[0_0_15px_rgba(34,211,238,0.6)]" fill="none" stroke-linecap="round"
                                :stroke-dasharray="circumference"
                                :stroke-dashoffset="circumference - (current / 100) * circumference"
                                style="transition: stroke-dashoffset 0.1s ease-out">
                            </circle>
                        </svg>
                        <span class="text-4xl font-black text-gray-900 dark:text-white" x-text="current + '%'">0%</span>
                    </div>
                    <span class="text-base font-bold text-gray-600 dark:text-gray-300 group-hover:text-cyan-400 transition-colors text-center tracking-wide uppercase">Diagnostic Accuracy</span>
                </div>

                <!-- Stat 4 -->
                <div class="flex flex-col items-center justify-center group"
                     x-data="{ target: 100, current: 0, circumference: 2 * Math.PI * 50 }"
                     x-intersect.once="
                        setTimeout(() => {
                            let start = Date.now();
                            let duration = 2000;
                            let timer = setInterval(() => {
                                let timePassed = Date.now() - start;
                                if (timePassed >= duration) { current = target; clearInterval(timer); return; }
                                current = Math.round((1 - Math.pow(1 - (timePassed / duration), 3)) * target);
                            }, 16);
                        }, 800)
                     ">
                    <div class="relative w-40 h-40 flex items-center justify-center mb-6 transition-transform duration-500 group-hover:scale-110">
                        <svg class="absolute inset-0 w-full h-full transform -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="50" stroke-width="8" class="stroke-gray-100 dark:stroke-white/5" fill="none"></circle>
                            <circle cx="60" cy="60" r="50" stroke-width="8" class="stroke-indigo-400 drop-shadow-[0_0_15px_rgba(129,140,248,0.6)]" fill="none" stroke-linecap="round"
                                :stroke-dasharray="circumference"
                                :stroke-dashoffset="circumference - (current / 100) * circumference"
                                style="transition: stroke-dashoffset 0.1s ease-out">
                            </circle>
                        </svg>
                        <span class="text-4xl font-black text-gray-900 dark:text-white" x-text="current + '%'">0%</span>
                    </div>
                    <span class="text-base font-bold text-gray-600 dark:text-gray-300 group-hover:text-indigo-400 transition-colors text-center tracking-wide uppercase">Repeat Clients</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Reviews Section -->
    <div class="relative py-24 bg-gray-50/50 dark:bg-transparent overflow-hidden border-t border-gray-100 dark:border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" x-data="{ show: false }" x-intersect.once="show = true">
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 dark:text-white mb-4 transition-all duration-1000 transform translate-y-8 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    Trusted by <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-cyan-400">Enthusiasts</span>
                </h2>
                <p class="text-gray-500 dark:text-gray-400 transition-all duration-1000 delay-100 transform translate-y-8 opacity-0" :class="{ 'translate-y-0 opacity-100': show }">
                    See what our recent customers have to say about our inspections.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8" x-data="{ show: false }" x-intersect.once="show = true">
                <!-- Review 1 -->
                <div class="group p-8 rounded-[2rem] bg-white dark:bg-white/5 border border-gray-100 dark:border-white/10 shadow-xl shadow-gray-200/40 dark:shadow-none hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand-500/20 dark:hover:bg-white/10 transition-all duration-500 relative overflow-hidden transform translate-y-12 opacity-0" :class="{ 'translate-y-0 opacity-100': show }" style="transition-delay: 100ms;">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-500 to-cyan-400 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                    <div class="flex items-center gap-2 mb-6 text-yellow-400">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 italic mb-6">"Exceptional service! The computerized diagnostics saved me from a major engine failure. The team is highly professional and the detailed report gave me complete peace of mind."</p>
                    <div class="flex items-center gap-4 mt-auto">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-brand-500 to-cyan-400 flex items-center justify-center text-white font-bold text-lg">A</div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white">Ali Raza</h4>
                            <p class="text-sm text-brand-500">Honda Civic Oriel</p>
                        </div>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="group p-8 rounded-[2rem] bg-white dark:bg-white/5 border border-gray-100 dark:border-white/10 shadow-xl shadow-gray-200/40 dark:shadow-none hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand-500/20 dark:hover:bg-white/10 transition-all duration-500 relative overflow-hidden transform translate-y-12 opacity-0" :class="{ 'translate-y-0 opacity-100': show }" style="transition-delay: 300ms;">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-500 to-cyan-400 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                    <div class="flex items-center gap-2 mb-6 text-yellow-400">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 italic mb-6">"Got my Sportage inspected here before a long trip. The mechanical suspension alignment was spot on. DriveClear is now my go-to premium workshop in Lahore."</p>
                    <div class="flex items-center gap-4 mt-auto">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-brand-500 to-cyan-400 flex items-center justify-center text-white font-bold text-lg">M</div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white">Mohsin Khan</h4>
                            <p class="text-sm text-brand-500">KIA Sportage AWD</p>
                        </div>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="group p-8 rounded-[2rem] bg-white dark:bg-white/5 border border-gray-100 dark:border-white/10 shadow-xl shadow-gray-200/40 dark:shadow-none hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand-500/20 dark:hover:bg-white/10 transition-all duration-500 relative overflow-hidden transform translate-y-12 opacity-0" :class="{ 'translate-y-0 opacity-100': show }" style="transition-delay: 500ms;">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-500 to-cyan-400 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                    <div class="flex items-center gap-2 mb-6 text-yellow-400">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 italic mb-6">"Their performance tuning totally changed how my Revo drives. Highly knowledgeable staff and a very clean workshop environment. 10/10."</p>
                    <div class="flex items-center gap-4 mt-auto">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-brand-500 to-cyan-400 flex items-center justify-center text-white font-bold text-lg">S</div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white">Salman Ahmed</h4>
                            <p class="text-sm text-brand-500">Toyota Hilux Revo</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Premium Contact Form Section -->
    <div id="contact" class="relative py-24 bg-white dark:bg-transparent transition-colors duration-500 overflow-hidden">
        
        <!-- Decoration -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-brand-500/10 blur-[100px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 rounded-full bg-cyan-500/10 blur-[100px] pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-50/50 dark:bg-[#0a0f1c]/80 backdrop-blur-2xl rounded-[2.5rem] border border-gray-200 dark:border-white/5 p-8 md:p-16 shadow-2xl shadow-gray-200/50 dark:shadow-[0_0_50px_rgba(0,0,0,0.5)] overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-16">
                    
                    <!-- Left Info -->
                    <div class="lg:col-span-2 flex flex-col justify-between">
                        <div>
                            <h2 class="text-4xl font-extrabold tracking-tighter text-gray-900 dark:text-white mb-6">
                                Contact <br />
                                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-cyan-400">Us</span>
                            </h2>
                            
                            <div class="space-y-6 mt-8">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Rameez Ahmed</h3>
                                    <p class="text-brand-500 font-semibold uppercase tracking-wider text-sm mt-1">Vehicle Inspection</p>
                                </div>
                                
                                <ul class="space-y-4">
                                    <li class="flex items-center gap-4 text-gray-600 dark:text-gray-300">
                                        <div class="w-10 h-10 rounded-full bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        </div>
                                        <span class="font-medium text-lg">0332-3069715</span>
                                    </li>
                                    <li class="flex items-center gap-4 text-gray-600 dark:text-gray-300">
                                        <div class="w-10 h-10 rounded-full bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <span class="font-medium">rameez1245@gmail.com</span>
                                    </li>
                                    <li class="flex items-center gap-4 text-gray-600 dark:text-gray-300">
                                        <div class="w-10 h-10 rounded-full bg-brand-50 dark:bg-brand-500/10 flex items-center justify-center text-brand-500 shrink-0">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                        </div>
                                        <span class="font-medium">vehicleinspection</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Right Form -->
                    <div class="lg:col-span-3">
                        <form action="#" method="POST" class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                                    <input type="text" class="w-full px-5 py-4 rounded-xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none" placeholder="Your Name">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Mobile</label>
                                    <input type="tel" class="w-full px-5 py-4 rounded-xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none" placeholder="0300-0000000">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Vehicle</label>
                                <select class="w-full px-5 py-4 rounded-xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none appearance-none">
                                    <option value="" disabled selected>Select your vehicle...</option>
                                    
                                    <optgroup label="Hatchbacks (Economy & City Cars)">
                                        <option value="suzuki-alto">Suzuki Alto</option>
                                        <option value="suzuki-cultus">Suzuki Cultus</option>
                                        <option value="suzuki-wagon-r">Suzuki Wagon R</option>
                                        <option value="suzuki-swift">Suzuki Swift</option>
                                        <option value="suzuki-mehran">Suzuki Mehran</option>
                                        <option value="united-bravo-alpha">United Bravo / Alpha</option>
                                        <option value="toyota-vitz">Toyota Vitz</option>
                                        <option value="toyota-aqua">Toyota Aqua</option>
                                        <option value="daihatsu-mira">Daihatsu Mira</option>
                                    </optgroup>
                                    
                                    <optgroup label="Sedans (Family & Executive)">
                                        <option value="toyota-corolla">Toyota Corolla</option>
                                        <option value="toyota-yaris">Toyota Yaris</option>
                                        <option value="honda-city">Honda City</option>
                                        <option value="honda-civic">Honda Civic</option>
                                        <option value="changan-alsvin">Changan Alsvin</option>
                                        <option value="hyundai-elantra">Hyundai Elantra</option>
                                        <option value="hyundai-sonata">Hyundai Sonata</option>
                                    </optgroup>
                                    
                                    <optgroup label="Crossovers & SUVs">
                                        <option value="hyundai-tucson">Hyundai Tucson</option>
                                        <option value="kia-sportage">KIA Sportage</option>
                                        <option value="haval-h6-jolion">Haval H6 / Jolion</option>
                                        <option value="toyota-fortuner">Toyota Fortuner</option>
                                        <option value="toyota-land-cruiser-prado">Toyota Land Cruiser / Prado</option>
                                        <option value="mg-hs-zs">MG HS / ZS</option>
                                        <option value="chery-tiggo">Chery Tiggo 7 / 8</option>
                                        <option value="honda-hrv-brv">Honda HR-V / BR-V</option>
                                        <option value="kia-stonic">KIA Stonic</option>
                                    </optgroup>
                                    
                                    <optgroup label="Commercial, Pickups & Vans">
                                        <option value="toyota-hilux-revo">Toyota Hilux / Revo</option>
                                        <option value="suzuki-bolan-every">Suzuki Bolan / Every</option>
                                        <option value="suzuki-ravi">Suzuki Ravi</option>
                                        <option value="toyota-hiace">Toyota Hiace</option>
                                        <option value="hyundai-porter">Hyundai Porter</option>
                                    </optgroup>
                                    
                                    <option value="other">Other Vehicle</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                                <textarea rows="4" class="w-full px-5 py-4 rounded-xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-all outline-none resize-none" placeholder="Describe the inspection or service you need..."></textarea>
                            </div>
                            
                            <button type="submit" class="w-full sm:w-auto px-8 py-4 rounded-full text-sm font-bold uppercase tracking-wider text-white bg-gradient-to-r from-brand-600 to-brand-500 hover:from-brand-500 hover:to-cyan-400 shadow-[0_0_20px_rgba(16,185,129,0.4)] hover:shadow-[0_0_35px_rgba(16,185,129,0.6)] transition-all transform hover:-translate-y-1">
                                Submit Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
