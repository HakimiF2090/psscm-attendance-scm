# Software Design Document (SDD)

## PSSCM UPSI Attendance System

| Document control | Details |
| --- | --- |
| Project | PSSCM UPSI Attendance System |
| Course | DEQ3093 — Software Configuration Management |
| Group | 8 |
| Prepared by | Muhammad Fareed bin Ezani — System / Security Architect |
| Document version | v1.0.0 (proposed) |
| Configuration item ID | To be confirmed against the CI Register |
| Status | Draft — pending design review and approval |
| Requirements reference | SRS, CI-REQ-001, v1.0.0 / v1.0.0-req |
| Source reference | main commit `d78c6df`; initial code `67de2bc` |
| Design working branch | `feature/system-design`, created from `origin/develop` at `3d169be` |

### Revision history

| Version | Description | Author |
| --- | --- | --- |
| v1.0.0 (draft) | Initial design documentation based on the SRS and existing implementation | System / Security Architect |

## 1. Introduction

### 1.1 Purpose

This document describes the system architecture, functional components, database design, interfaces and security design of the PSSCM UPSI Attendance System. It supports configuration identification, design baseline approval, technical impact analysis and traceability between requirements and implementation.

### 1.2 Scope

The system supports attendance administration for PSSCM UPSI silat training classes. Administrators manage intakes, batches, students, classes, attendance, absence submissions and attendance reporting. Students access class records requiring attention, submit absence reasons and supporting documents, and maintain contact details. Visitors access public information. Account authentication and recovery are provided for administrators and students.

### 1.3 Design basis and limitations

This SDD describes the implementation present in the reviewed source snapshot, rather than an unimplemented proposed architecture. The analysis is based on routes, controllers, middleware, models, migrations, views and configuration files. It is not a record of executed tests, deployed configuration or formal approval. Where implementation and requirements differ, the differences are recorded for review; they are not assumed to be approved changes.

## 2. System overview

| Actor | Responsibilities |
| --- | --- |
| Administrator | Manage intake, batch, student and class records; mark attendance; view attendance reports; review absence reasons; maintain homepage images. |
| Student | Access own relevant attendance records, submit absence reasons and optional documents, update phone number and manage account profile. |
| Visitor | Access the public Home, About and Credit pages. |

Administrator and student accounts support login, password recovery, profile changes and logout. The current implementation also provides homepage image management, which is not explicitly listed as a functional requirement in the SRS.

## 3. System architecture

### 3.1 Architectural pattern

The system is a monolithic web application using the Model-View-Controller (MVC) architectural pattern in Laravel 12. The browser communicates with the application through HTTP requests and responses. Laravel routes direct requests to controllers, which coordinate validation, business rules, Eloquent models, query builder operations, and Blade views.

- **Presentation layer:** Browser and Blade templates render public pages, forms, dashboards and reports.
- **Routing and security layer:** Routes dispatch public, guest and authenticated requests. Administrator and student route groups use role-specific middleware and forced password change checks.
- **Controller layer:** Controllers implement application operations, validate requests and coordinate database, file and email operations.
- **Data access layer:** Eloquent models and the Laravel Query Builder access relational tables.
- **Persistence and supporting services:** A relational database stores records and sessions; public filesystem directories store uploaded documents and homepage images; Laravel Mail handles password recovery and absence notifications.

### 3.2 System architecture diagram

![Figure 1. PSSCM UPSI Attendance System architecture](System-Architecture.png)

**Figure 1. System Architecture Diagram.** Editable source: [System-Architecture.drawio](System-Architecture.drawio).

The diagram is a high-level component view. The role and forced password checks apply to administrator and student feature routes; authenticated account/profile routes have their own authentication requirements. It does not imply that every request passes through all middleware.

### 3.3 Technology stack

