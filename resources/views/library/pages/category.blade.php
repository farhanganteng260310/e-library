@extends('library.layouts.app')

@section('title', 'Kategori Buku - E-Library')

@section('content')
    <div class="bg-gray-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-700 transition-smooth">Home</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-600">Semua Kategori</span>
            </nav>
        </div>
    </div>

    <div class="bg-blue-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Pilih Kategori Minatmu</h1>
            <p class="text-blue-100 max-w-2xl mx-auto text-lg">
                Jelajahi koleksi perpustakaan kami yang disusun rapi berdasarkan bidang studi dan genre untuk memudahkan pencarian Anda.
            </p>
        </div>
    </div>

    <section class="py-16 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                @php
                    $styles = [
                        ['bg' => 'from-blue-500 to-indigo-600', 'icon' => 'fa-laptop-code', 'text' => 'text-blue-600', 'hover' => 'group-hover:text-blue-600'],
                        ['bg' => 'from-pink-500 to-rose-600', 'icon' => 'fa-palette', 'text' => 'text-pink-600', 'hover' => 'group-hover:text-pink-600'],
                        ['bg' => 'from-emerald-500 to-teal-600', 'icon' => 'fa-flask', 'text' => 'text-teal-600', 'hover' => 'group-hover:text-teal-600'],
                        ['bg' => 'from-purple-500 to-violet-600', 'icon' => 'fa-book-magic', 'text' => 'text-purple-600', 'hover' => 'group-hover:text-purple-600'],
                        ['bg' => 'from-amber-500 to-orange-600', 'icon' => 'fa-chart-line', 'text' => 'text-orange-600', 'hover' => 'group-hover:text-orange-600'],
                        ['bg' => 'from-stone-500 to-stone-700', 'icon' => 'fa-monument', 'text' => 'text-stone-600', 'hover' => 'group-hover:text-stone-600'],
                    ];
                @endphp

                @forelse($categories as $index => $cat)
                    @php 
                        // Mengulang gaya jika jumlah kategori lebih dari 6
                        $style = $styles[$index % count($styles)]; 
                    @endphp

                    <a href="{{ route('categories.show', $cat->slug) }}" class="group block h-full">
                        <div class="bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden h-full flex flex-col transform hover:-translate-y-1">
                            <div class="h-32 bg-gradient-to-br {{ $style['bg'] }} relative flex items-center justify-center overflow-hidden">
                                <i class="fas {{ $style['icon'] }} text-5xl text-white opacity-80 group-hover:scale-110 transition-transform duration-300"></i>
                                <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-white opacity-10 rounded-full"></div>
                            </div>
                            <div class="p-6 flex-grow flex flex-col justify-between text-center">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-1 {{ $style['hover'] }} transition-colors">{{ $cat->name }}</h3>
                                    <p class="text-sm text-gray-500 bg-gray-100 inline-block px-3 py-1 rounded-full mt-2">{{ $cat->books_count }} Buku</p>
                                </div>
                                <div class="mt-6 {{ $style['text'] }} text-sm font-semibold {{ str_replace('text', 'text', $style['hover']) }}">
                                    Lihat Koleksi <i class="fas fa-arrow-right ml-1 transform group-hover:translate-x-1 transition-transform"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        Belum ada kategori yang dibuat.
                    </div>
                @endforelse

            </div>
        </div>
    </section>
@endsection

