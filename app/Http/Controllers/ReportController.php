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
        $productFound = true;

        // Search by product code if provided
        if ($searchCode) {
            $product = Product::where('code', $searchCode)->first();
            if ($product) {
                $productId = $product->id;
                $productFound = true;
            } else {
                // If no product found, return empty results (include history as empty collection)
                return view('reports.index', [
                    'products' => $products,
                    'stockIns' => collect(),
                    'stockOuts' => collect(),
                    'history' => collect(),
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

        // Build a combined history collection combining stock ins and outs
        $historyIns = $stockIns->map(fn($i) => (object)[
            'id' => $i->id,
            'type' => 'in',
            'qty' => $i->qty,
            'product' => $i->product,
            'note' => $i->note,
            'created_at' => $i->created_at,
        ]);
        $historyOuts = $stockOuts->map(fn($o) => (object)[
            'id' => $o->id,
            'type' => 'out',
            'qty' => $o->qty,
            'product' => $o->product,
            'note' => $o->note,
            'created_at' => $o->created_at,
        ]);

        $history = $historyIns->merge($historyOuts)
            ->sortByDesc(fn($h) => $h->created_at)
            ->values();

        return view('reports.index', compact('products', 'stockIns', 'stockOuts', 'history', 'productId', 'start', 'end', 'searchCode', 'productFound'));
    }
}
