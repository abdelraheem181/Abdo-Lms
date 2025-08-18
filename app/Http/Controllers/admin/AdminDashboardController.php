<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Course;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    function index() {
        
        $data['users_count']    = User::count();
        $data['courses_count']  = Course::count();
        $data['comments_count'] = Comment::count();
        $data['posts_count']    = Post::count();

        return view('admin.dashboard',$data);
    }
}
