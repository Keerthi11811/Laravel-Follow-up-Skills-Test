<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProductController extends Controller
{
    private $disk = 'local';
    private $filename = 'products.json';

    public function index()
    {
        return view('products.index');
    }

    public function getData()
    {
        return response()->json($this->getStoredProducts());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|string',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $products = $this->getStoredProducts();
        
        if (!empty($validated['id'])) {
            foreach ($products as &$product) {
                if ($product['id'] === $validated['id']) {
                    $product['product_name'] = $validated['product_name'];
                    $product['quantity'] = (int)$validated['quantity'];
                    $product['price'] = (float)$validated['price'];
                    break;
                }
            }
        } else {
            $products[] = [
                'id' => uniqid(),
                'product_name' => $validated['product_name'],
                'quantity' => (int)$validated['quantity'],
                'price' => (float)$validated['price'],
                'created_at' => Carbon::now()->toDateTimeString(),
            ];
        }

        usort($products, fn($a, $b) => strcmp($b['created_at'], $a['created_at']));

        Storage::disk($this->disk)->put($this->filename, json_encode($products, JSON_PRETTY_PRINT));

        return response()->json(['success' => true]);
    }

    private function getStoredProducts()
    {
        if (!Storage::disk($this->disk)->exists($this->filename)) {
            return [];
        }
        return json_decode(Storage::disk($this->disk)->get($this->filename), true) ?? [];
    }
}