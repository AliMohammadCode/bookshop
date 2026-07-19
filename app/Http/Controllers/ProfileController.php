<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // نمایش پروفایل کاربر
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    // فرم ویرایش پروفایل
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // به‌روزرسانی اطلاعات کاربر
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile.index')
            ->with('success', 'اطلاعات شما با موفقیت به‌روزرسانی شد!');
    }
}