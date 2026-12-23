<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';
require_once __DIR__ . '/../infra/RitaTrace.php';
require_once __DIR__ . '/../knowledge/rules/RitaBranch.php';
require_once __DIR__ . '/../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../knowledge/world/RitaWorld.php';

/**
 * Интуиция Риты (Rita/docs/34-INTUITION.md, D-240k; 21-AUTONOMY-LAB, событие typing; 07-THINKING, раздел 7):
 * быстрая догадка до полного вывода. По готовой части текста Рита называет вероятную тему и вид вопроса, а если
 * ответ уже есть в памяти — готовит его. Догадка всегда статуса hypothesis: она не выдаётся за знание и не идёт
 * в вывод; ответ, подготовленный из памяти, несёт свой настоящий статус и адреса.
 *
 * Основания — только записи памяти, и каждое названо адресом:
 *   1) готовый вопрос самой реплики (слова вопроса) — самый сильный признак;
 *   2) опыт: какие виды вопросов задавали об этом понятии (rita_episode), затем — о понятиях того же рода;
 *   3) типичные поля класса понятия (rita_class_slot) — «о чём у таких вещей обычно спрашивают»;
 *   4) прямые связи понятия (rita_relation);
 *   5) строение похожего понятия того же рода — перенос догадки, если своих связей мало.
 *
 * Выбор делает таблица ветвлений layer.estimate.intuition: без её строки «layer:guess» модуль не работает.
 * Слова, подписи, шаблон догадки и виды вопросов — данные (Rita/kb/99-brain-intuition.sql); здесь только порядок
 * действий. Вызов — RitaThink::think(..., ['event' => 'typing']) и CLI/HTTP события typing.
 */
final class RitaIntuition
{
    /** @var array<string, string> вид вопроса → подпись («умения») */
    private array $label = [];
    /** @var array<string, int> вид вопроса → порядок в данных */
    private array $kindOrder = [];
    /** @var array<string, array{kind: string, n: int}> слово вопроса → вид */
    private array $word = [];
    /** @var array<string, string> rita_episode.query → вид вопроса */
    private array $query = [];
    /** @var array<string, string> связь мира → вид вопроса */
    private array $rel = [];
    /** @var array<string, string> вид вопроса → связь мира для готового ответа */
    private array $prepare = [];
    /** @var array<string, string> ключ шаблона → текст с {label} и {topic} */
    private array $hint = [];
    /** @var array<string, true> слова, которые темой не считаются */
    private array $skip = [];
    private ?RitaWorld $world = null;

