-- Связь кода из шифра с Ритой (L-312m, D-507m): в процедуре на PHP — порт модуля Риты и вопрос учителю (локальная модель).
--   r = rita_port("solve", {text: task})        → выход порта (контракт Rita/contracts/<порт>.json)
--   a = ask_model("Ты — учитель физики", text)   → ответ модели или "" (сервер не отвечает)
--   rita_use(путь) — порты на другую память (временная копия); regex_ok, regex_find, copy_file — для петли «Рита-ученица».
-- Только PHP: Рита живёт в PHP; в других языках строки нет — сборка честно говорит «не знаю функцию».
-- Опора дописывается к rita_runtime.php из 26-database.sql (файлы области — по порядку имён, этот позже).
REPLACE INTO rc_code_syntax (lang, construct, template) VALUES
  ('php', 'runtime', '<?php
declare(strict_types=1);

// Опора языка сущностей Риты для PHP: база SQLite через PDO.
function dbOpen(string $path): PDO
{
    $db = new PDO(''sqlite:'' . $path);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $db;
}

// Параметры — по типу (D-561m): целое — целым, логическое — 0/1, null — NULL; иначе SQLite сравнивает число со строкой
// как «число меньше любой строки» (length(id) BETWEEN ''3'' AND ''7'' — пусто).
function dbBind(PDOStatement $st, array $params): PDOStatement
{
    $i = 0;
    foreach ($params as $k => $v) {
        $key = is_int($k) ? ++$i : $k;
        $st->bindValue($key, is_bool($v) ? (int)$v : $v, is_int($v) || is_bool($v) ? PDO::PARAM_INT : ($v === null ? PDO::PARAM_NULL : PDO::PARAM_STR));
    }
    $st->execute();
    return $st;
}

function dbExec(PDO $db, string $sql, array $params): int
{
    return dbBind($db->prepare($sql), $params)->rowCount();
}

function dbInsert(PDO $db, string $sql, array $params): int
{
    dbBind($db->prepare($sql), $params);
    return (int)$db->lastInsertId();
}

function dbQuery(PDO $db, string $sql, array $params): array
{
    return dbBind($db->prepare($sql), $params)->fetchAll();
}

// Связь с Ритой (L-312m, D-507m): порт её модуля и учитель — локальная модель. Корень проекта — RITA_ROOT или
// ближайшая папка выше с Rita/brain; память — RITA_DB или Rita/var/brain.sqlite.
function ritaRoot(): string
{
    $root = (string)getenv(''RITA_ROOT'');
    if ($root !== '''' && is_file($root . ''/Rita/brain/ports/RitaPorts.php'')) return $root;
    for ($d = __DIR__; $d !== dirname($d); $d = dirname($d)) if (is_file($d . ''/Rita/brain/ports/RitaPorts.php'')) return $d;
    throw new RuntimeException(''Rita root not found: set RITA_ROOT'');
}

function ritaPort(string $name, array $in): mixed
{
    static $ports = null;
    if (!empty($GLOBALS[''__rita_ports_reset''])) { $ports = null; $GLOBALS[''__rita_ports_reset''] = false; }
    if ($ports === null) {
        $root = ritaRoot();
        if (getenv(''RITA_AUTOSYNC'') === false) putenv(''RITA_AUTOSYNC=off'');
        require_once $root . ''/Rita/brain/core/think/RitaThink.php'';
        require_once $root . ''/Rita/brain/ports/RitaPorts.php'';
        $db = (string)getenv(''RITA_DB'');
        $ports = new RitaPorts(RitaMemory::open($db !== '''' ? $db : $root . ''/Rita/var/brain.sqlite''));
    }
    // Ошибка модуля не останавливает работу: выход с ok=false и текстом ошибки (разбор — группами потом).
    try { return $ports->port($name)->call($in) ?? [''ok'' => false, ''error'' => ''null'']; }
    catch (Throwable $e) { return [''ok'' => false, ''error'' => $e->getMessage()]; }
}

// Переключить порты Риты на другую память (временная копия ученицы): следующий ritaPort откроет её заново.
function ritaUse(string $db): void
{
    putenv(''RITA_DB='' . $db);
    $GLOBALS[''__rita_ports_reset''] = true;
}

// Ограничитель «~» (в шаблонах бывает «/»), свой «~» экранируется.
function regexOk(string $re): bool { return $re !== '''' && @preg_match(''~(?:'' . str_replace(''~'', ''\~'', $re) . '')~u'', '''') !== false; }

function regexFind(string $re, string $text): string { return @preg_match(''~'' . str_replace(''~'', ''\~'', $re) . ''~u'', $text, $m) ? (string)$m[0] : ''''; }

function copyFile(string $from, string $to): void
{
    if (!is_dir(dirname($to))) mkdir(dirname($to), 0777, true);
    if (!copy($from, $to)) throw new RuntimeException(''copy failed: '' . $from);
}

// Учитель по протоколу OpenAI (llama.cpp, gpt-oss): RITA_TEACHER_URL, RITA_TEACHER_MODEL. Сбой — пустая строка.
// RITA_TEACHER_REASONING: low (по умолчанию: gpt-oss думает коротко — в 3–5 раз меньше токенов), medium, high, none.
function askModel(string $system, string $prompt): string
{
    $url = rtrim((string)(getenv(''RITA_TEACHER_URL'') ?: ''http://127.0.0.1:11434/v1''), ''/'') . ''/chat/completions'';
    $body = json_encode([''model'' => (string)(getenv(''RITA_TEACHER_MODEL'') ?: ''gpt-oss''), ''temperature'' => 0,
        ''messages'' => [[''role'' => ''system'', ''content'' => $system . ((string)(getenv(''RITA_TEACHER_REASONING'') ?: ''low'') !== ''none'' ? "\nReasoning: " . (getenv(''RITA_TEACHER_REASONING'') ?: ''low'') : '''')], [''role'' => ''user'', ''content'' => $prompt]]], JSON_UNESCAPED_UNICODE);
    $ctx = stream_context_create([''http'' => [''method'' => ''POST'', ''timeout'' => (float)(getenv(''RITA_TEACHER_TIMEOUT'') ?: 900),
        ''ignore_errors'' => true, ''header'' => "Content-Type: application/json\r\n", ''content'' => $body]]);
    $raw = @file_get_contents($url, false, $ctx);
    $j = is_string($raw) ? json_decode($raw, true) : null;
    return is_array($j) ? trim((string)($j[''choices''][0][''message''][''content''] ?? '''')) : '''';
}

// Ответ учителя строго по JSON-схеме (грамматика llama.cpp): ни «не JSON», ни пропущенных полей, выбор — из перечня.
function askModelJson(string $system, string $prompt, string $schema): string
{
    $url = rtrim((string)(getenv(''RITA_TEACHER_URL'') ?: ''http://127.0.0.1:11434/v1''), ''/'') . ''/chat/completions'';
    $sc = json_decode($schema, true);
    if (!is_array($sc)) return '''';
    $reason = (string)(getenv(''RITA_TEACHER_REASONING'') ?: ''low'');
    $body = json_encode([''model'' => (string)(getenv(''RITA_TEACHER_MODEL'') ?: ''gpt-oss''), ''temperature'' => 0,
        ''response_format'' => [''type'' => ''json_schema'', ''json_schema'' => [''name'' => ''answer'', ''strict'' => true, ''schema'' => $sc]],
        ''messages'' => [[''role'' => ''system'', ''content'' => $system . ($reason !== ''none'' ? "\nReasoning: " . $reason : '''')], [''role'' => ''user'', ''content'' => $prompt]]], JSON_UNESCAPED_UNICODE);
    $ctx = stream_context_create([''http'' => [''method'' => ''POST'', ''timeout'' => (float)(getenv(''RITA_TEACHER_TIMEOUT'') ?: 900),
        ''ignore_errors'' => true, ''header'' => "Content-Type: application/json\r\n", ''content'' => $body]]);
    $raw = @file_get_contents($url, false, $ctx);
    $j = is_string($raw) ? json_decode($raw, true) : null;
    return is_array($j) ? trim((string)($j[''choices''][0][''message''][''content''] ?? '''')) : '''';
}

// Запрос по сети (открытые базы знаний без обязательства делиться, D-524m): GET с подписью клиента, сбой — пустая строка.
function ritaHttpGet(string $url): string
{
    $ctx = stream_context_create([''http'' => [''method'' => ''GET'', ''timeout'' => 180, ''ignore_errors'' => true,
        ''header'' => "User-Agent: RitaKnowledgeTool/0.1 (local knowledge import)\r\nAccept: application/sparql-results+json, application/json\r\n"]]);
    $raw = @file_get_contents($url, false, $ctx);
    return is_string($raw) ? $raw : '''';
}

// Синтез по примерам (D-559m; по образцу FlashFill и DreamCoder): базовое действие над значениями; неприменимое — null.
// Шаблоны тех же действий на языке сущностей — в шифре синтеза: найденная программа собирается в код обычным путём.
function ritaPrim(string $op, mixed $a, mixed $b = null): mixed
{
    $n = fn($x): bool => is_int($x) || is_float($x);
    $whole = fn($x): bool => $n($x) && abs($x - round($x)) < 1e-9;
    $s = fn($x): bool => is_string($x);
    try {
        $r = match ($op) {
            ''n_add'' => $n($a) && $n($b) ? $a + $b : null,
            ''n_sub'' => $n($a) && $n($b) ? $a - $b : null,
            ''n_mul'' => $n($a) && $n($b) ? $a * $b : null,
            ''n_div'' => $n($a) && $n($b) && $b != 0 ? $a / $b : null,
            ''n_mod'' => $whole($a) && $whole($b) && (int)round($b) != 0 ? (int)round($a) % (int)round($b) : null,
            ''n_max'' => $n($a) && $n($b) ? max($a, $b) : null,
            ''n_min'' => $n($a) && $n($b) ? min($a, $b) : null,
            ''n_pow'' => $n($a) && $whole($b) && $b >= 0 && $b <= 6 && abs($a) <= 1000 ? $a ** (int)round($b) : null,
            ''n_abs'' => $n($a) ? abs($a) : null,
            ''n_sqrt'' => $n($a) && $a >= 0 ? sqrt($a) : null,
            ''n_round'' => $n($a) ? round($a) : null,
            ''n_floor'' => $n($a) ? floor($a) : null,
            ''n_gt'' => $n($a) && $n($b) ? $a > $b : null,
            ''n_eq'' => $n($a) && $n($b) ? $a == $b : null,
            ''s_upper'' => $s($a) ? mb_strtoupper($a) : null,
            ''s_lower'' => $s($a) ? mb_strtolower($a) : null,
            ''s_trim'' => $s($a) ? trim($a) : null,
            ''s_len'' => $s($a) ? mb_strlen($a) : null,
            ''s_first'' => $s($a) && $a !== '''' ? mb_substr($a, 0, 1) : null,
            ''s_last'' => $s($a) && $a !== '''' ? mb_substr($a, -1) : null,
            ''s_cap'' => $s($a) ? mb_strtoupper(mb_substr($a, 0, 1)) . mb_substr($a, 1) : null,
            ''s_words'' => $s($a) ? count(explode('' '', $a)) : null,
            ''s_word1'' => $s($a) ? explode('' '', $a)[0] : null,
            ''s_cat'' => $s($a) && $s($b) ? $a . $b : null,
            ''s_pre'' => $s($a) && $whole($b) && $b >= 0 && $b <= mb_strlen($a) ? mb_substr($a, 0, (int)$b) : null,
            ''s_suf'' => $s($a) && $whole($b) && $b >= 0 && $b <= mb_strlen($a) ? mb_substr($a, mb_strlen($a) - (int)$b) : null,
            ''s_has'' => $s($a) && $s($b) && $b !== '''' ? mb_strpos($a, $b) !== false : null,
            ''s_after'' => $s($a) && $s($b) && $b !== '''' && mb_strpos($a, $b) !== false ? (string)array_slice(explode($b, $a), -1)[0] : null,
            ''s_before'' => $s($a) && $s($b) && $b !== '''' && mb_strpos($a, $b) !== false ? explode($b, $a)[0] : null,
            ''l_len'' => is_array($a) ? count($a) : null,
            ''l_sum'' => is_array($a) && $a !== [] && count(array_filter($a, $n)) === count($a) ? array_sum($a) : null,
            ''l_max'' => is_array($a) && $a !== [] && count(array_filter($a, $n)) === count($a) ? max($a) : null,
            ''l_min'' => is_array($a) && $a !== [] && count(array_filter($a, $n)) === count($a) ? min($a) : null,
            ''l_sort'' => is_array($a) ? ritaSorted($a) : null,
            ''l_rev'' => is_array($a) ? array_values(array_reverse($a)) : null,
            ''l_pos'' => is_array($a) && count(array_filter($a, $n)) === count($a) ? array_values(array_filter($a, fn($x) => $x > 0)) : null,
            ''l_even'' => is_array($a) && count(array_filter($a, $whole)) === count($a) ? array_values(array_filter($a, fn($x) => (int)round($x) % 2 === 0)) : null,
            ''l_mul'' => is_array($a) && $n($b) && count(array_filter($a, $n)) === count($a) ? array_map(fn($x) => $x * $b, $a) : null,
            ''l_add'' => is_array($a) && $n($b) && count(array_filter($a, $n)) === count($a) ? array_map(fn($x) => $x + $b, $a) : null,
            ''l_join'' => is_array($a) && $s($b) && count(array_filter($a, $s)) === count($a) ? implode($b, $a) : null,
            ''l_has'' => is_array($a) && ($n($b) || $s($b)) ? in_array($b, $a, true) : null,
            ''s_split'' => $s($a) && $s($b) && $b !== '''' ? explode($b, $a) : null,
            ''s_rev'' => $s($a) ? implode('''', array_reverse(mb_str_split($a))) : null,
            ''s_count'' => $s($a) && $s($b) && $b !== '''' ? mb_substr_count($a, $b) : null,
            ''l_first'' => is_array($a) && $a !== [] ? $a[0] : null,
            ''l_last'' => is_array($a) && $a !== [] ? $a[count($a) - 1] : null,
            default => ritaPrimFn($op, $a, $b),
        };
    } catch (Throwable) { return null; }
    if (is_float($r)) {
        if (!is_finite($r)) return null;
        if (abs($r - round($r)) < 1e-9 && abs($r) < 1e15) return (int)round($r);
        return round($r, 9);
    }
    return $r;
}

// Отсортированная копия списка чисел или строк (синтез, D-566m); смесь типов — null.
function ritaSorted(array $a): ?array
{
    $n = count(array_filter($a, fn($x) => is_int($x) || is_float($x))); $s = count(array_filter($a, ''is_string''));
    if ($n !== count($a) && $s !== count($a)) return null;
    sort($a);
    return array_values($a);
}

// Собранная функция Риты как действие синтеза (D-562m, разбиение задачи по образцу Parsel): «f1:имяВКоде|файл» —
// один вход, «f2:…» — два; файл подключается один раз, сбой — null.
function ritaPrimFn(string $op, mixed $a, mixed $b): mixed
{
    if (!preg_match(''~^f([12]):([A-Za-z_][A-Za-z0-9_]*)\\|(.+)$~'', $op, $m)) return null;
    if (!function_exists($m[2])) { if (!is_file($m[3])) return null; require_once $m[3]; }
    if (!function_exists($m[2])) return null;
    try { return $m[1] === ''1'' ? ($m[2])($a) : ($m[2])($a, $b); } catch (Throwable) { return null; }
}

// Ключ значения для склейки равных программ (наблюдаемая эквивалентность): 4 и 4.0 — одно значение.
function ritaKey(mixed $v): string
{
    $f = function ($x) use (&$f) { if (is_array($x)) return array_map($f, $x); if (is_float($x) && abs($x - round($x)) < 1e-9 && abs($x) < 1e15) return (int)round($x); return $x; };
    return (string)json_encode($f($v), JSON_UNESCAPED_UNICODE);
}');
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'rita_port', 'ritaPort({1}, {2})', 100, 'any', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'ask_model', 'askModel({1}, {2})', 100, 'str', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'rita_use', 'ritaUse({1})', 100, 'void', 'require_once __DIR__ . ''/rita_runtime.php'';', 1),
  ('php', 'fn', 'regex_ok', 'regexOk({1})', 100, 'bool', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'regex_find', 'regexFind({1}, {2})', 100, 'str', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'copy_file', 'copyFile({1}, {2})', 100, 'void', 'require_once __DIR__ . ''/rita_runtime.php'';', 1);

-- Значение таблицы с запасным: m.get_or(ключ, иначе) — ответ порта или учителя может быть без поля (петля Rita/learn).
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'map', 'get_or', '({0}[{1}] ?? {2})', 100, 'val', NULL, 0),
  ('python', 'map', 'get_or', '{0}.get({1}, {2})', 100, 'val', NULL, 0),
  ('javascript', 'map', 'get_or', '({0}[{1}] ?? {2})', 100, 'val', NULL, 0),
  ('php', 'fn', 'ask_model_json', 'askModelJson({1}, {2}, {3})', 100, 'str', 'require_once __DIR__ . ''/rita_runtime.php'';', 0);

-- Логарифм — для оценок по частоте (исправление опечаток, D-519m): не хватало в языке сущностей.
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'log', 'log({1})', 100, 'float', NULL, 0),
  ('python', 'fn', 'log', 'math.log({1})', 100, 'float', 'import math', 0),
  ('javascript', 'fn', 'log', 'Math.log({1})', 100, 'float', NULL, 0);

-- Изображение (зрение Риты, D-522m): открыть картинку, размеры, цвет точки — для переноса rita-see.mjs шифром.
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'img_open', 'imagecreatefromstring((string)file_get_contents({1}))', 100, 'any', NULL, 0),
  ('php', 'fn', 'img_w', 'imagesx({1})', 100, 'int', NULL, 0),
  ('php', 'fn', 'img_h', 'imagesy({1})', 100, 'int', NULL, 0),
  ('php', 'fn', 'img_rgb', 'array_values(array_slice(imagecolorsforindex({1}, imagecolorat({1}, {2}, {3})), 0, 3))', 100, 'list<int>', NULL, 0);

-- Сеть и адреса (D-524m): открытые базы знаний (Викиданные, CC0).
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'http_get', 'ritaHttpGet({1})', 100, 'str', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'url_encode', 'rawurlencode({1})', 100, 'str', NULL, 0);

-- Часы (бытовое общение, D-526m): [день недели 1–7, число, месяц, год, часы, минуты] по часам устройства.
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'now_parts', 'array_map(''intval'', explode('' '', date(''N j n Y G i'')))', 100, 'list<int>', NULL, 0),
  -- То же по всемирному времени (UTC) — для часов городов мира (D-594m).
  ('php', 'fn', 'now_utc', 'array_map(''intval'', explode('' '', gmdate(''N j n Y G i'')))', 100, 'list<int>', NULL, 0);

-- Папка общих знаний Риты (Rita/var проекта): языковая модель, память о людях и местах — не зависят от копии базы (D-528m).
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'rita_var', 'ritaRoot() . ''/Rita/var/''', 100, 'str', 'require_once __DIR__ . ''/rita_runtime.php'';', 0);

-- Сдвиг даты на N дней от сегодня (относительные даты, план 93, 1.1.7): [день недели, число, месяц, год].
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'date_shift', 'array_map(''intval'', explode('' '', date(''N j n Y'', strtotime(sprintf(''%+d days'', (int){1})))))', 100, 'list<int>', NULL, 0);

-- Файлы папки по имени, без «.» и «..» (свёртка библиотеки, план 93, 2.7; D-558m).
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'list_dir', 'array_values(array_diff(scandir({1}) ?: [], [''.'', ''..'']))', 100, 'list<str>', NULL, 0);

-- Синтез по примерам (D-559m): действие над значением, ключ значения.
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'prim', 'ritaPrim({1}, {2}, {3})', 100, 'any', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'syn_key', 'ritaKey({1})', 100, 'str', 'require_once __DIR__ . ''/rita_runtime.php'';', 0);

-- Списки и строки для синтеза и шифров (D-566m): сумма, наибольшее, наименьшее, сортировка, разворот, отбор, преобразование
-- каждого, склейка, разбиение, разворот строки, число вхождений.
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'list_sum', 'array_sum({1})', 100, 'float', NULL, 0),
  ('php', 'fn', 'list_max', 'max({1})', 100, 'float', NULL, 0),
  ('php', 'fn', 'list_min', 'min({1})', 100, 'float', NULL, 0),
  ('php', 'fn', 'list_sorted', 'ritaSorted({1})', 100, 'list<any>', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'list_rev', 'array_values(array_reverse({1}))', 100, 'list<any>', NULL, 0),
  ('php', 'fn', 'list_pos', 'array_values(array_filter({1}, fn($x) => $x > 0))', 100, 'list<any>', NULL, 0),
  ('php', 'fn', 'list_even', 'array_values(array_filter({1}, fn($x) => (int)round($x) % 2 === 0))', 100, 'list<any>', NULL, 0),
  ('php', 'fn', 'list_mul', 'array_map(fn($x) => $x * {2}, {1})', 100, 'list<any>', NULL, 0),
  ('php', 'fn', 'list_add', 'array_map(fn($x) => $x + {2}, {1})', 100, 'list<any>', NULL, 0),
  ('php', 'fn', 'list_join', 'implode({2}, {1})', 100, 'str', NULL, 0),
  ('php', 'fn', 'list_has', 'in_array({2}, {1}, true)', 100, 'bool', NULL, 0),
  ('php', 'fn', 'str_split_by', 'explode({2}, {1})', 100, 'list<str>', NULL, 0),
  ('php', 'fn', 'str_rev', 'implode('''', array_reverse(mb_str_split({1})))', 100, 'str', NULL, 0),
  ('php', 'fn', 'str_count', 'mb_substr_count({1}, {2})', 100, 'int', NULL, 0);

-- Экспонента (softmax общего слоя контекста, D-570m).
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'exp', 'exp({1})', 100, 'float', NULL, 0);

-- Побитовые операции над 32-битными словами и байты (D-575m, опыт майнинга: SHA-256 по FIPS 180-4).
REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'fn', 'band', '(({1}) & ({2}))', 100, 'int', NULL, 0),
  ('php', 'fn', 'bor', '(({1}) | ({2}))', 100, 'int', NULL, 0),
  ('php', 'fn', 'bxor', '(({1}) ^ ({2}))', 100, 'int', NULL, 0),
  ('php', 'fn', 'bnot32', '((~({1})) & 0xFFFFFFFF)', 100, 'int', NULL, 0),
  ('php', 'fn', 'shr', '((({1}) & 0xFFFFFFFF) >> ({2}))', 100, 'int', NULL, 0),
  ('php', 'fn', 'shl32', '((({1}) << ({2})) & 0xFFFFFFFF)', 100, 'int', NULL, 0),
  ('php', 'fn', 'rotr32', '((((({1}) & 0xFFFFFFFF) >> ({2})) | (({1}) << (32 - ({2})))) & 0xFFFFFFFF)', 100, 'int', NULL, 0),
  ('php', 'fn', 'add32', '((({1}) + ({2})) & 0xFFFFFFFF)', 100, 'int', NULL, 0),
  ('php', 'fn', 'hex_bytes', 'array_values(unpack(''C*'', hex2bin({1})))', 100, 'list<int>', NULL, 0),
  ('php', 'fn', 'bytes_hex', 'bin2hex(pack(''C*'', ...{1}))', 100, 'str', NULL, 0),
  ('php', 'fn', 'now_ms', '(int)floor(microtime(true) * 1000)', 100, 'int', NULL, 0);
