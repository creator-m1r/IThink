<?php
declare(strict_types=1);

/**
 * Сцена смысла (21-AUTONOMY-LAB, раздел 9; 20-PHP-BRAIN, раздел 6.2): объёмная картина того, о чём говорит человек.
 *
 * Сущности разговора — контейнеры сцены (понятие графа или слово словаря, число, свойства), их отношения — где что
 * находится: на, в, под, над, за, перед, рядом. Сцена живёт в рабочей памяти сеанса (rita_wm, id = scene) и копится
 * от реплики к реплике. По ней разрешаются ссылки («он», «она», «там»), отвечаются вопросы «где», «что на», «сколько»,
 * и из неё же позже собирается сценарий построения в 3D. Отношения и предлоги — данные rita_scene_rel.
 */
final class RitaScene
{
    /** @var array<string, array<string, mixed>> */
    public array $ents = [];
    /** @var list<array{a: string, rel: string, b: string, verb: string, turn: int}> */
    public array $links = [];
    /** @var array<string, array<string, mixed>> предлог|падеж → строка rita_scene_rel */
    private array $byPrep = [];
    /** @var array<string, array<string, mixed>> отношение → строка rita_scene_rel (первая по ord) */
    private array $byRel = [];
    private bool $changed = false;

    public const LOCATE = ['стоять', 'лежать', 'висеть', 'находиться', 'быть'];

    public function __construct(private RitaMemory $mem, private string $session, private RitaWord $word, private RitaTrace $trace)
    {
        foreach ($mem->rows('SELECT * FROM rita_scene_rel ORDER BY ord') as $r) {
            $this->byPrep[$r['prep'] . '|' . $r['gram']] = $r;
            $this->byRel[$r['rel']] ??= $r;
        }
        $body = $mem->value('SELECT body FROM rita_wm WHERE session = ? AND id = ?', [$session, 'scene']);
        $d = json_decode((string)$body, true);
        if (is_array($d)) { $this->ents = $d['ents'] ?? []; $this->links = $d['links'] ?? []; }
    }

    public function touch(): void { $this->changed = true; }

    public function save(int $turn): void
    {
        if (!$this->changed) return;
        $this->mem->exec('REPLACE INTO rita_wm (session, id, kind, turn, body, ring, expires) VALUES (?,?,?,?,?,?,?)',
            [$this->session, 'scene', 'scene', $turn, json_encode(['ents' => $this->ents, 'links' => $this->links], JSON_UNESCAPED_UNICODE), 0, 'session']);
    }

    /** Отношение сцены по предлогу и падежам группы или null. */
    public function relOf(?string $prep, array $cases): ?array
    {
        if ($prep === null) return null;
        foreach ($cases as $c) if (isset($this->byPrep["{$prep}|{$c}"])) return $this->byPrep["{$prep}|{$c}"];
        return null;
    }

    /** Предлог и падеж, которыми отношение говорится в речи. */
    public function speechOf(string $rel): array
    {
        $r = $this->byRel[$rel] ?? ['prep' => 'в', 'gram' => 'prep'];
        return ['prep' => $r['prep'], 'gram' => $r['gram']];
    }

    /**
     * Связи, которые сообщает реплика: «на столе стоит лампа», «лампа на столе», «под столом лежит кот».
     * Подлежащее — что находится; группа с предлогом места — где. Глагол — положения или его нет.
     * @return list<array{a: array, rel: string, b: array, verb: string}>
     */
    public function candidates(array $sit): array
    {
        if ($sit['verb'] !== null && !in_array($sit['verb'], self::LOCATE, true)) return [];
        $out = [];
        $subj = null;
        foreach ($sit['nps'] as $np) if (($np['role'] ?? '') === 'subj' || ($np['role'] ?? '') === 'left') { $subj = $np; break; }
        // «В комнате стоят 4 стула»: после числа подлежащее в родительном — первая группа без предлога места.
        if ($subj === null) foreach ($sit['nps'] as $np) if ($np['prep'] === null && $np['kind'] !== 'name') { $subj = $np; break; }
        foreach ($sit['nps'] as $np) {
            $r = $this->relOf($np['prep'], $np['cases']);
            if ($r !== null && $subj !== null && $np !== $subj) $out[] = ['a' => $subj, 'rel' => $r['rel'], 'b' => $np, 'verb' => $sit['verb'] ?? $r['verb']];
            foreach ($np['attrs'] ?? [] as $at) {   // «лампа на столе» — признак-место группы
                $r = $this->relOf($at['prep'], $at['cases']);
                if ($r !== null) $out[] = ['a' => $np, 'rel' => $r['rel'], 'b' => $at, 'verb' => $sit['verb'] ?? $r['verb']];
            }
        }
        return $out;
    }

    /** Принять связи в сцену. → записанные связи с id сущностей */
    public function absorb(array $cands, int $turn): array
    {
        $out = [];
        foreach ($cands as $c) {
            $a = $this->entity($c['a'], $turn);
            $b = $this->entity($c['b'], $turn);
            $link = ['a' => $a, 'rel' => $c['rel'], 'b' => $b, 'verb' => $c['verb'], 'turn' => $turn];
            $this->links = array_values(array_filter($this->links, fn($l) => !($l['a'] === $a && $l['b'] === $b)));
            $this->links[] = $link;
            $out[] = $link;
        }
        $this->changed = $out !== [] || $this->changed;
        return $out;
    }

