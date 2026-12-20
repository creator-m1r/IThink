# ALG-LOGIC-001 — Bounded Propositional Logic Analysis

**Version:** 1.0.0  
**Status:** Source implementation published; local validation NOT_STARTED.  
**Implementation:** \`AGI_php/src/Analysis/PropositionalLogicAnalyzer.php\`  
**Execution:** prohibited.

## 1. Purpose

Provide a deterministic, auditable propositional reasoning layer for explicitly supplied Boolean formulas. The analyzer canonicalizes a restricted AST, evaluates its complete truth table within a declared atom limit, classifies formulas as satisfiable/tautological/contradictory, and derives pairwise implication/equivalence relations with counterexample assignments.

This is a finite exact procedure over the supplied propositional model, not a general-purpose theorem prover.

## 2. Input language

Each item is a named formula:

\`\`\`php
['id' => 'F-1', 'formula' => ['op' => 'implies', 'left' => ..., 'right' => ...]]
\`\`\`

Allowed AST nodes:

- \`atom\`: \`['op'=>'atom','name'=>'stable_atom_id']\`
- \`const\`: \`['op'=>'const','value'=>true]\`
- \`not\`: \`['op'=>'not','arg'=>AST]\`
- \`and\`: \`['op'=>'and','args'=>[AST, AST, ...]]\`
- \`or\`: \`['op'=>'or','args'=>[AST, AST, ...]]\`
- \`implies\`: \`['op'=>'implies','left'=>AST,'right'=>AST]\`
- \`iff\`: \`['op'=>'iff','left'=>AST,'right'=>AST]\`

Unknown operators, malformed children, non-Boolean constants, empty atom names, duplicate formula IDs, and nesting deeper than 128 are rejected. The AST is data; no source code or PHP expression is evaluated.

## 3. Canonical normalization

Normalization performs only semantics-preserving local rewrites:

- recursively normalize children;
- remove double negation;
- evaluate negated Boolean constants;
- flatten nested conjunctions/disjunctions of the same operator;
- remove identity constants and apply annihilator constants;
- sort commutative operands by canonical JSON representation;
- remove duplicate operands;
- detect direct complements inside one conjunction/disjunction.

It deliberately does not perform unrestricted distributive expansion, variable substitution, arithmetic rewriting, or source-language interpretation.

## 4. Exact truth-table semantics

Atoms are sorted lexicographically. Every Boolean assignment is enumerated exactly once. For n atoms the table contains \(2^n\) assignments.

For each formula:
- \`satisfiable\`: at least one assignment makes it true;
- \`tautology\`: every assignment makes it true;
- \`contradiction\`: no assignment makes it true;
- first satisfying and falsifying assignments are retained as witnesses;
- true/false assignment counts are recorded.

The analyzer uses a configurable \`maxAtoms\` (default 12; accepted range 1..20). If the number of distinct atoms exceeds this limit, it returns \`INCOMPLETE_ATOM_LIMIT\` and **does not** return partial truth claims or pairwise relations.

## 5. Implication and equivalence

For formulas A and B, A implies B exactly when there is no enumerated assignment with A=true and B=false. Equivalence holds when both implications hold.

The report emits every ordered pair of distinct formulas. Each implication direction has an explicit Boolean result; when it does not hold, its counterexample assignment is retained. No negative relation is silently omitted. The proof is complete for the finite propositional atom set because every assignment was enumerated.

## 6. Determinism and complexity

Atom order, formula order, normalized commutative operands, and relation output are deterministic.

The truth-table phase is \(O(2^n \cdot (F + F^2) \cdot A)\) in this straightforward implementation, where n is atom count, F is formula count, and A is AST evaluation cost. Memory is bounded by formula statistics, pairwise relation state, and witness assignments; the complete truth table is not retained.

The maximum atom limit is capped at 20 to prevent accidental exponential resource use. Callers should normally retain the default 12 or choose a lower value on constrained hardware.

## 7. Epistemic and semantic boundary

The result proves properties of the supplied AST only. It does not prove:
- that an atom accurately represents a source condition;
- that two different atom names are semantically related;
- that the source algorithm is correct;
- that runtime state is stable or observable;
- arithmetic, temporal, quantified, string, or domain-specific properties.

Every atom should be created by a reviewed source-grounded translation and retain provenance outside this analyzer. Unknown or missing source semantics must not be encoded as convenient Boolean constants.

## 8. Integration example

\`\`\`php
use IThink\AgiPhp\Analysis\PropositionalLogicAnalyzer;

$formulas = [
    ['id' => 'F-ready', 'formula' => ['op' => 'atom', 'name' => 'sensor_ready']],
    ['id' => 'F-start', 'formula' => [
        'op' => 'implies',
        'left' => ['op' => 'atom', 'name' => 'sensor_ready'],
        'right' => ['op' => 'atom', 'name' => 'power_available'],
    ]],
];
$report = (new PropositionalLogicAnalyzer())->analyze($formulas, 12);
\`\`\`

Example IDs and atoms are illustrative. Production atom identifiers must be stable and source-backed.

## 9. Validation

EXP-101 defines 32 manual scenarios. Until local execution is recorded, all remain NOT_STARTED. GitHub Actions (CL) must not be used without explicit owner approval.
