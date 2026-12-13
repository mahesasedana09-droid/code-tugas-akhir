<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\View\View;

class OutletController extends Controller
{
    public function __invoke(): View
    {
        return view('public.outlets', ['outlets' => Outlet::query()->orderBy('price_region_id')->orderBy('id')->get()]);
    }
}
