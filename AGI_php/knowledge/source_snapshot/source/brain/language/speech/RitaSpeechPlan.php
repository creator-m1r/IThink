<?php
declare(strict_types=1);

/**
 * Speech planner (step C5): picks and ranks claims for the addressee and the requested answer form.
 *
 * The addressee (engineer / schoolchild / general) and the form (one word / two sentences / normal) are read from the
 * request text by cue phrases stored in rita_speech_cue. Ranking weights, switches and assumption markers live in
 * rita_speech_plan. Russian words stay in SQL only; this class holds order and arithmetic.
 */
final class RitaSpeechPlan
{
    private ?string $rulesGen = null;
    private array $rules = [];
    private ?string $cuesGen = null;
    private array $cues = [];
    private ?string $orderGen = null;
    private string $orderQuery = "\0";
    private array $drop = [];
    private array $order = [];
    private ?string $formsGen = null;
    private array $forms = [];

    public function __construct(private RitaMemory $mem) {}

    /**
     * Read the addressee and the answer form from the request text.
     * @return array{audience: string, form: string}
     */
    public function voice(string $text): array
    {
        $this->loadCues();
        $audience = 'general';
        $form = 'normal';
        $audienceWeight = PHP_INT_MIN;
        $formWeight = PHP_INT_MIN;
        $lower = mb_strtolower($text);
        foreach ($this->cues as $cue) {
            if ($text === '' || !$this->cueHit($lower, (string)$cue['forms'])) continue;
            $weight = (int)$cue['weight'];
            if ((string)$cue['kind'] === 'audience' && $weight > $audienceWeight) {
                $audience = (string)$cue['key_name'];
                $audienceWeight = $weight;
            } elseif ((string)$cue['kind'] === 'form' && $weight > $formWeight) {
                $form = (string)$cue['key_name'];
                $formWeight = $weight;
            }
        }
        return ['audience' => $this->audience($audience), 'form' => $this->form($form)];
    }

    /**
     * Select, deduplicate and rank claims.
     * @param list<array<string,mixed>> $claims
     * @return list<array<string,mixed>>
     */
    public function plan(array $claims, string $audience = 'general', string $form = 'normal', string $query = '', string $text = ''): array
    {
        if ($text !== '' || $audience === 'auto' || $form === 'auto') {
            $voice = $this->voice($text);
            if ($audience === 'auto' || $audience === '') $audience = $voice['audience'];
            if ($form === 'auto' || $form === '') $form = $voice['form'];
        }
        $audience = $this->audience($audience);
        $form = $this->form($form);
        $this->loadRules();
        $this->loadQueryRules($query);
        $out = [];
        foreach ($claims as $index => $claim) {
            if (!is_array($claim)) continue;
            $kind = (string)($claim['kind'] ?? '');
            if ($kind === '' || isset($this->drop[$kind])) continue;
            $status = (string)($claim['status'] ?? '');
            $rule = $this->rule($kind, $audience, $form, $query);
            $mark = $this->rule($status, $audience, $form, $query);
            if ($rule === null) $rule = $mark;
            if ($rule !== null && (int)$rule['enabled'] === 0) continue;
            $score = $this->score($claim, $rule, $kind, $status, $query);
            $key = $this->key($claim);
            if (isset($out[$key]) && $out[$key]['score'] >= $score) continue;
            $out[$key] = ['claim' => $claim, 'score' => $score, 'rule' => $rule, 'mark' => $mark, 'index' => $index];
        }
        uasort($out, static function (array $a, array $b): int {
            return $b['score'] <=> $a['score'] ?: $a['index'] <=> $b['index'];
        });
        $result = [];
        foreach ($out as $item) {
            $claim = $item['claim'];
            $claim['_speech_score'] = $item['score'];
            $claim['_speech_audience'] = $audience;
            $claim['_speech_form'] = $form;
            $marker = (string)($item['mark']['marker'] ?? '') !== '' ? (string)$item['mark']['marker'] : (string)($item['rule']['marker'] ?? '');
            if ($marker !== '') $claim['_speech_marker'] = $marker;
            $result[] = $claim;
        }
        return $this->limit($result, $form);
    }

    /**
     * Rank claims without changing their number (kept for callers that only need order).
     * @param list<array<string,mixed>> $claims
     * @return list<array<string,mixed>>
     */
    public function rank(array $claims, string $audience = 'general', string $form = 'normal', string $query = '', string $text = ''): array
    {
        return $this->plan($claims, $audience, $form, $query, $text);
    }

    private function loadRules(): void
    {
        $gen = $this->mem->tableGen('rita_speech_plan');
        if ($this->rulesGen === $gen) return;
        $this->rules = $this->mem->rows('SELECT audience, form, query, kind, weight, enabled, marker FROM rita_speech_plan ORDER BY weight DESC, id');
        $this->rulesGen = $gen;
    }

    private function loadCues(): void
    {
        $gen = $this->mem->tableGen('rita_speech_cue');
        if ($this->cuesGen === $gen) return;
        $this->cues = $this->mem->rows('SELECT kind, key_name, forms, weight FROM rita_speech_cue ORDER BY weight DESC, key_name');
        $this->cuesGen = $gen;
    }

