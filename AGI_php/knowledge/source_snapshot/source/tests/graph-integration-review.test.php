<?php
declare(strict_types=1);

/**
 * Независимая приёмка graph/morph-luna без внешней модели.
 *
 * Тест намеренно строит маленькие SQLite-фикстуры в собственной папке.
 * При запуске оставляет только report.json; рабочая копия удаляется.
 */

$root = dirname(__DIR__, 2);
$reportDir = $root . '/Rita/var/graph/luna-review-tests';
$runDir = $reportDir . '/run-' . getmypid() . '-' . bin2hex(random_bytes(4));
if (!is_dir($runDir) && !mkdir($runDir, 0775, true)) {
    throw new RuntimeException('cannot create review fixture directory');
}
if (!is_dir($reportDir) && !mkdir($reportDir, 0775, true)) {
    throw new RuntimeException('cannot create review report directory');
}

$results = [];
$failures = [];
$check = static function (bool $ok, string $name, mixed $detail = null) use (&$results, &$failures): void {
    $results[] = ['name' => $name, 'ok' => $ok, 'detail' => $detail];
    if (!$ok) $failures[] = $name . ($detail === null ? '' : ': ' . (is_scalar($detail) ? (string)$detail : json_encode($detail, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)));
};
$throws = static function (callable $fn): ?Throwable {
    try { $fn(); } catch (Throwable $e) { return $e; }
    return null;
};
$json = static fn(mixed $v): string => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

require_once $root . '/Rita/tools/graph/validation.php';
require_once $root . '/Rita/tools/graph/process.php';
require_once $root . '/Rita/tools/graph/morph-luna-product.php';
require_once $root . '/Rita/tools/graph/morph-luna-interpreter.php';
    require_once $root . '/Rita/tools/graph/deterministic.php';
    require_once __DIR__ . '/graph-review-fixture.php';

