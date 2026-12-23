# AL-186.16 — SI Unit Registry and Conversion Engine

**ID:** AL-186.16  
**Version:** 1.0.0  
**Component:** `AGI_php/src/SIUnitRegistryAndConversionEngine.php`  
**Status:** L1 — initial deterministic PHP implementation; tests not run.  
**Parent:** AL-186.15 Dimensional Analysis Engine.  
**Validation plan:** EXP-118, T18616-01–T18616-40.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.16 introduces a versioned registry of unit definitions and an explicit conversion operation. It separates:
1. physical dimension;
2. unit identity and display symbol;
3. unit scale relative to a canonical representation;
4. affine offset where applicable;
5. quantity semantics (linear value, temperature point, temperature interval);
6. conversion evidence and provenance.

The registry is deliberately a curated initial subset. It is not advertised as a complete SI catalogue, a complete non-SI catalogue, or a certified metrology database.

## 2. Normative and technical references

The reference basis for this implementation is:
- BIPM, *The International System of Units (SI Brochure)*, 9th edition, version 4.01, June 2026. DOI: `10.59161/AUEZ1291`.
- NIST SP 811, *Guide for the Use of the International System of Units (SI)*, especially Appendix B conversion factors and rounding guidance.
- NIST, *SI Units — Temperature*, for exact Celsius/Fahrenheit/Kelvin conversion relationships.
- NIST revised unit conversion factors for the international foot and the distinction from the former U.S. survey foot.

BIPM maintains the SI Brochure and publishes the 2026 update. Its 2026 revision clarifies the status of non-SI units. NIST SP 811 explains conversion factors as multiplicative ratios and separately discusses rounding. Temperature conversions are affine transformations, not ordinary scale-only conversions.

## 3. Registry definition

Every unit definition contains:
- stable unit identifier;
- canonical display name;
- aliases accepted by this registry;
- seven-component SI dimension vector (L, M, T, I, Theta, N, J);
- exact rational scale numerator and denominator for the base definition;
- exact rational offset numerator and denominator;
- semantic kind: `linear`, `point`, or `interval`.

The canonical representation is defined by:

`canonical = value × scale + offset`

For ordinary linear units, offset is zero. For affine temperature points, offset is non-zero. A unit's symbol is not sufficient to infer the physical quantity or its semantics.

### Initial curated units

The initial registry includes:
- SI base units: m, kg, s, A, K, mol, cd;
- selected coherent derived units: Hz, N, Pa, J, W, C, V, F, Ohm, S, Wb, T, H, lm, lx, Bq, Gy, Sv, kat, rad, sr;
- selected SI and accepted units: L, min, h, d, ha;
- selected non-SI units: bar, atm, inch, international foot, yard, international mile, avoirdupois pound;
- temperature points: degree Celsius, degree Fahrenheit, kelvin;
- temperature intervals: Celsius interval and Fahrenheit interval.

The unit list is intentionally not exhaustive. Symbols are handled as identifiers, not parsed as arbitrary algebraic unit expressions.

## 4. SI prefixes

The prefix resolver supports the SI decimal prefix symbols from quetta through quecto, including the 2022 additions:
- quetta Q, ronna R, ronto r, quecto q;
- ronto/ronna and quecto/quetta remain distinct case-sensitive symbols;
- prefixes from yotta Y through yocto y;
- all intervening powers of ten.

Prefix expansion is restricted to an allowlist of unambiguous linear units. Prefixes are not applied to affine units or to arbitrary unknown unit strings. The kilogram exception is handled by the gram-based prefix rule (mg, µg, etc.); the registry also retains kg as the SI base unit symbol.

For prefix-generated units the registry stores the prefix symbol and power-of-ten exponent separately from the base unit's rational scale. This avoids overflowing machine integers when representing factors such as 10^30. The numerical conversion still uses PHP floating-point arithmetic.

## 5. Conversion model

For a source unit S and target unit T:

`canonical = x × scale(S) + offset(S)`

`y = (canonical − offset(T)) / scale(T)`

A conversion is accepted only when:
- source and target units resolve;
- their dimension vectors match;
- the requested quantity semantics match the unit definitions;
- the input value is finite;
- the result remains finite.

The caller must explicitly supply `quantity_kind`:
- `linear`: ordinary multiplicative conversions;
- `point`: absolute temperature-point conversions, where offsets apply;
- `interval`: temperature differences, where offsets are ignored and only scale ratios apply.

The default is `linear`. This intentionally prevents silently treating 20 °C as an ordinary linear quantity.

### Temperature examples

Absolute point conversion:

`K = °C + 273.15`

`°F = (°C × 9/5) + 32`

Temperature interval conversion:

`Δ°F = Δ°C × 9/5`

No additive offset is applied to an interval.

## 6. API contract

```php
$engine = new SIUnitRegistryAndConversionEngine();

$engine->describe('mm');

$engine->convert([
    'value' => 2500,
    'from_unit' => 'mm',
    'to_unit' => 'm',
    'quantity_kind' => 'linear',
]);

$engine->convert([
    'value' => 20,
    'from_unit' => 'degC',
    'to_unit' => 'K',
    'quantity_kind' => 'point',
]);
```

