-- C++17: модуль — заголовок src/<модуль>.hpp (функции inline), объекты — std::shared_ptr, опора — src/rita_runtime.hpp.
-- Тип any не записывается (нужен шаблон) — такие сущности навык честно отмечает как незаписанные. Строки — байты UTF-8,
-- поэтому длина, символ по номеру, срез и регистр идут через опору по символам (картина: c:encoding).
REPLACE INTO rc_code_lang (id, title, ext, block, indent, var_sigil, stmt_end, self_name, member, static_sep, declare, check_cmd, test_cmd, run_cmd, case_fn, case_var, note_ru) VALUES
  ('cpp', 'C++', 'hpp', 'brace', '    ', '', ';', 'this', '.', '::', 'auto',
   'c++ -std=c++17 -fsyntax-only -Isrc -x c++ {file}',
   'mkdir -p .build; rc=0; for t in tests/*_test.hpp; do n=$(basename "$t" .hpp); cp "$t" ".build/$n.cpp"; c++ -std=c++17 -O1 -Isrc ".build/$n.cpp" -o ".build/$n" && ".build/$n" || rc=1; done; exit $rc',
   '', 'snake', 'snake', 'C++17, clang или g++; заголовки inline; объекты через std::make_shared; строки — std::string и литералы "…"s.');

