<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaEventSystems.php';
require_once dirname(__DIR__) . '/lexicon/RitaWordMatch.php';

/**
 * Система времени Риты (Rita/docs/77-TIME.md, D-376r, П-265): единая шкала лет для событий всех подключённых систем.
 *   1. Запись «когда» («около XXVI века до н. э.», «1950-е годы», «30 000 лет назад») → промежуток лет [from, to] с
 *      точностью: формы — данные rita_time_form (приставки mod и записи form), опорные годы — rita_order time.base.
 *      До нашей эры — со знаком минус; года 0 нет (L-158).
 *   2. Порядок двух событий или понятий: before, after, same, overlap или unknown — по промежуткам; если у одного нет
 *      времени — по цепочке причин rita_causal (причина не позже следствия); ответ с объяснением, откуда порядок.
 *   3. Проверка картины мира: записи «когда», которые не читаются, и нарушения «следствие раньше причины».
 * Системы событий подключает RitaEventSystems: только по потребности, в постоянную память ничего не пишется.
 */
final class RitaTime
{
    private ?array $forms = null;
    private ?array $base = null;
    private ?array $spans = null;
    private ?array $domainConcept = null;
    private ?array $causes = null;
    private ?array $say = null;
    private ?RitaWordMatch $match = null;

    public function __construct(private RitaMemory $mem, private ?RitaEventSystems $systems = null)
    {
        $this->systems ??= new RitaEventSystems($mem);
    }

    public function systems(): RitaEventSystems { return $this->systems; }

    /** Подключить системы под потребность (chronology, origin, bridge). → id подключённых */
    public function need(string $need): array
    {
        $before = count($this->systems->attached());
        $ids = $this->systems->need($need);
        if (count($this->systems->attached()) !== $before) $this->spans = null;
        return $ids;
    }

    /** Опорный год: ago (от него «лет назад») или now. */
    public function base(string $key): int
    {
        if ($this->base === null) {
            $this->base = array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'time.base' AND version = 1"), 'dir', 'key_name');
            $env = getenv('RITA_TIME_NOW');
            if (is_string($env) && preg_match('/^-?\d+$/', $env)) $this->base['now'] = $env;
        }
        return (int)($this->base[$key] ?? ($key === 'ago' ? 1950 : (int)date('Y')));
    }

    /**
     * Запись «когда» → ['from', 'to', 'unit', 'about', 'part', 'when'] или null (форма не узнана).
     */
    public function parse(string $when): ?array
    {
        $this->forms ??= $this->mem->rows('SELECT * FROM rita_time_form ORDER BY n');
        $s = trim((string)preg_replace('/\s+/u', ' ', mb_strtolower(str_replace("\u{00A0}", ' ', $when))));
        if ($s === '') return null;
        $about = false; $part = '';
        for ($changed = true; $changed;) {
            $changed = false;
            foreach ($this->forms as $f) {
                if ($f['kind'] !== 'mod' || !preg_match('/' . $f['pattern'] . '/iu', $s, $m)) continue;
                $s = trim(mb_substr($s, mb_strlen($m[0])));
                if ($f['effect'] === 'about') $about = true; else $part = (string)$f['effect'];
                $changed = true;
                break;
            }
        }
        foreach ($this->forms as $f) {
            if ($f['kind'] !== 'form' || !preg_match('/' . $f['pattern'] . '/iu', $s, $m)) continue;
            $num = self::number((string)($m[(int)$f['grp']] ?? ''));
            if ($num <= 0 && $f['unit'] !== 'year') continue;
            $unit = (string)$f['unit'];
            [$from, $to] = $this->unitSpan($unit, (int)$f['era'], $num, (int)$f['mult']);
            if ((int)$f['grp_to'] > 0 && isset($m[(int)$f['grp_to']]) && $from !== null) {
                [, $to2] = $this->unitSpan($unit, (int)$f['era'], self::number((string)$m[(int)$f['grp_to']]), (int)$f['mult']);
                if ($to2 !== null) $to = max($to, $to2);
            }
            if ($from === null) continue;
            if ($part !== '' && $part !== 'since' && $to > $from) {
                $third = max(1, intdiv($to - $from + 1, 3));
                [$from, $to] = match ($part) { 'start' => [$from, $from + $third - 1], 'mid' => [$from + $third, $to - $third], 'end' => [$to - $third + 1, $to], default => [$from, $to] };
            }
            if ($part === 'since') $to = max($to, $this->base('now'));
            if ($about) {
                $margin = $unit === 'ago' ? (int)round($num * (int)$f['mult'] * (int)$f['margin_pct'] / 100) : (int)$f['margin'];
                $from -= $margin; $to += $margin;
            }
            return ['from' => $from, 'to' => $to, 'unit' => $unit, 'about' => $about, 'part' => $part, 'when' => $when];
        }
        return null;
    }

