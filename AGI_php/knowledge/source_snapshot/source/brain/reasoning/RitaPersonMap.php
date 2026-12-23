<?php
declare(strict_types=1);

require_once __DIR__ . '/../infra/RitaMemory.php';
require_once __DIR__ . '/../knowledge/world/RitaWorld.php';
require_once __DIR__ . '/../infra/RitaTrace.php';
require_once __DIR__ . '/../language/understanding/RitaBoard.php';
require_once __DIR__ . '/../infra/RitaConsent.php';

/**
 * Рефлексия: карта человека (Rita/docs/39-COMPREHEND.md, раздел 11). Система строится вокруг человека: в свободное время
 * (человек молчит, новых задач нет) Рита проходит по всей переписке — листам разбора и выводам блоков (rita_board) — и
 * составляет для себя карту собеседника:
 *
 *   who         кто он: имя и сказанное о себе (rita_personal);
 *   times       когда приходит: часы и дни реплик;
 *   needs       что ему нужно: намерения (задача, вопрос, просьба, приветствие), виды задач (алгоритмы решений);
 *   topics      о чём говорит: сущности картины мира из конструкций, чаще — выше;
 *   style       как пишет: опечатки, оболочка просьбы, приветствия, несколько просьб сразу, длина;
 *   understood  насколько Рита его понимает: решено уверенно, с сомнением, не решено;
 *   expect      что он, вероятно, спросит дальше: тот же вид задачи с другими условиями, соседние понятия его тем
 *               (род и виды по картине мира), перепроверка неуверенного — догадки со статусом hypothesis и основанием.
 *
 * Карта — rita_person_map (собеседник, раздел, значение): живая база, в SQL-ветку не выгружается. Рефлексия не пишет в
 * чат: чат отвечает только на запрос человека; карта — основа контекста следующих ответов.
 */
final class RitaPersonMap
{
    private const BOARD_CURSOR = '__board_cursor';

    public function __construct(private RitaMemory $mem, private ?RitaWorld $world = null) {}

    /**
     * Пора ли рефлексировать: новых задач нет и последнее решение уверенное (или решений не было). → [пора, почему]
     */
    public function ready(string $session): array
    {
        $busy = $this->mem->row("SELECT COUNT(*) AS n FROM rita_conscious_goal WHERE session_id = ? AND state IN ('active', 'running')", [$session]);
        if ((int)($busy['n'] ?? 0) > 0) return [false, 'busy'];
        $last = RitaBoard::history($this->mem, $session, 'solve', 1)[0] ?? null;
        if ($last !== null && (!($last['body']['ok'] ?? false) || ($last['body']['issues'] ?? []) !== [])) return [true, 'unsure'];
        return [true, 'calm'];
    }