REPLACE INTO rc_code_syntax (lang, construct, template) VALUES
  ('cpp', 'file_head', '#pragma once
#include "rita_runtime.hpp"'),
  ('cpp', 'test_head', '#include "rita_runtime.hpp"

template <class A, class B> void assert_eq(const A& got, const B& want)
{
    if (!(got == want)) throw std::runtime_error("ожидалось " + rita::str(want) + ", получено " + rita::str(got));
}

inline void assert_true(bool got)
{
    if (!got) throw std::runtime_error("ожидалось истинное");
}'),
  ('cpp', 'test_file', '{module}_test'),
  ('cpp', 'use', '#include "{module}.hpp"'),
  ('cpp', 'use_test', '#include "{module}.hpp"'),
  ('cpp', 'test_case', 'void {fn}() {'),
  ('cpp', 'test_end', '}'),
  ('cpp', 'test_item', '{{title}, {fn}}'),
  ('cpp', 'test_tail', 'int main()
{
    struct Case { std::string title; void (*fn)(); };
    std::vector<Case> tests = {{items}};
    int failed = 0;
    for (const auto& t : tests) {
        try {
            t.fn();
            std::cout << "ok — " << t.title << std::endl;
        } catch (const std::exception& e) {
            failed++;
            std::cout << "СБОЙ — " << t.title << ": " << e.what() << std::endl;
        }
    }
    return failed > 0 ? 1 : 0;
}'),
  ('cpp', 'class', 'class {name} {
public:'),
  ('cpp', 'class_end', '};'),
  ('cpp', 'class_generic', 'template <{tparams}>
class {name} {
public:'),
  ('cpp', 'tparam', 'class {t}'),
  ('cpp', 'field', '{type}{name} = {expr};'),
  ('cpp', 'field_bare', '{type}{name}{};'),
  ('cpp', 'fn', 'inline {ret} {name}({params}) {'),
  ('cpp', 'method', '{ret} {name}({params}) {'),
  ('cpp', 'static', 'static {ret} {name}({params}) {'),
  ('cpp', 'ctor', '{name}({params}) {'),
  ('cpp', 'end', '}'),
  ('cpp', 'proto', '{head};'),
  ('cpp', 'param', '{type}{ref} {name}'),
  ('cpp', 'ref', '&'),
  ('cpp', 'ret', '{type}'),
  ('cpp', 'ret_void', 'void'),
  ('cpp', 'doc', '/** {text} */'),
  ('cpp', 'pass', ''),
  ('cpp', 'hoist_typed', '{type} {name} = {zero};'),
  ('cpp', 'if', 'if ({cond}) {'),
  ('cpp', 'elif', '} else if ({cond}) {'),
  ('cpp', 'else', '} else {'),
  ('cpp', 'while', 'while ({cond}) {'),
  ('cpp', 'for_each', 'for (const auto& {var} : {iter}) {'),
  ('cpp', 'for_each_mut', 'for (auto {var} : {iter}) {'),
  ('cpp', 'for_range', 'for (int {var} = {from}; {var} < {to}; {var}++) {'),
  ('cpp', 'return', 'return {expr};'),
  ('cpp', 'return_void', 'return;'),
  ('cpp', 'break', 'break;'),
  ('cpp', 'continue', 'continue;'),
  ('cpp', 'throw', 'throw std::runtime_error({expr});'),
  ('cpp', 'assign', '{target} {op} {expr};'),
  ('cpp', 'declare', 'auto {target} {op} {expr};'),
  ('cpp', 'expr', '{expr};'),
  ('cpp', 'true', 'true'),
  ('cpp', 'false', 'false'),
  ('cpp', 'nil', 'nullptr'),
  ('cpp', 'list', '{{items}}'),
  ('cpp', 'list_typed', '{type}{{items}}'),
  ('cpp', 'list_empty_typed', '{type}{}'),
  ('cpp', 'map', '{{pairs}}'),
  ('cpp', 'map_typed', '{type}{{pairs}}'),
  ('cpp', 'map_empty_typed', '{type}{}'),
  ('cpp', 'map_empty', '{}'),
  ('cpp', 'pair', '{{k}, {v}}'),
  ('cpp', 'new', '{name}({args})'),
  ('cpp', 'new_class', 'std::make_shared<{name}>({args})'),
  ('cpp', 'member_obj', '->'),
  ('cpp', 'str_suffix', 's'),
  ('cpp', 'any_unsupported', '1'),
  ('cpp', 'runtime_file', 'rita_runtime.hpp'),
  ('cpp', 'runtime', '#pragma once
// Опора языка сущностей Риты для C++: операции списка, таблицы и строки, которых нет одной строкой в стандартной
// библиотеке. Строки — байты UTF-8: регистр меняется только у латиницы.
#include <algorithm>
#include <cctype>
#include <cmath>
#include <cstdio>
#include <fstream>
#include <iostream>
#include <map>
#include <memory>
#include <random>
#include <sstream>
#include <stdexcept>
#include <string>
#include <vector>

using namespace std::string_literals;

namespace rita {

template <class T> T pop(std::vector<T>& v) { if (v.empty()) throw std::runtime_error("пустой список"); T x = v.back(); v.pop_back(); return x; }
template <class T> T shift(std::vector<T>& v) { if (v.empty()) throw std::runtime_error("пустой список"); T x = v.front(); v.erase(v.begin()); return x; }
template <class T> T remove_at(std::vector<T>& v, int i) { T x = v.at(i); v.erase(v.begin() + i); return x; }
template <class T, class U> bool has(const std::vector<T>& v, const U& x) { return std::find(v.begin(), v.end(), x) != v.end(); }
template <class T, class U> int index_of(const std::vector<T>& v, const U& x) { auto it = std::find(v.begin(), v.end(), x); return it == v.end() ? -1 : static_cast<int>(it - v.begin()); }
template <class T> std::vector<T> slice(const std::vector<T>& v, int a, int b) { return std::vector<T>(v.begin() + a, v.begin() + b); }
template <class T> std::vector<T> concat(std::vector<T> a, const std::vector<T>& b) { a.insert(a.end(), b.begin(), b.end()); return a; }
template <class K, class V> std::vector<K> keys(const std::map<K, V>& m) { std::vector<K> out; for (const auto& kv : m) out.push_back(kv.first); return out; }
template <class K, class V> std::vector<V> values(const std::map<K, V>& m) { std::vector<V> out; for (const auto& kv : m) out.push_back(kv.second); return out; }

inline std::string str(const std::string& s) { return s; }
inline std::string str(const char* s) { return s; }
inline std::string str(bool b) { return b ? "true" : "false"; }
template <class T> std::string str(const T& x);
template <class T> std::string str(const std::vector<T>& v);
template <class K, class V> std::string str(const std::map<K, V>& m);
template <class T> std::string str(const std::shared_ptr<T>& p) { return p ? "объект" : "null"; }
template <class T> std::string str(const std::vector<T>& v) { std::string s = "["; for (size_t i = 0; i < v.size(); i++) s += (i ? ", " : "") + str(v[i]); return s + "]"; }
template <class K, class V> std::string str(const std::map<K, V>& m) { std::string s = "{"; bool first = true; for (const auto& kv : m) { s += (first ? "" : ", ") + str(kv.first) + ": " + str(kv.second); first = false; } return s + "}"; }
template <class T> std::string str(const T& x) { std::ostringstream o; o << x; return o.str(); }

// Символы UTF-8: строка C++ — байты, буква кириллицы — два байта. Длина, номер, срез, регистр — по символам.
inline std::vector<std::string> chars(const std::string& s)
{
    std::vector<std::string> out;
    for (size_t i = 0; i < s.size();) {
        unsigned char c = static_cast<unsigned char>(s[i]);
        size_t n = c < 0x80 ? 1 : (c >> 5) == 0x6 ? 2 : (c >> 4) == 0xE ? 3 : 4;
        out.push_back(s.substr(i, n));
        i += n;
    }
    return out;
}
inline int len(const std::string& s) { return static_cast<int>(chars(s).size()); }
inline std::string at(const std::string& s, int i) { return chars(s).at(i); }
inline std::string substr(const std::string& s, int a, int b) { auto c = chars(s); std::string out; for (int i = a; i < b && i < static_cast<int>(c.size()); i++) out += c[i]; return out; }
inline unsigned decode(const std::string& ch)
{
    unsigned char c = static_cast<unsigned char>(ch[0]);
    if (ch.size() == 1) return c;
    if (ch.size() == 2) return ((c & 0x1F) << 6) | (static_cast<unsigned char>(ch[1]) & 0x3F);
    if (ch.size() == 3) return ((c & 0x0F) << 12) | ((static_cast<unsigned char>(ch[1]) & 0x3F) << 6) | (static_cast<unsigned char>(ch[2]) & 0x3F);
    return ((c & 0x07) << 18) | ((static_cast<unsigned char>(ch[1]) & 0x3F) << 12) | ((static_cast<unsigned char>(ch[2]) & 0x3F) << 6) | (static_cast<unsigned char>(ch[3]) & 0x3F);
}
inline std::string encode(unsigned cp)
{
    std::string s;
    if (cp < 0x80) s += static_cast<char>(cp);
    else if (cp < 0x800) { s += static_cast<char>(0xC0 | (cp >> 6)); s += static_cast<char>(0x80 | (cp & 0x3F)); }
    else if (cp < 0x10000) { s += static_cast<char>(0xE0 | (cp >> 12)); s += static_cast<char>(0x80 | ((cp >> 6) & 0x3F)); s += static_cast<char>(0x80 | (cp & 0x3F)); }
    else { s += static_cast<char>(0xF0 | (cp >> 18)); s += static_cast<char>(0x80 | ((cp >> 12) & 0x3F)); s += static_cast<char>(0x80 | ((cp >> 6) & 0x3F)); s += static_cast<char>(0x80 | (cp & 0x3F)); }
    return s;
}
// Регистр: латиница, кириллица А–Я и Ё.
inline unsigned lower_cp(unsigned c) { return (c >= 0x41 && c <= 0x5A) || (c >= 0x410 && c <= 0x42F) ? c + 32 : c == 0x401 ? 0x451 : c; }
inline unsigned upper_cp(unsigned c) { return (c >= 0x61 && c <= 0x7A) || (c >= 0x430 && c <= 0x44F) ? c - 32 : c == 0x451 ? 0x401 : c; }
inline std::string lower(const std::string& s) { std::string out; for (const auto& ch : chars(s)) out += encode(lower_cp(decode(ch))); return out; }
inline std::string upper(const std::string& s) { std::string out; for (const auto& ch : chars(s)) out += encode(upper_cp(decode(ch))); return out; }
inline std::string trim(const std::string& s)
{
    size_t a = 0, b = s.size();
    while (a < b && std::isspace(static_cast<unsigned char>(s[a]))) a++;
    while (b > a && std::isspace(static_cast<unsigned char>(s[b - 1]))) b--;
    return s.substr(a, b - a);
}
inline std::vector<std::string> split(const std::string& s, const std::string& sep)
{
    std::vector<std::string> out;
    size_t from = 0, at;
    while ((at = s.find(sep, from)) != std::string::npos) { out.push_back(s.substr(from, at - from)); from = at + sep.size(); }
    out.push_back(s.substr(from));
    return out;
}
inline std::string join(const std::vector<std::string>& v, const std::string& sep) { std::string s; for (size_t i = 0; i < v.size(); i++) s += (i ? sep : "") + v[i]; return s; }
inline int find(const std::string& s, const std::string& x) { size_t at = s.find(x); return at == std::string::npos ? -1 : static_cast<int>(at); }
inline bool starts(const std::string& s, const std::string& x) { return s.rfind(x, 0) == 0; }
inline bool ends(const std::string& s, const std::string& x) { return s.size() >= x.size() && s.compare(s.size() - x.size(), x.size(), x) == 0; }
inline std::string replace(std::string s, const std::string& a, const std::string& b) { size_t at = 0; while ((at = s.find(a, at)) != std::string::npos) { s.replace(at, a.size(), b); at += b.size(); } return s; }

inline int to_int(const std::string& s) { return std::stoi(s); }
inline int to_int(double x) { return static_cast<int>(x); }
inline int to_int(int x) { return x; }
inline double to_float(const std::string& s) { return std::stod(s); }
inline double to_float(double x) { return x; }
inline double random() { static std::mt19937 g(42); return std::uniform_real_distribution<double>(0.0, 1.0)(g); }

inline std::string read_text(const std::string& p) { std::ifstream f(p); std::stringstream b; b << f.rdbuf(); return b.str(); }
inline void write_text(const std::string& p, const std::string& s) { std::ofstream f(p); f << s; }
inline bool file_exists(const std::string& p) { std::ifstream f(p); return f.good(); }
inline void remove_file(const std::string& p) { std::remove(p.c_str()); }

}  // namespace rita');

REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('cpp', 'op', '||', '{1} || {2}', 10, 'bool', NULL, 0),
  ('cpp', 'op', '&&', '{1} && {2}', 20, 'bool', NULL, 0),
  ('cpp', 'op', 'not', '!{1}', 60, 'bool', NULL, 0),
  ('cpp', 'op', '==', '{1} == {2}', 30, 'bool', NULL, 0),
  ('cpp', 'op', '!=', '{1} != {2}', 30, 'bool', NULL, 0),
  ('cpp', 'op', '<', '{1} < {2}', 30, 'bool', NULL, 0),
  ('cpp', 'op', '<=', '{1} <= {2}', 30, 'bool', NULL, 0),
  ('cpp', 'op', '>', '{1} > {2}', 30, 'bool', NULL, 0),
  ('cpp', 'op', '>=', '{1} >= {2}', 30, 'bool', NULL, 0),
  ('cpp', 'op', 'is_nil', '{1} == nullptr', 30, 'bool', NULL, 0),
  ('cpp', 'op', 'not_nil', '{1} != nullptr', 30, 'bool', NULL, 0),
  ('cpp', 'op', '<<', '{1} << {2}', 35, 'int', NULL, 0),
  ('cpp', 'op', '>>', '{1} >> {2}', 35, 'int', NULL, 0),
  ('cpp', 'op', '+', '{1} + {2}', 40, 'same', NULL, 0),
  ('cpp', 'op', '-', '{1} - {2}', 40, 'same', NULL, 0),
  ('cpp', 'op', 'concat', '{1} + {2}', 40, 'str', NULL, 0),
  ('cpp', 'op', 'list_concat', 'rita::concat({1}, {2})', 100, 'same', NULL, 0),
  ('cpp', 'op', '*', '{1} * {2}', 50, 'same', NULL, 0),
  ('cpp', 'op', '/', 'static_cast<double>({1}) / {2}', 50, 'float', NULL, 0),
  ('cpp', 'op', 'idiv', '{1} / {2}', 50, 'int', NULL, 0),
  ('cpp', 'op', 'mod', '{1} % {2}', 50, 'int', NULL, 0),
  ('cpp', 'op', 'neg', '-{1}', 60, 'same', NULL, 0),

  ('cpp', 'list', 'len', 'static_cast<int>({0}.size())', 100, 'int', NULL, 0),
  ('cpp', 'list', 'get', '{0}[{1}]', 100, 'elem', NULL, 0),
  ('cpp', 'list', 'at', '{0}[{1}]', 100, 'elem', NULL, 0),
  ('cpp', 'list', 'set', '{0}[{1}] = {2}', 0, 'void', NULL, 1),
  ('cpp', 'list', 'push', '{0}.push_back({1})', 100, 'void', NULL, 1),
  ('cpp', 'list', 'pop', 'rita::pop({0})', 100, 'elem', NULL, 0),
  ('cpp', 'list', 'shift', 'rita::shift({0})', 100, 'elem', NULL, 0),
  ('cpp', 'list', 'remove', 'rita::remove_at({0}, {1})', 100, 'elem', NULL, 0),
  ('cpp', 'list', 'insert', '{0}.insert({0}.begin() + {1}, {2})', 100, 'void', NULL, 1),
  ('cpp', 'list', 'has', 'rita::has({0}, {1})', 100, 'bool', NULL, 0),
  ('cpp', 'list', 'index', 'rita::index_of({0}, {1})', 100, 'int', NULL, 0),
  ('cpp', 'list', 'copy', '{0}', 100, 'same', NULL, 0),
  ('cpp', 'list', 'clear', '{0}.clear()', 100, 'void', NULL, 1),
  ('cpp', 'list', 'empty', '{0}.empty()', 100, 'bool', NULL, 0),
  ('cpp', 'list', 'slice', 'rita::slice({0}, {1}, {2})', 100, 'same', NULL, 0),
  ('cpp', 'list', 'sort', 'std::sort({0}.begin(), {0}.end())', 100, 'void', NULL, 1),
  ('cpp', 'list', 'sorted', '[](auto a) { std::sort(a.begin(), a.end()); return a; }({0})', 100, 'same', NULL, 0),
  ('cpp', 'list', 'reverse', 'std::reverse({0}.begin(), {0}.end())', 100, 'void', NULL, 1),
  ('cpp', 'list', 'join', 'rita::join({0}, {1})', 100, 'str', NULL, 0),

  ('cpp', 'map', 'len', 'static_cast<int>({0}.size())', 100, 'int', NULL, 0),
  ('cpp', 'map', 'get', '{0}.at({1})', 100, 'val', NULL, 0),
  ('cpp', 'map', 'at', '{0}.at({1})', 100, 'val', NULL, 0),
  ('cpp', 'map', 'set', '{0}[{1}] = {2}', 0, 'void', NULL, 1),
  ('cpp', 'map', 'has', '({0}.count({1}) > 0)', 100, 'bool', NULL, 0),
  ('cpp', 'map', 'keys', 'rita::keys({0})', 100, 'list<key>', NULL, 0),
  ('cpp', 'map', 'values', 'rita::values({0})', 100, 'list<val>', NULL, 0),
  ('cpp', 'map', 'del', '{0}.erase({1})', 100, 'void', NULL, 1),
  ('cpp', 'map', 'copy', '{0}', 100, 'same', NULL, 0),
  ('cpp', 'map', 'empty', '{0}.empty()', 100, 'bool', NULL, 0),

  ('cpp', 'str', 'len', 'rita::len({0})', 100, 'int', NULL, 0),
  ('cpp', 'str', 'at', 'rita::at({0}, {1})', 100, 'str', NULL, 0),
  ('cpp', 'str', 'has', '({0}.find({1}) != std::string::npos)', 100, 'bool', NULL, 0),
  ('cpp', 'str', 'index', 'rita::find({0}, {1})', 100, 'int', NULL, 0),
  ('cpp', 'str', 'slice', 'rita::substr({0}, {1}, {2})', 100, 'str', NULL, 0),
  ('cpp', 'str', 'upper', 'rita::upper({0})', 100, 'str', NULL, 0),
  ('cpp', 'str', 'lower', 'rita::lower({0})', 100, 'str', NULL, 0),
  ('cpp', 'str', 'trim', 'rita::trim({0})', 100, 'str', NULL, 0),
  ('cpp', 'str', 'split', 'rita::split({0}, {1})', 100, 'list<str>', NULL, 0),
  ('cpp', 'str', 'starts', 'rita::starts({0}, {1})', 100, 'bool', NULL, 0),
  ('cpp', 'str', 'ends', 'rita::ends({0}, {1})', 100, 'bool', NULL, 0),
  ('cpp', 'str', 'chars', 'rita::chars({0})', 100, 'list<str>', NULL, 0),
  ('cpp', 'str', 'replace', 'rita::replace({0}, {1}, {2})', 100, 'str', NULL, 0),

  ('cpp', 'fn', 'print', 'std::cout << {1} << std::endl', 0, 'void', NULL, 1),
  ('cpp', 'fn', 'str', 'rita::str({1})', 100, 'str', NULL, 0),
  ('cpp', 'fn', 'int', 'rita::to_int({1})', 100, 'int', NULL, 0),
  ('cpp', 'fn', 'float', 'rita::to_float({1})', 100, 'float', NULL, 0),
  ('cpp', 'fn', 'abs', 'std::abs({1})', 100, 'same', NULL, 0),
  ('cpp', 'fn', 'min', 'std::min({1}, {2})', 100, 'same', NULL, 0),
  ('cpp', 'fn', 'max', 'std::max({1}, {2})', 100, 'same', NULL, 0),
  ('cpp', 'fn', 'floor', 'static_cast<int>(std::floor({1}))', 100, 'int', NULL, 0),
  ('cpp', 'fn', 'sqrt', 'std::sqrt({1})', 100, 'float', NULL, 0),
  ('cpp', 'fn', 'round', 'static_cast<int>(std::round({1}))', 100, 'int', NULL, 0),
  ('cpp', 'fn', 'sin', 'std::sin({1})', 100, 'float', NULL, 0),
  ('cpp', 'fn', 'cos', 'std::cos({1})', 100, 'float', NULL, 0),
  ('cpp', 'fn', 'tan', 'std::tan({1})', 100, 'float', NULL, 0),
  ('cpp', 'fn', 'atan2', 'std::atan2({1}, {2})', 100, 'float', NULL, 0),
  ('cpp', 'fn', 'pi', 'M_PI', 100, 'float', NULL, 0),
  ('cpp', 'fn', 'random', 'rita::random()', 100, 'float', NULL, 0),
  ('cpp', 'fn', 'assert_eq', 'assert_eq({1}, {2})', 100, 'void', NULL, 1),
  ('cpp', 'fn', 'assert_true', 'assert_true({1})', 100, 'void', NULL, 1),
  ('cpp', 'fn', 'read_text', 'rita::read_text({1})', 100, 'str', NULL, 0),
  ('cpp', 'fn', 'write_text', 'rita::write_text({1}, {2})', 100, 'void', NULL, 1),
  ('cpp', 'fn', 'file_exists', 'rita::file_exists({1})', 100, 'bool', NULL, 0),
  ('cpp', 'fn', 'remove_file', 'rita::remove_file({1})', 100, 'void', NULL, 1);

REPLACE INTO rc_code_type (lang, type, template) VALUES
  ('cpp', 'int', 'int'), ('cpp', 'float', 'double'), ('cpp', 'str', 'std::string'), ('cpp', 'bool', 'bool'),
  ('cpp', 'list', 'std::vector<{0}>'), ('cpp', 'map', 'std::map<{0}, {1}>'), ('cpp', 'any', ''), ('cpp', 'void', 'void'),
  ('cpp', 'class', 'std::shared_ptr<{name}>'), ('cpp', 'nullable', '{t}'), ('cpp', 'any_inner', 'std::any'),
  ('cpp', 'decl_param', '{t}'), ('cpp', 'decl_ret', '{t}'), ('cpp', 'decl_field', '{t} '), ('cpp', 'decl_local', '{t}');

REPLACE INTO rc_code_reserved (lang, word, kind) VALUES
  ('cpp', 'auto', 'keyword'), ('cpp', 'bool', 'keyword'), ('cpp', 'break', 'keyword'), ('cpp', 'case', 'keyword'), ('cpp', 'catch', 'keyword'),
  ('cpp', 'char', 'keyword'), ('cpp', 'class', 'keyword'), ('cpp', 'const', 'keyword'), ('cpp', 'continue', 'keyword'), ('cpp', 'default', 'keyword'),
  ('cpp', 'delete', 'keyword'), ('cpp', 'do', 'keyword'), ('cpp', 'double', 'keyword'), ('cpp', 'else', 'keyword'), ('cpp', 'enum', 'keyword'),
  ('cpp', 'explicit', 'keyword'), ('cpp', 'false', 'keyword'), ('cpp', 'float', 'keyword'), ('cpp', 'for', 'keyword'), ('cpp', 'friend', 'keyword'),
  ('cpp', 'if', 'keyword'), ('cpp', 'inline', 'keyword'), ('cpp', 'int', 'keyword'), ('cpp', 'long', 'keyword'), ('cpp', 'namespace', 'keyword'),
  ('cpp', 'new', 'keyword'), ('cpp', 'operator', 'keyword'), ('cpp', 'private', 'keyword'), ('cpp', 'public', 'keyword'), ('cpp', 'return', 'keyword'),
  ('cpp', 'short', 'keyword'), ('cpp', 'signed', 'keyword'), ('cpp', 'sizeof', 'keyword'), ('cpp', 'static', 'keyword'), ('cpp', 'struct', 'keyword'),
  ('cpp', 'switch', 'keyword'), ('cpp', 'template', 'keyword'), ('cpp', 'this', 'keyword'), ('cpp', 'throw', 'keyword'), ('cpp', 'true', 'keyword'),
  ('cpp', 'try', 'keyword'), ('cpp', 'typedef', 'keyword'), ('cpp', 'typename', 'keyword'), ('cpp', 'union', 'keyword'), ('cpp', 'unsigned', 'keyword'),
  ('cpp', 'using', 'keyword'), ('cpp', 'virtual', 'keyword'), ('cpp', 'void', 'keyword'), ('cpp', 'while', 'keyword'), ('cpp', 'and', 'keyword'),
  ('cpp', 'or', 'keyword'), ('cpp', 'not', 'keyword'), ('cpp', 'xor', 'keyword'), ('cpp', 'main', 'builtin'), ('cpp', 'remove', 'builtin'),
  ('cpp', 'max', 'builtin'), ('cpp', 'min', 'builtin'), ('cpp', 'abs', 'builtin'), ('cpp', 'power', 'builtin'), ('cpp', 'where', 'builtin');
