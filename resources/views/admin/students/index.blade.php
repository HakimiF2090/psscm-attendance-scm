@extends('layouts.app')

@section('title', 'Student List')

@section('content')
<div class="center-container">
    <div class="card">
        <div class="header-row">
            <div>
                <h2>Student List</h2>
                <div class="subtitle">
                    Showing batch:
                    <strong>Batch {{ $latestBatch->batch_no ?? '-' }}</strong>
                </div>
            </div>

            <a href="{{ route('admin.students.create') }}" class="btn-primary">+ Add New Student</a>
        </div>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="get" style="margin: 10px 0 20px;">
            <label><strong>Select Batch:</strong></label>
            <select name="batch_id" onchange="this.form.submit()">
                @foreach ($batches as $batch)
                    <option value="{{ $batch->id }}" {{ (string) $selectedBatchId === (string) $batch->id ? 'selected' : '' }}>
                        Batch {{ $batch->batch_no }}
                    </option>
                @endforeach
            </select>
        </form>

        @if ($students->count())
            <div class="table-wrapper">
                <table class="responsive-table">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>No</th>
                        <th>Email</th>
                        <th>Batch</th>
                        <th>Action</th>
                    </tr>

                    @foreach ($students as $student)
                        <tr id="row-{{ $student->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $student->nama }}</strong></td>
                            <td>{{ $student->no }}</td>
                            <td>{{ $student->email }}</td>
                            <td>
                                <span class="badge">Batch {{ $student->batch->batch_no ?? '-' }}</span>
                            </td>
                            <td>
                                <div class="action">
                                    <a class="btn-edit" href="{{ route('admin.students.edit', $student) }}">Edit</a>
                                    <button class="btn-delete" type="button" onclick="deleteStudent({{ $student->id }})">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @else
            <div class="empty">No student record found for selected batch.</div>
        @endif

        <a href="{{ route('admin.dashboard') }}" class="back-link">← Back to Dashboard</a>
    </div>
</div>

<script>
function deleteStudent(id) {
    if (confirm('Delete this student?')) {
        fetch('{{ url('/admin/students') }}/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'text/plain'
            }
        })
        .then(response => response.text())
        .then(text => {
            if (text.trim() === 'success') {
                document.getElementById('row-' + id)?.remove();
            } else {
                alert('Failed to delete student');
            }
        })
        .catch(() => alert('Failed to delete student'));
    }
}
</script>
@endsection
