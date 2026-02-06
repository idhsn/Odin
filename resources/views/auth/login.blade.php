<x-app-layout>
    <div class="flex h-full items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8 bg-white p-10 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-200">
            <div>
                <h2 class="mt-2 text-center text-3xl font-bold tracking-tight text-slate-900">
                    Welcome back
                </h2>
                <p class="mt-2 text-center text-sm text-slate-500">
                    Sign in to your account
                </p>
            </div>
            
            <form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST">
                @csrf
                <div class="space-y-4">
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
                            <input id="password" name="password" type="password" autocomplete="current-password" required 
                                class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm bg-slate-50/50 transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <label for="remember-me" class="ml-2 block text-sm text-slate-700">Remember me</label>
                    </div>

                    <div class="text-sm">
                        <a href="#" class="font-medium text-emerald-600 hover:text-emerald-500">Forgot password?</a>
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative flex w-full justify-center rounded-xl bg-slate-900 py-3 px-4 text-sm font-semibold text-white hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition-all shadow-lg shadow-slate-900/20 hover:scale-[1.01] active:scale-[0.99]">
                        Sign in
                    </button>
                </div>
            </form>

             <p class="mt-4 text-center text-sm text-slate-500">
                Don't have an account? <a href="{{ route('register') }}" class="font-medium text-emerald-600 hover:text-emerald-500">Sign up</a>
            </p>
        </div>
    </div>
</x-app-layout>