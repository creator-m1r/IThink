<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../infra/RitaMemory.php';

/** Address register and etiquette; propositions are supplied, never invented. */
final class RitaDialogPoliteness
{
    private array $cache = [];
    private array $generation = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Detect register, then select an etiquette frame without rewriting the content.
     * Condition: previousRegister belongs to this interlocutor; audience is supplied
     * by the caller, not guessed. Unknown evidence selects a neutral frame.
     * Source: Formanovskaya, Rechevoy etiket i kultura obshcheniya (1989),
     * sections Address and Etiquette Formulas. Example: respond($text, 'refusal', $reason).
     */
    public function respond(string $text, string $act, string $content = '',
        ?string $previousRegister = null, string $tone = 'plain', string $audience = 'unknown'): array
    {
        $register = $this->detectRegister($text, $previousRegister, $audience);
        return ['register' => $register, 'reply' => $this->formulate(
            $act, $register['register'], $content, $tone)];
    }

    /**
     * Prefer explicit address agreements, preserve conflicts, then use local cues
     * or a known previous register. Quoted examples are not interlocutor evidence.
     * Condition: audience is unknown, singular or plural; plural second person is
     * not evidence of singular politeness. Source: Formanovskaya (1989), Address;
     * Russian Grammar (1980), vol. I, section Personal Pronouns.
     * Example: detectRegister($utterance, 'informal', 'singular').
     */
    public function detectRegister(string $text, ?string $previousRegister = null,
        string $audience = 'unknown'): array
    {
        if (!in_array($audience, ['unknown', 'singular', 'plural'], true)) {
            throw new InvalidArgumentException('Invalid audience');
        }
        if ($previousRegister !== null && !in_array($previousRegister, ['formal', 'informal'], true)) {
            throw new InvalidArgumentException('Invalid previous register');
        }
        // Quotation parsing is intentionally conservative, not reported-speech analysis.
        $unquoted = preg_replace('/"[^"]*"|\x{00AB}[^\x{00BB}]*\x{00BB}|\x{201C}[^\x{201D}]*\x{201D}/u', ' ', $text);
        if ($unquoted === null) throw new InvalidArgumentException('Invalid UTF-8 input');
        $normalized = $this->normalize($unquoted);
        $evidence = [];
        $preferences = [];
        $signals = [];
        $rows = $this->data('rita_dialog_politeness_cue');
        // Attested negated agreements and non-address uses precede ordinary cues.
        foreach ($rows as $row) {
            if ($row['kind'] !== 'exception') continue;
            $form = $this->normalize($row['form']);
            $padded = ' ' . $normalized . ' ';
            if ($form === '' || !str_contains($padded, ' ' . $form . ' ')) continue;
            $normalized = trim(str_replace(' ' . $form . ' ', ' ', $padded));
            $evidence[] = ['entry' => $row['id'], 'kind' => 'exception',
                'register' => 'unknown', 'source' => $row['source']];
        }
        foreach ($rows as $row) {
            if ($row['kind'] === 'exception') continue;
            $form = $this->normalize($row['form']);
            if ($form === '' || !str_contains(' ' . $normalized . ' ', ' ' . $form . ' ')) continue;
            if ($row['kind'] === 'preference') {
                $preferences[] = $row['register_code'];
            } elseif ($row['kind'] === 'address' && $audience === 'plural') {
                $evidence[] = ['entry' => $row['id'], 'kind' => 'plural.address',
                    'register' => 'unknown', 'source' => $row['source']];
                continue;
            } else {
                $signals[] = $row['register_code'];
            }
            $evidence[] = ['entry' => $row['id'], 'kind' => $row['kind'],
                'register' => $row['register_code'], 'source' => $row['source']];
        }
        $choices = array_values(array_unique($preferences !== [] ? $preferences : $signals));
        if (count($choices) > 1) {
            return ['status' => 'unknown', 'register' => 'unknown', 'basis' => 'conflict',
                'evidence' => $evidence, 'alternatives' => $choices];
        }
        if ($choices !== []) {
            return ['status' => 'known', 'register' => $choices[0],
                'basis' => $preferences !== [] ? 'explicit.preference' : 'surface.cues',
                'evidence' => $evidence, 'alternatives' => []];
        }
        // A group address cannot silently inherit a singular relationship.
        $inherited = $audience !== 'plural' ? $previousRegister : null;
        return ['status' => $inherited === null ? 'unknown' : 'known',
            'register' => $inherited ?? 'unknown',
            'basis' => $inherited === null ? 'no.evidence' : 'previous.register',
            'evidence' => $evidence, 'alternatives' => []];
    }

    /**
     * Choose a SQL formula for greeting, gratitude, apology, request, refusal or
     * criticism. Softening and emphasis change the frame, never truth or certainty.
     * Condition: content is a complete, already register-compatible proposition;
     * criticism/refusal/request require nonempty content. Strong is caller-selected
     * emphasis, not imitation of aggression. Unsupported combinations stay unknown.
     * Source: Formanovskaya (1989), Etiquette Formulas; Brown and Levinson,
     * Politeness (1987), ch. 5, negative politeness and redress.
     * Example: formulate('criticism', 'formal', $finding, 'soft').
     */
    public function formulate(string $act, string $register, string $content = '',
        string $tone = 'plain'): array
    {
        $unknown = ['status' => 'unknown', 'text' => null, 'entry' => null];
        if (!in_array($register, ['formal', 'informal', 'unknown'], true)
            || !in_array($tone, ['plain', 'soft', 'strong'], true)) return $unknown;
        $effective = $register === 'unknown' ? 'neutral' : $register;
        $content = trim($content);
        if (in_array($act, ['request', 'refusal', 'criticism'], true) && $content === '') return $unknown;
        $found = [];
        foreach ($this->data('rita_dialog_etiquette_formula') as $row) {
            if ($row['kind'] === $act && $row['register_code'] === $effective
                && $row['tone_code'] === $tone) $found[] = $row;
        }
        // Duplicate alternatives are a knowledge ambiguity, not an arbitrary choice.
        if (count($found) !== 1) return $unknown;
        $row = $found[0];
        $rendered = str_replace('{content}', $content, $row['template']);
        return ['status' => 'known', 'text' => trim($rendered), 'entry' => $row['id'],
            'act' => $act, 'register' => $effective, 'tone' => $tone,
            'content' => $content, 'source' => $row['source']];
    }

    /**
     * Normalize case and token boundaries, without morphology or fuzzy repair.
     * Condition: valid UTF-8. Source: Russian Grammar I, Word Form.
     * Example: normalize($utterance), internal only.
     */
    private function normalize(string $text): string
    {
        $value = preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($text, 'UTF-8'));
        if ($value === null) throw new InvalidArgumentException('Invalid UTF-8 input');
        return trim($value);
    }

    /**
     * Read entity data, invalidating the cache after knowledge changes.
     * Condition: fixed internal table names. Source: RitaMemory::tableGen contract.
     * Example: data('rita_dialog_politeness_cue'), internal only.
     */
    private function data(string $table): array
    {
        $generation = $this->mem->tableGen($table);
        if (($this->generation[$table] ?? null) !== $generation) {
            $this->cache[$table] = $this->mem->rows('SELECT * FROM ' . $table . ' ORDER BY id');
            $this->generation[$table] = $generation;
        }
        return $this->cache[$table];
    }
}
