<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StafController extends Controller
{
    public function index()
    {
        $stafs = User::where('role', 'staf')->latest()->paginate(10);
        return view('admin.staf.index', compact('stafs'));
    }

    public function create()
    {
        return view('admin.staf.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staf',
        ]);

        return redirect()->route('admin.staf.index')
            ->with('success', 'Staf berhasil ditambahkan');
    }

    public function edit(User $staf)
    {
        if ($staf->role !== 'staf') {
            abort(404);
        }

        return view('admin.staf.edit', compact('staf'));
    }

    public function update(Request $request, User $staf)
    {
        if ($staf->role !== 'staf') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $staf->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $staf->name = $validated['name'];
        $staf->email = $validated['email'];
        
        if (!empty($validated['password'])) {
            $staf->password = Hash::make($validated['password']);
        }
        
        $staf->save();

        return redirect()->route('admin.staf.index')
            ->with('success', 'Staf berhasil diperbarui');
    }

    public function destroy(User $staf)
    {
        if ($staf->role !== 'staf') {
            abort(404);
        }

        $staf->delete();

        return redirect()->route('admin.staf.index')
            ->with('success', 'Staf berhasil dihapus');
    }
}