    /** Число записи: римское или арабское (пробелы разрядов, запятая дроби). */
    private static function number(string $raw): float
    {
        return preg_match('/^[ivxlcdm]+$/i', $raw) ? (float)self::roman($raw) : (float)str_replace([' ', ','], ['', '.'], $raw);
    }

    /** Промежуток одной единицы: год, десятилетие, век, тысячелетие, «лет назад». → [from, to] */
    private function unitSpan(string $unit, int $era, float $num, int $mult): array
    {
        return match ($unit) {
            'day', 'year' => [(int)($era * $num), (int)($era * $num)],
            'decade' => [(int)$num, (int)$num + 9],
            'century' => $era > 0 ? [(int)(($num - 1) * 100 + 1), (int)($num * 100)] : [(int)(-$num * 100), (int)(-($num - 1) * 100 - 1)],
            'millennium' => $era > 0 ? [(int)(($num - 1) * 1000 + 1), (int)($num * 1000)] : [(int)(-$num * 1000), (int)(-($num - 1) * 1000 - 1)],
            'ago' => [$this->base('ago') - (int)round($num * $mult), $this->base('ago') - (int)round($num * $mult)],
            default => [null, null],
        };
    }

    /** Римское число → целое. */
    public static function roman(string $r): int
    {
        $v = ['I' => 1, 'V' => 5, 'X' => 10, 'L' => 50, 'C' => 100, 'D' => 500, 'M' => 1000];
        $r = strtoupper($r); $n = 0;
        for ($i = 0, $len = strlen($r); $i < $len; $i++) {
            $cur = $v[$r[$i]] ?? 0; $next = $v[$r[$i + 1] ?? ''] ?? 0;
            $n += $cur < $next ? -$cur : $cur;
        }
        return $n;
    }

    /** Промежуток события: точные годы коннектора, иначе запись «когда», иначе год. */
    private function spanOf(array $e): ?array
    {
        if ($e['from'] !== null) return ['from' => (int)$e['from'], 'to' => (int)($e['to'] ?? $e['from']), 'unit' => 'year', 'about' => false, 'part' => '', 'when' => (string)$e['when']];
        $p = $e['when'] !== '' ? $this->parse((string)$e['when']) : null;
        if ($p === null && isset($e['year']) && $e['year'] !== null) $p = ['from' => (int)$e['year'], 'to' => (int)$e['year'], 'unit' => 'year', 'about' => false, 'part' => '', 'when' => (string)$e['when']];
        return $p;
    }

    /** События подключённых систем со временем: id → событие + span. */
    public function spans(): array
    {
        if ($this->spans !== null) return $this->spans;
        $out = [];
        foreach ($this->systems->events() as $id => $e) if (($sp = $this->spanOf($e)) !== null) $out[$id] = $e + ['span' => $sp];
        return $this->spans = $out;
    }

    /** Понятия, которые датирует событие: само понятие и понятие области истории (история химии датирует химию). */
    private function conceptsOf(array $e): array
    {
        $this->domainConcept ??= array_column($this->mem->rows('SELECT id, concept FROM rita_domain'), 'concept', 'id');
        $out = $e['concept'] !== null ? [(string)$e['concept']] : [];
        foreach ($e['domains'] as $d) if (isset($this->domainConcept[$d]) && is_string($this->domainConcept[$d])) $out[] = $this->domainConcept[$d];
        return $out;
    }

    /**
     * Самое раннее событие о понятии среди подключённых систем (или событие по id). → событие со span или null
     * own = true — только события самого понятия, без начала области (для «когда изобрели X»).
     */
    public function of(string $idOrConcept, bool $own = false): ?array
    {
        $spans = $this->spans();
        if (isset($spans[$idOrConcept])) return $spans[$idOrConcept];
        // Сначала события самого понятия; начало истории области — только если своих нет: у области «вычислительная
        // техника» понятие — компьютер, но счёты не делают компьютер древним.
        foreach ($own ? [false] : [false, true] as $byDomain) {
            $best = null;
            foreach ($spans as $e) {
                $cs = $byDomain ? $this->conceptsOf($e) : array_filter([$e['concept']]);
                if (!in_array($idOrConcept, $cs, true)) continue;
                if ($best === null || $e['span']['from'] < $best['span']['from']) $best = $e;
            }
            if ($best !== null) return $best;
        }
        return null;
    }

