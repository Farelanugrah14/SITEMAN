<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JadwalKuliah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JadwalKuliahController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = JadwalKuliah::query()
            ->select([
                'id',
                'kelas',
                'mata_kuliah',
                'nama_dosen',
                'hari',
                'jam_mulai',
                'jam_selesai',
                'ruang',
            ])
            ->orderBy('jam_mulai');

        if ($hari = $request->query('hari')) {
            $query->where('hari', $hari);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }
}