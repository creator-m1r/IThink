<?php
declare(strict_types=1);
require_once __DIR__ . '/../tools/graph/morph-luna-cache.php';

$path = tempnam(sys_get_temp_dir(), 'morph-luna-');
if ($path === false) throw new RuntimeException('tempnam failed');
$db = new PDO('sqlite:' . $path);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$calls = 0;
$compute = static function () use (&$calls): array {
    $calls++;
    return [
        'normalized_text' => "é",
        'context' => ['token_ids' => [7], 'pretok' => ['context']],
        'candidates' => [[
            'base_candidate' => 'пис',
            'affix' => 'пере',
            'kind' => 'prefix',
        ], [
            'base_candidate' => 'иса',
            'affix' => 'ние',
            'kind' => 'suffix',
        ]],
        'model_call_required' => true,
    ];
};
$a = mlGetOrCompute($db, 'model-a', 'rules-a', "e\u{0301}", $compute);
$b = mlGetOrCompute($db, 'model-a', 'rules-a', "e\u{0301}", $compute);
if ($a['cache'] !== 'cold' || $b['cache'] !== 'hot' || $calls !== 1) {
    throw new RuntimeException('cold/hot cache invariant failed');
}
if (($b['context']['token_ids'] ?? []) !== [7] || count($b['candidates']) !== 2) {
    throw new RuntimeException('BPE context or ambiguity was lost');
}
$c = mlGetOrCompute($db, 'model-b', 'rules-a', "e\u{0301}", $compute);
if ($c['cache'] !== 'cold' || $calls !== 2) {
    throw new RuntimeException('model identity did not invalidate cache');
}
$lookup = mlLookup($db, 'model-a', 'rules-a', "e\u{0301}");
if (!$lookup['hit'] || ($lookup['model_call_required'] ?? false) !== true) {
    throw new RuntimeException('importable lookup API invariant failed');
}
$beforeReadOnly = $db->query('SELECT hits,last_hit FROM ml_entry WHERE model_id="model-a" AND rules_id="rules-a"')->fetch(PDO::FETCH_ASSOC);
$readOnlyLookup = mlLookup($db, 'model-a', 'rules-a', "e\u{0301}");
$afterReadOnly = $db->query('SELECT hits,last_hit FROM ml_entry WHERE model_id="model-a" AND rules_id="rules-a"')->fetch(PDO::FETCH_ASSOC);
if (!$readOnlyLookup['hit'] || $beforeReadOnly !== $afterReadOnly) {
    throw new RuntimeException('mlLookup changed cache state despite read-only contract');
}
$unavailable = mlLookup($db, 'unavailable', 'rules-a', 'x');
if (($unavailable['error']['code'] ?? '') !== 'identity_unavailable') {
    throw new RuntimeException('missing identity was not rejected');
}
$morph = new PDO('sqlite::memory:');
$morph->exec('CREATE TABLE rita_lemma (lemma TEXT, pos TEXT, paradigm TEXT)');
$morph->exec("INSERT INTO rita_lemma VALUES ('ключ','NOUN','noun_m')");
$reading = mlMorphLookup($morph, 'Ключ');
if (($reading['status'] ?? '') !== 'confirmed' || count($reading['readings'] ?? []) !== 1) {
    throw new RuntimeException('read-only Rita morphology adapter failed');
}
$candidateOnly = new PDO('sqlite::memory:');
$candidateOnly->exec('CREATE TABLE rita_lemma_cand (lemma TEXT, pos TEXT, paradigm TEXT)');
$candidateOnly->exec("INSERT INTO rita_lemma_cand VALUES ('ключ','NOUN','candidate_m')");
$candidateReading = mlMorphLookup($candidateOnly, 'Ключ');
if (($candidateReading['status'] ?? '') !== 'candidate'
    || ($candidateReading['readings'][0]['status'] ?? '') !== 'candidate') {
    throw new RuntimeException('candidate-only Rita lexicon was promoted to confirmed');
}
echo "morph-luna cache: ok\n";
unlink($path);
