<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DriverController extends Controller
{
    public function index()
    {
        $users = User::role('driver')->doesntHave('driver')->get();
        $drivers = Driver::with('user')->get();
        return view('admin.drivermanagement', compact('users', 'drivers'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'id_driver' => ['required', 'integer', Rule::exists('users', 'id'), Rule::unique('drivers')->where(function ($query) use ($request) {
                    return $query->where('id_driver', $request->id_driver);
                })],
                'no_polisi' => 'required|string|unique:drivers,no_polisi',
                'nik' => 'required|string|unique:drivers,nik',
                'ekspeditur' => 'nullable|string',
                'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($request->hasFile('foto_profil')) {
                $imagePath = $request->file('foto_profil')->store('uploads/drivers', 'public');
                $validatedData['foto_profil'] = $imagePath;
            }

            Driver::create($validatedData);

            return response()->json(['status' => 'success', 'message' => 'Data driver berhasil ditambahkan!']);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'error', 'message' => 'Validasi gagal.', 'errors' => $e->errors()], 422);
        }
    }

    public function update(Request $request, Driver $driver)
    {
        try {
            $validatedData = $request->validate([
                'no_polisi' => 'required|string|unique:drivers,no_polisi,' . $driver->id,
                'nik' => 'required|string|unique:drivers,nik,' . $driver->id,
                'ekspeditur' => 'nullable|string',
                'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            if ($request->hasFile('foto_profil')) {
                $imagePath = $request->file('foto_profil')->store('uploads/drivers', 'public');
                $validatedData['foto_profil'] = $imagePath;
            }

            $driver->update($validatedData);

            return response()->json(['status' => 'success', 'message' => 'Data driver berhasil diperbarui!']);
        } catch (ValidationException $e) {
            return response()->json(['status' => 'error', 'message' => 'Validasi gagal.', 'errors' => $e->errors()], 422);
        }
    }

    public function destroy($id)
    {
        try {
            $driver = Driver::findOrFail($id);
            $driver->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Driver berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus driver: ' . $e->getMessage()
            ], 500);
        }
    }
}