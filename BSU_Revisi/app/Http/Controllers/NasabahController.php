<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class NasabahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Nasabah::query();

        $search = $request->query('q');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                  ->orWhere('no_hp', 'like', "%$search%");
            });
        }

        $status = $request->query('status');
        if (!empty($status)) {
            $query->where('status', $status);
        }

        $nasabahs = $query->orderByDesc('created_at')->paginate(10)->withQueryString();
        return view('nasabahs.index', compact('nasabahs', 'search', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('nasabahs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'no_hp' => ['required','regex:/^[0-9]+$/','digits_between:8,15'],
            'status' => 'required|in:aktif,tidak_aktif',
            'gender' => 'required|in:laki_laki,perempuan',
            'tanggal_lahir' => 'required|date',
            'tanggal_daftar' => 'required|date',
        ]);

        $nasabah = Nasabah::create($data);
        return redirect()->route('nasabahs.show', $nasabah)->with('success', 'Nasabah berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Nasabah $nasabah)
    {
        // Auto deactivate if no transaksi for >= 1 year
        if ($nasabah->status === 'aktif' && $nasabah->inactiveForAYear()) {
            $nasabah->update(['status' => 'tidak_aktif']);
        }

        $transaksis = $nasabah->transaksis()->orderByDesc('tanggal')->paginate(10);
        $totalSaldo = $nasabah->transaksis()->sum('saldo');
        return view('nasabahs.show', compact('nasabah', 'transaksis', 'totalSaldo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Nasabah $nasabah)
    {
        return view('nasabahs.edit', compact('nasabah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Nasabah $nasabah)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'no_hp' => ['required','regex:/^[0-9]+$/','digits_between:8,15'],
            'status' => 'required|in:aktif,tidak_aktif',
            'gender' => 'required|in:laki_laki,perempuan',
            'tanggal_lahir' => 'required|date',
            'tanggal_daftar' => 'required|date',
        ]);
        $nasabah->update($data);
        return redirect()->route('nasabahs.show', $nasabah)->with('success', 'Nasabah berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nasabah $nasabah)
    {
        $nasabah->delete();
        return redirect()->route('nasabahs.index')->with('success', 'Nasabah berhasil dihapus');
    }

    /**
     * Confirm or change status of nasabah.
     */
    public function confirm(Request $request, Nasabah $nasabah)
    {
        $data = $request->validate([
            'status' => 'nullable|in:aktif,tidak_aktif',
        ]);
        $status = $data['status'] ?? 'aktif';
        $nasabah->update(['status' => $status]);
        return back()->with('success', 'Status nasabah diperbarui menjadi: ' . $status);
    }
}

