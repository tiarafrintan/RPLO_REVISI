@extends('layouts.app')
@section('title', 'Tambah Nasabah')
@section('content')
<h4 class="mb-3">Tambah Nasabah</h4>
<form action="{{ route('nasabahs.store') }}" method="POST" class="row g-3">
  @csrf
  <div class="col-md-6">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" value="{{ old('nama') }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">No HP</label>
    <input type="tel" name="no_hp" value="{{ old('no_hp') }}" class="form-control" required inputmode="numeric" pattern="[0-9]*" maxlength="15" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
  </div>
  <div class="col-12">
    <label class="form-label">Alamat</label>
    <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
  </div>
  <div class="col-md-6">
    <label class="form-label">Gender</label>
    <select name="gender" class="form-select" required>
      <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Pilih gender</option>
      <option value="laki_laki" {{ old('gender')==='laki_laki' ? 'selected' : '' }}>Laki-laki</option>
      <option value="perempuan" {{ old('gender')==='perempuan' ? 'selected' : '' }}>Perempuan</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
      <option value="aktif">aktif</option>
      <option value="tidak_aktif">tidak_aktif</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Tanggal Daftar</label>
    <input type="date" name="tanggal_daftar" value="{{ old('tanggal_daftar', date('Y-m-d')) }}" class="form-control" required>
  </div>
  <div class="col-12 d-flex gap-2">
    <button class="btn btn-success" type="submit">Simpan</button>
    <a href="{{ route('nasabahs.index') }}" class="btn btn-secondary">Batal</a>
  </div>
</form>
@endsection
