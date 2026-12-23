<?php
declare(strict_types=1);

/**
 * Закрытый отложенный экзамен инженера (Holdout Engineering Suite, ai-engineer/08, задача f7-4-4):
 * четыре эшелона — A понимание инженерного ТЗ (holdout-tz), B точность универсальных решателей
 * (holdout-solvers), C конструкторский синтез и эволюционный стенд (holdout-synthesis), D поиск ошибок
 * чужого конструктора (holdout-redline).
 *
 * Набор лежит вне репозитория; путь — в переменной окружения RITA_HOLDOUT или в ключе --set=файл.
 * Инструмент читает набор, но НИКОГДА не печатает тексты вопросов и условия закрытых задач: только сводные
 * доли по эшелонам, пороги и коды сработавших ошибок. Формат набора — схема rita-holdout/1:
 *
 *   {
 *     "schema": "rita-holdout/1",
 *     "echelons": {
 *       "A": {"threshold": 0.80, "items": [
 *         {"id": "tz-01", "paraphrases": ["...", "...", "...", "..."], "conflict": true}]},
 *       "B": {"threshold": 0.005, "items": [
 *         {"id": "sol-01", "kind": "frame|shaft|joint|bearing", "input": {...}, "expect": {"path.to.metric": 123.4}}]},
 *       "C": {"threshold": 0.15, "items": [
 *         {"id": "syn-01", "kind": "synth", "spec": {...}, "expect": {"complete": true, "min_nodes": 1}},
 *         {"id": "scan-01", "kind": "scan", "expect": {"improvement": 0.15}}]},
 *       "D": {"threshold": 0.90, "max_false": 0.05, "items": [
 *         {"id": "rl-01", "kind": "redline", "input": {...mesh...}, "options": {...}, "expect": {"codes": ["assembly.interference"]}},
 *         {"id": "rl-clean", "kind": "redline", "input": {...}, "expect": {"codes": []}}]}
 *     }
 *   }
 *
 *   php Rita/tools/holdout-check.php [--set=файл] [--echelon=A,B,C,D] [--db=база] [--json] [--quiet] [--show-failed]
 *
 * Код выхода 0 — все присутствующие эшелоны достигли порога, 1 — не достигли, 2 — ошибка (нет набора и т. п.).
 */
require_once __DIR__ . '/../brain/infra/RitaMemory.php';
require_once __DIR__ . '/../brain/competences/engineering/spec/RitaSpec.php';
require_once __DIR__ . '/../brain/competences/engineering/solvers/RitaFrameSolver.php';
require_once __DIR__ . '/../brain/competences/engineering/solvers/RitaShaftSolver.php';
require_once __DIR__ . '/../brain/competences/engineering/solvers/RitaJointSolver.php';
require_once __DIR__ . '/../brain/competences/engineering/solvers/RitaBearing.php';
require_once __DIR__ . '/../brain/competences/engineering/synthesis/RitaArchSynth.php';

$root = dirname(__DIR__, 2);
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z-]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;

$setFile = isset($opt['set']) ? (string)$opt['set'] : (string)getenv('RITA_HOLDOUT');
if ($setFile === '' || !is_file($setFile)) {
    fwrite(STDERR, "holdout-check: no set (RITA_HOLDOUT or --set)\n");
    exit(2);
}
$set = json_decode((string)file_get_contents($setFile), true);
if (!is_array($set) || !is_array($set['echelons'] ?? null)) {
    fwrite(STDERR, "holdout-check: set not parsed (need schema rita-holdout/1)\n");
    exit(2);
}

$want = isset($opt['echelon'])
    ? array_values(array_filter(array_map('trim', explode(',', strtoupper((string)$opt['echelon'])))))
    : ['A', 'B', 'C', 'D'];
$want = array_values(array_intersect($want, array_keys($set['echelons'])));
if ($want === []) {
    fwrite(STDERR, "holdout-check: no requested echelons in set\n");
    exit(2);
}

putenv('RITA_AUTOSYNC=off');

// Эшелоны A и C зовут мысль Риты (разбор ТЗ, синтез) и требуют развёрнутой картины мира; B и D — нет.
// Для A/C берётся готовая живая база Rita/var/brain.sqlite, иначе временная с развёртыванием; --db задаёт явно.
$needBrain = in_array('A', $want, true) || in_array('C', $want, true);
$tmpDb = '';
$memDir = '';
try {
    if (isset($opt['db'])) {
        $mem = RitaMemory::open((string)$opt['db']);
    } elseif ($needBrain && is_file($root . '/Rita/var/brain.sqlite')) {
        $mem = RitaMemory::open($root . '/Rita/var/brain.sqlite');
    } elseif ($needBrain) {
        $tmpDb = sys_get_temp_dir() . '/rita-holdout-' . getmypid() . '.sqlite';
        $memDir = sys_get_temp_dir() . '/rita-holdout-mem-' . getmypid();
        foreach ([$tmpDb, "$tmpDb-wal", "$tmpDb-shm"] as $x) @unlink($x);
        $mem = RitaMemory::open($tmpDb);
        $mem->deploy(null, $memDir);
    } else {
        $mem = RitaMemory::open(':memory:');
    }
} catch (Throwable $e) {
    fwrite(STDERR, 'holdout-check: memory failed: ' . $e->getMessage() . "\n");
    exit(2);
}

