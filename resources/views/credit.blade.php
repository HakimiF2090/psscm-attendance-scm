@extends('layouts.public')

@section('title', 'Credit | PSSCM UPSI Attendance System')

@section('content')
<div class="topbar">
    <div class="topbar-logo-section">
        <img src="{{ asset('Image/Logo.png') }}" alt="Logo PSSCM UPSI">
        <span>PSSCM UPSI Attendance System</span>
    </div>
</div>

<div class="center-container">
    <div class="card">

        <div class="header-row">
            <div>
                <h2>Credit</h2>
                <p class="subtitle">
                    Project introduction, team details, lecturer details, and development summary.
                </p>
            </div>

            <a href="{{ url('/') }}" class="btn-dark">Back to Home</a>
        </div>

        <div class="report-chart-card">
            <h3 class="report-chart-title">Who We Are</h3>
            <p class="report-chart-subtitle">
                A short introduction to the team and the project background.
            </p>

            <div class="credit-text">
                <p>
                    This project was developed by a team of five students from
                    <strong>Faculty of Computing & Meta-Technology</strong> under <strong>Bachelor of Software Engineering (Educational Software) with Honours</strong>.
                    The system was built for the subject <strong>DES3073 & Software Engineering Project</strong>.
                </p>

                <p>
                    Our lecturer for this project is <strong>Dr. Salem Abdullah Salem Garfan</strong>.
                    The project was created to help manage attendance, class records, and student data in a more organized way.
                </p>
            </div>
        </div>

        <div class="report-chart-card">
            <h3 class="report-chart-title">Academic Details</h3>
            <table>
                <tr>
                    <th>Item</th>
                    <th>Details</th>
                </tr>
                <tr>
                    <td>Lecturer</td>
                    <td>Dr. Salem Abdullah Salem Garfan</td>
                </tr>
                <tr>
                    <td>Faculty</td>
                    <td>Faculty of Computing & Meta-Technology</td>
                </tr>
                <tr>
                    <td>Course</td>
                    <td>Bachelor of Software Engineering (Educational Software) with Honours</td>
                </tr>
                <tr>
                    <td>Subject</td>
                    <td>DES3073 & Software Engineering Project</td>
                </tr>
                <tr>
                    <td>Project Title</td>
                    <td>PSSCM UPSI Attendance System</td>
                </tr>
            </table>
        </div>

        <div class="report-chart-card">
            <h3 class="report-chart-title">Team Members & Roles</h3>
            <p class="report-chart-subtitle">
                Five members with five different responsibilities.
            </p>

            <table>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Role</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Muhammad Hakimi Bin Abdul Malek</td>
                    <td>Project Manager / Developer</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Muhammad Haikal Daniel Bin Azhar</td>
                    <td>Frontend Development</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Nur Farrah Najwa Binti Ahmad Fadilah</td>
                    <td>Backend Development</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Jimbaran Jedol Dayou</td>
                    <td>Designer / Documentation</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Nur Syahida Binti Gapor @ Kassim</td>
                    <td>Testing / Documentation</td>
                </tr>
            </table>
        </div>

        <div class="report-chart-card">
            <h3 class="report-chart-title">How the Project Was Built</h3>
            <p class="report-chart-subtitle">
                Development process and tools used.
            </p>

            <div class="credit-text">
                <p>
                    The project was developed step by step, starting with requirement analysis and system planning.
                    After that, the database structure was designed using MySQL to store student, class, batch, and attendance information.
                </p>

                <p>
                    The interface was developed using HTML and CSS, while PHP was used for the backend logic.
                    JavaScript was added for interactive features such as live refresh, form handling, and dynamic user actions.
                </p>

                <p>
                    The system was then tested and improved to make sure it works smoothly for both admin and student users.
                </p>
            </div>
        </div>

        <div class="note">
            Developed by AC10 Students
        </div>

    </div>
</div>
@endsection
