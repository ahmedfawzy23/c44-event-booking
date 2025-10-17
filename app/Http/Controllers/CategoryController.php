<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller
{
    public function index()
    {
        return CategoryResource::collection(Category::paginate(10));
    }

    public function show(Category $category) {
        return new CategoryResource($category);
    }

    public function store(CategoryRequest $request){
        $data = $request->validated();
        return new CategoryResource(Category::create($data));
    }

    public function update(CategoryRequest $request, Category $category) {
        $data = $request->validated();
        // dd($data);
        $category->update($data);
        return new CategoryResource($category);
    }

    public function destroy(Category $category) {
        $category->delete();
        return response()->json([
            'message' => 'Category deleted successfully',
        ], 200);
    }

    public function toggle(Category $category){
        $category->is_active = !$category->is_active;
        $category->save();
        return new CategoryResource($category);
    }
}
