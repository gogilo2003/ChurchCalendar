# Schema Review — "2025 2026 3-year ChurchCalendar.pdf"

**Date:** 2026-09-14
**Source:** `docs/2025 2026 3-year ChurchCalendar.pdf` — *2025–2026 Church Year Calendar — Series A*, Lutheran Service Book three-year lectionary (© 2025 Concordia Publishing House, reproduced by permission; footnote: Reformation `Oct. 25*` = "*OBSERVED").
**Compared against:** `docs/ERD.mmd`, `church-calendar/database/migrations/*`, and `church-calendar/database/seeders/*` (as of 2026-04-13).

---

## 1. What the source document contains

A single-page lectionary table (~60 rows) with columns:

| Column | Examples from the PDF |
|---|---|
| SEASON | ADVENT, CHRISTMAS, EPIPHANY, TRANSFIGURATION, ASH WEDNESDAY, LENT, PALM SUNDAY, HOLY THURSDAY, GOOD FRIDAY, EASTER, PENTECOST, TRINITY, REFORMATION, ALL SAINTS' DAY, THANKSGIVING |
| DATE | `Nov. 30`, `Jun. 7 (Proper 5)`, `Oct. 25*` |
| FESTIVAL | "First S. in Advent", "The Nativity of Our Lord", "Palm Sunday / Sunday of the Passion", "The Resurrection of Our Lord / Easter Day" |
| FIRST READING / EPISTLE / GOSPEL | `Is. 2:1–5`, `Rom. 13:(8–10) 11–14`, `Matt. 21:1–11 or Matt. 24:36–44` |

Data patterns present in the PDF that a data model must handle:

1. **Simple single-range readings** — `Is. 2:1–5` (majority of cells).
2. **Parenthetical verse options** — `Rom. 13:(8–10) 11–14`, `Heb. 1:1–6 (7–12)`, `Rev. 7:(2–8) 9–17`, `Phil. 2:1–4 (5–13) 14–18`, `Is. 65:17–25`-style truncations. LSB convention: parentheses = optional extension/truncation of the same range.
3. **"or" alternatives within one slot** — `Matt. 21:1–11 or Matt. 24:36–44` (Advent 1 Gospel), `John 9:1–41 or John 9:1–7, 13–17, 34–39` (Lent 4), `John 18:1–19:42 or John 19:17–30` (Good Friday), `John 8:31–36 or Matt. 11:12–19` (Reformation), `Acts 10:34–43 or Jer. 31:1–6` (Easter Day, OT alternatives).
4. **Multi-range single readings** — `1 Peter 4:12–19; 5:6–11`, `Acts 6:1–9; 7:2a, 51–60`, `Heb. 4:14–16; 5:7–9`, `Joel 2:28–32` style semicolon joins, `Acts 2:14a, 22–36` (mid-verse start), `Rom. 11:1–2a, 13–15, 28–32`.
5. **Whole-row alternate sets** — "Holy (Maundy) Thursday alt." (complete second set: Ex. 12:1–14 / 1 Cor. 11:23–32 / John 13:1–17, 31b–35).
6. **Dual titles on one row** — Palm Sunday + "Sunday of the Passion"; Resurrection + "Easter Day"; "The Nativity of Our Lord" as festival header.
7. **Proper numbers** — `Jun. 7 (Proper 5)` through `Nov. 22 (Proper 29)`, alongside "Nth S. a. Pentecost" naming.
8. **Observance/transfers** — `Oct. 25*` Reformation observed (in 2025 the actual date, Oct 31, is a Friday; LSB observes it on a nearby Sunday).
9. **Days the PDF omits** — Holy Week Monday–Wednesday; Psalm/Gradual column (LSB prints it separately); no Vigil services.

---

## 2. What the current schema already handles well

