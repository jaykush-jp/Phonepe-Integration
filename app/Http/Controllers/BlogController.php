<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog');
    }

    public function generate(Request $request, AIService $ai)
    {
        $blog = $ai->generateBlog($request->topic);

        return response()->json([
            'blog' => $blog
        ]);
    }
}
