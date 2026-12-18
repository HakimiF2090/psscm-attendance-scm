@extends('layouts.app')

@section('title', 'Attendance Report')

@section('styles')
<style>
    .report-old-card .header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .report-old-card .subtitle {
        margin-top: 6px;
        color: #555;
        font-size: 15px;
        line-height: 1.4;
    }

    .report-old-card .btn-group {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .attendance-legend {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin: 18px 0;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #00164d;
    }

    .legend-color,
    .pie-dot {
        display: inline-block;
        width: 14px;
        height: 14px;
        border-radius: 50%;
    }

    .legend-hadir,
    .pie-dot-hadir,
    .attendance-hadir {
        background: #22c55e;
    }

    .legend-bersebab,
    .pie-dot-bersebab,
    .attendance-bersebab {
        background: #3b82f6;
    }

    .legend-tidak,
    .pie-dot-tidak,
    .attendance-tidak {
        background: #ef4444;
    }

    .report-chart-card {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 22px;
        margin: 20px 0 8px;
    }

    .report-chart-title {
        margin: 0 0 6px;
        color: #00164d;
    }

    .report-chart-subtitle {
        margin: 0 0 18px;
        color: #555;
        font-size: 15px;
    }

    .pie-chart-wrap {
        display: flex;
        align-items: center;
        gap: 28px;
        flex-wrap: wrap;
    }

    .pie-donut {
        position: relative;
        width: 230px;
        height: 230px;
        flex: 0 0 230px;
    }

    .pie-chart-svg {
        width: 230px;
        height: 230px;
        transform: rotate(-90deg);
    }

    .pie-bg {
        fill: none;
        stroke: #e5e7eb;
        stroke-width: 8;
    }

    .pie-ring {
        fill: none;
        stroke-width: 8;
        stroke-linecap: butt;
    }

    .pie-slice-hadir {
        stroke: #22c55e;
    }

    .pie-slice-bersebab {
        stroke: #3b82f6;
    }

    .pie-slice-tidak {
        stroke: #ef4444;
    }

    .pie-center-text {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #00164d;
    }

    .pie-center-text strong {
        font-size: 34px;
        line-height: 1;
    }

    .pie-center-text span {
        margin-top: 6px;
        font-size: 13px;
        color: #555;
    }

    .pie-details {
        flex: 1;
        min-width: 230px;
    }

    .pie-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        padding: 13px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .pie-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        color: #00164d;
    }

    .pie-value {
        text-align: right;
        font-weight: 800;
        color: #00164d;
    }

    .pie-value small {
        display: block;
        font-weight: 500;
        color: #555;
        margin-top: 3px;
    }

    .attendance-bar {
        display: flex;
        overflow: hidden;
        border-radius: 999px;
        min-height: 28px;
        background: #e5e7eb;
    }

    .attendance-segment {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
        padding: 0 8px;
    }

    .empty-small {
        color: #6b7280;
        font-size: 13px;
    }

    @media (max-width: 640px) {
        .pie-donut,
        .pie-chart-svg {
            width: 190px;
            height: 190px;
            flex-basis: 190px;
        }

        .pie-chart-wrap {
            justify-content: center;
        }

        .pie-details {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="center-container">
    <div class="card report-old-card">

        <div class="header-row">
            <div>
                <h2>Attendance Report</h2>
                <div class="subtitle">
                    Generate student attendance percentage based on intake and batch.
                </div>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn-dark">
                Back to Dashboard
            </a>
        </div>

        <form method="GET" action="{{ route('admin.attendance.report') }}" id="reportForm" class="loading-form">
            <label>Intake Year &amp; Sesi</label>
            <select name="intake_id" id="intakeSelect" required>
                <option value="">-- Select Intake --</option>

                @foreach ($intakes as $intake)
                    <option
                        value="{{ $intake->id }}"
                        {{ (string) $selected_intake_id === (string) $intake->id ? 'selected' : '' }}
                    >
                        {{ $intake->year }} - Sesi {{ $intake->sesi }}
                    </option>
                @endforeach
            </select>

            <label>Batch</label>
            <select
                name="batch_id"
                id="batchSelect"
                data-selected-batch="{{ $selected_batch_id }}"
                required
            >
                <option value="">-- Select Batch --</option>
            </select>

            <div class="btn-group">
                <button type="submit" name="submit" value="1" class="btn-primary">
                    Generate Report
                </button>

                <a href="{{ route('admin.attendance.report') }}" class="btn-dark">
                    Reset
                </a>
            </div>
        </form>

        @if ($hasSubmitted && $selected_intake_id !== '' && $selected_batch_id !== '')
            <div class="note">
                <strong>Report Summary</strong><br>
                Batch: <strong>{{ $batch_name !== '' ? 'Batch ' . $batch_name : '-' }}</strong><br>
                Total Classes Created: <strong>{{ $total_classes }}</strong><br>
                Total Students: <strong>{{ $students->count() }}</strong><br>
                <small>Note: Percentage is calculated only from classes that already have attendance records.</small>
            </div>

            <div class="attendance-legend">
                <div class="legend-item">
                    <span class="legend-color legend-hadir"></span>
                    Hadir
                </div>

                <div class="legend-item">
                    <span class="legend-color legend-bersebab"></span>
                    Bersebab
                </div>

                <div class="legend-item">
                    <span class="legend-color legend-tidak"></span>
                    Tidak Hadir
                </div>
            </div>

            <div class="report-chart-card">
                <h3 class="report-chart-title">
                    Overall Attendance Pie Chart
                </h3>

                <p class="report-chart-subtitle">
                    Summary for all involved students in {{ $batch_name !== '' ? 'Batch ' . $batch_name : 'selected batch' }}.
                </p>

                @if ($overall_total_marked == 0)
                    <div class="empty">
                        No attendance record found for pie chart.
                    </div>
                @else
                    <div class="pie-chart-wrap">
                        <div class="pie-donut">
                            <svg class="pie-chart-svg" viewBox="0 0 42 42" aria-label="Overall attendance pie chart">
                                <circle
                                    class="pie-bg"
                                    cx="21"
                                    cy="21"
                                    r="15.9155"
                                ></circle>

                                @if ($overall_hadir_percent > 0)
                                    <circle
                                        class="pie-ring pie-slice-hadir"
                                        cx="21"
                                        cy="21"
                                        r="15.9155"
                                        pathLength="100"
                                        stroke-dasharray="{{ $overall_hadir_percent }} 100"
                                        stroke-dashoffset="{{ $hadir_offset }}"
                                    ></circle>
                                @endif

                                @if ($overall_bersebab_percent > 0)
                                    <circle
                                        class="pie-ring pie-slice-bersebab"
                                        cx="21"
                                        cy="21"
                                        r="15.9155"
                                        pathLength="100"
                                        stroke-dasharray="{{ $overall_bersebab_percent }} 100"
                                        stroke-dashoffset="{{ $bersebab_offset }}"
                                    ></circle>
                                @endif

                                @if ($overall_tidak_hadir_percent > 0)
                                    <circle
                                        class="pie-ring pie-slice-tidak"
                                        cx="21"
                                        cy="21"
                                        r="15.9155"
                                        pathLength="100"
                                        stroke-dasharray="{{ $overall_tidak_hadir_percent }} 100"
                                        stroke-dashoffset="{{ $tidak_offset }}"
                                    ></circle>
                                @endif
                            </svg>

                            <div class="pie-center-text">
                                <strong>{{ $total_classes }}</strong>
                                <span>Total Classes</span>
                            </div>
                        </div>

                        <div class="pie-details">
                            <div class="pie-row">
                                <div class="pie-label">
                                    <span class="pie-dot pie-dot-hadir"></span>
                                    Hadir
                                </div>

                                <div class="pie-value">
                                    {{ $overall_hadir_percent }}%
                                    <small>{{ $overall_hadir }} records</small>
                                </div>
                            </div>

                            <div class="pie-row">
                                <div class="pie-label">
                                    <span class="pie-dot pie-dot-bersebab"></span>
                                    Bersebab
                                </div>

                                <div class="pie-value">
                                    {{ $overall_bersebab_percent }}%
                                    <small>{{ $overall_bersebab }} records</small>
                                </div>
                            </div>

                            <div class="pie-row">
                                <div class="pie-label">
                                    <span class="pie-dot pie-dot-tidak"></span>
                                    Tidak Hadir
                                </div>

                                <div class="pie-value">
                                    {{ $overall_tidak_hadir_percent }}%
                                    <small>{{ $overall_tidak_hadir }} records</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        @if ($students->isNotEmpty())
            <br>

            <a href="{{ route('admin.attendance.report', ['intake_id' => $selected_intake_id, 'batch_id' => $selected_batch_id, 'submit' => 1, 'export' => 'pdf']) }}" class="btn-primary">
                Export PDF
            </a>
            <br><br>

            <div class="table-wrapper">
                <table class="responsive-table">
                    <tr>
                        <th>Nama</th>
                        <th>No</th>
                        <th>Email</th>
                        <th>Attendance Percentage</th>
                    </tr>

                    @foreach ($students as $student)
                        @php
                            $hadirPercent = $attendance_map[$student->id]['hadir'] ?? 0;
                            $bersebabPercent = $attendance_map[$student->id]['bersebab'] ?? 0;
                            $tidakHadirPercent = $attendance_map[$student->id]['tidak_hadir'] ?? 0;

                            $hadirCount = $attendance_map[$student->id]['total_hadir'] ?? 0;
                            $bersebabCount = $attendance_map[$student->id]['total_bersebab'] ?? 0;
                            $tidakHadirCount = $attendance_map[$student->id]['total_tidak_hadir'] ?? 0;
                            $totalMarked = $attendance_map[$student->id]['total_marked'] ?? 0;
                        @endphp

                        <tr>
                            <td data-label="Nama">
                                <strong>{{ $student->nama }}</strong>
                            </td>

                            <td data-label="No">
                                {{ $student->no }}
                            </td>

                            <td data-label="Email">
                                {{ $student->email }}
                            </td>

                            <td data-label="Attendance Percentage">
                                @if ($totalMarked == 0)
                                    <span class="empty-small">
                                        No attendance record
                                    </span>
                                @else
                                    <div class="attendance-bar">
                                        @if ($hadirCount > 0)
                                            <div
                                                class="attendance-segment attendance-hadir"
                                                style="flex: {{ $hadirCount }};"
                                                title="Hadir {{ $hadirPercent }}%"
                                            >
                                                {{ $hadirPercent }}%
                                            </div>
                                        @endif

                                        @if ($bersebabCount > 0)
                                            <div
                                                class="attendance-segment attendance-bersebab"
                                                style="flex: {{ $bersebabCount }};"
                                                title="Bersebab {{ $bersebabPercent }}%"
                                            >
                                                {{ $bersebabPercent }}%
                                            </div>
                                        @endif

                                        @if ($tidakHadirCount > 0)
                                            <div
                                                class="attendance-segment attendance-tidak"
                                                style="flex: {{ $tidakHadirCount }};"
                                                title="Tidak Hadir {{ $tidakHadirPercent }}%"
                                            >
                                                {{ $tidakHadirPercent }}%
                                            </div>
                                        @endif
                                    </div>

                                    <div class="empty-small" style="margin-top: 6px;">
                                        Marked Classes: {{ $totalMarked }} / {{ $total_classes }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @elseif ($hasSubmitted)
            <br>
            <div class="empty">
                No students found for this batch.
            </div>
        @endif

    </div>
</div>

<script>
var intakeSelect = document.getElementById('intakeSelect');
var batchSelect = document.getElementById('batchSelect');
var reportUrl = @json(route('admin.attendance.report'));

function loadBatches(intakeId, selectedBatchId = '') {
    if (!batchSelect) return;

    if (intakeId === '') {
        batchSelect.innerHTML = '<option value="">-- Select Batch --</option>';
        return;
    }

    batchSelect.innerHTML = '<option value="">Loading batch...</option>';

    var xhr = new XMLHttpRequest();
    xhr.open('GET', reportUrl + '?ajax=batches&intake_id=' + encodeURIComponent(intakeId), true);

    xhr.onload = function() {
        if (xhr.status === 200) {
            batchSelect.innerHTML = '<option value="">-- Select Batch --</option>' + xhr.responseText;

            if (selectedBatchId !== '') {
                batchSelect.value = selectedBatchId;
            }
        } else {
            batchSelect.innerHTML = '<option value="">Failed to load batch</option>';
        }
    };

    xhr.send();
}

if (intakeSelect && batchSelect) {
    intakeSelect.addEventListener('change', function() {
        loadBatches(this.value);
    });

    window.addEventListener('load', function() {
        var selectedIntakeId = intakeSelect.value;
        var selectedBatchId = batchSelect.getAttribute('data-selected-batch');

        if (selectedIntakeId !== '') {
            loadBatches(selectedIntakeId, selectedBatchId);
        }
    });
}
</script>
@endsection
