@extends('layouts.app')

@section('content')
<section class="bg-blue-600 text-white min-h-screen flex items-center justify-center">
    <div class="text-center max-w-2xl">
        <p class="uppercase tracking-wide text-sm mb-2">Welcome to PT SAS</p>
        <h1 class="text-5xl md:text-4xl font-extrabold leading-tight mb-4">
            LAGI CARI PRODUK UNTUK LABELING DAN BARCODING?? <br> JELAS ADA DISINI
        </h1>
        <p class="text-gray-200 mb-6">
            kami menyediakan produk berkualitas tinggi dan layanan pelanggan yang luar biasa.
        </p>
</section>
    <section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-3">Produk Kami</h2>
        <p class="text-2x1 text-blue-400 text-center mb-15">Ini adalah beberapa Produk kami</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!--1-->
            <div class="bg-white rounded-xl shadow-md overflow-hidden group">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/labeling.jpg') }}" 
                         alt="Barcoding" 
                         class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    <!-- Overlay biru -->
                    <div class="absolute inset-0 bg-blue-500 opacity-0 group-hover:opacity-30 transition duration-500"></div>
                </div>
                <div class="p-4 text-center">
                    <h3 class="text-lg font-semibold">Labelling</h3>
                </div>
            </div>
                
            <div class="bg-white rounded-xl shadow-md overflow-hidden group">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/barcoding.jpg') }}" 
                         alt="Barcoding" 
                         class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    <!-- Overlay biru -->
                    <div class="absolute inset-0 bg-blue-500 opacity-0 group-hover:opacity-30 transition duration-500"></div>
                </div>
                <div class="p-4 text-center">
                    <h3 class="text-lg font-semibold">Barcoding</h3>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden group">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/pakagng-1.jpg') }}" 
                         alt="Packaging" 
                         class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    <!-- Overlay biru -->
                    <div class="absolute inset-0 bg-blue-500 opacity-0 group-hover:opacity-30 transition duration-500"></div>
                </div>
                <div class="p-4 text-center">
                    <h3 class="text-lg font-semibold">Packaging</h3>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Tambahkan di layout utama sebelum </body> -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800, // durasi animasi
        once: true, // animasi hanya sekali
    });
</script>
<section class="max-w-7xl mx-auto px-4 py-16 grid md:grid-cols-2 gap-10">
    {{-- Bagian Kiri --}}
    <div class="animate-slideInLeft">
        <h2 class="text-blue-700 font-bold uppercase text-sm">Tentang Kami</h2>
        <h1 class="text-4xl font-extrabold leading-tight mt-2">
            PT. SRIWIJAYA ABADI SOLUSINDO
        </h1>
        <p class="mt-4 text-gray-600">
            Dengan lebih dari 15 tahun pengalaman dalam industri ini, SAS telah membangun reputasi untuk menyediakan produk berkualitas tinggi dan layanan pelanggan yang luar biasa. PT. SRIWIJAYA ABADI SOLUSINDO adalah perusahaan yang bergerak di bidang percetakan label, barcoding, perdagangan barang dan sistem udara sentral, sistem mini-split tanpa saluran dan sistem hybrid.
        </p>
    </div>

    {{-- Bagian Kanan --}}
    <div class="animate-slideInRight flex flex-col items-center">
        <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/our-story.jpg') }}" class="rounded-lg shadow-lg mb-6" alt="Insurance">
        </div>
    </div>
</section>
<style>
@keyframes slideInLeft {
    from { transform: translateX(-50px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
@keyframes slideInRight {
    from { transform: translateX(50px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
.animate-slideInLeft {
    animation: slideInLeft 1s ease-out forwards;
}
.animate-slideInRight {
    animation: slideInRight 1s ease-out forwards;
}
</style>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll(".counter");
    const speed = 200; // kecepatan hitungan

    const runCounter = () => {
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute("data-target");
                const count = +counter.innerText;
                const increment = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    };

    // Jalankan animasi saat elemen terlihat di layar
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                runCounter();
                observer.disconnect();
            }
        });
    });
    observer.observe(document.querySelector(".counter"));
});
</script>
<!-- ===== Our Services Section ===== -->
<section class="bg-blue-600 text-white py-16">
    <div class="container mx-auto px-4">
        <!-- Judul dengan jarak ke atas -->
        <div class="mb-12 text-center">
            <p class="uppercase text-sm font-semibold tracking-wide mb-2">Jasa Layanan Kami</p>
            <h2 class="text-2xl md:text-3xl font-bold mb-4">
                HVAC (Heating, Ventilating, Air Conditioning)
            </h2>
            <p class="max-w-3xl mx-auto text-gray-200">
                Sebagai salah satu perusahaan yang memberikan solusi lengkap dalam menjaga kelancaran operasional perusahaan, 
                PT SRIWIJAYA ABADI SOLUSINDO memiliki satu bidang usaha yang bergerak di bidang desain, instalasi ataupun pemeliharaan 
                komponen HVAC (Heating, Ventilating, Air Conditioning), Mekanikal, Elektrikal dan Chiller Plant.
            </p>
        </div>

        <!-- Grid 3 kolom -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Card 1 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Pengadaan-Chiller.jpg') }}" 
                     alt="Layanan 1" 
                     class="w-full h-100 mx-auto object-cover rounded-lg mb-4">
                <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Pengadaan Chiller</h2>
                <p class="text-gray-600 text-sm">AHU/FCU dan equipment pendingin terkait lainnya</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/AC-Central.jpg') }}" 
                     alt="Layanan 2" 
                     class="w-full h-100 mx-auto object-cover rounded-lg mb-4">
                <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">AC Central</h2>
                <p class="text-gray-600 text-sm">Desain, instalasi dan pemeliharaan AC Central.</p>
            </div>

            <!-- foto 3 -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Chiller-Plant.jpg') }}" 
                     alt="Layanan 3" 
                     class="w-full h-100 mx-auto object-cover rounded-lg mb-4">
                <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Chiller Plant</h2>
                <p class="text-gray-600 text-sm">Desain, instalasi dan pemeliharaan Chiller Plant</p>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/chiller.jpg') }}" 
                     alt="Layanan 4" 
                     class="w-full h-56 mx-auto object-cover rounded mb-4">
                <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Corrective Maintenance</h2>
                <p class="text-gray-600 text-sm">Corrective Maintenance (Termasuk pengadaan suku cadang)</p>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Preventive-Maintenance.jpg') }}" 
                     alt="Layanan 5" 
                      class="w-full h-56 mx-auto object-cover rounded mb-4">
                <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Preventive Maintenance.</h2>
                <p class="text-gray-600 text-sm">Preventive Maintenance.</p>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Automasi-dan-Racking-System.jpg') }}" 
                     alt="Layanan 6" 
                      class="w-full h-56 mx-auto object-cover rounded mb-4">
                <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Automasi & Racking System</h2>
                <p class="text-gray-600 text-sm">Automasi & Racking System</p>
            </div>

        </div>
    </div>
