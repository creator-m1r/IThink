<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';

/** Inflection over lexical evidence; no suffix-based guessing of unknown words. */
final class RitaCommInflection
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Inflect an attested lemma, preserving alternative forms and lexical ambiguity.
     * Condition: exact lemma, grammatical slot and optional POS/paradigm/lexeme selectors.
     * Source: Zaliznyak, Grammatical Dictionary (1977), Introductory Instructions,
     * sections Declension, Conjugation and Special Features of Inflection.
     * Example: $engine->inflect($lemma, 'gen_pl', 'NOUN').
     */
    public function inflect(string $lemma, string $gram, ?string $pos = null, ?string $paradigm = null, ?string $lexemeId = null): array
    {
        $lexemes = $this->lexemes($lemma, $pos, $paradigm, $lexemeId);
        if (count($lexemes) !== 1) {
            return ['status' => 'unknown', 'reason' => $lexemes === [] ? 'lemma.unattested' : 'lexeme.ambiguous',
                'candidates' => $lexemes];
        }
        $lexeme = $lexemes[0];
        $forms = [];
        foreach ($this->data('rita_comm_inflect_exception') as $row) {
            if ($row['lexeme_id'] !== $lexeme['id'] || $row['gram'] !== $gram) continue;
            $forms[] = $this->resolveException($row);
        }
        if ($forms !== []) return $this->result($lexeme, $gram, $forms);

        $endings = $this->endings($lexeme['paradigm']);
        foreach ($endings as $ending) {
            if ($ending['gram'] !== $gram) continue;
            $stem = $this->selectStem($lexeme, $gram);
            if ($stem === null) return ['status' => 'unknown', 'reason' => 'stem.unresolved'];
            $word = $stem . $ending['ending'];
            $forms[] = ['status' => 'known', 'word' => $word, 'exception' => false,
                'stem' => $stem, 'ending' => $ending['ending'],
                'stress' => $this->placeStress($lexeme, $gram, $stem, $ending['ending']),
                'source' => $lexeme['source']];
        }
        if ($forms === []) return ['status' => 'unknown', 'reason' => 'slot.unattested'];
        return $this->result($lexeme, $gram, $forms);
    }

    /**
     * Enumerate every stored slot, not a fabricated Cartesian product of features.
     * Condition: unambiguous lexical entry; absent slots remain absent.
     * Source: Zaliznyak (1977), Introductory Instructions, Paradigm Tables.
     * Example: $engine->paradigm($lemma, 'VERB').
     */
    public function paradigm(string $lemma, ?string $pos = null, ?string $paradigm = null, ?string $lexemeId = null): array
    {
        $lexemes = $this->lexemes($lemma, $pos, $paradigm, $lexemeId);
        if (count($lexemes) !== 1) return ['status' => 'unknown', 'reason' => 'lexeme.unresolved', 'candidates' => $lexemes];
        $lexeme = $lexemes[0];
        $slots = array_column($this->endings($lexeme['paradigm']), 'gram');
        foreach ($this->data('rita_comm_inflect_exception') as $row) {
            if ($row['lexeme_id'] === $lexeme['id']) $slots[] = $row['gram'];
        }
        $slots = array_values(array_unique($slots));
        sort($slots);
        $out = [];
        foreach ($slots as $slot) $out[$slot] = $this->inflect($lemma, $slot, $pos, $lexeme['paradigm'], $lexeme['id']);
        return ['status' => $out === [] || in_array('unknown', array_column($out, 'status'), true) ? 'unknown' : 'known', 'lexeme' => $lexeme, 'slots' => $out,
            'coverage' => 'stored.slots', 'profile' => $this->profile($lexeme['paradigm'])];
    }

    /**
     * Choose lexical stem allomorphs by exact grammatical slot before the default.
     * Condition: alternation/fleeting-vowel stems are attested, never inferred by deletion.
     * Source: Zaliznyak (1977), Special Features, Fleeting Vowels and Stem Alternation.
     * Example: internal selectStem($lexeme, 'gen_sg').
     */
    private function selectStem(array $lexeme, string $gram): ?string
    {
        $stems = json_decode($lexeme['stems'], true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($stems)) return null;
        $stem = $stems[$gram] ?? $stems['default'] ?? null;
        return is_string($stem) ? $stem : null;
    }

    /**
     * Resolve suppletion, irregular spelling and blocked forms before regular endings.
     * Condition: exact lexical exception; unknown/blocked evidence cannot fall through.
     * Source: Zaliznyak (1977), Irregular and Defective Paradigms, dictionary entries.
     * Example: internal resolveException($row).
     */
    private function resolveException(array $row): array
    {
        if (!in_array($row['kind'], ['suppletive', 'irregular', 'stress'], true) || $row['word'] === '') {
            return ['status' => 'unknown', 'reason' => 'exception.unresolved', 'evidence' => $row];
        }
        return ['status' => 'known', 'word' => $row['word'], 'exception' => true,
            'exception_kind' => $row['kind'], 'stress' => $row['stress_char'] === null ? null : (int)$row['stress_char'],
            'source' => $row['source']];
    }

    /**
     * Locate stress using a stored accent scheme and lexical stem-vowel ordinal.
     * Condition: slot-specific zone or default; unrecorded stress returns null.
     * Source: Zaliznyak (1977), Accentuation, nominal schemes a-f and verbal schemes.
     * Example: internal placeStress($lexeme, 'gen_pl', $stem, $ending).
     * Returns a zero-based Unicode character offset, not a byte or syllable offset.
     */
    private function placeStress(array $lexeme, string $gram, string $stem, string $ending): ?int
    {
        $schemes = array_column($this->data('rita_comm_inflect_accent'), null, 'id');
        $scheme = $schemes[$lexeme['accent']] ?? null;
        if ($scheme === null) return null;
        $zones = json_decode($scheme['zones'], true, 512, JSON_THROW_ON_ERROR);
        $zone = $zones[$gram] ?? $zones['default'] ?? null;
        $stemVowels = $this->vowelOffsets($stem);
        $endVowels = $this->vowelOffsets($ending);
        if ($zone === 'ending') {
            if ($endVowels !== []) return mb_strlen($stem, 'UTF-8') + $endVowels[0];
            // A zero ending receives stress on the final vowel of the stem.
            return $stemVowels === [] ? null : $stemVowels[count($stemVowels) - 1];
        }
        if ($zone !== 'stem' || $lexeme['stem_vowel'] === null) return null;
        return $stemVowels[(int)$lexeme['stem_vowel'] - 1] ?? null;
    }

    /** Vowel inventory from SQL. Source: Russian Grammar (1980), Phonetics, Vowels. Example: vowelOffsets($stem). */
    private function vowelOffsets(string $word): array
    {
        $vowels = array_column($this->data('rita_comm_inflect_letter'), 'letter');
        $out = [];
        foreach (mb_str_split($word, 1, 'UTF-8') as $i => $letter) {
            if (in_array($letter, $vowels, true)) $out[] = $i;
        }
        return $out;
    }

    /**
     * Use curated lexical evidence first, otherwise the existing large lexicon.
     * Condition: no spelling normalization or silent resolution of homonymous entries.
     * Source: Rita lex/00-lex-schema.sql, lexical lemma/paradigm contract.
     * Example: internal lexemes($lemma, 'NOUN', null).
     */
    private function lexemes(string $lemma, ?string $pos, ?string $paradigm, ?string $lexemeId = null): array
    {
        $out = [];
        foreach ($this->data('rita_comm_inflect_lexeme') as $row) {
            if ($row['lemma'] === $lemma && ($pos === null || $row['pos'] === $pos)
                && ($paradigm === null || $row['paradigm'] === $paradigm)
                && ($lexemeId === null || $row['id'] === $lexemeId)) $out[] = $row;
        }
        if ($out !== []) return $out;
        if ($this->mem->value("SELECT 1 FROM rita_lex LIMIT 1") === null) return [];
        foreach ($this->mem->rows('SELECT * FROM rita_lex WHERE lemma = ?', [$lemma]) as $row) {
            if (($pos !== null && $row['pos'] !== $pos) || ($paradigm !== null && $row['paradigm'] !== $paradigm)) continue;
            if ($lexemeId !== null && $lexemeId !== $row['lemma'] . ':' . $row['paradigm']) continue;
            $out[] = ['id' => $row['lemma'] . ':' . $row['paradigm'], 'lemma' => $row['lemma'], 'pos' => $row['pos'],
                'paradigm' => $row['paradigm'], 'stems' => json_encode(['default' => $row['stem']], JSON_THROW_ON_ERROR),
                'accent' => 'unknown', 'stem_vowel' => null, 'source' => 'lex/OpenCorpora'];
        }
        return $out;
    }

    /** Preserve all licensed variants and explicit uncertainty. Source: Rita lexical contract. Example: result($lexeme, $gram, $forms). */
    private function result(array $lexeme, string $gram, array $forms): array
    {
        $known = !in_array('unknown', array_column($forms, 'status'), true);
        return ['status' => $known ? 'known' : 'unknown', 'lemma' => $lexeme['lemma'], 'pos' => $lexeme['pos'],
            'gram' => $gram, 'paradigm' => $lexeme['paradigm'], 'forms' => $forms];
    }

    /**
     * Read local endings first; shared lex storage is a read-only fallback per paradigm.
     * Condition: no local endings for the selected paradigm; retain all attested variants.
     * Source: Zaliznyak (1977), Paradigm Tables; Rita lex schema. Example: endings($id).
     */
    private function endings(string $id): array
    {
        $key = 'endings:' . $id;
        $gen = [$this->mem->tableGen('rita_comm_inflection_ending'), $this->mem->tableGen('rita_lex_ending')];
        if (($this->generation[$key] ?? null) !== $gen) {
            $rows = $this->mem->rows('SELECT ending, gram FROM rita_comm_inflection_ending WHERE paradigm = ? ORDER BY gram, ending', [$id]);
            if ($rows === [] && $this->mem->value('SELECT 1 FROM rita_lex_ending LIMIT 1') !== null) {
                $rows = $this->mem->rows('SELECT ending, gram FROM rita_lex_ending WHERE paradigm = ? ORDER BY gram, ending', [$id]);
            }
            $this->cache[$key] = $rows;
            $this->generation[$key] = $gen;
        }
        return $this->cache[$key];
    }

    /** Explain a paradigm without executing SQL metadata. Source: Zaliznyak, Inflection Types. Example: profile($id). */
    private function profile(string $id): ?array
    {
        foreach ($this->data('rita_comm_inflect_profile') as $row) if ($row['id'] === $id) return $row;
        return null;
    }

    /** Read SQL entities, invalidating on learning. Source: RitaMemory::tableGen. Example: data($table). */
    private function data(string $table): array
    {
        if (!in_array($table, ['rita_comm_inflect_lexeme', 'rita_comm_inflect_profile', 'rita_comm_inflect_exception',
            'rita_comm_inflect_accent', 'rita_comm_inflect_letter'], true)) return [];
        $gen = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $gen) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table . ' ORDER BY id');
            $this->generation[$table] = $gen;
        }
        return $this->cache[$table];
    }
}
