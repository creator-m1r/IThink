<?php
declare(strict_types=1);

/**
 * Рамка смысла реплики (Rita/fable-vsemogushchiy/01-UNDERSTANDING.md, алгоритмы А1 и А9): какие слова реплики
 * содержательные, какие из них объяснил выбранный ход (покрытие) и какое отношение картины мира названо словами
 * реплики (канон отношения — одно отношение, много слов). Слова — данные: rita_order (rsense.function, cover.query,
 * rsense.quant, rsense.shape, frame.query) и rita_rel_word. Здесь только порядок сопоставления.
 *
 *   content(sit)        → [{i, lemma, pos, role, np, concept, serious}] — содержательные слова реплики
 *   open(content, ход)  → слова, которые ход не объяснил (serious — сущность картины мира или число)
 *   frames(sit)         → кандидаты рамки: {rel, lemma, subj, obj, ask, polarity, quant, cover, query, roles, patch}
 *   quant(sit), shape(sit) — квантор вопроса и просьба о форме ответа
 *
 * Класс чистый: памяти не меняет, один разбор реплики (sit) — общий для всех методов.
 */
final class RitaFrame
{
    private static array $cache = [];
    private array $t;

    public function __construct(private RitaMemory $mem, private RitaWorld $world)
    {
        $gen = $mem->tableGen('rita_order') . '|' . $mem->tableGen('rita_rel_word');
        if ((self::$cache['gen'] ?? null) !== $gen) self::$cache = ['gen' => $gen] + $this->load();
        $this->t = self::$cache;
    }

    /** Таблицы правил — один раз на поколение данных (кэш по RitaMemory::tableGen, А16). */
    private function load(): array
    {
        $t = ['function' => [], 'cover' => [], 'quant' => [], 'shape' => [], 'fq' => [], 'rw' => [], 'guard' => [], 'cond' => [], 'num' => []];
        $rows = $this->mem->rows("SELECT tbl, key_name, dir FROM rita_order WHERE version = 1 AND tbl IN ('rsense.function','cover.query','rsense.quant','rsense.shape','frame.query','guard','cond.prep','shape.num') ORDER BY tbl, n");
        foreach ($rows as $r) {
            $k = (string)$r['key_name']; $d = (string)$r['dir'];
            switch ($r['tbl']) {
                case 'rsense.function': foreach (explode('|', $d) as $w) $t['function'][$w] = $k; break;
                case 'cover.query': $t['cover'][$k] = array_values(array_filter(array_map('trim', explode(',', $d)), fn($x) => $x !== '')); break;
                case 'rsense.quant': foreach (explode('|', $d) as $w) $t['quant'][$w] = $k; break;
                case 'rsense.shape': foreach (explode('|', $d) as $w) $t['shape'][] = [$k, preg_split('/\s+/u', trim($w))]; break;
                case 'frame.query': $t['fq'][$k] = $d; break;
                case 'guard': $t['guard'][$k] = $d; break;
                case 'cond.prep': foreach (explode('|', $d) as $w) $t['cond'][$w] = $k; break;
                case 'shape.num': $t['num'][$k] = (int)$d; break;
            }
        }
        try { $t['rw'] = $this->mem->rows("SELECT rel, lemma, frame, polarity FROM rita_rel_word WHERE status IN ('kb','confirmed') ORDER BY rel, lemma, frame"); }
        catch (Throwable) { $t['rw'] = []; }
        return $t;
    }

    public function on(string $guard): bool { return ($this->t['guard'][$guard] ?? 'off') === 'on'; }

    public function condOf(?string $prep): ?string { return $prep === null ? null : ($this->t['cond'][$prep] ?? null); }

    /** Составное имя: понятие группы названо вместе с зависимым словом («часть речи», «температура кипения»). */
    private function tailOf(array $np): string
    {
        $c = $np['concept'] ?? null;
        return is_string($c) ? mb_strtolower((string)($this->world->concept($c)['tail'] ?? '')) : '';
    }

