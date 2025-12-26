<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happenin'</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/logo-happenin.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @yield('styles') 
</head>
<body>

    {{-- Memamnggil Navbar --}}
    @include('components.navbar')

    <main class="pt-24">
        @yield('content')
    </main>

    {{-- Memanggil Footer --}}
    @include('components.footer')

    <script src="//unpkg.com/alpinejs" defer></script>
    @yield('scripts')
    <script>
        var swiper = new Swiper(".mySwiper", {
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
    

</body>
</html>