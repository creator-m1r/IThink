-- C11: модуль — заголовок src/<модуль>.h (функции static inline), опора — src/rita_runtime.h. В C нет обобщений, таблиц и
-- классов: пишутся числа, логические, строки (str_t, UTF-8 по символам) и списки из них (RitaList_int, RitaList_double,
-- RitaList_str_t, RitaList_bool); общие операции — через _Generic. Таблицы, классы и списки списков навык честно отмечает
-- «в C не записать». Память списков и строк не освобождается: тесты и короткие программы (дальше — арена).
REPLACE INTO rc_code_lang (id, title, ext, block, indent, var_sigil, stmt_end, self_name, member, static_sep, declare, check_cmd, test_cmd, run_cmd, case_fn, case_var, note_ru) VALUES
  ('c', 'C', 'h', 'brace', '    ', '', ';', 'self', '.', '_', 'decl',
   'cc -std=c11 -fsyntax-only -Isrc -x c {file}',
   'mkdir -p .build; rc=0; for t in tests/*_test.h; do n=$(basename "$t" .h); cp "$t" ".build/$n.c"; cc -std=c11 -O1 -Isrc ".build/$n.c" -o ".build/$n" -lm && ".build/$n" || rc=1; done; exit $rc',
   '', 'snake', 'snake', 'C11 (clang, gcc); заголовки static inline; списки и строки — опора rita_runtime.h.');

