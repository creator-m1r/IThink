<?php
declare(strict_types=1);

/**
 * Воображение (Rita/docs/30-IMAGINATION.md, D-230m): реплика → образ — сцена rita-imagine/1 для рук на JavaScript
 * (Rita/js/rita-imagine.mjs). Мозг решает, что представить; как нарисовать — руки.
 *
 *   1. образы — предметы реплики, у которых есть каркас: свой или ближайшего рода (rita_wireframe); абстрактное без
 *      каркаса не представляется;
 *   2. части каркаса (rita_wireframe_part) сверяются с картиной мира: часть, которой отвечает has_part предмета, связана с
 *      графом; часть формы, которой в графе нет, — пробел знания (gap);
 *   3. движение — по глаголу (rita_motion): «кошка идёт» — шаг, «солнце зашло» — опускается за край земли; «умеет
 *      летать» — движение у инфинитива; второй участник — по роли из той же строки («бежит за птицей» — погоня), а тот,
 *      за кем гонятся, убегает так, как умеет по картине мира (rita_order imagine.flee: птица улетает);
 *   4. место без движения — по предлогу (rita_order imagine.place): «кошка на столе» — сверху;
 *   5. связи картины мира — по списку rita_order imagine.links: род, части (к части каркаса), умения, где живёт, что ест;
 *      связи между предметами сцены — отдельно, дугой между ними.
 *
 * В коде нет ни одного предмета и ни одного движения: всё — строки таблиц. Тот же вход и ревизия — та же сцена.
 */
final class RitaImagine
{
    private const MAX_OBJECTS = 4;
    private const LINKS_PER_REL = 3;
    private const LINKS_PER_OBJECT = 10;

    /** @var array<string, ?array> каркас понятия (с наследованием) на время реплики */
    private array $frameOf = [];

