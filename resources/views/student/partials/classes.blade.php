<div class="dashboard-section-title">
    <h2>My Classes</h2>
    <p class="subtitle">
        Classes below only show records that are not marked as Hadir.
    </p>
</div>

@if ($availableSessions->isNotEmpty())
    <form method="GET" action="{{ route('student.dashboard') }}" class="student-filter-box" id="intakeFilterForm">
        <label for="intake_id">Select Sesi</label>

        <select name="intake_id" id="intake_id" onchange="this.form.submit()">
            @foreach ($availableSessions as $session)
                <option value="{{ $session->id }}" {{ (string) $selectedIntakeId === (string) $session->id ? 'selected' : '' }}>
                    {{ $session->year }} - Sesi {{ $session->sesi }}
                </option>
            @endforeach
        </select>
    </form>

    @if ($classes->isNotEmpty())
        <div class="table-wrapper">
            <table class="responsive-table">
                <tr>
                    <th>No</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Intake</th>
                    <th>Status</th>
                    <th>Reason</th>
                </tr>

                @foreach ($classes as $index => $class)
                    @php
                        $status = $attendanceMap[$class->id] ?? 'Belum Ditanda';
                        $statusClass = [
                            'Belum Ditanda' => 'status-belum',
                            'Tidak Hadir' => 'status-tidak',
                            'Bersebab' => 'status-bersebab',
                        ][$status] ?? '';
                        $reason = $reasonMap[$class->id] ?? null;
                    @endphp

                    <tr>
                        <td data-label="No">{{ $index + 1 }}</td>
                        <td data-label="Date">{{ \Carbon\Carbon::parse($class->date)->format('Y-m-d') }}</td>
                        <td data-label="Time">{{ \Carbon\Carbon::parse($class->time)->format('H:i') }}</td>
                        <td data-label="Intake">
                            {{ optional($class->intake)->year }} - Sesi {{ optional($class->intake)->sesi }}
                        </td>
                        <td data-label="Status">
                            <span class="status-pill {{ $statusClass }}">
                                {{ $status }}
                            </span>
                        </td>
                        <td data-label="Reason">
                            <div class="student-reason-box">
                                <a class="btn-dark student-reason-btn" href="{{ route('student.reason.create', $class->id) }}">
                                    💬 Reason
                                </a>

                                @if ($reason && $reason->status === 'Pending')
                                    <small class="status-pill status-pending">Submitted</small>
                                @endif

                                @if ($reason && $reason->status === 'Locked')
                                    <small class="status-pill status-locked">Locked</small>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    @else
        <div class="empty">
            No class to display for this sesi, or all classes have been marked as Hadir.
        </div>
    @endif
@else
    <div class="empty">
        No session/class available yet.
    </div>
@endif
