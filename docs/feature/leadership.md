# Leadership

## Scope

Implement two public leadership pages:
- Officers and Board
- Chapter Presidents

Use the legacy implementation as a UI/UX and content reference only.
Do not replicate its database schema, models, controllers, relationships,
or storage architecture.

Follow AGENTS.md, project architecture, and applicable skills.
Design the data structure according to the new application's requirements.

## Officers and Board

### Content
- Multiple leadership terms identified by year or term label (e.g. 2026, 2027).
- Executive Office, Board of Directors, and Regional Directors for each term.
- Configurable categories, positions, hierarchy, and display order.
- Each term has its own appointments; officer profiles may be reused across terms.
- Officer name, credentials, position, photo, and optional profile/CV.
- Optional biography, specialization, affiliation, education, experience,
  certifications, awards, publications, and memberships.

### UI/UX
- Editorial heading with the current term clearly identified.
- Provide a year/term selector or archive navigation for previous rosters.
- Default to the current published term; distinguish current and archived terms.
- Selecting an older term displays its historical roster, not current appointments.
- Anchor navigation for populated categories.
- Hierarchical presentation of executive officers.
- Distinct grouped layouts for board and regional directors.
- Responsive officer grids with consistent card styling.
- Clickable officers open an accessible profile dialog.
- Display only approved profile sections and available CVs.

## Leadership Term Lifecycle

- Treat each term as a separate, historically preserved roster; never overwrite a previous term when a new term begins.
- Support draft, published/current, and archived states, with start/end dates or year labels.
- Allow administrators to create a term from scratch or copy the previous term's structure as a starting point.
- Review appointments individually when preparing a new term:
  - Retain: assign the same reusable profile to a new-term appointment.
  - Replace: assign a different profile.
  - Remove: do not create a new-term appointment.
  - Add: create new positions or appointments as needed.
- Copying a term must not publish it or modify the previous term.
- Allow only one current published term at a time unless requirements state otherwise.
- Publishing a new term makes it the default public roster and archives the previous term without deleting it.
- Preserve historical names, positions, categories, hierarchy, and ordering.
- Filament should support term creation, copying, review, publishing, and archiving.

## Chapter Presidents

### Content
- Regional grouping: Luzon, Visayas, and Mindanao.
- Optional Regional Director per region.
- If chapter leadership changes by term, associate appointments with that term and preserve past rosters; otherwise manage it as a separately published current directory.
- Chapter name, president name, and profile photo.
- Configurable publication status and display order.

### UI/UX
- Page heading with a short directory description.
- Distinct regional sections with headings and dividers.
- If term-based, use the same current-term and historical-term navigation pattern.
- Regional Director positioned above the chapter presidents.
- Optional visual connectors to communicate hierarchy.
- Responsive chapter grids: 1/2/3 columns.
- Reuse the shared leadership card components.

## Administration

Provide dynamic management through Filament:
- Create, edit, copy, publish, and archive leadership terms.
- Review retained, replaced, removed, and newly added appointments before publishing.
- Categories, positions, hierarchy, and ordering per term.
- Officer profiles, photos, CVs, and content visibility.
- Regions, chapters, and chapter presidents.

Determine resource organization and database relationships based on
the new architecture. Do not assume legacy implementation parity.

## Shared Requirements

- Use existing design tokens and Instrument Sans typography.
- Support responsive layouts and light/dark themes.
- Maintain consistent image cropping and missing-photo fallbacks.
- Use accessible dialogs, keyboard navigation, visible focus,
  sufficient contrast, and minimum 44px interactive targets.
- Respect reduced-motion preferences.
- Display only published and approved content.
- Prevent invalid or cyclic leadership hierarchies.
- Hide empty optional profile sections.
- Show a preparation message when no published roster exists.
- Never fabricate leadership records.
- Reuse components and avoid duplicated implementation.

## References

Legacy pages are visual and functional references only.
- https://psa-inc.org/About-Us/Office-and-board

The new implementation may differ in layout, database design,
file structure, and technical approach.
