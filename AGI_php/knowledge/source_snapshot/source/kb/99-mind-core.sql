-- Ядро мысли по идеям Apple II (D-617m): данные шины ответа. Логика — шифр Rita/learn/mind/99-a2core.cipher,
-- вызов — Rita/brain/core/think/mind/RitaMindHooks.php. Обороты честного «не знаю» (раньше были зашиты в PHP —
-- нарушение закона слоёв) и уровни срабатывания флагов; схема арбитра — в 99-mind-circuit.sql (mind_arbiter).
CREATE TABLE IF NOT EXISTS rita_mind_fail_phrase (phrase VARCHAR(64) PRIMARY KEY);
REPLACE INTO rita_mind_fail_phrase (phrase) VALUES ('не знаю'), ('не поняла'), ('не хватает'), ('такого нет'), ('не моя задача'), ('не умею'), ('пока не знаю'), ('не уловила'), ('не разобрала');
CREATE TABLE IF NOT EXISTS rita_mind_level (name VARCHAR(32) PRIMARY KEY, val REAL NOT NULL, note TEXT NOT NULL DEFAULT '');
REPLACE INTO rita_mind_level (name, val, note) VALUES ('cand_high', 0.7, 'флаг H: кандидат модуля уверен — может заменить ответ ядра (порог входа, как у логического элемента)');
CREATE TABLE IF NOT EXISTS rita_mind_zp (session TEXT NOT NULL, reg TEXT NOT NULL, val TEXT NOT NULL, at TEXT NOT NULL, PRIMARY KEY (session, reg));
