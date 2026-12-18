# Software Requirements Specification (SRS)

**Project:** PSSCM UPSI Attendance System
**CI ID:** CI-REQ-001
**Version:** v1.0.0
**Prepared by:** _[full name and matric number]_
**Reviewed and approved by:** _[Project Manager: full name and matric number]_
**Date:** _[date]_

## 1. Purpose

This document defines the requirements for version 1.0.0 of the PSSCM UPSI Attendance System. Once approved, it becomes the Requirement Baseline (`v1.0.0-req`). Any later change to these requirements must go through a Change Request.

## 2. Scope

The system records attendance for PSSCM UPSI silat training classes. An administrator manages intakes, batches, students and classes, marks attendance, and views attendance percentages. A student views classes that need attention and submits a reason for an absence.

## 3. Users

| User | Description |
|---|---|
| Administrator | Manages all records, marks attendance and views reports |
| Student | Views own class records, submits absence reasons and updates own phone number |
| Visitor | Views the public Home, About and Credit pages without logging in |

## 4. Definitions

| Term | Meaning |
|---|---|
| Intake | An academic year and session (Sesi 1 or Sesi 2) |
| Batch | A numbered group of students, linked to one or more intakes |
| Hadir | Present |
| Tidak Hadir | Absent |
| Bersebab | Absent with an accepted reason |

## 5. User requirements

| ID | Requirement |
|---|---|
| UR-01 | The administrator needs to keep student, batch, intake and class records in one place. |
| UR-02 | The administrator needs to mark attendance for every student in a class. |
| UR-03 | The administrator needs to see attendance percentages for a batch. |
| UR-04 | The student needs to explain an absence and attach a supporting document. |
| UR-05 | Every user needs to log in securely and recover access after forgetting a password. |

## 6. Functional requirements

| ID | Requirement | User | Source |
|---|---|---|---|
| FR-01 | The system shall let a user log in with a username or email and a password. | Administrator, Student | UR-05 |
| FR-02 | The system shall accept any valid password that the user has set, and reject an incorrect one with an error message. | Administrator, Student | UR-05 |
| FR-03 | The system shall email a temporary password that expires after 30 minutes when a user requests a reset. | Administrator, Student | UR-05 |
| FR-04 | The system shall require a user to change a temporary password before using other functions. | Administrator, Student | UR-05 |
| FR-05 | The system shall let a user change their username, email and password. | Administrator, Student | UR-05 |
| FR-06 | The system shall let the administrator add, edit and delete intakes, and shall reject a duplicate year and session. | Administrator | UR-01 |
| FR-07 | The system shall let the administrator add and delete batches, and link a batch to an intake. | Administrator | UR-01 |
| FR-08 | The system shall let the administrator add, edit and delete students, and shall create a login account for each new student. | Administrator | UR-01 |
| FR-09 | The system shall let the administrator create a class with a date, time, intake and at least one batch, and delete a class. | Administrator | UR-01 |
| FR-10 | The system shall let the administrator mark each student in a class as Hadir, Tidak Hadir or Bersebab. | Administrator | UR-02 |
| FR-11 | The system shall show attendance percentages for each student and for the whole batch, based on the selected intake and batch. | Administrator | UR-03 |
| FR-12 | The system shall show a student the classes with no attendance record, or marked Tidak Hadir or Bersebab. | Student | UR-04 |
| FR-13 | The system shall let a student submit an absence reason with an optional file (PDF, JPG, PNG, DOC or DOCX, up to 5 MB). | Student | UR-04 |
| FR-14 | The system shall prevent a student from editing a reason after the administrator marks the absence as Bersebab. | Student | UR-04 |
| FR-15 | The system shall let the administrator view submitted reasons and filter them by intake. | Administrator | UR-04 |
| FR-16 | The system shall let a student update their own phone number. | Student | UR-01 |
| FR-17 | The system shall let the administrator replace or clear the images on the Home page. | Administrator | UR-01 |

## 7. Non-functional requirements

| ID | Category | Requirement |
|---|---|---|
| NFR-01 | Security | Passwords shall be stored as hashes, never as plain text. |
| NFR-02 | Security | A new password shall have at least 8 characters, with an uppercase letter, a lowercase letter, a number and a symbol. |
| NFR-03 | Security | Administrator pages shall be available only to administrators, and student pages only to students. |
| NFR-04 | Security | A session shall expire after 120 minutes without activity. |
| NFR-05 | Performance | The attendance report shall load within _[2 seconds: Project Manager to confirm]_ for one batch. |
| NFR-06 | Usability | Pages shall be usable on desktop and mobile screen sizes. |
| NFR-07 | Maintainability | Source code shall be kept in Git, and every change shall go through a Pull Request. |
| NFR-08 | Compatibility | The system shall run on PHP 8.2 or later with Laravel 12. |

## 8. Constraints and assumptions

- Each student has a unique email address, which links the student record to the login account.
- Email functions need a working mail server configuration.
- A class date cannot be earlier than the day on which the class is created.

## 9. Approval

| Role | Name | Decision | Date |
|---|---|---|---|
| Project Manager | _[name]_ | _[Approved / Changes needed]_ | _[date]_ |
