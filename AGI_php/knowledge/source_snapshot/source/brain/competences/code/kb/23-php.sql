-- PHP 8: синтаксис конструкций языка сущностей, операции, типы, запретные имена.
-- Без обратной косой черты в данных: MySQL читает её в строках как экранирование.
REPLACE INTO rc_code_syntax (lang, construct, template) VALUES
  ('php', 'file_head', '<?php
declare(strict_types=1);'),
  ('php', 'test_head', '<?php
declare(strict_types=1);

function assert_eq(mixed $got, mixed $want): void
{
    if ($got != $want) throw new RuntimeException(''ожидалось '' . json_encode($want, JSON_UNESCAPED_UNICODE) . '', получено '' . json_encode($got, JSON_UNESCAPED_UNICODE));
}

function assert_true(mixed $got): void
{
    if (!$got) throw new RuntimeException(''ожидалось истинное'');
}'),
  ('php', 'test_file', '{module}_test'),
  ('php', 'use', 'require_once __DIR__ . ''/{module}.php'';'),
  ('php', 'use_test', 'require_once __DIR__ . ''/../src/{module}.php'';'),
  ('php', 'test_case', 'function {fn}(): void
{'),
  ('php', 'test_end', '}'),
  ('php', 'test_item', '{title} => ''{fn}'''),
  ('php', 'test_tail', '$tests = [{items}];
$failed = 0;
foreach ($tests as $title => $fn) {
    try {
        $fn();
        echo ''ok — '', $title, PHP_EOL;
    } catch (Throwable $e) {
        $failed++;
        echo ''СБОЙ — '', $title, '': '', $e->getMessage(), PHP_EOL;
    }
}
exit($failed > 0 ? 1 : 0);'),
  ('php', 'main_call', '{main}(array_slice($argv, 1));'),
  ('php', 'class', 'class {name}
{'),
  ('php', 'class_end', '}'),
  ('php', 'field', 'public {type}{sigil}{name} = {expr};'),
  ('php', 'field_bare', 'public {type}{sigil}{name};'),
  ('php', 'fn', 'function {name}({params}){ret}
{'),
  ('php', 'method', 'public function {name}({params}){ret}
{'),
  ('php', 'static', 'public static function {name}({params}){ret}
{'),
  ('php', 'ctor', 'public function __construct({params})
{'),
  ('php', 'end', '}'),
  ('php', 'param', '{type}{ref}{name}'),
  ('php', 'ref', '&'),
  ('php', 'ret', ': {type}'),
  ('php', 'doc', '/** {text} */'),
  ('php', 'pass', ''),
  ('php', 'if', 'if ({cond}) {'),
  ('php', 'elif', '} elseif ({cond}) {'),
  ('php', 'else', '} else {'),
  ('php', 'while', 'while ({cond}) {'),
  ('php', 'for_each', 'foreach ({iter} as {var}) {'),
  ('php', 'for_range', 'for ({var} = {from}; {var} < {to}; {var}++) {'),
  ('php', 'return', 'return {expr};'),
  ('php', 'return_void', 'return;'),
  ('php', 'break', 'break;'),
  ('php', 'continue', 'continue;'),
  ('php', 'throw', 'throw new RuntimeException({expr});'),
  ('php', 'assign', '{target} {op} {expr};'),
  ('php', 'declare', '{target} {op} {expr};'),
  ('php', 'concat_assign', '{target} .= {expr};'),
  ('php', 'expr', '{expr};'),
  ('php', 'true', 'true'),
  ('php', 'false', 'false'),
  ('php', 'nil', 'null'),
  ('php', 'list', '[{items}]'),
  ('php', 'map', '[{pairs}]'),
  ('php', 'map_empty', '[]'),
  ('php', 'pair', '{k} => {v}'),
  ('php', 'new', 'new {name}({args})'),
  ('php', 'str_single', '1');

REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('php', 'op', '||', '{1} || {2}', 10, 'bool', NULL, 0),
  ('php', 'op', '&&', '{1} && {2}', 20, 'bool', NULL, 0),
  ('php', 'op', 'not', '!{1}', 60, 'bool', NULL, 0),
  ('php', 'op', '==', '{1} == {2}', 30, 'bool', NULL, 0),
  ('php', 'op', '!=', '{1} != {2}', 30, 'bool', NULL, 0),
  ('php', 'op', '<', '{1} < {2}', 30, 'bool', NULL, 0),
  ('php', 'op', '<=', '{1} <= {2}', 30, 'bool', NULL, 0),
  ('php', 'op', '>', '{1} > {2}', 30, 'bool', NULL, 0),
  ('php', 'op', '>=', '{1} >= {2}', 30, 'bool', NULL, 0),
  ('php', 'op', 'is_nil', '{1} === null', 30, 'bool', NULL, 0),
  ('php', 'op', 'not_nil', '{1} !== null', 30, 'bool', NULL, 0),
  ('php', 'op', '<<', '{1} << {2}', 35, 'int', NULL, 0),
  ('php', 'op', '>>', '{1} >> {2}', 35, 'int', NULL, 0),
  ('php', 'op', '+', '{1} + {2}', 40, 'same', NULL, 0),
  ('php', 'op', '-', '{1} - {2}', 40, 'same', NULL, 0),
  ('php', 'op', 'concat', '{1} . {2}', 40, 'str', NULL, 0),
  ('php', 'op', 'list_concat', 'array_merge({1}, {2})', 100, 'same', NULL, 0),
  ('php', 'op', '*', '{1} * {2}', 50, 'same', NULL, 0),
  ('php', 'op', '/', '{1} / {2}', 50, 'float', NULL, 0),
  ('php', 'op', 'idiv', 'intdiv({1}, {2})', 100, 'int', NULL, 0),
  ('php', 'op', 'mod', '{1} % {2}', 50, 'int', NULL, 0),
  ('php', 'op', 'neg', '-{1}', 60, 'same', NULL, 0),

  ('php', 'any', 'len', '(is_string({0}) ? mb_strlen({0}) : count({0}))', 100, 'int', NULL, 0),
  ('php', 'list', 'len', 'count({0})', 100, 'int', NULL, 0),
  ('php', 'list', 'get', '{0}[{1}]', 100, 'elem', NULL, 0),
  ('php', 'list', 'at', '{0}[{1}]', 100, 'elem', NULL, 0),
  ('php', 'list', 'set', '{0}[{1}] = {2}', 0, 'void', NULL, 1),
  ('php', 'list', 'push', '{0}[] = {1}', 0, 'void', NULL, 1),
  ('php', 'list', 'pop', 'array_pop({0})', 100, 'elem', NULL, 0),
  ('php', 'list', 'shift', 'array_shift({0})', 100, 'elem', NULL, 0),
  ('php', 'list', 'remove', 'array_splice({0}, {1}, 1)[0]', 100, 'elem', NULL, 0),
  ('php', 'list', 'insert', 'array_splice({0}, {1}, 0, [{2}])', 100, 'void', NULL, 1),
  ('php', 'list', 'has', 'in_array({1}, {0}, true)', 100, 'bool', NULL, 0),
  ('php', 'list', 'index', '(array_search({1}, {0}, true) === false ? -1 : array_search({1}, {0}, true))', 100, 'int', NULL, 0),
  ('php', 'list', 'copy', '{0}', 100, 'same', NULL, 0),
  ('php', 'list', 'clear', '{0} = []', 0, 'void', NULL, 1),
  ('php', 'list', 'empty', 'count({0}) === 0', 30, 'bool', NULL, 0),
  ('php', 'list', 'slice', 'array_slice({0}, {1}, ({2}) - ({1}))', 100, 'same', NULL, 0),
  ('php', 'list', 'sort', 'sort({0})', 100, 'void', NULL, 1),
  ('php', 'list', 'sorted', '(function (array $a) { sort($a); return $a; })({0})', 100, 'same', NULL, 0),
  ('php', 'list', 'reverse', '{0} = array_reverse({0})', 0, 'void', NULL, 1),
  ('php', 'list', 'join', 'implode({1}, {0})', 100, 'str', NULL, 0),

  ('php', 'map', 'len', 'count({0})', 100, 'int', NULL, 0),
  ('php', 'map', 'get', '({0}[{1}] ?? null)', 100, 'val', NULL, 0),
  ('php', 'map', 'at', '{0}[{1}]', 100, 'val', NULL, 0),
  ('php', 'map', 'set', '{0}[{1}] = {2}', 0, 'void', NULL, 1),
  ('php', 'map', 'has', 'array_key_exists({1}, {0})', 100, 'bool', NULL, 0),
  ('php', 'any', 'has', '(is_array({0}) ? (array_is_list({0}) ? in_array({1}, {0}, true) : array_key_exists({1}, {0})) : str_contains((string)({0}), (string)({1})))', 100, 'bool', NULL, 0),
  -- Тип получателя не выведен (элемент нетипизированного списка): строка или список — решается во время работы (D-654m).
  ('php', 'any', 'index', '(is_string({0}) ? (mb_strpos({0}, {1}) === false ? -1 : mb_strpos({0}, {1})) : (array_search({1}, {0}, true) === false ? -1 : array_search({1}, {0}, true)))', 100, 'int', NULL, 0),
  ('php', 'any', 'slice', '(is_string({0}) ? mb_substr({0}, {1}, ({2}) - ({1})) : array_slice({0}, {1}, ({2}) - ({1})))', 100, 'same', NULL, 0),
  ('php', 'map', 'keys', 'array_keys({0})', 100, 'list<key>', NULL, 0),
  ('php', 'map', 'values', 'array_values({0})', 100, 'list<val>', NULL, 0),
  ('php', 'map', 'del', 'unset({0}[{1}])', 100, 'void', NULL, 1),
  ('php', 'map', 'copy', '{0}', 100, 'same', NULL, 0),
  ('php', 'map', 'empty', 'count({0}) === 0', 30, 'bool', NULL, 0),

  ('php', 'str', 'len', 'mb_strlen({0})', 100, 'int', NULL, 0),
  ('php', 'str', 'at', 'mb_substr({0}, {1}, 1)', 100, 'str', NULL, 0),
  ('php', 'str', 'has', 'str_contains({0}, {1})', 100, 'bool', NULL, 0),
  ('php', 'str', 'index', '(mb_strpos({0}, {1}) === false ? -1 : mb_strpos({0}, {1}))', 100, 'int', NULL, 0),
  ('php', 'str', 'slice', 'mb_substr({0}, {1}, ({2}) - ({1}))', 100, 'str', NULL, 0),
  ('php', 'str', 'upper', 'mb_strtoupper({0})', 100, 'str', NULL, 0),
  ('php', 'str', 'lower', 'mb_strtolower({0})', 100, 'str', NULL, 0),
  ('php', 'str', 'trim', 'trim({0})', 100, 'str', NULL, 0),
  ('php', 'str', 'split', 'explode({1}, {0})', 100, 'list<str>', NULL, 0),
  ('php', 'str', 'starts', 'str_starts_with({0}, {1})', 100, 'bool', NULL, 0),
  ('php', 'str', 'ends', 'str_ends_with({0}, {1})', 100, 'bool', NULL, 0),
  ('php', 'str', 'chars', 'mb_str_split({0})', 100, 'list<str>', NULL, 0),
  ('php', 'str', 'replace', 'str_replace({1}, {2}, {0})', 100, 'str', NULL, 0),

  ('php', 'fn', 'print', 'echo {1}, PHP_EOL', 0, 'void', NULL, 1),
  ('php', 'fn', 'str', 'strval({1})', 100, 'str', NULL, 0),
  ('php', 'fn', 'int', 'intval({1})', 100, 'int', NULL, 0),
  ('php', 'fn', 'float', 'floatval({1})', 100, 'float', NULL, 0),
  ('php', 'fn', 'abs', 'abs({1})', 100, 'same', NULL, 0),
  ('php', 'fn', 'min', 'min({1}, {2})', 100, 'same', NULL, 0),
  ('php', 'fn', 'max', 'max({1}, {2})', 100, 'same', NULL, 0),
  ('php', 'fn', 'floor', '(int)floor({1})', 60, 'int', NULL, 0),
  ('php', 'fn', 'sqrt', 'sqrt({1})', 100, 'float', NULL, 0),
  ('php', 'fn', 'round', '(int)round({1})', 60, 'int', NULL, 0),
  ('php', 'fn', 'sin', 'sin({1})', 100, 'float', NULL, 0),
  ('php', 'fn', 'cos', 'cos({1})', 100, 'float', NULL, 0),
  ('php', 'fn', 'tan', 'tan({1})', 100, 'float', NULL, 0),
  ('php', 'fn', 'atan2', 'atan2({1}, {2})', 100, 'float', NULL, 0),
  ('php', 'fn', 'pi', 'M_PI', 100, 'float', NULL, 0),
  ('php', 'fn', 'random', 'mt_rand() / mt_getrandmax()', 50, 'float', NULL, 0),
  ('php', 'fn', 'assert_eq', 'assert_eq({1}, {2})', 100, 'void', NULL, 1),
  ('php', 'fn', 'assert_true', 'assert_true({1})', 100, 'void', NULL, 1),
  ('php', 'fn', 'json_encode', 'json_encode({1}, JSON_UNESCAPED_UNICODE)', 100, 'str', NULL, 0),
  ('php', 'fn', 'json_decode', 'json_decode({1}, true)', 100, 'any', NULL, 0),
  ('php', 'fn', 'read_text', 'file_get_contents({1})', 100, 'str', NULL, 0),
  ('php', 'fn', 'write_text', 'file_put_contents({1}, {2})', 100, 'void', NULL, 1),
  ('php', 'fn', 'remove_file', 'unlink({1})', 100, 'void', NULL, 1),
  ('php', 'fn', 'file_exists', 'file_exists({1})', 100, 'bool', NULL, 0);

REPLACE INTO rc_code_type (lang, type, template) VALUES
  ('php', 'int', 'int'), ('php', 'float', 'float'), ('php', 'str', 'string'), ('php', 'bool', 'bool'),
  ('php', 'list', 'array'), ('php', 'map', 'array'), ('php', 'any', ''), ('php', 'void', 'void'),
  ('php', 'class', '{name}'), ('php', 'nullable', '?{t}'), ('php', 'any_inner', 'mixed'),
  ('php', 'decl_param', '{t} '), ('php', 'decl_ret', '{t}'), ('php', 'decl_field', '{t} ');

REPLACE INTO rc_code_reserved (lang, word, kind) VALUES
  ('php', 'abstract', 'keyword'), ('php', 'and', 'keyword'), ('php', 'array', 'keyword'), ('php', 'as', 'keyword'), ('php', 'break', 'keyword'), ('php', 'callable', 'keyword'), ('php', 'case', 'keyword'), ('php', 'catch', 'keyword'),
  ('php', 'class', 'keyword'), ('php', 'clone', 'keyword'), ('php', 'const', 'keyword'), ('php', 'continue', 'keyword'), ('php', 'declare', 'keyword'), ('php', 'default', 'keyword'), ('php', 'die', 'keyword'), ('php', 'do', 'keyword'),
  ('php', 'echo', 'keyword'), ('php', 'else', 'keyword'), ('php', 'elseif', 'keyword'), ('php', 'empty', 'keyword'), ('php', 'enum', 'keyword'), ('php', 'eval', 'keyword'), ('php', 'exit', 'keyword'), ('php', 'extends', 'keyword'),
  ('php', 'final', 'keyword'), ('php', 'fn', 'keyword'), ('php', 'for', 'keyword'), ('php', 'foreach', 'keyword'), ('php', 'function', 'keyword'), ('php', 'global', 'keyword'), ('php', 'goto', 'keyword'), ('php', 'if', 'keyword'),
  ('php', 'implements', 'keyword'), ('php', 'include', 'keyword'), ('php', 'instanceof', 'keyword'), ('php', 'interface', 'keyword'), ('php', 'isset', 'keyword'), ('php', 'list', 'keyword'), ('php', 'match', 'keyword'),
  ('php', 'namespace', 'keyword'), ('php', 'new', 'keyword'), ('php', 'or', 'keyword'), ('php', 'print', 'keyword'), ('php', 'private', 'keyword'), ('php', 'protected', 'keyword'), ('php', 'public', 'keyword'),
  ('php', 'readonly', 'keyword'), ('php', 'require', 'keyword'), ('php', 'return', 'keyword'), ('php', 'static', 'keyword'), ('php', 'switch', 'keyword'), ('php', 'throw', 'keyword'), ('php', 'trait', 'keyword'),
  ('php', 'try', 'keyword'), ('php', 'unset', 'keyword'), ('php', 'use', 'keyword'), ('php', 'var', 'keyword'), ('php', 'while', 'keyword'), ('php', 'xor', 'keyword'), ('php', 'yield', 'keyword'), ('php', 'this', 'keyword');
