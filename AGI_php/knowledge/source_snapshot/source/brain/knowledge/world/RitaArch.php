<?php
declare(strict_types=1);

/**
 * Архитектурный слой (Rita/docs/27-BRAIN-ENTITIES.md, раздел 5; D-160): строение сущностей картины мира, их сравнение
 * и иерархия моделей. Архитектура сущности — три стороны:
 *
 *   строение   — какими связями она устроена и какого рода значения: (связь, значение) — 3, (связь, род) — 2,
 *                (связь, род рода) — 1; самые общие роды (предмет, изделие, понятие…) не в счёт;
 *   количество — сколько частей каждого рода (has_part с qty): «колесо × 2» у велосипеда и мотоцикла, «× 4» у
 *                автомобиля и автобуса — по этой стороне они разные группы;
 *   параметры  — числа из rita_measure (масса, длина, скорость…, суффиксы _typical и т. п. сводятся к основе);
 *                сходство чисел — по логарифму отношения: 15 кг и 20 кг близки, 15 кг и 12 т — нет.
 *
 * Сходство — по выбранной стороне или общее (строение 0,6, количество 0,25, параметры 0,15). Модели: похожие
 * сущности сводятся в модель уровня 1 с ядром строения (признаки, общие половине сущностей), модели — в модели уровня
 * 2 и 3 (ядро — общее у подмоделей): иерархия представлений. Модель, сущности которой из разных областей, связывает
 * области знаний общим строением.
 */
final class RitaArch
{
    public const RELS = ['has_part', 'made_of', 'made_from', 'used_for', 'part_of', 'lives_in', 'can', 'eats', 'uses_tool', 'works_in', 'measured_in', 'has_quality'];
    public const TOO_GENERAL = ['obj:thing', 'obj:artifact', 'obj:notion', 'act:action', 'obj:matter', 'obj:living', 'obj:object', 'obj:world', 'obj:substance', 'obj:concept', 'obj:part'];
    public const VIEWS = ['structure' => 0.4, 'count' => 0.15, 'params' => 0.1, 'context' => 0.1, 'purpose' => 0.25];
    public const REL_RU = ['has_part' => 'часть', 'made_of' => 'материал', 'made_from' => 'состав', 'used_for' => 'назначение', 'part_of' => 'входит в',
        'lives_in' => 'место', 'can' => 'умеет', 'eats' => 'питание', 'uses_tool' => 'орудие', 'works_in' => 'работает в', 'measured_in' => 'единица', 'has_quality' => 'величина'];

    private array $rels = [];     // subj → [[rel, obj, qty]]
    private array $incoming = []; // obj → [[rel, subj]] — как на сущность ссылается остальной мир
    private array $params = [];   // concept → [param => [value, unit, title]]
    private array $purpose = [];  // concept → ['act|role' => [value, num]] — назначение с ролями (rita_purpose)
    private array $sig = [];
    private array $up = [];

    public function __construct(private RitaMemory $mem, private RitaWorld $world)
    {
        foreach ($mem->rows("SELECT subj, rel, obj, qty FROM rita_relation WHERE rel IN ('" . implode("','", self::RELS) . "') AND status IN ('kb', 'confirmed', 'self')") as $r)
        { $this->rels[$r['subj']][] = [$r['rel'], (string)$r['obj'], $r['qty'] === null ? null : (int)$r['qty']]; $this->incoming[$r['obj']][] = [$r['rel'], (string)$r['subj']]; }
        foreach ($mem->rows('SELECT concept, act, role, value, num FROM rita_purpose') as $r) $this->purpose[$r['concept']][$r['act'] . '|' . $r['role']] = [$r['value'], $r['num'] === null ? null : (int)$r['num']];
        foreach ($mem->rows('SELECT concept, param, num, den, unit, title_ru FROM rita_measure') as $r) {
            if ((int)$r['den'] === 0) continue;
            $this->params[$r['concept']][self::paramKey((string)$r['param'])] = [(float)$r['num'] / (float)$r['den'], (string)$r['unit'], (string)$r['title_ru']];
        }
    }

