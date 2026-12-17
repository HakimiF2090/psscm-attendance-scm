@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
<div class="center-container">
    <div class="form-card">
        <h2>Add Student</h2>
        <p class="subtitle">Register new student and create student login account.</p>

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <form method="post" action="{{ route('admin.students.store') }}">
            @csrf

            <label>Student Name</label>
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Example: Muhammad Hakimi" required>

            <label>Phone Number</label>
            <input type="text" name="no" value="{{ old('no') }}" placeholder="Example: 0123456789" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Example: student@gmail.com" required>

            <label>Intake Year & Sesi</label>
            <select name="intake_id" id="intakeSelect" required>
                <option value="">-- Select Intake --</option>
                @foreach ($intakes as $intake)
                    <option value="{{ $intake->id }}" {{ old('intake_id') == $intake->id ? 'selected' : '' }}>
                        {{ $intake->year }} - Sesi {{ $intake->sesi }}
                    </option>
                @endforeach
            </select>

            <label>Batch</label>
            <select name="batch_id" id="batchSelect" data-selected-batch="{{ old('batch_id') }}" required>
                <option value="">-- Select Intake First --</option>
            </select>

            <div class="btn-group">
                <button type="submit" class="btn-primary">Add Student</button>
                <a href="{{ route('admin.students.index') }}" class="btn-dark">View List</a>
            </div>
        </form>

        <div class="note">
            Note: Student account will be created automatically. Student can use Forgot Password to get temporary password.
        </div>
    </div>
</div>

@include('admin.students.partials.batch-loader')
@endsection
