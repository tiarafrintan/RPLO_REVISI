@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('content')
<h4 class="mb-3">Detail Transaksi</h4>
<div class="card">
  <div class="card-body">
    <div><strong>Tanggal:</strong> {{ $transaksi->tanggal }}</div>
    <div><strong>Jenis:</strong> {{ $transaksi->jenis }}</div>
    <div><strong>Satuan:</strong> {{ $transaksi->satuan }}</div>
    <div><strong>Harga/Satuan:</strong> Rp {{ number_format($transaksi->harga_per_satuan, 2, ',', '.') }}</div>
    <div><strong>Jumlah:</strong> {{ $transaksi->jumlah }}</div>
    <div><strong>Saldo:</strong> Rp {{ number_format($transaksi->saldo, 2, ',', '.') }}</div>
    <div class="mt-3">
      <a class="btn btn-secondary" href="{{ route('nasabahs.show', $transaksi->nasabah) }}">Kembali</a>
    </div>
  </div>
</div>
@endsection
