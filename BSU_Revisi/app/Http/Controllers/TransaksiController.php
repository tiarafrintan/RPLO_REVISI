<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Nasabah;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Not used; listing is shown in Nasabah detail page
        return redirect()->route('dashboard');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Nasabah $nasabah)
    {
        if ($nasabah->status !== 'aktif') {
            return redirect()->route('nasabahs.show', $nasabah)
                ->with('error', 'Nasabah tidak aktif. Ubah status menjadi aktif untuk menambahkan transaksi.');
        }
        return view('transaksis.create', compact('nasabah'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Nasabah $nasabah)
    {
        if ($nasabah->status !== 'aktif') {
            return redirect()->route('nasabahs.show', $nasabah)
                ->with('error', 'Nasabah tidak aktif. Ubah status menjadi aktif untuk menambahkan transaksi.');
        }
        $data = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:Rak Telur,Botol,Kardus,Minyak Jelantah,Buku',
            'satuan' => 'required|in:Liter,Pcs,Kilogram',
            'harga_per_satuan' => 'required|numeric|min:0',
            'jumlah' => 'required|numeric|min:0',
        ]);
        $data['nasabah_id'] = $nasabah->id;
        $data['saldo'] = (float)$data['harga_per_satuan'] * (float)$data['jumlah'];
        Transaksi::create($data);
        return redirect()->route('nasabahs.show', $nasabah)->with('success', 'Transaksi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
    {
        return view('transaksis.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        return view('transaksis.edit', compact('transaksi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:Rak Telur,Botol,Kardus,Minyak Jelantah,Buku',
            'satuan' => 'required|in:Liter,Pcs,Kilogram',
            'harga_per_satuan' => 'required|numeric|min:0',
            'jumlah' => 'required|numeric|min:0',
        ]);
        $data['saldo'] = (float)$data['harga_per_satuan'] * (float)$data['jumlah'];
        $transaksi->update($data);
        return redirect()->route('nasabahs.show', $transaksi->nasabah)->with('success', 'Transaksi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        $nasabah = $transaksi->nasabah;
        $transaksi->delete();
        return redirect()->route('nasabahs.show', $nasabah)->with('success', 'Transaksi berhasil dihapus');
    }
}
