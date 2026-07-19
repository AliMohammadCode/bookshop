<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function newestBooks()
{
    $books = Book::with('category')->latest()->paginate(12);
    $title = 'جدیدترین کتاب‌ها';
    return view('pages.category-books', compact('books', 'title'));
}

    public function comingSoon()
    {
        return view('pages.coming-soon');
    }

    public function categoryBooks($slug)
{
    $category = Category::where('slug', $slug)->firstOrFail();
    $books = Book::with('category')->where('category_id', $category->id)->paginate(12);
    $title = $category->name;
    return view('pages.category-books', compact('books', 'title'));
}
}