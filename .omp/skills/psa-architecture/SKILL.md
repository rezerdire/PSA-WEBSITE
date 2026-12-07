---
name: psa-architecture
description: Use when evaluating PSA application architecture, database relationships, migration boundaries, or major technical decisions.
---

# PSA architecture and data

## Purpose and activation
Use for architecture proposals, domain boundaries, persistence, data migration, and integration design. Load laravel-best-practices for Laravel-specific implementation.

## Workflow
1. Read AGENTS.md, docs/ARCHITECTURE.md, docs/DECISIONS.md, and relevant audit and requirement documents.
2. Trace verified legacy behavior and data relationships to source; separate business intent from implementation.
3. Compare simple alternatives, identify privacy, integrity, operational and compatibility risks, and document evidence and open questions.
4. Obtain approval for major architectural decisions before implementing them; update decisions and progress after approval.

## Restrictions
Legacy is read-only; do not access production databases, copy sensitive records, add dependencies without approval, or assume a legacy schema is the target design. Do not change application code during audit-only phases.

## Deliverables
Evidence-linked findings, options and tradeoffs, proposed boundaries and migration/rollback considerations, decisions pending approval, and verification plan.
