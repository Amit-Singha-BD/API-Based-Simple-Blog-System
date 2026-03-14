<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Category;
use App\Models\Post;

class PostController extends Controller {
    /** Display a listing of the resource. */
    public function index(Request $request){
        $categories = Category::select('id', 'category_name')->get();

        $search   = $request->input('search');
        $category = $request->input('category');
        $status   = $request->input('status');

        $posts = Post::when($search, function ($query, $search) {
            return $query->where('title', 'like', "%{$search}%");
        })->when($category, function ($query, $category) {
            return $query->where('category_id', $category);
        })->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })->orderBy('created_at', 'desc')->paginate(10)->appends(request()->all());

        return response()->json([
            "posts" => $posts,
            "categories" => $categories,
        ], 200);
    }

    /** Store a newly created resource in storage. */
    public function store(CreatePostRequest $request){
        try{
            DB::beginTransaction();

            $validatedData = $request->validated();

            if($request->hasFile('image')){
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('posts', $imageName, 'public');
                $validatedData['image'] = $imageName;
            }

            $post = Post::create($validatedData);
            DB::commit();

            return response()->json([
                "status" => true,
                "message" => "Post created successfully.",
                "data" => $post
            ], 201);
        }
        catch (\Exception $e){
            DB::rollBack();
            Log::error('Post Creation Failed: ' . $e->getMessage());

            return response()->json([
                "error" => "Something went wrong. Please try again."
            ], 500);
        }
    }

    /** Display the specified resource. */
    public function show(string $id){
        $post = Post::findOrFail($id);
        return response()->json([
            "status" => true,
            "post" => $post
        ], 200);
    }

    /** Update the specified resource in storage. */
    public function update(UpdatePostRequest $request, string $id){
        try{
            DB::beginTransaction();
            $post = Post::findOrFail($id);
            $validatedData = $request->validated();

            if($request->hasFile('image')){
                if ($post->image && Storage::disk('public')->exists('posts/' . $post->image)) {
                    Storage::disk('public')->delete('posts/' . $post->image);
                }
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image = $image->storeAs('posts', $imageName, 'public');
                $validatedData['image'] = $imageName;
            }
            $post->update($validatedData);
            DB::commit();

            return response()->json([
                "status"  => true,
                "message" => "Post updated successfully."
            ], 200);
        }
        catch(\Exception $e){
            DB::rollBack();
            Log::error('Post Update Failed: ' . $e->getMessage());

            return response()->json([
                "message" => "Something went wrong. Please try again."
            ], 500);
        }
    }

    /** Remove the specified resource from storage. */
    public function destroy(string $id){
        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json([
            "status" => true,
            "message" => "Post deleted successfully."
        ], 200);
    }
}
