#!/usr/bin/env python3
"""Deterministic AL-120 pilot: typed binding, domain and constraint checks.

This is a reference test harness for a predefined schema. It does NOT discover
invariants, infer causal relations, or prove generalization.
"""
from __future__ import annotations
import argparse, json, math
from pathlib import Path

UNIT_TO_MM = {"mm": 1.0, "cm": 10.0, "m": 1000.0}
LENGTH_UNITS = set(UNIT_TO_MM)

def evaluate(case, schema):
    x = case["input"]
    required = ("measured_value", "limit_value", "unit", "uncertainty", "comparator")
    missing = [k for k in required if k not in x or x[k] is None]
    if missing:
        return "INCOMPLETE", {"missing": missing, "unknown_preserved": True}

    if x.get("context") not in schema["applicability"]["contexts"]:
        return "OUT_OF_DOMAIN", {"reason": "context_not_validated", "context": x.get("context")}

    unit = x["unit"]
    if unit not in LENGTH_UNITS:
        return "INVALID_TYPE", {"reason": "unit_dimension_mismatch_or_unknown", "unit": unit}
    if x["comparator"] not in ("<", "<="):
        return "INVALID_TYPE", {"reason": "unsupported_comparator"}

    vals = {}
    for key in ("measured_value", "limit_value", "uncertainty"):
        value = x[key]
        if isinstance(value, bool) or not isinstance(value, (int, float)) or not math.isfinite(value):
            return "INVALID_TYPE", {"field": key, "reason": "finite_number_required"}
        vals[key] = float(value) * UNIT_TO_MM[unit]

    for key in ("measured_value", "limit_value"):
        lo, hi = schema["slots"][key]["observed_range"]
        if not (lo <= vals[key] <= hi):
            return "OUT_OF_DOMAIN", {"field": key, "canonical_value_mm": vals[key],
                                     "observed_range_mm": [lo, hi]}

    if vals["measured_value"] < 0 or vals["limit_value"] <= 0 or vals["uncertainty"] < 0:
        return "CONSTRAINT_VIOLATION", {"constraint": "C01/C02/C03"}
    if vals["uncertainty"] > vals["limit_value"]:
        return "CONSTRAINT_VIOLATION", {"constraint": "C04"}

    low = vals["measured_value"] - vals["uncertainty"]
    high = vals["measured_value"] + vals["uncertainty"]
    limit = vals["limit_value"]
    if x["comparator"] == "<":
        if high < limit:
            decision = "ACCEPT"
        elif low >= limit:
            decision = "REJECT"
        else:
            decision = "ABSTAIN"
    else:
        if high <= limit:
            decision = "ACCEPT"
        elif low > limit:
            decision = "REJECT"
        else:
            decision = "ABSTAIN"
    return decision, {"canonical_unit": "mm", "interval_mm": [round(low, 9), round(high, 9)],
                      "limit_mm": round(limit, 9), "source_values_preserved": True}

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--schema", required=True)
    parser.add_argument("--cases", required=True)
    parser.add_argument("--json", action="store_true")
    args = parser.parse_args()
    schema = json.loads(Path(args.schema).read_text(encoding="utf-8"))
    cases = json.loads(Path(args.cases).read_text(encoding="utf-8"))
    results = []
    failures = 0
    for case in cases:
        actual, details = evaluate(case, schema)
        passed = actual == case["expected"]
        failures += not passed
        results.append({"case_id": case["case_id"], "expected": case["expected"],
                        "actual": actual, "pass": passed, "details": details})
    report = {"schema_id": schema["schema_id"], "total": len(results),
              "passed": len(results)-failures, "failed": failures, "results": results,
              "scope": "predefined_schema_binding_and_constraint_validation_only"}
    if args.json:
        print(json.dumps(report, ensure_ascii=False, indent=2))
    else:
        for r in results:
            print(f'{r["case_id"]}: expected={r["expected"]} actual={r["actual"]} '
                  f'{"PASS" if r["pass"] else "FAIL"}')
        print(f'TOTAL: {report["passed"]}/{report["total"]} passed')
    return 1 if failures else 0

if __name__ == "__main__":
    raise SystemExit(main())
