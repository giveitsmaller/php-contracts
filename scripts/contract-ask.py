#!/usr/bin/env python3
"""contract-ask.py: answers questions about the contract from the package's own files.

Questions: ops; op NAME; file-types OP; chain OP; limits OP; needs OP REPO.
Reads only the files this package ships. Standard library only; Python 3.8 or later.
Exit 0 answered. Exit 1 unknown question, unknown operation or wrong argument count.
Exit 2 a package file could not be read or has an unexpected shape.
"""

from __future__ import annotations

import json
import sys
from pathlib import Path

PACKAGE_ROOT = Path(__file__).resolve().parent.parent
AVAILABILITY = "availability/availability.json"
CAPABILITIES = "operation-capabilities/operation-capabilities.json"
CHAINS = "chains/operation-chains.json"
LADDER = "schemas/availability-ladder.yaml"

REGEN_NEXT = "next: make regen in compression_contracts, or reinstall the package"
LIMIT_BASIS_NOTE = "absent means NOT ADVERTISED, not unlimited (schemas/FORMAT.md)"
NOT_IN_CONTRACT = (
    "not in the contract yet: which of these facts {repo} reads, and the per-operation "
    "facts consumers still copy by hand (phase 3, card RqUIjD5Q)."
)
MIB = 1024 ** 2
GIB = 1024 ** 3

USAGE_HEAD = "usage: contract-ask.py [--json] QUESTION [ARG ...]"
USAGE_TAIL = 'make: make contract/ask Q="<question>"   (--json for scripts)'


class CannotAsk(Exception):
    """A package file could not be read or had an unexpected shape."""

    def __init__(self, rel, problem):
        super().__init__("{} {}".format(rel, problem))


class UnknownOperation(Exception):
    """The operation name is not in the contract."""

    def __init__(self, name, valid):
        super().__init__(name)
        self.name = name
        self.valid = valid


def read_text(root, rel):
    try:
        return (root / rel).read_text(encoding="utf-8")
    except (OSError, UnicodeDecodeError) as exc:
        raise CannotAsk(rel, "cannot be read: {}".format(exc))


def parse_ladder(text, rel):
    """Reads the two shapes the ladder file uses: a `ladder:` list of one-word items and a
    `default_availability:` scalar. Any other line under `ladder:` refuses."""
    order = []
    default = None
    section = None
    ladder_line = default_line = None
    for number, raw in enumerate(text.splitlines(), 1):
        line = raw.partition("#")[0].rstrip()
        if not line.strip():
            continue
        if not line[0].isspace():
            key, colon, value = line.partition(":")
            if not colon:
                raise CannotAsk(rel, "line {} is not a key: value line".format(number))
            section = key.strip()
            value = value.strip()
            if section == "ladder":
                ladder_line = number
            if section == "ladder" and value:
                raise CannotAsk(rel, "line {}: ladder takes a list, not a value".format(number))
            if section == "default_availability":
                if not value:
                    raise CannotAsk(rel, "line {}: default_availability has no value".format(number))
                default = value
                default_line = number
            continue
        if section != "ladder":
            continue
        item = line.strip()
        word = item[2:].strip() if item.startswith("- ") else ""
        if not word or " " in word:
            raise CannotAsk(rel, "line {}: a ladder item is '- word'".format(number))
        order.append(word)
    where = "line {}: ".format(ladder_line) if ladder_line else ""
    if not order:
        raise CannotAsk(rel, where + "the ladder declares no order")
    if default is None:
        raise CannotAsk(rel, where + "the file declares no default_availability")
    if default not in order:
        raise CannotAsk(rel, "line {}: default_availability {} is not on the ladder".format(default_line, default))
    return tuple(order), default


def read_ladder(root=PACKAGE_ROOT):
    return parse_ladder(read_text(root, LADDER), LADDER)


def _value_text(key, value):
    if value is None:
        return "absent"
    if isinstance(value, bool) or not isinstance(value, int):
        return str(value)
    if key.endswith("_bytes"):
        if value >= GIB:
            return "{} B = {:.1f} GiB".format(value, value / GIB)
        return "{} B = {:.1f} MiB".format(value, value / MIB)
    return str(value)


def _is_limit_key(key):
    return key.startswith("max_") or key == "input_size_bound"


