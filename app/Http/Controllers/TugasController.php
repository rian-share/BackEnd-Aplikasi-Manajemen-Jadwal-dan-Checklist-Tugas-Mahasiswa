<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function getTugas()
    {
        $tugas = Tugas::where('user_id', Auth::id())->get();
        return response()->json($tugas, 200);
    }

    public function addTugas(Request $request)
    {
        $validatedData = $request->validate([
            'nama_tugas'     => 'required|string|max:255',
            'nama_matkul'    => 'nullable|string|max:255',
            'waktu_deadline' => 'required|date',
        ]);
        $validatedData['user_id'] = $request->user()->id;
        $tugas = Tugas::create($validatedData);

        return response()->json([
            'message' => 'Tugas berhasil ditambahkan.',
            'data'    => $tugas
        ], 201);
    }

    public function updateTugas(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama_tugas'     => 'required|string|max:255',
            'nama_matkul'    => 'nullable|string|max:255',
            'waktu_deadline' => 'required|date',
        ]);

        $tugas = Tugas::where('user_id', $request->user()->id)->find($id);

        if (!$tugas) {
            return response()->json([
                'message' => 'Tugas tidak ditemukan atau Anda tidak memiliki hak akses.'
            ], 404);
        }

        $tugas->update($validatedData);

        return response()->json([
            'message' => 'Tugas berhasil diperbarui.',
            'data'    => $tugas
        ], 200);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'is_done' => 'required|boolean',
        ]);

        $tugas = Tugas::where('user_id', $request->user()->id)->find($id);

        if (!$tugas) {
            return response()->json([
                'message' => 'Tugas tidak ditemukan atau akses ditolak.'
            ], 404);
        }

        $tugas->update([
            'is_done' => $request->is_done,
        ]);

        return response()->json([
            'message' => 'Status tugas berhasil diperbarui.',
            'data'    => $tugas
        ], 200);
    }

    public function hapusTugas($id)
    {
        $tugas = Tugas::find($id);

        if (!$tugas) {
            return response()->json(['message' => 'Tugas tidak ditemukan.'], 404);
        }
        $tugas->delete();
        return response()->json([
            'message' => 'Berhasil menghapus tugas.'
        ], 200);
    }
}
