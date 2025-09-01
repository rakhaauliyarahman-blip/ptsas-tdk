@extends('layouts.app')

@section('content')

{{-- HEADER + BREADCRUMB --}}
<section class="page-header relative" 
         style="background: url('{{ asset('image/sas.jpg') }}') center center/cover no-repeat; min-height: 300px;">
    <div class="absolute inset-0 bg-black/40" style="z-index: 1;"></div>
    <div class="container relative text-center text-white py-5" style="z-index: 2;">
        <h1 class="display-4 fw-bold">Tentang Kami</h1>
        <nav aria-label="breadcrumb">
            <p class="mt-2">
            <a href="{{ url('/') }}" class="text-white hover:underline">Home</a> /
            <a href="/blog" class="text-white/70 hover:underline">Blog</a> /
            <a href="{{ url('/services') }}" class="text-white hover:underline">Services</a>
        </p>
        </nav>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-16 grid md:grid-cols-2 gap-10">
    {{-- Bagian Kiri --}}
    <div class="animate-slideInLeft">
        <h1 class="text-blue-600 font-extrabold uppercase text-4x1">Our Story</h1>
        <h1 class=" mt-4 text-gray-600">
            PT. SRIWIJAYA ABADI SOLUSINDO adalah perusahaan yang bergerak di bidang percetakan label, barcoding, perdagangan barang dan jasa lainnya.
        </h1>
        <h3 class="mt-4 text-gray-600">
            Dengan pengalaman belasan tahun dalam bidang labelling, barcoding system serta packaging lainnya.
        </h3>
        <p class= "mt-4 text-gray-600">
            Kami siap menjadi partner terbaik anda, dalam pengadaan barang-barang dibidang labeling dan packaging anda butuhkan.
        </p>
        <div class="animate-slideInRight flex flex-col items-center">
        <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/foto-direktur-sas.png') }}" class="rounded-lg shadow-lg mb-6" alt="Insurance">
            </div>
    </div>

    {{-- Bagian Kanan --}}
    <div class="animate-slideInRight flex flex-col items-center">
        <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/our-story.jpg') }}" class="rounded-lg shadow-lg mb-6" alt="Insurance">
            </div>
        </div>
    </div>
</section>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Company Stats</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    .stats-section {
      background: url('https://images.unsplash.com/photo-1551836022-d5d88e9218df?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80')
                  center center/cover no-repeat;
      color: white;
      padding: 80px 0;
      position: relative;
    }

    .stats-container {
      display: flex;
      justify-content: center;
      gap: 80px;
      flex-wrap: wrap;
      position: relative;
      z-index: 2;
    }

    .stat-box {
      text-align: center;
      padding: 20px;
      border-radius: 10px;
      transition: all 0.3s ease-in-out;
      position: relative;
      overflow: hidden;
      cursor: pointer;
    }

    .stat-box::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(197, 197, 197, 0.5);
      opacity: 0;
      transition: opacity 0.3s ease;
      z-index: 1;
    }

    .stat-box:hover::before {
      opacity: 1;
    }

    .stat-box i {
      font-size: 50px;
      color: blue;
      margin-bottom: 15px;
      position: relative;
      z-index: 2;
    }

    .stat-box h2 {
      font-size: 40px;
      margin: 0;
      font-weight: bold;
      position: relative;
      z-index: 2;
    }


    .stat-box p {
      margin: 5px 0 0;
      color: blue;
      font-size: 18px;
      position: relative;
      z-index: 2;
    }
  </style>
</head>
  <section class="stats-section">
    <div class="stats-container">
      <div class="stat-box">
        <i class="fas fa-users"></i>
        <h2 class="counter" data-target="542">0</h2>
        <p>Satisfied Clients</p>
      </div>
      <div class="stat-box">
        <i class="fas fa-building"></i>
        <h2 class="counter" data-target="20">0</h2>
        <p>Global Office</p>
      </div>
      <div class="stat-box">
        <i class="fas fa-user-cog"></i>
        <h2 class="counter" data-target="120">0</h2>
        <p>Loyal Employee</p>
      </div>
      <div class="stat-box">
        <i class="fas fa-chart-bar"></i>
        <h2 class="counter" data-target="10">0</h2>
        <p>Experience</p>
      </div>
    </div>
  </section>

  <script>
    // Animasi angka naik
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
      counter.innerText = '0';
      const updateCounter = () => {
        const target = +counter.getAttribute('data-target');
        const current = +counter.innerText;
        const increment = target / 200; // kecepatan naik
        if(current < target) {
          counter.innerText = `${Math.ceil(current + increment)}`;
          setTimeout(updateCounter, 20);
        } else {
          counter.innerText = target + "+"; // tambahkan "+"
        }
      };
      updateCounter();
    });
  </script>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visi dan Misi</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      line-height: 1.7;
      margin: 0;
      padding: 0;
      color: #004466;
    }

    .visi-misi {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 40px;
      padding: 60px 10%;
      flex-wrap: wrap;
    }

    .visi-misi img {
      width: 400px;
      height: 400px;
      object-fit: cover;
      border-radius: 50%;
    }

    .visi-misi-text {
      max-width: 550px;
    }

    .visi-misi-text h3 {
      color: #003399;
      font-size: 18px;
      margin-bottom: 10px;
    }

    .visi-misi-text h2 {
      font-size: 26px;
      margin: 15px 0 10px;
      color: #006666;
    }

    .visi-misi-text p {
      margin: 0 0 20px;
    }

    .visi-misi-text ul {
      padding-left: 20px;
    }

    .visi-misi-text ul li {
      margin-bottom: 12px;
    }
  </style>
</head>
<body>

  <section class="py-10 bg-white">
    <div class="container mx-auto px-6">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-10">
            
            <!-- FOTO -->
            <div class="flex-shrink-0">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/05/visi-misi.jpg') }}" 
                     alt="Foto Mesin" 
                     class="w-72 h-72 object-cover rounded-full shadow-lg">
            </div>

            <!-- TEKS VISI & MISI -->
            <div class="text-left md:w-2/3">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Visi dan Misi Perusahaan</h2>
                
                <h3 class="text-xl font-semibold text-blue-600 mb-2">Visi</h3>
                <p class="text-gray-700 mb-6 leading-relaxed">
                    Menjadi Perusahaan yang unggul dan berkelanjutan, dengan mengedepankan standar mutu dan 
                    kualitas pelayanan terbaik, dengan tetap mengikuti perkembangan teknologi terkini setiap saat.
                </p>

                <h3 class="text-xl font-semibold text-blue-600 mb-2">Misi</h3>
                <ul class="list-disc list-inside text-gray-700 space-y-2 leading-relaxed">
                    <li>Menjalankan perusahaan dengan standar etika, kerjasama, kejujuran dan integritas yang tinggi.</li>
                    <li>Memenuhi kebutuhan pelanggan dengan menyediakan produk yang berkualitas dan servis yang baik.</li>
                    <li>Memberikan solusi terbaik dan komunikatif dalam memenuhi kebutuhan permintaan sesuai request Client.</li>
                    <li>Proaktif dan afirmatif dalam merespon ide, saran maupun kritik yang membangun.</li>
                    <li>Terjalin hubungan kerjasama yang baik dan berkelanjutan dalam jangka panjang.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

</body>
</html>

@endsection