@php
    $phoneNumber = \App\Support\SiteSettings::phoneDigits();
    $phoneLabel = \App\Support\SiteSettings::get('phone_primary');
    $waNumber = \App\Support\SiteSettings::get('whatsapp');
    $operatingHours = \App\Support\SiteSettings::get('operating_hours');
@endphp
<style>
@keyframes heartbeat-button {
  0%, 100% {
    transform: scale(1);
  }
  14% {
    transform: scale(1.05);
  }
  28% {
    transform: scale(1);
  }
  42% {
    transform: scale(1.05);
  }
  56%, 100% {
    transform: scale(1);
  }
}
@keyframes heartbeat-glow {
  0% {
    transform: scale(1);
    opacity: 0.5;
  }
  14% {
    transform: scale(1.3);
    opacity: 0;
  }
  28% {
    transform: scale(1);
    opacity: 0.5;
  }
  42% {
    transform: scale(1.3);
    opacity: 0;
  }
  56%, 100% {
    transform: scale(1);
    opacity: 0;
  }
}
@keyframes wave-hand {
  0% { transform: rotate(0deg); }
  10% { transform: rotate(14deg); }
  20% { transform: rotate(-8deg); }
  30% { transform: rotate(14deg); }
  40% { transform: rotate(-4deg); }
  50% { transform: rotate(10deg); }
  60% { transform: rotate(0deg); }
  100% { transform: rotate(0deg); }
}
.animate-waving-hand {
  animation: wave-hand 2.2s infinite ease-in-out;
  transform-origin: 75% 75%;
  will-change: transform;
}
.animate-heartbeat-btn {
  animation: heartbeat-button 3.5s infinite ease-in-out;
  will-change: transform;
}
.animate-heartbeat-glow {
  animation: heartbeat-glow 3.5s infinite ease-in-out;
  will-change: transform, opacity;
}
@media (prefers-reduced-motion: reduce) {
  .animate-waving-hand,
  .animate-heartbeat-btn,
  .animate-heartbeat-glow {
    animation: none;
  }
}
</style>
<div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-3"
     x-data="{ open: false, showHint: false, hasUnread: !sessionStorage.getItem('cakrabhuwana_chat_opened') }"
     x-init="if (!sessionStorage.getItem('cakrabhuwana_hint_shown_v2')) {
         setTimeout(() => { showHint = true; sessionStorage.setItem('cakrabhuwana_hint_shown_v2', '1') }, 2000);
         setTimeout(() => { showHint = false }, 12000);
     }">
    <!-- Popup card -->
    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-3 scale-[0.98]"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-3 scale-[0.98]"
         class="bg-white rounded-2xl shadow-xl border border-border-soft w-[calc(100vw-3rem)] max-w-[340px] overflow-hidden"
         >

        <!-- Header -->
        <div class="relative p-6 pb-7 bg-navy text-white overflow-hidden">
            <!-- Decorative circles -->
            <div class="absolute -right-6 -top-6 w-32 h-32 rounded-full bg-white/5"></div>
            <div class="absolute right-12 top-10 w-16 h-16 rounded-full bg-white/5"></div>

            <div class="relative flex items-start justify-between mb-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-sm">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 01-.923 1.785A5.969 5.969 0 006 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold">Pusat Bantuan</h3>
                </div>
                <button @click="open = false" class="p-1.5 -mr-1.5 -mt-1 text-white/60 hover:text-white hover:bg-white/10 rounded-full transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <p class="relative text-sm text-white/80 leading-relaxed mt-4">Pilih layanan di bawah ini untuk terhubung langsung dengan tim kami.</p>
        </div>

        <!-- Actions -->
        <div class="p-2 bg-surface">
            <div class="bg-white rounded-2xl overflow-hidden border border-border-soft shadow-sm">
                <!-- Action 1 -->
                @if($waNumber !== '')
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waNumber) }}" target="_blank" rel="noopener noreferrer" class="group flex items-center gap-4 p-4 hover:bg-surface focus-visible:bg-surface focus-visible:outline-none transition-colors duration-300 border-b border-border-soft">
                        <div class="w-10 h-10 rounded-full bg-success-soft flex items-center justify-center shrink-0 group-hover:bg-success transition-colors duration-300">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5 text-success group-hover:text-white transition-colors duration-300"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.265-3.965-6.861-6.86l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-bold text-navy group-hover:text-success transition-colors duration-300">WhatsApp Resmi</div>
                            <div class="text-xs text-text-muted mt-0.5">{{ $waNumber }}</div>
                        </div>
                        <svg class="w-4 h-4 text-text-muted group-hover:text-success group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </a>
                @else
                    <a href="tel:{{ $phoneNumber }}" class="group flex items-center gap-4 p-4 hover:bg-surface focus-visible:bg-surface focus-visible:outline-none transition-colors duration-300 border-b border-border-soft">
                        <div class="w-10 h-10 rounded-full bg-success-soft flex items-center justify-center shrink-0 group-hover:bg-success transition-colors duration-300">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5 text-success group-hover:text-white transition-colors duration-300"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.265-3.965-6.861-6.86l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-bold text-navy group-hover:text-success transition-colors duration-300">Telepon Kantor</div>
                            <div class="text-xs text-text-muted mt-0.5">{{ $phoneLabel }}</div>
                        </div>
                        <svg class="w-4 h-4 text-text-muted group-hover:text-success group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </a>
                @endif

                <!-- Action 2 -->
                <a href="{{ route('contact.index') }}" class="group flex items-center gap-4 p-4 hover:bg-surface focus-visible:bg-surface focus-visible:outline-none transition-colors duration-300">
                    <div class="w-10 h-10 rounded-full bg-navy/5 flex items-center justify-center shrink-0 group-hover:bg-navy transition-colors duration-300">
                        <svg class="w-5 h-5 text-navy group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-bold text-navy transition-colors duration-300">Formulir Pengaduan</div>
                        <div class="text-xs text-text-muted mt-0.5">Sampaikan keluhan resmi</div>
                    </div>
                    <svg class="w-4 h-4 text-text-muted group-hover:text-navy group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-surface px-6 py-3.5 flex items-center gap-2 border-t border-border-soft">
            <span class="relative flex h-2 w-2 shrink-0">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
            </span>
            <span class="text-xs font-semibold text-navy/70">Jam Pelayanan: {{ $operatingHours }}</span>
        </div>
    </div>

    <!-- Auto notification bubble -->
    <div x-show="showHint" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-3 scale-[0.98]"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-3 scale-[0.98]"
         class="relative flex items-center gap-4 bg-white rounded-full shadow-[0_10px_35px_-5px_rgba(12,45,107,0.15),0_8px_16px_-6px_rgba(12,45,107,0.1)] border border-border-soft/70 py-3.5 pl-4 pr-4 cursor-pointer hover:shadow-[0_15px_45px_-5px_rgba(12,45,107,0.25)] transition duration-300 group"

         @click="open = true; showHint = false; hasUnread = false; sessionStorage.setItem('cakrabhuwana_chat_opened', '1')">

        <div class="flex items-center justify-center bg-[#FEF6E0] w-12 h-12 rounded-full shrink-0 group-hover:scale-105 transition-transform duration-300">
            <span class="text-2xl inline-block animate-waving-hand select-none">👋</span>
        </div>
        <div class="flex flex-col pr-1 justify-center">
            <span class="text-base font-bold text-navy-dark leading-tight">Halo! Butuh bantuan?</span>
            <span class="text-xs text-text-muted/70 mt-1">Tim kami siap membantu.</span>
        </div>
        <button @click.stop="showHint = false" aria-label="Tutup notifikasi" class="p-1 text-text-muted/50 hover:text-text-muted rounded-full transition-colors ml-2 self-start mt-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Toggle button -->
    <div class="relative hover:-translate-y-0.5 transition duration-300">
        <!-- Heartbeat background glow -->
        <div x-show="hasUnread && !open" x-cloak class="absolute inset-0 rounded-full bg-navy/20 animate-heartbeat-glow -z-10" ></div>

        <button @click="open = !open; showHint = false; hasUnread = false; sessionStorage.setItem('cakrabhuwana_chat_opened', '1')"
                :aria-label="open ? 'Tutup kontak' : 'Hubungi kami'"
                class="relative w-14 h-14 rounded-full bg-navy hover:bg-navy-dark text-white shadow-[0_8px_30px_rgba(12,45,107,0.3)] flex items-center justify-center group overflow-hidden ring-[6px] ring-navy/20 transition duration-300"
                :class="hasUnread && !open ? 'animate-heartbeat-btn' : ''">
            <!-- Shine effect on hover -->
            <div class="absolute inset-0 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite] bg-gradient-to-r from-transparent via-white/20 to-transparent skew-x-12"></div>

            <svg x-show="!open" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 transition-transform duration-300 group-hover:scale-110"><path d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 01-.923 1.785A5.969 5.969 0 006 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337z"/></svg>
            <svg x-show="open" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="w-6 h-6 transition-transform duration-300 group-hover:rotate-90" ><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
</div>
