-- Языки программирования компетенции: устройство языка и проверки. Синтаксис конструкций, операции и типы — в файлах
-- 21-python.sql, 22-javascript.sql, 23-php.sql: новый язык — новый файл с теми же конструкциями.
REPLACE INTO rc_code_lang (id, title, ext, block, indent, var_sigil, stmt_end, self_name, member, static_sep, declare, check_cmd, test_cmd, run_cmd, case_fn, case_var, note_ru) VALUES
  ('python', 'Python', 'py', 'indent', '    ', '', '', 'self', '.', '.', '',
   'python3 -m py_compile {file}', 'rc=0; for f in tests/test_*.py; do python3 "$f" || rc=1; done; exit $rc', 'python3 src/{main}.py',
   'snake', 'snake', 'Блоки — отступом и двоеточием; типы — подсказками (с from __future__ import annotations работают с Python 3.7).'),
  ('javascript', 'JavaScript', 'js', 'brace', '  ', '', ';', 'this', '.', '.', 'let',
   'node --check {file}', 'node --test', 'node src/{main}.js',
   'camel', 'camel', 'Node.js, модули CommonJS; тесты — node:test; переменная объявляется let при первом присваивании.'),
  ('php', 'PHP', 'php', 'brace', '    ', '$', ';', '$this', '->', '::', '',
   'php -l {file}', 'rc=0; for f in tests/*_test.php; do php "$f" || rc=1; done; exit $rc', 'php src/{main}.php',
   'camel', 'camel', 'PHP 8; переменные со знаком $, поле через ->, массив передаётся копией — изменяемый параметр по ссылке &.');