    private function loadQueryRules(string $query): void
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($this->orderGen === $gen && $this->orderQuery === $query) return;
        $this->drop = [];
        $this->order = [];
        $this->orderGen = $gen;
        $this->orderQuery = $query;
        if ($query === '') return;
        foreach ($this->mem->rows("SELECT tbl, dir FROM rita_order WHERE version = 1 AND tbl IN ('speech.drop', 'speech.order') AND key_name = ?", [$query]) as $row) {
            $kinds = array_values(array_filter(array_map('trim', explode('|', (string)$row['dir'])), static fn(string $k): bool => $k !== ''));
            if ((string)$row['tbl'] === 'speech.drop') {
                foreach ($kinds as $kind) $this->drop[$kind] = true;
                continue;
            }
            foreach ($kinds as $position => $kind) $this->order[$kind] = $position;
        }
    }

    /**
     * Pick the most specific enabled rule for a claim kind or a claim status: an exact audience and form beat
     * wildcards, a question-specific rule beats the general one. The kind rule carries the relevance weight of the
     * content; the status rule (hypothesis / assumed) carries the assumption marker, so a guess is never shown
     * without its word.
     */
    private function rule(string $kind, string $audience, string $form, string $query): ?array
    {
        $best = null;
        $bestSpec = -1;
        foreach ($this->rules as $row) {
            if ((string)$row['kind'] !== '*' && (string)$row['kind'] !== $kind) continue;
            if (!in_array((string)$row['audience'], ['*', $audience], true)) continue;
            if (!in_array((string)$row['form'], ['*', $form], true)) continue;
            if ((string)$row['query'] !== '*' && (string)$row['query'] !== $query) continue;
            $spec = 0;
            if ((string)$row['audience'] !== '*') $spec += 8;
            if ((string)$row['form'] !== '*') $spec += 4;
            if ((string)$row['query'] !== '*') $spec += 2;
            if ($row['kind'] !== '*') $spec += 1;
            if ($best === null || $spec > $bestSpec || ($spec === $bestSpec && (int)$row['weight'] > (int)$best['weight'])) {
                $best = $row;
                $bestSpec = $spec;
            }
        }
        return $best;
    }

    private function score(array $claim, ?array $rule, string $kind, string $status, string $query): int
    {
        $base = match ($status) {
            'known', 'given', 'confirmed' => 300,
            'assumed' => 240,
            'hypothesis' => 190,
            'unknown' => 90,
            default => 160,
        };
        $weight = $rule === null ? 0 : (int)$rule['weight'];
        $proof = is_array($claim['proof'] ?? null) ? count($claim['proof']) : 0;
        $bonus = 0;
        if (isset($this->order[$kind])) $bonus = max(0, 120 - 12 * (int)$this->order[$kind]);
        if ($query !== '' && $query !== 'none') {
            if ($kind === $query) $bonus = max($bonus, 1100);
            elseif (str_starts_with($kind, $query . '_')) $bonus = max($bonus, 900);
            elseif (str_starts_with($query, $kind . '_')) $bonus = max($bonus, 800);
        }
        return $base + $weight + min($proof, 5) * 4 + $bonus;
    }

    private function cueHit(string $text, string $forms): bool
    {
        foreach (explode('|', $forms) as $form) {
            $form = trim($form);
            if ($form === '') continue;
            $pattern = '/(?<![\p{Cyrillic}])' . preg_quote(mb_strtolower($form), '/') . '(?![\p{Cyrillic}])/u';
            if (preg_match($pattern, $text) === 1) return true;
        }
        return false;
    }

    private function key(array $claim): string
    {
        return (string)($claim['kind'] ?? '') . '|' . (string)($claim['rel'] ?? '') . '|'
            . sha1((string)json_encode([$claim['roles'] ?? [], $claim['values'] ?? []], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function limit(array $claims, string $form): array
    {
        $max = (int)($this->volume($form)['max_claims'] ?? 0);
        return $max > 0 ? array_slice($claims, 0, $max) : $claims;
    }

    /** Return the data-driven size contract used by planning and final speech. */
    public function volume(string $form = 'normal'): array
    {
        $form = $this->form($form);
        $gen = $this->mem->tableGen('rita_speech_volume');
        if ($this->formsGen !== $gen) {
            $this->forms = [];
            foreach ($this->mem->rows('SELECT key_name, max_claims, max_sentences, max_chars FROM rita_speech_volume') as $row) {
                $this->forms[(string)$row['key_name']] = [
                    'max_claims' => (int)$row['max_claims'],
                    'max_sentences' => (int)$row['max_sentences'],
                    'max_chars' => (int)$row['max_chars'],
                ];
            }
            $this->formsGen = $gen;
        }
        return $this->forms[$form] ?? ['max_claims' => 0, 'max_sentences' => 0, 'max_chars' => 0];
    }

    /**
     * Make adjacent sentences refer to the same entity without repeating its name, then keep the text inside the
     * volume contract of the requested answer form (rita_speech_volume).
     * The naming step is deliberately conservative: lists, fragments, unknown words and different subjects stay
     * unchanged; a pronoun is used only when the repeated name is the sentence-initial nominative noun, so the same
     * gender and number are guaranteed and no other entity has taken the subject position in between.
     */
    public function smooth(string $text, string $form = 'normal'): string
    {
        $text = $this->naming($text);
        return $this->fit($text, $form);
    }

    private function naming(string $text): string
    {
        if (str_contains($text, "\n") || !preg_match('/^\p{Lu}/u', $text)) return $text;
        $parts = preg_split('/(?<=[.!?])\s+(?=\p{Lu})/u', $text) ?: [];
        $parts = array_values(array_filter($parts, static fn($s, $i): bool => $i === 0 || $s !== $parts[$i - 1], ARRAY_FILTER_USE_BOTH));
        if (count($parts) < 2) return implode(' ', $parts);
        foreach ($this->say('copula') as $copula) {
            if (count($parts) < 2
                || !preg_match('/^(\p{Lu}[\p{L}-]*)\s+[—–-]\s+' . $copula . '\s+(\p{L}+)[.]$/u', $parts[0], $m)
                || !preg_match('/^' . preg_quote($m[1], '/') . '\s+[—–-]\s+' . preg_quote($m[2], '/') . '(?!\p{L})/u', $parts[1])) continue;
            $parts[1] = rtrim($parts[0], '.') . mb_substr($parts[1], mb_strlen($m[1]) + 3 + mb_strlen($m[2]));
            array_shift($parts);
            break;
        }
        $subject = null;
        $out = [];
        foreach ($parts as $part) {
            $first = preg_match('/^(\p{Lu}[\p{L}-]*)(?=\s+[—–-]\s|\s+\p{L})/u', $part, $m) ? $m[1] : null;
            $pronoun = $first === null || $first !== $subject ? null : $this->pronoun($first);
            if ($pronoun !== null) $part = $pronoun . mb_substr($part, mb_strlen($first));
            else $subject = $first;
            $out[] = $part;
        }
        return implode(' ', $out);
    }

    /**
     * Keep the text inside the data-driven volume contract of the form: the number of sentences and characters from
     * rita_speech_volume. `normal` carries no limit (0), so an ordinary answer is returned untouched. Sentences are
     * dropped whole; an over-long single sentence is cut at a word boundary, never inside a word.
     */
    public function fit(string $text, string $form = 'normal'): string
    {
        $form = $this->form($form);
        $volume = $this->volume($form);
        $maxSentences = (int)($volume['max_sentences'] ?? 0);
        $maxChars = (int)($volume['max_chars'] ?? 0);
        if ($maxSentences <= 0 && $maxChars <= 0) return $text;
        $parts = preg_split('/(?<=[.!?…])\s+/u', trim($text)) ?: [];
        if ($maxSentences > 0 && count($parts) > $maxSentences) $parts = array_slice($parts, 0, $maxSentences);
        $text = implode(' ', $parts);
        if ($maxChars <= 0 || mb_strlen($text) <= $maxChars) return $text;
        $kept = [];
        $length = 0;
        foreach ($parts as $part) {
            $add = $length === 0 ? mb_strlen($part) : mb_strlen($part) + 1;
            if ($length + $add > $maxChars) break;
            $kept[] = $part;
            $length += $add;
        }
        if ($kept !== []) return implode(' ', $kept);
        $cut = mb_substr($text, 0, $maxChars);
        return (string)preg_replace('/\s+\S*$/u', '', $cut);
    }

    private function say(string $kind): array
    {
        return array_column($this->mem->rows('SELECT say FROM rita_chat_rule WHERE kind = ? ORDER BY n', [$kind]), 'say');
    }

    private function pronoun(string $word): ?string
    {
        $path = __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
        if (!class_exists('RitaWord') && is_file($path)) require_once $path;
        if (!class_exists('RitaWord')) return null;
        foreach ((new RitaWord($this->mem))->analyze(mb_strtolower($word)) as $analysis) {
            if (($analysis['pos'] ?? '') !== 'NOUN' || !str_starts_with((string)$analysis['gram'], 'nom')) continue;
            $lemma = (new RitaWord($this->mem))->lemma((string)$analysis['lemma']);
            $gender = str_contains((string)$analysis['gram'], 'pl') ? 'pl' : (string)($lemma['gender'] ?? '');
            foreach ($this->mem->rows("SELECT key_name, say FROM rita_chat_rule WHERE kind = 'pronoun'") as $row) {
                if ((string)$row['key_name'] === $gender) return (string)$row['say'];
            }
        }
        return null;
    }

    private function audience(string $audience): string { return in_array($audience, ['engineer', 'schoolchild', 'general'], true) ? $audience : 'general'; }
    private function form(string $form): string { return in_array($form, ['one_word', 'two_sentences', 'normal'], true) ? $form : 'normal'; }
}
