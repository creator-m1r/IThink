<?php
declare(strict_types=1);
/**
 * Rita derives her own rules (D-655m, D-656m): ciphers Rita/learn/induce/*.cipher -> Rita writes C++ modules
 * (language ritami, Rita/var/code/cipher/induce_*.cc) -> RitaMI build compiles them in -> the induction loop runs
 * natively. Rules live in a temporary base, not permanent memory (P-246).
 *   rita-run Rita/tools/induce.php --build [--task=…]          (Rita writes the modules from ciphers; inside RitaMI they are
 *                                                               compiled to a library and loaded at once — no rebuild, D-657m;
 *                                                               with --task the loop runs right after, in the same process)
 *   [--ciphers=<folder>]                                        (ciphers folder, default Rita/learn/induce)
 *   rita-run Rita/tools/induce.php --task=noun_gender [--kb=<base.sqlite>] [--tmp=Rita/var/learn/induce.sqlite] [--rules]
 *   rita-run Rita/tools/induce.php --task=noun_gender --explain=word
 *   rita-run Rita/tools/induce.php --task=roles --parse="sentence"   (structure of any sentence by learned rules)
 *   rita-run Rita/tools/induce.php --task=roles --exam=roles_exam    (held-out exam: stored rules on another labeled set)
 *   rita-run Rita/tools/induce.php --task=roles --pair=roles_tree --exam=roles_exam   (two rule sets: the stronger rule decides)
 *   rita-run Rita/tools/induce.php --task=sroles --text="whole text"   (structure of a whole text: sentence roles and text type)
 * Books (D-663m, ciphers Rita/learn/book, build with --build --ciphers=Rita/learn/book; base --books=Rita/var/learn/books.sqlite):
 *   --book=<pages folder from book-text.sh> [--title=…]   read a book: statements -> knowledge marked unverified, links, inference
 *   --later                   with --book/--import: skip critic and place now (run --critic --place once after many books)
 *   --critic [--all]          critical layer: "why?" for each knowledge item, evidence in world picture, constants, other books
 *   --import=<folder> --who=<name>  write another pipeline's extraction to Rita (raw rows, her own decoding, links, rules; all unverified), then critic
 *   --place [--all]            sort knowledge by place in the world picture through entity connectors (also after --book/--import)
 *   --ask=<term>              search own knowledge (with marks and sources)
 *   --review[=<mark>] [--limit=N]   knowledge for external review;  --mark=<id>:ok|wrong|unsure[:note] --by=claude|owner
 * Methods from the machine learning books (D-667m, ciphers Rita/learn/ml, build with --build --ciphers=Rita/learn/ml):
 *   --task=<task> --tribes   cover rules, decision tree, naive Bayes, nearest neighbours and their vote on the same exam split;
 *                            the method is picked on an inner validation part of the training words, not on the exam
 * Output: JSON report (accuracy of rules and of rules with weights, statuses, history events, check against human rules).
 */
$root = dirname(__DIR__, 2);
chdir($root);
if (getenv('RITA_AUTOSYNC') === false) putenv('RITA_AUTOSYNC=off');
if (getenv('RITA_MI') === false) putenv('RITA_MI=' . $root . '/RitaMI');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([\w-]+)(?:=(.*))?$/u', $a, $m)) $opt[$m[1]] = $m[2] ?? '1';
$task = $opt['task'] ?? 'noun_gender';
$out = $opt['out'] ?? 'Rita/var/code/cipher';
$tmp = $opt['tmp'] ?? 'Rita/var/learn/induce.sqlite';
@mkdir(dirname($tmp), 0775, true);
require 'Rita/brain/core/think/RitaThink.php';
$mem = RitaMemory::open($opt['kb'] ?? (getenv('RITA_DB') ?: null));
$kb = $opt['kb'] ?? $mem->file();
putenv('RITA_DB=' . $kb);   // Rita's ports (rita_port in modules) read the same base
if (isset($opt['build'])) {
    require_once 'Rita/brain/competences/code/src/RitaCodeCipher.php';
    $cipher = new RitaCodeCipher(new RitaCode($mem));
    $files = glob(rtrim($opt['ciphers'] ?? 'Rita/learn/induce', '/') . '/*.cipher') ?: [];
    sort($files);
    $bad = 0;
    foreach ($files as $f) {
        $r = $cipher->run((string)file_get_contents($f), $out);
        $n = $r['native'] ?? null;
        echo ($r['brief'] ?? $f) . ($r['ok'] ? '' : ' ' . json_encode($r['errors'], JSON_UNESCAPED_UNICODE))
            . ($n === null ? '' : ' | native ' . ($n['loaded'] ? 'loaded ' . basename($n['so']) : 'FAILED ' . $n['error'])), "\n";
        if (!$r['ok'] || ($n !== null && !$n['loaded'])) $bad++;
    }
    if ($bad || !isset($opt['task'])) exit($bad ? 2 : 0);
}
if (!function_exists('indRun')) {
    fwrite(STDERR, json_encode(['error' => 'induce modules are not compiled in', 'do' => 'rita-run Rita/tools/induce.php --build; cmake --build RitaMI/build'], JSON_UNESCAPED_UNICODE) . "\n");
    exit(3);
}
$books = $opt['books'] ?? 'Rita/var/learn/books.sqlite';
if (isset($opt['book']) || isset($opt['import']) || isset($opt['place']) || isset($opt['critic']) || isset($opt['ask']) || isset($opt['review']) || isset($opt['mark'])) {
    if (!function_exists('bkRead')) { fwrite(STDERR, "book modules are not loaded: --build --ciphers=Rita/learn/book\n"); exit(3); }
    bkInit($books);
    $res = [];
    if (isset($opt['book'])) $res['read'] = bkRead($kb, $books, rtrim($opt['book'], '/'), $opt['title'] ?? basename($opt['book']));
    if (isset($opt['import'])) $res['import'] = bkImport($kb, $books, rtrim($opt['import'], '/'), $opt['who'] ?? 'external');
    $later = isset($opt['later']);   // --later: read now, critic and place in one pass afterwards (--critic --place)
    if ((!$later && (isset($opt['book']) || isset($opt['import']))) || isset($opt['critic'])) $res['critic'] = bkCritic($kb, $books, isset($opt['all']));
    if ((!$later && (isset($opt['book']) || isset($opt['import']))) || isset($opt['place'])) $res['place'] = bkPlace($kb, $books, isset($opt['all']));
    if (isset($opt['ask'])) $res = bkAsk($books, $opt['ask']);
    if (isset($opt['mark'])) {
        $p = explode(':', $opt['mark'], 3);
        $res = bkMark($books, (int)$p[0], $opt['by'] ?? 'claude', $p[1] ?? 'unsure', $p[2] ?? '');
    }
    if (isset($opt['review'])) {
        $pdo = new PDO('sqlite:' . $books);
        $w = $opt['review'] === '1' ? '' : ' AND k.self_mark = ' . $pdo->quote($opt['review']);
        $res = $pdo->query("SELECT k.id, k.rel, k.self_mark, k.self_score, k.say, s.title || ' p.' || k.page AS src FROM bk_know k LEFT JOIN bk_source s ON s.id = k.src WHERE k.status = 'unverified'" . $w . " ORDER BY k.rel, k.id LIMIT " . (int)($opt['limit'] ?? 50))->fetchAll(PDO::FETCH_ASSOC);
    }
    echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    exit(0);
}
if (isset($opt['tribes'])) {
    if (!function_exists('mlRun')) { fwrite(STDERR, "ml modules are not loaded: --build --ciphers=Rita/learn/ml\n"); exit(3); }
    echo json_encode(mlRun($kb, $task), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    exit(0);
}
if (isset($opt['exam']) && isset($opt['pair'])) {
    echo json_encode(indExamPair($kb, $tmp, $task, $opt['pair'], $opt['exam']), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    exit(0);
}
if (isset($opt['exam'])) {
    echo json_encode(indExam($kb, $tmp, $task, $opt['exam']), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    exit(0);
}
if (isset($opt['text'])) {
    echo json_encode(indTextParse($kb, $tmp, $task, $opt['text']), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    exit(0);
}
if (isset($opt['parse'])) {
    echo json_encode(indParse($kb, $tmp, $task, $opt['parse']), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    exit(0);
}
if (isset($opt['explain'])) {
    echo json_encode(indExplain($tmp, $task, $opt['explain']), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    exit(0);
}
$rep = indRun($kb, $tmp, $task);
if (!isset($opt['rules'])) {
    usort($rep['list'], fn($a, $b) => $b['k'] <=> $a['k'] ?: strcmp($a['id'], $b['id']));
    $rep['list'] = array_map(fn($r) => $r['status'] . ' k=' . $r['k'] . ' (' . $r['p'] . '/' . $r['n'] . ', ' . $r['pe'] . '/' . $r['ne'] . ') ' . $r['say'] . ($r['human'] !== '' ? ' [' . $r['human'] . ']' : ''), array_slice($rep['list'], 0, 25));
}
echo json_encode($rep, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
