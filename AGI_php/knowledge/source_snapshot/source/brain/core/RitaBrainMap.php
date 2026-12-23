<?php
declare(strict_types=1);

require_once __DIR__ . '/think/RitaThink.php';
require_once __DIR__ . '/../ports/RitaPorts.php';
require_once __DIR__ . '/../learning/RitaStage.php';

/**
 * Карта мозга Риты (Rita/docs/46-BRAIN-MAP.md, D-263r): устройство, построенное из данных, — модули из реестра портов,
 * базы данных (таблицы памяти и число строк, каждая — при модуле, в файлах данных которого объявлена), связи модулей,
 * цикл реплики (Rita/contracts/brain-cycle.json), уровни абстракции (области → модули → файлы, контракты, таблицы).
 * Новый порт, таблица или этап сразу появляются на карте.
 *
 * Детерминированный поиск (retrieve): без языковой модели — что Рита достаёт из памяти по тексту: конструкция (сущности,
 * величины, связи), для каждой сущности — род, связи с адресами ячеек, слой масштаба, рассказы при понятии, правила книги
 * правил по области. Повторяемо: тот же текст на той же ревизии — тот же ответ.
 */
final class RitaBrainMap
{
    public function __construct(private RitaMemory $mem) {}

    public function map(): array
    {
        $root = dirname(__DIR__, 3);
        $ports = RitaPorts::passports();
        // Таблицы памяти и число строк.
        $tables = [];
        foreach ($this->mem->rows("SELECT name FROM sqlite_master WHERE type = 'table' AND name LIKE 'rita_%' ORDER BY name") as $t) {
            $n = 0; try { $n = (int)$this->mem->value('SELECT COUNT(*) FROM "' . $t['name'] . '"'); } catch (Throwable) { }
            $tables[(string)$t['name']] = ['name' => (string)$t['name'], 'rows' => $n, 'owners' => []];
        }
        // Таблица — при модуле, в файлах данных которого объявлена (CREATE TABLE в FILES порта).
        foreach ($ports as $name => &$p) {
            $p['tables'] = [];
            foreach ($p['files'] as $f) {
                $f = explode('#', $f)[0];
                if (!str_ends_with($f, '.sql') || !is_file("{$root}/{$f}")) continue;
                if (preg_match_all('/CREATE TABLE(?: IF NOT EXISTS)?\s+(rita_\w+)/u', (string)file_get_contents("{$root}/{$f}"), $m)) foreach ($m[1] as $t) {
                    $p['tables'][] = $t;
                    if (isset($tables[$t])) $tables[$t]['owners'][] = $name;
                }
            }
            $p['tables'] = array_values(array_unique($p['tables']));
        }
        unset($p);
        $links = [];
        foreach ($ports as $name => $p) foreach ($p['uses'] as $u) $links[] = ['from' => $name, 'to' => $u, 'kind' => 'uses'];
        $cycle = json_decode((string)@file_get_contents("{$root}/Rita/contracts/brain-cycle.json"), true)['stages'] ?? [];
        $areas = [];
        foreach ($ports as $name => $p) $areas[$p['area'] ?: '—'][] = $name;
        return ['schema' => 'rita-brain-map/1', 'revision' => $this->mem->revision(), 'areas' => $areas, 'ports' => $ports, 'links' => $links,
            'tables' => array_values($tables), 'cycle' => $cycle, 'contracts' => RitaContract::all()];
    }

    /** Детерминированный поиск по тексту: что Рита достаёт из памяти и откуда. */
    public function retrieve(string $text): array
    {
        $word = new RitaWord($this->mem);
        $c = RitaComprehend::make($this->mem, $word);
        $x = $c->construct($text);
        $world = new RitaWorld($this->mem, new RitaTrace());
        $scale = new RitaScale($this->mem, $world, $word);
        $found = [];
        $stage = new RitaStage($this->mem);
        foreach ($x['entities'] as $e) {
            $id = (string)$e['id'];
            if ($world->concept($id) === null) $id = (string)($stage->find((string)($e['head'] ?? $id)) ?? $id);
            if ($world->concept($id) === null) { $found[] = ['entity' => $e['head'] ?? $id, 'id' => null, 'note' => 'нет в картине мира — пробел, кандидат в очередь нового']; continue; }
            $rels = [];
            foreach ($this->mem->rows('SELECT rel, obj, status FROM rita_relation WHERE subj = ? ORDER BY rel, n LIMIT 12', [$id]) as $r)
                $rels[] = ['rel' => $r['rel'], 'obj' => $this->name($world, (string)$r['obj']), 'status' => $r['status'], 'cell' => "rita_relation:{$id}|{$r['rel']}|{$r['obj']}"];
            $told = array_map(fn($r) => ['text' => $r['note_ru'], 'cell' => "rita_essence:{$id}#{$r['n']}"], $this->mem->rows("SELECT n, note_ru FROM rita_essence WHERE concept = ? AND kind IN ('told', 'essential') LIMIT 3", [$id]));
            [$sc] = $scale->of($id);
            $found[] = ['entity' => $e['head'] ?? $id, 'id' => $id, 'genera' => array_map(fn($g) => $this->name($world, $g), $world->genera($id)), 'scale' => $sc, 'relations' => $rels, 'told' => $told];
        }
        $rules = [];
        try { foreach ($this->mem->rows("SELECT id, kind, title, body FROM rita_rule_book ORDER BY id DESC LIMIT 200") as $r) {
            foreach ($x['entities'] as $e) if (str_contains(mb_strtolower((string)$r['title'] . ' ' . $r['body']), mb_strtolower((string)($e['head'] ?? '')))) { $rules[] = $r + ['cell' => "rita_rule_book:{$r['id']}"]; break; }
        } } catch (Throwable) { }
        return ['schema' => 'rita-retrieve/1', 'revision' => $this->mem->revision(), 'text' => $text, 'construct' => ['shape' => $x['shape'], 'quantities' => $x['quantities'], 'relations' => $x['relations'],
            'discourse' => $x['discourse']['links'] ?? [], 'coverage' => $x['coverage']], 'found' => $found, 'rules' => array_slice($rules, 0, 10)];
    }

    private function name(RitaWorld $w, string $c): string
    {
        $x = $w->concept($c);
        return $x !== null ? trim(($x['mods'] ? $x['mods'] . ' ' : '') . $x['head']) : $c;
    }
}
