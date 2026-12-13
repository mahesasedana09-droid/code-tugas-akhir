<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Material;
use App\Models\Outlet;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'outlet' => auth()->user()->outlet?->loadMissing('priceRegion'),
            'stats' => [
                'categories' => Category::count(),
                'products' => Product::count(),
                'materials' => Material::count(),
                'outlets' => Outlet::count(),
            ],
            'recent' => Product::with('category')->latest('updated_at')->take(5)->get(),
        ]);
    }
}
