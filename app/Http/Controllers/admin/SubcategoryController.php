<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category; // Correct namespace for Category model
use App\Models\Subcategory; // Correct namespace for Subcategory model
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\Storage;

class SubcategoryController extends Controller
{
    // Create subcategory view
    public function create()
    {
        // Fetch all categories for the dropdown
        $categories = Category::orderBy("name", "asc")->get();
        $data['categories'] = $categories;

        return view("admin.subcategorycreate", $data);
    }

    // Store subcategory in the database
    public function store(Request $request)
    {
        // Validate the inputs
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2|max:10',
            'cate_id' => 'required|exists:categories,cate_id',
 // Ensure cate_id is valid
 // Ensure cate_id is valid
            'image' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Create subcategory instance
        $subcategory = new Subcategory();
        $subcategory->name = $request->name;
        $subcategory->cate_id = $request->cate_id; // Assign selected category ID

        if ($request->hasFile('image')) {
            $subcategory->image = $request->file('image')->store('uploads', 'public');
        } else {
            return back()->withErrors(['image' => 'No file uploaded!']);
        }

        $subcategory->save();

        return redirect()->route('admin.subcategories.list')->with('success', 'Subcategory created successfully!');
    }

    // List all subcategories
    public function SubcategoryList()
    {
        // Fetch all subcategories along with their parent category
        $subcategories = Subcategory::with('category')->orderBy('name', 'asc')->get();

        return view('admin.subcategorylist', ['subcategorylist' => $subcategories]);
    }
    public function edit(Request $request)
    {
        $subcategory = Subcategory::find($request->id);
        if (!$subcategory) {
            return redirect()->back()->with('error', 'Subcategory not found.');
        }
    
        $categories = Category::orderBy("name", "asc")->get();
    
        return view('admin.subcategoryedit', [
            'subcategory' => $subcategory,
            'categories' => $categories,
        ]);
    }
    

public function update(Request $request){
    // dd($request->all());
    $subcategory = Subcategory::find($request->id);

        if (!$subcategory) {
            return redirect()->back()->with('error', 'Subcategory not found.');
        }
    $data = $request->except('file'); // Exclude file from being directly filled
    $subcategory = subcategory::find($request->id);
    // dd($category);
    if (!$subcategory) {
        return redirect()->back()->with('error', 'Student not found.');
    }

    // Check if a new file is uploaded
    if ($request->hasFile('image')) {
       
        if ($subcategory->image && Storage::disk('public')->exists($subcategory->image)) {
            Storage::disk('public')->delete($subcategory->image);
        }
        // dd($category);
        // Store the new photo
        $newPhotoPath = $request->file('image')->store('uploads', options: 'public');

        $data['image'] = $newPhotoPath; // Update photo path in data array
    }

    // Update student with new data
    $subcategory->fill($data)->save();
    // dd($category);

    return redirect('http://127.0.0.1:8000/admin/subcategories/list')->with('success', 'Category success Update.');

}

public function delete(Request $request){

    $data = $request->all();
        $subcategory= subcategory::find($request->id);
      if ($subcategory) {
        $subcategory->delete();
        return redirect('http://127.0.0.1:8000/admin/subcategories/list')->with('success', 'Category successfully deleted.');
        
}

}
public function updateStatus(Request $request){
    // dd($request->all());

    $subcategory = subcategory::find($request->id);
    if($subcategory){
        if($request->status == 1){
            $subcategory->status=1;
        }else{
            $subcategory->status=0;
        }
        $subcategory->save();

        return response()->json([
            'success' => true,
            'status' => $subcategory->status, // Return the updated status
        ]);
    }
    // return back();
    return response()->json([
        'success' => false,
        'message' => 'Student not found.', // Return an error if not found
    ]);
}

}