`describe()` returns the resolved unit definition or UNKNOWN_UNIT.

`convert()` returns a versioned report with status:
- CONVERTED;
- INVALID;
- UNKNOWN_UNIT (describe result);
- INCOMPATIBLE_DIMENSIONS;
- QUANTITY_SEMANTICS_MISMATCH;
- NUMERIC_OVERFLOW.

The conversion record includes input/output values, source and target definitions, dimension vector, quantity semantics, effective affine transform, formula, engine and registry versions, and a SHA-256 digest of the record before the digest field is attached.

## 7. Provenance and reproducibility

Each conversion record preserves:
- engine version;
- registry version;
- source and target unit IDs;
- rational scale and offset declarations;
- prefix symbol and power where generated;
- source and target dimensions;
- quantity kind;
- input and output values;
- canonical intermediate value;
- effective scale and shift;
- explicit conversion formula;
- reference identifiers for the BIPM and NIST source basis;
- SHA-256 digest.

The digest is an integrity fingerprint for the serialized record. It is not a digital signature, trusted timestamp, certificate, or proof that the registry definition is authoritative. A future release must include per-unit source documents, retrieval dates, content hashes, licensing metadata and review status.

## 8. Interaction with AL-186.15, AL-186.14 and AL-186.13

- AL-186.15 establishes dimension compatibility. AL-186.16 adds unit scale and affine semantics.
- AL-186.14 supplies model sensitivities. Unit conversion changes numeric representation, so sensitivities must be transformed consistently if model variables are converted.
- AL-186.13 propagates covariance. For linear conversion x' = a x + b, covariance transforms with scale factors; additive offsets do not affect covariance. This engine does not yet update covariance matrices.
- Conversion must be an explicit, provenance-bearing preprocessing or postprocessing operation. It must not be hidden inside dimensional inference.

A future integration contract must prevent mixing values expressed in different units inside a numerical model unless explicit normalization or a fully unit-aware evaluator is used.

## 9. Error codes

- VALUE_NOT_NUMERIC
- VALUE_NOT_FINITE
- FROM_UNIT_INVALID
- TO_UNIT_INVALID
- QUANTITY_KIND_INVALID
- UNKNOWN_FROM_UNIT
- UNKNOWN_TO_UNIT
- UNIT_DIMENSION_MISMATCH
- POINT_REQUIRES_POINT_UNITS
- INTERVAL_REQUIRES_INTERVAL_UNITS
- AFFINE_UNIT_REQUIRES_POINT_OR_INTERVAL
- CONVERSION_RESULT_NOT_FINITE

Errors are returned as stable code/path pairs. The engine does not silently substitute a unit, assume a preferred unit, or fall back to a dimensionally similar unit.

## 10. Procedures AL18616.01–AL18616.40

01. Assign a version to the built-in registry.
02. Define each unit with a stable identifier.
03. Store canonical name and accepted aliases.
04. Store the seven SI dimension exponents.
05. Store rational scale numerator and denominator.
06. Store rational offset numerator and denominator.
07. Distinguish linear, point and interval semantics.
08. Register the seven SI base units.
09. Register selected coherent derived units.
10. Register selected commonly used non-SI units.
11. Preserve the difference between unit symbol and dimension.
12. Resolve exact unit identifiers before prefix expansion.
13. Apply prefixes only to the explicit allowlist.
14. Sort prefix candidates by descending symbol length.
15. Preserve prefix case sensitivity.
16. Support quetta and ronna.
17. Support yotta through yocto.
18. Support ronto and quecto.
19. Store prefix exponent separately from base rational scale.
20. Avoid integer overflow when representing large decimal prefixes.
21. Validate finite input values.
22. Resolve source unit.
23. Resolve target unit.
24. Compare source and target dimension vectors.
25. Require explicit quantity semantics.
26. Apply scale-only conversion to linear quantities.
27. Apply affine conversion to point quantities.
28. Ignore affine offsets for interval quantities.
29. Reject point/linear semantic mismatches.
30. Reject interval/linear semantic mismatches.
31. Reject incompatible dimensions.
32. Reject non-finite intermediate canonical values.
33. Reject non-finite final values.
34. Preserve the source and target unit definitions.
35. Preserve conversion formula and effective transform.
36. Preserve engine and registry versions.
37. Preserve reference identifiers and prefix metadata.
38. Calculate a SHA-256 record fingerprint.
39. State that the fingerprint is not an authenticity signature.
40. Return explicit limitations and stable diagnostics.

## 11. Invariants INV18616-01–INV18616-40