    /** Основа имени параметра: mass_typical, mass_avg → mass. */
    public static function paramKey(string $p): string { return (string)preg_replace('/_(typical|avg|average|mean|max|min|approx|adult|record)$/', '', $p); }

    /** Сущности с архитектурой (хотя бы три признака строения). */
    public function entities(): array
    {
        return array_values(array_filter(array_keys($this->rels), fn($id) => $this->world->concept($id) !== null && count($this->signature($id)['structure']) >= 3));
    }

    /** Архитектура: три стороны признаков. */
    public function signature(string $id): array
    {
        if (isset($this->sig[$id])) return $this->sig[$id];
        $structure = []; $count = [];
        foreach ($this->rels[$id] ?? [] as [$rel, $obj, $qty]) {
            foreach ($this->lineage($obj) as $k => $g) {
                if (in_array($g, self::TOO_GENERAL, true)) continue;
                $key = "{$rel}|{$g}";
                $structure[$key] = max($structure[$key] ?? 0, 3 - $k);
            }
            if ($rel === 'has_part' && $qty !== null && $qty > 0) $count[$obj] = $qty;
        }
        $params = [];
        foreach ($this->params[$id] ?? [] as $k => [$v, $unit, $title]) if ($v > 0) $params[$k] = [$v, $unit, $title];
        // Окружение: как на сущность ссылаются — (связь, род того, кто ссылается): «входит в — атмосфера», «нужен для — …».
        $context = [];
        foreach ($this->incoming[$id] ?? [] as [$rel, $subj]) foreach (array_slice($this->lineage($subj), 1) as $k => $g) {
            if (in_array($g, self::TOO_GENERAL, true)) continue;
            $key = "{$rel}|{$g}";
            $context[$key] = max($context[$key] ?? 0, 2 - $k);
        }
        return $this->sig[$id] = ['structure' => $structure, 'count' => $count, 'params' => $params, 'context' => $context, 'purpose' => $this->purpose[$id] ?? []];
    }

    /** Значение и его роды на два уровня вверх. */
    private function lineage(string $id): array
    {
        if (isset($this->up[$id])) return $this->up[$id];
        $out = [$id]; $x = $id;
        for ($i = 0; $i < 2 && ($g = $this->world->genus($x)) !== null; $i++, $x = $g) $out[] = $g;
        return $this->up[$id] = $out;
    }

    /** Сходство по стороне (null — сравнить нечего) или общее. → 0..1 */
    public function similarity(array $a, array $b, string $view = 'all'): ?float
    {
        if ($view === 'all') {
            $sum = 0.0; $w = 0.0;
            foreach (self::VIEWS as $v => $weight) { $s = $this->similarity($a, $b, $v); if ($s !== null) { $sum += $s * $weight; $w += $weight; } }
            return $w > 0 ? $sum / $w : null;
        }
        if ($view === 'structure' || $view === 'context') {
            $fa = $a[$view] ?? []; $fb = $b[$view] ?? [];
            if ($view === 'context' && ($fa === [] || $fb === [])) return null;
            $common = 0; $all = 0;
            foreach (array_unique(array_merge(array_keys($fa), array_keys($fb))) as $k) { $common += min($fa[$k] ?? 0, $fb[$k] ?? 0); $all += max($fa[$k] ?? 0, $fb[$k] ?? 0); }
            return $all > 0 ? $common / $all : null;
        }
        if ($view === 'purpose') {
            // Назначение: одни и те же роли одного действия — совпадение слова 1, иначе 0; число — по отношению
            // (1 и 5 человек — 0,3; 5 и 50 — 0,5; 50 и 150 — 0,76).
            $shared = array_intersect_key($a['purpose'] ?? [], $b['purpose'] ?? []);
            if ($shared === []) return null;
            $s = 0.0;
            foreach ($shared as $k => $_) {
                [$va, $na] = $a['purpose'][$k]; [$vb, $nb] = $b['purpose'][$k];
                $s += ($na !== null && $nb !== null) ? max(0.0, 1 - abs(log10(max(1, $na) / max(1, $nb))) / 2) : ($va === $vb ? 1.0 : 0.0);
            }
            return $s / count($shared);
        }
        if ($view === 'count') {
            // Сравниваются части, посчитанные у обоих: 2 и 2 колеса — 1, 2 и 4 — 0,5, 2 и 8 — 0,25.
            $shared = array_intersect_key($a['count'], $b['count']);
            if ($shared === []) return null;
            $s = 0.0;
            foreach ($shared as $k => $_) $s += min($a['count'][$k], $b['count'][$k]) / max($a['count'][$k], $b['count'][$k]);
            return $s / count($shared);
        }
        // Параметры: близость по логарифму отношения (в 2 раза — 0,7; в 10 раз — 0; одна единица у обоих).
        $shared = array_filter(array_intersect_key($a['params'], $b['params']), fn($k) => $a['params'][$k][1] === $b['params'][$k][1], ARRAY_FILTER_USE_KEY);
        if ($shared === []) return null;
        $s = 0.0;
        foreach ($shared as $k => $_) $s += max(0.0, 1 - abs(log10($a['params'][$k][0] / $b['params'][$k][0])));
        return $s / count($shared);
    }

