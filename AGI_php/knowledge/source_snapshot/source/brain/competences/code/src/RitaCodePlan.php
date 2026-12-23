<?php
declare(strict_types=1);

require_once __DIR__ . '/RitaCodeUnderstand.php';
require_once __DIR__ . '/RitaCodeProject.php';
require_once __DIR__ . '/RitaCodeCheck.php';

/**
 * План проекта (Rita/docs/48-COMPETENCES.md, раздел 5): понятое → правила rc_code_rule по порядку → архитектура,
 * язык, хранение, поля, действия, алгоритмы — каждое решение с причиной. Затем модули: части архитектуры
 * (rc_code_part, шаблоны в языке сущностей) заполняются понятым, алгоритмы и структуры — модулями библиотеки.
 *
 * → { name, title, langs, arch, store, iface, ops, fields, algos, uses, reasons: [{rule, text}], questions, modules,
 *     skills: {сущность навыка → названия её тестов}, entities: [сущности картины, которыми пользуется проект] }
 */
final class RitaCodePlan
{
    public static function make(RitaMemory $mem, array $u): array
    {
        $st = ['langs' => $u['langs'], 'arch' => [], 'store' => $u['storage'], 'iface' => $u['iface'], 'ops' => $u['ops'], 'fields' => $u['fields'],
            'algos' => array_merge($u['algos'], $u['structs']), 'uses' => [], 'stop' => false];
        $reasons = []; $questions = [];
        foreach ($mem->rows('SELECT * FROM rc_code_rule ORDER BY n') as $r) {
            $feat = RitaCodeUnderstand::features(['entity' => $u['entity'], 'fields' => $st['fields'], 'unknown_fields' => $u['unknown_fields'], 'ops' => $st['ops'],
                'algos' => $st['algos'], 'structs' => $u['structs'], 'families' => $u['families'], 'all' => $u['all'], 'langs' => $st['langs'],
                'iface' => $st['iface'], 'storage' => $st['store'], 'arch_words' => $u['arch'] ?? [], 'arch_chosen' => $st['arch']]);
            if (!self::holds($r['cond'], $feat)) continue;
            foreach (preg_split('/\s+/', trim($r['decide'])) ?: [] as $d) self::apply($mem, $d, $st, $u);
            $reasons[] = ['rule' => $r['id'], 'text' => $r['reason_ru']];
            if (preg_match('/\bask\b/', $r['decide'])) $questions[] = $r['reason_ru'];
        }
        $plan = ['static' => [], 'name' => 'project', 'title' => '', 'langs' => $st['langs'], 'arch' => $st['arch'], 'store' => $st['store'], 'iface' => $st['iface'],
            'ops' => array_values(array_unique($st['ops'])), 'fields' => $st['fields'], 'algos' => array_values(array_unique($st['algos'])), 'uses' => $st['uses'],
            'reasons' => $reasons, 'questions' => $questions, 'modules' => [], 'skills' => [], 'entities' => [], 'entity' => $u['entity'], 'sort_field' => $u['sort_field'] ?? null];
        if ($st['stop']) return $plan;

        // Архитектура из базы с частями-шаблонами (D-295r): учёт записей и любая другая, заведённая данными (rc_code_arch,
        // rc_code_part), — один механизм заполнения шаблонов понятым (сущность, поля, действия).
        $tplArch = array_values(array_filter($st['arch'], fn($a) => !in_array($a, ['library', 'graphics', 'game3d', 'model3d'], true)
            && $mem->value('SELECT 1 FROM rc_code_part WHERE arch = ?', [$a]) !== null));
        if ($tplArch !== [] && $u['entity'] !== null) {
            $archId = $tplArch[0];
            $ctx = self::recordsContext($u['entity'], $plan);
            $plan['name'] = $u['entity']['plural'];
            $plan['title'] = $ctx['vars']['{{title}}'];
            foreach ($mem->rows("SELECT * FROM rc_code_part WHERE arch = ? ORDER BY n", [$archId]) as $p) {
                // Хранилище — одно из двух: файл JSON или база SQLite (по правилу плана store).
                if ($p['role'] === ($plan['store'] === 'sql' ? 'repository' : 'repository_sql')) continue;
                $file = self::expand($p['file'], $ctx);
                $body = self::expand($p['body'], $ctx);
                if (str_contains($p['file'], '.')) {
                    // Файл как есть (SQL): схема и запросы — к проекту на любом языке; тест SQL — опыт отдельной сущности.
                    $plan['static'][$file] = $body;
                    if ($p['entity'] === 'c:test') $plan['skills']['records.sql'] = array_map(fn($m) => $m, self::sqlTitles($body));
                    if ($p['entity'] !== 'c:test') $plan['entities'][] = $p['entity'];
                    continue;
                }
                if ($p['role'] === 'tests') {
                    foreach ($plan['modules'] as &$m) if ($m['name'] === $file) $m['tests'] = $body;
                    unset($m);
                    $plan['skills'][$archId] = RitaCodeCheck::testTitles($body);
                    continue;
                }
                $uses = [];
                foreach (preg_split('/\s+/', trim(self::expand($p['needs'], $ctx))) ?: [] as $need) {
                    if ($need === '' || !str_contains($need, ':')) continue;
                    [$mod, $syms] = explode(':', $need, 2);
                    $uses[$mod] = explode(',', $syms);
                }
                $prog = RitaCodeLang::parse($body);
                $docs = [];
                foreach ($prog['classes'] as $c) $docs[$c['name']] = self::expand($p['about_ru'], $ctx);
                $plan['modules'][] = ['name' => $file, 'title' => self::expand($p['about_ru'], $ctx), 'role' => $p['role'], 'entity' => $p['entity'],
                    'src' => $body, 'tests' => '', 'uses' => $uses, 'docs' => $docs, 'items' => [], 'main' => in_array($p['role'], ['cli', 'main', 'app'], true)];
                $plan['entities'][] = $p['entity'];
            }
            foreach ($st['uses'] as $x) $plan['entities'][] = (string)$mem->value('SELECT entity FROM rc_code_algo WHERE id = ?', [$x]) . " ({$x})";
        }
        if ($plan['algos'] !== []) {
            foreach (RitaCodeProject::library($mem, $plan['algos']) as $m) {
                $m['role'] = 'library';
                $plan['modules'][] = $m;
                foreach ($m['items'] as $id) {
                    $r = $mem->row('SELECT entity, tests FROM rc_code_algo WHERE id = ?', [$id]);
                    $plan['skills'][$id] = RitaCodeCheck::testTitles($r['tests']);
                    $plan['entities'][] = $r['entity'] . " ({$id})";
                }
            }
            if ($u['entity'] === null) {
                $plan['name'] = count($plan['algos']) === 1 ? str_replace('_', '-', $plan['algos'][0]) : 'algorithms';
                $plan['title'] = count($plan['algos']) === 1 ? (string)$mem->value('SELECT title_ru FROM rc_code_algo WHERE id = ?', [$plan['algos'][0]]) : 'Библиотека алгоритмов';
            }
        }
        $plan['entities'] = array_values(array_unique($plan['entities']));
        return $plan;
    }