01. Registry version is explicit.
02. Unit identifiers are stable within a registry version.
03. Unit names are not used as implicit unit symbols.
04. Aliases resolve only when explicitly registered.
05. Dimensions use the seven AL-186.15 base exponents.
06. Scale denominators are non-zero.
07. Scale factors are positive for this initial registry.
08. Offsets are explicit.
09. Linear units have zero offset.
10. Point and interval semantics are never conflated.
11. Prefix matching is case-sensitive.
12. Longest prefix symbol is considered first.
13. Exact unit IDs take precedence over prefix parsing.
14. Prefixes are allowlisted.
15. Prefixes are not applied to affine units.
16. Prefix expansion does not silently accept unknown base symbols.
17. Unit dimensions are checked before conversion.
18. Equal dimensions are necessary but not sufficient for semantic compatibility.
19. Linear conversions use scale only.
20. Point conversions use scale and offset.
21. Interval conversions use scale only.
22. Temperature offsets do not affect temperature differences.
23. Input must be finite.
24. Intermediate canonical value must be finite.
25. Output must be finite.
26. No implicit unit selection occurs.
27. No hidden conversion occurs inside AL-186.15.
28. Source definition is preserved.
29. Target definition is preserved.
30. Prefix metadata is preserved.
31. Registry and engine versions are preserved.
32. Conversion formula is recorded.
33. Record fingerprint is deterministic for the same serialized record.
34. Fingerprint is not treated as a signature.
35. No measurement uncertainty is invented.
36. No significant-digit policy is silently applied.
37. Conversion does not establish calibration traceability.
38. Registry is declared incomplete.
39. Unit definitions require future per-entry provenance review.
40. Every report states relevant limitations.

## 12. Test scenarios T18616-01–T18616-40

01. Describe metre.
02. Describe kilogram.
03. Describe unknown unit returns UNKNOWN_UNIT.
04. Convert 2500 mm to 2.5 m.
05. Convert 1 km to 1000 m.
06. Convert 1 mg to 0.001 g.
07. Convert 1 µm to 10^-6 m.
08. Convert 1 ns to 10^-9 s.
09. Resolve da-prefixed unit before d-prefixed candidate.
10. Resolve prefix symbols case-sensitively.
11. Resolve quetta-prefixed metre.
12. Resolve ronna-prefixed metre.
13. Resolve ronto-prefixed metre.
14. Resolve quecto-prefixed metre.
15. Reject prefix on affine Celsius unit.
16. Convert 1 min to 60 s.
17. Convert 1 h to 3600 s.
18. Convert 1 L to 0.001 m³.
19. Convert 1 bar to 100000 Pa.
20. Convert 1 atm to 101325 Pa.
21. Convert international foot to 0.3048 m.
22. Convert inch to 0.0254 m.
23. Convert avoirdupois pound to kilogram using its declared factor.
24. Reject metre-to-second conversion.
25. Reject non-finite input.
26. Reject unknown source unit.
27. Reject unknown target unit.
28. Convert 20 °C to 293.15 K as a point.
29. Convert 32 °F to 0 °C as a point.
30. Convert 0 °C to 32 °F as a point.
31. Reject Celsius-to-kelvin with default linear semantics.
32. Convert a Celsius interval to kelvin interval without offset.
33. Convert Celsius interval to Fahrenheit interval with factor 9/5.
34. Reject point semantics for a linear length unit.
35. Reject interval semantics for incompatible linear units.
36. Reject non-finite canonical intermediate.
37. Reject non-finite output.
38. Preserve source, target, scale, offset and prefix metadata.
39. Generate a SHA-256 fingerprint for the conversion record.
40. Report registry incompleteness and non-authenticating fingerprint limitation.

## 13. Worked examples

### Length

`2500 mm → m`

`2500 × 10^-3 = 2.5 m`

### Pressure

`1 bar → Pa`

`1 × 100000 = 100000 Pa`

### Absolute temperature

`20 °C → K`

`20 × 1 + 273.15 = 293.15 K`

### Temperature interval

`10 Δ°C → Δ°F`

`10 × (1 / (5/9)) = 18 Δ°F`

No offset is applied to the interval.

## 14. Limitations and future work

The current implementation does not provide:
- a complete BIPM/NIST unit catalogue;
- an external, editable, SQL-backed registry;
- per-unit signed source documents and review workflow;
- exact arbitrary-precision arithmetic for all conversion results;
- significant-digit propagation or rounding policy;
- uncertainty propagation through conversion;
- covariance matrix conversion;
- unit expressions such as kg·m/s² as parsed user input;
- context-specific distinctions for ambiguous customary units;
- international versus U.S. survey mile/foot variants beyond the explicit international foot;
- arbitrary affine units beyond Celsius and Fahrenheit;
- conversion provenance verification against external authorities.

The current conversion result is a PHP floating-point value. Rational scale and offset declarations are retained as metadata, but the result is not claimed to be an exact decimal representation.

## 15. Acceptance and maturity

Acceptance requires independently curated conversion fixtures, round-trip checks, affine-temperature tests, prefix-boundary tests, dimension mismatch tests, and provenance fingerprint reproducibility checks. A later stage must test covariance scaling and sensitivity transformations when units change.

Tests, GitHub Actions and CI are not run as part of this publication. AL-186.16 remains L1.

**Conclusion:** AL-186.16 makes unit conversion explicit, versioned and auditable. It distinguishes scale transformations from affine point transformations and interval transformations, preserves unit provenance, and refuses dimensionally or semantically incompatible conversions.
