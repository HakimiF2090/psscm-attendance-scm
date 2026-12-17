@extends('layouts.app')

@section('title', 'Edit Batch | PSSCM UPSI Attendance')

@section('content')
<div class="center-container">
    <div class="form-card">
        <h2>Edit Batch</h2>
        <p class="subtitle">Update batch number and linked intake sessions.</p>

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

        <form method="POST" action="{{ route('admin.batches.update', $batch->id) }}" class="loading-form">
            @csrf
            @method('PUT')

            <label>Batch Number</label>
            <input
                type="text"
                name="batch_no"
                value="{{ old('batch_no', $batch->batch_no) }}"
                placeholder="Example: 36"
                required
            >

            <label>Intake / Sesi</label>
                <select name="intake_id" required>
                    <option value="">-- Select Intake --</option>
                    @foreach ($intakes as $intake)
                        <option value="{{ $intake->id }}"
                            {{ old('intake_id', $selectedIntakes[0] ?? '') == $intake->id ? 'selected' : '' }}>
                            {{ $intake->year }} - Sesi {{ $intake->sesi }}
                        </option>
                    @endforeach
                </select>

            <div class="btn-group">
                <button type="submit" class="btn-primary">Update Batch</button>
                <a href="{{ route('admin.batches.index') }}" class="btn-dark">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
