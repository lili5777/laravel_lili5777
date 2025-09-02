@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-normal">
            <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Rumah Sakit
        </h4>
        <a href="{{ route('rumah-sakit.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('rumah-sakit.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">Nama Rumah Sakit</label>
                <input type="text" name="nama_rumah_sakit" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">Telepon</label>
                <input type="text" name="telepon" class="form-control form-control-sm" required>
            </div>
            <div class="col-12 mb-4">
                <label class="form-label small fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control form-control-sm" rows="3" required></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('rumah-sakit.index') }}" class="btn btn-sm btn-outline-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-check-circle me-1"></i> Simpan
            </button>
        </div>
    </form>
@endsection