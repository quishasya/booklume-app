<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail sndiri</title>

    <!-- Tailwind CSS -->
    <link href="src/output.css" rel="stylesheet">

    <!-- Remix Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css"
        integrity="sha512-XcIsjKMcuVe0Ucj/xgIXQnytNwBttJbNjltBV18IOnru2lDPe9KRRyvCXw6Y5H415vbBLRm8+q6fmLUU7DfO6Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])
</head>

<body class="font-questrial">
    <!-- HERO -->
    <section class="bg-primary text-white pb-10">
        <!-- back -->
        <div class="mx-auto px-8 pt-6 flex flex-col items-center">
            <!-- Back -->
            <a href="{{ route('front.all-books') }}" class="self-start flex gap-2 group mb-6">
                <span
                    class="-translate-x-5 opacity-0 group-hover:translate-x-0 group-hover:opacity-100 transition-all duration-300">←</span>
                <p class="-translate-x-5 group-hover:translate-x-0 transition-all duration-300">Return</p>
            </a>
        </div>
        <!-- cover dan judul -->
        <div class="max-w-5xl mx-auto px-8 pt-6 flex flex-col items-center">

            <!-- Book Cover -->
            <img src="{{ asset('storage/' . $book->cover) }}" alt="Book"
                class="w-56 rounded-lg shadow-lg hover:scale-105 transition duration-300" />

            <!-- Title -->
            <div class="text-center mt-6">
                <h1 class="text-2xl md:text-3xl">{{ $book->title }}</h1>
                <p class="text-sm opacity-80 italic">by {{ $book->author }}</p>
            </div>
        </div>
        <div class="flex justify-between mx-auto px-8 items-center">
            <!-- Badges -->
            <div class="flex flex-col justify-center gap-2 mt-4">
                <span class="bg-white text-gray-800 px-6 py-2 rounded-full text-sm">
                    {{ $book->author }} <span class="text-gray-400 text-xs">Author</span>
                </span>
                <span class="bg-white text-gray-800 px-6 py-2 w-fit rounded-full text-sm">
                    {{ $book->stock }}pcs <span class="text-gray-400 text-xs">Stock</span>
                </span>
            </div>

            <!-- CTA -->
            <div class="mt-6">
                <a href="#loan-form" class="bg-primary group ">
                    <button
                        class="bg-primary text-white border border-white px-5 py-3 rounded-lg shadow-md hover:bg-white hover:text-primary hover:shadow-md hover:px-8 hover:justify-between transition-all duration-300">
                        Borrow Now →
                    </button>
                </a>
            </div>
        </div>
    </section>

    <section class="bg-[#f1f1f1] py-10 px-6">
        <div class="w-full px-8 py-10 bg-white rounded-lg flex justify-between md:flex-row flex-col gap-10">
            <!-- kiri -->
            <div class="flex flex-col justify-center h-full">
                <h2 class="text-2xl">Description</h2>
                <div class="mt-2">
                    <h3 class="text-gray-500 text-sm">Author</h3>
                    <p>{{ $book->author }}</p>
                </div>
            </div>

            <!-- kanan -->
            <div class="max-w-xl">
                <p class="text-[#756990]">
                    {{ $book->description }}
                </p>
            </div>
        </div>

        <div class="flex flex-col md:flex-row gap-4 mt-4">
            <!-- detail -->
            <div class="px-8 mt-4 md:w-2/3 py-10 bg-white rounded-lg flex justify-between flex-col gap-10">
                <h2 class="text-2xl">Details</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-gray-500 text-sm">Author</h3>
                        <p>{{ $book->author }}</p>
                    </div>
                    <div>
                        <h3 class="text-gray-500 text-sm">Publisher</h3>
                        <p>{{ $book->publisher }}</p>
                    </div>
                    <div>
                        <h3 class="text-gray-500 text-sm">Year</h3>
                        <p>{{ $book->year }}</p>
                    </div>
                    <div>
                        <h3 class="text-gray-500 text-sm">Category</h3>
                        <p>{{ $book->category }}</p>
                    </div>
                    <div>
                        <h3 class="text-gray-500 text-sm">Stock</h3>
                        <p>{{ $book->stock }}pcs</p>
                    </div>
                </div>
            </div>

            <!-- loan form -->
            <div class="px-8 mt-4 py-10 bg-white rounded-lg flex justify-between flex-col gap-2 md:w-1/3">
                <h2 class="text-2xl">Loan Application Form</h2>
                <form action="{{ route('book.borrow.front', $book->id) }}" method="POST">
                    <div id="loan-form" class="flex flex-col gap-2">

                        <label for="name" class="text-gray-500 font-medium">Full Name</label>
                        <input type="text" name="name" id="name" placeholder="Your Name"
                            class="w-full bg-[#f5f5f5] rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary transition-all text-gray-800">
                        @error('name')
                            <p class="text-red-500 text-xs">{{ $message }}</p>
                        @enderror

                        <label for="phone" class="text-gray-500 font-medium">Phone Number</label>
                        <input type="text" name="phone" id="phone" placeholder="Your Phone Number"
                            class="w-full bg-[#f5f5f5] rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary transition-all text-gray-800">
                        @error('phone')
                            <p class="text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                            <div class="flex flex-col gap-2 md:col-span-2">
                                <label for="duration" class="text-gray-500 font-medium">Duration (Days)</label>
                                <select type="text" name="duration" id="duration"
                                    class="w-full bg-[#f5f5f5] rounded-lg px-4 py-4 focus:outline-none focus:ring-2 focus:ring-primary transition-all text-gray-800">
                                    <option value="3">3 Days</option>
                                    <option value="7">7 Days</option>
                                    <option value="14">14 Days</option>
                                </select>
                                @error('duration')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <button type="submit"
                                    class="w-full bg-primary text-white font-medium py-3 rounded-md border border-transparent hover:bg-white hover:text-primary hover:border-primary transition-all duration-300 text-center">
                                    Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </section>

    @if (session('borrow_success'))
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-xl p-6 w-[90%] max-w-md text-center">

                <div class="text-5xl ml-3 mb-3">🎉</div>

                <h3 class="text-lg font-semibold">Borrow Successful!</h3>

                <p class="text-sm text-gray-500 mt-1">
                    Show this code to the librarian.
                </p>

                <div class="mt-5 border border-dashed rounded-xl py-4">
                    <p class="text-xs text-gray-400">BORROW CODE</p>
                    <p class="text-xl font-bold">
                        {{ session('borrow_code') }}
                    </p>
                </div>

                <div class="mt-4 text-sm text-left space-y-1">
                    <p><b>Name:</b> {{ session('borrow_name') }} </p>
                    <p><b>Book Title:</b> {{ session('borrow_title') }}</p>
                    <p><b>Duration:</b> {{ session('borrow_duration') }} days</p>
                    <p><b>Due Date:</b> 
                        <span class="text-red-500">
                            {{ session('borrow_return') }}
                        </span>
                    </p>
                </div>

                <!-- tombol close -->
                <a href="{{ route('book.detail.front', $book->id) }}" 
                class="block mt-5 bg-primary text-white py-2 rounded-lg">
                    Close
                </a>

            </div>
        </div>
    @endif
</body>

</html>