    /**
     * Порядок двух событий или понятий. → ['order' => before|after|same|overlap|unknown, 'by' => dates|causal|none,
     *   'a' => событие|null, 'b' => событие|null, 'chain' => list<id>]
     */
    public function compare(string $a, string $b): array
    {
        $ea = $this->of($a); $eb = $this->of($b);
        if ($ea !== null && $eb !== null) {
            $x = $ea['span']; $y = $eb['span'];
            $order = $x['to'] < $y['from'] ? 'before' : ($y['to'] < $x['from'] ? 'after' : ($x['from'] === $y['from'] && $x['to'] === $y['to'] && !$x['about'] && !$y['about'] ? 'same' : 'overlap'));
            return ['order' => $order, 'by' => 'dates', 'a' => $ea, 'b' => $eb, 'chain' => []];
        }
        foreach ([[$a, $b, 'before'], [$b, $a, 'after']] as [$p, $q, $order]) {
            $chain = $this->causalChain($p, $q);
            if ($chain !== []) return ['order' => $order, 'by' => 'causal', 'a' => $ea, 'b' => $eb, 'chain' => $chain];
        }
        return ['order' => 'unknown', 'by' => 'none', 'a' => $ea, 'b' => $eb, 'chain' => []];
    }

    /** Цепочка причин от события (или событий понятия) p к q, не длиннее шести шагов. → list<id> или [] */
    public function causalChain(string $p, string $q, int $depth = 6): array
    {
        if ($this->causes === null) {
            $this->causes = [];
            foreach ($this->mem->rows('SELECT cause, effect FROM rita_causal ORDER BY n') as $c) $this->causes[(string)$c['cause']][] = (string)$c['effect'];
        }
        $starts = $this->eventIds($p); $goals = array_flip($this->eventIds($q));
        if ($starts === [] || $goals === []) return [];
        $prev = []; $front = $starts;
        foreach ($starts as $s) $prev[$s] = null;
        for ($d = 0; $d < $depth && $front !== []; $d++) {
            $next = [];
            foreach ($front as $id) foreach ($this->causes[$id] ?? [] as $to) {
                if (array_key_exists($to, $prev)) continue;
                $prev[$to] = $id;
                if (isset($goals[$to])) {
                    $chain = [$to];
                    for ($c = $id; $c !== null; $c = $prev[$c]) array_unshift($chain, $c);
                    return $chain;
                }
                $next[] = $to;
            }
            $front = $next;
        }
        return [];
    }

    /** События понятия в картине мира (подлежащее или понятие метки) или само событие. */
    private function eventIds(string $x): array
    {
        if (str_starts_with($x, 'ev:')) return [$x];
        $ids = array_column($this->mem->rows('SELECT id FROM rita_event WHERE subj = ?', [$x]), 'id');
        foreach ($this->mem->rows('SELECT id FROM rita_time WHERE concept = ?', [$x]) as $r) $ids[] = $r['id'];
        return array_values(array_unique(array_map('strval', $ids)));
    }

