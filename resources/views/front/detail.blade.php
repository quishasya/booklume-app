<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Books - Booklume</title>

    <!-- Tailwind CSS -->
    <link href="src/output.css" rel="stylesheet">

    <!-- Remix Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css"
        integrity="sha512-XcIsjKMcuVe0Ucj/xgIXQnytNwBttJbNjltBV18IOnru2lDPe9KRRyvCXw6Y5H415vbBLRm8+q6fmLUU7DfO6Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])
</head>

<body class="font-questrial bg-gray-50 text-gray-800 scroll-smooth">

    <section class="max-w-7xl mx-auto px-6 md:px-10 py-8">

        <!-- BACK BUTTON -->
        <a href="{{ route('front.all-books') }}" class="mb-6 group">
            <i class="ri-arrow-left-line text-2xl text-primary group-hover:-translate-x-1 transition"></i>
        </a>

        <!-- TOP DETAIL -->
        <div class="grid md:grid-cols-2 gap-10 items-start">

            <!-- LEFT IMAGE -->
            <div class="flex justify-center">
                <img src="{{ asset('storage/' . $book->cover) }}"
                    class="w-64 md:w-80 rounded-xl shadow-md hover:scale-105 transition duration-300" />
            </div>

            <!-- RIGHT CONTENT -->
            <div class="space-y-5">

                <div>
                    <p class="text-sm text-primary font-medium">Self Growth</p>

                    <h1 class="text-3xl md:text-5xl font-semibold leading-tight mt-1">
                        {{ $book->title }}
                    </h1>

                    <p class="text-gray-500 mt-2">
                        by {{ $book->author }} • {{ $book->year }}
                    </p>
                </div>

                <!-- STOCK -->
                @if ($book->stock > 0)
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-green-500/10 text-green-500 text-sm font-medium">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        Tersedia {{ $book->stock }} stok
                    </div>
                @else
                    <div
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-red-500/10 text-red-500 text-sm font-medium">
                        <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                        Stok Habis
                    </div>
                @endif

                <!-- DESCRIPTION -->
                <div>
                    <h6 class="font-semibold mb-2">About This Book</h6>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $book->description }}
                    </p>
                </div>

                <!-- BUTTON -->
                <a href="#loan-form">
                    <button
                        class="w-full md:w-auto mt-4 bg-primary text-white px-6 py-3 rounded-lg font-medium hover:shadow-md hover:scale-[1.02] transition">
                        Borrow Book →
                    </button>
                </a>

            </div>
        </div>

        <!-- FORM -->
        <form action="{{ route('book.borrow.front', $book->id) }}" method="POST">
            @csrf
            <div id="loan-form" class="mt-12 max-w-md bg-white p-6 rounded-xl shadow-sm border">
                <h2 class="text-xl font-semibold text-primary mb-4">Loan Application</h2>

                <div class="space-y-4">

                    <input type="text" name="name" placeholder="Full Name"
                        class="w-full px-3 py-2 rounded-md border bg-gray-50 focus:ring-2 focus:ring-primary outline-none" />
                    @error('name')
                        <p class="text-red-500 text-xs">{{ $message }}</p>
                    @enderror

                    <input type="text" name="phone" placeholder="Phone Number"
                        class="w-full px-3 py-2 rounded-md border bg-gray-50 focus:ring-2 focus:ring-primary outline-none" />
                    @error('phone')
                        <p class="text-red-500 text-xs">{{ $message }}</p>
                    @enderror

                    <select name="duration" placeholder="Loan Duration (Days)"
                        class="w-full px-3 py-2 rounded-md border bg-gray-50 focus:ring-2 focus:ring-primary outline-none">
                        <option value="3">3 Days</option>
                        <option value="7">7 Days</option>
                        <option value="14">14 Days</option>
                    </select>
                    @error('duration')
                        <p class="text-red-500 text-xs">{{ $message }}</p>
                    @enderror
                    <button type="submit"
                        class="w-full bg-primary text-white py-3 rounded-md font-medium hover:shadow transition">
                        Apply for Loan
                    </button>
                </div>
            </div>
        </form>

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
