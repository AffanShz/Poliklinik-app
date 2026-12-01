<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ObatExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::all();
        return view('admin.obat.index', compact('obats'));
    }

    public function exportExcel()
    {
        return Excel::download(new ObatExport, 'data-obat.xlsx');
    }

    public function exportPdf()
    {
        $obats = Obat::all();
        $pdf = Pdf::loadView('admin.exports.obat-pdf', compact('obats'));

        return $pdf->download('data-obat.pdf');
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string',
            'kemasan' => 'required|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|integer',
        ]);

        Obat::create([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data Obat berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $obat = Obat::findOrFail($id);
        return view('admin.obat.edit')->with([
            'obat' => $obat
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_obat' => 'required|string',
            'kemasan' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|integer',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'stok' => $request->stok,
            'harga' => $request->harga,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data Obat berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data Obat berhasil dihapus.');
    }
}
