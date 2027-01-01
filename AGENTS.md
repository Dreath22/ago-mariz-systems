# Ago & Mariz - B2B bulk ordering, FEFO inventory and sales system

A Laravel + Filament capstone workspace. The docs describe what to build; the numbered stages build it, one milestone at a time.

## Where things live

| Path | What it holds |
|---|---|
| `CONTEXT.md` | how the docs and the milestone pipeline fit together |
| `docs/` | product knowledge: what the system must do, its data model, its UI design |
| `stages/` | the build pipeline, in execution order: milestone 01 to 05 |
| `_shared/` | factory: project rules and framework guidelines, read on every run |
| `_tools/` | `links.py` checks every link and reference input resolves |
| `_backup/` | zipped copy of the docs before the restructure |

## Route by task

| If | Read | Then stop at |
|---|---|---|
| writing or reviewing code | [project rules](_shared/project-rules.md), then [framework guidelines](_shared/laravel-boost.md) | - |
| need to know where to start or what is next | [CONTEXT.md](CONTEXT.md) | the first unchecked stage |
| building milestone 1 | [stages/01_setup/CONTEXT.md](stages/01_setup/CONTEXT.md) | the stage's check |
| building milestone 2 | [stages/02_inventory/CONTEXT.md](stages/02_inventory/CONTEXT.md) | the stage's check |
| building milestone 3 | [stages/03_fefo-engine/CONTEXT.md](stages/03_fefo-engine/CONTEXT.md) | the stage's check |
| building milestone 4 | [stages/04_portal/CONTEXT.md](stages/04_portal/CONTEXT.md) | the stage's check |
| building milestone 5 | [stages/05_analytics/CONTEXT.md](stages/05_analytics/CONTEXT.md) | the stage's check |
| need a requirement, schema field or design | [docs/CONTEXT.md](docs/CONTEXT.md) | the one doc that answers it |
| asked for status | checkboxes in each stage's `CONTEXT.md` | report what exists on disk |
| checking links | run `python -I _tools/links.py --skip vendor --skip node_modules --skip public --skip storage --skip bootstrap` | zero broken links |

## The one rule

Follow the project rules. No FEFO logic lives outside `app/Services/FefoSalesService.php`. Nothing moves to the next milestone until the last one's check passes.

## Always work through a pull request

The AI review workflow runs on pull requests. Always:

1. Create or switch to a feature branch before you commit. Never commit directly to the default branch.
2. Ask the user for explicit approval before every push or pull request action. Do not push on assumed approval.
3. After approval, push the branch to origin and open a pull request.
4. For later commits, ask for approval again, then push to the same pull request branch so the AI review runs again.

Do not merge the pull request yourself unless the user asks.
