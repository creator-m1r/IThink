<?php
declare(strict_types=1);

putenv('RITA_AUTOSYNC=off');
require_once __DIR__ . '/../brain/language/comm/meaning/RitaMeaningLearning.php';
require_once __DIR__ . '/../brain/learning/RitaRead.php';
require_once __DIR__ . '/../brain/language/speech/RitaSpeak.php';

// The source database is deployed elsewhere; this tool never deploys or changes it.
try {
    $options = [];
    foreach (array_slice($argv, 1) as $arg) {
        if (!preg_match('/^--(world|book|episodes|limit|world-events|knowledge|details|help)(?:=(.*))?$/s', $arg, $m)) {
            throw new InvalidArgumentException('invalid_option:' . $arg);
        }
        $options[$m[1]] = $m[2] ?? true;
    }
    if (isset($options['help'])) {
        echo "php Rita/tools/meaning-learn.php --world=deployed.sqlite [--book=Rita/learn] [--limit=1000] [--world-events] [--knowledge] [--episodes=annotations.json] [--details]\n";
        exit(0);
    }
    $worldPath = isset($options['world']) && is_string($options['world']) ? realpath($options['world']) : false;
    if ($worldPath === false || !is_file($worldPath)) throw new InvalidArgumentException('deployed_world_required');
    $limit = $options['limit'] ?? '1000';
    if (!is_string($limit) || !ctype_digit($limit) || (int)$limit < 1 || strlen($limit) > 7) {
        throw new InvalidArgumentException('positive_limit_required');
    }
    $limit = (int)$limit;
    $world = new RitaMemory(new PDO('sqlite:file:' . rawurlencode($worldPath) . '?mode=ro'));
    $world->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $world->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $world->pdo->exec('PRAGMA query_only = ON');
    $learner = new RitaMeaningLearning($world);
    $word = new RitaWord($world);
    $reader = new RitaRead($world, $word);
    $bookPath = $options['book'] ?? (__DIR__ . '/../learn');
    if (!is_string($bookPath) || ($root = realpath($bookPath)) === false) throw new InvalidArgumentException('book_path_required');
    $files = [];
    if (is_file($root)) {
        if (!in_array(strtolower(pathinfo($root, PATHINFO_EXTENSION)), ['txt', 'md', 'fb2', 'epub'], true)) {
            throw new InvalidArgumentException('unsupported_book_format');
        }
        $files[] = $root;
    } else {
        // Avoid teacher prompts, generated programs, task answers and evaluation material.
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->isFile() && !$file->isLink() && preg_match('/^(?:ch\d|chapter).+\.(txt|md)$/i', $file->getFilename())) {
                $files[] = $file->getRealPath();
            }
        }
        sort($files);
    }
    $documents = [];
    $remaining = $limit;
    foreach ($files as $file) {
        if ($remaining === 0) break;
        $revision = hash_file('sha256', $file);
        if ($revision === false) throw new RuntimeException('book_hash_failed');
        $sentences = $reader->sentences(RitaRead::extract($file));
        $available = count($sentences);
        $sentences = array_slice($sentences, 0, $remaining);
        $positions = $learner->learnSentences($sentences, 'book', $file, $revision);
        $documents[$file] = ['revision' => $revision, 'available' => $available, 'positions' => $positions];
        $remaining -= count($sentences);
    }
    if (isset($options['world-events'])) {
        $trace = new RitaTrace();
        $speak = new RitaSpeak($word, new RitaWorld($world, $trace), new RitaBranch($world, $trace), $world, $trace);
        $learner->learnWorldEvents($limit, fn($id) => $speak->clause(['ev' => $id]));
    }
    if (isset($options['knowledge'])) $learner->learnKnowledge($limit);
    if (isset($options['episodes'])) {
        if (!is_string($options['episodes']) || !is_file($options['episodes'])) throw new InvalidArgumentException('annotation_file_required');
        $annotations = json_decode((string)file_get_contents($options['episodes']), true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($annotations) || !array_is_list($annotations)) throw new InvalidArgumentException('annotation_list_required');
        foreach ($annotations as $annotation) {
            if (!is_array($annotation) || !is_string($annotation['source'] ?? null) ||
                !is_string($annotation['document'] ?? null) || !is_array($annotation['ordinals'] ?? null) ||
                !array_is_list($annotation['ordinals']) || !is_array($annotation['bindings'] ?? null) ||
                (array_key_exists('ending', $annotation) && !is_string($annotation['ending']))) {
                throw new InvalidArgumentException('invalid_episode_annotation');
            }
            $document = realpath($annotation['document']);
            $positions = [];
            foreach ($annotation['ordinals'] as $ordinal) {
                if (!is_int($ordinal) || $ordinal < 0 || !isset($documents[$document]['positions'][$ordinal])) {
                    throw new InvalidArgumentException('annotation_position_unavailable');
                }
                $positions[] = $documents[$document]['positions'][$ordinal];
            }
            $learner->learnEpisode('book', $learner->reference([$document, $documents[$document]['revision'], $annotation['source']]),
                $positions, $annotation['bindings'], $annotation['ending'] ?? 'unknown');
        }
    }
    $result = $learner->summary();
    $result['corpus'] = ['files_selected' => count($files), 'files_read' => count($documents),
        'sentence_limit' => $limit, 'limit_reached' => $remaining === 0];
    $result['documents'] = $documents;
    if (isset($options['details'])) {
        $result['models'] = $learner->memory->models();
        $result['scenarios'] = $learner->scripts->mine()['scenarios'];
        $result['episodes'] = $learner->scripts->observations();
    }
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
} catch (Throwable $error) {
    fwrite(STDERR, json_encode(['status' => 'error', 'reason' => $error->getMessage()], JSON_UNESCAPED_UNICODE) . "\n");
    exit(1);
}
