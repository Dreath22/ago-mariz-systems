# Ago & Mariz workspace - the docs and the milestone pipeline

The work in one line: read the docs, build the next milestone, pass its check, move on.

| Area | Job |
|---|---|
| `docs/` | the product knowledge: specification, data model, UI design |
| `stages/01_setup` | set up Laravel, Filament, roles and routing |
| `stages/02_inventory` | products and dated batches with expiry status |
| `stages/03_fefo-engine` | FEFO service, rescheduling, cancellation, fulfilment |
| `stages/04_portal` | customer bulk ordering portal, four pages |
| `stages/05_analytics` | dashboard, dummy analytics and seeders |

Factory (stable, every milestone): [`_shared/project-rules.md`](_shared/project-rules.md), [`_shared/laravel-boost.md`](_shared/laravel-boost.md)
Product (new each milestone): the app code and tests named under each stage's Outputs.

## Status

A stage is done when every checkbox in its `CONTEXT.md` is ticked and its check passes. The next thing to do is the lowest-numbered stage with an unchecked box. Status is whatever exists on disk.

## Order

Stages run in number order: 01 -> 02 -> 03 -> 04 -> 05. Each stage's `CONTEXT.md` names its inputs, the job, the outputs and the check.
