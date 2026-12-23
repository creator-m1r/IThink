<?php
declare(strict_types=1);
/**
 * Проверка связей «близко по смыслу» старшим ИИ порциями (D-603m): проверяющий возвращает ТОЛЬКО неверные пары.
 * В каждую порцию подмешаны контрольные ошибки — заведомо неверные пары. Вернул все контрольные — порция прочитана
 * целиком: невозвращённые пары → «verified» и в следующий слой (lx_near_verified), возвращённые → «rejected».
 * Пропустил хоть одну контрольную — порция не засчитывается и остаётся на повтор (молчание ≠ проверка).
 *
 *   php Rita/tools/port/verify-links.php [--db=Rita/var/learn/gptoss20b-links.sqlite] [--batches=3] [--size=200]
 *        [--model=openai/gpt-5.6-luna] [--kind=semantic] [--lang=ru]
 */
$root = dirname(__DIR__, 3);
chdir($root);
ini_set('memory_limit', '1G');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? '1';
$dbp = $opt['db'] ?? 'Rita/var/learn/gptoss20b-links.sqlite';
$batches = (int)($opt['batches'] ?? 3); $size = (int)($opt['size'] ?? 200);
$model = $opt['model'] ?? 'openai/gpt-5.6-luna'; $kind = $opt['kind'] ?? 'semantic';
$d = new PDO("sqlite:$dbp");
$d->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
try { $d->exec("ALTER TABLE lx_near ADD COLUMN checked_by TEXT"); } catch (Throwable) {}
$d->exec("CREATE TABLE IF NOT EXISTS lx_near_verified (a INTEGER, b INTEGER, score REAL, kind TEXT, source TEXT, checked_by TEXT, at TEXT, PRIMARY KEY (a, b))");
$d->exec("CREATE TABLE IF NOT EXISTS lx_check_batch (id INTEGER PRIMARY KEY AUTOINCREMENT, model TEXT, size INTEGER, canaries INTEGER, caught INTEGER, rejected INTEGER, accepted INTEGER, seconds REAL, at TEXT, raw TEXT)");
// Контрольные ошибки: пары слов без смысловой связи (данные, не правило; список можно пополнять).
$canaryPairs = [['кошка', 'интеграл'], ['хлеб', 'вулкан'], ['пианино', 'гречка'], ['трактор', 'поэзия'], ['облако', 'бухгалтер'],
    ['молоток', 'симфония'], ['апельсин', 'парламент'], ['галстук', 'астероид'], ['подушка', 'теорема'], ['велосипед', 'соль'],
    ['зонт', 'диссертация'], ['ковёр', 'вирус'], ['сапог', 'алгебра'], ['лимон', 'конституция'], ['чайник', 'ледник']];