class Package:
    """Reads each shipped file once per process and records the files an answer used."""

    def __init__(self, root):
        self.root = root
        self.sources = []
        self._cache = {}
        self._ladder = None

    def _note(self, rel):
        if rel not in self.sources:
            self.sources.append(rel)

    def json(self, rel):
        self._note(rel)
        if rel not in self._cache:
            try:
                data = json.loads(read_text(self.root, rel))
            except ValueError:
                raise CannotAsk(rel, "is not valid JSON")
            if not isinstance(data, dict):
                raise CannotAsk(rel, "has no top-level object")
            self._cache[rel] = data
        return self._cache[rel]

    def ladder(self):
        self._note(LADDER)
        if self._ladder is None:
            self._ladder = read_ladder(self.root)
        return self._ladder

    def compose(self, *values):
        """The most cautious of the values that are set; none set takes the default."""
        present = [value for value in values if value is not None]
        order, default = self.ladder()
        if not present:
            return default
        rank = {value: index for index, value in enumerate(order)}
        return min(present, key=lambda value: (rank.get(value, -1), str(value)))

    def operation_names(self):
        return list(self.json(CAPABILITIES)["operations"])

    def cap(self, op):
        return self.json(CAPABILITIES)["operations"][op]

    def avail_op(self, op):
        return self.json(AVAILABILITY)["operations"][op]


def _check_operation(pkg, name):
    names = pkg.operation_names()
    if name not in names:
        raise UnknownOperation(name, names)


def _produces_text(produces):
    parts = [key if value is True else "{}={}".format(key, value) for key, value in produces.items()]
    return ", ".join(parts) or "none"


def _operation_summary(pkg, op):
    cap = pkg.cap(op)
    avail = pkg.avail_op(op)
    op_av = pkg.compose(cap.get("availability"))
    description_lines = str(avail.get("description", "")).strip().splitlines()
    description = description_lines[0] if description_lines else ""

    inp = cap.get("input", {})
    cards = avail.get("per_role_cardinality", {})
    roles = inp.get("roles", [])
    input_text = "input {}".format(inp.get("model"))
    if "min" in inp and "max" in inp:
        input_text += " {}..{}".format(inp["min"], inp["max"])
    if roles:
        input_text += "; roles " + ", ".join(
            "{} {}..{}".format(role, cards[role]["min"], cards[role]["max"]) for role in roles
        )

    groups = avail.get("mime_groups", {})
    features = avail.get("features", {})
    group_av = {name: pkg.compose(op_av, group.get("availability")) for name, group in groups.items()}
    feature_av = {name: pkg.compose(op_av, feature.get("availability")) for name, feature in features.items()}
    counts = {key: len(value) for key, value in sorted(cap.items()) if key != "accepts" and isinstance(value, list)}
    accepts = cap.get("accepts", [])
    produces = cap.get("produces", {})
    sole = cap.get("sole_op")

    answer = {
        "operation": op,
        "availability": op_av,
        "description": description,
        "input": {"model": inp.get("model"), "roles": {role: cards[role] for role in roles}},
        "accepts": accepts,
        "produces": produces,
        "sole_op": sole,
        "groups": group_av,
        "features": feature_av,
        "counts": counts,
    }
    lines = ["availability {}".format(op_av)]
    if description:
        lines.append(description)
    lines.append(input_text)
    lines.append("accepts " + (", ".join(accepts) or "none"))
    lines.append("output " + _produces_text(produces))
    lines.append("sole_op: " + json.dumps(sole))
    lines += ["group {} {}".format(name, av) for name, av in group_av.items()]
    lines += ["feature {} {}".format(name, av) for name, av in feature_av.items()]
    lines.append("capability lists: " + (", ".join("{} {}".format(k, n) for k, n in counts.items()) or "none"))
    lines.append("next: file-types {op}, limits {op}, chain {op}".format(op=op))
    return answer, lines


def ask_ops(pkg):
    rows = []
    lines = []
    for op in pkg.operation_names():
        cap = pkg.cap(op)
        av = pkg.compose(cap.get("availability"))
        model = cap.get("input", {}).get("model")
        sole = cap.get("sole_op")
        rows.append({"operation": op, "availability": av, "input": model, "sole_op": sole})
        lines.append("{} {} input {} sole_op {}".format(op, av, model, json.dumps(sole)))
    return {"operations": rows}, lines


def ask_op(pkg, op):
    return _operation_summary(pkg, op)


def ask_needs(pkg, op, repo):
    summary, summary_lines = _operation_summary(pkg, op)
    not_in = NOT_IN_CONTRACT.format(repo=repo)
    lines = [not_in, "what the package holds for {} today:".format(op)]
    lines += ["  " + line for line in summary_lines]
    return {"repository": repo, "not_in_contract_yet": not_in, "holds": summary}, lines


