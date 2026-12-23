<?php
declare(strict_types=1);

/**
 * Плеер воображения (Rita/docs/60-PROCESS-ABSTRACTION.md, раздел 6, D-295r). Слово владельца: воображение — плеер,
 * который воспроизводит абстракции из памяти запомненных сущностей. Прямой путь — текст → сущности (лингвистика,
 * согласование с картиной мира) → слои процесса → сжатая абстракция в долговременную память (RitaProcessAbstract::
 * compress). Обратный путь — здесь, по этапам, каждый записан:
 *   1. memory   — абстракция из памяти: процесс, схемы, обобщённые роли, исход;
 *   2. concrete — роли получают конкретные сущности: заданные, иначе последнего примера, иначе обобщённый класс;
 *   3. dynamics — процесс идёт по законам в среде исполнения (RitaDynamics): события и траектории;
 *   4. space    — сущности в пространстве: расстановка ролей и пути (RitaProcessScene::layout);
 *   5. model3d  — предпоследний этап: вместо слов — 3D-образы (каркас понятия или рода — RitaImagine, изделие САПР —
 *                 RitaRepr); сущность без образа названа пробелом, а не выдумана;
 *   6. animate  — сцена rita-imagine/1 с движением по траектории (motion 'track') для рук на JavaScript
 *                 (Rita/js/rita-imagine.mjs), которые анимируют её в 3D.
 */
final class RitaPlayer
{
    public function __construct(private RitaMemory $mem, private RitaWorld $world, private RitaImagine $imagine, private RitaProcessAbstract $abs, private ?RitaRepr $repr = null) {}

    /**
     * @param string|array $abs адрес abs:* или запись памяти
     * @param array<string, string> $bind роль → понятие (подстановка другой сущности в ту же абстракцию)
     * @return array{stages: list<array>, scene: ?array, events: list<array>, gaps: list<string>}
     */
    public function play(string|array $abs, array $bind = [], ?string $env = null): array
    {
        $rec = is_array($abs) ? $abs : $this->abs->recall($abs);
        if ($rec === null) return ['stages' => [], 'scene' => null, 'events' => [], 'gaps' => ['нет абстракции ' . (is_string($abs) ? $abs : '')]];
        $proc = (string)$rec['process'];
        $stages = [['stage' => 'memory', 'process' => $proc, 'name' => $this->abs->name($proc), 'schemas' => array_map(fn($s) => $this->abs->name($s), $rec['schemas']),
            'roles' => $rec['roles'], 'outcome' => $rec['outcome'], 'seen' => (int)$rec['seen']]];

        $last = end($rec['examples']) ?: [];
        $roles = [];
        foreach ($rec['roles'] as $role => $class) {
            $c = $bind[$role] ?? ($last['roles'][$role] ?? $class);
            // Подставленная сущность должна подходить роли: быть видом обобщённого класса.
            if (isset($bind[$role]) && $class !== 'obj:thing' && !$this->world->isa((string)$c, (string)$class)) $stages[] = ['stage' => 'concrete', 'warn' => "{$c} — не вид {$class}: роль «{$role}» обобщена по примерам"];
            $roles[$role] = (string)$c;
        }
        $env ??= (string)($last['env'] ?? '') ?: 'exec:earth_surface';
        // Числа примера — только для сущностей примера: подставлена другая сущность — её величины берутся из картины мира.
        $set = [];
        foreach ((array)($last['set'] ?? []) as $k => $v) { [$r] = explode('.', (string)$k, 2); if (($last['roles'][$r] ?? null) === ($roles[$r] ?? null) || !isset($roles[$r])) $set[$k] = $v; }
        $stages[] = ['stage' => 'concrete', 'roles' => $roles, 'env' => $env, 'set' => $set];

        $dyn = new RitaDynamics($this->mem, $this->world);
        $res = $dyn->run(['process' => $proc, 'env' => $env, 'roles' => $roles, 'set' => $set, 't_end' => 60, 'dt' => 0.1]);
        $stages[] = ['stage' => 'dynamics', 'events' => $res['events'], 'state' => $res['state'], 'missing' => $res['missing']];

        $ps = new RitaProcessScene($this->mem, $this->world);
        $pc = ['process' => $proc, 'roles' => $roles, 'events' => $res['events'], 'state' => $res['state'], 'missing' => $res['missing'], 'track' => $res['track'] ?? [], 'h0' => $set['object.h'] ?? null];
        $space = $ps->layout([], [], [], [$pc]);
        $stages[] = ['stage' => 'space', 'space' => $space];

        // Предпоследний этап: слова → 3D-образы.
        $objects = []; $motions = []; $gaps = []; $models = [];
        foreach ($roles as $role => $c) {
            $oid = 'o' . (count($objects) + 1);
            $o = $this->imagine->objectOf($oid, $c);
            $name = (string)($this->world->concept($c)['head'] ?? preg_replace('/^[a-z]+:/', '', $c));
            if ($o === null) { $gaps[] = $name; $models[$role] = null; continue; }
            $sp = $space[$c] ?? null;
            // Координаты процесса (x вперёд, y влево, z вверх) → рук (x, y вверх, z к зрителю).
            $js = fn(array $p) => [round((float)$p[0], 3), round((float)$p[2], 3), round(-(float)$p[1], 3)];
            if ($sp !== null) $o['at'] = $js($sp['start']);
            $o['role'] = $role;
            $o['state_end'] = $res['state'][$role] ?? null;
            $prod = $this->repr?->product($c);
            if ($prod !== null) $o['shape3d'] = (string)$prod['name'];
            $objects[] = $o;
            $models[$role] = ['concept' => $c, 'frame' => $o['frame'], 'frame_from' => $o['frame_from'], 'shape3d' => $o['shape3d'] ?? null];
            if ($sp !== null && ($sp['path'] ?? []) !== []) $motions[] = ['obj' => $oid, 'motion' => 'track', 'verb' => $this->abs->name($proc), 'target' => null,
                'path' => array_map(fn($k) => ['t' => (float)$k['t'], 'p' => $js($k['p'])], $sp['path'])];
        }
        $stages[] = ['stage' => 'model3d', 'models' => $models, 'gaps' => $gaps];

        $text = implode(' ', array_map(fn($e) => ($e['t'] > 0 ? 'Через ' . RitaDynamics::fmt((float)$e['t']) . ' с ' : '') . $e['text'] . '.', array_filter($res['events'], fn($e) => in_array($e['kind'], ['state', 'stop', 'missing'], true))));
        $scene = $objects === [] ? null : ['format' => 'rita-imagine/1', 'text' => $this->abs->name($proc), 'objects' => $objects, 'motions' => $motions, 'links' => [], 'gaps' => $gaps,
            'ground' => 'land', 'verb' => null, 'subj' => $objects[0]['id'], 'process' => $proc,
            'states' => array_values(array_filter(array_map(fn($e) => $e['kind'] === 'state' ? ['t' => (float)$e['t'], 'text' => $e['text']] : null, $res['events'])))];
        if ($scene !== null) {
            $beats = [['t' => 'hear', 'text' => $scene['text']]];
            foreach ($objects as $o) $beats[] = ['t' => 'see', 'obj' => $o['id'], 'text' => $o['name']];
            foreach ($motions as $i => $m) $beats[] = ['t' => 'move', 'i' => $i, 'text' => $m['verb']];
            $beats[] = ['t' => 'say', 'text' => $text];
            $scene['beats'] = $beats;
        }
        $stages[] = ['stage' => 'animate', 'objects' => count($objects), 'motions' => count($motions)];
        return ['stages' => $stages, 'scene' => $scene, 'events' => $res['events'], 'gaps' => $gaps, 'text' => $text];
    }

