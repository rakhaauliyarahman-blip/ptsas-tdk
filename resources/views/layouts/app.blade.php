<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT SAS</title>
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>
    <style>
        body{
            overflow-x:hidden;
        }
    </style>
</head>
<body class="antialiased text-gray-900" x-data>


    {{-- Navbar --}}
    <header x-data="{ navOpen: false, pagesOpen: false }"
        class="bg-white shadow relative overflow-x-visible w-screen z-[9999]" data-aos="slide-down"
        data-aos-duration="800"
        style="width:100w;position:relative;left:50%;right:50%;margin-left:-50vw;margin-right:-50vw;">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center h-16 relative">

            <!-- Logo + Hamburger -->
            <div class="justify-between items-center flex w-full md:w-auto">
                <img src="{{ asset('https://sriwijayaabadisolusindo.id/wp-content/uploads/2025/02/logo.png') }}" alt="Logo" class="h-8">
                <span class="text-2xl ml-4 font-bold text-blue-600 whitespace-nowrap">PT SRIWIJAYA ABADI SOLUSINDO</span>
                <!-- Hamburger for mobile -->
                <div class="md:hidden">
                    <button @click="navOpen = !navOpen" class="text-blue-600 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Navbar links (desktop) -->
            <nav class="hidden md:flex space-x-6 text-gray-700 text-lg items-center">
                <a href="{{ url('/')}} " class="hover:text-blue-600">Home</a>
                <a href="{{ url('/about')}} " class="hover:text-blue-600">Tentang Kami</a>
                <a href="{{ url('/services')}} " class="hover:text-blue-600">Aspek Bisnis</a>
                <a href="{{ url('/layanan')}} " class="hover:text-blue-600">Layanan</a>
                <a href="{{ url('/produk')}} " class="hover:text-blue-600">Produk</a>
                <a href="{{ url('/contact')}} " class="hover:text-blue-600">Contact</a>
            </nav>

            <!-- Get a Quote -->
            <!-- <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-full font-medium hover:bg-blue-700 hidden md:block">Get a Quote</a>-->
        </div>


        <!-- Mobile nav -->
        <nav x-show="navOpen" x-cloak class="md:hidden absolute top-full left-0 w-full bg-white shadow-lg z-[9999]">
            <div class="flex flex-col space-y-2 p-4 text-lg">
                <a href="{{ url('/')}} " class="hover:text-blue-600">Home</a>
                <a href="{{ url('/about')}} " class="hover:text-blue-600">Tentang Kami</a>
                <a href="{{ url('/services')}} " class="hover:text-blue-600">Aspek Bisnis</a>
                <a href="{{ url('/layanan')}} " class="hover:text-blue-600">Layanan</a>
                <a href="{{ url('/produk')}} " class="hover:text-blue-600">Produk</a>
                <a href="{{ url('/contact')}} " class="hover:text-blue-600">Contact</a>
            </div>
        </nav>
    </header>



    {{-- Content --}}
    <div data-aos="slide-up" data-aos-duration="1000">
        @yield('content')
    </div>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        AOS.init();
    </script>
    @include('partial.footer')
</body>