    /** Номер группы, которой принадлежит слово: по главному слову, затем по признакам. */
    private function npOf(array $sit, string $lemma): ?int
    {
        // Зависимое слово составного имени принадлежит группе имени: «речи» в «часть речи» — не отдельная сущность.
        foreach ($sit['nps'] as $k => $np) {
            if (($np['head'] ?? null) !== $lemma || $k === 0 || ($np['prep'] ?? null) !== null) continue;
            $tail = $this->tailOf($sit['nps'][$k - 1]);
            if ($tail !== '' && mb_strpos($tail, mb_substr($lemma, 0, max(3, mb_strlen($lemma) - 2))) !== false) return $k - 1;
        }
        foreach ($sit['nps'] as $k => $np) if (($np['head'] ?? null) === $lemma) return $k;
        foreach ($sit['nps'] as $k => $np) foreach ((array)($np['mods'] ?? []) as $m) if ((is_array($m) ? ($m['lemma'] ?? null) : $m) === $lemma) return $k;
        return null;
    }

    private function worldConcept(?string $c, ?string $lemma): ?string
    {
        if (is_string($c) && preg_match('/^(obj|act|prop):/', $c) && $this->world->concept($c) !== null) return $c;
        if (is_string($c) && str_starts_with($c, 'new:') && $this->world->concept($c) !== null) return $c;
        return null;
    }

    /** А1. Содержательные слова реплики с ролью. */
    public function content(array $sit): array
    {
        $out = [];
        foreach ($sit['readings'] as $i => $r) {
            $lemma = mb_strtolower((string)($r['lemma'] ?? $r['word'] ?? ''));
            $pos = (string)($r['pos'] ?? '');
            $class = (string)($r['class'] ?? '');
            if ($lemma === '' || isset($this->t['function'][$lemma])) continue;
            if (in_array($pos, ['PREP', 'CONJ', 'PART', 'INTJ'], true)) continue;
            $k = null; $role = 'other'; $concept = null;
            if ($class === 'question') $role = 'qword';
            elseif ($pos === 'VERB') $role = 'verb';
            elseif (($k = $this->npOf($sit, $lemma)) !== null) {
                $np = $sit['nps'][$k];
                $role = ($np['head'] ?? null) === $lemma ? preg_replace('/_\d+$/', '', (string)($np['role'] ?? 'other')) : 'mod';
                $concept = ($np['head'] ?? null) === $lemma ? $this->worldConcept($np['concept'] ?? null, $lemma) : null;
                if (is_string($np['concept'] ?? null) && str_starts_with((string)$np['concept'], 'ptr:')) $role = 'ref';
            } elseif ($pos === 'NUM' || preg_match('/^\d/', $lemma)) $role = 'num';
            elseif ($pos === 'ADV') $role = 'adv';
            elseif ($pos === 'ADJ') $role = 'mod';
            elseif ($pos === 'PRON') $role = 'ref';
            $serious = ($concept !== null && !in_array($role, ['mod', 'ref'], true)) || $role === 'num';
            $out[] = ['i' => $i, 'lemma' => $lemma, 'pos' => $pos, 'role' => $role, 'np' => $k, 'concept' => $concept, 'serious' => $serious];
        }
        return $out;
    }

    /** Знает ли таблица покрытия этот ход: ход без строки считается объясняющим всё (сторож его не трогает). */
    public function known(string $query): bool { return isset($this->t['cover'][$query]); }

    /** А1. Слова, не объяснённые ходом: → [used, open]. Признак (mod) покрыт вместе со своей группой. */
    public function open(array $content, string $query): array
    {
        $roles = $this->t['cover'][$query] ?? null;
        if ($roles === null || in_array('*', $roles, true)) return [$content, []];
        $used = []; $open = []; $npUsed = [];
        foreach ($content as $w) if (in_array($w['role'], $roles, true) && $w['np'] !== null) $npUsed[$w['np']] = true;
        foreach ($content as $w) {
            $ok = in_array($w['role'], $roles, true) || ($w['role'] === 'mod' && $w['np'] !== null && isset($npUsed[$w['np']])) || $w['role'] === 'ref';
            if ($ok) $used[] = $w; else $open[] = $w;
        }
        return [$used, $open];
    }

    public static function seriousCount(array $open): int { return count(array_filter($open, fn($w) => $w['serious'])); }

    public static function lemmas(array $words): array { return array_values(array_map(fn($w) => $w['lemma'], $words)); }

