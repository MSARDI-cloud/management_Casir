<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
       return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
        'role' => ['required', 'in:admin,kasir,dapur'],
    ]);

    User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => $validated['role'],
    ]);

    return redirect()->route('admin.users.index')
        ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
       $user = User::findOrFail($id);

    return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
       $user = User::findOrFail($id);

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],

        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($user->id),
        ],

        'role' => ['required', 'in:admin,kasir,dapur'],

        'password' => ['nullable', 'string', 'min:8', 'confirmed'],
    ]);

    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->role = $validated['role'];

    if (!empty($validated['password'])) {
        $user->password = Hash::make($validated['password']);
    }

    $user->save();

    return redirect()->route('admin.users.index')
        ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    
public function destroy(string $id)
{
    $user = User::findOrFail($id);

    // Mencegah Admin menghapus akunnya sendiri
    if ($user->id === Auth::id()) {
        return redirect()->route('admin.users.index')
            ->with('error', 'Kamu tidak dapat menghapus akun yang sedang digunakan.');
    }

    // Mencegah penghapusan satu-satunya akun Admin
    if ($user->role === 'admin') {
        $totalAdmin = User::where('role', 'admin')->count();

        if ($totalAdmin <= 1) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Akun Admin terakhir tidak boleh dihapus.');
        }
    }

    $user->delete();

    return redirect()->route('admin.users.index')
        ->with('success', 'Pengguna berhasil dihapus.');
}

}
