#!/usr/bin/env python3
"""Structural validator for the IThink repository.

Purpose
-------
The project's central claim is that its procedures are verifiable. Until now the
repository had no way to verify itself: ~57 000 lines of prose, 144 algorithm
passports and hundreds of cross-references were checked only by hand. This tool
turns the mandatory requirements of

  * AGENTS.md                                         (no-simplification, traceability)
  * docs/architecture/02_ALGORITHM_SPECIFICATION.md   (mandatory passport fields, 2.1-2.11)
  * docs/architecture/01_CORE_DATA_MODEL.md           (entity and relation vocabulary)

into machine checks.

It does not prove that an algorithm is good. It proves that the documentation is
internally consistent and satisfies the project's own rules. That is the
difference between "written" and "verifiable".

Usage
-----
    python3 tools/validate.py            # human report, exit 1 on errors
    python3 tools/validate.py --json     # machine report
    python3 tools/validate.py --strict   # warnings also fail the build

Exit codes: 0 = clean (or warnings only), 1 = errors found.

Known limits
------------
* It checks presence and shape, not semantic correctness of a step.
* It does not semantically validate the unified cognitive identity, shared Working State, or single Long-Term Memory contracts; see docs/architecture/00_UNIFIED_MIND_ARCHITECTURE_CONSTITUTION.md and docs/experiments/16_REPOSITORY_UNIFIED_MIND_CONSISTENCY_AUDIT.md.\n* It cannot detect a procedure that is formally complete but practically useless.
  That is what docs/experiments/01_VALIDATION_PROTOCOL.md is for.
"""

from __future__ import annotations

import argparse
import json
import re
import sys
from dataclasses import dataclass, asdict
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
DOCS = ROOT / "docs"

# --------------------------------------------------------------------------- #
# Patterns
# --------------------------------------------------------------------------- #

PASSPORT_ID = re.compile(r"^##\s+(00[A-Z]+-A\d{2,3})\.\s*(.+?)\s*$")
# Volume files are named like 00T-2_TOPIC.md and belong to prefix 00T.
DOC_PREFIX = re.compile(r"^(00[A-Z]+)(?:-\d+)?_")
ID_REF = re.compile(r"\b00[A-Z]+-A\d{2,3}\b")
LINK = re.compile(r"\[[^\]]*\]\(([^)\s]+)(?:\s+\"[^\"]*\")?\)")
H1 = re.compile(r"^#\s+(.+?)\s*$")
H2 = re.compile(r"^##\s+")
NUM_STEP = re.compile(r"^\s*\d+\.\s+(.*)$")
APPENDIX_HEADING = re.compile(r"^#\s+(Приложение|Appendix)", re.IGNORECASE)

# An algorithm heading may carry section numbering before the ID:
#   "## 00I-A01. Title"  and  "## 17.1. 00F-A03 — Title"  are both accepted.
ALGO_HEADING = re.compile(
    r"^#{2,4}\s+(?:\d+(?:\.\d+)*\.?\s+)?(00[A-Z]+-A\d{2,3})\b"
)

# Any "**Label:**" or "### N. Label" line becomes a field label.
FIELD_LABEL = re.compile(
    r"(?:\*\*([^*\n]{2,70}?):\*\*)|(?:^#{2,4}\s*(?:\d+\.\s*)?([^\n#]{2,90}?)\s*$)",
    re.MULTILINE,
)

# Standard 02 section -> accepted label keywords (lowercase substring match).
MANDATORY_FIELDS: dict[str, tuple[str, ...]] = {
    "назначение": ("назначение",),
    "вход": ("входные данные", "вход"),
    "выход": ("выходные данные", "выход"),
    "предусловия": ("предварительные условия", "предусловия"),
    "процедура": ("пошаговая процедура", "процедура"),
    "проверка": ("проверка результата", "проверка"),
    "ошибки": ("ошибки и восстановление", "типичные ошибки", "возможная ошибка",
               "контроль ошибки", "ошибки"),
    "ограничения": ("ограничения",),
    "пример": ("пример выполнения", "пример"),
    "источники": ("научное обоснование и источники", "источники и обоснование",
                  "источники"),
    "история": ("история изменений",),
}

