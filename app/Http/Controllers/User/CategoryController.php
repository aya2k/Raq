<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with(['children', 'audios'])->whereNull('parent_id')->get();
        return CategoryResource::collection($categories);
    }


    public function show(Category $category)
    {
        $category->load(['children', 'audios']);
        return new CategoryResource($category);
    }

    public function MainCategory(Request $request)
    {
      
       $categories =Category::whereNull('parent_id')->get();

        return CategoryResource::collection($categories);
    }
    
     public function subcategories(Request $request)
    {
      
       $categories =Category::whereNotNull('parent_id')->get();

        return CategoryResource::collection($categories);
    }
}
