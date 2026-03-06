@extends('library.layouts.app')

@section('title', 'Transaction History - E-Library')

@section('content')
    <section class="bg-blue-600 text-white py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold">Transaction History</h1>
            <p class="mt-1 text-blue-200">Review your borrowing history and manage your transactions.</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm mb-4">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <section class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <form action="{{ route('history.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 mb-8">
                
                <div class="flex flex-wrap gap-2">
                    <button type="submit" name="filter" value="all" class="px-4 py-2 rounded-lg font-medium transition-smooth {{ request('filter', 'all') == 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        All Transactions
                    </button>
                    <button type="submit" name="filter" value="borrowed" class="px-4 py-2 rounded-lg font-medium transition-smooth {{ request('filter') == 'borrowed' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Currently Borrowed
                    </button>
                    <button type="submit" name="filter" value="returned" class="px-4 py-2 rounded-lg font-medium transition-smooth {{ request('filter') == 'returned' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Returned
                    </button>
                    <button type="submit" name="filter" value="overdue" class="px-4 py-2 rounded-lg font-medium transition-smooth {{ request('filter') == 'overdue' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Overdue
                    </button>
                </div>

                <div class="flex-1">
                    <input 
                        type="text" 
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by book title or author..." 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onchange="this.form.submit()"
                    >
                </div>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">Active Borrowings</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $activeCount }}</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-xl">
                            <i class="fas fa-book-open"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">Due Within 7 Days</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $dueSoonCount }}</p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 text-xl">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">Overdue Books</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $lateCount }}</p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center text-red-600 text-xl">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold mb-1">Pending Fines</p>
                            <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalFine, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center text-orange-600 text-xl">
                            <i class="fas fa-credit-card"></i>
                        </div>
                    </div>
                </div>
            </div>

            @if($transactions->count() > 0)
                <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8 hidden md:block">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b-2 border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left font-semibold text-gray-700">Book Title</th>
                                <th class="px-6 py-4 text-left font-semibold text-gray-700">Author</th>
                                <th class="px-6 py-4 text-left font-semibold text-gray-700">Borrowed Date</th>
                                <th class="px-6 py-4 text-left font-semibold text-gray-700">Due Date</th>
                                <th class="px-6 py-4 text-left font-semibold text-gray-700">Status</th>
                                <th class="px-6 py-4 text-center font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $trx)
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition-smooth {{ $trx->status == 'late' ? 'bg-red-50' : '' }}">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ $trx->book->cover_image ? asset('storage/' . $trx->book->cover_image) : 'https://via.placeholder.com/50x60?text=Cover' }}" class="w-12 h-16 object-cover rounded">
                                        <a href="{{ route('book.show', $trx->book->slug) }}" class="font-semibold text-gray-900 hover:text-blue-600 transition-smooth">
                                            {{ $trx->book->title }}
                                        </a>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $trx->book->author }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($trx->borrow_date)->format('M d, Y') }}</td>
                                <td class="px-6 py-4 text-gray-700 font-medium {{ $trx->status == 'late' ? 'text-red-600' : '' }}">{{ \Carbon\Carbon::parse($trx->due_date)->format('M d, Y') }}</td>
                                <td class="px-6 py-4">
                                    @if($trx->status == 'borrowed')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">Active</span>
                                    @elseif($trx->status == 'return_pending')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">Pending Admin</span>
                                    @elseif($trx->status == 'returned')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">Returned</span>
                                    @elseif($trx->status == 'late')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">Overdue</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($trx->status == 'borrowed' || $trx->status == 'late')
                                        <button onclick="openReturnModal({{ $trx->id }}, '{{ addslashes($trx->book->title) }}')" class="text-red-600 hover:text-red-700 font-semibold text-sm bg-red-50 px-3 py-1 rounded transition-smooth" title="Return Book">
                                            <i class="fas fa-undo-alt mr-1"></i> Return
                                        </button>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="md:hidden space-y-4 mb-8">
                    @foreach($transactions as $trx)
                    <div class="bg-white rounded-lg shadow-md p-4 border-l-4 
                        {{ $trx->status == 'returned' ? 'border-gray-400' : ($trx->status == 'late' ? 'border-red-500 bg-red-50' : ($trx->status == 'return_pending' ? 'border-yellow-500' : 'border-green-500')) }}">
                        <div class="mb-3">
                            <div class="flex items-center space-x-3 mb-2">
                                <img src="{{ $trx->book->cover_image ? asset('storage/' . $trx->book->cover_image) : 'https://via.placeholder.com/50x60?text=Cover' }}" class="w-10 h-14 object-cover rounded">
                                <div>
                                    <h3 class="font-semibold text-gray-900 line-clamp-1">{{ $trx->book->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $trx->book->author }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm mb-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Borrowed:</span>
                                <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($trx->borrow_date)->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Due Date:</span>
                                <span class="font-medium text-gray-900 {{ $trx->status == 'late' ? 'text-red-600' : '' }}">{{ \Carbon\Carbon::parse($trx->due_date)->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between mt-2">
                                <span class="text-gray-600">Status:</span>
                                <span>
                                    @if($trx->status == 'borrowed') <span class="text-green-600 font-bold">Active</span>
                                    @elseif($trx->status == 'return_pending') <span class="text-yellow-600 font-bold">Pending</span>
                                    @elseif($trx->status == 'returned') <span class="text-gray-600 font-bold">Returned</span>
                                    @elseif($trx->status == 'late') <span class="text-red-600 font-bold">Overdue</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex gap-2">
                            @if($trx->status == 'borrowed' || $trx->status == 'late')
                                <button onclick="openReturnModal({{ $trx->id }}, '{{ addslashes($trx->book->title) }}')" class="flex-1 flex items-center justify-center space-x-1 bg-red-600 text-white py-2 rounded font-medium hover:bg-red-700 transition-smooth text-sm">
                                    <i class="fas fa-undo-alt"></i> <span>Return</span>
                                </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="flex justify-center">
                    {{ $transactions->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-lg shadow-sm border border-gray-100">
                    <div class="mb-6"><i class="fas fa-inbox text-6xl text-gray-300"></i></div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">No Transactions Found</h2>
                    <p class="text-gray-600 mb-6">You haven't borrowed any books with this filter.</p>
                    <a href="{{ route('books.index') }}" class="inline-flex items-center space-x-2 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-smooth font-semibold">
                        <i class="fas fa-book"></i> <span>Browse Books</span>
                    </a>
                </div>
            @endif

        </div>
    </section>

    @if($totalFine > 0)
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Outstanding Fines</h2>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <table class="w-full">
                    <thead class="bg-orange-50 border-b-2 border-orange-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">Book Title</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">Days Overdue</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">Fine Amount</th>
                            <th class="px-6 py-4 text-left font-semibold text-gray-700">Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overdueTransactions as $trx)
                        <tr class="border-b border-gray-200 hover:bg-orange-50 transition-smooth">
                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $trx->book->title }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $trx->days_late }} days</td>
                            <td class="px-6 py-4"><span class="font-bold text-orange-600">Rp {{ number_format($trx->fine_amount, 0, ',', '.') }}</span></td>
                            <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($trx->due_date)->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 bg-white rounded-lg shadow-md p-6 max-w-md ml-auto border-l-4 border-orange-500">
                <div class="flex justify-between items-center mb-4">
                    <p class="text-lg font-semibold text-gray-900">Total Outstanding Fines:</p>
                    <p class="text-3xl font-bold text-orange-600">Rp {{ number_format($totalFine, 0, ',', '.') }}</p>
                </div>
                <p class="text-sm text-gray-500 mb-4">* Harap lunasi denda langsung ke meja Pustakawan.</p>
            </div>
        </div>
    </section>
    @endif

    <div id="modalReturnOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 transition-opacity hidden" onclick="closeReturnModal()"></div>
    
    <div id="returnModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0 pointer-events-none hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md pointer-events-auto overflow-hidden transform transition-all">
            <div class="bg-red-600 px-6 py-4 flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">Return Confirmation</h3>
                <button type="button" onclick="closeReturnModal()" class="text-white hover:text-gray-200 focus:outline-none">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="p-6">
                <p class="text-gray-700 mb-4">Are you sure you want to return this book?</p>
                <div class="bg-gray-50 p-4 rounded-lg mb-4 border border-gray-200 text-center">
                    <p id="modalBookTitle" class="font-semibold text-gray-900">-</p>
                </div>
                <p class="text-sm text-yellow-700 bg-yellow-50 p-3 rounded mb-6 border border-yellow-100">
                    <i class="fas fa-info-circle mr-1"></i> Once you click "Yes", the status will change to <b>Pending Admin</b>. Please return the physical book to the Librarian immediately to stop fine accumulation.
                </p>

                <form id="returnForm" action="" method="POST" class="flex justify-end space-x-3">
                    @csrf
                    <button type="button" onclick="closeReturnModal()" class="px-4 py-2 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg font-semibold transition-smooth">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-white bg-red-600 hover:bg-red-700 rounded-lg font-semibold transition-smooth">
                        Yes, Return It
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openReturnModal(transactionId, bookTitle) {
            document.getElementById('modalBookTitle').innerText = bookTitle;
            let form = document.getElementById('returnForm');
            form.action = `/history/${transactionId}/return`;

            document.getElementById('modalReturnOverlay').classList.remove('hidden');
            document.getElementById('returnModal').classList.remove('hidden');
        }

        function closeReturnModal() {
            document.getElementById('modalReturnOverlay').classList.add('hidden');
            document.getElementById('returnModal').classList.add('hidden');
        }
    </script>
@endsection

