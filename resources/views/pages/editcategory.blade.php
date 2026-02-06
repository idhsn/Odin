<x-app-layout>
    <div class="max-w-xl mx-auto py-12">
        <div class="bg-white rounded-3xl p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-200">
            <div class="mb-8">
                <a href="{{ url('/categories') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-slate-900 transition-colors mb-4">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Back to Categories
                </a>
                <h1 class="text-2xl font-bold text-slate-900">Edit Category</h1>
            </div>

            <form action="/category-update/{{ $cat->id }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Category Name</label>
                    <input type="text" name="name" value="{{ $cat->name }}" required 
                        class="block w-full rounded-xl border-slate-200 py-3 text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:ring-emerald-500 bg-slate-50/50 transition-all">
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-slate-900 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition-all hover:scale-[1.02] active:scale-[0.98]">
                        Update Category
                    </button>
                    <a href="{{ url('/categories') }}" class="flex-1 flex justify-center py-3 px-4 border border-slate-200 rounded-xl shadow-sm text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-200 transition-all">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
