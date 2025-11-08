<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{

    public function welcome() {
        return view('pages.products.welcome');
    }
    public function index() 
    {
        $products = Product::with('category')->get();

        return view('pages.products.index', [
            "products" => $products,
        ]);
    }

    public function create() 
    {
        $categories = Category::all();

        return view('pages.products.create', [
            "categories" => $categories,
        ]);
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'sku' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
        ]); 

        Product::where('id', $id)->update([
            "name" => $request->input('name'),
            "description" => $request->input('description'),
            "sku" => $request->input('sku'),
            "stock" => $request->input('stock'),
            "price" => $request->input('price'),
            "category_id" => $request->input('category_id'),
        ]);

        return redirect('/');
    }

    public function store(Request $request) {

        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'sku' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
        ]); 

        Product::create([
            "name" => $request->input('name'),
            "description" => $request->input('description'),
            "sku" => $request->input('sku'),
            "stock" => $request->input('stock'),
            "price" => $request->input('price'),
            "category_id" => $request->input('category_id'),
        ]);

        return redirect('/');
    }

    public function delete($id) {
        $product = Product::where('id', $id);
        $product->delete();

        return redirect('/');
    }

    public function edit($id) {
        $categories = Category::all();
        $product = Product::findOrFail($id);

        return view('pages.products.edit', [
            "categories" => $categories,
            "product" => $product,
        ]);
    }


} 
