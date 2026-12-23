<?php
declare(strict_types=1);

/**
 * Часть цикла мышления RitaThink: Зрение и образ: кадр → сцена смысла, ядро образов, воображение.
 * Методы класса RitaThink, вынесенные по смыслу (D-297r); свойства и конструктор — в RitaThink.php.
 */
trait RitaThinkVision
{
    /** Имя объекта кадра: величина, цвет и форма — «маленький жёлтый круг». */
    private function seenName(array $o, string $case): string
    {
        return $this->speak->phrase((string)$o['shape'], $case, 'sg', array_values(array_filter([$o['size_word'] ?? null, $o['color'] ?? null])));
    }

    /** Объект кадра сущности сцены (по запомненному увиденному) или null — сущность не из кадра. */
    private function seenObj(string $session, array $ent): ?array
    {
        if (!isset($ent['seen'])) return null;
        $v = json_decode((string)($this->wmGet($session, 'vision') ?? '{}'), true) ?: [];
        foreach ($v['objects'] ?? [] as $o) if ($o['id'] === $ent['seen']) return $o;
        return null;
    }

    /** Признаки группы реплики словами: «синего» → lex:синий — для выбора среди одинаковых по форме объектов кадра. */
    private static function npProps(?array $np): array
    {
        return array_values(array_map(fn($m) => 'lex:' . $m['lemma'], array_filter($np['mods'] ?? [], fn($m) => is_string($m['lemma'] ?? null))));
    }

    /** Объекты кадра — сущности сцены смысла (понятие формы, цвет и величина — признаки), отношения кадра — связи. */
    private function seeToScene(RitaScene $scene, array $seen, int $turn): void
    {
        $ids = [];
        foreach ($seen['objects'] ?? [] as $o) {
            $head = (string)($this->world->concept($o['shape'])['head'] ?? substr((string)$o['shape'], 4));
            $props = array_values(array_filter([$o['size_word'] ? 'lex:' . $o['size_word'] : null, $o['color'] ? 'lex:' . $o['color'] : null]));
            $dims = $o['unit'] === 'mm' ? ['w' => $o['w'], 'h' => $o['h'], 'unit' => 'mm'] : [];
            $ids[$o['id']] = $scene->addSeen((string)$o['id'], (string)$o['shape'], $head, $props, $dims, $turn, $ids === []);
        }
        $verbs = ['in' => 'находиться', 'on' => 'лежать', 'above' => 'висеть', 'left' => 'находиться', 'near' => 'находиться'];
        $cands = [];
        foreach ($seen['relations'] ?? [] as $r) {
            if (!isset($ids[$r['a']], $ids[$r['b']], $verbs[$r['rel']]) || $ids[$r['a']] === $ids[$r['b']]) continue;
            $cands[] = ['a' => $ids[$r['a']], 'rel' => $r['rel'], 'b' => $ids[$r['b']], 'verb' => $verbs[$r['rel']]];
        }
        $scene->link($cands, $turn);
    }

