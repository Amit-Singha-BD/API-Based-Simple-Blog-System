<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller {
    /** Display a listing of the resource. */
    public function index(){
        $categories = Category::withCount('posts')->paginate(10);

        return response()->json(["categories" => $categories], 200);
    }

    /** Store a newly created resource in storage. */
    public function store(CreateCategoryRequest $request){
        try{
            $validatedData = $request->validated();
            $category = Category::create($validatedData);

            return response()->json([
                "status" => true,
                "message" => "Category created successfully.",
                "data" => $category
            ], 201);
        }
        catch(\Exception $e){
            Log::error('Category Creation Failed: ' . $e->getMessage());

            return response()->json(["message" => "Failed to create category. Please try again."], 500);
        }
    }

    /** Display the specified resource. */
    public function show(string $id){
        //
    }

    /** Update the specified resource in storage. */
    public function update(UpdateCategoryRequest $request, string $id){
        try{
            DB::beginTransaction();
            $category = Category::findOrFail($id);
            $validatedData = $request->validated();
            $category->update($validatedData);

            DB::commit();

            return response()->json([
                "status" => true,
                "message" => "Category updated successfully."
            ], 200);
        }
        catch(\Exception $e){
            DB::rollBack();
            Log::error('Category Update Failed: ' . $e->getMessage());

            return response()->json(["message" => "Failed to update category. Please try again."], 500);
        }
    }

    /** Remove the specified resource from storage. */
    public function destroy(string $id){
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
                "status" => true,
                "message" => "Category deleted successfully."
            ], 200);
    }
}
