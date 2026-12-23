<?php
declare(strict_types=1);

/**
 * Смысловой план ответа (f9-3-1, Rita/ai-engineer/36, раздел 3.1; 08-GENERATION, раздел 8; 88, СМ-35/37).
 *
 * Что сказать и в каком порядке: главное → обоснование → детали → оговорки → предложение следующего шага. Вид
 * ответа (answer_kind) читается из вида вопроса (rita_order discourse.kind), порядок частей и то, какие утверждения
 * попадают в какую часть, — строки rita_discourse_plan. Объём ответа — по намерению и сложности вопроса
 * (rita_discourse_volume): короткий вопрос — короткий ответ, просьба «объясни подробно» — развёрнутый.
 *
 * Код — только порядок и арифметика; русские слова и правила живут в Rita/kb/99-lang-compose.sql. На выходе каждое
 * утверждение получает поле _discourse_part (и _discourse_marker, если часть несёт своё слово), утверждения
 * выстраиваются по частям, а текст ответа остаётся за RitaSpeak (ментальные части — не готовые фразы).
 */
final class RitaDiscoursePlan
{
    public const PARTS = ['main', 'reason', 'detail', 'caveat', 'next'];

    private ?string $rulesGen = null;
    private array $rules = [];
    private ?string $orderGen = null;
    private array $kindMap = [];
    private array $partOrder = [];
    private array $cueForms = [];
    private array $thresholds = [];
    private ?string $volGen = null;
    private array $volumes = [];

    public function __construct(private RitaMemory $mem) {}

    /** Вид ответа по виду вопроса: rita_order discourse.kind; незнакомый — default (правила *). */
    public function answerKind(string $intention): string
    {
        $this->loadOrder();
        $kind = $this->kindMap[$intention] ?? 'default';
        return $kind === '' ? 'default' : $kind;
    }

    /**
     * Разложить утверждения по частям смыслового плана и выстроить их порядок; при желании — ужать по объёму.
     * @param list<array<string,mixed>> $claims утверждения речи (уже отобранные планом речи)
     * @param array{fit?: bool, form?: string, complexity?: string} $opts
     * @return array{kind: string, complexity: string, volume: array, order: list<string>, parts: array<string,list<array>>, claims: list<array<string,mixed>>}
     */
    public function plan(array $claims, string $intention, string $text = '', array $opts = []): array
    {
        $this->loadRules();
        $kind = $this->answerKind($intention);
        $assigned = [];
        foreach ($claims as $index => $claim) {
            if (!is_array($claim)) continue;
            [$part, $marker] = $this->pick($kind, (string)($claim['kind'] ?? ''), (string)($claim['status'] ?? ''));
            $claim['_discourse_part'] = $part;
            if ($marker !== '') $claim['_discourse_marker'] = $marker;
            $assigned[] = ['claim' => $claim, 'part' => $part, 'n' => $this->partOrderOf($kind, $part), 'index' => $index];
        }
        if ($assigned !== [] && !in_array('main', array_column($assigned, 'part'), true)) {
            $assigned[0]['part'] = 'main';
            $assigned[0]['claim']['_discourse_part'] = 'main';
        }
        usort($assigned, static fn(array $a, array $b): int => $a['n'] <=> $b['n'] ?: $a['index'] <=> $b['index']);
        $complexity = (string)($opts['complexity'] ?? $this->complexity($text, count($assigned)));
        $volume = $this->volume($kind, $complexity);
        if (($opts['fit'] ?? true) !== false) $assigned = $this->fit($assigned, $volume);
        $claimsOut = [];
        $parts = [];
        $order = [];
        foreach ($assigned as $row) {
            $claimsOut[] = $row['claim'];
            if (!isset($parts[$row['part']])) { $parts[$row['part']] = []; $order[] = $row['part']; }
            $parts[$row['part']][] = $row['claim'];
        }
        return ['kind' => $kind, 'complexity' => $complexity, 'volume' => $volume, 'order' => $order, 'parts' => $parts, 'claims' => $claimsOut];
    }

