# Admissions API

All endpoints are mounted by `AdmissionsServiceProvider` under `/api` with `web`, `auth` and `school.context` middleware. They return tenant JSON and require an authenticated user with at least one school membership.

Tenant selection follows the established convention:

- A user with one school needs no selection input.
- A user with multiple schools must send `X-School-Id`.
- `school_id` in the query string or request body is rejected with `422` and is never accepted as proof of access.
- An `X-School-Id` outside the authenticated memberships returns `403`.
- Responses include `Cache-Control: no-store` and `Vary: X-School-Id, school_id`.

The workflow and reference format are PROPOSED engineering defaults; see [admissions-workflow.md](../modules/platform-foundation/admissions-workflow.md) and the evidence/decision gate in [06-admissions.md](../research/findings/06-admissions.md) (`P1-R20`, #53).

## `GET /api/admission-applications`

Lists applications for the resolved school, newest application date first. All filters are optional.

| Filter | Rules |
| --- | --- |
| `status` | configured status |
| `academic_year_id` | must be an academic year belonging to the current school |
| `search` | partial match on reference, applicant names or guardian name (max 100) |
| `from_date`, `to_date` | `Y-m-d`; `to_date` must not precede `from_date` |
| `limit` | `1..config('admissions.max_list_results')`, default 200 |

```json
{
  "school_id": 1,
  "admission_applications": [
    {
      "id": 12,
      "school_id": 1,
      "application_number": "ADM-2031-000001",
      "application_date": "2031-01-15",
      "academic_year_id": 3,
      "intake_label": "January intake",
      "intended_educational_level": "Secondary",
      "intended_grade_label": "Form 1",
      "status": "draft",
      "applicant_first_name": "Tendai",
      "applicant_last_name": "Moyo",
      "date_of_birth": "2016-05-04",
      "contact_email": null,
      "contact_phone": null,
      "guardian_name": "Sekai Moyo",
      "guardian_relationship": "Mother",
      "guardian_contact": null,
      "previous_school_name": "Harare Primary",
      "source": "School application register",
      "source_reference": null,
      "submitted_at": null,
      "decided_at": null,
      "created_by_user_id": 7,
      "updated_by_user_id": 7,
      "created_at": "2031-01-15T09:00:00.000000Z",
      "updated_at": "2031-01-15T09:00:00.000000Z"
    }
  ],
  "count": 1
}
```

Administrative notes are never included in this payload.

## `POST /api/admission-applications`

Creates a draft application for the server-resolved school. Returns `201`.

| Field | Rules |
| --- | --- |
| `application_date` | required `Y-m-d` |
| `academic_year_id` | optional; must belong to current school |
| `intake_label`, `intended_educational_level`, `intended_grade_label` | optional non-canonical labels, max 100 |
| `applicant_first_name`, `applicant_last_name` | required strings, max 100 |
| `date_of_birth` | optional `Y-m-d`, not in the future |
| `contact_email`, `contact_phone` | optional |
| `guardian_name`, `guardian_relationship`, `guardian_contact` | optional |
| `previous_school_name` | optional |
| `source` | required, max 100, not blank |
| `source_reference` | optional, max 100 |

Prohibited: `school_id`, `application_number`, `status`, `submitted_at`, `decided_at`, user metadata, `notes`, `note`, `admin_note` and credential-like fields.

Example request:

```json
{
  "application_date": "2031-01-15",
  "academic_year_id": 3,
  "intake_label": "January intake",
  "intended_educational_level": "Secondary",
  "intended_grade_label": "Form 1",
  "applicant_first_name": "Tendai",
  "applicant_last_name": "Moyo",
  "date_of_birth": "2016-05-04",
  "guardian_name": "Sekai Moyo",
  "guardian_relationship": "Mother",
  "previous_school_name": "Harare Primary",
  "source": "School application register"
}
```

Response: `{"admission_application": { ... }}` with the fields shown above. The reference is generated server-side as `ADM-<year>-<sequence>`; this is an internal format, not a national identifier.

## `GET /api/admission-applications/{id}`

Retrieves one application for the current school. Returns `404` when the id does not exist or belongs to another school; the two cases are indistinguishable. `school_id` in the query string is rejected with `422`.

## `PUT|PATCH /api/admission-applications/{id}`

Updates only editable application fields while the application status is in `config('admissions.editable_statuses')`. At least one editable field is required. `school_id`, reference, status, workflow timestamps and user metadata are prohibited. A foreign or missing application returns `404`; a terminal status returns `422` on `status`.

## `POST|PATCH /api/admission-applications/{id}/status`

Changes status according to [the configured transitions](../modules/platform-foundation/admissions-workflow.md). Request:

```json
{"status": "submitted"}
```

Returns `200` with the updated application. An unknown or disallowed target returns `422` with a `status` error and leaves the row unchanged.

## Notes

Administrative notes are intentionally not exposed over HTTP. `AddAdmissionApplicationNote` is an internal domain action for trusted server-side code and records a server-resolved author. Its availability through an endpoint requires issue #37 permission enforcement and a separate design decision.

## Error shape

Laravel's standard JSON validation shape is used, for example:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "school_id": ["The school id field is prohibited."],
    "academic_year_id": ["The academic year is not available for this school."],
    "status": ["This status transition is not allowed."]
  }
}
```
