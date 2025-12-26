@extends('layouts.app')
@section('title', 'Edit Nasabah')
@section('content')
<h4 class="mb-3">Edit Nasabah</h4>
<form action="{{ route('nasabahs.update', $nasabah) }}" method="POST" class="row g-3">
  @csrf
  @method('PUT')
  <div class="col-md-6">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" value="{{ old('nama', $nasabah->nama) }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">No HP</label>
    <input type="tel" name="no_hp" value="{{ old('no_hp', $nasabah->no_hp) }}" class="form-control" required inputmode="numeric" pattern="[0-9]*" maxlength="15" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
  </div>
  <div class="col-12">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $nasabah->alamat) }}</textarea>
  </div>
  <div class="col-md-6">
    <label class="form-label">Gender</label>
    <select name="gender" class="form-select" required>
      @php($g = old('gender', $nasabah->gender))
      <option value="laki_laki" @selected($g==='laki_laki')>Laki-laki</option>
      <option value="perempuan" @selected($g==='perempuan')>Perempuan</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $nasabah->tanggal_lahir) }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
      @foreach (['aktif','tidak_aktif'] as $s)
        <option value="{{ $s }}" @selected(old('status', $nasabah->status) === $s)>{{ $s }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Tanggal Daftar</label>
    <input type="date" name="tanggal_daftar" value="{{ old('tanggal_daftar', $nasabah->tanggal_daftar) }}" class="form-control" required>
  </div>
  <div class="col-12 d-flex gap-2">
    <button class="btn btn-success" type="submit">Update</button>
    <a href="{{ route('nasabahs.show', $nasabah) }}" class="btn btn-secondary">Batal</a>
  </div>
</form>
@endsection