    /**
     * Объём ответа по намерению и сложности (rita_discourse_volume). Точное намерение сильнее общего, точная
     * сложность сильнее любой. Не найдено — нули (без предела).
     * @return array{max_parts: int, max_sentences: int, max_chars: int}
     */
    public function volume(string $intention, string $complexity = 'normal'): array
    {
        $this->loadVolume();
        $key = in_array($intention, ['yesno', 'define', 'measure', 'compare', 'explain', 'list', 'refuse', 'default'], true) ? $intention : $this->answerKind($intention);
        foreach ([[$key, $complexity], [$key, '*'], ['*', $complexity], ['*', '*']] as [$i, $c]) {
            if (isset($this->volumes[$i][$c])) return $this->volumes[$i][$c];
        }
        return ['max_parts' => 0, 'max_sentences' => 0, 'max_chars' => 0];
    }

    /** Сложность вопроса: просьба подробно — развёрнутый; иначе по числу утверждений и длине реплики. */
    public function complexity(string $text, int $claims = 0): string
    {
        $this->loadOrder();
        $lower = mb_strtolower($text);
        foreach ($this->cueForms as $form) {
            if ($form !== '' && preg_match('/(?<![\p{Cyrillic}])' . preg_quote($form, '/') . '(?![\p{Cyrillic}])/u', $lower) === 1) return 'detailed';
        }
        $t = $this->thresholds + ['simple_max_claims' => 1, 'normal_max_claims' => 3, 'simple_max_chars' => 48, 'normal_max_chars' => 180];
        $len = mb_strlen(trim($text));
        if ($claims <= (int)$t['simple_max_claims'] && $len <= (int)$t['simple_max_chars']) return 'simple';
        if ($claims <= (int)$t['normal_max_claims'] && $len <= (int)$t['normal_max_chars']) return 'normal';
        return 'detailed';
    }

    /** Часть смыслового плана для утверждения и её слово-маркер (если часть несёт оговорку). → [part, marker] */
    public function part(string $answerKind, array $claim): array
    {
        $this->loadRules();
        return $this->pick($answerKind, (string)($claim['kind'] ?? ''), (string)($claim['status'] ?? ''));
    }

    /**
     * Сгруппировать уже разложенные утверждения по частям в каноническом порядке.
     * @param list<array<string,mixed>> $claims
     * @return array<string, list<array<string,mixed>>>
     */
    public function sections(array $claims): array
    {
        $this->loadOrder();
        $out = [];
        foreach ($claims as $claim) {
            if (!is_array($claim)) continue;
            $part = (string)($claim['_discourse_part'] ?? 'main');
            $out[$part][] = $claim;
        }
        $sorted = [];
        foreach (self::PARTS as $part) if (isset($out[$part])) $sorted[$part] = $out[$part];
        foreach ($out as $part => $rows) if (!isset($sorted[$part])) $sorted[$part] = $rows;
        return $sorted;
    }

    /** Самый точный включённый правило для вида ответа и утверждения. → [part, marker] */
    private function pick(string $kind, string $claimKind, string $status): array
    {
        $best = null;
        $bestScore = -1;
        foreach ($this->rules as $rule) {
            $ak = (string)$rule['answer_kind'];
            if ($ak !== '*' && $ak !== $kind) continue;
            $hit = $this->kindsHit((string)$rule['kinds'], $claimKind, $status);
            if ($hit === null) continue;
            $score = ($ak === '*' ? 0 : 400) + ($hit === '*' ? 0 : 100) + (int)$rule['weight'];
            if ($score > $bestScore) { $bestScore = $score; $best = $rule; }
        }
        if ($best === null) return ['detail', ''];
        return [(string)$best['part'], (string)$best['marker']];
    }

    /** Совпал ли список kinds правила с видом или статусом утверждения. → совпавший вид, '*' или null. */
    private function kindsHit(string $kinds, string $kind, string $status): ?string
    {
        $generic = null;
        foreach (array_filter(array_map('trim', explode('|', $kinds)), static fn(string $s): bool => $s !== '') as $token) {
            if ($token === '*') { $generic = '*'; continue; }
            foreach ([$kind, $status] as $value) {
                if ($value === '') continue;
                if (str_ends_with($token, '*')) {
                    if (str_starts_with($value, substr($token, 0, -1))) return $token;
                } elseif (str_starts_with($token, '*')) {
                    if (str_ends_with($value, substr($token, 1))) return $token;
                } elseif ($value === $token || str_starts_with($value, $token . '_') || str_starts_with($value, $token . '.')) {
                    return $token;
                }
            }
        }
        return $generic;
    }