def ask_file_types(pkg, op):
    cap = pkg.cap(op)
    op_av = cap.get("availability")
    groups = pkg.avail_op(op).get("mime_groups", {})
    header = "availability composes operation, then group: the most cautious value wins; an absent value inherits."
    if not groups:
        accepts = cap.get("accepts", [])
        return {"operation": op, "groups": []}, [header, "no mime_groups; accepts: " + ", ".join(accepts)]
    rows = []
    lines = [header]
    for name, group in groups.items():
        av = pkg.compose(op_av, group.get("availability"))
        tier = group.get("required_tier")
        mimes = group.get("mimes", [])
        rows.append({"group": name, "availability": av, "required_tier": tier, "mimes": mimes})
        line = "{} {}".format(name, av)
        if tier:
            line += " tier {}".format(tier)
        lines.append(line + " mimes " + ", ".join(mimes))
    return {"operation": op, "groups": rows}, lines


def _feed_text(feed, output_mime):
    target = feed["operation"]
    if feed.get("mime_group") is not None:
        target = "{}.{}".format(feed["operation"], feed["mime_group"])
    text = "{} {}".format(target, feed["availability"])
    if feed.get("input_mime") != output_mime:
        text += " (input {})".format(feed["input_mime"])
    return text


def ask_chain(pkg, op):
    avail_ops = pkg.json(AVAILABILITY)["operations"]
    if op not in avail_ops:
        raise UnknownOperation(op, pkg.operation_names())
    chain = pkg.json(CHAINS)
    rows = [row for row in chain["rows"] if row["operation"] == op]
    columns = {column["operation"] for column in chain["columns"]}
    no_column = sorted(name for name in avail_ops if name not in columns)
    lines = []
    for row in rows:
        head = "{} -> {} ({}):".format(row["label"], row["output_mime"], row["availability"])
        feeds = row.get("feeds", [])
        if feeds:
            lines.append(head + " " + ", ".join(_feed_text(feed, row["output_mime"]) for feed in feeds))
        elif row.get("terminal_only"):
            lines.append(head + " terminal-only")
        else:
            lines.append(head + " feeds nothing")
    lines.append("operations with no column in the matrix: " + (", ".join(no_column) or "none"))
    return {"operation": op, "rows": rows, "no_column": no_column}, lines


def _entry(group, cls, tier, key, value, basis):
    return {"group": group, "class": cls, "tier": tier, "key": key, "value": value, "basis": basis}


def _entry_line(entry):
    prefix = "tier {}: ".format(entry["tier"]) if entry["tier"] else ""
    value = _value_text(entry["key"], entry["value"])
    return "{}{} {} ({})".format(prefix, entry["key"], value, entry["basis"] or "no ceiling_basis")


def _group_entries(name, group):
    basis = group.get("ceiling_basis", {})
    keys = [key for key in group if _is_limit_key(key)]
    keys += [key for key in basis if key not in keys and not key.startswith("per_tier.")]
    return [_entry(name, None, None, key, group.get(key), basis.get(key)) for key in keys]


def _class_entries(group_name, cls_name, cls):
    basis = cls.get("ceiling_basis", {})
    constraints = cls.get("constraints", {})
    tiers = cls.get("per_tier_constraints", {})
    entries = [_entry(group_name, cls_name, None, key, value, basis.get(key)) for key, value in constraints.items()]
    entries += [
        _entry(group_name, cls_name, None, key, None, basis[key])
        for key in basis
        if not key.startswith("per_tier.") and key not in constraints
    ]
    for tier, values in tiers.items():
        for key, value in values.items():
            entries.append(_entry(group_name, cls_name, tier, key, value, basis.get("per_tier.{}.{}".format(tier, key))))
    for key in basis:
        if not key.startswith("per_tier."):
            continue
        tier, _, tier_key = key[len("per_tier."):].partition(".")
        if tier_key not in tiers.get(tier, {}):
            entries.append(_entry(group_name, cls_name, tier, tier_key, None, basis[key]))
    return entries