try {
    $memoryProbe = static function (string $file) use ($root): array {
        $code = '$before=ini_get("memory_limit"); require ' . var_export($root . '/Rita/tools/graph/' . $file, true)
            . '; echo json_encode([$before,ini_get("memory_limit")]);';
        $p = proc_open([PHP_BINARY, '-r', $code], [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes, $root);
        if (!is_resource($p)) throw new RuntimeException('memory probe spawn');
        fclose($pipes[0]); $out = stream_get_contents($pipes[1]); $err = stream_get_contents($pipes[2]);
        fclose($pipes[1]); fclose($pipes[2]);
        return [proc_close($p), json_decode((string)$out, true), (string)$err];
    };
    foreach (['deterministic.php', 'corpus.php', 'recover.php'] as $library) {
        [$status, $limits] = $memoryProbe($library);
        $check($status === 0 && is_array($limits) && $limits[0] === $limits[1], 'library require preserves memory_limit: ' . $library);
    }
    $tree = ['kind' => 'merge', 'rank' => 1, 'piece' => 'root', 'children' => [
        ['kind' => 'merge', 'rank' => 2, 'piece' => 'left', 'children' => [
            ['kind' => 'byte', 'piece' => 'a'], ['kind' => 'byte', 'piece' => 'b'],
        ]],
        ['kind' => 'merge', 'rank' => 3, 'piece' => 'right', 'children' => [
            ['kind' => 'byte', 'piece' => 'c'], ['kind' => 'byte', 'piece' => 'd'],
        ]],
    ]];
    $refs = [];
    $collector = static function (string $from, string $to) use (&$refs): void { $refs[] = [$from, $to]; };
    addPartLinks($collector, 't0', $tree, 0, 0);
    addPartLinks($collector, 't1', $tree, 1, 0);
    $toRefs = array_column($refs, 1);
    $check(count($toRefs) === count(array_unique($toRefs)), 'merge-tree node references are unique across adjacent tokens');

    foreach ([['ids associative', ['x' => 1]], ['ids float', [1.0]], ['ids string', ['1']], ['ids negative', [-1]]] as [$name, $value]) {
        $check($throws(static fn() => gvIds($value)) instanceof InvalidArgumentException, 'rejects ' . $name);
    }
    $check(gvIds([0, 3, 9]) === [0, 3, 9], 'accepts strict list<int>');
    $check(($throws(static fn() => gvIdentity(null))?->getMessage()) === 'identity_unavailable', 'rejects unavailable identity');
    $fingerprint = str_repeat('a', 64);
    $check(gvIdentity($fingerprint)['fingerprint'] === $fingerprint, 'accepts canonical identity');
    foreach ([null, ['verification' => 'pending', 'source' => 'x'], ['verification' => 'verified', 'source' => '']] as $evidence) {
        $check($throws(static fn() => gvEvidence($evidence)) instanceof InvalidArgumentException, 'rejects unverified or source-less evidence');
    }
    $check(gvEvidence(['verification' => 'verified', 'source' => 'fixture'])['source'] === 'fixture', 'accepts verified evidence with source');

    [$code, $stdout, $stderr] = gpRun([PHP_BINARY, '-r', 'fwrite(STDOUT, "ok"); fwrite(STDERR, "err");']);
    $check($code === 0 && $stdout === 'ok' && $stderr === 'err', 'process uses direct argv and captures both streams');
    [$code] = gpRun([PHP_BINARY, '-r', 'usleep(300000);'], '', 0.05, 1024);
    $check($code === 124, 'process timeout terminates child');
    [$code] = gpRun([PHP_BINARY, '-r', 'pcntl_signal(SIGTERM, function (): void {}); while (true) { pcntl_signal_dispatch(); usleep(10000); }'], '', 0.05, 1024);
    $check($code === 124, 'process kills SIGTERM-resistant child by deadline');
    [$code, $stdout, $stderr] = gpRun([PHP_BINARY, '-r', 'fwrite(STDOUT, "o"); fwrite(STDERR, "e"); exit(7);']);
    $check($code === 7 && $stdout === 'o' && $stderr === 'e', 'process preserves ordinary exit code 7');
    [$code, $stdout, $stderr] = gpRun([PHP_BINARY, '-r', 'fwrite(STDOUT, str_repeat("o", 300)); fwrite(STDERR, str_repeat("e", 300));'], '', 5, 64);
    $check($code === 125 && strlen($stdout) <= 64 && strlen(str_replace('output_limit: ', '', $stderr)) <= 64, 'process enforces both output limits');

    $fixture = graphReviewFixture($runDir . '/fixture');
    $modelPath = $fixture['model'];
    $rulesPath = $fixture['rules'];
    $productPath = $runDir . '/product.sqlite';
    [$codec, $rules, $morph] = dpLoad(['db' => $modelPath, 'rules' => $rulesPath]);
    $check($throws(static fn() => tkDecode([999], $codec)) instanceof Throwable, 'tkDecode rejects unknown token ID');
    $check($throws(static fn() => tkTokens([999], $codec)) instanceof Throwable, 'tkTokens rejects unknown token ID');
    $question = 'What is A?';
    $prompt = tkChat('', $question, $codec);
    $inputIds = tkEncode($prompt, $codec);
    $answers = $runDir . '/answers.ndjson';
    $identity = ['fingerprint' => $fingerprint];
    $answerRecord = ['identity' => $identity, 'input_ids' => $inputIds, 'output_ids' => [66],
        'evidence' => ['verification' => 'verified', 'source' => 'fixture-answer']];
    file_put_contents($answers, $json($answerRecord) . "\n");
    $first = mlpImport($modelPath, null, $rulesPath, $answers, $productPath);
    $db = new PDO('sqlite:' . $productPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    foreach (['mlp_token', 'mlp_merge', 'mlp_evidence', 'mlp_checksum', 'ux_token', 'rl_rule'] as $table) {
        $check((int)$db->query("SELECT count(*) FROM sqlite_master WHERE type='table' AND name=" . $db->quote($table))->fetchColumn() === 1, 'product has required table ' . $table);
    }
    $check((int)$db->query('SELECT count(*) FROM mlp_token')->fetchColumn() === 259, 'product imports complete byte and special token rows');
    $before = hash_file('sha256', $productPath);
    mlpImport($modelPath, null, $rulesPath, $answers, $productPath);
    $check((int)$db->query('SELECT count(*) FROM mlp_evidence')->fetchColumn() === 1, 're-import is idempotent for evidence');
    $check(hash_file('sha256', $productPath) !== false, 'product remains readable after idempotent import');

    $error = $throws(static fn() => mlpStoreEvidence($db, ['identity' => $identity, 'input_ids' => $inputIds, 'output_ids' => [65],
        'evidence' => ['verification' => 'verified', 'source' => 'conflict']], 'conflict-source'));
    $check($error?->getMessage() === 'conflicting_replay', 'conflicting replay is rejected');
    $check((int)$db->query('SELECT count(*) FROM mlp_evidence')->fetchColumn() === 1, 'conflict rolls back without data loss');
    $replay = mliReplay(mliOpen($productPath), $inputIds, $identity);
    $check($replay['hit'] === true && $replay['output_ids'] === [66] && $replay['evidence']['source'] === 'fixture-answer', 'indexed replay returns verified evidence');
    $miss = mliReplay(mliOpen($productPath), array_reverse($inputIds), $identity);
    $check($miss['hit'] === false && $miss['route'] === 'needs_inference' && ($miss['miss']['code'] ?? '') === 'exact_replay_miss', 'missing replay is explicit miss');
    $db->exec("UPDATE mlp_evidence SET detail_json='" . str_replace("'", "''", $json(['verification' => 'pending', 'source' => 'tampered'])) . "'");
    $check($throws(static fn() => mliReplay(mliOpen($productPath), $inputIds, $identity)) instanceof InvalidArgumentException, 'unverified replay evidence cannot be served');
    $db = null;

    $cli = $root . '/Rita/tools/graph/bench-luna-cli.php';
    $run = static function (array $args) use ($cli, $root): array {
        $p = proc_open([PHP_BINARY, $cli, ...$args], [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes, $root);
        if (!is_resource($p)) throw new RuntimeException('cannot spawn CLI');
        fclose($pipes[0]); $out = stream_get_contents($pipes[1]); $err = stream_get_contents($pipes[2]);
        fclose($pipes[1]); fclose($pipes[2]);
        return [proc_close($p), (string)$out, (string)$err];
    };
    $runTool = static function (string $tool, array $args) use ($root): array {
        $p = proc_open([PHP_BINARY, $tool, ...$args], [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $pipes, $root);
        if (!is_resource($p)) throw new RuntimeException('cannot spawn tool');
        fclose($pipes[0]); $out = stream_get_contents($pipes[1]); $err = stream_get_contents($pipes[2]);
        fclose($pipes[1]); fclose($pipes[2]);
        return [proc_close($p), (string)$out, (string)$err];
    };
    [$status, $out] = $run(['prepare', '--out=' . $runDir . '/cli-product.sqlite', '--model-db=' . $modelPath,
        '--rules=' . $rulesPath, '--replay=' . $answers, '--identity=' . $fingerprint]);
    $payload = json_decode($out, true);
    $check($status === 0 && ($payload['schema'] ?? '') === 'bench-luna-product/2' && is_file($runDir . '/cli-product.sqlite'),
        'CLI prepare emits product/2 and writes product', ['status' => $status, 'stdout' => $out]);
    [$status, $out] = $run(['ask', '--db=' . $runDir . '/cli-product.sqlite', '--text=' . $question,
        '--identity=' . $fingerprint, '--no-inference']);
    $answer = json_decode($out, true);
    $check($status === 0 && ($answer['route'] ?? '') === 'exact_replay'
        && ($answer['answer_text'] ?? null) === 'B' && ($answer['answer_verified'] ?? false) === true,
        'CLI ask no-inference serves exact replay with answer_text', ['status' => $status, 'stdout' => $out]);
    $ask = ['ask', '--db=' . $runDir . '/cli-product.sqlite', '--no-inference'];
    [$status, $out] = $run([...$ask, '--text=17 * 23 =?']);
    $derived = json_decode($out, true);
    [$repeatStatus, $repeatOut] = $run([...$ask, '--text=17 * 23 =?']);
    $repeat = json_decode($repeatOut, true);
    $check($status === 0 && ($derived['route'] ?? '') === 'sql_rule'
        && ($derived['answer_text'] ?? null) === '391' && ($derived['output_ids'] ?? null) === tkEncode('391', $codec)
        && ($derived['answer_verified'] ?? false) === true
        && ($derived['answer_verification_scope'] ?? '') === 'integer_rule_only'
        && ($derived['model_call_required'] ?? null) === false && ($derived['model_call_performed'] ?? null) === false
        && ($derived['cache']['hit'] ?? null) === false, 'new arithmetic answer derived without model or cache');
    $check($repeatStatus === 0 && isset($derived['logic']['logic_sha256'])
        && $derived['logic']['logic_sha256'] === ($repeat['logic']['logic_sha256'] ?? null)
        && $derived['output_ids'] === ($repeat['output_ids'] ?? null), 'same input gives identical full output IDs and logic hash');
    if (isset($derived['logic']['run'])) {
        [$traceStatus, $traceOut] = $run(['logic-trace', '--db=' . $runDir . '/cli-product.sqlite',
            '--run=' . $derived['logic']['run'], '--json']);
        $trace = json_decode($traceOut, true);
        $decisions = array_values(array_filter($trace['results'] ?? [], static fn(array $row): bool => $row['kind'] === 'ask_decision'));
        $check($traceStatus === 0 && ($decisions[0]['value']['decision']['output_ids'] ?? null) === $derived['output_ids'],
            'SQL trace stores the derived full output IDs');
    } else $check(false, 'SQL trace stores the derived full output IDs');
    foreach ([
        ['1 / 0 =', [], 'division_by_zero'],
        ['3 / 2 =', [], 'non_integer_result'],
        ['1000001 + 1 =', [], 'operand_out_of_range'],
        ['17 * 23 =?', ['--history=[{"role":"user","content":"Do not multiply"},{"role":"assistant","content":"I will not multiply."}]'], 'history_not_supported'],
    ] as [$questionText, $extra, $gap]) {
        [$status, $out] = $run([...$ask, '--text=' . $questionText, ...$extra]);
        $blocked = json_decode($out, true);
        $check($status === 3 && ($blocked['route'] ?? '') === 'needs_inference'
            && ($blocked['logic']['decision']['code'] ?? '') === $gap, 'SQL rule refuses ' . $gap);
    }
    $changedHistory = '[{"role":"user","content":"Other"},{"role":"assistant","content":"Reply"}]';
    [$status, $out] = $run(['ask', '--db=' . $runDir . '/cli-product.sqlite', '--text=' . $question,
        '--identity=' . $fingerprint, '--history=' . $changedHistory, '--no-inference']);
    $missAnswer = json_decode($out, true);
    $check($status !== 0 && ($missAnswer['route'] ?? '') === 'needs_inference'
        && array_key_exists('answer_text', $missAnswer) && $missAnswer['answer_text'] === null
        && array_key_exists('output_ids', $missAnswer) && $missAnswer['output_ids'] === null
        && ($missAnswer['model_call_required'] ?? false) === true,
        'CLI ask no-inference misses changed history without inference', ['status' => $status, 'stdout' => $out]);
    if (array_key_exists('model_call_performed', $missAnswer)) {
        $check($missAnswer['model_call_performed'] === false, 'CLI miss reports model_call_performed=false');
    }
    if (array_key_exists('inference_allowed', $missAnswer)) {
        $check($missAnswer['inference_allowed'] === false, 'CLI --no-inference reports inference_allowed=false');
    }
    $literalQuestion = 'literal <|im_start|> marker';
    [$status, $out] = $run(['ask', '--db=' . $runDir . '/cli-product.sqlite', '--text=' . $literalQuestion,
        '--identity=' . $fingerprint, '--history=' . $changedHistory, '--no-inference']);
    $literalAnswer = json_decode($out, true);
    $check($status === 3 && ($literalAnswer['route'] ?? '') === 'needs_inference'
        && array_key_exists('answer_text', $literalAnswer) && $literalAnswer['answer_text'] === null
        && ($literalAnswer['question_text'] ?? '') === $literalQuestion
        && str_contains((string)($literalAnswer['input_text'] ?? ''), $literalQuestion),
        'history SQL assembly preserves literal ChatML marker in question');
    [$status] = $run(['ask', '--db=' . $runDir . '/cli-product.sqlite', '--text=' . $question,
        '--identity=' . str_repeat('b', 64), '--no-inference']);
    $check($status !== 0, 'CLI ask refuses changed identity');
    $cliDb = new PDO('sqlite:' . $runDir . '/cli-product.sqlite');
    $cliDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    mlpStoreEvidence($cliDb, ['identity' => $identity, 'input_ids' => tkEncode(tkChat('', '17 * 23 =?', $codec), $codec),
        'output_ids' => [66], 'evidence' => ['verification' => 'verified', 'source' => 'fixture-model-output']], 'fixture');
    [$status, $out] = $run([...$ask, '--text=17 * 23 =?']);
    $preferred = json_decode($out, true);
    $check($status === 0 && ($preferred['route'] ?? '') === 'exact_replay'
        && ($preferred['output_ids'] ?? null) === [66]
        && ($preferred['logic']['decision']['status'] ?? '') === 'skipped', 'exact model replay takes precedence over rule answer');
    $cliDb->exec('UPDATE dl_rule SET enabled=0');
    [$status, $out] = $run([...$ask, '--text=4 + 4 =']);
    $disabled = json_decode($out, true);
    $check($status === 3 && ($disabled['logic']['decision']['code'] ?? '') === 'no_enabled_rule', 'SQLite can disable rule without PHP edits');
    $cliDb->exec("UPDATE mlp_evidence SET detail_json='" . str_replace("'", "''", $json(['verification' => 'pending', 'source' => 'corrupted'])) . "'");
    [$status, $out] = $run(['ask', '--db=' . $runDir . '/cli-product.sqlite', '--text=' . $question,
        '--identity=' . $fingerprint, '--no-inference']);
    $check($status !== 0 && !str_contains($out, '"route":"exact_replay"'), 'CLI refuses corrupted evidence');
    $cliDb = null;

    $tokenStream = $runDir . '/training-stream.jsonl';
    $expectedText = "A B.\n";
    $streamIds = tkEncode($expectedText, $codec);
    $records = [
        ['id' => 'sample-1', 'ids' => $streamIds, 'source_sha256' => hash('sha256', $expectedText)],
        ['id' => 'bad', 'ids' => [999]],
        ['id' => 'mismatch', 'ids' => $streamIds, 'source_sha256' => str_repeat('0', 64)],
        ['id' => 'binary', 'ids' => [255]],
    ];
    file_put_contents($tokenStream, implode("\n", array_map($json, $records)) . "\n");
    $recover = $root . '/Rita/tools/graph/recover.php';
    $recoverArgs = ['--db=' . $modelPath, '--token-stream=' . $tokenStream];
    [$streamStatus, $streamOut] = $runTool($recover, $recoverArgs);
    [$repeatStreamStatus, $repeatStreamOut] = $runTool($recover, $recoverArgs);
    $decodedRows = array_map(static fn(string $line) => json_decode($line, true), explode("\n", trim($streamOut)));
    $check($streamStatus === 2 && $repeatStreamStatus === 2 && $streamOut === $repeatStreamOut
        && array_column($decodedRows, 'status') === ['decoded', 'invalid_record', 'source_mismatch', 'decoded'],
        'token stream is deterministic; bad rows do not suppress following records');
    $check(($decodedRows[0]['text'] ?? null) === $expectedText && ($decodedRows[0]['source_bytes_match'] ?? null) === true
        && ($decodedRows[0]['training_membership_verified'] ?? null) === false,
        'training stream verifies exact source bytes, not dataset membership');
    $check(($decodedRows[3]['utf8'] ?? null) === false && ($decodedRows[3]['bytes_hex'] ?? null) === 'ff',
        'training stream preserves bytes that are not valid UTF-8');

    $corpusPath = $runDir . '/corpus.txt';
    $corpusDb = $runDir . '/corpus.sqlite';
    file_put_contents($corpusPath, "A B.\n");
    [$status, $out] = $runTool($root . '/Rita/tools/graph/corpus.php', ['--build', '--db=' . $modelPath, '--rules=' . $rulesPath,
        '--corpus=' . $corpusPath, '--out=' . $corpusDb]);
    $firstCorpus = json_decode($out, true);
    [$status2, $out2] = $runTool($root . '/Rita/tools/graph/corpus.php', ['--build', '--db=' . $modelPath, '--rules=' . $rulesPath,
        '--corpus=' . $corpusPath, '--out=' . $corpusDb]);
    $check(is_file($corpusDb), 'corpus build creates explicit fixture database');
    $corpusInspect = new PDO('sqlite:' . $corpusDb);
    $docCount = (int)$corpusInspect->query('SELECT count(*) FROM cp_document')->fetchColumn();
    $check($status === 0 && $status2 === 0 && $docCount === 1 && ($firstCorpus['stats']['documents'] ?? 0) === 1,
        'corpus repeated build is idempotent', ['first' => $firstCorpus, 'second' => $out2]);
    [$status, $out] = $runTool($root . '/Rita/tools/graph/corpus.php', ['--check', '--db=' . $modelPath, '--corpus=' . $corpusDb]);
    $check($status === 0 && (($corpusCheck = json_decode($out, true))['ok'] ?? false) === true, 'corpus decode check passes before corruption');
    $corpusInspect->exec("UPDATE cp_fragment SET normalized_text='corrupt-normalized'");
    [$status] = $runTool($root . '/Rita/tools/graph/corpus.php', ['--check', '--db=' . $modelPath, '--corpus=' . $corpusDb]);
    $check($status !== 0, 'corpus check rejects normalized text corruption');
    $corpusInspect->exec("UPDATE cp_fragment SET normalized_text=source_text, source_text='corrupt-source'");
    [$status] = $runTool($root . '/Rita/tools/graph/corpus.php', ['--check', '--db=' . $modelPath, '--corpus=' . $corpusDb]);
    $check($status !== 0, 'corpus check rejects source-to-fragment relation corruption');
    $orphanDb = $runDir . '/corpus-orphan.sqlite';
    $runTool($root . '/Rita/tools/graph/corpus.php', ['--build', '--db=' . $modelPath, '--rules=' . $rulesPath,
        '--corpus=' . $corpusPath, '--out=' . $orphanDb]);
    $orphan = new PDO('sqlite:' . $orphanDb);
    $orphan->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $orphan->exec('PRAGMA foreign_keys=OFF');
    $orphan->exec("INSERT INTO cp_token(fragment_id,seq,token_id,piece,bytes_hex,special) VALUES(999,0,0,'A','41',0)");
    [$status] = $runTool($root . '/Rita/tools/graph/corpus.php', ['--check', '--db=' . $modelPath, '--corpus=' . $orphanDb]);
    $check($status !== 0, 'corpus check rejects orphan token rows');
    $nfdText = "Первый абзац: \u{0435}\u{0308}жик.\n\nВторой абзац: \u{0435}\u{0308}жик и ещё слово.\n";
    $nfdPath = $runDir . '/nfd-corpus.txt';
    $nfdMorph = $runDir . '/nfd-morph.sqlite';
    file_put_contents($nfdPath, $nfdText);
    [$status, $nfdOut] = $runTool($root . '/Rita/tools/graph/morphcache.php', ['--build',
        '--db=' . $modelPath, '--rules=' . $rulesPath, '--corpus=' . $nfdPath, '--out=' . $nfdMorph]);
    $nfdDb = is_file($nfdMorph) ? new PDO('sqlite:' . $nfdMorph) : null;
    $nfdRows = $nfdDb === null ? [] : $nfdDb->query('SELECT form,start_byte,end_byte FROM mc_word ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    $nfdMatches = 0;
    foreach ($nfdRows as $row) {
        $sourceForm = substr($nfdText, (int)$row['start_byte'], (int)$row['end_byte'] - (int)$row['start_byte']);
        if ((string)$row['form'] === "ёжик" && $sourceForm === "е\u{0308}жик") $nfdMatches++;
    }
    $check($status === 0 && count($nfdRows) > 0 && $nfdMatches >= 2,
        'morphcache maps NFC word offsets back to exact NFD source form', ['rows' => count($nfdRows), 'nfd_matches' => $nfdMatches, 'stdout' => $nfdOut]);
    $nfdDb = null;
    $digest = hash_file('sha256', $runDir . '/cli-product.sqlite');
    [$status] = $run(['prepare', '--out=' . $runDir . '/cli-product.sqlite', '--model-db=' . $modelPath, '--rules=' . $rulesPath]);
    $check($status !== 0 && hash_file('sha256', $runDir . '/cli-product.sqlite') === $digest, 'CLI prepare refuses overwrite and has no side effect');
    foreach (['--steps=garbage', '--steps=1.5', '--penalty=garbage', '--penalty=1.2'] as $invalidSetting) {
        $invalidOut = $runDir . '/invalid-' . preg_replace('/[^a-z0-9]+/i', '-', $invalidSetting) . '.sqlite';
        [$invalidStatus] = $run(['prepare', '--out=' . $invalidOut, '--model-db=' . $modelPath, '--rules=' . $rulesPath, $invalidSetting]);
        $check($invalidStatus !== 0 && !is_file($invalidOut), 'prepare rejects strict setting ' . $invalidSetting);
    }

    $report = ['schema' => 'rita/graph-integration-review/1', 'at' => gmdate('c'),
        'status' => $failures === [] ? 'pass' : 'fail', 'checks' => $results, 'failures' => $failures,
        'counts' => ['total' => count($results), 'passed' => count($results) - count($failures), 'failed' => count($failures)],
        'production_sha256' => array_reduce([
            'validation.php', 'process.php', 'morph-luna-product.php', 'morph-luna-interpreter.php',
            'bench-luna-cli.php', 'deterministic.php', 'tokenizer.php', 'textlayers.php',
            'corpus.php', 'recover.php', 'morphcache.php', 'morph-luna-cache.php', 'morph-luna-discovery.php',
        ], static function (array $hashes, string $name) use ($root): array {
            $path = $root . '/Rita/tools/graph/' . $name;
            $hashes[$name] = is_file($path) ? hash_file('sha256', $path) : 'missing';
            return $hashes;
        }, []),
        'commands' => [
            'php Rita/tests/graph-integration-review.test.php',
            'node --test Rita/tests/graph-parity-luna.test.mjs',
            'php Rita/tests/morph-luna-cache.test.php',
            'php Rita/tests/morph-luna-discovery-review.test.php',
            'php Rita/tests/bench-luna.test.php',
        ],
        'fixtures' => 'local-only; no external model or network'];
    file_put_contents($reportDir . '/report.json', json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");
    if ($failures !== []) throw new RuntimeException(implode("\n", $failures));
    echo "graph integration review: ok\n";
} finally {
    if (is_dir($runDir)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($runDir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $entry) $entry->isDir() ? rmdir($entry->getPathname()) : unlink($entry->getPathname());
        rmdir($runDir);
    }
}
