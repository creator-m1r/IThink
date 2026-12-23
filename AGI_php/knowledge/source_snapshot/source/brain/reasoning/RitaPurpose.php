<?php
declare(strict_types=1);

/**
 * Назначение с ролями — общий принцип анализа и синтеза для любой области (D-160). Сущность служит действию при
 * условиях — ролях (rita_purpose): что, для кого, сколько, кто выбирает путь, чем движется, объём… Модуль не знает
 * областей: ложки, транспорт, инструменты, профессии — одни и те же операции.
 *
 *   requirements — требования из слов задачи: понятия (суп, груз), количество (число; «один», «несколько», «группа»,
 *                  «много»), слова условий;
 *   fit          — насколько назначение сущности подходит к требованиям, по ролям и с объяснением: понятие — по роду
 *                  или основе слова, число — по попаданию в диапазон и по отношению, слово — по совпадению;
 *   choose       — анализ: виды рода по убыванию пригодности;
 *   compare      — разница назначений двух сущностей по ролям;
 *   synthesize   — синтез: если ни один вид не подходит целиком, гипотеза новой системы — каждая роль от вида,
 *                  который лучше всех её выполняет («как автомобиль, но вместимостью как автобус»).
 */
final class RitaPurpose
{
    /** Слова количества → диапазон людей или предметов [от, до]. */
    private const QUANTITY = ['один' => [1, 1], 'одна' => [1, 1], 'одиночка' => [1, 1], 'сам' => [1, 1], 'вдвоём' => [2, 2], 'двое' => [2, 2],
        'несколько' => [2, 6], 'семья' => [2, 6], 'компания' => [3, 8], 'группа' => [10, 60], 'класс' => [20, 40], 'много' => [20, 2000],
        'толпа' => [50, 2000], 'тысяча' => [500, 2000]];

    /** Роли-вместимости: их можно набрать несколькими единицами (12 человек — 3 автомобиля), считается заполнение. */
    public const CAPACITY = ['capacity', 'volume', 'load'];
    /** Роли предмета действия: с ними сверяются понятия задачи. */
    public const TARGET = ['object', 'for_whom'];

    public function __construct(private RitaMemory $mem, private RitaWorld $world) {}

    /** Потребность из диапазона: число — само число, слово («группа» 10–60) — середина диапазона. */
    public static function needOf(array $range): int { return $range[0] === $range[1] ? $range[0] : (int)round(($range[0] + $range[1]) / 2); }

    /**
     * План по вместимости: единиц = ⌈потребность / вместимость⌉, заполнение = потребность / (единиц × вместимость).
     * → {units, util, text: «3 единицы, заполнены на 80 % — выгодно»}
     */
    public static function plan(int $need, int $cap): array
    {
        $units = (int)max(1, ceil($need / max(1, $cap)));
        $util = $need / ($units * max(1, $cap));
        $pct = (int)round(100 * $util);
        $verdict = $util >= 0.6 ? ($units > 5 ? 'заполнены, но единиц много' : 'выгодно') : ($util >= 0.3 ? 'занято наполовину' : 'невыгодно: почти пусто');
        return ['units' => $units, 'util' => $util, 'text' => "{$units} шт., заполнено на {$pct} % — {$verdict}"];
    }

    /** Требования из слов задачи (леммы и найденные понятия). → {concepts: [id], range: [от, до]|null, words: [основы]} */
    public function requirements(array $lemmas, array $concepts = [], array $numbers = []): array
    {
        $range = null;
        foreach ($lemmas as $l) if (isset(self::QUANTITY[$l])) $range = self::QUANTITY[$l];
        $hasNumber = $numbers !== [];
        // Число задачи — простое или дробью [числитель, знаменатель] из разбора («12 человек» → [12, 1]).
        foreach ($numbers as $n) { $v = is_array($n) ? ($n[0] ?? 0) / max(1, $n[1] ?? 1) : $n; if (is_numeric($v) && $v > 0) $range = [(int)round($v), (int)round($v)]; }
        $stop = ['какой', 'какая', 'нужный', 'нужно', 'нужен', 'подходить', 'для', 'быть', 'который', 'что', 'чтобы', 'это'];
        // Слова условий — не понятия задачи: «человек» в «перевезти 12 человек» — то, что считают, а не условие
        // (иначе совпадёт с «сам человек» у велосипеда).
        $heads = array_map(fn($c) => (string)($this->world->concept($c)['head'] ?? ''), $concepts);
        $words = array_values(array_unique(array_map(fn($l) => mb_substr(mb_strtolower((string)$l), 0, 4),
            // Слово количества при явном числе — не количество, а условие: «12 человек сами выбирают путь» — сам едущий.
            array_filter($lemmas, fn($l) => is_string($l) && mb_strlen($l) > 2 && !in_array($l, $stop, true) && (!isset(self::QUANTITY[$l]) || ($hasNumber && $l === 'сам')) && !in_array($l, $heads, true)))));
        return ['concepts' => array_values(array_unique($concepts)), 'range' => $range, 'words' => $words];
    }

