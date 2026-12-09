<x-layouts.public
    title="Kontak - Bandara Cakrabhuwana"
    description="Hubungi Bandara Cakrabhuwana untuk informasi, saran, dan layanan penerbangan."
    :canonical="route('contact.index')"
>
    <div x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 50)" class="w-full">
    <x-page-header
        title="Kontak"
        description="Hubungi kami melalui informasi kontak atau formulir pesan di bawah ini."
        container-class="container mx-auto px-4 max-w-7xl"
        :loaded-delay="50"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kontak'],
        ]" />

    <div class="pb-12 pt-4 bg-white" x-show="loaded" x-cloak x-transition:enter="transition ease-out duration-300 delay-150" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="container mx-auto px-4 max-w-7xl">

            @if(session('success'))
            <div class="bg-success-soft border border-success/30 text-success rounded-lg p-6 mb-8 flex items-start" role="status">
                <svg class="w-6 h-6 mr-3 text-success flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <h3 class="font-bold text-lg mb-1">Pesan Berhasil Terkirim</h3>
                    <p>{{ session('success') }}</p>
                    @if(session('ticket_code'))
                        <div class="mt-3 inline-flex items-center gap-2 rounded-lg bg-white px-3.5 py-1.5 border border-success/30 text-sm font-mono font-bold text-navy-dark">
                            <span>Nomor Tiket:</span>
                            <span>{{ session('ticket_code') }}</span>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
                <!-- Kontak Info -->
                <div class="w-full lg:w-1/3 space-y-6">
                    <div class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-border-soft">
                        <h2 class="card-title mb-6">Informasi Kontak</h2>

                        <div class="flex items-start mb-6">
                            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mr-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-text-main">Alamat</h3>
                                <p class="text-sm text-text-muted leading-relaxed mt-1">{{ \App\Support\SiteSettings::get('address') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start mb-6">
                            <div class="w-10 h-10 bg-success-soft text-success rounded-full flex items-center justify-center flex-shrink-0 mr-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-text-main">Telepon Resmi</h3>
                                <p class="text-sm text-text-muted mt-1">
                                    {{ \App\Support\SiteSettings::get('phone_primary') }}
                                    @if($sec = \App\Support\SiteSettings::get('phone_secondary'))
                                        / {{ $sec }}
                                    @endif
                                </p>
                                <a href="tel:{{ \App\Support\SiteSettings::phoneDigits() }}" class="text-success hover:text-success font-medium text-sm mt-1 inline-block">Hubungi via Telepon</a>
                                @if($wa = \App\Support\SiteSettings::get('whatsapp'))
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $wa) }}" target="_blank" rel="noopener noreferrer" class="text-success hover:text-success font-medium text-sm mt-1 ml-3 inline-block">WhatsApp</a>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mr-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-text-main">Email</h3>
                                <p class="text-sm text-text-muted mt-1">{{ \App\Support\SiteSettings::get('email') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-border-soft">
                        <div class="flex items-center gap-3.5 mb-5">
                            <div class="w-10 h-10 bg-gold/10 text-gold-ink rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"></path></svg>
                            </div>
                            <div>
                                <h2 class="card-title leading-snug">Jam Pelayanan Operasional</h2>
                                <p class="text-xs text-text-muted">{{ \App\Support\SiteSettings::get('airport_name') }}</p>
                            </div>
                        </div>

                        @php
                            $hoursRaw = \App\Support\SiteSettings::get('operating_hours');
                            $hoursParts = str_contains($hoursRaw, ',') ? array_map('trim', explode(',', $hoursRaw, 2)) : [$hoursRaw];
                        @endphp
                        <div class="rounded-xl border border-gold/30 bg-gold/10 px-4 py-3 text-center">
                            @if(count($hoursParts) === 2)
                                <p class="text-xs font-semibold text-gold-ink">{{ $hoursParts[0] }}</p>
                                <p class="text-lg sm:text-xl font-bold text-navy-dark tabular-nums leading-snug mt-0.5">{{ $hoursParts[1] }}</p>
                            @else
                                <p class="text-base sm:text-lg font-bold text-navy-dark tabular-nums leading-snug">{{ $hoursRaw }}</p>
                            @endif
                            @if($notes = \App\Support\SiteSettings::get('operating_notes'))
                                <p class="text-xs text-text-muted mt-1.5">{{ $notes }}</p>
                            @endif
                        </div>

                        <p class="mt-4 text-sm text-text-muted leading-relaxed">Kami berkomitmen memberikan pelayanan yang nyaman, profesional, aman, dan terpercaya bagi seluruh pengguna jasa bandara.</p>

                        @if(file_exists(public_path('images/jam-pelayanan-operasional.jpeg')))
                            <x-lightbox-image
                                src="{{ asset('images/jam-pelayanan-operasional.jpeg') }}"
                                alt="Jam Pelayanan Operasional Bandara Cakrabhuwana Senin–Jumat pukul 08.00–16.00 WIB"
                                figure-class="mt-5"
                                img-class="max-h-52 w-full object-cover rounded-lg" />
                        @endif
                    </div>

                    <!-- Cek Status Tiket Pengaduan -->
                    <div id="cek-tiket" class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-border-soft">
                        <h2 class="card-title mb-1.5">Cek Status Tiket</h2>
                        <p class="text-sm text-text-muted leading-relaxed mb-4">Masukkan nomor tiket yang Anda terima setelah mengirim pesan atau pengaduan.</p>

                        <form method="GET" action="{{ route('contact.index') }}#cek-tiket" class="flex gap-2">
                            <input
                                type="text"
                                name="tiket"
                                value="{{ $ticketQuery ?? '' }}"
                                placeholder="CBN-2026-XXXX"
                                class="flex-1 min-w-0 rounded-lg border border-border-soft bg-surface px-3 py-2 text-sm font-mono uppercase focus:bg-white focus:border-navy focus:outline-none"
                            >
                            <button type="submit" class="rounded-lg bg-navy hover:bg-navy-dark text-white text-xs font-bold px-4 py-2 transition-colors cursor-pointer shrink-0">
                                Cek
                            </button>
                        </form>

                        @if(($ticketQuery ?? '') !== '')
                            @if($trackedMessage)
                                <div class="mt-4 rounded-xl border border-border-soft bg-surface p-4 space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-mono font-bold text-navy">{{ $trackedMessage->ticket_code }}</span>
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $trackedMessage->status === 'replied' ? 'bg-success-soft text-success' : ($trackedMessage->status === 'read' ? 'bg-blue-50 text-navy' : 'bg-gold/15 text-gold-ink') }}">
                                            {{ $trackedMessage->status_label }}
                                        </span>
                                    </div>
                                    <div class="text-sm font-semibold text-text-main">{{ $trackedMessage->subject }}</div>
                                    <div class="text-xs text-text-muted">Dikirim: {{ ($trackedMessage->submitted_at ?? $trackedMessage->created_at)?->format('d M Y, H:i') }} WIB</div>
                                </div>
                            @else
                                <div class="mt-4 rounded-xl border border-danger/20 bg-danger-soft px-3.5 py-2.5 text-xs text-danger">
                                    Nomor tiket <strong class="font-mono">{{ $ticketQuery }}</strong> tidak ditemukan. Pastikan format sesuai.
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Formulir Kontak -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white p-6 md:p-8 rounded-xl shadow-sm border border-border-soft">
                        <h2 class="card-title mb-6">Kirim Pesan atau Pengaduan</h2>

                        <form action="{{ route('contact.store') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <div class="hidden" aria-hidden="true" style="display: none !important;">
                                <label for="website_url_hp">Website Field (Leave empty)</label>
                                <input type="text" name="website_url_hp" id="website_url_hp" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-text-main mb-2">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full px-4 py-2.5 bg-surface border border-border-soft rounded-md focus:bg-white focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold transition-colors @error('name') border-danger @enderror" required>
                                    @error('name')
                                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-text-main mb-2">Alamat Email <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2.5 bg-surface border border-border-soft rounded-md focus:bg-white focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold transition-colors @error('email') border-danger @enderror" required>
                                    @error('email')
                                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-text-main mb-2">Nomor HP/Telepon <span class="text-danger">*</span></label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-2.5 bg-surface border border-border-soft rounded-md focus:bg-white focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold transition-colors @error('phone') border-danger @enderror" required>
                                    @error('phone')
                                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="subject" class="block text-sm font-medium text-text-main mb-2">Subjek Pesan <span class="text-danger">*</span></label>
                                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="w-full px-4 py-2.5 bg-surface border border-border-soft rounded-md focus:bg-white focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold transition-colors @error('subject') border-danger @enderror" required>
                                    @error('subject')
                                        <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-6">
                                <label for="message" class="block text-sm font-medium text-text-main mb-2">Isi Pesan/Pengaduan <span class="text-danger">*</span></label>
                                <textarea id="message" name="message" rows="6" class="w-full px-4 py-2.5 bg-surface border border-border-soft rounded-md focus:bg-white focus:outline-none focus:ring-2 focus:ring-gold focus:border-gold transition-colors @error('message') border-danger @enderror" required>{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-sm text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" :disabled="submitting" :class="{ 'opacity-60 cursor-not-allowed': submitting }" class="bg-navy hover:bg-navy-dark text-white font-semibold py-3 px-8 rounded-md transition-colors shadow-sm inline-flex items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-gold focus-visible:ring-offset-2">
                                    <svg x-show="!submitting" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                    <svg x-show="submitting" x-cloak class="w-5 h-5 mr-2 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    <span x-text="submitting ? 'Mengirim...' : 'Kirim Pesan'"></span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Maps Section -->
                    <div class="mt-6 bg-white p-1.5 rounded-xl shadow-sm border border-border-soft overflow-hidden">
                        <div class="h-64 sm:h-80 lg:h-[380px] w-full rounded-lg overflow-hidden bg-surface">
                            <iframe
                                title="Peta Lokasi {{ \App\Support\SiteSettings::get('airport_name') }}"
                                src="https://www.google.com/maps?q=Bandar+Udara+Cakrabhuwana,+Cirebon&output=embed"
                                width="100%"
                                height="100%"
                                class="w-full h-full border-0"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                        <div class="px-3 py-2 flex items-center justify-between text-xs text-text-muted">
                            <span>Koordinat ARP: -6.756583, 108.539964</span>
                            <a href="https://maps.google.com/?q=-6.756583,108.539964" target="_blank" rel="noopener noreferrer" class="font-semibold text-navy hover:underline">Buka di Google Maps</a>
                        </div>
                    </div>

                    <!-- Akses Menuju Bandara -->
                    <div class="mt-6 bg-white p-6 md:p-8 rounded-xl shadow-sm border border-border-soft">
                        <h2 class="card-title mb-1.5">Akses Menuju Bandara</h2>
                        <p class="text-sm text-text-muted mb-5">Jalur akses darat menuju kawasan Bandar Udara Cakrabhuwana di Kel. Kalijaga, Kec. Harjamukti, Kota Cirebon.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="rounded-xl bg-surface p-4 border border-border-soft">
                                <div class="text-sm font-semibold text-text-main mb-1.5">Akses Jalan Tol</div>
                                <p class="text-sm text-text-muted leading-relaxed">Tol Palikanci / Cipali melalui Gerbang Tol Ciperna arah Kota Cirebon.</p>
                            </div>
                            <div class="rounded-xl bg-surface p-4 border border-border-soft">
                                <div class="text-sm font-semibold text-text-main mb-1.5">Stasiun Kereta Api</div>
                                <p class="text-sm text-text-muted leading-relaxed">Terhubung dari Stasiun Cirebon (Kejaksan) dan Stasiun Prujakan.</p>
                            </div>
                            <div class="rounded-xl bg-surface p-4 border border-border-soft">
                                <div class="text-sm font-semibold text-text-main mb-1.5">Koridor Kota Cirebon</div>
                                <p class="text-sm text-text-muted leading-relaxed">Akses langsung di koridor Jl. Jenderal Sudirman, Harjamukti.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>
</x-layouts.public>
