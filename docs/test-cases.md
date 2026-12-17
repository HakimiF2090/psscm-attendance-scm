# PSSCM UPSI Attendance System — QA Test Cases

| Document control               | Value                                                                    |
| ------------------------------ | ------------------------------------------------------------------------ |
| Course                         | DEQ3093 Software Configuration Management                                |
| Group                          | 8                                                                        |
| Owner                          | QA Lead — Nurain Batrissya binti Yahya                                   |
| Configuration item ID          | To be assigned/confirmed in the CI Register by the Configuration Manager |
| Draft version                  | v1.0.0                                                                   |
| Requirement reference          | CI-REQ-001, SRS v1.0.0                                                   |
| Application snapshot inspected | d78c6df354df0ee644d7565e8a8395cfe2e7d04c (main ZIP)                      |
| Execution/review status        | Planned; not yet executed or approved                                    |

## Scope and execution rules

- Validate the approved requirement and design baselines on the Controlled Library (`develop`), not on production.
- Automated feature tests use Laravel PHPUnit with an isolated SQLite in-memory database and synthetic fixtures. The workflow runs the existing repository tests as well as the new QA feature tests.
- Manual tests cover browser usability, email transport, database compatibility and additional functional cases. Use a dedicated test database, demo accounts and non-sensitive sample documents.
- Record each run against its branch, commit SHA, environment and date. Never record a pass before observing the actual outcome. A failed mandatory test requires an issue and corrective action before release approval.
- The CI register ID, design references and expected performance threshold must be confirmed by the Configuration Manager, Architect and Project Manager respectively.

## Test case catalogue

All cases initially have status **Not Run**. A = implemented automated check (may cover only the listed portion); M = manual execution required. The automated functions are in `tests/Feature/QaBaselineTest.php`.

| ID     | SRS                   | Scenario / preconditions and steps                                                                                                     | Expected outcome                                                                                                                                                                                      | Method |
| ------ | --------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------ |
| TC-001 | FR-01, FR-02          | Create active admin and student; sign in using valid username and email respectively.                                                  | Admin and student authenticate and are redirected to their correct dashboards.                                                                                                                        | A      |
| TC-002 | FR-02                 | Submit correct email with incorrect password.                                                                                          | Error displayed; account remains unauthenticated.                                                                                                                                                     | A      |
| TC-003 | FR-03, FR-04          | Create temporary-password fixtures valid for 30 minutes and already expired. Try both.                                                 | Valid temporary password redirects to change-profile and blocks protected student pages until changed; expired password is rejected.                                                                  | A      |
| TC-004 | FR-06                 | Create intake 2027/session 1; attempt same pair again.                                                                                 | Duplicate rejected; one record remains.                                                                                                                                                               | A      |
| TC-005 | FR-07                 | As admin, create batch 40 and select a valid intake.                                                                                   | Batch created and linked in batch_intake.                                                                                                                                                             | A      |
| TC-006 | FR-08                 | As admin, add a student with unique email, valid intake and linked batch.                                                              | Student record and matching login account created; password is hashed.                                                                                                                                | A      |
| TC-007 | FR-09                 | Create class with valid future date/time; select batch linked to intake.                                                               | Class and class_batch association exist.                                                                                                                                                              | A      |
| TC-008 | FR-10                 | Mark two eligible students Hadir and Tidak Hadir; save.                                                                                | Both status records persist with correct class/student IDs.                                                                                                                                           | A      |
| TC-009 | FR-11                 | One of two students present; other absent; load report for their intake/batch.                                                         | 50% Hadir, 50% Tidak Hadir, 0% Bersebab; total marked = 2.                                                                                                                                            | A      |
| TC-010 | FR-12                 | Sign in as student with assigned class and personal absence history.                                                                   | Own relevant class and attendance records are shown; other student's records are inaccessible. Confirm whether all statuses or only classes needing attention must be displayed (SRS scope vs FR-12). | M      |
| TC-011 | FR-13, FR-14          | Student submits valid reason for assigned absent class with a safe PDF under 5 MB; retry with disallowed extension and oversized file. | Valid reason/document saves Pending; disallowed and oversized files are rejected; only authorized class is selectable.                                                                                | M      |
| TC-012 | FR-15                 | Admin opens reasons list, reviews intended student submission and updates attendance to Bersebab through marking page.                 | Correct reason visible; accepted reason locks and cannot be edited by student.                                                                                                                        | M      |
| TC-013 | NFR-03                | Guest opens admin page; student opens admin dashboard; admin opens student dashboard.                                                  | Unauthorized access redirects to permitted destination or login; no restricted data exposed.                                                                                                          | A      |
| TC-014 | FR-17                 | As guest, open Home, About and Credit.                                                                                                 | All return HTTP 200 without authentication.                                                                                                                                                           | A      |
| TC-015 | NFR-02                | Authenticated user tries setting a weak password.                                                                                      | Validation rejects it and existing password remains valid.                                                                                                                                            | A      |
| TC-016 | FR-05, NFR-01, NFR-02 | Change to a compliant password; inspect storage through test database.                                                                 | New password verifies against a hash; database does not contain plaintext.                                                                                                                            | A      |
| TC-017 | FR-16                 | Student with matching email updates valid telephone number; compare another student's data.                                            | Only own phone number changes.                                                                                                                                                                        | A      |
| TC-018 | FR-03                 | Request reset for test email through forgot-password form using controlled compatible mail transport.                                  | Temporary password is received, stored hashed and expires after 30 minutes.                                                                                                                           | M      |
| TC-019 | FR-05                 | Change username and email to valid unused values, then attempt duplicates; test linked student account/profile.                        | Valid updates persist and duplicate values are rejected; linked student can still access own records.                                                                                                 | M      |
| TC-020 | FR-06                 | Edit an existing intake, attempt collision, delete a disposable intake.                                                                | Valid edit succeeds; collision rejected; correct disposable intake removed.                                                                                                                           | M      |
| TC-021 | FR-07                 | Delete an empty disposable batch; inspect associated links.                                                                            | Intended batch and its links are removed without affecting unrelated records.                                                                                                                         | M      |
| TC-022 | FR-08                 | Edit a student and email, verify linked login; delete a disposable student.                                                            | Correct record is updated/deleted and account behavior matches approved policy.                                                                                                                       | M      |
| TC-023 | FR-09, SRS §8         | Attempt yesterday's class date; then delete disposable future class.                                                                   | Past date rejected; intended class removed.                                                                                                                                                           | M      |
| TC-024 | FR-10                 | Submit unsupported attendance status and student ID outside class batch.                                                               | Input rejected; existing attendance remains intact. Test partial submission policy with PM.                                                                                                           | M      |
| TC-025 | NFR-04                | Authenticate in isolated browser with production-like session config; exceed 120 minutes inactivity and access protected page.         | Session expires; reauthentication required.                                                                                                                                                           | M      |
| TC-026 | NFR-05                | Load selected batch report on agreed realistic data volume; capture elapsed time and repeat under comparable conditions.               | Correct report and measured latency; pass threshold pending PM clarification because SRS provides no numerical target.                                                                                | M      |
| TC-027 | NFR-06                | Inspect login, admin dashboard and student dashboard at desktop and mobile viewport; perform common tasks.                             | Content legible, no unusable overflow, navigation and forms operable.                                                                                                                                 | M      |
| TC-028 | NFR-07                | Review commit history, feature branch, PR and required review/check status.                                                            | All new controlled changes use version control and approved PR workflow.                                                                                                                              | M      |
| TC-029 | NFR-08                | Run CI on PHP 8.2, Laravel 12; test on target database and browser configuration.                                                      | Dependencies install and tests complete on supported environment.                                                                                                                                     | M / CI |
| TC-030 | FR-14, NFR-03         | With test attachment, attempt unauthorized access to the file using another account or guest.                                          | Supporting documentation is accessible only to authorized users; report any unauthorized exposure.                                                                                                    | M      |

