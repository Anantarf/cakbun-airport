<x-layouts.public
    title="Bandara Cakrabhuwana Cirebon (CBN) - Informasi & Layanan Resmi"
    description="Situs resmi Bandar Udara Cakrabhuwana Cirebon (CBN), Kantor UPBU Kelas III Cakrabhuwana. Informasi layanan kebandarudaraan, fasilitas, operasional penerbangan, dan PPID."
    :canonical="route('home')"
    :image="asset('images/hero/hero1.jpg')"
    :preloadImage="asset('images/hero/hero1.webp')"
    :withHeaderPadding="false"
>
    {{-- Babak 1: Gerbang Udara Cirebon --}}
    <x-home.hero :hero-images="$heroImages" />

    {{-- Babak 2: Kenal Lebih Dekat --}}
    <x-home.sambutan :sambutan="$sambutan" />

    <x-home.airport-stats :airport-stat="$airportStat" />

    {{-- Babak 3: Fasilitas, Operasional & Mitra --}}
    <x-home.facilities :facilities="$facilities" />

    <x-home.flight-summary :flight-schedules="$flightSchedules" :mitra="$mitra" />

    <x-home.partners :mitra="$mitra" />

    {{-- Babak 4: Kabar Terbaru & Bantuan --}}
    <x-home.latest-news :latest-posts="$latestPosts" />

    <x-home.faq />

    <x-home.scroll-animation />

</x-layouts.public>
