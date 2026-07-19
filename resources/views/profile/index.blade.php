<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پروفایل کاربری</title>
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
                <a href="{{ route('books.index') }}" class="text-gray-600 hover:text-blue-600">
                    <i class="fas fa-book ml-1"></i> کتاب‌ها
                </a>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('books.create') }}" class="text-green-600 hover:text-green-800">
                        <i class="fas fa-plus ml-1"></i> افزودن کتاب
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-700">
                        <i class="fas fa-sign-out-alt ml-1"></i> خروج
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- محتوای پروفایل --}}
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">پروفایل کاربری</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- اطلاعات کاربر --}}
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="w-20 h-20 bg-blue-500 rounded-full flex items-center justify-center text-white text-3xl font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div class="mr-4">
                        <h2 class="text-2xl font-bold">{{ $user->name }}</h2>
                        <p class="text-gray-500">{{ $user->email }}</p>
                        <span class="inline-block mt-1 px-3 py-1 text-sm rounded-full 
                            {{ $user->isAdmin() ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $user->isAdmin() ? '🛡️ ادمین' : '👤 مشتری' }}
                        </span>
                    </div>
                </div>
                <a href="{{ route('profile.edit') }}" 
                   class="bg-blue-500 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                    <i class="fas fa-edit ml-1"></i> ویرایش
                </a>
            </div>

            <div class="border-t border-gray-200 pt-4 mt-4">
                <h3 class="font-bold text-gray-700 mb-2">📋 اطلاعات حساب</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">تاریخ عضویت</p>
                        <p class="font-medium">{{ $user->created_at->format('Y/m/d') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">آخرین بروزرسانی</p>
                        <p class="font-medium">{{ $user->updated_at->format('Y/m/d') }}</p>
                    </div>
                </div>
            </div>

            {{-- دکمه‌های ادمین --}}
            @if($user->isAdmin())
                <div class="border-t border-gray-200 pt-4 mt-4">
                    <h3 class="font-bold text-gray-700 mb-2">مدیریت سایت</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('dashboard') }}" class="bg-purple-500 hover:bg-purple-700 text-white px-4 py-3 rounded-lg text-center transition">
                            <i class="fas fa-tachometer-alt ml-2"></i> داشبورد مدیریت
                        </a>
                        <a href="{{ route('books.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-3 rounded-lg text-center transition">
                            <i class="fas fa-book ml-2"></i> مدیریت کتاب‌ها
                        </a>
                        <a href="{{ route('categories.index') }}" class="bg-green-500 hover:bg-green-700 text-white px-4 py-3 rounded-lg text-center transition">
                            <i class="fas fa-tags ml-2"></i> مدیریت دسته‌بندی‌ها
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- لینک‌های سبد خرید و ذخیره‌ها --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="{{ route('cart.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
                <div class="text-4xl text-blue-500 mb-3">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">سبد خرید</h3>
                <p class="text-gray-500 text-sm">مشاهده و مدیریت سبد خرید</p>
            </a>
            <a href="{{ route('wishlist.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition text-center">
                <div class="text-4xl text-red-500 mb-3">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800">کتاب‌های ذخیره شده</h3>
                <p class="text-gray-500 text-sm">مشاهده کتاب‌های مورد علاقه</p>
            </a>
        </div>

        {{-- دکمه بازگشت --}}
        <div class="mt-6">
            <a href="{{ route('home') }}" class="text-blue-500 hover:text-blue-700">
                <i class="fas fa-arrow-right ml-1"></i> بازگشت به صفحه اصلی
            </a>
        </div>
    </div>

</body>
</html>