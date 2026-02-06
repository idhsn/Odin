<x-app-layout>
    <div class="max-w-2xl mx-auto py-12">
        <div class="bg-white rounded-3xl p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-200">
            <div class="mb-8">
                <a href="{{ url('/links') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-slate-900 transition-colors mb-4">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Back to Links
                </a>
                <h1 class="text-2xl font-bold text-slate-900">Create New Link</h1>
            </div>

            <form action="/create_link" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                    <input type="text" name="title" required placeholder="e.g. My Portfolio"
                        class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 bg-slate-50/50 transition-all">
                </div>

                <div>
                    <label for="link" class="block text-sm font-medium text-slate-700 mb-1">URL</label>
                    <input type="url" name="link" required placeholder="https://example.com"
                        class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 bg-slate-50/50 transition-all">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="catagory_id" class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                        <select name="catagory_id" class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 bg-slate-50/50 transition-all">
                            @foreach ($cats as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                         <label for="tags" class="block text-sm font-medium text-slate-700 mb-1">Tags (comma separated)</label>
                         <input type="text" name="tags" placeholder="tech, news, design"
                            class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 bg-slate-50/50 transition-all">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-slate-900/10 text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition-all hover:scale-[1.01] active:scale-[0.99]">
                        Save Link
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
