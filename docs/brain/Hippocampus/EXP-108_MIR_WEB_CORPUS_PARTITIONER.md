# EXP-108 — Deterministic corpus partitioning port

**Source:** `creator-m1r/mir_web:Rita/brain/learning/RitaSelfLearn.php`, method `corpus()`  
**Source blob:** `1c8b06dd217c88381eb34b2930a63adbca22d5a4`  
**Target:** `AGI_php/src/Brain/Hippocampus/LearningCorpusPartitioner.php`  
**Status:** adapted code and local test authored; NOT_STARTED until executed.

## Ported behavior

1. Sort source units deterministically by source identity.
2. Use chapters as independent corpus units when the source has at least N chapters.
3. For long unchaptered sources, split text into paragraph chunks to create holdout units.
4. For short sources, retain one whole-source unit.
5. Reserve every Nth unit for the holdout partition.
6. Keep holdout text out of the learn partition.
7. Compute content hashes and a deterministic partition manifest.
8. If no holdout unit exists, explicitly disable training eligibility and candidate confirmation.

## Boundaries

This component ports only corpus partitioning. It does not import Rita's parser, word analyzer, sentence tree, learned rules or memory tables. Text normalization, source-span preservation, semantic extraction and model evaluation remain separate IThink stages.

The current deterministic every-Nth strategy is a baseline. For corpora with correlated chapters, a later grouped holdout strategy must reserve entire source groups to prevent leakage across related chapters. The partition manifest must record the chosen strategy.

## Local test

```bash
php AGI_php/tests/corpus_partitioner.php
```

All test scenarios are NOT_STARTED until local execution. GitHub Actions must not be used.

## Local execution (2026-12-20)

`php AGI_php/tests/corpus_partitioner.php` executed locally on PHP 8.5.10 and returned `PASS: MIR Web deterministic corpus partitioning.` (EXIT 0). This is a local run, not CI; GitHub Actions were not used.
