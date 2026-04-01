<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->get()->sortByDesc('id'); // we will add relation in next step
        return view('products.index', ['products' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $categories = Category::all();
        return view('products.create', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([
            'pcode'    => ['required', 'unique:products'],
            'pname'    => ['required'],
            'unit'     => ['required'],
            'cost'     => ['required', 'numeric'],
            'price'    => ['required', 'numeric'],
            'alert_q'  => ['nullable', 'integer'],
            'image'    => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'cid'      => ['required', 'exists:categories,id']
        ]);

        $data = [
            'pcode'   => request('pcode'),
            'pname'   => request('pname'),
            'unit'    => request('unit'),
            'cost'    => request('cost'),
            'price'   => request('price'),
            'mng'     => request('mng'),
            'alert_q' => request('alert_q'),
            'note'    => request('note'),
            'cid'     => request('cid'),
        ];

        if (request()->hasFile('image')) {
            $data['image'] = request()->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect('/products')->with('success', 'Product created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.show', ['product' => $product]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', ['product' => $product, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        request()->validate([
            'pcode'    => ['required', 'unique:products,pcode,' . $product->id],
            'pname'    => ['required'],
            'unit'     => ['required'],
            'cost'     => ['required', 'numeric'],
            'price'    => ['required', 'numeric'],
            'alert_q'  => ['nullable', 'integer'],
            'image'    => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'cid'      => ['required', 'exists:categories,id']
        ]);

        $data = [
            'pcode'   => request('pcode'),
            'pname'   => request('pname'),
            'unit'    => request('unit'),
            'cost'    => request('cost'),
            'price'   => request('price'),
            'mng'     => request('mng'),
            'alert_q' => request('alert_q'),
            'note'    => request('note'),
            'cid'     => request('cid'),
        ];

        if (request()->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = request()->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect('/products')->with('success', 'Product updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect('/products')->with('success', 'Product deleted!');
    }
}