| Component | Technology / configuration |
| --- | --- |
| Application framework | Laravel 12 |
| Server-side language | PHP 8.2 or later, as declared in Composer |
| Presentation | Blade templates, HTML, CSS and JavaScript |
| Build dependencies | Vite 7 and Tailwind CSS 4, as declared in package.json |
| Persistence | Relational database; SQLite is the default in .env.example |
| Data access | Laravel Eloquent ORM and Query Builder |
| Session management | Laravel session; database driver and 120-minute lifetime by default |
| Email | Laravel Mail; the example configuration uses the log mailer, while actual delivery requires a configured mail transport |
| Version control | Git and GitHub |

The deployment database engine and live mail transport have not been verified. The use of SQL expressions such as CAST(... AS UNSIGNED) warrants database compatibility testing.

## 4. Component design

Controller filenames below are relative to app/Http/Controllers/. The routes are defined in routes/web.php and are representative rather than exhaustive.

| Design component | Controller / interface | Responsibility and data dependencies |
| --- | --- | --- |
| Authentication and profile | AuthController.php; /login, /logout, /change-profile | Validate credentials, create or invalidate sessions, enforce password changes, and update the users record. |
| Password recovery | ForgotPasswordController.php; /forgot-password | Generate a temporary password, store its hash and expiration, and invoke mail delivery. Uses users. |
| Administrator dashboard | AdminDashboardController.php; /admin/dashboard | Present summary counts and manage homepage images. Uses users, student, intake, batch, classes and homepage_images. |
| Intake management | IntakeController.php; /admin/intakes | Create, list, update and delete intakes; reject duplicate year/session combinations. Uses intake. |
| Batch management | BatchController.php; /admin/batches | Create/list/delete batches and maintain batch-to-intake associations. Uses batch and batch_intake. |
| Student management | StudentController.php; /admin/students | Create/list/update/delete student details, link a login account and validate intake/batch membership. Uses student, users, intake, batch and batch_intake. |
| Training class management | TrainingClassController.php; /admin/classes | List, create and delete training classes and associate eligible batches. Uses classes, class_batch, intake and batch. |
| Attendance marking | AttendanceController.php; /admin/attendance/{class}/mark | Display eligible students and save attendance statuses within a transaction; lock reasons accepted as Bersebab. Uses classes, class_batch, student, attendance and attendance_reason. |
| Attendance reporting | AttendanceReportController.php; /admin/attendance/report | Calculate per-student and overall percentages for the selected intake and batch. Uses intake, batch, batch_intake, student, classes, class_batch and attendance. |
| Student dashboard | StudentDashboardController.php; /student/dashboard, /student/phone | Load the signed-in student's relevant classes and allow phone number updates. Uses student, intake, classes, class_batch, attendance and attendance_reason. |
| Student absence submission | StudentReasonController.php; /student/reason/{class} | Validate student class eligibility and absence status; save a reason, optionally upload a document and notify an administrator by email. |
| Absence review | AdminReasonController.php; /admin/reasons | List submitted reasons, optionally filter by intake, and show student/class context. AttendanceController handles acceptance through the Bersebab status and locks the associated reason. |
| Public pages | HomeController.php; /, /about, /credit | Render public pages and homepage imagery without authentication. |

### 4.1 Key application workflows

**Authentication:** The user provides a username or email and password. AuthController looks up the account and verifies the primary password hash or a valid temporary password hash. A successful login regenerates the session identifier and redirects the user according to role or the required password change. Role-specific middleware protects administrator and student feature routes.

**Training class management:** The administrator selects an intake, class date/time and batches. The controller checks the date against both the current date and the intake year, restricts selected batches to those associated with the intake, and saves the class and associations in a database transaction. Existing routes expose listing, creation and deletion; they do not expose class editing.

**Attendance marking:** The administrator selects a class and submits attendance states (Hadir, Tidak Hadir, or Bersebab). The controller validates submitted IDs against eligible students in assigned batches, replaces existing attendance for the class within a transaction, and locks matching reasons when the submitted status is Bersebab. The current validation rejects unexpected student IDs but does not explicitly require the submitted set to contain every eligible student.

