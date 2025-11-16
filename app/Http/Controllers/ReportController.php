<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::all();
        $productId = $request->get('product_id');
        $start = $request->get('start');
        $end = $request->get('end');
        $searchCode = $request->get('search_code');

        // Search by product code if provided
        if ($searchCode) {
            $product = Product::where('code', $searchCode)->first();
            if ($product) {
                $productId = $product->id;
            } else {
                // If no product found, return empty results
                return view('reports.index', [
                    'products' => $products,
                    'stockIns' => collect(),
                    'stockOuts' => collect(),
                    'productId' => null,
                    'start' => $start,
                    'end' => $end,
                    'searchCode' => $searchCode,
                    'productFound' => false
                ]);
            }
        }

        $stockIns = StockIn::with('product')
            ->when($productId, fn($q) => $q->where('product_id', $productId))
            ->when($start, fn($q) => $q->whereDate('created_at', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('created_at', '<=', $end))
            ->get();
        $stockOuts = StockOut::with('product')
            ->when($productId, fn($q) => $q->where('product_id', $productId))
            ->when($start, fn($q) => $q->whereDate('created_at', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('created_at', '<=', $end))
            ->get();

        return view('reports.index', compact('products', 'stockIns', 'stockOuts', 'productId', 'start', 'end', 'searchCode'));
    }
}