    /** Составить карту собеседника по всей переписке. → карта (разделы) */
    public function reflect(string $session): array
    {
        $rows = $this->mem->rows('SELECT turn, n, kind, text, body, at FROM rita_board WHERE session = ? ORDER BY turn, n', [$session]);
        $turns = []; $intents = []; $tasks = []; $topics = []; $hours = []; $days = [];
        $style = ['messages' => 0, 'corrections' => 0, 'wrapper' => 0, 'greetings' => 0, 'multi' => 0, 'chars' => 0];
        $understood = ['confident' => 0, 'doubtful' => 0, 'failed' => 0];
        $lastSolve = null; $lastTask = null;
        foreach ($rows as $r) {
            $b = json_decode((string)$r['body'], true) ?: [];
            $turn = (int)$r['turn'];
            if (!isset($turns[$turn])) {
                $turns[$turn] = true;
                if (preg_match('/ (\d{2}):/', (string)$r['at'], $m)) $hours[(int)$m[1]] = ($hours[(int)$m[1]] ?? 0) + 1;
                $days[substr((string)$r['at'], 0, 10)] = true;
            }
            switch ($r['kind']) {
                case 'block:answer':
                    $style['messages']++; $style['chars'] += mb_strlen((string)$r['text']);
                    foreach ((array)($b['intents'] ?? []) as $k) $intents[$k] = ($intents[$k] ?? 0) + 1;
                    if (count((array)($b['intents'] ?? [])) > 1) $style['multi']++;
                    if (($b['intents'] ?? null) === null && ($b['query'] ?? '') !== '') { $k = self::intentOf((string)$b['query'], (string)($b['act'] ?? '')); $intents[$k] = ($intents[$k] ?? 0) + 1; }
                    break;
                case 'block:intent':
                    if (($b['corrections'] ?? []) !== []) $style['corrections']++;
                    if (($b['wrapper'] ?? '') !== '') $style['wrapper']++;
                    break;
                case 'block:solve':
                    $family = $this->family((string)($b['solver'] ?? ''));
                    $tasks[$family] = ($tasks[$family] ?? 0) + 1;
                    if (!($b['ok'] ?? false)) $understood['failed']++;
                    elseif (($b['issues'] ?? []) !== []) $understood['doubtful']++;
                    else $understood['confident']++;
                    $lastSolve = $b; $lastTask = (string)($b['goal'] ?? $r['text']);
                    break;
                case 'sit':
                    // Темы и приветствия — из разбора каждой реплики, не только из задач.
                    foreach ((array)($b['groups'] ?? []) as $g) if (is_string($g['concept'] ?? null) && preg_match('/^(obj|act|place):/', $g['concept'])) $topics[$g['concept']] = ($topics[$g['concept']] ?? 0) + 1;
                    foreach ((array)($b['words'] ?? []) as $w) if (is_string($w[3] ?? null) && str_starts_with($w[3], 'rit:')) { $style['greetings']++; break; }
                    break;
                case 'block:construct':
                    foreach ((array)($b['entities'] ?? []) as $e) if (is_string($e) && preg_match('/^(obj|act|place|qty):/', $e)) $topics[$e] = ($topics[$e] ?? 0) + 1;
                    break;
            }
        }
        arsort($intents); arsort($tasks); arsort($topics); ksort($hours);
        $who = [];
        try { foreach ($this->mem->rows('SELECT k, v FROM rita_personal WHERE person = ?', ['person:' . $session]) as $p) $who[(string)$p['k']] = (string)$p['v']; } catch (Throwable) { }
        $topicNames = [];
        foreach (array_slice($topics, 0, 10, true) as $c => $n) $topicNames[] = ['concept' => $c, 'name' => $this->name($c), 'n' => $n];
        $map = [
            'who' => $who,
            'times' => ['turns' => count($turns), 'days' => count($days), 'hours_utc' => $hours, 'usual_hour_utc' => $hours === [] ? null : array_search(max($hours), $hours, true)],
            'needs' => ['intents' => $intents, 'tasks' => $tasks],
            'topics' => $topicNames,
            'style' => $style + ['avg_chars' => $style['messages'] ? intdiv($style['chars'], $style['messages']) : 0],
            'understood' => $understood,
            'expect' => $this->expect($tasks, $topicNames, $lastSolve, $lastTask),
        ];
        // Уровень памяти (RitaConsent): medium — без стиля и времени прихода; minimal — только потребности (виды
        // намерений и задач); none — карты нет.
        $level = (new RitaConsent($this->mem))->effective($session);
        if ($level === 'none') return [];
        if ($level === 'medium') { unset($map['style'], $map['times']); $map['who'] = array_intersect_key($map['who'], ['name' => 1]); }
        if ($level === 'minimal') $map = ['needs' => $map['needs'], 'expect' => array_values(array_filter($map['expect'], fn($e) => $e['what'] === 'задача того же вида с другими условиями'))];
        $last = $rows === [] ? null : $rows[count($rows) - 1];
        $this->save($session, $map, ['turn' => (int)($last['turn'] ?? 0), 'n' => (int)($last['n'] ?? 0)]);
        return $map;
    }

    /**
     * Догадки о следующих запросах — с основанием и статусом hypothesis: неуверенное решение — перепроверить; частый вид
     * задачи — та же задача с другими условиями; темы — соседние понятия по картине мира (виды того же рода).
     */
    private function expect(array $tasks, array $topics, ?array $lastSolve, ?string $lastTask): array
    {
        $out = [];
        if ($lastSolve !== null && (!($lastSolve['ok'] ?? false) || ($lastSolve['issues'] ?? []) !== []))
            $out[] = ['what' => 'перепроверить последнее решение', 'about' => $lastTask, 'basis' => 'решение неуверенное: ' . implode(', ', (array)($lastSolve['issues'] ?? ['не решено'])), 'status' => 'hypothesis'];
        foreach (array_slice($tasks, 0, 2, true) as $family => $n) if ($n >= 1)
            $out[] = ['what' => 'задача того же вида с другими условиями', 'about' => $family, 'basis' => "решено таких: {$n}", 'status' => 'hypothesis'];
        $w = $this->world();
        foreach (array_slice($topics, 0, 3) as $t) {
            $near = [];
            // Соседи — виды того же рода, если род не слишком общий (у «предмета» сотни видов — это не интерес).
            $g = $w->genus($t['concept']);
            $kids = $g === null ? 0 : (int)$this->mem->value("SELECT COUNT(*) FROM rita_relation WHERE rel = 'is_a' AND obj = ?", [$g]);
            if ($g !== null && $kids <= 40) try { foreach ($w->siblings($t['concept'], 3) as $s) $near[] = $this->name(is_array($s) ? (string)($s['id'] ?? '') : (string)$s); } catch (Throwable) { }
            $near = array_values(array_filter($near));
            if ($near !== []) $out[] = ['what' => 'интерес к соседним понятиям', 'about' => $t['name'], 'near' => $near, 'basis' => "тема встречалась {$t['n']} раз(а)", 'status' => 'hypothesis'];
        }
        return $out;
    }