**Absence submission and review:** The student submits a reason and optional file for an assigned class where attendance is not marked Hadir. Locked reasons or reasons associated with Bersebab attendance cannot be edited. The submission is persisted and the administrator is notified using Laravel Mail. The administrator can view reasons and mark accepted absence as Bersebab through attendance marking.

**Attendance reporting:** The administrator selects an intake and batch. The report loads corresponding classes, batch students and attendance records. For each status, percentage = count of that status / total marked records × 100. Percentages are rounded to two decimal places; when no records are marked, the percentage is zero. Unmarked records are excluded from the denominator.

## 5. Database design

### 5.1 Entity Relationship Diagram (ERD)

![Figure 2. Application data model](ERD.png)

**Figure 2. Entity Relationship Diagram.** Editable source: [ERD.drawio](ERD.drawio).

The ERD focuses on ten application tables. Laravel framework infrastructure tables, such as sessions, password_reset_tokens, cache, jobs and related framework tables, are not shown in this application-level diagram.

### 5.2 Entity descriptions and keys

| Entity | Primary key | Main foreign keys / constraints | Purpose |
| --- | --- | --- | --- |
| users | id | Unique username and email | Login credentials, roles and temporary password state. |
| student | id | intake_id (nullable); batch_id (required) | Student name, phone, email and academic grouping. |
| intake | id | Unique pair (year, sesi) | Academic year and session. |
| batch | id | Unique batch_no | Batch number. |
| batch_intake | id | batch_id, intake_id; unique pair | Many-to-many relationship between batches and intakes. |
| classes | id | intake_id | Scheduled training classes, date and time. |
| class_batch | id | class_id, batch_id | Many-to-many relationship between classes and batches. |
| attendance | id | class_id, student_id | Attendance status for a student in a class. |
| attendance_reason | id | class_id, student_id; unique pair | Absence text, optional file path, Pending/Locked status and submission timestamp. |
| homepage_images | id | Unique image_key | Configurable public homepage image metadata. |

### 5.3 Relationships and integrity

- An intake can have many classes and students. The intake reference of a student is nullable.
- A batch can have many students. Every student has a required batch foreign key.
- Batches and intakes are related many-to-many through batch_intake.
- Classes and batches are related many-to-many through class_batch.
- Each attendance and absence reason belongs to a class and a student.
- A student profile and user account are matched by email in the Eloquent models. This is a logical association, not a database foreign key. The SRS expects unique student emails, but the student migration does not enforce uniqueness or require the email column.
- The current migrations enforce cascading deletion for relevant dependent records and set a student's intake reference to null when that intake is deleted.
- Attendance and class_batch do not have composite unique constraints in the reviewed migrations. The application uses replacement and synchronization logic, respectively, to manage records.

## 6. UML use case design

![Figure 3. UML Use Case Diagram](Use-Case-Diagram.png)

**Figure 3. UML Use Case Diagram.** Editable source: [Use-Case-Diagram.drawio](Use-Case-Diagram.drawio).

The use case diagram identifies the three actors and their main interactions. Upload Supporting Document extends Submit Absence Reason because the document is optional. Change Temporary Password represents a conditional mandatory action after successful temporary-password authentication before protected role functions can be accessed. Homepage image management is shown as an observed implementation feature beyond the explicit SRS requirements.

## 7. Security and non-functional design

