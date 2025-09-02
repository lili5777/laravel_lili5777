@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-normal">
            <i class="bi bi-pencil-square me-2 text-success"></i>Edit Pasien
        </h4>
        <a href="{{ route('pasien.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">Nama Pasien</label>
                <input type="text" name="nama_pasien" value="{{ $pasien->nama_pasien }}"
                    class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">No Telepon</label>
                <input type="text" name="no_telp" value="{{ $pasien->no_telp }}" class="form-control form-control-sm"
                    required>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label small fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control form-control-sm" rows="2"
                    required>{{ $pasien->alamat }}</textarea>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label small fw-semibold">Rumah Sakit</label>
                <select name="rumah_sakit_id" class="form-select form-select-sm" required>
                    @foreach($rumahSakits as $rs)
                        <option value="{{ $rs->id }}" {{ $pasien->rumah_sakit_id == $rs->id ? 'selected' : '' }}>
                            {{ $rs->nama_rumah_sakit }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('pasien.index') }}" class="btn btn-sm btn-outline-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-check-circle me-1"></i> Update
            </button>
        </div>
    </form>
@endsection