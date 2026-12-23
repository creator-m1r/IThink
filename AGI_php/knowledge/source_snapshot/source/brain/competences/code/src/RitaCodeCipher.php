<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCodeMethods.php';
require_once __DIR__ . '/RitaCodeStudio.php';
require_once __DIR__ . '/RitaCodeCipherExpr.php';
require_once __DIR__ . '/RitaCodeLang.php';
require_once dirname(__DIR__, 3) . '/knowledge/lexicon/RitaWord.php';

/**
 * Шифр кода (D-493m): короткая запись программы, как G-код, → файл с именами по смыслу, русскими комментариями и
 * тестами. Зачем: человек (или Claude) пишет сто знаков — Рита разворачивает их в проверенный код и запоминает
 * удачные функции. Легенда — rita_code_cipher, значения символов — rita_code_symbol, слова ответа — plan.code.
 * Исходник файла — его шифр (Rita/var/code/cipher/<файл>.cipher): правка — новая строка «F1 …» заменяет функцию,
 * «-F2» удаляет её (и её тесты), «-T F1» удаляет тесты; файл пересобирается целиком и проверяется заново.
 */
final class RitaCodeCipher
{
    private const LANGS = ['js' => 'javascript', 'py' => 'python', 'php' => 'php', 'cpp' => 'cpp', 'c' => 'c', 'swift' => 'swift', 'cc' => 'ritami'];

    private array $failed = [];

    public function __construct(private RitaCode $code) {}

    /** Похоже ли на шифр: первая значащая строка — «@ файл». */
    public static function looks(string $text): bool { return (bool)preg_match('/^\s*@\s*[\w.\-\/]+\.(js|py|php|cpp|cc|c|swift)\b/u', $text); }

