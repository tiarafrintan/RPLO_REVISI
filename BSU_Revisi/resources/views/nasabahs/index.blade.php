@extends('layouts.app')
@section('title', 'Dashboard - Nasabah')
@section('content')
<div class="card shadow-sm soft-card border-0">
  <div class="card-header bg-white">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
      <h4 class="mb-0 d-flex align-items-center gap-2"><i class="bi bi-recycle text-success"></i><span>Daftar Nasabah</span></h4>
      <a href="{{ route('nasabahs.create') }}" class="btn btn-success shadow-sm rounded-3 transition duration-300">Tambah Nasabah</a>
    </div>
  </div>
  <div class="card-body py-3 py-md-4">
    <form method="GET" action="{{ route('nasabahs.index') }}" class="row g-2 mb-3 align-items-center">
      <div class="col-md-6">
        <div class="input-group shadow-sm">
          <span class="input-group-text bg-white"><i class="bi bi-search text-success"></i></span>
          <input type="text" name="q" value="{{ $search ?? '' }}" class="form-control" placeholder="Nama atau No HP" />
        </div>
      </div>
      <div class="col-md-4">
        <select name="status" class="form-select shadow-sm">
          <option value="" {{ empty($status) ? 'selected' : '' }}>Semua Status</option>
          <option value="aktif" {{ (isset($status) && $status==='aktif') ? 'selected' : '' }}>aktif</option>
          <option value="tidak_aktif" {{ (isset($status) && $status==='tidak_aktif') ? 'selected' : '' }}>tidak_aktif</option>
        </select>
      </div>
      <div class="col-md-2 d-grid d-md-flex gap-2">
        <button class="btn btn-primary w-100 shadow-sm rounded-3 transition duration-300" type="submit">Terapkan</button>
        <a href="{{ route('nasabahs.index') }}" class="btn btn-outline-secondary w-100 shadow-sm rounded-3 transition duration-300">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th style="width:60px">#</th>
            <th>Nama</th>
            <th style="width:160px">No HP</th>
            <th style="width:120px">Gender</th>
            <th style="width:220px">Status</th>
            <th style="width:160px">Tanggal Lahir</th>
            <th style="width:160px">Tanggal Daftar</th>
            <th style="width:160px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($nasabahs as $i => $n)
            <tr class="row-hover">
              <td>{{ $nasabahs->firstItem() + $i }}</td>
              <td><a href="{{ route('nasabahs.show', $n) }}">{{ $n->nama }}</a></td>
              <td>{{ $n->no_hp }}</td>
              <td class="text-capitalize">{{ str_replace('_', ' ', $n->gender) }}</td>
              <td>
                <form action="{{ route('nasabahs.confirm', $n) }}" method="POST" class="d-flex align-items-center gap-2">
                  @csrf
                  <span class="badge {{ $n->status==='aktif' ? 'bg-success' : 'bg-secondary' }} text-capitalize">
                    {{ str_replace('_',' ', $n->status) }}
                  </span>
                  <select name="status" class="form-select form-select-sm shadow-sm" onchange="this.form.submit()">
                    <option value="aktif" @selected($n->status==='aktif')>aktif</option>
                    <option value="tidak_aktif" @selected($n->status==='tidak_aktif')>tidak_aktif</option>
                  </select>
                </form>
              </td>
              <td>{{ $n->tanggal_lahir }}</td>
              <td>{{ $n->tanggal_daftar }}</td>
              <td class="d-flex gap-2">
                <a href="{{ route('nasabahs.edit', $n) }}" class="btn btn-sm btn-primary shadow-sm rounded-3 transition duration-300"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                <form action="{{ route('nasabahs.destroy', $n) }}" method="POST" onsubmit="return confirm('Hapus nasabah ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger shadow-sm rounded-3 transition duration-300" type="submit"><i class="bi bi-trash3 me-1"></i>Hapus</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{ $nasabahs->links() }}
  </div>
</div>
@endsection
