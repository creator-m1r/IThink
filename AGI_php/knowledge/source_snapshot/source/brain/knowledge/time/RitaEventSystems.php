<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/infra/RitaContract.php';

/**
 * Системы событий, подключаемые коннекторами (Rita/docs/77-TIME.md, D-376r, П-265, П-266). Реестр — данные
 * rita_event_system: id, коннектор, его аргумент, режим (always — всегда, demand — по потребности need).
 * Коннекторы:
 *   event   — события картины мира rita_event с метками времени rita_time (arg — шаблон source);
 *   history — шаги истории областей rita_history (arg — шаблон domain);
 *   file    — JSON-файл по контракту time.events (arg — путь от корня проекта);
 *   cmd     — внешняя команда, печатает JSON по контракту time.events; переменная RITA_EVENTS_<ID> заменяет команду;
 *   measure — даты из параметров rita_measure (год первых Олимпийских игр): arg «unit=…;title=шаблон|шаблон»;
 *   essence — факты сути rita_essence с датой в тексте: arg «kind=вид;when=регулярное выражение» (группа 1 — запись «когда»).
 * Подключённое живёт только в этом объекте (память хода мышления): в базу ничего не пишется — собранное извне
 * переносит в постоянную память только супервизор (П-246).
 *
 * Событие после коннектора: id, system, when (запись «когда»), from, to (годы, если даны точно), concept, domains,
 * note, causes (id событий-причин), source.
 */
final class RitaEventSystems
{
    /** id системы → список событий (подключённые) */
    private array $attached = [];
    /** id системы → почему не подключилась */
    public array $failed = [];
    private ?array $rows = null;
    private ?array $events = null;

    public function __construct(private RitaMemory $mem, private ?string $root = null)
    {
        $this->root ??= dirname(__DIR__, 4);
    }

    /** Системы реестра по порядку. */
    public function systems(): array
    {
        return $this->rows ??= $this->mem->rows('SELECT * FROM rita_event_system ORDER BY n');
    }

    /** Подключить системы, которые всегда включены. → id подключённых */
    public function always(): array
    {
        $ids = [];
        foreach ($this->systems() as $s) if ((int)$s['enabled'] === 1 && $s['mode'] === 'always' && $this->attach((string)$s['id'])) $ids[] = (string)$s['id'];
        return $ids;
    }

    /** Подключить системы, которые нужны для потребности (chronology, origin, bridge); always — тоже. → id подключённых */
    public function need(string $need): array
    {
        $ids = $this->always();
        foreach ($this->systems() as $s) {
            if ((int)$s['enabled'] !== 1 || $s['mode'] !== 'demand') continue;
            $needs = array_map('trim', explode(',', (string)$s['need']));
            if (in_array($need, $needs, true) && $this->attach((string)$s['id'])) $ids[] = (string)$s['id'];
        }
        return $ids;
    }

    /** Подключить систему по id (и выключенную — если руководитель просит явно). → подключилась ли */
    public function attach(string $id): bool
    {
        if (isset($this->attached[$id])) return true;
        $s = null;
        foreach ($this->systems() as $r) if ($r['id'] === $id) $s = $r;
        if ($s === null) { $this->failed[$id] = 'no such system'; return false; }
        $list = match ((string)$s['connector']) {
            'event' => $this->fromEvents((string)$s['arg']),
            'history' => $this->fromHistory((string)$s['arg']),
            'file' => $this->fromJson($id, $this->readFile((string)$s['arg'])),
            'cmd' => $this->fromJson($id, $this->runCmd($id, (string)$s['arg'])),
            'measure' => $this->fromMeasure((string)$s['arg']),
            'essence' => $this->fromEssence((string)$s['arg']),
            default => null,
        };
        if ($list === null) { $this->failed[$id] ??= 'unknown connector ' . $s['connector']; return false; }
        foreach ($list as &$e) $e['system'] = $id;
        unset($e);
        $this->attached[$id] = $list;
        $this->events = null;
        return true;
    }

    /** id подключённых систем. */
    public function attached(): array { return array_keys($this->attached); }

    /** Все события подключённых систем: id → событие. Повтор id из второй системы не затирает первую. */
    public function events(): array
    {
        if ($this->events !== null) return $this->events;
        $out = [];
        foreach ($this->attached as $list) foreach ($list as $e) $out[$e['id']] ??= $e;
        return $this->events = $out;
    }

    /** События одной подключённой системы. */
    public function eventsOf(string $id): array { return $this->attached[$id] ?? []; }

    private function fromEvents(string $like): array
    {
        $causes = [];
        foreach ($this->mem->rows('SELECT cause, effect FROM rita_causal') as $c) $causes[(string)$c['effect']][] = (string)$c['cause'];
        $out = [];
        $sql = 'SELECT e.id, e.subj, t.when_ru, t.from_y, t.to_y, t.concept, t.source FROM rita_event e JOIN rita_time t ON t.id = e.id WHERE e.source LIKE ? ORDER BY e.id';
        foreach ($this->mem->rows($sql, [$like]) as $r) {
            $concept = (string)($r['concept'] ?? '') !== '' ? (string)$r['concept'] : (str_starts_with((string)$r['subj'], 'obj:') ? (string)$r['subj'] : null);
            $out[] = ['id' => (string)$r['id'], 'when' => (string)$r['when_ru'], 'from' => $r['from_y'] === null ? null : (int)$r['from_y'], 'to' => $r['to_y'] === null ? null : (int)$r['to_y'],
                'concept' => $concept, 'domains' => [], 'note' => '', 'causes' => $causes[(string)$r['id']] ?? [], 'source' => (string)$r['source']];
        }
        return $out;
    }

