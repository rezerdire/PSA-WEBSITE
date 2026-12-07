---
name: legacy-audit
description: Analyze the legacy PSA website to extract verified content, business requirements, features, data relationships, and integration dependencies without inheriting its visual design or modifying its source code.
---

# Legacy Website Audit

## Objective

Extract the information and functional requirements necessary to rebuild the PSA website from scratch.

## Workflow

1. Locate the legacy repository.
2. Inspect routes, controllers, models, views, assets, configuration, and documentation.
3. Identify public pages and administrative features.
4. Extract verified page content and organizational information.
5. Identify business rules, validations, permissions, and workflows.
6. Document database relationships and external integrations.
7. Identify outdated, redundant, or missing functionality.
8. Separate essential requirements from legacy implementation decisions.
9. Identify migration risks and unresolved questions.

## Restrictions

- Read-only access to the legacy repository.
- Do not copy frontend templates or visual layouts.
- Do not modify legacy files.
- Do not extract or expose credentials or personal member records.
- Do not access production services.
- Do not invent missing requirements.
- Do not begin implementation during the audit.

## Deliverables

Generate or update:

- docs/LEGACY_AUDIT.md
- docs/CONTENT_INVENTORY.md
- docs/FUNCTIONAL_REQUIREMENTS.md

Each finding must include its source file or route where available.

Classify each feature as:

- Retain
- Redesign
- Replace
- Remove pending approval
- Requires clarification