@extends('layouts.app')
@section('title', 'Tambah Transaksi')
@section('content')
<h4 class="mb-3">Tambah Transaksi untuk: {{ $nasabah->nama }}</h4>
<form action="{{ route('nasabahs.transaksis.store', $nasabah) }}" method="POST" class="row g-3">
  @csrf
  <div class="col-md-4">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="form-control" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Jenis Sampah</label>
    <select name="jenis" class="form-select" required>
      @foreach (['Rak Telur','Botol','Kardus','Minyak Jelantah','Buku'] as $j)
        <option value="{{ $j }}" @selected(old('jenis')===$j)>{{ $j }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label">Satuan</label>
    <select name="satuan" class="form-select" required>
      @foreach (['Liter','Pcs','Kilogram'] as $s)
        <option value="{{ $s }}" @selected(old('satuan')===$s)>{{ $s }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-4">
    <label class="form-label">Harga per Satuan</label>
    <input type="number" step="0.01" name="harga_per_satuan" value="{{ old('harga_per_satuan') }}" class="form-control" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Jumlah</label>
    <input type="number" step="0.01" name="jumlah" value="{{ old('jumlah') }}" class="form-control" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Saldo (otomatis)</label>
    <input type="text" id="saldo_display" class="form-control" disabled>
  </div>
  <div class="col-12 d-flex gap-2">
    <button class="btn btn-success" type="submit">Simpan</button>
    <a href="{{ route('nasabahs.show', $nasabah) }}" class="btn btn-secondary">Batal</a>
  </div>
</form>
@endsection
