<?php
declare(strict_types=1);
/**
 * Порт открытой модели на наше железо одной командой (D-597m-10, Rita/docs/96-PORTING-OPEN-MODELS.md).
 * Не пиратство: только разрешающие лицензии, LICENSE / README / авторы сохраняются, ответы подписаны моделью.
 *
 *   php Rita/tools/port.php install <репозиторий HF> [--dir=~/mir-models/<имя>] [--keep] [--offline]
 *       --offline: веса скачаны вручную в <папка>/raw — только сверка и перенос, без загрузки
 *       лицензия → скачивание со сверкой SHA-256 → база знаний SQL (нейроны, настройки, словарь) → сборка исполнителей
 *       C++ и Swift → самопроверка (контрольный вопрос, скорость)
 *   php Rita/tools/port.php ask <имя|папка> "вопрос" [--steps=200] [--engine=cpp|swift|php] [--exact] [--threads=10] [--system=…]
 *       C++ по умолчанию — быстрый режим (float32 + SIMD, BF16 в памяти, детерминирован); --exact — бит в бит с PHP
 *   php Rita/tools/port.php serve <имя> [--port=8770] [--threads=10]   служба: модель в памяти, GET http://127.0.0.1:<порт>/gen?ids=…
 *   php Rita/tools/port.php list
 *
 * Исполнители: C++ (Rita/tools/port/mir_run.cpp), Swift (mir_run.swift), PHP (qw_model.php из шифра 7-qwen) — одна
 * программа, одни данные, совпадение бит в бит. Устройство: llama / qwen2. DeepSeek (MLA, MoE) — пока только PHP (2-model).
 */
$root = dirname(__DIR__, 2);
chdir($root);
ini_set('memory_limit', '12G');
$args = array_slice($argv, 1);
$opt = []; $pos = [];
foreach ($args as $a) { if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? '1'; else $pos[] = $a; }
$cmd = $pos[0] ?? 'help';
$home = getenv('HOME');
$base = $home . '/mir-models';
$code = 'Rita/var/code/deepseek';
const ALLOWED = ['mit', 'apache-2.0', 'bsd-3-clause', 'bsd-2-clause', 'cc-by-4.0', 'openrail', 'bigscience-openrail-m', 'llama2', 'deepseek'];
const ARCH = ['qwen2' => 'dense', 'llama' => 'dense', 'mistral' => 'dense', 'gpt_oss' => 'dense', 'deepseek_v2' => 'deepseek', 'deepseek_v3' => 'deepseek'];

function say(string $s): void { echo $s, "\n"; }
function fail(string $s): never { fwrite(STDERR, $s . "\n"); exit(1); }
function sh(string $c): int { passthru($c, $r); return $r; }
function json(string $url): array { $r = @file_get_contents($url); return $r === false ? [] : (json_decode($r, true) ?: []); }
function bin_dir(string $dir): string { return $dir . '/bin'; }
function model_dir(string $base, string $name): string { return is_dir($name) ? rtrim($name, '/') : $base . '/' . $name; }

function build(string $dir): void {
    @mkdir(bin_dir($dir), 0777, true);
    $b = bin_dir($dir);
    if (sh('clang++ -O3 -march=native -std=c++17 -o ' . escapeshellarg("$b/mir_run") . ' Rita/tools/port/mir_run.cpp -lsqlite3 -lpthread' . (PHP_OS_FAMILY === 'Darwin' ? ' -framework Accelerate' : '')) !== 0) fail('сборка C++ не удалась');
    if (sh('swiftc -O -o ' . escapeshellarg("$b/mir_run_swift") . ' Rita/tools/port/mir_run.swift 2>/dev/null') !== 0) say('сборка Swift не удалась — работает C++');
}