    /** Похожие сущности по стороне. → [[id, sim, cross]] */
    public function similar(string $id, string $view = 'all', int $top = 8): array
    {
        $me = $this->signature($id);
        $myDom = $this->domainsOf($id);
        $out = [];
        foreach ($this->entities() as $c) {
            if ($c === $id || $this->world->isa($c, $id) || $this->world->isa($id, $c)) continue;
            $s = $this->similarity($me, $this->signature($c), $view);
            if ($s === null || $s < 0.15) continue;
            $out[] = ['id' => $c, 'sim' => round($s, 3), 'cross' => array_intersect($myDom, $this->domainsOf($c)) === []];
        }
        usort($out, fn($x, $y) => $y['sim'] <=> $x['sim']);
        return array_slice($out, 0, $top);
    }

    /**
     * Разница двух архитектур по сторонам: строение — общее и только у одной; количество — «колесо: 2 и 4»;
     * параметры — «масса: 15 кг и 12000 кг». → {structure: {shared, only_a, only_b}, count: [...], params: [...], sim: {...}}
     */
    public function diff(string $a, string $b): array
    {
        $sa = $this->signature($a); $sb = $this->signature($b);
        $strong = fn($sig) => array_keys(array_filter($sig['structure'], fn($v) => $v >= 2));
        $ka = $strong($sa); $kb = $strong($sb);
        $count = [];
        foreach (array_unique(array_merge(array_keys($sa['count']), array_keys($sb['count']))) as $p) $count[$p] = [$sa['count'][$p] ?? null, $sb['count'][$p] ?? null];
        $params = [];
        foreach (array_unique(array_merge(array_keys($sa['params']), array_keys($sb['params']))) as $p)
            $params[$p] = [$sa['params'][$p] ?? null, $sb['params'][$p] ?? null];
        $purpose = [];
        foreach (array_unique(array_merge(array_keys($sa['purpose']), array_keys($sb['purpose']))) as $k) $purpose[$k] = [$sa['purpose'][$k] ?? null, $sb['purpose'][$k] ?? null];
        $sim = [];
        foreach (array_merge(array_keys(self::VIEWS), ['all']) as $v) $sim[$v] = $this->similarity($sa, $sb, $v);
        return ['purpose' => $purpose, 'structure' => ['shared' => array_values(array_intersect($ka, $kb)), 'only_a' => array_values(array_diff($ka, $kb)), 'only_b' => array_values(array_diff($kb, $ka))],
            'count' => $count, 'params' => $params, 'sim' => $sim];
    }

    /** Самые непохожие на всех: архитектуры без близких соседей — особое строение. → [[id, best]] */
    public function outliers(int $top = 10): array
    {
        $ents = $this->entities(); $out = [];
        foreach ($ents as $id) {
            $best = 0.0; $me = $this->signature($id);
            foreach ($ents as $c) if ($c !== $id) { $s = $this->similarity($me, $this->signature($c), 'structure'); if ($s !== null && $s > $best) $best = $s; }
            $out[] = ['id' => $id, 'best' => round($best, 3)];
        }
        usort($out, fn($x, $y) => $x['best'] <=> $y['best']);
        return array_slice($out, 0, $top);
    }

