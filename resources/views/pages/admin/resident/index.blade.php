@extends('layouts.admin')

@section('title', 'Data Pelaporan')

@section('content')
    <a href="{{ route('admin.resident.create') }}" class="btn btn-primary mb-3">Tambah Data Masyarakat</a>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Data</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Email</th>
                            <th>Nama</th>
                            <th>Avatar</th>
                            <th>Status User</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $counter = 1; @endphp
                        @foreach ($residents as $resident)
                            <tr>
                                <td>{{ $counter++ }}</td>
                                <td>{{ $resident->user?->email ?? 'User Telah Dihapus' }}</td>
                                <td>{{ $resident->user?->name ?? 'User Telah Dihapus' }}</td>
                                <td>
                                    @if($resident->avatar)
                                        <img src="{{ asset('storage/' . $resident->avatar) }}" alt="Avatar" width="100">
                                    @else
                                        <span class="text-muted">No Avatar</span>
                                    @endif
                                </td>
                                <td>
                                    @if($resident->user && $resident->user->deleted_at === null)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    @if($resident->user && $resident->user->deleted_at === null)
                                        <!-- Tampilkan action buttons hanya untuk user aktif -->
                                        <a href="{{ route('admin.resident.edit', $resident->id) }}" 
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <a href="{{ route('admin.resident.show', $resident->id) }}" 
                                           class="btn btn-info btn-sm">
                                            Show
                                        </a>

                                        <form action="{{ route('admin.resident.destroy', $resident->id) }}" 
                                              method="POST" class="d-inline" 
                                              onsubmit="return confirmDelete(this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">User tidak aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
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
@endpush