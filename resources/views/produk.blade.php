@extends('layouts.app')

@section('content')
<section class="page-header relative"
        style="background: url('{{ asset('image/sas.jpg') }}') center center/cover no-repeat; min-height: 300px;">
        <div class="absolute inset-0 bg-black/40" style="z-index: 1;"></div>
        <div class="container relative text-center text-white py-5" style="z-index: 2;">
            <h1 class="display-4 fw-bold">Produk kami</h1>
            <nav aria-label="breadcrumb">
                <p class="mt-2">
                    <a href="{{ url('/') }}" class="text-white hover:underline">Home</a>/
                    <a href="{{ url('/features') }}" class="text-white hover:underline">Features</a>
                </p>
            </nav>
        </div>
    </section>
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-10">
            Artikel & Produk
        </h2>

        <!-- GRID 2x2 -->
        <div class="grid md:grid-cols-2 gap-8">

            <!-- Card 1 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/id-card.jpg') }}" alt="ID Card" class="w-full h-100 object-cover">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">ID Card</h3>
                    <p class="text-gray-600 mb-4">
                        Ada banyak pilihan ID Card yang dapat Kami sediakan untuk memenuhi kebutuhan, 
                        ID Card Magnetik, ID Card Proximity, MIffare Card dan lain sebagainya...
                    </p>
                    <a href="{{ url('/id') }}" class="text-blue-600 font-semibold hover:underline">Read More</a>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Printer-Barcode.jpg') }}" alt="Printer Barcode" class="w-full h-100 object-cover">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Printer Barcode</h3>
                    <p class="text-gray-600 mb-4">
                        Ada banyakpilihan printer yang dapat Kami sediakan untuk memenuhi kebutuhan label barcode, 
                        mulai dari Zebra, TSC, Argox, dan lainsebagainya...
                    </p>
                    <a href="{{ url('/printer') }}" class="text-blue-600 font-semibold hover:underline">Read More</a>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/wax.jpg') }}" alt="Karbon Ribbon" class="w-full h-100 object-cover">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Karbon Ribbon Untuk Printing Barcode</h3>
                    <p class="text-gray-600 mb-4">
                        Wax: Berbahan dasar lilin dan hanya memerlukan temperatur rendah untuk mentransfer ribbon 
                        pada label. Ribbon jenis ini adalah yang paling umum digunakan...
                    </p>
                    <a href="{{ url('/karbon') }}" class="text-blue-600 font-semibold hover:underline">Read More</a>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/barcoding.jpg') }}" alt="Scanner Barcode" class="w-full h-100 object-cover">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Scanner Barcode</h3>
                    <p class="text-gray-600 mb-4">
                        Label barcode berkualitas tinggi untuk berbagai kebutuhan industri, 
                        tersedia dalam berbagai ukuran dan bahan yang sesuai dengan printer barcode Anda...
                    </p>
                    <a href="{{ url('/scanner') }}" class="text-blue-600 font-semibold hover:underline">Read More</a>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
