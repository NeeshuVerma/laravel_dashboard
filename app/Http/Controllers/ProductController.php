<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        $products = Product::with('category')
            ->active()
            ->when($request->search, function ($query) use ($request) {

                $query->where(
                    'name',
                    'LIKE',
                    "%{$request->search}%"
                );
            })
            ->paginate(5);

        return view(
            'products.index',
            compact('products')
        );
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {

            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('products_images'),
                $imageName
            );
        }

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'is_active' => 1,
            'image' => $imageName
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Added Successfully');
    }

    public function show(Product $product)
    {
        return view(
            'products.show',
            compact('product')
        );
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view(
            'products.edit',
            compact('product', 'categories')
        );
    }


    public function update(Request $request, Product $product)
    {
        //    dd($request->all());
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image'
        ]);

        // existing data automatically comes from $product
        $data = [
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $product->image // default old image
        ];

        // if new image uploaded → replace it
        if ($request->hasFile('image')) {

            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('products_images'),
                $imageName
            );

            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product Updated Successfully');
       
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Product Deleted Successfully'
            );
    }
}
