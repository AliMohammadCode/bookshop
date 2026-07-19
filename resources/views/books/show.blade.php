@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex flex-col md:flex-row gap-6">
            {{-- تصویر --}}
            <div class="md:w-1/3">
                @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" 
                         class="w-full rounded-lg shadow">
                @else
                    <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center text-6xl text-gray-400">
                        📖
                    </div>
                @endif
            </div>

            {{-- اطلاعات --}}
            <div class="md:w-2/3">
                <h1 class="text-3xl font-bold text-gray-800">{{ $book->title }}</h1>
                <p class="text-xl text-gray-600 mt-2">✍️ {{ $book->author }}</p>
                <p class="text-sm text-gray-500 mt-1">دسته‌بندی: {{ $book->category->name ?? 'بدون دسته‌بندی' }}</p>
                
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-700">{{ $book->description ?? 'توضیحاتی برای این کتاب وارد نشده است.' }}</p>
                </div>

                <div class="mt-6 flex items-center gap-4">
                    <p class="text-3xl font-bold text-blue-600">{{ number_format($book->price) }} تومان</p>
                    <span class="text-sm text-gray-500">موجودی: {{ $book->stock }} عدد</span>
                </div>

                {{-- دکمه‌ها --}}
                <div class="mt-6 flex flex-wrap gap-4">
                    @auth
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition">
                                <i class="fas fa-cart-plus ml-2"></i> افزودن به سبد خرید
                            </button>
                        </form>

                        <button onclick="toggleWishlist({{ $book->id }})" 
                                class="bg-pink-500 hover:bg-pink-700 text-white font-bold py-3 px-6 rounded-lg transition"
                                id="wishlist-btn-{{ $book->id }}">
                            @php
                                $isWishlisted = \App\Models\Wishlist::where('user_id', Auth::id())
                                                        ->where('book_id', $book->id)
                                                        ->exists();
                            @endphp
                            <i class="fa{{ $isWishlisted ? 's' : 'r' }} fa-heart ml-2"></i>
                            {{ $isWishlisted ? 'حذف از ذخیره‌ها' : 'ذخیره کتاب' }}
                        </button>
                    @endauth

                    <a href="{{ route('books.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg transition">
                        <i class="fas fa-arrow-right ml-2"></i> بازگشت
                    </a>
                </div>
            </div>
        </div>
    </div>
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
                btn.innerHTML = '<i class="fas fa-heart ml-2"></i> حذف از ذخیره‌ها';
            } else {
                btn.innerHTML = '<i class="far fa-heart ml-2"></i> ذخیره کتاب';
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>
@endauth
@endsection