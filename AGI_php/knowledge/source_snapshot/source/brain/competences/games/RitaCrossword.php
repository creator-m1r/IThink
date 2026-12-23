<?php
declare(strict_types=1);

/**
 * Кроссворд — испытание мышления Риты (D-174): Алиса пишет определения к словам картины мира, Рита отгадывает своим
 * мозгом — по связям (питается, работает в, состоит из, нужен для…), роду, назначению с ролями, сути и области, с
 * учётом длины и букв на пересечениях. Здесь: выбор слов, раскладка сетки, отгадывание.
 */
final class RitaCrossword
{
    private const RELS = ['has_part', 'made_of', 'made_from', 'used_for', 'part_of', 'lives_in', 'can', 'eats', 'uses_tool', 'works_in', 'measured_in', 'has_quality'];

    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word, private RitaSentence $parser) {}

    /** Слова для кроссворда: понятия из одного слова (3–10 букв), у которых связей не меньше трёх. → [[id, word, facts]] */
    public function pickWords(int $n, int $seed): array
    {
        $rows = $this->mem->rows("SELECT c.id, c.head FROM rita_concept c WHERE c.id LIKE 'obj:%' AND c.mods = '' AND c.tail = '' AND c.status IN ('kb', 'confirmed')
            AND (SELECT COUNT(*) FROM rita_relation r WHERE r.subj = c.id AND r.rel <> 'is_a') >= 3");
        mt_srand($seed);
        shuffle($rows);
        $out = []; $seen = [];
        foreach ($rows as $r) {
            $w = mb_strtolower((string)$r['head']);
            if (isset($seen[$w]) || !preg_match('/^[а-яё]{3,10}$/u', $w) || count($this->world->findAllByName((string)$r['head'], [])) > 1) continue;
            $seen[$w] = true;
            $out[] = ['id' => (string)$r['id'], 'word' => $w, 'facts' => $this->facts((string)$r['id'])];
            if (count($out) >= $n) break;
        }
        return $out;
    }

    /** Факты о понятии для учителя: род, связи, назначение, суть — без самого слова. */
    public function facts(string $id): array
    {
        $name = fn(string $c) => trim(($this->world->concept($c)['mods'] ?? '') . ' ' . ($this->world->concept($c)['head'] ?? $c));
        $ru = ['has_part' => 'имеет часть', 'made_of' => 'сделан из', 'made_from' => 'состоит из', 'used_for' => 'нужен для', 'part_of' => 'входит в', 'lives_in' => 'живёт или находится в',
            'can' => 'умеет', 'eats' => 'питается', 'uses_tool' => 'работает орудием', 'works_in' => 'работает в', 'measured_in' => 'измеряется в', 'has_quality' => 'характеризуется'];
        $f = [];
        if (($g = $this->world->genus($id)) !== null) $f[] = 'род: ' . $name($g);
        foreach ($this->mem->rows("SELECT rel, obj FROM rita_relation WHERE subj = ? AND rel <> 'is_a' ORDER BY n LIMIT 8", [$id]) as $r) if (isset($ru[$r['rel']])) $f[] = $ru[$r['rel']] . ': ' . $name((string)$r['obj']);
        foreach ($this->world->purposeOf($id) as $act => $roles) foreach ($roles as $role => [$v, $num]) $f[] = 'назначение (' . $name($act) . '), ' . $role . ': ' . ($v ?? $num);
        $ess = $this->mem->value("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind = 'essential' ORDER BY n LIMIT 1", [$id]);
        if ($ess) $f[] = 'суть: ' . preg_replace('/^[^—]*—\s*/u', '', (string)$ess);
        return $f;
    }

    /**
     * Сетка: слова по очереди ставятся на пересечение с уже поставленными по общей букве (без наложений и касаний).
     * → {cells: {"r,c": буква}, words: [[word, r, c, dir, n]]} — dir: h | v; n — номер определения.
     */
    public static function layout(array $words): array
    {
        usort($words, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        $grid = []; $placed = [];
        $put = function (string $w, int $r, int $c, string $d) use (&$grid) { foreach (mb_str_split($w) as $i => $ch) $grid[($d === 'h' ? $r : $r + $i) . ',' . ($d === 'h' ? $c + $i : $c)] = $ch; };
        $fits = function (string $w, int $r, int $c, string $d) use (&$grid): bool {
            $L = mb_strlen($w); $cross = 0;
            [$dr, $dc] = $d === 'h' ? [0, 1] : [1, 0];
            if (isset($grid[($r - $dr) . ',' . ($c - $dc)]) || isset($grid[($r + $dr * $L) . ',' . ($c + $dc * $L)])) return false;
            foreach (mb_str_split($w) as $i => $ch) {
                $rr = $r + $dr * $i; $cc = $c + $dc * $i;
                $cur = $grid["{$rr},{$cc}"] ?? null;
                if ($cur !== null) { if ($cur !== $ch) return false; $cross++; continue; }
                // Соседи сбоку пустые — слова не слипаются.
                if (isset($grid[($rr + $dc) . ',' . ($cc + $dr)]) || isset($grid[($rr - $dc) . ',' . ($cc - $dr)])) return false;
            }
            return $cross > 0;
        };
        foreach ($words as $k => $w) {
            if ($k === 0) { $put($w, 0, 0, 'h'); $placed[] = [$w, 0, 0, 'h']; continue; }
            $done = false;
            foreach ($placed as [$pw, $pr, $pc, $pd]) {
                foreach (mb_str_split($pw) as $i => $pch) foreach (mb_str_split($w) as $j => $ch) {
                    if ($ch !== $pch) continue;
                    $d = $pd === 'h' ? 'v' : 'h';
                    [$r, $c] = $pd === 'h' ? [$pr - $j, $pc + $i] : [$pr + $i, $pc - $j];
                    if ($fits($w, $r, $c, $d)) { $put($w, $r, $c, $d); $placed[] = [$w, $r, $c, $d]; $done = true; break 3; }
                }
            }
        }
        // Нумерация по положению: сверху вниз, слева направо.
        usort($placed, fn($a, $b) => [$a[1], $a[2]] <=> [$b[1], $b[2]]);
        foreach ($placed as $i => &$p) $p[] = $i + 1;
        unset($p);
        return ['cells' => $grid, 'words' => $placed];
    }

    /**
     * Отгадать слово по определению, длине и известным буквам ('_' — неизвестная). → [[word, id, score, why]] по убыванию
     * Очки: связь кандидата с понятием определения — 3 (с его родом — 2), кандидат — вид понятия определения — 3,
     * роль назначения со словом определения — 2, слово определения в сути кандидата — 1, область определения — 1.
     */
    public function solve(string $clue, string $pattern): array
    {
        // «*» — длина неизвестна (восстановление предложения: известно только, сколько в нём слов).
        $len = $pattern === '*' ? null : mb_strlen($pattern);
        $sit = $this->parser->understand((new RitaPerceive())->units($clue));
        $lemmas = array_values(array_filter(array_column($sit['readings'], 'lemma'), fn($l) => is_string($l) && mb_strlen($l) > 2));
        $mentioned = [];
        foreach ($sit['nps'] as $n) {
            if (!is_string($n['head'] ?? null)) continue;
            $mods = array_values(array_filter(array_map(fn($m) => $m['lemma'] ?? null, $n['mods'] ?? [])));
            $c = $this->world->findByName((string)$n['head'], $mods) ?? $this->world->findByName((string)$n['head'], []);
            if ($c !== null) $mentioned[] = $c;
        }
        foreach ($lemmas as $l) if (($c = $this->world->findByName($l, [])) !== null) $mentioned[] = $c;
        $mentioned = array_values(array_unique($mentioned));
        $stems = array_unique(array_map(fn($l) => mb_substr($l, 0, 4), $lemmas));
        $rx = $len === null ? '/^.+$/u' : '/^' . str_replace('_', '.', preg_quote($pattern, '/')) . '$/u';
        $cands = [];
        foreach ($this->mem->rows("SELECT id, head FROM rita_concept WHERE id LIKE 'obj:%' AND mods = '' AND tail = '' AND LENGTH(head) > 0") as $r) {
            $w = mb_strtolower((string)$r['head']);
            if (($len !== null && mb_strlen($w) !== $len) || !preg_match($rx, $w)) continue;
            $id = (string)$r['id']; $score = 0.0; $why = [];
            foreach ($mentioned as $m) {
                if ($m === $id) { $score -= 5; continue; }   // само слово в определении — не ответ
                if ($this->world->isa($id, $m)) { $score += 4; $why[] = 'вид: ' . $this->world->concept($m)['head']; }
                foreach ($this->mem->rows("SELECT rel, obj FROM rita_relation WHERE subj = ? AND rel <> 'is_a'", [$id]) as $rel) {
                    // Связь с предметом определения («в больнице») — сильнее связи с общим действием («работать»).
                    if ($rel['obj'] === $m) { $score += str_starts_with($m, 'act:') ? 1.5 : 4; $why[] = $rel['rel'] . ': ' . $this->world->concept($m)['head']; }
                    elseif ($this->world->isa((string)$rel['obj'], $m)) { $score += 2; $why[] = $rel['rel'] . ' ~ ' . $this->world->concept($m)['head']; }
                }
            }
            // Назначение — своё и видов рода («ложка»: у столовой ложки — суп).
            $kinds = array_column($this->mem->rows("SELECT subj FROM rita_relation WHERE rel = 'is_a' AND obj = ?", [$id]), 'subj');
            $pHit = false;
            foreach (array_merge([$id], $kinds) as $k) foreach ($this->world->purposeOf((string)$k) as $roles) foreach ($roles as [$v]) if ($v !== null && !$pHit)
                foreach (preg_split('/[,\s]+/u', mb_strtolower((string)$v)) as $vw) foreach ($stems as $st) if (mb_strlen($vw) > 2 && str_starts_with($vw, $st)) { $score += 3; $why[] = "назначение: {$v}"; $pHit = true; break 2; }
            // Суть — только добирает (не больше 1,5): общие слова («работать») есть в сути многих понятий.
            $ess = mb_strtolower(implode(' ', array_column($this->mem->rows("SELECT note_ru FROM rita_essence WHERE concept = ? AND kind IN ('essential', 'fact') LIMIT 4", [$id]), 'note_ru')));
            $e = 0.0;
            foreach ($stems as $st) if ($st !== '' && mb_strlen($st) > 3 && str_contains($ess, $st)) { $e += 0.5; $why[] = "суть: {$st}…"; }
            $score += min(1.5, $e);
            if ($score > 0) $cands[] = ['word' => $w, 'id' => $id, 'score' => $score, 'why' => array_values(array_unique($why))];
        }
        // Конкретность: подходят и вид, и его род («автопилот» и «компьютер») — при равных или близких очках выше вид:
        // определение описывает именно его (управление транспортом), род подходит лишь потому, что вид — его часть.
        foreach ($cands as &$c) foreach ($cands as $o) if ($o['id'] !== $c['id'] && $this->world->isa($c['id'], $o['id']) && $c['score'] >= $o['score'] - 1.5) { $c['score'] = $o['score'] + 0.5; $c['why'][] = 'точнее, чем «' . $o['word'] . '»'; }
        unset($c);
        usort($cands, fn($a, $b) => $b['score'] <=> $a['score']);
        return array_slice($cands, 0, 5);
    }
}
