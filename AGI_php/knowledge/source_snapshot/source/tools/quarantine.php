<?php
declare(strict_types=1);
/**
 * Автоматический карантин (Rita/docs/DOUBTS.md, раздел «Карантин», D-279r): элемент, на котором проверка дала ошибку,
 * выносится из рабочей базы со всеми связями до решения владельца, а работа идёт дальше. Место сохраняется: строки
 * понятия и его связей закомментированы там же, где лежат (`-- КАРАНТИН q:…: <строка>`), загрузчик их не видит; вопрос-проба
 * переносится в пакет с файлом и номером. Пакет — Rita/kb/doubts/quarantine/<номер>.json; сомнение — строка rita_doubt в
 * Rita/kb/world/doubts/quarantine.sql (собирается из пакетов). Вернуть — --restore: строки и пробы встают на прежние места.
 *
 *   php Rita/tools/quarantine.php --auto [--dir=Rita/kb/world/<ветвь>] [--by=<исполнитель>] [--probes] [--max=6] [--repo=<папка>]
 *   php Rita/tools/quarantine.php --concept=obj:x --why="…" [--by=r]      вынести понятие со всеми строками
 *   php Rita/tools/quarantine.php --restore=q:… [--decision="…"]           вернуть на место
 *   php Rita/tools/quarantine.php --list | --groups                       пакеты | ошибки по группам (один набор правил на группу)
 */
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
// --repo=<папка> — работать в другой рабочей копии (раунд Luna вызывает из своей папки приёмки).
$repo = isset($opt['repo']) ? rtrim((string)realpath((string)$opt['repo']), '/') : dirname(__DIR__, 2);
$root = $repo . '/Rita';
$QDIR = $root . '/kb/doubts/quarantine';
$WORLD = $root . '/kb/world';
@mkdir($QDIR, 0777, true);
$rel = fn(string $p) => ltrim(substr($p, strlen($repo)), '/');
$today = date('Y-m-d');

/** Все .sql дерева картины мира, кроме файлов сомнений. */
function worldFiles(string $world): array
{
    $out = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($world, FilesystemIterator::SKIP_DOTS)) as $f)
        if ($f->getExtension() === 'sql' && !str_contains($f->getPathname(), '/doubts/')) $out[] = $f->getPathname();
    sort($out);
    return $out;
}

/**
 * Закомментировать строки-кортежи («  (…),» / «  (…);»), где встречаются все адреса $tokens (в кавычках); $files — где
 * искать. Последняя строка вставки с «;» — «;» переходит на предыдущую живую строку (с пометкой); живых не осталось —
 * заголовок вставки тоже в карантин. → [[file, line, text]]
 */
function shelve(string $qid, array $tokens, array $files): array
{
    $done = [];
    foreach ($files as $file) {
        $lines = explode("\n", (string)file_get_contents($file));
        $hit = false;
        foreach ($lines as $i => $l) {
            if (!str_starts_with($l, '  (')) continue;
            foreach ($tokens as $t) if (!str_contains($l, "'{$t}'")) continue 2;
            $lines[$i] = "-- КАРАНТИН {$qid}: {$l}";
            $done[] = [$file, $i + 1, $l];
            $hit = true;
            if (str_ends_with(rtrim($l), ';')) {
                for ($j = $i - 1; $j >= 0; $j--) {
                    $p = $lines[$j];
                    if (str_starts_with($p, '-- ')) continue;
                    if (str_starts_with($p, '  (') && str_ends_with(rtrim($p), ',')) { $lines[$j] = substr(rtrim($p), 0, -1) . ";  -- КАРАНТИН {$qid}: было ,"; break; }
                    if (preg_match('/^(REPLACE|INSERT)\b.*VALUES\s*$/i', $p)) { $lines[$j] = "-- КАРАНТИН {$qid}: {$p}"; break; }
                    break;
                }
            }
        }
        if ($hit) file_put_contents($file, implode("\n", $lines));
    }
    return $done;
}

