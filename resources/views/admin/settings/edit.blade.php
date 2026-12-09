<x-layouts.admin title="Pengaturan Situs">
    <form
        method="POST"
        action="{{ route('admin.settings.update') }}"
        enctype="multipart/form-data"
        class="space-y-6"
        x-data="{ tab: 'identitas' }"
    >
        @csrf
        @method('PUT')

        <!-- Tab Navigation -->
        <div class="surface-card p-2 flex flex-wrap gap-2">
            <button type="button" @click="tab = 'identitas'" :class="tab === 'identitas' ? 'bg-navy text-white' : 'text-text-main hover:bg-surface'" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                Identitas & Visual
            </button>
            <button type="button" @click="tab = 'sambutan'" :class="tab === 'sambutan' ? 'bg-navy text-white' : 'text-text-main hover:bg-surface'" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                Sambutan Kepala Bandara
            </button>
            <button type="button" @click="tab = 'kontak'" :class="tab === 'kontak' ? 'bg-navy text-white' : 'text-text-main hover:bg-surface'" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                Kontak & Jam Operasional
            </button>
            <button type="button" @click="tab = 'sosmed'" :class="tab === 'sosmed' ? 'bg-navy text-white' : 'text-text-main hover:bg-surface'" class="px-4 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                Media Sosial & PPID
            </button>
        </div>

        <!-- Tab 1: Identitas & Visual -->
        <div x-show="tab === 'identitas'" class="surface-card p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="airport_name" class="block text-sm font-semibold text-text-main mb-1.5">Nama Bandara (Singkat)</label>
                    <input id="airport_name" name="airport_name" type="text" value="{{ old('airport_name', $settings['airport_name']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="airport_official_name" class="block text-sm font-semibold text-text-main mb-1.5">Nama Bandara (Resmi)</label>
                    <input id="airport_official_name" name="airport_official_name" type="text" value="{{ old('airport_official_name', $settings['airport_official_name']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <label for="unit_name" class="block text-sm font-semibold text-text-main mb-1.5">Nomenklatur Unit Kerja</label>
                    <input id="unit_name" name="unit_name" type="text" value="{{ old('unit_name', $settings['unit_name']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="iata_code" class="block text-sm font-semibold text-text-main mb-1.5">Kode IATA</label>
                    <input id="iata_code" name="iata_code" type="text" value="{{ old('iata_code', $settings['iata_code']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm font-mono uppercase focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="icao_code" class="block text-sm font-semibold text-text-main mb-1.5">Kode ICAO</label>
                    <input id="icao_code" name="icao_code" type="text" value="{{ old('icao_code', $settings['icao_code']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm font-mono uppercase focus:border-navy focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-2 border-t border-border-soft">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-text-main">Logo Header (Auto WebP)</label>
                    <img src="{{ \App\Support\SiteSettings::imageUrl('logo_header') }}" alt="Logo Header" class="h-14 w-auto rounded-lg border border-border-soft bg-surface p-1.5 object-contain">
                    <input type="file" name="logo_header_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-navy">
                    <label class="flex items-center gap-2 text-xs text-text-muted cursor-pointer">
                        <input type="checkbox" name="reset_logo_header" value="1" class="rounded border-border-soft">
                        <span>Kembalikan ke default</span>
                    </label>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-text-main">Logo Instansi / Footer (Auto WebP)</label>
                    <img src="{{ \App\Support\SiteSettings::imageUrl('logo_blu') }}" alt="Logo Instansi" class="h-14 w-14 rounded-lg border border-border-soft bg-surface p-1.5 object-contain">
                    <input type="file" name="logo_blu_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-navy">
                    <label class="flex items-center gap-2 text-xs text-text-muted cursor-pointer">
                        <input type="checkbox" name="reset_logo_blu" value="1" class="rounded border-border-soft">
                        <span>Kembalikan ke default</span>
                    </label>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-text-main">Banner Hero Beranda (Auto WebP)</label>
                    <img src="{{ \App\Support\SiteSettings::imageUrl('hero_image') }}" alt="Hero" class="h-14 w-28 rounded-lg border border-border-soft object-cover">
                    <input type="file" name="hero_image_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-navy">
                    <label class="flex items-center gap-2 text-xs text-text-muted cursor-pointer">
                        <input type="checkbox" name="reset_hero_image" value="1" class="rounded border-border-soft">
                        <span>Kembalikan ke default</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Tab 2: Sambutan Kepala Bandara -->
        <div x-show="tab === 'sambutan'" x-cloak class="surface-card p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="welcome_name" class="block text-sm font-semibold text-text-main mb-1.5">Nama & Gelar Kepala Bandara</label>
                    <input id="welcome_name" name="welcome_name" type="text" value="{{ old('welcome_name', $settings['welcome_name']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="welcome_title" class="block text-sm font-semibold text-text-main mb-1.5">Jabatan</label>
                    <input id="welcome_title" name="welcome_title" type="text" value="{{ old('welcome_title', $settings['welcome_title']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div>
                <label for="welcome_text" class="block text-sm font-semibold text-text-main mb-1.5">Teks Sambutan (pisahkan paragraf dengan baris kosong)</label>
                <textarea id="welcome_text" name="welcome_text" rows="6" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm leading-relaxed focus:border-navy focus:outline-none">{{ old('welcome_text', $settings['welcome_text']) }}</textarea>
            </div>

            <div class="space-y-2 pt-2 border-t border-border-soft">
                <label class="block text-sm font-semibold text-text-main">Foto Kepala Bandara (Auto WebP)</label>
                <img src="{{ \App\Support\SiteSettings::imageUrl('welcome_photo') }}" alt="Kepala Bandara" class="h-32 w-24 rounded-xl border border-border-soft object-cover">
                <input type="file" name="welcome_photo_file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-text-muted file:mr-3 file:rounded-lg file:border-0 file:bg-surface file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-navy">
                <label class="flex items-center gap-2 text-xs text-text-muted cursor-pointer">
                    <input type="checkbox" name="reset_welcome_photo" value="1" class="rounded border-border-soft">
                    <span>Kembalikan ke default</span>
                </label>
            </div>
        </div>

        <!-- Tab 3: Kontak & Jam Operasional -->
        <div x-show="tab === 'kontak'" x-cloak class="surface-card p-6 space-y-4">
            <div>
                <label for="address" class="block text-sm font-semibold text-text-main mb-1.5">Alamat Lengkap (Halaman Kontak & SEO)</label>
                <input id="address" name="address" type="text" value="{{ old('address', $settings['address']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="address_short" class="block text-xs font-semibold text-text-muted mb-1">Alamat Baris 1 (Footer)</label>
                    <input id="address_short" name="address_short" type="text" value="{{ old('address_short', $settings['address_short']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="address_district" class="block text-xs font-semibold text-text-muted mb-1">Kecamatan / Kota (Footer)</label>
                    <input id="address_district" name="address_district" type="text" value="{{ old('address_district', $settings['address_district']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="address_region" class="block text-xs font-semibold text-text-muted mb-1">Provinsi & Kode Pos (Footer)</label>
                    <input id="address_region" name="address_region" type="text" value="{{ old('address_region', $settings['address_region']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                <div>
                    <label for="phone_primary" class="block text-sm font-semibold text-text-main mb-1.5">Telepon Utama</label>
                    <input id="phone_primary" name="phone_primary" type="text" value="{{ old('phone_primary', $settings['phone_primary']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="phone_secondary" class="block text-sm font-semibold text-text-main mb-1.5">Telepon Alternatif</label>
                    <input id="phone_secondary" name="phone_secondary" type="text" value="{{ old('phone_secondary', $settings['phone_secondary']) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-text-main mb-1.5">Email Resmi</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $settings['email']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="whatsapp" class="block text-sm font-semibold text-text-main mb-1.5">WhatsApp Publik (Opsional)</label>
                    <input id="whatsapp" name="whatsapp" type="text" value="{{ old('whatsapp', $settings['whatsapp']) }}" placeholder="628xxxxxxxxxx" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label for="operating_hours" class="block text-sm font-semibold text-text-main mb-1.5">Jam Operasional</label>
                    <input id="operating_hours" name="operating_hours" type="text" value="{{ old('operating_hours', $settings['operating_hours']) }}" required class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="operating_notes" class="block text-sm font-semibold text-text-main mb-1.5">Catatan Operasional</label>
                    <input id="operating_notes" name="operating_notes" type="text" value="{{ old('operating_notes', $settings['operating_notes']) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Tab 4: Media Sosial & PPID -->
        <div x-show="tab === 'sosmed'" x-cloak class="surface-card p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="instagram_url" class="block text-sm font-semibold text-text-main mb-1.5">URL Instagram</label>
                    <input id="instagram_url" name="instagram_url" type="url" value="{{ old('instagram_url', $settings['instagram_url']) }}" placeholder="https://www.instagram.com/..." class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="facebook_url" class="block text-sm font-semibold text-text-main mb-1.5">URL Facebook (Opsional)</label>
                    <input id="facebook_url" name="facebook_url" type="url" value="{{ old('facebook_url', $settings['facebook_url']) }}" placeholder="https://www.facebook.com/..." class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="youtube_url" class="block text-sm font-semibold text-text-main mb-1.5">URL YouTube (Opsional)</label>
                    <input id="youtube_url" name="youtube_url" type="url" value="{{ old('youtube_url', $settings['youtube_url']) }}" placeholder="https://www.youtube.com/..." class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
                <div>
                    <label for="tiktok_url" class="block text-sm font-semibold text-text-main mb-1.5">URL TikTok (Opsional)</label>
                    <input id="tiktok_url" name="tiktok_url" type="url" value="{{ old('tiktok_url', $settings['tiktok_url']) }}" placeholder="https://www.tiktok.com/..." class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
                </div>
            </div>

            <div>
                <label for="ppid_external_url" class="block text-sm font-semibold text-text-main mb-1.5">URL Portal PPID Kemenhub</label>
                <input id="ppid_external_url" name="ppid_external_url" type="url" value="{{ old('ppid_external_url', $settings['ppid_external_url']) }}" class="w-full rounded-xl border border-border-soft px-3.5 py-2.5 text-sm focus:border-navy focus:outline-none">
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <button type="submit" class="rounded-xl bg-navy hover:bg-navy-dark text-white text-sm font-bold px-6 py-2.5 transition-colors cursor-pointer">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</x-layouts.admin>