    /** @param callable(string): string $name имя понятия в именительном падеже */
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaWord $word, private RitaTrace $trace, private $name) {}

    /** Реплика зовёт воображение: «представь», «вообрази», «пофантазируй». */
    public function cue(array $sit): bool
    {
        $cue = $this->order('imagine.cue');
        foreach ($sit['verbs'] as $v) if (isset($cue[(string)$v['lemma']])) return true;
        return false;
    }

    /**
     * Образ реплики → сцена rita-imagine/1 или null, если представить нечего.
     * @return ?array{format: string, text: string, objects: list<array>, motions: list<array>, links: list<array>, gaps: list<string>, ground: string}
     */
    public function build(array $sit, string $text, array $seen = []): ?array
    {
        $objects = [];
        $byNp = [];
        foreach ($sit['nps'] as $i => $np) {
            if (count($objects) >= self::MAX_OBJECTS) break;
            $c = $this->conceptOf($np);
            if ($c === null) continue;
            $fr = $this->frame($c);
            if ($fr === null) continue;
            if (($k = array_search($c, array_column($objects, 'concept'), true)) !== false) { $byNp[$i] = $objects[$k]['id']; continue; }
            $id = 'o' . (count($objects) + 1);
            $byNp[$i] = $id;
            $objects[] = $this->object($id, $c, $fr, $np, $sit);
        }
        // Увиденное глазом-учителем на снимке (D-232m) — тоже образы сцены, если реплика о них не сказала.
        foreach ($seen as $c) {
            if (count($objects) >= self::MAX_OBJECTS || in_array($c, array_column($objects, 'concept'), true) || ($fr = $this->frame((string)$c)) === null) continue;
            $objects[] = $this->object('o' . (count($objects) + 1), (string)$c, $fr, ['head' => null, 'prep' => null, 'cases' => []], $sit);
        }
        if ($objects === []) return null;
        $index = [];
        foreach ($objects as $k => $o) $index[$o['id']] = $k;

        // Подлежащее — первая группа без предлога в именительном; иначе первый образ.
        $subj = null;
        foreach ($sit['nps'] as $i => $np) if (isset($byNp[$i]) && $np['prep'] === null && in_array('nom', (array)$np['cases'], true)) { $subj = $byNp[$i]; break; }
        $subj ??= $objects[0]['id'];

        // Движение: глаголы реплики, кроме зова воображения и опорных («умеет летать» — летать).
        $cue = $this->order('imagine.cue');
        $skip = $this->order('imagine.skip');
        $motions = [];
        $verbUsed = null;
        foreach ($sit['verbs'] as $v) {
            $lemma = (string)$v['lemma'];
            if (isset($cue[$lemma]) || isset($skip[$lemma])) continue;
            $row = $this->mem->row('SELECT * FROM rita_motion WHERE verb = ?', [$lemma]);
            if ($row === null) continue;
            $this->trace->read("rita_motion:{$lemma}");
            $verbUsed = $lemma;
            $m = ['obj' => $subj, 'motion' => (string)$row['motion'], 'verb' => $lemma, 'target' => null];
            // Второй участник — по роли из строки движения.
            $roles = array_filter(explode(',', (string)$row['target']));
            foreach ($sit['nps'] as $i => $np) {
                if (!isset($byNp[$i]) || $byNp[$i] === $subj) continue;
                $role = $np['prep'] ?? (in_array('acc', (array)$np['cases'], true) ? 'acc' : null);
                if ($role !== null && in_array($role, $roles, true)) { $m['target'] = $byNp[$i]; break; }
            }
            if ($m['target'] !== null && (string)$row['with_m'] !== '') $m['motion'] = (string)$row['with_m'];
            $motions[] = $m;
            break;
        }
        // Погоня: тот, кого догоняют, убегает так, как умеет (птица улетает, рыба уплывает).
        foreach ($motions as $m) {
            if ($m['motion'] !== 'chase' || $m['target'] === null) continue;
            $t = $objects[$index[$m['target']]]['concept'];
            $can = array_column($this->world->relations($t, 'can'), 'obj');
            $flee = null;
            foreach ($this->mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'imagine.flee' AND version = 1 ORDER BY n") as $r) {
                if (in_array($r['key_name'], $can, true)) { $flee = (string)$r['dir']; $this->trace->read("rita_relation:{$t}|can|{$r['key_name']}"); break; }
            }
            $motions[] = ['obj' => $m['target'], 'motion' => 'flee', 'verb' => null, 'target' => $m['obj'], 'how' => $flee ?? 'run'];
        }
        // Место без движения: «кошка на столе».
        $place = $this->order('imagine.place');
        foreach ($sit['nps'] as $i => $np) {
            if (!isset($byNp[$i]) || $byNp[$i] === $subj || $np['prep'] === null || !isset($place[$np['prep']])) continue;
            if (array_filter($motions, fn($m) => $m['target'] === $byNp[$i]) !== []) continue;
            $objects[$index[$subj]]['rel'] = ['to' => $byNp[$i], 'how' => $place[$np['prep']]];
            break;
        }

        // Связи картины мира: свои у каждого образа и между образами сцены.
        $links = [];
        $labels = $this->order('imagine.links');
        $inScene = [];
        foreach ($objects as $o) $inScene[$o['concept']] = $o['id'];
        foreach ($objects as $o) {
            $n = 0;
            foreach ($labels as $rel => $label) {
                $k = 0;
                foreach ($this->world->relations($o['concept'], $rel) as $r) {
                    $to = (string)$r['obj'];
                    if ($rel === 'is_a' && $k > 0) break;                     // род — один, ближайший
                    $other = $inScene[$to] ?? null;
                    if ($other === null) foreach ($inScene as $c => $oid) if ($oid !== $o['id'] && $this->world->isa($c, $to) && $rel !== 'is_a') { $other = $oid; break; }
                    $link = ['from' => $o['id'], 'rel' => $rel, 'label' => $label, 'status' => (string)$r['status']];
                    if ($other !== null && $other !== $o['id']) $link['to_obj'] = $other;
                    else {
                        if ($k >= self::LINKS_PER_REL || $n >= self::LINKS_PER_OBJECT) continue;
                        $link['to'] = $to;
                        $link['name'] = ($this->name)($to);
                        if ($rel === 'has_part') $link['part'] = $this->partOf($o, $to);
                        $k++; $n++;
                    }
                    $links[] = $link;
                }
            }
        }
        // Взаимодействие из самой реплики — тоже связь между образами: «кошка → ловит → мышь».
        foreach ($motions as $m) if ($m['verb'] !== null && $m['target'] !== null) $links[] = ['from' => $m['obj'], 'to_obj' => $m['target'], 'rel' => 'act', 'label' => $m['verb'], 'status' => 'given'];

        // Пробел знания: часть формы, о которой говорит суть понятия («птица — … с клювом и крыльями»), а связи has_part нет —
        // картина мира противоречит себе. Остальные несвязанные части — просто форма каркаса.
        $gaps = [];
        foreach ($objects as $k => $o) {
            $notes = mb_strtolower(implode(' ', array_column(array_filter($this->world->essence($o['concept']), fn($e) => $e['kind'] === 'essential'), 'note_ru')));
            foreach ($o['parts'] as $j => $p) {
                if ($p['known'] || $notes === '' || !str_contains($notes, mb_substr(mb_strtolower($p['part']), 0, 4))) continue;
                $objects[$k]['parts'][$j]['gap'] = true;
                if (!in_array($p['part'], $gaps, true)) $gaps[] = $p['part'];
            }
        }
        $places = array_column($objects, 'place');
        $ground = in_array('water', $places, true) ? 'water' : 'land';
        $scene = ['format' => 'rita-imagine/1', 'text' => mb_substr($text, 0, 200), 'objects' => $objects, 'motions' => $motions,
            'links' => $links, 'gaps' => $gaps, 'ground' => $ground, 'verb' => $verbUsed, 'subj' => $subj];
        $this->trace->step('mind', 'mind.imagine@1', implode(', ', array_map(fn($o) => "{$o['concept']}→{$o['frame']}", $objects))
            . ($motions !== [] ? '; движение ' . implode(', ', array_map(fn($m) => $m['motion'], $motions)) : '') . '; связей ' . count($links));
        return $scene;
    }

    /**
     * Такты воображения — «эквалайзер» потока мысли (D-230m): мысль проходит за миллисекунды, воображение проигрывает её
     * в темпе, понятном человеку, и может отставать. Такты собираются из следа мысли: услышанные слова, разбор, появление
     * образов, связи картины мира в том порядке, в каком мысль их прочитала, ход мысли, движение, утверждения ответа
     * (с подсветкой связей-доказательств) и сам ответ.
     * @param list<array<string, mixed>> $steps шаги следа
     * @param list<array<string, mixed>> $claims утверждения ответа
     * @return list<array<string, mixed>>
     */
    public function beats(array $scene, array $steps, array $claims, string $reply): array
    {
        $first = [];
        $pos = 0;
        foreach ($steps as $st) foreach ((array)$st['reads'] as $a) $first[(string)$a] ??= $pos++;
        $concept = array_column($scene['objects'], 'concept', 'id');
        // Связь картины мира и адрес строки: свой у понятия или у рода (связь унаследована).
        $match = function (array $l, string $addr) use ($concept): bool {
            if (!str_starts_with($addr, 'rita_relation:')) return false;
            $p = explode('|', substr($addr, 14));
            if (count($p) !== 3 || $p[1] !== $l['rel']) return false;
            $to = $l['to'] ?? ($concept[$l['to_obj'] ?? ''] ?? null);
            $from = $concept[$l['from']] ?? null;
            return $to !== null && $from !== null && ($p[2] === $to || $this->world->isa($to, $p[2])) && ($p[0] === $from || $this->world->isa($from, $p[0]));
        };
        $order = [];
        foreach ($scene['links'] as $i => $l) {
            $at = PHP_INT_MAX;
            foreach ($first as $a => $k) if ($k < $at && $match($l, $a)) $at = $k;
            $order[$i] = $at;
        }
        asort($order, SORT_NUMERIC);
        $label = $this->order('imagine.stage');
        $think = fn(array $stages) => array_values(array_map(fn($st) => ['t' => 'think', 'stage' => (string)$st['stage'], 'label' => $label[(string)$st['stage']] ?? (string)$st['stage'], 'text' => (string)$st['outcome']],
            array_filter($steps, fn($st) => in_array($st['stage'], $stages, true) && !str_starts_with((string)$st['algo'], 'mind.imagine'))));
        $beats = [['t' => 'hear', 'text' => $scene['text']]];
        array_push($beats, ...array_slice($think(['sentence']), 0, 1));
        foreach ($scene['objects'] as $o) {
            $beats[] = ['t' => 'see', 'obj' => $o['id'], 'text' => $o['name']];
            // Одинаковые части (четыре лапы) — один такт.
            $same = [];
            foreach ($o['parts'] as $p) if ($p['known'] || !empty($p['gap'])) $same[$p['part']][] = $p['n'];
            foreach ($same as $part => $ns) $beats[] = ['t' => 'part', 'obj' => $o['id'], 'ns' => $ns, 'text' => $part, 'gap' => !$o['parts'][array_search($ns[0], array_column($o['parts'], 'n'), true)]['known']];
        }
        array_push($beats, ...array_slice($think(['compete', 'think', 'mind']), 0, 3));
        foreach (array_keys($order) as $i) $beats[] = ['t' => 'link', 'i' => $i, 'read' => $order[$i] !== PHP_INT_MAX];
        foreach ($scene['motions'] as $i => $m) $beats[] = ['t' => 'move', 'i' => $i, 'text' => (string)($m['verb'] ?? $m['motion'])];
        foreach ($claims as $c) {
            $hit = [];
            foreach ((array)($c['proof'] ?? []) as $a) foreach ($scene['links'] as $i => $l) if ($match($l, (string)$a)) $hit[] = $i;
            if ($hit !== []) $beats[] = ['t' => 'claim', 'links' => array_values(array_unique($hit)), 'status' => (string)$c['status']];
        }
        $beats[] = ['t' => 'say', 'text' => $reply];
        return $beats;
    }

    /** Понятие группы: слово без своего понятия — понятие с тем же главным словом; указатели и имена — не образы. */
    private function conceptOf(array $np): ?string
    {
        $c = is_string($np['concept'] ?? null) ? (string)$np['concept'] : null;
        if ($c === null || str_starts_with($c, 'ptr:') || ($np['kind'] ?? '') === 'name') return null;
        if (str_starts_with($c, 'lex:')) $c = $this->world->findByName(substr($c, 4), []) ?? $this->world->anyByHead(substr($c, 4));
        if ($c === null || ($this->world->concept($c)['class'] ?? '') !== 'object') return null;
        return $c;
    }

    /** Каркас понятия: свой или ближайшего рода (обход is_a в ширину). → строка rita_wireframe с from — откуда взят. */
    public function frame(string $c): ?array
    {
        if (array_key_exists($c, $this->frameOf)) return $this->frameOf[$c];
        $own = $this->mem->row('SELECT * FROM rita_wireframe WHERE concept = ?', [$c]);
        $from = $c;
        if ($own === null) foreach (array_keys($this->world->ancestors($c)) as $g) {
            if (($own = $this->mem->row('SELECT * FROM rita_wireframe WHERE concept = ?', [$g])) !== null) { $from = $g; break; }
        }
        if ($own !== null) $this->trace->read("rita_wireframe:{$from}");
        return $this->frameOf[$c] = $own === null ? null : $own + ['from' => $from];
    }

    /** Образ понятия без реплики — для плеера воображения (RitaPlayer): каркас, размер, части, контур, ядро. */
    public function objectOf(string $id, string $c): ?array
    {
        $fr = $this->frame($c);
        return $fr === null ? null : $this->object($id, $c, $fr, ['head' => null, 'prep' => null, 'cases' => []], ['readings' => [], 'verb_gram' => null]);
    }

    private function object(string $id, string $c, array $fr, array $np, array $sit): array
    {
        // Размер: типичный для понятия или рода (rita_typical_size), иначе — размер показа каркаса. Небо — всегда показа.
        $size = [(int)$fr['length'], (int)$fr['width'], (int)$fr['height']];
        if ($fr['place'] !== 'sky') {
            foreach (array_merge([$c], array_keys($this->world->ancestors($c))) as $g) {
                $t = $this->mem->row('SELECT length, width, height FROM rita_typical_size WHERE concept = ?', [$g]);
                if ($t !== null) { $size = [(int)$t['length'], (int)$t['width'], (int)$t['height']]; $this->trace->read("rita_typical_size:{$g}"); break; }
                if ($g === $fr['from']) break;                               // размер рода выше каркаса — уже не про эту форму
            }
        }
        // Части каркаса и картина мира: часть, которой отвечает has_part предмета, известна.
        $has = array_column($this->world->relations($c, 'has_part'), 'obj');
        $parts = [];
        foreach ($this->mem->rows('SELECT * FROM rita_wireframe_part WHERE frame = ? ORDER BY n', [$fr['frame']]) as $s) {
            $pc = (string)$s['concept'];
            $known = $pc !== '' && array_filter($has, fn($h) => $h === $pc || $this->world->isa($h, $pc) || $this->world->isa($pc, $h)) !== [];
            $parts[] = ['n' => (int)$s['n'], 'part' => (string)$s['part'], 'prim' => (string)$s['prim'],
                'c' => [(float)$s['cx'], (float)$s['cy'], (float)$s['cz']], 's' => [(float)$s['sx'], (float)$s['sy'], (float)$s['sz']],
                'joint' => (string)$s['joint'], 'concept' => $pc, 'known' => $known];
        }
        // Множественное число — стая: «птицы летают».
        $count = 1;
        foreach ($sit['readings'] as $rd) if (($rd['lemma'] ?? null) === ($np['head'] ?? null) && array_filter((array)($rd['gram'] ?? []), fn($g) => str_ends_with((string)$g, '_pl')) !== []
            && array_filter((array)($rd['gram'] ?? []), fn($g) => str_ends_with((string)$g, '_sg')) === []) { $count = 3; break; }
        if ($count === 1 && is_string($sit['verb_gram'] ?? null) && in_array($sit['verb_gram'], ['3p', 'past_pl'], true) && ($np['prep'] ?? null) === null && in_array('nom', (array)$np['cases'], true)) $count = 3;
        // Контур, увиденный глазом-учителем в реальности (rita_contour, D-232m), — образ рисуется им, а не каркасом.
        $seenRow = $this->mem->row('SELECT * FROM rita_contour WHERE concept = ? ORDER BY n DESC', [$c]);
        $contour = null;
        if ($seenRow !== null) {
            $this->trace->read("rita_contour:{$c}|{$seenRow['n']}");
            $contour = ['points' => json_decode((string)$seenRow['contour'], true), 'aspect' => (float)$seenRow['aspect'], 'model' => (string)$seenRow['model'], 'source' => (string)$seenRow['source']];
        }
        // Ядро образов (D-233m): средние формы сторон и поз — объём и ключевые кадры анимации; по каждой стороне — до четырёх поз.
        $core = [];
        $per = [];
        foreach ($this->mem->rows('SELECT * FROM rita_shape_core WHERE concept = ? ORDER BY view, n DESC, pose', [$c]) as $r) {
            if (($per[$r['view']] = ($per[$r['view']] ?? 0) + 1) > 4) continue;
            $this->trace->read("rita_shape_core:{$c}|{$r['view']}|{$r['pose']}");
            $core[] = ['view' => (string)$r['view'], 'pose' => (int)$r['pose'], 'n' => (int)$r['n'], 'shape' => json_decode((string)$r['shape'], true),
                'aspect' => (float)$r['aspect'], 'palette' => json_decode((string)$r['palette'], true) ?: [], 'texture' => $r['texture'] === null ? null : json_decode((string)$r['texture'], true)];
        }
        // Увиденные снимки понятия (D-234m): контуры с текстурами — из них руки восстанавливают 3D (лучи, облако, сетка).
        $seen = [];
        foreach ($this->mem->rows('SELECT c.n, c.contour, c.aspect, t.texture FROM rita_contour c LEFT JOIN rita_contour_texture t ON t.concept = c.concept AND t.n = c.n WHERE c.concept = ? ORDER BY c.n DESC', [$c]) as $r) {
            $this->trace->read("rita_contour:{$c}|{$r['n']}");
            $seen[] = ['points' => json_decode((string)$r['contour'], true), 'aspect' => (float)$r['aspect'], 'texture' => $r['texture'] === null ? null : json_decode((string)$r['texture'], true)];
        }
        return ['id' => $id, 'concept' => $c, 'name' => ($this->name)($c), 'frame' => (string)$fr['frame'], 'frame_from' => (string)$fr['from'],
            'size' => $size, 'place' => (string)$fr['place'], 'count' => $count, 'parts' => $parts, 'contour' => $contour, 'core' => $core, 'seen' => $seen];
    }

    /** Часть каркаса, которой отвечает часть предмета из картины мира (по номеру фигуры), или null. */
    private function partOf(array $o, string $part): ?int
    {
        foreach ($o['parts'] as $p) if ($p['concept'] !== '' && ($p['concept'] === $part || $this->world->isa($part, $p['concept']))) return $p['n'];
        return null;
    }

    /** @return array<string, string> key_name → dir */
    private function order(string $tbl): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT key_name, dir FROM rita_order WHERE tbl = ? AND version = 1 ORDER BY n', [$tbl]) as $r) $out[(string)$r['key_name']] = (string)$r['dir'];
        return $out;
    }
}
