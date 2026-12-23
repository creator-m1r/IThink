<?php
declare(strict_types=1);

/**
 * Кандидаты отложенного набора из живых разговоров (42-DIRECTION, 3.5): первая строка листа разбора каждой реплики
 * (rita_board, kind = sit, n = 1 — как человек написал или сказал) и ответ Риты. Почта, телефоны и ссылки
 * обезличиваются; имена — нет: их убирает человек при разметке. Повторы и события страницы пропускаются.
 *
 * Кандидаты не идут в набор сами: человек размечает каждого (want / any — что должно быть в ответе, not — чего
 * быть не должно; пустая разметка — только общая проверка «не „не поняла“») и переносит в
 * Rita/tests/fixtures/comprehend-holdout.json с source = live. Исполнитель правил кандидатов не читает.
 *
 *   php Rita/tools/holdout-intake.php --db=<база разговоров> [--out=Rita/var/holdout-candidates.json] [--since=ГГГГ-ММ-ДД]
 *   база приложения МИР 4D Lite на macOS: ~/Library/Application Support/МИР 4D Lite/rita-brain.sqlite
 */
$db = null; $out = dirname(__DIR__) . '/var/holdout-candidates.json'; $since = null;
foreach (array_slice($argv, 1) as $a) {
    if (str_starts_with($a, '--db=')) $db = substr($a, 5);
    if (str_starts_with($a, '--out=')) $out = substr($a, 6);
    if (str_starts_with($a, '--since=')) $since = substr($a, 8);
}
if ($db === null || !is_file($db)) { fwrite(STDERR, "нужна база разговоров: --db=<путь к SQLite>\n"); exit(2); }
$p = new PDO('sqlite:' . $db, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$cols = array_column($p->query('PRAGMA table_info(rita_board)')->fetchAll(), 'name');
if ($cols === []) { fwrite(STDERR, "в базе нет листа разбора rita_board\n"); exit(2); }
$at = in_array('at', $cols, true) ? 'at' : null;

$anon = static fn(string $t): string => preg_replace(
    ['/[\w.+-]+@[\w-]+\.[\w.]+/u', '/https?:\/\/\S+/u', '/(?<!\d)\+?\d[\d\s()-]{9,}\d(?!\d)/u'],
    ['[почта]', '[ссылка]', '[телефон]'], $t) ?? $t;

$sql = "SELECT session, turn, text" . ($at ? ", $at AS at" : '') . " FROM rita_board WHERE kind = 'sit' AND n = 1"
    . ($at && $since ? " AND $at >= :since" : '') . ' ORDER BY session, turn';
$st = $p->prepare($sql);
$st->execute($at && $since ? [':since' => $since] : []);
$ep = $p->prepare('SELECT reply FROM rita_episode WHERE session = ? AND turn = ?');
$ans = $p->prepare("SELECT body FROM rita_board WHERE session = ? AND turn = ? AND kind = 'block:answer' ORDER BY n DESC LIMIT 1");
$seen = []; $items = [];
foreach ($st as $r) {
    $text = trim((string)$r['text']);
    if ($text === '' || isset($seen[mb_strtolower($text)])) continue;
    $seen[mb_strtolower($text)] = true;
    $ep->execute([$r['session'], $r['turn']]);
    $reply = $ep->fetchColumn();
    if ($reply === false) {
        $ans->execute([$r['session'], $r['turn']]);
        $b = json_decode((string)$ans->fetchColumn(), true);
        $reply = is_array($b) ? (string)($b['reply'] ?? $b['text'] ?? '') : '';
    }
    $items[] = ['group' => 'живое', 'source' => 'live', 'text' => $anon($text), 'reply' => $anon((string)$reply),
        'want' => [], 'not' => [], 'note' => 'разметить: что должно быть в ответе; убрать имена'] + ($at ? ['at' => $r['at']] : []);
}
@mkdir(dirname($out), 0777, true);
file_put_contents($out, json_encode(['about' => 'Кандидаты отложенного набора из разговоров (Rita/tools/holdout-intake.php). Разметить и перенести в comprehend-holdout.json.',
    'from' => basename($db), 'items' => $items], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
printf("Кандидатов: %d → %s\n", count($items), $out);
