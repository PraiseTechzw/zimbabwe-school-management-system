# Admissions Application Workflow (PROPOSED)

**Classification:** PROPOSED engineering configuration. Targeted research under `P1-R20` (#53) found divergent single-school stages (ADM-03–ADM-06) and an official Form 1 boarding portal (ADM-01), but no verified national workflow and no interview-validated requirement. These states and transitions are a conservative initial mechanism, not a claim about universal school practice.

The workflow is defined in `config/admissions.php`. Application codes do not authorise callers; role/permission enforcement remains issue #37.

## Statuses

| Status | Label | Meaning in this mechanism |
| --- | --- | --- |
| `draft` | Draft | Application captured but not submitted |
| `submitted` | Submitted | Applicant submission recorded; `submitted_at` is set |
| `under_review` | Under review | Application is being reviewed |
| `awaiting_information` | Awaiting information | Review is paused pending information |
| `accepted` | Accepted | Terminal positive outcome; `decided_at` is set |
| `rejected` | Rejected | Terminal negative outcome; `decided_at` is set |
| `withdrawn` | Withdrawn | Terminal withdrawal; `decided_at` is set |

## Configured transitions

| From | Allowed targets |
| --- | --- |
| `draft` | `submitted`, `withdrawn` |
| `submitted` | `under_review`, `awaiting_information`, `rejected`, `withdrawn` |
| `under_review` | `awaiting_information`, `accepted`, `rejected`, `withdrawn` |
| `awaiting_information` | `submitted`, `under_review`, `withdrawn` |
| `accepted` | none |
| `rejected` | none |
| `withdrawn` | none |

A transition to the same status is invalid because it is not in the configured target list.

## Invariants

- Creation always starts at `config('admissions.default_status')`; the caller cannot choose a status.
- `PUT|PATCH /admission-applications/{id}` may edit only application data and only while the status is in `config('admissions.editable_statuses')`.
- Status changes use the dedicated `POST|PATCH /admission-applications/{id}/status` endpoint and are validated by `ValidateAdmissionApplication::transitionRules()` and `GuardsAdmissionIntegrity::assertTransition()`.
- The application row and school row are locked inside a transaction before a transition is evaluated.
- `submitted_at` is set on the first transition into `config('admissions.submission_status')`. It is not cleared.
- `decided_at` is set on the first transition into a status in `config('admissions.terminal_statuses')`. Terminal states have no outgoing transitions.
- Unknown statuses and disallowed transitions return `422` with a `status` validation error and leave the row unchanged.
- Changing the config changes the mechanism; it does not assert that a school actually uses these states.

## Unresolved

- Who may submit, review, accept, reject or withdraw an application (#37, U-11).
- Whether real schools use these states, additional waiting-list states, offers, interviews or intake windows (ADM-03–ADM-06; U-21/U-22; #53).
- Whether an accepted application should create a learner record; this slice deliberately does not.
- Retention of application and guardian data (U-15/U-23) and consent/legal basis for child data (LAW-02, REG-02, U-01/U-02/U-05).
