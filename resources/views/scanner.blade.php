@extends('layouts.app')

@section('content')

{{-- HEADER + BREADCRUMB --}}
<section class="page-header relative" 
         style="background: url('{{ asset('image/sas.jpg') }}') center center/cover no-repeat; min-height: 300px;">
    <div class="absolute inset-0 bg-black/40" style="z-index: 1;"></div>
    <div class="container relative text-center text-white py-5" style="z-index: 2;">
        <h1 class="display-4 fw-bold">Scanner Barcode</h1>
        <nav aria-label="breadcrumb">
            <p class="mt-2">
            <a href="{{ url('/') }}" class="text-white hover:underline">Home</a> /
            <a href="/Pages" class="text-white/70 hover:underline">Pages</a> /
            <a href="{{ url('/testimonial') }}" class="text-white hover:underline">Testimonial</a>
        </p>
        </nav>
    </div>
</section>
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-6">
        <!-- Judul -->
        <h1 class="text-3xl font-bold text-gray-800 mb-10 text-center">
            SCANNER BARCODE
        </h1>

        <!-- Konten -->
        <div class="flex flex-col md:flex-row items-start gap-10 bg-white rounded-2xl shadow-md p-8">
            
            <!-- FOTO -->
            <div class="md:w-1/3 flex justify-center">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/barcoding.jpg') }}" 
                     alt="Karbon Ribbon" 
                     class="w-full h-100 object-cover rounded-xl shadow-lg">
            </div>

            <!-- TEKS -->
            <div class="md:w-2/3 text-gray-700 leading-relaxed">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Scanner Barcode</h3>
                <p class="mb-4">
                    <strong>Gun Cabble Scanner:</strong> Scanner berbentuk tembakan dan menggunakan kabelyag terhubung ke pc sebagai proses transfer data. Jenis ini banyak digunakan dengan pertimbangan harga yang paling ekonomis diantara yang lainnnya.  
                </p>
                <p class="mb-4">
                    <strong>Gun Wireless :</strong>  Menggunakan frekwensi radio atau teknologi Bluetooth untuk mentransfer data yang di scan ke Docking (dudukan scanner) yang terkoneksi ke PC. Memungkinkan pengguna untuk bergerak mendekati objek yang akan di scan, bukan objek yang dipindahkan ke arah pengguna untuk di scan. Hal ini pada akhirnya
                    akan meningkatkan produktivitas karena proses scanning dapat menjadi lebih cepat. Beberapa jenis Wireless Scanner sudah dilengkapi dengan memori internal
                    sehingga memungkinkan pengguna melakukan beberapa kali scan sekaligus di tempat yang jauh dari Docking (dudukan scanner).
                </p>
                <p class="mb-4">
                    <strong>Handsfree Scanner/Omny Scanner:</strong> Scannner ini di letakkan pada meja dan barang yang akan di scan di lewatkan di depannya.
                </p>
                <p class="mb-4">
                    <strong>Mobile Computer:</strong> Scanner ini dilengkapi dengan sistem operasi Windows Mobile, Windows CE atau Android, memungkinkan eksplorasi fungsi scanner yang lebih jauh lagi. Menggunakan koneksi Wi-Fi atau Selular dan dilengkapi dengan internal memori, pengguna dapat dengan sangat bebas dan cepat melakukan proses scanning.
                </p>

            </div>
        </div>

        <!-- Navigasi -->
        <div class="flex justify-between mt-10 text-sm font-semibold">
            <a href="{{ url('/karbon') }}" class="text-gray-600 hover:text-gray-800">← Sebelumnya</a>
            <a href="{{ url('/id') }}" class="text-teal-600 hover:text-teal-800">Selanjutnya →</a>
        </div>
    </div>
</section>
@endsection
