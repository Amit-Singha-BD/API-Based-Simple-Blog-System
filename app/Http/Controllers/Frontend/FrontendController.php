<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class FrontendController extends Controller{
    public function homeView(Request $request){
        $categories = Category::all();

        $search   = $request->input('search');
        $category = $request->input('category');

        $posts = Post::when($search, function($query, $search){
            return $query->where('title', 'like', "%{$search}%");
        })->when($category, function($query, $category){
            return $query->where('category_id', $category);
        })->orderBy('created_at', 'desc')->paginate(9)->appends(request()->all());

        $totalPosts = $posts->count();
        $categoryCount = $posts->pluck('category_id')->unique()->count();

        $title = 'Home Page | ' . setting()->site_name;

        return view('Frontend.Pages.Home', compact('posts', 'categories', 'totalPosts', 'categoryCount', 'title'));
    }

    public function postView($id){
        $post = Post::findOrFail($id);
        $title = 'Post View | ' . setting()->site_name;
        return view('Frontend.Pages.SinglePost', compact('post', 'title'));
    }

    public function aboutView(){
        $title = 'About Page | ' . setting()->site_name;
        return view('Frontend.Pages.About', compact('title'));
    }

    public function contactView(){
        $title = 'Contact Page | ' . setting()->site_name;
        return view('Frontend.Pages.Contact', compact('title'));
    }

    public function contactSubmit(ContactRequest $request){
        try{
            Contact::create($request->validated());

            return redirect()->back()->with('success', 'Your message has been sent successfully.');
        }
        catch(\Exception $e){
            Log::error('Contact message submission failed: '. $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong. Please try again later.');
        }
    }
}
