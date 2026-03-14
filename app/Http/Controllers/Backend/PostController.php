<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePostRequest;
use Illuminate\Http\Request;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller {
    /** Display a listing of the resource. */
    use AuthorizesRequests;

    public function index(Request $request){
        $this->authorize('viewAny', Post::class);
        $categories = Category::all();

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

        $totalPosts = $posts->count();
        $categoryCount = $posts->pluck('category_id')->unique()->count();
        $statusCount = $posts->pluck('status')->unique()->count();

        $title = 'All Posts | ' . setting()->site_name;

        return view('Backend.Pages.Posts-View', compact('categories', 'posts', 'totalPosts', 'categoryCount', 'statusCount', 'title'));
    }

    /** Show the form for creating a new resource. */
    public function create(){
        $categories = Category::all();
        $title = 'Post Create | ' . setting()->site_name;
        $this->authorize('create', Post::class);
        return view('Backend.Pages.Post-Create-View', compact('categories', 'title'));
    }

    /** Store a newly created resource in storage. */
    public function store(CreatePostRequest $request){
        $this->authorize('create', Post::class);
        try{
            DB::beginTransaction();

            $validatedData = $request->validated();

            if($request->hasFile('image')){
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('posts', $imageName, 'public');
                $validatedData['image'] = $imageName;
            }

            Post::create($validatedData);
            DB::commit();

            return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
        }
        catch (\Exception $e){
            DB::rollBack();
            Log::error('Post Creation Failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /** Display the specified resource. */
    public function show(string $id){
        $post = Post::where('id', $id)->first();
        $title = 'Post View | ' . setting()->site_name;
        $this->authorize('view', $post);
        return view('Backend.Pages.Single-Post-View', compact('post', 'title'));
    }

    /** Show the form for editing the specified resource. */
    public function edit(string $id){
        $post = Post::where('id', $id)->first();
        $title = 'Post Edit | ' . setting()->site_name;
        $this->authorize('update', $post);
        return view('Backend.Pages.Post-Edit-View', compact('post', 'title'));
    }

    /** Update the specified resource in storage. */
    public function update(UpdatePostRequest $request, string $id){
        try{
            DB::beginTransaction();
            $post = Post::findOrFail($id);
            $this->authorize('update', $post);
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

            return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
        }
        catch(\Exception $e){
            DB::rollBack();
            Log::error('Post Update Failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /** Remove the specified resource from storage. */
    public function destroy(string $id){
        $post = Post::findOrFail($id);
        $this->authorize('delete', $post);
        $post->delete();

        return redirect()->back()->with('success', 'Post deleted successfully.');
    }
}
