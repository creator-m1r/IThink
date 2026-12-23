<?php
declare(strict_types=1);

/**
 * Испытание гипотез вывода связей (Rita/docs/52-HYPOTHESES.md, D-274r): несколько способов восстановить скрытое значение
 * связи (s, rel, ?) на одном мериле — отложенных строках картины мира (RitaMask). Каждый предсказатель отдаёт догадки с
 * весом и адресами доводов; сборка объединяет их.
 *   H1 genus     — наследование: значения rel у родов понятия;
 *   H2 vector    — похожие по вектору сущности (без оси rel), голос — сходство (аналог эмбеддинга);
 *   H3 rules     — правила путей в стиле AMIE/AnyBURL: rel(x, y) ⇐ B(x, z) ∧ rel(z, y) и rel(x, y) ⇐ B(x, y), B — любая связь
 *                  или обратная; достоверность = верных / выведенных на учебных строках (стандартная, как в AMIE);
 *   H4 prior     — частое в классе: значения rel у понятий того же точного класса и слоя, доля;
 *   H5 frame     — аналогия по рамке смысла: похожие только по осям рамки;
 *   H6 attend    — внимание на сущностях (трансформер в духе HittER, Chen et al. 2021): токены — пары «связь — сосед»
 *                  сущности на один и два шага; вес токена = выученный вес вида связи (позиция) + β·сходство соседа
 *                  (содержание), softmax с температурой τ; значение — что сосед знает о rel. D-282r;
 *   H7 translate — направление связи на названных осях (аналог TransE, Bordes et al. 2013: голова + связь ≈ хвост): по учебным
 *                  парам — P(признак цели | признак источника); профиль ожидаемой цели по признакам сущности, кандидаты —
 *                  по совпадению с профилем. Ось самой связи у источника исключена. D-288r;
 *   H8 plane     — «плоскость» (слово владельца): то же по парам признаков источника, выполняющимся вместе (x₁ ∧ x₂ → цель),
 *                  как правила с двумя условиями (AnyBURL). D-288r.
 * Сборка: max (лучший довод, как AnyBURL), noisy-or (1 − Π(1 − p)), sum с весами гипотез (учатся шагом, как веса осей).
 * Правила выводятся только из учебных строк (остаток хеша ≠ 0) — отложенные не подсматриваются.
 */