    /** Этапы плеера словами — для ответа и инструмента. */
    public function narrate(array $r): string
    {
        $name = fn(string $c) => (string)($this->world->concept($c)['head'] ?? preg_replace('/^[a-z]+:/', '', $c));
        $out = [];
        foreach ($r['stages'] as $s) switch ($s['stage']) {
            case 'memory': $out[] = "Из памяти: «{$s['name']}» — " . implode(' → ', $s['schemas']) . '; роли: ' . implode(', ', array_map(fn($k, $v) => "{$k} — " . $name((string)$v), array_keys($s['roles']), $s['roles'])) . ($s['seen'] > 1 ? "; примеров в памяти: {$s['seen']}" : ''); break;
            case 'concrete':
                if (isset($s['warn'])) { $out[] = 'Сомнение: ' . $s['warn']; break; }
                $out[] = 'Конкретно: ' . implode(', ', array_map(fn($k, $v) => "{$k} — " . $name((string)$v), array_keys($s['roles']), $s['roles'])) . '; среда — ' . (string)($this->mem->value('SELECT name_ru FROM rita_exec_env WHERE id = ?', [$s['env']]) ?? $s['env']); break;
            case 'dynamics': $out[] = 'Ход: ' . ($r['text'] !== '' ? $r['text'] : 'событий нет'); break;
            case 'model3d': $out[] = '3D: ' . implode(', ', array_filter(array_map(fn($m) => $m === null ? null : $name($m['concept']) . ' — каркас «' . $m['frame'] . '»' . ($m['frame_from'] !== $m['concept'] ? ' (от рода ' . $name($m['frame_from']) . ')' : '') . ($m['shape3d'] ? ', изделие САПР «' . $m['shape3d'] . '»' : ''), $s['models']))) . ($s['gaps'] !== [] ? '; без образа: ' . implode(', ', $s['gaps']) : ''); break;
            case 'animate': $out[] = "Сцена: образов {$s['objects']}, движений {$s['motions']}"; break;
        }
        return implode("\n", $out);
    }
}
