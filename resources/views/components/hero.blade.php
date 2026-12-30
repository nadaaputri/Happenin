<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<section class="relative w-full h-100 md:h-90 overflow-hidden rounded">
    <div class="swiper mySwiper w-full h-full">
        <div class="swiper-wrapper">
            <div class="swiper-slide relative">
                <img src="/img/Hero.png" 
                     class="w-full h-full object-cover"
                     alt="Slide 1"> 

                <div class="absolute inset-0 bg-black/10">
                </div>

                <div class="absolute inset-0 flex flex-col justify-center px-10 md:px-20 text-white max-w-xl">
                    <p class="uppercase tracking-widest text-sm mb-3">
                        Temukan Event Seru
                    </p>

                    <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                        Ciptakan Momen Tak Terlupakan.
                    </h2>

                    <a href="#events-list"
                       class="bg-blue-600 hover:bg-blue-700 transition px-6 py-3 rounded-lg text-white font-semibold w-fit">
                        Jelajahi Event
                    </a>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide relative">
                <img src="/img/Hero2.png" 
                     class="w-full h-full object-cover"
                     alt="Slide 2">

                <div class="absolute inset-0 bg-black/10">
                </div>

                <div class="absolute inset-0 flex flex-col justify-center px-10 md:px-20 text-white max-w-xl">
                    <p class="uppercase tracking-widest text-sm mb-3">
                        Jelajahi Event
                    </p>

                    <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                        Nikmati Pengalaman                
                    </h2>

                    <a href="#events-list"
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

<script>
    new Swiper(".mySwiper", {
        loop: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>