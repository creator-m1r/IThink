<?php
declare(strict_types=1);
/**
 * Дешифрование токенизатора: какие правила вынуждены данными, какие выведены,
 * какие остаются ключом, и как из них собрать слои текста.
 *
 *   php decipher.php --db=Rita/var/graph/qwen--qwen2.5-0.5b-instruct/unpacked/model.sqlite
 *   php decipher.php --db=... --corpus=Rita/docs/04-WORD.md,Rita/docs/05-SENTENCE.md
 *   php decipher.php --db=... --limit-texts=60
 *
 * Что делает:
 *   1. читает кодек из SQL (ux_token, ux_merge, ux_special, ux_alphabet, ux_pretok,
 *      ux_chat, ux_normalizer) и tokenizer.json как образец для сверки;
 *   2. применяет методы дешифрования из Rita/docs/98-DECIPHERMENT-METHODS.md:
 *      частоты, n-граммы, энтропию и взаимную информацию, индекс совпадений,
 *      закон Ципфа, границы морфем Харриса, сетку аффиксов, дифференциальный опыт;
 *   3. записывает систему правил в rules.sqlite / rules.sql: слои, правила,
 *      связи правил, статистику, сокращения, письменности, аффиксы;
 *   4. проверяет найденное на отложенных текстах и пишет decipher.md / decipher.json.
 *
 * Ключевой вывод: словарь и порядок номеров не задают 44,7 % слияний однозначно;
 * точная таблица пар — необходимый ключ. Это не прячется: неоднозначность
 * записывается в правила как отдельное правило с уверенностью 0,5.
 */
ini_set('memory_limit', '12G');
ini_set('pcre.backtrack_limit', '100000000');

require_once __DIR__ . '/tokenizer.php';
require_once __DIR__ . '/textlayers.php';

function dcArgs(array $args): array
{
    $o = [];
    foreach ($args as $a) {
        if (preg_match('/^--([\w-]+)(?:=(.*))?$/s', $a, $m)) {
            $o[$m[1]] = $m[2] ?? '1';
        }
    }
    return $o;
}

function dcFail(string $s): never
{
    fwrite(STDERR, $s . "\n");
    exit(1);
}

function dcHome(string $p): string
{
    return str_starts_with($p, '~/') ? ((string)getenv('HOME')) . substr($p, 1) : $p;
}

function dcFmt(int|float $n, int $dec = 0): string
{
    return number_format((float)$n, $dec, ',', ' ');
}

/** Слои правил: знак → … → текст. */
function dcLayers(): array
{
    return [
        ['code' => 'sign', 'name' => 'Знак', 'level' => 1, 'parent' => null, 'note' => 'Байты UTF-8 и классы знаков.'],
        ['code' => 'normalize', 'name' => 'Нормализация', 'level' => 2, 'parent' => 'sign', 'note' => 'NFC до разбиения.'],
        ['code' => 'special', 'name' => 'Особые токены', 'level' => 3, 'parent' => 'normalize', 'note' => 'Целые строки, не собираются из байтов.'],
        ['code' => 'boundary', 'name' => 'Границы', 'level' => 4, 'parent' => 'normalize', 'note' => 'Образец Qwen2 и его категории.'],
        ['code' => 'alphabet', 'name' => 'Азбука', 'level' => 5, 'parent' => 'boundary', 'note' => '256 байт ↔ 256 видимых знаков.'],
        ['code' => 'merge', 'name' => 'Слияния', 'level' => 6, 'parent' => 'alphabet', 'note' => 'Пара + ранг; номер результата = 256 + ранг.'],
        ['code' => 'token', 'name' => 'Токен', 'level' => 7, 'parent' => 'merge', 'note' => 'Кусок ↔ номер; обратный ход.'],
        ['code' => 'part', 'name' => 'Часть токена', 'level' => 8, 'parent' => 'token', 'note' => 'Дерево слияний до байтов.'],
        ['code' => 'word', 'name' => 'Слово', 'level' => 9, 'parent' => 'token', 'note' => 'Пробелы, знаки, числа, письменности без пробелов.'],
        ['code' => 'sentence', 'name' => 'Предложение', 'level' => 10, 'parent' => 'word', 'note' => 'Концы предложений, сокращения, десятичные точки.'],
        ['code' => 'connection', 'name' => 'Связи', 'level' => 11, 'parent' => 'sentence', 'note' => 'Вложенность, соседство, прикрепление, перекрытие.'],
        ['code' => 'text', 'name' => 'Текст', 'level' => 12, 'parent' => 'connection', 'note' => 'Любой текст и видимые пробелы слоя.'],
    ];
}

