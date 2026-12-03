<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\AdCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $categories = AdCategory::where('is_active', true)->orderBy('id')->get();
        $query = Ad::with('gallery')->where('status', 'active')->latest();
        if ($request->filled('category')) {
            $slug = $request->category;
            $cat = $categories->firstWhere('slug', $slug) ?? $categories->firstWhere('name', $slug);
            if ($cat) $query->where('category', $cat->name);
            else $query->where('category', $slug);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->search.'%')
                  ->orWhere('description', 'like', '%'.$request->search.'%')
                  ->orWhere('city', 'like', '%'.$request->search.'%');
            });
        }
        if ($request->sort === 'price_low') $query->orderBy('price', 'asc');
        if ($request->sort === 'price_high') $query->orderBy('price', 'desc');
        $ads = $query->paginate(24)->withQueryString();
        return view('theme.store.index', compact('ads', 'categories'));
    }

    public function category($slug)
    {
        $categories = AdCategory::where('is_active', true)->orderBy('id')->get();
        $category = $categories->firstWhere('slug', $slug);
        if (!$category) {
            $category = $categories->first(function ($c) use ($slug) {
                return Str::slug($c->name) === $slug;
            });
        }
        abort_if(!$category, 404);
        $ads = Ad::with('gallery')->where('status', 'active')->where('category', $category->name)->latest()->paginate(24);
        $view = 'theme.store.' . $slug;
        if (!view()->exists($view)) $view = 'theme.store.category';
        return view($view, compact('ads', 'categories', 'category'));
    }

    public function show($id)
    {
        $ad = Ad::with('gallery')->findOrFail($id);

        $related = Ad::with('gallery')
            ->where('status', 'active')
            ->where('category', $ad->category)
            ->where('id', '!=', $ad->id)
            ->latest()->take(8)->get();

        // Category ka slug banao - Perfumes -> perfumes, Real Estate -> real-estate
        $catSlug = Str::slug($ad->category ?? '');

        // 1. Pehle dekho is category ka apna product page ha?
        //    theme.store.product.perfumes -> resources/views/theme/store/product/perfumes.blade.php
        $view = 'theme.store.product.' . $catSlug;
        if (view()->exists($view)) {
            return view($view, compact('ad', 'related'));
        }

        // 2. Nahi ha to generic product page
        //    theme.store.product.show
        return view('theme.store.product.show', compact('ad', 'related'));
    }
}
