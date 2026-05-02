<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
{
    $query = Transaksi::query();

    // Filter tanggal
    if ($request->filled('tanggal')) {
        $query->whereDate('tanggal', $request->tanggal);
    }

    // Filter jumlah
    if ($request->filled('jumlah')) {
        $query->where('jumlah', $request->jumlah);
    }

    // Filter jenis
    if ($request->filled('jenis')) {
        $query->where('jenis', $request->jenis);
    }

    // Data hasil filter
    $transaksis = $query->orderBy('tanggal', 'desc')->get();

    // ✅ Saldo TOTAL (tidak terpengaruh filter)
    $saldo = Transaksi::sum(
        DB::raw("CASE WHEN jenis = 'masuk' THEN jumlah ELSE -jumlah END")
    );

    return view('keuangan.index', compact('transaksis', 'saldo'));
}

    public function create()
    {
        return view('keuangan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'jenis' => 'required|in:masuk,keluar',
            'tanggal' => 'required|date',
        ]);

        Transaksi::create($request->only(['keterangan', 'jumlah', 'jenis', 'tanggal']));

        return redirect('/transaksi')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        return view('keuangan.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:0',
            'jenis' => 'required|in:masuk,keluar',
            'tanggal' => 'required|date',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update($request->only(['keterangan', 'jumlah', 'jenis', 'tanggal']));

        return redirect('/transaksi')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect('/transaksi')->with('success', 'Transaksi berhasil dihapus.');
    }
}
