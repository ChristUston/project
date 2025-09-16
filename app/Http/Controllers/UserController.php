<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException; // Tambahkan ini
use Spatie\Permission\Models\Role;
use App\Models\User; // Perbaiki 'APP' menjadi 'App'
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    /**
     * Tampilkan daftar pengguna.
     */
    public function index()
    {
        $users = User::with('roles', 'permissions')->get();
        return view('admin.usermanagement', compact('users'));
    }

    /**
     * Tampilkan halaman manajemen akses.
     */
    public function akses()
    {
        $users = User::with('roles', 'permissions')->get();
        $roles = Role::all();
        $permissions = Permission::all();

        return view('admin.aksesmanagement', compact('users', 'roles', 'permissions'));
    }
    
     public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6|confirmed',
                'roles' => 'required|array', // Pastikan roles adalah array
            ]);

            $user = User::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => bcrypt($validatedData['password']),
            ]);

            $user->syncRoles($validatedData['roles']);

            // Mengembalikan JSON untuk AJAX
            return response()->json([
                'status' => 'success', 
                'message' => 'Pengguna berhasil ditambahkan.'
            ]);

        } catch (ValidationException $e) {
            // Mengembalikan JSON untuk error validasi
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $e->errors()
            ], 422);
        }
    }
    
    public function update(Request $request, User $user)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$user->id,
                'password' => 'nullable|min:6|confirmed', // password bisa kosong
                'roles' => 'required|array',
            ]);

            $user->update($request->only('name', 'email'));

            if ($request->filled('password')) {
                $user->update(['password' => bcrypt($request->password)]);
            }

            $user->syncRoles($validatedData['roles']);

            // Mengembalikan JSON untuk AJAX
            return response()->json([
                'status' => 'success', 
                'message' => 'Pengguna berhasil diperbarui.'
            ]);
            
        } catch (ValidationException $e) {
            // Mengembalikan JSON untuk error validasi
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    public function destroy(User $user)
    {
        // Cek jika pengguna mencoba menghapus akunnya sendiri
        if (auth()->check() && auth()->user()->id === $user->id) {
            return redirect()->route('users.index')->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        try {
            $user->delete();
            return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
        } catch (\Exception $e) {
            // Jika ada kesalahan saat menghapus (misal: foreign key constraint)
            return redirect()->route('users.index')->with('error', 'Terjadi kesalahan saat menghapus pengguna.');
        }
    }
}