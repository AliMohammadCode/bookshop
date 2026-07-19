<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ویرایش پروفایل</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

    {{-- هدر --}}
    <nav class="bg-white shadow-lg p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-600">کتابسرای الفبا</a>
            <a href="{{ route('profile.index') }}" class="text-gray-600 hover:text-blue-600">
                <i class="fas fa-arrow-right ml-1"></i> بازگشت به پروفایل
            </a>
        </div>
    </nav>

    {{-- فرم ویرایش --}}
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">✏️ ویرایش اطلاعات</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" class="bg-white rounded-lg shadow p-6">
            @csrf
            @method('PUT')

            {{-- نام --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="name">
                    نام کامل
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ایمیل --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="email">
                    ایمیل
                </label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- پسورد جدید --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="password">
                    رمز عبور جدید (اختیاری)
                </label>
                <input type="password" name="password" id="password" placeholder="برای تغییر رمز عبور وارد کنید"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- تکرار پسورد --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2" for="password_confirmation">
                    تکرار رمز عبور جدید
                </label>
                <input type="password" name="password_confirmation" id="password_confirmation" 
                       placeholder="تکرار رمز عبور جدید"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            {{-- دکمه‌ها --}}
            <div class="flex justify-between">
                <a href="{{ route('profile.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg transition">
                    <i class="fas fa-times ml-1"></i> انصراف
                </a>
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                    <i class="fas fa-save ml-1"></i> ذخیره تغییرات
                </button>
            </div>
        </form>
    </div>

</body>
</html>