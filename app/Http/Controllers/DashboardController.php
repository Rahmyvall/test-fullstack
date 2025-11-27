<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Redirect user berdasarkan role setelah login
     */
    public function redirectBasedOnRole()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role_id == 1) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role_id == 2) {
            return redirect()->route('user.dashboard');
        }

        abort(403, 'Unauthorized');
    }


    /**
     * Admin Dashboard
     */
    public function admin()
    {
        $users = User::all();

        // Statistik
        $totalUsers     = $users->count();
        $activeUsers    = $users->where('status', 'active')->count();
        $inactiveUsers  = $users->where('status', 'inactive')->count();

        // Dummy sparkline
        $sparklineData  = $users->pluck('id')->take(10)->toArray();

        return view('dashboard.admin.dashboard', [
            'title'        => 'Admin Dashboard',
            'users'        => $users,
            'totalUsers'   => $totalUsers,
            'activeUsers'  => $activeUsers,
            'inactiveUsers'=> $inactiveUsers,
            'sparklineData'=> $sparklineData,
        ]);
            
    }


    /**
     * User Dashboard
     */
    public function user()
    {
        $authUser = auth()->user();

        // Ambil user role 2
        $users = User::where('role_id', 2)->get();

        // Statistik
        $totalUsers     = $users->count();
        $activeUsers    = $users->where('status', 'active')->count();
        $inactiveUsers  = $users->where('status', 'inactive')->count();

        // Dummy sparkline
        $sparklineData  = $users->pluck('id')->take(10)->toArray();

        return view('dashboard.user.index', [
            'title'        => 'User Dashboard',
            'user'         => $authUser,
            'totalUsers'   => $totalUsers,
            'activeUsers'  => $activeUsers,
            'inactiveUsers'=> $inactiveUsers,
            'sparklineData'=> $sparklineData,
        ]);
    }
}