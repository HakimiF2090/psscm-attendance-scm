@extends('layouts.app')

@section('title', 'List Intake')

@section('content')
<div class="center-container">
    <div class="card">

        <div class="header-row">
            <div>
                <h2>List Intake</h2>
                <div class="subtitle">Filter by Year (Latest year auto selected)</div>
            </div>

            <a href="{{ route('admin.intakes.create') }}" class="btn-primary">+ Add New Intake</a>
        </div>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <!-- YEAR FILTER DROPDOWN -->
        <form method="get" action="{{ route('admin.intakes.index') }}" style="margin-bottom:15px;">
            <label><strong>Select Year:</strong></label>

            <select name="year" onchange="this.form.submit()">
                @foreach ($years as $y)
                    <option value="{{ $y }}" {{ (string) $selectedYear === (string) $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endforeach
            </select>
        </form>

        @if ($intakes->isNotEmpty())
            <div class="table-wrapper">
                <table id="intakeTable" class="responsive-table">
                    <tr>
                        <th>ID</th>
                        <th>Year</th>
                        <th>Sesi</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>

                    @foreach ($intakes as $intake)
                        <tr id="row-{{ $intake->id }}">
                            <td data-label="ID">{{ $loop->iteration }}</td>
                            <td data-label="Year"><strong>{{ $intake->year }}</strong></td>
                            <td data-label="Sesi">
                                <span class="badge">Sesi {{ $intake->sesi }}</span>
                            </td>
                            <td data-label="Created At">{{ $intake->created_at }}</td>
                            <td data-label="Action">
                                <div class="action">
                                    <a class="btn-edit" href="{{ route('admin.intakes.edit', $intake) }}">Edit</a>

                                    <button class="btn-delete" type="button" onclick="deleteIntake({{ $intake->id }})">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @else
            <div class="empty">
                No intake record found for selected year.
            </div>
        @endif

        <a href="{{ route('admin.dashboard') }}" class="back-link">← Back to Dashboard</a>

    </div>
</div>
@endsection

@section('scripts')
<script>
function deleteIntake(id) {
    if (confirm('Delete this intake?')) {
        fetch('/admin/intakes/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(function(response) {
            if (response.ok) {
                var row = document.getElementById('row-' + id);
                if (row) row.remove();
            } else {
                alert('Failed to delete intake');
            }
        })
        .catch(function() {
            alert('Failed to delete intake');
        });
    }
}
</script>
@endsection
