<?php
declare(strict_types=1);

/**
 * Метрики самообучения (D-301r): одним отчётом то, что уже копится в таблицах памяти — сколько предложено, проверено,
 * принято и отклонено, где «не знаю» стало «знаю», что ломалось, насколько верна нейросеть. Контур самообучения —
 * обнаружение и предложение; утверждает закон или человек (ворота RitaLearned, Rita/docs/62, аудит 5).
 *
 *   php Rita/tools/learn-metrics.php                 — живая память машины (Rita/var/brain.sqlite)
 *   php Rita/tools/learn-metrics.php --db=путь       — другая база; --json — данными
 */
require __DIR__ . '/../brain/infra/RitaMemory.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$db = $opt['db'] ?? dirname(__DIR__) . '/var/brain.sqlite';
if (!is_file($db)) { fwrite(STDERR, "нет базы {$db} — Рита ещё не запускалась на этой машине (или укажи --db)\n"); exit(1); }
$m = RitaMemory::open($db);
// Таблицы появляются по мере работы: нет таблицы — нет и метрики, а не ошибка.
$rows = function (string $sql, array $args = []) use ($m): array { try { return $m->rows($sql, $args); } catch (Throwable) { return []; } };
$pairs = fn(array $r, string $k, string $v = 'n') => array_column($r, $v, $k);

$out = [
    'выученное: записи через ворота по основаниям' => $pairs($rows('SELECT basis || \':\' || op AS k, COUNT(*) AS n FROM rita_learned_log GROUP BY basis, op ORDER BY n DESC'), 'k'),
    'выученное в картине мира: связи по статусам' => $pairs($rows("SELECT status, COUNT(*) AS n FROM rita_relation WHERE status <> 'kb' GROUP BY status ORDER BY n DESC"), 'status'),
    'выученное в картине мира: понятия по статусам' => $pairs($rows("SELECT status, COUNT(*) AS n FROM rita_concept WHERE status <> 'kb' GROUP BY status ORDER BY n DESC"), 'status'),
    // Обоснование выученного (В-6, E-70): связь с записью rita_learn_proof (цитата, посылки) или только с меткой источника.
    'выученные связи: с обоснованием / всего (по источнику)' => array_column(array_map(fn($r) => ['k' => $r['s'] . ' ' . $r['status'], 'v' => "{$r['proof']} / {$r['n']}"], $rows("SELECT CASE WHEN instr(source, ':') > 0 THEN substr(source, 1, instr(source, ':') - 1) ELSE source END AS s, status, COUNT(*) AS n, SUM(CASE WHEN EXISTS (SELECT 1 FROM rita_learn_proof p WHERE p.addr = 'rel:' || r.subj || '|' || r.rel || '|' || r.obj) THEN 1 ELSE 0 END) AS proof FROM rita_relation r WHERE status <> 'kb' AND source NOT LIKE 'world:%' GROUP BY s, status ORDER BY n DESC")), 'v', 'k'),
    'кандидаты правил (rita_learn_rule)' => $pairs($rows('SELECT status, COUNT(*) AS n FROM rita_learn_rule GROUP BY status'), 'status'),
    'кандидаты правил: ущерб на проверочной части у принятых' => $pairs($rows("SELECT CASE WHEN harm > 0 THEN 'с ущербом' ELSE 'без ущерба' END AS k, COUNT(*) AS n FROM rita_learn_rule WHERE status = 'confirmed' GROUP BY k"), 'k'),
    'кандидаты сознания (rita_conscious_candidate)' => $pairs($rows('SELECT state, COUNT(*) AS n FROM rita_conscious_candidate GROUP BY state'), 'state'),
    'кандидаты сознания: ждут дольше 10 кругов (пробел не закрывают)' => $pairs($rows("SELECT 'открыто' AS k, COUNT(*) AS n FROM rita_conscious_candidate c WHERE state NOT IN ('done', 'rejected') AND created_cycle < (SELECT MAX(created_cycle) FROM rita_conscious_candidate) - 10"), 'k'),
    'ошибки (rita_error): вид → открыто / исправлено' => $pairs($rows("SELECT kind || ':' || status AS k, COUNT(*) AS n FROM rita_error GROUP BY kind, status ORDER BY n DESC"), 'k'),
    'экзамены: последние (верно / не знаю / неверно из всего)' => array_column(array_map(fn($r) => ['k' => $r['at'], 'v' => "{$r['ok']} / {$r['unknown']} / {$r['wrong']} из {$r['total']}"], $rows('SELECT at, total, ok, unknown, wrong FROM rita_exam ORDER BY at DESC LIMIT 5')), 'v', 'k'),
    'нейросеть: принято ядром / предложено' => array_column(array_map(fn($r) => ['k' => "{$r['source']}/{$r['purpose']}", 'v' => "{$r['accepted']} / {$r['proposed']}"], $rows('SELECT source, purpose, proposed, accepted FROM rita_neural_trust')), 'v', 'k'),
    'сомнения: открыто по виду' => $pairs($rows("SELECT kind, COUNT(*) AS n FROM rita_doubt WHERE status = 'open' GROUP BY kind ORDER BY n DESC"), 'kind'),
    'утверждено человеком (rita_self_mark)' => $pairs($rows('SELECT action, COUNT(*) AS n FROM rita_self_mark GROUP BY action'), 'action'),
];
if (isset($opt['json'])) { echo json_encode(['db' => $db] + $out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit; }
echo "Самообучение Риты — {$db}\n";
foreach ($out as $title => $vals) {
    echo "\n■ {$title}\n";
    if ($vals === []) { echo "  —\n"; continue; }
    foreach ($vals as $k => $v) printf("  %-40s %s\n", $k, $v);
}
