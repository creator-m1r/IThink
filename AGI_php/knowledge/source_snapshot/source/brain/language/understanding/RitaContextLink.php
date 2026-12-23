<?php
declare(strict_types=1);

require_once __DIR__ . '/../../infra/RitaMemory.php';
require_once __DIR__ . '/../../infra/RitaTrace.php';
require_once __DIR__ . '/../../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../../perception/RitaPerceive.php';
require_once __DIR__ . '/RitaBoard.php';
require_once __DIR__ . '/RitaSentence.php';

/**
 * Связь с контекстом разговора (Ф9-L2, f9-2-3; Rita/docs/05-SENTENCE.md, раздел 7; Rita/ai-engineer/36 §2 п.3):
 * местоимения и указания на прежние реплики (`rita_board`), эллипсис (короткая реплика продолжает прежнюю мысль),
 * тема и рема (что уже известно, что новое), «а если в два раза больше?» — пересчёт прежнего числового ответа, а
 * также лучшее чтение некорректной или обрезанной формулировки со списком альтернатив и весами.
 *
 * Слова и нормы — строки SQL: rita_context_pronoun (местоимение → разряд, число, род), rita_context_scale
 * (оборот → множитель и действие), rita_context_cue (слово-зацепка), rita_context_weight (вес альтернативы).
 * Код только применяет порядок над разбором RitaSentence и сохранённым листом прежних реплик и не держит русских слов.
 *
 * Настоящий путь: RitaThink → RitaContextLink::resolve (шлюз context.scale и разбор связи реплик в каждом ответе).
 *
 * → { format, turn, previous, pronouns: [{word, lemma, kind, antecedent, score, basis}],
 *     ellipsis: ?{predicate, roles, cue, from}, theme: {topic, previous_topic, given, new, rheme},
 *     scale: ?{phrase, factor, op, base, value, what, from},
 *     readings: [{kind, score, uses}], best, unresolved }
 */
final class RitaContextLink
{
    private ?array $pronouns = null;
    private ?array $scales = null;
    private ?array $cues = null;
    private ?array $weights = null;

    public function __construct(private RitaMemory $mem, private RitaWord $word,
        private ?RitaSentence $sentence = null, private ?RitaPerceive $perceive = null) {}

    /**
     * Связать текущую реплику с прежними листами собеседника. $turn — номер текущей реплики; прежние листы ищутся
     * в базе на несколько шагов назад. $sit — готовый разбор (иначе разбирается здесь же).
     */
    public function resolve(string $session, int $turn, string $text, ?array $sit = null): array
    {
        $this->load();
        $out = ['format' => 'rita-context-link/1', 'turn' => $turn, 'previous' => null, 'pronouns' => [],
            'ellipsis' => null, 'theme' => ['topic' => null, 'previous_topic' => null, 'given' => [], 'new' => [], 'rheme' => []],
            'scale' => null, 'readings' => [], 'best' => 'literal', 'unresolved' => []];
        if (trim($text) === '') return $out;
        $sit ??= $this->parse($text);
        $prev = $this->previous($session, $turn);
        $prevSit = $prev['sit'] ?? [];
        $out['previous'] = $prev['turn'] ?? null;

        $out['pronouns'] = $this->pronounLinks($sit, $prevSit, $out['unresolved']);
        $out['ellipsis'] = $this->ellipsis($sit, $prevSit, $text, $prev['turn'] ?? null, $out['unresolved']);
        $out['theme'] = $this->theme($sit, $prevSit);
        $out['scale'] = $this->scale($text, $session, $turn, $out['unresolved']);

        $out['readings'] = $this->readings($sit, $out);
        $out['best'] = $out['readings'][0]['kind'] ?? 'literal';
        return $out;
    }

    /** Оборот увеличения или уменьшения в короткой реплике: ['phrase','factor','op','key'] или null. */
    public function scalePhrase(string $text): ?array
    {
        $this->load();
        $tokens = $this->tokens($text);
        if ($tokens === []) return null;
        $best = null; $bestLen = 0;
        foreach ($this->scales as $row) {
            $phrase = $this->tokens((string)$row['form']);
            $n = count($phrase);
            if ($n === 0 || $n < $bestLen) continue;
            if (!$this->containsRun($tokens, $phrase)) continue;
            if ($n === $bestLen && (int)$row['n'] >= (int)($best['n'] ?? PHP_INT_MAX)) continue;
            $best = $row; $bestLen = $n;
        }
        return $best === null ? null : ['phrase' => (string)$best['form'], 'factor' => (float)$best['factor'],
            'op' => (string)$best['op'], 'key' => (string)$best['form']];
    }

