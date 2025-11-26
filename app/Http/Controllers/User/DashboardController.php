<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
    public function index()
    {
        $countPost = Post::where('user_id', Auth::id())->count();

        
        return view('user.dashboard', compact('countPost'));

    }
}
