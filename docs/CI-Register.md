# Configuration Item (CI) Register

**Project:** PSSCM UPSI Attendance System (Laravel 12)  
**Course:** DEQ3093 — Software Configuration Management (Group 8)  
**Prepared by:** Muhammad Hakimi bin Abdul Malek (Lead Developer, initial draft); reviewed, completed, and maintained by Nur Farrah Najwa binti Ahmad Fadilah (Configuration Manager)  
**Last Updated:** 18 December 2026  

---

## Naming and Versioning Convention

- **CI ID Format:** `CI-<TYPE>-<NNN>`
  - `REQ`: Requirement document
  - `DES`: Design document / diagram
  - `SRC`: Application source code
  - `CFG`: Configuration & CI/CD automation file (YAML, JSON, XML, PHP)
  - `DB`: Database migration & seeder script
  - `TST`: Test specification & automated test suite
  - `SCM`: Software Configuration Management control artifact
- **Versioning (`vMAJOR.MINOR.PATCH`):**
  - `MAJOR`: Incompatible architectural or breaking change
  - `MINOR`: New approved functionality or baseline release (e.g., `v1.0.0` → `v1.1.0`)
  - `PATCH`: Defect fix or minor maintenance update
- **Status Definitions:**
  - `Planned`: Identified but not yet committed to the repository
  - `In develop`: Committed and integrated into the Controlled Library (`develop`)
  - `Baselined (<tag>)`: Formally frozen and tagged in an official baseline release
  - `Changed (<CR-ID>)`: Modified through an approved Change Request after baseline freeze

---

## Configuration Item (CI) Register

| CI ID | Name | Type | Location | Version | Owner | Baseline | Status |
|---|---|---|---|---|---|---|---|
| CI-REQ-001 | Software Requirements Specification (SRS) | Requirement | `docs/SRS PSSCM.docx` | v1.0.0 | Project Manager | `v1.0.0-req` | Baselined (`v1.0.0-req`) |
| CI-DES-001 | System Architecture Diagram | Design | `docs/design/Diagrams/System-Architecture.png` (source: `System-Architecture.drawio`) | v1.0.0 | System / Security Architect | `v1.0.0-des` | Baselined (`v1.0.0-des`) |
| CI-DES-002 | Entity Relationship Diagram (ERD) | Design | `docs/design/Diagrams/ERD.png` (source: `ERD.drawio`) | v1.0.0 | System / Security Architect | `v1.0.0-des` | Baselined (`v1.0.0-des`) |
| CI-DES-003 | UML Use Case Diagram | Design | `docs/design/Diagrams/Use-Case-Diagram.png` (source: `Use-Case-Diagram.drawio`) | v1.0.0 | System / Security Architect | `v1.0.0-des` | Baselined (`v1.0.0-des`) |
| CI-DES-004 | Software Design Document (SDD) | Design | `docs/design/Software Design Document (SDD) - PSSCM.md` (PDF: `docs/design/(PDF) Software Design Document (SDD) - PSSCM.pdf`) | v1.0.0 | System / Security Architect | `v1.0.0-des` | Baselined (`v1.0.0-des`) |
| CI-SRC-001 | Authentication Controller | Source code | `app/Http/Controllers/AuthController.php` | v1.0.0 | Lead Developer | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-SRC-002 | Attendance Report Controller | Source code | `app/Http/Controllers/AttendanceReportController.php` | v1.0.0 | Lead Developer | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-SRC-003 | Attendance Report View | Source code | `resources/views/admin/attendance/report.blade.php` | v1.0.0 | Lead Developer | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-SRC-004 | Web Routes | Source code | `routes/web.php` | v1.0.0 | Lead Developer | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-CFG-001 | PHP Dependencies | Configuration (JSON) | `composer.json` | v1.0.0 | Lead Developer | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-CFG-002 | PHPUnit Test Configuration | Configuration (XML) | `phpunit.xml` | v1.0.0 | QA Lead | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-CFG-003 | Application Bootstrap and Middleware | Configuration (PHP) | `bootstrap/app.php` | v1.0.0 | Lead Developer | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-CFG-004 | GitHub Actions QA CI Pipeline | Configuration (YAML) | `.github/workflows/qa-ci.yml` | v1.0.0 | QA Lead | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-DB-001 | Database Migrations | Database script | `database/migrations/` | v1.0.0 | Lead Developer | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-DB-002 | Database Seeders | Database script | `database/seeders/` | v1.0.0 | Lead Developer | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-TST-001 | QA Test Case Document & Run Record | Test | `docs/test-cases.md` | v1.0.0 | QA Lead | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-TST-002 | Automated QA Feature Tests | Test | `tests/Feature/QaBaselineTest.php` (`tests/Feature/`) | v1.0.0 | QA Lead | `v1.0.0-prod` | Baselined (`v1.0.0-prod`) |
| CI-SCM-001 | Configuration Item (CI) Register | SCM | `docs/CI-Register.md` | v1.0.0 | Configuration Manager | `v1.0.0-prod` | In develop |

---

## Official Baseline Reference Summary

| Baseline Tag | Baseline Name | Commit SHA | Included CIs | Status |
|---|---|---|---|---|
| `v1.0.0-req` | Requirement Baseline v1.0.0 | `1d5dc76` | `CI-REQ-001` | Frozen / Tagged |
| `v1.0.0-des` | Design Baseline v1.0.0 | `d14d4f1` | `CI-DES-001` to `CI-DES-004` | Frozen / Tagged |
| `v1.0.0-prod` | Product Baseline v1.0.0 | `22c7b5a` | `CI-REQ-001`, `CI-DES-001`–`004`, `CI-SRC-001`–`004`, `CI-CFG-001`–`004`, `CI-DB-001`–`002`, `CI-TST-001`–`002` | Frozen / Tagged (Latest) |

---

## Change Log

| Date | Version | Change Description | Updated By |
|---|---|---|---|
| 18 December 2026 | v1.0.0 | Register content restored (the first commit was empty) and updated after baselines `v1.0.0-req`, `v1.0.0-des`, and `v1.0.0-prod`. | Nur Farrah Najwa binti Ahmad Fadilah (CM) |
| 18 December 2026 | v1.0.0 | Replaced design file path placeholders with verified repository paths, added `CI-CFG-004` (YAML CI workflow), `CI-DB-002` (seeders), `CI-SCM-001` (CI Register), and Official Baseline Reference Summary table. | Nur Farrah Najwa binti Ahmad Fadilah (CM) |