    /** Вес альтернативы вида чтения (rita_context_weight) или запасное значение. */
    public function weight(string $kind): float
    {
        $this->load();
        return (float)($this->weights[$kind] ?? 0.5);
    }

    // ── Местоимения ──────────────────────────────────────────────────────────────────────────────────────────────

    /** @param list<string> $unresolved */
    private function pronounLinks(array $sit, array $prevSit, array &$unresolved): array
    {
        if ($prevSit === []) return [];
        $prevGroups = $this->groups($prevSit);
        if ($prevGroups === []) return [];
        $prevWords = $this->words($prevSit);
        $out = [];
        foreach ($this->words($sit) as $w) {
            if (($w['pos'] ?? '') !== 'PRON') continue;
            foreach ($this->lemmaCandidates($w) as $lemma) {
                if (!isset($this->pronouns[$lemma])) continue;
                $entry = $this->pronouns[$lemma];
                [$ante, $score, $basis] = $this->antecedent($entry, $prevGroups, $prevWords);
                if ($ante === null) { $unresolved[] = 'pronoun:' . $lemma; continue; }
                $out[] = ['word' => (string)$w['word'], 'lemma' => $lemma, 'kind' => (string)$entry['kind'],
                    'antecedent' => $ante, 'score' => round($score, 3), 'basis' => $basis];
                break;
            }
        }
        return $out;
    }

    /**
     * Ближайшая подходящая по роду и числу прежняя сущность. Указания «это/тот/там/тогда» берут последнюю
     * содержательную группу, личные местоимения — последнюю согласованную по числу и роду.
     * → [лемма предшественника|null, вес, основание]
     */
    private function antecedent(array $entry, array $groups, array $words): array
    {
        $kind = (string)$entry['kind'];
        $number = (string)($entry['number'] ?? '');
        $gender = (string)($entry['gender'] ?? '');
        $last = null; $best = null; $bestScore = 0.0; $basis = 'last';
        foreach (array_reverse($groups) as $g) {
            $head = (string)($g['head'] ?? '');
            if ($head === '' || str_starts_with((string)($g['concept'] ?? ''), 'ptr:')) continue;
            $surface = $this->surfaceOf($head, $words);
            $gn = $this->genderNumber($surface !== '' ? $surface : $head);
            $last ??= $head;
            if ($kind === 'person' || $kind === 'reflexive') {
                $numOk = $number === '' || $gn['number'] === '' || $gn['number'] === $number;
                $genOk = $gender === '' || $gn['gender'] === '' || $gn['gender'] === $gender;
                if ($numOk && $genOk && ($number !== '' || $gender !== '')) { $score = 1.0; }
                elseif ($numOk) { $score = 0.6; }
                else { $score = 0.2; }
                if ($score > $bestScore) { $best = $head; $bestScore = $score; $basis = $numOk && $genOk ? 'number_gender' : ($numOk ? 'number' : 'weak'); }
                continue;
            }
            // Указания и обстоятельства: последняя содержательная группа, род и число не решают.
            $score = $kind === 'same' ? 0.85 : ($kind === 'this' ? 0.8 : 0.6);
            if ($score > $bestScore) { $best = $head; $bestScore = $score; $basis = $kind; }
        }
        if ($best !== null && $bestScore >= 0.5) return [$best, $bestScore, $basis];
        if ($last !== null && $kind !== 'person' && $kind !== 'reflexive') return [$last, 0.4, 'last'];
        return [null, 0.0, ''];
    }

    // ── Эллипсис ─────────────────────────────────────────────────────────────────────────────────────────────────