    /**
     * Что видно на изображении: перечень, самое большое с размерами, на что похоже по размеру, где что.
     * @return array{0: list<array<string, mixed>>, 1: list<string>}
     */
    private function see(array $seen): array
    {
        $one = fn(string $kind, array $values = []) => ['kind' => $kind, 'roles' => [], 'values' => $values, 'status' => 'given', 'proof' => ['rita_wm:vision']];
        $objs = array_slice($seen['objects'] ?? [], 0, 8);
        if ($objs === []) return [[$one('see_nothing')], []];
        $name = fn(array $o, string $case) => $this->seenName($o, $case);
        $byId = array_column($objs, null, 'id');
        $list = array_map(fn($o) => $name($o, 'nom'), $objs);
        $last = array_pop($list);
        $out = [$one('see_list', ['list' => $list === [] ? $last : implode(', ', $list) . ' и ' . $last])];
        // Что видит глаз-учитель (нейросеть): понятия — с запомненным контуром; незнакомые классы — словами учителя.
        $eye = json_decode((string)($this->wmGet($this->curSession, 'vision_eye') ?? '{}'), true) ?: [];
        if (($eye['concepts'] ?? []) !== []) $out[] = ['kind' => 'see_eye', 'roles' => ['items' => $eye['concepts']], 'values' => [], 'status' => 'hypothesis', 'proof' => ["rita_eye_class:{$eye['model']}"]];
        if (($eye['unknown'] ?? []) !== []) $out[] = ['kind' => 'see_eye_unknown', 'roles' => [], 'values' => ['labels' => implode('», «', $eye['unknown'])], 'status' => 'hypothesis', 'proof' => []];
        // Самое большое — первое (зрение упорядочивает по площади); размеры — в мм при известном масштабе, иначе доля кадра.
        $big = $objs[0];
        $dims = $big['unit'] === 'mm' ? "{$big['w']} × {$big['h']} мм" : "{$big['share']} % кадра";
        if (count($objs) > 1 || $big['unit'] === 'mm') $out[] = $one('see_biggest', ['a' => $name($big, 'nom'), 'dims' => $dims]);
        $likes = 0;
        $liked = [];
        foreach ($objs as $o) if ($o['like'] !== null && !in_array($o['like'], $liked, true) && $likes++ < 2 && ($liked[] = $o['like'])) $out[] = ['kind' => 'see_like', 'roles' => ['like' => $o['like']], 'values' => ['a' => $name($o, 'nom')], 'status' => 'assumed', 'proof' => ["rita_typical_size:{$o['like']}"]];
        // Фигура сложной формы — сверка силуэта с образами воображения (D-231m): «по силуэту — как животное», если один
        // образ подходит явно лучше остальных. Простые фигуры (круг, прямоугольник) образами не называются.
        $complex = array_column($this->mem->rows("SELECT key_name FROM rita_order WHERE tbl = 'see.sign.shapes' AND version = 1"), 'key_name');
        $raw = array_column((array)(json_decode((string)($this->wmGet($this->curSession, 'vision_raw') ?? '{}'), true)['objects'] ?? []), null, 'id');
        if ($raw !== []) {
            $rec = new RitaRecognize($this->mem, $this->world, $this->trace, $this->imagine());
            $forms = 0;
            foreach ($objs as $o) {
                if (!in_array($o['shape'], $complex, true) || !isset($raw[$o['id']]) || $forms >= 2) continue;
                $b1 = $rec->best($raw[$o['id']]);
                $b2 = $b1 === null ? null : $rec->best($raw[$o['id']], $b1['concept']);
                if ($b1 === null || $b1['score'] < $rec->limit() || ($b2 !== null && $b1['score'] - $b2['score'] < $rec->limit('name_margin'))) continue;
                $forms++;
                $out[] = ['kind' => 'see_form', 'roles' => ['like' => $b1['concept']], 'values' => ['a' => $name($o, 'nom'), 'score' => $b1['score'] . ' %'],
                    'status' => 'assumed', 'proof' => [$b1['addr']]];
            }
        }
        // Где что: сначала «внутри» и «на», потом «над» и «слева»; не больше четырёх.
        $cases = ['in' => 'gen', 'on' => 'prep', 'above' => 'ins', 'left' => 'gen'];
        $rels = $seen['relations'] ?? [];
        $order = fn($r) => [array_search($r['rel'], array_keys($cases), true), -($byId[$r['b']]['share'] ?? 0)];
        usort($rels, fn($x, $y) => $order($x) <=> $order($y));
        // Одно отношение каждого вида для объекта — к самому большому соседу: «слева от прямоугольника», не от всех подряд.
        $n = 0; $said = [];
        foreach ($rels as $r) {
            if (!isset($cases[$r['rel']], $byId[$r['a']], $byId[$r['b']]) || isset($said[$r['a'] . $r['rel']]) || $n >= 4) continue;
            $said[$r['a'] . $r['rel']] = true; $n++;
            $out[] = $one('see_' . $r['rel'], ['a' => $name($byId[$r['a']], 'nom'), 'b' => $name($byId[$r['b']], $cases[$r['rel']])]);
        }
        return [$out, []];
    }

    /** Ядро образов на эту реплику. */
    private function shapeCore(): RitaShapeCore
    {
        return new RitaShapeCore($this->mem, $this->trace, new RitaRecognize($this->mem, $this->world, $this->trace, $this->imagine()));
    }

    /** Воображение на эту реплику: тот же мир и след. */
    private function imagine(): RitaImagine
    {
        return new RitaImagine($this->mem, $this->world, $this->word, $this->trace, fn(string $c): string => $this->speak->phrase($c, 'nom'));
    }
}
