<?php
declare(strict_types=1);

putenv('RITA_AUTOSYNC=off');
require_once __DIR__ . '/../brain/language/comm/meaning/RitaMeaningEvaluation.php';

try {
    $options = [];
    foreach (array_slice($argv, 1) as $arg) {
        if (!preg_match('/^--(prediction|world|set|json|help)(?:=(.*))?$/s', $arg, $match)) {
            throw new InvalidArgumentException('invalid_option:' . $arg);
        }
        $options[$match[1]] = $match[2] ?? true;
    }
    if (isset($options['help'])) {
        echo "php Rita/tools/meaning-eval.php --prediction [--world=deployed.sqlite] [--set=episodes.sql] [--json]\n";
        exit(0);
    }
    if (isset($options['world'])) {
        $path = is_string($options['world']) ? realpath($options['world']) : false;
        if ($path === false || !is_file($path)) throw new InvalidArgumentException('deployed_world_required');
        $pdo = new PDO('sqlite:file:' . rawurlencode($path) . '?mode=ro');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA query_only = ON');
        $world = new RitaMemory($pdo);
    } else {
        // Minimal reproducible language/world baseline, no machine memory or corpus ingestion.
        $world = RitaMemory::open(':memory:');
        $files = array_filter(glob(__DIR__ . '/../kb/*.sql'), fn($file) => strcmp(basename($file), '99-') < 0);
        $files[] = __DIR__ . '/../kb/99-lang-syntax.sql';
        foreach (glob(__DIR__ . '/../kb/99-meaning-*.sql') as $file) $files[] = $file;
        foreach ($files as $file) foreach (RitaMemory::statements((string)file_get_contents($file)) as $statement) $world->exec($statement);
    }
    $set = $options['set'] ?? (__DIR__ . '/../exam/meaning-next-events.sql');
    if (!is_string($set) || !is_file($set)) throw new InvalidArgumentException('episode_set_required');
    // Exam data is kept outside kb and is not exposed to the prediction world connection.
    $data = RitaMemory::open(':memory:');
    foreach (RitaMemory::statements((string)file_get_contents($set)) as $statement) $data->exec($statement);
    $result = (new RitaMeaningEvaluation($world))->evaluate($data->rows('SELECT * FROM rita_meaning_eval_episode ORDER BY id'));
    $result['dataset_sha256'] = hash_file('sha256', $set);
    $result['world'] = isset($options['world']) ? 'external_read_only_unverified_training_history' : 'baseline_kb_without_machine_memory';
    if (isset($options['json'])) {
        echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), "\n";
    } else {
        $parts = [];
        foreach ($result['metrics'] as $name => $metric) $parts[] = sprintf('%s top1=%d/%d top3=%d/%d',
            $name, $metric['top1'], $metric['total'], $metric['top3'], $metric['total']);
        echo 'meaning-next: ' . $result['status'] . '; ' . implode('; ', $parts) . '; sha256=' . $result['dataset_sha256'] . "\n";
    }
    exit($result['status'] === 'complete' ? 0 : 2);
} catch (Throwable $error) {
    fwrite(STDERR, json_encode(['status' => 'error', 'reason' => $error->getMessage()], JSON_THROW_ON_ERROR) . "\n");
    exit(1);
}
