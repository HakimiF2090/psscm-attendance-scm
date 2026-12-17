@extends('layouts.app')

@section('title', 'Reason Requests | PSSCM UPSI Attendance')

@section('content')
<div class="center-container">
    <div class="card">
        <div class="header-row">
            <div>
                <h2>Student Reason Requests</h2>
                <div class="subtitle">
                    View student absence reasons based on selected intake and sesi.
                </div>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn-dark">
                Back to Dashboard
            </a>
        </div>

        <form method="GET" action="{{ route('admin.reasons.index') }}" class="loading-form">
            <label>Filter by Intake Year & Sesi</label>

            <select name="intake_id">
                <option value="">-- All Intake & Sesi --</option>

                @foreach ($intakes as $intake)
                    <option value="{{ $intake->id }}" {{ (string) $selectedIntakeId === (string) $intake->id ? 'selected' : '' }}>
                        {{ $intake->year }} - Sesi {{ $intake->sesi }}
                    </option>
                @endforeach
            </select>

            <div class="btn-group">
                <button type="submit" class="btn-primary">
                    Filter
                </button>

                <a href="{{ route('admin.reasons.index') }}" class="btn-dark">
                    Reset
                </a>
            </div>
        </form>

        <div class="note">
            <strong>Result Summary</strong><br>
            Total Reason Requests: <strong>{{ $reasons->count() }}</strong><br>

            @if ($selectedIntakeId)
                Showing selected intake and sesi only.
            @else
                Showing all intake and sesi.
            @endif
        </div>

        @if ($reasons->isNotEmpty())
            <br>

            <div class="table-wrapper">
                <table class="responsive-table">
                    <tr>
                        <th>No</th>
                        <th>Student</th>
                        <th>Class Info</th>
                        <th>Reason</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Submitted At</th>
                    </tr>

                    @foreach ($reasons as $index => $reason)
                        <tr>
                            <td data-label="No">{{ $index + 1 }}</td>

                            <td data-label="Student">
                                <strong>{{ optional($reason->student)->nama ?? '-' }}</strong><br>
                                <span class="empty-small">No: {{ optional($reason->student)->no ?? '-' }}</span><br>
                                <span class="empty-small">{{ optional($reason->student)->email ?? '-' }}</span>
                            </td>

                            <td data-label="Class Info">
                                @if ($reason->trainingClass)
                                    <strong>{{ \Carbon\Carbon::parse($reason->trainingClass->date)->format('d/m/Y') }}</strong><br>
                                    <span class="empty-small">
                                        {{ \Carbon\Carbon::parse($reason->trainingClass->time)->format('h:i A') }}
                                    </span><br><br>

                                    <span class="badge">
                                        {{ optional($reason->trainingClass->intake)->year }} - Sesi {{ optional($reason->trainingClass->intake)->sesi }}
                                    </span>
                                @else
                                    <span class="empty-small">Class not found</span>
                                @endif
                            </td>

                            <td data-label="Reason" class="reason-cell">
                                <div class="reason-content">
                                    <div class="note reason-note">
                                        {!! nl2br(e($reason->reason_text)) !!}
                                    </div>
                                </div>
                            </td>

                            <td data-label="File">
                                @if (!empty($reason->file_path))
                                    <a class="back-link reason-file" href="{{ asset($reason->file_path) }}" target="_blank">
                                        View File
                                    </a>
                                @else
                                    <span class="empty-small">No file</span>
                                @endif
                            </td>

                            <td data-label="Status">
                                @if ($reason->status === 'Locked')
                                    <span class="status-pill status-locked">Locked</span>
                                @else
                                    <span class="status-pill status-pending">Pending</span>
                                @endif
                            </td>

                            <td data-label="Submitted At">
                                {{ optional($reason->submitted_at)->format('d/m/Y') ?? optional($reason->created_at)->format('d/m/Y') }}<br>
                                <span class="empty-small">
                                    {{ optional($reason->submitted_at)->format('h:i A') ?? optional($reason->created_at)->format('h:i A') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @else
            <br>
            <div class="empty">
                No reason request submitted yet.
            </div>
        @endif
    </div>
</div>
@endsection
