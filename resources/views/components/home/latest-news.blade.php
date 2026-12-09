@props(['latestPosts'])

<!-- Section: Berita Terkini -->
    <section class="py-16 lg:py-24 bg-white border-t border-border-soft/70">
        <div class="max-w-7xl mx-auto px-4 scroll-animate opacity-0 translate-y-4 transition-[opacity,transform] duration-500 ease-out delay-75">
            <div class="text-center mb-12">
                <h2 class="font-sans text-3xl md:text-4xl font-extrabold tracking-tight text-navy-dark mb-2">Kabar Terbaru dari Bandara</h2>
                <p class="text-text-muted text-base mt-2 max-w-2xl mx-auto">Informasi kegiatan, pengumuman, dan perkembangan layanan Bandar Udara Cakrabhuwana Cirebon.</p>
            </div>

            @if($latestPosts->count() > 0)
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($latestPosts->take(3) as $post)
                        <div class="group/card relative surface-card surface-card--interactive overflow-hidden flex flex-col hover:shadow-md transition-[box-shadow,border-color] duration-200">
                            <div class="relative overflow-hidden bg-surface aspect-[16/10] shrink-0">
                                @if($post->featured_image_url)
                                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" width="400" height="250" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover/card:scale-105 transition-transform duration-500 ease-out">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-surface text-text-muted/30">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="text-text-muted text-xs font-medium mb-2">{{ $post->published_at->translatedFormat('d M Y') }}</div>
                                <h3 class="font-sans font-bold text-navy-dark text-lg leading-snug mb-2.5 line-clamp-2">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-navy transition-colors focus-visible:outline-none focus-visible:underline before:absolute before:inset-0">
                                        {{ $post->title }}
                                    </a>
                                </h3>
                                <p class="text-text-muted text-sm leading-relaxed line-clamp-2 mb-5 flex-1">{{ $post->excerpt }}</p>
                                <div class="text-navy font-semibold text-sm flex items-center gap-1.5 group w-fit mt-auto relative z-10">
                                    Baca Selengkapnya
                                    <x-icon-arrow class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-10">
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 px-8 py-3 rounded-full bg-navy text-white hover:bg-navy-dark font-semibold text-sm transition-colors shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold">
                        Lihat Semua Berita
                    </a>
                </div>
            @else
                <div class="bg-surface rounded-xl p-10 text-center border border-border-soft max-w-2xl mx-auto">
                    <svg class="w-12 h-12 text-text-muted/40 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    <h3 class="text-lg font-bold text-navy-dark mb-1.5">Belum Ada Berita</h3>
                    <p class="text-sm text-text-muted">Berita dan pengumuman terbaru akan tampil di sini setelah dipublikasikan.</p>
                </div>
            @endif
        </div>
    </section>
