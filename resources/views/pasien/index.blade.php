@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-normal">
            <i class="bi bi-people me-2 text-success"></i>Data Pasien
        </h4>
        <a href="{{ route('pasien.create') }}" class="btn btn-sm btn-success">
            <i class="bi bi-plus-circle me-1"></i> Tambah Pasien
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <label class="form-label small fw-semibold mb-1">Filter Rumah Sakit</label>
            <select id="filter-rumah-sakit" class="form-select form-select-sm">
                <option value="">-- Semua Rumah Sakit --</option>
                @foreach($rumahSakits as $rs)
                    <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @if($pasiens->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover" id="table-pasien">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="py-2">#</th>
                        <th scope="col" class="py-2">Nama</th>
                        <th scope="col" class="py-2">Alamat</th>
                        <th scope="col" class="py-2">No Telp</th>
                        <th scope="col" class="py-2">Rumah Sakit</th>
                        <th scope="col" class="py-2 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pasiens as $p)
                        <tr>
                            <td class="py-2">{{ $loop->iteration }}</td>
                            <td class="py-2">{{ $p->nama_pasien }}</td>
                            <td class="py-2">{{ Str::limit($p->alamat, 30) }}</td>
                            <td class="py-2">{{ $p->no_telp }}</td>
                            <td class="py-2">{{ $p->rumahSakit->nama_rumah_sakit }}</td>
                            <td class="py-2 text-end">
                                <a href="{{ route('pasien.edit', $p->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger" onclick="deletePasien({{ $p->id }})">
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
            <i class="bi bi-people display-4 text-muted"></i>
            <p class="text-muted mt-3">Belum ada data pasien</p>
            <a href="{{ route('pasien.create') }}" class="btn btn-sm btn-success mt-2">
                <i class="bi bi-plus-circle me-1"></i> Tambah Data
            </a>
        </div>
    @endif

    <script>
        function deletePasien(id) {
            Swal.fire({
                title: "Hapus data pasien?",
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
                        url: "/pasien/delete/" + id,
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (res) {
                            if (res.success) {
                                // Hapus baris dari tabel
                                $('#table-pasien tbody tr').filter(function () {
                                    return $(this).find('td:first').text() == id;
                                }).remove();

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus!',
                                    text: res.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });

                                // Jika tabel kosong setelah penghapusan
                                if ($('#table-pasien tbody tr').length === 0) {
                                    location.reload();
                                }
                            }
                        },
                        error: function () {
                            Swal.fire("Error!", "Gagal menghapus data.", "error");
                        }
                    });
                }
            });
        }

        $('#filter-rumah-sakit').on('change', function () {
            var id = $(this).val();
            if (id) {
                $.get("/pasien/filter/" + id, function (data) {
                    $('#table-pasien tbody').html(data);
                });
            } else {
                location.reload();
            }
        });
    </script>
@endsection