    /** Квантор вопроса (rsense.quant): all, some, typical, none или null. */
    public function quant(array $sit): ?string
    {
        foreach ($sit['readings'] as $r) {
            $l = mb_strtolower((string)($r['lemma'] ?? $r['word'] ?? ''));
            if (isset($this->t['quant'][$l])) return $this->t['quant'][$l];
        }
        return null;
    }

    /**
     * Просьба о форме ответа (rsense.shape): → {len?, sentences?, audience?, layout?, words: номера слов просьбы}.
     * Выражение сравнивается по леммам подряд; N — числительное или число.
     */
    public function shape(array $sit): array
    {
        $lem = array_map(fn($r) => mb_strtolower((string)($r['lemma'] ?? $r['word'] ?? '')), $sit['readings']);
        $raw = array_map(fn($r) => mb_strtolower((string)($r['word'] ?? '')), $sit['readings']);
        $shape = ['words' => []];
        foreach ($this->t['shape'] as [$key, $pat]) {
            $n = count($pat);
            for ($i = 0; $i + $n <= count($lem); $i++) {
                $num = null; $ok = true;
                foreach ($pat as $j => $p) {
                    if ($p === 'N') {
                        $num = $this->t['num'][$lem[$i + $j]] ?? $this->t['num'][$raw[$i + $j]] ?? (ctype_digit($raw[$i + $j]) ? (int)$raw[$i + $j] : null);
                        if ($num === null) { $ok = false; break; }
                    } else {
                        // «ребёнок@dat» — слово в роли адресата (дательный падеж), а не темы: решает роль, не само слово.
                        [$pw, $pc] = explode('@', $p, 2) + [1 => null];
                        if ($lem[$i + $j] !== $pw && $raw[$i + $j] !== $pw) { $ok = false; break; }
                        if ($pc !== null && array_filter((array)($sit['readings'][$i + $j]['gram'] ?? []), fn($g) => str_starts_with((string)$g, $pc)) === []) { $ok = false; break; }
                    }
                }
                if (!$ok) continue;
                [$field, $val] = explode(':', $key, 2);
                $shape[$field] ??= $val === 'N' ? $num : $val;
                for ($j = 0; $j < $n; $j++) $shape['words'][] = $i + $j;
                break;
            }
        }
        return $shape;
    }

    /** Подходит ли группа под место рамки: «gen», «у+gen», «из+gen/из-за+gen», «inf» (инфинитив — не группа). */
    private function fits(array $np, string $spec): bool
    {
        foreach (explode('/', $spec) as $alt) {
            [$prep, $case] = str_contains($alt, '+') ? explode('+', $alt, 2) : [null, $alt];
            if (($np['prep'] ?? null) !== $prep) continue;
            if ($case === 'any' || in_array($case === 'loc' ? 'prep' : $case, (array)($np['cases'] ?? []), true)) return true;
        }
        return false;
    }

