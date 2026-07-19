@extends('layouts.app')

@section('title', 'صفحه اصلی کتابسرای الفبا')

@section('content')
    {{-- ========== اسلایدر فقط عکس ========== --}}
    <section class="relative overflow-hidden" x-data="slider()" 
             @mouseenter="autoPlay = false" 
             @mouseleave="autoPlay = true">

        <div class="relative h-[300px] md:h-[450px] lg:h-[550px] overflow-hidden">
            <template x-for="(slide, index) in slides" :key="index">
                <a :href="slide.link" 
                   x-show="activeSlide === index" 
                   x-transition:enter="transform transition ease-out duration-700"
                   x-transition:enter-start="-translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transform transition ease-in duration-700"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="translate-x-full"
                   class="absolute inset-0 block cursor-pointer">
                    <div class="w-full h-full bg-cover bg-center" :style="'background-image: url(' + slide.image + ');'">
                    </div>
                </a>
            </template>
        </div>

        {{-- دکمه‌های قبلی/بعدی --}}
        <button @click="changeSlide(-1)" 
                class="absolute top-1/2 right-4 -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white p-3 rounded-full transition z-10 backdrop-blur-sm">
            <i class="fas fa-chevron-right text-xl"></i>
        </button>
        <button @click="changeSlide(1)" 
                class="absolute top-1/2 left-4 -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white p-3 rounded-full transition z-10 backdrop-blur-sm">
            <i class="fas fa-chevron-left text-xl"></i>
        </button>

        {{-- نشانگرها --}}
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-3 space-x-reverse z-10">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="activeSlide = index" 
                        class="w-3 h-3 rounded-full transition duration-300"
                        :class="activeSlide === index ? 'bg-white w-8' : 'bg-white/50 hover:bg-white/80'">
                </button>
            </template>
        </div>
    </section>

    <script>
        function slider() {
            return {
                activeSlide: 0,
                autoPlay: true,
                slides: [
                    {
                        image: '{{ asset('images/slider1.png') }}',
                        link: '#'
                    },
                    {
                        image: '{{ asset('images/slider2.jpg') }}',
                        link: '#'
                    },
                    {
                        image: '{{ asset('images/slider3.png') }}',
                        link: '#'
                    }
                ],
                init() {
                    setInterval(() => {
                        if (this.autoPlay) {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        }
                    }, 5000);
                },
                changeSlide(direction) {
                    this.activeSlide = (this.activeSlide + direction + this.slides.length) % this.slides.length;
                }
            }
        }
    </script>

    {{-- ========== تازه‌های نشر ========== --}}
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-right">تازه‌های نشر</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @php
    $books = \App\Models\Book::with('category')
                ->where('show_on_home', true) 
                ->latest()
                ->paginate(10);
@endphp

                @forelse($books as $book)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition group">
                        <a href="{{ route('books.show', $book) }}" class="block">
                            <div class="h-72 bg-gray-200 flex items-center justify-center relative overflow-hidden">
                                @if($book->image)
                                    <img src="{{ asset('storage/' . $book->image) }}" 
                                         alt="{{ $book->title }}" 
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
                @empty
                    <p class="text-gray-500 col-span-full text-center">هیچ کتابی موجود نیست! لطفاً ابتدا کتاب اضافه کنید.</p>
                @endforelse
            </div>

            {{-- ====== صفحه‌بندی ====== --}}
            <div class="mt-8 flex justify-center">
                {{ $books->links() }}
            </div>
        </div>
    </section>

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