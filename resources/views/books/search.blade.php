@extends('layouts.app')

@section('title', 'نتایج جستجو')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            نتایج جستجو برای: "{{ $search }}"
        </h1>
        <a href="{{ route('home') }}" class="text-blue-500 hover:text-blue-700">
            <i class="fas fa-arrow-right ml-1"></i> بازگشت به صفحه اصلی
        </a>
    </div>

    @if($books->isEmpty())
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-xl">هیچ کتابی با این جستجو پیدا نشد!</p>
            <a href="{{ route('home') }}" class="inline-block mt-4 bg-blue-500 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                بازگشت به صفحه اصلی
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($books as $book)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition group">
                    <a href="{{ route('books.show', $book) }}" class="block">
                        <div class="h-72 bg-gray-200 flex items-center justify-center relative overflow-hidden">
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <span class="text-gray-400 text-4xl">📖</span>
                            @endif
                        </div>
                    </a>
                    <div class="p-4">
                        <a href="{{ route('books.show', $book) }}" class="block">
                            <h3 class="font-bold text-gray-800 text-sm mb-1 truncate hover:text-blue-600">{{ $book->title }}</h3>
                        </a>
                        <p class="text-gray-600 text-xs mb-2">{{ $book->author }}</p>
                        <div class="flex justify-between items-center">
                            <p class="text-blue-600 font-bold text-lg">{{ number_format($book->price) }} تومان</p>
                            
                            @auth
                                <button onclick="toggleWishlist({{ $book->id }})" 
                                        class="text-2xl focus:outline-none transition hover:scale-110"
                                        id="wishlist-btn-{{ $book->id }}">
                                    @php
                                        $isWishlisted = \App\Models\Wishlist::where('user_id', Auth::id())
                                                                ->where('book_id', $book->id)
                                                                ->exists();
                                    @endphp
                                    <i class="fa{{ $isWishlisted ? 's' : 'r' }} fa-heart text-red-500"></i>
                                </button>
                            @endauth
                        </div>
                        
                        @auth
                            <form action="{{ route('cart.add') }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 rounded-lg text-sm transition">
                                    <i class="fas fa-cart-plus ml-1"></i> افزودن به سبد خرید
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block w-full bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 rounded-lg text-sm text-center transition">
                                برای خرید وارد شوید
                            </a>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@auth
<script>
    function toggleWishlist(bookId) {
        fetch('{{ route('wishlist.toggle') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ book_id: bookId })
        })
        .then(response => response.json())
        .then(data => {
            const btn = document.getElementById('wishlist-btn-' + bookId);
            if (data.status === 'added') {
                btn.innerHTML = '<i class="fas fa-heart text-red-500"></i>';
            } else {
                btn.innerHTML = '<i class="far fa-heart text-red-500"></i>';
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>
@endauth
@endsection