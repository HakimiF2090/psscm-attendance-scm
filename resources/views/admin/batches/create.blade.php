@extends('layouts.app')

@section('title', 'Add Batch | PSSCM UPSI Attendance')

@section('content')
<div class="center-container">
    <div class="form-card">
        <h2>Add Batch</h2>
        <p class="subtitle">Create or assign batch to intake session</p>

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $msg)
                    {{ $msg }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.batches.store') }}" class="loading-form">
            @csrf

            <label>Batch Number</label>
            <input
                type="text"
                name="batch_no"
                value="{{ old('batch_no') }}"
                placeholder="Example: 36"
                required
            >

            <label>Intake / Sesi</label>
            <select name="intake_id" required>
                <option value="">-- Select Intake --</option>
                @foreach ($intakes as $intake)
                    <option value="{{ $intake->id }}" {{ old('intake_id') == $intake->id ? 'selected' : '' }}>
                        {{ $intake->year }} - Sesi {{ $intake->sesi }}
                    </option>
                @endforeach
            </select>

            <div class="btn-group">
                <button type="submit" class="btn-primary">Add Batch</button>
                <a href="{{ route('admin.batches.index') }}" class="btn-dark">Back</a>
            </div>
        </form>

        <div class="note">
            Note: Same batch can be linked to multiple intakes, but duplicate linking is not allowed.
        </div>
    </div>
</div>
@endsection
