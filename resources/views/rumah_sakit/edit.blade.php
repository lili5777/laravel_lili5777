@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-normal">
            <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Rumah Sakit
        </h4>
        <a href="{{ route('rumah-sakit.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('rumah-sakit.update', $rs->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">Nama Rumah Sakit</label>
                <input type="text" name="nama_rumah_sakit" value="{{ $rs->nama_rumah_sakit }}"
                    class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" value="{{ $rs->email }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-semibold">Telepon</label>
                <input type="text" name="telepon" value="{{ $rs->telepon }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-12 mb-4">
                <label class="form-label small fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control form-control-sm" rows="3" required>{{ $rs->alamat }}</textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('rumah-sakit.index') }}" class="btn btn-sm btn-outline-secondary">
                Batal
            </a>
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-check-circle me-1"></i> Update
            </button>
        </div>
    </form>
@endsection