/** Число с допуском относительной погрешности. */
$close = static function ($a, $b, float $tol): bool {
    if (!is_numeric($a) || !is_numeric($b)) return (string)$a === (string)$b;
    $a = (float)$a; $b = (float)$b;
    return abs($a - $b) <= $tol * max(1.0, abs($b));
};

/** Значение по пути a.b.0.c в дереве ответа. */
$path = static function (array $data, string $key) {
    $node = $data;
    foreach (explode('.', $key) as $part) {
        if (is_array($node) && array_key_exists($part, $node)) { $node = $node[$part]; continue; }
        if (is_array($node) && ctype_digit($part) && array_key_exists((int)$part, $node)) { $node = $node[(int)$part]; continue; }
        return null;
    }
    return $node;
};

/** Каноническая форма rita-spec/1 для сравнения перефразировок одной группы (только смысл, без текста). */
$canon = static function (array $spec): string {
    $round = static fn($v) => abs((float)$v) < 1e-12 ? 0.0 : round((float)$v, 6);
    $targets = [];
    foreach ((array)($spec['targets'] ?? []) as $t) if (is_numeric($t['val_si'] ?? null))
        $targets[] = [(string)($t['concept'] ?? ''), $round($t['val_si'])];
    $bounds = [];
    foreach ((array)($spec['bounds'] ?? []) as $b) if (is_numeric($b['val_si'] ?? null))
        $bounds[] = [(string)($b['concept'] ?? ''), (string)($b['op'] ?? ''), $round($b['val_si'])];
    $conflicts = [];
    foreach ((array)($spec['conflicts'] ?? []) as $c) $conflicts[] = (string)($c['kind'] ?? '');
    sort($targets); sort($bounds); sort($conflicts);
    return (string)json_encode([$targets, $bounds, $conflicts], JSON_UNESCAPED_UNICODE);
};

/** Запустить Node-подпроцесс (массив аргументов, без оболочки). → {code,out,err}. */
$node = static function (array $command) use ($root): array {
    $proc = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, $root);
    if (!is_resource($proc)) return ['code' => 127, 'out' => '', 'err' => 'proc_open failed'];
    $out = (string)stream_get_contents($pipes[1]);
    $err = (string)stream_get_contents($pipes[2]);
    fclose($pipes[1]); fclose($pipes[2]);
    return ['code' => proc_close($proc), 'out' => $out, 'err' => $err];
};

/** Красная линия D: настоящий движок разбора чужой геометрии cad-redline-audit.mjs в Node. */
$redline = static function (array $item) use ($root, $node): ?array {
    $driver = <<<'JS'
import { readFileSync } from 'node:fs';
import { pathToFileURL } from 'node:url';
const payload = JSON.parse(readFileSync(process.argv[2], 'utf8'));
const mod = await import(pathToFileURL(process.argv[3]).href);
const res = mod.inspectModel(payload.input ?? {}, payload.options ?? {});
process.stdout.write(JSON.stringify({ ok: res.ok, defects: (res.defects ?? []).map((d) => ({ code: d.code, severity: d.severity })) }));
JS;
    $base = tempnam(sys_get_temp_dir(), 'hc-rl-');
    $script = $base . '.mjs';
    $payloadFile = $base . '.in.json';
    file_put_contents($script, $driver);
    file_put_contents($payloadFile, (string)json_encode(['input' => $item['input'] ?? [], 'options' => $item['options'] ?? []], JSON_UNESCAPED_UNICODE));
    $run = $node(['node', $script, $payloadFile, $root . '/assets/js/cad/cad-redline-audit.mjs']);
    @unlink($script); @unlink($payloadFile); @unlink($base);
    if ($run['code'] !== 0) return null;
    $decoded = json_decode($run['out'], true);
    return is_array($decoded) ? $decoded : null;
};

$report = [];
$errors = [];
$exit = 0;

/** Отметить ошибку эшелона кодом (без раскрытия условия задачи). */
$fail = static function (string $echelon, string $code) use (&$errors): void { $errors[$echelon . '.' . $code] = true; };

