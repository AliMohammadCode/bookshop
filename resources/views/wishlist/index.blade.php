<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>کتاب‌های ذخیره شده</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

    {{-- هدر --}}
    <nav class="bg-white shadow-lg p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-600">کتابسرای الفبا</a>
            <div class="flex items-center space-x-4 space-x-reverse">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600">
                    <i class="fas fa-home ml-1"></i> صفحه اصلی
                </a>
                <a href="{{ route('profile.index') }}" class="text-gray-600 hover:text-blue-600">
                    <i class="fas fa-user ml-1"></i> حساب کاربری
                </a>
            </div>
        </div>
    </nav>

    {{-- محتوا --}}
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">کتاب‌های ذخیره شده</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($wishlists->isEmpty())
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <i class="fas fa-heart text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-xl">هیچ کتابی در لیست ذخیره‌ها وجود ندارد!</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 bg-blue-500 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    شروع خرید
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($wishlists as $wishlist)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                        <a href="{{ route('books.show', $wishlist->book) }}" class="block">
                            <div class="h-48 bg-gray-200 flex items-center justify-center">
                                @if($wishlist->book->image)
                                    <img src="{{ asset('storage/' . $wishlist->book->image) }}" 
                                         alt="{{ $wishlist->book->title }}" 
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-gray-400 text-4xl">📖</span>
                                @endif
                            </div>
                        </a>
                        <div class="p-4">
                            <a href="{{ route('books.show', $wishlist->book) }}" class="block">
                                <h3 class="font-bold text-gray-800 text-sm mb-1 truncate hover:text-blue-600">
                                    {{ $wishlist->book->title }}
                                </h3>
                            </a>
                            <p class="text-gray-600 text-xs mb-2">{{ $wishlist->book->author }}</p>
                            <p class="text-blue-600 font-bold text-lg">{{ number_format($wishlist->book->price) }} تومان</p>
                            
                            <div class="mt-3 flex gap-2">
                                <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $wishlist->book->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 rounded-lg text-sm transition">
                                        <i class="fas fa-cart-plus ml-1"></i> سبد خرید
                                    </button>
                                </form>
                                <form action="{{ route('wishlist.remove', $wishlist->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</body>
</html>