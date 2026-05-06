@extends('front.base')

@section('content')
    <!-- HERO AND NEW ARRIVALS -->
    <section class="hero flex flex-col mb-10 animate-on-scroll opacity-0 translate-y-10 transition-all duration-2000">
        <div class="hidden md:flex md:my-18"></div>
        <!-- HERO TEXT -->
        <div class="px-6 md:px-10 mt-10 flex flex-col md:flex-row gap-10 md:items-center justify-between">

            <!-- LEFT -->
            <div>
                <h1 class="text-3xl md:text-5xl leading-tight">
                    Get <span class="italic text-gray-400">Lost</span> in Pages <br>
                    <span class="text-primary">That Feel Like Home..</span>
                </h1>
            </div>

            <!-- RIGHT -->
            <div class="max-w-sm">
                <p class="text-[#756990] text-sm italic mb-2">Discover your next read...</p>
                <p class="text-gray-600 mb-5 text-sm">
                    Explore thousands of books and find stories that inspire, entertain, and help you grow.
                </p>
                <a href="{{ route('front.all-books') }}">
                    <button
                        class="bg-primary text-white px-5 py-3 rounded-lg shadow-md hover:bg-[#4A36AC] hover:shadow-md hover:px-8 hover:justify-between transition-all duration-300">
                        All Books →
                    </button>
                </a>

            </div>
        </div>

        <!-- NEW ARRIVALS -->
        <div class="px-6 md:px-10 mt-8">
            <div class="bg-gray-200 rounded-2xl p-4 md:py-2 flex flex-col md:flex-row gap-8 items-start md:items-center">

                <!-- LEFT -->
                <div class="flex flex-col md:w-1/3 md:justify-between md:h-64">
                    <div class="flex gap-2 text-sm text-[#7360D1] mb-4">
                        <span class="text-primary">Read</span>
                        <span><i class="ri-shining-2-fill text-xs text-[#BFB9DD]"></i></span>
                        <span>Write</span>
                        <span><i class="ri-shining-2-fill text-xs text-[#BFB9DD]"></i></span>
                        <span>Absorb</span>
                    </div>

                    <h2 class="text-3xl md:text-5xl text-primary">
                        New <br> Arrival Book
                    </h2>
                </div>

                <!-- RIGHT -->
                <div class="flex gap-4 overflow-x-auto no-scrollbar-x pb-2 w-full md:w-2/3 md:justify-end">
                    @forelse ($books as $book)
                        <a href="">
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                class="w-28 md:w-40 rounded-sm shadow-md" />
                        </a>
                    @empty
                        <p class="text-gray-600 italic">No new arrivals at the moment. Please check back later!</p>
                    @endforelse
                </div>

            </div>
        </div>
    </section>

    <!-- MOST POPULAR -->
    <section id="most-popular"
        class="most-popular py-16 opacity-0 animate-on-scroll translate-y-10 transition-all duration-2000">
        <div class="container mx-auto px-6 md:px-10">
            <div
                class="flex justify-between items-end mb-4
                        md:flex-col md:items-center md:text-center">
                <h2 class="text-3xl md:text-4xl text-primary leading-tight ">
                    Most Popular <br> Books
                </h2>

                <p class="text-gray-600 text-xs md:text-sm text-right max-w-xs mt-2 md:hidden">
                    Discover more books you'll love →
                </p>
            </div>
            <div class="grid grid-cols-2 gap-2 lg:grid-cols-4 lg:gap-1 lg:mx-12 ">
                <!-- Book Card -->
                @forelse ($books as $book)
                    <a href="{{ route('book.detail.front', $book->id) }}">
                        <div class="text-center">
                            <!-- img buku -->
                            <div class="bg-gray-200 p-4 relative group overflow-hidden">

                                <img src="{{ asset('storage/' . $book->cover) }}"
                                    alt="How to Win Friends and Influence People"
                                    class="w-full h-56 md:h-72 object-contain" />

                                <!-- overlayy -->
                                <div
                                    class="absolute inset-0 bg-primary/50 flex items-center justify-center translate-y-full group-hover:translate-y-0 transition duration-300">
                                    <p class="text-white text-sm text-shadow-md md:text-base font-medium">See Detail</p>
                                </div>

                            </div>

                            <!-- judul buku -->
                            <div class="text-center text-primary mt-2">
                                <p class="text-xs">{{ $book->author }}</p>
                                <h3>{{ $book->title }}</h3>
                            </div>
                        </div>
                    </a>

                @empty
                @endforelse

            </div>
        </div>
    </section>

    <!-- Book Categories -->
    <section id="categories"
        class="book-categories py-10 mb-10 animate-on-scroll opacity-0 translate-y-10 transition-all duration-2000">
        <div class="container mx-auto px-6 md:px-10">
            <div class="flex justify-between pb-4">
                <div>
                    <h2 class="text-3xl md:text-4xl md:text-start text-primary mb-8">Our <br> Book Categories</h2>
                </div>
                <div class="group relative w-fit">
                    <a href="all-books.html">
                        <p class="text-primary text-sm items-end pt-12 mb-1">199+ Categories</p>
                    </a>

                    <span class="underline-nav"></span>
                </div>
            </div>
            <div class="text-xl font-urbanist items-center text-center gap-1 grid grid-cols-2 md:grid-cols-4">
                <!-- Category Card -->
                <div
                    class="bg-primary flex items-center gap-0 px-6 py-4 text-white group overflow-hidden transition-all duration-300 group-hover:gap-3">
                    <span
                        class="pr-2 opacity-0 -translate-x-[150%] group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">→</span>
                    <h3 class="transition-all -translate-x-10 duration-300 group-hover:translate-x-2">Fiction</h3>
                </div>
                <!-- Category Card -->
                <div
                    class="bg-primary flex items-center gap-0 px-6 py-4 text-white group overflow-hidden transition-all duration-300 group-hover:gap-3">
                    <span
                        class="pr-2 opacity-0 -translate-x-[150%] group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">→</span>
                    <h3 class="transition-all -translate-x-10 duration-300 group-hover:translate-x-2">Business</h3>
                </div>
                <!-- Category Card -->
                <div
                    class="bg-primary flex items-center gap-0 px-6 py-4 text-white group overflow-hidden transition-all duration-300 group-hover:gap-3">
                    <span
                        class="pr-2 opacity-0 -translate-x-[150%] group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">→</span>
                    <h3 class="transition-all -translate-x-10 duration-300 group-hover:translate-x-2">Science 
                    </h3>
                </div>
                <!-- Category Card -->
                <div
                    class="bg-primary flex items-center gap-0 px-6 py-4 text-white group overflow-hidden transition-all duration-300 group-hover:gap-3">
                    <span
                        class="pr-2 opacity-0 -translate-x-[150%] group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">→</span>
                    <h3 class="transition-all -translate-x-10 duration-300 group-hover:translate-x-2">Mystery</h3>
                </div>
                <!-- Category Card -->
                <div
                    class="bg-primary flex items-center gap-0 px-6 py-4 text-white group overflow-hidden transition-all duration-300 group-hover:gap-3">
                    <span
                        class="pr-2 opacity-0 -translate-x-[150%] group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">→</span>
                    <h3 class="transition-all -translate-x-10 duration-300 group-hover:translate-x-2">Religion</h3>
                </div>
                <!-- Category Card -->
                <div
                    class="bg-primary flex items-center gap-0 px-6 py-4 text-white group overflow-hidden transition-all duration-300 group-hover:gap-3">
                    <span
                        class="pr-2 opacity-0 -translate-x-[150%] group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">→</span>
                    <h3 class="transition-all -translate-x-10 duration-300 group-hover:translate-x-2">Technology</h3>
                </div>
                <!-- Category Card -->
                <div
                    class="bg-primary flex items-center gap-0 px-6 py-4 text-white group overflow-hidden transition-all duration-300 group-hover:gap-3">
                    <span
                        class="pr-2 opacity-0 -translate-x-[150%] group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">→</span>
                    <h3 class="transition-all -translate-x-10 duration-300 group-hover:translate-x-2">Geography</h3>
                </div>
                <!-- Category Card -->
                <div
                    class="bg-primary flex items-center gap-0 px-6 py-4 text-white group overflow-hidden transition-all duration-300 group-hover:gap-3">
                    <span
                        class="pr-2 opacity-0 -translate-x-[150%] group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">→</span>
                    <h3 class="transition-all -translate-x-10 duration-300 group-hover:translate-x-2">Medical</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Borrowing Guide -->
    <section id="guide"
        class="bg-[#f2f2f2] px-6 py-8 md:p-10 animate-on-scroll opacity-0 translate-y-10 transition-all duration-2000">
        <h3 class="text-center text-3xl text-primary mb-6">Borrowing Guide</h3>
        <div class="grid grid-cols-2 lg:grid-cols-3 md:px-20 px-4 gap-4 mt-10 mb-6">
            <!-- BorrowCard -->
            <div
                class="bg-white rounded-lg p-4 flex flex-col justify-between gap-8 border border-white hover:-translate-y-3 hover:border-primary transition-all duration-300">
                <div>
                    <span class="text-primary text-6xl font-urbanist font-medium">01</span>
                </div>
                <div>
                    <h4 class="text-primary text-2xl md:text-3xl md:mb-2">Choose a Book</h4>
                    <p class="text-gray-800">Browse our collection and select the book you want to borrow.</p>
                </div>
            </div>
            <!-- BorrowCard -->
            <div
                class="bg-white rounded-lg p-4 flex flex-col justify-between gap-8 border border-white hover:-translate-y-3 hover:border-primary transition-all duration-300">
                <div>
                    <span class="text-primary text-6xl font-urbanist font-medium">02</span>
                </div>
                <div>
                    <h4 class="text-primary text-2xl md:text-3xl md:mb-2">Fill Personal Information</h4>
                    <p class="text-gray-800">Click the "Borrow" button, then enter your name, ID number, and mobile
                        number. No account required!</p>
                </div>
            </div>
            <!-- BorrowCard -->
            <div
                class="bg-white rounded-lg p-4 flex flex-col justify-between gap-8 border border-white hover:-translate-y-3 hover:border-primary transition-all duration-300">
                <div>
                    <span class="text-primary text-6xl font-urbanist font-medium">03</span>
                </div>
                <div>
                    <h4 class="text-primary text-2xl md:text-3xl md:mb-2">Take your Book</h4>
                    <p class="text-gray-800">Come to the library and show proof of borrowing to take the book!</p>
                </div>
            </div>

        </div>
    </section>

    <!-- Testimonials -->
    <section
        class="py-16 mx-auto px-6 md:px-10 border border-primary animate-on-scroll opacity-0 translate-y-10 transition-all duration-2000">
        <div class="testi-title">
            <h2 class="text-3xl md:text-4xl text-center text-primary mb-8">What our clients <br> are <span
                    class="font-shadows"> saying</span></h2>
        </div>
        <div class="text-center py-4">
            <div class="md:text-xl md:max-w-1/2 mx-auto text-center">
                <p class="font-didact italic mb-2 text-gray-600">“I love how clean and simple everything feels. Browsing
                    through books doesn’t feel overwhelming anymore, and I always find something worth reading.
                    Everything is well organized, so it’s easy to explore or find something specific without wasting
                    time.”</p>
                <span class="font-shadows text-[#E6746A]">- Daniel Caesar -</span>
            </div>
        </div>
    </section>

    <!-- About -->
    <section class="my-14 mx-auto px-6 md:px-16 animate-on-scroll opacity-0 translate-y-10 transition-all duration-2000">

        <!-- TOP -->
        <div class="flex flex-col gap-y-12 md:flex-row justify-between md:items-end">
            <!-- LEFT -->
            <h2 class="text-3xl md:text-5xl text-primary leading-tight md:w-1/2">
                Not Just a Library, <br>
                <span class="text-[#6E5DBF]">A Place to Grow</span>
            </h2>

            <!-- RIGHT -->
            <div class="md:w-1/3 space-y-4">
                <p class="text-gray-500 text-sm md:text-base">
                    Booklume is designed to make reading simple, enjoyable, and meaningful.
                    Discover books that inspire, help you grow, and fit perfectly into your daily life.
                </p>

                <p class="text-primary text-sm italic">
                    “Books don’t just tell stories — they light them up.”
                </p>
            </div>
        </div>

        <!-- BOTTOM -->
        <div class="mt-10 border border-primary rounded-2xl p-6 md:p-8">
            <div
                class="flex flex-col divide-y md:gap-8 md:flex-row md:divide-y-0 md:divide-x divide-primary text-center md:text-left">
                <div class="text-[#756990] flex flex-col gap-4 py-4">
                    <p class="font-bold">Our Mission</p>
                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Consequatur, blanditiis aspernatur quas
                    earum reiciendis modi.
                </div>
                <div class="text-[#756990] flex flex-col gap-4 py-4">
                    <p class="font-bold">Our Vision</p>
                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Consequatur, blanditiis aspernatur quas
                    earum reiciendis modi.
                </div>
                <div class="text-[#756990] flex flex-col gap-4 py-4">
                    <p class="font-bold">Our Values</p>
                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Consequatur, blanditiis aspernatur quas
                    earum reiciendis modi.
                </div>
            </div>
        </div>
    </section>

    <!-- location -->
    <section class="py-14 mx-auto px-6 md:px-10l animate-on-scroll opacity-0 translate-y-10 transition-all duration-2000">
        <div class="flex flex-col md:flex-row justify-between">
            <h3 class="text-3xl text-primary mb-4 md:text-6xl md:w-1/4 flex items-center md:pl-20">Come Visit Us Now!
            </h3>
            <div class="overflow-hidden rounded-xl mb-6 md:w-2/3">
                <iframe src="https://www.google.com/maps?q=Jusuf+Kala+Library&output=embed"
                    class="w-full h-[300px] md:h-[400px] border-0" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </section>
@endsection
