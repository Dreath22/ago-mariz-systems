# docs - what the system must do and how it looks

One job: hold the product knowledge every stage reads. Nothing here is run code.

## Inputs

- Reference (every run): `specs.md`
- Reference (every run): `schema.md`
- Reference (every run): `design/staff-workspace.md`
- Reference (every run): `design/customer-portal.md`
- Reference (every run): `design/admin-dashboard.md`
- Reference (every run): `design/mockups/`

## Files

| File | Answers | Load it when |
|---|---|---|
| `specs.md` | roles, features, FEFO flow, route architecture, scope limits | any stage; source of truth for behaviour |
| `schema.md` | every table and column | writing migrations, models, queries |
| `design/staff-workspace.md` | staff admin screens, FEFO picking guide, order intake | stages 02, 03 |
| `design/customer-portal.md` | portal catalog, my orders, reschedule modal, auth | stage 04 |
| `design/admin-dashboard.md` | admin dashboard KPIs, charts, layout | stage 05 |
| `design/mockups/*.html` | static HTML snapshots of every page | styling a page |

## Check

A person opens the file a stage's Inputs name and finds the answer. Edit in place when a requirement changes; the stages read whatever is here.