# Fields whose identical repetition across steps signals a filled form.
STEP_FIELDS = ("Вопрос", "Запись", "Критерий перехода", "Ошибка",
               "Возможная ошибка", "Контроль ошибки", "Восстановление")

RUNON_SEMICOLONS = 4          # >= this many ';' in one numbered step = compressed
BOILERPLATE_REPEATS = 3       # same text this many times in one file = template
STEP_TEMPLATE_REPEATS = 3     # same step field this many times in one passport

# Codes that may be downgraded to a warning when the document admits the gap.
DEBT_CODES = ("E5", "E7", "E8", "E9")

# Phrases that constitute an admission. They must appear in the document header
# or on the reported line. Without one of them the defect stays an error.
DEBT_MARKERS = (
    "не написан",       # not written yet
    "архивная копия",   # archival copy
    "не реализован",    # not implemented
    "проектируемый",    # planned / projected
    "раскрытый долг",   # disclosed debt
)


@dataclass
class Finding:
    level: str      # "error" | "warning" | "info"
    code: str
    path: str
    line: int
    message: str


class Validator:
    def __init__(self) -> None:
        self.findings: list[Finding] = []
        self.files: list[Path] = sorted(DOCS.rglob("*.md"))
        self.passport_files: list[Path] = [
            p for p in self.files if p.name.endswith("_ALGORITHM_PASSPORTS.md")
        ]
        self.passport_ids: dict[str, list[tuple[Path, int, bool]]] = {}
        self.defined_ids: set[str] = set()

    # -- helpers ---------------------------------------------------------- #

    def add(self, level: str, code: str, path: Path, line: int, message: str) -> None:
        # A disclosed gap is tracked debt, not a hidden contradiction.
        # AGENTS.md section 6 requires the corpus to admit what it has not done;
        # a document that says so must not be punished as if it hid the fact.
        if level == "error" and code in DEBT_CODES and self.declares_debt(path, line):
            level = "warning"
            message = f"раскрытый долг ({code}): " + message
            code = "D" + code[1:]
        self.findings.append(
            Finding(level, code, str(path.relative_to(ROOT)), line, message)
        )

    def declares_debt(self, path: Path, line: int) -> bool:
        """True if the document (or the exact line) states the gap openly."""
        try:
            lines = self.read(path)
        except OSError:
            return False
        head = " ".join(lines[:25]).lower()
        text = head
        if 0 < line <= len(lines):
            text += " " + lines[line - 1].lower()
        return any(marker in text for marker in DEBT_MARKERS)

    @staticmethod
    def read(path: Path) -> list[str]:
        return path.read_text(encoding="utf-8", errors="replace").splitlines()

    @staticmethod
    def split_passports(lines: list[str]) -> list[tuple[str, int, list[str]]]:
        """Return [(algorithm_id, start_line, body_lines)] outside appendices."""
        blocks: list[tuple[str, int, list[str]]] = []
        current: tuple[str, int, list[str]] | None = None
        in_appendix = False
        for i, line in enumerate(lines, 1):
            if H1.match(line) and APPENDIX_HEADING.match(line):
                in_appendix = True
            if in_appendix:
                continue
            m = PASSPORT_ID.match(line)
            if m:
                if current:
                    blocks.append(current)
                current = (m.group(1), i, [])
            elif current is not None:
                current[2].append(line)
        if current:
            blocks.append(current)
        return blocks

    # -- checks ----------------------------------------------------------- #

    def check_passport_headings(self) -> None:
        """E1/E2: well-formed and unique algorithm IDs."""
        for path in self.passport_files:
            lines = self.read(path)
            in_appendix = False
            for i, line in enumerate(lines, 1):
                if H1.match(line) and APPENDIX_HEADING.match(line):
                    in_appendix = True
                m = PASSPORT_ID.match(line)
                if m:
                    aid = m.group(1)
                    self.passport_ids.setdefault(aid, []).append((path, i, in_appendix))
                    self.defined_ids.add(aid)
                elif line.startswith("## 00") and "-A" in line:
                    self.add("error", "E2", path, i,
                             f"algorithm heading does not match '## 00X-A##. Title': {line!r}")

        for aid, occurrences in self.passport_ids.items():
            real = [o for o in occurrences if not o[2]]
            if len(real) > 1:
                where = ", ".join(f"{p.name}:{ln}" for p, ln, _ in real)
                self.add("error", "E1", real[0][0], real[0][1],
                         f"duplicate algorithm ID {aid}: {where}")
            if not real:
                self.add("info", "I1", occurrences[0][0], occurrences[0][1],
                         f"{aid} appears only inside an appendix")

    def check_mandatory_fields(self) -> None:
        """E3: every passport carries all sections required by standard 02."""
        for path in self.passport_files:
            lines = self.read(path)
            # Group identical deficiencies to keep the report readable.
            missing_groups: dict[tuple[str, ...], list[str]] = {}
            for aid, start, body in self.split_passports(lines):
                labels = {
                    (a or b).strip().lower()
                    for a, b in FIELD_LABEL.findall("\n".join(body))
                    if (a or b)
                }
                missing = tuple(
                    name for name, keywords in MANDATORY_FIELDS.items()
                    if not any(any(k in label for k in keywords) for label in labels)
                )
                if missing:
                    missing_groups.setdefault(missing, []).append(aid)

            for missing, ids in missing_groups.items():
                if len(ids) >= 3:
                    self.add("error", "E3", path, 1,
                             f"{len(ids)} of {sum(len(v) for v in missing_groups.values())} "
                             f"passports ({ids[0]}–{ids[-1]}) lack: {', '.join(missing)}")
                else:
                    for aid in ids:
                        self.add("error", "E3", path, 1,
                                 f"{aid} lacks: {', '.join(missing)}")

    def check_step_templates(self) -> None:
        """W1: step fields repeated verbatim inside one passport = filled form."""
        for path in self.passport_files:
            lines = self.read(path)
            affected: list[str] = []
            fields_hit: set[str] = set()
            for aid, start, body in self.split_passports(lines):
                text = "\n".join(body)
                hit = False
                for field in STEP_FIELDS:
                    pattern = re.compile(
                        rf"^\s*-?\s*\*\*{field}:\*\*\s*(.+)$", re.MULTILINE
                    )
                    bodies = [b.strip() for b in pattern.findall(text)]
                    if len(bodies) < STEP_TEMPLATE_REPEATS:
                        continue
                    if len(set(bodies)) == 1:
                        fields_hit.add(field)
                        hit = True
                if hit:
                    affected.append(aid)

            if affected:
                self.add("warning", "W1", path, 1,
                         f"{len(affected)} of "
                         f"{len(self.split_passports(lines))} passports "
                         f"({affected[0]}–{affected[-1]}) repeat the same "
                         f"{'/'.join(sorted(fields_hit))} text in every step: "
                         f"the field exists in form but does not specify the algorithm")

    def check_boilerplate(self) -> None:
        """W2: identical top-level field across many passports in one file."""
        for path in self.passport_files:
            lines = self.read(path)
            for label in ("Применять", "Не применять", "Предварительные условия"):
                pattern = re.compile(rf"^\s*-?\s*\*\*{label}:\*\*\s*(.+)$")
                seen: dict[str, list[int]] = {}
                for i, line in enumerate(lines, 1):
                    m = pattern.match(line)
                    if m:
                        seen.setdefault(m.group(1).strip(), []).append(i)
                for text, locs in seen.items():
                    if len(locs) >= BOILERPLATE_REPEATS:
                        snippet = text[:90] + ("…" if len(text) > 90 else "")
                        self.add("warning", "W2", path, locs[0],
                                 f"'{label}' is identical in {len(locs)} passports "
                                 f"(lines {locs[0]}–{locs[-1]}): «{snippet}»")

    def check_runon_steps(self) -> None:
        """W3: standard 02 2.6 wants one observable action per step."""
        for path in self.passport_files:
            lines = self.read(path)
            in_procedure = False
            hits = 0
            for i, line in enumerate(lines, 1):
                if re.match(r"^###?\s*\d*\.?\s*(Пошаговая )?[Пп]роцедура", line):
                    in_procedure = True
                    continue
                if in_procedure and H2.match(line):
                    in_procedure = False
                if not in_procedure:
                    continue
                m = NUM_STEP.match(line)
                if m and m.group(1).count(";") >= RUNON_SEMICOLONS:
                    hits += 1
                    if hits <= 2:
                        n = m.group(1).count(";") + 1
                        self.add("warning", "W3", path, i,
                                 f"step packs ~{n} actions into one line; standard 02 2.6 "
                                 f"requires separate action/question/record/transition/error/recovery")
            if hits > 2:
                self.add("warning", "W3", path, 1,
                         f"... and {hits - 2} more compressed step(s) in this file")

    def check_links(self) -> None:
        """E4: every relative markdown link resolves."""
        for path in self.files:
            lines = self.read(path)
            in_fence = False
            for i, line in enumerate(lines, 1):
                if line.strip().startswith("```"):
                    in_fence = not in_fence
                    continue
                if in_fence:
                    continue
                for target in LINK.findall(line):
                    if re.match(r"^(https?:|mailto:|#)", target):
                        continue
                    clean = target.split("#", 1)[0]
                    if not clean:
                        continue
                    if not (path.parent / clean).resolve().exists():
                        self.add("error", "E4", path, i, f"broken link target: {target}")

    def check_document_prefixes(self) -> None:
        """E5: a numeric prefix may be shared only by disjoint ID ranges.

        Two documents may belong to one module and carry volumes (00T: A01-A40
        and A41-A52). That is legal only while their algorithm ranges do not
        intersect. A shared prefix whose ranges overlap means two different
        procedures answer to the same ID, which is the defect this check
        exists for.
        """
        bare = re.compile(r"^#{2,4}\s+A(\d{2,3})\.")
        by_prefix: dict[str, list[tuple[Path, set[int]]]] = {}
        bare_by_doc: dict[Path, tuple[str, list[int]]] = {}

        for path in self.files:
            if path.parent.name != "architecture":
                continue
            if path.name.endswith("_ALGORITHM_PASSPORTS.md"):
                continue
            m = DOC_PREFIX.match(path.name)
            if not m:
                continue
            prefix = m.group(1)
            ids: set[int] = set()
            local_ids: list[int] = []
            for line in self.read(path):
                h = ALGO_HEADING.match(line)
                if h and h.group(1).startswith(prefix + "-A"):
                    ids.add(int(h.group(1).rsplit("-A", 1)[1]))
                elif (bm := bare.match(line)):
                    local_ids.append(int(bm.group(1)))
            by_prefix.setdefault(prefix, []).append((path, ids))
            if local_ids:
                bare_by_doc[path] = (prefix, local_ids)

        for prefix, docs in by_prefix.items():
            if len(docs) < 2:
                continue
            pairs: list[tuple[Path, Path, list[int]]] = []
            involved: list[Path] = []
            for i in range(len(docs)):
                for j in range(i + 1, len(docs)):
                    (pa, ia), (pb, ib) = docs[i], docs[j]
                    shared = sorted(ia & ib)
                    if not shared:
                        continue
                    pairs.append((pa, pb, shared))
                    for p in (pa, pb):
                        if p not in involved:
                            involved.append(p)
            if not pairs:
                continue
            lo = min(s[0] for _, _, s in pairs)
            hi = max(s[-1] for _, _, s in pairs)
            names = ", ".join(p.name for p in involved)
            self.add("error", "E5", involved[0], 1,
                     f"prefix {prefix} is shared by {len(involved)} documents "
                     f"({names}) and their ranges overlap on "
                     f"{prefix}-A{lo:02d}–A{hi:02d}; two different procedures "
                     f"cannot answer to the same ID")

        # W7: bare local IDs that cannot be prefixed automatically because the
        # resulting global ID is already defined by another document. A shared
        # prefix alone is not a defect: volumes of one module may own disjoint
        # ranges. Only a real collision blocks the mechanical repair.
        for path, (prefix, local_ids) in bare_by_doc.items():
            others: set[int] = set()
            for other, ids2 in by_prefix.get(prefix, []):
                if other != path:
                    others |= ids2
            clashes = sorted({n for n in local_ids} & others)
            if not clashes:
                continue
            span = (f"{prefix}-A{clashes[0]:02d}" if len(clashes) == 1
                    else f"{prefix}-A{clashes[0]:02d}–A{clashes[-1]:02d}")
            self.add("warning", "W7", path, 1,
                     f"{len(local_ids)} algorithm heading(s) use a local ID "
                     f"(### A##.) and {len(clashes)} of them ({span}) are already "
                     f"defined by another document, so automatic prefixing would "
                     f"create a duplicate; the document needs its own number or an "
                     f"explicit volume rule, which is an owner decision")

    def check_document_headers(self) -> None:
        """E6: architecture documents must declare version and status."""
        for path in self.files:
            if path.parent.name != "architecture":
                continue
            head = "\n".join(self.read(path)[:20])
            has_version = "**Версия" in head or re.search(r"верси[яи]\s*:?\s*\d", head, re.I)
            has_status = "**Статус" in head or re.search(r"статус\s*:", head, re.I)
            missing = []
            if not has_version:
                missing.append("version")
            if not has_status:
                missing.append("status")
            if missing:
                self.add("error", "E6", path, 1,
                         f"document header declares no {' and no '.join(missing)}")

    def check_duplicate_definitions(self) -> None:
        """E7: an algorithm ID must be defined in exactly one document."""
        defined: dict[str, list[tuple[Path, int]]] = {}
        for path in self.files:
            if path.parent.name != "architecture":
                continue  # audits and reports cite IDs, they do not define them
            for i, line in enumerate(self.read(path), 1):
                m = ALGO_HEADING.match(line)
                if m:
                    defined.setdefault(m.group(1), []).append((path, i))

        # Group collisions by the set of documents involved, not per ID.
        collisions: dict[tuple[str, ...], list[str]] = {}
        for aid, where in sorted(defined.items()):
            files = tuple(sorted({p.name for p, _ in where}))
            if len(files) > 1:
                collisions.setdefault(files, []).append(aid)

        for files, ids in collisions.items():
            # A main specification and its own passport set legitimately share IDs.
            passports = [f for f in files if f.endswith("_ALGORITHM_PASSPORTS.md")]
            prefixes = {m.group(1) for f in files if (m := DOC_PREFIX.match(f))}
            if len(files) == 2 and len(passports) == 1 and len(prefixes) == 1:
                continue

            path, line = defined[ids[0]][0]
            self.add("error", "E7", path, line,
                     f"{len(ids)} algorithm ID(s) ({ids[0]}–{ids[-1]}) are defined "
                     f"in {len(files)} documents with different content: "
                     f"{', '.join(files)}")

    def check_declared_ranges(self) -> None:
        """E8: a range announced in prose must actually contain definitions."""
        heading = re.compile(r"^#{2,4}\s+(?:\d+(?:\.\d+)*\.?\s+)?00[A-Z]+-A(\d{2,3})\b")
        range_re = re.compile(r"(00[A-Z]+)-A(\d{2,3})\s*[–—-]\s*(?:00[A-Z]+-)?A(\d{2,3})\b")

        # A volume may announce a range that is defined in a sibling volume of
        # the same module (00AP announces 00AP-2's A71-A105). Definitions
        # anywhere in the corpus satisfy the announcement.
        self.collect_defined_ids()

        for path in self.files:
            if path.parent.name != "architecture":
                continue
            own = DOC_PREFIX.match(path.name)
            own_prefix = own.group(1) if own else None

            lines = self.read(path)
            defined = {
                int(m.group(1))
                for line in lines
                if (m := heading.match(line))
            }

            # A volume header often declares its range without the module
            # prefix ("**Диапазон:** A71–A90"). Such a range belongs to the
            # document's own prefix and must be verified like a prefixed one;
            # otherwise a volume may announce algorithms it never defines.
            header_field = re.compile(
                r"\*\*(?:Диапазон|Идентификаторы):?\*\*:?(.*)$"
            )
            bare_range = re.compile(
                r"(?<![\w-])A(\d{2,3})\s*[–—-]\s*(?:A)?(\d{2,3})\b"
            )

            debt_ranges: list[tuple[int, int, int]] = []
            checked: set[tuple[int, int]] = set()
            for i, line in enumerate(lines, 1):
                ranges: list[tuple[str, int, int]] = [
                    (m.group(1), int(m.group(2)), int(m.group(3)))
                    for m in range_re.finditer(line)
                ]
                if i <= 25 and own_prefix:
                    field = header_field.search(line)
                    if field:
                        ranges += [
                            (own_prefix, int(m.group(1)), int(m.group(2)))
                            for m in bare_range.finditer(field.group(1))
                        ]
                for ref_prefix, lo, hi in ranges:
                    if ref_prefix != own_prefix or lo < 1:
                        continue
                    if lo > hi:
                        lo, hi = hi, lo
                    if (lo, hi) in checked:
                        continue
                    checked.add((lo, hi))
                    missing = [
                        n for n in range(lo, hi + 1)
                        if n not in defined and f"{ref_prefix}-A{n:02d}" not in self.defined_ids
                    ]
                    if not missing:
                        continue
                    # A line that says the range is not written announces a
                    # gap; collect it and report one disclosed debt per file.
                    if any(marker in line.lower() for marker in DEBT_MARKERS):
                        debt_ranges.append((i, lo, hi))
                        continue
                    if len(missing) == (hi - lo + 1):
                        self.add("error", "E8", path, i,
                                 f"announced range {ref_prefix}-A{lo:02d}–A{hi:02d} "
                                 f"has no definitions at all in this document")
                    else:
                        self.add("warning", "W6", path, i,
                                 f"range {ref_prefix}-A{lo:02d}–A{hi:02d} has "
                                 f"{len(missing)} undefined ID(s), first "
                                 f"{ref_prefix}-A{missing[0]:02d}")

            if debt_ranges:
                i, lo, hi = debt_ranges[0]
                self.add("error", "E8", path, i,
                         f"announced range {own_prefix}-A{lo:02d}–A{hi:02d} "
                         f"has no definitions at all in this document")


    def collect_defined_ids(self) -> None:
        """An ID counts as defined only if it heads an algorithm section.

        A prose heading such as "## 5. Алгоритмы продолжения 00T: A41–A52"
        mentions an ID but does not define it. Treating it as a definition
        would silently hide missing algorithms, so only headings that match
        ALGO_HEADING are counted.
        """
        self.defined_ids = set()
        for path in self.files:
            if path.parent.name != "architecture":
                continue
            for line in self.read(path):
                m = ALGO_HEADING.match(line)
                if m:
                    self.defined_ids.add(m.group(1))

    def check_references(self) -> None:
        """W4: an algorithm reference must point at something that exists."""
        self.collect_defined_ids()

        unresolved: dict[str, list[tuple[Path, int]]] = {}
        for path in self.files:
            # Audit reports quote missing IDs in order to describe the defect;
            # they are not normative references to a procedure.
            if "experiments" in path.parts:
                continue
            lines = self.read(path)
            in_fence = False
            for i, line in enumerate(lines, 1):
                if line.strip().startswith("```"):
                    in_fence = not in_fence
                    continue
                if in_fence:
                    continue
                # A line that says the range is not written refers to a
                # disclosed gap, not to an existing procedure.
                if any(marker in line.lower() for marker in DEBT_MARKERS):
                    continue
                for ref in ID_REF.findall(line):
                    if ref not in self.defined_ids:
                        unresolved.setdefault(ref, []).append((path, i))

        # Group by document prefix so one missing volume is one finding.
        by_prefix: dict[str, list[str]] = {}
        for ref in unresolved:
            by_prefix.setdefault(ref.split("-")[0], []).append(ref)
        for prefix, refs in sorted(by_prefix.items()):
            refs.sort()
            path, line = unresolved[refs[0]][0]
            span = f"{refs[0]}–{refs[-1]}" if len(refs) > 1 else refs[0]
            self.add("warning", "W4", path, line,
                     f"{len(refs)} reference(s) to undefined algorithm ID(s) "
                     f"{span} (prefix {prefix})")

    def check_route_edges(self) -> None:
        """E10: every node of a declared route must be a defined algorithm.

        A route such as "A41 → A42 → A43" is the only place where the corpus
        states how procedures hand work to each other. If a node is not defined,
        the route orders the reader to execute a procedure that does not exist.
        The check resolves bare IDs against the volume prefix (00T-2 is 00T), so
        a route in 00T-2 may legitimately use A55 and A61.
        """
        self.collect_defined_ids()
        chain = re.compile(
            r"(?:00[A-Z]+-)?A\d{2,3}(?!\d)"
            r"(?:\s*→\s*(?:00[A-Z]+-)?A\d{2,3}(?!\d))+"
        )
        node = re.compile(r"(?:00[A-Z]+-)?A\d{2,3}(?!\d)")
        overlong = re.compile(r"(?:00[A-Z]+-)?A\d{4,}(?!\d)")

        for path in self.files:
            if path.parent.name != "architecture":
                continue
            if path.name.endswith("_ALGORITHM_PASSPORTS.md"):
                continue
            m = DOC_PREFIX.match(path.name)
            if not m:
                continue
            prefix = m.group(1)
            reported: set[str] = set()
            for i, line in enumerate(self.read(path), 1):
                if "→" not in line:
                    continue
                for bad in overlong.findall(line):
                    self.add("error", "E10", path, i,
                             f"route chain contains '{bad}', which is not a "
                             f"valid algorithm ID form (two or three digits)")
                for ch in chain.findall(line):
                    for raw in node.findall(ch):
                        if raw.startswith("00"):
                            aid = raw
                        else:
                            aid = f"{prefix}-A{int(raw[1:]):02d}"
                        if aid in self.defined_ids or aid in reported:
                            continue
                        reported.add(aid)
                        self.add("error", "E10", path, i,
                                 f"route chain '{ch}' uses {aid}, which no "
                                 f"document defines; the route orders an "
                                 f"execution of a non-existent procedure")

    def check_maturity_declared(self) -> None:
        """W5: standard 02 5 requires an explicit maturity level."""
        for path in self.passport_files:
            text = "\n".join(self.read(path)[:30]).lower()
            if "независимые исполнения" not in text and "зрелост" not in text:
                self.add("warning", "W5", path, 1,
                         "passport set does not declare a maturity level "
                         "(standard 02 section 5)")

    def check_duplicate_documents(self) -> None:
        """E9: a document that is a copy of another does not add content."""
        import itertools

        def shingles(path: Path, k: int = 8) -> set[tuple[str, ...]]:
            words = re.sub(r"\s+", " ", path.read_text(
                encoding="utf-8", errors="replace")).split()
            return {tuple(words[i:i + k]) for i in range(max(0, len(words) - k))}

        arch = [p for p in self.files if p.parent.name == "architecture"]
        sets = {p: shingles(p) for p in arch}
        reported: set[Path] = set()
        for a, b in itertools.combinations(arch, 2):
            A, B = sets[a], sets[b]
            if not A or not B or a in reported:
                continue
            jaccard = len(A & B) / len(A | B)
            if jaccard >= 0.5:
                reported.add(a)
                self.add("error", "E9", a, 1,
                         f"document is a {jaccard:.0%} textual duplicate of "
                         f"{b.name}; a copy adds no algorithms, so any range it "
                         f"announces elsewhere is unbacked")

    # -- driver ----------------------------------------------------------- #

    def run(self) -> None:
        self.check_passport_headings()
        self.check_mandatory_fields()
        self.check_step_templates()
        self.check_boilerplate()
        self.check_runon_steps()
        self.check_links()
        self.check_document_prefixes()
        self.check_document_headers()
        self.check_duplicate_definitions()
        self.check_declared_ranges()
        self.check_route_edges()
        self.check_references()
        self.check_maturity_declared()
        self.check_duplicate_documents()


