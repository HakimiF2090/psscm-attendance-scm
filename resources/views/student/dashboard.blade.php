@extends('layouts.app')

@section('title', 'Student Dashboard | PSSCM UPSI Attendance')

@section('content')
<div class="center-container">
    <div class="card">
        <div class="header-row">
            <div>
                <h2>Student Dashboard</h2>
                <p class="subtitle">
                    Welcome, <strong>{{ $student->nama }}</strong>.
                    This dashboard refreshes every 10 seconds.
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-delete">Logout</button>
            </form>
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

        <details class="student-collapse" id="myProfileDetails">
            <summary>
                <span>👤 My Profile</span>
                <small>Click to view or edit phone number</small>
            </summary>

            <div class="student-profile-content">
                <table class="student-profile-table">
                    <tr>
                        <td class="profile-label">Nama</td>
                        <td>{{ $student->nama }}</td>
                    </tr>
                    <tr>
                        <td class="profile-label">No Tel</td>
                        <td>
                            <div id="phoneDisplay" class="phone-display">
                                <span>{{ $student->no }}</span>
                                <button type="button" class="student-edit-btn" onclick="showPhoneEdit()" title="Edit phone number">
                                    ✏️ Edit
                                </button>
                            </div>

                            <form method="POST" action="{{ route('student.phone.update') }}" id="phoneForm" class="phone-form">
                                @csrf
                                <input
                                    type="text"
                                    name="no"
                                    id="phoneInput"
                                    value="{{ old('no', $student->no) }}"
                                    data-original="{{ $student->no }}"
                                    oninput="checkPhoneChange()"
                                    required
                                >

                                <button type="submit" id="savePhoneBtn" class="btn-primary" disabled>
                                    Save
                                </button>

                                <button type="button" class="btn-dark" onclick="hidePhoneEdit()">
                                    Cancel
                                </button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td class="profile-label">Email</td>
                        <td>{{ $student->email }}</td>
                    </tr>
                    <tr>
                        <td class="profile-label">Registered Intake</td>
                        <td>
                            @if ($student->intake)
                                {{ $student->intake->year }} - Sesi {{ $student->intake->sesi }}
                            @else
                                Not assigned
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="profile-label">Batch</td>
                        <td>
                            @if ($student->batch)
                                Batch {{ $student->batch->batch_no }}
                            @else
                                Not assigned
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </details>

        <div class="student-quick-actions">
            <a href="{{ route('profile.change') }}" class="student-action-card">
                <span class="student-action-icon">🔐</span>
                <div>
                    <strong>Change Profile / Password</strong>
                    <small>Update your profile and password here.</small>
                </div>
            </a>
        </div>

        <div id="classesSection">
            @include('student.partials.classes', [
                'availableSessions' => $availableSessions,
                'selectedIntakeId' => $selectedIntakeId,
                'classes' => $classes,
                'attendanceMap' => $attendanceMap,
                'reasonMap' => $reasonMap,
            ])
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
async function refreshClassesOnly() {
    var active = document.activeElement;
    var isEditing = active && (
        active.tagName === 'INPUT' ||
        active.tagName === 'TEXTAREA' ||
        active.tagName === 'SELECT'
    );

    var phoneForm = document.getElementById('phoneForm');
    var phoneFormOpen = phoneForm && phoneForm.style.display === 'flex';

    if (document.hidden || isEditing || phoneFormOpen) {
        return;
    }

    try {
        var url = new URL(window.location.href);
        url.searchParams.set('ajax', 'classes');

        var response = await fetch(url.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            return;
        }

        var html = await response.text();
        document.getElementById('classesSection').innerHTML = html;
    } catch (error) {
        // Keep quiet if auto refresh fails.
    }
}

setInterval(refreshClassesOnly, 10000);

var profileDetails = document.getElementById('myProfileDetails');
if (profileDetails) {
    profileDetails.addEventListener('toggle', function () {
        sessionStorage.setItem('myProfileOpen', this.open ? '1' : '0');
    });

    window.addEventListener('load', function () {
        var saved = sessionStorage.getItem('myProfileOpen');
        if (saved === '1') {
            profileDetails.open = true;
        }
    });
}

function showPhoneEdit() {
    document.getElementById('phoneDisplay').style.display = 'none';
    document.getElementById('phoneForm').style.display = 'flex';

    var phoneInput = document.getElementById('phoneInput');
    var saveBtn = document.getElementById('savePhoneBtn');

    phoneInput.value = phoneInput.getAttribute('data-original');
    saveBtn.disabled = true;
    phoneInput.focus();
}

function hidePhoneEdit() {
    var phoneInput = document.getElementById('phoneInput');
    var saveBtn = document.getElementById('savePhoneBtn');

    phoneInput.value = phoneInput.getAttribute('data-original');
    saveBtn.disabled = true;

    document.getElementById('phoneForm').style.display = 'none';
    document.getElementById('phoneDisplay').style.display = 'flex';
}

function checkPhoneChange() {
    var phoneInput = document.getElementById('phoneInput');
    var saveBtn = document.getElementById('savePhoneBtn');

    var originalPhone = phoneInput.getAttribute('data-original').trim();
    var currentPhone = phoneInput.value.trim();

    saveBtn.disabled = !(currentPhone !== '' && currentPhone !== originalPhone);
}
</script>
@endsection
