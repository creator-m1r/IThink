<?php
declare(strict_types=1);

/**
 * Малый self-contained кодек для graph-review тестов.
 * Это не модель: 256 байтовых токенов, три ChatML special и ноль merges.
 */
function graphReviewFixture(string $dir): array
{
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) throw new RuntimeException('fixture directory');
    $model = $dir . '/graph-review-model.sqlite';
    $rules = $dir . '/graph-review-rules.sqlite';
    $db = new PDO('sqlite:' . $model);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('CREATE TABLE ux_model (name TEXT, arch TEXT, license TEXT, source TEXT)');
    $db->exec("INSERT INTO ux_model VALUES ('graph-review-byte-fixture','fixture','MIT','graph-review-fixture.php')");
    $db->exec('CREATE TABLE ux_config (k TEXT, v TEXT)');
    $db->exec("INSERT INTO ux_config VALUES ('model_type','\"byte-fixture\"')");
    $db->exec('CREATE TABLE ux_token (id INTEGER PRIMARY KEY, piece TEXT, bytes_hex TEXT, text TEXT, is_special INTEGER)');
    $put = $db->prepare('INSERT INTO ux_token VALUES (?,?,?,?,?)');
    for ($i = 0; $i < 256; $i++) {
        $ch = mb_chr(0xE000 + $i, 'UTF-8');
        $put->execute([$i, $ch, sprintf('%02x', $i), null, 0]);
    }
    $specials = ['<|im_start|>', '<|im_end|>', '<|endoftext|>'];
    foreach ($specials as $n => $special) $put->execute([256 + $n, $special, 'special', $special, 1]);
    $db->exec('CREATE TABLE ux_merge (rank INTEGER PRIMARY KEY, pair TEXT)');
    foreach ([
        'ux_special' => 'id INTEGER PRIMARY KEY, content TEXT',
        'ux_alphabet' => 'char TEXT, byte INTEGER',
        'ux_pretok' => 'step INTEGER, pattern TEXT',
        'ux_normalizer' => 'id INTEGER PRIMARY KEY, name TEXT',
        'ux_chat' => 'id INTEGER PRIMARY KEY, name TEXT, value TEXT',
    ] as $table => $columns) $db->exec("CREATE TABLE $table ($columns)");
    $st = $db->prepare('INSERT INTO ux_special VALUES (?,?)');
    foreach ($specials as $n => $special) $st->execute([256 + $n, $special]);
    $st = $db->prepare('INSERT INTO ux_alphabet VALUES (?,?)');
    for ($i = 0; $i < 256; $i++) $st->execute([mb_chr(0xE000 + $i, 'UTF-8'), $i]);
    $db->exec("INSERT INTO ux_pretok VALUES (0,'.')");
    $db->exec("INSERT INTO ux_normalizer VALUES (1,'NFC')");
    $chat = [
        'turn_start' => '<|im_start|>', 'role_sep' => "\n", 'turn_end' => '<|im_end|>' . "\n",
        'role_system' => 'system', 'role_user' => 'user', 'role_assistant' => 'assistant',
        'system_default' => 'You are a test assistant.',
    ];
    $st = $db->prepare('INSERT INTO ux_chat VALUES (?,?,?)');
    $chatId = 1;
    foreach ($chat as $name => $value) $st->execute([$chatId++, $name, $value]);
    $db = null;

    $db = new PDO('sqlite:' . $rules);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('CREATE TABLE rl_rule (id INTEGER PRIMARY KEY, code TEXT, layer INTEGER, ord INTEGER, kind TEXT, rule TEXT, source TEXT, evidence TEXT, confidence REAL, data TEXT)');
    $db->exec('CREATE TABLE rl_abbrev (id INTEGER PRIMARY KEY, lang TEXT, form TEXT, note TEXT)');
    $db->exec('CREATE TABLE rl_script (id INTEGER PRIMARY KEY, code TEXT, name TEXT, word_rule TEXT, sentence_rule TEXT, note TEXT)');
    $db->exec('CREATE TABLE rl_affix (id INTEGER PRIMARY KEY, lang TEXT, form TEXT, kind TEXT, note TEXT)');
    $rulesRows = [
        ['norm.nfc', ['form' => 'NFC']],
        ['sentence.terminal', ['marks' => ['.', '!', '?']]],
        ['sentence.closers', ['chars' => [')', ']', '"']]],
        ['word.space', ['separator' => 'space']],
        ['word.internal', ['chars' => ['-', "'"]]],
        ['word.number', ['separators' => ['.', ','], 'signs' => ['+', '-']]],
        ['word.punct', ['closers_chars' => [')', ']', '"'], 'openers_chars' => ['(', '[', '"']]],
        ['word.cjk', ['scripts' => []]],
        ['sign.utf8', ['encoding' => 'UTF-8', 'bytes' => 256]],
        ['special.atomic', ['count' => 3, 'longest_first' => true]],
        ['boundary.special', ['order' => ['special', 'boundary']]],
        ['boundary.regex', ['pattern' => '.']],
        ['boundary.word', ['lead' => 'one_non_letter', 'core' => 'letters']],
        ['boundary.digit', ['single' => true]],
        ['boundary.punct', ['series' => true]],
        ['alphabet.byte_level', ['bytes' => 256]],
        ['merge.order', ['by' => 'rank']],
        ['token.lookup', ['source' => 'ux_token']],
        ['token.bytes', ['hex' => true]],
        ['part.tree', ['node' => 'merge']],
        ['connect.contains', ['depth' => true]],
        ['connect.next', ['neighbor' => true]],
        ['text.any', ['input' => 'utf8']],
        ['text.gaps', ['report' => true]],
    ];
    $st = $db->prepare('INSERT INTO rl_rule VALUES (?,?,?,?,?,?,?,?,?,?)');
    foreach ($rulesRows as $id => [$code, $data]) {
        $st->execute([$id + 1, $code, 'graph-review', $id, 'fixture', 'static test rule',
            'graph-review-fixture.php', 'byte dictionary and deterministic layer fixture', 1.0, json_encode($data)]);
    }
    $db = null;
    return ['model' => $model, 'rules' => $rules, 'chat' => $chat, 'specials' => $specials];
}

if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    $out = '';
    foreach (array_slice($argv, 1) as $arg) if (str_starts_with($arg, '--out=')) $out = substr($arg, 6);
    if ($out === '') { fwrite(STDERR, "--out required\n"); exit(2); }
    echo json_encode(graphReviewFixture($out), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
}
