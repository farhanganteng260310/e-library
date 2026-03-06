@extends('library.layouts.app')

@section('title', 'Home - E-Library')

@section('content')
    <!-- Hero Banner Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20 overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute inset-0 opacity-10">
            <i class="fas fa-book absolute top-10 left-10 text-6xl"></i>
            <i class="fas fa-book absolute bottom-10 right-10 text-6xl"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

                <!-- Hero Text Content -->
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight">
                        Welcome to Your Digital Library
                    </h1>
                    <p class="text-lg text-blue-100 mb-6 leading-relaxed">
                        Discover, explore, and borrow from thousands of books. Your knowledge, just a click away. Start building your reading collection today.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#" class="px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition-smooth text-center">
                            Explore Books
                        </a>
                        <a href="#" class="px-6 py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-blue-600 transition-smooth text-center">
                            Learn More
                        </a>
                    </div>
                </div>

                <!-- Hero Image -->
               <div class="flex justify-center">
                    <div class="relative w-64 h-80 bg-gradient-to-br from-gray-200 to-gray-300 rounded-lg shadow-2xl overflow-hidden">
         <img src="{{ asset('storage/' . optional($featuredBook)->cover_image) }}" 
            alt="Featured Book" 
            class="w-full h-full object-cover" >
        <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
          Featured
        </div>
    </div>
