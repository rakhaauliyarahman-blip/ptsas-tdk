@extends('layouts.app')

@section('content')

    {{-- HEADER + BREADCRUMB --}}
    <section class="page-header relative"
        style="background: url('{{ asset('image/sas.jpg') }}') center center/cover no-repeat; min-height: 300px;">
        <div class="absolute inset-0 bg-black/40" style="z-index: 1;"></div>
        <div class="container relative text-center text-white py-5" style="z-index: 2;">
            <h1 class="display-4 fw-bold">ID Card</h1>
            <nav aria-label="breadcrumb">
                <p class="mt-2">
                    <a href="{{ url('/') }}" class="text-white hover:underline">Home</a>/
                    <a href="{{ url('/features') }}" class="text-white hover:underline">Features</a>
                </p>
            </nav>
        </div>
    </section>

   <section class="py-12 bg-gray-50">
    <div class="container mx-auto px-6">
        <!-- Judul -->
        <h1 class="text-3xl font-bold text-gray-800 mb-10 text-center">
            ID CARD
        </h1>

        <!-- Konten -->
        <div class="flex flex-col md:flex-row items-start gap-10 bg-white rounded-2xl shadow-md p-8">
            
            <!-- FOTO -->
            <div class="md:w-1/3 flex justify-center">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/id-card.jpg') }}" 
                     alt="ID Card" 
                     class="w-72 h-72 object-cover rounded-xl shadow-lg">
            </div>

            <!-- TEKS -->
            <div class="md:w-2/3 text-gray-700 leading-relaxed">
                <h3 class="text-xl font-extrabold text-gray-800 mb-4">ID Card</h3>
                <p class="mb-4">
                    <strong>ID Card Biasa:</strong> Berfungsi sebagai tanda pengenal. Maksudnya disini adalah di dalam ID card hanya tercantum nama, identitas, jabatan, nama perusahaan dan foto.
                </p>
                <p class="mb-4">
                    <strong>ID Card Magnetik:</strong> Terdapat panel hitam pada sisi belakang ID card magnetik tersebut. Umumnya tanda inimemiliki fungsi untuk menyimpan data dari pemilik jenis ID card tersebut. Misalnya seperti kartu transaksi.
                </p>
                <p class="mb-4">
                    <strong>ID Card Proximity:</strong> Memiliki chip atauprogram, yang digunakan sebagai alat untuk menghindari adanya pemalsuan atau bahkan penggunaan oleh selain pemilik kartu tersebut.
                </p>
                <p class="mb-4">
                    <strong>Miffare Card:</strong> Umumnya digunakan untuk tiket, kartu toll, public transportation, parking, sistem absensi, kartu kredit dan masih banyak yang lainya.
                </p>
            </div>
        </div>

        <!-- Navigasi -->
        <div class="flex justify-between mt-10 text-sm font-semibold">
            <a href="{{ url('/scanner') }}" class="text-gray-600 hover:text-gray-800">← Sebelumnya</a>
            <a href="{{ url('/printer') }}" class="text-teal-600 hover:text-teal-800">Selanjutnya →</a>
        </div>
    </div>
</section>
@endsection