    /** Шифр (новый файл или правка) → {ok, file, lang, source, path, learned[], errors[], check}. */
    public function run(string $text, ?string $root = null): array
    {
        $mem = $this->code->mem;
        $w = [];
        foreach ($mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'plan.code' AND version = 1") as $r) $w[(string)$r['key_name']] = (string)$r['dir'];
        // «F1 имя входы -> тип = ?» — тело не написано: Рита находит выражение сама синтезом по тестам функции (D-564m).
        $text = $this->fillHoles($text);
        $lines = preg_split('/\R/u', trim($text)) ?: [];
        $head = (string)array_shift($lines);
        $ask = (bool)preg_match('/^\s*\?/u', $head);
        if (!preg_match('/^\s*[@?]\s*([\w.\-\/]+)\.(\w+)/u', $head, $f)) return ['ok' => false, 'errors' => [$w['cipher.bad'] ?? '']];
        $file = basename($f[1]) . '.' . $f[2]; $lang = self::LANGS[$f[2]] ?? 'javascript';
        $root ??= dirname(__DIR__, 4) . '/var/code/cipher';
        @mkdir($root, 0777, true);
        $store = $root . '/' . $file . '.cipher';
        // Правка поверх прежнего шифра файла: строки по ключу (F1, T F1 #2, M id, A id); «-ключ» удаляет.
        $state = is_file($store) ? self::state((string)file_get_contents($store)) : [];
        if ($ask) return ['ok' => true, 'file' => $file, 'lang' => $lang, 'brief' => $this->brief($file, $state, null), 'path' => $root . '/' . $file, 'errors' => []];
        $edit = self::state(implode("\n", $lines));
        // Функция прислана заново вместе со своими тестами — прежние тесты заменяются (вход мог измениться);
        // одни строки T без функции — дописываются, как раньше.
        foreach ($edit as $k => $v) if (preg_match('/^T (F\d+) #/', $k, $tm) && isset($edit[$tm[1]]))
            foreach (array_keys($state) as $sk) if (str_starts_with($sk, 'T ' . $tm[1] . ' #')) unset($state[$sk]);
        foreach ($edit as $k => $v) {
            if (str_starts_with($k, '-')) {
                // «-F2» — функция и её тесты; «-T F2» — только тесты; «-M id» / «-A id» — подключённое.
                $kill = substr($k, 1);
                foreach (array_keys($state) as $s) if ($s === $kill || str_starts_with($s, 'T ' . preg_replace('/^T /', '', $kill) . ' #')) unset($state[$s]);
                continue;
            }
            // Тест из правки добавляется следующим номером, а не затирает прежний.
            // Тот же тест повторно (шифр прислан целиком ещё раз) не дублируется.
            if (preg_match('/^T (F\d+) #/', $k, $tm)) { if (in_array($v, $state, true)) continue; $n = 1; while (isset($state['T ' . $tm[1] . ' #' . $n])) $n++; $k = 'T ' . $tm[1] . ' #' . $n; }
            $state[$k] = $v;
        }
        $before = is_file($store) ? (string)file_get_contents($store) : '';
        file_put_contents($store, '@ ' . $file . "\n" . implode("\n", $state) . "\n");
        // Функции шифра → алгоритмы языка сущностей.
        $syms = $mem->rows('SELECT sym, ctx, en, ru FROM rita_code_symbol ORDER BY LENGTH(ctx) DESC');
        $fn = []; $errors = [];
        // Строка функции: «F1 имя входы [-> тип] = формула [; описание]» или «F5 имя входы [-> тип]» и тело строками с
        // отступом (процедура на языке сущностей). Вход «xs[]» — список чисел, «n:int», «m:map» — с типом (L-312m).
        foreach ($state as $k => $line) if (preg_match('/^F\d+$/', (string)$k) && ($x = self::fnLine($line)) !== null) $fn[$k] = $x;
        // Тест «T F1 a b = итог» (входы через пробел) или вызовом «T F1(a, b) = итог» (E-221m: такой раньше молча терялся).
        // Неразобранная строка теста — ошибка шифра, а не пропуск.
        foreach ($state as $k => $line) if (preg_match('/^T\s+(F\d+)\s*(.*)$/u', $line, $m) && isset($fn[$m[1]])) {
            $tw = self::testParts($m[2]);
            if ($tw === null) { $errors[] = $k . ': ' . ($w['cipher.bad'] ?? '') . ' (тест без « = »)'; continue; }
            $call = trim($tw[0]);
            $args = str_starts_with($call, '(') && str_ends_with($call, ')') ? self::commas(substr($call, 1, -1)) : self::split($call);
            $fn[$m[1]]['tests'][] = ['args' => $args, 'want' => $tw[1]];
        }
        $refs = array_map(fn($x) => $x['name'], $fn);
        $ids = []; $rows = [];
        foreach ($fn as $key => $x) {
            $names = []; $args = []; $say = []; $lists = []; $typed = false;
            foreach ($x['args'] as $a) {
                [$sym, $type] = self::argType($a);
                $typed = $typed || $type !== 'float';
                if (str_starts_with($type, 'list')) $lists[$sym] = true;
                [$en, $ru] = self::symbol($sym, $x['name'], $syms);
                while (in_array($en, $names, true)) $en .= '_2';
                $names[$sym] = $en; $args[] = $en . ': ' . $type; $say[] = $sym . ' — ' . $ru;
            }
            $loops = false;
            try {
                if ($x['body'] !== null) { $lines = self::procBody($x['body'], $names, $refs); $loops = (bool)preg_match('/^\s*(for|while)\b/m', implode("\n", $lines)); }
                elseif ($typed || RitaCodeCipherExpr::rich($x['expr'])) [$lines, $loops] = (new RitaCodeCipherExpr($names, $lists, $refs))->body($x['expr']);
                else $lines = ['  return ' . RitaCodeMethods::translate($x['expr'], $names, $refs)];
            } catch (Throwable $e) { $errors[] = $key . ': ' . ($w['cipher.bad'] ?? '') . ' (' . $e->getMessage() . ')'; continue; }
            $src = $x['body'] ?? $x['expr'];
            $needs = [];
            foreach ($refs as $rk => $rn) if ($rn !== $x['name'] && preg_match('/\b' . $rk . '\s*\(/', $src)) $needs[] = $rn;
            // Подключённое строкой «A имя» и вызванное в теле — тоже нужное: сборка другого файла возьмёт его по цепочке (E-212m).
            foreach ($state as $al) if (preg_match('/^[MA]\s+([a-z][a-z0-9_]*)/', $al, $am) && preg_match('/\b' . $am[1] . '\s*\(/', $src)) $needs[] = $am[1];
            $needs = array_values(array_unique($needs));
            $tests = [];
            foreach ($x['tests'] as $i => $t) {
                $call = $x['name'] . '(' . implode(', ', array_map(fn($v) => self::lit($v), $t['args'])) . ')';
                if (preg_match('/^-?[\d.]+$/', $t['want'])) {
                    $want = (float)$t['want']; $dec = str_contains($t['want'], '.') ? strlen(explode('.', $t['want'])[1]) : 0;
                    $tol = max(0.5 * 10 ** -$dec, abs($want) * 1e-9);
                    $tests[] = 'test "' . $key . ' #' . ($i + 1) . '" { assert_true(abs(' . $call . ' - ' . RitaCodeMethods::num($want) . ') < ' . RitaCodeMethods::num($tol, 6) . ') }';
                } else $tests[] = 'test "' . $key . ' #' . ($i + 1) . '" { assert_eq(' . $call . ', ' . self::lit($t['want']) . ') }';
            }
            // Описание человека — с заглавной буквы; без него Рита описывает сама по смыслу имени.
            $title = $x['note'] !== '' ? mb_strtoupper(mb_substr($x['note'], 0, 1)) . mb_substr($x['note'], 1) : $this->title($x['name']);
            $about = ($x['body'] === null ? ($w['cipher.formula'] ?? '') . ': ' . $x['expr'] . '. ' : '') . implode('; ', $say) . '. ' . ($w['cipher.from'] ?? '') . ': ' . $file . ' ' . $key . '.';
            // Внутренние функции Риты (мышление, самообучение, синтез, знания, петли) — вид internal: в подбор алгоритмов
            // для проектов человека не идут, подключаются только строкой «A» (D-563m).
            $kind = preg_match('/^(mind|self|kb|learn|wlearn|star|wagent)_/', $file) ? 'internal' : 'math';
            $rows[] = [$x['name'], $kind, 'c:algorithm', $title, mb_strtolower($title), $loops ? 'O(n)' : 'O(1)', implode(' ', $needs),
                'fn ' . $x['name'] . '(' . implode(', ', $args) . ') -> ' . $x['ret'] . " {\n" . implode("\n", $lines) . "\n}", implode("\n", $tests), $about, 'learned'];
            $ids[] = $x['name'];
        }
        foreach ($state as $line) if (preg_match('/^[MA]\s+([a-z][a-z0-9_]*)/', $line, $m) && $mem->value('SELECT id FROM rc_code_algo WHERE id = ?', [$m[1]]) !== null) $ids[] = $m[1];
        if ($errors !== [] || $ids === []) return ['ok' => false, 'file' => $file, 'lang' => $lang, 'errors' => $errors ?: [$w['cipher.bad'] ?? '']];
        // Сначала в память, затем сборка и проверка; тесты не прошли — функции шифра забываются (не учиться ошибке).
        $old = [];
        foreach ($rows as $r) { $old[$r[0]] = $mem->row('SELECT * FROM rc_code_algo WHERE id = ?', [$r[0]]);
            if ($old[$r[0]] !== null && !in_array($old[$r[0]]['status'], ['learned'], true)) {
                file_put_contents($store, $before);
                return ['ok' => false, 'file' => $file, 'lang' => $lang, 'errors' => [str_replace('{name}', $r[0], $w['cipher.exists'] ?? '{name}')]];
            }
            $mem->exec('REPLACE INTO rc_code_algo (id, kind, entity, title_ru, words, complexity, needs, body, tests, about_ru, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', $r); }
        // Сбой сборки (разбор теста, язык) — не падение шифра: ошибка в ответ, память откатывается ниже.
        try { $b = (new RitaCodeStudio($this->code))->build('library', $lang, [], array_values(array_unique($ids)), true); }
        catch (Throwable $e) { $b = ['errors' => [$e->getMessage()], 'check' => null, 'files' => []]; }
        $ok = $b['errors'] === [] && $b['check'] !== null && $b['check']['syntax_ok'] && $b['check']['tests_ok'];
        $this->failed = array_map('strval', (array)($b['check']['failed'] ?? []));
        foreach ((array)($b['check']['syntax'] ?? []) as $sx) if (empty($sx['ok'])) $this->failed[] = (string)$sx['file'];
        // Не прошло — память как была: новые функции забыть, прежние вернуть (Рита не учится ошибке).
        // Не прошло — и исходник шифра как был: неверная строка (чужой тест) не ломает следующие сборки.
        if (!$ok) file_put_contents($store, $before);
        if (!$ok) foreach ($old as $id => $o) {
            if ($o === null) $mem->exec('DELETE FROM rc_code_algo WHERE id = ?', [$id]);
            else $mem->exec('REPLACE INTO rc_code_algo (' . implode(', ', array_keys($o)) . ') VALUES (' . implode(', ', array_fill(0, count($o), '?')) . ')', array_values($o));
        }
        $src = '';
        foreach ($b['files'] as $bf) if (preg_match('#^src/#', $bf['path']) && !str_contains($bf['path'], 'runtime')) $src .= ($src === '' ? '' : "\n") . $bf['text'];
        // Опора (база, порты Риты, учитель) — рядом с файлом, чтобы код из шифра запускался сам (D-507m).
        foreach ($b['files'] as $bf) if ($ok && str_contains($bf['path'], 'runtime')) file_put_contents($root . '/' . basename($bf['path']), $bf['text']);
        // PHP: функция, подключённая строкой «A», попадает в несколько файлов; при загрузке двух модулей повторное
        // объявление — неустранимый сбой всего процесса (E-222m). Каждая функция — под защитой function_exists.
        if ($lang === 'php' && $src !== '') $src = self::guardPhp($src);
        $path = $root . '/' . $file;
        if ($src !== '') file_put_contents($path, $src);
        // C++ для RitaMI внутри работающего приложения (есть dl_error — рантайм RitaMI): модуль сразу собирается
        // в библиотеку и подгружается — без пересборки приложения (D-657m).
        $native = ($ok && $lang === 'ritami' && $src !== '' && function_exists('dl_error')) ? self::native($path) : null;
        return ['ok' => $ok, 'file' => $file, 'lang' => $lang, 'source' => $src, 'path' => $path, 'brief' => $this->brief($file, $state, $ok), 'learned' => $ok ? array_column($rows, 0) : [],
            'errors' => $ok ? [] : ($b['errors'] ?: $this->failed), 'check' => $b['check'], 'native' => $native];
    }

    /**
     * Модуль на C++ (ritami) → библиотека без своей копии рантайма (RitaMI/build/rita-tool cipher dylib) → dl(): функции модуля
     * заменяют прежние версии в реестре. Имя — хеш исходника и отпечаток рантайма приложения (rita_rt_fp, D-658m);
     * заголовки папки сборки (RITA_MI) должны совпадать с рантаймом приложения. Текущая версия и её отпечаток —
     * в native/<модуль>.current (имя файла, отпечаток рантайма, SHA-256 библиотеки — проверка целостности при запуске);
     * перед подгрузкой библиотека пробуется в отдельном процессе (dl_probe), упавшая удаляется и в .current не попадает:
     * приложение подгружает её при следующем запуске. → {so, loaded, error}
     */
    private static function native(string $path): array
    {
        $mi = (string)(getenv('RITA_MI') ?: dirname(__DIR__, 5) . '/RitaMI');
        $fp = (string)rita_rt_fp();
        $all = '';
        foreach (glob($mi . '/runtime/include/rt/*.hpp') ?: [] as $h) $all .= (string)file_get_contents($h);
        if ($fp === '' || substr(hash('sha256', $all), 0, 16) !== $fp) return ['so' => '', 'loaded' => false, 'error' => 'runtime headers in ' . $mi . ' differ from the app runtime ' . $fp];
        $dir = (realpath(dirname($path)) ?: dirname($path)) . '/native';
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $name = basename($path, '.cc');
        $so = $dir . '/' . $name . '.' . substr((string)hash_file('sha256', $path), 0, 12) . '.' . $fp . (PHP_OS_FAMILY === 'Darwin' ? '.dylib' : '.so');
        if (!is_file($so)) {
            [$code, $out] = RitaCodeCheck::exec(escapeshellarg($mi . '/build/rita-tool') . ' cipher dylib ' . escapeshellarg(realpath($path) ?: $path) . ' ' . escapeshellarg($so), $dir, 300);
            if ($code !== 0 || !is_file($so)) return ['so' => $so, 'loaded' => false, 'error' => trim((string)$out)];
        }
        // probe in a separate process first (dl_probe, D-666m): a module that crashes on load must not take the app down
        if (function_exists('dl_probe') && !dl_probe($so)) {
            $err = (string)dl_error();
            @unlink($so);
            return ['so' => $so, 'loaded' => false, 'error' => 'probe: ' . $err];
        }
        $loaded = (bool)dl($so);
        if ($loaded) file_put_contents($dir . '/' . $name . '.current', basename($so) . "\n" . $fp . "\n" . (string)hash_file('sha256', $so) . "\n");
        return ['so' => $so, 'loaded' => $loaded, 'error' => $loaded ? '' : (string)dl_error()];
    }

    /**
     * Обратный шифр — структура файла коротко, чтобы не пересылать код: «файл: F1 имя(параметры) ✓тестов; M id; итог».
     * Имена параметров — те, что Рита дала по смыслу (из её же памяти навыка).
     */
    private function brief(string $file, array $state, ?bool $ok): string
    {
        $mem = $this->code->mem; $parts = [];
        foreach ($state as $k => $line) {
            if (preg_match('/^F(\d+)\s+([a-z][a-z0-9_]*)/', $line, $m)) {
                $body = (string)($mem->value('SELECT body FROM rc_code_algo WHERE id = ?', [$m[2]]) ?? '');
                $args = preg_match('/\(([^)]*)\)/', $body, $a) ? preg_replace('/:\s*\w+(<[^>]*>)?\??/', '', $a[1]) : '';
                // Число тестов — из памяти (что реально попало в сборку), а не из строк шифра.
                $tests = preg_match_all('/\btest\s+"/u', (string)($mem->value('SELECT tests FROM rc_code_algo WHERE id = ?', [$m[2]]) ?? ''));
                $parts[] = 'F' . $m[1] . ' ' . $m[2] . '(' . $args . ')' . ($tests ? ' ✓' . $tests : '');
            } elseif (preg_match('/^([MA])\s+(\w+)/', $line, $m)) $parts[] = $m[1] . ' ' . $m[2];
        }
        return $file . ': ' . implode('; ', $parts) . ($ok === null ? '' : ($ok ? ' | ok' : ' | fail' . ($this->failed ? ': ' . implode(', ', $this->failed) : '')));
    }

    /** «F1 имя входы [-> тип] [= формула] [; описание]» + тело с отступом → {name, args, ret, expr, body, note}. */
    private static function fnLine(string $line): ?array
    {
        $parts = explode("\n", $line, 2);
        $head = $parts[0]; $body = isset($parts[1]) ? trim($parts[1], "\n") : null;
        $note = '';
        if (($p = strpos($head, ';')) !== false) { $note = trim(substr($head, $p + 1)); $head = substr($head, 0, $p); }
        $expr = null;
        // Первое «=», не входящее в «==», «<=», «>=», «!=»: входы его не содержат.
        if (preg_match('/^(.*?)(?<![=<>!])=(?!=)(.*)$/u', $head, $q)) { $head = $q[1]; $expr = trim($q[2]); }
        if (!preg_match('/^F(\d+)\s+([a-z][a-z0-9_]*)\s*(.*?)\s*(?:->\s*([\w<>,?]+))?\s*$/u', trim($head), $m)) return null;
        if ($expr === null && ($body === null || trim($body) === '')) return null;
        return ['name' => $m[2], 'args' => preg_split('/\s+/', trim($m[3]), -1, PREG_SPLIT_NO_EMPTY) ?: [], 'ret' => ($m[4] ?? '') !== '' ? self::retType($m[4]) : 'float',
            'expr' => $expr ?? '', 'body' => $expr === null ? $body : null, 'note' => $note, 'tests' => []];
    }

    /** Итог функции: «map» — таблица строка → любое, «list» — список любого (без этого ключи и элементы теряли тип). */
    private static function retType(string $t): string
    {
        return match ($t) { 'map' => 'map<str,any>', 'list' => 'list<any>', default => RitaCodeLang::normType($t) };
    }

    /** Вход шифра → [символ, тип]: «xs[]» — список чисел, «n:int», «m:map» (таблица строка → число), «s:str». */
    private static function argType(string $a): array
    {
        if (str_ends_with($a, '[]')) return [substr($a, 0, -2), 'list<float>'];
        if (str_contains($a, ':')) {
            [$s, $t] = explode(':', $a, 2);
            return [$s, match ($t) { 'list' => 'list<float>', 'map' => 'map<str,float>', default => RitaCodeLang::normType($t) }];
        }
        return [$a, 'float'];
    }

    /** Тело процедуры: символы входов → имена по смыслу, «F2(» → имя функции; строки в кавычках не трогаются. */
    private static function procBody(string $body, array $names, array $refs): array
    {
        $out = [];
        foreach (explode("\n", $body) as $l) {
            $l = rtrim($l);
            if (trim($l) === '') continue;
            $l = (string)preg_replace_callback('/"[^"]*"|\b[A-Za-z_]\w*\b/u', function ($m) use ($names, $refs) {
                $t = $m[0];
                if ($t[0] === '"') return $t;
                return $refs[$t] ?? $names[$t] ?? $t;
            }, $l);
            $out[] = '  ' . ltrim($l);
        }
        // Отступ блоков восстанавливается по скобкам: шифр пишут без выравнивания.
        $depth = 0;
        foreach ($out as &$l) {
            $t = ltrim($l);
            if (str_starts_with($t, '}')) $depth--;
            $l = str_repeat('  ', max(0, $depth) + 1) . $t;
            $depth += substr_count($t, '{') - substr_count($t, '}') + (str_starts_with($t, '}') ? 1 : 0);
        }
        unset($l);
        RitaCodeLang::parse("fn probe() {\n" . implode("\n", $out) . "\n}");
        return $out;
    }

    /** «аргументы = итог» теста: делит по последнему « = » вне кавычек и скобок (в строке-аргументе бывает «=»). */
    /**
     * Пропуск в шифре: «Fk имя входы [-> тип] = ? [; описание]» и не меньше двух тестов «T Fk(…) = …». Тело — выражение,
     * найденное синтезом Риты по примерам с выбором согласованного (её навык self_synth: sy_codet, план 93, 2.12–2.14).
     * Нет навыка или выражение не найдено — строка остаётся, и сборка честно скажет, что не разобрала её.
     */
    private function fillHoles(string $text): string
    {
        if (!preg_match('/^F\d+ [^\n]*= \?/m', $text)) return $text;
        $skill = dirname(__DIR__, 4) . '/var/code/cipher/self_synth.php';
        if (!is_file($skill)) return $text;
        if (getenv('RITA_ROOT') === false) putenv('RITA_ROOT=' . dirname(__DIR__, 5));
        require_once $skill;
        if (!function_exists('syCodet')) return $text;
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            if (!preg_match('/^(F\d+) ([a-z_][a-z0-9_]*)((?: [A-Za-z_][\w]*(?::[\w<>,\[\]]+)?)*)(?: -> ([\w<>,\[\]]+))? = \?\s*(?:;\s*(.*))?$/u', $line, $m)) continue;
            $names = [];
            foreach (preg_split('/\s+/', trim($m[3])) ?: [] as $a) if ($a !== '') $names[] = explode(':', $a)[0];
            $ins = []; $outs = [];
            foreach (preg_split('/\R/u', $text) ?: [] as $t) {
                if (!preg_match('/^T ' . $m[1] . '\((.*)\) = (.+)$/u', $t, $tm)) continue;
                $in = json_decode('[' . $tm[1] . ']', true); $out = json_decode($tm[2], true);
                if (!is_array($in) || count($in) !== count($names) || ($out === null && trim($tm[2]) !== 'null')) continue;
                $ins[] = $in; $outs[] = $out;
            }
            if (count($ins) < 2) continue;
            try { $ct = syCodet($ins, $outs, $names, 3, []); } catch (Throwable) { continue; }
            $e = (string)($ct['e'] ?? '');
            if ($e === '') continue;
            $args = trim($m[3]) === '' ? '' : ' ' . trim($m[3]);
            $head = $m[1] . ' ' . $m[2] . $args . (($m[4] ?? '') !== '' ? ' -> ' . $m[4] : '') . ' ; ' . (($m[5] ?? '') !== '' ? $m[5] . ' ' : '') . '(тело — синтез Риты по тестам)';
            $text = str_replace($line, $head . "\n  return " . $e, $text);
        }
        return $text;
    }

