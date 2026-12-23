<?php
declare(strict_types=1);
require_once __DIR__ . '/../brain/knowledge/RitaCandidateStore.php';

$args = array_slice($argv, 1); $command = $args[0] ?? 'list'; $db = null; $json = null; $id = null; $decision = null; $reason = null; $actor = null; $filter = [];
try {
foreach ($args as $arg) {
    if (str_starts_with($arg, '--db=')) $db = substr($arg, 5);
    elseif (str_starts_with($arg, '--id=')) $id = substr($arg, 5);
    elseif (str_starts_with($arg, '--status=')) $filter['status'] = substr($arg, 9);
    elseif (str_starts_with($arg, '--book=')) $filter['book'] = substr($arg, 7);
    elseif (str_starts_with($arg, '--json=')) $json = json_decode(substr($arg, 7), true, 32, JSON_THROW_ON_ERROR);
    elseif (str_starts_with($arg, '--decision=')) $decision = substr($arg, 11);
    elseif (str_starts_with($arg, '--reason=')) $reason = substr($arg, 9);
    elseif (str_starts_with($arg, '--actor=')) $actor = substr($arg, 8);
}
$db ??= dirname(__DIR__) . '/var/candidates.sqlite';
if (!is_dir(dirname($db)) && !mkdir(dirname($db), 0700, true) && !is_dir(dirname($db))) throw new RuntimeException('Не удалось создать каталог базы.');
    $store = new RitaCandidateStore(new PDO('sqlite:' . $db));
    $result = match ($command) {
        'save' => $store->save($json ?? throw new InvalidArgumentException('--json обязателен.')),
        'list' => $store->list($filter),
        'view' => $store->view($id ?? throw new InvalidArgumentException('--id обязателен.')),
        'decide' => $store->decide($id ?? throw new InvalidArgumentException('--id обязателен.'), $decision ?? throw new InvalidArgumentException('--decision обязателен.'), $reason ?? throw new InvalidArgumentException('--reason обязателен.'), $actor ?? throw new InvalidArgumentException('--actor обязателен.')),
        'package' => $store->transferPackage($id ?? throw new InvalidArgumentException('--id обязателен.')),
        'transfer' => $store->transfer($id ?? throw new InvalidArgumentException('--id обязателен.')),
        'journal' => $store->journal($id ?? ''),
        default => throw new InvalidArgumentException('Команда: save | list | view | decide | package | transfer | journal.'),
    };
    fwrite(STDOUT, json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n");
} catch (Throwable $e) { fwrite(STDERR, json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE) . "\n"); exit(1); }
