@extends('layouts.app')

@section('title', 'Class List | PSSCM UPSI Attendance')

@section('content')
<div class="center-container">
    <div class="card">

        <div class="header-row">
            <div>
                <h2>Class List</h2>

                <div class="subtitle">
                    Showing:
                    <strong>
                        @if ($selectedIntake)
                            {{ $selectedIntake->year }} - Sesi {{ $selectedIntake->sesi }}
                        @else
                            -
                        @endif
                    </strong>
                </div>
            </div>

            <a href="{{ route('admin.classes.create') }}" class="btn-primary">+ Add New Class</a>
        </div>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('admin.classes.index') }}" style="margin: 10px 0 20px;">
            <label><strong>Select Intake:</strong></label>

            <select name="intake_id" onchange="this.form.submit()">
                @foreach ($intakes as $intake)
                    <option value="{{ $intake->id }}" {{ (string) $selectedIntakeId === (string) $intake->id ? 'selected' : '' }}>
                        {{ $intake->year }} - Sesi {{ $intake->sesi }}
                    </option>
                @endforeach
            </select>
        </form>

        @if ($classes->isNotEmpty())
            <div class="table-wrapper">
                <table class="responsive-table">
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Intake Year</th>
                        <th>Sesi</th>
                        <th>Batches</th>
                        <th>Action</th>
                    </tr>

                    @foreach ($classes as $trainingClass)
                        <tr>
                            <td data-label="ID">{{ $loop->iteration }}</td>

                            <td data-label="Date">
                                <strong>{{ $trainingClass->date }}</strong>
                            </td>

                            <td data-label="Time">
                                {{ \Illuminate\Support\Str::of($trainingClass->time)->substr(0, 5) }}
                            </td>

                            <td data-label="Intake Year">
                                {{ $trainingClass->intake->year ?? '-' }}
                            </td>

                            <td data-label="Sesi">
                                <span class="badge badge-up">
                                    Sesi {{ $trainingClass->intake->sesi ?? '-' }}
                                </span>
                            </td>

                            <td data-label="Batches">
                                @if ($trainingClass->batches->isNotEmpty())
                                    <div class="badge-list">
                                        @foreach ($trainingClass->batches as $batch)
                                            <span class="badge">Batch {{ $batch->batch_no }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    -
                                @endif
                            </td>

                            <td data-label="Action">
                                <div class="action">
                                    <a class="btn-edit" href="{{ route('admin.attendance.mark', $trainingClass->id) }}">
                                        Mark
                                    </a>

                                    <form method="POST" action="{{ route('admin.classes.destroy', $trainingClass->id) }}" style="margin:0;" onsubmit="return confirm('Delete this class?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @else
            <div class="empty">
                No class record found for selected intake.
            </div>
        @endif

        <a href="{{ route('admin.dashboard') }}" class="back-link">← Back to Dashboard</a>
    </div>
</div>
@endsection