    /** Ужать план по объёму: число частей, число утверждений и знаки. Главное (первое) остаётся всегда. */
    private function fit(array $assigned, array $volume): array
    {
        $maxParts = (int)($volume['max_parts'] ?? 0);
        $maxSentences = (int)($volume['max_sentences'] ?? 0);
        $maxChars = (int)($volume['max_chars'] ?? 0);
        if ($maxParts <= 0 && $maxSentences <= 0 && $maxChars <= 0) return $assigned;
        $out = [];
        $parts = [];
        $chars = 0;
        foreach ($assigned as $row) {
            $part = (string)$row['part'];
            if ($out !== [] && $maxParts > 0 && !isset($parts[$part]) && count($parts) >= $maxParts) continue;
            if ($out !== [] && $maxSentences > 0 && count($out) >= $maxSentences) break;
            $len = $this->claimLength($row['claim']);
            if ($out !== [] && $maxChars > 0 && $chars + $len > $maxChars) continue;
            $out[] = $row;
            $parts[$part] = true;
            $chars += $len;
        }
        return $out === [] ? $assigned : $out;
    }

    private function claimLength(array $claim): int
    {
        $text = $claim['values']['text'] ?? ($claim['text'] ?? '');
        return is_string($text) ? mb_strlen($text) + 1 : 1;
    }

    private function partOrderOf(string $kind, string $part): int
    {
        foreach ($this->rules as $rule) {
            if ((string)$rule['answer_kind'] === $kind && (string)$rule['part'] === $part) return (int)$rule['n'];
        }
        return (int)($this->partOrder[$part] ?? 100);
    }

    private function loadRules(): void
    {
        $gen = $this->mem->tableGen('rita_discourse_plan');
        if ($this->rulesGen === $gen) return;
        try {
            $this->rules = $this->mem->rows('SELECT answer_kind, part, n, kinds, weight, enabled, marker FROM rita_discourse_plan WHERE enabled = 1');
        } catch (Throwable) {
            $this->rules = [];
        }
        $this->rulesGen = $gen;
    }

    private function loadOrder(): void
    {
        $gen = $this->mem->tableGen('rita_order');
        if ($this->orderGen === $gen) return;
        $this->kindMap = [];
        $this->partOrder = [];
        $this->cueForms = [];
        $this->thresholds = [];
        try {
            foreach ($this->mem->rows("SELECT tbl, key_name, n, dir FROM rita_order WHERE version = 1 AND tbl IN ('discourse.kind', 'discourse.part', 'discourse.detail_cue', 'discourse.complexity')") as $row) {
                $tbl = (string)$row['tbl'];
                $key = (string)$row['key_name'];
                $dir = (string)$row['dir'];
                if ($tbl === 'discourse.kind') $this->kindMap[$key] = $dir;
                elseif ($tbl === 'discourse.part') $this->partOrder[$key] = (int)$row['n'] ?: 100;
                elseif ($tbl === 'discourse.detail_cue') $this->cueForms[] = mb_strtolower($key);
                else $this->thresholds[$key] = $dir;
            }
        } catch (Throwable) {
            // нет строк — работают значения по умолчанию
        }
        if ($this->partOrder === []) $this->partOrder = ['main' => 10, 'reason' => 20, 'detail' => 30, 'caveat' => 40, 'next' => 50];
        $this->orderGen = $gen;
    }

    private function loadVolume(): void
    {
        $gen = $this->mem->tableGen('rita_discourse_volume');
        if ($this->volGen === $gen) return;
        $this->volumes = [];
        try {
            foreach ($this->mem->rows('SELECT intention, complexity, max_parts, max_sentences, max_chars FROM rita_discourse_volume') as $row) {
                $this->volumes[(string)$row['intention']][(string)$row['complexity']] = [
                    'max_parts' => (int)$row['max_parts'],
                    'max_sentences' => (int)$row['max_sentences'],
                    'max_chars' => (int)$row['max_chars'],
                ];
            }
        } catch (Throwable) {
            // нет таблицы — без предела
        }
        $this->volGen = $gen;
    }
}