| Security / quality control | Current implementation and limitation |
| --- | --- |
| Password storage | Laravel Hash and the hashed model cast protect primary passwords. The recovery controller hashes temporary passwords before saving them. |
| Password policy | AuthController checks minimum eight characters, uppercase, lowercase, numeric and symbol requirements for new passwords in the profile change flow. |
| Access control | The authenticated route group and AdminMiddleware/StudentMiddleware restrict role features; ForcePasswordChange restricts access when a password change is required. |
| Session management | Successful login regenerates the session. Logout invalidates the session and regenerates its token. The example session lifetime is 120 minutes. |
| Temporary password | ForgotPasswordController assigns a 30-minute expiration; authentication checks expiration and verification, and forces a password change after temporary-password login. |
| Request validation | Laravel validation checks field formats, dates, files and related identifiers; transactions protect selected multi-record write operations. |
| Student data access | Student features identify the student from the authenticated account email. Class membership and attendance status are checked for absence submission. |
| Document uploads | Absence files permit PDF, JPG/JPEG, PNG, DOC and DOCX, up to 5 MB. The reviewed implementation stores files under public/uploads/reasons. |
| Homepage uploads | Image validation and a 5 MB maximum apply; files are stored under the public homepage image directory. |
| Email | Password recovery and absence notification use Laravel Mail. Actual delivery and confidentiality depend on deployment mail configuration. |
| Usability | Blade templates provide the presentation layer; desktop and mobile usability remains subject to validation. |
| Performance | Batch-scoped queries and indexed foreign keys support attendance reporting; no measured report response time is asserted. |
| Maintainability | MVC separates routes, controllers, models and views. Git-based versioning and approved pull requests support controlled change. |

## 8. Requirements-to-design traceability

### 8.1 Functional requirements

Static design mapping identifies the implementation associated with a requirement; it does not establish that the requirement has passed a test.

| Requirement | Design element / implementation | Design coverage note |
| --- | --- | --- |
| FR-01 — Login using username/email | Login; AuthController::login | Username/email lookup and password verification. |
| FR-02 — Valid/invalid password handling | Login; AuthController::login | Hash verification and error handling; actual behavior must be tested. |
| FR-03 — Temporary password email and 30-minute expiry | Recover Password; ForgotPasswordController::sendTempPassword | Temporary hash, expiry and mail invocation; delivery requires configuration. |
| FR-04 — Mandatory temporary password change | Change Temporary Password; ForcePasswordChange; AuthController::changeProfile | Restricts protected role features until the password is changed. |
| FR-05 — Update username, email and password | Manage Account Profile; AuthController::changeProfile | Updates user account; student email linkage synchronization requires review. |
| FR-06 — Intake CRUD and duplicate rejection | Manage Intakes; IntakeController; intake migration | Year/session uniqueness. |
| FR-07 — Batch add/delete and link intake | Manage Batches; BatchController; batch_intake | Batch association management. |
| FR-08 — Student CRUD and account creation | Manage Students; StudentController; Student and User models | Student records and account linkage. |
| FR-09 — Training class management | Manage Training Classes; TrainingClassController | List/create/delete implemented; class editing not exposed by current routes. |
| FR-10 — Mark attendance | Mark Attendance; AttendanceController | Validates submitted attendance; full-set completeness requires review. |
| FR-11 — Batch attendance percentages | View Attendance Report; AttendanceReportController | Per-student and aggregate marked-status percentages. |
| FR-12 — View own attendance records | View Own Attendance; StudentDashboardController | Current dashboard focuses on unmarked, Tidak Hadir and Bersebab classes; complete attendance history is not evidenced. |
| FR-13 — Submit absence reasons | Submit Absence Reason; StudentReasonController | Class eligibility, status checks and persistent reason submission. |
| FR-14 — Supporting document upload | Upload Supporting Document; StudentReasonController | Optional file upload and metadata. |
| FR-15 — Review absence reasons | Review Absence Reasons; AdminReasonController and AttendanceController | List reasons and accept through Bersebab attendance marking. |
| FR-16 — Update phone number | Update Phone Number; StudentDashboardController::updatePhone | Updates the authenticated student's contact number. |
| FR-17 — Public pages | View Public Pages; HomeController | Home, About and Credit routes without authentication. |

### 8.2 Non-functional requirements