- Cycle → year → day-definition → materialized date pipeline (`liturgical_cycles`, `church_years`, `calendar_days`, `calendar_dates`).
- Day-definition computability: `is_fixed_date`/`fixed_month`/`fixed_day` plus `relative_to`/`offset_days`/`weekday` — the seeders already use these for movable days (e.g. Ash Wednesday = Easter − 46).
- Series distinction: `calendar_days.cycle_id` (nullable) + `reading_sets.cycle_id` + `liturgical_cycles` seeded with A/B/C — correct shape for a 3-year lectionary.
- Readings as sets of typed passages: `reading_sets` → `readings` (`reading_type_id`, `passage_id`, `order_index`, `is_optional`) → `passages` → `books`.
- Precedence for day collisions: `calendar_days.precedence_rank`.
- Tags for non-seasonal labels (Transfiguration, Reformation, Thanksgiving are print artifacts, not seasons — tags are the right home for these).
- `events.calendar_date_id` nullable — events don't require a liturgical anchor.

The `calendar_dates` seed already materializes most of the 2025–2026 rows, so the general architecture is sound. The gaps below are what the PDF exposes.

---

## 3. Gaps: PDF patterns vs. current schema

### G1 — No option groups for "or" alternatives (highest impact)
The PDF uses "or" alternatives in at least 8 rows. Current model: separate `readings` rows; alternates are distinguished only by separate `ReadingType` seeds ("Alternate Gospel", "Alternate First Reading"). Problems:
- Can't express **which options are mutually exclusive choices of the same slot** vs. genuinely different slots ("Alternate Gospel" is not a slot — if the congregation picks alt, there is no main Gospel that day).
- Easter Day's `Acts 10:34–43 or Jer. 31:1–6` puts two OT options under one type — the "Alternate First Reading" type workaround doesn't compose.
- The Palm Sunday row has **three-way** Gospel choice (`Matt. 26:1–27:66 or Matt. 27:11–66 or John 12:20–43`) which a single "alternate" flag cannot rank or group.
- `John 9:1–41 or John 9:1–7, 13–17, 34–39` alternates are *full vs. truncated forms of the same reading* — a semantic the type-based workaround can't name.

### G2 — No model for parenthetical verse options
`Rom. 13:(8–10) 11–14` cannot be stored: `passages` has a single start/end pair. Options: store only the shorter base range and lose the extension; store two overlapping passages that look like duplicates; or abuse `display_text`. None is queryable ("give me the exact verses"). This is also why `readings.is_optional` is ambiguous — it can't distinguish "optional extension of this passage" from "optional extra reading".

### G3 — No model for multi-range readings
`1 Peter 4:12–19; 5:6–11` = one reading consisting of two disjoint ranges. `readings.passage_id` allows exactly one passage per reading. Storing two `readings` rows makes them appear as two readings (wrong display and wrong "which verses today?" queries).

### G4 — No second name / dual titles
`calendar_days.name` (varchar 100) is single. "Palm Sunday / Sunday of the Passion" and "Resurrection / Easter Day" need either one row with an alternate title, or two rows with aliasing. Currently the seeders have only "Palm Sunday" and "The Resurrection of Our Lord" — the PDF's Passion-title and "Easter Day" are lost.

### G5 — `calendar_dates` unique index blocks same-date collisions
`unique(['date', 'church_year_id'])` allows **one** liturgical day per civil date per year. Real cases: Reformation *observed* (Oct 25) coinciding with a Sunday after Pentecost (exactly the 2025 case in the PDF); Christmas Eve + Advent 4 (2027-12-24 collision); a transferred feast landing on a Sunday. `precedence_rank` exists but the schema forbids the very overlaps it exists to resolve. The CalendarDateSeeder also silently drops any second event on a date.

### G6 — No transfer/observance rules
The PDF footnote "*OBSERVED" encodes a rule ("if not a Sunday, observe on the last Sunday in October"). Nothing in `calendar_days` records transfer behavior; nothing marks a materialized date as nominal vs. observed.

### G7 — Proper numbers are not modeled
`week_number` is overloaded: the seeder uses it for "Nth Sunday after Pentecost" (2–27), while the PDF's parallel numbering is Proper 5–29 (offset by the variable date of Easter). Both systems coexist in the PDF; a single `week_number` can't carry both cleanly.

