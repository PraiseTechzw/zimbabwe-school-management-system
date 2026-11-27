# Admissions application discovery — findings and decision request

**Status:** EVIDENCE-IN-PROGRESS. **Tracking:** `P1-R20` (#53). **Access date:** 2026-11-27.

This is a discovery record, not an approved requirement. The admissions foundation on `feat/p1-admissions-foundation` was implemented under a direct instruction at a time when no admissions issue, source set or approved specification existed. This document records the first targeted source review and asks the Product Owner to decide what happens next. It does not authorise learner creation, enrolment, EMAP integration, document storage or fee collection.

## Sources reviewed for this topic

| ID | Source | Class | Fetch note | What it supports |
| --- | --- | --- | --- | --- |
| ADM-01 | [EMAP Form 1 Boarding Enrolment](http://www.emap.co.zw/Form1Enrol) | OFFICIAL (MoPSE-branded portal) | Page fetched; underlying process documentation and ownership details not published on the page | A 2027 Form 1 boarding enrolment flow using centre/candidate credentials, a limited number of school choices and a school-head entry point |
| ADM-02 | [Chibi High School admissions](https://www.chibihigh.ac.zw/admissions) | DOCUMENTED PRACTICE | Fetched; one school | Online application, application number, applicant/birth/guardian/previous-school fields, optional class and admission session, offer letter |
| ADM-03 | [Hillcrest Schools admissions process](https://www.hillcrestschools.co.zw/forms.html) | DOCUMENTED PRACTICE | Fetched; one school group | Online form → official form and registration fee; CHISZ Form 1 assessment and 30 April Grade 7-year deadline; references/interviews/performance conditions for other entry points |
| ADM-04 | [SeNgoda College application process](https://sengodacollege.ac.zw/application-process) | DOCUMENTED PRACTICE | Fetched; one school | Form, fee, document checklist, current-school support form, assessment/placement test, offer, acceptance fee, induction and waiting list |
| ADM-05 | [Tafara 1 High School admissions](https://www.tafara1highschool.ac.zw/admissions) | DOCUMENTED PRACTICE | Fetched; one school | Four stages: application/entrance exams, offer of place, registration, orientation; entry-point-specific document lists |
| ADM-06 | [Whitestone School admissions](https://www.whitestoneschool.co.zw/index.php/admissions.html) | DOCUMENTED PRACTICE | Fetched; one school | Form, documentation and registration fee; waiting-list database; acceptance letter; transfer letter; desk fee |

Existing registered sources also constrain this topic: LAW-01 s57 (privacy), LAW-02 (child personal information, security and retention duties), REG-02 (POTRAZ children's-data guideline; not law), OFF-05/OFF-06/STR-05/STR-07 (grade/form nomenclature), C-04/U-09 (unverified Grade ↔ Form crosswalk), and OPS-06/OPS-07 (ED 46 is a school census, not an applicant form).

## Findings

### ADM-F1 — A Form 1 portal exists, but its public surface is not a schema

ADM-01 shows an official-branded Form 1 boarding enrolment portal for 2027. Applicants authenticate with a centre number and candidate number, may choose a limited number of schools, and a school-head entry point exists. The public page does not publish a field-level application schema, reference syntax, status lifecycle or integration contract.

**Classification:** OFFICIAL for the portal's public claims; ASSUMPTION for any claim that every school must use it or that the platform should integrate with it. See U-24.

### ADM-F2 — Application fields vary by school

ADM-02 shows an online application number and captures names, date of birth, birth entry number, optional gender, class and admission session, previous school, guardian contact details and additional notes. ADM-04 and ADM-06 use forms and document checklists; ADM-05 and ADM-03 vary requirements by entry point. There is no single verified national field catalogue.

**Classification:** DOCUMENTED PRACTICE from individual schools. One school is one instance, not a national rule. The implemented application fields are a partial overlap with ADM-02, not evidence of a standard.

### ADM-F3 — Stages commonly extend beyond "application"

ADM-03 describes online form → official form → assessment. ADM-04 describes form/support form → assessment → offer → acceptance fee → induction, with a waiting list. ADM-05 describes application/exams → offer → registration → orientation. ADM-06 describes form → waiting list → acceptance letter → transfer letter → desk fee. These are different stage models with different meanings.

**Classification:** DOCUMENTED PRACTICE. The current PROPOSED statuses (`draft`, `submitted`, `under_review`, `awaiting_information`, `accepted`, `rejected`, `withdrawn`) roughly cover intake and outcome but do not explicitly model assessment, waiting list, offer, acceptance, registration or orientation. See U-21.

### ADM-F4 — Intake timing is school- and year-specific

ADM-03 gives a 30 April deadline in the applicant's Grade 7 year for the CHISZ Form 1 Common Assessment Process. ADM-05 places application/exams in Term 3 of the previous year, offers in October–November and registration in December. ADM-06 holds an enrolment exercise in June/July before entry. ADM-04 refers to the second half of Grade 6.

**Classification:** DOCUMENTED PRACTICE. No universal admissions calendar was found. The current `intake_label` free text is deliberately non-canonical. See U-22.

### ADM-F5 — Document checklists mix administrative, educational and sensitive data

Examples include birth certificate, current/previous school reports, Grade 7 or O-Level results, fees-clearance statement, transfer letter, photograph, identity documents and, at some schools, immunisation, religious or financial information. Educational history is personal information under LAW-02; guardian representation and consent are addressed by LAW-02 s26 and REG-02 as guidance.

**Classification:** DOCUMENTED PRACTICE for the checklists; LEGAL/OFFICIAL for the privacy constraints. Documents, medical data and fees remain outside this platform slice. See U-23.

### ADM-F6 — References and identifiers are not canonical

ADM-02 states that the applicant receives an application number. ADM-01 uses centre/candidate credentials. No source provides a national application-reference syntax or establishes that "UPI" is a learner identifier (U-07). The implemented `ADM-<year>-<sequence>` reference is therefore an internal, school-scoped mechanism only.

**Classification:** ASSUMPTION for any national interpretation. See U-07 and U-20.

### ADM-F7 — Grade and form labels are real, but the crosswalk is unresolved

ADM-03–ADM-05 use Form 1, Form 2–4, Lower 6 and Grade 7 labels consistent with OFF-05/STR-05, while OFF-09/STR-04 use grade ranges. C-04 records the unresolved crosswalk. Storing non-canonical intended level/grade labels remains the conservative choice until Academic Structure is approved.

**Classification:** OFFICIAL/DOCUMENTED PRACTICE for labels; ASSUMPTION for a universal mapping. See C-04/U-09.

### ADM-F8 — No interview-validated requirement exists

No interview was conducted for this milestone. The interview programme remains `P1-R19` (#24) and INTERVIEW VALIDATED remains empty. Documented practice from five schools cannot establish national practice, legal obligation or a single product workflow.

## Decision request — `P1-R20` (#53)

| Option | Description | Consequence |
| --- | --- | --- |
| 1. Retain as internal draft register | Keep the implemented foundation labelled PROPOSED; do not widen fields or expose it as an applicant-facing form; decide permissions, audit and retention before further use | Lowest risk; preserves the work without treating it as an approved product requirement |
| 2. Amend into configurable school-specific intake | Make fields, labels, document checklists, deadlines and stages school-configurable | Higher discovery and design cost; requires #37, #40 and a privacy decision; still not a national standard |
| 3. Retire or park the foundation | Treat the direct-instruction implementation as a prototype and wait for an approved admissions specification | Discards or shelves useful work; requires a separate decision on migrations/branch handoff |

**Engineering recommendation:** option 1, with interviews under `P1-R19`, a permissions/audit plan under #37/#40, and a separate issue for any learner-record or enrolment work. The relevant project fields remain `Blocked: Yes - evidence needed` and `Evidence Classification: ASSUMPTION` until the Product Owner decides otherwise.

## Acceptance criteria for closing the issue

- Product Owner decision recorded here, in decision log D-11 and on #53.
- Evidence classification retained; no school instance promoted to a national rule.
- Interview plan or explicit waiver recorded.
- Application catalogue, status lifecycle and reference policy approved, amended or retired.
- Access to notes/status changes mapped to #37 and audit to #40.
- Retention/privacy basis for applicant and guardian data accepted or explicitly deferred.
- Any learner creation or enrolment work opened as a separate evidence-backed issue.

## Handling rule

New sources must be added to the [source register](../source-register.md) and new questions to [unresolved questions](../unresolved-questions.md). A decision may resolve a conflict only under the rule in [conflicting evidence](../conflicting-evidence.md); documented practice alone cannot be promoted to an official or legal requirement.
