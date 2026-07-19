<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سبد خرید</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

    {{-- هدر ساده --}}
    <nav class="bg-white shadow-lg p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-600">کتابسرای الفبا</a>
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600">
                <i class="fas fa-arrow-right ml-1"></i> صفحه اصلی
            </a>
        </div>
    </nav>

    {{-- محتوای سبد خرید --}}
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">سبد خرید</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($cartItems->isEmpty())
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-xl">سبد خرید شما خالی است!</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 bg-blue-500 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    شروع خرید
                </a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">کتاب</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">تعداد</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">قیمت</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">جمع</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($cartItems as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-12 h-16 bg-gray-200 rounded flex items-center justify-center ml-3">
                                            @if($item->book->image)
                                                <img src="{{ asset('storage/' . $item->book->image) }}" 
                                                     alt="{{ $item->book->title }}" 
                                                     class="w-full h-full object-cover rounded">
                                            @else
                                                <span class="text-gray-400 text-2xl">📖</span>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-bold">{{ $item->book->title }}</p>
                                            <p class="text-sm text-gray-500">{{ $item->book->author }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="inline-flex items-center">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                               min="1" max="99"
                                               class="w-16 px-2 py-1 border rounded text-center">
                                        <button type="submit" class="mr-2 text-blue-500 hover:text-blue-700">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-center">{{ number_format($item->book->price) }} تومان</td>
                                <td class="px-6 py-4 text-center font-bold">{{ number_format($item->book->price * $item->quantity) }} تومان</td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-left font-bold text-lg">جمع کل:</td>
                            <td class="px-6 py-4 text-center font-bold text-xl text-blue-600">{{ number_format($total) }} تومان</td>
                            <td class="px-6 py-4"></td>
                        </tr>
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-left">
                                <a href="#" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition inline-block">
                                    <i class="fas fa-credit-card ml-2"></i> پرداخت
                                </a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

</body>
</html>