    /** Функции верхнего уровня PHP — под «if (!function_exists(…))»: тело от «function имя(» до «}» в начале строки. */
    private static function guardPhp(string $src): string
    {
        $out = []; $in = false;
        foreach (explode("\n", $src) as $l) {
            if (!$in && preg_match('/^function\s+(\w+)\s*\(/', $l, $m)) { $out[] = "if (!function_exists('{$m[1]}')) {"; $in = true; }
            $out[] = $l;
            if ($in && $l === '}') { $out[] = '}'; $in = false; }
        }
        return implode("\n", $out);
    }

    private static function testParts(string $s): ?array
    {
        $q = false; $depth = 0; $at = -1; $n = strlen($s);
        for ($i = 0; $i < $n; $i++) {
            $ch = $s[$i];
            if ($ch === '"' && ($i === 0 || $s[$i - 1] !== '\\')) $q = !$q;
            if ($q) continue;
            if ($ch === '[' || $ch === '{') $depth++;
            if ($ch === ']' || $ch === '}') $depth--;
            if ($depth === 0 && $ch === '=' && $i > 0 && $s[$i - 1] === ' ' && ($s[$i + 1] ?? '') === ' ') $at = $i;
        }
        return $at < 0 ? null : [trim(substr($s, 0, $at)), trim(substr($s, $at + 1))];
    }