    private function fromHistory(string $like): array
    {
        $out = [];
        foreach ($this->mem->rows('SELECT domain, n, year, when_ru, note_ru, concept, source FROM rita_history WHERE domain LIKE ? ORDER BY domain, n', [$like]) as $r) {
            $out[] = ['id' => 'hist:' . $r['domain'] . '#' . $r['n'], 'when' => (string)$r['when_ru'], 'from' => null, 'to' => null, 'year' => $r['year'] === null ? null : (int)$r['year'],
                'concept' => $r['concept'] === null || $r['concept'] === '' ? null : (string)$r['concept'], 'domains' => [(string)$r['domain']], 'note' => (string)$r['note_ru'], 'causes' => [], 'source' => (string)$r['source']];
        }
        return $out;
    }

    private static function args(string $arg): array
    {
        $opt = [];
        foreach (explode(';', $arg) as $kv) if (str_contains($kv, '=')) { [$k, $v] = explode('=', $kv, 2); $opt[trim($k)] = trim($v); }
        return $opt;
    }

    /** Факты сути с датой: запись «когда» — группа 1 выражения when (данные коннектора), текст факта — рассказ. */
    private function fromEssence(string $arg): array
    {
        $opt = self::args($arg);
        if (($opt['kind'] ?? '') === '' || ($opt['when'] ?? '') === '') return [];
        $out = [];
        foreach ($this->mem->rows('SELECT concept, n, note_ru, source FROM rita_essence WHERE kind = ? ORDER BY concept, n', [$opt['kind']]) as $r) {
            if (!preg_match('/' . $opt['when'] . '/iu', (string)$r['note_ru'], $m) || !isset($m[1])) continue;
            $out[] = ['id' => 'ess:' . $r['concept'] . '#' . $r['n'], 'when' => (string)$m[1], 'from' => null, 'to' => null, 'concept' => (string)$r['concept'], 'domains' => [],
                'note' => (string)$r['note_ru'], 'causes' => [], 'source' => (string)$r['source']];
        }
        return $out;
    }

    /** Даты-параметры: единица и шаблоны названия — из аргумента коннектора (данные), год — число параметра. */
    private function fromMeasure(string $arg): array
    {
        $opt = self::args($arg);
        $titles = array_values(array_filter(array_map('trim', explode('|', $opt['title'] ?? ''))));
        if (($opt['unit'] ?? '') === '' || $titles === []) return [];
        $sql = 'SELECT concept, param, title_ru, num, den, note_ru, source FROM rita_measure WHERE unit = ? AND den = 1 AND (' . implode(' OR ', array_fill(0, count($titles), 'title_ru LIKE ?')) . ') ORDER BY concept, param';
        $out = [];
        foreach ($this->mem->rows($sql, array_merge([$opt['unit']], $titles)) as $r) {
            $out[] = ['id' => 'meas:' . $r['concept'] . '#' . $r['param'], 'when' => '', 'from' => (int)$r['num'], 'to' => (int)$r['num'], 'concept' => (string)$r['concept'], 'domains' => [],
                'note' => '', 'title' => (string)$r['title_ru'], 'text' => $r['title_ru'] . ' ' . ($r['note_ru'] ?? ''), 'causes' => [], 'source' => (string)$r['source']];
        }
        return $out;
    }

    private function readFile(string $rel): ?string
    {
        $path = str_starts_with($rel, '/') ? $rel : $this->root . '/' . $rel;
        return is_file($path) ? (string)file_get_contents($path) : null;
    }

    private function runCmd(string $id, string $cmd): ?string
    {
        $env = getenv('RITA_EVENTS_' . strtoupper(preg_replace('/[^a-z0-9]+/i', '_', $id) ?? ''));
        if (is_string($env) && $env !== '') $cmd = $env;
        $out = @shell_exec('cd ' . escapeshellarg((string)$this->root) . ' && ' . $cmd . ' 2>/dev/null');
        return is_string($out) && $out !== '' ? $out : null;
    }

    /** JSON по контракту time.events → события; нарушение контракта — система не подключается, причина в failed. */
    private function fromJson(string $id, ?string $json): ?array
    {
        if ($json === null) { $this->failed[$id] = 'connector gave nothing'; return null; }
        $data = json_decode($json, true);
        $bad = is_array($data) ? RitaContract::check('time.events', $data) : ['not json'];
        if ($bad !== []) { $this->failed[$id] = 'contract time.events: ' . implode('; ', array_slice($bad, 0, 3)); return null; }
        $out = [];
        foreach ($data['events'] as $e) {
            $out[] = ['id' => (string)$e['id'], 'when' => (string)$e['when'], 'from' => isset($e['from']) ? (int)$e['from'] : null, 'to' => isset($e['to']) ? (int)$e['to'] : null,
                'concept' => isset($e['concept']) && $e['concept'] !== '' ? (string)$e['concept'] : null, 'domains' => array_values((array)($e['domains'] ?? [])),
                'note' => (string)($e['note'] ?? ''), 'causes' => array_values((array)($e['causes'] ?? [])), 'source' => (string)($e['source'] ?? ($data['source'] ?? $id))];
        }
        return $out;
    }
}