def report_human(findings: list[Finding]) -> None:
    order = {"error": 0, "warning": 1, "info": 2}
    findings = sorted(findings, key=lambda f: (order[f.level], f.code, f.path, f.line))
    groups = {
        "ERROR": [f for f in findings if f.level == "error"],
        "WARNING": [f for f in findings if f.level == "warning"],
        "NOTE": [f for f in findings if f.level == "info"],
    }

    print(f"IThink structural validation — {len(groups['ERROR'])} error(s), "
          f"{len(groups['WARNING'])} warning(s), {len(groups['NOTE'])} note(s)\n")
    for level, group in groups.items():
        if not group:
            continue
        print(f"--- {level} ({len(group)}) ---")
        for f in group:
            print(f"[{f.code}] {f.path}:{f.line}")
            print(f"        {f.message}")
        print()


def plan_prefix_fix(v: "Validator") -> list[tuple[Path, int, str, str]]:
    """Plan safe repairs: '### A07. Title' -> '### 00X-A07. Title'.

    Only documents whose filename carries a numeric prefix are touched, and a
    heading is skipped if the resulting ID already exists elsewhere. Nothing is
    deleted or reworded; only the ID prefix is added.
    """
    existing: set[str] = set(v.defined_ids)
    bare = re.compile(r"^(#{2,4}\s+)A(\d{2,3})(\.\s*)")
    plan: list[tuple[Path, int, str, str]] = []
    claimed: set[str] = set()

    for path in v.files:
        if path.parent.name != "architecture":
            continue
        m = DOC_PREFIX.match(path.name)
        if not m:
            continue
        prefix = m.group(1)
        for i, line in enumerate(v.read(path), 1):
            bm = bare.match(line)
            if not bm:
                continue
            new_id = f"{prefix}-A{bm.group(2)}"
            if new_id in existing or new_id in claimed:
                continue
            claimed.add(new_id)
            plan.append((path, i, line, f"{bm.group(1)}{new_id}{bm.group(3)}"
                                           f"{line[bm.end():]}"))
    return plan


