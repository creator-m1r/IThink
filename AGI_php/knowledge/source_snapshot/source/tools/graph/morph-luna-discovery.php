<?php
declare(strict_types=1);
/**
 * Небольшое исследование морфологических гипотез.
 * Методы: частоты/n-граммы, группировка парадигм по окончаниям,
 * энтропия продолжений. Результат — данные discovery, не словарь.
 *
 * php morph-luna-discovery.php --discovery=a.txt --heldout=b.txt --out=x.sqlite
 */

function mldArgs(array $args): array
{
    $out = [];
    foreach ($args as $arg) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $arg, $m)) $out[$m[1]] = $m[2] ?? '1';
    }
    return $out;
}

function mldWords(string $path): array
{
    $text = file_get_contents($path);
    if ($text === false || preg_match('//u', $text) !== 1) throw new RuntimeException('invalid_utf8:' . $path);
    preg_match_all('/[\p{Cyrillic}\p{Latin}]+/u', mb_strtolower($text, 'UTF-8'), $m);
    return $m[0] ?? [];
}

function mldEntropy(array $counts): float
{
    $total = array_sum($counts);
    if ($total <= 0) return 0.0;
    $h = 0.0;
    foreach ($counts as $n) {
        $p = $n / $total;
        $h -= $p * log($p, 2);
    }
    return $h;
}

function mldRun(string $discovery, string $heldout, string $out): array
{
    $d = mldWords($discovery);
    $h = mldWords($heldout);
    $freq = [];
    $ngram = [];
    $continuations = [];
    foreach ($d as $word) {
        $freq[$word] = ($freq[$word] ?? 0) + 1;
        $chars = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        for ($n = 2; $n <= 3; $n++) {
            for ($i = 0; $i + $n <= count($chars); $i++) {
                $gram = implode('', array_slice($chars, $i, $n));
                $ngram[$gram] = ($ngram[$gram] ?? 0) + 1;
            }
        }
        for ($i = 1; $i < count($chars); $i++) {
            $prefix = implode('', array_slice($chars, 0, $i));
            $next = $chars[$i];
            $continuations[$prefix][$next] = ($continuations[$prefix][$next] ?? 0) + 1;
        }
    }
    $rules = [];
    foreach ($freq as $word => $count) {
        if ($count >= 2) $rules[] = ['method' => 'frequency_ngram', 'pattern' => $word, 'metric' => (float)$count];
    }
    arsort($ngram);
    foreach (array_slice($ngram, 0, 100, true) as $gram => $count) {
        $rules[] = ['method' => 'frequency_ngram', 'pattern' => $gram, 'metric' => (float)$count];
    }
    // Суффиксные гипотезы выводятся из повторов, не из вшитого словаря.
    $suffixes = [];
    foreach ($freq as $word => $count) {
        $length = mb_strlen($word, 'UTF-8');
        for ($n = 1; $n <= 4 && $length - $n >= 3; $n++) {
            $ending = mb_substr($word, -$n, null, 'UTF-8');
            $stem = mb_substr($word, 0, $length - $n, 'UTF-8');
            $suffixes[$ending]['stems'][$stem] = true;
            $suffixes[$ending]['count'] = ($suffixes[$ending]['count'] ?? 0) + $count;
        }
    }
    foreach ($suffixes as $ending => $support) {
        if (count($support['stems']) >= 2) $rules[] = ['method' => 'paradigm_suffix', 'pattern' => (string)$ending, 'metric' => (float)$support['count']];
    }
    foreach ($continuations as $prefix => $counts) {
        $entropy = mldEntropy($counts);
        if (count($counts) > 1) {
            $rules[] = ['method' => 'continuation_entropy', 'pattern' => $prefix, 'metric' => $entropy];
        }
    }
    $heldFreq = array_count_values($h);
    foreach ($rules as &$rule) {
        $support = 0;
        foreach ($heldFreq as $word => $count) {
            $matches = match ($rule['method']) {
                'paradigm_suffix' => str_ends_with($word, $rule['pattern']),
                'continuation_entropy' => str_starts_with($word, $rule['pattern']),
                default => str_contains($word, $rule['pattern']),
            };
            if ($matches) $support += $count;
        }
        $rule['heldout_support'] = $support;
        $rule['source_split'] = 'discovery';
        $rule['status'] = 'candidate';
    }
    unset($rule);
    $db = new PDO('sqlite:' . $out);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('CREATE TABLE IF NOT EXISTS ml_discovered_rule (
        id INTEGER PRIMARY KEY, method TEXT NOT NULL, pattern TEXT NOT NULL,
        discovery_metric REAL NOT NULL, heldout_support INTEGER NOT NULL,
        source_split TEXT NOT NULL, status TEXT NOT NULL, created TEXT NOT NULL,
        UNIQUE(method, pattern)
    )');
    $ins = $db->prepare('INSERT OR REPLACE INTO ml_discovered_rule
        (method,pattern,discovery_metric,heldout_support,source_split,status,created) VALUES(?,?,?,?,?,?,?)');
    foreach ($rules as $rule) {
        $ins->execute([$rule['method'], $rule['pattern'], $rule['metric'], $rule['heldout_support'], 'discovery', 'candidate', date('c')]);
    }
    return [
        'schema' => 'morph-luna/discovery/1',
        'methods' => ['frequency_ngram', 'paradigm_suffix', 'continuation_entropy'],
        'discovery_words' => count($d), 'heldout_words' => count($h),
        'rules' => count($rules), 'evidence' => 'candidate_only',
        'warning' => 'held-out support is not proof of a linguistic rule',
    ];
}

if (PHP_SAPI === 'cli' && realpath($argv[0] ?? '') === __FILE__) {
    try {
        $o = mldArgs(array_slice($argv, 1));
        foreach (['discovery', 'heldout', 'out'] as $key) if (empty($o[$key])) throw new RuntimeException('нужно --discovery --heldout --out');
        echo json_encode(mldRun((string)$o['discovery'], (string)$o['heldout'], (string)$o['out']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), "\n";
    } catch (Throwable $e) {
        fwrite(STDERR, $e->getMessage() . "\n");
        exit(1);
    }
}