$langWhere = ($opt['lang'] ?? 'ru') === 'ru' ? "AND a.word GLOB '*[а-яА-Я]*' AND b.word GLOB '*[а-яА-Я]*'" : '';
// только целые слова (запись словаря с пробелом впереди, от 4 букв): обрывки токенизатора — не слова
$hasWhole = (int)$d->query("SELECT count(*) FROM pragma_table_info('lx_word') WHERE name = 'whole'")->fetchColumn();
if ($hasWhole) $langWhere .= ' AND a.whole = 1 AND b.whole = 1';
if ((int)$d->query("SELECT count(*) FROM pragma_table_info('lx_word') WHERE name = 'ru'")->fetchColumn()) $langWhere .= ' AND a.ru = 1 AND b.ru = 1';   // русское слово — в частотном словаре Риты (lang.sqlite, не реже 8 раз)
for ($k = 0; $k < $batches; $k++) {
    $rows = $d->query("SELECT n.a, n.b, a.word AS wa, b.word AS wb FROM lx_near n JOIN lx_word a ON a.id = n.a JOIN lx_word b ON b.id = n.b
        WHERE n.kind = " . $d->quote($kind) . " AND n.status = 'candidate' $langWhere ORDER BY n.a, n.b LIMIT $size")->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) { echo "непроверенных пар не осталось\n"; break; }
    // порция: пары и контрольные вперемешку, у каждой — номер; какие номера контрольные, знает только скрипт
    $items = [];
    foreach ($rows as $r) $items[] = ['a' => (int)$r['a'], 'b' => (int)$r['b'], 'text' => $r['wa'] . ' — ' . $r['wb'], 'canary' => false];
    $pick = array_rand($canaryPairs, 10);
    foreach ($pick as $c) $items[] = ['text' => $canaryPairs[$c][0] . ' — ' . $canaryPairs[$c][1], 'canary' => true];
    mt_srand(1000 + $k + (int)$rows[0]['a']); usort($items, fn() => mt_rand(-1, 1));
    $list = ''; foreach ($items as $i => $it) $list .= ($i + 1) . '. ' . $it['text'] . "\n";
    $prompt = "Проверь связи между словами русского языка. Связь верна, если слова близки по смыслу: синонимы, одна тема или область, "
        . "часть и целое, род и вид, действие и предмет, свойство и предмет. Связь неверна, если слова не связаны по смыслу, "
        . "если одно из них — обрывок, а не слово, или если пара бессмысленна.\n\nВерни ТОЛЬКО номера НЕВЕРНЫХ пар одним JSON-массивом, "
        . "например [3, 17, 42]. Если неверных нет — []. Ничего больше не пиши.\n\n" . $list;
    $t0 = microtime(true);
    $tmp = tempnam(sys_get_temp_dir(), 'lx');
    file_put_contents($tmp, $prompt);
    $out = (string)shell_exec('opencode run -m ' . escapeshellarg($model) . ' "$(cat ' . escapeshellarg($tmp) . ')" < /dev/null 2>&1');
    unlink($tmp);
    $dt = microtime(true) - $t0;
    $bad = [];
    if (preg_match_all('~\[[\d,\s]*\]~', $out, $mm)) $bad = array_map('intval', json_decode(end($mm[0]), true) ?: []);
    $bad = array_flip($bad);
    $canTotal = 0; $canCaught = 0;
    foreach ($items as $i => $it) if ($it['canary']) { $canTotal++; if (isset($bad[$i + 1])) $canCaught++; }
    $rej = 0; $acc = 0;
    if ($canCaught === $canTotal) {
        $d->beginTransaction();
        $up = $d->prepare("UPDATE lx_near SET status = ?, checked_by = ? WHERE a = ? AND b = ?");
        $ins = $d->prepare("INSERT OR REPLACE INTO lx_near_verified (a, b, score, kind, source, checked_by, at) SELECT a, b, score, kind, source, ?, datetime('now') FROM lx_near WHERE a = ? AND b = ?");
        foreach ($items as $i => $it) {
            if ($it['canary']) continue;
            if (isset($bad[$i + 1])) { $up->execute(['rejected', $model, $it['a'], $it['b']]); $rej++; }
            else { $up->execute(['verified', $model, $it['a'], $it['b']]); $ins->execute([$model, $it['a'], $it['b']]); $acc++; }
        }
        $d->commit();
    }
    $d->prepare("INSERT INTO lx_check_batch (model, size, canaries, caught, rejected, accepted, seconds, at, raw) VALUES (?, ?, ?, ?, ?, ?, ?, datetime('now'), ?)")
        ->execute([$model, count($rows), $canTotal, $canCaught, $rej, $acc, $dt, mb_substr($out, -2000)]);
    printf("порция %d: пар %d, контрольных поймано %d из %d → %s; отклонено %d, принято %d; %.0f с\n", $k + 1, count($rows), $canCaught, $canTotal,
        $canCaught === $canTotal ? 'засчитана' : 'НЕ засчитана, на повтор', $rej, $acc, $dt);
}
