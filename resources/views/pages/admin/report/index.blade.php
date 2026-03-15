@extends('layouts.admin')

@section('title', 'Data Laporan')

@section('content')
    <a href="{{ route('admin.report.create') }}" class="btn btn-primary mb-3">
         Tambah Data Laporan
    </a>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Data Laporan</h6>
        </div>
        <div class="card shadow mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.report.index') }}" class="form-inline">

            <div class="form-group mr-2">
                <label class="mr-2">Dari</label>
                <input type="date" name="start_date" class="form-control"
                    value="{{ request('start_date') }}">
            </div>

            <div class="form-group mr-2">
                <label class="mr-2">Sampai</label>
                <input type="date" name="end_date" class="form-control"
                    value="{{ request('end_date') }}">
            </div>

            <button type="submit" class="btn btn-primary mr-2">
                Filter
            </button>

            <a href="{{ route('admin.report.index') }}" class="btn btn-secondary mr-2">
                Reset
            </a>

            <a href="{{ route('admin.report.export', request()->query()) }}"
               class="btn btn-success">
                Download Excel
            </a>

        </form>
    </div>
</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Laporan</th>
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
                                <td>{{ $loop->iteration }}</td>
                                <td><code>{{ $report->code ?? 'N/A' }}</code></td>
                                <td> {{ $report->resident?->user?->name ?? 'Pelapor Tidak Diketahui' }} </td>
                                <td><span class="badge badge-info">
                                        {{ $report->category?->name ?? 'Tidak ada kategori' }}
                                    </span>
                                </td>
                                <td>{{ $report->title ?? 'N/A' }}</td>
                                
                                <td>
                                    @if(!empty($report->image))
                                        <a href="{{ asset('storage/' . $report->image) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $report->image) }}" 
                                                 alt="Bukti Laporan" 
                                                 width="60" 
                                                 class="img-thumbnail">
                                        </a>
                                    @else
                                        <span class="text-muted small">Tidak ada</span>
                                    @endif
                                </td>
                                <td>{{ $report->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.report.edit', $report->id) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <a href="{{ route('admin.report.show', $report->id) }}"
                                            class="btn btn-info btn-sm">
                                            Show
                                        </a>

                                        <form action="{{ route('admin.report.destroy', $report->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirmDelete(this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>Tidak ada data laporan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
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

<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            "order": [[0, "asc"]]
        });
    });
</script>
@endpush