<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
</head>


<section id="hero-banner" class="relative w-full h-[300px] md:h-[360px] overflow-hidden mt-8 rounded 2xl::">

    <!-- Swiper Container -->
    <div class="swiper mySwiper w-full h-full">

        <div class="swiper-wrapper">

            <!-- Slide 1 -->
            <div class="swiper-slide relative">
                <img src="/img/Hero1.jpg" 
                     class="w-full h-full object-cover"
                     alt="Slide 1">

                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/40"></div>

                <!-- Content -->
                <div class="absolute inset-0 flex flex-col justify-center px-10 md:px-20 text-white max-w-xl">
                    <p class="uppercase tracking-widest text-sm mb-3">
                        Ini Waktunya Hiburan
                    </p>

                    <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                        Buat Ini Terkesan
                    </h2>

                    <a href="#"
                       class="bg-blue-600 hover:bg-blue-700 transition px-6 py-3 rounded-lg text-white font-semibold w-fit">
                       Beli Tiket Sekarang!
                    </a>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide relative">
                <img src="/img/Hero.jpg" 
                     class="w-full h-full object-cover"
                     alt="Slide 2">

                <div class="absolute inset-0 bg-black/40"></div>

                <div class="absolute inset-0 flex flex-col justify-center px-10 md:px-20 text-white max-w-xl">
                    <p class="uppercase tracking-widest text-sm mb-3">
                        Event Terbaru
                    </p>

                    <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                        Temukan Pengalaman Baru
                    </h2>

                    <a href="#"
                       class="bg-blue-600 hover:bg-blue-700 transition px-6 py-3 rounded-lg text-white font-semibold w-fit">
                       Jelajahi Event
                    </a>
                </div>
            </div>

        </div>

        <!-- Controls -->
        <div class="swiper-button-next text-white!"></div>
        <div class="swiper-button-prev text-white"></div>
        <div class="swiper-pagination"></div>

    </div>

</section>