</section>

<section class="py-16 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Business Planning</span>
            <h2 class="text-4xl md:text-5xl font-bold mt-2 mb-4 text-gray-900">Tujuan Kami</h2>
            <p class="text-gray-600 max-w-3xl mx-auto text-lg leading-relaxed">
                Dengan lebih dari 15 tahun pengalaman dalam industri ini, SAS telah membangun reputasi untuk menyediakan produk berkualitas tinggi dan layanan pelanggan yang luar biasa.
            </p>
        </div>

        <!-- Grid 2 Kolom -->
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            
            <!-- Left Content: Vision & Mission -->
            <div data-aos="fade-right">
                <div x-data="{ activeTab: 'vision' }" class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <!-- Tab Buttons -->
                    <div class="flex border-b">
                        <button 
                            @click="activeTab = 'vision'"
                            :class="activeTab === 'vision' 
                                ? 'bg-blue-600 text-white' 
                                : 'bg-white text-gray-700 hover:bg-gray-50'"
                            class="flex-1 px-6 py-4 font-semibold text-lg transition-all duration-300 focus:outline-none">
                            Visi
                        </button>
                        <button 
                            @click="activeTab = 'mission'"
                            :class="activeTab === 'mission' 
                                ? 'bg-blue-600 text-white' 
                                : 'bg-white text-gray-700 hover:bg-gray-50'"
                            class="flex-1 px-6 py-4 font-semibold text-lg transition-all duration-300 focus:outline-none">
                            Misi
                        </button>
                    </div>


                    <!-- Tab Content -->
                    <div class="p-8">
                        <!-- Vision Content -->
                        <div x-show="activeTab === 'vision'" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 transform translate-x-4"
                             x-transition:enter-end="opacity-100 transform translate-x-0">
                            <div class="space-y-6">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-2">Visi Kami</h3>
                                        <p class="text-gray-600 leading-relaxed">
                                            Menjadi Perusahaan yang unggul dan berkelanjutan, dengan mengedepankan standar mutu dan kualitas pelayanan terbaik, dengan tetap mengikuti perkembangan teknologi terkini setiap saat.
                                        </p>
                                    </div>
                                </div>
                                <div class="ml-16 space-y-3">
                                    <div class="flex items-center space-x-3">
                                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                                        <span class="text-gray-700">Inovasi berkelanjutan dalam setiap produk</span>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                                        <span class="text-gray-700">Kepuasan pelanggan sebagai prioritas utama</span>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                                        <span class="text-gray-700">Pemimpin pasar dalam industri teknologi</span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Mission Content -->
                        <div x-show="activeTab === 'mission'"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 transform translate-x-4"
                             x-transition:enter-end="opacity-100 transform translate-x-0">
                            <div class="space-y-6">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-2">Misi Kami</h3>
                                        <p class="text-gray-600 leading-relaxed">
                                            Memberikan solusi terbaik melalui produk dan layanan berkualitas tinggi yang inovatif, efisien, dan berkelanjutan untuk memenuhi kebutuhan pelanggan.
                                        </p>
                                    </div>
                                </div>
                                <div class="ml-16 space-y-4">
                                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-600">
                                        <h4 class="font-semibold text-gray-900 mb-1">1. Kualitas Terjamin</h4>
                                        <p class="text-sm text-gray-600">Menghasilkan produk dengan standar kualitas internasional</p>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-600">
                                        <h4 class="font-semibold text-gray-900 mb-1">2. Pelayanan Prima</h4>
                                        <p class="text-sm text-gray-600">Memberikan layanan terbaik dengan respon cepat dan solutif</p>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-600">
                                        <h4 class="font-semibold text-gray-900 mb-1">3. Teknologi Modern</h4>
                                        <p class="text-sm text-gray-600">Mengadopsi teknologi terkini untuk efisiensi maksimal</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content: Image -->
            <div class="relative" data-aos="fade-left">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/tujuan.jpg" 
                         alt="Industrial Machine" 
                         class="w-full h-[500px] object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection



