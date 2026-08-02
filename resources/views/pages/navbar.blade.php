<nav class="relative flex justify-between items-center px-10 py-4 w-full bg-gradient-to-b from-[#CFE2FF] to-white shadow-md z-50">
    <!-- Logo -->
    <a href="#" class="text-2xl font-bold text-gray-900 flex items-center">
        <img src="/images/logo.png" alt="PT. Mardika Sarana Engineering" class="h-12">
    </a>

    <!-- Navbar Links -->
    <div class="flex space-x-8 text-[#002349] font-medium relative">
        <a href="{{ route('home') }}" class="hover:text-[#957C3D]">Home</a>

        <!-- Dropdown Our Service -->
        <div class="relative group">
            <button class="flex items-center hover:text-[#957C3D]">
                Our Service
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <ul class="absolute left-0 w-56 bg-white shadow-md rounded-md opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <li><a href="{{ route('instalasi') }}" class="block px-4 py-2 hover:text-[#957C3D]">Instalasi dan Konstruksi</a></li>
                <li><a href="{{ route('perawatan-perbaikan') }}" class="block px-4 py-2 hover:text-[#957C3D]">Perawatan dan Perbaikan</a></li>
                <li><a href="{{ route('pengujian') }}" class="block px-4 py-2 hover:text-[#957C3D]">Inspeksi, Pengujian dan Komisioning</a></li>
            </ul>
        </div>

        <a href="#" class="hover:text-[#957C3D]">Portofolio</a>

        <!-- Dropdown Halaman -->
        <div class="relative group">
            <button class="flex items-center hover:text-[#957C3D]">
                Halaman
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <ul class="absolute left-0 w-56 bg-white shadow-md rounded-md opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Tentang MSE</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Tim Kami</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Legalitas</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Klien MSE</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">FAQ</a></li>
            </ul>
        </div>

        <a href="#" class="hover:text-[#957C3D]">Blog</a>

        <!-- Dropdown Project -->
        <div class="relative group">
            <button class="flex items-center hover:text-[#957C3D]">
                Projects
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <ul class="absolute left-0 w-56 bg-white shadow-md rounded-md opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Maintenance</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Electrical</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Civil</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Sewa Alat</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Construction</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Pengadaan</a></li>
                <li><a href="#" class="block px-4 py-2 hover:text-[#957C3D]">Testing & Commissioning</a></li>
            </ul>
        </div>

        <a href="#" class="hover:text-[#957C3D]">Contact Us</a>
    </div>

    <!-- Search Bar -->
    <div class="flex items-center border border-gray-400 rounded-md px-3 py-1">
        <input type="text" placeholder="Search..." class="outline-[#957C3D] px-2">
        <i class="bi bi-search text-gray-600"></i>
    </div>
</nav>
