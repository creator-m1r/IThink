<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Derivational operations over attested lexical bases, not inflection. */
final class RitaCommWordform
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Derive a lexeme with an explicit model and source sense.
     * Condition: attested base, POS and meaning; second base required for compounds.
     * Source: Russian Grammar (1980), vol. I, Word Formation, sections on
     * prefixation, suffixation, composition, zero suffixation and substantivation.
     * Example: $engine->derive($word, 'NOUN', 'building', 'diminutive-ik');
     */
    public function derive(string $word, string $pos, string $sense, string $modelId, ?string $second = null): array
    {
        $models = array_column($this->data('rita_comm_wordform_model'), null, 'id');
        if (!isset($models[$modelId])) return ['status' => 'unknown', 'reason' => 'model.missing'];
        $model = $models[$modelId];
        if ($pos !== $model['pos_from']) return ['status' => 'unknown', 'reason' => 'pos.mismatch'];
        $matches = [];
        foreach ($this->data('rita_comm_wordform_edge') as $edge) {
            if ($edge['base_word'] === $word && $edge['base_sense'] === $sense
                && $edge['model_id'] === $modelId && $edge['second_word'] === ($second ?? '')) {
                $matches[] = $edge;
            }
        }
        if (count($matches) !== 1) {
            return ['status' => 'unknown', 'reason' => $matches === [] ? 'base.unattested' : 'sense.ambiguous'];
        }
        $edge = $matches[0];
        // Exceptions are lexical observations, never evidence for a productive operation.
        if ($edge['kind'] !== 'regular') return $this->deriveException($edge, $model);
        switch ($model['method']) {
            case 'prefix': $result = $this->applyPrefix($edge['stem'], $model); break;
            case 'suffix': $result = $this->applySuffix($edge['stem'], $model); break;
            case 'compound':
                if ($second === null || $edge['second_stem'] === '') return ['status' => 'unknown', 'reason' => 'compound.base'];
                $result = $this->compose($edge['stem'], $edge['second_stem'], $model);
                break;
            case 'zero': $result = $this->applyZeroSuffix($edge['stem'], $model); break;
            case 'conversion': $result = $this->convertPartOfSpeech($word, $model); break;
            default: return ['status' => 'unknown', 'reason' => 'method.unknown'];
        }
        if ($result !== $edge['result_word']) return ['status' => 'unknown', 'reason' => 'evidence.conflict', 'edge_id' => $edge['id']];
        return $this->result($result, $edge, $model, false);
    }

    /**
     * Prepend the model's prefix to an explicitly attested lexical base.
     * Condition: prefix method; spelling alternations must use an exception edge.
     * Source: Russian Grammar (1980), vol. I, Word Formation, Prefixation.
     * Example: internal call applyPrefix($edge['stem'], $model).
     */
    private function applyPrefix(string $stem, array $model): string
    {
        return $model['prefix'] . $stem;
    }

    /**
     * Attach a derivational suffix and citation-form ending, not an inflection paradigm.
     * Condition: suffix method and attested stem, without unrecorded alternations.
     * Source: Russian Grammar (1980), vol. I, Word Formation, Suffixation.
     * Example: internal call applySuffix($edge['stem'], $model).
     */
    private function applySuffix(string $stem, array $model): string
    {
        return $stem . $model['suffix'] . $model['ending'];
    }

    /**
     * Join two lexical stems with an explicitly stored interfix.
     * Condition: compound method and two attested bases in their lexical senses.
     * Source: Russian Grammar (1980), vol. I, Word Formation, Composition.
     * Example: internal call compose($leftStem, $rightStem, $model).
     */
    private function compose(string $left, string $right, array $model): string
    {
        return $left . $model['interfix'] . $right . $model['suffix'] . $model['ending'];
    }

    /**
     * Build a noun with a zero derivational suffix, preserving its citation ending.
     * Condition: explicitly attested direction of derivation, not arbitrary truncation.
     * Source: Russian Grammar (1980), vol. I, Nouns, Zero Suffixation.
     * Example: internal call applyZeroSuffix($edge['stem'], $model).
     */
    private function applyZeroSuffix(string $stem, array $model): string
    {
        return $stem . $model['ending'];
    }

    /**
     * Preserve spelling when an attested sense changes its part of speech.
     * Condition: conversion model; source and target POS differ.
     * Source: Russian Grammar (1980), vol. I, Nouns, Substantivation.
     * Example: internal call convertPartOfSpeech($word, $model).
     */
    private function convertPartOfSpeech(string $word, array $model): ?string
    {
        return $model['pos_from'] !== $model['pos_to'] ? $word : null;
    }

    /**
     * Resolve recorded allomorphy or borrowing without applying a regular model.
     * Condition: explicit lexical exception; a blocked or unknown kind stays unknown.
     * Source: Tikhonov, Derivational Dictionary (1985), introduction and word nests.
     * Example: internal call deriveException($edge, $model).
     */
    private function deriveException(array $edge, array $model): array
    {
        if (!in_array($edge['kind'], ['alternation', 'irregular', 'borrowed'], true) || $edge['result_word'] === '') {
            return ['status' => 'unknown', 'reason' => 'exception.unresolved', 'evidence' => $edge];
        }
        return $this->result($edge['result_word'], $edge, $model, true);
    }

    /**
     * Return semantic composition as structured facts, never a fabricated definition.
     * Condition: result agrees with a lexical observation or explicit exception.
     * Source: Russian Grammar (1980), vol. I, Word Formation, Derivational Meaning.
     * Example: internal result($word, $edge, $model, false).
     */
    private function result(string $word, array $edge, array $model, bool $exception): array
    {
        return ['status' => 'known', 'word' => $word, 'pos' => $model['pos_to'],
            'meaning' => ['base' => $edge['base_meaning'], 'relation' => $model['meaning_to'], 'lexical' => $edge['result_meaning']],
            'method' => $model['method'], 'productivity' => $model['productivity'],
            'exception' => $exception, 'exception_kind' => $exception ? $edge['kind'] : null,
            'model' => $model, 'evidence' => $edge];
    }

    /**
     * Read a derivational nest, keeping distinct roots and homonymous senses separate.
     * Condition: exact nest ID, not a substring or etymological resemblance.
     * Source: Tikhonov, Derivational Dictionary (1985), introduction, nest structure.
     * Example: $engine->nest('dom');
     */
    public function nest(string $id): array
    {
        $nests = array_column($this->data('rita_comm_wordform_nest'), null, 'id');
        if (!isset($nests[$id])) return ['status' => 'unknown', 'reason' => 'nest.missing'];
        $edges = array_values(array_filter($this->data('rita_comm_wordform_edge'), static fn(array $r): bool => $r['nest_id'] === $id));
        return ['status' => 'known', 'nest' => $nests[$id], 'edges' => $edges];
    }

    /** Generation-aware inventory. Source: RitaMemory contract. Example: data($table). */
    private function data(string $table): array
    {
        if (!in_array($table, ['rita_comm_wordform_model', 'rita_comm_wordform_nest', 'rita_comm_wordform_edge'], true)) return [];
        $generation = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $generation) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table . ' ORDER BY id');
            $this->generation[$table] = $generation;
        }
        return $this->cache[$table];
    }
}