    /** Год словами по шаблонам rita_order time.say (ad — наша эра, bc — до нашей эры): 1637 → «1637 год». */
    public function say(int $year): string
    {
        $this->say ??= array_column($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'time.say' AND version = 1"), 'dir', 'key_name');
        $tpl = (string)($this->say[$year < 0 ? 'bc' : 'ad'] ?? '{n}');
        return str_replace('{n}', (string)abs($year), $tpl);
    }

    /**
     * Событие по словам вопроса (П-265, E-96): keys — обязательные слова (имена, признаки: raw — как в вопросе, lemmas —
     * леммы), extra — необязательные (глаголы: чем больше совпало, тем лучше). Текст события должен содержать все
     * обязательные слова (словоформа или общая лемма); дешёвый отбор — по трём первым буквам, леммы — только у отобранных.
     * lemmasOf — разбор слова (морфологическое ядро); about — понятие единственного слова вопроса: тогда событие должно
     * быть о нём, а событие без понятия — совпасть ещё и действием. → ['event' => событие, 'extra' => совпавших необязательных,
     * 'tie' => сколько событий набрали столько же] или null
     */
    public function find(array $keys, array $extra, callable $lemmasOf, ?string $about = null): ?array
    {
        if ($keys === []) return null;
        $wm = $this->match ??= new RitaWordMatch($lemmasOf);
        $best = null; $bestScore = null; $tie = 0;
        foreach ($this->spans() as $e) {
            $text = mb_strtolower((string)($e['text'] ?? $e['note']));
            if ($text === '') continue;
            // Вопрос об одном понятии («Когда появилось колесо?»): событие о другом понятии (прялка) не подходит.
            if ($about !== null && $e['concept'] !== null && $e['concept'] !== $about) continue;
            if (!$wm->maybe($keys, $text)) continue;
            $tokens = RitaWordMatch::tokens($text);
            if (($at = $wm->cover($keys, $tokens)) === null) continue;
            $narrow = $wm->narrow($at, $tokens);
            $verbs = $wm->count($extra, $tokens);
            // Прямой ответ: название параметра само называет спрошенное («год первых Олимпийских игр») — важнее рассказа.
            $direct = ($e['title'] ?? '') !== '' && $wm->cover($keys, RitaWordMatch::tokens((string)$e['title'])) !== null ? 1 : 0;
            if ($about !== null && $e['concept'] === null && $verbs === 0 && $direct === 0) continue;
            $score = [$direct, -$narrow, $verbs, -count($tokens), -$e['span']['from']];
            if ($bestScore === null || $score > $bestScore) { $best = $e; $bestScore = $score; $tie = 0; }
            elseif (array_slice($score, 0, 4) === array_slice($bestScore, 0, 4)) $tie++;
        }
        return $best === null ? null : ['event' => $best, 'direct' => $bestScore[0], 'extra' => $bestScore[2], 'narrow' => -$bestScore[1], 'tie' => $tie];
    }

    /** Адрес доказательства события для следа: строка базы (rita_history, rita_time) или коннектор с id события. */
    public function proof(?array $e): ?string
    {
        if ($e === null) return null;
        if (str_starts_with((string)$e['id'], 'hist:')) return 'rita_history:' . substr((string)$e['id'], 5);
        if (str_starts_with((string)$e['id'], 'ess:')) return 'rita_essence:' . substr((string)$e['id'], 4);
        if (str_starts_with((string)$e['id'], 'meas:')) return 'rita_measure:' . str_replace('#', '|', substr((string)$e['id'], 5));
        $conn = '';
        foreach ($this->systems->systems() as $s) if ($s['id'] === $e['system']) $conn = (string)$s['connector'];
        return $conn === 'event' ? 'rita_time:' . $e['id'] : 'connector:' . $e['system'] . '#' . $e['id'];
    }

    /** Лента времени: события подключённых систем (или одной) по порядку. */
    public function timeline(?string $system = null, int $limit = 0): array
    {
        $list = array_values(array_filter($this->spans(), fn($e) => $system === null || $e['system'] === $system));
        usort($list, fn($x, $y) => [$x['span']['from'], $x['span']['to'], $x['id']] <=> [$y['span']['from'], $y['span']['to'], $y['id']]);
        return $limit > 0 ? array_slice($list, 0, $limit) : $list;
    }

    /**
     * Проверка: записи «когда» без формы (по системам), нарушения «следствие раньше причины» (оба события с временем,
     * следствие кончилось раньше начала причины), доля событий со временем.
     */
    public function check(): array
    {
        $unparsed = []; $events = 0;
        foreach ($this->systems->events() as $id => $e) {
            $events++;
            if ($this->spanOf($e) === null) $unparsed[] = ['id' => $id, 'system' => $e['system'], 'when' => $e['when']];
        }
        $spans = $this->spans(); $bad = [];
        $pairs = $this->mem->rows('SELECT cause, effect FROM rita_causal ORDER BY n');
        foreach ($this->systems->events() as $e) foreach ($e['causes'] as $c) $pairs[] = ['cause' => $c, 'effect' => $e['id']];
        $seen = [];
        foreach ($pairs as $p) {
            $c = $spans[(string)$p['cause']] ?? null; $f = $spans[(string)$p['effect']] ?? null;
            $k = $p['cause'] . '>' . $p['effect'];
            if ($c === null || $f === null || isset($seen[$k])) continue;
            $seen[$k] = true;
            if ($f['span']['to'] < $c['span']['from']) $bad[] = ['cause' => (string)$p['cause'], 'cause_when' => $c['when'], 'effect' => (string)$p['effect'], 'effect_when' => $f['when']];
        }
        return ['systems' => $this->systems->attached(), 'failed' => $this->systems->failed, 'events' => $events, 'stamped' => count($spans), 'unparsed' => $unparsed, 'violations' => $bad];
    }
}
