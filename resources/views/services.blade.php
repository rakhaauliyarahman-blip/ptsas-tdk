@extends('layouts.app')

@section('content')

{{-- HEADER + BREADCRUMB --}}
<section class="page-header relative" 
         style="background: url('{{ asset('image/sas.jpg') }}') center center/cover no-repeat; min-height: 300px;">
    <div class="absolute inset-0 bg-black/40" style="z-index: 1;"></div>
    <div class="container relative text-center text-white py-5" style="z-index: 2;">
        <h1 class="display-4 fw-bold">Aspek Bisnis</h1>
        <nav aria-label="breadcrumb">
            <p class="mt-2">
            <a href="{{ url('/') }}" class="text-white hover:underline">Home</a> /
            <a href="/blog" class="text-white/70 hover:underline">Blog</a> /
            <a href="{{ url('/services') }}" class="text-white hover:underline">Services</a>
        </p>
        </nav>
    </div>
</section>

<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-extrabold text-center text-gray-800 mb-10">
            Bidang Usaha Kami
        </h2>

        <div class="grid md:grid-cols-2 gap-6">
            
            <!-- Item 1 -->
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-blue-600 mb-2">General Kontraktor</h3>
                <p class="text-gray-600">Hunian Pribadi, Perkantoran, Pabrik dll</p>
            </div>

            <!-- Item 2 -->
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-blue-600 mb-2">Mekanikal Elektrikal</h3>
                <p class="text-gray-600">Perbaikan mesin dan kelistrikan</p>
            </div>

            <!-- Item 3 -->
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-blue-600 mb-2">General Supplier</h3>
                <p class="text-gray-600">
                    ATK, Chemical, Alat bangunan, Alat elektronik, Mesin Industri dll
                </p>
            </div>

            <!-- Item 4 -->
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-blue-600 mb-2">
                    HVAC (Heating, Ventilating, Air Conditioning) Installation and Maintenance
                </h3>
                <p class="text-gray-600 leading-relaxed">
                    Sebagai salah satu perusahaan yang memberikan solusi lengkap dalam menjaga kelancaran operasional perusahaan, 
                    PT SRIWIJAYA ABADI SOLUSINDO memiliki satu bidang usaha yang bergerak di bidang desain, instalasi ataupun 
                    pemeliharaan komponen HVAC (Heating, Ventilating, Air Conditioning), Mekanikal, Elektrikal dan Chiller Plant.
                </p>
            </div>

            <!-- Item 5 -->
            <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-lg transition md:col-span-2">
                <h3 class="text-lg font-bold text-blue-700 mb-2">Program Aplikasi</h3>
                <p class="text-gray-600">
                    Management aplikasi, software engineering development & business analyst dll
                </p>
            </div>

        </div>
    </div>

<div class="max-w-6xl mx-auto mt-10 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0014-1536x864.jpg" alt="Service 1" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0015-864x1536.jpg" alt="Service 2" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0016-864x1536.jpg" alt="Service 3" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0017-768x1024.jpg" alt="Service 4" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0018-768x1024.jpg" alt="Service 5" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0019-768x432.jpg" alt="Service 6" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0020-768x432.jpg" alt="Service 7" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0021-768x432.jpg" alt="Service 8" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0022-768x432.jpg" alt="Service 9" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0023-768x432.jpg" alt="Service 10" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0024.jpg" alt="Service 11" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0025.jpg" alt="Service 12" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0027-768x1024.jpg" alt="Service 13" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0028-768x1024.jpg" alt="Service 14" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0029-768x1024.jpg" alt="Service 15" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0030-768x1024.jpg" alt="Service 16" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0031-768x1024.jpg" alt="Service 17" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0034.jpg" alt="Service 18" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0035-768x1024.jpg" alt="Service 19" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0036.jpg" alt="Service 20" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0037-768x1024.jpg" alt="Service 21" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0038-768x1024.jpg" alt="Service 22" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0039-768x1024.jpg" alt="Service 23" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0040-768x1024.jpg" alt="Service 24" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0041.jpg" alt="Service 25" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0042.jpg" alt="Service 26" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0043.jpg" alt="Service 27" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0013-576x1024.jpg" alt="Service 28" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0012-768x768.jpg" alt="Service 29" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0011-768x1024.jpg" alt="Service 30" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0010.jpg" alt="Service 31" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0009-576x1024.jpg" alt="Service 32" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0008-576x1024.jpg" alt="Service 33" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
    <div><img src="https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/IMG-20250517-WA0007.jpg" alt="Service 34" class="w-full h-64 object-cover rounded-lg shadow-md"></div>
</div>


@endsection