def apply_prefix_fix(plan: list[tuple[Path, int, str, str]]) -> None:
    by_file: dict[Path, dict[int, str]] = {}
    for path, line_no, _, new in plan:
        by_file.setdefault(path, {})[line_no] = new
    for path, edits in by_file.items():
        lines = path.read_text(encoding="utf-8").splitlines(keepends=True)
        for line_no, new in edits.items():
            ending = "\n" if lines[line_no - 1].endswith("\n") else ""
            lines[line_no - 1] = new + ending
        path.write_text("".join(lines), encoding="utf-8")


def main() -> int:
    parser = argparse.ArgumentParser(description="IThink structural validator")
    parser.add_argument("--json", action="store_true", help="machine-readable output")
    parser.add_argument("--strict", action="store_true", help="warnings also fail")
    parser.add_argument("--fix", action="store_true",
                        help="plan additive ID-prefix repairs for bare '### A##.' headings")
    parser.add_argument("--apply", action="store_true",
                        help="write the repairs planned by --fix")
    args = parser.parse_args()

    v = Validator()
    v.run()

    if args.fix:
        plan = plan_prefix_fix(v)
        files = {p for p, *_ in plan}
        print(f"ID-prefix repair plan: {len(plan)} heading(s) in {len(files)} file(s)\n")
        for path, line_no, old, new in plan[:20]:
            print(f"{path.relative_to(ROOT)}:{line_no}")
            print(f"   - {old.strip()}")
            print(f"   + {new.strip()}")
        if len(plan) > 20:
            print(f"... and {len(plan) - 20} more")
        if args.apply:
            apply_prefix_fix(plan)
            print(f"\nApplied {len(plan)} repair(s). Re-run without --fix to verify.")
        else:
            print("\nDry run. Pass --fix --apply to write.")
        return 0

    errors = sum(1 for f in v.findings if f.level == "error")
    warnings = sum(1 for f in v.findings if f.level == "warning")

    if args.json:
        print(json.dumps(
            {"errors": errors, "warnings": warnings,
             "findings": [asdict(f) for f in v.findings]},
            ensure_ascii=False, indent=2,
        ))
    else:
        report_human(v.findings)

    return 1 if errors or (args.strict and warnings) else 0


if __name__ == "__main__":
    sys.exit(main())
