<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booklume</title>

    <!-- Tailwind CSS -->
    <link href="src/output.css" rel="stylesheet">

    <!-- Remix Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css"
        integrity="sha512-XcIsjKMcuVe0Ucj/xgIXQnytNwBttJbNjltBV18IOnru2lDPe9KRRyvCXw6Y5H415vbBLRm8+q6fmLUU7DfO6Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])
</head>

<body class="font-questrial scroll-smooth">
    <!-- NAVBAR -->
    <nav class="px-6 md:px-10 py-5 flex justify-between items-center relative">

        <h1 class="text-primary text-lg font-semibold">Booklume</h1>

        <!-- Desktop Menu -->
        <div class="hidden md:flex gap-8 text-gray-600">
            <a href="{{ route('front.index') }}" class="text-primary">Home</a>
            <a href="#most-popular" class="hover:text-primary hover:transition-colors duration-300">Most Popular</a>
            <a href="#categories" class="hover:text-primary hover:transition-colors duration-300">Category</a>
            <a href="#guide" class="hover:text-primary hover:transition-colors duration-300">Borrowing Guide</a>
        </div>

        <a href="{{ route('dashboard') }}" class="hidden md:block text-primary">Login Admin</a>

        <!-- Hamburger -->
        <button id="menuBtn" class="md:hidden text-primary text-2xl">
            ☰
        </button>

        <!-- Mobile Menu -->
        <div id="mobileMenu"
            class="hidden absolute top-16 left-0 w-full bg-white z-10 shadow-md p-6 flex flex-col gap-4 md:hidden transition-all duration-300">
            <a href="home" class="hover:text-primary hover:transition-colors duration-300">Home</a>
            <a href="#most-popular" class="hover:text-primary hover:transition-colors duration-300">Most Popular</a>
            <a href="#categories" class="hover:text-primary hover:transition-colors duration-300">Category</a>
            <a href="#guide" class="hover:text-primary hover:transition-colors duration-300">Borrowing Guide</a>
            <a href="{{ route('dashboard') }}" class="hover:text-primary hover:transition-colors duration-300">Login Admin</a>
        </div>

    </nav>

    @yield('content')               
    <!-- Footer -->
    <footer class="bg-primary text-white py-10">
        <div class="container mx-auto px-6 md:px-10">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-2xl font-medium">BookLume</h3>
                    <p class="text-sm">Your one-stop shop for all your reading needs.</p>
                </div>
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-gray-300">Facebook</a>
                    <a href="#" class="hover:text-gray-300">Twitter</a>
                    <a href="#" class="hover:text-gray-300">Instagram</a>
                </div>
            </div>
            <div class="border-t border-white mt-6 pt-6 text-center">
                <p class="text-sm">© 2026 BookLume. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        const elements = document.querySelectorAll(".animate-on-scroll");

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove("opacity-0", "translate-y-10");
                    entry.target.classList.add("opacity-100", "translate-y-0");
                }
            });
        }, {
            threshold: 0.1
        });

        elements.forEach(el => observer.observe(el));

        const menuBtn = document.getElementById("menuBtn");
        const mobileMenu = document.getElementById("mobileMenu");

        menuBtn.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    </script>

</body>

</html>
