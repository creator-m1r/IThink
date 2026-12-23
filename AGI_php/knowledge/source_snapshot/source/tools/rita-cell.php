<?php
declare(strict_types=1);

/**
 * Режим редактирования в терминале (Rita/docs/15-TRACE.md, раздел 6): нашли в следе ячейку с ошибкой — исправили —
 * перезапустили ответы, которые её читали.
 *
 *   php Rita/tools/rita-cell.php show 'rita_relation:obj:table|has_part|obj:leg'   — строка, кто её читал, где в SQL-ветке
 *   php Rita/tools/rita-cell.php edit '<адрес>' qty=3 --reason="у этого стола три ножки" [--replay]
 *   php Rita/tools/rita-cell.php undo <rev> [--replay]                             — отменить правку новой записью журнала
 *   php Rita/tools/rita-cell.php replay <сеанс> <реплика>                            — повторить ответ на текущей памяти
 *   php Rita/tools/rita-cell.php log ['<адрес>']                                    — журнал правок
 *   --db=<путь к SQLite> (по умолчанию память мозга); --author=<кто> (по умолчанию cli); --time=ЧЧ:ММ для повтора
 *
 * Значение поля: целое — числом, null — словом null, остальное — строкой. Вывод — JSON.
 * Правка и отмена сразу выгружаются в Rita/memory/<машина>/40-edits.sql (D-240q) — переживают развёртывание.
 */
require_once dirname(__DIR__) . '/brain/core/RitaCell.php';
require_once dirname(__DIR__) . '/brain/infra/RitaSync.php';

$opt = ['db' => null, 'author' => 'cli', 'reason' => '', 'replay' => false, 'time' => '14:00'];
$args = [];
foreach (array_slice($argv, 1) as $a) {
    if (str_starts_with($a, '--db=')) $opt['db'] = substr($a, 5);
    elseif (str_starts_with($a, '--author=')) $opt['author'] = substr($a, 9);
    elseif (str_starts_with($a, '--reason=')) $opt['reason'] = substr($a, 9);
    elseif (str_starts_with($a, '--time=')) $opt['time'] = substr($a, 7);
    elseif ($a === '--replay') $opt['replay'] = true;
    else $args[] = $a;
}
$cmd = array_shift($args) ?? '';
$mem = RitaMemory::open($opt['db']);
$mem->deploy();
$cell = new RitaCell($mem);
$say = static function (array $out): never { echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), "\n"; exit(0); };
// Выгрузка памяти машины (Rita/memory/<машина>/, D-240q): правка и отмена сразу ложатся в 40-edits.sql.
$export = static function () use ($mem): string {
    $sync = new RitaSync($mem);
    $sync->export();
    return $sync->dir() . '/40-edits.sql';
};
$replayAll = static function (array $readers) use ($cell, $opt): array {
    $done = [];
    foreach ($readers as $r) $done[] = $cell->replay($r['session'], $r['turn'], $opt['time']);
    return array_map(static fn($x) => array_diff_key($x, ['trace' => 1]), $done);
};

try {
    switch ($cmd) {
        case 'show':
            $address = $args[0] ?? '';
            $c = $cell->resolve($address);
            $say(['address' => $address, 'table' => $c['table'], 'key' => $c['key'], 'row' => $c['row'],
                'readers' => $cell->readers($address), 'sources' => $cell->sources($address)]);
        case 'edit':
            $address = array_shift($args) ?? '';
            $set = [];
            foreach ($args as $pair) {
                if (!preg_match('/^([a-z_][a-z0-9_]*)=(.*)$/s', $pair, $m)) throw new InvalidArgumentException("«{$pair}» — ожидалось поле=значение.");
                $set[$m[1]] = $m[2] === 'null' ? null : (preg_match('/^-?[0-9]{1,16}$/', $m[2]) ? (int)$m[2] : $m[2]);
            }
            $readers = $cell->readers($address);
            $r = $cell->edit($address, $set, $opt['author'], $opt['reason']);
            $r['sources'] = $cell->sources($address);
            $r['exported'] = $export();                         // правка — в выгрузку памяти: переживёт развёртывание
            if ($opt['replay']) $r['replay'] = $replayAll($readers);
            $say($r);
        case 'undo':
            $rev = $args[0] ?? '';
            $address = (string)($mem->value('SELECT address FROM rita_change WHERE rev = ? LIMIT 1', [$rev]) ?? '');
            $readers = $address !== '' ? $cell->readers($address) : [];
            $r = $cell->undo($rev, $opt['author']);
            $r['exported'] = $export();
            if ($opt['replay']) $r['replay'] = $replayAll($readers);
            $say($r);
        case 'replay':
            $say($cell->replay($args[0] ?? '', (int)($args[1] ?? 0), $opt['time']));
        case 'log':
            $where = isset($args[0]) ? ' WHERE address = ?' : '';
            $say(['changes' => $mem->rows("SELECT rev, n, address, field, before_v, after_v, author, reason, at, undo_of FROM rita_change{$where} ORDER BY rev, n", isset($args[0]) ? [$args[0]] : [])]);
        default:
            fwrite(STDERR, "команды: show, edit, undo, replay, log (php Rita/tools/rita-cell.php — описание в начале файла)\n");
            exit(1);
    }
} catch (InvalidArgumentException $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(2);
}
