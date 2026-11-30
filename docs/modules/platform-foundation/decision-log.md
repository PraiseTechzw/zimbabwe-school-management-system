# Phase 1 decision log

**Status:** implementation decisions recorded during Phase 1 execution.
**Gate source:** `docs/modules/platform-foundation/phase-1-specification-proposed.md` (`D-01`–`D-08`) and issue `P1-G01` (#31).
**Approval basis:** the Product Owner's direct execution instruction to implement the researched Phase 1 foundation using existing evidence. This log limits implementation to the evidence-backed foundation and records uncertainty rather than converting it into confirmed requirements.

The proposed specification and research documents were merged into `main` as PR #33 (`f00018d`), so the cross-links in this log resolve against in-repo documents.

## Implementation status

| Slice | Issue | PR | Status |
| --- | --- | --- | --- |
| 1 — School identity | #34 | #41 | Merged |
| 2 — School isolation | #35 | #43 | Merged |
| 3 — Authentication/users | #36 | #44 | Merged |
| 4 — Roles/permissions | #37 | #49 | Merged |
| 5 — School configuration | #38 | #51 | Merged |
| 6 — Academic calendar | #39 | #45 | Merged |
| 7 — Audit trail | #40 | #50 | Merged |

## Decisions

| ID | Status | Decision | Rationale / consequence |
| --- | --- | --- | --- |
| D-01 | **Approved with exclusions** | The evidence-backed candidate set is used as the Phase 1 foundation. The exclusions in section 6 of the proposed specification remain in force. | Implementation proceeds without admissions, learner management, attendance, examinations, finance, payroll, boarding, transport, library, procurement, UI or dashboards. |
| D-02 | **Provisional** | Phase 1 implementation is limited to the seven foundation slices: school identity, school isolation, authentication/users, roles/permissions, school configuration, academic calendar and audit trail. | Identifier syntax, tenancy topology, code/class formats and numeric resilience targets remain unresolved and must not be asserted as confirmed requirements. |
| D-03 | **Deferred** | Controller/DPO licensing metadata for public schools is not implemented. | U-01 is unresolved; this requires legal clarification, not an engineering guess. |
| D-04 | **Provisional** | Use the existing single application database with server-side school scoping. Open an ADR before choosing a final tenancy topology. | The evidence does not mandate separate databases or schemas. A reversible shared-database boundary can be enforced in domain code and tested now. |
| D-05 | **Deferred** | Do not set numeric offline-operation or resilience targets. | U-14/U-15 are unresolved. The current Compose stack remains development-only under ADR-0004. |
| D-06 | **Deferred** | Do not claim stakeholder-interview validation. | No interviews were conducted; research evidence remains classified as documented/official/legal/proposed only. |
| D-07 | **Unresolved** | No branch-protection governance change is relied upon by implementation. | `P1-G02` (#32) remains open. Required approvals stay as currently configured; CI remains mandatory. |
| D-08 | **Recorded / superseded** | The no-implementation rule was respected through discovery. The Product Owner's later direct implementation instruction is treated as the gate release for this execution phase. | Future gates should be recorded on `P1-G01`; the GitHub issue comment was not used as the sole authority for this decision. |
| D-09 | **Implemented / provisional catalogue** | Slice 5 implements a school-scoped settings mechanism with typed values, explicit allow-lists, provenance and prior-version snapshots. The catalogue is limited to framework-supported `locale` and `timezone` defaults. | Issue #38 confirms the mechanism but not a catalogue; U-13 remains unresolved. Currency, terminology, attendance, finance, calendar, structure and module settings are not inferred from PROPOSED candidates. Full audit events remain with #40 and permissions with #37. |
## Proposed decisions awaiting owner approval (B-06 — not approved)

These entries map to the **B-04 review's** D-05/D-06 (risks B04-O05/B04-O06) and use namespaced IDs because the `D-05`/`D-06` rows above mean something unrelated. They record proposals only: no event schema, actor semantics or policy is accepted, and no implementation is authorised. Evidence and alternatives are in [../../reports/b06-audit-policy-decision-brief.md](../../reports/b06-audit-policy-decision-brief.md).

| ID | Status | Proposed decision (not adopted) | Rationale / consequence |
| --- | --- | --- | --- |
| B06-D-05 | **PROPOSED — awaiting owner approval** | Record `role_assignment.created`/`role_assignment.deleted` events in category `authorization` for successful HTTP role assignment/removal, with named scalar subject metadata, authenticated actor, server-resolved school and one event per user/role inside the same transaction. Rejected writes produce no event. | B-04 D-05/B04-O05 and B-05 mark authority changes as unaudited. Privacy-safe fields, failure policy and taxonomy remain owner decisions; NFR-007/PF-037 are PROPOSED and U-04 is open. |
| B06-D-06 | **PROPOSED — awaiting owner approval** | For CLI/bootstrap role grants, use `source = cli` with an explicit `system` actor and `command` metadata; optionally attribute a validated operator id as a `user` actor. Do not add a `cli` actor type. Correct the `roles:assign` docblock rather than enforce “first only”; avoid school-less audit events until a read path is approved. | B-04 D-06/B04-O06 records an unattributed trusted CLI path and a docblock/behavior mismatch. `config/audit.php` has no `cli` actor type; the resolver falls back to `system` when no user exists, and `QueryAuditEvents` cannot read null-school events. Deployment attribution policy needs owner approval. |

## Learner management foundation (PROPOSED; separate unmerged slice)

These entries are namespaced so they cannot be confused with the merged Phase 1 `D-*` decisions. They record engineering proposals for a separate learner-record foundation, not Product Owner approval, not a merged feature and not permission to add admissions, enrolment, guardian, medical, safeguarding or export workflows.

| ID | Status | Decision | Rationale / consequence |
| --- | --- | --- | --- |
| LM-D-01 | **PROPOSED** | Store a minimal school-owned learner record: an internal reference, a full name, optional date of birth, a server-controlled record status and an optional class-offering placement link. | LRN-F1/LRN-F4 support a records capability but no statutory field catalogue. No field is labelled mandatory by law. |
| LM-D-02 | **PROPOSED** | Generate `LRN-<ULID>` server-side and reject client identifiers. | LRN-F3 found no verified national learner ID; the reference is explicitly internal only. |
| LM-D-03 | **PROPOSED** | Use one server-set record status, `registered`, with no transition endpoint. | LM-U-08 is unresolved; enrolment/transfer/completion semantics are not inferred. |
| LM-D-04 | **PROPOSED** | Link learners only to a school-owned `class_offerings` row and treat it as indicative placement, not enrolment. The active-offering check is configurable through `learner-management.require_active_placement` and enabled by default; disabling it permits an inactive school-owned offering to be linked. | LRN-F5 and the existing Academic Structure boundary; no duplicate structure or enrolment data. The switch is an implementation default, not approval of a retirement policy; LM-U-11 remains open. |
| LM-D-05 | **PROPOSED** | Add `learners.view` and `learners.manage` to the catalogue, granted only via the `school_admin` wildcard. | LM-U-07 is unresolved; no staff-access policy is invented. |
| LM-D-06 | **PROPOSED** | Audit writes with scalar `status`, presence flags for `full_name` and `date_of_birth`, and the nullable scalar `class_offering_id` in before/after snapshots; do not audit reads or copy names, dates of birth, references or deletion events. | LRN-F4 privacy minimisation; no retention policy is asserted. The snapshot fields are listed in the module and API specifications; the field set remains an owner decision. |
| LM-D-07 | **PROPOSED** | Defer deletion, retention, portability, consent/DPIA and data-subject workflows. | LM-U-04/05/06/10 remain open. No export or delete endpoint is added. |
| LM-D-08 | **PROPOSED** | Use a restrictive composite FK for an occupied placement; clear the placement before deleting the offering. | `nullOnDelete` on the composite key could null the non-nullable `school_id` on some engines. LM-U-11 remains open; this is not an approved offering-lifecycle policy. |

## Admissions application foundation (PROPOSED; research in progress — P1-R20)

These entries are namespaced. The foundation was implemented under a direct instruction as a limited exception to D-01 and remains PROPOSED. Targeted discovery is now filed as `P1-R20` (#53); the Product Owner decision (retain / amend / retire) is open.

| ID | Status | Decision | Rationale / consequence |
| --- | --- | --- | --- |
| D-10 | **Implemented / direct instruction; PROPOSED domain rules** | A narrow school-scoped admissions application foundation is implemented. Application fields, reference format and workflow are explicit engineering defaults, not verified Zimbabwean admissions requirements. | A direct backend instruction authorised this slice despite the D-01 admissions exclusion; the exception is limited to this slice. Targeted discovery is now filed as `P1-R20` (#53). `GradeLevel` is unavailable on the chosen base, so level/grade/intake values are non-canonical free text; no learner or enrolment record is created. Permissions remain #37 and audit events remain #40. |
| D-11 | **Decision requested / open** | Retain the admissions foundation as an internal PROPOSED draft register until the Product Owner selects retain, amend or retire. No enrolment, learner creation or wider admissions scope is authorised. | Targeted review added one official Form 1 portal source (ADM-01) and five single-school practice sources (ADM-02–06), but no national application schema, status lifecycle, reference syntax or interview-validated requirement. Evidence and options are in [06-admissions.md](../../research/findings/06-admissions.md) and #53; permissions remain #37 and audit remains #40. |

## Standing constraints

- No new framework, module package, microservice or UI framework.
- All tenancy and permission decisions are enforced server-side; client-supplied school IDs are never trusted as tenant context.
- Identifier formats, school categories and calendars are configurable rather than encoded as universal assumptions.
- Security-critical, data-integrity, irreversible or spec-changing decisions remain with the Product Owner.
- Every implementation slice is verified with Pest, Pint, PHPStan/Larastan, Composer audit and Docker checks, then left open for human review.

## Known limitations to resolve before exposing domain actions over HTTP

- School relationship actions validate that the related school exists. They remain internal: the Slice 4 permission foundation exists, but these actions have not opted into it and no endpoint exposes them.
- Identifier values are unique case-insensitively after trimming. The syntax itself remains unverified and configurable.
- Status periods cannot overlap for a school. `currentStatus()` resolves ties deterministically by effective date, creation time and ID.

## Slice 2: implemented school isolation

- `school_user` is the only source of school membership. `ResolveSchoolContext` resolves the active school from the authenticated user's memberships; a client-supplied school ID can only select among those memberships and never grants access to another school.
- `SchoolContext` is request-scoped, registered as a singleton, populated only by the middleware and cleared after each request. Queries using `forCurrentSchool()` fail closed when no school has been authorised.
- `forSchool()` is reserved for trusted server-side callers that have already resolved a school. School-owned models opt into the scope explicitly rather than through a global scope.
- This is the provisional shared-database design recorded in D-04. A final tenancy topology ADR is still required; no topology decision is treated as settled by this implementation.
- Permissions are not part of this slice. The two JSON endpoints use the existing `auth` middleware plus school context; role and permission enforcement is deferred to Slice 4.

## Slice 4: implemented roles and permissions foundation

- `config/authorization.php` owns the permission and role catalogues. The database stores only school-scoped role assignments; users never receive permissions directly and adding a future role requires no schema change.
- `SchoolPermissions` resolves access only from an active role assignment in the server-resolved school and an existing school membership. Unknown permissions and roles fail closed.
- `EnsurePermission` reads the actor from authentication and the school from `SchoolContext`, never from client input. Domain actions repeat the authorization check for trusted server-side callers.
- Role-management endpoints are permission-protected and tenant-scoped. `AssignSchoolRole` refuses to grant a role containing permissions the actor does not hold, preventing privilege escalation through role assignment.
- A CLI bootstrap command creates the first assignment with an allow-listed `cli` source. HTTP inputs cannot set the source or school.
- B-04 completes the opt-in for school-context, identifier, calendar and settings endpoints using the catalogued permissions. The visible role-assignment screen added in PR #64 also requires `roles.view`, and its writes recheck `roles.manage` in the domain actions. MFA, separation of duties, time-bounded delegation, periodic review and permission-change audit remain deferred. See [roles-and-permissions.md](roles-and-permissions.md).

## Slice 5: implemented school settings mechanism

- One structured `school_settings` row is stored per server-resolved school. There is no generic key/value API; only allow-listed locale and timezone fields are writable and unknown fields are not persisted.
- Configured defaults are returned without writing on reads. They do not assert a universal calendar, school code/identifier format or academic structure.
- The first save establishes version 1 and records its source and effective date. Each later save increments the version and writes an append-oriented `school_setting_revisions` snapshot of the previous values, source and effective date in the same transaction.
- This provenance satisfies the narrowed #38 mechanism and PROPOSED NFR-013/WF-08 shape only. It is not the #40 audit event model: no actor, event taxonomy, retention policy or generic entity metadata is introduced.
- Writes use `auth` + `school.context`, reject client `school_id`, set ownership from the resolved school, and lock the school and existing settings rows before incrementing the version. Database unique constraints are the final guard.
- B-04 adds permission enforcement with `school_settings.view` for reads/revisions and `school_settings.manage` for writes; a wider catalogue and stakeholder validation remain deferred. See [school-settings.md](school-settings.md) and D-09 for assumptions and unresolved decisions.

## Slice 6: implemented academic calendar

- `config/academic-calendar.php` holds statuses, period types, counting bases and provisional integrity switches. No dates, term count, term name or universal Zimbabwean calendar is encoded.
- Years and periods are school-owned and use explicit `forCurrentSchool()` reads. Client-supplied `school_id` is never accepted as tenant context; cross-school records are not visible over HTTP and are rejected by domain actions.
- A source is required on writes. Reference and publication date are optional because the evidence supports provenance but not a single reference format.
- Period boundaries and overlap protection are enabled by default. Year overlap is configurable and off by default because it is an engineering safeguard, not an evidence-backed requirement.
- Year updates must keep existing periods inside the year. Calendar writes lock the school row inside the transaction to serialise concurrent integrity checks; database unique constraints remain the final guard.
- Year references on period writes are scoped to the current school so ownership cannot be probed through validation errors. Tenant JSON responses vary on both tenant selection inputs.
- B-04 enforces `academic_calendar.view` on reads and `academic_calendar.manage` on writes and the management screen. Review before publication, auditable revisions and examination windows remain deferred; see [academic-calendar.md](academic-calendar.md) for the full rules, interfaces and implementation decisions.

## Slice 7: implemented audit trail foundation

- `audit_events` is append-only: no `updated_at`, Eloquent model events and the model query builder reject updates/deletes, and the school foreign key uses `RESTRICT`.
- Writes are deliberate domain calls through `RecordAuditEvent`; there is no automatic request logging, no generic model observer and no HTTP write surface.
- `AuditScope::forSchool()` only accepts a server-resolved `School` model. `AuditScope::system()` is the only null-school path; client-supplied school identifiers are not accepted by the audit domain.
- Actor identity is resolved through an extensible contract using the existing auth guard, with explicit `system` and `job` actors for non-request contexts. No names, email addresses or credentials are stored.
- Metadata is allow-listed and recursively redacted using `config/audit.php`; unsupported objects and oversized structures are rejected before persistence.
- Calendar year/period, academic structure and school settings create/update actions emit configuration audit events inside their existing transactions. This is the integration pattern for later modules, not an expansion of audit scope.
- B-05 closes the append-only builder bypass (`updateOrInsert`, `upsert`, `truncate`) and covers school settings writes. It does not alter D-01–D-11 from the B-04 review; authentication, role changes, CLI bootstrap, tenant switching and Livewire reads remain owner decisions.
- Read access is exposed only as a server-side, school-scoped query action. HTTP retrieval is deferred until roles/permissions exist; retention, legal hold and raw-SQL tamper controls remain owner decisions. See [audit-trail.md](audit-trail.md).

## Admissions foundation (PROPOSED; research in progress — P1-R20)

- This slice is a limited exception to D-01 made by direct instruction. It does not create a learner record, enrolment, placement, class/stream assignment, document store, fee record or audit subsystem, and it does not widen the settings catalogue.
- At implementation time there was no admissions issue, approved requirement, research finding or interview evidence for an application workflow, reference format or intake process. Every admissions-specific rule remains PROPOSED; targeted evidence and the pending decision gate are now recorded in `P1-R20` (#53) and [06-admissions.md](../../research/findings/06-admissions.md).
- Applications are school-owned through `forSchool()`/`forCurrentSchool()`. Client `school_id` is prohibited; `X-School-Id` can only select among authenticated memberships. Foreign applications return `404`, and cross-school academic-year references return a generic `422`.
- `AcademicYear` is reused from the existing calendar domain. `GradeLevel` is not present on the chosen base, so intended level/grade/intake are optional non-canonical labels rather than a new structure table or hard-coded grade catalogue.
- The status catalogue and transitions live in `config/admissions.php`. Submission and decision timestamps are workflow metadata, not authorisation or audit events.
- Writes are validated at both the FormRequest and domain boundaries, run in transactions, lock the school row and target rows, and rely on database unique constraints as the final guard. Internal administrative notes have no HTTP surface because #37 is absent.
- Tenant JSON sends `no-store` and `Vary: X-School-Id, school_id`. See [admissions.md](admissions.md), [admissions-workflow.md](admissions-workflow.md), the [Admissions API](../../api/admissions.md), and the [admissions evidence/decision gate](../../research/findings/06-admissions.md) for the full mechanism and unresolved requirements.