    /** @param ?\Closure(): RitaWorld $worldFn картина мира берётся лениво: только когда догадка до неё дошла */
    public function __construct(private RitaMemory $mem, private RitaWord $wordObj, private ?\Closure $worldFn = null,
        private ?RitaTrace $trace = null)
    {
        $rows = fn(string $t): array => $this->mem->rows('SELECT key_name, dir, n FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$t]);
        foreach ($rows('intuition.kind') as $r) {
            $this->label[(string)$r['key_name']] = (string)$r['dir'];
            $this->kindOrder[(string)$r['key_name']] = (int)$r['n'];
        }
        foreach ($rows('intuition.word') as $r) $this->word[RitaWord::norm((string)$r['key_name'])] = ['kind' => (string)$r['dir'], 'n' => (int)$r['n']];
        foreach ($rows('intuition.query') as $r) $this->query[(string)$r['key_name']] = (string)$r['dir'];
        foreach ($rows('intuition.rel') as $r) $this->rel[(string)$r['key_name']] = (string)$r['dir'];
        foreach ($rows('intuition.prepare') as $r) $this->prepare[(string)$r['key_name']] = (string)$r['dir'];
        foreach ($rows('intuition.hint') as $r) $this->hint[(string)$r['key_name']] = (string)$r['dir'];
        foreach ($rows('intuition.skip') as $r) $this->skip[RitaWord::norm((string)$r['key_name'])] = true;
    }

    private function world(): RitaWorld
    {
        if ($this->world === null) $this->world = $this->worldFn !== null ? ($this->worldFn)() : new RitaWorld($this->mem, $this->trace ?? new RitaTrace());
        return $this->world;
    }

    /**
     * Догадка по готовой части текста. → rita-intuition/1:
     *   status hypothesis | unknown; topics — узнанные понятия; likely — упорядоченные догадки с дробью и адресами;
     *   у каждой — готовый ответ из памяти (prepared) со своим статусом; hint — честная фраза «Похоже, …».
     * @return array<string, mixed>
     */
    public function guess(string $text, string $session = 'cli'): array
    {
        $text = trim($text);
        $out = ['format' => 'rita-intuition/1', 'input' => $text, 'status' => 'unknown', 'topics' => [], 'subject' => null,
            'likely' => [], 'hint' => (string)($this->hint['none'] ?? ''), 'branch' => null];
        // Выбор — строкой таблицы ветвлений, а не самим модулем (07-THINKING, раздел 7): нет layer.estimate.intuition — нет догадки.
        try {
            $d = (new RitaBranch($this->mem, $this->trace))->decide('layer.estimate.intuition', ['text' => $text]);
            $out['branch'] = (string)$d['kind'] . ':' . (string)$d['value'];
            if ($d['kind'] === 'out' || $d['value'] !== 'guess') return $out;
        } catch (Throwable) {
            return $out;
        }

        [$topics, $subject] = $this->topics($text);
        $out['topics'] = $topics;
        $out['subject'] = $subject;
        if ($topics === []) return $out;

        $asked = $this->askedKind($text);
        $cands = [];
        $add = function (string $kind, string $basis, array $score, array $evidence, ?string $topicId) use (&$cands): void {
            if (!isset($this->label[$kind])) return;
            $c = ['kind' => $kind, 'label' => $this->label[$kind], 'basis' => $basis, 'score' => $score,
                'evidence' => array_values(array_unique($evidence)), 'topic' => $topicId, 'status' => 'hypothesis', 'prepared' => null];
            if (!isset($cands[$kind])) { $cands[$kind] = $c; return; }
            $old = $cands[$kind];
            $better = self::basisRank($basis) < self::basisRank((string)$old['basis'])
                || (self::basisRank($basis) === self::basisRank((string)$old['basis']) && self::fracMore($score, (array)$old['score']));
            if ($better) $cands[$kind] = $c;
        };
        if ($asked !== null) $add($asked['kind'], 'asked', [1, 1], [$asked['address']], $topics[0]['id']);

        foreach ($topics as $topic) {
            $id = (string)$topic['id'];
            $head = $this->head($id);
            // 2. Опыт: вопросы об этом понятии в сеансе, затем во всей памяти.
            $exp = $this->episodeCounts([$head], $session, false);
            if ($exp === []) $exp = $this->episodeCounts([$head], $session, true);
            foreach ($exp as $kind => $x) $add($kind, 'experience', $x['score'], $x['evidence'], $id);
            // 2а. Сходные случаи опыта: вопросы о понятиях того же рода.
            if ($exp === []) {
                $heads = [];
                foreach ($this->siblings($id) as $sib) $heads[] = $this->head($sib);
                $sib = $heads === [] ? [] : $this->episodeCounts($heads, $session, false);
                if ($sib === [] && $heads !== []) $sib = $this->episodeCounts($heads, $session, true);
                foreach ($sib as $kind => $x) $add($kind, 'sibling', $x['score'], $x['evidence'], $id);
            }
            // 3. Типичные поля класса.
            foreach ($this->typical($id) as $kind => $x) $add($kind, 'typical', $x['score'], $x['evidence'], $id);
            // 4. Прямые связи понятия.
            foreach ($this->relationKinds($id) as $kind => $x) $add($kind, 'relation', $x['score'], $x['evidence'], $id);
            // 5. Строение похожего понятия того же рода — перенос догадки.
            if ($exp === [] && $this->relationKinds($id) === []) {
                foreach ($this->analogy($id) as $kind => $x) $add($kind, 'analogy', $x['score'], $x['evidence'], $id);
            }
        }
        if ($cands === []) {
            $this->trace?->step('estimate', 'estimate.intuition@1', 'догадки нет: тема без опыта и связей');
            return $out;
        }

        $cands = array_values($cands);
        usort($cands, function (array $a, array $b): int {
            $r = self::basisRank((string)$a['basis']) <=> self::basisRank((string)$b['basis']);
            if ($r !== 0) return $r;
            if (self::fracMore((array)$a['score'], (array)$b['score'])) return -1;
            if (self::fracMore((array)$b['score'], (array)$a['score'])) return 1;
            return ($this->kindOrder[(string)$a['kind']] ?? 999) <=> ($this->kindOrder[(string)$b['kind']] ?? 999);
        });
        foreach (array_slice($cands, 0, 5) as $k => $c) $cands[$k]['prepared'] = $this->prepared((string)($c['topic'] ?? $topics[0]['id']), (string)$c['kind']);

        $top = $cands[0];
        $topConcept = $top['topic'] !== null ? $this->world()->concept((string)$top['topic']) : null;
        $display = $subject ?? (string)(($topConcept['head'] ?? '') ?: $top['topic']);
        $out['status'] = 'hypothesis';
        $out['likely'] = array_slice($cands, 0, 5);
        $out['hint'] = strtr((string)($this->hint['guess'] ?? ''), ['{label}' => (string)$top['label'], '{topic}' => $display]);
        $this->trace?->step('estimate', 'estimate.intuition@1', 'догадка: ' . $top['label'] . ' — ' . $display
            . ', ' . (int)($top['score'][0]) . '/' . (int)($top['score'][1]) . ' (основание ' . $top['basis'] . ')',
            array_map(fn($e) => (string)$e, array_slice((array)$top['evidence'], 0, 3)));
        return $out;
    }

    private static function basisRank(string $b): int
    {
        return ['asked' => 0, 'experience' => 1, 'sibling' => 2, 'typical' => 3, 'relation' => 4, 'analogy' => 5][$b] ?? 9;
    }

    /** a = [числитель, знаменатель]; > b как точная дробь, без чисел с плавающей точкой. */
    private static function fracMore(array $a, array $b): bool
    {
        return ((int)($a[0] ?? 0)) * ((int)($b[1] ?? 1)) > ((int)($b[0] ?? 0)) * ((int)($a[1] ?? 1));
    }

    /**
     * Узнать понятия по готовым словам и отрезанной основе («кош» → кошка). Возвращает [понятия, подлежащее].
     * @return array{0: list<array{id: string, name: string, status: string}>, 1: ?string}
     */
    private function topics(string $text): array
    {
        $subject = null;
        $body = $text;
        // «Мурка — кош»: слева — подлежащее (может быть новым), справа — класс, о котором Рита знает.
        if (preg_match('/^\s*([\p{L}][\p{L}-]*)\s+[—–-]\s+(.+)$/u', $text, $m)) { $subject = $m[1]; $body = $m[2]; }
        $ids = [];
        preg_match_all('/[\p{L}]+(?:-[\p{L}]+)*/u', $body, $mm);
        foreach ($mm[0] as $tok) {
            $low = RitaWord::norm($tok);
            if (mb_strlen($low) < 2 || isset($this->skip[$low])) continue;
            foreach ($this->resolve($low) as $id) $ids[$id] = true;
        }
        $out = [];
        foreach (array_keys($ids) as $id) {
            $c = $this->world()->concept((string)$id);
            if ($c === null) continue;
            $out[] = ['id' => (string)$id, 'name' => trim((string)($c['mods'] ?? '') . ' ' . (string)($c['head'] ?? '')),
                'status' => RitaWorld::norm((string)($c['status'] ?? 'unknown'))];
        }
        return [array_slice($out, 0, 3), $subject];
    }

    /** @return list<string> понятия по слову: точное имя, затем основа-начало слова */
    private function resolve(string $low): array
    {
        $ids = $this->bare($this->world()->allByHead($low));
        if ($ids === []) { $one = $this->world()->findByName($low, []); if ($one !== null) $ids[] = $one; }
        if ($ids === [] && mb_strlen($low) >= 3) {
            foreach ($this->mem->rows('SELECT id FROM rita_concept WHERE head LIKE ? ORDER BY LENGTH(head), id LIMIT 3', [$low . '%']) as $r) $ids[] = (string)$r['id'];
        }
        return $this->bare(array_values(array_unique($ids)));
    }

    /** Голое слово — понятие без определений: «кошка» — кошка, а не «персидская кошка» (виды — по своим словам). */
    private function bare(array $ids): array
    {
        $bare = array_values(array_filter($ids, fn($id) => trim((string)($this->world()->concept((string)$id)['mods'] ?? '')) === ''));
        return $bare !== [] ? $bare : $ids;
    }

    /** Вид вопроса по словам самой реплики; берётся самый ранний по порядку данных. */
    private function askedKind(string $text): ?array
    {
        $best = null;
        preg_match_all('/[\p{L}]+/u', $text, $m);
        foreach ($m[0] as $tok) {
            $w = $this->word[RitaWord::norm($tok)] ?? null;
            if ($w === null) continue;
            if ($best === null || $w['n'] < $best['n']) $best = ['kind' => $w['kind'], 'n' => $w['n'], 'address' => 'rita_order:intuition.word@1#' . $w['n']];
        }
        return $best === null ? null : ['kind' => $best['kind'], 'address' => $best['address']];
    }

    private function head(string $id): string
    {
        return (string)($this->world()->concept($id)['head'] ?? '');
    }

    /**
     * Какие виды вопросов задавали о понятиях с этими главными словами: вид → {score: [сколько, всего], evidence}.
     * Опыт — записи rita_episode: слово понятия в тексте вопроса и вид вопроса (по query или по словам реплики).
     * @param list<string> $heads
     * @return array<string, array{score: array{0: int, 1: int}, evidence: list<string>}>
     */
    private function episodeCounts(array $heads, string $session, bool $global): array
    {
        $heads = array_values(array_filter(array_unique($heads)));
        if ($heads === []) return [];
        $sql = 'SELECT session, turn, input, query FROM rita_episode' . ($global ? '' : ' WHERE session = ?') . ' ORDER BY turn DESC, session, input LIMIT 400';
        $rows = $global ? $this->mem->rows($sql) : $this->mem->rows($sql, [$session]);
        $count = []; $total = 0; $evidence = [];
        foreach ($rows as $r) {
            // Слова самой реплики точнее общего вида запроса: «какой стол?» — property, хотя query = field.
            $kind = ($this->askedKind((string)$r['input'])['kind'] ?? null) ?? ($this->query[(string)$r['query']] ?? null);
            if ($kind === null || !isset($this->label[$kind])) continue;
            $hit = false;
            foreach ($heads as $h) {
                // Основа слова: «кошк» найдёт «кошка, кошки, кошке»; короткое слово («стол») ищется целиком.
                $stem = mb_strlen($h) > 4 ? mb_substr($h, 0, -1) : $h;
                if ($stem !== '' && preg_match('/' . preg_quote($stem, '/') . '/iu', (string)$r['input'])) { $hit = true; break; }
            }
            if (!$hit) continue;
            $total++;
            $count[$kind] = ($count[$kind] ?? 0) + 1;
            $address = 'rita_episode:' . (string)$r['session'] . '|' . (string)$r['turn'];
            if (count($evidence[$kind] ?? []) < 3) $evidence[$kind][] = $address;
        }
        $out = [];
        if ($total === 0) return [];
        foreach ($count as $kind => $n) $out[$kind] = ['score' => [$n, $total], 'evidence' => $evidence[$kind] ?? []];
        return $out;
    }

    /**
     * Типичные поля ближайшего класса понятия (rita_class_slot) — «о чём у таких вещей обычно спрашивают».
     * @return array<string, array{score: array{0: int, 1: int}, evidence: list<string>}>
     */
    private function typical(string $id): array
    {
        $chain = array_merge([$id], $this->world()->genera($id, 8));
        foreach ($chain as $class) {
            $slots = $this->mem->rows('SELECT class, slot, title_ru, rel, param FROM rita_class_slot WHERE class = ? ORDER BY n', [$class]);
            if ($slots === []) continue;
            $kinds = []; $evidence = [];
            foreach ($slots as $s) {
                $kind = $s['rel'] !== null ? ($this->rel[(string)$s['rel']] ?? null) : 'property';
                if ($kind === null || !isset($this->label[$kind])) continue;
                if (isset($kinds[$kind])) continue;
                $kinds[$kind] = true;
                $evidence[$kind][] = 'rita_class_slot:' . (string)$s['class'] . '|' . (string)$s['slot'];
            }
            $total = count($kinds);
            if ($total === 0) continue;
            $out = [];
            foreach ($kinds as $kind => $_) $out[$kind] = ['score' => [1, $total], 'evidence' => $evidence[$kind]];
            return $out;   // ближайший класс с полями — самый точный
        }
        return [];
    }

    /**
     * Прямые связи понятия по видам вопросов.
     * @return array<string, array{score: array{0: int, 1: int}, evidence: list<string>}>
     */
    private function relationKinds(string $id): array
    {
        $rows = $this->mem->rows("SELECT rel, obj, status FROM rita_relation WHERE subj = ? AND status IN ('kb', 'confirmed', 'given', 'derived', 'self') ORDER BY n, obj", [$id]);
        $count = []; $total = 0; $evidence = [];
        foreach ($rows as $r) {
            $kind = $this->rel[(string)$r['rel']] ?? null;
            if ($kind === null || !isset($this->label[$kind])) continue;
            $total++;
            $count[$kind] = ($count[$kind] ?? 0) + 1;
            if (count($evidence[$kind] ?? []) < 3) $evidence[$kind][] = 'rita_relation:' . $id . '|' . (string)$r['rel'] . '|' . (string)$r['obj'];
        }
        $out = [];
        if ($total === 0) return [];
        foreach ($count as $kind => $n) $out[$kind] = ['score' => [$n, $total], 'evidence' => $evidence[$kind] ?? []];
        return $out;
    }

    /**
     * Похожие понятия того же рода (ближайший род): с ними у Риты есть опыт и строение.
     * @return list<string>
     */
    private function siblings(string $id): array
    {
        $genus = $this->world()->genus($id);
        if ($genus === null) return [];
        $out = [];
        foreach ($this->mem->rows("SELECT DISTINCT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ? AND subj <> ? ORDER BY subj LIMIT 50", [$genus, $id]) as $r) {
            $sid = (string)$r['subj'];
            $c = $this->world()->concept($sid);
            if ($c === null || !in_array(RitaWorld::norm((string)$c['status']), ['known', 'derived', 'given', 'hypothesis'], true)) continue;
            $out[] = $sid;
        }
        return $out;
    }

    /**
     * Строение похожего понятия: виды вопросов, о которых у самого понятия связей нет. Догадка переносится родом,
     * а не вещами: адрес — у связи аналога.
     * @return array<string, array{score: array{0: int, 1: int}, evidence: list<string>}>
     */
    private function analogy(string $id): array
    {
        $mine = $this->relationKinds($id);
        $best = null;
        foreach ($this->siblings($id) as $sib) {
            $kinds = $this->relationKinds($sib);
            if ($kinds === []) continue;
            $novel = 0; $den = 0;
            foreach ($kinds as $kind => $x) {
                $den = max($den, (int)$x['score'][1]);
                if (!isset($mine[$kind])) $novel += (int)$x['score'][0];
            }
            if ($novel === 0) continue;
            if ($best === null || $novel > $best['novel']) $best = ['id' => $sib, 'kinds' => $kinds, 'novel' => $novel, 'den' => max(1, $den)];
        }
        if ($best === null) return [];
        $out = [];
        foreach ($best['kinds'] as $kind => $x) {
            if (isset($mine[$kind])) continue;
            $evidence = $x['evidence'];
            $evidence[] = 'rita_concept:' . $best['id'];
            $out[$kind] = ['score' => [(int)$x['score'][0], $best['den']], 'evidence' => $evidence];
        }
        return $out;
    }

    /**
     * Готовый ответ из памяти для вероятного вопроса. Статус — настоящий, а не «догадка»: known/derived/hypothesis.
     * @return array{rel: string, value: string, name: string, status: string, proof: list<string>}|null
     */
    private function prepared(string $id, string $kind): ?array
    {
        $rel = $this->prepare[$kind] ?? null;
        if ($rel === null) return null;
        $rows = $this->world()->relations($id, $rel, false);
        if ($rows === []) return null;
        $r = $rows[0];
        $obj = (string)$r['obj'];
        $c = $this->world()->concept($obj);
        return ['rel' => $rel, 'value' => $obj, 'name' => $c !== null ? trim((string)($c['mods'] ?? '') . ' ' . (string)($c['head'] ?? '')) : $obj,
            'status' => RitaWorld::norm((string)$r['status']), 'proof' => array_values(array_map('strval', (array)$r['proof']))];
    }
}
