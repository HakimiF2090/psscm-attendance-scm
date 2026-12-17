@extends('layouts.app')

@section('title', 'Edit Intake')

@section('content')
<div class="center-container">
    <div class="form-card">
        <h2>Edit Intake</h2>
        <p class="subtitle">Update intake year and session information.</p>

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $message)
                    {{ $message }}<br>
                @endforeach
            </div>
        @endif

        <form method="post" action="{{ route('admin.intakes.update', $intake) }}" class="loading-form">
            @csrf
            @method('PUT')

            <label>Year</label>
            <input
                type="number"
                name="year"
                value="{{ old('year', $intake->year) }}"
                placeholder="Example: 2026"
                required
            >

            <label>Sesi</label>
            <select name="sesi" required>
                <option value="">-- Select Sesi --</option>
                <option value="1" {{ old('sesi', $intake->sesi) == '1' ? 'selected' : '' }}>Sesi 1</option>
                <option value="2" {{ old('sesi', $intake->sesi) == '2' ? 'selected' : '' }}>Sesi 2</option>
            </select>

            <div class="btn-group">
                <button type="submit" name="submit" class="btn-primary">Update Intake</button>
                <a href="{{ route('admin.intakes.index') }}" class="btn-dark">Back</a>
            </div>
        </form>

        <div class="note">
            Note: Only Sesi 1 and Sesi 2 are available for selection.
        </div>
    </div>
</div>
@endsection