foreach ($want as $key) {
    $spec = (array)$set['echelons'][$key];
    $items = array_values((array)($spec['items'] ?? []));
    $threshold = (float)($spec['threshold'] ?? 0.0);
    $maxFalse = (float)($spec['max_false'] ?? 0.05);
    $total = count($items);
    $passed = 0;
    $failedIds = [];
    $metric = 0.0;
    $extra = [];

    if ($total === 0) {
        $report[$key] = ['items' => 0, 'passed' => 0, 'metric' => 1.0, 'threshold' => $threshold, 'ok' => true, 'skipped' => true];
        continue;
    }

    if ($key === 'A') {
        // Группа засчитана, только если все перефразировки дали эквивалентную структуру rita-spec/1.
        $parser = new RitaSpec($mem);
        $conflictMiss = 0;
        foreach ($items as $item) {
            $forms = [];
            $kinds = [];
            $ok = true;
            foreach ((array)($item['paraphrases'] ?? []) as $text) {
                try { $r = $parser->parse((string)$text); }
                catch (Throwable $e) { $ok = false; $fail('A', 'parse_error'); break; }
                $forms[] = $canon((array)($r['spec'] ?? []));
                foreach ((array)(($r['spec'] ?? [])['conflicts'] ?? []) as $c) $kinds[(string)($c['kind'] ?? '')] = true;
            }
            if ($forms === [] || count(array_unique($forms)) !== 1) { $ok = false; $fail('A', 'disagreement'); }
            if (!empty($item['conflict']) && $kinds === []) { $ok = false; $conflictMiss++; $fail('A', 'conflict_miss'); }
            if ($ok) $passed++; else $failedIds[] = (string)($item['id'] ?? '?');
        }
        $metric = $total ? $passed / $total : 1.0;
        $extra['conflict_miss'] = $conflictMiss;
        if ($conflictMiss > 0) $okEchelon = false; else $okEchelon = $metric >= $threshold;
    } elseif ($key === 'B') {
        // Задача засчитана, если все названные величины сошлись с эталоном в пределах порога.
        foreach ($items as $item) {
            $kind = (string)($item['kind'] ?? '');
            $input = (array)($item['input'] ?? []);
            try {
                $answer = match ($kind) {
                    'frame' => (new RitaFrameSolver($mem))->solve($input),
                    'shaft' => (new RitaShaftSolver($mem))->solve($input),
                    'joint' => (new RitaJointSolver($mem))->solve($input),
                    'bearing' => (new RitaBearing())->solve($input),
                    default => null,
                };
            } catch (Throwable $e) { $answer = null; }
            $ok = is_array($answer) && ($answer['ok'] ?? false) === true;
            if (!$ok) $fail('B', $answer === null ? 'unknown_kind' : 'solve_error');
            foreach ((array)($item['expect'] ?? []) as $pathKey => $expected) {
                $got = $path((array)$answer, (string)$pathKey);
                if (!$close($got, $expected, $threshold)) { $ok = false; $fail('B', 'tolerance'); }
            }
            if ($ok) $passed++; else $failedIds[] = (string)($item['id'] ?? '?');
        }
        $metric = $passed / $total;
        // Эшелон B принимается только при полном согласии всех задач (порог — на уровне сравнения величин).
        $okEchelon = $passed === $total;
    } elseif ($key === 'C') {
        // Слепое переоткрытие (синтез) и эволюционный стенд съёмочной установки.
        $synth = new RitaArchSynth($mem);
        foreach ($items as $item) {
            $kind = (string)($item['kind'] ?? 'synth');
            $ok = false;
            if ($kind === 'synth') {
                try { $answer = $synth->fromSpec((array)($item['spec'] ?? []), (int)($item['budget'] ?? 0)); }
                catch (Throwable $e) { $answer = null; }
                if (is_array($answer)) {
                    $expect = (array)($item['expect'] ?? []);
                    $ok = !isset($expect['complete']) || ($answer['complete'] ?? false) === (bool)$expect['complete'];
                    if (isset($expect['min_nodes'])) $ok = $ok && count((array)($answer['nodes'] ?? [])) >= (int)$expect['min_nodes'];
                }
                if (!$ok) $fail('C', 'synthesis');
            } elseif ($kind === 'scan') {
                $run = $node(['node', $root . '/tools/engineer-invariants.mjs', '--scan', '--json']);
                $gate = $run['code'] === 0 ? json_decode($run['out'], true) : null;
                $need = (float)(($item['expect'] ?? [])['improvement'] ?? $threshold);
                $ok = is_array($gate) && ($gate['ok'] ?? false) === true && (float)($gate['improvement'] ?? 0.0) >= $need;
                if (!$ok) $fail('C', 'scan_improvement');
            } else {
                $fail('C', 'unknown_kind');
            }
            if ($ok) $passed++; else $failedIds[] = (string)($item['id'] ?? '?');
        }
        $metric = $passed / $total;
        // Эшелон C принимается, только если слепой синтез состоялся и стенд побил шаблон на порог (>= 15 %).
        $okEchelon = $passed === $total;
    } elseif ($key === 'D') {
        // Обнаружение заложенных дефектов и доля ложных тревог на заведомо исправных узлах.
        $expectedTotal = 0; $foundTotal = 0; $clean = 0; $falseAlarm = 0;
        foreach ($items as $item) {
            $expected = array_values(array_map('strval', (array)(($item['expect'] ?? [])['codes'] ?? [])));
            $answer = $redline($item);
            if ($answer === null) { $fail('D', 'engine'); $failedIds[] = (string)($item['id'] ?? '?'); continue; }
            $found = array_map(static fn($d) => (string)$d['code'], (array)($answer['defects'] ?? []));
            $found = array_values(array_unique($found));
            if ($expected === []) {
                $clean++;
                $fatal = array_filter((array)($answer['defects'] ?? []), static fn($d) => in_array((string)($d['severity'] ?? ''), ['critical', 'error'], true));
                if ($fatal !== []) { $falseAlarm++; $failedIds[] = (string)($item['id'] ?? '?'); }
                else $passed++;
                continue;
            }
            $expectedTotal += count($expected);
            $hit = array_intersect($expected, $found);
            $foundTotal += count($hit);
            if (count($hit) === count($expected)) $passed++;
            else { $failedIds[] = (string)($item['id'] ?? '?'); $fail('D', 'recall'); }
        }
        $metric = $expectedTotal ? $foundTotal / $expectedTotal : 1.0;
        $fp = $clean ? $falseAlarm / $clean : 0.0;
        $extra['false_alarm'] = $clean ? round($fp, 4) : null;
        if ($fp > $maxFalse) $fail('D', 'false_alarm');
        $okEchelon = $metric >= $threshold && $fp <= $maxFalse;
    } else {
        $okEchelon = false;
        $fail($key, 'unknown_echelon');
    }

    $report[$key] = ['items' => $total, 'passed' => $passed, 'metric' => $metric, 'threshold' => $threshold,
        'ok' => $okEchelon, 'failed' => $failedIds] + $extra;
    if (!$okEchelon) $exit = 1;
}