    /** Короткая реплика без сказуемого после слова-зацепки продолжает прежнюю мысль: предикат и роли из прошлого. */
    private function ellipsis(array $sit, array $prevSit, string $text, ?int $prevTurn, array &$unresolved): ?array
    {
        if ($prevSit === [] || $prevTurn === null) return null;
        if (($sit['verb'] ?? null) !== null) return null;
        $content = array_values(array_filter($this->words($sit), fn($w) => in_array((string)($w['pos'] ?? ''), ['NOUN', 'PRON', 'PROPN', 'ADJ', 'NUM'], true)));
        if ($content === [] || count($content) > 5) return null;
        $cue = $this->cue($text);
        if ($cue === null) return null;
        $roles = [];
        foreach ($this->groups($prevSit) as $g) {
            if (($g['head'] ?? null) === null) continue;
            $roles[] = ['head' => (string)$g['head'], 'role' => (string)($g['role'] ?? ''), 'concept' => $g['concept'] ?? null];
        }
        if ($roles === [] && ($prevSit['verb'] ?? null) === null) return null;
        return ['predicate' => $prevSit['verb'] ?? null, 'roles' => $roles, 'cue' => $cue, 'from' => $prevTurn];
    }

    /** Слово-зацепка в начале реплики (rita_context_cue) или null. */
    private function cue(string $text): ?string
    {
        foreach ($this->tokens($text) as $t) return $this->cues[$t] ?? null;
        return null;
    }

    // ── Тема и рема ──────────────────────────────────────────────────────────────────────────────────────────────

    /** Тема — о чём реплика (подлежащее или первая группа), рема — что нового она сообщает. */
    private function theme(array $sit, array $prevSit): array
    {
        $groups = $this->groups($sit);
        $prevGroups = $this->groups($prevSit);
        $known = [];
        foreach ($this->words($prevSit) as $w) {
            $l = $this->norm((string)($w['lemma'] ?? ''));
            if ($l !== '') $known[$l] = true;
        }
        foreach ($prevGroups as $g) {
            $l = $this->norm((string)($g['head'] ?? ''));
            if ($l !== '') $known[$l] = true;
        }
        $given = []; $new = [];
        foreach ($groups as $g) {
            $l = $this->norm((string)($g['head'] ?? ''));
            if ($l === '') continue;
            if (isset($known[$l]) || isset($known[$this->norm((string)($g['concept'] ?? ''))])) $given[] = $l;
            else $new[] = $l;
        }
        $topic = null;
        foreach ($groups as $g) if ((string)($g['role'] ?? '') === 'subj') { $topic = $this->norm((string)($g['head'] ?? '')); break; }
        if ($topic === null) $topic = $this->norm((string)($groups[0]['head'] ?? '')) ?: null;
        $prevTopic = null;
        foreach ($prevGroups as $g) if ((string)($g['role'] ?? '') === 'subj') { $prevTopic = $this->norm((string)($g['head'] ?? '')); break; }
        if ($prevTopic === null) $prevTopic = $this->norm((string)($prevGroups[0]['head'] ?? '')) ?: null;
        return ['topic' => $topic ?: null, 'previous_topic' => $prevTopic ?: null,
            'given' => array_values(array_unique($given)), 'new' => array_values(array_unique($new)),
            'rheme' => array_values(array_unique($new))];
    }

    // ── Масштаб: «а если в два раза больше?» ─────────────────────────────────────────────────────────────────────

    /** Пересчёт прежнего числового ответа на новый масштаб (последнее решение разговора в rita_board). */
    private function scale(string $text, string $session, int $turn, array &$unresolved): ?array
    {
        $phrase = $this->scalePhrase($text);
        if ($phrase === null) return null;
        $sol = $this->lastSolution($session, $turn);
        if ($sol === null) { $unresolved[] = 'scale:base'; return null; }
        $base = $this->answerNumber((string)($sol['answer'] ?? ''));
        if ($base === null) { $unresolved[] = 'scale:base'; return null; }
        $factor = (float)$phrase['factor'];
        if ($factor <= 0.0) return null;
        $value = $phrase['op'] === 'div' ? $base / $factor : $base * $factor;
        return ['phrase' => $phrase['phrase'], 'factor' => $factor, 'op' => $phrase['op'],
            'base' => $base, 'value' => $value, 'what' => $this->answerWhat((string)($sol['answer'] ?? '')),
            'from' => (int)($sol['turn'] ?? 0)];
    }

