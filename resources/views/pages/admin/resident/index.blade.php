@extends('layouts.admin')

@section('title', 'Data Pelaporan')

@push('styles')
<style>
/* Custom Pagination Styles */
.pagination {
    display: flex;
    padding-left: 0;
    list-style: none;
    border-radius: 0.35rem;
    gap: 0.5rem;
    margin: 0;
}

.page-item {
    margin: 0;
    list-style: none;
}

.page-link {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 38px;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
    font-weight: 500;
    line-height: 1.25;
    color: #5a5c69;
    background-color: #fff;
    border: 1px solid #dddfeb;
    border-radius: 0.35rem;
    transition: all 0.2s ease-in-out;
    text-decoration: none;
}

.page-link:hover {
    background-color: #eaecf4;
    border-color: #dddfeb;
    color: #4e73df;
    text-decoration: none;
    transform: translateY(-1px);
}

.page-item.active .page-link {
    background-color: #4e73df;
    border-color: #4e73df;
    color: #fff;
    font-weight: 600;
    box-shadow: 0 2px 4px rgba(78, 115, 223, 0.3);
}

.page-item.disabled .page-link {
    background-color: #f8f9fc;
    border-color: #dddfeb;
    color: #858796;
    cursor: not-allowed;
    opacity: 0.6;
    pointer-events: none;
}

/* Style for Previous and Next buttons */
.page-item:first-child .page-link,
.page-item:last-child .page-link {
    padding: 0.5rem 1rem;
    font-weight: 600;
}

/* Add arrow icons */
.page-item:first-child .page-link::before {
    content: "« ";
    font-weight: normal;
}

.page-item:last-child .page-link::after {
    content: " »";
    font-weight: normal;
}

/* Responsive */
@media (max-width: 768px) {
    .pagination {
        gap: 0.35rem;
        justify-content: center;
    }
    
    .page-link {
        min-width: 32px;
        height: 32px;
        padding: 0.35rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .page-item:first-child .page-link,
    .page-item:last-child .page-link {
        padding: 0.35rem 0.65rem;
    }
    
    .page-item:first-child .page-link::before,
    .page-item:last-child .page-link::after {
        content: "";
    }
}

/* Pagination container */
.d-flex.justify-content-end.mt-4 {
    flex-wrap: wrap;
    justify-content: center !important;
}

@media (min-width: 992px) {
    .d-flex.justify-content-end.mt-4 {
        justify-content: flex-end !important;
    }
}

/* Per page dropdown styling */
.per-page-form {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.per-page-form label {
    margin: 0;
    font-size: 0.875rem;
    color: #5a5c69;
}

.per-page-form select {
    width: 100px;
    cursor: pointer;
}
</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.resident.create') }}" class="btn btn-primary">
            Tambah Data Masyarakat
        </a>

        <!-- PER PAGE SELECTION -->
        <form method="GET" 
              action="{{ route('admin.resident.index') }}" 
              class="per-page-form">
            <label class="mr-2">Tampilkan:</label>
            <select name="per_page" 
                    onchange="this.form.submit()" 
                    class="form-control form-control-sm"
                    style="width: auto; min-width: 70px;">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            </select>
        </form>
    </div>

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
                        @forelse ($residents as $resident)
                            <tr>
                                <td>
                                    {{ ($residents->currentPage() - 1) * $residents->perPage() + $loop->iteration }}
                                </td>
                                <td>{{ $resident->user?->email ?? 'User Telah Dihapus' }}</td>
                                <td>{{ $resident->user?->name ?? 'User Telah Dihapus' }}</td>
                                <td>
                                    <img 
                                        src="{{ $resident->avatar 
                                            ? asset('storage/' . $resident->avatar) 
                                            : asset('images/default-avatar.png') }}"
                                        alt="Avatar"
                                        width="50"
                                        height="50"
                                        class="rounded-circle border"
                                        style="object-fit: cover;"
                                        onerror="this.src='{{ asset('images/default-avatar.png') }}';">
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
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>Tidak ada data masyarakat</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted small">
                    Menampilkan {{ $residents->firstItem() ?? 0 }} sampai {{ $residents->lastItem() ?? 0 }} 
                    dari {{ $residents->total() }} data
                </div>
                
                @if ($residents->hasPages())
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            {{-- Previous Page Link --}}
                            @if ($residents->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">Previous</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $residents->previousPageUrl() }}" rel="prev">Previous</a>
                                </li>
                            @endif

                            {{-- Pagination Elements --}}
                            @foreach ($residents->getUrlRange(1, $residents->lastPage()) as $page => $url)
                                @if ($page == $residents->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach

                            {{-- Next Page Link --}}
                            @if ($residents->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $residents->nextPageUrl() }}" rel="next">Next</a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">Next</span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                @endif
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

<script>
$(document).ready(function () {
    let table = $('#dataTable');

    if ($.fn.DataTable.isDataTable(table)) {
        table.DataTable().destroy();
    }

    table.DataTable({
        paging: false, // Disable DataTables pagination since we use Laravel pagination
        lengthChange: false,
        info: false,
        searching: true,
        ordering: true,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>
@endpush