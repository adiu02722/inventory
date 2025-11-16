<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:products',
            'barcode' => 'nullable|string|max:100|unique:products',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);
        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:products,code,' . $id,
            'barcode' => 'nullable|string|max:100|unique:products,barcode,' . $id,
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);
        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }

    /**
     * Generate QR code image for a product.
     */
    public function barcode(string $id)
    {
        $product = Product::findOrFail($id);

        if (!$product->barcode) {
            abort(404, 'QR code not found');
        }

        $qrCode = new QrCode($product->barcode);

        $writer = new SvgWriter();
        $result = $writer->write($qrCode);

        return response($result->getString())->header('Content-Type', 'image/svg+xml');
    }

    /**
     * Download QR code as PNG for a product.
     */
    public function downloadBarcode(string $id)
    {
        $product = Product::findOrFail($id);

        if (!$product->barcode) {
            abort(404, 'QR code not found');
        }

        $qrCode = new QrCode($product->barcode);

        $writer = new \Endroid\QrCode\Writer\PngWriter();
        $result = $writer->write($qrCode);

        $filename = 'barcode_' . $product->code . '.png';

        return response($result->getString())
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Download multiple barcodes as ZIP.
     */
    public function downloadMultipleBarcodes(Request $request)
    {
        $productIds = $request->input('product_ids', []);

        if (empty($productIds)) {
            return back()->with('error', 'Pilih produk terlebih dahulu');
        }

        $products = Product::whereIn('id', $productIds)->whereNotNull('barcode')->get();

        if ($products->isEmpty()) {
            return back()->with('error', 'Tidak ada produk dengan barcode yang valid');
        }

        $zipFileName = 'barcodes_' . now()->format('Y-m-d_H-i-s') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);

        // Ensure temp directory exists
        $tempDir = storage_path('app/temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) !== TRUE) {
            return back()->with('error', 'Gagal membuat file ZIP');
        }

        foreach ($products as $product) {
            $qrCode = new QrCode($product->barcode);

            $writer = new \Endroid\QrCode\Writer\PngWriter();
            $result = $writer->write($qrCode);

            $filename = 'barcode_' . $product->code . '.png';
            $zip->addFromString($filename, $result->getString());
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend();
    }
}
