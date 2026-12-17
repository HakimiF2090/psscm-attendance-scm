@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="center-container">
    <div class="form-card">
        <h2>Edit Student</h2>
        <p class="subtitle">Update student information, intake and batch details.</p>

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="post" action="{{ route('admin.students.update', $student) }}">
            @csrf
            @method('PUT')

            <label>Student Name</label>
            <input type="text" name="nama" value="{{ old('nama', $student->nama) }}" placeholder="Example: Muhammad Hakimi" required>

            <label>Phone Number</label>
            <input type="text" name="no" value="{{ old('no', $student->no) }}" placeholder="Example: 0123456789" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $student->email) }}" placeholder="Example: student@gmail.com" required>

            <label>Intake Year & Sesi</label>
            <select name="intake_id" id="intakeSelect" required>
                <option value="">-- Select Intake --</option>
                @foreach ($intakes as $intake)
                    <option value="{{ $intake->id }}" {{ old('intake_id', $student->intake_id) == $intake->id ? 'selected' : '' }}>
                        {{ $intake->year }} - Sesi {{ $intake->sesi }}
                    </option>
                @endforeach
            </select>

            <label>Batch</label>
            <select name="batch_id" id="batchSelect" data-selected-batch="{{ old('batch_id', $student->batch_id) }}" required>
                <option value="">-- Select Intake First --</option>
            </select>

            <div class="btn-group">
                <button type="submit" class="btn-primary">Update Student</button>
                <a href="{{ route('admin.students.index', ['batch_id' => $student->batch_id]) }}" class="btn-dark">Back</a>
            </div>
        </form>

        <div class="note">
            Note: If email is changed, the student login email will also be updated.
        </div>
    </div>
</div>

@include('admin.students.partials.batch-loader')
@endsection
