<x-app-layout>
    <div class="relative bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-200 overflow-hidden">
        
        <!-- Hero Section -->
        <div class="relative z-10 px-6 py-16 sm:px-12 sm:py-24 lg:py-32 flex flex-col items-center text-center">
            
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-600 text-sm font-medium mb-8">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Version 2.0 Now Available
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 mb-6 max-w-4xl mx-auto">
                Organize your digital life with <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-cyan-500">unmatched elegance</span>.
            </h1>
            
            <p class="text-lg sm:text-xl text-slate-500 mb-10 max-w-2xl mx-auto leading-relaxed">
                Odinson brings order to chaos. Manage links, categorize content, and curate your personal dashboard with a premium experience designed for focus.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 w-full justify-center">
                @auth
                    <a href="{{ url('/categories') }}" class="inline-flex justify-center items-center px-8 py-4 text-base font-semibold rounded-2xl text-white bg-slate-900 hover:bg-slate-800 shadow-lg shadow-slate-900/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-8 py-4 text-base font-semibold rounded-2xl text-white bg-emerald-500 hover:bg-emerald-600 shadow-lg shadow-emerald-500/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                        Get Started
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex justify-center items-center px-8 py-4 text-base font-semibold rounded-2xl text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-all hover:scale-[1.02] active:scale-[0.98]">
                        Sign In
                    </a>
                @endauth
            </div>
        </div>

        <!-- Decorative Background Elements -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full overflow-hidden pointer-events-none z-0">
             <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-emerald-100/30 blur-3xl"></div>
             <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-cyan-100/30 blur-3xl"></div>
        </div>
        
    </div>

    <!-- Features Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <div class="p-8 bg-white rounded-3xl border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center mb-6 text-indigo-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Smart Categories</h3>
            <p class="text-slate-500">Group your important links into logical collections for easy access and better organization.</p>
        </div>
        <div class="p-8 bg-white rounded-3xl border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-12 h-12 rounded-2xl bg-pink-50 flex items-center justify-center mb-6 text-pink-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Lightning Fast</h3>
            <p class="text-slate-500">Built with modern technology to ensure instant loads and a buttery smooth experience.</p>
        </div>
        <div class="p-8 bg-white rounded-3xl border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center mb-6 text-amber-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Secure & Private</h3>
            <p class="text-slate-500">Your data is yours alone. We prioritize security and privacy above all else.</p>
        </div>
    </div>
</x-app-layout>
