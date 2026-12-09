@props(['mitra'])

<!-- Section: Mitra Terkemuka -->
    <section class="py-12 lg:py-16 bg-surface mega-mendung-surface overflow-hidden">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-10">
                <h2 class="font-sans text-3xl md:text-4xl font-extrabold tracking-tight text-navy-dark">Operator & Mitra Penerbangan</h2>
                <p class="text-text-muted text-base mt-2">Operator sekolah penerbang, penerbangan charter, dan mitra operasional di Bandara Cakrabhuwana Cirebon.</p>
            </div>

            <div class="partner-marquee" aria-label="Daftar maskapai mitra Bandara Cakrabhuwana">
                <div class="partner-marquee__track">
                    @foreach(collect($mitra)->concat($mitra) as $item)
                        <div class="partner-marquee__item partner-marquee__item--{{ $item['slug'] }}" title="{{ $item['nama'] }}: {{ $item['rute'] }}">
                            @if($item['logo'])
                                <img src="{{ asset($item['logo']) }}" alt="{{ $item['nama'] }}" width="120" height="40" loading="lazy" decoding="async" class="partner-marquee__logo">
                            @else
                                <span class="partner-marquee__fallback">{{ $item['nama'] }}</span>
                            @endif
                            <span class="sr-only">{{ $item['nama'] }} melayani rute {{ $item['rute'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