REPLACE INTO rc_code_syntax (lang, construct, template) VALUES
  ('c', 'file_head', '#pragma once
#include "rita_runtime.h"'),
  ('c', 'test_head', '#include "rita_runtime.h"'),
  ('c', 'test_file', '{module}_test'),
  ('c', 'use', '#include "{module}.h"'),
  ('c', 'use_test', '#include "{module}.h"'),
  ('c', 'test_case', 'static void {fn}(void) {'),
  ('c', 'test_end', '}'),
  ('c', 'test_item', '{{title}, {fn}}'),
  ('c', 'test_tail', 'int main(void)
{
    struct { const char* title; void (*fn)(void); } tests[] = {{items}};
    int failed = 0;
    for (size_t i = 0; i < sizeof(tests) / sizeof(tests[0]); i++) {
        rita_failed = 0;
        tests[i].fn();
        if (rita_failed) { failed++; printf("СБОЙ — %s", tests[i].title); puts(""); }
        else { printf("ok — %s", tests[i].title); puts(""); }
    }
    return failed > 0 ? 1 : 0;
}'),
  ('c', 'fn', 'static inline {ret} {name}({params}) {'),
  ('c', 'end', '}'),
  ('c', 'proto', '{head};'),
  ('c', 'param', '{type} {name}'),
  ('c', 'ret', '{type}'),
  ('c', 'ret_void', 'void'),
  ('c', 'doc', '/* {text} */'),
  ('c', 'pass', ''),
  ('c', 'hoist_typed', '{type} {name} = {zero};'),
  ('c', 'if', 'if ({cond}) {'),
  ('c', 'elif', '} else if ({cond}) {'),
  ('c', 'else', '} else {'),
  ('c', 'while', 'while ({cond}) {'),
  ('c', 'for_each', 'for (int {var}_i = 0; {var}_i < ({iter}).len; {var}_i++) {
{indent}{etype} {var} = ({iter}).data[{var}_i];'),
  ('c', 'for_range', 'for (int {var} = {from}; {var} < {to}; {var}++) {'),
  ('c', 'return', 'return {expr};'),
  ('c', 'return_void', 'return;'),
  ('c', 'break', 'break;'),
  ('c', 'continue', 'continue;'),
  ('c', 'throw', 'rita_fail({expr});'),
  ('c', 'assign', '{target} {op} {expr};'),
  ('c', 'declare', '{type} {target} {op} {expr};'),
  ('c', 'expr', '{expr};'),
  ('c', 'true', 'true'),
  ('c', 'false', 'false'),
  ('c', 'nil', 'NULL'),
  ('c', 'list', '{{items}}'),
  ('c', 'list_typed', '{type}_of({count}{itemsc})'),
  ('c', 'list_empty_typed', '{type}_of(0)'),
  ('c', 'str_eq', '1'),
  ('c', 'any_unsupported', '1'),
  ('c', 'only_types', 'int float str bool void list'),
  ('c', 'only_inner', 'int float str bool'),
  ('c', 'runtime_file', 'rita_runtime.h'),
  ('c', 'runtime', '#pragma once
/* Опора языка сущностей Риты для C11: списки чисел, логических и строк, строки UTF-8 по символам, проверки тестов.
   Общие операции списков — через _Generic. Память не освобождается: для тестов и коротких программ. */
#include <math.h>
#include <stdarg.h>
#include <stdbool.h>
#include <stdio.h>
#include <stdlib.h>
#include <string.h>

typedef const char* str_t;

static int rita_failed = 0;

static inline void rita_fail(str_t msg) { fprintf(stderr, "%s", msg); fputs("", stderr); exit(2); }

#define RITA_LIST(T) \
    typedef struct { T* data; int len; int cap; } RitaList_##T; \
    static inline void RitaList_##T##_push(RitaList_##T* l, T x) { \
        if (l->len == l->cap) { l->cap = l->cap ? l->cap * 2 : 8; l->data = (T*)realloc(l->data, sizeof(T) * (size_t)l->cap); } \
        l->data[l->len++] = x; } \
    static inline RitaList_##T RitaList_##T##_copy(RitaList_##T l) { \
        RitaList_##T c = { NULL, 0, 0 }; for (int i = 0; i < l.len; i++) RitaList_##T##_push(&c, l.data[i]); return c; } \
    static inline RitaList_##T RitaList_##T##_slice(RitaList_##T l, int a, int b) { \
        RitaList_##T c = { NULL, 0, 0 }; for (int i = a; i < b && i < l.len; i++) RitaList_##T##_push(&c, l.data[i]); return c; } \
    static inline RitaList_##T RitaList_##T##_concat(RitaList_##T a, RitaList_##T b) { \
        RitaList_##T c = RitaList_##T##_copy(a); for (int i = 0; i < b.len; i++) RitaList_##T##_push(&c, b.data[i]); return c; } \
    static inline T RitaList_##T##_pop(RitaList_##T* l) { if (l->len == 0) rita_fail("пустой список"); return l->data[--l->len]; } \
    static inline T RitaList_##T##_remove(RitaList_##T* l, int i) { T x = l->data[i]; \
        for (int k = i; k < l->len - 1; k++) l->data[k] = l->data[k + 1]; l->len--; return x; } \
    static inline void RitaList_##T##_insert(RitaList_##T* l, int i, T x) { RitaList_##T##_push(l, x); \
        for (int k = l->len - 1; k > i; k--) l->data[k] = l->data[k - 1]; l->data[i] = x; }

RITA_LIST(int)
RITA_LIST(double)
RITA_LIST(str_t)
RITA_LIST(bool)

static inline RitaList_int RitaList_int_of(int n, ...) { RitaList_int l = { NULL, 0, 0 }; va_list ap; va_start(ap, n); for (int i = 0; i < n; i++) RitaList_int_push(&l, va_arg(ap, int)); va_end(ap); return l; }
static inline RitaList_double RitaList_double_of(int n, ...) { RitaList_double l = { NULL, 0, 0 }; va_list ap; va_start(ap, n); for (int i = 0; i < n; i++) RitaList_double_push(&l, va_arg(ap, double)); va_end(ap); return l; }
static inline RitaList_str_t RitaList_str_t_of(int n, ...) { RitaList_str_t l = { NULL, 0, 0 }; va_list ap; va_start(ap, n); for (int i = 0; i < n; i++) RitaList_str_t_push(&l, va_arg(ap, str_t)); va_end(ap); return l; }
static inline RitaList_bool RitaList_bool_of(int n, ...) { RitaList_bool l = { NULL, 0, 0 }; va_list ap; va_start(ap, n); for (int i = 0; i < n; i++) RitaList_bool_push(&l, (bool)va_arg(ap, int)); va_end(ap); return l; }

static inline int rita_has_int(RitaList_int l, int x) { for (int i = 0; i < l.len; i++) if (l.data[i] == x) return 1; return 0; }
static inline int rita_has_str(RitaList_str_t l, str_t x) { for (int i = 0; i < l.len; i++) if (strcmp(l.data[i], x) == 0) return 1; return 0; }
static inline int rita_index_int(RitaList_int l, int x) { for (int i = 0; i < l.len; i++) if (l.data[i] == x) return i; return -1; }
static inline int rita_index_str(RitaList_str_t l, str_t x) { for (int i = 0; i < l.len; i++) if (strcmp(l.data[i], x) == 0) return i; return -1; }

#define rita_push(l, x) _Generic((l), RitaList_int*: RitaList_int_push, RitaList_double*: RitaList_double_push, RitaList_str_t*: RitaList_str_t_push, RitaList_bool*: RitaList_bool_push)(l, x)
#define rita_pop(l) _Generic((l), RitaList_int*: RitaList_int_pop, RitaList_double*: RitaList_double_pop, RitaList_str_t*: RitaList_str_t_pop, RitaList_bool*: RitaList_bool_pop)(l)
#define rita_remove(l, i) _Generic((l), RitaList_int*: RitaList_int_remove, RitaList_double*: RitaList_double_remove, RitaList_str_t*: RitaList_str_t_remove, RitaList_bool*: RitaList_bool_remove)(l, i)
#define rita_insert(l, i, x) _Generic((l), RitaList_int*: RitaList_int_insert, RitaList_double*: RitaList_double_insert, RitaList_str_t*: RitaList_str_t_insert, RitaList_bool*: RitaList_bool_insert)(l, i, x)
#define rita_copy(l) _Generic((l), RitaList_int: RitaList_int_copy, RitaList_double: RitaList_double_copy, RitaList_str_t: RitaList_str_t_copy, RitaList_bool: RitaList_bool_copy)(l)
#define rita_slice(l, a, b) _Generic((l), RitaList_int: RitaList_int_slice, RitaList_double: RitaList_double_slice, RitaList_str_t: RitaList_str_t_slice, RitaList_bool: RitaList_bool_slice)(l, a, b)
#define rita_concat(a, b) _Generic((a), RitaList_int: RitaList_int_concat, RitaList_double: RitaList_double_concat, RitaList_str_t: RitaList_str_t_concat, RitaList_bool: RitaList_bool_concat)(a, b)
#define rita_has(l, x) _Generic((l), RitaList_int: rita_has_int, RitaList_bool: rita_has_int, RitaList_str_t: rita_has_str)(l, x)
#define rita_index(l, x) _Generic((l), RitaList_int: rita_index_int, RitaList_str_t: rita_index_str)(l, x)
#define RITA_MIN(a, b) ((a) < (b) ? (a) : (b))
#define RITA_MAX(a, b) ((a) > (b) ? (a) : (b))
#define RITA_ABS(a) ((a) < 0 ? -(a) : (a))

/* Строки: новые строки — в куче; длина, символ и срез — по символам UTF-8. */
static inline str_t rita_cat(str_t a, str_t b) { size_t n = strlen(a), m = strlen(b); char* s = (char*)malloc(n + m + 1); memcpy(s, a, n); memcpy(s + n, b, m + 1); return s; }
static inline str_t rita_itos(int x) { char* s = (char*)malloc(24); snprintf(s, 24, "%d", x); return s; }
static inline str_t rita_dtos(double x) { char* s = (char*)malloc(32); snprintf(s, 32, "%g", x); return s; }
static inline str_t rita_btos(bool x) { return x ? "true" : "false"; }
static inline str_t rita_stos(str_t x) { return x; }
#define rita_str(x) _Generic((x), int: rita_itos, double: rita_dtos, bool: rita_btos, char*: rita_stos, const char*: rita_stos)(x)
static inline int rita_cplen(unsigned char c) { return c < 0x80 ? 1 : (c >> 5) == 0x6 ? 2 : (c >> 4) == 0xE ? 3 : 4; }
static inline RitaList_str_t rita_chars(str_t s)
{
    RitaList_str_t out = { NULL, 0, 0 };
    for (size_t i = 0; s[i];) { int n = rita_cplen((unsigned char)s[i]); char* ch = (char*)malloc((size_t)n + 1); memcpy(ch, s + i, (size_t)n); ch[n] = 0; RitaList_str_t_push(&out, ch); i += (size_t)n; }
    return out;
}
static inline int rita_len(str_t s) { int n = 0; for (size_t i = 0; s[i]; i += (size_t)rita_cplen((unsigned char)s[i])) n++; return n; }
static inline str_t rita_at(str_t s, int k) { RitaList_str_t c = rita_chars(s); if (k < 0 || k >= c.len) rita_fail("номер символа вне строки"); return c.data[k]; }
static inline str_t rita_substr(str_t s, int a, int b) { RitaList_str_t c = rita_chars(s); str_t out = ""; for (int i = a; i < b && i < c.len; i++) out = rita_cat(out, c.data[i]); return out; }
static inline unsigned rita_decode(str_t ch)
{
    const unsigned char* c = (const unsigned char*)ch; int n = rita_cplen(c[0]);
    if (n == 1) return c[0];
    if (n == 2) return ((c[0] & 0x1Fu) << 6) | (c[1] & 0x3Fu);
    if (n == 3) return ((c[0] & 0x0Fu) << 12) | ((c[1] & 0x3Fu) << 6) | (c[2] & 0x3Fu);
    return ((c[0] & 0x07u) << 18) | ((c[1] & 0x3Fu) << 12) | ((c[2] & 0x3Fu) << 6) | (c[3] & 0x3Fu);
}
static inline str_t rita_encode(unsigned cp)
{
    char* s = (char*)malloc(5); int n = 0;
    if (cp < 0x80) s[n++] = (char)cp;
    else if (cp < 0x800) { s[n++] = (char)(0xC0 | (cp >> 6)); s[n++] = (char)(0x80 | (cp & 0x3F)); }
    else if (cp < 0x10000) { s[n++] = (char)(0xE0 | (cp >> 12)); s[n++] = (char)(0x80 | ((cp >> 6) & 0x3F)); s[n++] = (char)(0x80 | (cp & 0x3F)); }
    else { s[n++] = (char)(0xF0 | (cp >> 18)); s[n++] = (char)(0x80 | ((cp >> 12) & 0x3F)); s[n++] = (char)(0x80 | ((cp >> 6) & 0x3F)); s[n++] = (char)(0x80 | (cp & 0x3F)); }
    s[n] = 0; return s;
}
static inline str_t rita_lower(str_t s)
{
    RitaList_str_t c = rita_chars(s); str_t out = "";
    for (int i = 0; i < c.len; i++) { unsigned cp = rita_decode(c.data[i]); if ((cp >= 0x41 && cp <= 0x5A) || (cp >= 0x410 && cp <= 0x42F)) cp += 32; else if (cp == 0x401) cp = 0x451; out = rita_cat(out, rita_encode(cp)); }
    return out;
}
static inline str_t rita_upper(str_t s)
{
    RitaList_str_t c = rita_chars(s); str_t out = "";
    for (int i = 0; i < c.len; i++) { unsigned cp = rita_decode(c.data[i]); if ((cp >= 0x61 && cp <= 0x7A) || (cp >= 0x430 && cp <= 0x44F)) cp -= 32; else if (cp == 0x451) cp = 0x401; out = rita_cat(out, rita_encode(cp)); }
    return out;
}
static inline int rita_find(str_t s, str_t x) { const char* p = strstr(s, x); if (!p) return -1; int n = 0; for (const char* q = s; q < p; q += rita_cplen((unsigned char)*q)) n++; return n; }
static inline bool rita_contains(str_t s, str_t x) { return strstr(s, x) != NULL; }
static inline bool rita_starts(str_t s, str_t x) { return strncmp(s, x, strlen(x)) == 0; }
static inline bool rita_ends(str_t s, str_t x) { size_t n = strlen(s), m = strlen(x); return n >= m && strcmp(s + n - m, x) == 0; }
static inline str_t rita_trim(str_t s)
{
    size_t a = 0, b = strlen(s);
    while (a < b && (unsigned char)s[a] <= 32) a++;
    while (b > a && (unsigned char)s[b - 1] <= 32) b--;
    char* out = (char*)malloc(b - a + 1); memcpy(out, s + a, b - a); out[b - a] = 0; return out;
}
static inline RitaList_str_t rita_split(str_t s, str_t sep)
{
    RitaList_str_t out = { NULL, 0, 0 }; size_t m = strlen(sep); const char* from = s; const char* at;
    while (m > 0 && (at = strstr(from, sep)) != NULL) { size_t n = (size_t)(at - from); char* part = (char*)malloc(n + 1); memcpy(part, from, n); part[n] = 0; RitaList_str_t_push(&out, part); from = at + m; }
    RitaList_str_t_push(&out, rita_cat(from, ""));
    return out;
}
static inline str_t rita_join(RitaList_str_t l, str_t sep) { str_t out = ""; for (int i = 0; i < l.len; i++) out = rita_cat(i ? rita_cat(out, sep) : out, l.data[i]); return out; }
static inline str_t rita_replace(str_t s, str_t a, str_t b) { return rita_join(rita_split(s, a), b); }
static inline int rita_stoi(str_t s) { return atoi(s); }

/* Проверки тестов: сравнение по виду значения (_Generic по первому). */
static inline void rita_note(str_t want, str_t got) { rita_failed = 1; printf("  ожидалось %s, получено %s", want, got); puts(""); }
static inline void rita_eq_int(int a, int b) { if (a != b) rita_note(rita_itos(b), rita_itos(a)); }
static inline void rita_eq_double(double a, double b) { if (fabs(a - b) > 1e-9) rita_note(rita_dtos(b), rita_dtos(a)); }
static inline void rita_eq_bool(bool a, bool b) { if (a != b) rita_note(rita_btos(b), rita_btos(a)); }
static inline void rita_eq_str(str_t a, str_t b) { if (strcmp(a, b) != 0) rita_note(b, a); }
static inline void rita_eq_li(RitaList_int a, RitaList_int b) { int ok = a.len == b.len; for (int i = 0; ok && i < a.len; i++) ok = a.data[i] == b.data[i]; if (!ok) rita_note("другой список чисел", "не тот"); }
static inline void rita_eq_ld(RitaList_double a, RitaList_double b) { int ok = a.len == b.len; for (int i = 0; ok && i < a.len; i++) ok = fabs(a.data[i] - b.data[i]) < 1e-9; if (!ok) rita_note("другой список", "не тот"); }
static inline void rita_eq_ls(RitaList_str_t a, RitaList_str_t b) { int ok = a.len == b.len; for (int i = 0; ok && i < a.len; i++) ok = strcmp(a.data[i], b.data[i]) == 0; if (!ok) rita_note("другой список строк", "не тот"); }
#define assert_eq(a, b) _Generic((a), int: rita_eq_int, double: rita_eq_double, bool: rita_eq_bool, char*: rita_eq_str, const char*: rita_eq_str, RitaList_int: rita_eq_li, RitaList_double: rita_eq_ld, RitaList_str_t: rita_eq_ls)(a, b)
static inline void assert_true(bool x) { if (!x) { rita_failed = 1; printf("  ожидалось истинное"); puts(""); } }');

REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('c', 'op', '||', '{1} || {2}', 10, 'bool', NULL, 0),
  ('c', 'op', '&&', '{1} && {2}', 20, 'bool', NULL, 0),
  ('c', 'op', 'not', '!{1}', 60, 'bool', NULL, 0),
  ('c', 'op', '==', '{1} == {2}', 30, 'bool', NULL, 0),
  ('c', 'op', '!=', '{1} != {2}', 30, 'bool', NULL, 0),
  ('c', 'op', 'str_eq', 'strcmp({1}, {2}) == 0', 30, 'bool', NULL, 0),
  ('c', 'op', 'str_ne', 'strcmp({1}, {2}) != 0', 30, 'bool', NULL, 0),
  ('c', 'op', '<', '{1} < {2}', 30, 'bool', NULL, 0),
  ('c', 'op', '<=', '{1} <= {2}', 30, 'bool', NULL, 0),
  ('c', 'op', '>', '{1} > {2}', 30, 'bool', NULL, 0),
  ('c', 'op', '>=', '{1} >= {2}', 30, 'bool', NULL, 0),
  ('c', 'op', 'is_nil', '{1} == NULL', 30, 'bool', NULL, 0),
  ('c', 'op', 'not_nil', '{1} != NULL', 30, 'bool', NULL, 0),
  ('c', 'op', '<<', '{1} << {2}', 35, 'int', NULL, 0),
  ('c', 'op', '>>', '{1} >> {2}', 35, 'int', NULL, 0),
  ('c', 'op', '+', '{1} + {2}', 40, 'same', NULL, 0),
  ('c', 'op', '-', '{1} - {2}', 40, 'same', NULL, 0),
  ('c', 'op', 'concat', 'rita_cat({1}, {2})', 100, 'str', NULL, 0),
  ('c', 'op', 'list_concat', 'rita_concat({1}, {2})', 100, 'same', NULL, 0),
  ('c', 'op', '*', '{1} * {2}', 50, 'same', NULL, 0),
  ('c', 'op', '/', '(double)({1}) / {2}', 50, 'float', NULL, 0),
  ('c', 'op', 'idiv', '{1} / {2}', 50, 'int', NULL, 0),
  ('c', 'op', 'mod', '{1} % {2}', 50, 'int', NULL, 0),
  ('c', 'op', 'neg', '-{1}', 60, 'same', NULL, 0),

  ('c', 'list', 'len', '{0}.len', 100, 'int', NULL, 0),
  ('c', 'list', 'get', '{0}.data[{1}]', 100, 'elem', NULL, 0),
  ('c', 'list', 'at', '{0}.data[{1}]', 100, 'elem', NULL, 0),
  ('c', 'list', 'set', '{0}.data[{1}] = {2}', 0, 'void', NULL, 1),
  ('c', 'list', 'push', 'rita_push(&{0}, {1})', 100, 'void', NULL, 1),
  ('c', 'list', 'pop', 'rita_pop(&{0})', 100, 'elem', NULL, 0),
  ('c', 'list', 'shift', 'rita_remove(&{0}, 0)', 100, 'elem', NULL, 0),
  ('c', 'list', 'remove', 'rita_remove(&{0}, {1})', 100, 'elem', NULL, 0),
  ('c', 'list', 'insert', 'rita_insert(&{0}, {1}, {2})', 100, 'void', NULL, 1),
  ('c', 'list', 'has', 'rita_has({0}, {1})', 100, 'bool', NULL, 0),
  ('c', 'list', 'index', 'rita_index({0}, {1})', 100, 'int', NULL, 0),
  ('c', 'list', 'copy', 'rita_copy({0})', 100, 'same', NULL, 0),
  ('c', 'list', 'clear', '{0}.len = 0', 0, 'void', NULL, 1),
  ('c', 'list', 'empty', '{0}.len == 0', 30, 'bool', NULL, 0),
  ('c', 'list', 'slice', 'rita_slice({0}, {1}, {2})', 100, 'same', NULL, 0),
  ('c', 'list', 'join', 'rita_join({0}, {1})', 100, 'str', NULL, 0),

  ('c', 'str', 'len', 'rita_len({0})', 100, 'int', NULL, 0),
  ('c', 'str', 'at', 'rita_at({0}, {1})', 100, 'str', NULL, 0),
  ('c', 'str', 'has', 'rita_contains({0}, {1})', 100, 'bool', NULL, 0),
  ('c', 'str', 'index', 'rita_find({0}, {1})', 100, 'int', NULL, 0),
  ('c', 'str', 'slice', 'rita_substr({0}, {1}, {2})', 100, 'str', NULL, 0),
  ('c', 'str', 'upper', 'rita_upper({0})', 100, 'str', NULL, 0),
  ('c', 'str', 'lower', 'rita_lower({0})', 100, 'str', NULL, 0),
  ('c', 'str', 'trim', 'rita_trim({0})', 100, 'str', NULL, 0),
  ('c', 'str', 'split', 'rita_split({0}, {1})', 100, 'list<str>', NULL, 0),
  ('c', 'str', 'starts', 'rita_starts({0}, {1})', 100, 'bool', NULL, 0),
  ('c', 'str', 'ends', 'rita_ends({0}, {1})', 100, 'bool', NULL, 0),
  ('c', 'str', 'chars', 'rita_chars({0})', 100, 'list<str>', NULL, 0),
  ('c', 'str', 'replace', 'rita_replace({0}, {1}, {2})', 100, 'str', NULL, 0),

  ('c', 'fn', 'print', 'puts({1})', 100, 'void', NULL, 1),
  ('c', 'fn', 'str', 'rita_str({1})', 100, 'str', NULL, 0),
  ('c', 'fn', 'int', '(int)({1})', 60, 'int', NULL, 0),
  ('c', 'fn', 'float', '(double)({1})', 60, 'float', NULL, 0),
  ('c', 'fn', 'abs', 'RITA_ABS({1})', 100, 'same', NULL, 0),
  ('c', 'fn', 'min', 'RITA_MIN({1}, {2})', 100, 'same', NULL, 0),
  ('c', 'fn', 'max', 'RITA_MAX({1}, {2})', 100, 'same', NULL, 0),
  ('c', 'fn', 'floor', '(int)floor({1})', 60, 'int', NULL, 0),
  ('c', 'fn', 'sqrt', 'sqrt({1})', 100, 'float', NULL, 0),
  ('c', 'fn', 'round', '(int)round({1})', 60, 'int', NULL, 0),
  ('c', 'fn', 'sin', 'sin({1})', 100, 'float', NULL, 0),
  ('c', 'fn', 'cos', 'cos({1})', 100, 'float', NULL, 0),
  ('c', 'fn', 'tan', 'tan({1})', 100, 'float', NULL, 0),
  ('c', 'fn', 'atan2', 'atan2({1}, {2})', 100, 'float', NULL, 0),
  ('c', 'fn', 'pi', 'M_PI', 100, 'float', NULL, 0),
  ('c', 'fn', 'assert_eq', 'assert_eq({1}, {2})', 100, 'void', NULL, 1),
  ('c', 'fn', 'assert_true', 'assert_true({1})', 100, 'void', NULL, 1);

REPLACE INTO rc_code_type (lang, type, template) VALUES
  ('c', 'int', 'int'), ('c', 'float', 'double'), ('c', 'str', 'str_t'), ('c', 'bool', 'bool'),
  ('c', 'list', 'RitaList_{0}'), ('c', 'any', ''), ('c', 'void', 'void'),
  ('c', 'decl_param', '{t}'), ('c', 'decl_ret', '{t}'), ('c', 'decl_local', '{t}');

REPLACE INTO rc_code_reserved (lang, word, kind) VALUES
  ('c', 'auto', 'keyword'), ('c', 'break', 'keyword'), ('c', 'case', 'keyword'), ('c', 'char', 'keyword'), ('c', 'const', 'keyword'),
  ('c', 'continue', 'keyword'), ('c', 'default', 'keyword'), ('c', 'do', 'keyword'), ('c', 'double', 'keyword'), ('c', 'else', 'keyword'),
  ('c', 'enum', 'keyword'), ('c', 'extern', 'keyword'), ('c', 'float', 'keyword'), ('c', 'for', 'keyword'), ('c', 'goto', 'keyword'),
  ('c', 'if', 'keyword'), ('c', 'inline', 'keyword'), ('c', 'int', 'keyword'), ('c', 'long', 'keyword'), ('c', 'register', 'keyword'),
  ('c', 'restrict', 'keyword'), ('c', 'return', 'keyword'), ('c', 'short', 'keyword'), ('c', 'signed', 'keyword'), ('c', 'sizeof', 'keyword'),
  ('c', 'static', 'keyword'), ('c', 'struct', 'keyword'), ('c', 'switch', 'keyword'), ('c', 'typedef', 'keyword'), ('c', 'union', 'keyword'),
  ('c', 'unsigned', 'keyword'), ('c', 'void', 'keyword'), ('c', 'volatile', 'keyword'), ('c', 'while', 'keyword'), ('c', 'bool', 'keyword'),
  ('c', 'true', 'keyword'), ('c', 'false', 'keyword'), ('c', 'main', 'builtin'), ('c', 'abs', 'builtin'), ('c', 'max', 'builtin'),
  ('c', 'min', 'builtin'), ('c', 'power', 'builtin'), ('c', 'index', 'builtin'), ('c', 'remove', 'builtin'), ('c', 'round', 'builtin'),
  ('c', 'floor', 'builtin'), ('c', 'time', 'builtin'), ('c', 'exp', 'builtin'), ('c', 'log', 'builtin'), ('c', 'sum', 'builtin'),
  ('c', 'count', 'builtin'), ('c', 'unique', 'builtin'), ('c', 'str', 'builtin'), ('c', 'find', 'builtin');
