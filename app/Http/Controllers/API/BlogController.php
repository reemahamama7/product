<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;

class BlogController extends Controller {
    /**
    * Display a listing of the resource.
    */

     public function index(Request $request)
    {
        $query = Blog::query()->with('category');

        // فلترة حسب التصنيف
        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // بحث
        if ($request->has('search') && $request->search !== '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // ترتيب
        if ($request->sort === 'discount') {
            $query->orderBy('id', 'desc');
        }

        // ترقيم
        $blogs = $query->paginate($request->get('limit', 6));

        return response()->json($blogs);
    }

    // ✅ آخر المقالات
    public function recent(Request $request)
    {
        $limit = $request->get('limit', 5);
        $blogs = Blog::latest()->take($limit)->get();

        return response()->json(['data' => $blogs]);
    }

    // ✅ تفاصيل مقالة
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->with('category')->firstOrFail();

        return response()->json($blog);
    }
}