@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-normal">
            <i class="bi bi-hospital me-2 text-primary"></i>Data Rumah Sakit
        </h4>
        <a href="{{ route('rumah-sakit.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah
        </a>
    </div>

    @if($data->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="py-2">#</th>
                        <th scope="col" class="py-2">Nama Rumah Sakit</th>
                        <th scope="col" class="py-2">Alamat</th>
                        <th scope="col" class="py-2">Email</th>
                        <th scope="col" class="py-2">Telepon</th>
                        <th scope="col" class="py-2 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $rs)
                        <tr id="row-{{ $rs->id }}">
                            <td class="py-2">{{ $loop->iteration }}</td>
                            <td class="py-2">{{ $rs->nama_rumah_sakit }}</td>
                            <td class="py-2">{{ Str::limit($rs->alamat, 30) }}</td>
                            <td class="py-2">{{ $rs->email }}</td>
                            <td class="py-2">{{ $rs->telepon }}</td>
                            <td class="py-2 text-end">
                                <a href="{{ route('rumah-sakit.edit', $rs->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteRS({{ $rs->id }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-hospital display-4 text-muted"></i>
            <p class="text-muted mt-3">Belum ada data rumah sakit</p>
            <a href="{{ route('rumah-sakit.create') }}" class="btn btn-sm btn-primary mt-2">
                <i class="bi bi-plus-circle me-1"></i> Tambah Data
            </a>
        </div>
    @endif

    <script>
        function deleteRS(id) {
            Swal.fire({
                title: "Hapus data?",
                text: "Data yang dihapus tidak dapat dikembalikan",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "/rumah-sakit/delete/" + id,
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (res) {
                            if (res.success) {
                                $("#row-" + id).remove();
                                Swal.fire("Terhapus!", res.message, "success");
                            }
                        },
                        error: function () {
                            Swal.fire("Error!", "Terjadi kesalahan.", "error");
                        }
                    });
                }
            });
        }
    </script>
@endsection