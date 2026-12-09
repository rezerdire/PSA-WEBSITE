---
name: psa-quality-review
description: Use when reviewing PSA changes for security, accessibility, responsive behavior, correctness, or release quality.
---

# PSA quality review

## Purpose and activation
Use for security and code reviews, QA planning, and accessibility and responsive verification. Load testing-best-practices for tests and impeccable for frontend design and reviews; use bundled reviewer and security-reviewer agents when delegation is appropriate.

## Workflow
1. Read the relevant requirements, design decisions, and change scope; distinguish approved behavior from proposals.
2. Review authentication, authorization, validation, privacy, secrets, files and external integrations where applicable.
3. Evaluate keyboard, semantics, contrast, focus, responsive layouts and WCAG 2.2 AA criteria on the rendered surface; use actual assistive-technology testing when available.
4. Run the narrowest relevant tests and document exact results, untested cases, and residual risk.

## Restrictions
Do not expose personal data or access production databases. Do not claim accessibility conformance or security assurance without sufficient evidence. Never modify the legacy repository.

## Deliverables
Prioritized, evidence-linked findings with impact and remediation; verification results and gaps; approval or release blockers.
