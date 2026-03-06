@extends('library.layouts.app')

@section('title', 'Kategori: ' . $category->name . ' - E-Library')

@section('content')
    <div class="bg-gray-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-700 transition-smooth">Home</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-700 transition-smooth">Semua Kategori</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-600">{{ $category->name }}</span>
            </nav>
        </div>
    </div>

    <div class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block py-1 px-3 rounded-full bg-white bg-opacity-20 text-indigo-100 text-sm font-semibold mb-4 tracking-wider uppercase">
                Kategori Buku
            </span>
            <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $category->name }}</h1>
            <p class="text-indigo-100 max-w-2xl mx-auto text-lg">
                Jelajahi semua buku dan referensi yang berkaitan dengan {{ $category->name }}.
            </p>
        </div>
    </div>

    <section class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <form action="{{ route('categories.show', $category->slug) }}" method="GET" class="flex flex-col sm:flex-row justify-between items-center bg-white p-4 rounded-lg shadow-sm mb-8 border border-gray-100">
                <p class="text-gray-600 mb-4 sm:mb-0">
                    Menampilkan <span class="font-bold text-gray-900">{{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }}</span> dari <span class="font-bold text-gray-900">{{ $books->total() }}</span> buku dalam kategori ini
                </p>
                <div class="flex items-center space-x-2">
                    <span class="text-gray-600 text-sm">Urutkan:</span>
                    <select name="sort" onchange="this.form.submit()" class="border border-gray-300 rounded-lg py-1 px-3 text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                        <option value="latest" @selected(request('sort') == 'latest')>Terbaru</option>
                        <option value="oldest" @selected(request('sort') == 'oldest')>Terlama</option>
                        <option value="az" @selected(request('sort') == 'az')>A-Z</option>
                    </select>
                </div>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
                @forelse($books as $book)
                    <a href="{{ route('book.show', $book->slug) }}" class="group">
                        <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-xl transition-smooth border border-gray-100 h-full flex flex-col">
                            <div class="relative h-64 bg-gray-200 overflow-hidden">
                                <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : 'https://via.placeholder.com/300x400?text=' . urlencode($book->title) }}" alt="{{ $book->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-smooth">
                            </div>
                            <div class="p-4 flex-grow flex flex-col justify-between">
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-sm mb-1 group-hover:text-indigo-600 transition-smooth line-clamp-2">{{ $book->title }}</h3>
                                    <p class="text-gray-600 text-xs mb-3">{{ $book->author }}</p>
                                </div>
                                <div class="flex items-center justify-between mt-2 pt-3 border-t border-gray-50">
                                    @if($book->stock > 0)
                                        <span class="text-xs font-medium text-green-600">Tersedia ({{ $book->stock }})</span>
                                    @else
                                        <span class="text-xs font-medium text-red-600">Habis</span>
                                    @endif
                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded truncate">{{ $category->name }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        Belum ada buku di kategori ini.
                    </div>
                @endforelse
            </div>

            <div class="flex justify-center">
                {{ $books->links() }}
            </div>

        </div>
    </section>
@endsection

