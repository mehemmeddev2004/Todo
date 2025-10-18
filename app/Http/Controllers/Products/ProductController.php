<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        try {
            $products = Product::latest()->get();

            return Inertia::render('Products/index', [
                'products' => $products->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => (float) $product->price,
                        'stock' => (int) $product->stock,
                        'description' => $product->description,
                        'created_at' => $product->created_at?->format('d.m.Y H:i'),
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage());

            return Inertia::render('Products/index', [
                'products' => [],
                'error' => 'Məhsullar yüklənərkən xəta baş verdi. Zəhmət olmasa daha sonra yenidən yoxlayın.',
            ]);
        }
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return Inertia::render('Products/create');
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0|max:100000',
            'price' => 'required|numeric|min:0|max:999999.99',
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Məhsul adı daxil edilməyib',
            'stock.required' => 'Stok sayı daxil edilməyib',
            'price.required' => 'Qiymət daxil edilməyib',
            'stock.integer' => 'Stok sayı rəqəmlə ifadə olunmalıdır',
            'price.numeric' => 'Qiymət rəqəmlə ifadə olunmalıdır',
            'stock.min' => 'Stok sayı 0-dan az ola bilməz',
            'price.min' => 'Qiymət 0-dan az ola bilməz',
        ]);

        DB::beginTransaction();

        try {
            $product = Product::create($validatedData);
            DB::commit();

            return redirect()
                ->route('products.index')
                ->with('success', 'Məhsul uğurla əlavə olundu!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating product: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Məhsul yaradılarkən xəta baş verdi: ' . $e->getMessage());
        }
    }
}
