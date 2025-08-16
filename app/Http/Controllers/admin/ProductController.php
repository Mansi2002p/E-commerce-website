<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Validator;



class ProductController extends Controller
{
    //
    public function create()
    {

        $categories = Category::orderBy('name', 'asc')->get();
        $subcategories = Subcategory::orderBy('name', 'asc')->get();
        return view('admin.productcreate', compact('categories', 'subcategories'));
    }

    public function store(Request $request)
    {
        $product = new Product();

        // Validate the inputs
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:10', // Name must only contain alphabets.
            'cate_id' => 'required|exists:categories,cate_id', // Cate_id must exist in 'categories' table.
            'subcate_id' => 'required|exists:subcategories,subcate_id', // Subcate_id must exist in 'subcategories' table.
            'price' => 'required|numeric|min:1', // Price must be numeric and at least 1.
            'discount' => 'required|numeric',
            'description' => 'required|min:5|max:255',
            'features' => 'required|min:1', // Features must be an array with at least one item.
            'stock' => 'required|integer|min:0', // Stock must be an integer and at least 0.
            'image' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Create subcategory instance
        $product = new Product();
        $product->name = $request->name;
        $product->cate_id = $request->cate_id;
        $product->subcate_id = $request->subcate_id;
        $product->price = $request->price;
        $product->discount = $request->discount;
        $product->description = $request->description;
        $product->features = $request->features;
        $product->stock = $request->stock;

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('uploads', 'public');
        } else {
            return back()->withErrors(['image' => 'No file uploaded!']);
        }

        $product->save();

        return redirect()->route('admin.products.list')->with('success', 'Subcategory created successfully!');
    }

    // List all subcategories
    // Corrected ProductList Method
    public function ProductList()
{
    $products = Product::with(['category', 'subcategory'])->orderBy('name', 'asc')->get();

    return view('admin.productlist', ['productlist' => $products]);
    dd($product);
}


    public function edit(Request $request)
    {
        // dd($request->all());

        $product = Product::find($request->id);
        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $categories = Category::orderBy('name', 'asc')->get();
        $subcategories = Subcategory::orderBy('name', 'asc')->get();

        return view('admin.productedit', [
            'product' => $product,
            'categories' => $categories,
            'subcategories' => $subcategories,
        ]);
    }

    public function update(Request $request)
    {
        // dd($id);
        //  dd($request->all());
        $data = $request->except('image'); // Exclude file from being directly filled
        $product = Product::find($request->id);
        // dd($product);
        if (!$product) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        // Check if a new file is uploaded
        if ($request->hasFile('image')) {

            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            // dd($category);
            // Store the new photo
            $newPhotoPath = $request->file('image')->store('uploads', options: 'public');

            $data['image'] = $newPhotoPath; // Update photo path in data array
        }

        // Update student with new data
        $product->fill($data)->save();
        // dd($category);

        return redirect('admin/products/list')->with('success', 'Product success Update.');
    }

    public function delete(Request $request)
    {

        $data = $request->all();
        $product = Product::find($request->id);
        if ($product) {
            $product->delete();
            return redirect('admin/products/list')->with('success', 'Category successfully deleted.');
        }
    }
    public function showProducts()
{
    $productlist = Product::all(); // Fetch products from the database
    return view('home', compact('productlist')); // Pass to the view
    return view('shop', compact('productlist')); // Pass to the view

}


public function showPro() {
    // Fetch products from the database
    $productlist = DB::table('products')->get();

    // Pass the data to the view
    return view('shop', compact('productlist'));
}

}
