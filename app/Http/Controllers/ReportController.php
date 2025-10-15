<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\DB;


class ReportController extends Controller
{
    public function index()
    {

        $totalProducts = Product::count();

        $totalValue = Product::sum(DB::raw('price * stock'));

        $lowStockProducts = Product::where('stock', '<', 10)->get();

        $topCategory = Category::withCount('products')
                        ->orderBy('products_count', 'desc')
                        ->first();

        $avgByCategory = Category::with(['products' => function ($q) {
            $q->selectRaw('category_id, AVG(price) as avg_price')->groupBy('category_id');
        }])->get();

        return view('reports.index', compact(
            'totalProducts',
            'totalValue',
            'lowStockProducts',
            'topCategory',
            'avgByCategory'
        ));
    }
}