/** Формат harmony (gpt-oss): системное сообщение с каналами, инструкции — developer, вопрос — user, ответ — assistant. */
function harmony(string $sys, string $q, string $effort = 'low'): string {
    $s = "<|start|>system<|message|>You are ChatGPT, a large language model trained by OpenAI.\nKnowledge cutoff: 2024-06\nCurrent date: " . date('Y-m-d') . "\n\nReasoning: $effort\n\n# Valid channels: analysis, commentary, final. Channel must be included for every message.<|end|>";
    if ($sys !== '') $s .= "<|start|>developer<|message|># Instructions\n\n$sys<|end|>";
    return $s . "<|start|>user<|message|>$q<|end|><|start|>assistant";
}
/** Ответ harmony: канал final; рассуждение (analysis) — отдельно в начале, если final нет. */
function harmony_final(string $t): string {
    if (preg_match('~<\|channel\|>final<\|message\|>(.*)$~s', $t, $m)) return trim(preg_replace('~<\|[a-z_]+\|>~', '', $m[1]));
    return trim(preg_replace('~<\|[a-z_]+\|>~', ' ', $t));
}

/** Вопрос → шаблон разговора модели → номера → исполнитель → текст с подписью модели. */
function ask(string $dir, string $q, array $opt, string $code): array {
    foreach (['ds_convert', 'ds_text', 'qw_model'] as $f) require_once "$code/$f.php";
    $meta = json_decode((string)@file_get_contents($dir . '/port.json'), true) ?: [];
    $out = $dir . '/out';
    $t = txTables($out);
    $sys = $opt['system'] ?? ($meta['system'] ?? '');
    $tpl = $meta['template'] ?? 'chatml';
    $text = $tpl === 'chatml'
        ? ($sys !== '' ? "<|im_start|>system\n$sys<|im_end|>\n" : '') . "<|im_start|>user\n$q<|im_end|>\n<|im_start|>assistant\n"
        : ($tpl === 'harmony' ? harmony($sys, $q) : $q);
    $ids = txEncode($text, $t);
    $steps = (int)($opt['steps'] ?? 200);
    $engine = $opt['engine'] ?? 'cpp';
    $stop = implode(',', $meta['stop'] ?? []);
    $pen = $meta['penalty'] ?? 1.0;
    $th = (int)($opt['threads'] ?? 10);
    $t0 = microtime(true);
    if ($engine === 'php') {
        $c = qwCfg($out); $w = qwLoad($out);
        $res = qwRun($w, $c, $ids, $steps, '');
    } elseif ($engine === 'cpp' && ($port = (int)($meta['port'] ?? 0)) > 0 && ($r = @file_get_contents("http://127.0.0.1:$port/gen?ids=" . implode(',', $ids) . "&steps=$steps&penalty=$pen&stop=$stop")) !== false) {
        $res = json_decode($r, true)['ids'] ?? [];
        $engine = 'cpp-служба';
    } else {
        $exe = bin_dir($dir) . ($engine === 'swift' ? '/mir_run_swift' : '/mir_run');
        if (!is_file($exe)) build($dir);
        $mode = ($engine === 'cpp' && !isset($opt['exact'])) ? ' --fast' : '';
        $line = trim((string)shell_exec(escapeshellarg($exe) . ' ' . escapeshellarg($out) . ' --ids=' . implode(',', $ids) . " --steps=$steps --threads=$th --penalty=$pen --stop=$stop$mode 2>/dev/null"));
        if ($mode !== '') $engine = 'cpp-быстрый';
        $res = $line === '' ? [] : array_map('intval', explode(',', $line));
    }
    $dt = microtime(true) - $t0;
    $res = array_values(array_filter($res, fn($x) => !in_array($x, $meta['stop'] ?? [], true)));
    $txt = txDecode($res, $t);
    if ($tpl === 'harmony') $txt = harmony_final($txt);
    return ['text' => $txt, 'tokens' => count($res), 'prompt' => count($ids), 'seconds' => $dt, 'engine' => $engine, 'model' => $meta['repo'] ?? basename($dir), 'license' => $meta['license'] ?? '?'];
}

if ($cmd === 'install') {
    $repo = $pos[1] ?? fail('нужен репозиторий: php Rita/tools/port.php install Qwen/Qwen2.5-0.5B-Instruct');
    $name = strtolower(str_replace('/', '--', $repo));
    $dir = rtrim($opt['dir'] ?? "$base/$name", '/');
    $raw = "$dir/raw"; $out = "$dir/out";
    @mkdir($raw, 0777, true); @mkdir($out, 0777, true);
    // 1. Лицензия: только разрешающие; авторство сохраняется.
    $info = json("https://huggingface.co/api/models/$repo?blobs=true");
    $lic = strtolower((string)($info['cardData']['license'] ?? ''));
    say("модель: $repo, лицензия: " . ($lic ?: 'не указана'));
    if (!in_array($lic, ALLOWED, true)) fail("лицензия «$lic» не в списке разрешающих — порт не делается (Rita/docs/96)");
    $files = array_column($info['siblings'] ?? [], 'rfilename');
    foreach (['LICENSE', 'LICENSE.txt', 'README.md', 'NOTICE', 'config.json', 'generation_config.json', 'tokenizer.json', 'tokenizer_config.json'] as $f)
        if (in_array($f, $files, true) && !is_file("$raw/$f")) sh('curl -sfL -o ' . escapeshellarg("$raw/$f") . ' ' . escapeshellarg("https://huggingface.co/$repo/resolve/main/$f"));
    $cfg = json_decode((string)@file_get_contents("$raw/config.json"), true) ?: fail('нет config.json');
    $arch = ARCH[$cfg['model_type'] ?? ''] ?? fail('устройство «' . ($cfg['model_type'] ?? '?') . '» пока не поддержано');
    // 2–3. Скачивание со сверкой и перенос в базу знаний.
    require_once "$code/ds_convert.php";
    say('настройки: ' . dsConfig("$raw/config.json", $out) . ', словарь: ' . dsVocab("$raw/tokenizer.json", $out));
    $weights = array_values(array_filter($files, fn($f) => str_ends_with($f, '.safetensors') && !str_contains($f, '/')));   // только корень: original/, metal/ — те же веса в других форматах
    foreach ($weights as $f) {
        $done = (new PDO("sqlite:$out/ds.sqlite"))->query('SELECT count(*) FROM ds_shard WHERE name = ' . (new PDO('sqlite::memory:'))->quote($f))->fetchColumn();
        if ((int)$done === 1) { say("$f: уже в базе"); continue; }
        if (isset($opt['offline'])) {
            // --offline: файлы скачаны вручную в raw/ — только сверка размера и SHA-256 с Hugging Face, без загрузки
            $meta = json("https://huggingface.co/api/models/$repo/paths-info/main?paths=" . rawurlencode($f) . '&expand=true');
            $lfs = $meta[0]['lfs'] ?? null;
            if (!is_file("$raw/$f")) { say("$f: ещё не скачан — пропуск"); $missing = ($missing ?? 0) + 1; continue; }
            if ($lfs && filesize("$raw/$f") !== (int)$lfs['size']) fail("$f: размер не сошёлся (" . filesize("$raw/$f") . " вместо {$lfs['size']})");
            if ($lfs && hash_file('sha256', "$raw/$f") !== $lfs['oid']) fail("$f: SHA-256 не сошлась — файл повреждён, скачайте заново");
            say("$f: сверено");
        } elseif (sh('sh Rita/tools/hf-fetch.sh ' . escapeshellarg($repo) . ' ' . escapeshellarg($f) . ' ' . escapeshellarg($raw) . ' 8') !== 0) fail("$f: скачивание не удалось");
        $r = dsConvert("$raw/$f", $out);
        say($r);
        if (str_starts_with($r, 'fail')) exit(3);
        if (!isset($opt['keep'])) unlink("$raw/$f");
    }
    if (($missing ?? 0) > 0) { say("не хватает файлов: $missing — после скачивания запустите команду ещё раз"); exit(0); }
    // Паспорт порта: чья модель, лицензия, шаблон разговора, слова-остановки.
    $gen = json_decode((string)@file_get_contents("$raw/generation_config.json"), true) ?: [];
    $tc = json_decode((string)@file_get_contents("$raw/tokenizer_config.json"), true) ?: [];
    $stop = array_values(array_unique(array_merge((array)($gen['eos_token_id'] ?? []), (array)($cfg['eos_token_id'] ?? []))));
    $tpl = (string)($tc['chat_template'] ?? '') . (string)@file_get_contents("$raw/chat_template.jinja");
    $chatml = str_contains($tpl, '<|im_start|>');
    $harmony = str_contains($tpl, '<|channel|>');
    $sys = str_contains((string)($tc['chat_template'] ?? ''), 'You are Qwen, created by Alibaba Cloud') ? 'You are Qwen, created by Alibaba Cloud. You are a helpful assistant.' : '';
    file_put_contents("$dir/port.json", json_encode(['repo' => $repo, 'license' => $lic, 'authors' => $info['author'] ?? explode('/', $repo)[0],
        'arch' => $cfg['model_type'], 'template' => $harmony ? 'harmony' : ($chatml ? 'chatml' : 'plain'), 'system' => $sys, 'stop' => array_map('intval', $stop),
        'penalty' => (float)($gen['repetition_penalty'] ?? 1.0), 'ported' => date('c'), 'note' => 'Порт на CPU (PHP + SQL, C++, Swift) без изменения модели; LICENSE и README авторов — в raw/.'],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    if ($arch !== 'dense') { say('устройство DeepSeek: исполнитель пока PHP (php Rita/tools/deepseek.php); C++ и Swift — следующий шаг'); exit(0); }
    // 4. Исполнители и 5. самопроверка (--no-test — модель больше памяти: только перенос).
    if (isset($opt['no-test'])) { say('перенос готов; самопроверка пропущена (--no-test)'); exit(0); }
    build($dir);
    $r = ask($dir, 'What is 12 * 7? Answer briefly.', ['steps' => 20], $code);
    printf("самопроверка: «%s» — %d токенов за %.1f с\n", trim($r['text']), $r['tokens'], $r['seconds']);
    say("готово: php Rita/tools/port.php ask $name \"вопрос\"");
    exit(0);
}
if ($cmd === 'ask') {
    $dir = model_dir($base, $pos[1] ?? fail('нужно имя модели'));
    $r = ask($dir, $pos[2] ?? fail('нужен вопрос'), $opt, $code);
    echo $r['text'], "\n";
    printf("— %s (лицензия %s; порт на CPU, исполнитель %s): %d токенов, %.1f с, %.1f ток/с\n", $r['model'], $r['license'], $r['engine'], $r['tokens'], $r['seconds'], $r['tokens'] / max($r['seconds'], 0.001));
    exit(0);
}
if ($cmd === 'serve') {
    $dir = model_dir($base, $pos[1] ?? fail('нужно имя модели'));
    $port = (int)($opt['port'] ?? 8770);
    if (!is_file(bin_dir($dir) . '/mir_run')) build($dir);
    $meta = json_decode((string)file_get_contents("$dir/port.json"), true);
    $meta['port'] = $port;
    file_put_contents("$dir/port.json", json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    say("служба {$meta['repo']} на 127.0.0.1:$port (остановить — Ctrl+C); ask пойдёт через неё");
    passthru(escapeshellarg(bin_dir($dir) . '/mir_run') . ' ' . escapeshellarg("$dir/out") . " --serve=$port --threads=" . (int)($opt['threads'] ?? 10) . (isset($opt['exact']) ? '' : ' --fast'));
    exit(0);
}
if ($cmd === 'list') {
    foreach (glob("$base/*/port.json") ?: [] as $f) { $m = json_decode((string)file_get_contents($f), true); printf("%-45s %-12s %-10s %s\n", basename(dirname($f)), $m['license'], $m['arch'], $m['ported']); }
    exit(0);
}
echo "php Rita/tools/port.php install <репозиторий> | ask <имя> \"вопрос\" | list\n";