### G8 — Seed data drift vs. the PDF (verification findings)
While auditing the seeder against the source, several discrepancies surfaced:
- **Christmas Eve/Day swapped:** seeder has `The Nativity of Our Lord` = Is. 7:10–14 (PDF's Christmas *Eve* reading) and `Christmas Eve` = Is. 52:7–10 (PDF's Christmas *Day* reading). The PDF's Dec 24 = Is. 7:10–14; Dec 25 = Is. 52:7–10.
- **Epistle of Christmas Day:** seeder has `Heb. 1:1–6` without the parenthetical `(7–12)`.
- **Advent 1 Epistle:** seeder has Rom. 13:8–10; PDF is `Rom. 13:(8–10) 11–14` — the core range is 11–14 with 8–10 optional.
- **Lent 1 First Reading:** seeder has Gen. 2:7–9; PDF says `Gen. 3:1–21`.
- **Missing days:** Reformation, All Saints' Day, Thanksgiving, Ash Wednesday… (Ash Wednesday *is* seeded), but Reformation/All Saints'/Thanksgiving rows are absent from `CalendarDaySeeder` and `CalendarDateSeeder` despite being in the PDF; also missing the Maundy Thursday alternate set and all "or" alternates.
- **Baptism of Our Lord offset:** `relative_to='Epiphany', offset_days=5` is fragile — the First Sunday after Epiphany is Jan 11 in 2026, but in years where Epiphany falls on a Sunday the LSB reckoning differs. Not a schema bug; a resolver-rule question (G6-adjacent).
- **'Fería' tag** (TagSeeder) is Spanish and out of place in an English dataset.

### G9 — No data provenance / licensing
The PDF is © CPH, "Reproduced by permission". Any seeded readings carry that license. Nothing records source, edition, or permission scope.

### G10 — Minor
- `books` lacks a standard ID (`osis_id`) for interop with external lectionary/bible APIs; no `canon_order` for sorting.
- `passages.display_text` varchar(100) — fine for now, but multi-range display strings ("Acts 6:1–9; 7:2a, 51–60") can exceed 100 chars once ranges are split; keep an eye on it.
- `calendar_dates` has no `kind`/`is_observed` flag (needed by G5/G6).
- `reading_sets.name` is a display string; nothing marks which set is the default when a day has several (Maundy Thursday main vs. alt).

---

## 4. Recommendations (prioritized)

### P1 — Required to faithfully represent the lectionary

**R1. Add an `option_group` layer between reading sets and readings.**
```sql
reading_options (
  id PK,
  reading_set_id FK -> reading_sets,
  reading_type_id FK -> reading_types,   -- slot: First Reading / Epistle / Gospel
  option_index   int not null default 0, -- 0 = default option
  label          varchar(50) null,       -- e.g. 'full form', 'truncated', 'procession with palms'
)
```
Then repoint `readings`:
```sql
readings.reading_option_id FK -> reading_options  (replaces direct reading_set link)
readings.is_optional  -> readings.kind  enum('required','extension','optional')
```
- "or" alternatives = multiple `reading_options` rows sharing `reading_type_id`, `option_index` orders preference.
- The "Alternate Gospel" reading type becomes unnecessary (a migration concern, not a code one — just seed data).
- Multi-range readings (G3) are solved in the same move: `readings` rows within one option, ordered by `order_index`, are *consecutive ranges of one reading* ("1 Peter 4:12–19; 5:6–11"), while options are *either/or*. Document this distinction.

**R2. Model verse-level optionality on passages (or as structured text).**
Either (a) keep `passages` atomic and store the parenthetical structure on `readings` as `verse_options` JSON (`[{start:8,end:10,optional:true},{start:11,end:14}]`), or (b) normalize further with a `passage_segments` table (reading_id, book_id, chapter_start, verse_start, chapter_end, verse_end, is_optional, segment_index). Option (b) is queryable ("which verses are read today?") and preferred long-term; (a) is cheaper short-term. **Pick (b) if verse-level queries are planned** (e.g. highlighting, Bible-API integration).

**R3. Add `calendar_days.alt_name`** (nullable varchar 100) for "Sunday of the Passion", "Easter Day". One row, two names — avoids duplicate day-definitions and duplicate reading sets.

