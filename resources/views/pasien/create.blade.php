@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-normal">
            <i class="bi bi-plus-circle me-2 text-success"></i>Tambah Pasien
        </h4>
        <a href="{{ route('pasien.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('pasien.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">Nama Pasien</label>
                <input type="text" name="nama_pasien" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">No Telepon</label>
                <input type="text" name="no_telp" class="form-control form-control-sm" required>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label small fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control form-control-sm" rows="2" required></textarea>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label small fw-semibold">Rumah Sakit</label>
                <select name="rumah_sakit_id" class="form-select form-select-sm" required>
                    <option value="">-- Pilih Rumah Sakit --</option>
                    @foreach($rumahSakits as $rs)
                        <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('pasien.index') }}" class="btn btn-sm btn-outline-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-sm btn-success">
                <i class="bi bi-check-circle me-1"></i> Simpan
            </button>
        </div>
    </form>
@endsection