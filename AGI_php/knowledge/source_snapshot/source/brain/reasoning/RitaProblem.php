<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';
require_once __DIR__ . '/../knowledge/lexicon/RitaWord.php';
require_once __DIR__ . '/../infra/RitaTrace.php';
require_once __DIR__ . '/../knowledge/rules/RitaBranch.php';
require_once __DIR__ . '/../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../language/speech/RitaSpeak.php';
require_once __DIR__ . '/../perception/RitaPerceive.php';
require_once __DIR__ . '/../competences/math/RitaMathMind.php';
require_once dirname(__DIR__) . '/knowledge/rules/RitaExpression.php';
require_once __DIR__ . '/../competences/math/RitaAlgebra.php';

/**
 * Исследовательский конвейер Риты (36-RESEARCH): приёмы, которыми ядро ставит задачу, а сердце её считает.
 *
 *   model    — условие и вопрос → модель задачи rita-problem/1: величины — понятия картины мира (по лемме слова
 *              RitaWord), значения в СИ по rita_si_unit, этапы и изменения между ними, искомое и единица ответа
 *   path     — путь от данных к искомому прямым выводом по сети законов rita_law / rita_law_term (та же, что у
 *              мышления), с переносом свойств по этапам, изменениями и суммой этапов; нет пути — чего недостаёт
 *   evaluate — значения цепочки в СИ; закон решается относительно любого своего терма (численно, на положительных)
 *   say, phrase — значение с единицей задачи и формой слова; вопрос, переделанный в ответ (rita_ask_frame)
 *
 * Величины, единицы, законы, причины и рамки ответа — данные (Rita/kb/world/94-quantities-time.sql, 95-problems.sql).
 */
final class RitaProblem
{
    public const BASE = ['L', 'T', 'M', 'I', 'C'];
    /** Пробная система единиц проверки размерности: множители основных величин. */
    private const PROBE = ['L' => 3.0, 'T' => 7.0, 'M' => 11.0, 'I' => 17.0, 'C' => 13.0];
    private const PHASE_WORDS = ['затем', 'потом', 'после', 'далее', 'еще'];
    private const UP = ['увелич', 'повыс', 'вырос', 'ускор', 'подня', 'подорож', 'прибав', 'возрос'];
    private const DOWN = ['уменьш', 'сниз', 'упал', 'замедл', 'сократ', 'подешев', 'убав'];
    private const TOTAL = ['весь', 'всего', 'всю', 'всем', 'всё', 'все', 'общий', 'общее', 'целиком'];
    private const QWORDS = '/^(за сколько|сколько|какова|каков|какой|какая|каково|какое|какую|чему равн|найди|найдите|определи|вычисли|с какой|как долго|за какое)/u';

    /** @var array<string, array> величины конвейера: понятие → свойства и размерность */
    private array $q = [];
    /** @var array<string, string> лемма → понятие величины */
    private array $byHead = [];
    private array $units = [];
    private array $bases = [];
    private array $say = [];
    private array $laws = [];
    private array $frames = [];
    private ?RitaWord $word = null;

    public function __construct(private RitaMemory $mem)
    {
        foreach ($mem->rows('SELECT base, dims FROM rita_si_base') as $r) $this->bases[$r['base']] = self::dims((string)$r['dims']);
        foreach ($mem->rows('SELECT form, base, num, den FROM rita_si_unit') as $r) {
            if (!isset($this->bases[$r['base']])) continue;
            $this->units[mb_strtolower((string)$r['form'])] ??= ['form' => (string)$r['form'], 'base' => (string)$r['base'], 'factor' => (int)$r['num'] / (int)$r['den'], 'dimv' => $this->bases[$r['base']]];
        }
        foreach ($mem->rows('SELECT form, say FROM rita_unit_say') as $r) $this->say[(string)$r['form']] = self::list((string)$r['say']);
        foreach ($mem->rows("SELECT l.id, l.name_ru, l.expr, l.note_ru, l.source, w.cause, w.effect, w.needs FROM rita_law l LEFT JOIN rita_law_why w ON w.law = l.id ORDER BY l.id") as $l) {
            $terms = $mem->rows('SELECT concept, symbol, unit FROM rita_law_term WHERE law = ? ORDER BY n', [$l['id']]);
            if ($terms === [] || !str_contains((string)$l['expr'], '=')) continue;
            $l['terms'] = [];
            foreach ($terms as $t) $l['terms'][(string)$t['symbol']] = ['concept' => (string)$t['concept'], 'unit' => (string)$t['unit']];
            $this->laws[$l['id']] = $l;
        }
        $dimsOf = [];
        foreach ($this->laws as $l) foreach ($l['terms'] as $t) $dimsOf[$t['concept']] ??= $this->units[mb_strtolower($t['unit'])]['dimv'] ?? ($this->bases[$t['unit']] ?? null);
        foreach ($mem->rows('SELECT t.*, c.head, c.mods FROM rita_quantity_trait t JOIN rita_concept c ON c.id = t.concept') as $r) {
            $id = (string)($r['alias'] ?? '') !== '' ? (string)$r['alias'] : (string)$r['concept'];
            $this->byHead[(string)$r['head']] ??= $id;
            if ($id !== $r['concept']) continue;
            $r['dimv'] = $dimsOf[$id] ?? null;
            $r['askv'] = self::list((string)$r['ask']);
            $this->q[$id] = $r;
        }
        foreach ($this->q as $id => $r) if ($r['dimv'] === null) unset($this->q[$id]);
        $this->frames = $mem->rows('SELECT * FROM rita_ask_frame ORDER BY n');
    }

    private static function list(string $s): array { return array_values(array_filter(array_map('trim', explode(',', $s)), static fn($x) => $x !== '')); }

    /** «L1T-1» → [L=>1, T=>-1, …]. */
    public static function dims(string $s): array
    {
        $v = array_fill_keys(self::BASE, 0);
        preg_match_all('/([LTMIC])(-?\d+)/', $s, $m, PREG_SET_ORDER);
        foreach ($m as $x) $v[$x[1]] += (int)$x[2];
        return $v;
    }

    /** Общее морфологическое ядро вместо своего словаря. */
    public function useWord(RitaWord $word): self { $this->word = $word; return $this; }

    /** Память машины — нужна развёрнутому решению (RitaSolution), чтобы брать фразы из rita_solution_phrase. */
    public function mem(): RitaMemory { return $this->mem; }

    public function quantity(string $c): array { return $this->q[$c] ?? throw new InvalidArgumentException("Неизвестная величина {$c}"); }
    public function law(string $id): ?array { return $this->laws[$id] ?? null; }

    /** Имя понятия-величины в падеже речью Риты: «механическая работа», «механическую работу». */
    public function name(string $c, string $case = 'nom'): string { return $this->speak()->phrase($c, $case); }

    private function lemma(string $src): array
    {
        $this->word ??= new RitaWord($this->mem);
        return array_values(array_unique(array_column($this->word->analyze(mb_strtolower($src)), 'lemma')));
    }

    /** Глагол или причастие: «увеличил», «снизилась»; «ускорением» — существительное, не изменение. */
    private function isVerb(string $src): bool
    {
        $this->word ??= new RitaWord($this->mem);
        $all = $this->word->analyze(mb_strtolower($src));
        foreach ($all as $a) if (in_array($a['pos'] ?? '', ['VERB', 'INFN', 'PRTF', 'PRTS', 'GRND'], true)) return true;
        // Слова нет в словаре («подорожал») — по окончанию прошедшего или настоящего времени глагола.
        return $all === [] && preg_match('/(л|ла|ло|ли|лся|лась|лось|лись|ет|ют|ит|ят|ется|ится)$/u', mb_strtolower($src)) === 1;
    }

    private ?RitaSpeak $speak = null;

