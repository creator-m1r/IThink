<?php
declare(strict_types=1);
/**
 * Проверка слоёв динамики (Rita/docs/59-DYNAMICS.md, раздел 5): среды (родитель есть, постоянные с единицей и источником),
 * процессы (роли — понятия картины мира, правила и условия разбираются, величины — правило, роль или среда, следующий
 * процесс есть), связь величин с параметрами. Код выхода 1 — есть ошибки.
 *   php Rita/tools/dynamics-check.php [--source=world:dynamics/dyn2]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z_]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$m = RitaMemory::open(sys_get_temp_dir() . '/rita-dynamics-check-' . getmypid() . '.sqlite');
$m->deploy(null, sys_get_temp_dir() . '/rita-dynamics-check-memory');
$w = new RitaWorld($m, new RitaTrace());
$d = new RitaDynamics($m, $w);
$src = (string)($opt['source'] ?? '');
$like = $src === '' ? '%' : $src . '%';
$err = []; $warn = [];
foreach ($m->rows('SELECT * FROM rita_exec_env WHERE source LIKE ?', [$like]) as $e) {
    if (!str_starts_with((string)$e['id'], 'exec:')) $err[] = "среда {$e['id']}: адрес — exec:…";
    if ($e['parent'] !== '' && $m->value('SELECT 1 FROM rita_exec_env WHERE id = ?', [$e['parent']]) === null) $err[] = "среда {$e['id']}: нет родительской {$e['parent']}";
}
foreach ($m->rows('SELECT * FROM rita_exec_param WHERE source LIKE ?', [$like]) as $p) {
    if ($m->value('SELECT 1 FROM rita_exec_env WHERE id = ?', [$p['env']]) === null) $err[] = "постоянная {$p['env']}.{$p['sym']}: нет среды";
    if ((int)$p['den'] <= 0) $err[] = "постоянная {$p['env']}.{$p['sym']}: знаменатель ≤ 0";
    if (trim((string)$p['unit']) === '') $warn[] = "постоянная {$p['env']}.{$p['sym']}: нет единицы";
    if (!str_contains((string)$p['source'], '—') && !str_starts_with((string)$p['source'], 'kb:')) $warn[] = "постоянная {$p['env']}.{$p['sym']}: источник без описания («метка — откуда сведения»)";
}
$known = fn() => true;
$procs = $m->rows('SELECT * FROM rita_process WHERE source LIKE ?', [$like]);
foreach ($procs as $p) {
    $id = (string)$p['id'];
    if (!str_starts_with($id, 'proc:')) $err[] = "процесс {$id}: адрес — proc:…";
    $roles = array_column($m->rows('SELECT role, class FROM rita_process_role WHERE process = ?', [$id]), 'class', 'role');
    foreach ($roles as $r => $c) if ($w->concept((string)$c) === null) $err[] = "процесс {$id}: роль {$r} — нет понятия {$c}";
    $rules = $m->rows('SELECT * FROM rita_process_rule WHERE process = ? ORDER BY n', [$id]);
    $trig = $m->rows('SELECT * FROM rita_process_trigger WHERE process = ? ORDER BY n', [$id]);
    if ($rules === [] && $trig === [] && !in_array($p['kind'], ['failure', 'motion', 'phase', 'schema', 'life', 'chemical', 'social'], true)) $warn[] = "процесс {$id}: нет правил и переходов (только описание)";
    $defined = [];
    // Имя величины: роль.x (роль процесса), exec.x, t; разбор выражения — тем же разборщиком, что у сцены.
    $check = function (string $expr, string $where) use ($d, $roles, &$err) {
        $names = [];
        $v = $d->evaluate($expr, function (string $n) use (&$names) { $names[] = $n; return 1.0; });
        if ($v === null) { $err[] = "{$where}: выражение не разбирается — {$expr}"; return; }
        foreach ($names as $n) {
            [$r] = explode('.', $n, 2);
            if (!in_array($n, ['t', 'dt'], true) && $r !== 'exec' && !isset($roles[$r])) $err[] = "{$where}: «{$n}» — нет роли {$r}";
        }
    };
    foreach ($rules as $r) {
        if (!preg_match('/^[a-z]+\.[A-Za-z_][A-Za-z_0-9]*$/', (string)$r['sym'])) $err[] = "процесс {$id} правило {$r['n']}: величина «{$r['sym']}» — роль.имя";
        $check((string)$r['expr'], "процесс {$id} правило {$r['n']}");
        if (trim((string)($r['note_ru'] ?? '')) === '') $warn[] = "процесс {$id} правило {$r['n']}: нет пояснения (закон, источник)";
    }
    foreach ($trig as $t) {
        foreach (preg_split('/\s+(?:and|or)\s+|\s*(?:>=|<=|==|>|<)\s*/u', (string)$t['cond']) as $part) if (trim($part) !== '') $check(trim($part), "процесс {$id} переход {$t['n']}");
        if (!isset($roles[$t['role']])) $err[] = "процесс {$id} переход {$t['n']}: нет роли {$t['role']}";
        if ((string)$t['next'] !== '' && $m->value('SELECT 1 FROM rita_process WHERE id = ?', [$t['next']]) === null) $err[] = "процесс {$id} переход {$t['n']}: нет следующего процесса {$t['next']}";
    }
}
// Мосты процессов в картину мира (99-brain-process-links.sql, D-295r): цели связей есть, схема отображения — предок
// процесса, величины — роли схемы и процесса; переходы состояний — понятие и процесс есть.
$hasProc = fn(string $p) => $m->value('SELECT 1 FROM rita_process WHERE id = ?', [$p]) !== null;
$pa = new RitaProcessAbstract($m, $w);
foreach ($m->rows('SELECT * FROM rita_process_link WHERE source LIKE ?', [$like]) as $l) {
    $at = "связь {$l['process']} {$l['rel']} {$l['target']}";
    if (!$hasProc((string)$l['process'])) { $err[] = "{$at}: нет процесса {$l['process']}"; continue; }
    $t = (string)$l['target'];
    $ok = match ((string)$l['rel']) {
        'is_a', 'part_of', 'causes', 'enables', 'prevents', 'opposite' => $hasProc($t),
        'concept' => $w->concept($t) !== null,
        'event' => $m->value('SELECT 1 FROM rita_event WHERE id = ?', [$t]) !== null,
        'law' => $m->value('SELECT 1 FROM rita_law WHERE id = ?', [$t]) !== null || $m->value('SELECT 1 FROM rita_phys_law WHERE id = ?', [$t]) !== null,
        default => null,
    };
    if ($ok === null) $err[] = "{$at}: вид связи — is_a, concept, event, law, part_of, causes, enables, prevents, opposite";
    elseif (!$ok) $err[] = "{$at}: нет цели {$t}";
    if ($l['rel'] === 'is_a' && $l['process'] === $t) $err[] = "{$at}: процесс — род самого себя";
}
foreach ($m->rows('SELECT * FROM rita_process_map WHERE source LIKE ?', [$like]) as $r) {
    $at = "отображение {$r['process']} → {$r['schema_id']}";
    if (!in_array($r['schema_id'], $pa->ancestors((string)$r['process']), true)) $err[] = "{$at}: схема — не род процесса (нужна связь is_a)";
    foreach (['asym' => $r['schema_id'], 'csym' => $r['process']] as $col => $p) {
        [$role] = explode('.', (string)$r[$col], 2);
        if ($m->value('SELECT 1 FROM rita_process_role WHERE process = ? AND role = ?', [$p, $role]) === null) $err[] = "{$at}: {$r[$col]} — нет роли {$role} у {$p}";
    }
}
foreach ($m->rows('SELECT * FROM rita_state_trans WHERE source LIKE ?', [$like]) as $s) {
    $at = "переход {$s['class']}: {$s['from_state']} → {$s['to_state']}";
    if ($w->concept((string)$s['class']) === null) $err[] = "{$at}: нет понятия {$s['class']}";
    if (!$hasProc((string)$s['process'])) $err[] = "{$at}: нет процесса {$s['process']}";
    if ((string)$s['cond'] !== '') foreach (preg_split('/\s+(?:and|or)\s+|\s*(?:>=|<=|==|>|<)\s*/u', (string)$s['cond']) as $part) {
        $names = [];
        if (trim($part) !== '' && $d->evaluate(trim($part), function (string $n) use (&$names) { $names[] = $n; return 1.0; }) === null) $err[] = "{$at}: условие не разбирается — {$s['cond']}";
        foreach ($names as $n) if (!preg_match('/^(self|exec)\./', $n)) $err[] = "{$at}: «{$n}» — в условии только self.* и exec.*";
    }
}
// Процесс без рода — остров: не входит ни в одну схему.
foreach ($procs as $p) if ($p['kind'] !== 'schema' && $pa->ancestors((string)$p['id']) === []) $warn[] = "процесс {$p['id']}: нет рода (is_a к схеме proc:a_*)";
// Лишний род: is_a к тому, что и так выводится через другой род (нагрев is_a накопление и is_a изменение).
foreach ($procs as $p) {
    $direct = $pa->links((string)$p['id'])['is_a'] ?? [];
    foreach ($direct as $g) foreach ($direct as $h) if ($g !== $h && in_array($g, $pa->ancestors($h), true)) { $warn[] = "процесс {$p['id']}: род {$g} лишний — выводится через {$h}"; break; }
}
// Выведенная абстракция против объявленной (RitaProcessAbstract::audit): нестыковка — недостающая связь или правило подписи.
foreach ($pa->audit($like) as $x) if ($x['inferred'] !== []) $warn[] = "процесс {$x['process']}: по устройству — " . implode(', ', $x['inferred']) . ', а среди родов этого нет';
foreach ($m->rows('SELECT DISTINCT process FROM rita_process_role') as $r) if ($m->value('SELECT 1 FROM rita_process WHERE id = ?', [$r['process']]) === null) $err[] = "роли без процесса {$r['process']}";
printf("Слои динамики%s: сред %d, постоянных %d, процессов %d\n", $src !== '' ? " ({$src})" : '', (int)$m->value('SELECT COUNT(*) FROM rita_exec_env WHERE source LIKE ?', [$like]),
    (int)$m->value('SELECT COUNT(*) FROM rita_exec_param WHERE source LIKE ?', [$like]), count($procs));
foreach ($err as $e) echo "  ОШИБКА  {$e}\n";
foreach ($warn as $e) echo "  заметка {$e}\n";
echo $err === [] ? "Итог: ошибок нет\n" : 'Итог: ошибок ' . count($err) . "\n";
foreach (['', '-wal', '-shm'] as $sfx) @unlink(sys_get_temp_dir() . '/rita-dynamics-check-' . getmypid() . '.sqlite' . $sfx);   // база и её журналы (журнал WAL — до 60 МБ на прогон)
exit($err === [] ? 0 : 1);