    /**
     * План игры по архитектуре с параметрами руководителя (Алиса или человек): параметры проверяются по
     * rc_code_arch_param (имя, тип, пределы) — чужое и вне пределов отвергается с причиной, недостающее — по умолчанию.
     * → план (или { errors } без модулей)
     */
    public static function game(RitaMemory $mem, array $spec, string $arch = 'game3d'): array
    {
        $vars = []; $errors = []; $reasons = [];
        $params = [];
        foreach ($mem->rows('SELECT * FROM rc_code_arch_param WHERE arch = ?', [$arch]) as $p) $params[$p['name']] = $p;
        foreach ($spec as $k => $v) if (!isset($params[$k])) $errors[] = "параметра «{$k}» у архитектуры {$arch} нет";
        foreach ($params as $name => $p) {
            $v = $spec[$name] ?? null;
            $src = 'по умолчанию';
            if ($v === null) $v = in_array($p['type'], ['color', 'colors'], true) ? json_decode($p['def'], true) : $p['def'];
            else $src = 'от руководителя';
            if (in_array($p['type'], ['int', 'float'], true)) {
                if (!is_numeric($v)) { $errors[] = "{$name}: нужно число, а дано " . json_encode($v, JSON_UNESCAPED_UNICODE); continue; }
                $v = $p['type'] === 'int' ? (int)round((float)$v) : (float)$v;
                if (($p['min'] !== null && $v < (float)$p['min']) || ($p['max'] !== null && $v > (float)$p['max'])) {
                    $errors[] = "{$name} = {$v} вне пределов {$p['min']}…{$p['max']}";
                    continue;
                }
                $lit = $p['type'] === 'int' ? (string)$v : self::floatLit($v);
            } elseif ($p['type'] === 'color') {
                if (!self::isColor($v)) { $errors[] = "{$name}: цвет — три числа от 0 до 1"; continue; }
                $lit = '[' . implode(', ', array_map(fn($x) => self::floatLit((float)$x), $v)) . ']';
            } elseif ($p['type'] === 'colors') {
                if (!is_array($v) || $v === [] || array_filter($v, fn($c) => !self::isColor($c)) !== []) { $errors[] = "{$name}: список цветов по три числа от 0 до 1"; continue; }
                $lit = '[' . implode(', ', array_map(fn($c) => '[' . implode(', ', array_map(fn($x) => self::floatLit((float)$x), $c)) . ']', $v)) . ']';
            } elseif ($p['type'] === 'enum') {
                $choices = explode('|', $p['def']);
                if ($v === $p['def']) $v = $choices[0];
                if (!in_array($v, $choices, true)) { $errors[] = "{$name}: одно из " . implode(', ', $choices) . ', а дано ' . json_encode($v, JSON_UNESCAPED_UNICODE); continue; }
                $lit = $v;
            } else {
                $lit = trim((string)preg_replace('/["\\\n]+/u', ' ', (string)$v));
            }
            $vars['{{' . $name . '}}'] = $lit;
            $reasons[] = ['rule' => "param:{$name}", 'text' => "{$p['about_ru']} — {$lit} ({$src})"];
        }
        $plan = ['name' => $arch === 'game3d' ? 'race' : 'model', 'title' => trim((string)($spec['title'] ?? $params['title']['def'] ?? 'game')), 'langs' => ['javascript'], 'arch' => [$arch], 'store' => null, 'iface' => 'browser',
            'ops' => [], 'fields' => [], 'algos' => [], 'uses' => [], 'reasons' => $reasons, 'questions' => [], 'modules' => [], 'skills' => [], 'entities' => [],
            'entity' => null, 'esm' => true, 'static' => [], 'errors' => $errors, 'spec' => $spec];
        if ($errors !== []) return $plan;
        $ctx = ['vars' => $vars];
        $libs = ['js.web', 'js.webgl'];
        $plan['libs'] = $libs;
        $plan['externals'] = array_column($mem->rows("SELECT name FROM rc_code_lib_api WHERE lib IN ('js.web', 'js.webgl') AND kind IN ('global', 'fn', 'class')"), 'name');
        // Общие части 3D (graphics) — у любой графической архитектуры; свои части — после них.
        $parts = $mem->rows("SELECT * FROM rc_code_part WHERE arch = 'graphics' ORDER BY n");
        foreach ($mem->rows('SELECT * FROM rc_code_part WHERE arch = ? ORDER BY n', [$arch]) as $p) $parts[] = $p;
        foreach ($parts as $p) {
            $body = self::expand($p['body'], $ctx);
            if (str_contains($p['file'], '.')) { $plan['static'][$p['file']] = $body; continue; }
            if ($p['entity'] === 'c:test') {
                foreach ($plan['modules'] as &$m) if ($m['name'] === $p['file']) $m['tests'] .= ($m['tests'] === '' ? '' : "\n") . $body;
                unset($m);
                $plan['skills']["{$arch}.{$p['file']}"] = RitaCodeCheck::testTitles($body);
                continue;
            }
            $uses = [];
            foreach (preg_split('/\s+/', trim($p['needs'])) ?: [] as $need) {
                if ($need === '' || !str_contains($need, ':')) continue;
                [$mod, $syms] = explode(':', $need, 2);
                $uses[$mod] = explode(',', $syms);
            }
            $plan['modules'][] = ['name' => $p['file'], 'title' => $p['about_ru'], 'role' => $p['role'], 'entity' => $p['entity'], 'src' => $body, 'tests' => '',
                'uses' => $uses, 'docs' => [], 'items' => [], 'main' => false];
            $plan['entities'][] = $p['entity'];
        }
        $plan['static']['package.json'] = json_encode(['name' => 'rita-' . $plan['name'], 'private' => true, 'type' => 'module', 'description' => $plan['title']], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
        $plan['entities'] = array_values(array_unique($plan['entities']));
        return $plan;
    }

    private static function sqlTitles(string $sql): array
    {
        preg_match_all("/THEN 'ok — ([^']+)'/u", $sql, $m);
        return $m[1];
    }

    private static function isColor(mixed $c): bool
    {
        return is_array($c) && count($c) === 3 && array_filter($c, fn($x) => !is_numeric($x) || $x < 0 || $x > 1) === [];
    }

    private static function floatLit(float $v): string
    {
        $s = rtrim(rtrim(sprintf('%.4F', $v), '0'), '.');
        return str_contains($s, '.') ? $s : $s . '.0';
    }

    /** Условие правила: все признаки есть, «!признак» — нет; пусто — всегда. */
    public static function holds(string $cond, array $feat): bool
    {
        foreach (preg_split('/\s+/', trim($cond)) ?: [] as $c) {
            if ($c === '') continue;
            $neg = str_starts_with($c, '!');
            $has = !empty($feat[ltrim($c, '!')]);
            if ($neg === $has) return false;
        }
        return true;
    }

    private static function apply(RitaMemory $mem, string $d, array &$st, array $u): void
    {
        if ($d === 'stop') { $st['stop'] = true; return; }
        if (!preg_match('/^([a-z]+)(\+?=)?(.*)$/', $d, $m) || $m[2] === '') return;
        [$key, $val] = [$m[1], $m[3]];
        switch ($key) {
            case 'lang': $st['langs'] = [$val]; break;
            case 'arch': if (!in_array($val, $st['arch'], true)) $st['arch'][] = $val; break;
            case 'store': $st['store'] = $val; break;
            case 'iface': $st['iface'] = $val; break;
            case 'op': foreach (explode(',', $val) as $o) if (!in_array($o, $st['ops'], true)) $st['ops'][] = $o; break;
            case 'drop': $st['ops'] = array_values(array_diff($st['ops'], [$val])); break;
            case 'field':
                [$name, $type, $label] = array_pad(explode(':', $val, 3), 3, null);
                foreach ($st['fields'] as $f) if ($f['name'] === $name) return;
                $f = ['name' => $name, 'type' => $type ?? 'str', 'label' => $label ?? $name, 'known' => true];
                $type === 'str' ? array_unshift($st['fields'], $f) : $st['fields'][] = $f;
                break;
            case 'algo': if (!in_array($val, $st['algos'], true)) $st['algos'][] = $val; break;
            case 'uses': if (!in_array($val, $st['uses'], true)) $st['uses'][] = $val; break;
            case 'family':
                foreach ($u['families'] as $fam) {
                    foreach ($mem->rows('SELECT id FROM rc_code_algo WHERE kind = ? ORDER BY id', [$fam]) as $r) if (!in_array($r['id'], $st['algos'], true)) $st['algos'][] = $r['id'];
                }
                break;
        }
    }

    /** Места шаблона архитектуры «учёт записей» из понятого. */
    public static function recordsContext(array $entity, array $plan): array
    {
        $pascal = str_replace(' ', '', ucwords(str_replace('_', ' ', $entity['id'])));
        $fields = [];
        $text = []; $num = []; $flag = null; $key = null;
        foreach ($plan['fields'] as $f) {
            $n = $f['name']; $t = $f['type'];
            $item = [
                '{{name}}' => $n, '{{type}}' => $t, '{{label}}' => $f['label'],
                '{{default}}' => ['int' => '0', 'float' => '0.0', 'bool' => 'false'][$t] ?? '""',
                '{{parse}}' => ['int' => 'int(raw)', 'float' => 'float(raw)', 'bool' => 'parse_bool(raw)'][$t] ?? 'raw',
                '{{parse_arg}}' => strtr(['int' => 'int(raw)', 'float' => 'float(raw)', 'bool' => 'parse_bool(raw)'][$t] ?? 'raw',
                    ['raw' => 'pick(values, "' . $n . '", "' . (['int' => '0', 'float' => '0', 'bool' => 'нет'][$t] ?? '') . '")']),
                '{{show}}' => ['int' => "str(self.{$n})", 'float' => "str(self.{$n})", 'bool' => "yes_no(self.{$n})"][$t] ?? "self.{$n}",
                '{{sample1}}' => ['int' => '2001', 'float' => '10.5', 'bool' => 'false'][$t] ?? '"Альфа"',
                '{{sample2}}' => ['int' => '1999', 'float' => '3.25', 'bool' => 'false'][$t] ?? '"Бета"',
                '{{from_row}}' => ['int' => "int(r[\"{$n}\"])", 'float' => "float(r[\"{$n}\"])", 'bool' => "int(r[\"{$n}\"]) == 1"][$t] ?? "str(r[\"{$n}\"])",
                '{{db_value}}' => $t === 'bool' ? "bool_int(item.{$n})" : "item.{$n}",
                '{{sql_mysql}}' => ['int' => 'INT', 'float' => 'DOUBLE', 'bool' => 'TINYINT(1)'][$t] ?? 'VARCHAR(255)',
                '{{sql_sqlite}}' => ['int' => 'INTEGER', 'float' => 'REAL', 'bool' => 'INTEGER'][$t] ?? 'TEXT',
                '{{sql_default}}' => ['int' => '0', 'float' => '0', 'bool' => '0'][$t] ?? "''",
                '{{sql_sample1}}' => ['int' => '2001', 'float' => '10.5', 'bool' => '0'][$t] ?? "'Альфа'",
                '{{sql_sample2}}' => ['int' => '1999', 'float' => '3.25', 'bool' => '0'][$t] ?? "'Бета'",
            ];
            $fields[] = $item;
            if ($t === 'str') { $text[] = $item; $key ??= $f; }
            if ($t === 'int' || $t === 'float') $num[] = $item;
            if ($t === 'bool' && $flag === null) $flag = $f;
        }
        $key ??= $plan['fields'][0];
        $sortField = $plan['sort_field'] ?? ($num !== [] ? $num[0]['{{name}}'] : $key['name']);
        $sortType = 'str';
        foreach ($plan['fields'] as $f) if ($f['name'] === $sortField) $sortType = $f['type'];
        $label = $entity['label'];
        return [
            'vars' => [
                '{{Entity}}' => $pascal, '{{entity}}' => $entity['id'], '{{entities}}' => $entity['plural'], '{{label}}' => $label,
                '{{test_store}}' => $plan['store'] === 'sql' ? 'test-store.sqlite' : 'test-store.json', '{{title}}' => mb_strtoupper(mb_substr($entity['phrase'] ?? $label, 0, 1)) . mb_substr($entity['phrase'] ?? $label, 1), '{{store}}' => $plan['store'] === 'json' ? $entity['plural'] . '.json' : ($plan['store'] === 'sql' ? $entity['plural'] . '.sqlite' : ''),
                '{{key}}' => $key['name'], '{{key_label}}' => $key['label'], '{{key_sample}}' => '"Альфа"',
                '{{flag}}' => $flag['name'] ?? '', '{{flag_label}}' => $flag['label'] ?? '',
                '{{sort_field}}' => $sortField, '{{sort_first}}' => in_array($sortType, ['int', 'float'], true) ? '2' : '1',
            ],
            'lists' => ['fields' => $fields, 'text_fields' => $text, 'num_fields' => $num],
            'cond' => ['find' => in_array('find', $plan['ops'], true) && $text !== [], 'update' => in_array('update', $plan['ops'], true),
                'flag' => $flag !== null && in_array('flag', $plan['ops'], true), 'sort' => in_array('sort', $plan['ops'], true), 'json' => $plan['store'] === 'json'],
        ];
    }

    /** Заполнить шаблон: условные куски, повторы по спискам с разделителем, общие места. */
    public static function expand(string $tpl, array $ctx): string
    {
        $ctx += ['vars' => [], 'lists' => [], 'cond' => []];
        do {
            $before = $tpl;
            $tpl = (string)preg_replace_callback('/\{\{\?(\w+)\}\}(.*?)\{\{\/\1\}\}/s', fn($m) => !empty($ctx['cond'][$m[1]]) ? $m[2] : '', $tpl);
        } while ($tpl !== $before);
        $tpl = (string)preg_replace_callback('/\{\{#(\w+)\}\}(.*?)\{\{\/\1\}\}/s', function ($m) use ($ctx) {
            $items = $ctx['lists'][$m[1]] ?? [];
            $out = '';
            foreach ($items as $i => $item) {
                $piece = (string)preg_replace_callback('/\{\{sep:(.*?)\}\}/s', fn($s) => $i < count($items) - 1 ? $s[1] : '', $m[2]);
                $out .= strtr($piece, $item);
            }
            return $out;
        }, $tpl);
        return strtr($tpl, $ctx['vars']);
    }

    /** README проекта: что просили, как поняла, какие решения и почему, как запустить. */
    public static function readme(RitaMemory $mem, array $plan, string $lang): string
    {
        $L = $mem->row('SELECT * FROM rc_code_lang WHERE id = ?', [$lang]);
        $md = '# ' . ($plan['title'] !== '' ? $plan['title'] : $plan['name']) . "\n\n";
        $md .= "Проект написала Рита — думающая машина МИР — по описанию человека. Язык: {$L['title']}. Тот же проект в языке сущностей — папка `rita/`: из неё он строится на любом знакомом языке.\n\n";
        $md .= "## Решения и почему\n\n";
        foreach ($plan['reasons'] as $r) $md .= "- {$r['text']}\n";
        $md .= "\n## Модули\n\n| Модуль | Что делает |\n| --- | --- |\n";
        foreach ($plan['modules'] as $m) $md .= "| `src/{$m['name']}.{$L['ext']}` | {$m['title']}" . (($m['items'] ?? []) !== [] ? ' (' . implode(', ', $m['items']) . ')' : '') . " |\n";
        $hasMain = array_filter($plan['modules'], fn($m) => !empty($m['main'])) !== [];
        if ($plan['fields'] !== [] && $hasMain) {
            $md .= "\n## Поля записи\n\n";
            foreach ($plan['fields'] as $f) $md .= "- `{$f['name']}` — {$f['label']} ({$f['type']})\n";
        }
        $md .= "\n## Как проверить и запустить\n\n```bash\n{$L['test_cmd']}\n```\n";
        if ($hasMain) {
            $md .= "\n```bash\n" . strtr($L['run_cmd'], ['{main}' => 'main']) . "\n```\n\nБез команды программа покажет справку по командам.\n";
        }
        if ($plan['questions'] !== []) {
            $md .= "\n## Что уточнить\n\n";
            foreach ($plan['questions'] as $q) $md .= "- {$q}\n";
        }
        return $md;
    }
}
