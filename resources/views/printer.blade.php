@extends('layouts.app')

@section('content')

    {{-- HEADER + BREADCRUMB --}}
    <section class="page-header relative"
        style="background: url('{{ asset('image/sas.jpg') }}') center center/cover no-repeat; min-height: 300px;">
        <div class="absolute inset-0 bg-black/40" style="z-index: 1;"></div>
        <div class="container relative text-center text-white py-5" style="z-index: 2;">
            <h1 class="display-6 fw-bold">Printer Barcode</h1>
            <nav aria-label="breadcrumb">
                <p class="mt-2">
                    <a href="{{ url('/') }}" class="text-white hover:underline">Home</a> /
                    <a href="/Pages" class="text-white/70 hover:underline">Pages</a> /
                    <a href="{{ url('/team') }}" class="text-white hover:underline">Team</a>
                </p>
            </nav>
        </div>
    </section>

    <section class="py-12 bg-gray-50">
    <div class="container mx-auto px-6">
        <!-- Judul -->
        <h1 class="text-3xl font-bold text-gray-800 mb-10 text-center">
            PRINTER BARCODE
        </h1>

        <!-- Konten -->
        <div class="flex flex-col md:flex-row items-start gap-10 bg-white rounded-2xl shadow-md p-8">
            
            <!-- FOTO -->
            <div class="md:w-1/3 flex justify-center">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/Printer-Barcode.jpg') }}" 
                     alt="Karbon Ribbon" 
                     class="w-full h-100 object-cover rounded-xl shadow-lg">
            </div>

            <!-- TEKS -->
            <div class="md:w-2/3 text-gray-700 leading-relaxed">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Printer Barcode</h3>
                <p class="mb-4">
                    <strong>Industrial Printer:</strong> Di design secara khusus untuk menghasilkan cetakan yang halus dan beresolusi tinggi dalam jumlah banyak per hari nya. Printer jenis ini cocok digunakan di gudang, manufakturing, dan bidang usaha lain yang membutuhkan label dalam jumlah banyak
                </p>
                <p class="mb-4">
                    <strong>Desktop Printer:</strong> Memiliki dimensi yang kecil sehingga tidak memakan banyak tempat untuk peletakannya. Penggunaan printer ini antara lain di RS bagian pendaftaran pasien, expedisi logistic dan bidang usaha lain yang penggunaan labelnya tidak terlalu banyak & terus menerus.
                </p>
                <p class="mb-4">
                    <strong>ID Card Printer:</strong> Bidang usaha retail, beauty care, health care, sekolah, perusahaan dan banyak lagi bidang usaha lain yang sudah menggunakan ID card untuk identifikasi karyawan maupun pelanggannya. 
                    Printer yang kami supply bisa mencetak ID card full colour maupun hitam saja dengan kecepatan dan hasil yang memuaskan.singgle side/dualside
                </p>
                <p class="mb-4">
                     <strong>Wristband Printer:</strong> Printer yng digunakan khusus untuk mencetak gelang pasien atau gelang pada arena bermain anak.
                </p>
            </div>
        </div>

        <!-- Navigasi -->
        <div class="flex justify-between mt-10 text-sm font-semibold">
            <a href="{{ url('/id') }}" class="text-gray-600 hover:text-gray-800">← Sebelumnya</a>
            <a href="{{ url('/karbon') }}" class="text-teal-600 hover:text-teal-800">Selanjutnya →</a>
        </div>
    </div>
</section>

@endsection
