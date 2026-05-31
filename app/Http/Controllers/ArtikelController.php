<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $query = Artikel::published()->latest('published_at');

        if ($request->category) {
            $query->byCategory($request->category);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $artikels = $query->paginate(9)->withQueryString();
        $categories = Artikel::categories();
        $latest = Artikel::published()->take(5)->get();

        return view('artikel.index', compact('artikels', 'categories', 'latest'));
    }

    public function show($slug)
    {
        $artikel = Artikel::published()->where('slug', $slug)->firstOrFail();
        $artikel->timestamps = false;

        $related = Artikel::published()
            ->byCategory($artikel->category)
            ->where('id', '!=', $artikel->id)
            ->take(3)
            ->get();

        return view('artikel.show', compact('artikel', 'related'));
    }
}