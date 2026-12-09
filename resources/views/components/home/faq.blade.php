@php
    $faqs = [
        ['q' => 'Apakah Bandara Cakrabhuwana melayani penerbangan komersial berjadwal?', 'a' => 'Saat ini Bandara Cakrabhuwana berfokus pada layanan penerbangan non-reguler (charter), kegiatan sekolah penerbang, serta dukungan operasional penerbangan khusus sesuai ketentuan yang berlaku.'],
        ['q' => 'Kapan jam pelayanan administrasi kantor Bandara Cakrabhuwana?', 'a' => 'Pelayanan administrasi Kantor UPBU Kelas III Cakrabhuwana beroperasi pada hari Senin hingga Jumat pukul 08.00–16.00 WIB. Untuk informasi lebih lanjut, Anda dapat menghubungi kontak resmi bandara.'],
        ['q' => 'Bagaimana cara mengajukan informasi publik (PPID) atau pengaduan layanan?', 'a' => 'Masyarakat dapat mengakses portal PPID melalui menu PPID di bagian atas halaman, atau menyampaikan pertanyaan dan pengaduan melalui halaman Kontak untuk mendapatkan nomor tiket pelacakan.'],
        ['q' => 'Bagaimana akses menuju kawasan Bandara Cakrabhuwana?', 'a' => 'Bandara Cakrabhuwana beralamat di Jl. Jenderal Sudirman No. 1, Kel. Kalijaga, Kec. Harjamukti, Kota Cirebon, dan dapat dijangkau melalui jaringan jalan utama Kota Cirebon, Tol Palikanci/Cipali via Gerbang Tol Ciperna, serta dari Stasiun Cirebon Kejaksan maupun Prujakan.'],
    ];
@endphp

<section class="py-16 lg:py-24 bg-surface border-t border-border-soft/70">
    <div class="max-w-4xl mx-auto px-4 scroll-animate opacity-0 translate-y-4 transition-[opacity,transform] duration-500 ease-out delay-75">
        <div class="text-center mb-12">
            <h2 class="font-sans text-3xl md:text-4xl font-extrabold tracking-tight text-navy-dark mb-4">Pertanyaan Seputar Bandara</h2>
            <div class="h-1.5 w-20 bg-gold-light mx-auto rounded-full mb-6"></div>
            <p class="text-text-muted text-base md:text-lg">Temukan jawaban untuk pertanyaan yang paling sering diajukan oleh pengunjung kami.</p>
        </div>

        <div class="space-y-4" x-data="{ active: null }">
            @foreach($faqs as $index => $faq)
                <x-home.faq-item :faq="$faq" :index="$index" />
            @endforeach
        </div>

        <div class="flex flex-col sm:flex-row justify-center gap-4 mt-12">
            <a href="{{ route('faq') }}" class="inline-flex justify-center items-center gap-3 px-8 py-3.5 bg-white text-navy border-2 border-navy rounded-full shadow-md hover:bg-navy hover:text-white hover:-translate-y-0.5 transition duration-300 group focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy">
                <span class="text-sm font-semibold">Lihat Semua FAQ</span>
                <x-icon-arrow class="w-4 h-4 text-navy group-hover:text-gold-light group-hover:translate-x-1 transition" />
            </a>
            <a href="{{ route('contact.index') }}" class="inline-flex justify-center items-center gap-3 px-8 py-3.5 bg-navy text-white rounded-full shadow-md shadow-navy/15 hover:bg-navy-dark hover:-translate-y-0.5 hover:shadow-lg transition duration-300 group focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold">
                <span class="text-sm font-semibold">Punya pertanyaan lain? Hubungi Kami</span>
            </a>
        </div>
    </div>
</section>