    /** Последнее решение прежних реплик: из листа (solution) или из вывода блока solve. */
    private function lastSolution(string $session, int $turn): ?array
    {
        for ($t = $turn - 1, $k = 0; $t >= 1 && $k < 6; $t--, $k++) {
            foreach (RitaBoard::load($this->mem, $session, $t) as $row) {
                if (($row['kind'] ?? '') === 'solution' && is_array($row['body'] ?? null)) {
                    return $row['body'] + ['turn' => $t];
                }
            }
        }
        foreach (RitaBoard::history($this->mem, $session, 'solve', 6) as $h) {
            if (is_array($h['body'] ?? null)) return $h['body'] + ['turn' => (int)($h['turn'] ?? 0)];
        }
        return null;
    }

    private function answerNumber(string $answer): ?float
    {
        if (preg_match_all('/-?\d+(?:[.,]\d+)?/u', $answer, $m) === false || $m[0] === []) return null;
        $last = (string)end($m[0]);
        return (float)str_replace(',', '.', $last);
    }

    /** Что именно пересчитывается: первое содержательное слово ответа (название величины). */
    private function answerWhat(string $answer): string
    {
        if (preg_match('/\p{L}+/u', $answer, $m) !== 1) return '';
        return mb_strtolower($m[0]);
    }

    // ── Лучшее чтение и веса альтернатив ────────────────────────────────────────────────────────────────────────

    /** @return list<array{kind:string, score:float, uses:list<string>}> */
    private function readings(array $sit, array $ctx): array
    {
        $out = [];
        $broken = 0; $unknown = [];
        foreach ($this->words($sit) as $w) {
            if (($w['pos'] ?? '') === 'X' || ($w['lemma'] ?? null) === null) { $broken++; $unknown[] = (string)($w['word'] ?? ''); }
        }
        $literal = $this->weight('literal');
        if ($broken > 0) $literal = max(0.1, $literal - 0.08 * $broken) + $this->weight('broken') * 0.1;
        $out[] = ['kind' => 'literal', 'score' => round($literal, 3), 'uses' => $unknown === [] ? [] : ['unknown:' . implode(',', $unknown)]];

        if ($ctx['pronouns'] !== []) {
            $max = 0.0;
            foreach ($ctx['pronouns'] as $p) $max = max($max, (float)$p['score']);
            $out[] = ['kind' => 'pronoun', 'score' => round($this->weight('pronoun') + 0.35 * $max, 3),
                'uses' => array_map(fn($p) => (string)$p['word'] . '=' . (string)$p['antecedent'], $ctx['pronouns'])];
        }
        if ($ctx['ellipsis'] !== null) {
            $out[] = ['kind' => 'ellipsis', 'score' => round($this->weight('ellipsis'), 3),
                'uses' => array_map(fn($r) => (string)$r['head'] . ':' . (string)$r['role'], (array)$ctx['ellipsis']['roles'])];
        }
        if ($ctx['scale'] !== null) {
            $out[] = ['kind' => 'scale', 'score' => round($this->weight('scale'), 3),
                'uses' => [(string)$ctx['scale']['phrase'], 'base=' . $this->numText((float)$ctx['scale']['base']) . '->' . $this->numText((float)$ctx['scale']['value'])]];
        }
        usort($out, fn($a, $b) => $b['score'] <=> $a['score'] ?: strcmp((string)$a['kind'], (string)$b['kind']));
        return $out;
    }

    // ── Разбор и прежние листы ───────────────────────────────────────────────────────────────────────────────────

    private function parse(string $text): array
    {
        try {
            $this->sentence ??= new RitaSentence($this->word, $this->mem, new RitaTrace(),
                fn(string $l): bool => $this->word->senses($l) !== []);
            return $this->sentence->understand(($this->perceive ??= new RitaPerceive())->units($text));
        } catch (Throwable) {
            return ['readings' => [], 'nps' => [], 'verb' => null];
        }
    }

    /** Ближайший прежний лист собеседника с разбором предложения (до трёх реплик назад). */
    private function previous(string $session, int $turn): array
    {
        for ($t = $turn - 1, $k = 0; $t >= 1 && $k < 3; $t--, $k++) {
            $sit = null;
            foreach (RitaBoard::load($this->mem, $session, $t) as $row) if (($row['kind'] ?? '') === 'sit' && is_array($row['body'] ?? null)) $sit = $row['body'];
            if ($sit !== null) return ['turn' => $t, 'sit' => $sit];
        }
        return [];
    }

