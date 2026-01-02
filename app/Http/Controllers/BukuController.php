<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

use App\Exports\BukuExport;
use Maatwebsite\Excel\Facades\Excel;

use LaravelDaily\LaravelCharts\Classes\LaravelChart;


class BukuController extends Controller
{
    public function index()
    {
        $chart_options = [
            'chart_title' => 'Jumlah Buku per Tahun Terbit',
            'report_type' => 'group_by_string',
            'model' => 'App\Models\Buku',
            'group_by_field' => 'tahun_terbit',
            'chart_type' => 'bar',
        ];

        $chart = new LaravelChart($chart_options);

        $buku = Buku::all();
        return view('dashboard', compact('buku', 'chart'));
    }


    // Menyimpan data buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_buku'   => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'pengarang'    => 'required|string|max:255',
            'harga'        => 'required|integer',
        ]);

        Buku::create($validated);

        return redirect()->route('dashboard')->with('success', 'Data buku berhasil ditambahkan!');
    }

    // ✅ UPDATE DATA
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul_buku'   => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'pengarang'    => 'required|string|max:255',
            'harga'        => 'required|integer',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($validated);

        return redirect()->route('dashboard')->with('success', 'Data buku berhasil diperbarui!');
    }

    // Menghapus data buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('dashboard')->with('success', 'Data buku berhasil dihapus!');
    }
    public function export()
    {
        return Excel::download(new BukuExport, 'buku.xlsx');
    }
}
