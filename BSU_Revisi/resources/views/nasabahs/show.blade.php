@extends('layouts.app')
@section('title', 'Detail Nasabah')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-1">{{ $nasabah->nama }}</h4>
    <div class="text-muted">{{ $nasabah->alamat }} | {{ $nasabah->no_hp }} | Status: <span class="badge {{ $nasabah->status==='aktif' ? 'bg-success' : 'bg-secondary' }}">{{ str_replace('_',' ', $nasabah->status) }}</span></div>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('nasabahs.edit', $nasabah) }}" class="btn btn-primary">Edit</a>
    @if($nasabah->status==='aktif')
      <a href="{{ route('nasabahs.transaksis.create', $nasabah) }}" class="btn btn-success">Tambah Transaksi</a>
    @else
      <button class="btn btn-success" type="button" disabled title="Nasabah tidak aktif. Ubah status menjadi aktif untuk menambahkan transaksi.">Tambah Transaksi</button>
    @endif
  </div>
</div>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Riwayat Transaksi</h5>
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>Tanggal</th>
          <th>Jenis</th>
          <th>Satuan</th>
          <th>Harga/Satuan</th>
          <th>Jumlah</th>
          <th>Saldo</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($transaksis as $s)
          <tr>
            <td>{{ $s->tanggal }}</td>
            <td>{{ $s->jenis }}</td>
            <td>{{ $s->satuan }}</td>
            <td>Rp {{ number_format($s->harga_per_satuan, 2, ',', '.') }}</td>
            <td>{{ $s->jumlah }}</td>
            <td>Rp {{ number_format($s->saldo, 2, ',', '.') }}</td>
            <td class="d-flex gap-2">
              <a href="{{ route('transaksis.edit', $s) }}" class="btn btn-sm btn-primary">Edit</a>
              <form action="{{ route('transaksis.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $transaksis->links() }}
    <div class="mt-3">
      <strong>Total Saldo:</strong> Rp {{ number_format($totalSaldo, 2, ',', '.') }}
    </div>
  </div>
</div>
@endsection
