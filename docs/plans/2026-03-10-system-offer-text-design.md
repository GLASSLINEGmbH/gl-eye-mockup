# System Offer Text Design

## Goal

Add dedicated per-system offer appendix text and render it on the final offer page after the existing offer notes (`fussnotizen`).

## Scope

- Store a dedicated localized offer appendix text on system records.
- Keep the existing system `description` field unchanged for short UI descriptions.
- Append the selected system appendix text after the offer's existing `notes` when generating the PDF.
- Do not persist the appended text onto the offer itself.

## Current State

- Systems already expose localized `name` and `description` data to the offer wizard.
- The system picker uses `description` for short card copy.
- Offer PDFs currently render only `offer['notes']` in the notes area.
- The PDF generator does not currently load or use the selected system record.

## Approved Design

### Data Model

Add a dedicated localized system field for offer-only appendix text, such as `offer_text` or `offer_notes_appendix`, inside the system translation payload or equivalent system metadata.

This field is separate from `description` because:

- `description` remains short selection UI text
- the new field stores long-form legal or commercial offer text
- the source stays attached to the system definition rather than duplicated onto offers

### PDF Data Flow

When generating an offer PDF:

- load the selected `system` relation
- resolve the localized appendix text for the PDF locale
- build the rendered notes output in this order:
  1. offer `notes`
  2. blank line separator, only when both parts exist
  3. system offer appendix text

The stored offer data remains unchanged. The appended text is computed only for PDF output.

### Rendering Behavior

The final notes area should behave as follows:

- if offer notes exist and system appendix exists, render both in that order
- if offer notes are empty, render only the system appendix text
- if the system appendix is empty, render only the offer notes

The placement should remain in the existing notes block on the final offer page, after whatever the user entered in `fussnotizen`.

## Implementation Outline

### Backend

- Extend the system resource/transformer path to expose the new localized field.
- Ensure seed or reference data for the relevant systems includes the approved appendix text.
- Update PDF generation to eager-load the offer's selected system.
- Resolve the appendix text for the active locale and produce a combined notes field for the PDF view.

### PDF Template

- Reuse the existing notes rendering block.
- Prefer passing a single prepared PDF-facing notes value into the Blade view instead of assembling strings in the template.

### Data Entry

The provided texts should be seeded for the affected systems:

- `BAL-CO`
- `BAL-COHD`
- `BALARDO1`
- `BH`
- `BHHD`
- `BHL`

## Testing Strategy

Add focused tests around PDF data preparation/rendering:

- existing offer notes are preserved
- system appendix text is appended after notes
- empty offer notes still render system appendix text alone
- system card description behavior remains unchanged

## Non-Goals

- No change to how users enter or edit offer notes
- No migration of system appendix text into offer records
- No reuse of the short `description` field for long-form offer copy

## Risks And Controls

- Risk: overloading `description` would break the system picker UI with long copy
  - Control: keep a separate dedicated field
- Risk: string formatting differences in PDF output
  - Control: centralize combination logic in PDF preparation and test exact ordering

## Acceptance Criteria

- Each supported system has a dedicated offer appendix text source.
- The offer PDF appends the selected system appendix after the existing notes text.
- Existing notes-only offers still render correctly.
- The system picker continues to use short descriptions, not the appendix text.
