@extends('layouts.app')

@section('content')

{{-- HEADER + BREADCRUMB --}}
<section class="page-header relative" 
         style="background: url('{{ asset('image/sas.jpg') }}') center center/cover no-repeat; min-height: 300px;">
    <div class="absolute inset-0 bg-black/40" style="z-index: 1;"></div>
    <div class="container relative text-center text-white py-5" style="z-index: 2;">
        <h1 class="display-4 fw-bold">Karbo Ribbon</h1>
        <nav aria-label="breadcrumb">
            <p class="mt-2">
            <a href="{{ url('/') }}" class="text-white hover:underline">Home</a> /
            <a href="/Pages" class="text-white/70 hover:underline">Pages</a> /
            <a href="{{ url('/features') }}" class="text-white hover:underline">Features</a>
        </p>
        </nav>
    </div>
</section>
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-6">
        <!-- Judul -->
        <h1 class="text-3xl font-bold text-gray-800 mb-10 text-center">
            Karbon Ribbon Untuk Printing Barcode
        </h1>

        <!-- Konten -->
        <div class="flex flex-col md:flex-row items-start gap-10 bg-white rounded-2xl shadow-md p-8">
            
            <!-- FOTO -->
            <div class="md:w-1/3 flex justify-center">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/wax.jpg') }}" 
                     alt="Karbon Ribbon" 
                     class="w-full h-100 object-cover rounded-xl shadow-lg">
            </div>

            <!-- TEKS -->
            <div class="md:w-2/3 text-gray-700 leading-relaxed">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Ribbon</h3>
                <p class="mb-4">
                    <strong>Wax:</strong> Berbahan dasar lilin dan hanya memerlukan temperatur yang rendah untuk 
                    mentransfer ribbon pada label. Ribbon jenis ini adalah yang paling umum digunakan karena 
                    pertimbangan harga yang murah. Cocok untuk jenis material paper.
                </p>
                <p class="mb-4">
                    <strong>Wax Resin:</strong> Berbahan dasar campuran lilin dengan resin sehingga dibutuhkan 
                    temperatur yang lebih tinggi dari ribbon wax untuk mentransfer ribbon pada label. Hasil cetakan 
                    lebih tahan terhadap goresan dan bisa digunakan untuk aplikasi label luar ruangan. Cocok untuk 
                    jenis material film dan sebagian jenis paper.
                </p>
                <p class="mb-4">
                    <strong>Ribbon Resin:</strong> Berbahan dasar resin dan membutuhkan temperatur yang lebih tinggi 
                    dari ribbon Wax Resin untuk mentransfer ribbon pada label. Ribbon ini cocok digunakan untuk 
                    kebutuhan spesial yang spesifik misalnya tahan terhadap kimia tertentu, tahan terhadap goresan, 
                    tahan terhadap suhu tertentu, dsb.
                </p>
                <p class="mb-4">
                    Memiliki segudang kelebihan menjadikan ribbon type ini paling mahal diantara yang lainnya.
                </p>

            </div>
        </div>

        <!-- Navigasi -->
        <div class="flex justify-between mt-10 text-sm font-semibold">
            <a href="{{ url('/printer') }}" class="text-gray-600 hover:text-gray-800">← Sebelumnya</a>
            <a href="{{ url('/scanner') }}" class="text-teal-600 hover:text-teal-800">Selanjutnya →</a>
        </div>
    </div>
</section>
@endsection
