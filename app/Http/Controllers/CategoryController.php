<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        $category = Category::all();

        return response()->json([
            'success'=>true,
            'data'=>$category
        ]);
    }

    public function show(Category $category) {
        return response()->json([
            'success'=>true,
            'data'=>$category
        ]);
    }

    public function store(StoreCategoryRequest $request) {
        $data = $request->validated();
        $category = Category::create($data);

        return response()->json([
            'success'=>true,
            'message'=>'Category created successfully',
            'data'=>$category
        ]);
    }

    public function update(UpdateCategoryRequest $request, $id) {
        $category = Category::find($id);

        $category->update($request->validated());

            return response()->json([
                'success' => true,
                'message'=>'Category updated successfully',
                'data' => $category
            ]);
    }

    public function delete($id) {
        // $category = Category::find($id);

        // $category->delete();

        // return response()->json([
        //     'success'=> true,
        //     'message'=>'Category deleted successfully'
        // ]);

        try {
            $category = Category::find($id);

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category not found'
                ], 404);
            }

            // Check if category has products
            if ($category->products()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete category with products. Remove products first or reassign them.'
                ], 400);
            }

            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
