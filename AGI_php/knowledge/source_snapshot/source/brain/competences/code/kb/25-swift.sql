-- Swift 5+: модули src/*.swift собираются вместе (swiftc), тест — main.swift своей сборки. Параметры функций постоянны —
-- изменяемый параметр переобъявляется var; целое рядом с дробным приводится Double(…); «/» — дробное деление;
-- необязательное значение класса разворачивается «!». Опора — src/RitaRuntime.swift. Тип any не записывается.
REPLACE INTO rc_code_lang (id, title, ext, block, indent, var_sigil, stmt_end, self_name, member, static_sep, declare, check_cmd, test_cmd, run_cmd, case_fn, case_var, note_ru) VALUES
  ('swift', 'Swift', 'swift', 'brace', '    ', '', '', 'self', '.', '.', 'var',
   'swiftc -parse {file}',
   'mkdir -p .build/mc; rc=0; for t in tests/*_test.swift; do n=$(basename "$t" .swift); mkdir -p ".build/$n"; cp "$t" ".build/$n/main.swift"; swiftc -module-cache-path .build/mc src/*.swift ".build/$n/main.swift" -o ".build/$n/run" && ".build/$n/run" || rc=1; done; exit $rc',
   '', 'camel', 'camel', 'Swift (swiftc): приложения Apple; строки — символы Unicode (кириллица считается верно).');

REPLACE INTO rc_code_syntax (lang, construct, template) VALUES
  ('swift', 'file_head', 'import Foundation'),
  ('swift', 'test_head', 'import Foundation

var ritaFailed = false

func assert_eq<T: Equatable>(_ got: T, _ want: T) {
    if got != want {
        ritaFailed = true
        print("  ожидалось " + String(describing: want) + ", получено " + String(describing: got))
    }
}

func assert_true(_ got: Bool) {
    if !got {
        ritaFailed = true
        print("  ожидалось истинное")
    }
}'),
  ('swift', 'test_file', '{module}_test'),
  ('swift', 'use', ''),
  ('swift', 'use_test', ''),
  ('swift', 'test_case', 'func {fn}() {'),
  ('swift', 'test_end', '}'),
  ('swift', 'test_item', '({title}, {fn})'),
  ('swift', 'test_tail', 'let tests: [(String, () -> Void)] = [{items}]
var failedCount = 0
for (title, fn) in tests {
    ritaFailed = false
    fn()
    if ritaFailed {
        failedCount += 1
        print("СБОЙ — " + title)
    } else {
        print("ok — " + title)
    }
}
exit(failedCount > 0 ? 1 : 0)'),
  ('swift', 'class', 'final class {name} {'),
  ('swift', 'class_end', '}'),
  ('swift', 'class_generic', 'final class {name}<{tparams}> {'),
  ('swift', 'tparam', '{t}: Equatable'),
  ('swift', 'field', 'var {name}: {type} = {expr}'),
  ('swift', 'field_bare', 'var {name}: {type}'),
  ('swift', 'fn', 'func {name}({params}){ret} {'),
  ('swift', 'method', 'func {name}({params}){ret} {'),
  ('swift', 'static', 'static func {name}({params}){ret} {'),
  ('swift', 'ctor', 'init({params}) {'),
  ('swift', 'end', '}'),
  ('swift', 'param', '_ {name}: {type}'),
  ('swift', 'ret', ' -> {type}'),
  ('swift', 'doc', '/// {text}'),
  ('swift', 'pass', ''),
  ('swift', 'param_rebind', 'var {name} = {name}'),
  ('swift', 'hoist_typed', 'var {name}: {type} = {zero}'),
  ('swift', 'if', 'if {cond} {'),
  ('swift', 'elif', '} else if {cond} {'),
  ('swift', 'else', '} else {'),
  ('swift', 'while', 'while {cond} {'),
  ('swift', 'for_each', 'for {var} in {iter} {'),
  ('swift', 'for_range', 'for {var} in stride(from: {from}, to: {to}, by: 1) {'),
  ('swift', 'return', 'return {expr}'),
  ('swift', 'return_void', 'return'),
  ('swift', 'break', 'break'),
  ('swift', 'continue', 'continue'),
  ('swift', 'throw', 'fatalError({expr})'),
  ('swift', 'assign', '{target} {op} {expr}'),
  ('swift', 'declare', 'var {target} {op} {expr}'),
  ('swift', 'expr', '{expr}'),
  ('swift', 'true', 'true'),
  ('swift', 'false', 'false'),
  ('swift', 'nil', 'nil'),
  ('swift', 'list', '[{items}]'),
  ('swift', 'list_empty_typed', '{type}()'),
  ('swift', 'map', '[{pairs}]'),
  ('swift', 'map_empty_typed', '{type}()'),
  ('swift', 'map_empty', '[:]'),
  ('swift', 'map_lvalue', '{0}[{1}]!'),
  ('swift', 'map_aug', '{0}[{1}, default: {zero}] {op} {2}'),
  ('swift', 'pair', '{k}: {v}'),
  ('swift', 'new', '{name}({args})'),
  ('swift', 'unwrap', '{x}!'),
  ('swift', 'to_float', 'Double({x})'),
  ('swift', 'any_unsupported', '1'),
  ('swift', 'runtime_file', 'RitaRuntime.swift'),
  ('swift', 'runtime', 'import Foundation

// Опора языка сущностей Риты для Swift: операции строки и списка, которых нет одним выражением.
func ritaAt(_ s: String, _ i: Int) -> String { return String(Array(s)[i]) }
func ritaSlice(_ s: String, _ a: Int, _ b: Int) -> String { return String(Array(s)[a..<b]) }
func ritaFind(_ s: String, _ x: String) -> Int {
    guard let r = s.range(of: x) else { return -1 }
    return s.distance(from: s.startIndex, to: r.lowerBound)
}
func ritaChars(_ s: String) -> [String] { return s.map { String($0) } }
func ritaInt(_ s: String) -> Int { return Int(s.trimmingCharacters(in: .whitespaces)) ?? 0 }
func ritaInt(_ x: Double) -> Int { return Int(x) }
func ritaInt(_ x: Int) -> Int { return x }
func ritaFloat(_ s: String) -> Double { return Double(s) ?? 0 }
func ritaFloat(_ x: Int) -> Double { return Double(x) }
func ritaFloat(_ x: Double) -> Double { return x }
func ritaIndex<T: Equatable>(_ a: [T], _ x: T) -> Int { return a.firstIndex(of: x) ?? -1 }
func ritaKeys<K: Comparable, V>(_ m: [K: V]) -> [K] { return m.keys.sorted() }
func ritaReadText(_ p: String) -> String { return (try? String(contentsOfFile: p, encoding: .utf8)) ?? "" }
func ritaWriteText(_ p: String, _ s: String) { try? s.write(toFile: p, atomically: true, encoding: .utf8) }
');

REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('swift', 'op', '||', '{1} || {2}', 10, 'bool', NULL, 0),
  ('swift', 'op', '&&', '{1} && {2}', 20, 'bool', NULL, 0),
  ('swift', 'op', 'not', '!{1}', 60, 'bool', NULL, 0),
  ('swift', 'op', '==', '{1} == {2}', 30, 'bool', NULL, 0),
  ('swift', 'op', '!=', '{1} != {2}', 30, 'bool', NULL, 0),
  ('swift', 'op', '<', '{1} < {2}', 30, 'bool', NULL, 0),
  ('swift', 'op', '<=', '{1} <= {2}', 30, 'bool', NULL, 0),
  ('swift', 'op', '>', '{1} > {2}', 30, 'bool', NULL, 0),
  ('swift', 'op', '>=', '{1} >= {2}', 30, 'bool', NULL, 0),
  ('swift', 'op', 'is_nil', '{1} == nil', 30, 'bool', NULL, 0),
  ('swift', 'op', 'not_nil', '{1} != nil', 30, 'bool', NULL, 0),
  ('swift', 'op', '<<', '{1} << {2}', 35, 'int', NULL, 0),
  ('swift', 'op', '>>', '{1} >> {2}', 35, 'int', NULL, 0),
  ('swift', 'op', '+', '{1} + {2}', 40, 'same', NULL, 0),
  ('swift', 'op', '-', '{1} - {2}', 40, 'same', NULL, 0),
  ('swift', 'op', 'concat', '{1} + {2}', 40, 'str', NULL, 0),
  ('swift', 'op', 'list_concat', '{1} + {2}', 40, 'same', NULL, 0),
  ('swift', 'op', '*', '{1} * {2}', 50, 'same', NULL, 0),
  ('swift', 'op', '/', '{1} / {2}', 50, 'float', NULL, 0),
  ('swift', 'op', 'idiv', '{1} / {2}', 50, 'int', NULL, 0),
  ('swift', 'op', 'mod', '{1} % {2}', 50, 'int', NULL, 0),
  ('swift', 'op', 'neg', '-{1}', 60, 'same', NULL, 0),

  ('swift', 'list', 'len', '{0}.count', 100, 'int', NULL, 0),
  ('swift', 'list', 'get', '{0}[{1}]', 100, 'elem', NULL, 0),
  ('swift', 'list', 'at', '{0}[{1}]', 100, 'elem', NULL, 0),
  ('swift', 'list', 'set', '{0}[{1}] = {2}', 0, 'void', NULL, 1),
  ('swift', 'list', 'push', '{0}.append({1})', 100, 'void', NULL, 1),
  ('swift', 'list', 'pop', '{0}.removeLast()', 100, 'elem', NULL, 0),
  ('swift', 'list', 'shift', '{0}.removeFirst()', 100, 'elem', NULL, 0),
  ('swift', 'list', 'remove', '{0}.remove(at: {1})', 100, 'elem', NULL, 0),
  ('swift', 'list', 'insert', '{0}.insert({2}, at: {1})', 100, 'void', NULL, 1),
  ('swift', 'list', 'has', '{0}.contains({1})', 100, 'bool', NULL, 0),
  ('swift', 'list', 'index', 'ritaIndex({0}, {1})', 100, 'int', NULL, 0),
  ('swift', 'list', 'copy', '{0}', 100, 'same', NULL, 0),
  ('swift', 'list', 'clear', '{0}.removeAll()', 100, 'void', NULL, 1),
  ('swift', 'list', 'empty', '{0}.isEmpty', 100, 'bool', NULL, 0),
  ('swift', 'list', 'slice', 'Array({0}[{1}..<{2}])', 100, 'same', NULL, 0),
  ('swift', 'list', 'sort', '{0}.sort()', 100, 'void', NULL, 1),
  ('swift', 'list', 'sorted', '{0}.sorted()', 100, 'same', NULL, 0),
  ('swift', 'list', 'reverse', '{0}.reverse()', 100, 'void', NULL, 1),
  ('swift', 'list', 'join', '{0}.joined(separator: {1})', 100, 'str', NULL, 0),

  ('swift', 'map', 'len', '{0}.count', 100, 'int', NULL, 0),
  ('swift', 'map', 'get', '{0}[{1}]', 100, 'val', NULL, 0),
  ('swift', 'map', 'at', '{0}[{1}]!', 100, 'val', NULL, 0),
  ('swift', 'map', 'set', '{0}[{1}] = {2}', 0, 'void', NULL, 1),
  ('swift', 'map', 'has', '({0}[{1}] != nil)', 100, 'bool', NULL, 0),
  ('swift', 'map', 'keys', 'ritaKeys({0})', 100, 'list<key>', NULL, 0),
  ('swift', 'map', 'values', 'Array({0}.values)', 100, 'list<val>', NULL, 0),
  ('swift', 'map', 'del', '{0}.removeValue(forKey: {1})', 100, 'void', NULL, 1),
  ('swift', 'map', 'copy', '{0}', 100, 'same', NULL, 0),
  ('swift', 'map', 'empty', '{0}.isEmpty', 100, 'bool', NULL, 0),

  ('swift', 'str', 'len', '{0}.count', 100, 'int', NULL, 0),
  ('swift', 'str', 'at', 'ritaAt({0}, {1})', 100, 'str', NULL, 0),
  ('swift', 'str', 'has', '{0}.contains({1})', 100, 'bool', NULL, 0),
  ('swift', 'str', 'index', 'ritaFind({0}, {1})', 100, 'int', NULL, 0),
  ('swift', 'str', 'slice', 'ritaSlice({0}, {1}, {2})', 100, 'str', NULL, 0),
  ('swift', 'str', 'upper', '{0}.uppercased()', 100, 'str', NULL, 0),
  ('swift', 'str', 'lower', '{0}.lowercased()', 100, 'str', NULL, 0),
  ('swift', 'str', 'trim', '{0}.trimmingCharacters(in: .whitespaces)', 100, 'str', NULL, 0),
  ('swift', 'str', 'split', '{0}.components(separatedBy: {1})', 100, 'list<str>', NULL, 0),
  ('swift', 'str', 'starts', '{0}.hasPrefix({1})', 100, 'bool', NULL, 0),
  ('swift', 'str', 'ends', '{0}.hasSuffix({1})', 100, 'bool', NULL, 0),
  ('swift', 'str', 'chars', 'ritaChars({0})', 100, 'list<str>', NULL, 0),
  ('swift', 'str', 'replace', '{0}.replacingOccurrences(of: {1}, with: {2})', 100, 'str', NULL, 0),

  ('swift', 'fn', 'print', 'print({1})', 100, 'void', NULL, 0),
  ('swift', 'fn', 'str', 'String(describing: {1})', 100, 'str', NULL, 0),
  ('swift', 'fn', 'int', 'ritaInt({1})', 100, 'int', NULL, 0),
  ('swift', 'fn', 'float', 'ritaFloat({1})', 100, 'float', NULL, 0),
  ('swift', 'fn', 'abs', 'abs({1})', 100, 'same', NULL, 0),
  ('swift', 'fn', 'min', 'min({1}, {2})', 100, 'same', NULL, 0),
  ('swift', 'fn', 'max', 'max({1}, {2})', 100, 'same', NULL, 0),
  ('swift', 'fn', 'floor', 'Int(({1}).rounded(.down))', 100, 'int', NULL, 0),
  ('swift', 'fn', 'sqrt', 'sqrt({1})', 100, 'float', NULL, 0),
  ('swift', 'fn', 'round', 'Int(({1}).rounded())', 100, 'int', NULL, 0),
  ('swift', 'fn', 'sin', 'sin({1})', 100, 'float', NULL, 0),
  ('swift', 'fn', 'cos', 'cos({1})', 100, 'float', NULL, 0),
  ('swift', 'fn', 'tan', 'tan({1})', 100, 'float', NULL, 0),
  ('swift', 'fn', 'atan2', 'atan2({1}, {2})', 100, 'float', NULL, 0),
  ('swift', 'fn', 'pi', 'Double.pi', 100, 'float', NULL, 0),
  ('swift', 'fn', 'random', 'Double.random(in: 0..<1)', 100, 'float', NULL, 0),
  ('swift', 'fn', 'assert_eq', 'assert_eq({1}, {2})', 100, 'void', NULL, 1),
  ('swift', 'fn', 'assert_true', 'assert_true({1})', 100, 'void', NULL, 1),
  ('swift', 'fn', 'read_text', 'ritaReadText({1})', 100, 'str', NULL, 0),
  ('swift', 'fn', 'write_text', 'ritaWriteText({1}, {2})', 100, 'void', NULL, 1),
  ('swift', 'fn', 'file_exists', 'FileManager.default.fileExists(atPath: {1})', 100, 'bool', NULL, 0),
  ('swift', 'fn', 'remove_file', 'try? FileManager.default.removeItem(atPath: {1})', 0, 'void', NULL, 1);

REPLACE INTO rc_code_type (lang, type, template) VALUES
  ('swift', 'int', 'Int'), ('swift', 'float', 'Double'), ('swift', 'str', 'String'), ('swift', 'bool', 'Bool'),
  ('swift', 'list', '[{0}]'), ('swift', 'map', '[{0}: {1}]'), ('swift', 'any', ''), ('swift', 'void', 'Void'),
  ('swift', 'class', '{name}'), ('swift', 'nullable', '{t}?'), ('swift', 'any_inner', 'Any'),
  ('swift', 'decl_param', '{t}'), ('swift', 'decl_ret', '{t}'), ('swift', 'decl_field', '{t}'), ('swift', 'decl_local', '{t}');

REPLACE INTO rc_code_reserved (lang, word, kind) VALUES
  ('swift', 'as', 'keyword'), ('swift', 'break', 'keyword'), ('swift', 'case', 'keyword'), ('swift', 'catch', 'keyword'), ('swift', 'class', 'keyword'),
  ('swift', 'continue', 'keyword'), ('swift', 'default', 'keyword'), ('swift', 'defer', 'keyword'), ('swift', 'do', 'keyword'), ('swift', 'else', 'keyword'),
  ('swift', 'enum', 'keyword'), ('swift', 'extension', 'keyword'), ('swift', 'false', 'keyword'), ('swift', 'for', 'keyword'), ('swift', 'func', 'keyword'),
  ('swift', 'guard', 'keyword'), ('swift', 'if', 'keyword'), ('swift', 'import', 'keyword'), ('swift', 'in', 'keyword'), ('swift', 'init', 'keyword'),
  ('swift', 'inout', 'keyword'), ('swift', 'internal', 'keyword'), ('swift', 'is', 'keyword'), ('swift', 'let', 'keyword'), ('swift', 'nil', 'keyword'),
  ('swift', 'operator', 'keyword'), ('swift', 'private', 'keyword'), ('swift', 'protocol', 'keyword'), ('swift', 'public', 'keyword'), ('swift', 'repeat', 'keyword'),
  ('swift', 'return', 'keyword'), ('swift', 'self', 'keyword'), ('swift', 'static', 'keyword'), ('swift', 'struct', 'keyword'), ('swift', 'super', 'keyword'),
  ('swift', 'switch', 'keyword'), ('swift', 'throw', 'keyword'), ('swift', 'throws', 'keyword'), ('swift', 'true', 'keyword'), ('swift', 'try', 'keyword'),
  ('swift', 'var', 'keyword'), ('swift', 'where', 'keyword'), ('swift', 'while', 'keyword'), ('swift', 'Type', 'keyword'),
  ('swift', 'min', 'builtin'), ('swift', 'max', 'builtin'), ('swift', 'abs', 'builtin'), ('swift', 'print', 'builtin');
