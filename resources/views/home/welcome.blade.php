<x-app-layout>
    <div class="space-y-8">
        <!-- Overview Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl p-6 text-white shadow-lg shadow-indigo-500/30">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-indigo-100 font-medium mb-1">Total Categories</p>
                        <h3 class="text-3xl font-bold">{{ count($cats) }}</h3>
                    </div>
                    <div class="p-3 bg-white/20 rounded-2xl backdrop-blur-sm">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-6 text-white shadow-lg shadow-emerald-500/30">
                <div class="flex items-start justify-between">
                    <div>
                         <?php 
                            $totalLinks = 0;
                            foreach($cats as $cat) $totalLinks += $cat->links()->count();
                         ?>
                        <p class="text-emerald-100 font-medium mb-1">Total Links</p>
                        <h3 class="text-3xl font-bold">{{ $totalLinks }}</h3>
                    </div>
                    <div class="p-3 bg-white/20 rounded-2xl backdrop-blur-sm">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    </div>
                </div>
            </div>

             <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-center items-start">
                <h3 class="text-lg font-bold text-slate-900 mb-2">Quick Actions</h3>
                <div class="flex gap-3 w-full">
                    <a href="/categories" class="flex-1 py-2 px-4 bg-slate-50 hover:bg-slate-100 text-slate-700 rounded-xl text-sm font-medium transition-colors text-center border border-slate-200">
                        Categories
                    </a>
                    <a href="/create_link" class="flex-1 py-2 px-4 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-medium transition-colors text-center shadow-lg shadow-slate-900/10">
                        Add Link
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Categories -->
        <div>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-slate-900">Recent Categories</h2>
                <a href="/categories" class="text-sm font-medium text-emerald-600 hover:text-emerald-500">View All &toea;</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($cats->take(6) as $cat)
                     <a href="{{ url('category/' . $cat->id) }}" class="group bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-all hover:border-emerald-200 block">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-lg font-bold text-slate-400 group-hover:bg-emerald-50 group-hover:text-emerald-500 group-hover:border-emerald-100 transition-colors">
                                {{ strtoupper(substr($cat->name, 0, 1)) }}
                            </div>
                            <h3 class="text-lg font-semibold text-slate-700 group-hover:text-slate-900 transition-colors">{{ $cat->name }}</h3>
                        </div>
                        <div class="flex items-center justify-between text-sm text-slate-400 group-hover:text-slate-500">
                            <span>{{ $cat->links()->count() }} Links</span>
                            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 bg-white rounded-3xl border border-dashed border-slate-300">
                        <p class="text-slate-500">No categories found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>