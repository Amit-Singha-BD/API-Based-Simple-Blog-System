<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CategoryController extends Controller {
    use AuthorizesRequests;

    /** Display a listing of the resource. */
    public function index(){
        $this->authorize('viewAny', Category::class);
        $categories = Category::withCount('posts')->paginate(10);
        $title = 'All Category | ' . setting()->site_name;
        return view('Backend.Pages.Categories-View', compact('categories', 'title'));
    }

    /** Show the form for creating a new resource. */
    public function create(){
        $title = 'Category Create | ' . setting()->site_name;
        $this->authorize('create', Category::class);
        return view('Backend.Pages.Categories-Create-View', compact('title'));
    }

    /** Store a newly created resource in storage. */
    public function store(CreateCategoryRequest $request){
        $this->authorize('create', Category::class);
        try{
            $validatedData = $request->validated();

            Category::create($validatedData);

            return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
        }
        catch(\Exception $e){
            Log::error('Category Creation Failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to create category. Please try again.');
        }
    }

    /** Display the specified resource. */
    public function show(string $id){
        //
    }

    /** Show the form for editing the specified resource. */
    public function edit(string $id){
        $this->authorize('update', Category::class);
        $category = Category::findOrFail($id);
        $title = 'Category Edit | ' . setting()->site_name;
        return view('Backend.Pages.Categories-Edit-View', compact('category', 'title'));
    }

    /** Update the specified resource in storage. */
    public function update(UpdateCategoryRequest $request, string $id){
        $this->authorize('update', Category::class);
        try{
            DB::beginTransaction();
            $category = Category::findOrFail($id);
            $validatedData = $request->validated();
            $category->update($validatedData);

            DB::commit();

            return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
        }
        catch(\Exception $e){
            DB::rollBack();
            Log::error('Category Update Failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Failed to update category. Please try again.');
        }
    }

    /** Remove the specified resource from storage. */
    public function destroy(string $id){
        $this->authorize('delete', Category::class);
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully.');
    }
}