    /** Части списка или таблицы по запятым верхнего уровня (вложенные списки, таблицы и строки — целиком). */
    private static function commas(string $s): array
    {
        $out = []; $cur = ''; $depth = 0; $q = false;
        foreach (mb_str_split($s) as $ch) {
            if ($ch === '"') $q = !$q;
            if (!$q && ($ch === '[' || $ch === '{')) $depth++;
            if (!$q && ($ch === ']' || $ch === '}')) $depth--;
            if (!$q && $depth === 0 && $ch === ',') { if (trim($cur) !== '') $out[] = trim($cur); $cur = ''; continue; }
            $cur .= $ch;
        }
        if (trim($cur) !== '') $out[] = trim($cur);
        return $out;
    }

    /** Значения теста через пробел; список «[1, 2]», таблица «{a: 1}» и строка «"…"» — одним значением. */
    private static function split(string $s): array
    {
        $out = []; $cur = ''; $depth = 0; $q = false;
        foreach (mb_str_split($s) as $ch) {
            if ($ch === '"') $q = !$q;
            if (!$q && ($ch === '[' || $ch === '{')) $depth++;
            if (!$q && ($ch === ']' || $ch === '}')) $depth--;
            if (!$q && $depth === 0 && ($ch === ' ' || $ch === "\t")) { if ($cur !== '') $out[] = $cur; $cur = ''; continue; }
            $cur .= $ch;
        }
        if ($cur !== '') $out[] = $cur;
        return $out;
    }