    /** Слова разбора: у живого — readings, у сохранённого — компактный words. */
    private function words(array $sit): array
    {
        if (isset($sit['readings'])) return array_map(fn($r) => ['word' => (string)($r['word'] ?? ''), 'lemma' => $r['lemma'] ?? null,
            'pos' => (string)($r['pos'] ?? ''), 'concept' => $r['concept'] ?? null], (array)$sit['readings']);
        $out = [];
        foreach ((array)($sit['words'] ?? []) as $w) $out[] = ['word' => (string)($w[0] ?? ''), 'lemma' => $w[1] ?? null,
            'pos' => (string)($w[2] ?? ''), 'concept' => $w[3] ?? null];
        return $out;
    }

    private function groups(array $sit): array { return (array)($sit['nps'] ?? $sit['groups'] ?? []); }

    /** Все леммы разборов словоформы: местоимение может быть омонимично («его» — он и оно). */
    private function lemmaCandidates(array $w): array
    {
        $out = [];
        if (($w['lemma'] ?? null) !== null) $out[$this->norm((string)$w['lemma'])] = true;
        foreach ($this->word->analyze($this->norm((string)($w['word'] ?? ''))) as $a) {
            if (($a['pos'] ?? '') === 'PRON' && ($a['lemma'] ?? '') !== '') $out[$this->norm((string)$a['lemma'])] = true;
        }
        return array_keys($out);
    }

    /** Род и число существительного по словоформе. → ['gender' => m|f|n|'', 'number' => sg|pl|''] */
    private function genderNumber(string $word): array
    {
        foreach ($this->word->analyze($this->norm($word)) as $a) {
            if (!in_array((string)($a['pos'] ?? ''), ['NOUN', 'PROPN'], true)) continue;
            $gram = (string)($a['gram'] ?? '');
            $number = str_contains($gram, '_pl') ? 'pl' : (str_contains($gram, '_sg') ? 'sg' : '');
            return ['gender' => (string)($a['gender'] ?? ''), 'number' => $number];
        }
        return ['gender' => '', 'number' => ''];
    }

    /** Словоформа прежней группы по её лемме: последняя в прежней реплике. */
    private function surfaceOf(string $lemma, array $words): string
    {
        $lemma = $this->norm($lemma); $found = '';
        foreach ($words as $w) if ($this->norm((string)($w['lemma'] ?? '')) === $lemma && ($w['word'] ?? '') !== '') $found = (string)$w['word'];
        return $found !== '' ? $found : $lemma;
    }

    /** Слова реплики в нижнем регистре без знаков: только буквы и цифры. */
    private function tokens(string $text): array
    {
        $low = RitaWord::norm($text);
        $parts = preg_split('/[^\p{L}\p{N}]+/u', $low, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        return array_values($parts);
    }

    /** Идёт ли фраза словами подряд в реплике. */
    private function containsRun(array $tokens, array $phrase): bool
    {
        $n = count($phrase);
        for ($i = 0, $m = count($tokens) - $n; $i <= $m; $i++) if (array_slice($tokens, $i, $n) === $phrase) return true;
        return false;
    }

    /** Число для ответа: без лишних нулей, десятичная часть через запятую. */
    private function numText(float $v): string
    {
        $s = abs($v - round($v)) < 1e-9 ? (string)(int)round($v) : rtrim(rtrim(number_format($v, 3, '.', ''), '0'), '.');
        return str_replace('.', ',', $s);
    }

    private function norm(string $s): string { return RitaWord::norm($s); }

    private function load(): void
    {
        if ($this->pronouns !== null) return;
        $this->pronouns = []; $this->scales = []; $this->cues = []; $this->weights = [];
        try { foreach ($this->mem->rows('SELECT form, kind, number, gender FROM rita_context_pronoun') as $r) $this->pronouns[$this->norm((string)$r['form'])] = $r; } catch (Throwable) {}
        try { foreach ($this->mem->rows('SELECT form, factor, op, n FROM rita_context_scale ORDER BY n') as $r) $this->scales[] = $r; } catch (Throwable) {}
        try { foreach ($this->mem->rows('SELECT form, kind FROM rita_context_cue') as $r) $this->cues[$this->norm((string)$r['form'])] = (string)$r['kind']; } catch (Throwable) {}
        try { foreach ($this->mem->rows('SELECT kind, weight FROM rita_context_weight') as $r) $this->weights[(string)$r['kind']] = (float)$r['weight']; } catch (Throwable) {}
    }
}
