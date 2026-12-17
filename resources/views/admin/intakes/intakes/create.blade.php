@extends('layouts.app')

@section('title', 'Add Intake')

@section('content')
<div class="center-container">
    <div class="form-card">
        <h2>Add Intake</h2>
        <p class="subtitle">Create new intake year and session for student registration.</p>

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

        <form method="post" action="{{ route('admin.intakes.store') }}" class="loading-form">
            @csrf

            <label>Year</label>
            <input
                type="number"
                name="year"
                value="{{ old('year') }}"
                placeholder="Example: 2026"
                required
            >

            <label>Sesi</label>
            <select name="sesi" required>
                <option value="">-- Select Sesi --</option>
                <option value="1" {{ old('sesi') == '1' ? 'selected' : '' }}>Sesi 1</option>
                <option value="2" {{ old('sesi') == '2' ? 'selected' : '' }}>Sesi 2</option>
            </select>

            <div class="btn-group">
                <button type="submit" name="submit" class="btn-primary">Add Intake</button>
                <a href="{{ route('admin.intakes.index') }}" class="btn-dark">Back</a>
            </div>
        </form>

        <div class="note">
            Tip: The same year and sesi cannot be added twice.
        </div>
    </div>
</div>
@endsection
