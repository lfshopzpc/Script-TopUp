<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
    
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_whatsapp', 'like', "%{$search}%");
            });
        }
    
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
    
        if ($request->filled('sort')) {
            match ($request->sort) {
                'name_asc' => $query->orderBy('name', 'asc'),
                'name_desc' => $query->orderBy('name', 'desc'),
                'balance_asc' => $query->orderBy('balance', 'asc'),
                'balance_desc' => $query->orderBy('balance', 'desc'),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }
    
        $users = $query->paginate(10)->withQueryString();
    
        return view('pages.admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('pages.admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255|unique:users,email,' . $user->id,
            'password'     => 'nullable|min:6',
            'role'         => 'required|in:user,admin',
            'balance'      => 'nullable|numeric|min:0',
            'api_id'       => 'nullable|string|max:255',
            'api_key'      => 'nullable|string|max:255',
            'no_whatsapp'  => 'nullable|string|max:20',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
      if ($user->balance > 0) {
          return back()->with('error', 'Tidak dapat menghapus user yang memiliki saldo.');
      }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

}