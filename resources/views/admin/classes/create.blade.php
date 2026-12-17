@extends('layouts.app')

@section('title', 'Add Class | PSSCM UPSI Attendance')

@section('content')
<div class="center-container">
    <div class="form-card">
        <h2>Add Class</h2>
        <p class="subtitle">Create new class schedule and assign batches for attendance.</p>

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

        <form method="POST" action="{{ route('admin.classes.store') }}" class="loading-form">
            @csrf

            <label>Intake Year & Sesi</label>
            <select name="intake_id" id="intakeSelect" required>
                <option value="">-- Select Intake --</option>

                @foreach ($intakes as $intake)
                    <option
                        value="{{ $intake->id }}"
                        data-year="{{ $intake->year }}"
                        {{ old('intake_id') == $intake->id ? 'selected' : '' }}
                    >
                        {{ $intake->year }} - Sesi {{ $intake->sesi }}
                    </option>
                @endforeach
            </select>

            <label>Date</label>
            <input
                type="date"
                id="classDate"
                name="date"
                value="{{ old('date') }}"
                required
            >

            <label>Time</label>
            <input
                type="time"
                name="time"
                value="{{ old('time') }}"
                required
            >

            <label>Assign Batches</label>
            <div id="batchContainer" class="checkbox-box">
                <div class="empty-small">Please select intake first.</div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-primary">
                    Add Class
                </button>

                <a href="{{ route('admin.classes.index') }}" class="btn-dark">
                    View Classes
                </a>
            </div>
        </form>

        <div class="note">
            Tip: You can assign one class to more than one batch.
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const intakeSelect = document.getElementById('intakeSelect');
    const batchContainer = document.getElementById('batchContainer');
    const dateInput = document.getElementById('classDate');

    let selectedBatches = @json(array_values((array) old('batches', [])));
    const todayDate = @json(now()->toDateString());
    const batchUrl = @json(route('admin.classes.batches'));

    const intakeYears = {};
    document.querySelectorAll('#intakeSelect option[data-year]').forEach(function(option) {
        intakeYears[option.value] = option.getAttribute('data-year');
    });

    function getMinDateByIntake() {
        const intakeId = intakeSelect.value;

        if (intakeId === '') {
            return '';
        }

        const intakeYear = intakeYears[intakeId];

        if (!intakeYear) {
            return todayDate;
        }

        const intakeStartDate = intakeYear + '-01-01';
        return intakeStartDate > todayDate ? intakeStartDate : todayDate;
    }

    function updateDateByIntake(forceChangeDate) {
        const minDate = getMinDateByIntake();

        if (minDate === '') {
            dateInput.value = '';
            dateInput.removeAttribute('min');
            return;
        }

        dateInput.setAttribute('min', minDate);

        if (forceChangeDate) {
            dateInput.value = minDate;
            return;
        }

        if (dateInput.value === '' || dateInput.value < minDate) {
            dateInput.value = minDate;
        }
    }

    function loadBatches(intakeId) {
        if (intakeId === '') {
            batchContainer.innerHTML = '<div class="empty-small">Please select intake first.</div>';
            return;
        }

        batchContainer.innerHTML = '<div class="empty-small">Loading batches...</div>';

        const params = new URLSearchParams();
        params.append('intake_id', intakeId);
        selectedBatches.forEach(function(batchId) {
            params.append('selected[]', batchId);
        });

        fetch(batchUrl + '?' + params.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function(response) {
            if (!response.ok) {
                throw new Error('Failed to load batches.');
            }
            return response.text();
        })
        .then(function(html) {
            batchContainer.innerHTML = html;
        })
        .catch(function() {
            batchContainer.innerHTML = '<div class="empty-small">Failed to load batches.</div>';
        });
    }

    intakeSelect.addEventListener('change', function () {
        selectedBatches = [];
        updateDateByIntake(true);
        loadBatches(this.value);
    });

    dateInput.addEventListener('change', function () {
        updateDateByIntake(false);
    });

    updateDateByIntake(false);

    if (intakeSelect.value !== '') {
        loadBatches(intakeSelect.value);
    }
});
</script>
@endsection
