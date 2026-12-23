<?php
declare(strict_types=1);
/**
 * Слой правил: любой текст → те же номера токенов, что у модели, и обратно.
 *
 *   php tokenize.php --text="2 + 2 ="          — номера, куски, байты, обратный текст
 *   php tokenize.php --file=text.txt           — то же для файла
 *   php tokenize.php --stdin                   — то же для ввода
 *   php tokenize.php --chat="2+2=?"            — вопрос в ChatML Qwen и его токены
 *   php tokenize.php --tree=Hello              — из каких слияний собран кусок
 *   php tokenize.php --rules                   — вывести систему правил и доказательства
 *   php tokenize.php --check                   — сверить с tokenizer.json и эталоном txEncode
 *
 * Работает по распакованному дампу model.sqlite (таблицы ux_token, ux_merge,
 * ux_special, ux_alphabet, ux_pretok, ux_chat, ux_normalizer). Матриц не читает.
 *
 * Порядок правил:
 *   0. текст приводится к форме NFC (normalizer из tokenizer.json);
 *   1. особые токены — целиком, самые длинные первыми;
 *   2. образец разбиения Qwen2 (tokenizer.json → pre_tokenizer.Regex);
 *   3. байты UTF-8 → 256 видимых знаков (азбука byte-level);
 *   4. слияния BPE: пока есть соседняя пара из ux_merge — сливается пара
 *      с наименьшим рангом (все её вхождения слева направо);
 *   5. кусок → номер через ux_token; обратно — номер → кусок → байты.
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    ini_set('memory_limit', '512M');
    ini_set('pcre.backtrack_limit', '100000000');
}

function tkArgs(array $args): array
{
    $o = [];
    foreach ($args as $a) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) {
            $o[$m[1]] = $m[2] ?? '1';
        }
    }
    return $o;
}

function tkFail(string $s): never
{
    fwrite(STDERR, $s . "\n");
    exit(1);
}

function tkHome(string $p): string
{
    return str_starts_with($p, '~/') ? ((string)getenv('HOME')) . substr($p, 1) : $p;
}

/** Папка Rita/var/code/deepseek с эталоном txEncode; ищется вверх от текущего файла. */
function tkRefDir(): ?string
{
    $d = __DIR__;
    for ($i = 0; $i < 7; $i++) {
        foreach ([$d . '/Rita/var/code/deepseek', $d . '/var/code/deepseek'] as $c) {
            if (is_file($c . '/ds_text.php') && is_file($c . '/rita_runtime.php')) {
                return $c;
            }
        }
        $parent = dirname($d);
        if ($parent === $d) {
            break;
        }
        $d = $parent;
    }
    return null;
}

/** Правила из SQL в память: куски, номера, слияния, особые, азбука, разбиение, разговор. */
function tkLoad(PDO $db, array $opt = []): array
{
    $pieces = [];
    $back = [];
    $texts = [];
    $hex = [];
    $special = [];
    $isSpecial = [];
    foreach ($db->query('SELECT id, piece, bytes_hex, text, is_special FROM ux_token ORDER BY id') as $r) {
        $id = (int)$r['id'];
        $piece = (string)$r['piece'];
        $pieces[$piece] = $id;
        $back[$id] = $piece;
        $texts[$id] = $r['text'] === null ? null : (string)$r['text'];
        $hex[$id] = (string)$r['bytes_hex'];
        if ((int)$r['is_special'] === 1) {
            $isSpecial[$id] = true;
        }
    }
    foreach ($db->query('SELECT id, content FROM ux_special ORDER BY id') as $r) {
        $id = (int)$r['id'];
        $content = (string)$r['content'];
        $special[$content] = $id;
        $isSpecial[$id] = true;
    }

    $rank = [];
    $rev = [];
    foreach ($db->query('SELECT rank, pair FROM ux_merge ORDER BY rank') as $r) {
        $pair = (string)$r['pair'];
        $n = (int)$r['rank'];
        $rank[$pair] = $n;
        $ab = explode(' ', $pair, 2);
        if (count($ab) === 2) {
            $rev[$ab[0] . $ab[1]] = [$ab[0], $ab[1], $n];
        }
    }

    $alphabet = [];
    $unbytes = [];
    foreach ($db->query('SELECT char, byte FROM ux_alphabet ORDER BY byte') as $r) {
        $ch = (string)$r['char'];
        $b = (int)$r['byte'];
        $alphabet[$b] = $ch;
        $unbytes[$ch] = $b;
    }

    $pretok = [];
    try {
        foreach ($db->query('SELECT pattern FROM ux_pretok ORDER BY step') as $r) {
            $pretok[] = (string)$r['pattern'];
        }
    } catch (Throwable $e) {
        $pretok = [];
    }
    if (!$pretok) {
        throw new RuntimeException('в базе нет ux_pretok — пересоберите дамп: php Rita/tools/graph/unpack.php');
    }

    $chat = [];
    try {
        foreach ($db->query('SELECT name, value FROM ux_chat ORDER BY id') as $r) {
            $chat[(string)$r['name']] = (string)$r['value'];
        }
    } catch (Throwable $e) {
        $chat = [];
    }

    $normalizer = '';
    try {
        $row = $db->query('SELECT name FROM ux_normalizer ORDER BY id LIMIT 1')->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $normalizer = (string)$row['name'];
        }
    } catch (Throwable $e) {
        $normalizer = '';
    }

    $sp = array_keys($special);
    usort($sp, static fn(string $a, string $b): int => strlen($b) <=> strlen($a) ?: strcmp($a, $b));
    $alt = implode('|', array_map(static fn(string $s): string => preg_quote($s, "\x01"), $sp));

    $model = $db->query('SELECT * FROM ux_model LIMIT 1')->fetch();

    return [
        'db' => $db,
        'pieces' => $pieces,
        'back' => $back,
        'texts' => $texts,
        'hex' => $hex,
        'special' => $special,
        'is_special' => $isSpecial,
        'rank' => $rank,
        'rev' => $rev,
        'alphabet' => $alphabet,
        'unbytes' => $unbytes,
        'pretok' => $pretok,
        'special_alt' => $alt,
        'chat' => $chat,
        'normalizer' => $normalizer,
        'model' => $model ?: null,
        'raw_bytes' => isset($opt['raw-bytes']),
        'cache' => [],
        'gaps' => [],
    ];
}

/** Приведение текста к форме, записанной в ux_normalizer (tokenizer.json → normalizer). */
function tkNormalize(string $text, array $r): string
{
    $n = (string)($r['normalizer'] ?? '');
    if ($n === '') {
        return $text;
    }
    if (strtoupper($n) !== 'NFC') {
        throw new RuntimeException('нормализация ' . $n . ' не поддержана: знакома только NFC');
    }
    if (!class_exists('Normalizer')) {
        throw new RuntimeException('для NFC нужно расширение PHP intl');
    }
    $out = Normalizer::normalize($text, Normalizer::FORM_C);
    if ($out === false) {
        throw new RuntimeException('NFC не собрался: ' . json_encode($text, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
    }
    return $out;
}

/** Кусок текста (UTF-8) → строка видимых знаков byte-level. */
function tkBytesToSymbols(string $piece, array $r): string
{
    $out = '';
    foreach (unpack('C*', $piece) as $b) {
        if (!isset($r['alphabet'][$b])) {
            throw new RuntimeException('нет знака для байта ' . $b);
        }
        $out .= $r['alphabet'][$b];
    }
    return $out;
}

/** Слияния BPE: строка видимых знаков → номера токенов. */
function tkBpeSymbols(string $symbols, array &$r): array
{
    if (isset($r['cache'][$symbols])) {
        return $r['cache'][$symbols];
    }
    $syms = $symbols === '' ? [] : mb_str_split($symbols);
    while (count($syms) > 1) {
        $best = PHP_INT_MAX;
        $key = null;
        $n = count($syms);
        for ($i = 0; $i + 1 < $n; $i++) {
            $pk = $syms[$i] . ' ' . $syms[$i + 1];
            if (isset($r['rank'][$pk])) {
                $rk = (int)$r['rank'][$pk];
                if ($rk < $best) {
                    $best = $rk;
                    $key = $pk;
                }
            }
        }
        if ($key === null) {
            break;
        }
        $merged = [];
        $i = 0;
        while ($i < $n) {
            if ($i + 1 < $n && $syms[$i] . ' ' . $syms[$i + 1] === $key) {
                $merged[] = $syms[$i] . $syms[$i + 1];
                $i += 2;
            } else {
                $merged[] = $syms[$i];
                $i++;
            }
        }
        $syms = $merged;
    }
    $ids = [];
    foreach ($syms as $s) {
        if (!isset($r['pieces'][$s])) {
            $r['gaps'][$s] = ($r['gaps'][$s] ?? 0) + 1;
            throw new RuntimeException('нет номера для куска ' . json_encode($s, JSON_UNESCAPED_UNICODE));
        }
        $ids[] = (int)$r['pieces'][$s];
    }
    if (count($r['cache']) < 200000) {
        $r['cache'][$symbols] = $ids;
    }
    return $ids;
}

/** Разбиение текста: особые токены целиком, затем образцы Qwen2 по порядку. */
function tkSplit(string $text, array $r): array
{
    $parts = [$text];
    if ($r['special_alt'] !== '') {
        $sp = preg_split("\x01(" . $r['special_alt'] . ")\x01u", $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        if ($sp === false) {
            throw new RuntimeException('разбиение по особым: ' . preg_last_error_msg());
        }
        $parts = $sp;
    }
    $out = [];
    foreach ($parts as $part) {
        if (isset($r['special'][$part])) {
            $out[] = ['special' => true, 'piece' => $part];
            continue;
        }
        $pieces = [$part];
        foreach ($r['pretok'] as $pat) {
            $next = [];
            foreach ($pieces as $p) {
                $sp = preg_split("\x01(" . $pat . ")\x01u", $p, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
                if ($sp === false) {
                    throw new RuntimeException('разбиение по образцу: ' . preg_last_error_msg());
                }
                foreach ($sp as $q) {
                    $next[] = $q;
                }
            }
            $pieces = $next;
        }
        foreach ($pieces as $p) {
            $out[] = ['special' => false, 'piece' => $p];
        }
    }
    return $out;
}

/** Сырые байты: каждый байт — отдельный токен. Не поведение модели, честный байтовый режим. */
function tkEncodeRaw(string $bytes, array &$r): array
{
    $ids = [];
    foreach (unpack('C*', $bytes) as $b) {
        $ch = $r['alphabet'][$b] ?? null;
        if ($ch === null || !isset($r['pieces'][$ch])) {
            throw new RuntimeException('нет байтового токена ' . $b);
        }
        $ids[] = (int)$r['pieces'][$ch];
    }
    return $ids;
}

/** Текст → номера токенов. */
function tkEncode(string $text, array &$r): array
{
    if ($text === '') {
        return [];
    }
    if (preg_match('//u', $text) !== 1) {
        if (!empty($r['raw_bytes'])) {
            return tkEncodeRaw($text, $r);
        }
        throw new RuntimeException('текст не в UTF-8; для сырых байтов добавьте --raw-bytes');
    }
    $text = tkNormalize($text, $r);
    $ids = [];
    foreach (tkSplit($text, $r) as $p) {
        if ($p['special']) {
            $ids[] = (int)$r['special'][$p['piece']];
            continue;
        }
        $sym = tkBytesToSymbols($p['piece'], $r);
        foreach (tkBpeSymbols($sym, $r) as $id) {
            $ids[] = $id;
        }
    }
    return $ids;
}

/** Номера → текст: обычные куски — обратно в байты, особые — как есть. */
function tkDecode(array $ids, array $r): string
{
    if (!array_is_list($ids)) throw new InvalidArgumentException('invalid_token_id_list');
    $out = '';
    $buf = '';
    foreach ($ids as $id) {
        if (!is_int($id) || $id < 0) throw new InvalidArgumentException('invalid_token_id');
        if (!isset($r['back'][$id])) {
            throw new RuntimeException('нет куска для номера ' . $id);
        }
        $piece = (string)$r['back'][$id];
        if (isset($r['is_special'][$id])) {
            $out .= $buf . $piece;
            $buf = '';
            continue;
        }
        foreach (mb_str_split($piece) as $ch) {
            if (!isset($r['unbytes'][$ch])) {
                throw new RuntimeException('нет байта для знака ' . json_encode($ch, JSON_UNESCAPED_UNICODE));
            }
            $buf .= chr((int)$r['unbytes'][$ch]);
        }
    }
    return $out . $buf;
}

/** Номера → строки для показа: номер, кусок, байты, текст. */
function tkTokens(array $ids, array $r): array
{
    if (!array_is_list($ids)) throw new InvalidArgumentException('invalid_token_id_list');
    $out = [];
    foreach ($ids as $id) {
        if (!is_int($id) || $id < 0) throw new InvalidArgumentException('invalid_token_id');
        if (!isset($r['back'][$id])) throw new RuntimeException('unknown_token_id:' . $id);
        $piece = (string)$r['back'][$id];
        $special = isset($r['is_special'][$id]);
        $out[] = [
            'id' => $id,
            'piece' => $piece,
            'text' => $special ? $piece : ($r['texts'][$id] ?? null),
            'bytes_hex' => (string)($r['hex'][$id] ?? bin2hex($piece)),
            'special' => $special,
        ];
    }
    return $out;
}

/** Разговор Qwen2.5 (ChatML из tokenizer_config.json): system, user, начало ответа. */
function tkChat(string $system, string $user, array $r): string
{
    $c = $r['chat'];
    if (!$c || !isset($c['turn_start'], $c['role_sep'], $c['turn_end'], $c['role_user'])) {
        throw new RuntimeException('в дампе нет ux_chat');
    }
    if ($system === '') {
        $system = (string)($c['system_default'] ?? '');
    }
    return $c['turn_start'] . (string)($c['role_system'] ?? 'system') . $c['role_sep']
        . $system . $c['turn_end']
        . $c['turn_start'] . $c['role_user'] . $c['role_sep']
        . $user . $c['turn_end']
        . $c['turn_start'] . (string)($c['role_assistant'] ?? 'assistant') . $c['role_sep'];
}

/** Дерево слияний куска: из чего собран токен. */
function tkTreeLines(array $r, string $piece, int $depth = 0): array
{
    $pad = str_repeat('  ', $depth);
    $label = json_encode($piece, JSON_UNESCAPED_UNICODE);
    $id = $r['pieces'][$piece] ?? null;
    if (!isset($r['rev'][$piece])) {
        if (mb_strlen($piece) === 1) {
            $b = $r['unbytes'][$piece] ?? null;
            return [$pad . $label . ' — ' . ($b === null ? 'нет байта' : sprintf('байт %d (0x%02x)', $b, $b))];
        }
        return [$pad . $label . ' — нет слияния (недостающее правило)'];
    }
    [$a, $b, $rank] = $r['rev'][$piece];
    $lines = [$pad . $label . ' — номер ' . ($id ?? '?') . ', слияние ' . $rank];
    foreach (tkTreeLines($r, $a, $depth + 1) as $l) {
        $lines[] = $l;
    }
    foreach (tkTreeLines($r, $b, $depth + 1) as $l) {
        $lines[] = $l;
    }
    return $lines;
}

/** Класс первого байта куска: граница слова, буква, цифра, знак, обломок UTF-8. */
function tkCategory(string $piece, array $r): string
{
    $first = mb_substr($piece, 0, 1);
    $b = $r['unbytes'][$first] ?? null;
    if ($b === null) {
        return 'other';
    }
    if ($b === 32 || $b === 9 || $b === 10 || $b === 13) {
        return 'space';
    }
    if ($b >= 48 && $b <= 57) {
        return 'digit';
    }
    if (($b >= 65 && $b <= 90) || ($b >= 97 && $b <= 122)) {
        return 'letter';
    }
    if ($b >= 128) {
        return 'fragment';
    }
    if (($b >= 33 && $b <= 47) || ($b >= 58 && $b <= 64) || ($b >= 91 && $b <= 96) || ($b >= 123 && $b <= 126)) {
        return 'punct';
    }
    return 'other';
}

/** Разбор правил и доказательства: азбука, слияния, замыкание, деревья. */
function tkAnalyze(array &$r): array
{
    $nTokens = count($r['back']);
    $nSpecial = count($r['special']);
    $nNormal = $nTokens - $nSpecial;
    $nMerge = count($r['rank']);
    $nAlpha = count($r['alphabet']);

    $bij = ($nAlpha === 256 && count(array_unique($r['alphabet'])) === 256);
    for ($b = 0; $b < 256; $b++) {
        if (!isset($r['alphabet'][$b]) || ($r['unbytes'][$r['alphabet'][$b]] ?? null) !== $b) $bij = false;
    }
    $alphaExamples = [];
    foreach ([0, 9, 10, 13, 32, 33, 48, 65, 97, 127, 160, 161, 208, 255] as $b) {
        $ch = $r['alphabet'][$b] ?? null;
        if ($ch === null || ($r['unbytes'][$ch] ?? null) !== $b) {
            $bij = false;
        }
        $alphaExamples[] = ['byte' => $b, 'hex' => sprintf('%02x', $b), 'char' => $ch];
    }
    $byteIds = [];
    $byteMissing = [];
    for ($b = 0; $b < 256; $b++) {
        $ch = $r['alphabet'][$b] ?? null;
        if ($ch === null || !isset($r['pieces'][$ch])) {
            $byteMissing[] = $b;
        } else {
            $byteIds[] = (int)$r['pieces'][$ch];
        }
    }
    sort($byteIds);
    $byteIdsOk = ($byteIds === range(0, 255));

    $rankValues = array_values($r['rank']);
    sort($rankValues);
    $ranksOk = ($rankValues === ($nMerge === 0 ? [] : range(0, $nMerge - 1)));
    $pairSpaceBad = [];
    $partsMissing = [];
    $resultsMissing = [];
    $resultIdBad = [];
    $duplicates = [];
    $cats = ['space' => 0, 'letter' => 0, 'digit' => 0, 'punct' => 0, 'fragment' => 0, 'other' => 0];
    $lenDist = [];
    $depth = [];
    foreach ($r['alphabet'] as $ch) {
        $depth[$ch] = 0;
    }
    $depthMax = 0;
    $deepest = null;
    $seenResult = [];
    foreach ($r['rank'] as $pair => $rank) {
        $pair = (string)$pair;
        $rank = (int)$rank;
        if (substr_count($pair, ' ') !== 1) {
            $pairSpaceBad[] = $pair;
            continue;
        }
        [$a, $b] = explode(' ', $pair, 2);
        if (!isset($r['pieces'][$a]) || !isset($r['pieces'][$b])) {
            $partsMissing[] = $pair;
        }
        $res = $a . $b;
        $id = $r['pieces'][$res] ?? null;
        if ($id === null) {
            $resultsMissing[] = $pair;
        } elseif ((int)$id !== 256 + $rank) {
            $resultIdBad[] = ['pair' => $pair, 'id' => (int)$id, 'expected' => 256 + $rank];
        }
        if (isset($seenResult[$res])) {
            $duplicates[$res] = ($duplicates[$res] ?? 1) + 1;
        } else {
            $seenResult[$res] = 1;
        }
        $cats[tkCategory($a, $r)]++;
        $len = mb_strlen($res);
        $lenDist[$len] = ($lenDist[$len] ?? 0) + 1;
        if (isset($depth[$a], $depth[$b])) {
            $d = 1 + max($depth[$a], $depth[$b]);
            $depth[$res] = $d;
            if ($d > $depthMax) {
                $depthMax = $d;
                $deepest = $res;
            }
        }
    }
    ksort($lenDist);
    $depthMissing = $nMerge - count($depth) + count($r['alphabet']);

    $unreachable = [];
    $unreachableCount = 0;
    $checked = 0;
    foreach ($r['pieces'] as $piece => $id) {
        $piece = (string)$piece;
        if (isset($r['special'][$piece])) {
            continue;
        }
        $checked++;
        try {
            $ids = tkBpeSymbols($piece, $r);
        } catch (Throwable $e) {
            $ids = [];
        }
        if ($ids !== [(int)$id]) {
            $unreachableCount++;
            if (count($unreachable) < 10) {
                $unreachable[] = ['id' => (int)$id, 'piece' => $piece, 'got' => $ids];
            }
        }
    }

    $trees = [];
    foreach (['Hello', ' the', 'ĠĠ', '2', 'Привет', 'При', '中国'] as $sample) {
        $piece = null;
        if (isset($r['pieces'][$sample])) {
            $piece = $sample;
        } else {
            $st = $r['db']->prepare('SELECT piece FROM ux_token WHERE text = ? LIMIT 1');
            $st->execute([$sample]);
            $row = $st->fetch();
            if ($row) {
                $piece = (string)$row['piece'];
            }
        }
        if ($piece !== null) {
            $trees[$sample] = tkTreeLines($r, $piece);
        }
    }

    return [
        'counts' => [
            'tokens' => $nTokens,
            'normal' => $nNormal,
            'special' => $nSpecial,
            'merges' => $nMerge,
            'alphabet' => $nAlpha,
        ],
        'alphabet' => [
            'n' => $nAlpha,
            'bijection' => $bij,
            'examples' => $alphaExamples,
            'byte_tokens' => count($byteIds),
            'byte_ids_ok' => $byteIdsOk,
            'byte_missing' => $byteMissing,
        ],
        'merges' => [
            'n' => $nMerge,
            'ranks_ok' => $ranksOk,
            'pair_space_bad' => $pairSpaceBad,
            'parts_missing' => $partsMissing,
            'results_missing' => $resultsMissing,
            'result_id_bad' => $resultIdBad,
            'duplicates' => $duplicates,
            'categories' => $cats,
            'lengths' => $lenDist,
            'depth_max' => $depthMax,
            'deepest' => $deepest,
            'depth_missing' => $depthMissing,
        ],
        'vocab' => [
            'checked' => $checked,
            'reachable' => $checked - $unreachableCount,
            'unreachable_count' => $unreachableCount,
            'unreachable' => $unreachable,
        ],
        'specials' => array_map(
            static fn(string $s, int $id): array => ['id' => $id, 'content' => $s],
            array_keys($r['special']),
            array_values($r['special'])
        ),
        'pretok' => $r['pretok'],
        'chat' => $r['chat'],
        'normalizer' => (string)($r['normalizer'] ?? ''),
        'trees' => $trees,
    ];
}

function tkFmt(int $n): string
{
    return number_format($n, 0, '.', ' ');
}

/** Система правил в Markdown с числами и доказательствами. */
function tkRulesMarkdown(array $a, array $r, string $dbPath): string
{
    $c = $a['counts'];
    $md = "# Правила токенизации\n\n";
    $md .= 'Модель: **' . ((string)($r['model']['name'] ?? '?')) . '**; дамп: `' . $dbPath . '`; дата: ' . date('c') . ".\n\n";
    $md .= "Слой читает правила из SQL и превращает любой текст в те же номера, что у модели. Матриц нет.\n\n";
    $md .= "```bash\nphp tokenize.php --text=\"2 + 2 =\"\nphp tokenize.php --chat=\"2+2=?\"\nphp tokenize.php --tree=Hello\nphp tokenize.php --check\n```\n\n";

    $md .= "## Что доказано\n\n| Правило | Проверка | Итог |\n| --- | --- | --- |\n";
    $md .= '| Нормализация | текст приводится к форме из `tokenizer.json` | ' . ($a['normalizer'] === '' ? 'не задана' : '`' . $a['normalizer'] . '`') . " |\n";
    $md .= '| Азбука | 256 байт ↔ 256 видимых знаков, обратное отображение совпадает | ' . ($a['alphabet']['bijection'] ? 'да' : '**НЕТ**') . " |\n";
    $md .= '| Байтовые токены | номера всех 256 знаков — ровно 0…255 | ' . ($a['alphabet']['byte_ids_ok'] ? 'да' : '**НЕТ**') . " |\n";
    $md .= '| Ранги слияний | 0…' . tkFmt(max(0, $c['merges'] - 1)) . ', без пропусков | ' . ($a['merges']['ranks_ok'] ? 'да' : '**НЕТ**') . " |\n";
    $md .= '| Части слияний | каждый левый и правый кусок есть в словаре | ' . (!$a['merges']['parts_missing'] ? 'да' : '**НЕТ**') . " |\n";
    $md .= '| Результаты слияний | каждый результат есть в словаре, номер = 256 + ранг | ' . ((!$a['merges']['results_missing'] && !$a['merges']['result_id_bad']) ? 'да' : '**НЕТ**') . " |\n";
    $md .= '| Замыкание | каждый обычный токен собирается BPE из своего куска | ' . (!$a['vocab']['unreachable'] ? 'да (' . tkFmt($a['vocab']['checked']) . ')' : '**НЕТ** (' . count($a['vocab']['unreachable']) . '+ расхождений)') . " |\n\n";

    $md .= "## 1. Нормализация и азбука\n\n";
    $md .= 'Перед разбором текст приводится к форме ' . ($a['normalizer'] === '' ? 'как есть (нормализация не задана)' : '`' . $a['normalizer'] . '`') . ".\n";
    $md .= "Это правило `tokenizer.json → normalizer`; оно склеивает составные знаки (например, буква с отдельным знаком ударения — один знак).\n\n";
    $md .= 'Каждый байт текста заменяется видимым знаком: ' . $a['alphabet']['n'] . " знаков, отображение взаимно однозначное.\n";
    $md .= "Примеры:\n\n| Байт | Hex | Знак |\n| --- | --- | --- |\n";
    foreach ($a['alphabet']['examples'] as $e) {
        $md .= '| ' . $e['byte'] . ' | `' . $e['hex'] . '` | `' . $e['char'] . '` |' . "\n";
    }
    $md .= "\nБайтовые токены занимают номера 0…255; их порядок не совпадает с порядком байтов.\n\n";

    $md .= "## 2. Границы\n\n";
    $md .= "Текст сначала делится на особые токены, затем одним образцом Qwen2:\n\n```\n";
    $md .= implode("\n", $a['pretok']) . "\n```\n\n";
    $md .= "Образец задаёт: сокращения (`'s`, `'t`, …), слово с необязательным ведущим не-буквенным знаком,\n";
    $md .= "одну цифру, серию знаков, переводы строк и пробелы. Это правило границ, а не список слов.\n\n";

    $md .= "## 3. Слияния\n\n";
    $md .= 'Всего ' . tkFmt($c['merges']) . " правил. Каждое правило — пара «левый кусок + правый кусок» с рангом;\n";
    $md .= "сливается пара с наименьшим рангом, все её вхождения слева направо. Проверки:\n\n";
    $md .= '- пар с лишними пробелами: ' . count($a['merges']['pair_space_bad']) . ";\n";
    $md .= '- частей, которых нет в словаре: ' . count($a['merges']['parts_missing']) . ";\n";
    $md .= '- результатов, которых нет в словаре: ' . count($a['merges']['results_missing']) . ";\n";
    $md .= '- результатов с номером не 256 + ранг: ' . count($a['merges']['result_id_bad']) . ";\n";
    $md .= '- повторяющихся результатов: ' . count($a['merges']['duplicates']) . ";\n";
    $md .= '- глубина дерева: ' . $a['merges']['depth_max'] . '; самый глубокий — `' . (string)$a['merges']['deepest'] . "`.\n\n";
    $md .= "Категории левого куска (граница слова видна по первому байту):\n\n| Категория | Правил |\n| --- | --- |\n";
    $names = ['space' => 'пробел / перевод строки', 'letter' => 'латинская буква', 'digit' => 'цифра', 'punct' => 'знак', 'fragment' => 'обломок UTF-8', 'other' => 'прочее'];
    foreach ($a['merges']['categories'] as $k => $v) {
        $md .= '| ' . ($names[$k] ?? $k) . ' | ' . tkFmt($v) . " |\n";
    }
    $md .= "\nДлины результатов (в байтах), по группам:\n\n| Длина | Правил |\n| --- | --- |\n";
    $buckets = ['2' => 0, '3–4' => 0, '5–8' => 0, '9–16' => 0, '17–32' => 0, '33–64' => 0, '65 и больше' => 0];
    foreach ($a['merges']['lengths'] as $k => $v) {
        if ($k <= 2) {
            $buckets['2'] += $v;
        } elseif ($k <= 4) {
            $buckets['3–4'] += $v;
        } elseif ($k <= 8) {
            $buckets['5–8'] += $v;
        } elseif ($k <= 16) {
            $buckets['9–16'] += $v;
        } elseif ($k <= 32) {
            $buckets['17–32'] += $v;
        } elseif ($k <= 64) {
            $buckets['33–64'] += $v;
        } else {
            $buckets['65 и больше'] += $v;
        }
    }
    foreach ($buckets as $k => $v) {
        $md .= '| ' . $k . ' | ' . tkFmt($v) . " |\n";
    }
    $md .= "\n";

    $md .= "## 4. Словарь\n\n";
    $md .= 'Обычных токенов: ' . tkFmt($c['normal']) . '; особых: ' . tkFmt($c['special']) . ".\n";
    $md .= 'Каждый обычный токен проверен обратным слиянием: собрано ' . tkFmt($a['vocab']['reachable']) . ' из ' . tkFmt($a['vocab']['checked']) . ".\n\n";
    if ($a['vocab']['unreachable']) {
        $md .= "Не собрались:\n\n";
        foreach ($a['vocab']['unreachable'] as $u) {
            $md .= '- номер ' . $u['id'] . ', кусок `' . $u['piece'] . "`\n";
        }
        $md .= "\n";
    }

    $md .= "## 5. Особые токены\n\n| Номер | Текст |\n| --- | --- |\n";
    foreach ($a['specials'] as $s) {
        $md .= '| ' . $s['id'] . ' | `' . $s['content'] . "` |\n";
    }
    $md .= "\n";

    $md .= "## 6. Разговор\n\n";
    if ($a['chat']) {
        $md .= "Правила ChatML из `tokenizer_config.json`:\n\n| Имя | Значение |\n| --- | --- |\n";
        foreach ($a['chat'] as $k => $v) {
            $md .= '| `' . $k . '` | `' . str_replace(["\n", '|'], ['\\n', '\\|'], $v) . "` |\n";
        }
        $md .= "\n";
    } else {
        $md .= "В дампе нет `ux_chat` — разговор не задан.\n\n";
    }

    $md .= "## 7. Порядок работы\n\n";
    $md .= "1. Особые токены — целиком, самые длинные первыми.\n";
    $md .= "2. Образец границ Qwen2.\n";
    $md .= "3. Байты UTF-8 → видимые знаки.\n";
    $md .= "4. Слияния BPE по рангу.\n";
    $md .= "5. Кусок → номер; обратно — номер → кусок → байты.\n\n";
    $md .= "Обратный проход: номер → кусок → байты; особые токены возвращаются как есть.\n\n";

    $md .= "## 8. Примеры\n\n| Текст | Номера | Куски |\n| --- | --- | --- |\n";
    $samples = [
        '2 + 2 =',
        'Привет, мир!',
        '你好，世界！',
        'Hello',
        '<|im_start|>user<|im_end|>',
        "e\u{0301}",
    ];
    foreach ($samples as $sample) {
        try {
            $ids = tkEncode($sample, $r);
            $words = [];
            foreach (tkTokens($ids, $r) as $t) {
                $words[] = $t['text'] === null ? $t['bytes_hex'] : $t['text'];
            }
            $cell = static fn(string $s): string => str_replace('|', '\\|', $s);
            $md .= '| `' . $cell($sample) . '` | ' . implode(',', $ids) . ' | `'
                . $cell(implode(' · ', $words)) . "` |\n";
        } catch (Throwable $e) {
            $md .= '| `' . $sample . '` | ошибка: ' . $e->getMessage() . " | |\n";
        }
    }
    $md .= "\n";

    $md .= "## 9. Деревья слияний\n\n";
    foreach ($a['trees'] as $sample => $lines) {
        $md .= '### ' . json_encode($sample, JSON_UNESCAPED_UNICODE) . "\n\n```\n" . implode("\n", $lines) . "\n```\n\n";
    }

    $md .= "## 10. Источники и метод\n\n";
    $md .= "- `raw/tokenizer.json` — словарь, слияния, образец разбиения, добавленные токены;\n";
    $md .= "- `raw/tokenizer_config.json` — особые токены и шаблон разговора;\n";
    $md .= "- `out/ds.sqlite` — таблицы порта `ds_vocab`, `ds_merge`, `ds_special`, `ds_pretok`;\n";
    $md .= "- `model.sqlite` — распакованные правила `ux_token`, `ux_merge`, `ux_special`, `ux_alphabet`, `ux_pretok`, `ux_chat`.\n\n";
    $md .= "Метод: известный текст (сверка словаря и слияний с `tokenizer.json`), порядок номеров\n";
    $md .= "байтовых токенов, подстановка байт ↔ знаки, разбор границ по образцу, проверка замыкания\n";
    $md .= "каждого токена и обратимости текста. Это не гадание: каждое правило проверяемо на данных.\n";
    return $md;
}

/** Сверка с независимыми источниками: tokenizer.json, эталон txEncode, обратимость. */
function tkCheck(PDO $db, array &$r, string $dbPath, array $a, array $opt): array
{
    $sections = [];
    $add = static function (string $name, ?bool $ok, string $detail, array $bad = []) use (&$sections): void {
        $sections[] = ['name' => $name, 'ok' => $ok, 'detail' => $detail, 'bad' => array_slice($bad, 0, 10)];
        printf("%-34s %-12s %s\n", $name, $ok === null ? 'не проверено' : ($ok ? 'да' : 'НЕТ'), $detail);
        foreach (array_slice($bad, 0, 5) as $b) {
            echo '    ', $b, "\n";
        }
    };

    $source = tkHome((string)($r['model']['source'] ?? ''));
    $raw = $source . '/raw/tokenizer.json';
    if (!is_file($raw)) {
        $add('Словарь ↔ tokenizer.json', false, 'нет файла ' . $raw);
    } else {
        $j = json_decode((string)file_get_contents($raw), true);
        if (!is_array($j)) {
            $add('Словарь ↔ tokenizer.json', false, 'файл не разобрался');
        } else {
            $hv = $j['model']['vocab'] ?? [];
            $bad = [];
            foreach ($hv as $piece => $id) {
                $piece = (string)$piece;
                if (!isset($r['pieces'][$piece]) || (int)$r['pieces'][$piece] !== (int)$id) {
                    if (count($bad) < 10) {
                        $bad[] = 'кусок ' . json_encode($piece, JSON_UNESCAPED_UNICODE) . ' → ' . $id;
                    }
                }
            }
            $add('Словарь ↔ tokenizer.json', !$bad, tkFmt(count($hv)) . ' кусков', $bad);

            $hm = $j['model']['merges'] ?? [];
            $bad = [];
            foreach ($hm as $rank => $m) {
                $pair = is_array($m) ? implode(' ', $m) : (string)$m;
                if (!isset($r['rank'][$pair]) || (int)$r['rank'][$pair] !== (int)$rank) {
                    if (count($bad) < 10) {
                        $bad[] = 'ранг ' . $rank . ': ' . $pair;
                    }
                }
            }
            $add('Слияния ↔ tokenizer.json', !$bad, tkFmt(count($hm)) . ' слияний', $bad);

            $ha = $j['added_tokens'] ?? [];
            $bad = [];
            foreach ($ha as $t) {
                $content = (string)($t['content'] ?? '');
                $id = (int)($t['id'] ?? -1);
                if (($r['special'][$content] ?? null) !== $id) {
                    if (count($bad) < 10) {
                        $bad[] = 'особый ' . $id . ' ' . $content;
                    }
                }
            }
            $add('Особые ↔ added_tokens', !$bad, tkFmt(count($ha)) . ' особых', $bad);

            $hp = (string)($j['pre_tokenizer']['pretokenizers'][0]['pattern']['Regex'] ?? '');
            $same = ($hp !== '' && $hp === ($r['pretok'][0] ?? ''));
            $add('Образец границ ↔ tokenizer.json', $same, $same ? 'строки совпали' : 'образцы различаются');

            $hn = (string)($j['normalizer']['type'] ?? '');
            $mine = (string)($r['normalizer'] ?? '');
            $normOk = ($hn === '' && $mine === '') || ($hn !== '' && $hn === $mine);
            $normDetail = 'tokenizer.json: ' . ($hn === '' ? 'нет' : $hn) . '; дамп: ' . ($mine === '' ? 'нет' : $mine);
            $badNorm = [];
            if ($normOk && $mine !== '') {
                try {
                    $probe = tkNormalize("e\u{0301}", $r);
                    if ($probe !== "\u{00E9}") {
                        $normOk = false;
                        $badNorm[] = 'NFC не склеил букву с ударением';
                    }
                } catch (Throwable $e) {
                    $normOk = false;
                    $badNorm[] = $e->getMessage();
                }
            }
            $add('Нормализация ↔ tokenizer.json', $normOk, $normDetail, $badNorm);
        }
    }

    $u = $a['vocab']['unreachable'];
    $add('Замыкание словаря', !$u, tkFmt($a['vocab']['reachable']) . ' из ' . tkFmt($a['vocab']['checked']) . ' собраны', array_map(
        static fn(array $x): string => 'номер ' . $x['id'] . ' ' . $x['piece'],
        $u
    ));

    $corpus = [
        'пусто' => '',
        'числа' => '2 + 2 = 4',
        'русский' => 'Привет, мир! Как дела?',
        'английский' => 'The quick brown fox jumps over the lazy dog.',
        'сокращения' => "I'm sure we'll see it's done, isn't it?",
        'китайский' => '你好，世界！这是一个测试。',
        'эмодзи' => '🙂🚀🌍👨‍👩‍👧‍👦',
        'пробелы' => "a  b\tc\n\nd\r\ne",
        'узкие пробелы' => "a\u{00A0}b\u{2003}c\u{3000}d",
        'код' => "function f(int \$x): int { return \$x + 1; }",
        'особые' => '<|im_start|>user<|im_end|>',
        'длинное' => str_repeat('токенизация ', 20),
        'смесь' => 'Мир 4D: 2+2=4, π≈3.14159, 🚀',
        'не NFC' => "e\u{0301}\u{0323} n\u{0303}",
    ];

    $refTables = null;
    $refDir = tkRefDir();
    if ($refDir !== null) {
        require_once $refDir . '/rita_runtime.php';
        require_once $refDir . '/ds_text.php';
        $out = $source . '/out';
        if (is_file($out . '/ds.sqlite')) {
            $refTables = txTables($out);
        }
    }

    $badRound = [];
    $badRef = [];
    $n = 0;
    foreach ($corpus as $name => $text) {
        $n++;
        try {
            $norm = tkNormalize($text, $r);
            $ids = tkEncode($text, $r);
            $back = tkDecode($ids, $r);
        } catch (Throwable $e) {
            $badRound[] = $name . ': ' . $e->getMessage();
            continue;
        }
        if ($back !== $norm) {
            $badRound[] = $name . ': обратно не совпало с ' . ($norm === $text ? 'текстом' : 'нормализованным текстом');
        }
        if ($refTables !== null) {
            try {
                $ref = txEncode($norm, $refTables);
            } catch (Throwable $e) {
                $ref = null;
            }
            if ($ref !== $ids) {
                $badRef[] = $name . ': ' . json_encode($ids) . ' ≠ ' . json_encode($ref);
            }
        }
    }
    $add('Обратимость текста', !$badRound, $n . ' текстов' . ($r['normalizer'] !== '' ? ', обратно — к NFC' : ''), $badRound);
    if ($refTables === null) {
        $add('Сверка с txEncode', null, 'эталон ds_text.php не найден');
    } else {
        $add('Сверка с txEncode', !$badRef, $n . ' текстов' . ($r['normalizer'] !== '' ? ', текст после NFC' : ''), $badRef);
    }

    $okChat = false;
    $chatDetail = 'нет ux_chat';
    if ($r['chat']) {
        $chat = tkChat('', '2+2=?', $r);
        $expected = '<|im_start|>system' . "\n"
            . 'You are Qwen, created by Alibaba Cloud. You are a helpful assistant.' . '<|im_end|>' . "\n"
            . '<|im_start|>user' . "\n" . '2+2=?' . '<|im_end|>' . "\n"
            . '<|im_start|>assistant' . "\n";
        $okChat = ($chat === $expected);
        $chatDetail = $okChat ? 'ChatML Qwen2.5' : 'собранный разговор не совпал с шаблоном';
        if ($refDir !== null && function_exists('txChat')) {
            try {
                $old = txChat('', '2+2=?');
                if ($old !== $chat) {
                    $chatDetail .= '; порт txChat — DeepSeek, это другой шаблон';
                }
            } catch (Throwable $e) {
                $chatDetail .= '; txChat не вызвался';
            }
        }
    }
    $add('Разговор Qwen2.5', $okChat, $chatDetail);

    $all = true;
    foreach ($sections as $s) {
        if ($s['ok'] === false) {
            $all = false;
        }
    }
    $report = [
        'created' => date('c'),
        'model' => (string)($r['model']['name'] ?? '?'),
        'db' => $dbPath,
        'ok' => $all,
        'sections' => $sections,
        'rules' => $a,
    ];
    $outDir = rtrim(tkHome((string)($opt['out'] ?? dirname($dbPath))), '/');
    file_put_contents($outDir . '/tokenizer-check.json', json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    $md = "# Сверка слоя токенизации\n\n";
    $md .= 'Модель: **' . $report['model'] . '**; дамп: `' . $dbPath . '`; дата: ' . $report['created'] . ".\n\n";
    $md .= "| Раздел | Итог | Подробности |\n| --- | --- | --- |\n";
    foreach ($sections as $s) {
        $md .= '| ' . $s['name'] . ' | ' . ($s['ok'] === null ? 'не проверено' : ($s['ok'] ? 'да' : '**НЕТ**')) . ' | '
            . str_replace('|', '\\|', $s['detail']) . " |\n";
    }
    foreach ($sections as $s) {
        if ($s['bad']) {
            $md .= "\n## " . $s['name'] . "\n\n";
            foreach ($s['bad'] as $b) {
                $md .= '- ' . $b . "\n";
            }
        }
    }
    $md .= "\n" . ($all ? "**Итог: слой совпадает с источниками.**\n" : "**Итог: есть расхождения — см. разделы.**\n");
    file_put_contents($outDir . '/tokenizer-check.md', $md);

    return $report;
}

function tkUsage(): void
{
    echo "php tokenize.php --text=\"...\" | --file=... | --stdin | --chat=\"...\" | --batch\n";
    echo "               [--system=\"...\"] [--json | --ids-only] [--raw-bytes]\n";
    echo "               [--tree=слово | --tree-id=номер] [--rules] [--check] [--db=...] [--out=...]\n";
    echo "  --batch читает по строке на текст: строка — JSON-строка, ответ — JSON-массив номеров.\n";
}

function tkMain(array $argv): void
{
    $opt = tkArgs(array_slice($argv, 1));
    $dbPath = (string)($opt['db'] ?? '');
    if ($dbPath === '') {
        $candidate = __DIR__ . '/model.sqlite';
        if (is_file($candidate)) {
            $dbPath = $candidate;
        }
    }
    if ($dbPath === '' || !is_file($dbPath)) {
        tkFail('нужно --db=<model.sqlite>');
    }
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    try {
        $r = tkLoad($db, $opt);
    } catch (Throwable $e) {
        tkFail($e->getMessage());
    }

    if (isset($opt['rules'])) {
        $a = tkAnalyze($r);
        $outDir = rtrim(tkHome((string)($opt['out'] ?? dirname($dbPath))), '/');
        file_put_contents($outDir . '/tokenizer-rules.json', json_encode($a, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        file_put_contents($outDir . '/tokenizer-rules.md', tkRulesMarkdown($a, $r, $dbPath));
        echo 'правила: ', tkFmt($a['counts']['merges']), ' слияний; токенов: ', tkFmt($a['counts']['tokens']), "\n";
        echo 'замыкание: ', tkFmt($a['vocab']['reachable']), ' из ', tkFmt($a['vocab']['checked']), "\n";
        echo 'отчёт: ', $outDir, "/tokenizer-rules.md\n";
        return;
    }

    if (isset($opt['check'])) {
        $a = tkAnalyze($r);
        $rep = tkCheck($db, $r, $dbPath, $a, $opt);
        echo "\n", $rep['ok'] ? 'итог: слой совпадает с источниками' : 'итог: есть расхождения', "\n";
        echo 'отчёт: ', rtrim(tkHome((string)($opt['out'] ?? dirname($dbPath))), '/'), "/tokenizer-check.md\n";
        return;
    }

    if (isset($opt['batch'])) {
        while (($line = fgets(STDIN)) !== false) {
            $line = rtrim($line, "\r\n");
            if ($line === '') {
                echo "[]\n";
                continue;
            }
            $text = json_decode($line, true);
            if (!is_string($text)) {
                echo json_encode(['error' => 'строка не JSON-строка'], JSON_UNESCAPED_UNICODE), "\n";
                continue;
            }
            try {
                echo json_encode(tkEncode($text, $r)), "\n";
            } catch (Throwable $e) {
                echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE), "\n";
            }
        }
        return;
    }

    if (isset($opt['tree']) || isset($opt['tree-id'])) {
        $piece = null;
        if (isset($opt['tree-id'])) {
            $id = (int)$opt['tree-id'];
            if (!isset($r['back'][$id])) {
                tkFail('нет номера ' . $id);
            }
            $piece = (string)$r['back'][$id];
        } else {
            $word = (string)$opt['tree'];
            if (isset($r['pieces'][$word])) {
                $piece = $word;
            } else {
                $st = $db->prepare('SELECT piece FROM ux_token WHERE text = ? LIMIT 1');
                $st->execute([$word]);
                $row = $st->fetch();
                if (!$row) {
                    tkFail('нет слова ' . json_encode($word, JSON_UNESCAPED_UNICODE));
                }
                $piece = (string)$row['piece'];
            }
        }
        echo implode("\n", tkTreeLines($r, $piece)), "\n";
        return;
    }

    $text = null;
    if (isset($opt['chat'])) {
        $text = tkChat((string)($opt['system'] ?? ''), (string)$opt['chat'], $r);
    } elseif (isset($opt['text'])) {
        $text = (string)$opt['text'];
    } elseif (isset($opt['file'])) {
        $file = tkHome((string)$opt['file']);
        $text = @file_get_contents($file);
        if ($text === false) {
            tkFail('не прочитать файл: ' . $file);
        }
    } elseif (isset($opt['stdin'])) {
        $text = (string)stream_get_contents(STDIN);
    }
    if ($text === null) {
        tkUsage();
        return;
    }

    try {
        $norm = tkNormalize($text, $r);
        $ids = tkEncode($text, $r);
        $back = tkDecode($ids, $r);
    } catch (Throwable $e) {
        tkFail($e->getMessage());
    }

    if (isset($opt['ids-only'])) {
        echo json_encode($ids, JSON_THROW_ON_ERROR), "\n";
        return;
    }

    if (isset($opt['json'])) {
        echo json_encode([
            'text' => $text,
            'normalized' => $norm,
            'ids' => $ids,
            'tokens' => tkTokens($ids, $r),
            'decoded' => $back,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
        return;
    }

    echo 'текст: ', json_encode($text, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
    if ($norm !== $text) {
        echo 'после NFC: ', json_encode($norm, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
    }
    echo 'номера (', count($ids), '): ', implode(',', $ids), "\n";
    foreach (tkTokens($ids, $r) as $t) {
        $word = $t['text'] === null ? '<' . $t['bytes_hex'] . '>' : json_encode($t['text'], JSON_UNESCAPED_UNICODE);
        printf("  %6d  %-14s  байты %s  текст %s\n", $t['id'], json_encode($t['piece'], JSON_UNESCAPED_UNICODE), $t['bytes_hex'], $word);
    }
    echo 'обратно: ', json_encode($back, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
}

if (PHP_SAPI === 'cli' && isset($argv[0]) && realpath($argv[0]) === __FILE__) {
    tkMain($argv);
}
