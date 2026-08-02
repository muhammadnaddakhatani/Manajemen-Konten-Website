@include('pages/header')
@include('pages/navbar')
<body class="bg-gray-100">

    

    <!-- Hero Section -->
    <section class="relative h-[600px] flex items-center bg-gradient-to-r from-blue-50 to-blue-100">
        <div class="container mx-auto flex flex-col md:flex-row items-center px-6 md:px-12">
    <!-- Konten Kiri -->
    <div class="md:w-1/2 text-left">
        <h1 class="text-5xl font-bold text-[#002349]">Industri</h1>
        <h1 class="text-5xl font-bold text-[#002349]">Konstruksi</h1>
        <p class="mt-4 text-lg font-medium">
            <span class="text-[#957C3D]">Kami Berkomitmen</span> <span class="text-[#957C3D]">untuk</span>
            <span class="text-[#957C3D]">Memastikan Semua Pekerjaan Dilakukan Sesuai Standar</span>
        </p>

        <p class="text-lg md:text-xl mt-2 font-semibold leading-relaxed">
            <span class="text-[#DA241A]">PT. Mardika Sarana Engineering</span> 
            <span class="text-[#002349]"> berdiri sejak tahun 1982, kami bergerak di bidang konstruksi dan pekerjaan kelistrikan di berbagai proyek di Indonesia.</span>
        </p>
    </div>

    <!-- Gambar Kanan -->
    <div class="md:w-1/2 flex justify-center">
        <img src="/images/rev.jpg" alt="Illustration" class="max-w-md md:max-w-lg">
    </div>
        </div>
    </section>

    <!-- Section: Quality Policy -->
    <section class="relative  h-[800px] py-16 bg-white">
        <div class="container mx-auto flex flex-col md:flex-row items-center px-6 md:px-12">

    <!-- Kolom Kiri: Gambar dengan Background Unik -->
    <div class="relative w-full md:w-1/2 flex justify-center z-10">
    
    <!-- Elemen Tambahan di Belakang Gambar -->
    <div class="absolute -left-10 -top-10 w-[440px] h-[320px] bg-yellow-300 opacity-40 rounded-lg rotate-6"></div>
    <img src="/images/K1.jpg" alt="Pekerja" class="relative w-[400px] rounded-lg shadow-lg z-10">
    </div>

    <!-- Kolom Kanan: Teks -->
    <div class="w-full md:w-1/2 md:pl-16 z-10">
    <h1 class="text-5xl font-bold text-[#002349]">Kebijakan Mutu<br>dan Sistem Mutu</h1>
        <p class="mt-4 text-gray-700">
            <span class="text-xl font-semibold text-[#DA241A]">PT. Mardika Sarana Engineering</span> 
            <span class="text-[#000000]"> menganggap serius sistem mutu, prosedur, ITP, dll. dan memastikan bahwa semua pekerjaan dilakukan sesuai standar. 
            Untuk tujuan ini, kami telah menetapkan sistem mutu kami sendiri untuk memenuhi kebutuhan khusus. Lebih jauh, pada tahun 1997, 
            kami telah memenuhi syarat untuk memperoleh ISO sebagai standar manajemennya. Oleh karena itu, hal ini memberikan dorongan pada 
            produktivitas.</span>
        </p>

    <!-- Quality Policy -->
    <div class="mt-8 flex items-start">
    <img src="/images/PL.png" class="w-16 h-16 mr-4"> 
    <div>
    <h3 class="text-3xl font-semibold text-[#002349]">Kebijakan Mutu</h3>
        <p class="text-gray-700">
            <span class="font-bold text-[#DA241A]">PT. Mardika Sarana Engineering</span> 
            <span class="text-[#000000]"> berkomitmen untuk memberikan kepuasan pelanggan dengan memberikan layanan 
            konstruksi tepat waktu dan berkualitas, sesuai standar dan memenuhi spesifikasi pelanggan.</span>
        </p>
    </div>
    </div>

    <!-- Quality System -->
    <div class="mt-6 flex items-start">
    <img src="/images/MT.png" class="w-16 h-16 mr-4"> 
    <div>
        <h3 class="text-3xl font-semibold text-[#002349]">Sistem Mutu</h3>
        <p class="text-gray-700">
            <span class="font-bold text-[#DA241A]">PT. Mardika Sarana Engineering</span> 
            <span class="text-[#000000]"> merupakan perusahaan yang telah terakreditasi ISO-9001:2008 dan telah 
            tersertifikasi oleh Sistem Manajemen Mutu GLOBAL/UKAS (nomor registrasi 7630430150). Perusahaan ini 
            memiliki prosedur manajemen mutu yang lengkap dalam seluruh kegiatannya. Perusahaan ini menggunakan 
            prosedur mutu untuk seluruh pekerjaan konstruksi di lapangan dalam semua disiplin ilmu sipil, kelistrikan, dan instrumen.</span>
            </p>
    </div> 
    </section>

    <!-- Section: General Contractor -->
    <section class="py-16 bg-gradient-to-r from-blue-50 to-blue-100 flex flex-col items-center justify-center text-center">
        <h2 class="text-4Xl font-bold text-[#002349]">KONSTRUKSI UMUM</h2>
        <p class="text-xl semi-bold text-[#DA241A]">PT. MARDIKA SARANA ENGINEERING</p>
    </section>
    <!-- Section: Informasi Perusahaan -->
    <section class="container mx-auto px-6 md:px-12 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Tentang Kami -->
    <div class="py-16 bg-gradient-to-r from-blue-50 to-blue-100 grid place-items-center text-center p-6 shadow-md rounded-lg">
        <img src="/images/aboutmse.jpg" alt="Tentang Kami" 
            class="w-full h-48 object-cover rounded-md transition-transform duration-300 hover:rotate-3 hover:scale-105">
        <h3 class="text-xl font-bold text-[#002349]">TENTANG MSE</h3>
        <p class="text-[#000000]">
            Kami menawarkan solusi konstruksi komprehensif untuk berbagai kebutuhan, baik individu, 
            perusahaan swasta, maupun instansi pemerintah.
        </p>
        <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">READ MORE</a>     
    </div>

    <!-- Tim Kami -->
    <div class="py-16 bg-gradient-to-r from-blue-50 to-blue-100 grid place-items-center text-center p-6 shadow-md rounded-lg">
        <img src="/images/timmse.jpg" alt="Tim Kami" 
            class="w-full h-48 object-cover rounded-md transition-transform duration-300 hover:rotate-3 hover:scale-105">
        <h3 class="text-xl font-bold text-[#002349]">TIM KAMI</h3>
        <p class="text-[#000000]">
            Kami berkomitmen untuk terus meningkatkan kinerja, menghadirkan inovasi, dan 
            memberikan hasil kerja yang melebihi ekspektasi.
        </p>
        <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">READ MORE</a>   
    </div>

    <!-- Nilai Korporasi -->
    <div class="py-16 bg-gradient-to-r from-blue-50 to-blue-100 grid place-items-center text-center p-6 shadow-md rounded-lg">
        <img src="/images/korporasi.jpg" alt="Nilai Korporasi" 
            class="w-full h-48 object-cover rounded-md transition-transform duration-300 hover:rotate-3 hover:scale-105">
        <h3 class="text-xl font-bold text-[#002349]">LEGALITAS</h3>
        <p class="text-[#000000]">
            Komitmen kami terhadap kepatuhan hukum adalah bagian dari upaya untuk 
            memberikan layanan terbaik dan memastikan kelangsungan operasional yang aman dan terpercaya.    
    </p>
        <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">READ MORE</a>   
    </div>
    </div>