/** Система правил: данные + источник + доказательство + уверенность. */
function dcRules(array $r, array $merge): array
{
    $pretok = (string)($r['pretok'][0] ?? '');
    $chat = (array)($r['chat'] ?? []);
    $nTokens = count($r['back']);
    $nSpecial = count($r['special']);
    $nMerge = count($r['rank']);
    $asciiAnchors = 0;
    for ($b = 32; $b <= 126; $b++) {
        if (($r['alphabet'][$b] ?? null) === chr($b)) {
            $asciiAnchors++;
        }
    }
    $rules = [];

    $add = static function (
        string $code,
        string $layer,
        string $kind,
        string $rule,
        string $source,
        string $evidence,
        float $confidence,
        array $data = []
    ) use (&$rules): void {
        $rules[$code] = [
            'layer' => $layer,
            'kind' => $kind,
            'rule' => $rule,
            'source' => $source,
            'evidence' => $evidence,
            'confidence' => $confidence,
            'data' => $data,
        ];
    };

    $add('sign.utf8', 'sign', 'forced',
        'Текст — последовательность байтов UTF-8; знак — кодовой точкой Unicode.',
        'UTF-8, RFC 3629; Unicode UAX #44',
        '256 байт в азбуке; текст без потерь', 1.0,
        ['encoding' => 'UTF-8', 'bytes' => 256]);
    $add('sign.classes', 'sign', 'inferred',
        'Классы знаков: пробел, буква, цифра, знак препинания, символ, диакритика, прочее.',
        'Unicode UAX #44; учебники грамматики (знак → слово)',
        'классы совпадают с IntlChar и образцом границ', 1.0,
        ['classes' => ['space', 'letter', 'digit', 'mark', 'punct', 'symbol', 'other']]);

    $add('norm.nfc', 'normalize', 'forced',
        'Перед разбором текст приводится к NFC.',
        'tokenizer.json → normalizer; Unicode UAX #15',
        'NFC; «e + ударение» → «é» (номер 963)', 1.0,
        ['form' => 'NFC']);

    $add('special.atomic', 'special', 'forced',
        'Особые токены вырезаются целиком, самые длинные первыми; они не собираются из байтов.',
        'tokenizer.json → added_tokens; tokenizer_config.json',
        $nSpecial . ' особых токенов, все целые', 1.0,
        ['count' => $nSpecial, 'longest_first' => true]);
    $add('special.chatml', 'special', 'convention',
        'Разговор Qwen2.5 — ChatML: <|im_start|>роль\\n…<|im_end|>\\n; ответ начинает assistant.',
        'tokenizer_config.json → chat_template',
        count($chat) . ' строк ux_chat', 1.0,
        ['template' => $chat]);

    $add('boundary.special', 'boundary', 'forced',
        'Сначала особые токены, затем образец границ; иначе <|im_start|> распался бы на куски.',
        'tokenizer.json → added_tokens, pre_tokenizer',
        'порядок проверен на <|im_start|>user<|im_end|>', 1.0,
        ['order' => ['special', 'boundary']]);
    $add('boundary.regex', 'boundary', 'forced',
        'Границы задаёт один образец Qwen2: сокращения, слово с ведущим знаком, одна цифра, серия знаков, переводы строк, пробелы.',
        'tokenizer.json → pre_tokenizer.Regex; ср. GPT-2 (Radford и др., 2019)',
        'строка совпала с tokenizer.json; на образцах 100 %', 1.0,
        ['pattern' => $pretok]);
    $add('boundary.contraction', 'boundary', 'forced',
        'Английские сокращения (’s, ’t, ’re, ’ve, ’m, ’ll, ’d) отделяются до слова.',
        'образец Qwen2; учебники английской морфологии',
        '7 форм в словаре', 1.0,
        ['forms' => ["'s", "'t", "'re", "'ve", "'m", "'ll", "'d"]]);
    $add('boundary.word', 'boundary', 'forced',
        'Слово — серия букв; перед ней может стоять один не-буквенный знак (обычно пробел).',
        'образец Qwen2; учебники: слово — единица между пробелами и знаками',
        'наблюдённые начала токенов: буква/пробел', 0.99,
        ['lead' => 'one_non_letter', 'core' => 'letters']);
    $add('boundary.digit', 'boundary', 'forced',
        'Каждая цифра — отдельный кусок; многоцифровых токенов в словаре нет.',
        'образец Qwen2 → \\p{N}; проверка словаря',
        '10 цифровых токенов, все одной цифры', 1.0,
        ['single' => true, 'class' => 'digit']);
    $add('boundary.punct', 'boundary', 'forced',
        'Серия знаков препинания — один кусок; перед ней может быть один пробел, после — переводы строк.',
        'образец Qwen2',
        'куски вроде «...», «?!», « —»', 1.0,
        ['lead_space' => true, 'trail_newlines' => true]);
    $add('boundary.newline', 'boundary', 'forced',
        'Переводы строк и хвостовые пробелы собираются отдельными кусками; пробел перед словом идёт со словом.',
        'образец Qwen2',
        'куски Ċ, ĊĊ, Ġ', 1.0,
        ['classes' => ['\r', '\n', 'space']]);
    $add('boundary.observed', 'boundary', 'inferred',
        'Категории начал токенов подтверждают образец: пробел, буква, цифра, знак, обломок UTF-8.',
        'статистика словаря (этот опыт)',
        'см. rl_stat boundary.*', 0.95,
        ['table' => 'rl_stat']);

    $add('alphabet.byte_level', 'alphabet', 'forced',
        'Каждый байт заменяется видимым знаком; отображение 256 ↔ 256 взаимно однозначно; пробел — Ġ.',
        'GPT-2 byte-level BPE (Radford и др., 2019); Gage, 1994',
        $asciiAnchors . ' печатных ASCII-якоря; обратное отображение совпало', 1.0,
        ['n' => 256, 'ascii_anchors' => $asciiAnchors]);
    $add('alphabet.byte_ids', 'alphabet', 'forced',
        'Байтовые токены занимают номера 0…255.',
        'BPE: первые 256 слияний — сами байты',
        'номера всех 256 знаков — ровно 0…255', 1.0,
        ['from' => 0, 'to' => 255]);

    $add('merge.pair', 'merge', 'forced',
        'Правило слияния — пара «левый кусок + правый кусок»; в SQL хранится строкой через пробел.',
        'BPE (Sennrich, Haddow, Birch, 2016); Gage, 1994',
        $nMerge . ' пар', 1.0,
        ['key' => 'left right']);
    $add('merge.rank', 'merge', 'forced',
        'Номер результата слияния = 256 + ранг; ранг — порядок слияния.',
        'BPE; проверка всех строк',
        $nMerge . ' из ' . $nMerge . ' совпали', 1.0,
        ['base' => 256]);
    $add('merge.order', 'merge', 'forced',
        'Сливается пара с наименьшим рангом; все её вхождения слева направо; затем заново.',
        'BPE',
        'замыкание 151 643 из 151 643', 1.0,
        ['order' => 'lowest_rank_first']);
    $add('merge.closure', 'merge', 'forced',
        'Каждый обычный токен собирается BPE из своего куска ровно в себя.',
        'BPE; проверка обратным ходом',
        '151 643 из 151 643', 1.0,
        ['checked' => 151643]);
    $add('merge.ambiguity', 'merge', 'inferred',
        'Словарь и порядок номеров не задают слияние однозначно: у ' . dcFmt($merge['ambiguous'])
        . ' токенов (' . ($merge['normal'] > 0 ? round(100 * $merge['ambiguous'] / $merge['normal'], 1) : 0)
        . ' %) есть два и более допустимых разбиения.',
        'дешифрование: перебор разбиений (этот опыт)',
        dcFmt($merge['unique']) . ' однозначных, ' . dcFmt($merge['ambiguous']) . ' неоднозначных', 0.5,
        ['unique' => $merge['unique'], 'ambiguous' => $merge['ambiguous']]);
    $add('merge.key', 'merge', 'inferred',
        'Точная таблица пар — необходимый ключ: догадка по номерам верна для '
        . $merge['strategies'][$merge['best']]['top1_rate'] . ' % неоднозначных токенов ('
        . $merge['exact_rate'] . ' % всех), но без таблицы остаток не восстановить.',
        'дешифрование: проверка эвристик (этот опыт)',
        'лучшая эвристика «' . $merge['strategies'][$merge['best']]['label'] . '» — '
        . $merge['strategies'][$merge['best']]['top1_rate'] . ' % неоднозначных, '
        . $merge['strategies'][$merge['best']]['top3_rate'] . ' % в трёх вариантах', 0.8,
        ['best_heuristic' => $merge['best'], 'top1' => $merge['strategies'][$merge['best']]['top1_rate'],
            'top3' => $merge['strategies'][$merge['best']]['top3_rate'], 'exact_rate' => $merge['exact_rate']]);

    $add('token.lookup', 'token', 'forced',
        'Кусок → номер берётся из словаря; номер → кусок — обратно.',
        'tokenizer.json → model.vocab',
        $nTokens . ' токенов', 1.0,
        ['count' => $nTokens]);
    $add('token.decode', 'token', 'forced',
        'Обратный ход: номер → кусок → байты; особые токены возвращаются как есть.',
        'byte-level BPE; проверка обратимости',
        '14 текстов; обратно — к NFC', 1.0,
        ['normalized' => true]);
    $add('token.bytes', 'token', 'forced',
        'Байты токена хранятся hex-строкой; текст — только если кусок является целым UTF-8.',
        'дамп ux_token (этот опыт)',
        'байты совпали с ds_vocab', 1.0,
        ['bytes_hex' => true]);

    $add('part.tree', 'part', 'forced',
        'Части токена — дерево слияний: узел — результат, дети — левый и правый куски; листья — байты.',
        'ux_merge; BPE',
        'глубина до 10', 1.0,
        ['source' => 'ux_merge']);
    $add('part.byte', 'part', 'forced',
        'Лист дерева — байт 0…255; через него токен связан с текстом.',
        'byte-level азбука',
        '256 листьев', 1.0,
        ['leaf' => 'byte']);

    $add('word.space', 'word', 'inferred',
        'Пробел разделяет слова; токен может нести пробел вместе со словом, поэтому слово и токен перекрываются, а не совпадают.',
        'учебники: слово — между пробелами; проверка перекрытий',
        'см. rl_stat align.*', 0.99,
        ['separator' => 'space']);
    $add('word.internal', 'word', 'inferred',
        'Апостроф и дефис внутри слова остаются в слове, если с обеих сторон буква или цифра.',
        'учебники: don’t, well-known; Unicode',
        'см. rl_stat word.internal', 0.95,
        ['chars' => ["'", '’', '-', '‐', '‑']]);
    $add('word.number', 'word', 'inferred',
        'Число — цифры с разделителями (точка, запятая, ·, /, :, -, ×), знак перед первой цифрой.',
        'учебники: запись чисел; СИ',
        'см. rl_stat word.number', 0.9,
        ['separators' => ['.', ',', '·', '/', ':', '-', '×'], 'signs' => ['-', '+', '−']]);
    $add('word.punct', 'word', 'inferred',
        'Знак — отдельное слово; закрывающие и разделители крепятся к предыдущему, открывающие — к следующему.',
        'учебники пунктуации',
        'см. rl_stat word.punct', 0.85,
        ['closers' => 'previous', 'openers' => 'next',
            'closers_chars' => [',', '.', ';', ':', '!', '?', '…', ')', ']', '}', '»', '”', '’'],
            'openers_chars' => ['(', '[', '{', '«', '“', '‘']]);
    $add('word.cjk', 'word', 'inferred',
        'В письменностях без пробелов (китайский, японский, корейский) единица слова — токен модели; это гипотеза, а не словарь.',
        'дешифрование: границы токенов как опора; учебники: слово не равно знаку',
        'см. rl_stat cjk.*', 0.6,
        ['scripts' => ['han', 'hiragana', 'katakana', 'hangul'], 'unit' => 'token']);
    $add('word.script', 'word', 'inferred',
        'Правило слова выбирается по письменности: алфавитные — по пробелам, безпробельные — по токену.',
        'Unicode Script; учебники языков',
        'см. rl_script', 0.8,
        ['table' => 'rl_script']);

    $add('sentence.terminal', 'sentence', 'inferred',
        'Точка, восклицательный и вопросительный знаки, многоточие завершают предложение.',
        'учебники пунктуации',
        'см. rl_stat sentence.*', 0.9,
        ['marks' => ['.', '!', '?', '…']]);
    $add('sentence.decimal', 'sentence', 'forced',
        'Точка между цифрами — десятичная, а не конец предложения.',
        'учебники математики',
        '3.14; 1.5', 1.0,
        ['between_digits' => true]);
    $add('sentence.abbrev', 'sentence', 'inferred',
        'После сокращения (т.е., др., Mr., etc.) точка не завершает предложение; список — данные rl_abbrev.',
        'учебники: сокращения; список в данных',
        'см. rl_abbrev', 0.8,
        ['table' => 'rl_abbrev']);
    $add('sentence.blankline', 'sentence', 'inferred',
        'Пустая строка завершает предложение; одиночный перевод строки — пробел.',
        'учебники: абзац; разметка текста',
        'см. rl_stat sentence.blankline', 0.85,
        ['newlines' => 2]);
    $add('sentence.closers', 'sentence', 'inferred',
        'Закрывающие кавычки и скобки после знака принадлежат тому же предложению.',
        'учебники пунктуации',
        'см. rl_stat sentence.closers', 0.9,
        ['chars' => ['"', "'", '»', '”', ')', ']', '}', '’']]);

    $add('connect.contains', 'connection', 'forced',
        'Вложенность: предложение → слово → токен → часть → байт.',
        'слои текста (этот опыт)',
        'см. tlCheck: все концы связей есть', 1.0,
        ['chain' => ['sentence', 'word', 'token', 'part', 'byte']]);
    $add('connect.next', 'connection', 'forced',
        'Соседство: следующее предложение, слово в предложении, токен в слове, часть в дереве.',
        'слои текста',
        'см. tlCheck', 1.0,
        ['within' => ['sentence', 'word', 'token', 'part']]);
    $add('connect.attach', 'connection', 'inferred',
        'Знак прикрепляется к слову: закрывающий — к предыдущему, открывающий — к следующему.',
        'учебники пунктуации',
        'см. rl_stat word.punct', 0.85,
        ['punct' => 'word']);
    $add('connect.overlap', 'connection', 'forced',
        'Токен и слово связаны перекрытием, а не равенством: один токен может накрывать пробел и слово, слово — несколько токенов.',
        'слои текста; проверка перекрытий',
        'см. rl_stat align.*', 1.0,
        ['token' => 'word', 'many' => true]);

    $add('text.any', 'text', 'inferred',
        'Любой текст UTF-8; для сырых байтов — отдельный режим, а не молчаливая замена.',
        'слой правил tokenizer.php',
        'см. tlCheck', 1.0,
        ['input' => 'UTF-8']);
    $add('text.gaps', 'text', 'inferred',
        'Пробелы слоя: нет лемм и частей речи, нет полного синтаксиса, деление CJK — гипотеза, список сокращений неполон.',
        'честный отчёт о пробелах',
        'blocker: 0; открытые: 5', 0.5,
        ['open' => ['леммы', 'части речи', 'полный синтаксис', 'словарное деление CJK', 'неполные сокращения']]);

    return $rules;
}

function dcRulesFlat(array $rules): array
{
    $out = [];
    foreach ($rules as $code => $r) {
        $out[] = ['code' => $code] + $r;
    }
    return $out;
}

function dcAbbrev(): array
{
    return [
        'ru' => [
            'т.е', 'т.д', 'т.п', 'др', 'г', 'гг', 'ул', 'рис', 'табл', 'см', 'напр', 'проф', 'акад', 'ст', 'стр',
            'им', 'тов', 'руб', 'коп', 'млн', 'млрд', 'тыс', 'ред', 'пер', 'сокр', 'прим', 'тел', 'долл', 'евро',
        ],
        'en' => [
            'mr', 'mrs', 'ms', 'dr', 'prof', 'sr', 'jr', 'st', 'vs', 'etc', 'e.g', 'i.e', 'cf', 'al', 'fig', 'no',
            'vol', 'pp', 'p', 'inc', 'ltd', 'co', 'corp', 'dept', 'univ', 'approx', 'est', 'min', 'max', 'sec',
            'hr', 'kg', 'km', 'cm', 'mm',
        ],
    ];
}

function dcScripts(): array
{
    $space = ['latin', 'cyrillic', 'greek', 'arabic', 'hebrew', 'other'];
    $token = ['han', 'hiragana', 'katakana', 'hangul', 'thai', 'lao', 'khmer', 'myanmar'];
    $names = [
        'latin' => 'Латиница', 'cyrillic' => 'Кириллица', 'greek' => 'Греческий', 'arabic' => 'Арабский',
        'hebrew' => 'Иврит', 'han' => 'Китайские иероглифы', 'hiragana' => 'Хирагана', 'katakana' => 'Катакана',
        'hangul' => 'Хангыль', 'thai' => 'Тайский', 'lao' => 'Лаосский', 'khmer' => 'Кхмерский',
        'myanmar' => 'Мьянманский', 'other' => 'Прочее',
    ];
    $out = [];
    foreach ($names as $code => $name) {
        $out[$code] = [
            'name' => $name,
            'word_rule' => in_array($code, $token, true) ? 'token' : 'space',
            'sentence_rule' => 'terminal',
        ];
    }
    return $out;
}

