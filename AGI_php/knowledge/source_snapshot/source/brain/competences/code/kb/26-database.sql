-- База данных SQLite из языка сущностей: db_open(путь) → соединение, db_exec(db, sql, места) → сколько строк изменено,
-- db_insert(db, sql, места) → номер новой строки, db_query(db, sql, места) → список таблиц «поле → значение».
-- Опора — rita_runtime.* рядом с модулями: Python — sqlite3, PHP — PDO, JavaScript — node:sqlite (Node 22.5+).
-- Места ? — подготовленные выражения: значения не становятся кодом SQL.
REPLACE INTO rc_code_syntax (lang, construct, template) VALUES
  ('python', 'runtime_file', 'rita_runtime.py'),
  ('python', 'runtime', '"""Опора языка сущностей Риты для Python: база SQLite."""
import sqlite3


def db_open(path):
    db = sqlite3.connect(path)
    db.row_factory = sqlite3.Row
    return db


def db_exec(db, sql, params):
    cur = db.execute(sql, params)
    db.commit()
    return cur.rowcount


def db_insert(db, sql, params):
    cur = db.execute(sql, params)
    db.commit()
    return cur.lastrowid


def db_query(db, sql, params):
    return [dict(r) for r in db.execute(sql, params).fetchall()]'),
  ('php', 'runtime_file', 'rita_runtime.php'),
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
}'),
  ('javascript', 'runtime_file', 'rita_runtime.js'),
  ('javascript', 'runtime', '''use strict'';
// Опора языка сущностей Риты для JavaScript: база SQLite (node:sqlite, Node 22.5+).
const { DatabaseSync } = require(''node:sqlite'');

function dbOpen(path) { return new DatabaseSync(path); }
function dbExec(db, sql, params) { return Number(db.prepare(sql).run(...params).changes); }
function dbInsert(db, sql, params) { return Number(db.prepare(sql).run(...params).lastInsertRowid); }
function dbQuery(db, sql, params) { return db.prepare(sql).all(...params).map((r) => ({ ...r })); }

module.exports = { dbOpen, dbExec, dbInsert, dbQuery };');

REPLACE INTO rc_code_op (lang, owner, name, template, prec, ret, imports, stmt) VALUES
  ('python', 'fn', 'db_open', 'db_open({1})', 100, 'any', 'from rita_runtime import db_open, db_exec, db_insert, db_query', 0),
  ('python', 'fn', 'db_exec', 'db_exec({1}, {2}, {3})', 100, 'int', 'from rita_runtime import db_open, db_exec, db_insert, db_query', 0),
  ('python', 'fn', 'db_insert', 'db_insert({1}, {2}, {3})', 100, 'int', 'from rita_runtime import db_open, db_exec, db_insert, db_query', 0),
  ('python', 'fn', 'db_query', 'db_query({1}, {2}, {3})', 100, 'list<map<str,any>>', 'from rita_runtime import db_open, db_exec, db_insert, db_query', 0),
  ('php', 'fn', 'db_open', 'dbOpen({1})', 100, 'any', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'db_exec', 'dbExec({1}, {2}, {3})', 100, 'int', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'db_insert', 'dbInsert({1}, {2}, {3})', 100, 'int', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('php', 'fn', 'db_query', 'dbQuery({1}, {2}, {3})', 100, 'list<map<str,any>>', 'require_once __DIR__ . ''/rita_runtime.php'';', 0),
  ('javascript', 'fn', 'db_open', 'dbOpen({1})', 100, 'any', 'const { dbOpen, dbExec, dbInsert, dbQuery } = require(''./rita_runtime.js'');', 0),
  ('javascript', 'fn', 'db_exec', 'dbExec({1}, {2}, {3})', 100, 'int', 'const { dbOpen, dbExec, dbInsert, dbQuery } = require(''./rita_runtime.js'');', 0),
  ('javascript', 'fn', 'db_insert', 'dbInsert({1}, {2}, {3})', 100, 'int', 'const { dbOpen, dbExec, dbInsert, dbQuery } = require(''./rita_runtime.js'');', 0),
  ('javascript', 'fn', 'db_query', 'dbQuery({1}, {2}, {3})', 100, 'list<map<str,any>>', 'const { dbOpen, dbExec, dbInsert, dbQuery } = require(''./rita_runtime.js'');', 0);

-- Просьба о базе данных: хранение в SQLite (схема и запросы MySQL — в sql/ проекта).
REPLACE INTO rc_code_word (stem, kind, target, type, weight, source, label) VALUES
  ('баз данн', 'storage', 'sql', NULL, 14, 'kb', 'база данных'), ('базе данн', 'storage', 'sql', NULL, 14, 'kb', 'база данных'),
  ('базу данн', 'storage', 'sql', NULL, 14, 'kb', 'база данных'), ('sqlite', 'storage', 'sql', NULL, 14, 'kb', 'SQLite'),
  ('sql', 'storage', 'sql', NULL, 12, 'kb', 'SQL'), ('mysql', 'storage', 'sql', NULL, 12, 'kb', 'MySQL'), ('субд', 'storage', 'sql', NULL, 12, 'kb', 'СУБД');
-- Правило плана sql_store — в 70-rules.sql (файлы области разворачиваются по порядку имён: позднее перекрывает раннее).
