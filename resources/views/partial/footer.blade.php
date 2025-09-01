<footer class="bg-[#0b2247] text-gray-200 py-12">
    <div class="container mx-auto px-6 grid md:grid-cols-3 gap-10">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


        <!-- Kolom 1: SAS -->
        <div>
            <h3 class="text-lg font-semibold mb-4">SAS</h3>
            <p class="text-sm leading-relaxed mb-4">
                Ikuti Media Sosial Kami...
            </p>
            <div class="flex space-x-4">
                <a href="{{ url('https://www.facebook.com/')}} " class="w-9 h-9 flex items-center justify-center bg-blue-600 rounded-full hover:bg-blue-700">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="{{ url('https://id.linkedin.com/')}} " class="w-9 h-9 flex items-center justify-center bg-blue-400 rounded-full hover:bg-blue-500">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="{{ url('https://www.instagram.com/')}} " class="w-9 h-9 flex items-center justify-center bg-pink-500 rounded-full hover:bg-pink-600">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="{{ url('https://www.youtube.com/')}} " class="w-9 h-9 flex items-center justify-center bg-red-600 rounded-full hover:bg-red-700">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
        </div>

        <!-- Kolom 2: Useful Links -->
        <div>
            <h3 class="text-lg font-semibold mb-4">Useful Links</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ url('/about')}} " class="hover:text-blue-600">Tentang Kami</a><li>
                <li><a href="{{ url('/services')}} " class="hover:text-blue-600">Aspek Bisnis</a><li>
                <li><a href="{{ url('/layanan')}} " class="hover:text-blue-600">Layanan</a><li>
                <li><a href="{{ url('/produk')}} " class="hover:text-blue-600">Produk</a><li>
                <li><a href="{{ url('/contact')}} " class="hover:text-blue-600">Contact</a><li>
            </ul>
        </div>

        <!-- Kolom 3: Instagram -->
        <div>
            <h3 class="text-lg font-semibold mb-4">Instagram</h3>
            <div class="grid grid-cols-3 gap-2">
                <img src="{{ asset('image/ig1.jpg') }}" class="w-full h-20 object-cover rounded" alt="IG 1">
                <img src="{{ asset('image/ig2.jpg') }}" class="w-full h-20 object-cover rounded" alt="IG 2">
                <img src="{{ asset('image/ig3.jpg') }}" class="w-full h-20 object-cover rounded" alt="IG 3">
                <img src="{{ asset('image/ig4.jpg') }}" class="w-full h-20 object-cover rounded" alt="IG 4">
                <img src="{{ asset('image/ig5.jpg') }}" class="w-full h-20 object-cover rounded" alt="IG 5">
                <img src="{{ asset('image/ig6.jpg') }}" class="w-full h-20 object-cover rounded" alt="IG 6">
            </div>
        </div>

    </div>

    <!-- Bawah Footer -->
    <div class="border-t border-gray-600 mt-10 pt-6 container mx-auto px-6 grid md:grid-cols-3 gap-6 text-sm">
        
        <!-- Alamat -->
        <div class="flex items-start space-x-3">
            <div class="w-10 h-10 flex items-center justify-center bg-red-600 rounded-lg">
                <i class="fas fa-map-marker-alt text-white"></i>
            </div>
            <p>
                <strong>Alamat</strong><br>
                Jl. Wr. Limo No.15, RT.02/RW.01, Lambangjaya,  
                Kec. Tambun Sel., Kabupaten Bekasi, Jawa Barat 17510 <br>
                No telpon kantor 02182582204
            </p>
        </div>

        <!-- Email -->
        <div class="flex items-start space-x-3">
            <div class="w-10 h-10 flex items-center justify-center bg-blue-500 rounded-lg">
                <i class="fas fa-envelope text-white"></i>
            </div>
            <p>
                <strong>Email</strong><br>
                admin@sriwijaya-abadi.co.id
            </p>
        </div>

        <!-- Telephone -->
        <div class="flex items-start space-x-3">
            <div class="w-10 h-10 flex items-center justify-center bg-green-500 rounded-lg">
                <i class="fas fa-phone-alt text-white"></i>
            </div>
            <p>
                <strong>Telephone</strong><br>
                0812948481678 / 081584183827
            </p>
        </div>

    </div>
</footer>