    /**
     * Пригодность назначения сущности к требованиям. → {score, act, why: [роль => пояснение], missing: [что не выполнено]}
     * Число: попало в диапазон — 3, нет — по отношению к ближней границе (в 2 раза — 1,5; в 10 — 0) и пометка.
     */
    public function fit(string $id, array $req): array
    {
        $best = ['score' => 0.0, 'act' => null, 'why' => [], 'missing' => []];
        foreach ($this->world->purposeOf($id) as $act => $roles) {
            $score = 0.0; $why = []; $missing = []; $used = [];
            $actHead = mb_strtolower((string)($this->world->concept($act)['head'] ?? ''));
            foreach ($req['words'] as $st) if (str_starts_with($actHead, $st)) { $score += 1; $why['действие'] = $actHead; }
            $numeric = array_filter($roles, fn($v) => $v[1] !== null);
            if ($req['range'] !== null && $numeric !== []) {
                $need = self::needOf($req['range']);
                foreach ($numeric as $role => [, $cap]) {
                    if (in_array($role, self::CAPACITY, true)) {
                        // Вместимость (D-160): сколько единиц нужно и насколько они заполнены. Хорошо — заполнено и
                        // единиц немного: 12 человек — 3 автомобиля по 80 % лучше, чем 1 автобус на 24 % или 12 велосипедов.
                        $plan = self::plan($need, $cap);
                        $score += 3 * $plan['util'] / (1 + 0.3 * ($plan['units'] - 1));
                        $why[$role] = $plan['text'];
                        if ($plan['util'] < 0.3) $missing[$role] = $plan['text'];
                    } elseif ($cap >= $req['range'][0] && $cap <= max($req['range'][0], $req['range'][1]) * 1.5) { $score += 3; $why[$role] = "{$cap} — подходит"; }
                    else { $missing[$role] = "{$cap}, а нужно " . ($req['range'][0] === $req['range'][1] ? $req['range'][0] : "{$req['range'][0]}–{$req['range'][1]}"); }
                }
            }
            foreach ($roles as $role => [$val, $num]) {
                if ($val === null) continue;
                $vw = preg_split('/[,\s]+/u', mb_strtolower((string)$val)) ?: [];
                // Понятия задачи — только с ролями «что / для кого» (суп для ложки); описательные роли («кто едет: сам
                // человек») — только со словами условий.
                if (in_array($role, self::TARGET, true)) foreach ($req['concepts'] as $c) {
                    $ch = mb_strtolower((string)($this->world->concept($c)['head'] ?? ''));
                    foreach ($vw as $x) if (mb_strlen($x) > 2 && $ch !== '' && mb_substr($x, 0, 4) === mb_substr($ch, 0, 4)) { $score += 2; $why[$role] = $val; }
                }
                // Слова условий («сам», «рельсы») — только для слов-условий, не для количества и не для самих понятий.
                // Одно условие задачи засчитывается один раз, в первой подошедшей роли.
                foreach ($req['words'] as $st) foreach ($vw as $x) if (mb_strlen($x) > 2 && (str_starts_with($x, $st) || str_starts_with($st, $x)) && !isset($why[$role]) && !isset($used[$st])) { $score += 1; $why[$role] = $val; $used[$st] = true; }
            }
            if ($score > $best['score']) $best = ['score' => round($score, 2), 'act' => $act, 'why' => $why, 'missing' => $missing];
        }
        return $best;
    }

    /** Анализ: виды рода (у которых есть назначение) по пригодности. → [[id, score, act, why, missing]] */
    public function choose(string $genus, array $req): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT DISTINCT concept FROM rita_purpose') as $r) {
            $id = (string)$r['concept'];
            if ($id === $genus || !$this->world->isa($id, $genus)) continue;
            $f = $this->fit($id, $req);
            if ($f['score'] > 0) $out[] = ['id' => $id] + $f;
        }
        usort($out, fn($a, $b) => $b['score'] <=> $a['score']);
        return $out;
    }

    /** Разница назначений по ролям одного действия. → [[role, title, a, b]] */
    public function compare(string $a, string $b): array
    {
        $pa = $this->world->purposeOf($a); $pb = $this->world->purposeOf($b);
        $titles = array_column($this->mem->rows('SELECT role, title_ru FROM rita_purpose_role ORDER BY n'), 'title_ru', 'role');
        $out = [];
        foreach (array_intersect_key($pa, $pb) as $act => $ra) foreach ($titles as $role => $title) {
            if (!isset($ra[$role], $pb[$act][$role]) || $ra[$role] === $pb[$act][$role]) continue;
            $out[] = ['role' => $role, 'title' => $title, 'a' => self::say($ra[$role]), 'b' => self::say($pb[$act][$role]), 'act' => $act];
        }
        return $out;
    }

    /**
     * Синтез: ни один вид не выполняет все требования — гипотеза новой системы: основа — самый пригодный вид, роли,
     * в которых он не дотягивает, — от вида, который выполняет их лучше всех. → {base, borrow: [[role, from, value]], note}
     */
    public function synthesize(string $genus, array $req): ?array
    {
        $ranked = $this->choose($genus, $req);
        if ($ranked === []) return null;
        $base = $ranked[0];
        if ($base['missing'] === []) return ['base' => $base['id'], 'borrow' => [], 'note' => 'подходит целиком'];
        $borrow = [];
        foreach ($base['missing'] as $role => $why) {
            foreach (array_slice($ranked, 1) as $c) if (!isset($c['missing'][$role]) && isset($c['why'][$role])) {
                $borrow[] = ['role' => $role, 'from' => $c['id'], 'value' => $c['why'][$role]];
                break;
            }
        }
        return ['base' => $base['id'], 'borrow' => $borrow, 'note' => $borrow === [] ? 'роли, которых не хватает, нет ни у одного вида — нужна новая сущность' : 'гипотеза: основа и заимствованные роли'];
    }

    public static function say(array $v): string { return $v[1] !== null ? ($v[1] === 1 ? 'один' : 'до ' . $v[1]) : (string)$v[0]; }
}
