<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Tampilkan daftar user (role_id = 2)
    public function index(Request $request)
    {
        $query = User::where('role_id', 2); // Hanya user biasa

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status') && in_array($request->status, ['active','inactive'])) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('dashboard.user.user.index', [
            'title' => 'Daftar Users',
            'users' => $users,
        ]);
    }

    // Form tambah user baru
    public function create()
    {
        return view('dashboard.user.user.create', [
            'title' => 'Add New User',
        ]);
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'status'   => 'required|in:active,inactive',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role_id'  => 2, // default role user
            'status'   => $request->status,
        ]);

        return redirect()->route('user.users.index') // <-- pastikan route sesuai route:list
                         ->with('success', 'User created successfully.');
    }

    // Tampilkan detail user
    public function show(User $user)
    {
        return view('dashboard.user.user.show', [
            'title' => 'Detail User',
            'user'  => $user,
        ]);
    }
}