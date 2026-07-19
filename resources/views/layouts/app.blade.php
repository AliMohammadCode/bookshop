<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'کتابسرای الفبا')</title>
    
    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    {{-- فونت فارسی --}}
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    
    <style>
        * {
            font-family: 'Vazirmatn', sans-serif;
        }
        .hover-blue-btn:hover {
            background-color: #2a5ce5 !important;
            color: white !important;
            border-color: #2a5ce5 !important;
        }
    </style>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100">

    {{-- ========== HEADER ========== --}}
    <nav class="bg-white shadow-lg sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                {{-- لوگو --}}
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/logo.png') }}" alt="کتابسرای الفبا" class="h-10 w-auto">
                    <span class="text-2xl font-bold text-blue-600 mr-2 hidden sm:inline">کتابسرای الفبا</span>
                </a>

                {{-- منوی دسکتاپ --}}
                <div class="hidden lg:flex items-center space-x-2 space-x-reverse flex-wrap">
                    @if(request()->route()->getName() != 'home')
                        <a href="{{ route('home') }}" class="px-3 py-1.5 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm">
                            صفحه اصلی
                        </a>
                    @endif

                    <div class="relative inline-block" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="px-3 py-1.5 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm flex items-center">
                            دسته‌بندی‌ها
                            <i class="fas fa-chevron-down mr-1 text-xs"></i>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             class="absolute right-0 mt-0 w-48 bg-white rounded-lg shadow-lg py-2 z-50 border border-gray-200"
                             @mouseenter="open = true"
                             @mouseleave="open = false">
                            @php
                                $categories = \App\Models\Category::all();
                            @endphp
                            @forelse($categories as $category)
                                <a href="{{ route('category.books', $category->slug) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600 transition">
                                    {{ $category->name }}
                                </a>
                            @empty
                                <span class="block px-4 py-2 text-sm text-gray-400">دسته‌بندی موجود نیست</span>
                            @endforelse
                        </div>
                    </div>

                    <a href="{{ route('newest.books') }}" class="px-3 py-1.5 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm">
                        جدیدترین کتاب‌ها
                    </a>
                    <a href="{{ route('coming.soon') }}" class="px-3 py-1.5 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm">
                        کتاب‌های در دست چاپ
                    </a>
                    <a href="{{ route('about') }}" class="px-3 py-1.5 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm">
                        درباره ما
                    </a>
                    <a href="{{ route('contact') }}" class="px-3 py-1.5 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm">
                        تماس با ما
                    </a>

                    <form action="{{ route('books.search') }}" method="GET" class="flex-1 max-w-xs mx-2">
                        <div class="relative">
                            <input type="text" name="search" placeholder="جستجوی کتاب..." 
                                   class="w-full px-4 py-1.5 pr-8 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <button type="submit" class="absolute left-0 top-0 h-full px-2 text-gray-500">
                                <i class="fas fa-search text-sm"></i>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- منوی راست --}}
                <div class="flex items-center space-x-4 space-x-reverse">
                    @auth
                        <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-blue-600">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', Auth::id())->count();
                            @endphp
                            @if($cartCount > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>

                        <div class="relative hidden sm:block" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" class="flex items-center text-gray-700 hover:text-blue-600 focus:outline-none">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span class="hidden md:inline mr-1">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs mr-1"></i>
                            </button>
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                                <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user ml-2"></i> حساب کاربری
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full text-right px-4 py-2 text-red-600 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt ml-2"></i> خروج
                                    </button>
                                </form>
                            </div>
                        </div>

                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 hidden sm:inline">
                            <i class="fas fa-user text-xl"></i>
                            <span class="hidden md:inline">ورود</span>
                        </a>
                        <a href="{{ route('register') }}" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm hidden sm:inline">
                            ثبت‌نام
                        </a>
                    @endauth

                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-gray-700 hover:text-blue-600 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            {{-- منوی موبایل --}}
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform -translate-y-10"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 class="lg:hidden mt-4 pt-4 border-t border-gray-200">
                <div class="flex flex-col space-y-3 space-y-reverse">
                    @if(request()->route()->getName() != 'home')
                        <a href="{{ route('home') }}" class="px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm text-center">
                            صفحه اصلی
                        </a>
                    @endif

                    <div x-data="{ categoriesOpen: false }" class="border border-gray-300 rounded-lg overflow-hidden">
                        <button @click="categoriesOpen = !categoriesOpen" 
                                class="w-full px-3 py-2 text-gray-700 hover-blue-btn transition duration-200 text-sm flex items-center justify-between">
                            <span>دسته‌بندی‌ها</span>
                            <i class="fas fa-chevron-down text-xs" :class="categoriesOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="categoriesOpen" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             class="bg-gray-50">
                            @php
                                $categories = \App\Models\Category::all();
                            @endphp
                            @forelse($categories as $category)
                                <a href="{{ route('category.books', $category->slug) }}" 
                                   class="block px-6 py-2 text-sm text-gray-700 hover:bg-gray-200 hover:text-blue-600 transition border-t border-gray-200">
                                    {{ $category->name }}
                                </a>
                            @empty
                                <span class="block px-6 py-2 text-sm text-gray-400 border-t border-gray-200">دسته‌بندی موجود نیست</span>
                            @endforelse
                        </div>
                    </div>

                    <a href="{{ route('newest.books') }}" class="px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm text-center">
                        جدیدترین کتاب‌ها
                    </a>
                    <a href="{{ route('coming.soon') }}" class="px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm text-center">
                        کتاب‌های در دست چاپ
                    </a>
                    <a href="{{ route('about') }}" class="px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm text-center">
                        درباره ما
                    </a>
                    <a href="{{ route('contact') }}" class="px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover-blue-btn transition duration-200 text-sm text-center">
                        تماس با ما
                    </a>

                    <form action="{{ route('books.search') }}" method="GET" class="mt-2">
                        <div class="relative">
                            <input type="text" name="search" placeholder="جستجوی کتاب..." 
                                   class="w-full px-4 py-2 pr-8 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <button type="submit" class="absolute left-0 top-0 h-full px-3 text-gray-500">
                                <i class="fas fa-search text-sm"></i>
                            </button>
                        </div>
                    </form>

                    @auth
                        <div class="border-t border-gray-200 pt-3 mt-2">
                            <a href="{{ route('profile.index') }}" class="block px-3 py-2 text-gray-700 rounded-lg hover:bg-gray-100 transition text-center">
                                <i class="fas fa-user ml-2"></i> حساب کاربری
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="block w-full px-3 py-2 text-red-600 rounded-lg hover:bg-gray-100 transition text-center">
                                    <i class="fas fa-sign-out-alt ml-2"></i> خروج
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="border-t border-gray-200 pt-3 mt-2 flex flex-col space-y-2">
                            <a href="{{ route('login') }}" class="px-3 py-2 text-gray-700 rounded-lg hover:bg-gray-100 transition text-center">
                                <i class="fas fa-user ml-2"></i> ورود
                            </a>
                            <a href="{{ route('register') }}" class="px-3 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-lg transition text-center">
                                ثبت‌نام
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ========== محتوای اصلی ========== --}}
    <main>
        @yield('content')
    </main>

    {{-- ========== FOOTER ========== --}}
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-right">
                <div>
                    <h3 class="text-xl font-bold mb-4">کتابسرای الفبا</h3>
                    <p class="text-gray-400">بهترین کتاب‌ها را با بهترین قیمت پیدا کنید.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">لینک‌های مفید</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('books.index') }}" class="hover:text-white">کتاب‌ها</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white">درباره ما</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white">تماس با ما</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">تماس با ما</h4>
                    <p class="text-gray-400">ایمیل: info@alefba.com</p>
                    <p class="text-gray-400">تلفن: ۰۲۱-۱۲۳۴۵۶۷۸</p>
                    <p class="text-gray-400">آدرس: تهران، خیابان ولیعصر</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-6 pt-6 text-center text-gray-400">
                <p>© 2026 کتابسرای الفبا - ساخته شده توسط علی محمد فضائلی</p>
            </div>
        </div>
    </footer>

    {{-- پیام موفقیت --}}
    @if(session('success'))
        <div class="fixed bottom-4 right-4 bg-green-100 border border-green-400 text-green-700 px-6 py-3 rounded-lg shadow-lg z-50">
            {{ session('success') }}
        </div>
    @endif

</body>
</html>