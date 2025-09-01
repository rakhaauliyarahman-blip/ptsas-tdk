@extends('layouts.app')

@section('content')

    {{-- HEADER + BREADCRUMB --}}
    <section class="page-header relative"
        style="background: url('{{ asset('image/sas.jpg') }}') center center/cover no-repeat; min-height: 300px;">
        <div class="absolute inset-0 bg-black/40" style="z-index: 1;"></div>
        <div class="container relative text-center text-white py-5" style="z-index: 2;">
            <h1 class="display-4 fw-bold">Layanan</h1>
            <nav aria-label="breadcrumb">
                <p class="mt-2">
                    <a href="{{ url('/') }}" class="text-white hover:underline">Home</a> /
                    <a href="/blog" class="text-white/70 hover:underline">Blog</a> /
                    <a href="{{ url('/services') }}" class="text-white hover:underline">Services</a>
                </p>
            </nav>
        </div>
    </section>
    <section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 lg:px-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            
            {{-- Bagian Teks --}}
            <div class="space-y-6">
                <h2 class="text-3xl font-bold text-blue-700 leading-snug">
                    PT SRIWIJAYA ABADI SOLUSINDO
                </h2>
                <p class="text-gray-600 leading-relaxed text-justify">
                    Sebagai salah satu perusahaan yang memberikan solusi lengkap dalam menjaga kelancaran 
                    operasional perusahaan, <span class="font-semibold text-blue-600">PT SRIWIJAYA ABADI SOLUSINDO</span> 
                    memiliki satu bidang usaha yang bergerak di bidang desain, instalasi ataupun pemeliharaan komponen 
                    <span class="font-medium">HVAC (Heating, Ventilating, Air Conditioning)</span>, 
                    Mekanikal, Elektrikal, dan Chiller Plant.
                </p>
            </div>

            {{-- Bagian Gambar --}}
            <div class="relative">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/layanan-1.jpg') }}" 
                     alt="Tim HVAC PT SRIWIJAYA ABADI SOLUSINDO" 
                     class="rounded-xl shadow-lg transform hover:scale-105 transition duration-500 ease-in-out">
                <div class="absolute -bottom-5 -left-5 bg-white rounded-lg shadow-lg p-4 hidden md:block">
                    <p class="text-sm text-gray-800">Tim profesional kami di lapangan</p>
                </div>
            </div>

        </div>
    </div>