</div>

            </div>
        </div>
    </section>

    <!-- Latest Books Section -->
  <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Latest Additions</h2>
                    <p class="text-gray-600">Freshly added books to our collection</p>
                </div>
                <a href="#" class="hidden md:flex items-center space-x-2 text-blue-600 hover:text-blue-700 transition-smooth font-semibold">
                    <span>View All</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                @forelse ($latestBooks as $book)
                <a href="{{ route('book.show', $book->slug) }}" class="group">
                    <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-smooth">
                        <div class="relative h-64 bg-gray-200 overflow-hidden">
                            <img 
                                src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : 'https://via.placeholder.com/300x400?text=' . urlencode($book->title) }}" 
                                alt="{{ $book->title }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-smooth"
                            >
                            <div class="absolute top-2 right-2 bg-blue-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                New
                            </div>
                        </div>

                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 text-sm mb-1 group-hover:text-blue-600 transition-smooth truncate">
                                {{ $book->title }}
                            </h3>
                            <p class="text-gray-600 text-xs mb-3">{{ $book->author }}</p>
                            <div class="flex items-center justify-between">
                                @if($book->stock > 0)
                                    <span class="text-xs font-medium text-green-600">In Stock ({{ $book->stock }})</span>
                                @else
                                    <span class="text-xs font-medium text-red-600">Out of Stock</span>
                                @endif
                                <span class="text-xs text-gray-500">{{ $book->category->name ?? 'Uncategorized' }}</span>
                            </div>
                        </div>
                    </div>
                </a>
                @empty
                    <div class="col-span-full text-center text-gray-500">
                        Belum ada buku yang ditambahkan.
                    </div>
                @endforelse
            </div>
            </div>
    </section>

    <!-- Trending Books Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-12">Trending This Week</h2>

            <!-- Trending Books Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Trending Card 1 -->
                <a href="#" class="group">
                    <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-smooth">
                        <div class="relative h-64 bg-gradient-to-br from-indigo-400 to-indigo-600 overflow-hidden">
                            <img 
                                src="https://via.placeholder.com/300x400?text=It+Ends+With+Us" 
                                alt="It Ends With Us" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-smooth"
                            >
                            <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                Trending
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 text-sm mb-1 group-hover:text-blue-600 transition-smooth">
                                It Ends With Us
                            </h3>
                            <p class="text-gray-600 text-xs mb-3">Colleen Hoover</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-green-600">In Stock</span>
                                <span class="text-xs text-gray-500">Fiction</span>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Trending Card 2 -->
                <a href="#" class="group">
                    <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-smooth">
                        <div class="relative h-64 bg-gradient-to-br from-pink-400 to-pink-600 overflow-hidden">
                            <img 
                                src="https://via.placeholder.com/300x400?text=Verity" 
                                alt="Verity" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-smooth"
                            >
                            <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                Trending
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 text-sm mb-1 group-hover:text-blue-600 transition-smooth">
                                Verity
                            </h3>
                            <p class="text-gray-600 text-xs mb-3">Colleen Hoover</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-green-600">In Stock</span>
                                <span class="text-xs text-gray-500">Thriller</span>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Trending Card 3 -->
                <a href="#" class="group">
                    <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-smooth">
                        <div class="relative h-64 bg-gradient-to-br from-yellow-400 to-yellow-600 overflow-hidden">
                            <img 
                                src="https://via.placeholder.com/300x400?text=4:50+from+Paddington" 
                                alt="4:50 from Paddington" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-smooth"
                            >
                            <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                Trending
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 text-sm mb-1 group-hover:text-blue-600 transition-smooth">
                                4:50 from Paddington
                            </h3>
                            <p class="text-gray-600 text-xs mb-3">Agatha Christie</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-red-600">Out of Stock</span>
                                <span class="text-xs text-gray-500">Mystery</span>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Trending Card 4 -->
                <a href="#" class="group">
                    <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-smooth">
                        <div class="relative h-64 bg-gradient-to-br from-teal-400 to-teal-600 overflow-hidden">
                            <img 
                                src="https://via.placeholder.com/300x400?text=The+Seven+Husbands" 
                                alt="The Seven Husbands of Evelyn Hugo" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-smooth"
                            >
                            <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                Trending
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 text-sm mb-1 group-hover:text-blue-600 transition-smooth">
                                The Seven Husbands of Evelyn Hugo
                            </h3>
                            <p class="text-gray-600 text-xs mb-3">Taylor Jenkins Reid</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-green-600">In Stock</span>
                                <span class="text-xs text-gray-500">Fiction</span>
                            </div>
                        </div>
                    </div>
                </a>

            </div>
        </div>
    </section>  <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-12">Trending This Week</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                @foreach ($trendingBooks as $book)
                <a href="{{ route('book.show', $book->slug) }}" class="group">
                    <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-smooth">
                        <div class="relative h-64 bg-gray-200 overflow-hidden">
                            <img 
                                src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : 'https://via.placeholder.com/300x400?text=' . urlencode($book->title) }}" 
                                alt="{{ $book->title }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-smooth"
                            >
                            <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                Trending
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 text-sm mb-1 group-hover:text-blue-600 transition-smooth truncate">
                                {{ $book->title }}
                            </h3>
                            <p class="text-gray-600 text-xs mb-3">{{ $book->author }}</p>
                            <div class="flex items-center justify-between">
                                @if($book->stock > 0)
                                    <span class="text-xs font-medium text-green-600">In Stock</span>
                                @else
                                    <span class="text-xs font-medium text-red-600">Out of Stock</span>
                                @endif
                                <span class="text-xs text-gray-500">{{ $book->category->name ?? 'Uncategorized' }}</span>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>


    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Why Choose E-Library?</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Experience reading like never before with our comprehensive digital library platform
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- Feature 1 -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-8 text-center hover:shadow-lg transition-smooth">
                    <div class="w-16 h-16 bg-blue-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Vast Collection</h3>
                    <p class="text-gray-700">
                        Access thousands of books across multiple genres and categories. Find your next favorite read instantly.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-8 text-center hover:shadow-lg transition-smooth">
                    <div class="w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Secure & Private</h3>
                    <p class="text-gray-700">
                        Your reading preferences and library are kept completely private and secure with enterprise-grade encryption.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-8 text-center hover:shadow-lg transition-smooth">
                    <div class="w-16 h-16 bg-purple-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Read Anywhere</h3>
                    <p class="text-gray-700">
                        Access your books on any device - desktop, tablet, or mobile. Seamless reading across all platforms.
                    </p>
                </div>

            </div>
        </div>
    </section>

@endsection