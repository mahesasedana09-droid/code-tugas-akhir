<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Outlet;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->whereHas('products', fn ($q) => $q->visible())
            ->with(['products' => fn ($q) => $q->visible()->select('id', 'category_id', 'price_unit')])
            ->orderBy('id')
            ->get();

        $featured = Product::query()
            ->visible()
            ->with(['category', 'activeMaterials'])
            ->orderByDesc('is_featured')
            ->latest('updated_at')
            ->take(4)
            ->get();

        $outletCount = Outlet::count();

        return view('public.home', compact('categories', 'featured', 'outletCount'));
    }
}
