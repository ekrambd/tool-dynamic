@extends('admin.layout')

@section('title', 'Conversion Logs')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Tool Conversions (Yajra DataTables)</h5>
        <a href="{{ route('admin.tools.index') }}" class="btn btn-secondary btn-sm">Back to Tools</a>
    </div>
    <div class="card-body">
        <table id="conversionsTable" class="table table-bordered table-hover w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tool</th>
                    <th>Filename</th>
                    <th>Size</th>
                    <th>Status</th>
                    <th>IP</th>
                    <th>Date</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#conversionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.conversions.index') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'tool_name', name: 'tool.name' },
            { data: 'original_filename', name: 'original_filename' },
            { data: 'file_size_kb', name: 'file_size' },
            { data: 'status', name: 'status' },
            { data: 'ip_address', name: 'ip_address' },
            { data: 'created_at', name: 'created_at' }
        ]
    });
});
</script>
@endpush