    /** Речь Риты для имён понятий в нужном падеже: «механическую работу», «транспортное средство». */
    private function speak(): RitaSpeak
    {
        if ($this->speak === null) {
            $trace = new RitaTrace(); $this->word ??= new RitaWord($this->mem);
            $this->speak = new RitaSpeak($this->word, new RitaWorld($this->mem, $trace), new RitaBranch($this->mem, $trace), $this->mem, $trace);
        }
        return $this->speak;
    }

    /** Понятие-величина по слову: лемма → понятие; null — слово не величина. */
    private function quantityWord(array $t): ?string
    {
        if ($t['t'] !== 'word' || mb_strlen($t['low']) < 3) return null;
        foreach ($this->lemma($t['src']) as $l) if (isset($this->byHead[$l]) && isset($this->q[$this->byHead[$l]])) return $this->byHead[$l];
        return null;
    }

    // ── Модель задачи ───────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Условие и вопрос → модель задачи или null, если это не задача о величинах (нет вопроса, данных с единицами или
     * искомого). Есть ли путь к искомому — решает path.
     */
    public function model(string $text): ?array
    {
        $text = trim((string)preg_replace(['/(?<=\p{Cyrillic})\^2(?!\d)/u', '/(?<=\p{Cyrillic})\^3(?!\d)/u'], ['²', '³'], $text));
        if ($text === '' || mb_strlen($text) > 2000 || $this->q === []) return null;
        $tokens = RitaMathMind::tokens($text);
        $sentences = []; $cur = [];
        foreach ($tokens as $t) { $cur[] = $t; if ($t['t'] === 'dot') { $sentences[] = $cur; $cur = []; } }
        if ($cur !== []) $sentences[] = $cur;
        $qi = null;
        foreach ($sentences as $i => $s) if ((end($s)['v'] ?? '') === '?' || preg_match(self::QWORDS, self::lowText($s)) === 1) $qi = $i;
        if ($qi === null) return null;

        $phase = 1; $changes = []; $assumed = []; $found = []; $numsInPhase = 0;
        foreach ($sentences as $si => $s) {
            $isQ = $si === $qi;
            for ($i = 0; $i < count($s); $i++) {
                $t = $s[$i];
                // «ещё» начинает этап, только если в текущем уже было число («500 м и ещё 2 км»), а не сразу после «затем».
                if (!$isQ && $t['t'] === 'word' && in_array($t['low'], self::PHASE_WORDS, true) && ($t['low'] !== 'еще' || $numsInPhase > 0)) { $phase++; $numsInPhase = 0; }
                if (!$isQ && $t['t'] === 'word' && self::stemIn($t['low'], [...self::UP, ...self::DOWN]) && $this->isVerb($t['src'])) {
                    $ch = $this->change($s, $i);
                    if ($ch !== null) {
                        // Изменение без слова этапа само начинает новый этап.
                        if (!$this->phaseWordBefore($s, $i)) $phase++;
                        $numsInPhase = 0;
                        $changes[] = ['concept' => $ch['concept'], 'op' => $ch['op'], 'by' => $ch['by'], 'src' => $ch['src'], 'from' => $phase - 1, 'to' => $phase] + (isset($ch['dimv']) ? ['dimv' => $ch['dimv']] : []);
                        $i = $ch['end'];
                        continue;
                    }
                }
                if ($t['t'] !== 'num') continue;
                $value = $t['v'][0] / $t['v'][1];
                [$unit, $len] = $this->unitAt($s, $i + 1);
                if ($unit === null) {
                    // Без единицы: «5 тетрадей» — количество штук; иначе число не величина этой задачи.
                    $next = $s[$i + 1] ?? null;
                    if ($next !== null && $next['t'] === 'word' && !self::stemIn($next['low'], ['раз', 'процент']) && $this->quantityWord($next) === null) {
                        $found[] = ['concept' => 'obj:amount', 'value' => $value, 'form' => 'шт', 'dimv' => $this->bases['шт'], 'phase' => $phase, 'src' => $t['src'] . ' ' . $next['src'], 'si' => $si, 'at' => $i, 'noun' => $next['src']];
                    }
                    continue;
                }
                $this->nearWord = null; $numsInPhase++;
                $found[] = ['concept' => $this->conceptNear($s, $i, $len, $unit['dimv']), 'word' => $this->nearWord, 'value' => $value * $unit['factor'], 'form' => $unit['form'], 'dimv' => $unit['dimv'], 'phase' => $phase,
                    'src' => trim($t['src'] . ' ' . self::lowText(array_slice($s, $i + 1, $len), true)), 'si' => $si, 'at' => $i];
                $i += $len;
            }
        }
        $target = $this->target($sentences[$qi], $phase);
        if ($target === null) return null;

        // Число без слова-величины — по размерности: длина при движении — путь, иначе по порядку длина, ширина, высота
        // (у квадрата — сторона); деньги «по 30 рублей» или без количества рядом — цена, иначе стоимость.
        $motion = $target['concept'] === 'obj:time' || $target['concept'] === 'obj:speed';
        foreach ($found as $x) if ($x['dimv'] === $this->bases['с'] || $x['concept'] === 'obj:speed') $motion = true;
        $low = mb_strtolower($text);
        $fill = preg_match('/квадрат(?!е\b)/u', $low) === 1 && !str_contains($low, 'в квадрате') ? ['obj:side'] : ['obj:length', 'obj:width', 'obj:height'];
        // «Со сторонами 12 м и 7 м» не у квадрата — длина и ширина.
        if (!in_array('obj:side', $fill, true)) {
            $seen = [];
            foreach ($found as &$x) if ($x['concept'] === 'obj:side') { $n = $seen[$x['phase']] = ($seen[$x['phase']] ?? -1) + 1; $x['concept'] = $fill[$n] ?? 'obj:height'; $x['guess'] = true; }
            unset($x);
        }
        $used = [];
        foreach ($found as $x) if ($x['concept'] !== null) $used[$x['phase']][$x['concept']] = true;
        foreach ($found as &$x) {
            if ($x['concept'] !== null) continue;
            $x['guess'] = true;
            if ($x['dimv'] === $this->bases['м']) {
                if ($motion) $x['concept'] = 'obj:path_length';
                else { foreach ($fill as $k) if (!isset($used[$x['phase']][$k])) { $x['concept'] = $k; break; } $x['concept'] ??= end($fill); $assumed[] = 'role:' . $x['src'] . '=' . $x['concept']; }
            } elseif ($x['dimv'] === $this->bases['руб']) {
                $x['concept'] = $this->priceContext($sentences[$x['si']], $x['at']) ? 'obj:price' : 'obj:cost';
            } else {
                foreach ($this->q as $k => $qq) if ($qq['dimv'] === $x['dimv'] && !isset($used[$x['phase']][$k])) { $x['concept'] = $k; break; }
            }
            if ($x['concept'] !== null) $used[$x['phase']][$x['concept']] = true;
        }
        unset($x);
        $given = [];
        foreach ($found as $x) {
            if ($x['concept'] === null) {
                $assumed[] = 'skipped:' . $x['src'];
                // Величина с единицей, для которой в модели нет места (вторая скорость при встречном движении, D-622m), —
                // законы не описывают задачу целиком: решатель отказывается, задачу берут рамки ядра (RitaMathAlgo).
                if (($x['dimv'] ?? null) !== ($this->bases['шт'] ?? null)) $twin = true;
                continue;
            }
            // Числа вопроса — данные этапа искомого («ещё 180 км»); для общего этапа — последнего.
            $p = $x['si'] === $qi ? ($target['phase'] === 'all' ? $phase : $target['phase']) : $x['phase'];
            $id = $x['concept'] . '@' . $p;
            // Вторая величина того же рода в том же этапе (две скорости вдогонку) — тоже не помещается в модель законов (D-622m).
            if (isset($given[$id])) { $assumed[] = 'duplicate:' . $x['src']; if (($x['dimv'] ?? null) !== ($this->bases['шт'] ?? null)) $twin = true; continue; }
            // Почему число понято так — для хода мысли: слово рядом, размерность или догадка по пути.
            $why = isset($x['word']) && $x['word'] !== null ? "word:{$x['word']}" : (isset($x['noun']) ? "count:{$x['noun']}" : (isset($x['guess']) ? 'dims' : 'dims'));
            $given[$id] = ['id' => $id, 'concept' => $x['concept'], 'phase' => $p, 'value' => $x['value'], 'form' => $x['form'], 'src' => $x['src'], 'why' => $why] + (isset($x['noun']) ? ['noun' => $x['noun']] : []) + (isset($x['guess']) ? ['guess' => true] : []);
        }
        if ($given === [] || ($twin ?? false)) return null;
        $target['id'] = $target['concept'] . '@' . $target['phase'];
        // Догадка об искомом совпала с данным — следующая величина той же размерности («сколько рублей стоят» — не цена).
        foreach ($target['options'] ?? [] as $o) { if (!isset($given[$target['id']])) break; $target['concept'] = $o; $target['id'] = $o . '@' . $target['phase']; }
        if (isset($given[$target['id']])) return null;
        $condition = array_diff_key($sentences, [$qi => 1]);
        return ['format' => 'rita-problem/1', 'text' => $text, 'question' => self::plain($sentences[$qi]), 'condition' => implode(' ', array_map([self::class, 'plain'], $condition)),
            'target' => $target, 'given' => array_values($given), 'changes' => $changes, 'phases' => $phase,
            'entities' => $this->entities($tokens), 'system' => $this->system(array_values($given)), 'assumed' => $assumed];
    }

    private static function lowText(array $s, bool $src = false): string { return trim(implode(' ', array_map(fn($t) => $src ? $t['src'] : $t['low'], $s))); }

    private static function plain(array $s): string
    {
        $out = '';
        foreach ($s as $t) $out .= (in_array($t['t'], ['comma', 'dot', 'pct'], true) || $out === '' || $t['v'] === '/' || str_ends_with($out, '/') ? '' : ' ') . $t['src'];
        return trim($out);
    }

    private static function stemIn(string $w, array $stems): bool { foreach ($stems as $s) if (str_starts_with($w, $s)) return true; return false; }

    private function phaseWordBefore(array $s, int $i): bool
    {
        for ($j = $i - 1; $j >= 0 && $j >= $i - 3; $j--) if (in_array($s[$j]['low'], self::PHASE_WORDS, true)) return true;
        return false;
    }

    /** Единица после числа: «км», «км/ч», «километров в час», «м²», «квадратных метров». → [единица, длина в токенах] */
    private function unitAt(array $s, int $i): array
    {
        $start = $i; $pow = 1;
        if (isset($s[$i]) && preg_match('/^(квадратн|кв$)/u', $s[$i]['low'])) { $pow = 2; $i++; }
        elseif (isset($s[$i]) && preg_match('/^кубическ/u', $s[$i]['low'])) { $pow = 3; $i++; }
        if (!isset($s[$i]) || $s[$i]['t'] !== 'word') return [null, 0];
        // Готовая запись «км/ч», «м/с», «кг/м³» — сначала целиком.
        if (($s[$i + 1]['v'] ?? '') === '/' && isset($s[$i + 2])) {
            $whole = mb_strtolower($s[$i]['src'] . '/' . $s[$i + 2]['src']); $end = $i + 2;
            if (($s[$i + 3]['low'] ?? '') === 'в' && in_array($s[$i + 4]['low'] ?? '', ['квадрате', 'кубе'], true)) { $whole .= $s[$i + 4]['low'] === 'кубе' ? '³' : '²'; $end = $i + 4; }
            if (isset($this->units[$whole])) return [$this->units[$whole], $end - $start + 1];
        }
        $u = $this->units[mb_strtolower($s[$i]['src'])] ?? null;
        if ($u === null) return [null, 0];
        if (($s[$i + 1]['low'] ?? '') === 'в' && in_array($s[$i + 2]['low'] ?? '', ['квадрате', 'кубе'], true)) { $pow = $s[$i + 2]['low'] === 'кубе' ? 3 : 2; $i += 2; }
        if ($pow > 1) {
            $sq = $this->units[mb_strtolower($u['form']) . ($pow === 2 ? '²' : '³')] ?? null;
            $u = $sq ?? ['form' => $u['form'] . ($pow === 2 ? '²' : '³'), 'base' => $u['base'], 'factor' => $u['factor'] ** $pow, 'dimv' => array_map(fn($d) => $d * $pow, $u['dimv'])];
        }
        // «километров в час» — деление на единицу времени.
        if (($s[$i + 1]['low'] ?? '') === 'в' && isset($s[$i + 2]) && ($d = $this->units[mb_strtolower($s[$i + 2]['src'])] ?? null) !== null && $d['dimv'] === $this->bases['с']) {
            $dims = []; foreach (self::BASE as $b) $dims[$b] = $u['dimv'][$b] - $d['dimv'][$b];
            $u = ['form' => $u['form'] . '/' . $d['form'], 'base' => '', 'factor' => $u['factor'] / $d['factor'], 'dimv' => $dims];
            $i += 2;
        }
        return [$u, $i - $start + 1];
    }

    /** Величина по слову рядом с числом: до пяти слов назад в той же части предложения, затем два вперёд. */
    private function conceptNear(array $s, int $i, int $len, array $dimv): ?string
    {
        $cands = [];
        for ($j = $i - 1; $j >= 0 && $j >= $i - 5; $j--) { if (in_array($s[$j]['t'], ['comma', 'num', 'dot'], true)) break; $cands[] = $s[$j]; }
        for ($j = $i + $len + 1; $j <= $i + $len + 2 && isset($s[$j]); $j++) { if ($s[$j]['t'] !== 'word') break; $cands[] = $s[$j]; }
        foreach ($cands as $t) if (($c = $this->quantityWord($t)) !== null && $this->q[$c]['dimv'] === $dimv) { $this->nearWord = $t['src']; return $c; }
        return null;
    }

    private ?string $nearWord = null;

    private function priceContext(array $s, int $i): bool
    {
        if (($s[$i - 1]['low'] ?? '') === 'по') return true;
        // «стоит 40 рублей», «цена» — цена; «у Маши 200 рублей», «потратил», «заплатил» — деньги покупки.
        foreach ($s as $t) if ($t['t'] === 'word' && (self::stemIn($t['low'], ['стои', 'стоил', 'цен']))) return true;
        foreach ($s as $t) if ($t['t'] === 'word' && ($t['low'] === 'у' || self::stemIn($t['low'], ['есть', 'имее', 'потрат', 'заплат', 'выдел', 'накоп']))) return false;
        foreach ($s as $t) if ($t['t'] === 'word' && (self::stemIn($t['low'], ['кажд', 'штук', 'одн']) || $t['low'] === 'один')) return true;
        // «Тетрадь стоит 30 рублей»: в предложении нет другого числа — это цена одной штуки.
        foreach ($s as $k => $t) if ($t['t'] === 'num' && $k !== $i) return false;
        return true;
    }

    /** Изменение между этапами: «увеличил скорость на 20 %», «в 2 раза», «на 10 км/ч». */
    private function change(array $s, int $i): ?array
    {
        $up = self::stemIn($s[$i]['low'], self::UP); $concept = null; $out = null;
        for ($j = $i + 1; $j < count($s) && $j <= $i + 7; $j++) {
            $t = $s[$j];
            if ($concept === null && ($c = $this->quantityWord($t)) !== null) $concept = $c;
            if ($t['t'] !== 'num') continue;
            $v = $t['v'][0] / $t['v'][1];
            if (($s[$j + 1]['t'] ?? '') === 'pct' || self::stemIn($s[$j + 1]['low'] ?? '', ['процент'])) $out = ['op' => 'mul', 'by' => $up ? 1 + $v / 100 : 1 - $v / 100, 'end' => $j + 1];
            elseif (self::stemIn($s[$j + 1]['low'] ?? '', ['раз'])) $out = ['op' => 'mul', 'by' => $up ? $v : 1 / $v, 'end' => $j + 1];
            else {
                [$u, $len] = $this->unitAt($s, $j + 1);
                if ($u === null) return null;
                $out = ['op' => 'add', 'by' => ($up ? 1 : -1) * $v * $u['factor'], 'end' => $j + $len, 'dimv' => $u['dimv']];
                if ($concept === null) foreach ($this->q as $k => $qq) if ($qq['dimv'] === $u['dimv'] && $qq['carry']) { $concept = $k; break; }
            }
            break;
        }
        if ($out === null) return null;
        $concept ??= self::stemIn($s[$i]['low'], ['подорож', 'подешев']) ? 'obj:price' : (self::stemIn($s[$i]['low'], ['ускор', 'замедл']) ? 'obj:speed' : null);
        if ($concept === null || !$this->q[$concept]['carry']) return null;
        return $out + ['concept' => $concept, 'src' => self::lowText(array_slice($s, $i, $out['end'] - $i + 1), true)];
    }

    /** Искомое: обороты вопроса величин (раньше в вопросе — главнее); «весь», «всего», «средняя» — общий этап. */
    private function target(array $s, int $phases): ?array
    {
        $low = self::lowText($s);
        $concept = null; $best = PHP_INT_MAX; $bestLen = 0;
        $this->matchedAsk = null;
        foreach ($this->q as $c => $qq) foreach ($qq['askv'] as $a) {
            $p = mb_strpos($low, $a);
            if ($p !== false && ($p < $best || ($p === $best && mb_strlen($a) > $bestLen))) { $best = $p; $bestLen = mb_strlen($a); $concept = $c; $this->matchedAsk = $a; }
        }
        if ($concept === null) foreach ($s as $t) if (($c = $this->quantityWord($t)) !== null) { $concept = $c; break; }
        // Вопрос только с единицей («сколько литров», «сколько метров забора») — искомое понято по размерности;
        // это догадка: если пути нет, постановка переберёт величины той же размерности (settle).
        $unitDims = null;
        foreach ($s as $t) if ($t['t'] === 'word' && ($u = $this->units[mb_strtolower($t['src'])] ?? null) !== null && mb_strlen($t['low']) > 1) { $unitDims = $u['dimv']; break; }
        // Догадка — только когда искомое названо одной единицей: оборот «сколько метров» или нет ни оборота, ни слова.
        $unitAsk = $this->matchedAsk !== null && preg_match('/^сколько (\S+)$/u', $this->matchedAsk, $um) === 1 && isset($this->units[$um[1]]);
        $guess = $unitDims !== null && ($concept === null || $unitAsk);
        if ($concept === null && $unitDims !== null) foreach ($this->q as $c => $qq) if ($qq['dimv'] === $unitDims) { $concept = $c; break; }
        if ($concept === null) return null;
        $options = $guess ? array_keys(array_filter($this->q, fn($q) => $q['dimv'] === $this->q[$concept]['dimv'])) : [];
        $total = false;
        foreach ($s as $t) if ($t['t'] === 'word' && (in_array($t['low'], self::TOTAL, true) || str_starts_with($t['low'], 'средн'))) $total = true;
        // Единица ответа, названная в вопросе: «за сколько минут».
        $form = null;
        foreach ($s as $t) if ($t['t'] === 'word' && ($u = $this->units[mb_strtolower($t['src'])] ?? null) !== null && $u['dimv'] === $this->q[$concept]['dimv']) { $form = $u['form']; break; }
        return ['concept' => $concept, 'phase' => $total && $phases > 1 ? 'all' : $phases, 'form' => $form, 'why' => $this->matchedAsk !== null ? "ask:{$this->matchedAsk}" : ($guess ? 'unit' : 'word'), 'total' => $total] + ($options !== [] ? ['options' => $options] : []);
    }

    private ?string $matchedAsk = null;

    /** Сущность задачи — предмет картины мира, о котором условие: первое слово текста («Поезд» → obj:train). */
    private function entities(array $tokens): array
    {
        $first = null;
        foreach ($tokens as $t) if ($t['t'] === 'word') { $first = $t; break; }
        if ($first === null || isset($this->units[mb_strtolower($first['src'])])) return [];
        foreach ($this->lemma($first['src']) as $l) {
            if (isset($this->byHead[$l])) continue;
            // Однозначно: у слова одно понятие без уточняющих слов, иначе контекст не подставляется («тело» — какое?).
            $ids = array_column($this->mem->rows("SELECT id FROM rita_concept WHERE head = ? AND class = 'object' AND status IN ('kb', 'confirmed') ORDER BY id", [$l]), 'id');
            $plain = array_column($this->mem->rows("SELECT id FROM rita_concept WHERE head = ? AND class = 'object' AND mods = '' AND tail = '' AND status IN ('kb', 'confirmed') ORDER BY id", [$l]), 'id');
            if (count($plain) === 1 && count($ids) === 1) return [(string)$plain[0]];
        }
        return [];
    }

    /** Система единиц ответа: основная единица каждого измерения — первая встреченная в данных, иначе СИ. */
    private function system(array $given): array
    {
        $sys = [];
        foreach ($given as $g) foreach (explode('/', (string)$g['form']) as $part) {
            $u = $this->units[mb_strtolower(rtrim($part, '²³'))] ?? null;
            if ($u === null) continue;
            foreach (self::BASE as $b) if ($u['dimv'][$b] !== 0 && array_sum(array_map('abs', $u['dimv'])) === 1) $sys[$b] ??= mb_strtolower($u['form']);
        }
        return $sys;
    }

    // ── Путь ────────────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Прямой вывод: от данных к искомому законами внутри этапа, переносом свойства, изменением и суммой этапов.
     * → { found, chain: [{out, how, law?, symbol?, inputs}], missing: [id…] }. banned — запрещённые выводы
     * (поиск второго независимого пути в обход звена).
     */
    public function path(array $p, array $banned = []): array
    {
        // Сначала законы основ: сеть выросла, и узкие законы (резание, балансировка) уводили простую задачу в сторону (L-144).
        $core = $this->walk($p, $banned, true);
        if ($core['found']) return $core;
        // Узкий закон — только короткий путь: длинная цепочка через чужую область не решение, а случайность.
        $all = $this->walk($p, $banned, false);
        return $all['found'] && count(array_filter($all['chain'], fn($r) => $r['how'] === 'law')) <= 2 ? $all : $core;
    }

    private function walk(array $p, array $banned, bool $coreOnly): array
    {
        $known = []; foreach ($p['given'] as $g) $known[$g['id']] = ['how' => 'given'];
        $phases = range(1, (int)$p['phases']);
        $rules = [];
        $text = mb_strtolower((string)($p['text'] ?? ''));
        foreach ([...$phases, 'all'] as $ph) foreach ($this->laws as $law) {
            $concepts = array_map(fn($t) => $t['concept'], $law['terms']);
            if (array_diff($concepts, array_keys($this->q)) !== [] || !$this->applies($law, $text)) continue;
            if ($coreOnly && !preg_match('~^world:(quantities|problems)~', (string)($law['source'] ?? ''))) continue;
            foreach ($law['terms'] as $sym => $t) {
                $ins = []; foreach ($law['terms'] as $s2 => $t2) if ($s2 !== $sym) $ins[$s2] = "{$t2['concept']}@{$ph}";
                $rules[] = ['out' => "{$t['concept']}@{$ph}", 'how' => 'law', 'law' => $law['id'], 'symbol' => $sym, 'inputs' => array_values($ins), 'map' => $ins];
            }
        }
        foreach ($p['changes'] as $k => $c) $rules[] = ['out' => "{$c['concept']}@{$c['to']}", 'how' => 'change', 'change' => $k, 'inputs' => ["{$c['concept']}@{$c['from']}"]];
        $changed = array_map(fn($c) => "{$c['concept']}@{$c['to']}", $p['changes']);
        foreach ($this->q as $c => $qq) {
            foreach ($phases as $ph) if ($ph > 1 && $qq['carry'] && !in_array("{$c}@{$ph}", $changed, true)) {
                $rules[] = ['out' => "{$c}@{$ph}", 'how' => 'carry', 'inputs' => ["{$c}@" . ($ph - 1)]];
                $rules[] = ['out' => "{$c}@" . ($ph - 1), 'how' => 'carry', 'inputs' => ["{$c}@{$ph}"]];
            }
            if (count($phases) === 1) $rules[] = ['out' => "{$c}@all", 'how' => 'carry', 'inputs' => ["{$c}@1"]];
            elseif ($qq['additive']) $rules[] = ['out' => "{$c}@all", 'how' => 'sum', 'inputs' => array_map(fn($ph) => "{$c}@{$ph}", $phases)];
        }
        $target = $p['target']['id'];
        // Слои вывода: на каждом проходе применяется всё применимое; у величины — первый найденный вывод.
        $rounds = [];
        for ($round = 0; $round < 16 && !isset($known[$target]); $round++) {
            $new = [];
            foreach ($rules as $r) {
                if (isset($known[$r['out']]) || isset($new[$r['out']])) continue;
                if ($banned !== [] && in_array(self::sign($r), $banned, true)) continue;
                foreach ($r['inputs'] as $in) if (!isset($known[$in])) continue 2;
                $new[$r['out']] = $r;
            }
            if ($new === []) break;
            $known += $new;
            $rounds[] = array_keys($new);
        }
        if (!isset($known[$target])) return ['found' => false, 'chain' => [], 'missing' => $this->missing($p, $rules, $known), 'rounds' => $rounds];
        $chain = []; $seen = [];
        $walk = function (string $id) use (&$walk, &$chain, &$seen, $known) {
            if (isset($seen[$id]) || $known[$id]['how'] === 'given') return;
            $seen[$id] = true;
            foreach ($known[$id]['inputs'] as $in) $walk($in);
            $chain[] = $known[$id];
        };
        $walk($target);
        return ['found' => true, 'chain' => $chain, 'missing' => [], 'rounds' => $rounds];
    }

    /**
     * Постановка с оглядкой на путь: если с ролями по умолчанию пути нет, роли чисел без названия («на 4 м») перебираются
     * среди величин той же размерности, пока путь не найдётся. Выбранная роль — допущение. → [модель, путь]
     */
    public function settle(array $p): array
    {
        $path = $this->path($p);
        if ($path['found']) return [$p, $path];
        // Сначала — другие понимания искомого (вопрос только с единицей), затем — роли чисел без названия.
        $given = array_column($p['given'], 'id');
        foreach ($p['target']['options'] ?? [] as $o) {
            $q = $p; $q['target']['concept'] = $o; $q['target']['id'] = $o . '@' . $p['target']['phase'];
            if ($o === $p['target']['concept'] || in_array($q['target']['id'], $given, true)) continue;
            [$q2, $try] = $this->settleRoles($q);
            if ($try['found']) { $q2['assumed'][] = 'target:' . $o; return [$q2, $try]; }
        }
        return $this->settleRoles($p, $path);
    }

    private function settleRoles(array $p, ?array $path = null): array
    {
        $path ??= $this->path($p);
        $guess = array_keys(array_filter($p['given'], static fn($g) => isset($g['guess'])));
        if ($path['found'] || $guess === []) return [$p, $path];
        $options = [];
        foreach ($guess as $k) $options[$k] = array_keys(array_filter($this->q, fn($q) => $q['dimv'] === $this->q[$p['given'][$k]['concept']]['dimv']));
        $combos = [[]];
        foreach ($options as $k => $list) { $next = []; foreach ($combos as $c) foreach ($list as $o) $next[] = $c + [$k => $o]; $combos = array_slice($next, 0, 400); }
        foreach ($combos as $combo) {
            $q = $p; $ids = [];
            foreach ($combo as $k => $concept) { $q['given'][$k]['concept'] = $concept; $q['given'][$k]['id'] = $concept . '@' . $q['given'][$k]['phase']; }
            foreach ($q['given'] as $g) $ids[] = $g['id'];
            if (count(array_unique($ids)) !== count($ids) || in_array($q['target']['id'], $ids, true)) continue;
            $try = $this->path($q);
            if (!$try['found']) continue;
            foreach ($combo as $k => $concept) if ($concept !== $p['given'][$k]['concept']) {
                $src = $q['given'][$k]['src'];
                $q['assumed'] = array_values(array_filter($q['assumed'], static fn($x) => !str_starts_with($x, "role:{$src}=")));
                $q['assumed'][] = "role:{$src}={$concept}";
            }
            return [$q, $try];
        }
        return [$p, $path];
    }

    /**
     * Все способы решения (до $max): от основной цепочки — обходы её звеньев, затем обходы звеньев найденных обходов.
     * Способы различаются набором законов; первый — основной. Не больше 40 поисков пути.
     */
    public function variants(array $p, array $chain, int $max = 4): array
    {
        $out = [$chain]; $seen = [self::lawSet($chain) => true]; $queue = [[$chain, []]]; $tries = 0;
        while ($queue !== [] && count($out) < $max && $tries < 40) {
            [$c, $ban] = array_shift($queue);
            foreach (array_reverse($c) as $link) {
                if ($link['how'] !== 'law' || count($out) >= $max || ++$tries > 40) continue;
                $b = [...$ban, self::sign($link)];
                $alt = $this->path($p, $b);
                if (!$alt['found'] || isset($seen[$k = self::lawSet($alt['chain'])]) || !$this->computes($p, $alt['chain'])) continue;
                $seen[$k] = true; $out[] = $alt['chain']; $queue[] = [$alt['chain'], $b];
            }
        }
        return $out;
    }

    /** Второй путь годится для проверки, только если считается: закон-утверждение («= const») путём не служит (L-144). */
    private function computes(array $p, array $chain): bool
    {
        try { $this->evaluate($p, $chain); return true; } catch (Throwable) { return false; }
    }

    private static function lawSet(array $chain): string
    {
        $s = array_map(static fn($r) => $r['how'] . ':' . ($r['law'] ?? '') . ':' . $r['out'], $chain); sort($s);
        return implode('|', $s);
    }

    /** Второй путь к искомому: в обход каждого звена основной цепочки по очереди, от искомого вниз. null — нет. */
    public function alternative(array $p, array $chain): ?array
    {
        foreach (array_reverse($chain) as $link) {
            $alt = $this->path($p, [self::sign($link)]);
            if ($alt['found'] && $alt['chain'] !== $chain && $this->computes($p, $alt['chain'])) return $alt['chain'];
        }
        return null;
    }

    /**
     * Согласованность данных: каждое данное, которое выводится из остальных, — выводится и сверяется.
     * → [{id, given, derived, chain}] — только выводимые; расхождение означает противоречие в условии.
     */
    public function consistency(array $p): array
    {
        $out = [];
        foreach ($p['given'] as $k => $g) {
            $q = $p; unset($q['given'][$k]); $q['given'] = array_values($q['given']);
            $q['target'] = ['concept' => $g['concept'], 'phase' => $g['phase'], 'form' => null, 'id' => $g['id']];
            $path = $this->path($q);
            if (!$path['found']) continue;
            try { $v = $this->evaluate($q, $path['chain'])[$g['id']]; } catch (InvalidArgumentException) { continue; }
            $out[] = ['id' => $g['id'], 'given' => $g['value'], 'derived' => $v];
        }
        return $out;
    }

    /** Закон применим к этой задаче: одна из основ needs есть в условии (или needs пусто). */
    private function applies(array $law, string $text): bool
    {
        $needs = self::list((string)($law['needs'] ?? ''));
        if ($needs === []) return true;
        foreach ($needs as $n) if (str_contains($text, $n)) return true;
        return false;
    }

    /** Подпись вывода — для запрета при поиске второго пути. */
    public static function sign(array $r): string { return $r['how'] . ':' . ($r['law'] ?? '') . ':' . implode(',', $r['inputs']); }

    /** Чего недостаёт: по законам искомого — величины, которых нет и которые не вывелись (если не хватает одной). */
    private function missing(array $p, array $rules, array $known): array
    {
        $out = []; $least = null;
        foreach ($rules as $r) if ($r['out'] === $p['target']['id'] && $r['how'] === 'law') {
            $lack = array_values(array_filter($r['inputs'], fn($in) => !isset($known[$in])));
            if (count($lack) === 1) $out[] = $lack[0];
            elseif ($lack !== [] && ($least === null || count($lack) < count($least))) $least = $lack;
        }
        // Ни одному закону не хватает одной величины — называется самый короткий набор недостающих («длина и ширина»).
        return $out !== [] ? array_values(array_unique($out)) : ($least !== null ? ['&', ...$least] : []);
    }

    // ── Расчёт ──────────────────────────────────────────────────────────────────────────────────────────────────

    /**
     * Значения цепочки в СИ. $values — данные (по умолчанию из модели); $probe — пробная система единиц: изменения
     * «на 10 км/ч» пересчитываются в неё же (проверка размерности).
     */
    public function evaluate(array $p, array $chain, ?array $values = null, bool $probe = false): array
    {
        if ($values === null) { $values = []; foreach ($p['given'] as $g) $values[$g['id']] = $g['value']; }
        foreach ($chain as $r) $values[$r['out']] = $this->step($p, $r, $values, $probe);
        return $values;
    }

    /** Одно звено: закон относительно нужного терма, изменение, перенос или сумма. */
    public function step(array $p, array $r, array $values, bool $probe = false): float
    {
        switch ($r['how']) {
            case 'carry': return $values[$r['inputs'][0]];
            case 'sum': return array_sum(array_map(fn($i) => $values[$i], $r['inputs']));
            case 'change':
                $c = $p['changes'][$r['change']]; $base = $values[$r['inputs'][0]];
                if ($c['op'] === 'mul') return $base * $c['by'];
                return $base + ($probe ? $c['by'] / $this->probe($c['dimv']) : $c['by']);
        }
        $law = $this->laws[$r['law']];
        [$lhs, $rhs] = array_map('trim', explode('=', (string)$law['expr'], 2));
        $vars = []; foreach ($r['map'] as $sym => $id) $vars[$sym] = $values[$id];
        if ($r['symbol'] === $lhs) return RitaExpression::evaluate($rhs, $vars);
        // Терм справа: выразить его из равенства, как в тетради (RitaAlgebra), и вычислить по выведенной формуле.
        // Вывод не дал дерева (формула не выражается) — дальше численно, а не падение (L-114).
        try { $tree = $this->derive($r['law'], $r['symbol'])['tree'] ?? null; if (is_array($tree)) return RitaAlgebra::value($tree, $vars); } catch (InvalidArgumentException) { }
        // Не выражается (входит дважды, в показателе): решить lhs = rhs(x) на положительных — делением отрезка в логарифмах.
        // Слева не величина, а выражение («m*d2r/dt2»): такой закон численно не считается.
        if (!array_key_exists($lhs, $vars)) throw new InvalidArgumentException('Закон не решается относительно искомого.');
        $f = function (float $x) use ($rhs, $vars, $r, $lhs): float { $v = $vars; $v[$r['symbol']] = $x; return RitaExpression::evaluate($rhs, $v) - $vars[$lhs]; };
        return self::root($f);
    }

    private array $derived = [];

    /**
     * Формула закона для нужного терма и шаги её вывода. → { law, formula, tree, steps: [{say, eq}], numeric }.
     * numeric — терм не выражается алгебраически, значение ищется численно (сказано словами).
     */
    public function derive(string $law, string $symbol): array
    {
        if (isset($this->derived["{$law}|{$symbol}"])) return $this->derived["{$law}|{$symbol}"];
        [$lhs, $rhs] = array_map('trim', explode('=', (string)$this->laws[$law]['expr'], 2));
        $shown = RitaAlgebra::show(RitaAlgebra::parse($lhs)) . ' = ' . RitaAlgebra::show(RitaAlgebra::parse($rhs));
        if ($symbol === $lhs) $out = ['law' => $shown, 'formula' => $shown, 'tree' => RitaAlgebra::parse($rhs), 'steps' => [], 'numeric' => false];
        else {
            try {
                $i = RitaAlgebra::isolate($lhs, $rhs, $symbol);
                $out = ['law' => $shown, 'formula' => RitaAlgebra::show(['s', $symbol]) . ' = ' . RitaAlgebra::show($i['formula']), 'tree' => $i['formula'], 'steps' => $i['steps'], 'numeric' => false];
            } catch (InvalidArgumentException $e) {
                $out = ['law' => $shown, 'formula' => $shown, 'tree' => null, 'steps' => [['say' => 'выразить не получается (' . $e->getMessage() . '), значение подбирается численно', 'eq' => $shown]], 'numeric' => true];
            }
        }
        return $this->derived["{$law}|{$symbol}"] = $out;
    }

    /** Единица СИ величины: «м», «м/с», «Дж»; безразмерная — пусто. */
    public function siUnit(string $concept): string
    {
        $dv = $this->q[$concept]['dimv'];
        foreach ($this->units as $u) if ($u['dimv'] === $dv && abs($u['factor'] - 1.0) < 1e-12) return $u['form'];
        return '';
    }

    /** Значение в основных единицах СИ: «120000 м», «7200 с». */
    public function si(string $concept, float $v): string
    {
        $dv = $this->q[$concept]['dimv'];
        foreach ($this->units as $u) if ($u['dimv'] === $dv && abs($u['factor'] - 1.0) < 1e-12) return RitaCore::fmt($v) . ' ' . $u['form'];
        return RitaCore::fmt($v);
    }

    /** Обозначение величины: символ из законов и номер этапа — «s₁», «v₂», «t» (один этап), «v_ср» (общий). */
    public function symbol(array $p, string $id): string
    {
        [$c, $ph] = explode('@', $id, 2);
        $sym = null;
        foreach ([true, false] as $core) foreach ($this->laws as $l) {
            if ($core && !preg_match('~^world:(quantities|problems)~', (string)($l['source'] ?? ''))) continue;
            foreach ($l['terms'] as $s => $t) if ($t['concept'] === $c) { $sym = $s; break 3; }
        }
        $sym = RitaAlgebra::show(['s', $sym ?? 'x']);
        if ($ph === 'all') return $sym . ($c === 'obj:speed' ? 'ср' : 'общ');
        if ((int)$p['phases'] === 1) return $sym;
        return $sym . strtr((string)$ph, ['0' => '₀', '1' => '₁', '2' => '₂', '3' => '₃', '4' => '₄', '5' => '₅', '6' => '₆', '7' => '₇', '8' => '₈', '9' => '₉']);
    }

    private static function root(callable $f): float
    {
        $lo = null; $prev = null; $prevX = null;
        for ($e = -12.0; $e <= 15.0; $e += 0.25) {
            $x = 10 ** $e;
            try { $y = $f($x); } catch (InvalidArgumentException) { $prev = null; continue; }
            if ($y == 0.0) return $x;
            if ($prev !== null && ($y > 0) !== ($prev > 0)) { $lo = $prevX; $hi = $x; break; }
            $prev = $y; $prevX = $x;
        }
        if ($lo === null) throw new InvalidArgumentException('Закон не решается относительно искомого на положительных значениях.');
        $flo = $f($lo);
        for ($k = 0; $k < 200 && ($hi - $lo) > 1e-14 * $hi; $k++) {
            $mid = ($lo + $hi) / 2; $fm = $f($mid);
            if ($fm == 0.0) return $mid;
            if (($fm > 0) === ($flo > 0)) { $lo = $mid; $flo = $fm; } else $hi = $mid;
        }
        return ($lo + $hi) / 2;
    }

    /** Наибольшая относительная невязка законов цепочки: обе части каждого равенства со всеми найденными значениями. */
    public function residual(array $chain, array $values): float
    {
        $worst = 0.0;
        foreach ($chain as $r) {
            if ($r['how'] !== 'law') continue;
            $law = $this->laws[$r['law']];
            [$lhs, $rhs] = array_map('trim', explode('=', (string)$law['expr'], 2));
            $vars = [$r['symbol'] => $values[$r['out']]]; foreach ($r['map'] as $sym => $id) $vars[$sym] = $values[$id];
            $right = RitaExpression::evaluate($rhs, $vars);
            $worst = max($worst, abs($right - $vars[$lhs]) / max(1e-300, abs($vars[$lhs]), abs($right)));
        }
        return $worst;
    }

    /** Множитель пробной системы единиц для размерности. */
    public function probe(array $dimv): float { $f = 1.0; foreach (self::BASE as $b) $f *= self::PROBE[$b] ** $dimv[$b]; return $f; }

    /** Данные в пробной системе: каждое значение — в единицах, которые в probe раз больше. */
    public function probeValues(array $p): array
    {
        $v = []; foreach ($p['given'] as $g) $v[$g['id']] = $g['value'] / $this->probe($this->q[$g['concept']]['dimv']);
        return $v;
    }

    // ── Речь ────────────────────────────────────────────────────────────────────────────────────────────────────

    /** Единица ответа: названная в вопросе, иначе составленная из основных единиц данных, иначе СИ. */
    public function unitFor(array $p, string $concept, ?string $asked = null): array
    {
        $dv = $this->q[$concept]['dimv'];
        if ($asked !== null && isset($this->units[mb_strtolower($asked)])) return $this->canonical($this->units[mb_strtolower($asked)]);
        $factor = 1.0;
        foreach (self::BASE as $b) if ($dv[$b] !== 0) $factor *= ((float)($this->units[$p['system'][$b] ?? '']['factor'] ?? 1.0)) ** $dv[$b];
        $cands = array_filter($this->units, fn($u) => $u['dimv'] === $dv);
        $pick = function (float $f) use ($cands) {
            $best = null;
            foreach ($cands as $u) if (abs($u['factor'] - $f) <= 1e-9 * max(1.0, $f)) {
                // Короче и с формами ответа — лучше: «ч», а не «часов».
                if ($best === null || (isset($this->say[$u['form']]) <=> isset($this->say[$best['form']])) > 0 || (!isset($this->say[$best['form']]) && mb_strlen($u['form']) < mb_strlen($best['form']))) $best = $u;
            }
            return $best;
        };
        return $pick($factor) ?? $pick(1.0) ?? ['form' => '', 'base' => '', 'factor' => 1.0, 'dimv' => $dv];
    }

    /** Та же единица в записи для ответа: «часа» → «ч» (с формами «час, часа, часов»), «километров» → «км». */
    private function canonical(array $u): array
    {
        $best = $u;
        $score = fn($x) => [isset($this->say[$x['form']]) ? 1 : 0, -mb_strlen($x['form'])];
        foreach ($this->units as $c) if ($c['base'] === $u['base'] && $c['dimv'] === $u['dimv'] && abs($c['factor'] - $u['factor']) <= 1e-12 * max(1.0, $u['factor']) && $score($c) > $score($best)) $best = $c;
        return $best;
    }

    private ?array $wordAlways = null;

    /**
     * Значение с единицей и формой слова: «2,5 часа», «5 часов», «72 км/ч». Единица названа в вопросе или встречалась
     * в данных — она; иначе удобная: из единиц той же размерности та, где число от 1 до 1000 («30 кВт»).
     */
    public function say(array $p, string $concept, float $si, ?string $asked = null, bool $words = false): string
    {
        $u = $this->unitFor($p, $concept, $asked);
        $fixed = $asked !== null;
        foreach ($p['given'] as $g) if (!$fixed && isset($this->units[mb_strtolower($g['form'])]) && $this->units[mb_strtolower($g['form'])]['dimv'] === $this->q[$concept]['dimv']) { $u = $this->unitFor($p, $concept, $g['form']); $fixed = true; }
        if (!$fixed && $u['factor'] == 1.0 && $si != 0.0 && (abs($si) >= 10000 || abs($si) < 1)) {
            // Удобная единица той же размерности: число ближе всего к десяткам — «1200 кДж», «2 кПа», а не «1200000 Дж».
            $score = fn($c) => abs(log10(abs($si) / $c['factor']) - 1.5);
            // Только десятичная приставка (множитель — степень тысячи): «м/мин» начинается с «м», но это метр, не милли (L-91, E-64).
            $prefix = fn($c) => abs(($k = log10((float)$c['factor']) / 3) - round($k)) < 1e-9 && round($k) != 0;
            // Произносимость единицы (rita_unit_say) на выбор не влияет (E-103): прежде в таблице не было единиц с приставкой.
            foreach ($this->units as $c) if ($c['dimv'] === $u['dimv'] && preg_match('/^[кМм]/u', $c['form']) && $prefix($c) && $score($c) < $score($u)) $u = $c;
        }
        $v = $si / (float)$u['factor'];
        $num = RitaCore::fmt($v);
        // Словами (E-103, П-271): в ответе-фразе — всегда; в формулах, подстановках и «Дано» — знаком, кроме единиц,
        // которые всегда говорились словами (rita_order unit.word_always: час, минута, рубль, штука, литр).
        $this->wordAlways ??= array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'unit.word_always' AND version = 1"), 'key_name');
        $forms = $words || in_array($u['form'], $this->wordAlways, true) ? ($this->say[$u['form']] ?? []) : [];
        if ($forms === []) return trim("{$num} {$u['form']}");
        $n = abs((int)round($v));
        $word = abs($v - round($v)) > 1e-9 ? $forms[1] : ($n % 10 === 1 && $n % 100 !== 11 ? $forms[0] : ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14) ? $forms[1] : $forms[2]));
        return "{$num} {$word}";
    }

    /** Название величины этапа: «скорость на втором этапе», «средняя скорость», «весь путь»; $case — падеж имени. */
    public function title(array $p, string $id, string $case = 'nom'): string
    {
        [$c, $ph] = explode('@', $id, 2);
        $t = $this->name($c, $case);
        if ($ph === 'all') return match ($c) { 'obj:speed' => $case === 'acc' ? 'среднюю скорость' : 'средняя скорость', 'obj:time' => 'всё время', 'obj:path_length' => 'весь путь', default => "{$t} всего" };
        if ((int)$p['phases'] === 1) return $t;
        $ord = ['первом', 'втором', 'третьем', 'четвёртом', 'пятом'][(int)$ph - 1] ?? "{$ph}-м";
        return "{$t} на {$ord} этапе";
    }

    /** Вопрос, переделанный в ответ, по первой подходящей рамке. */
    public function phrase(array $p, string $value): string
    {
        $q = rtrim(trim(mb_strtolower($p['question'])), '?. ');
        foreach ($this->frames as $f) {
            if (@preg_match('~' . $f['pattern'] . '~u', $q, $m) !== 1) continue;
            $out = strtr((string)$f['template'], ['{r}' => $value, '{K}' => $this->title($p, $p['target']['id'])]);
            $out = preg_replace_callback('/\{(\d)\}/', fn($x) => $m[(int)$x[1]] ?? '', $out) ?? $out;
            $out = trim(preg_replace('/\s+/u', ' ', $out) ?? $out);
            return mb_strtoupper(mb_substr($out, 0, 1)) . mb_substr($out, 1) . '.';
        }
        return $value . '.';
    }

    private static function cap(string $s): string { return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1); }

    /** Подпись звена: «Скорость на первом этапе: путь равен скорости, умноженной на время — v = s / t = 120 км / 2 ч = 60 км/ч.» */
    public function stepText(array $p, array $r, array $values): string
    {
        $title = self::cap($this->title($p, $r['out']));
        $val = $this->say($p, explode('@', $r['out'])[0], $values[$r['out']]);
        return match ($r['how']) {
            'law' => "{$title}: " . $this->laws[$r['law']]['note_ru'] . ' (' . self::math((string)$this->laws[$r['law']]['expr']) . '), ' . $this->substituted($p, $r, $values, $val) . '.',
            'change' => "{$title} после «{$p['changes'][$r['change']]['src']}»: {$val}.",
            'carry' => "{$title} та же: {$val}.",
            'sum' => "{$title} — сумма этапов: " . implode(' + ', array_map(fn($i) => $this->say($p, explode('@', $i)[0], $values[$i]), $r['inputs'])) . " = {$val}.",
            default => "{$title}: {$val}.",
        };
    }

    private static function math(string $e): string { return str_replace(['*', 'pi', '^2', '^3', 'rho', '/'], [' · ', 'π', '²', '³', 'ρ', ' / '], $e); }

    private static function mathKeep(string $e): string { return preg_replace('/\s+/u', ' ', str_replace(['*', 'pi', '^2', '^3', 'rho'], [' · ', 'π', '²', '³', 'ρ'], $e)) ?? $e; }

    /** Подстановка: терм слева — «отсюда v = 120 км / 2 часа = 60 км/ч»; справа — «из 72 км/ч = 180 км / t находим t = …». */
    private function substituted(array $p, array $r, array $values, string $val): string
    {
        [$lhs, $rhs] = array_map('trim', explode('=', (string)$this->laws[$r['law']]['expr'], 2));
        $expr = $r['symbol'] === $lhs ? $rhs : "{$lhs} = {$rhs}";
        $syms = array_keys($r['map']); usort($syms, fn($a, $b) => strlen($b) <=> strlen($a));
        $parts = [];
        foreach ($syms as $s) $parts[$s] = $this->say($p, explode('@', $r['map'][$s])[0], $values[$r['map'][$s]]);
        // Перед степенью — скобки: (5 см)²; деление — только между значениями, не внутри единицы «км/ч».
        $out = preg_replace_callback('/\b(' . implode('|', array_map('preg_quote', $syms)) . ')\b(\^)?/', fn($m) => isset($m[2]) ? "({$parts[$m[1]]})^" : $parts[$m[1]], str_replace('/', '÷', $expr)) ?? $expr;
        $out = str_replace('÷', ' / ', self::mathKeep($out));
        $sym = self::math($r['symbol']);
        return $r['symbol'] === $lhs ? "отсюда {$sym} = {$out} = {$val}" : "из {$out} находим {$sym} = {$val}";
    }

    /** Данные словами: «путь 120 км, время 2 часа, изменение «увеличил скорость на 20 %»». */
    public function givenText(array $p): string
    {
        $parts = array_map(fn($g) => $this->title($p, $g['id']) . ' ' . $this->say($p, $g['concept'], $g['value'], $g['form']), $p['given']);
        foreach ($p['changes'] as $c) $parts[] = '«' . $c['src'] . '»';
        return implode(', ', $parts);
    }

    public function missingText(array $p, array $ids): string
    {
        if (($ids[0] ?? null) === '&') return implode(' и ', array_map(fn($i) => $this->title($p, $i), array_slice($ids, 1)));
        return implode(' или ', array_map(fn($i) => $this->title($p, $i), $ids));
    }

    /** Последняя величина в тексте: число с единицей → [значение в СИ, размерность] или null («7800 кг/м³»). */
    private ?array $sayBack = null;

    public function measure(string $text): ?array
    {
        $all = $this->measureAll($text);
        return $all === [] ? null : $all[count($all) - 1];
    }

    /**
     * Все величины текста по порядку: «270 километров он проедет за 3 часа» — путь и время. Единица словами (E-103):
     * «200 джоулей», «4 метра на секунду в квадрате» — сначала к записи единицы по rita_unit_say (длинные фразы
     * раньше), чтобы величина узнавалась и в речи Риты, и у собеседника. → list<[si, dimv]>
     */
    public function measureAll(string $text): array
    {
        if ($this->sayBack === null) {
            $this->sayBack = [];
            foreach ($this->say as $form => $forms) if (isset($this->units[mb_strtolower((string)$form)])) foreach ($forms as $f) if ($f !== '' && $f !== $form) $this->sayBack[$f] = (string)$form;
            uksort($this->sayBack, fn($x, $y) => mb_strlen((string)$y) <=> mb_strlen((string)$x));
        }
        foreach ($this->sayBack as $f => $form) $text = (string)preg_replace('/(\d)\s+' . preg_quote((string)$f, '/') . '(?![\p{L}])/u', '$1 ' . $form, $text);
        $s = RitaMathMind::tokens($text); $out = [];
        foreach ($s as $i => $t) if ($t['t'] === 'num') { [$u] = $this->unitAt($s, $i + 1); if ($u !== null) $out[] = [$t['v'][0] / $t['v'][1] * $u['factor'], $u['dimv']]; }
        return $out;
    }

    /**
     * Представление из области: что за предмет задачи и зачем он — из картины мира («Поезд — транспортное средство,
     * его назначение — перевозить грузы, перевозить людей»). Нет предмета в памяти — null.
     */
    public function context(array $p): ?string
    {
        $c = $p['entities'][0] ?? null;
        if ($c === null) return null;
        $speak = $this->speak();
        $parent = $this->mem->value("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'is_a' AND status IN ('kb', 'confirmed') ORDER BY n, obj LIMIT 1", [$c]);
        if ($parent === null) return null;
        $out = self::cap($speak->phrase($c, 'nom')) . ' — ' . $speak->phrase((string)$parent, 'nom');
        $uses = array_column($this->mem->rows("SELECT obj FROM rita_relation WHERE subj = ? AND rel = 'used_for' AND status IN ('kb', 'confirmed') ORDER BY n, obj LIMIT 3", [$c]), 'obj');
        if ($uses !== []) $out .= ', назначение — ' . implode(', ', array_map(fn($u) => $speak->phrase((string)$u, 'nom'), $uses));
        return $out . '.';
    }

    /** Почему закон верен и что из него следует; null — нет в памяти. */
    public function why(string $law): ?array
    {
        $l = $this->laws[$law] ?? null;
        return $l === null || $l['cause'] === null ? null : ['rule' => (string)$l['note_ru'], 'cause' => (string)$l['cause'], 'effect' => (string)$l['effect']];
    }
}