    private function world(): RitaWorld { return $this->world ??= new RitaWorld($this->mem, new RitaTrace()); }

    private function name(string $c): string
    {
        if ($c === '') return '';
        $x = $this->world()->concept($c);
        return $x !== null ? trim(($x['mods'] ? $x['mods'] . ' ' : '') . $x['head']) : $c;
    }

    /** Вид задачи по алгоритму решения: «problem:law:speed» → «законы: speed», «algo:area_rect» → «рамка: area_rect». */
    private function family(string $solver): string
    {
        $p = explode(':', $solver);
        $label = fn(string $k) => (string)($this->mem->value("SELECT dir FROM rita_order WHERE tbl = 'person.task_kind' AND version = 1 AND key_name = ?", [$k]) ?? $k);
        try {
            return match ($p[0]) {
                // Названия — из данных: закон (rita_law.name_ru), рамка задачи (rita_math_frame.title), вид задачи (person.task_kind).
                'problem' => implode(', ', array_values(array_unique(array_filter(array_map(fn($x) => str_starts_with($x, 'law:') ? (string)($this->mem->value('SELECT name_ru FROM rita_law WHERE id = ?', [$x]) ?? '') : '', explode('+', implode(':', array_slice($p, 1)))))))) ?: $label('problem'),
                'algo' => (string)($this->mem->value('SELECT title FROM rita_math_frame WHERE id = ?', [$p[1] ?? '']) ?? $label('algo')),
                'chain' => $label('chain'),
                default => $label($p[0] . ':' . ($p[1] ?? '')),
            };
        } catch (Throwable) { return $solver; }
    }

    private static function intentOf(string $query, string $act): string
    {
        if ($query === 'math') return 'task';
        if ($act === 'ritual') return 'ritual';
        if (str_starts_with($act, 'question')) return 'question';
        if ($act === 'request') return 'command';
        return 'statement';
    }

    private function save(string $session, array $map, array $cursor): void
    {
        $pdo = $this->mem->pdo;
        $nested = $pdo->inTransaction();
        if ($nested) $pdo->exec('SAVEPOINT rita_person_map_save'); else $pdo->beginTransaction();
        try {
            $now = gmdate('Y-m-d H:i:s');
            $map[self::BOARD_CURSOR] = $cursor;
            foreach ($map as $k => $v) $this->mem->exec('REPLACE INTO rita_person_map (session, k, v, at) VALUES (?,?,?,?)', [$session, $k, json_encode($v, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), $now]);
            if ($nested) $pdo->exec('RELEASE SAVEPOINT rita_person_map_save'); else $pdo->commit();
        } catch (Throwable $e) {
            if ($nested) { $pdo->exec('ROLLBACK TO SAVEPOINT rita_person_map_save'); $pdo->exec('RELEASE SAVEPOINT rita_person_map_save'); }
            elseif ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    /** Сохранённая карта собеседника. */
    public function get(string $session): array
    {
        $out = [];
        try { foreach ($this->mem->rows('SELECT k, v FROM rita_person_map WHERE session = ? AND k <> ?', [$session, self::BOARD_CURSOR]) as $r) $out[(string)$r['k']] = json_decode((string)$r['v'], true); } catch (Throwable) { }
        return $out;
    }

    /** Собеседники, у которых после последней карты были новые реплики, — им рефлексия нужна. */
    public function pending(int $limit = 5): array
    {
        try {
            $limit = max(1, $limit); $out = []; $offset = 0;
            do {
                $rows = $this->mem->rows('SELECT session, MAX(at) AS last_at FROM rita_board GROUP BY session ORDER BY last_at DESC, session LIMIT 100 OFFSET ' . $offset);
                foreach ($rows as $row) if ($this->pendingFor((string)$row['session'])) {
                    $out[] = (string)$row['session'];
                    if (count($out) >= $limit) return $out;
                }
                $offset += count($rows);
            } while (count($rows) === 100);
            return $out;
        } catch (Throwable) { return []; }
    }

    /** Есть ли новые записи конкретного сеанса после построения его карты. */
    public function pendingFor(string $session): bool
    {
        $row = $this->mem->row('SELECT v FROM rita_person_map WHERE session = ? AND k = ?', [$session, self::BOARD_CURSOR]);
        $cursor = $row === null ? null : json_decode((string)$row['v'], true);
        // Старую карту без курсора безопасно пересчитать один раз.
        if (!is_array($cursor) || !isset($cursor['turn'], $cursor['n']) || !is_int($cursor['turn']) || !is_int($cursor['n'])) {
            return $this->mem->row('SELECT turn FROM rita_board WHERE session = ? LIMIT 1', [$session]) !== null;
        }
        return $this->mem->row('SELECT turn FROM rita_board WHERE session = ? AND (turn > ? OR (turn = ? AND n > ?)) LIMIT 1',
            [$session, $cursor['turn'], $cursor['turn'], $cursor['n']]) !== null;
    }
}
