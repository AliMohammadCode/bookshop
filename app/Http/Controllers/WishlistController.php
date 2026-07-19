<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // نمایش لیست ذخیره‌ها
    public function index()
    {
        $wishlists = Wishlist::with('book')->where('user_id', Auth::id())->get();
        return view('wishlist.index', compact('wishlists'));
    }

    // افزودن/حذف از ذخیره‌ها (Toggle)
    public function toggle(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id'
        ]);

        $wishlist = Wishlist::where('user_id', Auth::id())
                            ->where('book_id', $request->book_id)
                            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['status' => 'removed', 'message' => 'از ذخیره‌ها حذف شد!']);
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'book_id' => $request->book_id
            ]);
            return response()->json(['status' => 'added', 'message' => 'به ذخیره‌ها اضافه شد!']);
        }
    }

    // حذف از ذخیره‌ها
    public function remove($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->findOrFail($id);
        $wishlist->delete();

        return redirect()->route('wishlist.index')->with('success', 'کتاب از ذخیره‌ها حذف شد!');
    }
}