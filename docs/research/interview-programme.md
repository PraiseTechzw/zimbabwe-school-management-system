# Stakeholder interview programme — Phase 1

**Status:** PLAN ONLY. No interviews have been conducted. Tracking issue `P1-R19` (#24). Access date for this plan: 2026-11-30.

This document records the interview plan required to move any topic from DOCUMENTED PRACTICE / ASSUMPTION to **INTERVIEW VALIDATED**. It authorises no implementation, no data collection from minors without consent, and no promotion of documented practice to a national rule.

## 1. Objectives

- Validate or refute gaps in the 18 research topics (see `research-coverage-matrix.md`), especially topics currently covered only by single-school documented practice or assumptions: classes/streams semantics (U-10/U-12), academic calendar day counts (C-07), identifier syntax (U-06/U-07), tenancy topology (U-17), and admissions lifecycle (U-20–U-24).
- Test the PROPOSED requirement candidates in `requirement-candidates.md` against lived school practice.
- Record conflicting evidence per `conflicting-evidence.md` rather than resolving it by assertion.

## 2. Stakeholder cohorts (priority order)

1. **Ministry / regulator / district officers** — MoPSE district and provincial officers; POTRAZ (privacy); ZIMSEC (candidate/exam identifiers). Validates official rules, identifier definitions, licensing.
2. **School leadership** — heads, deputy heads, bursars, examinations officers across government, council, mission and private schools; day and boarding; ECD, primary, secondary and A-Level.
3. **Administrative staff** — admissions clerks, registrars, records officers, ICT coordinators. Validates intake workflows, forms, registers and document checklists.
4. **Teachers and department heads** — validates academic structure, class/stream semantics, calendar, assessment and reporting.
5. **Parents/guardians and learners** — only with consent and where age-appropriate; validates applicant/guardian data, portals and privacy expectations.

## 3. Sampling

- Minimum 6 schools: at least one per ownership type (government, council, mission, private) and at least one boarding and one day school; at least one primary and one secondary/A-Level.
- Geographic spread across at least two provinces; rural and urban.
- No single school is treated as representative of national practice.

## 4. Consent, privacy and safeguards

- Written informed consent from adults; parental/guardian consent plus assent for minors; voluntary participation; right to withdraw.
- No recording of learner personal data beyond what is necessary; pseudonymise school and participant identifiers in published findings.
- Privacy basis: LAW-02 (CDPA), REG-02 (POTRAZ children's-data guideline, guidance not law), LAW-03. Retention period remains unresolved (U-15) and must not be asserted.
- Interviews are not a substitute for legislation; documented-practice findings remain DOCUMENTED PRACTICE even after interview validation.

## 5. Interview guide outline

- School identity and configuration (fields, identifiers, naming).
- School types and structures (ownership, phases, departments, campuses).
- Multi-school and tenancy (how schools are grouped/managed).
- Organisational structures and roles (who does what; delegation).
- Academic structures (levels, grades, classes, streams, offerings).
- Academic calendars (terms, periods, day counts, holidays).
- Admissions lifecycle (application fields, stages, deadlines, documents, references, offers, waiting lists, EMAP usage).
- User types, authentication and RBAC (who accesses what; MFA expectations).
- School-level permissions and delegation.
- Audit trails (what must be recorded; retention).
- Configuration requirements (codes, formats, reference data).
- Tenant/data isolation expectations.
- Privacy and applicable legislation (awareness, consent, breach handling).
- Low bandwidth and infrastructure (connectivity, devices, offline needs).
- Backup, recovery and resilience (current practice, RPO/RTO expectations).
- School onboarding and initial configuration.
- Learner records (fields, references, retention, portability) — without creating a learner record in the platform.

## 6. Evidence handling

- Each interview produces a source-register entry (class: INTERVIEW VALIDATED) with participant cohort, date, consent record reference and anonymised transcript/notes location.
- Findings are recorded in the relevant `docs/research/findings/*.md` with source IDs; conflicting evidence is recorded in `conflicting-evidence.md`.
- Requirement candidates remain labelled PROPOSED until the Product Owner approves them (P1-G01).
- No interview finding may override a LEGAL or OFFICIAL source; conflicts are recorded, not resolved by assertion.

## 7. Current status

- **No interviews conducted.** INTERVIEW VALIDATED count remains 0 across all 18 topics.
- This plan is a research artifact only; it does not authorise implementation, integration, or data collection from minors.

## 8. Next actions

- Obtain Product Owner approval of this plan and sampling (P1-G01).
- Schedule and conduct interviews; record evidence.
- Update coverage matrix and unresolved questions as evidence arrives.
- Re-run this plan's acceptance criteria only after at least one INTERVIEW VALIDATED record exists.