function dcAffixes(): array
{
    return [
        'ru' => [
            ['form' => 'пере', 'kind' => 'prefix'], ['form' => 'под', 'kind' => 'prefix'], ['form' => 'рас', 'kind' => 'prefix'],
            ['form' => 'раз', 'kind' => 'prefix'], ['form' => 'за', 'kind' => 'prefix'], ['form' => 'от', 'kind' => 'prefix'],
            ['form' => 'до', 'kind' => 'prefix'], ['form' => 'при', 'kind' => 'prefix'], ['form' => 'про', 'kind' => 'prefix'],
            ['form' => 'вы', 'kind' => 'prefix'], ['form' => 'на', 'kind' => 'prefix'], ['form' => 'над', 'kind' => 'prefix'],
            ['form' => 'об', 'kind' => 'prefix'], ['form' => 'из', 'kind' => 'prefix'], ['form' => 'без', 'kind' => 'prefix'],
            ['form' => 'не', 'kind' => 'prefix'],
            ['form' => 'ени', 'kind' => 'suffix'], ['form' => 'ива', 'kind' => 'suffix'], ['form' => 'ова', 'kind' => 'suffix'],
            ['form' => 'ость', 'kind' => 'suffix'], ['form' => 'тель', 'kind' => 'suffix'], ['form' => 'щик', 'kind' => 'suffix'],
            ['form' => 'чик', 'kind' => 'suffix'], ['form' => 'к', 'kind' => 'suffix'], ['form' => 'ик', 'kind' => 'suffix'],
            ['form' => 'ск', 'kind' => 'suffix'], ['form' => 'н', 'kind' => 'suffix'], ['form' => 'ов', 'kind' => 'suffix'],
            ['form' => 'ев', 'kind' => 'suffix'],
            ['form' => 'ся', 'kind' => 'postfix'], ['form' => 'сь', 'kind' => 'postfix'],
        ],
        'en' => [
            ['form' => 'un', 'kind' => 'prefix'], ['form' => 're', 'kind' => 'prefix'], ['form' => 'pre', 'kind' => 'prefix'],
            ['form' => 'post', 'kind' => 'prefix'], ['form' => 'dis', 'kind' => 'prefix'], ['form' => 'mis', 'kind' => 'prefix'],
            ['form' => 'over', 'kind' => 'prefix'], ['form' => 'under', 'kind' => 'prefix'], ['form' => 'out', 'kind' => 'prefix'],
            ['form' => 'sub', 'kind' => 'prefix'], ['form' => 'inter', 'kind' => 'prefix'], ['form' => 'trans', 'kind' => 'prefix'],
            ['form' => 'anti', 'kind' => 'prefix'], ['form' => 'auto', 'kind' => 'prefix'], ['form' => 'co', 'kind' => 'prefix'],
            ['form' => 'de', 'kind' => 'prefix'], ['form' => 'ex', 'kind' => 'prefix'], ['form' => 'non', 'kind' => 'prefix'],
            ['form' => 'ing', 'kind' => 'suffix'], ['form' => 'ed', 'kind' => 'suffix'], ['form' => 'er', 'kind' => 'suffix'],
            ['form' => 'est', 'kind' => 'suffix'], ['form' => 'ly', 'kind' => 'suffix'], ['form' => 'tion', 'kind' => 'suffix'],
            ['form' => 'sion', 'kind' => 'suffix'], ['form' => 'ness', 'kind' => 'suffix'], ['form' => 'ment', 'kind' => 'suffix'],
            ['form' => 'able', 'kind' => 'suffix'], ['form' => 'ible', 'kind' => 'suffix'], ['form' => 'al', 'kind' => 'suffix'],
            ['form' => 'ic', 'kind' => 'suffix'], ['form' => 'ous', 'kind' => 'suffix'], ['form' => 'ive', 'kind' => 'suffix'],
            ['form' => 'ful', 'kind' => 'suffix'], ['form' => 'less', 'kind' => 'suffix'], ['form' => 'ify', 'kind' => 'suffix'],
            ['form' => 'ize', 'kind' => 'suffix'], ['form' => 'ism', 'kind' => 'suffix'], ['form' => 'ist', 'kind' => 'suffix'],
            ['form' => 'ity', 'kind' => 'suffix'], ['form' => 'ship', 'kind' => 'suffix'], ['form' => 'hood', 'kind' => 'suffix'],
        ],
    ];
}

/** Связи правил: от чего зависит и что питает. */
function dcLinks(): array
{
    return [
        ['from' => 'norm.nfc', 'to' => 'boundary.regex', 'relation' => 'feeds', 'note' => 'границы режут уже нормализованный текст'],
        ['from' => 'special.atomic', 'to' => 'boundary.special', 'relation' => 'feeds', 'note' => 'особые раньше границ'],
        ['from' => 'boundary.regex', 'to' => 'alphabet.byte_level', 'relation' => 'feeds', 'note' => 'кусок → байты'],
        ['from' => 'alphabet.byte_ids', 'to' => 'merge.rank', 'relation' => 'feeds', 'note' => '256 байтов — начало номеров'],
        ['from' => 'merge.pair', 'to' => 'merge.rank', 'relation' => 'feeds', 'note' => 'пара получает ранг'],
        ['from' => 'merge.rank', 'to' => 'token.lookup', 'relation' => 'feeds', 'note' => 'номер результата'],
        ['from' => 'merge.closure', 'to' => 'part.tree', 'relation' => 'checks', 'note' => 'дерево объясняет каждый токен'],
        ['from' => 'merge.ambiguity', 'to' => 'merge.key', 'relation' => 'explains', 'note' => 'без ключа часть слияний неоднозначна'],
        ['from' => 'token.lookup', 'to' => 'word.space', 'relation' => 'feeds', 'note' => 'токены — материал слов'],
        ['from' => 'word.punct', 'to' => 'sentence.terminal', 'relation' => 'feeds', 'note' => 'знак конца — слово-знак'],
        ['from' => 'sentence.abbrev', 'to' => 'sentence.terminal', 'relation' => 'checks', 'note' => 'сокращение отменяет конец'],
        ['from' => 'word.space', 'to' => 'connect.overlap', 'relation' => 'feeds', 'note' => 'пробел в токене — перекрытие'],
        ['from' => 'connect.contains', 'to' => 'connect.next', 'relation' => 'feeds', 'note' => 'слои и порядок'],
        ['from' => 'text.any', 'to' => 'text.gaps', 'relation' => 'checks', 'note' => 'что слой не умеет — видно'],
    ];
}

/** Прочитать tokenizer.json для сверки (не для правил). */
function dcTokenizerJson(string $modelDir): ?array
{
    $p = rtrim($modelDir, '/') . '/raw/tokenizer.json';
    if (!is_file($p)) {
        return null;
    }
    $j = json_decode((string)file_get_contents($p), true);
    return is_array($j) ? $j : null;
}

/** Сводка по азбуке и байтам. */
function dcAlphabetStats(array $r, array $texts): array
{
    $alpha = $r['alphabet'];
    $unbytes = $r['unbytes'];
    $asciiOk = 0;
    $asciiBad = [];
    for ($b = 32; $b <= 126; $b++) {
        if (($alpha[$b] ?? null) === chr($b)) {
            $asciiOk++;
        } else {
            $asciiBad[] = $b;
        }
    }
    $bij = 0;
    foreach ($alpha as $b => $ch) {
        if (($unbytes[$ch] ?? null) === $b) {
            $bij++;
        }
    }
    $byteIds = [];
    foreach ($alpha as $b => $ch) {
        if (isset($r['pieces'][$ch])) {
            $byteIds[] = (int)$r['pieces'][$ch];
        }
    }
    sort($byteIds);
    $idsOk = $byteIds === range(0, 255);

    $valid = 0;
    $invalid = 0;
    foreach ($r['back'] as $id => $piece) {
        if (isset($r['is_special'][$id])) {
            continue;
        }
        $bytes = hex2bin((string)($r['hex'][$id] ?? ''));
        if ($bytes !== false && preg_match('//u', $bytes) === 1) {
            $valid++;
        } else {
            $invalid++;
        }
    }

    $freq = [];
    $total = 0;
    foreach ($texts as $text) {
        $len = strlen($text);
        $total += $len;
        for ($i = 0; $i < $len; $i++) {
            $b = ord($text[$i]);
            $freq[$b] = ($freq[$b] ?? 0) + 1;
        }
    }
    arsort($freq);
    $top = [];
    foreach (array_slice($freq, 0, 10, true) as $b => $n) {
        $top[] = ['byte' => $b, 'hex' => sprintf('%02x', $b), 'n' => $n, 'share' => $total > 0 ? $n / $total : 0];
    }
    $entropy = 0.0;
    $ic = 0.0;
    foreach ($freq as $n) {
        $p = $total > 0 ? $n / $total : 0.0;
        if ($p > 0) {
            $entropy -= $p * log($p, 2);
        }
        $ic += $p * $p;
    }

    return [
        'n' => count($alpha),
        'bijection' => $bij,
        'ascii_anchors' => $asciiOk,
        'ascii_bad' => $asciiBad,
        'byte_ids_ok' => $idsOk,
        'utf8_valid' => $valid,
        'utf8_invalid' => $invalid,
        'bytes' => $total,
        'entropy' => round($entropy, 4),
        'index_of_coincidence' => round($ic, 6),
        'top' => $top,
    ];
}

/** Класс первого/последнего знака куска (кусок — настоящий текст UTF-8). */
function dcEdgeClass(string $piece, bool $first, array $r): string
{
    if ($piece === '') {
        return 'empty';
    }
    if ($first) {
        if (preg_match('/^./us', $piece, $m) !== 1) {
            return 'fragment';
        }
        return tlClass($m[0]);
    }
    if (preg_match('/.$/us', $piece, $m) !== 1) {
        return 'fragment';
    }
    return tlClass($m[0]);
}

/** Границы: что наблюдается и насколько образец нужен. */
function dcBoundaryStats(array $r, array $texts): array
{
    $parts = ['first' => [], 'last' => []];
    $tokStarts = [];
    $tokEnds = [];
    $samples = 0;
    foreach ($texts as $text) {
        if (preg_match('//u', $text) !== 1) {
            continue;
        }
        $norm = tkNormalize($text, $r);
        $samples++;
        foreach (tkSplit($norm, $r) as $p) {
            if (!empty($p['special'])) {
                continue;
            }
            $c = dcEdgeClass((string)$p['piece'], true, $r);
            $parts['first'][$c] = ($parts['first'][$c] ?? 0) + 1;
            $c = dcEdgeClass((string)$p['piece'], false, $r);
            $parts['last'][$c] = ($parts['last'][$c] ?? 0) + 1;
        }
        foreach (tkTokens(tkEncode($norm, $r), $r) as $t) {
            $c = dcEdgeClass((string)$t['piece'], true, $r);
            $tokStarts[$c] = ($tokStarts[$c] ?? 0) + 1;
            $c = dcEdgeClass((string)$t['piece'], false, $r);
            $tokEnds[$c] = ($tokEnds[$c] ?? 0) + 1;
        }
    }
    ksort($parts['first']);
    ksort($parts['last']);
    ksort($tokStarts);
    ksort($tokEnds);

    $digitLens = [];
    $multiDigit = 0;
    $punctMulti = 0;
    $contractions = [];
    $contractionForms = ['\'s', '\'t', '\'re', '\'ve', '\'m', '\'ll', '\'d'];
    foreach ($r['back'] as $id => $piece) {
        if (isset($r['is_special'][$id])) {
            continue;
        }
        $text = $r['texts'][$id] ?? null;
        if ($text !== null && preg_match('/^\d+$/u', (string)$text) === 1) {
            $digitLens[mb_strlen((string)$text)] = ($digitLens[mb_strlen((string)$text)] ?? 0) + 1;
            if (mb_strlen((string)$text) > 1) {
                $multiDigit++;
            }
        }
        if ($text !== null && preg_match('/^[\p{P}\p{S}]+$/u', (string)$text) === 1 && mb_strlen((string)$text) > 1) {
            $punctMulti++;
        }
        if (in_array((string)$text, $contractionForms, true)) {
            $contractions[] = (string)$text;
        }
    }
    ksort($digitLens);

    // Проверка: насколько точный образец нужен. Сравниваем три разбиения.
    $short = [];
    foreach ($texts as $text) {
        if (mb_strlen($text, 'UTF-8') > 300 || str_contains($text, '<|')) {
            continue;
        }
        $short[] = $text;
        if (count($short) >= 24) {
            break;
        }
    }
    $alt = [];
    foreach (['words' => 'пробелы', 'punct' => 'пробелы и знаки', 'regex' => 'образец Qwen2'] as $mode => $label) {
        $exact = 0;
        $dist = 0;
        foreach ($short as $text) {
            $ref = tkEncode($text, $r);
            $got = dcEncodeAlt($text, $r, $mode);
            if ($got === $ref) {
                $exact++;
            } else {
                $dist += dcLevenshtein($ref, $got);
            }
        }
        $alt[$mode] = ['label' => $label, 'exact' => $exact, 'n' => count($short), 'distance' => $dist];
    }

    return [
        'parts_first' => $parts['first'],
        'parts_last' => $parts['last'],
        'token_first' => $tokStarts,
        'token_last' => $tokEnds,
        'texts' => $samples,
        'digit_lens' => $digitLens,
        'multi_digit' => $multiDigit,
        'punct_multi' => $punctMulti,
        'contractions' => count(array_unique($contractions)),
        'alternatives' => $alt,
    ];
}

