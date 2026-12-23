-- Python: синтаксис конструкций языка сущностей, операции, типы, запретные имена.
REPLACE INTO rc_code_syntax (lang, construct, template) VALUES
  ('python', 'file_head', 'from __future__ import annotations'),
  ('python', 'test_head', 'from __future__ import annotations
import os
import sys
sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "src"))


def assert_eq(got, want):
    assert got == want, f"ожидалось {want!r}, получено {got!r}"


def assert_true(got):
    assert got, "ожидалось истинное"'),
  ('python', 'test_file', 'test_{module}'),
  ('python', 'use', 'from {module} import {names}'),
  ('python', 'use_test', 'from {module} import {names}'),
  ('python', 'test_case', 'def {fn}():'),
  ('python', 'test_item', '({title}, {fn})'),
  ('python', 'test_tail', 'TESTS = [{items}]

if __name__ == "__main__":
    failed = 0
    for title, fn in TESTS:
        try:
            fn()
            print("ok —", title)
        except Exception as e:
            failed += 1
            print("СБОЙ —", title, repr(e))
    raise SystemExit(1 if failed else 0)'),
  ('python', 'main_call', 'if __name__ == "__main__":
{indent}import sys
{indent}{main}(sys.argv[1:])'),
  ('python', 'class', 'class {name}:'),
  ('python', 'fn', 'def {name}({params}){ret}:'),
  ('python', 'method', 'def {name}(self{params_tail}){ret}:'),
  ('python', 'static', '@staticmethod
def {name}({params}){ret}:'),
  ('python', 'ctor', 'def __init__(self{params_tail}):'),
  ('python', 'param', '{name}{type}'),
  ('python', 'ret', ' -> {type}'),
  ('python', 'doc', '"""{text}"""'),
  ('python', 'pass', 'pass'),
  ('python', 'if', 'if {cond}:'),
  ('python', 'elif', 'elif {cond}:'),
  ('python', 'else', 'else:'),
  ('python', 'while', 'while {cond}:'),
  ('python', 'for_each', 'for {var} in {iter}:'),
  ('python', 'for_range', 'for {var} in range({from}, {to}):'),
  ('python', 'return', 'return {expr}'),
  ('python', 'return_void', 'return'),
  ('python', 'break', 'break'),
  ('python', 'continue', 'continue'),
  ('python', 'throw', 'raise ValueError({expr})'),
  ('python', 'assign', '{target} {op} {expr}'),
  ('python', 'declare', '{target} {op} {expr}'),
  ('python', 'expr', '{expr}'),
  ('python', 'true', 'True'),
  ('python', 'false', 'False'),
  ('python', 'nil', 'None'),
  ('python', 'list', '[{items}]'),
  ('python', 'map', '{{pairs}}'),
  ('python', 'map_empty', '{}'),
  ('python', 'pair', '{k}: {v}'),
  ('python', 'new', '{name}({args})');

REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('python', 'op', '||', '{1} or {2}', 10, 'bool', NULL, 0),
  ('python', 'op', '&&', '{1} and {2}', 20, 'bool', NULL, 0),
  ('python', 'op', 'not', 'not {1}', 25, 'bool', NULL, 0),
  ('python', 'op', '==', '{1} == {2}', 30, 'bool', NULL, 0),
  ('python', 'op', '!=', '{1} != {2}', 30, 'bool', NULL, 0),
  ('python', 'op', '<', '{1} < {2}', 30, 'bool', NULL, 0),
  ('python', 'op', '<=', '{1} <= {2}', 30, 'bool', NULL, 0),
  ('python', 'op', '>', '{1} > {2}', 30, 'bool', NULL, 0),
  ('python', 'op', '>=', '{1} >= {2}', 30, 'bool', NULL, 0),
  ('python', 'op', 'is_nil', '{1} is None', 30, 'bool', NULL, 0),
  ('python', 'op', 'not_nil', '{1} is not None', 30, 'bool', NULL, 0),
  ('python', 'op', '<<', '{1} << {2}', 35, 'int', NULL, 0),
  ('python', 'op', '>>', '{1} >> {2}', 35, 'int', NULL, 0),
  ('python', 'op', '+', '{1} + {2}', 40, 'same', NULL, 0),
  ('python', 'op', '-', '{1} - {2}', 40, 'same', NULL, 0),
  ('python', 'op', 'concat', '{1} + {2}', 40, 'str', NULL, 0),
  ('python', 'op', 'list_concat', '{1} + {2}', 40, 'same', NULL, 0),
  ('python', 'op', '*', '{1} * {2}', 50, 'same', NULL, 0),
  ('python', 'op', '/', '{1} / {2}', 50, 'float', NULL, 0),
  ('python', 'op', 'idiv', '{1} // {2}', 50, 'int', NULL, 0),
  ('python', 'op', 'mod', '{1} % {2}', 50, 'int', NULL, 0),
  ('python', 'op', 'neg', '-{1}', 60, 'same', NULL, 0),

  ('python', 'list', 'len', 'len({0})', 100, 'int', NULL, 0),
  ('python', 'list', 'get', '{0}[{1}]', 100, 'elem', NULL, 0),
  ('python', 'list', 'at', '{0}[{1}]', 100, 'elem', NULL, 0),
  ('python', 'list', 'set', '{0}[{1}] = {2}', 0, 'void', NULL, 1),
  ('python', 'list', 'push', '{0}.append({1})', 100, 'void', NULL, 1),
  ('python', 'list', 'pop', '{0}.pop()', 100, 'elem', NULL, 0),
  ('python', 'list', 'shift', '{0}.pop(0)', 100, 'elem', NULL, 0),
  ('python', 'list', 'remove', '{0}.pop({1})', 100, 'elem', NULL, 0),
  ('python', 'list', 'insert', '{0}.insert({1}, {2})', 100, 'void', NULL, 1),
  ('python', 'list', 'has', '{1} in {0}', 30, 'bool', NULL, 0),
  ('python', 'list', 'not_has', '{1} not in {0}', 30, 'bool', NULL, 0),
  ('python', 'list', 'index', '({0}.index({1}) if {1} in {0} else -1)', 100, 'int', NULL, 0),
  ('python', 'list', 'copy', 'list({0})', 100, 'same', NULL, 0),
  ('python', 'list', 'clear', '{0}.clear()', 100, 'void', NULL, 1),
  ('python', 'list', 'empty', 'len({0}) == 0', 30, 'bool', NULL, 0),
  ('python', 'list', 'slice', '{0}[{1}:{2}]', 100, 'same', NULL, 0),
  ('python', 'list', 'sort', '{0}.sort()', 100, 'void', NULL, 1),
  ('python', 'list', 'sorted', 'sorted({0})', 100, 'same', NULL, 0),
  ('python', 'list', 'reverse', '{0}.reverse()', 100, 'void', NULL, 1),
  ('python', 'list', 'join', '{1}.join({0})', 100, 'str', NULL, 0),

  ('python', 'map', 'len', 'len({0})', 100, 'int', NULL, 0),
  ('python', 'map', 'get', '{0}.get({1})', 100, 'val', NULL, 0),
  ('python', 'map', 'at', '{0}[{1}]', 100, 'val', NULL, 0),
  ('python', 'map', 'set', '{0}[{1}] = {2}', 0, 'void', NULL, 1),
  ('python', 'map', 'has', '{1} in {0}', 30, 'bool', NULL, 0),
  ('python', 'any', 'has', '{1} in {0}', 30, 'bool', NULL, 0),
  ('python', 'any', 'index', '({0}.find({1}) if isinstance({0}, str) else ({0}.index({1}) if {1} in {0} else -1))', 100, 'int', NULL, 0),
  ('python', 'any', 'slice', '{0}[{1}:{2}]', 100, 'same', NULL, 0),
  ('python', 'map', 'not_has', '{1} not in {0}', 30, 'bool', NULL, 0),
  ('python', 'map', 'keys', 'list({0}.keys())', 100, 'list<key>', NULL, 0),
  ('python', 'map', 'values', 'list({0}.values())', 100, 'list<val>', NULL, 0),
  ('python', 'map', 'del', 'del {0}[{1}]', 0, 'void', NULL, 1),
  ('python', 'map', 'copy', 'dict({0})', 100, 'same', NULL, 0),
  ('python', 'map', 'empty', 'len({0}) == 0', 30, 'bool', NULL, 0),

  ('python', 'str', 'len', 'len({0})', 100, 'int', NULL, 0),
  ('python', 'str', 'at', '{0}[{1}]', 100, 'str', NULL, 0),
  ('python', 'str', 'has', '{1} in {0}', 30, 'bool', NULL, 0),
  ('python', 'str', 'not_has', '{1} not in {0}', 30, 'bool', NULL, 0),
  ('python', 'str', 'index', '{0}.find({1})', 100, 'int', NULL, 0),
  ('python', 'str', 'slice', '{0}[{1}:{2}]', 100, 'str', NULL, 0),
  ('python', 'str', 'upper', '{0}.upper()', 100, 'str', NULL, 0),
  ('python', 'str', 'lower', '{0}.lower()', 100, 'str', NULL, 0),
  ('python', 'str', 'trim', '{0}.strip()', 100, 'str', NULL, 0),
  ('python', 'str', 'split', '{0}.split({1})', 100, 'list<str>', NULL, 0),
  ('python', 'str', 'starts', '{0}.startswith({1})', 100, 'bool', NULL, 0),
  ('python', 'str', 'ends', '{0}.endswith({1})', 100, 'bool', NULL, 0),
  ('python', 'str', 'chars', 'list({0})', 100, 'list<str>', NULL, 0),
  ('python', 'str', 'replace', '{0}.replace({1}, {2})', 100, 'str', NULL, 0),

  ('python', 'fn', 'print', 'print({1})', 100, 'void', NULL, 0),
  ('python', 'fn', 'str', 'str({1})', 100, 'str', NULL, 0),
  ('python', 'fn', 'int', 'int({1})', 100, 'int', NULL, 0),
  ('python', 'fn', 'float', 'float({1})', 100, 'float', NULL, 0),
  ('python', 'fn', 'abs', 'abs({1})', 100, 'same', NULL, 0),
  ('python', 'fn', 'min', 'min({1}, {2})', 100, 'same', NULL, 0),
  ('python', 'fn', 'max', 'max({1}, {2})', 100, 'same', NULL, 0),
  ('python', 'fn', 'floor', 'math.floor({1})', 100, 'int', 'import math', 0),
  ('python', 'fn', 'sqrt', 'math.sqrt({1})', 100, 'float', 'import math', 0),
  ('python', 'fn', 'round', 'round({1})', 100, 'int', NULL, 0),
  ('python', 'fn', 'sin', 'math.sin({1})', 100, 'float', 'import math', 0),
  ('python', 'fn', 'cos', 'math.cos({1})', 100, 'float', 'import math', 0),
  ('python', 'fn', 'tan', 'math.tan({1})', 100, 'float', 'import math', 0),
  ('python', 'fn', 'atan2', 'math.atan2({1}, {2})', 100, 'float', 'import math', 0),
  ('python', 'fn', 'pi', 'math.pi', 100, 'float', 'import math', 0),
  ('python', 'fn', 'random', 'random.random()', 100, 'float', 'import random', 0),
  ('python', 'fn', 'assert_eq', 'assert_eq({1}, {2})', 100, 'void', NULL, 1),
  ('python', 'fn', 'assert_true', 'assert_true({1})', 100, 'void', NULL, 1),
  ('python', 'fn', 'json_encode', 'json.dumps({1}, ensure_ascii=False)', 100, 'str', 'import json', 0),
  ('python', 'fn', 'json_decode', 'json.loads({1})', 100, 'any', 'import json', 0),
  ('python', 'fn', 'read_text', 'Path({1}).read_text(encoding="utf-8")', 100, 'str', 'from pathlib import Path', 0),
  ('python', 'fn', 'write_text', 'Path({1}).write_text({2}, encoding="utf-8")', 100, 'void', 'from pathlib import Path', 1),
  ('python', 'fn', 'remove_file', 'os.remove({1})', 100, 'void', 'import os', 1),
  ('python', 'fn', 'file_exists', 'Path({1}).exists()', 100, 'bool', 'from pathlib import Path', 0);

REPLACE INTO rc_code_type (lang, type, template) VALUES
  ('python', 'int', 'int'), ('python', 'float', 'float'), ('python', 'str', 'str'), ('python', 'bool', 'bool'),
  ('python', 'list', 'list[{0}]'), ('python', 'map', 'dict[{0}, {1}]'), ('python', 'any', ''), ('python', 'void', 'None'),
  ('python', 'class', '{name}'), ('python', 'nullable', '{t} | None'), ('python', 'any_inner', 'object'),
  ('python', 'decl_param', ': {t}'), ('python', 'decl_ret', '{t}'), ('python', 'decl_field', '');

REPLACE INTO rc_code_reserved (lang, word, kind) VALUES
  ('python', 'and', 'keyword'), ('python', 'as', 'keyword'), ('python', 'assert', 'keyword'), ('python', 'async', 'keyword'), ('python', 'await', 'keyword'), ('python', 'break', 'keyword'), ('python', 'class', 'keyword'),
  ('python', 'continue', 'keyword'), ('python', 'def', 'keyword'), ('python', 'del', 'keyword'), ('python', 'elif', 'keyword'), ('python', 'else', 'keyword'), ('python', 'except', 'keyword'), ('python', 'finally', 'keyword'),
  ('python', 'for', 'keyword'), ('python', 'from', 'keyword'), ('python', 'global', 'keyword'), ('python', 'if', 'keyword'), ('python', 'import', 'keyword'), ('python', 'in', 'keyword'), ('python', 'is', 'keyword'),
  ('python', 'lambda', 'keyword'), ('python', 'nonlocal', 'keyword'), ('python', 'not', 'keyword'), ('python', 'or', 'keyword'), ('python', 'pass', 'keyword'), ('python', 'raise', 'keyword'), ('python', 'return', 'keyword'),
  ('python', 'try', 'keyword'), ('python', 'while', 'keyword'), ('python', 'with', 'keyword'), ('python', 'yield', 'keyword'), ('python', 'None', 'keyword'), ('python', 'True', 'keyword'), ('python', 'False', 'keyword'),
  ('python', 'list', 'builtin'), ('python', 'dict', 'builtin'), ('python', 'str', 'builtin'), ('python', 'len', 'builtin'), ('python', 'id', 'builtin'), ('python', 'type', 'builtin'), ('python', 'min', 'builtin'),
  ('python', 'max', 'builtin'), ('python', 'sum', 'builtin'), ('python', 'map', 'builtin'), ('python', 'filter', 'builtin'), ('python', 'input', 'builtin'), ('python', 'print', 'builtin'), ('python', 'range', 'builtin'),
  ('python', 'object', 'builtin'), ('python', 'set', 'builtin'), ('python', 'all', 'builtin'), ('python', 'any', 'builtin'), ('python', 'iter', 'builtin'), ('python', 'next', 'builtin'), ('python', 'hash', 'builtin');
