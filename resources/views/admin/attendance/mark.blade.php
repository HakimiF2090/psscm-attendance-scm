@extends('layouts.app')

@section('title', 'Mark Attendance | PSSCM UPSI Attendance')

@section('content')
<div class="center-container">
    <div class="card">

        <div class="header-row">
            <div>
                <h2>Mark Attendance</h2>

                <div class="subtitle">
                    {{ $title }}

                    @if ($class->intake)
                        <br><br>
                        <span class="badge">
                            {{ $class->intake->year }} - Sesi {{ $class->intake->sesi }}
                        </span>
                    @endif
                </div>
            </div>

            <a href="{{ route('admin.classes.index') }}" class="btn-dark">
                Back to Class List
            </a>
        </div>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if ($students->isNotEmpty())
            <form method="POST" action="{{ route('admin.attendance.store', $class->id) }}" class="loading-form">
                @csrf

                <div class="table-wrapper">
                    <table class="responsive-table">
                        <tr>
                            <th>Nama</th>
                            <th>No</th>
                            <th>Email</th>
                            <th>Batch</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>

                        @foreach ($students as $student)
                            @php
                                $currentStatus = old('status.' . $student->id, $attendanceMap[$student->id] ?? '');
                                $reason = $reasonMap[$student->id] ?? null;
                            @endphp

                            <tr>
                                <td data-label="Nama">
                                    <strong>{{ $student->nama }}</strong>
                                </td>

                                <td data-label="No">
                                    {{ $student->no }}
                                </td>

                                <td data-label="Email">
                                    {{ $student->email }}
                                </td>

                                <td data-label="Batch">
                                    <span class="badge">
                                        Batch {{ $student->batch->batch_no ?? '-' }}
                                    </span>
                                </td>

                                <td data-label="Reason" class="reason-cell">
                                    <div class="reason-content">
                                        @if ($reason)
                                            @if ($reason->status !== 'Locked')
                                                <span class="badge">Pending</span>
                                            @else
                                                <span class="badge">Locked</span>
                                            @endif

                                            <div class="empty-small">
                                                Submitted:<br>
                                                {{ optional($reason->submitted_at)->format('Y-m-d H:i:s') ?? optional($reason->created_at)->format('Y-m-d H:i:s') }}
                                            </div>

                                            <div class="note reason-note">
                                                {!! nl2br(e($reason->reason_text)) !!}
                                            </div>

                                            @if (!empty($reason->file_path))
                                                <a href="{{ asset($reason->file_path) }}" target="_blank" class="back-link reason-file">
                                                    View File
                                                </a>
                                            @endif
                                        @else
                                            <span class="empty-small">No reason submitted</span>
                                        @endif
                                    </div>
                                </td>

                                <td data-label="Status">
                                    <select name="status[{{ $student->id }}]" class="attendance-status-select" required>
                                        <option value="" disabled {{ $currentStatus === '' ? 'selected' : '' }}>
                                            -- Pilih Status --
                                        </option>
                                        <option value="Hadir" {{ $currentStatus === 'Hadir' ? 'selected' : '' }}>
                                            Hadir
                                        </option>
                                        <option value="Tidak Hadir" {{ $currentStatus === 'Tidak Hadir' ? 'selected' : '' }}>
                                            Tidak Hadir
                                        </option>
                                        <option value="Bersebab" {{ $currentStatus === 'Bersebab' ? 'selected' : '' }}>
                                            Bersebab
                                        </option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                <div class="btn-group" style="margin-top:20px;">
                    <button type="submit" class="btn-primary">
                        Save Attendance
                    </button>
                </div>
            </form>
        @else
            <div class="empty">
                No students found for this class.
            </div>
        @endif

    </div>
</div>

<div id="loadingOverlay" class="loading-overlay">
    <div class="loading-box">
        <div class="loading-spinner"></div>
        <h3>Saving...</h3>
        <p>Please wait while the attendance is being saved.</p>
    </div>
</div>

<script>
document.querySelectorAll('.loading-form').forEach(function(form) {
    form.addEventListener('submit', function() {
        if (form.checkValidity()) {
            var loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                loadingOverlay.classList.add('show');
            }
        }
    });
});
</script>
@endsection
