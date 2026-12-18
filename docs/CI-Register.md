Configuration Item (CI) Register

Project: PSSCM UPSI Attendance System (Laravel)  
Prepared by: Muhammad Hakimi bin Abdul Malek (Lead Developer, draft); reviewed and maintained by Nur Farrah Najwa binti Ahmad Fadilah (Configuration Manager)  
Date: 18 December 2026  

Naming and versioning convention

- CI ID: CI-<TYPE>-<NNN>. Types: REQ requirement, DES design, SRC source code, CFG configuration, DB database script, TST test.
- Version: vMAJOR.MINOR.PATCH. MAJOR for an incompatible change, MINOR for a new feature, PATCH for a fix.
- Status: Planned (not in the repository yet), In develop, Baselined (included in a tagged baseline), Changed (modified by an approved Change Request).

Register

| CI ID | Name | Type | Location | Version | Owner | Baseline | Status |
|---|---|---|---|---|---|---|---|
| CI-REQ-001 | Software Requirements Specification | Requirement | docs/SRS PSSCM.docx | v1.0.0 | Project Manager | v1.0.0-req | Baselined (v1.0.0-req) |
| CI-DES-001 | System Architecture Diagram | Design | [architecture diagram file path] | v1.0.0 | System / Security Architect | v1.0.0-des | Baselined (v1.0.0-des) |
| CI-DES-002 | Entity Relationship Diagram | Design | [ERD file path] | v1.0.0 | System / Security Architect | v1.0.0-des | Baselined (v1.0.0-des) |
| CI-DES-003 | UML Use Case Diagram | Design | [use case diagram file path] | v1.0.0 | System / Security Architect | v1.0.0-des | Baselined (v1.0.0-des) |
| CI-DES-004 | Software Design Document | Design | [SDD file path] | v1.0.0 | System / Security Architect | v1.0.0-des | Baselined (v1.0.0-des) |
| CI-SRC-001 | Authentication Controller | Source code | app/Http/Controllers/AuthController.php | v1.0.0 | Lead Developer | v1.0.0-prod | Baselined (v1.0.0-prod) |
| CI-SRC-002 | Attendance Report Controller | Source code | app/Http/Controllers/AttendanceReportController.php | v1.0.0 | Lead Developer | v1.0.0-prod | Baselined (v1.0.0-prod) |
| CI-SRC-003 | Attendance Report View | Source code | resources/views/admin/attendance/report.blade.php | v1.0.0 | Lead Developer | v1.0.0-prod | Baselined (v1.0.0-prod) |
| CI-SRC-004 | Web Routes | Source code | routes/web.php | v1.0.0 | Lead Developer | v1.0.0-prod | Baselined (v1.0.0-prod) |
| CI-CFG-001 | PHP Dependencies | Configuration (JSON) | composer.json | v1.0.0 | Lead Developer | v1.0.0-prod | Baselined (v1.0.0-prod) |
| CI-CFG-002 | Test Configuration | Configuration (XML) | phpunit.xml | v1.0.0 | QA Lead | v1.0.0-prod | Baselined (v1.0.0-prod) |
| CI-CFG-003 | Application Bootstrap and Middleware | Configuration (PHP) | bootstrap/app.php | v1.0.0 | Lead Developer | v1.0.0-prod | Baselined (v1.0.0-prod) |
| CI-DB-001 | Database Migrations | Database script | database/migrations/ | v1.0.0 | Lead Developer | v1.0.0-prod | Baselined (v1.0.0-prod) |
| CI-TST-001 | Test Case Document | Test | docs/test-cases.md | v1.0.0 | QA Lead | v1.0.0-prod | Baselined (v1.0.0-prod) |
| CI-TST-002 | Automated Feature Tests | Test | tests/Feature/ | v1.0.0 | QA Lead | v1.0.0-prod | Baselined (v1.0.0-prod) |

Change log

| Date | Change | By |
|---|---|---|
| 18 December 2026 | Register content restored (the first commit was empty) and updated after baselines v1.0.0-req, v1.0.0-des and v1.0.0-prod | Nur Farrah Najwa binti Ahmad Fadilah |