def ask_limits(pkg, op):
    op_av = pkg.cap(op).get("availability")
    groups = pkg.avail_op(op).get("mime_groups", {})
    lines = [LIMIT_BASIS_NOTE]
    if not groups:
        lines.append("no mime_groups; no limit declared")
        return {"operation": op, "groups": [], "limits": []}, lines
    answer_groups = []
    all_entries = []
    for name, group in groups.items():
        group_av = pkg.compose(op_av, group.get("availability"))
        entries = _group_entries(name, group)
        all_entries += entries
        lines.append("{} {}".format(name, group_av))
        lines += ["  " + _entry_line(entry) for entry in entries] or ["  no limit declared"]
        classes = []
        for cls_name, cls in group.get("processing_class", {}).items():
            cls_av = pkg.compose(op_av, group.get("availability"), cls.get("availability"))
            cls_entries = _class_entries(name, cls_name, cls)
            all_entries += cls_entries
            bands = []
            head = "  class {} {}".format(cls_name, cls_av)
            if cls.get("required_tier"):
                head += " tier {}".format(cls["required_tier"])
            lines.append(head)
            lines += ["    " + _entry_line(entry) for entry in cls_entries]
            for band, body in cls.get("resolution_bands", {}).items():
                constraints = body.get("constraints", {})
                bands.append({"band": band, "basis": body.get("basis"), "constraints": constraints})
                text = "band {} ({}):".format(band, body.get("basis"))
                if constraints:
                    text += " " + ", ".join("{} {}".format(k, _value_text(k, v)) for k, v in constraints.items())
                lines.append("    " + text)
            if not cls_entries and not bands:
                lines.append("    no limit declared")
            classes.append({
                "class": cls_name,
                "availability": cls_av,
                "tier": cls.get("required_tier"),
                "bands": bands,
            })
        answer_groups.append({"group": name, "availability": group_av, "classes": classes})
    return {"operation": op, "groups": answer_groups, "limits": all_entries}, lines


QUESTIONS = {
    "ops": ((), ask_ops, "every operation: availability, input, sole_op"),
    "op": (("NAME",), ask_op, "one operation in full"),
    "file-types": (("OP",), ask_file_types, "the mime groups of an operation, with their mimes"),
    "chain": (("OP",), ask_chain, "what each output of an operation can feed"),
    "limits": (("OP",), ask_limits, "the declared ceilings of an operation, with their basis"),
    "needs": (("OP", "REPO"), ask_needs, "what the package holds for an operation, and what it does not"),
}


def usage_text():
    """The usage lines come from QUESTIONS, so a question cannot be missing from them."""
    rows = ["  {:<18}{}".format(" ".join((name,) + params), help_text) for name, (params, _, help_text) in QUESTIONS.items()]
    return "\n".join([USAGE_HEAD] + rows + [USAGE_TAIL])


def _usage_error(message):
    print("error: " + message, file=sys.stderr)
    print(usage_text(), file=sys.stderr)
    return 1


def _contracts_version(pkg):
    """The version is a header, not part of any answer, so a bad availability file costs only the header."""
    try:
        return pkg.json(AVAILABILITY).get("schema_version"), None
    except CannotAsk as exc:
        return None, f"{exc}; {REGEN_NEXT}"
    except AttributeError:
        return None, f"{AVAILABILITY} is not a JSON object; {REGEN_NEXT}"


def main(argv):
    as_json = "--json" in argv
    words = [word for word in argv if word != "--json"]
    if words and words[0] in ("help", "-h", "--help"):
        print(usage_text())
        return 0
    if not words:
        return _usage_error("no question given; valid questions: " + ", ".join(QUESTIONS))
    question = words[0]
    if question not in QUESTIONS:
        return _usage_error("unknown question {!r}; valid questions: {}".format(question, ", ".join(QUESTIONS)))
    params, handler, _help = QUESTIONS[question]
    args = words[1:]
    if len(args) != len(params):
        expected = " ".join(params) or "no arguments"
        return _usage_error("{} takes {}".format(question, expected))

    pkg = Package(PACKAGE_ROOT)
    try:
        if args:
            # Every question with an argument names an operation first, except needs (its REPO is not checked).
            _check_operation(pkg, args[0])
        answer, lines = handler(pkg, *args)
    except UnknownOperation as exc:
        print("error: unknown operation {!r}; valid operations: {}".format(exc.name, ", ".join(exc.valid)), file=sys.stderr)
        print("next: ops", file=sys.stderr)
        return 1
    except (CannotAsk, KeyError, TypeError, AttributeError, ValueError) as exc:
        detail = str(exc) if isinstance(exc, CannotAsk) else "unexpected shape ({}: {})".format(type(exc).__name__, exc)
        print("could not answer: {} (files read: {})".format(detail, ", ".join(pkg.sources)), file=sys.stderr)
        print(REGEN_NEXT, file=sys.stderr)
        return 2

    schema, schema_error = _contracts_version(pkg)
    if as_json:
        payload = {
            "question": " ".join(words),
            "contracts_version": schema,
            "contracts_version_error": schema_error,
            "sources": pkg.sources,
            "answer": answer,
        }
        print(json.dumps(payload, indent=2))
    else:
        if schema_error:
            print("{} · contracts version unknown: {}".format(" ".join(words), schema_error))
        else:
            print("{} · contracts {}".format(" ".join(words), schema))
        print("sources: " + ", ".join(pkg.sources))
        for line in lines:
            print(line)
    return 0


if __name__ == "__main__":
    sys.exit(main(sys.argv[1:]))