if ($tmpDb !== '') foreach ([$tmpDb, "$tmpDb-wal", "$tmpDb-shm"] as $x) @unlink($x);
if ($memDir !== '') foreach (glob($memDir . '/*') ?: [] as $x) @unlink($x);

$names = ['A' => 'holdout-tz', 'B' => 'holdout-solvers', 'C' => 'holdout-synthesis', 'D' => 'holdout-redline'];
if (isset($opt['json'])) {
    echo json_encode(['schema' => 'rita-holdout-report/1', 'echelons' => $report, 'errors' => array_keys($errors),
        'accepted' => $exit === 0], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    exit($exit);
}

if (!isset($opt['quiet'])) {
    echo "Holdout Engineering Suite (closed set; task texts are not printed)\n";
    foreach ($report as $key => $r) {
        if (!empty($r['skipped'])) { printf("  %s %-18s no items\n", $key, $names[$key] ?? ''); continue; }
        printf("  %s %-18s %6.1f %%  (%d/%d)  threshold %g  %s\n", $key, $names[$key] ?? '',
            $r['metric'] * 100, $r['passed'], $r['items'], $r['threshold'], $r['ok'] ? 'ok' : 'FAIL');
        if (isset($r['false_alarm']) && $r['false_alarm'] !== null)
            printf("      false alarms %.1f %%\n", $r['false_alarm'] * 100);
        if (isset($r['conflict_miss']) && $r['conflict_miss'] > 0)
            printf("      missed conflicts %d\n", $r['conflict_miss']);
    }
    $short = [];
    foreach ($report as $key => $r) if (empty($r['skipped'])) $short[] = $key . ' ' . round($r['metric'] * 100) . ' %';
    echo 'summary: ' . implode(', ', $short) . "\n";
    if ($errors !== []) echo 'errors: ' . implode(', ', array_keys($errors)) . "\n";
    if (isset($opt['show-failed'])) {
        foreach ($report as $key => $r) if (!empty($r['failed'])) echo "  $key failed: " . implode(', ', $r['failed']) . "\n";
    }
    echo 'result: ' . ($exit === 0 ? 'accepted' : 'rejected') . "\n";
}
exit($exit);