    /** Значение теста → литерал языка сущностей: числа — с точкой (float), списки и таблицы — поэлементно. */
    private static function lit(string $v): string
    {
        $v = trim($v);
        // Целое — целым (вход int не примет 0.0), дробное — числом языка.
        if (preg_match('/^-?\d+$/', $v)) return $v;
        if (preg_match('/^-?\d+(\.\d+)?$/', $v)) return RitaCodeMethods::num((float)$v);
        if (str_starts_with($v, '[') && str_ends_with($v, ']')) {
            $in = trim(substr($v, 1, -1));
            return '[' . ($in === '' ? '' : implode(', ', array_map(fn($x) => self::lit($x), self::commas($in)))) . ']';
        }
        if (str_starts_with($v, '{') && str_ends_with($v, '}')) {
            $in = trim(substr($v, 1, -1)); $pairs = [];
            foreach (self::commas($in) as $pr) { [$a, $b] = array_map('trim', explode(':', $pr, 2)); $pairs[] = $a . ': ' . self::lit($b); }
            return '{' . implode(', ', $pairs) . '}';
        }
        return $v;
    }

    /** Строки шифра по ключам: F1, T F1 #n, M id, A id; «-F1» / «-T F1» — удаление. */
    private static function state(string $text): array
    {
        $out = []; $tn = []; $last = null;
        foreach (preg_split('/\R/u', $text) ?: [] as $raw) {
            // Строка с отступом после «F5 имя входы» — тело процедуры (L-312m): дописывается к функции.
            if ($last !== null && preg_match('/^[ \t]+\S/', $raw)) { $out[$last] .= "\n  " . trim($raw); continue; }
            $line = trim($raw); $last = null;
            if ($line === '' || str_starts_with($line, '@')) continue;
            if (preg_match('/^-\s*(T\s+F\d+|F\d+|[MA]\s+\w+)/', $line, $m)) { $out['-' . preg_replace('/\s+/', ' ', $m[1])] = $line; continue; }
            if (preg_match('/^(F\d+)\b/', $line, $m)) { $out[$m[1]] = $line; $last = $m[1]; continue; }
            if (preg_match('/^T\s+(F\d+)\b/', $line, $m)) { $tn[$m[1]] = ($tn[$m[1]] ?? 0) + 1; $out['T ' . $m[1] . ' #' . $tn[$m[1]]] = $line; continue; }
            if (preg_match('/^([MA])\s+(\w+)/', $line, $m)) { $out[$m[1] . ' ' . $m[2]] = $line; }
        }
        return $out;
    }

