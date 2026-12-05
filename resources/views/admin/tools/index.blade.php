@extends('admin.layout')

@section('title', 'Manage Tools')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted small">Total Tools</div>
            <div class="fs-3 fw-bold">{{ $stats['total_tools'] }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted small">Active Tools</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['active_tools'] }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted small">Total Conversions</div>
            <div class="fs-3 fw-bold text-primary">{{ $stats['total_conversions'] }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted small">Total Usage</div>
            <div class="fs-3 fw-bold">{{ $stats['total_usage'] }}</div>
        </div></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Dynamic Tools (Yajra DataTables)</h5>
        <a href="{{ route('admin.tools.create') }}" class="btn btn-primary btn-sm">+ Add New Tool</a>
    </div>
    <div class="card-body">
        <table id="toolsTable" class="table table-bordered table-hover w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Primary Keyword</th>
                    <th>Usage</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#toolsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.tools.index') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'slug', name: 'slug' },
            { data: 'primary_keyword', name: 'primary_keyword' },
            { data: 'usage_count', name: 'usage_count' },
            { data: 'status_badge', name: 'is_active', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