final class RitaPredict
{
    public const HYPS = ['genus', 'vector', 'rules', 'prior', 'frame', 'attend', 'translate', 'plane'];
    private array $rel = [];      // rel → subj → [obj]
    private array $inv = [];      // rel → obj → [subj]
    private array $rules = [];    // rel → [[body, dir, conf, support]]
    private array $weights = ['genus' => 1.0, 'vector' => 1.0, 'rules' => 1.0, 'prior' => 0.5, 'frame' => 0.5, 'attend' => 0.0, 'translate' => 0.0, 'plane' => 0.0];
    private array $att = ['tau' => 0.3, 'beta' => 1.0, 'hops' => 2, 'max_tokens' => 60, 'l2' => 0.0, 'l2_max' => 8];   // attend.method
    private ?RitaCross $cross = null;

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaVector $vector, private int $holdoutMod = 5)
    {
        // Веса сборки — данные (predict.weights), найденные шагом обучения; нет строк — начальные.
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'predict.weights' AND version = 1") as $r) $this->weights[(string)$r['key_name']] = (float)$r['dir'];
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'attend.method' AND version = 1") as $r) $this->att[(string)$r['key_name']] = (float)$r['dir'];
    }

    private const INVERSE = ['has_part' => 'part_of', 'part_of' => 'has_part'];
    private bool $strict = false;
    /** Строгое мерило (L-130): скрывать и обратные строки отложенных; включать до load(). */
    public function setStrict(bool $on): void { $this->strict = $on; }

    public function setWeights(array $w): void { $this->weights = array_merge($this->weights, $w); }
    public function weights(): array { return $this->weights; }

    /** Граф в памяти без отложенных строк целевых связей (их и предсказываем). */
    public function load(array $targetRels): void
    {
        $this->rel = []; $this->inv = [];
        foreach ($this->mem->rows("SELECT subj, rel, obj FROM rita_relation WHERE status IN ('kb', 'confirmed')") as $r) {
            if (in_array($r['rel'], $targetRels, true) && $this->isHoldout($r)) continue;
            // Строгое мерило (L-130): обратная строка отложенной (o part_of s при отложенной s has_part o) тоже скрыта.
            if ($this->strict && isset(self::INVERSE[$r['rel']]) && in_array(self::INVERSE[$r['rel']], $targetRels, true)
                && $this->isHoldout(['subj' => $r['obj'], 'rel' => self::INVERSE[$r['rel']], 'obj' => $r['subj']])) continue;
            $this->rel[$r['rel']][$r['subj']][] = (string)$r['obj'];
            $this->inv[$r['rel']][$r['obj']][] = (string)$r['subj'];
        }
        foreach ($targetRels as $t) $this->rules[$t] = $this->mine($t);
    }

    /**
     * Три части мерила (L-48, D-289r): остаток 0 — отложенная (экзамен), 1 — учебная, 2 — проверочная (решение о шаге
     * обучения). С проверочной её строки тоже убираются из графа — иначе ответ виден и проверка завышена.
     */
    private bool $validOn = false;
    public function setValid(bool $on): void { $this->validOn = $on; }

    public function isHoldout(array $r): bool
    {
        $k = crc32("{$r['subj']}|{$r['rel']}|{$r['obj']}") % $this->holdoutMod;
        return $k === 0 || ($this->validOn && $k === 2);
    }

    /**
     * Вывод правил для rel (H3): шаблоны длины 1 (rel ⇐ B) и 2 (rel ⇐ B ∘ rel), B прямая или обратная. Достоверность —
     * верных пар / выведенных пар на учебных строках; правило с опорой меньше 3 или достоверностью меньше 0,05 — шум.
     */
    private function mine(string $target): array
    {
        $out = [];
        foreach (array_keys($this->rel) as $b) foreach (['fwd', 'inv'] as $dir) foreach ([1, 2] as $len) {
            if ($len === 1 && $b === $target && $dir === 'fwd') continue;   // само себя
            $m = $this->measureRule($target, $b, $dir, $len);
            if ($m['support'] >= 3 && $m['made'] > 0 && $m['conf'] >= 0.05) $out[] = ['body' => $b, 'dir' => $dir, 'len' => $len, 'conf' => $m['conf'], 'support' => $m['support']];
        }
        usort($out, fn($a, $c) => $c['conf'] <=> $a['conf']);
        return $out;
    }

    /**
     * Достоверность одного правила пути на учебных строках: rel ⇐ B (len 1) или rel ⇐ B ∘ rel (len 2), B прямая или
     * обратная. Как в AMIE (PCA): судим только там, где у x связь rel известна. → {conf, support (верных), made (выведенных)}
     */
    public function measureRule(string $target, string $b, string $dir, int $len): array
    {
        $truth = $this->rel[$target] ?? [];
        $edges = $dir === 'fwd' ? ($this->rel[$b] ?? []) : ($this->inv[$b] ?? []);
        $made = 0; $ok = 0;
        foreach ($edges as $x => $zs) {
            if (!isset($truth[$x])) continue;
            $ys = [];
            foreach ($zs as $z) {
                if ($z === $x) continue;
                if ($len === 1) $ys[$z] = true; else foreach ($truth[$z] ?? [] as $y) if ($y !== $x) $ys[$y] = true;
            }
            foreach (array_keys($ys) as $y) { $made++; if (in_array((string)$y, $truth[$x], true)) $ok++; }
        }
        return ['conf' => $made > 0 ? round($ok / $made, 4) : 0.0, 'support' => $ok, 'made' => $made];
    }

    /** Правила для отчёта. */
    public function rules(string $rel): array { return $this->rules[$rel] ?? []; }

    /** Догадки одной гипотезы: [значение => [p, [доводы]]], p ∈ (0, 1]. */
    public function hyp(string $h, string $s, string $rel): array
    {
        $out = [];
        $put = function (string $v, float $p, string $why) use (&$out, $s) { if ($v === $s) return; $out[$v][0] = max($out[$v][0] ?? 0, $p); $out[$v][1][] = $why; };
        switch ($h) {
            case 'genus':
                foreach ($this->world->genera($s) as $k => $g) foreach ($this->rel[$rel][$g] ?? [] as $v) $put($v, 0.9 / ($k + 1), "род {$g}");
                break;
            case 'vector':
            case 'frame':
                // Стороны явления (ось aspect) не участвуют: они почти только у явлений и сбивают умения и назначения предметов —
                // в векторе сборка −0,7 пункта hit@3, в рамке покрытие H5 10,5 → 35,8 %, но сборка тоже −0,7 (D-275r, L-30).
                $skip = $h === 'frame' ? ['genus', 'class1', 'class2', 'has_part', 'used_for', 'made_of', 'can', 'layer', 'aspect', $rel] : [$rel, 'aspect'];
                foreach ($this->vector->similar($s, 8, $skip) as $n) foreach ($this->rel[$rel][$n['concept']] ?? [] as $v) $put($v, (float)$n['sim'], "похоже {$n['concept']}");
                break;
            case 'rules':
                foreach ($this->rules[$rel] ?? [] as $r) {
                    $zs = $r['dir'] === 'fwd' ? ($this->rel[$r['body']][$s] ?? []) : ($this->inv[$r['body']][$s] ?? []);
                    foreach ($zs as $z) {
                        if ($r['len'] === 1) $put($z, $r['conf'], "правило {$rel} ⇐ {$r['body']}/{$r['dir']}");
                        else foreach ($this->rel[$rel][$z] ?? [] as $v) $put($v, $r['conf'], "правило {$rel} ⇐ {$r['body']}/{$r['dir']} ∘ {$rel} через {$z}");
                    }
                }
                break;
            case 'attend':
                // Трансформер на сущностях (57, Т1–Т2): токены собираются один раз, подсчёт — по выученным ключам и головам.
                foreach ($this->attendScore2($this->attendTokens($s, $rel), $this->attendLayer2($s, $rel), $rel) as $v => [$p, $why]) $put((string)$v, min(1.0, $p), $why);
                break;
            case 'translate':
            case 'plane':
                [$wt, $nt] = $this->translateModel($rel, $h === 'plane');
                $mine = $this->srcFeat($s, $rel, $h === 'plane');
                $sc = []; $by = [];
                foreach ($mine as $f) foreach ($wt[$f] ?? [] as $tt => $x) { $sc[$tt] = ($sc[$tt] ?? 0) + $x; $by[$tt][] = $f; }
                if ($sc === []) break;
                arsort($sc); $mx = reset($sc);
                foreach (array_slice($sc, 0, 10, true) as $tt => $x) $put((string)$tt, $x / $mx, ($h === 'plane' ? 'плоскость: ' : 'направление: ') . implode(', ', array_slice($by[$tt], 0, 3)) . ' — как у источников этой цели');
                break;
            case 'prior':
                $this->cross ??= new RitaCross($this->mem, $this->world);
                $cls = $this->cross->classOf($s, 2); $lay = $this->cross->layer($s);
                $cnt = []; $tot = 0;
                foreach ($this->rel[$rel] ?? [] as $x => $vs) {
                    if ($x === $s || $this->cross->classOf((string)$x, 2) !== $cls || $this->cross->layer((string)$x) !== $lay) continue;
                    $tot++; foreach (array_unique($vs) as $v) $cnt[$v] = ($cnt[$v] ?? 0) + 1;
                }
                foreach ($cnt as $v => $c) if ($c >= 2) $put((string)$v, $c / max(1, $tot), "частое у класса {$cls} слоя {$lay}");
                break;
        }
        return $out;
    }

    private ?array $attn = null;     // rel → kind → k → w (rita_attn)
    private ?array $heads = null;    // вид связи → голова

    private ?array $featAll = null;  // понятие → [«ось=значение»] (индекс rita_vector)
    private array $translate = [];   // rel → [P(признак цели | признак источника), признаки кандидатов]

    /** Признаки понятия — значения осей вектора («genus=obj:tool»). */
    public function feat(string $c): array
    {
        if ($this->featAll === null) {
            $this->vector->ensure(); $this->featAll = [];
            foreach ($this->mem->rows('SELECT concept, axis, value FROM rita_vector') as $r) $this->featAll[$r['concept']][] = "{$r['axis']}={$r['value']}";
        }
        // Действий (act:) в индексе нет — их вектор считается по месту (цели назначения и умения).
        if (!isset($this->featAll[$c]) && str_starts_with($c, 'act:')) {
            $this->featAll[$c] = [];
            foreach ($this->vector->vector($c) as $ax => $vals) foreach ($vals as $v) $this->featAll[$c][] = "{$ax}={$v}";
        }
        return $this->featAll[$c] ?? [];
    }

    /**
     * Модель направления rel (H7): цель представлена прототипом — признаками источников, которые к ней ведут по учебным
     * строкам (вложение цели из контекста, как в трансформере). Вес признака f для цели t — подъём: P(f | источник t) /
     * P(f | любой источник). Ось rel у источников исключена. → [вес[f][t], популярность[t]]
     */
    private function translateModel(string $rel, bool $pairs = false): array
    {
        $ck = $pairs ? "{$rel}|pairs" : $rel;
        if (isset($this->translate[$ck])) return $this->translate[$ck];
        $nft = []; $nt = []; $nf = []; $heads = 0;
        foreach ($this->rel[$rel] ?? [] as $h => $ts) {
            $fh = $this->srcFeat((string)$h, $rel, $pairs);
            if ($fh === []) continue;
            $heads++;
            foreach ($fh as $f) $nf[$f] = ($nf[$f] ?? 0) + 1;
            foreach (array_unique($ts) as $tt) { $nt[$tt] = ($nt[$tt] ?? 0) + 1; foreach ($fh as $f) $nft[$f][$tt] = ($nft[$f][$tt] ?? 0) + 1; }
        }
        $wt = [];
        foreach ($nft as $f => $byT) {
            if ($nf[$f] < 2 || $nf[$f] > 0.5 * $heads) continue;   // признак у одного или у половины источников — не различает
            foreach ($byT as $tt => $n) { if ($n < 2) continue; $lift = ($n / $nt[$tt]) / ($nf[$f] / $heads); if ($lift > 1.0) $wt[$f][(string)$tt] = log($lift); }
        }
        return $this->translate[$ck] = [$wt, $nt];
    }

    private array $featFreq = [];

    /** Признаки источника для направления: одиночные или пары из восьми самых редких (различающих) признаков. */
    private function srcFeat(string $c, string $rel, bool $pairs): array
    {
        $f = array_values(array_unique(array_filter($this->feat($c), fn($x) => !str_starts_with($x, "{$rel}="))));
        if (!$pairs) return $f;
        if ($this->featFreq === []) foreach ($this->featAll ?? [] as $fs) foreach (array_unique($fs) as $x) $this->featFreq[$x] = ($this->featFreq[$x] ?? 0) + 1;
        usort($f, fn($a, $b) => ($this->featFreq[$a] ?? 0) <=> ($this->featFreq[$b] ?? 0));
        $f = array_slice($f, 0, 8); sort($f);
        $out = [];
        foreach ($f as $i => $a) foreach (array_slice($f, $i + 1) as $b) $out[] = "{$a} ∧ {$b}";
        return $out;
    }

    /** Собирать второй слой и при l2 = 0 (обучение λ). */
    public function forceLayer2(bool $on): void { $this->att['l2_force'] = $on ? 1 : 0; }

    /** Выученные веса внимания на прогон (обучение подставляет, не меняя данных). */
    public function setAttn(string $rel, string $kind, string $k, float $w): void { $this->loadAttn(); $this->attn[$rel][$kind][$k] = $w; }
    public function attn(): array { $this->loadAttn(); return $this->attn; }

    private function loadAttn(): void
    {
        if ($this->attn !== null) return;
        $this->attn = []; $this->heads = [];
        try { foreach ($this->mem->rows('SELECT rel, kind, k, w FROM rita_attn') as $r) $this->attn[$r['rel']][$r['kind']][$r['k']] = (float)$r['w']; } catch (Throwable) {}
        foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'attend.head' AND version = 1") as $r) $this->heads[(string)$r['key_name']] = (string)$r['dir'];
    }

    /** Ключ вида связи соседа для rel: выученный, иначе — достоверность правила пути (начальная точка). */
    public function attnKey(string $rel, string $bd): float
    {
        $this->loadAttn();
        if (isset($this->attn[$rel]['key'][$bd])) return $this->attn[$rel]['key'][$bd];
        foreach ($this->rules[$rel] ?? [] as $r) if ($r['len'] === 2 && "{$r['body']}.{$r['dir']}" === $bd) return (float)$r['conf'];
        return 0.0;
    }

    /**
     * Токены внимания (нижний блок HittER): пары (вид связи·направление, сосед) на один шаг и через род на два; только
     * соседи, у которых rel известна. → [[сосед, связь.напр, шаг, сходство, голова, путь]]
     */
    public function attendTokens(string $s, string $rel): array
    {
        $this->loadAttn();
        $bodies = [];
        foreach ($this->rules[$rel] ?? [] as $r) if ($r['len'] === 2) $bodies["{$r['body']}.{$r['dir']}"] = true;
        foreach (array_keys($this->attn[$rel]['key'] ?? []) as $bd) $bodies[$bd] = true;
        $sim = array_column($this->vector->similar($s, 40, [$rel]), 'sim', 'concept');
        $tok = [];
        $hop = function (string $x, int $depth, string $via) use (&$hop, &$tok, $rel, $bodies, $sim, $s) {
            foreach ($this->rel as $b => $m) foreach (['fwd' => $m[$x] ?? [], 'inv' => $this->inv[$b][$x] ?? []] as $dir => $zs) {
                if (!isset($bodies["{$b}.{$dir}"])) continue;
                foreach ($zs as $z) {
                    if ($z === $s || $z === $x) continue;
                    if (isset($this->rel[$rel][$z])) $tok[] = [(string)$z, "{$b}.{$dir}", $depth, (float)($sim[$z] ?? 0.0), $this->heads[$b] ?? 'other', "{$via}{$b}.{$dir} → {$z}"];
                    if ($depth < (int)$this->att['hops'] && $b === 'is_a' && $dir === 'fwd') $hop((string)$z, $depth + 1, "{$via}is_a → {$z}, ");
                }
            }
        };
        $hop($s, 1, '');
        return $tok;
    }

    /**
     * Второй слой (Т3): соседи на один шаг, у которых rel неизвестна; для каждого первый слой предсказывает rel по его
     * собственной окрестности (уточнённое представление). Только при весе слоя l2 > 0. → [[связь.напр, сосед, токены соседа]]
     */
    public function attendLayer2(string $s, string $rel): array
    {
        $this->loadAttn();
        if (($this->attn[$rel]['param']['l2'] ?? $this->att['l2'] ?? 0.0) <= 0 && empty($this->att['l2_force'])) return [];
        $out = [];
        foreach ($this->rules[$rel] ?? [] as $r) {
            if ($r['len'] !== 2) continue;
            $bd = "{$r['body']}.{$r['dir']}";
            $zs = $r['dir'] === 'fwd' ? ($this->rel[$r['body']][$s] ?? []) : ($this->inv[$r['body']][$s] ?? []);
            foreach ($zs as $z) if ($z !== $s && !isset($this->rel[$rel][$z])) $out["{$bd}|{$z}"] = [$bd, (string)$z];
        }
        $out = array_slice(array_values($out), 0, (int)($this->att['l2_max'] ?? 8));
        foreach ($out as &$o) $o[] = $this->attendTokens($o[1], $rel);
        unset($o);
        return array_values(array_filter($out, fn($o) => $o[2] !== []));
    }

    /** Оба слоя: первый слой сущности + λ · (ключ связи × предсказание первого слоя у соседа без rel). */
    public function attendScore2(array $tok, array $layer2, string $rel): array
    {
        $out = $this->attendScore($tok, $rel);
        $l2 = $this->attn[$rel]['param']['l2'] ?? $this->att['l2'] ?? 0.0;
        if ($l2 <= 0) return $out;
        foreach ($layer2 as [$bd, $z, $tz]) {
            $k = $this->attnKey($rel, $bd);
            if ($k <= 0) continue;
            foreach ($this->attendScore($tz, $rel) as $v => [$p, $why]) {
                $add = $l2 * $k * $p;
                if (!isset($out[$v])) $out[$v] = [0.0, "второй слой: {$bd} → {$z}; {$why}"];
                $out[$v][0] += $add;
            }
        }
        return $out;
    }

    /**
     * Подсчёт внимания (верхний блок): в каждой голове — softmax по токенам (ключ / шаг + β·сходство), значение — что
     * сосед знает о rel; выход — сумма голов с весами. → [значение => [p, довод]]
     */
    public function attendScore(array $tok, string $rel): array
    {
        if ($tok === []) return [];
        $this->loadAttn();
        $tau = $this->attn[$rel]['param']['tau'] ?? $this->att['tau'];
        $beta = $this->attn[$rel]['param']['beta'] ?? $this->att['beta'];
        $relu = $this->attn[$rel]['param']['relu'] ?? 0.0;
        $by = [];
        foreach ($tok as $t) $by[$t[4]][] = $t;
        $out = []; $why = []; $hw = 0.0;
        foreach ($by as $h => $ts) {
            $w = $this->attn[$rel]['head'][$h] ?? 1.0;
            if ($w <= 0) continue;
            $sc = array_map(fn($t) => $this->attnKey($rel, $t[1]) / $t[2] + $beta * $t[3], $ts);
            array_multisort($sc, SORT_DESC, $ts);
            $sc = array_slice($sc, 0, (int)$this->att['max_tokens']); $ts = array_slice($ts, 0, (int)$this->att['max_tokens']);
            $mx = $sc[0]; $z = 0.0; $e = [];
            foreach ($sc as $i => $x) { $e[$i] = exp(($x - $mx) / max(0.01, $tau)); $z += $e[$i]; }
            $ho = [];
            foreach ($ts as $i => $t) {
                $vals = array_unique($this->rel[$rel][$t[0]] ?? []);
                foreach ($vals as $v) { $ho[$v] = ($ho[$v] ?? 0) + $e[$i] / $z / count($vals); $why[$v] ??= "внимание ({$h}): {$t[5]}"; }
            }
            // ReLU-порог в голове (E-20): вклад значения — max(0, вклад − θ); слабые доводы головы обнуляются до сложения голов.
            foreach ($ho as $v => $x) { $x = max(0.0, $x - $relu); if ($x > 0) $out[$v] = ($out[$v] ?? 0) + $w * $x; }
            $hw += $w;
        }
        $res = [];
        foreach ($out as $v => $p) $res[$v] = [$p / max(1e-9, $hw), $why[$v]];
        return $res;
    }

    /** Сборка гипотез. $how: max | noisyor | sum. → [[value, score, why]] по убыванию */
    public function predict(string $s, string $rel, array $hyps = self::HYPS, string $how = 'sum'): array
    {
        $agg = [];
        foreach ($hyps as $h) foreach ($this->hyp($h, $s, $rel) as $v => [$p, $why]) {
            $w = (float)($this->weights["{$rel}:{$h}"] ?? $this->weights[$h] ?? 1.0);   // вес по типу связи, иначе общий
            $a = &$agg[$v];
            $a ??= ['max' => 0.0, 'nor' => 1.0, 'sum' => 0.0, 'why' => []];
            $a['max'] = max($a['max'], $w * $p);
            $a['nor'] *= 1 - min(0.999, $w * $p);
            $a['sum'] += $w * $p;
            $a['why'][] = "{$h}: " . $why[0];
            unset($a);
        }
        $out = [];
        foreach ($agg as $v => $a) $out[] = ['value' => (string)$v, 'score' => round($how === 'max' ? $a['max'] : ($how === 'noisyor' ? 1 - $a['nor'] : $a['sum']), 5), 'why' => $a['why']];
        usort($out, fn($a, $b) => [$b['score'], $a['value']] <=> [$a['score'], $b['value']]);
        return $out;
    }

    /** Задачи мерила: строки rel; $part — holdout (остаток 0), train (1) или valid (2, проверочная). → [[subj, rel, obj]] */
    public function tasks(array $rels, int $limit, string $part = 'holdout'): array
    {
        $in = implode(',', array_fill(0, count($rels), '?'));
        $want = $part === 'train' ? 1 : ($part === 'valid' ? 2 : 0);
        $tasks = array_values(array_filter($this->mem->rows("SELECT subj, rel, obj FROM rita_relation WHERE rel IN ({$in}) AND subj LIKE 'obj:%' AND status IN ('kb', 'confirmed') ORDER BY subj, rel, obj", $rels),
            fn($r) => crc32("{$r['subj']}|{$r['rel']}|{$r['obj']}") % $this->holdoutMod === $want));
        return array_slice($tasks, 0, $limit);
    }

    /**
     * Испытание: на отложенных строках rel — hit@1, hit@3, MRR, покрытие (есть ли догадка) у набора гипотез и сборки.
     * $part: holdout (остаток 0) или train (остаток 1 — для обучения весов). → {tasks, hit1, hit3, mrr, cover, byRel}
     */
    public function evaluate(array $rels, array $hyps, string $how, int $limit = 400, string $part = 'holdout'): array
    {
        $tasks = $this->tasks($rels, $limit, $part);
        $h1 = $h3 = $mrr = $cover = 0; $by = [];
        foreach ($tasks as $t) {
            $g = array_column($this->predict((string)$t['subj'], (string)$t['rel'], $hyps, $how), 'value');
            $rank = array_search((string)$t['obj'], $g, true);
            $b = &$by[$t['rel']]; $b ??= ['n' => 0, 'hit3' => 0]; $b['n']++;
            if ($g !== []) $cover++;
            if ($rank === 0) $h1++;
            if ($rank !== false && $rank < 3) { $h3++; $b['hit3']++; }
            if ($rank !== false) $mrr += 1 / ($rank + 1);
            unset($b);
        }
        $n = max(1, count($tasks));
        foreach ($by as &$b) $b['hit3'] = round($b['hit3'] / max(1, $b['n']), 3);
        unset($b);
        return ['tasks' => count($tasks), 'hit1' => round($h1 / $n, 4), 'hit3' => round($h3 / $n, 4), 'mrr' => round($mrr / $n, 4), 'cover' => round($cover / $n, 4), 'byRel' => $by];
    }
}
