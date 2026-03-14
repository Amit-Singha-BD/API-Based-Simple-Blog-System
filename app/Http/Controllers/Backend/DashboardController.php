<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function index(){
        $totalPosts = Post::count();
        $recantPosts = Post::latest()->take(5)->get();
        $totalUsers = User::count();
        $totalCategories = Category::count();
        $categories = Category::withCount('posts')->get();
        $title = 'Dashboard | ' . setting()->site_name;

        return view('Backend.Pages.Dashboard', compact('totalPosts', 'recantPosts', 'totalUsers', 'totalCategories', 'categories', 'title'));
    }
}