</section>

<!-- Section: Portfolio -->
<section class="relative py-12 bg-cover bg-center" style="background-image: url('/images/porto.png');">
    <div class="container mx-auto text-center">
        <h3 class="text-[#002349] text-3xl font-extrabold mb-10">PORTOFOLIO PROYEK</h3>

        <!-- Grid Portfolio -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Maintenance -->
            <div class="relative group overflow-hidden aspect-square">
                <img src="/images/maintenance.png" alt="Maintenance" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-white p-4">
                    <h3 class="text-xl font-bold">MAINTENANCE</h3>
                    <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">VIEW MORE </a>
                </div>
            </div>

            <!-- Electrical -->
            <div class="relative group overflow-hidden aspect-square">
                <img src="/images/electrical.png" alt="Electrical" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-white p-4">
                    <h3 class="text-xl font-bold">ELECTRICAL</h3>
                    <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">VIEW MORE </a>
                </div>
            </div>

            <!-- Civil -->
            <div class="relative group overflow-hidden aspect-square">
                <img src="/images/civil.png" alt="Civil" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-white p-4">
                    <h3 class="text-xl font-bold">CIVIL</h3>
                    <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">VIEW MORE </a>
                </div>
            </div>

            <!-- Testing & Commissioning -->
            <div class="relative group overflow-hidden aspect-square">
                <img src="/images/T&M.png" alt="Testing & Commissioning" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-white p-4">
                    <h3 class="text-xl font-bold">TESTING & COMMISSIONING</h3>
                    <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">VIEW MORE </a>
                </div>
            </div>

            <!-- Sewa Alat -->
            <div class="relative group overflow-hidden aspect-square">
                <img src="/images/sewa alat.png" alt="Sewa Alat" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-white p-4">
                    <h3 class="text-xl font-bold">SEWA ALAT</h3>
                    <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">VIEW MORE </a>
                </div>
            </div>

            <!-- Construction -->
            <div class="relative group overflow-hidden aspect-square">
                <img src="/images/construction.png" alt="Construction" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-white p-4">
                    <h3 class="text-xl font-bold">CONSTRUCTION</h3>
                    <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">VIEW MORE </a>
                </div>
            </div>

            <!-- Pengadaan -->
            <div class="relative group overflow-hidden aspect-square">
                <img src="/images/pengadaan.png" alt="Pengadaan" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-center items-center text-white p-4">
                    <h3 class="text-xl font-bold">PENGADAAN</h3>
                    <a href="#" class="inline-block mt-4 px-6 py-3 border-2 border-[#957C3D] text-[#957C3D] font-semibold rounded-lg hover:bg-[#002349] hover:text-white transition duration-300 ease-in-out shadow-md">VIEW MORE </a>
                </div>
            </div>

        </div>
    </div>
</section>

        

</div>
</div>
</div>
</div>
</section>   
</body>
</html>
