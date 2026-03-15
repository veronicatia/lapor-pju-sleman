@extends('layouts.admin')

@section('title', 'Data Kategori Laporan')

@section('content')
    <a href="{{ route('admin.report-category.create') }}" class="btn btn-primary mb-3">Tambah Data Kategori Laporan</a>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Data Kategori Laporan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Icon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->name }}</td>
                                <td><img src="{{ asset('storage/' . $category->image) }}" alt="image" width="100"></td>
                                <td>
                                    <a href="{{ route('admin.report-category.edit', $category->id) }}"
                                        class="btn btn-warning btn-sm"> Edit
                                    </a>
                                    <a href="{{ route('admin.report-category.show', $category->id) }}"
                                        class="btn btn-info btn-sm">Show
                                    </a>
                                    <form action="{{ route('admin.report-category.destroy', $category->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirmDelete(this)">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                    <script>
                                        function confirmDelete(form) {
                                            Swal.fire({
                                                title: 'Yakin ingin menghapus?',
                                                text: 'Data yang dihapus tidak dapat dikembalikan!',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonText: 'Ya, hapus',
                                                cancelButtonText: 'Batal',
                                                confirmButtonColor: '#d33',
                                                cancelButtonColor: '#3085d6'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    form.submit();
                                                }
                                            });
                                            return false;
                                        }
                                    </script>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection