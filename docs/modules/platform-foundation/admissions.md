# Admissions Application Foundation

**Status:** implemented backend slice on `feat/p1-admissions-foundation`; PR pending review.
**Evidence classification:** enabling mechanisms are existing implementation; admissions fields, workflow and reference format are **PROPOSED engineering defaults**. No verified Zimbabwean admissions process is claimed.

## Authority and evidence boundary

This slice was implemented under a direct backend implementation instruction. It is a deliberate exception to the D-01 exclusion of admissions and learner management for this slice only; D-01 remains in force for all other work.

Discovery evidence is explicit about the gap:

- At implementation time there was no admissions issue, learner-administration issue, approved requirement or interview evidence in the repository or GitHub project. `P1-R20` (#53) now records the admissions evidence and decision gate; no approved requirement or interview evidence exists.
- No source reviewed at implementation time defined an application reference, intake window, application status lifecycle, offer/acceptance rule, previous-school field or guardian-contact schema. Targeted review under #53 found one official Form 1 boarding portal (ADM-01) and five single-school examples (ADM-02–ADM-06), but no national application schema or verified workflow.
- Legally relevant evidence concerns child data and school registration, not learner admissions. CDPA (LAW-02) treats a child as a person under 18 and educational history as personal information; Constitution s57 (LAW-01) protects privacy; the POTRAZ guideline (REG-02) addresses guardian representation and is a guideline, not law.
- Official/referential evidence exists for Grade/Form nomenclature (OFF-05/OFF-06/STR-05/STR-07), but the Grade ↔ Form crosswalk is unresolved (U-09/C-04) and the stage model is not an admission rule.
- ED 46 is an annual **school** census instrument (OPS-06/OPS-07); it is not an applicant intake format, and exact extracts remain unverified (U-16).

Nothing in this slice promotes a PROPOSED requirement candidate into a verified requirement. See [admissions-workflow.md](admissions-workflow.md) for the provisional status design, [API reference](../../api/admissions.md) for the HTTP contract, and [06-admissions.md](../../research/findings/06-admissions.md) for the evidence and pending Product Owner decision.

## Scope

Included:

- A structured, school-scoped `admission_applications` entity for application intake only.
- Server-generated application reference, application date, optional school-scoped academic year, optional non-canonical intake/level/grade labels, applicant and guardian contact fields, previous-school name, source, provenance and submission/decision metadata.
- A configurable status workflow with validated transitions.
- Create, list, retrieve, update and status-transition APIs under the existing `auth` + `school.context` middleware.
- Internal-only administrative notes through a domain action, with no HTTP exposure.
- Factories, migrations and Pest coverage for validation, workflow, references, isolation and integrity.

Explicitly out of scope:

- Learner records, enrolment, placement, class/stream allocation, promotion and capacity.
- Documents/uploads, medical or disability fields, fee/payment data, timetables, attendance and assessment.
- Castle/byte-identical national forms, application reference syntax, intake calendar or eligibility rules.
- A `GradeLevel` foreign key: the committed base does not contain Academic Structure, and parallel structure work is unmerged.
- Roles/permissions (#37), audit events (#40), tenancy topology changes, new packages, microservices and UI.

## Data model

### `admission_applications`

One row per application, owned by the server-resolved school. `school_id`, application reference, status, timestamps and provenance are assigned in domain actions and are not mass-assignable.

| Column | Purpose |
| --- | --- |
| `school_id` | owning school; never client-supplied |
| `application_number` | server-generated, unique per school; not a claimed national format |
| `application_date` | date the application is recorded |
| `academic_year_id` | optional nullable FK to the existing `academic_years` table, scoped to the same school |
| `intake_label`, `intended_educational_level`, `intended_grade_label` | optional free text; non-canonical labels pending Academic Structure and U-09 |
| `status` | configured workflow state |
| `applicant_first_name`, `applicant_last_name`, `date_of_birth` | minimal applicant identity required to identify an application; DOB is optional |
| `contact_email`, `contact_phone` | optional contact information |
| `guardian_name`, `guardian_relationship`, `guardian_contact` | optional guardian/contact information; access must not be widened without #37 |
| `previous_school_name` | optional free text; not a verified learner-history model |
| `source`, `source_reference` | provenance for the application record |
| `submitted_at`, `decided_at` | workflow timestamps |
| `created_by_user_id`, `updated_by_user_id` | server-resolved creation/update metadata |
| `created_at`, `updated_at` | Eloquent timestamps |

Indexes support school + status, school + year, school + date, and school-scoped application reference uniqueness. No learner identifier is created (U-07 remains unresolved).

### `admission_application_notes`

Internal administrative notes hold `school_id`, `admission_application_id`, a server-resolved `author_user_id` and a body. They are never included in application payloads and have no endpoint until permission enforcement exists. The notes table is not an audit log and is not a place to store applicant data that belongs on the application.

## Behaviour

- All HTTP routes require `auth` + `school.context`. `X-School-Id` can only select among the authenticated user's memberships; a client `school_id` is rejected with `422` on reads and writes.
- FormRequests validate HTTP input; actions revalidate through `ValidateAdmissionApplication` for trusted internal callers.
- Domain actions assign ownership from a resolved `School`. `#[Fillable]` excludes `school_id`, application number, status, workflow timestamps, user metadata and notes.
- The academic year is validated with `Rule::exists(...)->where('school_id', ...)`, then resolved under lock inside the action. Missing, foreign and malformed years produce the same generic message so another school's data cannot be probed.
- Application retrieval, update and transition resolve the row with `forSchool($school)`; a foreign application returns `404` without revealing that it exists.
- Writes run in a transaction. The school row is locked first, then the application or academic year. Database unique constraints are the final guard. SQLite serialises writers at the engine level, making `lockForUpdate()` a no-op there.
- Reference generation is school- and year-scoped (`ADM-<year>-<sequence>`), generated under the lock, and configurable only by prefix. The prefix is not a Zimbabwean national format.
- Since no permission model exists, any authenticated user with school membership can call these endpoints. Status names are workflow configuration, not authorisation.
- Tenant-varying JSON responses send `Cache-Control: no-store` and `Vary: X-School-Id, school_id`.
- Reads use explicit school scopes. There is no global tenant scope; unscoped queries must not be introduced.

## Assumptions and unresolved decisions

- **A-01:** a narrow application intake entity is useful before a learner record exists. This is an engineering assumption from the direct instruction, not a validated admissions requirement.
- **A-02:** draft → submitted → under review → accepted/rejected/withdrawn is a conservative configurable default. It is not a claimed Zimbabwean admissions workflow.
- **A-03:** free-text level/grade/intake labels avoid hard-coding grade names or importing unresolved academic structure. They are not canonical values (U-08/U-09).
- **A-04:** `ADM-<year>-<sequence>` is an internal reference, not a national application identifier (U-07).
- **A-05:** guardian contact fields are optional and minimal; no guardian account, consent workflow or external access is created (PF-020/PF-032 remain PROPOSED and U-11 is unresolved).
- **`P1-R20` (#53):** an admissions evidence/decision issue now governs the next step. It requests a retain/amend/retire decision and does not approve this implementation or authorise widening the catalogue. Decision log entry D-11 is open.
- **U-20–U-24:** application reference syntax, stage model, intake calendar, applicant/guardian data and the role of EMAP remain unresolved; documented practice from single schools is not a national rule.
- **U-13:** school-level configuration remains unresolved; this slice must not become a back door for adding calendar, structure, fee or module settings.
- **U-15/U-17:** retention and final tenancy topology remain unresolved; no retention policy is asserted and D-04 remains provisional.
- **#37:** roles/permissions are absent. Notes have no HTTP endpoint and workflow actions do not enforce role-based authority.
- **#40:** audit events are not implemented here. Application provenance and workflow timestamps are not an audit trail.
- **D-01:** admissions/learner management remain excluded outside this explicitly authorised slice.

## Verification intent

Tests cover creation, validation, listing/filtering, retrieval, updates, workflow transitions, invalid transitions, current-school academic years, cross-school references, school isolation, client `school_id` rejection, malformed input, sequential reference generation, internal-note protection, database constraints, cascades and tenant response headers. Run the standard Pint, PHPStan/Larastan, Pest, Composer audit and Docker checks before review.
