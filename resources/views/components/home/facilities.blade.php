@props(['facilities'])

<!-- Section 5: Fasilitas Bandara -->
    <section id="fasilitas" class="py-16 lg:py-24 bg-surface border-t border-border-soft/70">
        <div class="max-w-7xl mx-auto px-4 scroll-animate opacity-0 translate-y-4 transition-[opacity,transform] duration-500 ease-out delay-75">
            <div class="flex flex-col sm:flex-row items-end justify-between mb-8 gap-4">
                <div>
                    <h2 class="font-sans text-3xl md:text-4xl font-extrabold tracking-tight text-navy">Fasilitas Bandara</h2>
                    <p class="text-text-muted text-base mt-2">Kenyamanan dan pelayanan terbaik selama Anda berada di bandara.</p>
                </div>
            </div>

            <!-- Fasilitas -->
            @if(collect($facilities)->isNotEmpty())
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($facilities as $item)
                        <div class="group bg-white rounded-xl overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(0,0,0,0.08)] hover:-translate-y-0.5 transition duration-500">
                            <a href="{{ route('pages.show', 'fasilitas-bandara') }}" class="block w-full h-full">
                                <div class="relative overflow-hidden bg-navy-dark aspect-[4/3]">
                                    <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" width="400" height="300" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>
                                <div class="p-5">
                                    <h3 class="font-semibold text-text-main text-lg mb-1.5 group-hover:text-gold transition-colors">{{ $item['title'] }}</h3>
                                    <p class="text-text-muted text-sm leading-relaxed">{{ $item['desc'] }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <!-- CTA Button -->
                <div class="text-center mt-12">
                    <a href="{{ route('pages.show', 'fasilitas-bandara') }}" class="inline-flex items-center gap-2 px-8 py-3 rounded-full bg-gold text-navy-dark hover:bg-gold-light font-bold transition-colors shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold">
                        Lihat Semua Fasilitas
                        <x-icon-arrow class="w-4 h-4" />
                    </a>
                </div>
            @else
                <div class="bg-white rounded-xl p-10 text-center border border-border-soft max-w-2xl mx-auto">
                    <svg class="w-12 h-12 text-text-muted/40 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <h3 class="text-lg font-bold text-navy-dark mb-1.5">Belum Ada Data Fasilitas</h3>
                    <p class="text-sm text-text-muted">Informasi fasilitas bandara akan tampil di sini setelah ditambahkan.</p>
                </div>
            @endif
        </div>
    </section>
