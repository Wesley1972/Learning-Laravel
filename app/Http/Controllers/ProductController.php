<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Symfony\Contracts\Service\Attribute\Required;

class ProductController extends Controller
{

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('product.index')
            ->with('status', 'Product deleted');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'Required',
            'description' => 'nullable',
            'size' => 'Required',
        ]);

        $product->name = $request->name;
        $product->description = $request->description;
        $product->size = $request->size;

        $product->save();

        return redirect()->route('products.show', $product)
            ->with('status', 'Product updeted');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }
    public function index()
    {
        $products = Product::orderBy('created_at')->paginate(3);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'Required',
            'description' => 'nullable',
            'size' => 'Required',

        ]);

        $product = new Product;

        $product->name = $request->name;
        $product->description = $request->description;
        $product->size = $request->size;

        $product->save();

        return redirect()->route('product.index')
            ->with('status', 'Product added');
    }

    public function show(string $id)
    {

        $product = Product::find($id);

        if ($product === null) {
            return view('products.productNotFound');
        }

        return view('products.show', compact('product'));
    }
}
// make the explainations short and into the point