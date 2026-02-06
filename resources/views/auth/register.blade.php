<x-app-layout>
    <div class="flex h-full items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8 bg-white p-10 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-200">
            <div>
                <h2 class="mt-2 text-center text-3xl font-bold tracking-tight text-slate-900">
                    Create account
                </h2>
                <p class="mt-2 text-center text-sm text-slate-500">
                    Get started with Odinson today
                </p>
            </div>
            
            <form class="mt-8 space-y-6" action="{{ route('register') }}" method="POST">
                @csrf
                <div class="space-y-4">
                     <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
                        <div class="mt-1">
                            <input id="name" name="name" type="text" autocomplete="name" required 
                                class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm bg-slate-50/50 transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email address</label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" autocomplete="email" required 
                                class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm bg-slate-50/50 transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="new-password" required 
                                class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm bg-slate-50/50 transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm Password</label>
                        <div class="mt-1">
                            <input id="password_confirmation" name="password_confirmation" type="password" required 
                                class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm bg-slate-50/50 transition-all">
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative flex w-full justify-center rounded-xl bg-emerald-500 py-3 px-4 text-sm font-semibold text-white hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-all shadow-lg shadow-emerald-500/20 hover:scale-[1.01] active:scale-[0.99]">
                        Create Account
                    </button>
                </div>
            </form>

            <p class="mt-4 text-center text-sm text-slate-500">
                Already have an account? <a href="{{ route('login') }}" class="font-medium text-emerald-600 hover:text-emerald-500">Sign in</a>
            </p>
        </div>
    </div>
</x-app-layout>