    /**
     * Иерархия моделей: уровень 1 — сущности с похожим строением и количеством (сходство ≥ 0,5), уровни 2 и 3 —
     * модели с похожими ядрами (≥ 0,3 и ≥ 0,15). Жадная кластеризация: богатые архитектуры — затравки. Модели
     * записываются в rita_arch и rita_arch_member (прежние стираются). → {levels: [число моделей по уровням]}
     */
    public function build(): array
    {
        $ents = $this->entities();
        usort($ents, fn($x, $y) => count($this->signature($y)['structure']) <=> count($this->signature($x)['structure']));
        $this->mem->exec('DELETE FROM rita_arch');
        $this->mem->exec('DELETE FROM rita_arch_member');
        // Уровень 1: строение + количество.
        $items = array_map(fn($id) => ['members' => [$id], 'sig' => $this->signature($id)], $ents);
        $levels = [];
        $prev = null;
        foreach ([1 => 0.5, 2 => 0.3, 3 => 0.15] as $level => $th) {
            $clusters = [];
            foreach ($items as $it) {
                $placed = false;
                foreach ($clusters as &$c) {
                    $s = $level === 1 ? $this->similarity($c['seed'], $it['sig'], 'structure') : $this->similarity($c['seed'], $it['sig'], 'structure');
                    if ($level === 1 && ($cs = $this->similarity($c['seed'], $it['sig'], 'count')) !== null) $s = 0.75 * (float)$s + 0.25 * $cs;
                    if ($s !== null && $s >= $th) { $c['items'][] = $it; $placed = true; break; }
                }
                unset($c);
                if (!$placed) $clusters[] = ['seed' => $it['sig'], 'items' => [$it]];
            }
            $next = [];
            foreach ($clusters as $k => $c) {
                if (count($c['items']) < 2 && $level > 1) { $next[] = $c['items'][0]; continue; }   // одиночка поднимается как есть
                $id = "arch:{$level}:" . ($k + 1);
                $members = array_merge(...array_map(fn($i) => $i['members'], $c['items']));
                $core = $this->core(array_map(fn($i) => $i['sig'], $c['items']));
                $doms = [];
                foreach ($members as $mbr) foreach (array_unique($this->domainsOf($mbr)) as $d) $doms[$d] = ($doms[$d] ?? 0) + 1;
                arsort($doms);
                $this->mem->exec('INSERT INTO rita_arch (id, level, parent, title_ru, core, size, domains) VALUES (?, ?, NULL, ?, ?, ?, ?)',
                    [$id, $level, $this->title($members, $core), json_encode($core, JSON_UNESCAPED_UNICODE), count($members), json_encode($doms, JSON_UNESCAPED_UNICODE)]);
                foreach ($c['items'] as $i) {
                    if (isset($i['arch'])) $this->mem->exec('UPDATE rita_arch SET parent = ? WHERE id = ?', [$id, $i['arch']]);
                    else foreach ($i['members'] as $mbr) $this->mem->exec('INSERT OR REPLACE INTO rita_arch_member (arch, concept, sim) VALUES (?, ?, ?)',
                        [$id, $mbr, (int)round(100 * (float)$this->similarity(['structure' => $core, 'count' => [], 'params' => [], 'context' => [], 'purpose' => []], $this->signature($mbr), 'structure'))]);
                }
                $next[] = ['members' => $members, 'sig' => ['structure' => $core, 'count' => [], 'params' => [], 'context' => [], 'purpose' => []], 'arch' => $id];
            }
            $levels[$level] = count(array_filter($next, fn($n) => isset($n['arch'])));
            $items = $next;
        }
        $this->mem->touch();
        return ['entities' => count($ents), 'levels' => $levels];
    }

