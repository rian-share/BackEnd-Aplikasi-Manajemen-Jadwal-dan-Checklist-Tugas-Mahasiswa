<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
   public function getJadwal()
   {
      $jadwal = Jadwal::where('user_id', Auth::id())->get();
      return response()->json($jadwal, 200);
   }

   public function addJadwal(Request $r)
   {
      $r->validate([
         'nama_matkul' => 'required|string',
         'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
         'jam_mulai' => 'required|date_format:H:i',
         'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
         'ruangan' => 'nullable|string'
      ]);

      $isBentrok = Jadwal::where('user_id', Auth::id())
         ->where('hari', $r->hari)
         ->where(function ($query) use ($r) {
            $query->where('jam_mulai', '<', $r->jam_selesai)
               ->where('jam_selesai', '>', $r->jam_mulai);
         })
         ->exists();

      if ($isBentrok) {
         return response()->json([
            'message' => 'Jadwal bentrok dengan jadwal yang sudah ada'
         ], 409);
      }

      $jadwal = Jadwal::create([
         'user_id' => Auth::id(),
         'nama_matkul' => $r->nama_matkul,
         'hari' => $r->hari,
         'jam_mulai' => $r->jam_mulai,
         'jam_selesai' => $r->jam_selesai,
         'ruangan' => $r->ruangan
      ]);

      return response()->json([
         'message' => 'Jadwal Berhasil Di Tambahkan',
         'data' => $jadwal
      ], 201);
   }

   public function updateJadwal(Request $r, $id)
   {
      $data = $r->validate([
         'nama_matkul' => 'required|string',
         'hari'        => 'required|string',
         'ruangan'     => 'required|string',
         'jam_mulai'   => 'required|date_format:H:i',
         'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
      ]);

      $jadwal = Jadwal::find($id);
      if (!$jadwal) {
         return response()->json([
            'message' => 'Jadwal tidak ditemukan.'
         ], 404);
      }

      $bentrok = Jadwal::where('hari', $r->hari)
         ->where('ruangan', $r->ruangan)
         ->where('id', '!=', $id) // Abaikan ID milik jadwal ini sendiri
         ->where(function ($query) use ($r) {
            $query->whereBetween('jam_mulai', [$r->jam_mulai, $r->jam_selesai])
               ->orWhereBetween('jam_selesai', [$r->jam_mulai, $r->jam_selesai])
               ->orWhere(function ($q) use ($r) {
                  $q->where('jam_mulai', '<=', $r->jam_mulai)
                     ->where('jam_selesai', '>=', $r->jam_selesai);
               });
         })->first();

      if ($bentrok) {
         return response()->json([
            'message' => 'Jadwal Bentrok Dengan Jadwal Lain'
         ], 409);
      }
      $jadwal->update($data);

      return response()->json([
         'message' => 'Jadwal berhasil diperbarui.',
         'data'    => $jadwal
      ], 200);
   }

   public function hapusJadwal($id)
    {
        $jadwal = Jadwal::find($id);

        if (!$jadwal) {
            return response()->json([
                'message' => 'Data jadwal tidak ditemukan.'
            ], 404);
        }
        $jadwal->delete();
        return response()->json([
            'message' => 'Berhasil menghapus jadwal kuliah.'
        ], 200);
    }
}
