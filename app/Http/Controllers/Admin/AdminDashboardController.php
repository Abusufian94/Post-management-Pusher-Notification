<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;



class AdminDashboardController extends Controller
{
    public function index()
    {
       
            $totalUsers = User::count();

            $totalPosts = Post::count();
            $totalComments = Comment::count();
            $userActivity = ActivityLog::select(
                        'users.id',
                        'users.name',
                        DB::raw('COUNT(activity_logs.id) as activity_count')
                    )
                    ->join('users', 'activity_logs.user_id', '=', 'users.id')
                    ->where('activity_logs.created_at', '>=', now()->subDays(30))
                    ->groupBy('users.id', 'users.name')
                    ->orderByDesc('activity_count')
                    ->limit(5)
                    ->get();

                $userLabels = $userActivity->pluck('name')->toArray();  // User names for x-axis
                $userData = $userActivity->pluck('activity_count')->toArray();  // Counts for bars

                return view('admin.dashboard', compact(
                    'totalUsers',
                    'totalPosts',
                    'totalComments',
                    'userLabels',
                    'userData'
                ));
            }
}