## Change request regression plan

Update the scope once CR issues are formally approved. These are planned checks, not claims about implementation.

| CR     | Scenario                                              | Required verification                                                                                                                                           |
| ------ | ----------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| CR-001 | Login authentication defect                           | Reproduce logged defect; verify valid username/email login, invalid password rejection, temporary password handling and role restrictions (TC-001–003, TC-013). |
| CR-002 | New feature (PDF export or QR generation as approved) | Add feature-specific new test cases after the approved acceptance criteria are available; rerun attendance/report/role checks where relevant.                   |
| CR-003 | Performance issue or environment upgrade              | Record baseline and post-change comparable measurements or dependency compatibility checks; rerun affected regression tests and full CI.                        |
| CR-004 | Rejected/deferred                                     | Check no unapproved implementation entered controlled branch; retain decision in the change log. Do not mark as implemented or feature-tested.                  |

## Run record (complete after each execution)

| Field                                                | Actual value |
| ---------------------------------------------------- | ------------ |
| Run ID / date                                        |              |
| Branch / commit SHA                                  |              |
| PHP / Laravel / database / browser                   |              |
| GitHub Actions run URL                               |              |
| Test scope                                           |              |
| Automated results (passed / failed / skipped)        |              |
| Manual results (passed / failed / blocked / not run) |              |
| Defect/CR references                                 |              |
| QA reviewer and decision                             | Pending      |

For each test record the test ID, actual outcome, status, evidence link and issue/CR reference if applicable. Attach actual workflow logs and screenshots to the group report and link the final evidence in the CSA report. Do not mark the release verified while mandatory tests or requirement ambiguities remain unresolved.

## Static review observations (verify before reporting as defects)

- The submitted SRS says NFR-05: “The attendance report shall load within one batch.” It identifies no measurable latency threshold, workload, or measurement environment. Ask PM to clarify before approving a performance result.
- The SRS approval date is 10/12/2027, while the assignment document states submission date 11/12/2026. Ask the PM to verify the intended date.
- Student profile records are linked to login accounts by email; AuthController changes only the User email. Verify TC-019 with a real linked student.
- StudentReasonController moves uploaded files into a public path. Verify authorization and access in TC-030 using dummy files only.