**R4. Fix the `calendar_dates` unique constraint.**
Replace `unique(date, church_year_id)` with `unique(date, calendar_day_id, church_year_id)` and let multiple days share a date; consumers resolve by `calendar_days.precedence_rank`. Add `calendar_dates.kind varchar(20) default 'nominal'` (`nominal` | `observed` | `transferred`) so Reformation on Oct 25 can be marked `observed` alongside the Ordinary Time Sunday.

**R5. Add transfer/observance support on `calendar_days`.**
```sql
transfer_rule varchar(30) null  -- e.g. 'OBSERVED_SUNDAY' | 'TRANSFER_TO_SUNDAY' | null
```
and document the resolution rules in the date generator (the seeders currently hardcode dates, which is fine for 2025–2026 but won't scale to B/C years).

**R6. Add `calendar_days.proper_number`** (nullable unsigned smallint, `nulls` for non-Proper days). Keep `week_number` as "Nth Sunday in/of season" — the two coexist in LSB usage. Optional: index `(cycle_id, proper_number)`.

### P2 — Data integrity and scalability

**R7. Add `reading_sets.is_default`** (bool, default true) so the Maundy Thursday "alt." set is distinguishable from the main set.

**R8. Add a `sources` (provenance) table** and FKs from `reading_sets`, `calendar_days`:
```sql
sources (id, name, publisher, copyright, license, edition_year, url, notes)
```
Record `Lutheran Service Book / Concordia Publishing House / 2006 / permission granted` per seed batch.

**R9. Add `books.osis_id` + `books.canon_order`.** OSIS IDs (Gen, Isa, Matt…) are the de-facto standard for lectionary/bible interop; `canon_order` gives stable sorting. Cheap migration, big interop win.

### P3 — Data fixes surfaced by the audit (do with or before P1)

**R10. Correct seeded readings** (see G8 list): swap Christmas Eve/Day readings; fix Lent 1 to Gen. 3:1–21; fix Advent 1 Epistle to Rom. 13:(8–10) 11–14; add `(7–12)` to Heb. 1:1–6.
**R11. Seed the missing days:** Reformation (Oct 25 observed, with `John 8:31–36 or Matt. 11:12–19`), All Saints' Day (Nov 1), Thanksgiving Day (Nov 26), plus the Maundy Thursday alternate set and the remaining "or" alternates (Advent 1, Lent 4/5, Palm Sunday, Good Friday, Easter Day).
**R12. Rename the 'Fería' tag** to 'Feria' (or drop it), and review the TagSeeder's `CalendarDay::where('name', 'like', '%Sunday after Pentecost%')` — `where('name', 'like', …)` passes 'like' as the column in Laravel; it should be `where('name', 'LIKE', $pattern)`. As written the tag-assignment loop silently matches nothing.

### P4 — ERD/doc updates

**R13. Update `docs/ERD.mmd`** with `reading_options`, `sources`, the new `calendar_days` columns, and the changed `calendar_dates` constraint once migrations land.

---

## 5. Suggested implementation order

1. Migration: `reading_options` + repoint `readings` (R1) — biggest structural change, do first while data volume is tiny.
2. Migration: `calendar_dates` constraint + `kind` (R4), `calendar_days.alt_name` / `transfer_rule` / `proper_number` (R3, R5, R6).
3. Migration: `sources` table + `books.osis_id`/`canon_order` (R8, R9).
4. Model updates + new Eloquent relations.
5. Fix seed data (R10, R11) and re-seed; add the 2025–2026 rows still missing.
6. Update `docs/ERD.mmd` (R13) and add tests: option-group resolution, multi-range rendering, observed-date collisions, precedence ordering.

---

## 6. Decision points for the team

- **Verse-level optionality:** normalize (`passage_segments` table) vs. JSON on `readings`? Depends on whether verse-exact queries are planned.
- **Dual titles:** single row + `alt_name` (recommended) vs. separate rows for "Sunday of the Passion"?
- **Keep or drop the "Alternate Gospel"/"Alternate First Reading" reading types** once option groups exist (recommended: drop, fold into option groups).
- **Scope:** is Series B/C in scope for seeding now? If yes, `proper_number` and the option-group work become urgent; if not, they can be sequenced later without blocking.

---

*Report generated from `pdftotext` extraction of the source PDF plus review of the ERD, migrations, and seeders.*
