<x-layouts.public
    title="Berita - Bandara Cakrabhuwana"
    description="Informasi dan pengumuman terbaru dari Bandara Cakrabhuwana."
    :canonical="request()->fullUrl()"
>
    <x-page-header
        title="Berita Terkini"
        description="Informasi dan pengumuman terbaru dari Bandara Cakrabhuwana."
        container-class="container mx-auto px-4 max-w-7xl"
        header-class="py-6 md:py-8 bg-white"
        border
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita'],
        ]">
        <div class="mt-8 flex justify-center md:justify-end">
            <form action="{{ route('posts.index') }}" method="GET" x-data="publicSubmit" @submit="submit" :aria-busy="submitting.toString()" class="w-full md:w-auto flex flex-col sm:flex-row gap-3">
                <div class="relative w-full sm:w-48">
                    <select name="category" class="w-full pl-4 pr-10 py-2.5 bg-surface border border-border-soft rounded-md focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold text-text-main appearance-none text-sm transition-colors disabled:cursor-wait disabled:opacity-75" :disabled="submitting" @change="submit(); $el.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ data_get($category, 'slug') }}" {{ request('category') === data_get($category, 'slug') ? 'selected' : '' }}>{{ data_get($category, 'name') }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-text-muted">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>

                <div class="flex w-full sm:w-auto">
                    <div class="relative w-full sm:w-64">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berita..." class="w-full pl-4 pr-10 py-2.5 bg-surface border border-border-soft rounded-l-md focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold text-sm transition-colors">
                        @if(request('search'))
                            <a href="{{ route('posts.index', ['category' => request('category')]) }}" class="absolute right-3 top-3 text-text-muted/70 hover:text-text-muted">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </a>
                        @endif
                    </div>
                    <button type="submit" :disabled="submitting" class="inline-flex min-w-12 items-center justify-center bg-navy hover:bg-navy-dark text-white px-5 py-2.5 rounded-r-md transition-colors flex-shrink-0 disabled:cursor-wait disabled:bg-navy/80" aria-label="Cari berita">
                        <svg x-show="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <svg x-show="submitting" x-cloak class="size-5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    </button>
                </div>
            </form>
        </div>
    </x-page-header>

    <div class="py-12 bg-white" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 100)">
        <div class="container mx-auto px-4 max-w-7xl"
             x-show="loaded" x-cloak x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
             >
            @if($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($posts as $post)
                    <div class="group bg-white rounded-xl shadow-sm border border-border-soft/70 overflow-hidden flex flex-col h-full hover:shadow-md transition-shadow">
                        <a href="{{ route('posts.show', $post->slug) }}" class="block relative aspect-video overflow-hidden bg-surface">
                            @if($post->featured_image_url)
                                <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-text-muted/50">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                        </a>
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex items-center text-xs text-text-muted mb-3 gap-3">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ $post->published_at->translatedFormat('d F Y') }}
                                </span>
                                <!-- Simulated Category Badge -->
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gold/10 text-gold-ink">
                                    Berita
                                </span>
                            </div>
                            <a href="{{ route('posts.show', $post->slug) }}" class="block mb-3">
                                <h2 class="text-xl font-bold text-navy group-hover:text-gold-ink transition-colors line-clamp-2">{{ $post->title }}</h2>
                            </a>
                            <p class="text-text-muted mb-4 line-clamp-3 text-sm flex-grow">
                                {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
                            </p>
                            <a href="{{ route('posts.show', $post->slug) }}" aria-label="Baca selengkapnya: {{ $post->title }}" class="text-navy font-medium hover:text-gold-ink inline-flex items-center mt-auto text-sm focus:outline-none focus-visible:underline">
                                Baca selengkapnya <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="bg-surface rounded-xl p-12 text-center border border-border-soft">
                    <svg class="w-16 h-16 text-text-muted/70 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    <h3 class="text-xl font-semibold text-text-main mb-2">Tidak Ada Berita Ditemukan</h3>
                    @if(request('search'))
                        <p class="text-text-muted mb-4">Tidak ada berita yang cocok dengan kata kunci "{{ request('search') }}".</p>
                        <a href="{{ route('posts.index') }}" class="text-navy font-medium hover:underline">Hapus pencarian</a>
                    @else
                        <p class="text-text-muted">Belum ada berita yang dipublikasikan saat ini.</p>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-layouts.public>
