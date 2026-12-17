@extends('layouts.app')

@section('title', 'Submit Reason | PSSCM UPSI Attendance')

@section('content')
<div class="center-container">
    <div class="card">
        <div class="header-row">
            <div>
                <h2>Submit Absence Reason</h2>
                <p class="subtitle">
                    <strong>Class:</strong>
                    {{ \Carbon\Carbon::parse($class->date)->format('Y-m-d') }},
                    {{ \Carbon\Carbon::parse($class->time)->format('H:i') }},
                    {{ optional($class->intake)->year }} - Sesi {{ optional($class->intake)->sesi }}
                </p>
            </div>

            <a href="{{ route('student.dashboard') }}" class="btn-dark">
                Back to Dashboard
            </a>
        </div>

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if ($isLocked)
            <div class="notice">
                This reason has been locked. You cannot edit it.
            </div>
        @endif

        <form method="POST" action="{{ route('student.reason.store', $class->id) }}" enctype="multipart/form-data" class="loading-form">
            @csrf

            <label>Reason:</label>
            <textarea name="reason_text" {{ $isLocked ? 'readonly' : '' }} required>{{ old('reason_text', optional($reason)->reason_text) }}</textarea>

            @if (!empty(optional($reason)->file_path))
                <div class="file-box">
                    Uploaded File:
                    <a href="{{ asset($reason->file_path) }}" target="_blank">View File</a>
                </div>
            @endif

            @if (!$isLocked)
                <label>Upload File:</label>
                <input type="file" name="reason_file">
                <small>Allowed: PDF, JPG, PNG, DOC, DOCX. Max 5MB.</small>

                <br><br>
                <button type="submit" class="btn-primary">Submit Reason</button>
            @endif
        </form>
    </div>
</div>
@endsection
