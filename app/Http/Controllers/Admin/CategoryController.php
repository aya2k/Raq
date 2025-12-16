<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\FileUploader;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::with('children')->orderBy('order', 'asc')->get();
        return view('admin.categories.index', compact('categories'));        
    }


    public function MainCategory(Request $request)
    {

        $categories = Category::whereNull('parent_id')->get();

        return view('admin.categories.main', compact('categories'));
    }

    public function subcategories(Request $request)
    {

        $categories = Category::whereNotNull('parent_id')->get();                //blade page 
        return view('admin.categories.sub', compact('categories'));
    }


    public function create()
    {
        $parents = Category::whereNull('parent_id')->get();
        return view('admin.categories.create', compact('parents'));      //blade
    }



  public function store(CategoryRequest $request)
    {
        $data = $request->validated();

        $fileName = null;

        if ($request->hasFile('image')) {
            // Generate a unique filename based on current time and file extension
            $fileName = time() . '.' . $request->file('image')->extension();
        
            // Define the destination path in the public directory
            $destinationPath = 'assets/categories/image/' ;
        
            // Ensure the destination directory exists
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
        
            // Move the uploaded file to the 'public/images/sections' directory with the generated filename
            $request->file('image')->move($destinationPath, $fileName);
        
            // Merge the filename with request data
            $data['image'] = $destinationPath . $fileName;
        }



       

        $category = Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }


    public function show($id)
    {
        $category = Category::with('children')->findOrFail($id);
        return view('admin.categories.show', compact('category'));
    }


    public function edit(Category $category)
    {
        $parents = Category::where('id', '!=', $category->id)
            ->get();

        return view('admin.categories.edit', compact('category', 'parents'));
    }


    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $data = $request->validated();

       $fileName = null;

        if ($request->hasFile('image')) {
           
            $fileName = time() . '.' . $request->file('image')->extension();
        
           
            $destinationPath = 'assets/categories/image/' ;
        
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
        
            // Move the uploaded file to the 'public/images/sections' directory with the generated filename
            $request->file('image')->move($destinationPath, $fileName);
        
            // Merge the filename with request data
            $data['image'] = $destinationPath . $fileName;
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }


    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }













    
}
