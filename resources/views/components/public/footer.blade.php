<footer class="bg-navy-dark text-white/70 border-t-2 border-gold/70 mega-mendung-pattern">
    <div class="max-w-7xl mx-auto px-4 py-16 md:py-20">
        <div class="grid sm:grid-cols-2 lg:grid-cols-[1.45fr_1fr_1fr_1fr] gap-8 lg:gap-10 mb-10">
            <!-- Brand -->
            <div class="space-y-4">
                <div class="flex items-center gap-3.5">
                    <div class="p-2 bg-white/5 rounded-xl border border-white/10 shrink-0">
                        <img src="{{ \App\Support\SiteSettings::imageUrl('logo_header', 'images/logo-header.png') }}" alt="{{ \App\Support\SiteSettings::get('airport_name') }}" width="48" height="48" class="h-11 w-auto object-contain">
                    </div>
                    <div class="min-w-0">
                        <div class="text-white font-bold text-lg leading-snug">{{ \App\Support\SiteSettings::get('airport_name') }}</div>
                        <div class="text-gold-light/90 font-medium text-xs mt-0.5">Kota Cirebon, Jawa Barat</div>
                    </div>
                </div>
                <address class="not-italic text-sm leading-relaxed mb-4">
                    {{ \App\Support\SiteSettings::get('address_short') }}<br>
                    {{ \App\Support\SiteSettings::get('address_district') }}<br>
                    {{ \App\Support\SiteSettings::get('address_region') }}
                </address>
                <a href="tel:{{ \App\Support\SiteSettings::phoneDigits() }}" class="inline-flex min-h-11 items-center gap-1.5 py-2 hover:text-white transition-colors text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.265-3.965-6.861-6.86l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                    {{ \App\Support\SiteSettings::get('phone_primary') }}
                </a>

                <!-- Social Media Links -->
                <div class="pt-2 flex items-center gap-2.5">
                    <span class="text-xs text-white/50 font-medium mr-1">Ikuti Kami:</span>
                    @if($ig = \App\Support\SiteSettings::get('instagram_url'))
                        <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 w-11 items-center justify-center bg-white/5 hover:bg-gold-light hover:text-navy rounded-full text-white/70 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold" aria-label="Instagram {{ \App\Support\SiteSettings::get('airport_name') }}">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    @endif
                    @if($fb = \App\Support\SiteSettings::get('facebook_url'))
                        <a href="{{ $fb }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 w-11 items-center justify-center bg-white/5 hover:bg-gold-light hover:text-navy rounded-full text-white/70 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold" aria-label="Facebook {{ \App\Support\SiteSettings::get('airport_name') }}">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.592 0 9 1.583 9 4.615V8z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Navigasi -->
            <div>
                <h4 class="text-white font-bold text-base mb-3">Navigasi</h4>
                <div class="h-1 w-10 bg-gold-light rounded-full mb-6"></div>
                <ul class="space-y-1 text-sm">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">Beranda</a></li>
                    <li><a href="{{ route('pages.show', 'profil-bandara-cakrabhuwana') }}" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">Profil Bandara</a></li>
                    <li><a href="{{ route('pages.show', 'fasilitas-bandara') }}" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">Fasilitas Bandara</a></li>
                    <li><a href="{{ route('posts.index') }}" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">Berita</a></li>
                    <li><a href="{{ \App\Support\SiteSettings::get('ppid_external_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">PPID</a></li>
                    <li><a href="{{ route('contact.index') }}" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">Kontak</a></li>
                </ul>
            </div>

            <!-- Layanan -->
            <div>
                <h4 class="text-white font-bold text-base mb-3">Layanan</h4>
                <div class="h-1 w-10 bg-gold-light rounded-full mb-6"></div>
                <ul class="space-y-1 text-sm">
                    <li><a href="{{ route('flights.index') }}" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">Jadwal Penerbangan</a></li>
                    <li><a href="{{ route('pages.show', 'tarif-kebandarudaraan') }}" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">Tarif Kebandarudaraan</a></li>
                    <li><a href="{{ route('pages.show', 'standar-pelayanan') }}" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">Standar Pelayanan</a></li>
                    <li><a href="{{ route('pages.show', 'pengajuan-pas-bandara') }}" class="inline-flex min-h-11 items-center hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">Pengajuan Pas Bandara</a></li>
                </ul>
            </div>

            <!-- Tautan Eksternal -->
            <div>
                <h4 class="text-white font-bold text-base mb-3">Tautan Eksternal</h4>
                <div class="h-1 w-10 bg-gold-light rounded-full mb-6"></div>
                <ul class="space-y-1 text-sm">
                    @foreach([
                        ['label' => 'Kementerian Perhubungan', 'url' => 'https://dephub.go.id'],
                        ['label' => 'Ditjen Perhubungan Udara', 'url' => 'https://hubud.dephub.go.id'],
                        ['label' => 'AirNav Indonesia', 'url' => 'https://www.airnavindonesia.co.id'],
                        ['label' => 'JDIH Kemenhub', 'url' => 'https://jdih.dephub.go.id'],
                    ] as $link)
                        <li>
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="group/link inline-flex min-h-11 items-center gap-2 hover:text-gold-light transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold rounded">
                                <span class="w-1.5 h-1.5 rounded-full bg-white/20 group-hover/link:bg-gold-light transition-colors"></span>
                                {{ $link['label'] }}
                                <svg class="w-3.5 h-3.5 opacity-0 -translate-x-2 group-hover/link:opacity-100 group-hover/link:translate-x-0 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 pt-6 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-white/40">
            <span>&copy; {{ date('Y') }} Bandara Cakrabhuwana - UPT Kementerian Perhubungan RI</span>
            <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                <!-- Visitor Counter -->
                @if(isset($visitorStats))
                <div class="flex items-center rounded-full border border-white/10 bg-white/5 px-5 py-2.5" title="Total Pengunjung Website">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gold-light/10 text-gold-light ">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-medium uppercase tracking-wide text-white/50 leading-none mb-1">Total Pengunjung</span>
                            <span class="text-white/90 font-bold text-sm leading-none">{{ number_format($visitorStats['total'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @endif
                <a href="{{ route('sitemap') }}" class="inline-flex min-h-11 items-center hover:text-white transition-colors">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