    /** Ядро строения: признаки, которые есть хотя бы у половины архитектур (вес — средний). */
    private function core(array $sigs): array
    {
        $cnt = []; $sum = [];
        foreach ($sigs as $s) foreach ($s['structure'] as $k => $v) { $cnt[$k] = ($cnt[$k] ?? 0) + 1; $sum[$k] = ($sum[$k] ?? 0) + $v; }
        $core = [];
        foreach ($cnt as $k => $c) if ($c * 2 >= count($sigs)) $core[$k] = (int)round($sum[$k] / $c);
        arsort($core);
        return $core;
    }

    /** Имя модели: самый близкий общий род, который покрывает хотя бы 60 % сущностей, и главные признаки ядра. */
    private function title(array $members, array $core): string
    {
        $cnt = []; $depth = [];
        foreach ($members as $m) {
            $x = $m; $seen = [];
            for ($d = 0; $d < 8 && ($g = $this->world->genus($x)) !== null && !isset($seen[$g]); $d++, $x = $g) {
                $seen[$g] = true; $cnt[$g] = ($cnt[$g] ?? 0) + 1; $depth[$g] = min($depth[$g] ?? 99, $d);
            }
        }
        $pick = null;
        foreach ($cnt as $g => $c) {
            if ($c < 0.6 * count($members) || in_array($g, ['obj:world', 'obj:object'], true)) continue;
            // Ближе к сущностям (меньшая глубина) — точнее; при равенстве — покрывает больше.
            if ($pick === null || $depth[$g] < $depth[$pick] || ($depth[$g] === $depth[$pick] && $c > $cnt[$pick])) $pick = $g;
        }
        $head = $pick !== null ? $this->name($pick) : 'разное';
        $feat = [];
        foreach (array_slice(array_keys(array_filter($core, fn($v) => $v >= 2)), 0, 3) as $k) { [$r, $o] = explode('|', $k, 2); $feat[] = (self::REL_RU[$r] ?? $r) . ' — ' . $this->name($o); }
        return mb_substr($head . ($feat ? ': ' . implode('; ', $feat) : ''), 0, 200);
    }

    private ?RitaSpeak $speak = null;
    private ?RitaWord $word = null;

    /** Имя понятия речью Риты: согласование («транспортное средство») и зависимое слово действия («перевозить людей»). */
    public function name(string $id): string
    {
        $c = $this->world->concept($id);
        if ($c === null) return $id;
        if ($this->speak === null) {
            $t = new RitaTrace(); $b = new RitaBranch($this->mem, $t); $b->setIsa(fn($x, $y) => $this->world->isa($x, $y));
            $this->word = new RitaWord($this->mem);
            $this->speak = new RitaSpeak($this->word, $this->world, $b, $this->mem, $t);
        }
        if (str_starts_with($id, 'act:')) {
            $out = (string)$c['head'];
            foreach (array_filter(explode(' ', (string)($c['tail'] ?? ''))) as $tl) { [$l, $g] = explode(':', $tl, 2) + [1 => 'acc_sg']; $out .= ' ' . ($this->word->inflect($l, $g) ?? $l); }
            return $out;
        }
        try { return $this->speak->phrase($id, 'nom'); } catch (Throwable) { return trim(($c['mods'] ?? '') . ' ' . $c['head']); }
    }

    /** Области сущности (сфера и ветвь: science.physics). */
    public function domainsOf(string $id): array
    {
        static $cache = [];
        return $cache[$id] ??= array_values(array_unique(array_map(fn($d) => implode('.', array_slice(explode('.', substr((string)$d, 4)), 0, 2)),
            array_column($this->mem->rows('SELECT domain FROM rita_domain_member WHERE concept = ?', [$id]), 'domain'))));
    }

