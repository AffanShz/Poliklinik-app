<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required|exists:daftar_poli,id',
            'obat_json' => 'required',
            'catatan' => 'nullable|string',
            'biaya_periksa' => 'required|integer|min:0',
        ]);

        $obatIds = json_decode($request->obat_json, true);
        if (!is_array($obatIds)) {
            $obatIds = [];
        }

        $counts = array_count_values(array_map('intval', $obatIds));

        return DB::transaction(function () use ($request, $obatIds, $counts) {
            $obats = collect();

            if (!empty($counts)) {
                $obats = Obat::whereIn('id', array_keys($counts))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($counts as $obatId => $qty) {
                    $obat = $obats->get($obatId);

                    if (!$obat) {
                        return back()
                            ->withInput()
                            ->with('error', 'Obat yang dipilih tidak ditemukan.');
                    }

                    if ($obat->stok < $qty) {
                        return back()
                            ->withInput()
                            ->with('error', "Stok obat {$obat->nama_obat} tidak mencukupi (tersisa {$obat->stok}).");
                    }
                }
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $request->id_daftar_poli,
                'tgl_periksa' => now(),
                'catatan' => $request->catatan,
                'biaya_periksa' => $request->biaya_periksa + 150000,
            ]);

            foreach ($obatIds as $idObat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => (int) $idObat,
                ]);
            }

            foreach ($counts as $obatId => $qty) {
                $obats->get($obatId)->decrement('stok', $qty);
            }

            return redirect()
                ->route('periksa-pasien.index')
                ->with('success', 'Data periksa berhasil disimpan.');
        });
    }
}
