-- SQL к архитектуре «учёт записей»: схема MySQL и SQLite, запросы с местами ? (PDO, sqlite3, mysqli) и тест на SQLite,
-- который Рита прогоняет сама (sqlite3 в защищённой среде). MySQL проверяется только при работающем сервере — иначе
-- схема MySQL остаётся непроверенной, и это пишется в отчёт.
REPLACE INTO rc_code_part (arch, role, n, file, needs, entity, about_ru, body) VALUES
('records', 'sql_mysql', 6, 'sql/schema.mysql.sql', '', 'c:database', 'Схема для MySQL.',
'-- {{title}}: таблица записей «{{label}}» для MySQL (InnoDB, utf8mb4: сравнение без учёта регистра и для кириллицы).
CREATE TABLE IF NOT EXISTS {{entities}} (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
{{#fields}}  `{{name}}` {{sql_mysql}} NOT NULL DEFAULT {{sql_default}}{{sep:,
}}{{/fields}}
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
'),
('records', 'sql_sqlite', 7, 'sql/schema.sqlite.sql', '', 'c:database', 'Схема для SQLite.',
'-- {{title}}: таблица записей «{{label}}» для SQLite.
CREATE TABLE IF NOT EXISTS {{entities}} (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
{{#fields}}  "{{name}}" {{sql_sqlite}} NOT NULL DEFAULT {{sql_default}}{{sep:,
}}{{/fields}}
);
'),
('records', 'sql_queries', 8, 'sql/queries.sql', '', 'c:lang.sql', 'Запросы с местами ? для подготовленных выражений.',
'-- {{title}}: запросы для MySQL и SQLite (имена в обратных кавычках — оба их понимают, а read, order, group — служебные слова MySQL). Места ? заполняет программа (PDO prepare/execute) — так значения не становятся кодом SQL.
-- name: add
INSERT INTO {{entities}} ({{#fields}}`{{name}}`{{sep:, }}{{/fields}}) VALUES ({{#fields}}?{{sep:, }}{{/fields}});
-- name: list
SELECT id, {{#fields}}`{{name}}`{{sep:, }}{{/fields}} FROM {{entities}} ORDER BY id;
-- name: get
SELECT id, {{#fields}}`{{name}}`{{sep:, }}{{/fields}} FROM {{entities}} WHERE id = ?;
{{?find}}-- name: find (в MySQL с utf8mb4_unicode_ci LIKE не различает регистр, в SQLite — только для латиницы)
SELECT id, {{#fields}}`{{name}}`{{sep:, }}{{/fields}} FROM {{entities}} WHERE {{#text_fields}}`{{name}}` LIKE ?{{sep: OR }}{{/text_fields}} ORDER BY id;
{{/find}}{{?update}}-- name: update_{{key}}
UPDATE {{entities}} SET `{{key}}` = ? WHERE id = ?;
{{/update}}{{?flag}}-- name: mark
UPDATE {{entities}} SET `{{flag}}` = ? WHERE id = ?;
{{/flag}}{{?sort}}-- name: sorted_by_{{sort_field}}
SELECT id, {{#fields}}`{{name}}`{{sep:, }}{{/fields}} FROM {{entities}} ORDER BY `{{sort_field}}`, id;
{{/sort}}-- name: remove
DELETE FROM {{entities}} WHERE id = ?;
'),
('records', 'sql_test', 9, 'tests/test.sql', '', 'c:test', 'Тест SQL на SQLite: схема, вставка, выборки.',
'-- Тест запросов на SQLite: каждая проверка печатает «ok — …» или «СБОЙ — …».
CREATE TABLE IF NOT EXISTS {{entities}} (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
{{#fields}}  "{{name}}" {{sql_sqlite}} NOT NULL DEFAULT {{sql_default}}{{sep:,
}}{{/fields}}
);
INSERT INTO {{entities}} ({{#fields}}`{{name}}`{{sep:, }}{{/fields}}) VALUES ({{#fields}}{{sql_sample1}}{{sep:, }}{{/fields}});
INSERT INTO {{entities}} ({{#fields}}`{{name}}`{{sep:, }}{{/fields}}) VALUES ({{#fields}}{{sql_sample2}}{{sep:, }}{{/fields}});
SELECT CASE WHEN (SELECT COUNT(*) FROM {{entities}}) = 2 THEN ''ok — SQL: две записи'' ELSE ''СБОЙ — SQL: две записи'' END;
SELECT CASE WHEN (SELECT MAX(id) FROM {{entities}}) = 2 THEN ''ok — SQL: номера по порядку'' ELSE ''СБОЙ — SQL: номера по порядку'' END;
{{?find}}SELECT CASE WHEN (SELECT COUNT(*) FROM {{entities}} WHERE {{#text_fields}}`{{name}}` LIKE ''%Альф%''{{sep: OR }}{{/text_fields}}) = 1 THEN ''ok — SQL: поиск'' ELSE ''СБОЙ — SQL: поиск'' END;
{{/find}}{{?sort}}SELECT CASE WHEN (SELECT id FROM {{entities}} ORDER BY `{{sort_field}}`, id LIMIT 1) = {{sort_first}} THEN ''ok — SQL: порядок по полю'' ELSE ''СБОЙ — SQL: порядок по полю'' END;
{{/sort}}{{?flag}}UPDATE {{entities}} SET `{{flag}}` = 1 WHERE id = 1;
SELECT CASE WHEN (SELECT `{{flag}}` FROM {{entities}} WHERE id = 1) = 1 THEN ''ok — SQL: отметка'' ELSE ''СБОЙ — SQL: отметка'' END;
{{/flag}}DELETE FROM {{entities}} WHERE id = 1;
SELECT CASE WHEN (SELECT COUNT(*) FROM {{entities}}) = 1 THEN ''ok — SQL: удаление'' ELSE ''СБОЙ — SQL: удаление'' END;
');
