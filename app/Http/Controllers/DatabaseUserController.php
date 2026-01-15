<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DatabaseUserController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $users = User::all();
        
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'new_users' => User::whereDate('created_at', '>=', now()->subDays(30))->count(),
            'inactive_users' => User::where('status', 'inactive')->count(),
        ];
        
        return view('database-user', compact('user', 'users', 'stats'));
    }

    public function updateData()
    {
        $user = auth()->user();
        
        $users = User::all();
        
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('status', 'active')->count(),
            'new_users' => User::whereDate('created_at', '>=', now()->subDays(30))->count(),
            'inactive_users' => User::where('status', 'inactive')->count(),
        ];
        
        return view('database-user-update', compact('user', 'users', 'stats'));
    }
}
