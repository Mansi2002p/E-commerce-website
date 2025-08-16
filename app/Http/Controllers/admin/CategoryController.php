<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\Storage;

use App\Models\category;

class CategoryController extends Controller
{
    // category Listing
    public function create()
    {
        return view("admin.categorycreate");
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:10',
            'slug' => 'required',
            'image' => 'required|file|mimes:jpg,jpeg,png|max:2048',
           
        ]);
            $category = new Category();
            $category->name = $request->name;
            $category->slug = $request->slug;
          
    
            if ($request->hasFile('image')) {
                $category->image = $request->file('image')->store('uploads', 'public');
                $fileNameArray = explode("/", $category->image);
                $fileName = end($fileNameArray);
            } else {
                return back()->withErrors(['image' => 'No file uploaded!']);
            }
            // dd($category);
            $category->save();
            return redirect()->route('admin.categories.list')->with('success', 'Category created successfully!');
        
    }
    
    

    public function CategoryList()
    {
        $categories = Category::all(); 
        // dd($categories);// Fetch all categories
        return view('admin.categorylist', ['categorylist' => $categories]);
    }



    public function edit(Request $request){
            // return view('admin.categoryedit');
            $category = category::find(id: $request->id);
            // dd($category);
        if (!$category) {
          return redirect()->back()->with('error', 'Category not found.');
        }
        return view(view: 'admin.categoryedit', data: compact(var_name: 'category'));
    }

    public function update(Request $request){
        // dd($request->all());
        $data = $request->except('file'); // Exclude file from being directly filled
        $category = category::find($request->id);
        // dd($category);
        if (!$category) {
            return redirect()->back()->with('error', 'Student not found.');
        }
    
        // Check if a new file is uploaded
        if ($request->hasFile('image')) {
           
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            // dd($category);
            // Store the new photo
            $newPhotoPath = $request->file('image')->store('uploads', options: 'public');

            $data['image'] = $newPhotoPath; // Update photo path in data array
        }
    
        // Update student with new data
        $category->fill($data)->save();
        // dd($category);
    
        return redirect('http://127.0.0.1:8000/admin/categories/list')->with('success', 'Category success Update.');

    }

    public function delete(Request $request){

        $data = $request->all();
        $category= category::find($request->id);
      if ($category) {
        $category->delete();
        return redirect('http://127.0.0.1:8000/admin/categories/list')->with('success', 'Category successfully deleted.');
    }
}
public function updateStatus(Request $request){
    // dd($request->all());

    $category = category::find($request->id);
    if($category = category::find($request->id)){
        if($category->status){
            $category->status=0;
        }else{
            $category->status=1;
        }
        $category->save();

        return response()->json([
            'success' => true,
            'status' => $category->status, // Return the updated status
        ]);
    }
    // return back();
    return response()->json([
        'success' => false,
        'message' => 'Student not found.', // Return an error if not found
    ]);
}
}