    /**
     * Объект кадра — новая сущность сцены (одинаковых по форме в кадре бывает несколько: их различают признаки).
     * seen — id объекта в сцене зрения. Новый кадр заменяет прежний: прежние объекты кадра и их связи уходят.
     */
    public function addSeen(string $seen, string $concept, string $head, array $props, array $dims, int $turn, bool $fresh): string
    {
        if ($fresh) {
            $old = array_keys(array_filter($this->ents, fn($e) => isset($e['seen']) && $e['turn'] < $turn));
            foreach ($old as $id) unset($this->ents[$id]);
            $this->links = array_values(array_filter($this->links, fn($l) => !in_array($l['a'], $old, true) && !in_array($l['b'], $old, true)));
        }
        $n = count($this->ents) + 1;
        while (isset($this->ents['e' . $n])) $n++;
        $lemma = $this->word->lemma($head);
        $this->ents['e' . $n] = ['concept' => $concept, 'head' => $head, 'gender' => $lemma['gender'] ?? null, 'count' => null, 'props' => $props, 'turn' => $turn, 'dims' => $dims, 'seen' => $seen];
        $this->changed = true;
        return 'e' . $n;
    }

    /** Связи между уже известными сущностями (id сцены) — от зрения: {a, rel, b, verb}. */
    public function link(array $links, int $turn): void
    {
        foreach ($links as $l) {
            $this->links = array_values(array_filter($this->links, fn($x) => !($x['a'] === $l['a'] && $x['b'] === $l['b'])));
            $this->links[] = $l + ['turn' => $turn];
            $this->changed = true;
        }
    }

    /** Сущность сцены для группы: та же, если уже есть с тем же понятием, иначе новая. */
    public function entity(array $np, int $turn): string
    {
        $key = $np['concept'] ?? ('word:' . $np['head']);
        foreach ($this->ents as $id => $e) {
            if ($e['concept'] === $key) {
                if (($np['num'] ?? null) !== null) $this->ents[$id]['count'] = $np['num'];
                if (!empty($np['dims'])) $this->ents[$id]['dims'] = array_replace_recursive($e['dims'] ?? [], $np['dims']);
                foreach (array_merge($np['mods'] ?? [], $np['pred_mods'] ?? []) as $m) {
                    if (!in_array($m['concept'], $this->ents[$id]['props'], true)) $this->ents[$id]['props'][] = $m['concept'];
                }
                $this->ents[$id]['turn'] = $turn;
                $this->changed = true;
                return $id;
            }
        }
        $id = 'e' . (count($this->ents) + 1);
        $lemma = $this->word->lemma((string)$np['head']);
        $this->ents[$id] = ['concept' => $key, 'head' => $np['head'], 'gender' => $lemma['gender'] ?? null,
            'count' => $np['num'] ?? null, 'props' => array_map(fn($m) => $m['concept'], array_merge($np['mods'] ?? [], $np['pred_mods'] ?? [])), 'turn' => $turn,
            'dims' => $np['dims'] ?? []];
        $this->changed = true;
        return $id;
    }

    /** Предметы реплики, которые надо представить: с размерами или все предметы при просьбе показать. */
    public function objects(array $sit, bool $all): array
    {
        $out = [];
        foreach ($sit['nps'] as $np) {
            if ($np['prep'] !== null || $np['kind'] === 'name' || in_array($np['class'] ?? '', ['pointer', 'question'], true)) continue;
            if (is_string($np['concept']) && (str_starts_with($np['concept'], 'ptr:') || str_starts_with($np['concept'], 'self:') || str_starts_with($np['concept'], 'person:'))) continue;
            if (!empty($np['dims']) || !empty($np['pred_mods']) || $all) $out[] = $np;
        }
        return $out;
    }

    /** «Он», «она», «оно», «они» — последняя сущность сцены того же рода (или во множественном). */
    public function resolve(string $pronoun, ?callable $fits = null): ?string
    {
        $g = ['он' => 'm', 'она' => 'f', 'оно' => 'n', 'они' => 'pl'][$pronoun] ?? null;
        $best = null;
        foreach ($this->ents as $id => $e) {
            $plural = ($e['count'][0] ?? 1) > 1;
            if ($g === 'pl' ? !$plural : ($plural || $e['gender'] !== $g)) continue;
            if ($fits !== null && !$fits($e)) continue;
            if ($best === null || $e['turn'] > $this->ents[$best]['turn'] || ($e['turn'] === $this->ents[$best]['turn'] && $id > $best)) $best = $id;
        }
        if ($best !== null) $this->trace->read("rita_wm:{$this->session}|scene#{$best}");
        return $best === null ? null : (string)$this->ents[$best]['concept'];
    }

    /** «Там» — место последней связи сцены. */
    public function there(): ?array
    {
        $l = end($this->links);
        return $l === false ? null : ['ent' => $l['b'], 'rel' => $l['rel']];
    }

    /** Где сущность: связи, где она находится. */
    public function where(string $concept, array $props = []): array
    {
        $id = $this->idOf($concept, $props);
        return $id === null ? [] : array_values(array_filter($this->links, fn($l) => $l['a'] === $id));
    }

    /** Что находится у места (с отношением или любым). */
    public function at(string $concept, ?string $rel, array $props = []): array
    {
        $id = $this->idOf($concept, $props);
        return $id === null ? [] : array_values(array_filter($this->links, fn($l) => $l['b'] === $id && ($rel === null || $l['rel'] === $rel)));
    }

    /** Сущность понятия; с признаками («синий», «маленький») — та, у которой их больше всего; объект кадра без единого из них — не тот. */
    public function idOf(string $concept, array $props = []): ?string
    {
        $best = null; $bestHit = -1;
        foreach ($this->ents as $id => $e) {
            if ($e['concept'] !== $concept) continue;
            $hit = count(array_intersect($props, $e['props'] ?? []));
            if ($props !== [] && isset($e['seen']) && $hit === 0) continue;
            if ($hit > $bestHit) { $best = $id; $bestHit = $hit; }
        }
        return $best;
    }
}