</section>


    <section class="bg-blue-600 text-white py-16">
        <div class="container mx-auto px-4">
            <!-- Judul dengan jarak ke atas -->
            <div class="mb-12 text-center">
                <p class="uppercase text-sm font-semibold tracking-wide mb-2">Jasa Layanan Kami</p>
                <h2 class="text-2xl md:text-3xl font-bold mb-4">
                    HVAC (Heating, Ventilating, Air Conditioning)
                </h2>
                <p class="max-w-3xl mx-auto text-gray-200">
                    Sebagai salah satu perusahaan yang memberikan solusi lengkap dalam menjaga kelancaran operasional
                    perusahaan,
                    PT SRIWIJAYA ABADI SOLUSINDO memiliki satu bidang usaha yang bergerak di bidang desain, instalasi
                    ataupun pemeliharaan
                    komponen HVAC (Heating, Ventilating, Air Conditioning), Mekanikal, Elektrikal dan Chiller Plant.
                </p>
            </div>

            <!-- Grid 3 kolom -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                    <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Pengadaan-Chiller.jpg') }}"
                        alt="Layanan 1" class="w-full h-100 mx-auto object-cover rounded-lg mb-4">
                    <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Pengadaan Chiller</h2>
                    <p class="text-gray-600 text-sm">AHU/FCU dan equipment pendingin terkait lainnya</p>
                </div>


                <!-- Card 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                    <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/AC-Central.jpg') }}"
                        alt="Layanan 2" class="w-full h-100 mx-auto object-cover rounded-lg mb-4">
                    <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">AC Central</h2>
                    <p class="text-gray-600 text-sm">Desain, instalasi dan pemeliharaan AC Central.</p>
                </div>

                <!-- foto 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                    <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Chiller-Plant.jpg') }}"
                        alt="Layanan 3" class="w-full h-100 mx-auto object-cover rounded-lg mb-4">
                    <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Chiller Plant</h2>
                    <p class="text-gray-600 text-sm">Desain, instalasi dan pemeliharaan Chiller Plant</p>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                    <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/chiller.jpg') }}"
                        alt="Layanan 4" class="w-full h-56 mx-auto object-cover rounded mb-4">
                    <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Corrective Maintenance</h2>
                    <p class="text-gray-600 text-sm">Corrective Maintenance (Termasuk pengadaan suku cadang)</p>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                    <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Preventive-Maintenance.jpg') }}"
                        alt="Layanan 5" class="w-full h-56 mx-auto object-cover rounded mb-4">
                    <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Preventive Maintenance.</h2>
                    <p class="text-gray-600 text-sm">Preventive Maintenance.</p>
                </div>


                <div class="bg-white rounded-lg shadow-md overflow-hidden text-center p-4">
                    <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Automasi-dan-Racking-System.jpg') }}"
                        alt="Layanan 6" class="w-full h-56 mx-auto object-cover rounded mb-4">
                    <h2 class="text-2xl text-gray-800 md:text-3xl font-bold mb-4">Automasi & Racking System</h2>
                    <p class="text-gray-600 text-sm">Automasi & Racking System</p>
                </div>

            </div>
        </div>
    </section>
    <!-- Business Planning Section - Tujuan Kami -->

    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-blue-600 font-semibold text-sm uppercase tracking-wider">Business Planning</span>
            <h2 class="text-4xl md:text-5xl font-bold mt-2 mb-4 text-gray-900">Tujuan Kami</h2>
            <p class="text-gray-600 max-w-3xl mx-auto text-lg leading-relaxed">
                Dengan lebih dari 15 tahun pengalaman dalam industri ini, SAS telah membangun reputasi untuk menyediakan
                produk berkualitas tinggi dan layanan pelanggan yang luar biasa.
            </p>
        </div>

        <!-- Grid 2 Kolom -->
        <div class="grid lg:grid-cols-2 gap-12 items-center">


            <!-- Left Content: Vision & Mission -->
            <div data-aos="fade-right">
                <div x-data="{ activeTab: 'vision' }" class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <!-- Tab Buttons -->
                    <div class="flex border-b">
                        <button @click="activeTab = 'vision'" :class="activeTab === 'vision' 
                                    ? 'bg-blue-600 text-white' 
                                    : 'bg-white text-gray-700 hover:bg-gray-50'"
                            class="flex-1 px-6 py-4 font-semibold text-lg transition-all duration-300 focus:outline-none">
                            Vision
                        </button>
                        <button @click="activeTab = 'mission'" :class="activeTab === 'mission' 
                                    ? 'bg-blue-600 text-white' 
                                    : 'bg-white text-gray-700 hover:bg-gray-50'"
                            class="flex-1 px-6 py-4 font-semibold text-lg transition-all duration-300 focus:outline-none">
                            Mission
                        </button>
                    </div>

                    <!-- Tab Content -->
                    <div class="p-8">
                        <!-- Vision Content -->
                        <div x-show="activeTab === 'vision'" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 transform translate-x-4"
                            x-transition:enter-end="opacity-100 transform translate-x-0">
                            <div class="space-y-6">
                                <div class="flex items-start space-x-4">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-2">Visi Kami</h3>
                                        <p class="text-gray-600 leading-relaxed">
                                            Menjadi Perusahaan yang unggul dan berkelanjutan, dengan mengedepankan standar
                                            mutu dan kualitas pelayanan terbaik, dengan tetap mengikuti perkembangan
                                            teknologi terkini setiap saat.
                                        </p>
                                    </div>
                                </div>
                                <div class="ml-16 space-y-3">
                                    <div class="flex items-center space-x-3">

                                        <span class="text-gray-700"></span>
                                    </div>
                                    <div class="flex items-center space-x-3">

                                        <span class="text-gray-700"></span>
                                    </div>
                                    <div class="flex items-center space-x-3">


                                        <span class="text-gray-700"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mission Content -->
                        <div x-show="activeTab === 'mission'" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 transform translate-x-4"
                            x-transition:enter-end="opacity-100 transform translate-x-0">
                            <div class="space-y-6">
                                <div class="flex items-start space-x-4">
                                    <div
                                        class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-2">Misi Kami</h3>
                                        <p class="text-gray-600 leading-relaxed">

                                        </p>
                                    </div>
                                </div>
                                <div class="ml-16 space-y-4">
                                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-600">
                                        <h4 class="font-semibold text-gray-900 mb-1">1. Menjalankan perusahaan dengan
                                            standar etika, kerjasama, kejujuran dan integritas yang tinggi.</h4>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-600">
                                        <h4 class="font-semibold text-gray-900 mb-1">2. Memenuhi kebutuhan pelanggan dengan
                                            menyediakan produk yang berkualitas dan servis yang baik.</h4>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-600">
                                        <h4 class="font-semibold text-gray-900 mb-1">3. Memberikan solusi terbaik dan
                                            komunikatif dalam memenuhi kebutuhan permintaan sesuai request Client</h4>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-600">
                                        <h4 class="font-semibold text-gray-900 mb-1">4. Proaktif dan afirmatif dalam merespon ide, saran maupun kritik yang membangun, agar terjalin hubungan kerjasama yang baik dan berkelanjutan dalam jangka panjang.</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="animate-slideInRight flex flex-col items-center">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/layanan-2.jpg') }}"
                    class="rounded-lg shadow-lg mb-6" alt="Insurance">
            </div>
        </div>
    </div>


    </div>
    </div>
    </section>

@endsection