    /**
     * А9. Кандидаты рамки по канону отношения. Рамка управления — места через пробел: S:… — субъект отношения,
     * O:… — объект, N — слово отношения само стоит на месте объекта («части стола»), Q — нужно вопросительное слово.
     * Место без группы занимает вопрос (или просьба назвать) — о нём и спрашивают. Кандидат годен, когда все названные
     * группы — понятия картины мира и все содержательные слова реплики объяснены.
     */
    public function frames(array $sit, array $content): array
    {
        if ($this->t['rw'] === []) return [];
        $lem = [];
        foreach ($sit['readings'] as $i => $r) $lem[mb_strtolower((string)($r['lemma'] ?? $r['word'] ?? ''))] = $i;
        $asked = $sit['qword'] !== null;
        $imper = array_filter($sit['verbs'], fn($v) => str_starts_with((string)($v['grams'][0] ?? ''), 'imper')) !== [];
        $infs = array_values(array_filter($sit['verbs'], fn($v) => in_array('inf', (array)$v['grams'], true)));
        $out = [];
        foreach ($this->t['rw'] as $row) {
            $lemma = (string)$row['lemma'];
            if (!isset($lem[$lemma])) continue;
            $relNp = $this->npOf($sit, $lemma);
            if ($relNp !== null && $this->tailOf($sit['nps'][$relNp]) !== '') continue;   // слово — часть составного имени, а не отношение
            $slots = preg_split('/\s+/u', trim((string)$row['frame'])) ?: [];
            $bind = ['S' => null, 'O' => null]; $inf = null; $needQ = false; $noun = false; $rest = false; $fail = false; $free = [];
            foreach ($slots as $s) {
                if ($s === 'Q') { $needQ = true; continue; }
                if ($s === 'N') { $noun = true; continue; }
                if ($s === 'R') { $rest = true; continue; }
                [$slot, $spec] = explode(':', $s, 2);
                if ($spec === 'inf') {
                    $cand = array_values(array_filter($infs, fn($v) => $v['lemma'] !== $lemma));
                    if ($cand === []) { $free[] = $slot; continue; }
                    $inf = $cand[0]; $bind[$slot] = 'inf';
                    continue;
                }
                $hit = null;
                foreach ($sit['nps'] as $k => $np) {
                    if ($k === $relNp && ($np['head'] ?? null) === $lemma) continue;
                    if (in_array($k, $bind, true)) continue;
                    if (is_string($np['concept'] ?? null) && str_starts_with((string)$np['concept'], 'q:')) continue;
                    if ($this->fits($np, $spec)) { $hit = $k; break; }
                }
                if ($hit === null) $free[] = $slot; else $bind[$slot] = $hit;
            }
            if ($noun && ($relNp === null || ($sit['nps'][$relNp]['head'] ?? null) !== $lemma)) continue;
            if ($needQ && !$asked) continue;
            if (count($free) > 1) continue;
            // Свободное место — предмет вопроса: нужен вопрос, просьба назвать или слово-отношение на месте объекта.
            $ask = $free === [] ? 'check' : ($free[0] === 'O' ? 'obj' : 'subj');
            if ($ask !== 'check' && !$asked && !$imper) continue;
            if ($noun) { if ($free !== []) continue; $ask = 'obj'; }   // слово отношения само стоит на месте объекта
            if ($bind['S'] === null && $ask !== 'subj' && !$rest) continue;
            $sC = is_int($bind['S']) ? $this->worldConcept($sit['nps'][$bind['S']]['concept'] ?? null, null) : null;
            if (is_int($bind['S']) && $sC === null) continue;
            $oC = is_int($bind['O']) ? $this->worldConcept($sit['nps'][$bind['O']]['concept'] ?? null, null) : null;
            if (is_int($bind['O']) && $oC === null) continue;
            // Покрытие: слово отношения, группы мест, вопросительное слово, глагол просьбы, инфинитив действия.
            $npsUsed = array_values(array_filter([$bind['S'], $bind['O'], $noun ? $relNp : null], 'is_int'));
            $open = [];
            foreach ($content as $w) {
                $covered = $w['lemma'] === $lemma || $w['role'] === 'qword' || $w['role'] === 'ref'
                    || ($w['np'] !== null && in_array($w['np'], $npsUsed, true))
                    || ($w['role'] === 'verb' && ($imper || ($inf !== null && $w['lemma'] === $inf['lemma']) || $noun))
                    || ($noun && $w['role'] === 'adv');
                if (!$covered && !$rest) $open[] = $w;
            }
            if (self::seriousCount($open) > 0 || count($open) > 1) continue;
            $fq = $this->t['fq'][$row['rel'] . '.' . $ask] ?? null;
            if ($fq === null) continue;
            $out[] = ['rel' => (string)$row['rel'], 'lemma' => $lemma, 'subj' => $sC, 'obj' => $oC, 'inf' => $inf['lemma'] ?? null, 'ask' => $ask,
                'polarity' => ((string)$row['polarity'] === '-') !== (($sit['neg'] ?? 'no') === 'yes') ? '-' : '+',
                'np' => $bind, 'open' => self::lemmas($open), 'rule' => "rita_rel_word:{$row['rel']}|{$lemma}|{$row['frame']}", 'do' => $fq];
        }
        // Больше объяснённых слов — выше; при равенстве — порядок таблицы (детерминизм).
        usort($out, fn($a, $b) => count($a['open']) <=> count($b['open']));
        return $out;
    }
}