    /** Символ величины → [имя в коде, как сказать]: сначала значение при слове имени функции, иначе общее, иначе сам символ. */
    private static function symbol(string $sym, string $fname, array $syms): array
    {
        foreach ($syms as $s) if ($s['sym'] === $sym && $s['ctx'] !== '' && str_contains($fname, (string)$s['ctx'])) return [(string)$s['en'], (string)$s['ru']];
        foreach ($syms as $s) if ($s['sym'] === $sym && $s['ctx'] === '') return [(string)$s['en'], (string)$s['ru']];
        $low = strtolower((string)preg_replace('/[^A-Za-z0-9_]/', '', $sym));
        return [$low === '' ? 'x' : $low, $sym];
    }

    /**
     * Описание функции по смыслу имени: английские слова имени → понятия картины мира → русское название понятия
     * (главное слово и его дополнения в нужном падеже: «circle area» → «Площадь круга»). Нет понятия на всё имя —
     * главное слово (последнее английское) первым, остальные — в родительном падеже.
     */
    private function title(string $name): string
    {
        $mem = $this->code->mem;
        $word = new RitaWord($mem);
        $named = function (string $form) use ($mem, $word): ?array {
            $c = $mem->row("SELECT c.head, c.tail FROM rita_connector k JOIN rita_concept c ON c.id = k.concept WHERE k.layer = 'en' AND k.form = ? ORDER BY (k.concept LIKE 'obj:%') DESC, k.n, LENGTH(k.concept) LIMIT 1", [$form]);
            if ($c === null) return null;
            $out = [(string)$c['head']];
            foreach (array_filter(explode(' ', (string)($c['tail'] ?? ''))) as $t) { [$l, $g] = array_pad(explode(':', $t, 2), 2, ''); $out[] = $g !== '' ? ($word->inflect($l, $g) ?? $l) : $l; }
            return $out;
        };
        $full = $named(str_replace('_', ' ', $name));
        if ($full === null) {
            $parts = array_reverse(explode('_', $name)); $full = [];
            foreach ($parts as $i => $p) {
                $n = $named($p);
                $head = $n[0] ?? $p;
                $full[] = $i === 0 ? implode(' ', $n ?? [$p]) : ($word->inflect($head, 'gen_sg') ?? $head);
            }
        }
        $t = implode(' ', $full);
        return mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1);
    }
}
