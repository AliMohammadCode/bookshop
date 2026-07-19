@extends('layouts.app')

@section('title', 'تماس با ما')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-4xl">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-6 text-center">تماس با ما</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h3 class="text-xl font-bold text-gray-700 mb-4">اطلاعات تماس</h3>
                <div class="space-y-4 text-gray-600">
                    <p><i class="fas fa-map-marker-alt text-blue-500 w-6"></i> اصفهان - خیابان هزارجریب - دانشکده شهید مهاجر</p>
                    <p><i class="fas fa-phone text-blue-500 w-6"></i> ۰۳۱-۱۲۳۴۵۶۷۸</p>
                    <p><i class="fas fa-envelope text-blue-500 w-6"></i> alimf309@gmail.com</p>
                    <p><i class="fas fa-clock text-blue-500 w-6"></i> شنبه تا پنجشنبه: ۸ صبح تا ۴ عصر</p>
                </div>
            </div>
            
            <div>
                <h3 class="text-xl font-bold text-gray-700 mb-4">ارسال پیام</h3>
                <form>
                    <div class="mb-3">
                        <input type="text" placeholder="نام شما" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-3">
                        <input type="email" placeholder="ایمیل شما" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="mb-3">
                        <textarea rows="4" placeholder="پیام شما" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition">
                        ارسال پیام
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection