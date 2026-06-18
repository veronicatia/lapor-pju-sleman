@extends('layouts.admin')

@section('title', 'Data Laporan')

@push('styles')
<style>
/* Custom Pagination Styles - Force apply to Bootstrap pagination */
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

/* Style for Previous and Next buttons only */
.page-item:first-child .page-link,
.page-item:last-child .page-link {
    padding: 0.5rem 1rem;
    font-weight: 600;
}

/* Remove the arrow icons from prev/next if you don't want them */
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
.d-flex.justify-content-end.mt-3 {
    flex-wrap: wrap;
    justify-content: center !important;
}

@media (min-width: 992px) {
    .d-flex.justify-content-end.mt-3 {
        justify-content: flex-end !important;
    }
}
</style>
@endpush

@section('content')

<a href="{{ route('admin.report.create') }}" class="btn btn-primary mb-3">
    Tambah Data Laporan
</a>

<div class="card shadow mb-4">

    <!-- HEADER -->
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            Daftar Data Laporan
        </h6>
    </div>

    <div class="card-body">

        <!-- FILTER + PER PAGE -->
        <div class="d-flex justify-content-between align-items-end flex-wrap mb-3">

            <!-- FILTER -->
            <form method="GET"
                  action="{{ route('admin.report.index') }}"
                  class="form-inline">

                <div class="form-group mr-2">
                    <label class="mr-2">Dari</label>
                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="{{ request('start_date') }}">
                </div>

                <div class="form-group mr-2">
                    <label class="mr-2">Sampai</label>
                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="{{ request('end_date') }}">
                </div>

                <div class="form-group mr-2">
                    <label class="mr-2">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Terkirim</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Diproses</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>

                <button type="submit"
                        class="btn btn-primary mr-2">
                    Filter
                </button>

                <a href="{{ route('admin.report.index') }}"
                   class="btn btn-secondary mr-2">
                    Reset
                </a>

                <a href="{{ route('admin.report.export', request()->query()) }}"
                   class="btn btn-success">
                    Download Excel
                </a>

            </form>

            <!-- PER PAGE -->
            <form method="GET"
                  class="form-inline">

                <input type="hidden"
                       name="start_date"
                       value="{{ request('start_date') }}">

                <input type="hidden"
                       name="end_date"
                       value="{{ request('end_date') }}">

                <input type="hidden"
                       name="status"
                       value="{{ request('status') }}">

                <label class="mr-2 mb-0">
                    Tampilkan:
                </label>

                <select name="per_page"
                        onchange="this.form.submit()"
                        class="form-control"
                        style="width:100px">

                    <option value="10"
                        {{ request('per_page') == 10 ? 'selected' : '' }}>
                        10
                    </option>

                    <option value="20"
                        {{ request('per_page') == 20 ? 'selected' : '' }}>
                        20
                    </option>

                    <option value="50"
                        {{ request('per_page') == 50 ? 'selected' : '' }}>
                        50
                    </option>

                </select>

            </form>

        </div>

        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table table-bordered"
                   id="dataTable"
                   width="100%"
                   cellspacing="0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Laporan</th>
                        <th>Status</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Judul Laporan</th>
                        <th>Bukti</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($reports as $report)

                    <tr>

                        <td>
                            {{ ($reports->currentPage() - 1)
                                * $reports->perPage()
                                + $loop->iteration }}
                        </td>

                        <td>
                            <code>
                                {{ $report->code ?? 'N/A' }}
                            </code>
                        </td>
                        
                        <td>
                            @php
                                $status = $report->status ?? 'pending';
                                $statusLabels = [
                                    'pending' => 'Terkirim',
                                    'in_progress' => 'Diproses',
                                    'completed' => 'Selesai',
                                    'rejected' => 'Ditolak',
                                    'late' => 'Terlambat'
                                ];
                                $statusClasses = [
                                    'pending' => 'badge-secondary',
                                    'in_progress' => 'badge-warning',
                                    'completed' => 'badge-success',
                                    'rejected' => 'badge-danger',
                                    'late' => 'badge-dark'
                                ];
                            @endphp
                            <span class="badge {{ $statusClasses[$status] ?? 'badge-secondary' }}">
                                {{ $statusLabels[$status] ?? ucfirst($status) }}
                            </span>
                        </td>

                        <td>
                            {{ $report->resident?->user?->name
                               ?? 'Pelapor Tidak Diketahui' }}
                        </td>

                        <td>
                            <span class="badge badge-info">
                                {{ $report->category?->name
                                   ?? 'Tidak ada kategori' }}
                            </span>
                        </td>

                        <td>
                            {{ $report->title ?? 'N/A' }}
                        </td>

                        <td>

                            @if(!empty($report->image))

                                <a href="{{ asset('storage/' . $report->image) }}"
                                   target="_blank">

                                    <img src="{{ asset('storage/' . $report->image) }}"
                                         width="60"
                                         class="img-thumbnail">

                                </a>

                            @else

                                <span class="text-muted small">
                                    Tidak ada
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ $report->created_at->format('d/m/Y') }}
                        </td>

                        <td style="white-space: nowrap;">

                            <a href="{{ route('admin.report.edit', $report->id) }}"
                               class="btn btn-warning btn-sm mr-1">
                                Edit
                            </a>

                            <a href="{{ route('admin.report.show', $report->id) }}"
                               class="btn btn-info btn-sm mr-1">
                                Show
                            </a>

                            <form action="{{ route('admin.report.destroy', $report->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirmDelete(this)">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8"
                            class="text-center py-4">

                            <div class="text-muted">

                                <i class="fas fa-inbox fa-2x mb-2"></i>

                                <p>
                                    Tidak ada data laporan
                                </p>

                            </div>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION - Simplified with proper styling -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted small">
                    Menampilkan {{ $reports->firstItem() ?? 0 }} sampai {{ $reports->lastItem() ?? 0 }} 
                    dari {{ $reports->total() }} data
                </div>
            @if ($reports->hasPages())
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        {{-- Previous Page Link --}}
                        @if ($reports->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">Previous</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $reports->previousPageUrl() }}" rel="prev">Previous</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($reports->getUrlRange(1, $reports->lastPage()) as $page => $url)
                            @if ($page == $reports->currentPage())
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
                        @if ($reports->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $reports->nextPageUrl() }}" rel="next">Next</a>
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

        paging: false,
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
// <script>
// document.addEventListener("DOMContentLoaded", function() {

//     let newReports = {{ $newReports ?? 0 }};

//     let message = newReports > 0
//         ? 'Terdapat ' + newReports + ' laporan yang perlu segera diproses.'
//         : 'Tidak ada laporan baru.';

//     Swal.fire({
//         icon: 'info',
//         title: 'Notifikasi',
//         text: message,
//     });

// });
// </script>
@endpush