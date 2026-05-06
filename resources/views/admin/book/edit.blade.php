@extends('base')

@section('content')
<div class="p-6 max-w-5xl mx-auto">

    <div class="flex items-center justify-between flex-wrap gap-3 mb-6 animate-fade-up">
        <div>
            <h1 class="text-[22px] font-extrabold text-gray-900 leading-tight" style="font-family:'Sora',sans-serif">
                Update Buku 📚
            </h1>
            <p class="text-[13px] text-gray-500 mt-0.5">Isi informasi buku dengan lengkap dan benar</p>
        </div>
        <a href="{{ route('admin.book.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-600 border border-gray-200 bg-white hover:bg-gray-50 transition-all">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>

    <div>
        <div class="lg:col-span-2 flex flex-col gap-5">
            <form action="{{ route('admin.book.update', $book->id) }}" method="POST" class="p-6 flex flex-col gap-5" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                {{-- judul buku --}}
                <div>
                    <label class="form-label">Judul Buku</label>
                    <input value="{{ old('title',  $book->title) }}" name="title" type="text" class="form-input" placeholder="Contoh: Laravel 12 untuk Pemula">
                    {{-- bila terjadi validasi yang tidak sesuai --}}
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Penulis</label>
                        <input value="{{ old('author', $book->author) }}" name="author" type="text" class="form-input" placeholder="Nama pengarang">
                        @error('author')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">Penerbit</label>
                        <input value="{{ old('publisher', $book->publisher) }}" name="publisher" type="text" class="form-input" placeholder="Nama penerbit">
                        @error('publisher')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Kategori</label>
                        <select value="{{ old('category_id', $book->category_id) }}" name="category_id" class="form-input">
                            <option value="">Pilih kategori</option>

                            @foreach ($categories as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('category_id', $book->category_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                    
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">Tahun Terbit</label>
                        <input value="{{ old('year', $book->year) }}" name="year" type="number" class="form-input" placeholder="2024" min="1900" max="2099">
                        @error('year')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Cover</label>
                        <input value="{{ old('cover', $book->cover) }}" name="cover" type="file" class="form-input">
                        @error('cover')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <img src="{{ asset('storage' . $book->cover) }}" alt="{{ $book->title }}" class="w-32 h-48 object-cover mt-2">
                    </div>
                    <div>
                        <label class="form-label">Stok</label>
                        <input value="{{ old('stock', $book->stock) }}" name="stock" type="number" class="form-input">
                        @error('stock')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-input" rows="4" placeholder="Tulis sinopsis atau deskripsi singkat tentang isi buku...">{{ old('description', $book->description) }}</textarea>
                    <p class="text-[11px] text-gray-400 mt-1.5">Maksimal 500 karakter</p>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit" class="bg-blue-400 inline-flex items-center gap-1.5 px-6 py-2.5 rounded-xl text-sm font-semibold text-white transition-all hover:-translate-y-0.5 hover:shadow-lg">
                        Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection  