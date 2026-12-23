<?php
declare(strict_types=1);
/**
 * Слои текста: знаки → байты → куски (слияния) → слова → предложения → связи.
 *
 *   php textlayers.php --db=<model.sqlite> --rules=<rules.sqlite> --text="2 + 2 ="
 *   php textlayers.php --db=... --rules=... --file=text.txt --json
 *   php textlayers.php --db=... --rules=... --file=text.txt --md
 *   php textlayers.php --db=... --rules=... --check
 *   php textlayers.php --db=... --rules=... --corpus=Rita/docs/04-WORD.md,Rita/docs/05-SENTENCE.md
 *   php textlayers.php --db=... --rules=... --text="..." --tree
 *   php textlayers.php --db=... --rules=... --text="..." --dot
 *
 * Номера токенов — из проверенного слоя правил `tokenizer.php` (SQL: ux_token,
 * ux_merge, ux_special, ux_alphabet, ux_pretok, ux_chat, ux_normalizer).
 * Слово и предложение — из таблиц правил `rules.sqlite` (rl_rule, rl_abbrev,
 * rl_script, rl_affix). Ничего языкового в коде нет: списки и образцы — строки SQL.
 *
 * Что строится: предложение → слово → токен → часть слияния → байт. Связи:
 * вложенность, соседство, прикрепление знака, перекрытие токена и слова.
 * Пробелы не молчат: они входят в промежутки и в токены (Ġ), а не теряются.
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    ini_set('memory_limit', '512M');
    ini_set('pcre.backtrack_limit', '100000000');
}

$tlLib = __DIR__ . '/tokenizer.php';
if (!is_file($tlLib)) {
    $tlLib = __DIR__ . '/tokenize.php';
}
require_once $tlLib;

/** Аргументы вида --имя=значение. */
function tlArgs(array $args): array
{
    $o = [];
    foreach ($args as $a) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) {
            $o[$m[1]] = $m[2] ?? '1';
        }
    }
    return $o;
}

function tlFail(string $s): never
{
    fwrite(STDERR, $s . "\n");
    exit(1);
}

/** Правила из rules.sqlite в память. Нет правила — ошибка, а не молчаливая замена. */
function tlLoadRules(string $path): array
{
    if (!is_file($path)) {
        tlFail('нет файла правил: ' . $path . "\nсначала: php Rita/tools/graph/decipher.php --db=<model.sqlite>");
    }
    $db = new PDO('sqlite:' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $rules = [];
    foreach ($db->query('SELECT code, layer, kind, rule, source, evidence, confidence, data FROM rl_rule ORDER BY id') as $row) {
        $data = $row['data'] === null || $row['data'] === '' ? [] : json_decode((string)$row['data'], true);
        $rules[(string)$row['code']] = [
            'layer' => (string)$row['layer'],
            'kind' => (string)$row['kind'],
            'rule' => (string)$row['rule'],
            'source' => (string)$row['source'],
            'evidence' => (string)$row['evidence'],
            'confidence' => (float)$row['confidence'],
            'data' => is_array($data) ? $data : [],
        ];
    }
    if (!$rules) {
        tlFail('в ' . $path . ' нет rl_rule');
    }

    $abbrev = [];
    foreach ($db->query('SELECT lang, form FROM rl_abbrev ORDER BY lang, form') as $row) {
        $abbrev[(string)$row['lang']][] = (string)$row['form'];
    }
    $scripts = [];
    foreach ($db->query('SELECT code, name, word_rule, sentence_rule FROM rl_script ORDER BY code') as $row) {
        $scripts[(string)$row['code']] = [
            'name' => (string)$row['name'],
            'word_rule' => (string)$row['word_rule'],
            'sentence_rule' => (string)$row['sentence_rule'],
        ];
    }
    $affixes = [];
    foreach ($db->query('SELECT lang, form, kind FROM rl_affix ORDER BY lang, kind, form') as $row) {
        $affixes[(string)$row['lang']][] = ['form' => (string)$row['form'], 'kind' => (string)$row['kind']];
    }

    return [
        'db' => $db,
        'rules' => $rules,
        'abbrev' => $abbrev,
        'scripts' => $scripts,
        'affixes' => $affixes,
        'normalizer' => (string)($rules['norm.nfc']['data']['form'] ?? ''),
    ];
}

/** Одна строка правила по коду; отсутствие — ошибка. */
function tlRule(array $rules, string $code): array
{
    if (!isset($rules['rules'][$code])) {
        tlFail('в правилах нет строки ' . $code . ' — пересоберите rules.sqlite');
    }
    return $rules['rules'][$code];
}

function tlRuleData(array $rules, string $code): array
{
    return (array)(tlRule($rules, $code)['data'] ?? []);
}

/** Знаки строки с байтовыми смещениями: [ch, start, end]. */
function tlChars(string $text, int $from = 0, ?int $to = null): array
{
    if ($to === null) {
        $to = strlen($text);
    }
    $part = substr($text, $from, $to - $from);
    if ($part === '') {
        return [];
    }
    if (preg_match_all('/./us', $part, $m, PREG_OFFSET_CAPTURE) === false) {
        // Не UTF-8: честно идём побайтно, чтобы не потерять данные.
        $out = [];
        for ($i = 0; $i < strlen($part); $i++) {
            $out[] = ['ch' => $part[$i], 'start' => $from + $i, 'end' => $from + $i + 1];
        }
        return $out;
    }
    $out = [];
    foreach ($m[0] as [$ch, $off]) {
        $out[] = ['ch' => $ch, 'start' => $from + $off, 'end' => $from + $off + strlen($ch)];
    }
    return $out;
}

/** Класс знака: space, mark, letter, digit, punct, symbol, other. */
function tlClass(string $ch): string
{
    $cp = mb_ord($ch, 'UTF-8');
    if ($cp === false) {
        return 'byte';
    }
    if (IntlChar::isspace($cp)) {
        return 'space';
    }
    if (preg_match('/^\p{M}$/u', $ch) === 1) {
        return 'mark';
    }
    if (IntlChar::isalpha($cp)) {
        return 'letter';
    }
    if (IntlChar::isdigit($cp)) {
        return 'digit';
    }
    if (IntlChar::ispunct($cp)) {
        return 'punct';
    }
    if (preg_match('/^\p{S}$/u', $ch) === 1) {
        return 'symbol';
    }
    return 'other';
}

/** Письменность знака (для правил слова). */
function tlScript(string $ch): string
{
    foreach ([
        'han' => '/^\p{Han}$/u',
        'hiragana' => '/^\p{Hiragana}$/u',
        'katakana' => '/^\p{Katakana}$/u',
        'hangul' => '/^\p{Hangul}$/u',
        'thai' => '/^\p{Thai}$/u',
        'lao' => '/^\p{Lao}$/u',
        'khmer' => '/^\p{Khmer}$/u',
        'myanmar' => '/^\p{Myanmar}$/u',
        'cyrillic' => '/^\p{Cyrillic}$/u',
        'greek' => '/^\p{Greek}$/u',
        'arabic' => '/^\p{Arabic}$/u',
        'hebrew' => '/^\p{Hebrew}$/u',
        'latin' => '/^\p{Latin}$/u',
    ] as $code => $re) {
        if (preg_match($re, $ch) === 1) {
            return $code;
        }
    }
    return 'other';
}

/** Байты токена: для обычного — hex из дампа, для особого — сам кусок. */
function tlTokenBytes(array $t, array $r): string
{
    if (!empty($t['special'])) {
        return (string)$t['piece'];
    }
    $hex = (string)($r['hex'][$t['id']] ?? '');
    $b = $hex === '' ? false : hex2bin($hex);
    return $b === false ? '' : $b;
}

/** Куски и байтовые смещения токенов; проверка склейки — в tlCheck. */
function tlTokenSpans(array $ids, array $r): array
{
    $out = [];
    $off = 0;
    foreach ($ids as $id) {
        $id = (int)$id;
        $special = isset($r['is_special'][$id]);
        $piece = (string)($r['back'][$id] ?? '');
        $bytes = tlTokenBytes(['id' => $id, 'piece' => $piece, 'special' => $special], $r);
        $len = strlen($bytes);
        $out[] = [
            'seq' => count($out),
            'id' => $id,
            'piece' => $piece,
            'text' => $special ? $piece : ($r['texts'][$id] ?? null),
            'bytes_hex' => bin2hex($bytes),
            'special' => $special,
            'start' => $off,
            'end' => $off + $len,
        ];
        $off += $len;
    }
    return $out;
}

/** Знак UTF-8, начинающийся с байтовой позиции. */
function tlCharAt(string $text, int $pos): string
{
    if ($pos < 0 || $pos >= strlen($text)) {
        return '';
    }
    $b = ord($text[$pos]);
    $len = $b < 0x80 ? 1 : ($b >= 0xF0 ? 4 : ($b >= 0xE0 ? 3 : ($b >= 0xC0 ? 2 : 1)));
    return substr($text, $pos, $len);
}

/** Последний знак UTF-8, заканчивающийся на байтовой позиции $end. */
function tlCharBefore(string $text, int $end, int $min = 0): string
{
    for ($i = $end - 1; $i >= $min && $i >= $end - 4; $i--) {
        if ((ord($text[$i]) & 0xC0) !== 0x80) {
            return substr($text, $i, $end - $i);
        }
    }
    return '';
}

/** Обрезка промежутка по пробелам: возвращает [start, end] внутри [s, e]. */
function tlTrimSpan(string $text, int $s, int $e): array
{
    while ($s < $e) {
        $ch = tlCharAt($text, $s);
        if ($ch === '' || tlClass($ch) !== 'space') {
            break;
        }
        $s += strlen($ch);
    }
    while ($e > $s) {
        $last = tlCharBefore($text, $e, $s);
        if ($last === '' || tlClass($last) !== 'space') {
            break;
        }
        $e -= strlen($last);
    }
    return [$s, $e];
}

/** Простое предложение: границы, точки, сокращения. */
function tlSentences(string $text, array $rules): array
{
    $terminal = (array)tlRuleData($rules, 'sentence.terminal')['marks'];
    $closers = (array)tlRuleData($rules, 'sentence.closers')['chars'];
    $abbrev = [];
    foreach ($rules['abbrev'] as $list) {
        foreach ($list as $form) {
            $abbrev[mb_strtolower($form, 'UTF-8')] = true;
        }
    }
    $chars = tlChars($text);
    $n = count($chars);
    $out = [];
    $start = null;

    $push = static function (int $s, int $e) use (&$out, $text): void {
        [$s2, $e2] = tlTrimSpan($text, $s, $e);
        if ($e2 > $s2) {
            $out[] = ['start' => $s2, 'end' => $e2, 'text' => substr($text, $s2, $e2 - $s2)];
        }
    };

    for ($i = 0; $i < $n; $i++) {
        $c = $chars[$i]['ch'];
        if ($start === null) {
            if (tlClass($c) === 'space') {
                continue;
            }
            $start = $chars[$i]['start'];
        }

        $isBlank = ($c === "\n" && $i + 1 < $n && $chars[$i + 1]['ch'] === "\n");
        if ($isBlank) {
            $push($start, $chars[$i]['start']);
            $start = null;
            continue;
        }

        if (!in_array($c, $terminal, true)) {
            continue;
        }
        if ($c === '.') {
            $prevDigit = $i > 0 && tlClass($chars[$i - 1]['ch']) === 'digit';
            $nextDigit = $i + 1 < $n && tlClass($chars[$i + 1]['ch']) === 'digit';
            if ($prevDigit && $nextDigit) {
                continue;
            }
            if ($i + 1 < $n && $chars[$i + 1]['ch'] === '.') {
                continue; // «...»: решает последняя точка
            }
            $word = tlWordBefore($text, $chars[$i]['start']);
            $low = mb_strtolower($word, 'UTF-8');
            if ($low !== '' && (isset($abbrev[$low]) || preg_match('/^\p{Lu}$/u', $word) === 1)) {
                continue;
            }
        }
        if (($c === '?' || $c === '!') && $i + 1 < $n && in_array($chars[$i + 1]['ch'], ['?', '!', '.', '…'], true)) {
            continue;
        }

        $j = $i + 1;
        while ($j < $n && tlClass($chars[$j]['ch']) === 'space' && $chars[$j]['ch'] !== "\n") {
            $j++;
        }
        $after = $j < $n ? $chars[$j]['ch'] : '';
        $closer = $after !== '' && in_array($after, $closers, true);
        $newSentence = $after === '' || $closer || $after === "\n"
            || (tlClass($after) !== 'space' && (IntlChar::isupper(mb_ord($after, 'UTF-8')) || tlClass($after) === 'digit'
                || (tlClass($after) === 'punct' && in_array($after, ['«', '“', '‘', '(', '[', '{'], true))));
        if ($c === '.' && !$newSentence) {
            continue;
        }
        if ($c === '.' && !$closer && $after !== '' && $after !== "\n" && tlClass($after) !== 'space' && !IntlChar::isupper(mb_ord($after, 'UTF-8'))) {
            continue;
        }

        $end = $chars[$i]['end'];
        $k = $i + 1;
        while ($k < $n && in_array($chars[$k]['ch'], $closers, true)) {
            $end = $chars[$k]['end'];
            $k++;
        }
        $push($start, $end);
        $start = null;
        $i = $k - 1;
    }
    if ($start !== null) {
        $push($start, strlen($text));
    }
    foreach ($out as $idx => &$s) {
        $s['id'] = $idx;
    }
    unset($s);
    return $out;
}

/** Слово перед байтовой позицией (для сокращений). */
function tlWordBefore(string $text, int $pos): string
{
    $s = substr($text, 0, $pos);
    if (preg_match('/[\p{L}.]+$/u', $s, $m) !== 1) {
        return '';
    }
    return rtrim($m[0], '.');
}

/** Слова внутри предложения; токены нужны для письменностей без пробелов. */
function tlWords(string $text, array $sent, array $rules, array $tokens, int $startId = 0): array
{
    $internal = (array)tlRuleData($rules, 'word.internal')['chars'];
    $number = tlRuleData($rules, 'word.number');
    $numSep = (array)($number['separators'] ?? []);
    $signs = (array)($number['signs'] ?? []);
    $attach = tlRuleData($rules, 'word.punct');
    $attachClosers = (array)($attach['closers_chars'] ?? []);
    $attachOpeners = (array)($attach['openers_chars'] ?? []);
    $cjkScripts = (array)tlRuleData($rules, 'word.cjk')['scripts'];
    $cjk = array_fill_keys($cjkScripts, true);

    $chars = tlChars($text, $sent['start'], $sent['end']);
    $n = count($chars);
    $out = [];
    $i = 0;
    $nextId = $startId;

    $add = static function (int $s, int $e, string $kind) use (&$out, &$nextId, $text, $attachClosers, $attachOpeners): void {
        [$s2, $e2] = tlTrimSpan($text, $s, $e);
        if ($e2 <= $s2) {
            return;
        }
        $word = substr($text, $s2, $e2 - $s2);
        $first = mb_substr($word, 0, 1, 'UTF-8');
        $last = mb_substr($word, -1, 1, 'UTF-8');
        $side = '';
        if ($kind === 'punct') {
            if (in_array($first, $attachOpeners, true)) {
                $side = 'next';
            } elseif (in_array($last, $attachClosers, true)) {
                $side = 'previous';
            } else {
                $side = 'previous';
            }
        }
        $out[] = ['id' => $nextId++, 'start' => $s2, 'end' => $e2, 'text' => $word, 'kind' => $kind, 'attach' => $side];
    };

    while ($i < $n) {
        $c = $chars[$i]['ch'];
        $cls = tlClass($c);
        if ($cls === 'space') {
            $i++;
            continue;
        }
        $script = tlScript($c);
        $isCjk = isset($cjk[$script]);

        if ($cls === 'punct' || $cls === 'symbol') {
            $s = $chars[$i]['start'];
            $e = $chars[$i]['end'];
            $i++;
            while ($i < $n) {
                $k = tlClass($chars[$i]['ch']);
                if ($k !== 'punct' && $k !== 'symbol') {
                    break;
                }
                $e = $chars[$i]['end'];
                $i++;
            }
            $add($s, $e, 'punct');
            continue;
        }

        if ($isCjk) {
            $s = $chars[$i]['start'];
            $e = $chars[$i]['end'];
            $ti = tlTokenAt($tokens, $chars[$i]['start']);
            $i++;
            while ($i < $n) {
                $s2 = tlScript($chars[$i]['ch']);
                if (!isset($cjk[$s2]) || tlTokenAt($tokens, $chars[$i]['start']) !== $ti) {
                    break;
                }
                $e = $chars[$i]['end'];
                $i++;
            }
            $add($s, $e, 'cjk');
            continue;
        }

        $isNum = $cls === 'digit' || (in_array($c, $signs, true) && $i + 1 < $n && tlClass($chars[$i + 1]['ch']) === 'digit');
        if ($isNum) {
            $s = $chars[$i]['start'];
            $e = $chars[$i]['end'];
            $i++;
            while ($i < $n) {
                $k = $chars[$i]['ch'];
                $kc = tlClass($k);
                if ($kc === 'digit') {
                    $e = $chars[$i]['end'];
                    $i++;
                    continue;
                }
                if (in_array($k, $numSep, true) && $i + 1 < $n && tlClass($chars[$i + 1]['ch']) === 'digit') {
                    $e = $chars[$i]['end'];
                    $i++;
                    continue;
                }
                break;
            }
            $add($s, $e, 'number');
            continue;
        }

        if ($cls === 'letter' || $cls === 'mark' || $c === '_') {
            $s = $chars[$i]['start'];
            $e = $chars[$i]['end'];
            $i++;
            while ($i < $n) {
                $k = $chars[$i]['ch'];
                $kc = tlClass($k);
                if ($kc === 'letter' || $kc === 'mark' || $kc === 'digit' || $k === '_') {
                    $e = $chars[$i]['end'];
                    $i++;
                    continue;
                }
                if (in_array($k, $internal, true) && $i + 1 < $n) {
                    $before = tlClass($chars[$i - 1]['ch']);
                    $after = tlClass($chars[$i + 1]['ch']);
                    if (($before === 'letter' || $before === 'digit') && ($after === 'letter' || $after === 'digit')) {
                        $e = $chars[$i]['end'];
                        $i++;
                        continue;
                    }
                }
                break;
            }
            $add($s, $e, 'word');
            continue;
        }

        // Остальные знаки (управляющие, неизвестные) не выбрасываем.
        $s = $chars[$i]['start'];
        $e = $chars[$i]['end'];
        $i++;
        $add($s, $e, 'other');
    }
    return $out;
}

/** Токен, накрывающий байтовую позицию; -1 — нет. */
function tlTokenAt(array $tokens, int $pos): int
{
    $lo = 0;
    $hi = count($tokens) - 1;
    while ($lo <= $hi) {
        $mid = ($lo + $hi) >> 1;
        $t = $tokens[$mid];
        if ($pos < $t['start']) {
            $hi = $mid - 1;
        } elseif ($pos >= $t['end']) {
            $lo = $mid + 1;
        } else {
            return $mid;
        }
    }
    return -1;
}

/** Дерево слияний куска: узел → два ребёнка или байт. */
function tlPartTree(string $piece, array $r, int $depth = 0): array
{
    if ($depth > 64) {
        return ['kind' => 'gap', 'piece' => $piece, 'note' => 'глубина больше 64'];
    }
    if (isset($r['rev'][$piece])) {
        [$a, $b, $rank] = $r['rev'][$piece];
        return [
            'kind' => 'merge',
            'piece' => $piece,
            'rank' => (int)$rank,
            'children' => [tlPartTree((string)$a, $r, $depth + 1), tlPartTree((string)$b, $r, $depth + 1)],
        ];
    }
    $chars = mb_str_split($piece);
    if (count($chars) === 1 && isset($r['unbytes'][$piece])) {
        return ['kind' => 'byte', 'piece' => $piece, 'byte' => (int)$r['unbytes'][$piece]];
    }
    return ['kind' => 'atomic', 'piece' => $piece, 'chars' => $chars];
}

/** Все листья дерева: байты и атомы. */
function tlPartLeaves(array $tree, array &$out = []): array
{
    if (($tree['kind'] ?? '') === 'merge') {
        foreach ($tree['children'] as $ch) {
            tlPartLeaves($ch, $out);
        }
    } else {
        $out[] = $tree;
    }
    return $out;
}

/** Перекрытие двух промежутков в байтах; 0 — нет. */
function tlOverlap(int $a1, int $a2, int $b1, int $b2): int
{
    return max(0, min($a2, $b2) - max($a1, $b1));
}

/** Главный разбор: слои, связи, проверки. */
function tlAnalyze(string $text, array $r, array $rules, array $opt = []): array
{
    $norm = tkNormalize($text, $r);
    $ids = tkEncode($text, $r);
    $back = tkDecode($ids, $r);
    $tokens = tlTokenSpans($ids, $r);

    $sentences = tlSentences($norm, $rules);
    $words = [];
    $nextWordId = 0;
    foreach ($sentences as $si => &$sent) {
        $sent['words'] = tlWords($norm, $sent, $rules, $tokens, $nextWordId);
        $nextWordId += count($sent['words']);
        foreach ($sent['words'] as &$w) {
            $w['sentence'] = $si;
            $words[] = &$w;
        }
        unset($w);
    }
    unset($sent);

    // Токен ↔ слово: перекрытие, а не «один токен — одно слово».
    $wordByStart = [];
    foreach ($words as $wi => $w) {
        $wordByStart[$wi] = $w;
    }
    $wi = 0;
    foreach ($tokens as &$t) {
        $t['words'] = [];
        while ($wi < count($words) && $words[$wi]['end'] <= $t['start']) {
            $wi++;
        }
        $k = $wi;
        while ($k < count($words) && $words[$k]['start'] < $t['end']) {
            if (tlOverlap($t['start'], $t['end'], $words[$k]['start'], $words[$k]['end']) > 0) {
                $t['words'][] = $words[$k]['id'];
            }
            $k++;
        }
        $t['tree'] = $t['special'] ? ['kind' => 'special', 'piece' => $t['piece']] : tlPartTree($t['piece'], $r);
        $t['kind'] = $t['special'] ? 'special' : (trim((string)$t['text']) === '' && !$t['words'] ? 'space' : 'piece');
    }
    unset($t);

    $links = [];
    $addLink = static function (string $from, string $to, string $type, array $extra = []) use (&$links): void {
        $links[] = ['from' => $from, 'to' => $to, 'type' => $type] + $extra;
    };
    foreach ($sentences as $si => $sent) {
        if ($si + 1 < count($sentences)) {
            $addLink('s' . $si, 's' . ($si + 1), 'next');
        }
        foreach ($sent['words'] as $w) {
            $addLink('s' . $si, 'w' . $w['id'], 'contains');
        }
        for ($i = 0; $i + 1 < count($sent['words']); $i++) {
            $addLink('w' . $sent['words'][$i]['id'], 'w' . $sent['words'][$i + 1]['id'], 'next');
        }
    }
    foreach ($words as $w) {
        if ($w['kind'] === 'punct' && $w['attach'] !== '') {
            $target = null;
            if ($w['attach'] === 'previous') {
                for ($j = $w['id'] - 1; $j >= 0; $j--) {
                    if (($words[$j]['kind'] ?? '') !== 'punct') {
                        $target = $j;
                        break;
                    }
                }
            } else {
                for ($j = $w['id'] + 1; $j < count($words); $j++) {
                    if (($words[$j]['kind'] ?? '') !== 'punct') {
                        $target = $j;
                        break;
                    }
                }
            }
            if ($target !== null) {
                $addLink('w' . $w['id'], 'w' . $target, 'attaches_to', ['side' => $w['attach']]);
            }
        }
    }
    foreach ($tokens as $ti => $t) {
        foreach ($t['words'] as $wid) {
            $addLink('t' . $t['seq'], 'w' . $wid, 'overlaps');
            $addLink('w' . $wid, 't' . $t['seq'], 'overlaps');
        }
        if ($ti + 1 < count($tokens)) {
            $addLink('t' . $t['seq'], 't' . $tokens[$ti + 1]['seq'], 'next', ['token_id' => $tokens[$ti + 1]['id']]);
        }
        $leaves = tlPartLeaves($t['tree']);
        addPartLinks($addLink, 't' . $t['seq'], $t['tree'], $t['seq'], 0);
        foreach ($leaves as $li => $leaf) {
            if (($leaf['kind'] ?? '') === 'byte') {
                $addLink('t' . $t['seq'], 'b' . $t['seq'] . '_' . $li, 'byte', ['value' => $leaf['byte'], 'piece' => $leaf['piece']]);
            }
        }
    }

    $analysis = [
        'text' => $text,
        'normalized' => $norm,
        'ids' => $ids,
        'decoded' => $back,
        'sentences' => $sentences,
        'words' => $words,
        'tokens' => $tokens,
        'links' => $links,
        'stats' => [],
    ];
    $analysis['stats'] = tlStats($analysis);
    $analysis['checks'] = tlCheck($analysis, $r);
    return $analysis;
}

/** Связи дерева частей: merge → детей, часть → родителя. */
function addPartLinks(callable $add, string $parent, array $tree, int $tokenId, int $depth): void
{
    if (($tree['kind'] ?? '') !== 'merge') {
        return;
    }
    $rank = (int)($tree['rank'] ?? -1);
    // Адрес ветви, а не только глубина: иначе дети двух соседних merge совпадали.
    $prefix = $parent . '_';
    $add($parent, $prefix . 'L', 'merge_left', ['rank' => $rank, 'piece' => $tree['children'][0]['piece'] ?? '']);
    $add($parent, $prefix . 'R', 'merge_right', ['rank' => $rank, 'piece' => $tree['children'][1]['piece'] ?? '']);
    addPartLinks($add, $prefix . 'L', $tree['children'][0], $tokenId, $depth + 1);
    addPartLinks($add, $prefix . 'R', $tree['children'][1], $tokenId, $depth + 1);
}

/** Счётчики: токены, слова, предложения, выравнивание. */
function tlStats(array $a): array
{
    $sentences = count($a['sentences']);
    $words = count($a['words']);
    $tokens = count($a['tokens']);
    $bytes = 0;
    foreach ($a['tokens'] as $t) {
        $bytes += $t['end'] - $t['start'];
    }
    $whole = $prefix = $suffix = $inside = $multi = $orphan = $space = $special = 0;
    $wordById = [];
    foreach ($a['words'] as $w) {
        $wordById[$w['id']] = $w;
    }
    foreach ($a['tokens'] as $t) {
        if ($t['special']) {
            $special++;
            continue;
        }
        if (!$t['words']) {
            if (trim((string)$t['text']) === '' || $t['kind'] === 'space') {
                $space++;
            } else {
                $orphan++;
            }
            continue;
        }
        if (count($t['words']) > 1) {
            $multi++;
            continue;
        }
        $w = $wordById[$t['words'][0]] ?? null;
        if ($w === null) {
            $orphan++;
        } elseif ($t['start'] <= $w['start'] && $t['end'] >= $w['end']) {
            $whole++;
        } elseif ($t['start'] < $w['start']) {
            $prefix++;
        } elseif ($t['end'] > $w['end']) {
            $suffix++;
        } else {
            $inside++;
        }
    }
    $kinds = [];
    foreach ($a['words'] as $w) {
        $kinds[$w['kind']] = ($kinds[$w['kind']] ?? 0) + 1;
    }
    ksort($kinds);
    return [
        'sentences' => $sentences,
        'words' => $words,
        'tokens' => $tokens,
        'bytes' => $bytes,
        'chars' => mb_strlen($a['normalized'], 'UTF-8'),
        'tokens_per_word' => $words > 0 ? round($tokens / $words, 3) : 0.0,
        'words_per_sentence' => $sentences > 0 ? round($words / $sentences, 3) : 0.0,
        'chars_per_token' => $tokens > 0 ? round(mb_strlen($a['normalized'], 'UTF-8') / $tokens, 3) : 0.0,
        'word_kinds' => $kinds,
        'alignment' => [
            'whole' => $whole,
            'prefix' => $prefix,
            'suffix' => $suffix,
            'inside' => $inside,
            'multi' => $multi,
            'space' => $space,
            'special' => $special,
            'orphan' => $orphan,
        ],
        'links' => count($a['links']),
    ];
}

/** Проверки: текст ↔ токены ↔ слова ↔ предложения, связи без висячих концов. */
function tlCheck(array $a, array $r): array
{
    $out = [];
    $add = static function (string $name, bool $ok, string $detail) use (&$out): void {
        $out[] = ['name' => $name, 'ok' => $ok, 'detail' => $detail];
    };

    $joined = '';
    foreach ($a['tokens'] as $t) {
        $joined .= $t['special'] ? $t['piece'] : (string)hex2bin($t['bytes_hex']);
    }
    $add('Склейка токенов', $joined === $a['normalized'], strlen($joined) . ' байт ↔ ' . strlen($a['normalized']));
    $add('Обратный ход', $a['decoded'] === $a['normalized'], 'tkDecode(tkEncode) = текст после NFC');

    $sorted = true;
    $covered = true;
    $prevEnd = 0;
    foreach ($a['tokens'] as $t) {
        if ($t['start'] < $prevEnd) {
            $sorted = false;
        }
        $prevEnd = $t['end'];
        if ($t['end'] > strlen($a['normalized'])) {
            $covered = false;
        }
    }
    $add('Смещения токенов', $sorted && $covered, 'по порядку, без выхода за текст');

    $sentOk = true;
    $prev = 0;
    foreach ($a['sentences'] as $s) {
        if ($s['start'] < $prev || $s['end'] <= $s['start']) {
            $sentOk = false;
        }
        $prev = $s['end'];
    }
    $add('Предложения', $sentOk, count($a['sentences']) . ' промежутков по порядку');

    $wordOk = true;
    $p = 0;
    foreach ($a['words'] as $w) {
        if ($w['start'] < $p || $w['end'] <= $w['start']) {
            $wordOk = false;
        }
        $p = $w['end'];
    }
    $add('Слова', $wordOk, count($a['words']) . ' промежутков по порядку');

    $orphan = 0;
    foreach ($a['tokens'] as $t) {
        if (!$t['special'] && !$t['words'] && trim((string)$t['text']) !== '' && $t['kind'] !== 'space') {
            $orphan++;
        }
    }
    $add('Токен ↔ слово', $orphan === 0, $orphan . ' токенов вне слов');

    $ids = [];
    foreach ($a['tokens'] as $t) {
        $ids[] = 't' . $t['seq'];
    }
    foreach ($a['sentences'] as $s) {
        $ids[] = 's' . $s['id'];
    }
    foreach ($a['words'] as $w) {
        $ids[] = 'w' . $w['id'];
    }
    $set = array_fill_keys($ids, true);
    $introduced = [];
    foreach ($a['links'] as $l) {
        $introduced[$l['to']] = true;
    }
    $dangling = 0;
    foreach ($a['links'] as $l) {
        if (!isset($set[$l['from']]) && !isset($introduced[$l['from']])) {
            $dangling++;
        }
    }
    $danglingTo = 0;
    foreach ($a['links'] as $l) {
        if (preg_match('/^(s|w|t)\d+$/', (string)$l['to']) === 1 && !isset($set[$l['to']])) {
            $danglingTo++;
        }
    }
    $add('Связи', $dangling === 0 && $danglingTo === 0,
        count($a['links']) . ' связей; висячих начал: ' . $dangling . '; висячих концов: ' . $danglingTo);

    return $out;
}

/** Краткий отчёт в Markdown. */
function tlMarkdown(array $a, int $limit = 40): string
{
    $s = $a['stats'];
    $md = "# Слои текста\n\n";
    $md .= 'Предложений: ' . $s['sentences'] . '; слов: ' . $s['words'] . '; токенов: ' . $s['tokens']
        . '; знаков: ' . $s['chars'] . '; байт: ' . $s['bytes'] . ".\n\n";
    $md .= 'Токенов на слово: ' . $s['tokens_per_word'] . '; слов на предложение: ' . $s['words_per_sentence']
        . '; знаков на токен: ' . $s['chars_per_token'] . ".\n\n";
    $md .= "## Выравнивание токенов и слов\n\n| Вид | Сколько |\n| --- | --- |\n";
    foreach ($s['alignment'] as $k => $v) {
        $md .= '| ' . $k . ' | ' . $v . " |\n";
    }
    $md .= "\n## Разбор\n\n";
    $shown = 0;
    foreach ($a['sentences'] as $si => $sent) {
        $md .= '### ' . ($si + 1) . '. `' . str_replace('`', '\\`', $sent['text']) . "`\n\n";
        foreach ($sent['words'] as $w) {
            if ($shown++ >= $limit) {
                $md .= "_… показаны не все слова (предел " . $limit . ")_\n\n";
                break 2;
            }
            $tokIds = [];
            foreach ($a['tokens'] as $t) {
                if (in_array($w['id'], $t['words'], true)) {
                    $tokIds[] = $t['id'];
                }
            }
            $md .= '- **' . $w['kind'] . '** `' . str_replace('`', '\\`', $w['text']) . '`';
            if ($w['attach'] !== '') {
                $md .= ' → ' . $w['attach'];
            }
            if ($tokIds) {
                $md .= ' — токены ' . implode(',', $tokIds);
            }
            $md .= "\n";
        }
        $md .= "\n";
    }
    $md .= "## Проверки\n\n| Проверка | Итог | Подробности |\n| --- | --- | --- |\n";
    foreach ($a['checks'] as $c) {
        $md .= '| ' . $c['name'] . ' | ' . ($c['ok'] ? 'да' : '**НЕТ**') . ' | ' . $c['detail'] . " |\n";
    }
    return $md;
}

/** Граф в DOT: предложения, слова, токены, части. */
function tlDot(array $a, int $limit = 80): string
{
    $dot = "digraph text {\n  rankdir=LR;\n  node [shape=box, fontname=\"Helvetica\", fontsize=10];\n";
    foreach ($a['sentences'] as $s) {
        $dot .= '  s' . $s['id'] . ' [label="S' . ($s['id'] + 1) . '", style=filled, fillcolor="#e8f0ff"];' . "\n";
    }
    foreach (array_slice($a['words'], 0, $limit) as $w) {
        $label = addslashes($w['text']);
        $dot .= '  w' . $w['id'] . ' [label="' . $label . '", style=filled, fillcolor="' . ($w['kind'] === 'punct' ? '#ffe8e8' : '#e8ffe8') . '"];' . "\n";
    }
    foreach (array_slice($a['tokens'], 0, $limit) as $t) {
        $label = addslashes($t['text'] === null ? $t['piece'] : (string)$t['text']);
        $dot .= '  t' . $t['seq'] . ' [label="' . $t['seq'] . ': ' . $t['id'] . ': ' . $label . '", shape=ellipse, fillcolor="#fff4e0", style=filled];' . "\n";
    }
    foreach ($a['links'] as $l) {
        if (!preg_match('/^(s|w|t)\d+$/', $l['from']) || !preg_match('/^(s|w|t)\d+$/', $l['to'])) {
            continue;
        }
        $dot .= '  ' . $l['from'] . ' -> ' . $l['to'] . ' [label="' . $l['type'] . '"];' . "\n";
    }
    return $dot . "}\n";
}

/** Пакетный разбор файла: абзацы через пустую строку. */
function tlCorpus(string $path, array $r, array $rules, int $limitTexts = 0): array
{
    $text = @file_get_contents($path);
    if ($text === false) {
        tlFail('не прочитать ' . $path);
    }
    $parts = preg_split('/\n{2,}/u', $text);
    $out = [];
    foreach ($parts as $p) {
        $p = trim($p);
        if ($p === '' || str_starts_with($p, '```')) {
            continue;
        }
        $a = tlAnalyze($p, $r, $rules);
        $out[] = ['file' => $path, 'text' => mb_substr($p, 0, 80, 'UTF-8'), 'stats' => $a['stats'], 'checks' => $a['checks']];
        if ($limitTexts > 0 && count($out) >= $limitTexts) {
            break;
        }
    }
    return $out;
}

/** Дерево слияний словами: токен → части → байты. */
function tlTreeText(array $a, int $limit = 40): string
{
    $out = "# Дерево слияний\n\n";
    $out .= 'Куски показаны знаками байтовой азбуки (`Ġ` — пробел); рядом — текст токена.' . "\n";
    $out .= 'Токенов: ' . count($a['tokens']) . '; показаны первые ' . min($limit, count($a['tokens'])) . ".\n\n";
    $render = static function (array $node, int $depth) use (&$render): string {
        $piece = (string)($node['piece'] ?? '');
        $kind = (string)($node['kind'] ?? '');
        $line = str_repeat('  ', $depth) . '- «' . $piece . '»';
        if ($kind === 'merge') {
            $line .= ' — слияние, ранг ' . (int)$node['rank'];
        } elseif ($kind === 'byte') {
            $line .= ' — байт ' . sprintf('0x%02X', (int)$node['byte']);
        } elseif ($kind === 'special') {
            $line .= ' — особый токен, не собирается';
        } elseif ($kind === 'gap') {
            $line .= ' — пробел разбора: ' . (string)($node['note'] ?? '');
        } else {
            $line .= ' — атом';
        }
        $s = $line . "\n";
        foreach (($node['children'] ?? []) as $ch) {
            $s .= $render($ch, $depth + 1);
        }
        return $s;
    };
    $shown = 0;
    foreach ($a['tokens'] as $t) {
        if ($shown++ >= $limit) {
            $out .= "\n_… показаны не все токены (предел " . $limit . ")_\n";
            break;
        }
        $out .= '## Токен ' . $t['seq'] . ' — ' . $t['id'] . ' «' . $t['piece'] . '»';
        $text = (string)($t['text'] ?? '');
        if ($text !== '' && $text !== $t['piece']) {
            $out .= ' → «' . $text . '»';
        }
        $out .= "\n\n";
        $out .= $render($t['tree'], 0) . "\n";
    }
    return $out;
}

function tlMain(array $argv): void
{
    $opt = tlArgs(array_slice($argv, 1));
    $dbPath = (string)($opt['db'] ?? '');
    if ($dbPath === '' && is_file(__DIR__ . '/model.sqlite')) {
        $dbPath = __DIR__ . '/model.sqlite';
    }
    if ($dbPath === '' || !is_file($dbPath)) {
        tlFail('нужно --db=<model.sqlite>');
    }
    $rulesPath = (string)($opt['rules'] ?? dirname($dbPath) . '/rules.sqlite');
    $rules = tlLoadRules($rulesPath);

    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    try {
        $r = tkLoad($db, $opt);
    } catch (Throwable $e) {
        tlFail($e->getMessage());
    }

    if (isset($opt['corpus'])) {
        $files = array_filter(array_map('trim', explode(',', (string)$opt['corpus'])));
        $all = [];
        foreach ($files as $file) {
            foreach (tlCorpus($file, $r, $rules, (int)($opt['limit-texts'] ?? 0)) as $row) {
                $all[] = $row;
            }
        }
        $sum = ['sentences' => 0, 'words' => 0, 'tokens' => 0, 'bytes' => 0, 'chars' => 0, 'ok' => 0, 'texts' => count($all)];
        $align = [];
        foreach ($all as $row) {
            foreach (['sentences', 'words', 'tokens', 'bytes', 'chars'] as $k) {
                $sum[$k] += $row['stats'][$k];
            }
            $bad = false;
            foreach ($row['checks'] as $c) {
                if (!$c['ok']) {
                    $bad = true;
                }
            }
            $sum['ok'] += $bad ? 0 : 1;
            foreach ($row['stats']['alignment'] as $k => $v) {
                $align[$k] = ($align[$k] ?? 0) + $v;
            }
        }
        $sum['tokens_per_word'] = $sum['words'] > 0 ? round($sum['tokens'] / $sum['words'], 3) : 0.0;
        $sum['words_per_sentence'] = $sum['sentences'] > 0 ? round($sum['words'] / $sum['sentences'], 3) : 0.0;
        $sum['alignment'] = $align;
        if (isset($opt['json'])) {
            echo json_encode(['stats' => $sum, 'texts' => $all], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
            return;
        }
        $md = "# Слои текста: корпус\n\n";
        $md .= 'Файлов: ' . count($files) . '; разобрано отрывков: ' . $sum['texts'] . '; проверки прошли: ' . $sum['ok'] . ".\n\n";
        $md .= "| Предложений | Слов | Токенов | Знаков | Байт | Токенов на слово | Слов на предложение |\n";
        $md .= '| --- | --- | --- | --- | --- | --- | --- |' . "\n";
        $md .= '| ' . $sum['sentences'] . ' | ' . $sum['words'] . ' | ' . $sum['tokens'] . ' | ' . $sum['chars'] . ' | '
            . $sum['bytes'] . ' | ' . $sum['tokens_per_word'] . ' | ' . $sum['words_per_sentence'] . " |\n\n";
        $md .= "## Выравнивание токенов и слов\n\n| Вид | Сколько |\n| --- | --- |\n";
        foreach ($align as $k => $v) {
            $md .= '| ' . $k . ' | ' . $v . " |\n";
        }
        $outDir = rtrim((string)($opt['out'] ?? dirname($dbPath)), '/');
        file_put_contents($outDir . '/layers-stats.md', $md);
        echo $md;
        echo "\nотчёт: " . $outDir . "/layers-stats.md\n";
        return;
    }

    if (isset($opt['check'])) {
        $samples = [
            '2 + 2 =',
            'Hello',
            'The capital of France is',
            'Привет, мир!',
            '你好，世界！',
            "a  b\n\nc",
            'e' . "\u{0301}",
        ];
        $ok = true;
        foreach ($samples as $sample) {
            $a = tlAnalyze($sample, $r, $rules);
            $bad = false;
            foreach ($a['checks'] as $c) {
                if (!$c['ok']) {
                    $bad = true;
                }
            }
            $ok = $ok && $bad === false;
            printf("%-24s предложений %d, слов %d, токенов %d — %s\n", json_encode($sample, JSON_UNESCAPED_UNICODE), count($a['sentences']), count($a['words']), count($a['tokens']), $bad ? 'ЕСТЬ ОШИБКИ' : 'да');
        }
        echo $ok ? "итог: слои сходятся на всех образцах\n" : "итог: есть расхождения\n";
        return;
    }

    $text = null;
    if (isset($opt['text'])) {
        $text = (string)$opt['text'];
    } elseif (isset($opt['file'])) {
        $file = tkHome((string)$opt['file']);
        $text = @file_get_contents($file);
        if ($text === false) {
            tlFail('не прочитать файл: ' . $file);
        }
    } elseif (isset($opt['stdin'])) {
        $text = (string)stream_get_contents(STDIN);
    }
    if ($text === null) {
        tlFail('нужно --text=…, --file=…, --stdin, --check или --corpus=…');
    }

    $a = tlAnalyze($text, $r, $rules);
    if (isset($opt['json'])) {
        echo json_encode($a, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
        return;
    }
    if (isset($opt['tree'])) {
        echo tlTreeText($a, (int)($opt['limit'] ?? 40));
        return;
    }
    if (isset($opt['dot'])) {
        echo tlDot($a, (int)($opt['limit'] ?? 80));
        return;
    }
    $md = tlMarkdown($a, (int)($opt['limit'] ?? 40));
    if (isset($opt['out'])) {
        $outDir = rtrim((string)$opt['out'], '/');
        file_put_contents($outDir . '/layers.md', $md);
        file_put_contents($outDir . '/layers.json', json_encode($a, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        echo 'отчёт: ' . $outDir . "/layers.md\n";
        return;
    }
    echo $md;
}

if (PHP_SAPI === 'cli' && isset($argv[0]) && realpath($argv[0]) === __FILE__) {
    tlMain($argv);
}
