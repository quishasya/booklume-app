@extends('front.base')

@section('content')
    <!-- HERO ALL BOOKS -->
    <section class="flex flex-row justify-between overflow-hidden md:min-h-screen items-center">
        <!-- Desktop -->
        <div class="md:mx-16">
            <div class="hidden md:flex flex-row items-end gap-8 px-6 py-4">
                <!-- Judul -->
                <div class="flex flex-col min-w-[400px] leading-none shrink-0">
                    <h3 class="text-2xl italic text-[#756990]">Discover Your Favorite</h3>
                    <h2 class="text-[250px] -ml-4 font-medium text-primary">Books</h2>
                </div>
                <div class="flex flex-row gap-6">
                    <!-- Fantasy -->
                    <div
                        class="h-150 w-24 -rotate-4 bg-primary rounded-md hover:rotate-1 shrink-0 transition-transform duration-300">
                        <p class="rotate-89 pl-14 pt-1 text-white text-xl">Fantasy</p>
                    </div>
                    <!-- Politics -->
                    <div
                        class="ml-6 h-150 w-24 rotate-6 bg-[#6E5DBF] rounded-sm hover:rotate-1 shrink-0 transition-transform duration-300">
                        <p class="rotate-89 pl-15 pt-1 text-white text-xl whitespace-nowrap">Self Growth</p>
                    </div>
                    <!-- Medical -->
                    <div
                        class="mt-1 h-150 w-26 bg-[#4A36AC] rounded-sm hover:rotate-1 shrink-0 transition-transform duration-300">
                        <p class="rotate-89 pl-14 pt-1 text-white text-xl">Medical</p>
                    </div>
                    <!-- Psychology -->
                    <div
                        class="h-150 w-24 -rotate-4 bg-primary rounded-md hover:rotate-1 shrink-0 transition-transform duration-300">
                        <p class="rotate-89 pl-14 pt-1 text-white text-xl">Psychology</p>
                    </div>
                    <!-- Technology -->
                    <div
                        class="ml-6 h-150 w-24 rotate-6 bg-[#6E5DBF] rounded-sm hover:rotate-1 shrink-0 transition-transform duration-300">
                        <p class="rotate-89 pl-11 pt-1 text-white text-xl whitespace-nowrap">Technology</p>
                    </div>
                    <!-- Fantasy -->
                    <div
                        class="h-150 w-24 -rotate-4 bg-primary rounded-md hover:rotate-1 shrink-0 transition-transform duration-300">
                        <p class="rotate-89 pl-14 pt-1 text-white text-xl">Fantasy</p>
                    </div>
                    <!-- Self Growth -->
                    <div
                        class="ml-6 h-150 w-24 rotate-6 bg-[#6E5DBF] rounded-sm hover:rotate-1 shrink-0 transition-transform duration-300">
                        <p class="rotate-89 pl-15 pt-1 text-white text-xl whitespace-nowrap">Self Growth</p>
                    </div>
                </div>
            </div>
        </div>



        <!-- Books mobile -->
        <div class="flex gap-4 overflow-x-auto px-6 py-4 md:hidden">
            <!-- Fantasy -->
            <div class="h-120 w-20 -rotate-4 bg-primary rounded-md hover:rotate-1 transition-transform duration-300">
                <p class="rotate-89 pl-10 pt-1 text-white text-lg">Fantasy</p>
            </div>
            <!-- Self Growth -->
            <div class="ml-6 h-120 w-20 rotate-6 bg-[#6E5DBF] rounded-sm hover:rotate-1 transition-transform duration-300">
                <p class="rotate-89 pl-11 pt-1 text-white text-lg whitespace-nowrap">Self Growth</p>
            </div>
            <!-- Medical -->
            <div class="mt-1 h-120 w-26 bg-[#4A36AC] rounded-sm hover:rotate-1 transition-transform duration-300">
                <p class="rotate-89 pl-14 pt-1 text-white text-lg">Medical</p>
            </div>
            <!-- Psychology -->
            <div class="h-120 w-20 -rotate-4 bg-primary rounded-md hover:rotate-1 transition-transform duration-300">
                <p class="rotate-89 pl-10 pt-1 text-white text-lg">Psychology</p>
            </div>
            <!-- Technology -->
            <div class="ml-6 h-120 w-20 rotate-6 bg-[#6E5DBF] rounded-sm hover:rotate-1 transition-transform duration-300">
                <p class="rotate-89 pl-11 pt-1 text-white text-lg whitespace-nowrap">Technology</p>
            </div>
        </div>
    </section>

    <!-- Self Growth Books -->
    <section class="mx-auto md:mx-8 px-4 min-h-screen py-10">
        <div>
            <div>
                <h4 class="bg-primary text-white px-10 py-1 text-center w-fit">All Books</h4>
                <!-- Books Grid -->
                <div class="grid grid-cols-2 gap-2 mt-2 md:grid-cols-5 md:gap-2 ">
                    <!-- Book Card -->
                    @forelse ($books as $book)
                        <a href="">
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
        </div>
</section @endsection
