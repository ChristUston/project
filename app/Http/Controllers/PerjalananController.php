<?php

namespace App\Http\Controllers;

use App\Models\Perjalanan;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PerjalananImport;

class PerjalananController extends Controller
{
    /**
     * Menampilkan daftar perjalanan dan form untuk CRUD.
     */
    public function index()
    {
        $perjalanans = Perjalanan::with('driver.user')->get();
        $drivers = Driver::with('user')->get();
        
        return view('admin.perjalanandriver', compact('perjalanans', 'drivers'));
    }

    /**
     * Menyimpan data perjalanan baru.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|exists:drivers,id',
            'tanggal_perjalanan' => 'required|date',
            'waktu_mulai' => 'required|date_format:H:i',
            'tanggal_selesai_estimasi' => 'required|date',
            'waktu_selesai_estimasi' => 'required|date_format:H:i',
            'tanggal_selesai_aktual' => 'nullable|date',
            'waktu_selesai_aktual' => 'nullable|date_format:H:i',
            'poin_didapat' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }

        try {
            // Gabungkan tanggal dan waktu menjadi format DATETIME
            $waktuMulai = Carbon::parse($request->tanggal_perjalanan . ' ' . $request->waktu_mulai);
            $waktuSelesaiEstimasi = Carbon::parse($request->tanggal_selesai_estimasi . ' ' . $request->waktu_selesai_estimasi);

            // Validasi tambahan: waktu selesai estimasi harus setelah waktu mulai
            if ($waktuSelesaiEstimasi->lessThanOrEqualTo($waktuMulai)) {
                return response()->json(['status' => 'error', 'message' => 'Waktu Selesai Estimasi harus setelah Waktu Mulai.'], 422);
            }

            $dataToSave = [
                'driver_id' => $request->driver_id,
                'tanggal_perjalanan' => $waktuMulai, // Simpan sebagai tanggal awal
                'waktu_mulai' => $waktuMulai,
                'waktu_selesai_estimasi' => $waktuSelesaiEstimasi,
                'poin_didapat' => $request->poin_didapat,
                'keterangan' => $request->keterangan,
            ];

            // Handle waktu selesai aktual yang opsional
            if ($request->filled('tanggal_selesai_aktual') && $request->filled('waktu_selesai_aktual')) {
                $waktuSelesaiAktual = Carbon::parse($request->tanggal_selesai_aktual . ' ' . $request->waktu_selesai_aktual);
                $dataToSave['waktu_selesai_aktual'] = $waktuSelesaiAktual;
                $dataToSave['leadtime_tercapai'] = $waktuSelesaiAktual->lte($waktuSelesaiEstimasi);
            } else {
                $dataToSave['waktu_selesai_aktual'] = null;
                $dataToSave['leadtime_tercapai'] = false;
            }

            Perjalanan::create($dataToSave);

            return response()->json(['status' => 'success', 'message' => 'Data perjalanan berhasil ditambahkan.']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal menambahkan data: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Memperbarui data perjalanan yang sudah ada.
     */
    public function update(Request $request, Perjalanan $perjalanan)
    {
        $validator = Validator::make($request->all(), [
            'driver_id' => 'required|exists:drivers,id',
            'tanggal_perjalanan' => 'required|date',
            'waktu_mulai' => 'required|date_format:H:i',
            'tanggal_selesai_estimasi' => 'required|date',
            'waktu_selesai_estimasi' => 'required|date_format:H:i',
            'tanggal_selesai_aktual' => 'nullable|date',
            'waktu_selesai_aktual' => 'nullable|date_format:H:i',
            'poin_didapat' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }

        try {
            // Gabungkan tanggal dan waktu menjadi format DATETIME
            $waktuMulai = Carbon::parse($request->tanggal_perjalanan . ' ' . $request->waktu_mulai);
            $waktuSelesaiEstimasi = Carbon::parse($request->tanggal_selesai_estimasi . ' ' . $request->waktu_selesai_estimasi);
            
            // Validasi tambahan: waktu selesai estimasi harus setelah waktu mulai
            if ($waktuSelesaiEstimasi->lessThanOrEqualTo($waktuMulai)) {
                return response()->json(['status' => 'error', 'message' => 'Waktu Selesai Estimasi harus setelah Waktu Mulai.'], 422);
            }

            $dataToUpdate = [
                'driver_id' => $request->driver_id,
                'tanggal_perjalanan' => $waktuMulai->toDateString(), // Simpan sebagai tanggal awal
                'waktu_mulai' => $waktuMulai,
                'waktu_selesai_estimasi' => $waktuSelesaiEstimasi,
                'poin_didapat' => $request->poin_didapat,
                'keterangan' => $request->keterangan,
            ];

            // Handle waktu selesai aktual yang opsional
            if ($request->filled('tanggal_selesai_aktual') && $request->filled('waktu_selesai_aktual')) {
                $waktuSelesaiAktual = Carbon::parse($request->tanggal_selesai_aktual . ' ' . $request->waktu_selesai_aktual);
                $dataToUpdate['waktu_selesai_aktual'] = $waktuSelesaiAktual;
                $dataToUpdate['leadtime_tercapai'] = $waktuSelesaiAktual->lte($waktuSelesaiEstimasi);
            } else {
                $dataToUpdate['waktu_selesai_aktual'] = null;
                $dataToUpdate['leadtime_tercapai'] = false;
            }

            $perjalanan->update($dataToUpdate);

            return response()->json(['status' => 'success', 'message' => 'Data perjalanan berhasil diperbarui.']);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal memperbarui data: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Menghapus data perjalanan.
     */
    public function destroy(Perjalanan $perjalanan)
    {
        try {
            $perjalanan->delete();
            return redirect()->route('perjalanans.index')->with('success', 'Data perjalanan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Mengimpor data dari file Excel.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(new PerjalananImport, $request->file('file_excel'));
            return redirect()->back()->with('success', 'Data perjalanan berhasil diimpor!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengimpor data: ' . $e->getMessage());
        }
    }
}