/** Вынести вопросы-пробы с текстом $q из probes-*.json папки $dir. → [[file, index, entry]] */
function shelveProbe(string $q, string $dir): array
{
    $done = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $f) {
        if (!preg_match('/^probes(-\d+)?\.json$/', $f->getFilename())) continue;
        $list = json_decode((string)file_get_contents($f->getPathname()), true);
        if (!is_array($list)) continue;
        $keep = [];
        foreach ($list as $i => $p) { if (($p['q'] ?? '') === $q && !isset($p['todo'])) $done[] = [$f->getPathname(), $i, $p]; else $keep[] = $p; }
        if (count($keep) !== count($list)) file_put_contents($f->getPathname(), json_encode($keep, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
    }
    return $done;
}

/** Группа ошибки: её вид без конкретных адресов, чисел и слов в кавычках — по группе пишется один набор правил. */
function groupOf(string $why): string
{
    $g = preg_replace(['/(?:obj|act|prop|ev|dom|q):[a-z0-9_.\-]+/u', '/«[^»]*»/u', '/\/[^\/]*\//u', '/\d+/u', '/\([^)]*\)/u'], ['X', '«…»', '/…/', 'N', '(…)'], $why);
    return trim(mb_substr(preg_replace('/\s+/u', ' ', $g), 0, 120));
}

function newId(string $seed): string { return 'q:' . date('md') . '-' . substr(sha1($seed . microtime()), 0, 6); }

function savePackage(string $qdir, array $pkg): void
{
    file_put_contents("{$qdir}/" . str_replace(':', '-', $pkg['id']) . '.json', json_encode($pkg, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
}

/** Строки rita_doubt из открытых пакетов — Rita/kb/world/doubts/quarantine.sql. */
function writeDoubts(string $qdir, string $world): int
{
    $rows = [];
    $q = fn($s) => "'" . str_replace("'", "''", (string)$s) . "'";
    foreach (glob("{$qdir}/q-*.json") ?: [] as $f) {
        $p = json_decode((string)file_get_contents($f), true);
        if (($p['status'] ?? 'open') !== 'open') continue;
        $what = $p['concept'] ?? ($p['probe'] ?? '?');
        $n = count($p['lines'] ?? []) + count($p['probes'] ?? []);
        $rows[] = '  (' . implode(', ', [$q('d:' . $p['id']), $q($p['probe'] ?? null ? 'probe' : 'data'), $q("{$what} — в карантине: строк и вопросов {$n}"),
            $q($p['why']), $q('quarantined'), $q('Rita/kb/doubts/quarantine/' . basename($f) . ' (вернуть: php Rita/tools/quarantine.php --restore=' . $p['id'] . ')'),
            $q('недостающее правило или неверные данные — решить и вернуть или исправить'), "'open'", 'NULL', $q($p['by']), $q($p['at']), "'world:doubts/quarantine'"]) . ')';
    }
    $sql = "-- Сомнения автоматического карантина (собирается из Rita/kb/doubts/quarantine/*.json — руками не править).\n"
        . "DELETE FROM rita_doubt WHERE source = 'world:doubts/quarantine';\n"
        . ($rows ? "REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES\n" . implode(",\n", $rows) . ";\n" : '');
    @mkdir("{$world}/doubts", 0777, true);
    file_put_contents("{$world}/doubts/quarantine.sql", $sql);
    return count($rows);
}

if (isset($opt['groups'])) {
    // Накопленные ошибки по группам — разбор одним проходом: на группу — один набор правил.
    $g = [];
    foreach (glob("{$QDIR}/q-*.json") ?: [] as $f) { $p = json_decode((string)file_get_contents($f), true); if (($p['status'] ?? 'open') !== 'open') continue; $k = $p['group'] ?? groupOf($p['why']); $g[$k][] = $p['concept'] ?? '«' . ($p['probe'] ?? '?') . '»'; }
    uasort($g, fn($a, $b) => count($b) <=> count($a));
    foreach ($g as $k => $items) echo count($items), "  {$k}\n     ", implode(', ', array_slice($items, 0, 8)), count($items) > 8 ? ' …' : '', "\n";
    echo 'групп ' . count($g) . "\n";
    exit(0);
}

if (isset($opt['list'])) {
    foreach (glob("{$QDIR}/q-*.json") ?: [] as $f) { $p = json_decode((string)file_get_contents($f), true); printf("%s [%s] %s — %s (строк %d, вопросов %d)\n", $p['id'], $p['status'] ?? 'open', $p['concept'] ?? $p['probe'] ?? '?', mb_substr($p['why'], 0, 120), count($p['lines'] ?? []), count($p['probes'] ?? [])); }
    exit(0);
}

if (isset($opt['restore'])) {
    $id = (string)$opt['restore'];
    $file = "{$QDIR}/" . str_replace(':', '-', $id) . '.json';
    if (!is_file($file)) { fwrite(STDERR, "нет пакета {$id}\n"); exit(2); }
    $p = json_decode((string)file_get_contents($file), true);
    $files = array_unique(array_map(fn($l) => $repo . '/' . $l[0], $p['lines'] ?? []));
    foreach ($files as $f) {
        $t = (string)file_get_contents($f);
        $t = preg_replace('/^-- КАРАНТИН ' . preg_quote($id, '/') . ': /m', '', $t);
        $t = preg_replace('/;  -- КАРАНТИН ' . preg_quote($id, '/') . ': было ,$/m', ',', $t);
        file_put_contents($f, $t);
    }
    foreach (array_reverse($p['probes'] ?? []) as [$pf, $i, $entry]) {
        $list = json_decode((string)file_get_contents($repo . '/' . $pf), true) ?: [];
        array_splice($list, min((int)$i, count($list)), 0, [$entry]);
        file_put_contents($repo . '/' . $pf, json_encode($list, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
    }
    $p['status'] = 'restored'; $p['decision'] = (string)($opt['decision'] ?? ''); $p['restored_at'] = $today;
    savePackage($QDIR, $p);
    writeDoubts($QDIR, $WORLD);
    echo "возвращено {$id}: строк " . count($p['lines'] ?? []) . ', вопросов ' . count($p['probes'] ?? []) . "\n";
    exit(0);
}

$by = (string)($opt['by'] ?? 'r');
$shelveConcept = function (string $c, string $why, ?string $only = null, array $with = []) use ($QDIR, $WORLD, $by, $today, $rel, $repo): ?array {
    $id = newId($c . $why);
    $files = $only !== null ? [$only] : worldFiles($WORLD);
    $lines = shelve($id, array_merge([$c], $with), $files);
    if ($lines === []) return null;
    $pkg = ['id' => $id, 'concept' => $with ? "{$c} ↔ " . implode(', ', $with) : $c, 'why' => $why, 'group' => groupOf($why), 'by' => $by, 'at' => $today, 'status' => 'open',
        'lines' => array_map(fn($l) => [$rel($l[0]), $l[1], $l[2]], $lines)];
    savePackage($QDIR, $pkg);
    return $pkg;
};

if (isset($opt['concept'])) {
    $pkg = $shelveConcept((string)$opt['concept'], (string)($opt['why'] ?? 'вынесено вручную'));
    writeDoubts($QDIR, $WORLD);
    echo $pkg ? "{$pkg['id']}: {$pkg['concept']} — строк " . count($pkg['lines']) . "\n" : "строк с {$opt['concept']} не найдено\n";
    exit($pkg ? 0 : 1);
}

if (isset($opt['auto'])) {
    $dir = (string)($opt['dir'] ?? 'Rita/kb/world');
    $max = (int)($opt['max'] ?? 6);
    $made = [];
    for ($round = 1; $round <= $max; $round++) {
        $args = [$root . '/tools/world-check.php', $dir, '--json'];
        if (isset($opt['probes'])) $args[] = '--probes';
        $out = shell_exec('cd ' . escapeshellarg($repo) . ' && php -d memory_limit=3G ' . implode(' ', array_map('escapeshellarg', $args)) . ' 2>/dev/null');
        $r = json_decode((string)$out, true);
        if (!is_array($r)) { fwrite(STDERR, "world-check не дал JSON\n"); exit(2); }
        // Тормозящие вопросы — как неверные: в карантин с замером (D-282r).
        foreach ($r['probe_slow'] ?? [] as $s) $r['probe_fails'][] = "«{$s['q']}» → медленно: {$s['ms']} мс";
        if ($r['errors'] === [] && $r['probe_fails'] === []) { echo "чисто после круга {$round}; в карантин: " . count($made) . "\n"; break; }
        $before = count($made);
        foreach ($r['errors'] as $e) {
            // «… нет понятия X», «нет события X», «нет участника X» — связи к несуществующему: в карантин строки с X.
            if (preg_match("/нет (?:понятия|события|участника|действия) ((?:obj|act|prop|ev|dom):[a-z0-9_.]+)/", $e, $m)) { if ($p = $shelveConcept($m[1], $e)) $made[] = $p; continue; }
            // «X: создано в нескольких файлах (a, b)» — строки X во втором файле.
            if (preg_match('/^((?:obj|act|prop):[a-z0-9_]+): (?:создано|определено) в нескольких (?:файлах|местах) \(([^)]*)\)/u', $e, $m)) {
                $fs = array_map('trim', explode(',', $m[2])); $last = end($fs);
                if (is_file($repo . '/' . $last) && ($p = $shelveConcept($m[1], $e, $repo . '/' . $last))) $made[] = $p;
                continue;
            }
            // Прочее об адресе («X: нет пути до мира», «X: нет сути»…) — понятие целиком со связями.
            if (preg_match('/^((?:obj|act|prop|ev):[a-z0-9_]+)\b/', $e, $m) && ($p = $shelveConcept($m[1], $e))) { $made[] = $p; continue; }
            fwrite(STDERR, "  не разобрано (нужно правило карантина): {$e}\n");
        }
        foreach ($r['probe_fails'] as $f) {
            if (!preg_match('/^«(.*?)» → /u', $f, $m)) continue;
            $pr = shelveProbe($m[1], $repo . '/' . $dir);
            if ($pr === []) continue;
            $id = newId($m[1]);
            $pkg = ['id' => $id, 'probe' => $m[1], 'why' => $f, 'group' => groupOf($f), 'by' => $by, 'at' => $today, 'status' => 'open', 'lines' => [],
                'probes' => array_map(fn($x) => [$rel($x[0]), $x[1], $x[2]], $pr)];
            savePackage($QDIR, $pkg);
            $made[] = $pkg;
        }
        if (count($made) === $before) { echo "круг {$round}: ошибки остались, но ничего не вынесено — нужны правила карантина\n"; exit(1); }
        echo "круг {$round}: в карантин " . (count($made) - $before) . "\n";
    }
    $n = writeDoubts($QDIR, $WORLD);
    foreach ($made as $p) echo "  {$p['id']}: " . ($p['concept'] ?? '«' . ($p['probe'] ?? '?') . '»') . ' — ' . mb_substr($p['why'], 0, 140) . "\n";
    echo "открытых пакетов в базе сомнений: {$n}\n";
    exit(0);
}
fwrite(STDERR, "нужен --auto, --concept, --restore или --list\n");
exit(2);