    /**
     * Исследование непохожей сущности (не удалять — понять): связи в обе стороны, области, род и уровень; почему она
     * непохожа; соседи по окружению (как на неё ссылается мир); гипотеза, где ей место.
     * → {why: [...], out: [...], in: [...], domains, kind, context_neighbors: [[id, sim]], hypothesis}
     */
    public function investigate(string $id): array
    {
        $sig = $this->signature($id);
        $why = [];
        $nOut = count($this->rels[$id] ?? []); $nIn = count($this->incoming[$id] ?? []);
        if ($nOut < 3) $why[] = "мало собственных связей ({$nOut}) — строение почти не описано";
        $kinds = array_unique(array_map(fn($r) => $r[0], $this->rels[$id] ?? []));
        $rare = array_filter($kinds, fn($k) => !in_array($k, ['has_part', 'made_of', 'used_for', 'can'], true));
        if ($rare !== []) $why[] = 'строение держится на редких видах связей: ' . implode(', ', array_map(fn($k) => self::REL_RU[$k] ?? $k, $rare));
        // Уровень сущности: величина, деятельность, область, понятие — не вещь; сравнивать её надо с такими же.
        $levels = ['obj:quantity' => 'величина', 'obj:activity' => 'деятельность', 'obj:science' => 'наука или область знаний', 'obj:notion' => 'отвлечённое понятие',
            'obj:natural_phenomenon' => 'природное явление', 'obj:place' => 'место', 'act:action' => 'действие', 'obj:living' => 'живое', 'obj:artifact' => 'изделие'];
        $kind = null;
        foreach ($levels as $g => $title) if ($this->world->isa($id, $g)) { $kind = $title; break; }
        if ($kind !== null && $kind !== 'изделие' && $kind !== 'живое') $why[] = "это {$kind}, а не вещь: сравнивать её строение нужно с другими сущностями этого рода";
        $myDom = $this->domainsOf($id);
        $neighbors = [];
        foreach (array_keys($this->incoming + $this->rels) as $c) {
            if ($c === $id || $this->world->concept($c) === null) continue;
            $sc = $this->similarity($sig, $this->signature($c), 'context');
            if ($sc !== null && $sc >= 0.2) $neighbors[] = ['id' => $c, 'sim' => round($sc, 3), 'domains' => $this->domainsOf($c)];
        }
        usort($neighbors, fn($x, $y) => $y['sim'] <=> $x['sim']);
        $neighbors = array_slice($neighbors, 0, 6);
        // Гипотеза: самая частая область соседей по окружению, если она не своя — возможно, сущность относится и к ней.
        $dc = [];
        foreach ($neighbors as $n) foreach ($n['domains'] as $d) $dc[$d] = ($dc[$d] ?? 0) + 1;
        arsort($dc);
        $topDom = $dc ? (string)array_key_first($dc) : null;
        $hyp = $topDom !== null && !in_array($topDom, $myDom, true)
            ? "по окружению «{$this->name($id)}» ближе к области {$topDom}: возможно, она относится и к ней — проверить"
            : ($neighbors ? 'по окружению сущность похожа на: ' . implode(', ', array_map(fn($n) => $this->name($n['id']), array_slice($neighbors, 0, 3))) . ' — общая модель по окружению'
                : 'соседей нет ни по строению, ни по окружению — сущность описана слишком скупо: задание учителю заполнить её поля');
        return ['why' => $why, 'out' => array_map(fn($r) => (self::REL_RU[$r[0]] ?? $r[0]) . ' — ' . $this->name($r[1]), $this->rels[$id] ?? []),
            'in' => array_map(fn($r) => $this->name($r[1]) . ' — ' . (self::REL_RU[$r[0]] ?? $r[0]), $this->incoming[$id] ?? []),
            'domains' => $myDom, 'kind' => $kind, 'context_neighbors' => $neighbors, 'hypothesis' => $hyp];
    }

    /** Модели сущности снизу вверх — её место в иерархии представлений. */
    public function modelsOf(string $id): array
    {
        $out = [];
        $a = $this->mem->value('SELECT arch FROM rita_arch_member WHERE concept = ? ORDER BY sim DESC LIMIT 1', [$id]);
        for ($i = 0; $a !== null && $i < 4; $i++) { $row = $this->mem->row('SELECT * FROM rita_arch WHERE id = ?', [$a]); if ($row === null) break; $out[] = $row; $a = $row['parent']; }
        return $out;
    }
}