| Requirement | Design reference | Verification consideration |
| --- | --- | --- |
| NFR-01 — Hashed passwords | Section 7, User model and authentication/recovery controllers | Inspect stored values and verify password operations. |
| NFR-02 — New password complexity | Section 7, AuthController::changeProfile | Verify boundary conditions and all password rules. |
| NFR-03 — Role restrictions | Section 3 and 7, role middleware | Verify denied access between roles and unauthenticated access. |
| NFR-04 — 120-minute session expiry | Section 7, config/session.php and .env.example | Verify active runtime configuration and inactivity timeout. |
| NFR-05 — Attendance report performance | Section 4, AttendanceReportController | SRS wording does not define a measurable time threshold; clarify target and verify with timing evidence. |
| NFR-06 — Desktop/mobile usability | Sections 3 and 7, Blade views | Verify usable layout and interactions on both screen sizes. |
| NFR-07 — Git and pull request workflow | Section 9, GitHub process | Confirm review and change control evidence. |
| NFR-08 — PHP/Laravel compatibility | Section 3, composer.json | Confirm runtime version, dependencies and database compatibility. |

## 9. Design risks and configuration management

The following are preliminary static-analysis observations, not approved defect fixes or test outcomes.

| Risk / observation | Potential impact | Proposed consideration |
| --- | --- | --- |
| Email-based account/profile linkage; profile controller changes the user's email without an evident corresponding student email update | Student dashboard access may fail or profile mapping may become inconsistent | Review synchronized updates or a stable foreign key through an approved change. |
| Supporting documents are stored under a public directory | Personal information could be accessible outside intended role checks, depending on server configuration | Consider private storage and authorized download handlers. |
| Password recovery uses email and default log mailer | Actual email may not be delivered; recovery credentials could appear in logs under the example configuration | Confirm secure mail configuration and restrict sensitive log exposure. |
| Login and password recovery routes show no explicit route-level throttle in reviewed routes | Repeated attempts may increase abuse risk; deployment controls are unverified | Review application and deployment rate-limiting requirements. |
| Legacy GET logout route | A state-changing action can be triggered by a GET request | Consider removing legacy route through approved change control. |
| Student attendance dashboard filters out Hadir | Full attendance history may not meet the broad wording of FR-12 | Clarify intended scope and verify with stakeholders. |
| Attendance submission accepts a subset of eligible students and replaces class records | A partial submission may remove previously marked records | Consider complete-set validation and data integrity checks. |
| Missing composite uniqueness in attendance and class_batch | Duplicate records can be permitted at the database level | Assess database constraints and migration impact through change control. |

### 9.1 Controlled design artifacts

| Artifact | Editable source | Review/export format |
| --- | --- | --- |
| System Architecture Diagram | System-Architecture.drawio | System-Architecture.png |
| Entity Relationship Diagram | ERD.drawio | ERD.png |
| UML Use Case Diagram | Use-Case-Diagram.drawio | Use-Case-Diagram.png |
| Software Design Document | SDD.md | Rendered Markdown |

The design artifacts are intended to be reviewed via a pull request from feature/system-design to the team's designated integration branch. Once approved, the Configuration Manager may register the approved files and establish the design baseline according to the project's SCM process. The System Architect does not create or claim an approved baseline in this draft.

Subsequent design changes must be linked to the applicable approved Change Request and reviewed for affected requirements, components, database schema, security, and dependent tests. Updated design documents should be committed together with relevant change references and reviewed before merging.

## 10. References

1. PSSCM UPSI Attendance System, Software Requirements Specification, CI-REQ-001, v1.0.0.
2. PSSCM UPSI Attendance System source repository: https://github.com/HakimiF2090/psscm-attendance-scm — reviewed source snapshot d78c6df.
3. Repository paths: routes/web.php, app/Http/Controllers/, app/Http/Middleware/, app/Models/, database/migrations/, resources/views/, composer.json, package.json, config/ and .env.example.

**Approval status:** Pending review. The document and diagrams must be checked against the CI Register and approved through the agreed group process before being designated as the official Design Baseline.