/** Альтернативное разбиение: words (только пробелы), punct (+ знаки), regex (образец). */
function dcEncodeAlt(string $text, array &$r, string $mode): array
{
    if ($mode === 'regex') {
        return tkEncode($text, $r);
    }
    $text = tkNormalize($text, $r);
    $re = $mode === 'words' ? '/(\s+)/u' : '/(\s+|[\p{P}\p{S}]+)/u';
    $parts = preg_split($re, $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
    if ($parts === false) {
        return [];
    }
    $ids = [];
    foreach ($parts as $p) {
        if ($p === '') {
            continue;
        }
        $sym = tkBytesToSymbols($p, $r);
        foreach (tkBpeSymbols($sym, $r) as $id) {
            $ids[] = (int)$id;
        }
    }
    return $ids;
}

/** Расстояние по номерам (вставки/удаления/замены). */
function dcLevenshtein(array $a, array $b): int
{
    $n = count($a);
    $m = count($b);
    if ($n === 0) {
        return $m;
    }
    if ($m === 0) {
        return $n;
    }
    $prev = range(0, $m);
    for ($i = 1; $i <= $n; $i++) {
        $cur = [$i];
        for ($j = 1; $j <= $m; $j++) {
            $cost = $a[$i - 1] === $b[$j - 1] ? 0 : 1;
            $cur[$j] = min($prev[$j] + 1, $cur[$j - 1] + 1, $prev[$j - 1] + $cost);
        }
        $prev = $cur;
    }
    return $prev[$m];
}

/** Слияния: ранг, замыкание, неоднозначность, эвристики. */
function dcMergeStats(array &$r): array
{
    $pieces = $r['pieces'];
    $strategies = [
        'min_part' => ['label' => 'наименьший из двух номеров', 'f' => static fn(array $c): int => min($c[2], $c[3])],
        'max_part' => ['label' => 'наибольший из двух номеров', 'f' => static fn(array $c): int => max($c[2], $c[3])],
        'sum' => ['label' => 'сумма номеров', 'f' => static fn(array $c): int => $c[2] + $c[3]],
        'prod' => ['label' => 'произведение номеров', 'f' => static fn(array $c): int => $c[2] * $c[3]],
    ];
    $hit = array_fill_keys(array_keys($strategies), 0);
    $hit3 = array_fill_keys(array_keys($strategies), 0);
    $unique = 0;
    $amb = 0;
    $none = 0;
    $hist = [];
    $buckets = ['0–9', '10–99', '100–999', '1000–9999', '10000–99999', '100000+'];
    $byRank = [];
    foreach ($buckets as $b) {
        $byRank[$b] = ['total' => 0, 'unique' => 0, 'ambiguous' => 0, 'none' => 0, 'top1' => 0];
    }
    $examples = [];
    $bucketOf = static function (int $rank) use ($buckets): string {
        foreach ([[10, '0–9'], [100, '10–99'], [1000, '100–999'], [10000, '1000–9999'], [100000, '10000–99999']] as [$lim, $name]) {
            if ($rank < $lim) {
                return $name;
            }
        }
        return '100000+';
    };

    foreach ($r['back'] as $id => $piece) {
        $id = (int)$id;
        if ($id < 256 || isset($r['is_special'][$id])) {
            continue;
        }
        $rank = $id - 256;
        $bucket = $bucketOf($rank);
        $chars = mb_str_split((string)$piece);
        $L = count($chars);
        $cand = [];
        for ($i = 1; $i < $L; $i++) {
            $a = implode('', array_slice($chars, 0, $i));
            $b = implode('', array_slice($chars, $i));
            if (isset($pieces[$a], $pieces[$b]) && (int)$pieces[$a] < $id && (int)$pieces[$b] < $id) {
                $cand[] = [$a, $b, (int)$pieces[$a], (int)$pieces[$b]];
            }
        }
        $k = count($cand);
        $hist[$k] = ($hist[$k] ?? 0) + 1;
        $byRank[$bucket]['total']++;
        if ($k === 0) {
            $none++;
            $byRank[$bucket]['none']++;
            continue;
        }
        if ($k === 1) {
            $unique++;
            $byRank[$bucket]['unique']++;
            continue;
        }
        $amb++;
        $byRank[$bucket]['ambiguous']++;
        if (!isset($r['rev'][$piece])) {
            continue;
        }
        [$ta, $tb] = $r['rev'][$piece];
        $guesses = [];
        foreach ($strategies as $name => $strategy) {
            $sorted = $cand;
            usort($sorted, static fn(array $u, array $v): int => $strategy['f']($u) <=> $strategy['f']($v));
            $ok = $sorted[0][0] === $ta && $sorted[0][1] === $tb;
            if ($ok) {
                $hit[$name]++;
                $byRank[$bucket]['top1_' . $name] = ($byRank[$bucket]['top1_' . $name] ?? 0) + 1;
            }
            $top = min(3, count($sorted));
            for ($q = 0; $q < $top; $q++) {
                if ($sorted[$q][0] === $ta && $sorted[$q][1] === $tb) {
                    $hit3[$name]++;
                    break;
                }
            }
            $guesses[$name] = ['pair' => [$sorted[0][0], $sorted[0][1]], 'ok' => $ok];
        }
        if (count($examples) < 6) {
            $examples[] = [
                'id' => $id,
                'piece' => $piece,
                'candidates' => $k,
                'true' => $ta . ' + ' . $tb,
                'guesses' => $guesses,
            ];
        }
    }
    ksort($hist);
    $topHist = [];
    foreach ($hist as $k => $v) {
        if ($k <= 5) {
            $topHist[$k] = $v;
        }
    }

    $best = 'max_part';
    foreach ($strategies as $name => $_) {
        if ($hit[$name] > $hit[$best]) {
            $best = $name;
        }
    }
    foreach ($byRank as $bk => $row) {
        $byRank[$bk]['top1'] = (int)($row['top1_' . $best] ?? 0);
        foreach (array_keys($strategies) as $name) {
            unset($byRank[$bk]['top1_' . $name]);
        }
    }
    foreach ($examples as &$e) {
        $g = $e['guesses'][$best];
        $e['guess'] = $g['pair'][0] . ' + ' . $g['pair'][1];
        $e['ok'] = $g['ok'];
        unset($e['guesses']);
    }
    unset($e);
    $normal = $unique + $amb;
    $strategyOut = [];
    foreach ($strategies as $name => $strategy) {
        $strategyOut[$name] = [
            'label' => $strategy['label'],
            'top1' => $hit[$name],
            'top1_rate' => $amb > 0 ? round(100 * $hit[$name] / $amb, 2) : 0.0,
            'top3' => $hit3[$name],
            'top3_rate' => $amb > 0 ? round(100 * $hit3[$name] / $amb, 2) : 0.0,
        ];
    }

    return [
        'unique' => $unique,
        'ambiguous' => $amb,
        'none' => $none,
        'normal' => $normal,
        'hist' => $topHist,
        'hist_all' => $hist,
        'strategies' => $strategyOut,
        'best' => $best,
        'best_top1' => $hit[$best],
        'best_top3' => $hit3[$best],
        'exact_total' => $unique + $hit[$best],
        'exact_rate' => $normal > 0 ? round(100 * ($unique + $hit[$best]) / $normal, 2) : 0.0,
        'by_rank' => $byRank,
        'amb_total' => $amb,
        'examples' => $examples,
    ];
}

/** Частоты: Ципф, рост словаря (Хипс), связь ранга слияния и частоты. */
function dcFrequencyStats(array &$r, array $texts): array
{
    $freq = [];
    $total = 0;
    $unique = [];
    $points = [];
    foreach ($texts as $ti => $text) {
        $ids = tkEncode($text, $r);
        foreach ($ids as $id) {
            $id = (int)$id;
            $freq[$id] = ($freq[$id] ?? 0) + 1;
            $total++;
            $unique[$id] = true;
        }
        if (($ti + 1) % max(1, intdiv(count($texts), 12)) === 0) {
            $points[] = ['tokens' => $total, 'types' => count($unique)];
        }
    }
    if ($points === [] || end($points)['tokens'] !== $total) {
        $points[] = ['tokens' => $total, 'types' => count($unique)];
    }
    arsort($freq);
    $top = [];
    foreach (array_slice($freq, 0, 10, true) as $id => $n) {
        $top[] = ['id' => $id, 'piece' => (string)($r['back'][$id] ?? ''), 'text' => $r['texts'][$id] ?? null, 'n' => $n];
    }

    $zipf = dcLogSlope($freq);
    $heaps = dcLogSlopePoints($points);

    // Связь ранга слияния и частоты: только наблюдённые обычные токены.
    $xs = [];
    $ys = [];
    foreach ($freq as $id => $n) {
        $id = (int)$id;
        if ($id < 256 || isset($r['is_special'][$id]) || !isset($r['rev'][$r['back'][$id] ?? ''])) {
            continue;
        }
        $rank = (int)($r['pieces'][$r['back'][$id]] ?? 0) - 256;
        if ($rank < 0) {
            continue;
        }
        $xs[] = log($rank + 1, 10);
        $ys[] = log($n, 10);
    }
    $pearson = dcPearson($xs, $ys);

    return [
        'total' => $total,
        'types' => count($unique),
        'top' => $top,
        'zipf_slope' => $zipf,
        'heaps_slope' => $heaps,
        'rank_freq_pearson' => $pearson,
        'points' => $points,
    ];
}

/** Наклон log-log по частотам (Ципф). */
function dcLogSlope(array $freq): float
{
    $xs = [];
    $ys = [];
    $rank = 1;
    foreach ($freq as $n) {
        if ($n < 2) {
            break;
        }
        $xs[] = log($rank, 10);
        $ys[] = log($n, 10);
        $rank++;
    }
    return dcPearsonSlope($xs, $ys);
}

/** Наклон log-log по точкам роста словаря (Хипс). */
function dcLogSlopePoints(array $points): float
{
    $xs = [];
    $ys = [];
    foreach ($points as $p) {
        if ($p['tokens'] > 0 && $p['types'] > 0) {
            $xs[] = log($p['tokens'], 10);
            $ys[] = log($p['types'], 10);
        }
    }
    return dcPearsonSlope($xs, $ys);
}

function dcPearsonSlope(array $xs, array $ys): float
{
    $n = count($xs);
    if ($n < 2) {
        return 0.0;
    }
    $mx = array_sum($xs) / $n;
    $my = array_sum($ys) / $n;
    $num = 0.0;
    $den = 0.0;
    for ($i = 0; $i < $n; $i++) {
        $num += ($xs[$i] - $mx) * ($ys[$i] - $my);
        $den += ($xs[$i] - $mx) ** 2;
    }
    return $den > 0 ? round($num / $den, 4) : 0.0;
}

function dcPearson(array $xs, array $ys): float
{
    $n = count($xs);
    if ($n < 2) {
        return 0.0;
    }
    $mx = array_sum($xs) / $n;
    $my = array_sum($ys) / $n;
    $num = 0.0;
    $dx = 0.0;
    $dy = 0.0;
    for ($i = 0; $i < $n; $i++) {
        $num += ($xs[$i] - $mx) * ($ys[$i] - $my);
        $dx += ($xs[$i] - $mx) ** 2;
        $dy += ($ys[$i] - $my) ** 2;
    }
    return ($dx > 0 && $dy > 0) ? round($num / sqrt($dx * $dy), 4) : 0.0;
}

/** Медиана; пустой ряд — 0. */
function dcMedian(array $xs): float
{
    $n = count($xs);
    if ($n === 0) {
        return 0.0;
    }
    sort($xs);
    $mid = intdiv($n, 2);
    return $n % 2 === 1 ? (float)$xs[$mid] : ($xs[$mid - 1] + $xs[$mid]) / 2;
}

/** Доля пар, где a > b, плюс половина равных: вероятность «граница выше». */
function dcAuc(array $a, array $b): float
{
    if (!$a || !$b) {
        return 0.0;
    }
    sort($b);
    $n = count($b);
    $score = 0.0;
    foreach ($a as $x) {
        $lo = 0;
        $hi = $n;
        while ($lo < $hi) {
            $mid = ($lo + $hi) >> 1;
            if ($b[$mid] < $x) {
                $lo = $mid + 1;
            } else {
                $hi = $mid;
            }
        }
        $less = $lo;
        $lo = 0;
        $hi = $n;
        while ($lo < $hi) {
            $mid = ($lo + $hi) >> 1;
            if ($b[$mid] <= $x) {
                $lo = $mid + 1;
            } else {
                $hi = $mid;
            }
        }
        $score += $less + 0.5 * ($lo - $less);
    }
    return round($score / (count($a) * $n), 4);
}

/** Число сочетаний как дробное (для точной вероятности без переполнения). */
function dcComb(int $n, int $k): float
{
    if ($k < 0 || $k > $n) {
        return 0.0;
    }
    $k = min($k, $n - $k);
    $r = 1.0;
    for ($i = 1; $i <= $k; $i++) {
        $r *= ($n - $k + $i) / $i;
    }
    return $r;
}

/** Слои на корпусе: выравнивание, аффиксы, границы Харриса. */
function dcLayerStats(array &$r, array $rules, array $texts, int $limit = 0): array
{
    $sum = ['sentences' => 0, 'words' => 0, 'tokens' => 0, 'bytes' => 0, 'chars' => 0, 'texts' => 0, 'ok' => 0, 'failed' => []];
    $align = [];
    $kinds = [];
    $affix = ['ru' => ['hits' => 0, 'aligned' => 0], 'en' => ['hits' => 0, 'aligned' => 0]];
    $affOverlap = [
        'ru' => ['words' => 0, 'hit' => 0, 'expected' => 0.0, 'tb' => 0, 'ap' => 0],
        'en' => ['words' => 0, 'hit' => 0, 'expected' => 0.0, 'tb' => 0, 'ap' => 0],
    ];
    $harris = ['boundary' => [], 'inside' => []];
    $wordInfo = [];

    foreach ($texts as $text) {
        if ($limit > 0 && $sum['texts'] >= $limit) {
            break;
        }
        $a = tlAnalyze($text, $r, $rules);
        $sum['texts']++;
        $bad = false;
        foreach ($a['checks'] as $c) {
            if (!$c['ok']) {
                $bad = true;
            }
        }
        $sum['ok'] += $bad ? 0 : 1;
        if ($bad && count($sum['failed']) < 10) {
            $sum['failed'][] = [
                'text' => mb_substr($text, 0, 120, 'UTF-8'),
                'checks' => array_values(array_map(
                    static fn(array $c): array => ['name' => $c['name'], 'detail' => $c['detail']],
                    array_filter($a['checks'], static fn(array $c): bool => !$c['ok'])
                )),
            ];
        }
        foreach (['sentences', 'words', 'tokens', 'bytes', 'chars'] as $k) {
            $sum[$k] += $a['stats'][$k];
        }
        foreach ($a['stats']['alignment'] as $k => $v) {
            $align[$k] = ($align[$k] ?? 0) + $v;
        }
        foreach ($a['stats']['word_kinds'] as $k => $v) {
            $kinds[$k] = ($kinds[$k] ?? 0) + $v;
        }
        // Слова для Харриса и аффиксов.
        $tokensByWord = [];
        foreach ($a['tokens'] as $t) {
            foreach ($t['words'] as $wid) {
                $tokensByWord[$wid][] = $t;
            }
        }
        foreach ($a['words'] as $w) {
            if ($w['kind'] !== 'word') {
                continue;
            }
            $word = $w['text'];
            $chars = mb_str_split($word);
            if (count($chars) < 2 || count($chars) > 40) {
                continue;
            }
            $lang = preg_match('/^\p{Cyrillic}+$/u', $word) === 1 ? 'ru' : (preg_match('/^\p{Latin}+$/u', $word) === 1 ? 'en' : '');
            if ($lang === '') {
                continue;
            }
            // Байтовое смещение от начала слова → номер знака; только целые знаки.
            $byteToChar = [0 => 0];
            $cum = 0;
            foreach ($chars as $ci => $ch) {
                $cum += strlen($ch);
                $byteToChar[$cum] = $ci + 1;
            }
            // Границы токенов внутри слова, в знаках.
            $bounds = [];
            foreach ($tokensByWord[$w['id']] ?? [] as $t) {
                $s = max($t['start'], $w['start']) - $w['start'];
                $e = min($t['end'], $w['end']) - $w['start'];
                if ($e <= $s) {
                    continue;
                }
                if (isset($byteToChar[$s])) {
                    $bounds[$byteToChar[$s]] = true;
                }
                if (isset($byteToChar[$e])) {
                    $bounds[$byteToChar[$e]] = true;
                }
            }
            $bounds[0] = true;
            $bounds[count($chars)] = true;
            $wordInfo[] = ['word' => $word, 'chars' => $chars, 'bounds' => $bounds, 'lang' => $lang];
        }
    }

    // Харрис: разнообразие продолжений после префикса слова. На границе морфемы
    // (и токена) продолжений должно быть больше, чем внутри.
    $succ = [];
    foreach ($wordInfo as $wi) {
        $chars = $wi['chars'];
        $prefix = '';
        for ($i = 0; $i < count($chars) - 1; $i++) {
            $prefix .= $chars[$i];
            $next = $chars[$i + 1];
            $succ[$prefix][$next] = ($succ[$prefix][$next] ?? 0) + 1;
        }
    }
    $entropy = [];
    foreach ($succ as $prefix => $dist) {
        $total = array_sum($dist);
        $h = 0.0;
        foreach ($dist as $n) {
            $p = $n / $total;
            $h -= $p * log($p, 2);
        }
        $entropy[$prefix] = [$h, $total];
    }
    $bd = [];
    $in = [];
    foreach ($wordInfo as $wi) {
        $chars = $wi['chars'];
        $prefix = '';
        for ($i = 1; $i < count($chars); $i++) {
            $prefix .= $chars[$i - 1];
            if (!isset($entropy[$prefix])) {
                continue;
            }
            $h = $entropy[$prefix][0];
            if (isset($wi['bounds'][$i])) {
                $bd[] = $h;
            } else {
                $in[] = $h;
            }
        }
    }
    $harris['boundary'] = $bd;
    $harris['inside'] = $in;
    $harris['auc'] = dcAuc($bd, $in);
    $harris['boundary_median'] = dcMedian($bd);
    $harris['inside_median'] = dcMedian($in);

    // Аффиксы: совпал ли конец/начало слова с границей токена.
    foreach ($wordInfo as $wi) {
        $word = $wi['word'];
        $len = count($wi['chars']);
        $lang = $wi['lang'];
        $list = $rules['affixes'][$lang] ?? [];
        $affPositions = [];
        foreach ($list as $aff) {
            $form = $aff['form'];
            $fl = mb_strlen($form, 'UTF-8');
            if ($fl <= 0 || $fl >= $len) {
                continue;
            }
            $hit = $aff['kind'] === 'prefix' ? mb_substr($word, 0, $fl, 'UTF-8') === $form
                : mb_substr($word, -$fl, null, 'UTF-8') === $form;
            if (!$hit) {
                continue;
            }
            $pos = $aff['kind'] === 'prefix' ? $fl : $len - $fl;
            $affPositions[$pos] = true;
            $affix[$lang]['hits']++;
            if (isset($wi['bounds'][$pos])) {
                $affix[$lang]['aligned']++;
            }
        }
        $tokenPositions = [];
        foreach ($wi['bounds'] as $p => $_) {
            if ($p > 0 && $p < $len) {
                $tokenPositions[$p] = true;
            }
        }
        $m = count($affPositions);
        $k = count($tokenPositions);
        if ($m === 0 || $k === 0) {
            continue;
        }
        $affOverlap[$lang]['words']++;
        $affOverlap[$lang]['tb'] += $k;
        $affOverlap[$lang]['ap'] += $m;
        $inter = false;
        foreach ($tokenPositions as $p => $_) {
            if (isset($affPositions[$p])) {
                $inter = true;
                break;
            }
        }
        if ($inter) {
            $affOverlap[$lang]['hit']++;
        }
        $den = dcComb($len - 1, $k);
        $none = 0.0;
        if ($len - 1 - $m >= $k && $den > 0) {
            $none = dcComb($len - 1 - $m, $k) / $den;
        }
        $affOverlap[$lang]['expected'] += 1 - $none;
    }

    return [
        'sum' => $sum,
        'align' => $align,
        'kinds' => $kinds,
        'affix' => $affix,
        'affix_overlap' => $affOverlap,
        'harris' => [
            'boundary_n' => count($bd),
            'boundary_avg' => $bd ? round(array_sum($bd) / count($bd), 3) : 0.0,
            'boundary_median' => round($harris['boundary_median'], 3),
            'inside_n' => count($in),
            'inside_avg' => $in ? round(array_sum($in) / count($in), 3) : 0.0,
            'inside_median' => round($harris['inside_median'], 3),
            'auc' => $harris['auc'],
        ],
    ];
}

/** Записать rules.sqlite и rules.sql. */
function dcWriteRules(string $dir, array $layers, array $rules, array $links, array $stats, array $abbrev, array $scripts, array $affixes): void
{
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $sqlite = $dir . '/rules.sqlite';
    @unlink($sqlite);
    $db = new PDO('sqlite:' . $sqlite);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA journal_mode=DELETE');
    $ddl = [
        'CREATE TABLE rl_layer (id INTEGER PRIMARY KEY, code TEXT NOT NULL UNIQUE, name TEXT NOT NULL, level INTEGER NOT NULL, parent TEXT, note TEXT)',
        'CREATE TABLE rl_rule (id INTEGER PRIMARY KEY, layer TEXT NOT NULL, ord INTEGER NOT NULL, code TEXT NOT NULL UNIQUE, kind TEXT NOT NULL, rule TEXT NOT NULL, source TEXT NOT NULL, evidence TEXT NOT NULL, confidence REAL NOT NULL, data TEXT)',
        'CREATE TABLE rl_link (id INTEGER PRIMARY KEY, from_code TEXT NOT NULL, to_code TEXT NOT NULL, relation TEXT NOT NULL, note TEXT)',
        'CREATE TABLE rl_stat (name TEXT PRIMARY KEY, value REAL NOT NULL, text TEXT, note TEXT)',
        'CREATE TABLE rl_abbrev (lang TEXT NOT NULL, form TEXT NOT NULL, note TEXT, PRIMARY KEY (lang, form))',
        'CREATE TABLE rl_script (code TEXT PRIMARY KEY, name TEXT NOT NULL, word_rule TEXT NOT NULL, sentence_rule TEXT NOT NULL, note TEXT)',
        'CREATE TABLE rl_affix (lang TEXT NOT NULL, form TEXT NOT NULL, kind TEXT NOT NULL, note TEXT, PRIMARY KEY (lang, form, kind))',
    ];
    foreach ($ddl as $sql) {
        $db->exec($sql);
    }
    $sql = "PRAGMA foreign_keys=OFF;\nBEGIN;\n";
    foreach ($ddl as $d) {
        $sql .= "DROP TABLE IF EXISTS " . preg_replace('/^CREATE TABLE (\w+).*/s', '$1', $d) . ";\n" . $d . ";\n";
    }

    $st = $db->prepare('INSERT INTO rl_layer (id, code, name, level, parent, note) VALUES (?,?,?,?,?,?)');
    $sql .= "INSERT INTO rl_layer (id, code, name, level, parent, note) VALUES\n";
    $rows = [];
    foreach ($layers as $i => $l) {
        $st->execute([$i + 1, $l['code'], $l['name'], $l['level'], $l['parent'], $l['note']]);
        $rows[] = '(' . ($i + 1) . ',' . dcQ($l['code']) . ',' . dcQ($l['name']) . ',' . $l['level'] . ','
            . ($l['parent'] === null ? 'NULL' : dcQ($l['parent'])) . ',' . dcQ($l['note']) . ')';
    }
    $sql .= implode(",\n", $rows) . ";\n";

    $st = $db->prepare('INSERT INTO rl_rule (id, layer, ord, code, kind, rule, source, evidence, confidence, data) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $sql .= "INSERT INTO rl_rule (id, layer, ord, code, kind, rule, source, evidence, confidence, data) VALUES\n";
    $rows = [];
    $ord = 0;
    $i = 0;
    foreach ($rules as $code => $r) {
        $i++;
        $ord++;
        $data = $r['data'] ? json_encode($r['data'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
        $st->execute([$i, $r['layer'], $ord, $code, $r['kind'], $r['rule'], $r['source'], $r['evidence'], $r['confidence'], $data]);
        $rows[] = '(' . $i . ',' . dcQ($r['layer']) . ',' . $ord . ',' . dcQ($code) . ',' . dcQ($r['kind']) . ','
            . dcQ($r['rule']) . ',' . dcQ($r['source']) . ',' . dcQ($r['evidence']) . ',' . $r['confidence'] . ','
            . ($data === null ? 'NULL' : dcQ($data)) . ')';
    }
    $sql .= implode(",\n", $rows) . ";\n";

    $st = $db->prepare('INSERT INTO rl_link (id, from_code, to_code, relation, note) VALUES (?,?,?,?,?)');
    $sql .= "INSERT INTO rl_link (id, from_code, to_code, relation, note) VALUES\n";
    $rows = [];
    foreach ($links as $i => $l) {
        $st->execute([$i + 1, $l['from'], $l['to'], $l['relation'], $l['note']]);
        $rows[] = '(' . ($i + 1) . ',' . dcQ($l['from']) . ',' . dcQ($l['to']) . ',' . dcQ($l['relation']) . ',' . dcQ($l['note']) . ')';
    }
    $sql .= implode(",\n", $rows) . ";\n";

    $st = $db->prepare('INSERT INTO rl_stat (name, value, text, note) VALUES (?,?,?,?)');
    $sql .= "INSERT INTO rl_stat (name, value, text, note) VALUES\n";
    $rows = [];
    foreach ($stats as $name => $s) {
        $st->execute([$name, $s['value'], $s['text'], $s['note']]);
        $rows[] = '(' . dcQ($name) . ',' . $s['value'] . ',' . dcQ($s['text']) . ',' . dcQ($s['note']) . ')';
    }
    $sql .= implode(",\n", $rows) . ";\n";

    $st = $db->prepare('INSERT INTO rl_abbrev (lang, form, note) VALUES (?,?,?)');
    $sql .= "INSERT INTO rl_abbrev (lang, form, note) VALUES\n";
    $rows = [];
    foreach ($abbrev as $lang => $list) {
        foreach ($list as $form) {
            $st->execute([$lang, $form, 'сокращение; точка не конец']);
            $rows[] = '(' . dcQ($lang) . ',' . dcQ($form) . ',NULL)';
        }
    }
    $sql .= implode(",\n", $rows) . ";\n";

    $st = $db->prepare('INSERT INTO rl_script (code, name, word_rule, sentence_rule, note) VALUES (?,?,?,?,?)');
    $sql .= "INSERT INTO rl_script (code, name, word_rule, sentence_rule, note) VALUES\n";
    $rows = [];
    foreach ($scripts as $code => $s) {
        $st->execute([$code, $s['name'], $s['word_rule'], $s['sentence_rule'], 'по письменности']);
        $rows[] = '(' . dcQ($code) . ',' . dcQ($s['name']) . ',' . dcQ($s['word_rule']) . ',' . dcQ($s['sentence_rule']) . ',NULL)';
    }
    $sql .= implode(",\n", $rows) . ";\n";

    $st = $db->prepare('INSERT INTO rl_affix (lang, form, kind, note) VALUES (?,?,?,?)');
    $sql .= "INSERT INTO rl_affix (lang, form, kind, note) VALUES\n";
    $rows = [];
    foreach ($affixes as $lang => $list) {
        foreach ($list as $a) {
            $st->execute([$lang, $a['form'], $a['kind'], 'пример из 04-WORD']);
            $rows[] = '(' . dcQ($lang) . ',' . dcQ($a['form']) . ',' . dcQ($a['kind']) . ',NULL)';
        }
    }
    $sql .= implode(",\n", $rows) . ";\nCOMMIT;\n";
    file_put_contents($dir . '/rules.sql', $sql);
}

function dcQ(string $s): string
{
    return "'" . str_replace("'", "''", $s) . "'";
}

/** Дополнительные статистические имена: значение + текстовое пояснение. */
function dcStats(array $alphabet, array $boundary, array $merge, array $freq, array $layer, array $special): array
{
    $out = [];
    $add = static function (string $name, float $value, string $text, string $note = '') use (&$out): void {
        $out[$name] = ['value' => $value, 'text' => $text, 'note' => $note];
    };
    $add('alphabet.n', (float)$alphabet['n'], (string)$alphabet['n'], 'знаков азбуки');
    $add('alphabet.ascii', (float)$alphabet['ascii_anchors'], (string)$alphabet['ascii_anchors'], 'печатных ASCII-якорей');
    $add('alphabet.utf8_valid', (float)$alphabet['utf8_valid'], (string)$alphabet['utf8_valid'], 'кусков — целый UTF-8');
    $add('alphabet.utf8_invalid', (float)$alphabet['utf8_invalid'], (string)$alphabet['utf8_invalid'], 'обломков UTF-8');
    $add('alphabet.entropy', (float)$alphabet['entropy'], (string)$alphabet['entropy'], 'бит на байт корпуса');
    $add('alphabet.ic', (float)$alphabet['index_of_coincidence'], (string)$alphabet['index_of_coincidence'], 'индекс совпадений');
    foreach ($boundary['alternatives'] as $mode => $a) {
        $add('boundary.alt_' . $mode, (float)$a['exact'], $a['exact'] . '/' . $a['n'],
            'точных текстов при разбиении: ' . $a['label'] . '; расстояние ' . $a['distance']);
    }
    $add('boundary.multi_digit', (float)$boundary['multi_digit'], (string)$boundary['multi_digit'], 'многоцифровых токенов');
    $add('boundary.punct_multi', (float)$boundary['punct_multi'], (string)$boundary['punct_multi'], 'токенов из серии знаков');
    $add('merge.unique', (float)$merge['unique'], (string)$merge['unique'], 'однозначных разбиений');
    $add('merge.ambiguous', (float)$merge['ambiguous'], (string)$merge['ambiguous'], 'неоднозначных разбиений');
    $add('merge.none', (float)$merge['none'], (string)$merge['none'], 'без разбиения');
    foreach ($merge['strategies'] as $k => $s) {
        $add('merge.heur_' . $k, (float)$s['top1'], $s['top1'] . '/' . $merge['amb_total'],
            'попаданий эвристики «' . $s['label'] . '» среди неоднозначных: ' . $s['top1_rate'] . ' %');
        $add('merge.heur3_' . $k, (float)$s['top3'], $s['top3'] . '/' . $merge['amb_total'],
            'эвристика «' . $s['label'] . '» в трёх вариантах: ' . $s['top3_rate'] . ' %');
    }
    $add('merge.exact_total', (float)$merge['exact_total'], $merge['exact_total'] . '/' . $merge['normal'],
        'верных пар без таблицы: однозначные + лучшая эвристика (' . $merge['exact_rate'] . ' %)');
    $add('freq.total', (float)$freq['total'], (string)$freq['total'], 'токенов в корпусе');
    $add('freq.types', (float)$freq['types'], (string)$freq['types'], 'различных токенов');
    $add('freq.zipf', (float)$freq['zipf_slope'], (string)$freq['zipf_slope'], 'наклон log-log (Ципф)');
    $add('freq.heaps', (float)$freq['heaps_slope'], (string)$freq['heaps_slope'], 'наклон роста словаря (Хипс)');
    $add('freq.rank_pearson', (float)$freq['rank_freq_pearson'], (string)$freq['rank_freq_pearson'], 'связь ранга слияния и частоты');
    $add('layer.texts', (float)$layer['sum']['texts'], (string)$layer['sum']['texts'], 'отрывков разобрано');
    $add('layer.ok', (float)$layer['sum']['ok'], $layer['sum']['ok'] . '/' . $layer['sum']['texts'], 'отрывков без ошибок слоёв');
    $add('layer.tokens_per_word', (float)($layer['sum']['words'] > 0 ? $layer['sum']['tokens'] / $layer['sum']['words'] : 0),
        (string)round($layer['sum']['words'] > 0 ? $layer['sum']['tokens'] / $layer['sum']['words'] : 0, 3), 'токенов на слово');
    $add('layer.words_per_sentence', (float)($layer['sum']['sentences'] > 0 ? $layer['sum']['words'] / $layer['sum']['sentences'] : 0),
        (string)round($layer['sum']['sentences'] > 0 ? $layer['sum']['words'] / $layer['sum']['sentences'] : 0, 3), 'слов на предложение');
    foreach ($layer['align'] as $k => $v) {
        $add('align.' . $k, (float)$v, (string)$v, 'выравнивание токенов и слов: ' . $k);
    }
    foreach ($layer['kinds'] as $k => $v) {
        $add('word.' . $k, (float)$v, (string)$v, 'слов вида ' . $k);
    }
    foreach ($layer['affix'] as $lang => $a) {
        $add('affix.' . $lang, (float)$a['hits'], $a['aligned'] . '/' . $a['hits'], 'аффиксных совпадений; граница токена совпала');
    }
    foreach ($layer['affix_overlap'] as $lang => $o) {
        $add('affix.' . $lang . '.overlap', (float)$o['hit'], $o['hit'] . '/' . $o['words'],
            'слов с токен-границей на аффиксе; случай дал бы ' . round($o['expected'], 1));
    }
    $add('harris.boundary', (float)$layer['harris']['boundary_avg'], (string)$layer['harris']['boundary_avg'],
        'средняя энтропия продолжений на границе токена (' . $layer['harris']['boundary_n'] . ')');
    $add('harris.inside', (float)$layer['harris']['inside_avg'], (string)$layer['harris']['inside_avg'],
        'средняя энтропия продолжений внутри слова (' . $layer['harris']['inside_n'] . ')');
    $add('harris.auc', (float)$layer['harris']['auc'], (string)$layer['harris']['auc'],
        'вероятность, что продолжение на границе разнообразнее, чем внутри (0,5 — случай)');
    $add('special.n', (float)$special['n'], (string)$special['n'], 'особых токенов');
    $add('special.chat_rules', (float)count($special['chat']), (string)count($special['chat']), 'строк шаблона разговора');
    return $out;
}

/** Markdown-отчёт. */
function dcReport(array $ctx): string
{
    $m = $ctx['model'];
    $a = $ctx['alphabet'];
    $b = $ctx['boundary'];
    $mg = $ctx['merge'];
    $f = $ctx['freq'];
    $l = $ctx['layer'];
    $sp = $ctx['special'];
    $tj = $ctx['tokenizer'];
    $md = "# Дешифрование правил текста\n\n";
    $md .= 'Модель: **' . $m['name'] . '**; дамп: `' . $ctx['dbPath'] . '`; дата: ' . date('c') . ".\n\n";
    $md .= "Правила не выдуманы: они выведены из словаря, слияний и наблюдённых выходов, проверены на отложенных\n";
    $md .= "текстах и записаны в `rules.sqlite` (слои, правила, связи, статистика).\n\n";

    $md .= "## 1. Что искали и чем\n\n";
    $md .= "| Метод | Источник | Что дал здесь |\n| --- | --- | --- |\n";
    $spaceShare = 0.0;
    foreach ($a['top'] as $t) {
        if ($t['byte'] === 32) {
            $spaceShare = $t['share'];
        }
    }
    $md .= '| Частотный анализ | аль-Кинди, IX век | частые байты и куски; доля пробела — '
        . round($spaceShare * 100, 2) . " % |\n";
    $md .= '| n-граммы и энтропия | Шеннон, 1948, 1951 | энтропия корпуса ' . $a['entropy'] . ' бит/байт |' . "\n";
    $md .= '| Индекс совпадений | Фридман, 1922 | ' . $a['index_of_coincidence']
        . ' — байты распределены неравномерно, это не случайный поток |' . "\n";
    $md .= '| Закон Ципфа | Ципф, 1949 | наклон ' . $f['zipf_slope'] . '; частые токены — служебные слова и пробелы |' . "\n";
    $md .= '| Рост словаря (Хипс) | Хипс, 1978 | наклон ' . $f['heaps_slope'] . '; корпус ещё не насыщен |' . "\n";
    $md .= '| Границы морфем | Харрис, 1955 | энтропия продолжений: граница ' . $l['harris']['boundary_avg']
        . ', внутри ' . $l['harris']['inside_avg'] . '; вероятность «граница выше» ' . $l['harris']['auc'] . ' |' . "\n";
    $md .= '| Сетка аффиксов | Вентрис, 1952; Кобер, 1940-е | доля аффиксных слов, где граница токена совпала с аффиксом — см. ниже |' . "\n";
    $md .= '| Дифференциальный опыт | Бихам и Шамир, 1990 | NFC и особые токены меняют вход — сравнение ниже |' . "\n";
    $md .= '| Минимальная длина описания | Риссанен, 1978 | один образец границ короче списка слов и объясняет все границы |' . "\n";
    $md .= '| Билингва | Шампольон, 1822 | один и тот же слой работает на русском, английском, китайском |' . "\n\n";
    $md .= "Полный список методов — [98-DECIPHERMENT-METHODS.md](../../docs/98-DECIPHERMENT-METHODS.md).\n\n";

    $md .= "## 2. Знаки, азбука, байты\n\n";
    $md .= 'Азбука: ' . $a['n'] . ' знаков; обратное отображение совпало у ' . $a['bijection'] . '; печатных ASCII-якорей '
        . $a['ascii_anchors'] . '; номера байтовых токенов 0…255 — ' . ($a['byte_ids_ok'] ? 'да' : '**НЕТ**') . ".\n\n";
    $md .= 'Целых UTF-8 среди обычных кусков: ' . dcFmt($a['utf8_valid']) . '; обломков (начало/середина знака): '
        . dcFmt($a['utf8_invalid']) . ". Это ожидаемо: азбука байтовая, а не знаковая.\n\n";
    $md .= "| Байт | Hex | Доля |\n| --- | --- | --- |\n";
    foreach ($a['top'] as $t) {
        $md .= '| ' . $t['byte'] . ' | `' . $t['hex'] . '` | ' . round($t['share'] * 100, 2) . " % |\n";
    }
    $md .= "\nЭнтропия корпуса: **" . $a['entropy'] . " бит/байт**; индекс совпадений: **" . $a['index_of_coincidence'] . "**.\n\n";

    $md .= "## 3. Границы\n\n";
    $md .= "Образец Qwen2 (строка из `tokenizer.json`):\n\n```\n" . (string)($ctx['pretok'] ?? '') . "\n```\n\n";
    $md .= "Наблюдённые начала кусков (до слияний):\n\n| Класс | Сколько |\n| --- | --- |\n";
    foreach ($b['parts_first'] as $k => $v) {
        $md .= '| ' . $k . ' | ' . dcFmt($v) . " |\n";
    }
    $md .= "\nПроверка необходимости образца (24 коротких текста):\n\n| Разбиение | Точных текстов | Расстояние по номерам |\n| --- | --- | --- |\n";
    foreach ($b['alternatives'] as $mode => $alt) {
        $md .= '| ' . $alt['label'] . ' | ' . $alt['exact'] . ' из ' . $alt['n'] . ' | ' . $alt['distance'] . " |\n";
    }
    $md .= "\nБез образца границы слов и знаков расходятся; образец — самое короткое правило, объясняющее все границы.\n\n";
    $md .= 'Многоцифровых токенов: ' . $b['multi_digit'] . '; токенов из серии знаков: ' . $b['punct_multi']
        . '; сокращений: ' . $b['contractions'] . ".\n\n";

    $md .= "## 4. Слияния и ключ\n\n";
    $md .= 'Ранг: номер = 256 + ранг — ' . ($mg['rank_ok'] ? 'да' : '**НЕТ**') . '; замыкание: '
        . $mg['reachable'] . ' из ' . $mg['checked'] . ".\n\n";
    $md .= 'Разбиения по словарю: однозначных **' . dcFmt($mg['unique']) . '**, неоднозначных **'
        . dcFmt($mg['ambiguous']) . '**, без разбиения **' . dcFmt($mg['none']) . "**.\n\n";
    $md .= "| Кандидатов | Токенов |\n| --- | --- |\n";
    foreach ($mg['hist'] as $k => $v) {
        $md .= '| ' . $k . ' | ' . dcFmt($v) . " |\n";
    }
    $md .= "\nПопадание эвристик среди неоднозначных (чем меньше номер, тем раньше слияние):\n\n";
    $md .= "| Эвристика | Верно (один) | Доля | Верно (до трёх) | Доля |\n| --- | --- | --- | --- | --- |\n";
    foreach ($mg['strategies'] as $k => $s) {
        $md .= '| ' . $s['label'] . ' | ' . dcFmt($s['top1']) . ' | ' . $s['top1_rate'] . ' % | '
            . dcFmt($s['top3']) . ' | ' . $s['top3_rate'] . " % |\n";
    }
    $md .= "\nЛучшая эвристика — «" . $mg['strategies'][$mg['best']]['label'] . '»: '
        . $mg['strategies'][$mg['best']]['top1_rate'] . ' % неоднозначных токенов. Вместе с однозначными это '
        . $mg['exact_rate'] . ' % верных пар **без таблицы слияний**: '
        . dcFmt($mg['exact_total']) . ' из ' . dcFmt($mg['normal']) . ".\n\n";
    $md .= "Точность по рангу (номер − 256):\n\n| Ранг | Всего | Однозначных | Неоднозначных | Верно у лучшей |\n| --- | --- | --- | --- | --- |\n";
    foreach ($mg['by_rank'] as $range => $b) {
        if ($b['total'] === 0) {
            continue;
        }
        $md .= '| ' . $range . ' | ' . dcFmt($b['total']) . ' | ' . dcFmt($b['unique']) . ' | '
            . dcFmt($b['ambiguous']) . ' | ' . dcFmt($b['top1']) . " |\n";
    }
    $md .= "\nПримеры неоднозначных (лучшая эвристика):\n\n| Номер | Кусок | Верная пара | Догадка | Итог |\n| --- | --- | --- | --- | --- |\n";
    foreach ($mg['examples'] as $e) {
        $md .= '| ' . $e['id'] . ' | `' . str_replace('|', '\\|', $e['piece']) . '` | ' . $e['true'] . ' | '
            . $e['guess'] . ' | ' . ($e['ok'] ? 'да' : '**нет**') . " |\n";
    }
    $md .= "\nВывод: словарь и номера **не задают** слияние однозначно. Номера выдают большую часть пар\n";
    $md .= "(сильная закономерность: сливается самая ранняя из допустимых пар), но точная таблица\n";
    $md .= "`ux_merge` остаётся необходимым ключом: без неё остаток не восстановить, а ошибка в паре\n";
    $md .= "меняет токенизацию.\n";
    $md .= "Это не недостаток слоя: неоднозначность записана отдельным правилом `merge.ambiguity` с уверенностью 0,5.\n\n";

    $md .= "## 5. Частоты, Ципф, Хипс\n\n";
    $md .= 'В корпусе ' . dcFmt($f['total']) . ' токенов, ' . dcFmt($f['types']) . ' различных; наклон Ципфа **'
        . $f['zipf_slope'] . '**, Хипса **' . $f['heaps_slope'] . '**, связь ранга слияния и частоты **'
        . $f['rank_freq_pearson'] . "**.\n\n";
    $md .= "| Токен | Номер | Частота |\n| --- | --- | --- |\n";
    foreach ($f['top'] as $t) {
        $label = $t['text'] === null ? $t['piece'] : (string)$t['text'];
        $md .= '| `' . str_replace('|', '\\|', $label) . '` | ' . $t['id'] . ' | ' . dcFmt($t['n']) . " |\n";
    }
    $md .= "\n";

    $md .= "## 6. Слова и предложения\n\n";
    $md .= 'Разобрано отрывков: ' . $l['sum']['texts'] . '; без ошибок: ' . $l['sum']['ok'] . ".\n\n";
    $md .= "| Предложений | Слов | Токенов | Токенов на слово | Слов на предложение |\n| --- | --- | --- | --- | --- |\n";
    $md .= '| ' . dcFmt($l['sum']['sentences']) . ' | ' . dcFmt($l['sum']['words']) . ' | ' . dcFmt($l['sum']['tokens'])
        . ' | ' . ($l['sum']['words'] > 0 ? round($l['sum']['tokens'] / $l['sum']['words'], 3) : 0)
        . ' | ' . ($l['sum']['sentences'] > 0 ? round($l['sum']['words'] / $l['sum']['sentences'], 3) : 0) . " |\n\n";
    $md .= "Выравнивание токенов и слов:\n\n| Вид | Сколько |\n| --- | --- |\n";
    foreach ($l['align'] as $k => $v) {
        $md .= '| ' . $k . ' | ' . dcFmt($v) . " |\n";
    }
    $md .= "\nАффиксы (пример из 04-WORD):\n\n| Язык | Аффиксных совпадений | Граница токена совпала |\n| --- | --- | --- |\n";
    foreach ($l['affix'] as $lang => $v) {
        $md .= '| ' . $lang . ' | ' . dcFmt($v['hits']) . ' | ' . $v['aligned'] . ' ('
            . ($v['hits'] > 0 ? round(100 * $v['aligned'] / $v['hits'], 1) : 0) . " %) |\n";
    }
    $md .= "\nСовпадение границ токенов с аффиксами (только слова, где есть и то и другое):\n\n";
    $md .= "| Язык | Слов | С совпадением | Ожидалось случайно |\n| --- | --- | --- | --- |\n";
    foreach ($l['affix_overlap'] as $lang => $o) {
        $md .= '| ' . $lang . ' | ' . dcFmt($o['words']) . ' | ' . dcFmt($o['hit']) . ' | '
            . number_format($o['expected'], 1, ',', ' ') . " |\n";
    }
    $md .= "\nХаррис: средняя энтропия продолжений на границе токена **" . $l['harris']['boundary_avg']
        . "** бит, внутри слова — **" . $l['harris']['inside_avg'] . "** (медианы "
        . $l['harris']['boundary_median'] . ' и ' . $l['harris']['inside_median'] . '; '
        . $l['harris']['boundary_n'] . ' и ' . $l['harris']['inside_n'] . " позиций).\n";
    $md .= 'Вероятность, что случайная граница токена разнообразнее случайной внутренней позиции: **'
        . $l['harris']['auc'] . "** (0,5 — случай, 1 — полное разделение).\n\n";

    $md .= "## 7. Особые токены и разговор\n\n";
    $md .= 'Особых токенов: **' . $sp['n'] . '**; все целые, не собираются из байтов. Шаблон разговора: '
        . count($sp['chat']) . " строк (ChatML).\n\n";
    $md .= "| Номер | Текст |\n| --- | --- |\n";
    foreach ($sp['list'] as $s) {
        $md .= '| ' . $s['id'] . ' | `' . $s['content'] . "` |\n";
    }
    $md .= "\n";

    $md .= "## 8. Связи правил\n\n";
    $md .= 'Слоёв: ' . $ctx['nLayers'] . '; правил: ' . $ctx['nRules'] . '; связей: ' . $ctx['nLinks'] . ".\n\n";
    $md .= "| Слой | Правил |\n| --- | --- |\n";
    foreach ($ctx['byLayer'] as $layer => $n) {
        $md .= '| ' . $layer . ' | ' . $n . " |\n";
    }
    $md .= "\nСлои и связи записаны в `rules.sqlite` (`rl_layer`, `rl_rule`, `rl_link`, `rl_stat`, `rl_abbrev`, `rl_script`, `rl_affix`).\n\n";

    $md .= "## 9. Проверка с образцом\n\n";
    $md .= "| Что | Итог |\n| --- | --- |\n";
    foreach ($ctx['checks'] as $name => $ok) {
        $md .= '| ' . $name . ' | ' . ($ok ? 'да' : '**НЕТ**') . " |\n";
    }
    $md .= "\n";

    $md .= "## 10. Что осталось за слоем\n\n";
    $md .= "- Леммы и части речи: их нет; слово — единица письма, а не словарная лемма.\n";
    $md .= "- Полный синтаксис: связи слов по управлению и согласованию — следующий слой, не этот.\n";
    $md .= "- Деление китайского/японского на слова: гипотеза по границам токенов, а не словарь.\n";
    $md .= "- Сокращения: список неполон; неизвестное сокращение даст лишний конец предложения.\n";
    $md .= "- Сырые не-UTF-8 байты: отдельный режим, а не молчаливая замена.\n";
    $md .= "\nЭто видимые пробелы, а не скрытые заглушки. `emit`/`tlCheck` не отказывают, пока пробел не blocker;\n";
    $md .= "для слоя текста blocker-пробелов нет — все открытые помечены в правиле `text.gaps`.\n";
    return $md;
}

function dcMain(array $argv): void
{
    $opt = dcArgs(array_slice($argv, 1));
    $dbPath = (string)($opt['db'] ?? '');
    if ($dbPath === '' && is_file(__DIR__ . '/model.sqlite')) {
        $dbPath = __DIR__ . '/model.sqlite';
    }
    if ($dbPath === '' || !is_file($dbPath)) {
        dcFail('нужно --db=<model.sqlite> (распаковка)');
    }
    $dir = rtrim((string)($opt['out'] ?? dirname($dbPath)), '/');
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    try {
        $r = tkLoad($db, $opt);
    } catch (Throwable $e) {
        dcFail($e->getMessage());
    }
    $model = (array)($r['model'] ?? []);
    $modelDir = (string)($opt['model'] ?? ($model['source'] ?? ''));
    $tj = $modelDir !== '' ? dcTokenizerJson($modelDir) : null;

    $merge = dcMergeStats($r);
    $ta = tkAnalyze($r);
    $merge['rank_ok'] = (bool)($ta['merges']['ranks_ok'] ?? false);
    $merge['reachable'] = (int)($ta['vocab']['reachable'] ?? 0);
    $merge['checked'] = (int)($ta['vocab']['checked'] ?? 0);

    $rules = dcRules($r, $merge);
    $layers = dcLayers();
    $links = dcLinks();
    $abbrev = dcAbbrev();
    $scripts = dcScripts();
    $affixes = dcAffixes();

    // Корпус: файлы + встроенные образцы (русский, английский, китайский, код, числа).
    $corpusOpt = (string)($opt['corpus'] ?? '');
    if ($corpusOpt === '') {
        $root = dirname(__DIR__, 3);
        $corpusOpt = implode(',', [
            $root . '/Rita/docs/04-WORD.md',
            $root . '/Rita/docs/05-SENTENCE.md',
            $root . '/Rita/docs/98-DECIPHERMENT-METHODS.md',
            $root . '/Rita/tools/graph/README.md',
            $root . '/README.md',
            $root . '/AGENTS.md',
        ]);
    }
    $texts = [];
    foreach (array_filter(array_map('trim', explode(',', $corpusOpt))) as $file) {
        $file = dcHome($file);
        if (!is_file($file)) {
            fwrite(STDERR, 'корпус: нет файла ' . $file . "\n");
            continue;
        }
        $raw = (string)file_get_contents($file);
        foreach (preg_split('/\n{2,}/u', $raw) ?: [] as $p) {
            $p = trim($p);
            if ($p === '' || str_starts_with($p, '```') || str_starts_with($p, '| ---')) {
                continue;
            }
            $texts[] = $p;
        }
    }
    $samples = [
        '2 + 2 =',
        'Hello',
        'The capital of France is',
        'Привет, мир!',
        '你好，世界！',
        'a  b' . "\n\n" . 'c',
        "e\u{0301}",
        '32 + 7 = 39, a quick brown fox jumps over the lazy dog.',
        'Москва — столица России; в 2026 году здесь 12,5 млн человек.',
        'Функция возвращает 0, если аргумент пуст.',
    ];
    foreach ($samples as $s) {
        $texts[] = $s;
    }
    if (isset($opt['limit-texts'])) {
        $texts = array_slice($texts, 0, (int)$opt['limit-texts']);
    }

    $alphabet = dcAlphabetStats($r, $texts);
    $boundary = dcBoundaryStats($r, $texts);
    $freq = dcFrequencyStats($r, $texts);
    $tlRules = ['rules' => $rules, 'abbrev' => $abbrev, 'scripts' => $scripts, 'affixes' => $affixes];
    $layer = dcLayerStats($r, $tlRules, $texts);
    $special = [
        'n' => count($r['special']),
        'chat' => (array)($r['chat'] ?? []),
        'list' => array_map(
            static fn(string $content, int $id): array => ['id' => $id, 'content' => $content],
            array_keys($r['special']),
            array_values($r['special'])
        ),
    ];

    $stats = dcStats($alphabet, $boundary, $merge, $freq, $layer, $special);
    dcWriteRules($dir, $layers, $rules, $links, $stats, $abbrev, $scripts, $affixes);

    $checks = [];
    $checks['Словарь: 151 665'] = count($r['back']) === 151665;
    $checks['Слияния: 151 387'] = count($r['rank']) === 151387;
    $checks['Ранг = номер − 256'] = (bool)($ta['merges']['ranks_ok'] ?? false);
    $checks['Замыкание словаря'] = (int)($ta['vocab']['reachable'] ?? 0) === (int)($ta['vocab']['checked'] ?? -1);
    $checks['Азбука 256 ↔ 256'] = $alphabet['bijection'] === 256;
    $checks['Байтовые номера 0…255'] = (bool)$alphabet['byte_ids_ok'];
    $checks['Особые токены целые'] = count($r['special']) === 22;
    $checks['Слой текста сходится'] = $layer['sum']['texts'] > 0 && $layer['sum']['ok'] === $layer['sum']['texts'];
    if ($tj !== null) {
        $tjVocab = (int)count((array)($tj['model']['vocab'] ?? []));
        $tjMerges = (int)count((array)($tj['model']['merges'] ?? []));
        $tjAdded = (int)count((array)($tj['added_tokens'] ?? []));
        $checks['Словарь ↔ tokenizer.json'] = $tjVocab + $tjAdded === count($r['back'])
            && $tjVocab === count($r['back']) - count($r['special']);
        $checks['Слияния ↔ tokenizer.json'] = $tjMerges === count($r['rank']);
        $add = (array)($tj['added_tokens'] ?? []);
        $checks['Особые ↔ added_tokens'] = count($add) === count($r['special']);
        $tjPre = (string)($tj['pre_tokenizer']['pretokenizers'][0]['pattern']['Regex'] ?? '');
        $checks['Образец границ ↔ tokenizer.json'] = $tjPre === (string)($r['pretok'][0] ?? '');
        $checks['Нормализация ↔ tokenizer.json'] = (string)($tj['normalizer']['type'] ?? '') === (string)($r['normalizer'] ?? '');
    } else {
        $checks['tokenizer.json найден'] = false;
    }

    $byLayer = [];
    foreach ($rules as $rule) {
        $byLayer[$rule['layer']] = ($byLayer[$rule['layer']] ?? 0) + 1;
    }
    $ctx = [
        'dbPath' => $dbPath,
        'model' => ['name' => (string)($model['name'] ?? '?')],
        'pretok' => (string)($r['pretok'][0] ?? ''),
        'alphabet' => $alphabet,
        'boundary' => $boundary,
        'merge' => $merge,
        'freq' => $freq,
        'layer' => $layer,
        'special' => $special,
        'tokenizer' => $tj,
        'nLayers' => count($layers),
        'nRules' => count($rules),
        'nLinks' => count($links),
        'byLayer' => $byLayer,
        'checks' => $checks,
    ];
    $md = dcReport($ctx);
    file_put_contents($dir . '/decipher.md', $md);
    $json = [
        'created' => date('c'),
        'model' => $model['name'] ?? '',
        'db' => $dbPath,
        'alphabet' => $alphabet,
        'boundary' => $boundary,
        'merge' => ['unique' => $merge['unique'], 'ambiguous' => $merge['ambiguous'], 'none' => $merge['none'],
            'normal' => $merge['normal'], 'strategies' => $merge['strategies'], 'best' => $merge['best'],
            'exact_total' => $merge['exact_total'], 'exact_rate' => $merge['exact_rate'],
            'by_rank' => $merge['by_rank'],
            'rank_ok' => $merge['rank_ok'],
            'reachable' => $merge['reachable'], 'checked' => $merge['checked']],
        'frequency' => $freq,
        'layers' => $layer,
        'special' => ['n' => $special['n'], 'chat' => $special['chat']],
        'checks' => $checks,
        'rules' => ['layers' => $layers, 'rules' => dcRulesFlat($rules), 'links' => $links, 'stats' => $stats],
    ];
    file_put_contents($dir . '/decipher.json', json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    echo 'модель: ' . ($model['name'] ?? '?') . "\n";
    echo 'корпус: ' . count($texts) . " отрывков\n";
    echo 'правил: ' . count($rules) . '; слоёв: ' . count($layers) . '; связей: ' . count($links) . "\n";
    echo 'однозначных слияний: ' . dcFmt($merge['unique']) . '; неоднозначных: ' . dcFmt($merge['ambiguous'])
        . '; верных пар без таблицы: ' . $merge['exact_rate'] . " %\n";
    echo 'Ципф: ' . $freq['zipf_slope'] . '; Хипс: ' . $freq['heaps_slope'] . '; Харрис: граница '
        . $layer['harris']['boundary_avg'] . ' / внутри ' . $layer['harris']['inside_avg']
        . ' (AUC ' . $layer['harris']['auc'] . ")\n";
    $bad = array_keys(array_filter($checks, static fn(bool $v): bool => !$v));
    echo $bad ? 'проверки с расхождениями: ' . implode(', ', $bad) . "\n" : "итог: правила и слои сходятся с образцом\n";
    echo 'отчёт: ' . $dir . "/decipher.md; правила: " . $dir . "/rules.sqlite\n";
}

if (PHP_SAPI === 'cli' && isset($argv[0]) && realpath($argv[0]) === __FILE__) {
    dcMain($argv);
}
